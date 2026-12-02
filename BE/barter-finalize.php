<?php
// Được nạp từ barter-data.php khi CSRF đã được xác thực.
$id=bao_int($_POST['request_id']??null);
if(!$id)throw new RuntimeException('Mã trao đổi không hợp lệ.');
$conn->begin_transaction();
try {
    $s=$conn->prepare("SELECT * FROM barter_requests WHERE id=? AND status='accepted' FOR UPDATE");
    $s->bind_param('i',$id);$s->execute();$b=$s->get_result()->fetch_assoc();$s->close();
    if(!$b||!in_array($userId,[(int)$b['sender_id'],(int)$b['receiver_id']],true))throw new RuntimeException('Giao dịch không thuộc về bạn hoặc không thể xác nhận.');
    if((float)$b['compensation_amount']!==0.0)throw new RuntimeException('Không hỗ trợ trao đổi có bù tiền trong bản này.');
    barter_valid_products($conn,(int)$b['offered_product_id'],(int)$b['requested_product_id'],(int)$b['sender_id'],$id);
    $s=$conn->prepare('INSERT IGNORE INTO barter_confirmations(barter_request_id) VALUES(?)');$s->bind_param('i',$id);$s->execute();$s->close();
    $field=$userId===(int)$b['sender_id']?'sender_confirmed':'receiver_confirmed';
    $s=$conn->prepare("UPDATE barter_confirmations SET $field=1 WHERE barter_request_id=? AND $field=0");
    $s->bind_param('i',$id);$s->execute();$changed=$s->affected_rows;$s->close();
    if(!$changed)throw new RuntimeException('Bạn đã xác nhận giao dịch này rồi.');
    $s=$conn->prepare('SELECT sender_confirmed,receiver_confirmed FROM barter_confirmations WHERE barter_request_id=? FOR UPDATE');
    $s->bind_param('i',$id);$s->execute();$conf=$s->get_result()->fetch_assoc();$s->close();
    $done=(bool)$conf['sender_confirmed']&&(bool)$conf['receiver_confirmed'];
    $other=$userId===(int)$b['sender_id']?(int)$b['receiver_id']:(int)$b['sender_id'];
    if($done) {
        $s=$conn->prepare("UPDATE barter_requests SET status='review' WHERE id=? AND status='accepted'");$s->bind_param('i',$id);$s->execute();$s->close();
        $admins=$conn->query("SELECT id FROM users WHERE role='admin' LIMIT 100")->fetch_all(MYSQLI_ASSOC);
        foreach($admins as $admin)reuse_event($conn,(int)$admin['id'],$userId,'barter_review','Trao đổi chờ duyệt','Hai bên đã đồng ý giao dịch #'.$id.'.','layout.php?page=admin-orders');
        foreach([(int)$b['sender_id'],(int)$b['receiver_id']] as $partner)
            reuse_event($conn,$partner,$userId,'barter_review','Trao đổi đã gửi Admin','Yêu cầu #'.$id.' đang chờ quản trị viên duyệt.','layout.php?page=barter-detail&id='.$id);
    } else {
        reuse_event($conn,$other,$userId,'barter_confirm','Đối tác đã xác nhận trao đổi','Yêu cầu #'.$id.' còn chờ xác nhận của bạn.','layout.php?page=barter-detail&id='.$id);
    }
    $conn->commit();$_SESSION['barter_notice']=$done?'Cả hai đã đồng ý, giao dịch chờ Admin duyệt.':'Đã đồng ý trao đổi, đang chờ người còn lại.';
    bao_redirect('barter');
} catch(Throwable $e){$conn->rollback();throw $e;}
