<?php
$flash=bao_pull_flash();
$orderStatusText=[];
foreach(['pending','shipping','completed','cancelled'] as $key)$orderStatusText[$key]=__('orders.st_'.$key);
$paymentText=['pending'=>__('orders.pay_pending'),'paid'=>__('orders.pay_paid')];
$money=static fn(float $value):string=>reuse_number($value).' '.__('common.currency');
$next=[
  'pending'=>['shipping'=>__('orders.st_shipping'),'cancelled'=>__('admin.cancel')],
  'shipping'=>['completed'=>__('orders.st_completed'),'cancelled'=>__('admin.cancel')],
];
?>
<link rel="stylesheet" href="./assets/css/bao.css"><section class="bao-page">
<div class="bao-page-heading"><div><p class="bao-eyebrow"><?php _e('admin.eyebrow'); ?></p><h1><?php _e('adminorders.title'); ?></h1><p><?php _e('adminorders.subtitle'); ?></p></div><a class="bao-link" href="layout.php?page=admin-products"><?php _e('adminorders.products_link'); ?> →</a></div>
<?php if($flash):?><p class="bao-alert"><?=e($flash['message'])?></p><?php endif;?>
<?php if($adminOrderError):?><p class="bao-alert bao-error"><?=e($adminOrderError)?></p><?php endif;?>

<div class="bao-panel"><h2><?php _e('adminorders.review_title',['n'=>count($reviewTrades)]); ?></h2>
<?php if(!$reviewTrades):?><p><?php _e('adminorders.review_empty'); ?></p><?php endif;?>
<div class="bao-table-wrap"><table class="bao-table"><thead><tr><th><?php _e('adminorders.col_request'); ?></th><th><?php _e('adminorders.col_parties'); ?></th><th><?php _e('adminorders.col_items'); ?></th><th><?php _e('adminorders.col_actions'); ?></th></tr></thead><tbody>
<?php foreach($reviewTrades as $b):?><tr><td>#<?=(int)$b['id']?> · <?=e($b['created_at'])?></td>
<td><?=e($b['sender'])?> ↔ <?=e($b['receiver'])?></td><td><?=e($b['offered_title'])?> ↔ <?=e($b['requested_title'])?></td>
<td><form class="bao-inline" method="post" action="layout.php?page=admin-orders"><input type="hidden" name="csrf_token" value="<?=e($_SESSION['csrf_token'])?>"><input type="hidden" name="request_id" value="<?=(int)$b['id']?>"><button name="admin_action" value="barter_approve" onclick="return confirm(<?=e(json_encode(__('adminorders.confirm_approve')))?>)"><?php _e('adminorders.approve'); ?></button></form>
<form class="bao-inline" method="post" action="layout.php?page=admin-orders"><input type="hidden" name="csrf_token" value="<?=e($_SESSION['csrf_token'])?>"><input type="hidden" name="request_id" value="<?=(int)$b['id']?>"><button name="admin_action" value="barter_reject" onclick="return confirm(<?=e(json_encode(__('adminorders.confirm_reject')))?>)"><?php _e('adminorders.reject'); ?></button></form></td></tr><?php endforeach;?></tbody></table></div></div>

<div class="bao-panel"><h2><?php _e('adminorders.orders_title'); ?></h2>
<?php if(!$adminOrders):?><p><?php _e('adminorders.orders_empty'); ?></p><?php endif;?>
<div class="bao-table-wrap"><table class="bao-table"><thead><tr><th><?php _e('orders.col_order'); ?></th><th><?php _e('adminorders.col_buyer'); ?></th><th><?php _e('orders.col_total'); ?></th><th><?php _e('admin.col_shipping'); ?></th><th><?php _e('adminorders.col_payment'); ?></th><th><?php _e('adminorders.col_actions'); ?></th></tr></thead><tbody>
<?php foreach($adminOrders as $order):?><tr><td>#<?=(int)$order['id']?></td><td><?=e($order['buyer'])?></td><td><?=e($money((float)$order['total_amount']))?></td><td><?=e($orderStatusText[$order['order_status']]??$order['order_status'])?></td><td><?=e($paymentText[$order['payment_status']]??$order['payment_status'])?></td><td>
<?php foreach(($next[$order['order_status']]??[]) as $status=>$label):?>
<?php if ($status==='cancelled' && $order['payment_status']==='paid')continue;?>
<form class="bao-inline" method="post" action="layout.php?page=admin-orders"><input type="hidden" name="csrf_token" value="<?=e($_SESSION['csrf_token'])?>"><input type="hidden" name="order_id" value="<?=(int)$order['id']?>"><input type="hidden" name="admin_action" value="status"><input type="hidden" name="order_status" value="<?=e($status)?>"><button type="submit" <?=($status==='completed'&&$order['payment_status']!=='paid')?'disabled title="'.e(__('adminorders.need_cod')).'"':''?>><?=e($label)?></button></form>
<?php endforeach;?>
<?php if($order['payment_status']==='pending' && $order['order_status']!=='cancelled'):?><form class="bao-inline" method="post" action="layout.php?page=admin-orders"><input type="hidden" name="csrf_token" value="<?=e($_SESSION['csrf_token'])?>"><input type="hidden" name="order_id" value="<?=(int)$order['id']?>"><input type="hidden" name="admin_action" value="payment"><button type="submit"><?php _e('adminorders.mark_paid'); ?></button></form><?php endif;?>
</td></tr><?php endforeach;?></tbody></table></div></div></section>