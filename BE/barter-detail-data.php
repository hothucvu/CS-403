<?php
require_once __DIR__ . '/bao-helpers.php';
require_once __DIR__ . '/notifications-lib.php';
$userId=bao_require_login();
$barterDetail=null;$barterChatMessages=[];$barterDetailError='';
$requestId=bao_int($_GET['id']??null);
if (!$requestId) {
    http_response_code(400);$barterDetailError='Mã yêu cầu không hợp lệ.';
} else {
    try {
        $stmt=$conn->prepare('SELECT b.id,b.sender_id,b.receiver_id,b.status,b.created_at,b.compensation_amount,
             o.id AS offered_product_id,o.title AS offered_title,o.price AS offered_price,o.image_url AS offered_image,
             r.id AS requested_product_id,r.title AS requested_title,r.price AS requested_price,r.image_url AS requested_image,
             sender.fullname AS sender_name,sender.reputation_score AS sender_reputation,
             receiver.fullname AS receiver_name,receiver.reputation_score AS receiver_reputation,
             COALESCE(bc.sender_confirmed,0) AS sender_confirmed,
             COALESCE(bc.receiver_confirmed,0) AS receiver_confirmed
           FROM barter_requests b
           JOIN products o ON o.id=b.offered_product_id
           JOIN products r ON r.id=b.requested_product_id
           JOIN users sender ON sender.id=b.sender_id
           JOIN users receiver ON receiver.id=b.receiver_id
           LEFT JOIN barter_confirmations bc ON bc.barter_request_id=b.id
           WHERE b.id=? AND (b.sender_id=? OR b.receiver_id=?) LIMIT 1');
        $stmt->bind_param('iii',$requestId,$userId,$userId);
        $stmt->execute();$barterDetail=$stmt->get_result()->fetch_assoc();$stmt->close();
        if (!$barterDetail) {
            http_response_code(404);$barterDetailError='Yêu cầu không tồn tại hoặc bạn không được xem.';
        } else {
            if ($_SERVER['REQUEST_METHOD']==='POST') {
                if (!bao_csrf_ok()) throw new RuntimeException('Phiên thao tác không hợp lệ.');
                if ((string)($_POST['chat_action']??'') !== 'send') throw new RuntimeException('Thao tác không hợp lệ.');
                if (!in_array($barterDetail['status'],['accepted','review'],true)) {
                    throw new RuntimeException('Cuộc trao đổi đã kết thúc, không thể gửi tin nhắn mới.');
                }
                $body=trim((string)($_POST['message']??''));
                $length=function_exists('mb_strlen')?mb_strlen($body,'UTF-8'):strlen($body);
                if ($length<1 || $length>2000) throw new RuntimeException('Tin nhắn phải có từ 1 đến 2000 ký tự.');
                $otherId = $userId === (int)$barterDetail['sender_id']
                    ? (int)$barterDetail['receiver_id'] : (int)$barterDetail['sender_id'];
                $conn->begin_transaction();
                try {
                    // Kiểm tra lại trạng thái khi gửi; không tin dữ liệu form.
                    $check=$conn->prepare('SELECT status FROM barter_requests WHERE id=? AND
                        (sender_id=? OR receiver_id=?) FOR UPDATE');
                    $check->bind_param('iii',$requestId,$userId,$userId);$check->execute();
                    $newStatus=$check->get_result()->fetch_column();$check->close();
                    if (!in_array($newStatus,['accepted','review'],true)) {
                        throw new RuntimeException('Giao dịch không còn cho phép trò chuyện.');
                    }
                    $stmt=$conn->prepare('INSERT INTO barter_messages(barter_request_id,sender_id,body) VALUES(?,?,?)');
                    $stmt->bind_param('iis',$requestId,$userId,$body);$stmt->execute();$stmt->close();
                    reuse_notify($conn,$otherId,$userId,'chat','Có tin nhắn trao đổi mới',
                        'Bạn có tin nhắn mới trong yêu cầu #'.$requestId.'.',
                        'layout.php?page=barter-detail&id='.$requestId.'#chat');
                    $conn->commit();
                    bao_redirect('barter-detail',['id'=>$requestId]);
                } catch(Throwable $e) {
                    $conn->rollback();throw $e;
                }
            }
            $stmt=$conn->prepare('SELECT m.id,m.sender_id,m.body,m.created_at,u.fullname AS sender_name
               FROM barter_messages m JOIN users u ON u.id=m.sender_id
               WHERE m.barter_request_id=? ORDER BY m.id DESC LIMIT 100');
            $stmt->bind_param('i',$requestId);$stmt->execute();
            $barterChatMessages=array_reverse($stmt->get_result()->fetch_all(MYSQLI_ASSOC));$stmt->close();
        }
    } catch (RuntimeException $e) { $barterDetailError=$e->getMessage(); }
    catch(Throwable $e) {error_log('Barter detail: '.$e->getMessage());
        $barterDetailError='Không tải được trò chuyện. Kiểm tra migration 002.';}
}
