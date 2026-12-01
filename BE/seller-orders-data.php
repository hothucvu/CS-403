<?php
require_once __DIR__ . '/bao-helpers.php';
$userId=bao_require_login();
$sellerSales=[];$sellerError='';
try {
    $stmt=$conn->prepare('SELECT o.id AS order_id,oi.product_id,p.title,p.image_url,
          oi.price,o.order_status,o.payment_status,o.created_at,
          buyer.fullname AS buyer_name,o.shipping_address
      FROM order_items oi
      JOIN products p ON p.id=oi.product_id
      JOIN orders o ON o.id=oi.order_id
      JOIN users buyer ON buyer.id=o.buyer_id
      WHERE p.user_id=? ORDER BY o.id DESC,oi.id DESC LIMIT 150');
    $stmt->bind_param('i',$userId);$stmt->execute();
    $sellerSales=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);$stmt->close();
} catch(Throwable $e) {error_log('Seller sales: '.$e->getMessage());$sellerError='Không tải được các đơn bán.';}
