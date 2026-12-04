<?php $flash=bao_pull_flash();
$orderStatusText=['pending'=>'Chờ xử lý','shipping'=>'Đang giao','completed'=>'Hoàn tất','cancelled'=>'Đã hủy'];
$tradeStatusText=['pending'=>'Chờ phản hồi','accepted'=>'Hai bên xác nhận','review'=>'Chờ Admin duyệt','rejected'=>'Đã từ chối','completed'=>'Đã trao đổi'];
$filters=['all'=>'Tất cả','buy'=>'Đơn mua','sell'=>'Đơn bán','barter'=>'Trao đổi','listings'=>'Tin đăng của tôi'];
?>
<link rel="stylesheet" href="./assets/css/bao.css"><link rel="stylesheet" href="./assets/css/marketplace.css">
<section class="bao-page"><div class="bao-page-heading"><div><p class="bao-eyebrow">REUSE / TÀI KHOẢN</p><h1>Đơn hàng</h1>
<p>Quản lý đơn đã mua, đã bán, trao đổi và tin đăng của chính bạn.</p></div><a class="bao-link" href="layout.php?page=create-product">+ Đăng sản phẩm</a></div>
<?php if($flash):?><p class="bao-alert"><?=e($flash['message'])?></p><?php endif;?>
<?php if($orderError):?><p class="bao-alert bao-error"><?=e($orderError)?></p><?php endif;?>
<nav class="reuse-order-filters" aria-label="Lọc đơn hàng">
<?php foreach($filters as $key=>$value):?><a href="layout.php?page=my-orders&amp;filter=<?=e($key)?>" class="<?=$selectedOrdersFilter===$key?'selected':''?>"><?=e($value)?></a><?php endforeach;?></nav>
<?php if(in_array($selectedOrdersFilter,['all','buy'],true)):?>
<div class="bao-panel"><h2>Đơn tôi đã mua (<?=count($orderList)?>)</h2>
<?php if(!$orderList):?><p>Chưa có đơn mua.</p><?php endif;?>
<div class="bao-table-wrap"><table class="bao-table"><thead><tr><th>Mã đơn</th><th>Ngày</th><th>Tổng tiền</th><th>Trạng thái</th><th>Thanh toán</th><th></th></tr></thead><tbody>
<?php foreach($orderList as $row):?><tr><td>#<?=(int)$row['id']?></td><td><?=e($row['created_at'])?></td><td><?=bao_money((float)$row['total_amount'])?></td><td><?=e($orderStatusText[$row['order_status']]??$row['order_status'])?></td><td><?=e($row['payment_status'])?></td><td><a href="layout.php?page=order-detail&amp;id=<?=(int)$row['id']?>">Chi tiết</a></td></tr><?php endforeach;?></tbody></table></div></div>
<?php endif;?>
<?php if(in_array($selectedOrdersFilter,['all','sell'],true)):?>
<div class="bao-panel"><h2>Đơn tôi đã bán (<?=count($saleOrders)?>)</h2>
<?php if(!$saleOrders):?><p>Chưa có đơn bán.</p><?php endif;?>
<div class="bao-table-wrap"><table class="bao-table"><thead><tr><th>Đơn</th><th>Người mua</th><th>Giá trị phần bán</th><th>Trạng thái</th><th></th></tr></thead><tbody>
<?php foreach($saleOrders as $row):?><tr><td>#<?=(int)$row['id']?></td><td><?=e($row['buyer'])?></td><td><?=bao_money((float)$row['seller_total'])?></td><td><?=e($orderStatusText[$row['order_status']]??$row['order_status'])?></td><td><a href="layout.php?page=order-detail&amp;id=<?=(int)$row['id']?>">Chi tiết</a></td></tr><?php endforeach;?></tbody></table></div></div>
<?php endif;?>
<?php if(in_array($selectedOrdersFilter,['all','barter'],true)):?>
<div class="bao-panel"><h2>Giao dịch trao đổi (<?=count($tradeOrders)?>)</h2>
<?php if(!$tradeOrders):?><p>Chưa có giao dịch trao đổi.</p><?php endif;?>
<div class="bao-table-wrap"><table class="bao-table"><thead><tr><th>Yêu cầu</th><th>Hai sản phẩm</th><th>Trạng thái</th><th></th></tr></thead><tbody>
<?php foreach($tradeOrders as $row):?><tr><td>#<?=(int)$row['id']?> · <?=e($row['created_at'])?></td><td><?=e($row['offered_title'])?> ↔ <?=e($row['requested_title'])?></td><td><?=e($tradeStatusText[$row['status']]??$row['status'])?></td><td><a href="layout.php?page=barter-detail&amp;id=<?=(int)$row['id']?>">Chi tiết / Chat</a></td></tr><?php endforeach;?></tbody></table></div></div>
<?php endif;?>
<?php if($selectedOrdersFilter==='listings'):?>
<div class="bao-panel"><h2>Tin đăng của tôi (<?=count($listingRows)?>)</h2>
<?php if(!$listingRows):?><p>Chưa có tin đăng. <a href="layout.php?page=create-product">Đăng sản phẩm đầu tiên</a></p><?php endif;?>
<div class="mp-listings">
<?php foreach($listingRows as $item):?><article class="mp-listing"><img src="<?=e(bao_image_src((string)$item['image_url']))?>" alt="<?=e($item['title'])?>">
<div class="mp-listing-info"><h2><?=e($item['title'])?></h2><strong><?=bao_money((float)$item['price'])?></strong><p class="mp-hint">Đăng: <?=e($item['created_at'])?> · <?=e($item['moderation_status'])?> · <?=e($item['status'])?></p></div>
<div class="mp-actions"><a class="mp-secondary" href="layout.php?page=product-detail&amp;id=<?=(int)$item['id']?>">Chi tiết</a>
<?php if(in_array($item['status'],['active','hidden'],true)):?><a class="mp-secondary" href="layout.php?page=create-product&amp;id=<?=(int)$item['id']?>">Sửa</a>
<form action="layout.php?page=my-products" method="post"><input type="hidden" name="csrf_token" value="<?=e($_SESSION['csrf_token'])?>"><input type="hidden" name="product_id" value="<?=(int)$item['id']?>"><button class="mp-secondary" name="listing_action" value="<?=$item['status']==='active'?'hide':'activate'?>" type="submit"><?=$item['status']==='active'?'Ẩn':'Hiện'?></button></form>
<?php if(!(int)$item['has_history']):?><form action="layout.php?page=my-products" method="post" onsubmit="return confirm('Xóa vĩnh viễn tin đăng này?')"><input type="hidden" name="csrf_token" value="<?=e($_SESSION['csrf_token'])?>"><input type="hidden" name="product_id" value="<?=(int)$item['id']?>"><button class="mp-danger" type="submit" name="listing_action" value="delete">Xóa</button></form><?php endif;endif;?></div></article><?php endforeach;?></div></div>
<?php endif;?></section>
