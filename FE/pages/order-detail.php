<?php $flash=bao_pull_flash();$sum=(float)array_sum(array_map(fn($item)=>(float)$item['price'],$orderItems)); ?>
<link rel="stylesheet" href="./assets/css/bao.css">
<section class="bao-page"><div class="bao-page-heading"><div><p class="bao-eyebrow">REUSE / ĐƠN HÀNG</p><h1>Chi tiết đơn hàng</h1></div><a class="bao-link" href="layout.php?page=my-orders">← Đơn hàng</a></div>
<?php if($flash):?><p class="bao-alert"><?=e($flash['message'])?></p><?php endif;?>
<?php if($orderError):?><p class="bao-alert bao-error"><?=e($orderError)?></p><?php endif;?>
<?php if($orderDetail):?><div class="bao-two-col"><div class="bao-panel"><h2>Đơn #<?=(int)$orderDetail['id']?></h2>
<p><strong>Vai trò:</strong> <?=$orderSellerView?'Người bán':'Người mua'?></p>
<p><strong>Trạng thái:</strong> <?=e($orderDetail['order_status'])?></p>
<p><strong>Thanh toán:</strong> <?=e($orderDetail['payment_status'])?> (<?=e($orderDetail['payment_method'])?>)</p>
<p><strong>Ngày đặt:</strong> <?=e($orderDetail['created_at'])?></p>
<p><strong>Địa chỉ giao hàng:</strong> <?=nl2br(e($orderDetail['shipping_address']))?></p></div>
<div class="bao-panel"><h2>Sản phẩm <?=$orderSellerView?'bạn bán':'trong đơn'?></h2>
<?php foreach($orderItems as $item):?><div class="bao-order-line"><a href="layout.php?page=product-detail&amp;id=<?=(int)$item['product_id']?>"><?=e($item['title'])?></a><strong><?=bao_money((float)$item['price'])?></strong></div><?php endforeach;?>
<div class="bao-total"><span><?=$orderSellerView?'Tổng phần của bạn':'Tổng cộng'?></span><strong><?=bao_money($sum)?></strong></div>
<p class="bao-muted">Trạng thái giao hàng và điểm thưởng sẽ cập nhật sau khi Admin hoàn tất đơn.</p></div></div><?php endif;?></section>
