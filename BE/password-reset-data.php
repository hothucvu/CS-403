<?php
/** Controller cho hai trang: forgot-password và reset-password. */
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/password-reset-lib.php';
if (session_status() === PHP_SESSION_NONE) session_start();
$resetError = '';
$resetNotice = '';
$resetTokenValid = false;
$resetToken = '';
$resetPage = (string)($_GET['page'] ?? '');
$resetIsPost = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');

if ($resetIsPost) {
    $postedCsrf = (string)($_POST['csrf_token'] ?? '');
    if (empty($_SESSION['csrf_token']) || !hash_equals((string)$_SESSION['csrf_token'], $postedCsrf)) {
        http_response_code(403);
        $resetError = 'Phiên làm việc không hợp lệ. Hãy tải lại trang và thử lại.';
    } elseif ($resetPage === 'forgot-password') {
        $email = strtolower(trim((string)($_POST['email'] ?? '')));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
            $resetError = 'Vui lòng nhập địa chỉ email hợp lệ.';
        } elseif (time() - (int)($_SESSION['reuse_reset_sent_at'] ?? 0) < 60) {
            $resetError = 'Bạn vừa gửi yêu cầu. Vui lòng đợi ít nhất 60 giây rồi thử lại.';
        } else {
            $_SESSION['reuse_reset_sent_at'] = time();
            // Cùng một phản hồi cho email tồn tại/không tồn tại để tránh dò tài khoản.
            $resetNotice = 'Nếu email đã đăng ký, bạn sẽ nhận được liên kết đặt lại mật khẩu. Vui lòng kiểm tra cả thư rác.';
            try {
                $stmt = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
                $stmt->bind_param('s', $email);
                $stmt->execute();
                $user = $stmt->get_result()->fetch_assoc();
                $stmt->close();
                if ($user) {
                    $uid = (int)$user['id'];
                    $countStmt = $conn->prepare('SELECT COUNT(*) AS total FROM password_reset_tokens WHERE user_id = ? AND created_at > DATE_SUB(NOW(), INTERVAL 15 MINUTE)');
                    $countStmt->bind_param('i', $uid);
                    $countStmt->execute();
                    $issued = (int)($countStmt->get_result()->fetch_assoc()['total'] ?? 0);
                    $countStmt->close();
                    if ($issued < 3) {
                        $token = bin2hex(random_bytes(32));
                        $hash = hash('sha256', $token);
                        $url = reuse_reset_base_url() . '?page=reset-password&token=' . rawurlencode($token);
                        $conn->begin_transaction();
                        try {
                            $stmt = $conn->prepare('UPDATE password_reset_tokens SET used_at = NOW() WHERE user_id = ? AND used_at IS NULL');
                            $stmt->bind_param('i', $uid);
                            $stmt->execute(); $stmt->close();
                            $stmt = $conn->prepare('INSERT INTO password_reset_tokens (user_id, token_hash, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 30 MINUTE))');
                            $stmt->bind_param('is', $uid, $hash);
                            $stmt->execute(); $tokenId = (int)$conn->insert_id; $stmt->close();
                            $conn->commit();
                        } catch (Throwable $e) {
                            $conn->rollback();
                            throw $e;
                        }
                        if (!reuse_reset_send_email($email, $url)) {
                            error_log('ReUse reset: mail delivery unavailable, user id=' . $uid);
                            $stmt = $conn->prepare('UPDATE password_reset_tokens SET used_at = NOW() WHERE id = ? AND used_at IS NULL');
                            $stmt->bind_param('i', $tokenId);
                            $stmt->execute(); $stmt->close();
                        }
                    }
                }
            } catch (Throwable $e) {
                error_log('ReUse password reset request: ' . get_class($e) . ': ' . $e->getMessage());
                $resetNotice = 'Nếu email đã đăng ký, hãy kiểm tra thư đến. Nếu không nhận được, hãy liên hệ người quản trị hệ thống.';
            }
        }
    } elseif ($resetPage === 'reset-password') {
        $resetToken = (string)($_POST['token'] ?? '');
        $newPassword = (string)($_POST['new_password'] ?? '');
        $confirmPassword = (string)($_POST['confirm_password'] ?? '');
        if (!reuse_reset_token_is_well_formed($resetToken)) {
            $resetError = 'Liên kết đặt lại mật khẩu không hợp lệ.';
        } elseif (strlen($newPassword) < 8 || strlen($newPassword) > 72) {
            $resetError = 'Mật khẩu mới phải từ 8 đến 72 ký tự.';
        } elseif ($newPassword !== $confirmPassword) {
            $resetError = 'Mật khẩu xác nhận không khớp.';
        } else {
            try {
                $conn->begin_transaction();
                $record = reuse_reset_find($conn, $resetToken, true);
                if (!$record) {
                    $conn->rollback();
                    $resetError = 'Liên kết đã hết hạn hoặc đã được sử dụng. Hãy yêu cầu liên kết mới.';
                } else {
                    $hash = password_hash($newPassword, PASSWORD_DEFAULT);
                    $uid = (int)$record['user_id'];
                    $stmt = $conn->prepare('UPDATE users SET password = ? WHERE id = ?');
                    $stmt->bind_param('si', $hash, $uid);
                    $stmt->execute(); $stmt->close();
                    $stmt = $conn->prepare('UPDATE password_reset_tokens SET used_at = NOW() WHERE user_id = ? AND used_at IS NULL');
                    $stmt->bind_param('i', $uid);
                    $stmt->execute(); $stmt->close();
                    $conn->commit();
                    $_SESSION['auth_notice'] = 'Đặt lại mật khẩu thành công. Hãy đăng nhập bằng mật khẩu mới.';
                    header('Location: layout.php?page=login', true, 303);
                    exit;
                }
            } catch (Throwable $e) {
                try { $conn->rollback(); } catch (Throwable $ignore) {}
                error_log('ReUse password reset confirm: ' . get_class($e) . ': ' . $e->getMessage());
                $resetError = 'Không thể đổi mật khẩu lúc này. Vui lòng thử lại.';
            }
        }
    }
}

if ($resetPage === 'reset-password') {
    if (!$resetIsPost) $resetToken = (string)($_GET['token'] ?? '');
    if ($resetToken !== '') {
        try { $resetTokenValid = reuse_reset_find($conn, $resetToken) !== null; }
        catch (Throwable $e) { error_log('ReUse reset link: ' . $e->getMessage()); }
    }
    if (!$resetTokenValid && $resetError === '') {
        $resetError = 'Liên kết đặt lại mật khẩu không hợp lệ, đã hết hạn hoặc đã được sử dụng.';
    }
}
