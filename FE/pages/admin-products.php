<?php $flash=bao_pull_flash(); ?>
<link rel="stylesheet" href="./assets/css/bao.css">
<section class="bao-page">
<div class="bao-page-heading"><div><p class="bao-eyebrow">REUSE / KIỂM DUYỆT</p><h1>Duyệt sản phẩm</h1>
<p>Kiểm tra hình ảnh, mô tả và chi tiết trước khi phê duyệt. Admin không sửa tin đăng của người khác.</p></div>
<a class="bao-link" href="layout.php?page=admin-orders">← Quản lý giao dịch</a></div>
<?php if($flash):?><p class="bao-alert"><?=e($flash['message'])?></p><?php endif;?>
<?php if($adminProductError):?><p class="bao-alert bao-error"><?=e($adminProductError)?></p><?php endif;?>
<div class="bao-panel"><h2>Tin đăng đang chờ duyệt</h2>
<?php if(!$adminProducts):?><p>Không có tin đăng đang chờ duyệt.</p><?php endif; ?>
<div class="bao-table-wrap"><table class="bao-table"><thead><tr><th>Sản phẩm</th><th>Người đăng</th><th>Giá</th><th>Thông tin</th><th>Thao tác</th></tr></thead><tbody>
<?php foreach($adminProducts as $p):?><tr><td><img src="<?=e(bao_image_src((string)$p['image_url']))?>" alt="" style="width:76px;height:66px;object-fit:cover;border-radius:8px"> <strong><?=e($p['title'])?></strong></td>
<td><?=e($p['seller'])?></td><td><?=bao_money((float)$p['price'])?></td>
<td><?=e($p['category'])?> · <?=e($p['transaction_type'])?><p><?=e(mb_strimwidth((string)$p['description'],0,120,'…','UTF-8'))?></p></td>
<td class="bao-actions"><a class="bao-btn" href="layout.php?page=product-detail&amp;id=<?=(int)$p['id']?>">Xem chi tiết</a>
<form class="bao-inline" method="post" action="layout.php?page=admin-products"><input type="hidden" name="csrf_token" value="<?=e($_SESSION['csrf_token'])?>"><input type="hidden" name="admin_action" value="moderate"><input type="hidden" name="product_id" value="<?=(int)$p['id']?>"><input type="hidden" name="decision" value="approved"><button type="submit" onclick="return confirm('Bạn đã xem chi tiết và muốn duyệt sản phẩm này?')">Duyệt</button></form>
<form class="bao-inline" method="post" action="layout.php?page=admin-products"><input type="hidden" name="csrf_token" value="<?=e($_SESSION['csrf_token'])?>"><input type="hidden" name="admin_action" value="moderate"><input type="hidden" name="product_id" value="<?=(int)$p['id']?>"><input type="hidden" name="decision" value="rejected"><button type="submit" onclick="return confirm('Từ chối sản phẩm này?')">Từ chối</button></form></td></tr><?php endforeach;?>
</tbody></table></div></div></section>
