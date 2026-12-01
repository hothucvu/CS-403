<link rel="stylesheet" href="./assets/css/notifications.css">
<section class="reuse-extra-page">
 <div class="reuse-extra-header"><div><p class="reuse-subtitle">REUSE / CỘNG ĐỒNG</p><h1>Thông tin người trao đổi</h1>
 <p>Hồ sơ công khai, không hiển thị địa chỉ, số điện thoại hoặc email riêng tư.</p></div>
 <a class="reuse-btn-light" href="layout.php?page=barter">← Danh sách trao đổi</a></div>
 <?php if($publicProfileError):?><p class="reuse-error"><?=e($publicProfileError)?></p><?php endif; ?>
 <?php if($publicUser):?>
 <div class="reuse-panel"><h2><?=e($publicUser['fullname'])?></h2>
 <p>Điểm uy tín: <strong><?=(int)$publicUser['reputation_score']?></strong></p>
 <p>Tham gia: <?=e(date('d/m/Y',strtotime($publicUser['created_at'])))?></p>
 <h3>Tin đăng đang hiển thị</h3>
 <?php if(!$publicProducts):?><p>Chưa có tin đăng công khai.</p><?php endif; ?>
 <div class="reuse-profile-products">
 <?php foreach($publicProducts as $p):?>
  <a href="layout.php?page=product-detail&amp;id=<?=(int)$p['id']?>">
   <strong><?=e($p['title'])?></strong><span><?=number_format((float)$p['price'],0,',','.')?> đ</span>
  </a>
 <?php endforeach; ?>
 </div></div><?php endif;?>
</section>
