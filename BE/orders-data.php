<?php
require_once __DIR__ . '/bao-helpers.php';
$userId=bao_require_login();
$orderError='';$orderList=[];$saleOrders=[];$tradeOrders=[];$listingRows=[];$orderDetail=null;$orderItems=[];$orderSellerView=false;
$selectedOrdersFilter=(string)($_GET['filter']??'all');
if(!in_array($selectedOrdersFilter,['all','buy','sell','barter','listings'],true))$selectedOrdersFilter='all';
try {
    if($pageToLoad==='pages/order-detail.php') {
        $id=bao_int($_GET['id']??null);
        if(!$id){$orderError='Mã đơn hàng không hợp lệ.';http_response_code(400);}
        else {
            $s=$conn->prepare('SELECT o.* FROM orders o WHERE o.id=? AND
               (o.buyer_id=? OR EXISTS (SELECT 1 FROM order_items i JOIN products p ON p.id=i.product_id WHERE i.order_id=o.id AND p.user_id=?)) LIMIT 1');
            $s->bind_param('iii',$id,$userId,$userId);$s->execute();$orderDetail=$s->get_result()->fetch_assoc();$s->close();
            if(!$orderDetail){http_response_code(404);$orderError='Bạn không có quyền xem đơn này.';}
            else {
                $orderSellerView=(int)$orderDetail['buyer_id']!==$userId;
                if($orderSellerView){
                    $s=$conn->prepare('SELECT i.price,p.title,p.image_url,p.id AS product_id FROM order_items i JOIN products p ON p.id=i.product_id WHERE i.order_id=? AND p.user_id=? ORDER BY i.id');
                    $s->bind_param('ii',$id,$userId);
                } else {
                    $s=$conn->prepare('SELECT i.price,p.title,p.image_url,p.id AS product_id FROM order_items i JOIN products p ON p.id=i.product_id WHERE i.order_id=? ORDER BY i.id');
                    $s->bind_param('i',$id);
                }
                $s->execute();$orderItems=$s->get_result()->fetch_all(MYSQLI_ASSOC);$s->close();
            }
        }
    } else {
        if(in_array($selectedOrdersFilter,['all','buy'],true)) {
            $s=$conn->prepare('SELECT id,total_amount,payment_status,payment_method,order_status,created_at FROM orders WHERE buyer_id=? ORDER BY id DESC LIMIT 100');
            $s->bind_param('i',$userId);$s->execute();$orderList=$s->get_result()->fetch_all(MYSQLI_ASSOC);$s->close();
        }
        if(in_array($selectedOrdersFilter,['all','sell'],true)) {
            $s=$conn->prepare('SELECT o.id,o.order_status,o.payment_status,o.created_at,u.fullname AS buyer,
              SUM(oi.price) AS seller_total,COUNT(oi.id) AS item_count FROM orders o
              JOIN order_items oi ON oi.order_id=o.id JOIN products p ON p.id=oi.product_id
              JOIN users u ON u.id=o.buyer_id WHERE p.user_id=? GROUP BY o.id,o.order_status,o.payment_status,o.created_at,u.fullname ORDER BY o.id DESC LIMIT 100');
            $s->bind_param('i',$userId);$s->execute();$saleOrders=$s->get_result()->fetch_all(MYSQLI_ASSOC);$s->close();
        }
        if(in_array($selectedOrdersFilter,['all','barter'],true)) {
            $s=$conn->prepare('SELECT b.id,b.status,b.created_at,o.title AS offered_title,r.title AS requested_title,
             us.fullname AS sender_name,ur.fullname AS receiver_name FROM barter_requests b
             JOIN products o ON o.id=b.offered_product_id JOIN products r ON r.id=b.requested_product_id
             JOIN users us ON us.id=b.sender_id JOIN users ur ON ur.id=b.receiver_id
             WHERE b.sender_id=? OR b.receiver_id=? ORDER BY b.id DESC LIMIT 100');
            $s->bind_param('ii',$userId,$userId);$s->execute();$tradeOrders=$s->get_result()->fetch_all(MYSQLI_ASSOC);$s->close();
        }
        if($selectedOrdersFilter==='listings') {
            $s=$conn->prepare('SELECT p.id,p.title,p.price,p.image_url,p.status,p.moderation_status,p.transaction_type,p.created_at,
              (EXISTS(SELECT 1 FROM order_items oi WHERE oi.product_id=p.id) OR EXISTS(SELECT 1 FROM barter_requests b WHERE b.offered_product_id=p.id OR b.requested_product_id=p.id)) AS has_history
              FROM products p WHERE p.user_id=? ORDER BY p.id DESC LIMIT 100');
            $s->bind_param('i',$userId);$s->execute();$listingRows=$s->get_result()->fetch_all(MYSQLI_ASSOC);$s->close();
        }
    }
} catch(Throwable $e){error_log('Orders: '.$e->getMessage());$orderError='Không tải được giao dịch. Kiểm tra migrations 001 và 004.';}
