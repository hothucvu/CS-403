<link rel="stylesheet" href="./assets/css/notifications.css">
<section class="reuse-extra-page">
 <div class="reuse-extra-header"><div><p class="reuse-subtitle">REUSE / BÁN HÀNG</p><h1>Đơn bán của tôi</h1>
 <p>Theo dõi những sản phẩm có người mua. Trạng thái đơn do Admin cập nhật.</p></div>
 <a class="reuse-btn-light" href="layout.php?page=my-products">Tin đăng của tôi</a></div>
 <?php if($sellerError):?><p class="reuse-error"><?=e($sellerError)?></p><?php endif; ?>
 <div class="reuse-panel reuse-table-scroll"><table class="reuse-data-table">
 <thead><tr><th>Đơn hàng</th><th>Sản phẩm</th><th>Người mua</th><th>Ngày mua</th><th>Giá</th><th>Trạng thái</th></tr></thead><tbody>
 <?php foreach($sellerSales as $sale): ?><tr id="order-<?=(int)$sale['order_id']?>">
 <td>#<?=(int)$sale['order_id']?></td><td><a href="layout.php?page=product-detail&amp;id=<?=(int)$sale['product_id']?>"><?=e($sale['title'])?></a></td>
 <td><?=e($sale['buyer_name'])?></td><td><?=e(date('d/m/Y H:i',strtotime($sale['created_at'])))?></td>
 <td><?=number_format((float)$sale['price'],0,',','.')?> đ</td>
 <td><?=e($sale['order_status'])?> / <?=e($sale['payment_status'])?></td></tr><?php endforeach; ?>
 </tbody></table><?php if(!$sellerSales):?><p>Chưa có đơn mua nào cho sản phẩm của bạn.</p><?php endif;?></div>
</section>
