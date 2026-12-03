<?php
require_once __DIR__ . '/bao-helpers.php';
require_once __DIR__ . '/transaction-events.php';
$adminId=bao_require_admin($conn);
$adminOrders=[];$reviewTrades=[];$adminOrderError='';
try {
 if(($_SERVER['REQUEST_METHOD']??'GET')==='POST') {
   if(!bao_csrf_ok())throw new RuntimeException('Phiên làm việc không hợp lệ.');
   $action=(string)($_POST['admin_action']??'');
   $id=bao_int($_POST['order_id']??null);
   $conn->begin_transaction();
   try {
     if($action==='barter_approve'||$action==='barter_reject') {
       $id=bao_int($_POST['request_id']??null);
       if(!$id)throw new RuntimeException('Mã trao đổi không hợp lệ.');
       $s=$conn->prepare("SELECT * FROM barter_requests WHERE id=? AND status='review' FOR UPDATE");
       $s->bind_param('i',$id);$s->execute();$b=$s->get_result()->fetch_assoc();$s->close();
       if(!$b)throw new RuntimeException('Yêu cầu đã xử lý hoặc chưa được cả hai đồng ý.');
       if($action==='barter_approve') {
         if((float)$b['compensation_amount']!==0.0)throw new RuntimeException('Không duyệt trao đổi có bù tiền.');
         $ids=[(int)$b['offered_product_id'],(int)$b['requested_product_id']];sort($ids,SORT_NUMERIC);
         $s=$conn->prepare('SELECT id,user_id,status,moderation_status,transaction_type FROM products WHERE id IN (?,?) ORDER BY id FOR UPDATE');
         $s->bind_param('ii',$ids[0],$ids[1]);$s->execute();$rows=$s->get_result()->fetch_all(MYSQLI_ASSOC);$s->close();
         $products=[];foreach($rows as $p)$products[(int)$p['id']]=$p;
         foreach([[(int)$b['offered_product_id'],(int)$b['sender_id']],[(int)$b['requested_product_id'],(int)$b['receiver_id']]] as [$pid,$owner]) {
           $p=$products[$pid]??null;
           if(!$p||(int)$p['user_id']!==$owner||$p['status']!=='active'||$p['moderation_status']!=='approved'||!in_array($p['transaction_type'],['barter','both'],true))throw new RuntimeException('Sản phẩm không còn hợp lệ. Không thể duyệt trao đổi.');
         }
         $offer=(int)$b['offered_product_id'];$want=(int)$b['requested_product_id'];
         $sender=(int)$b['sender_id'];$receiver=(int)$b['receiver_id'];
         $s=$conn->prepare("UPDATE products SET user_id=?,status='bartered' WHERE id=? AND user_id=? AND status='active'");
         foreach([[$receiver,$offer,$sender],[$sender,$want,$receiver]] as [$nextOwner,$pid,$oldOwner]) {
           $s->bind_param('iii',$nextOwner,$pid,$oldOwner);$s->execute();if($s->affected_rows!==1)throw new RuntimeException('Sản phẩm đã thay đổi trong lúc duyệt.');
         }$s->close();
         $s=$conn->prepare("UPDATE barter_requests SET status='completed' WHERE id=? AND status='review'");$s->bind_param('i',$id);$s->execute();$s->close();
         $s=$conn->prepare("UPDATE barter_requests SET status='rejected' WHERE id<>? AND status IN ('pending','accepted') AND (offered_product_id IN (?,?) OR requested_product_id IN (?,?))");
         $s->bind_param('iiiii',$id,$offer,$want,$offer,$want);$s->execute();$s->close();
         $s=$conn->prepare('DELETE FROM carts WHERE product_id IN (?,?)');$s->bind_param('ii',$offer,$want);$s->execute();$s->close();
         reuse_reward($conn,$sender,5,'Thưởng trao đổi #'.$id.' thành công');
         reuse_reward($conn,$receiver,5,'Thưởng trao đổi #'.$id.' thành công');
         $title='Trao đổi #'.$id.' đã được duyệt';$body='Giao dịch hoàn tất, mỗi bên được cộng 5 điểm.';
       } else {
         $s=$conn->prepare("UPDATE barter_requests SET status='rejected' WHERE id=? AND status='review'");$s->bind_param('i',$id);$s->execute();$s->close();
         $title='Trao đổi #'.$id.' không được duyệt';$body='Quản trị viên đã từ chối giao dịch. Sản phẩm vẫn thuộc chủ sở hữu cũ.';
       }
       foreach([(int)$b['sender_id'],(int)$b['receiver_id']] as $uid)
           reuse_event($conn,$uid,$adminId,'barter_review',$title,$body,'layout.php?page=barter-detail&id='.$id);
     } elseif(in_array($action,['status','payment'],true)) {
       if(!$id)throw new RuntimeException('Mã đơn hàng không hợp lệ.');
       $s=$conn->prepare('SELECT * FROM orders WHERE id=? FOR UPDATE');$s->bind_param('i',$id);$s->execute();$order=$s->get_result()->fetch_assoc();$s->close();
       if(!$order)throw new RuntimeException('Không tìm thấy đơn hàng.');
       $s=$conn->prepare('SELECT oi.product_id,p.user_id AS seller_id,p.title,oi.price FROM order_items oi JOIN products p ON p.id=oi.product_id WHERE oi.order_id=? ORDER BY p.id');
       $s->bind_param('i',$id);$s->execute();$items=$s->get_result()->fetch_all(MYSQLI_ASSOC);$s->close();
       if(!$items)throw new RuntimeException('Đơn hàng chưa có sản phẩm.');
       if($action==='payment') {
         if($order['order_status']==='cancelled'||$order['payment_status']!=='pending')throw new RuntimeException('Không thể ghi nhận thanh toán.');
         $s=$conn->prepare("UPDATE orders SET payment_status='paid' WHERE id=? AND payment_status='pending'");$s->bind_param('i',$id);$s->execute();$s->close();
         reuse_event($conn,(int)$order['buyer_id'],$adminId,'order_payment','Đã ghi nhận thanh toán','Đơn #'.$id.' đã được ghi nhận COD (demo).','layout.php?page=order-detail&id='.$id);
       } else {
         $from=$order['order_status'];$to=(string)($_POST['order_status']??'');
         $allowed=['pending'=>['shipping','cancelled'],'shipping'=>['completed','cancelled'],'completed'=>[],'cancelled'=>[]];
         if(!in_array($to,$allowed[$from]??[],true))throw new RuntimeException('Không thể chuyển trạng thái đơn.');
         if($to==='cancelled' && $order['payment_status']==='paid')throw new RuntimeException('Không thể hủy đơn đã thanh toán khi chưa có hoàn tiền.');
         if($to==='completed' && $order['payment_status']!=='paid')throw new RuntimeException('Cần ghi nhận thanh toán COD trước khi hoàn tất và cộng điểm.');
         if($to==='cancelled') {
           foreach($items as $p){$pid=(int)$p['product_id'];$s=$conn->prepare("UPDATE products SET status='active' WHERE id=? AND status='sold'");$s->bind_param('i',$pid);$s->execute();$s->close();}
         }
         $s=$conn->prepare('UPDATE orders SET order_status=? WHERE id=?');$s->bind_param('si',$to,$id);$s->execute();$s->close();
         reuse_event($conn,(int)$order['buyer_id'],$adminId,'order_status','Đơn #'.$id.' cập nhật trạng thái','Trạng thái mới: '.$to.'.','layout.php?page=order-detail&id='.$id);
         $sellerTotals=[];
         foreach($items as $p){$seller=(int)$p['seller_id'];$sellerTotals[$seller]=($sellerTotals[$seller]??0)+(float)$p['price'];}
         foreach($sellerTotals as $seller=>$amount)
           reuse_event($conn,(int)$seller,$adminId,'order_status','Đơn bán #'.$id.' cập nhật','Trạng thái mới: '.$to.'.','layout.php?page=order-detail&id='.$id);
         if($to==='completed') {
           $buyerPoints=max(1,min(1000,(int)floor((float)$order['total_amount']/10000)));
           reuse_reward($conn,(int)$order['buyer_id'],$buyerPoints,'Thưởng mua đơn #'.$id.' hoàn tất');
           foreach($sellerTotals as $seller=>$amount) {
             $points=max(1,min(1000,(int)floor($amount/10000)));
             reuse_reward($conn,(int)$seller,$points,'Thưởng bán đơn #'.$id.' hoàn tất');
             reuse_event($conn,(int)$seller,$adminId,'points','Đã cộng '.$points.' điểm bán hàng','Đơn #'.$id.' đã hoàn tất.','layout.php?page=wallet');
           }
           reuse_event($conn,(int)$order['buyer_id'],$adminId,'points','Đã cộng '.$buyerPoints.' điểm mua hàng','Đơn #'.$id.' đã hoàn tất.','layout.php?page=wallet');
         }
       }
     } else throw new RuntimeException('Thao tác quản trị không hợp lệ.');
     $conn->commit();bao_flash('success','Cập nhật giao dịch thành công.');bao_redirect('admin-orders');
   } catch(Throwable $e){$conn->rollback();throw $e;}
 }
 $adminOrders=$conn->query("SELECT o.id,o.buyer_id,u.fullname AS buyer,o.total_amount,o.order_status,o.payment_status,o.payment_method,o.created_at FROM orders o JOIN users u ON u.id=o.buyer_id ORDER BY o.id DESC LIMIT 150")->fetch_all(MYSQLI_ASSOC);
 $reviewTrades=$conn->query("SELECT b.id,b.created_at,s.fullname AS sender,r.fullname AS receiver,o.title AS offered_title,p.title AS requested_title
   FROM barter_requests b JOIN users s ON s.id=b.sender_id JOIN users r ON r.id=b.receiver_id
   JOIN products o ON o.id=b.offered_product_id JOIN products p ON p.id=b.requested_product_id
   WHERE b.status='review' ORDER BY b.id DESC LIMIT 150")->fetch_all(MYSQLI_ASSOC);
} catch(Throwable $e){error_log('Admin orders: '.$e->getMessage());$adminOrderError=$e instanceof RuntimeException?$e->getMessage():'Không tải được danh sách. Kiểm tra migrations 001,002,004.';}
