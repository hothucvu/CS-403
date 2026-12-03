<?php $flash=bao_pull_flash(); ?>
<link rel="stylesheet" href="./assets/css/bao.css"><section class="bao-page">
<div class="bao-page-heading"><div><p class="bao-eyebrow">REUSE / ADMIN</p><h1>Quản lý giao dịch</h1><p>Kiểm tra đơn mua bán và duyệt trao đổi khi cả hai bên đã đồng ý.</p></div><a class="bao-link" href="layout.php?page=admin-products">Duyệt tin đăng →</a></div>
<?php if($flash):?><p class="bao-alert"><?=e($flash['message'])?></p><?php endif;?>
<?php if($adminOrderError):?><p class="bao-alert bao-error"><?=e($adminOrderError)?></p><?php endif;?>
<div class="bao-panel"><h2>Trao đổi chờ Admin duyệt (<?=count($reviewTrades)?>)</h2>
<?php if(!$reviewTrades):?><p>Chưa có giao dịch trao đổi đang chờ duyệt.</p><?php endif;?>
<div class="bao-table-wrap"><table class="bao-table"><thead><tr><th>Yêu cầu</th><th>Hai bên</th><th>Sản phẩm</th><th>Thao tác</th></tr></thead><tbody>
<?php foreach($reviewTrades as $b):?><tr><td>#<?=(int)$b['id']?> · <?=e($b['created_at'])?></td>
<td><?=e($b['sender'])?> ↔ <?=e($b['receiver'])?></td><td><?=e($b['offered_title'])?> ↔ <?=e($b['requested_title'])?></td>
<td><form class="bao-inline" method="post" action="layout.php?page=admin-orders"><input type="hidden" name="csrf_token" value="<?=e($_SESSION['csrf_token'])?>"><input type="hidden" name="request_id" value="<?=(int)$b['id']?>"><button name="admin_action" value="barter_approve" onclick="return confirm('Đã kiểm tra và duyệt hoàn tất trao đổi này?')">Duyệt hoàn tất</button></form>
<form class="bao-inline" method="post" action="layout.php?page=admin-orders"><input type="hidden" name="csrf_token" value="<?=e($_SESSION['csrf_token'])?>"><input type="hidden" name="request_id" value="<?=(int)$b['id']?>"><button name="admin_action" value="barter_reject" onclick="return confirm('Từ chối giao dịch trao đổi?')">Từ chối</button></form></td></tr><?php endforeach;?></tbody></table></div></div>
<div class="bao-panel"><h2>Đơn mua bán</h2>
<?php if(!$adminOrders):?><p>Chưa có đơn hàng.</p><?php endif;?>
<div class="bao-table-wrap"><table class="bao-table"><thead><tr><th>Đơn</th><th>Người mua</th><th>Tổng tiền</th><th>Giao hàng</th><th>Thanh toán</th><th>Thao tác</th></tr></thead><tbody>
<?php foreach($adminOrders as $order):?><tr><td>#<?=(int)$order['id']?></td><td><?=e($order['buyer'])?></td><td><?=bao_money((float)$order['total_amount'])?></td><td><?=e($order['order_status'])?></td><td><?=e($order['payment_status'])?></td><td>
<?php $next=['pending'=>['shipping'=>'Đang giao','cancelled'=>'Hủy'],'shipping'=>['completed'=>'Hoàn tất','cancelled'=>'Hủy']];?>
<?php foreach(($next[$order['order_status']]??[]) as $status=>$label):?>
<?php if ($status==='cancelled' && $order['payment_status']==='paid')continue;?>
<form class="bao-inline" method="post" action="layout.php?page=admin-orders"><input type="hidden" name="csrf_token" value="<?=e($_SESSION['csrf_token'])?>"><input type="hidden" name="order_id" value="<?=(int)$order['id']?>"><input type="hidden" name="admin_action" value="status"><input type="hidden" name="order_status" value="<?=e($status)?>"><button type="submit" <?=($status==='completed'&&$order['payment_status']!=='paid')?'disabled title="Cần ghi nhận COD trước"':''?>><?=e($label)?></button></form>
<?php endforeach;?>
<?php if($order['payment_status']==='pending' && $order['order_status']!=='cancelled'):?><form class="bao-inline" method="post" action="layout.php?page=admin-orders"><input type="hidden" name="csrf_token" value="<?=e($_SESSION['csrf_token'])?>"><input type="hidden" name="order_id" value="<?=(int)$order['id']?>"><input type="hidden" name="admin_action" value="payment"><button type="submit">COD đã thu (demo)</button></form><?php endif;?>
</td></tr><?php endforeach;?></tbody></table></div></div></section>
