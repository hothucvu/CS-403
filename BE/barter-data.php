<?php
// BE/barter-data.php - Xu ly yeu cau trao doi truoc khi render HTML.
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/notifications-lib.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION['user_id'])) {
    header('Location: layout.php?page=login');
    exit;
}
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$userId = (int) $_SESSION['user_id'];
$barterError = '';
$barterNotice = (string) ($_SESSION['barter_notice'] ?? '');
unset($_SESSION['barter_notice']);
$myBarterProducts = [];
$otherBarterProducts = [];
$incomingRequests = [];
$outgoingRequests = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = (string) ($_POST['csrf_token'] ?? '');
    $action = (string) ($_POST['barter_action'] ?? '');

    if (!hash_equals((string) $_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        $barterError = 'Phiên thao tác không hợp lệ. Hãy tải lại trang.';
    } elseif ($action === 'create') {
        $offeredId = filter_var($_POST['offered_product_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $requestedId = filter_var($_POST['requested_product_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if (!$offeredId || !$requestedId || $offeredId === $requestedId) {
            $barterError = 'Hãy chọn hai sản phẩm khác nhau.';
        } else {
            // Lay thong tin chu so huu tu CSDL, khong tin receiver_id tu form.
            $stmt = $conn->prepare("SELECT o.user_id AS offered_owner, r.user_id AS requested_owner
                FROM products o JOIN products r ON r.id = ?
                WHERE o.id = ?
                  AND o.status = 'active' AND r.status = 'active'
                  AND o.moderation_status = 'approved' AND r.moderation_status = 'approved'
                  AND o.transaction_type IN ('barter', 'both')
                  AND r.transaction_type IN ('barter', 'both') LIMIT 1");
            $stmt->bind_param('ii', $requestedId, $offeredId);
            $stmt->execute();
            $pair = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!$pair || (int) $pair['offered_owner'] !== $userId || (int) $pair['requested_owner'] === $userId) {
                $barterError = 'Yêu cầu không hợp lệ. Bạn chỉ được đề xuất bằng sản phẩm của mình để đổi với người khác.';
            } else {
                $receiverId = (int) $pair['requested_owner'];
                $stmt = $conn->prepare("SELECT id FROM barter_requests
                    WHERE sender_id = ? AND receiver_id = ?
                    AND offered_product_id = ? AND requested_product_id = ?
                    AND status = 'pending' LIMIT 1");
                $stmt->bind_param('iiii', $userId, $receiverId, $offeredId, $requestedId);
                $stmt->execute();
                $duplicate = $stmt->get_result()->fetch_assoc();
                $stmt->close();

                if ($duplicate) {
                    $barterError = 'Bạn đã gửi yêu cầu trao đổi này và đang chờ phản hồi.';
                } else {
                    $conn->begin_transaction();
                    try {
                        // Khóa cả hai sản phẩm theo thứ tự ID để tránh bị Checkout
                        // bán hoặc một yêu cầu khác đổi cùng lúc sau bước kiểm tra ban đầu.
                        $ids = [$offeredId, $requestedId];
                        sort($ids, SORT_NUMERIC);
                        $lock = $conn->prepare('SELECT id,user_id,status,moderation_status,transaction_type
                            FROM products WHERE id IN (?,?) ORDER BY id FOR UPDATE');
                        $lock->bind_param('ii', $ids[0], $ids[1]);
                        $lock->execute();
                        $lockedRows = $lock->get_result()->fetch_all(MYSQLI_ASSOC);
                        $lock->close();
                        $locked = [];
                        foreach ($lockedRows as $row) $locked[(int)$row['id']] = $row;
                        $offered = $locked[$offeredId] ?? null;
                        $requested = $locked[$requestedId] ?? null;
                        if (!$offered || !$requested ||
                            (int)$offered['user_id'] !== $userId ||
                            (int)$requested['user_id'] !== $receiverId ||
                            $offered['status'] !== 'active' || $requested['status'] !== 'active' ||
                            $offered['moderation_status'] !== 'approved' || $requested['moderation_status'] !== 'approved' ||
                            !in_array($offered['transaction_type'], ['barter', 'both'], true) ||
                            !in_array($requested['transaction_type'], ['barter', 'both'], true)) {
                            throw new RuntimeException('Sản phẩm đã thay đổi. Hãy tải lại trang để chọn món khác.');
                        }
                        $dup = $conn->prepare("SELECT id FROM barter_requests
                          WHERE sender_id=? AND receiver_id=? AND offered_product_id=? AND requested_product_id=?
                          AND status='pending' LIMIT 1 FOR UPDATE");
                        $dup->bind_param('iiii', $userId, $receiverId, $offeredId, $requestedId);
                        $dup->execute();
                        $isDup = (bool)$dup->get_result()->fetch_assoc();
                        $dup->close();
                        if ($isDup) throw new RuntimeException('Yêu cầu này đã được gửi trước đó.');
                        $stmt = $conn->prepare("INSERT INTO barter_requests
                            (sender_id, receiver_id, offered_product_id, requested_product_id, compensation_amount, status)
                            VALUES (?, ?, ?, ?, 0, 'pending')");
                        $stmt->bind_param('iiii', $userId, $receiverId, $offeredId, $requestedId);
                        $stmt->execute();
                        $requestId=(int)$conn->insert_id;
                        $stmt->close();
                        reuse_notify($conn,$receiverId,$userId,'barter_new',
                            'Có yêu cầu đổi đồ mới #'.$requestId,
                            'Một người dùng vừa gửi đề xuất trao đổi sản phẩm với bạn.',
                            'layout.php?page=barter-detail&id='.$requestId);
                        $conn->commit();
                        $_SESSION['barter_notice'] = 'Đã gửi yêu cầu trao đổi. Hãy chờ chủ sản phẩm phản hồi.';
                        header('Location: layout.php?page=barter');
                        exit;
                    } catch(Throwable $e) {
                        $conn->rollback();error_log('Barter notification: '.$e->getMessage());
                        $barterError=$e instanceof RuntimeException ? $e->getMessage() : 'Không gửi được yêu cầu. Kiểm tra migration 002 và thử lại.';
                    }
                }
            }
        }
    } elseif ($action === 'accept' || $action === 'reject') {
        $requestId = filter_var($_POST['request_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!$requestId) {
            $barterError = 'Yêu cầu trao đổi không hợp lệ.';
        } else {
            $canRespond = true;
            if ($action === 'accept') {
                // Chi cho dong y neu hai san pham van hop le va thuoc dung nguoi.
                $stmt = $conn->prepare("SELECT b.id FROM barter_requests b
                    JOIN products o ON o.id = b.offered_product_id
                    JOIN products r ON r.id = b.requested_product_id
                    WHERE b.id = ? AND b.receiver_id = ? AND b.status = 'pending'
                      AND o.user_id = b.sender_id AND r.user_id = b.receiver_id
                      AND o.status = 'active' AND r.status = 'active'
                      AND o.moderation_status = 'approved' AND r.moderation_status = 'approved'
                      AND o.transaction_type IN ('barter', 'both')
                      AND r.transaction_type IN ('barter', 'both') LIMIT 1");
                $stmt->bind_param('ii', $requestId, $userId);
                $stmt->execute();
                $canRespond = (bool) $stmt->get_result()->fetch_assoc();
                $stmt->close();
            }

            if (!$canRespond) {
                $barterError = 'Sản phẩm đã thay đổi hoặc yêu cầu không còn hợp lệ.';
            } else {
                $newStatus = $action === 'accept' ? 'accepted' : 'rejected';
                $conn->begin_transaction();
                try {
                    // Khóa yêu cầu và sản phẩm trước khi chấp nhận để tránh
                    // chấp nhận món vừa bị Checkout bán hoặc chủ tin thay đổi.
                    $reqLock = $conn->prepare("SELECT offered_product_id,requested_product_id,sender_id,receiver_id
                        FROM barter_requests WHERE id=? AND receiver_id=? AND status='pending' FOR UPDATE");
                    $reqLock->bind_param('ii',$requestId,$userId);
                    $reqLock->execute();
                    $pending = $reqLock->get_result()->fetch_assoc();
                    $reqLock->close();
                    if (!$pending) throw new RuntimeException('Yêu cầu đã được xử lý hoặc không thuộc tài khoản của bạn.');
                    if ($action === 'accept') {
                        $ids = [(int)$pending['offered_product_id'],(int)$pending['requested_product_id']];
                        sort($ids, SORT_NUMERIC);
                        $pLock = $conn->prepare('SELECT id,user_id,status,moderation_status,transaction_type
                            FROM products WHERE id IN (?,?) ORDER BY id FOR UPDATE');
                        $pLock->bind_param('ii',$ids[0],$ids[1]);
                        $pLock->execute();
                        $rows = $pLock->get_result()->fetch_all(MYSQLI_ASSOC);
                        $pLock->close();
                        $products=[];
                        foreach ($rows as $row) $products[(int)$row['id']]=$row;
                        $offered=$products[(int)$pending['offered_product_id']]??null;
                        $wanted=$products[(int)$pending['requested_product_id']]??null;
                        if (!$offered || !$wanted ||
                            (int)$offered['user_id'] !== (int)$pending['sender_id'] ||
                            (int)$wanted['user_id'] !== (int)$pending['receiver_id'] ||
                            $offered['status'] !== 'active' || $wanted['status'] !== 'active' ||
                            $offered['moderation_status'] !== 'approved' || $wanted['moderation_status'] !== 'approved' ||
                            !in_array($offered['transaction_type'],['barter','both'],true) ||
                            !in_array($wanted['transaction_type'],['barter','both'],true)) {
                            throw new RuntimeException('Một sản phẩm không còn khả dụng để trao đổi.');
                        }
                    }
                    $stmt = $conn->prepare("UPDATE barter_requests SET status = ?
                        WHERE id = ? AND receiver_id = ? AND status = 'pending'");
                    $stmt->bind_param('sii', $newStatus, $requestId, $userId);
                    $stmt->execute();$updated = $stmt->affected_rows;$stmt->close();
                    if ($updated === 1) {
                        $stmt=$conn->prepare('SELECT sender_id FROM barter_requests WHERE id=?');
                        $stmt->bind_param('i',$requestId);$stmt->execute();
                        $senderId=(int)$stmt->get_result()->fetch_column();$stmt->close();
                        reuse_notify($conn,$senderId,$userId,'barter_status',
                            'Yêu cầu trao đổi #'.$requestId.' đã có phản hồi',
                            $action==='accept'?'Đối tác đã đồng ý đề xuất trao đổi của bạn.':'Đối tác đã từ chối đề xuất trao đổi.',
                            'layout.php?page=barter-detail&id='.$requestId);
                        $conn->commit();
                        $_SESSION['barter_notice'] = $action === 'accept'
                            ? 'Đã đồng ý đề xuất. Hai bên cần xác nhận bàn giao trước khi hoàn tất giao dịch.'
                            : 'Đã từ chối đề xuất trao đổi.';
                        header('Location: layout.php?page=barter');exit;
                    }
                    $conn->rollback();
                    $barterError = 'Không thể cập nhật: yêu cầu đã được xử lý hoặc không thuộc về bạn.';
                } catch(Throwable $e) {
                    $conn->rollback();error_log('Barter status notification: '.$e->getMessage());
                    $barterError=$e instanceof RuntimeException ? $e->getMessage() : 'Không cập nhật được yêu cầu. Kiểm tra migration 002.';
                }
            }
        }
    } elseif ($action === 'confirm') {
        require __DIR__ . '/barter-finalize.php';
    } else {
        $barterError = 'Thao tác không hợp lệ.';
    }
}

// Danh sach do nguoi dung co the mang di trao doi.
$stmt = $conn->prepare("SELECT id, title, price FROM products
    WHERE user_id = ? AND status = 'active' AND moderation_status = 'approved'
      AND transaction_type IN ('barter', 'both') ORDER BY id DESC");
$stmt->bind_param('i', $userId);
$stmt->execute();
$myBarterProducts = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Danh sach do cua nguoi khac de yeu cau trao doi.
$stmt = $conn->prepare("SELECT p.id, p.title, p.price, u.fullname AS owner_name
    FROM products p JOIN users u ON u.id = p.user_id
    WHERE p.user_id <> ? AND p.status = 'active' AND p.moderation_status = 'approved'
      AND p.transaction_type IN ('barter', 'both') ORDER BY p.id DESC");
$stmt->bind_param('i', $userId);
$stmt->execute();
$otherBarterProducts = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Danh sach de nghi: khong tu do thay doi chu so huu qua du lieu POST.
$sql = "SELECT b.id, b.sender_id, b.receiver_id, b.offered_product_id, b.requested_product_id,
               b.status, b.created_at, b.compensation_amount,
               o.title AS offered_title, r.title AS requested_title,
               o.image_url AS offered_image, r.image_url AS requested_image,
               sender.fullname AS sender_name, receiver.fullname AS receiver_name,
               COALESCE(bc.sender_confirmed,0) AS sender_confirmed, COALESCE(bc.receiver_confirmed,0) AS receiver_confirmed
        FROM barter_requests b
        JOIN products o ON o.id = b.offered_product_id
        JOIN products r ON r.id = b.requested_product_id
        JOIN users sender ON sender.id = b.sender_id
        JOIN users receiver ON receiver.id = b.receiver_id
        LEFT JOIN barter_confirmations bc ON bc.barter_request_id=b.id
        WHERE b.receiver_id = ? ORDER BY b.created_at DESC, b.id DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $userId);
$stmt->execute();
$incomingRequests = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$sql = str_replace('WHERE b.receiver_id = ?', 'WHERE b.sender_id = ?', $sql);
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $userId);
$stmt->execute();
$outgoingRequests = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
