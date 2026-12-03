<?php
require_once __DIR__ . '/bao-helpers.php';
require_once __DIR__ . '/transaction-events.php';
$userId=bao_require_login();
$barterError='';$barterNotice=(string)($_SESSION['barter_notice']??'');unset($_SESSION['barter_notice']);
$myBarterProducts=[];$otherBarterProducts=[];$incomingRequests=[];$outgoingRequests=[];
function barter_valid_products(mysqli $conn,int $offeredId,int $requestedId,int $senderId,int $ignoreRequest=0): array {
    $ids=[$offeredId,$requestedId];sort($ids,SORT_NUMERIC);
    $s=$conn->prepare('SELECT id,user_id,status,moderation_status,transaction_type FROM products WHERE id IN (?,?) ORDER BY id FOR UPDATE');
    $s->bind_param('ii',$ids[0],$ids[1]);$s->execute();$rows=$s->get_result()->fetch_all(MYSQLI_ASSOC);$s->close();
    $items=[];foreach($rows as $p)$items[(int)$p['id']]=$p;
    $a=$items[$offeredId]??null;$b=$items[$requestedId]??null;
    if (!$a||!$b||(int)$a['user_id']!==$senderId||(int)$b['user_id']===$senderId) {
        throw new RuntimeException('Bạn chỉ được chọn sản phẩm của chính mình để trao đổi với người khác.');
    }
    foreach([$a,$b] as $p) {
        if($p['status']!=='active'||$p['moderation_status']!=='approved'||!in_array($p['transaction_type'],['barter','both'],true)) {
            throw new RuntimeException('Sản phẩm chưa được duyệt hoặc không còn trao đổi được.');
        }
    }
    // Không nhận hai giao dịch đồng thời với cùng một sản phẩm sau khi chủ đồ đã đồng ý.
    $s=$conn->prepare("SELECT id FROM barter_requests WHERE status IN ('accepted','review')
        AND id<>? AND (offered_product_id IN (?,?) OR requested_product_id IN (?,?)) LIMIT 1");
    $s->bind_param('iiiii',$ignoreRequest,$offeredId,$requestedId,$offeredId,$requestedId);$s->execute();$busy=$s->get_result()->fetch_assoc();$s->close();
    if ($busy) throw new RuntimeException('Một sản phẩm đang nằm trong trao đổi đã được đồng ý.');
    return [$a,$b];
}
if (($_SERVER['REQUEST_METHOD']??'GET')==='POST') {
    try {
        if (!bao_csrf_ok()) throw new RuntimeException('Phiên thao tác không hợp lệ.');
        $action=(string)($_POST['barter_action']??'');
        if($action==='create') {
            $offered=bao_int($_POST['offered_product_id']??null);$requested=bao_int($_POST['requested_product_id']??null);
            if(!$offered||!$requested||$offered===$requested) throw new RuntimeException('Hãy chọn hai sản phẩm khác nhau.');
            $conn->begin_transaction();
            try {
                [$mine,$theirs]=barter_valid_products($conn,$offered,$requested,$userId);
                $receiver=(int)$theirs['user_id'];
                $s=$conn->prepare("SELECT id FROM barter_requests WHERE sender_id=? AND receiver_id=? AND offered_product_id=? AND requested_product_id=? AND status='pending' LIMIT 1");
                $s->bind_param('iiii',$userId,$receiver,$offered,$requested);$s->execute();$exists=$s->get_result()->fetch_assoc();$s->close();
                if($exists) throw new RuntimeException('Yêu cầu này đang chờ phản hồi.');
                $s=$conn->prepare("INSERT INTO barter_requests(sender_id,receiver_id,offered_product_id,requested_product_id,compensation_amount,status) VALUES(?,?,?,?,0,'pending')");
                $s->bind_param('iiii',$userId,$receiver,$offered,$requested);$s->execute();$id=$conn->insert_id;$s->close();
                reuse_event($conn,$receiver,$userId,'barter_request','Có yêu cầu trao đổi mới','Bạn có đề nghị trao đổi #'.$id.'.','layout.php?page=barter-detail&id='.$id);
                $conn->commit();$_SESSION['barter_notice']='Đã gửi yêu cầu trao đổi. Chờ chủ sản phẩm phản hồi.';
                bao_redirect('barter');
            } catch(Throwable $e){$conn->rollback();throw $e;}
        } elseif(in_array($action,['accept','reject'],true)) {
            $id=bao_int($_POST['request_id']??null);if(!$id)throw new RuntimeException('Mã yêu cầu không hợp lệ.');
            $conn->begin_transaction();
            try {
                $s=$conn->prepare("SELECT * FROM barter_requests WHERE id=? AND receiver_id=? AND status='pending' FOR UPDATE");
                $s->bind_param('ii',$id,$userId);$s->execute();$b=$s->get_result()->fetch_assoc();$s->close();
                if(!$b)throw new RuntimeException('Yêu cầu không còn chờ đồng ý.');
                if($action==='accept')barter_valid_products($conn,(int)$b['offered_product_id'],(int)$b['requested_product_id'],(int)$b['sender_id']);
                $status=$action==='accept'?'accepted':'rejected';
                $s=$conn->prepare("UPDATE barter_requests SET status=? WHERE id=? AND status='pending'");
                $s->bind_param('si',$status,$id);$s->execute();$s->close();
                reuse_event($conn,(int)$b['sender_id'],$userId,'barter_response',
                    $action==='accept'?'Đề nghị trao đổi được chấp nhận':'Đề nghị trao đổi bị từ chối',
                    'Yêu cầu trao đổi #'.$id.' đã có phản hồi.','layout.php?page=barter-detail&id='.$id);
                $conn->commit();$_SESSION['barter_notice']='Đã phản hồi yêu cầu #'.$id.'.';bao_redirect('barter');
            } catch(Throwable $e){$conn->rollback();throw $e;}
        } elseif ($action==='confirm') {
            require __DIR__ . '/barter-finalize.php';
        } else throw new RuntimeException('Thao tác không hợp lệ.');
    } catch(Throwable $e) {
        error_log('Barter action: '.$e->getMessage());
        $barterError=$e instanceof RuntimeException?$e->getMessage():'Không thể xử lý trao đổi. Kiểm tra migrations 001,002,004.';
    }
}
$s=$conn->prepare("SELECT id,title,description,image_url,price,condition_percent FROM products WHERE user_id=? AND status='active' AND moderation_status='approved' AND transaction_type IN ('barter','both') ORDER BY id DESC");
$s->bind_param('i',$userId);$s->execute();$myBarterProducts=$s->get_result()->fetch_all(MYSQLI_ASSOC);$s->close();
$s=$conn->prepare("SELECT p.id,p.title,p.description,p.image_url,p.price,p.condition_percent,u.fullname AS owner_name FROM products p JOIN users u ON u.id=p.user_id
 WHERE p.user_id<>? AND p.status='active' AND p.moderation_status='approved' AND p.transaction_type IN ('barter','both') ORDER BY p.id DESC");
$s->bind_param('i',$userId);$s->execute();$otherBarterProducts=$s->get_result()->fetch_all(MYSQLI_ASSOC);$s->close();
$sql="SELECT b.id,b.status,b.created_at,o.title AS offered_title,r.title AS requested_title,
 sender.fullname AS sender_name, receiver.fullname AS receiver_name,
 COALESCE(bc.sender_confirmed,0) AS sender_confirmed,COALESCE(bc.receiver_confirmed,0) AS receiver_confirmed
 FROM barter_requests b JOIN products o ON o.id=b.offered_product_id JOIN products r ON r.id=b.requested_product_id
 JOIN users sender ON sender.id=b.sender_id JOIN users receiver ON receiver.id=b.receiver_id
 LEFT JOIN barter_confirmations bc ON bc.barter_request_id=b.id WHERE b.receiver_id=? ORDER BY b.id DESC LIMIT 100";
$s=$conn->prepare($sql);$s->bind_param('i',$userId);$s->execute();$incomingRequests=$s->get_result()->fetch_all(MYSQLI_ASSOC);$s->close();
$sql=str_replace('WHERE b.receiver_id=?','WHERE b.sender_id=?',$sql);
$s=$conn->prepare($sql);$s->bind_param('i',$userId);$s->execute();$outgoingRequests=$s->get_result()->fetch_all(MYSQLI_ASSOC);$s->close();
