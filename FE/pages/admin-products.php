<?php
$flash=bao_pull_flash();
$typeText=['sell'=>__('detail.type_sell'),'barter'=>__('detail.type_barter'),'both'=>__('detail.type_both')];
$money=static fn(float $value):string=>reuse_number($value).' '.__('common.currency');
?>
<link rel="stylesheet" href="./assets/css/bao.css">
<section class="bao-page">
<div class="bao-page-heading"><div><p class="bao-eyebrow"><?php _e('adminprod.eyebrow'); ?></p><h1><?php _e('adminprod.title'); ?></h1>
<p><?php _e('adminprod.subtitle'); ?></p></div>
<a class="bao-link" href="layout.php?page=admin-orders">← <?php _e('adminprod.back'); ?></a></div>
<?php if($flash):?><p class="bao-alert"><?=e($flash['message'])?></p><?php endif;?>
<?php if($adminProductError):?><p class="bao-alert bao-error"><?=e($adminProductError)?></p><?php endif;?>
<div class="bao-panel"><h2><?php _e('adminprod.pending_title'); ?></h2>
<?php if(!$adminProducts):?><p><?php _e('adminprod.pending_empty'); ?></p><?php endif; ?>
<div class="bao-table-wrap"><table class="bao-table"><thead><tr><th><?php _e('adminprod.col_product'); ?></th><th><?php _e('adminprod.col_seller'); ?></th><th><?php _e('adminprod.col_price'); ?></th><th><?php _e('adminprod.col_info'); ?></th><th><?php _e('adminorders.col_actions'); ?></th></tr></thead><tbody>
<?php foreach($adminProducts as $p):?><tr><td><img src="<?=e(bao_image_src((string)$p['image_url']))?>" alt="" style="width:76px;height:66px;object-fit:cover;border-radius:8px"> <strong><?=e($p['title'])?></strong></td>
<td><?=e($p['seller'])?></td><td><?=e($money((float)$p['price']))?></td>
<td><?=e($p['category'])?> · <?=e($typeText[$p['transaction_type']]??$p['transaction_type'])?><p><?=e(mb_strimwidth((string)$p['description'],0,120,'…','UTF-8'))?></p></td>
<td class="bao-actions"><a class="bao-btn" href="layout.php?page=product-detail&amp;id=<?=(int)$p['id']?>"><?php _e('adminprod.view'); ?></a>
<form class="bao-inline" method="post" action="layout.php?page=admin-products"><input type="hidden" name="csrf_token" value="<?=e($_SESSION['csrf_token'])?>"><input type="hidden" name="admin_action" value="moderate"><input type="hidden" name="product_id" value="<?=(int)$p['id']?>"><input type="hidden" name="decision" value="approved"><button type="submit" onclick="return confirm(<?=e(json_encode(__('adminprod.confirm_approve')))?>)"><?php _e('adminprod.approve'); ?></button></form>
<form class="bao-inline" method="post" action="layout.php?page=admin-products"><input type="hidden" name="csrf_token" value="<?=e($_SESSION['csrf_token'])?>"><input type="hidden" name="admin_action" value="moderate"><input type="hidden" name="product_id" value="<?=(int)$p['id']?>"><input type="hidden" name="decision" value="rejected"><button type="submit" onclick="return confirm(<?=e(json_encode(__('adminprod.confirm_reject')))?>)"><?php _e('adminprod.reject'); ?></button></form></td></tr><?php endforeach;?>
</tbody></table></div></div></section>