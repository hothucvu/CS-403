<?php $labels=['pending'=>'Chờ chủ sản phẩm','accepted'=>'Đã chấp nhận · Chờ hai bên xác nhận','review'=>'Chờ Admin duyệt','rejected'=>'Đã từ chối','completed'=>'Trao đổi thành công']; ?>
<link rel="stylesheet" href="./assets/css/barter.css"><link rel="stylesheet" href="./assets/css/notifications.css">
<section class="barter-page">
<div class="barter-head"><div><p class="barter-eyebrow">REUSE / TRAO ĐỔI</p><h1>Trao đổi sản phẩm</h1><p>Chọn món bạn sở hữu, kiểm tra thông tin rồi gửi yêu cầu cho người khác.</p></div><a href="layout.php?page=my-orders&amp;filter=barter">Danh sách trao đổi →</a></div>
<?php if($barterError):?><p class="barter-message barter-err" role="alert"><?=e($barterError)?></p><?php endif; ?>
<?php if($barterNotice):?><p class="barter-message barter-ok" role="status"><?=e($barterNotice)?></p><?php endif; ?>
<div class="barter-box"><h2>Tạo yêu cầu trao đổi</h2>
<?php if (!$myBarterProducts):?><p>Bạn cần có ít nhất một sản phẩm do chính tài khoản này đăng, được duyệt và cho phép trao đổi.</p><a class="barter-btn" href="layout.php?page=create-product">+ Đăng sản phẩm</a>
<?php elseif (!$otherBarterProducts):?><p>Chưa có sản phẩm khác phù hợp để trao đổi.</p>
<?php else:?>
<form class="barter-form" action="layout.php?page=barter" method="post">
<input type="hidden" name="csrf_token" value="<?=e($_SESSION['csrf_token'])?>"><input type="hidden" name="barter_action" value="create">
<label for="offered_product_id">1. Sản phẩm của bạn mang đi trao đổi</label>
<select required id="offered_product_id" name="offered_product_id"><option value="">-- Chọn món đồ của bạn --</option>
<?php foreach($myBarterProducts as $p):?><option value="<?=(int)$p['id']?>" data-image="<?=e(bao_image_src((string)$p['image_url']))?>" data-title="<?=e($p['title'])?>" data-price="<?=(float)$p['price']?>" data-description="<?=e($p['description'])?>" data-condition="<?=(int)$p['condition_percent']?>"><?=e($p['title'])?> · <?=bao_money((float)$p['price'])?></option><?php endforeach;?>
</select><div class="reuse-product-preview" id="offered-preview" hidden></div>
<label for="requested_product_id">2. Sản phẩm bạn muốn nhận của tài khoản khác</label>
<select required id="requested_product_id" name="requested_product_id"><option value="">-- Chọn sản phẩm muốn nhận --</option>
<?php foreach($otherBarterProducts as $p):?><option value="<?=(int)$p['id']?>" data-image="<?=e(bao_image_src((string)$p['image_url']))?>" data-title="<?=e($p['title'])?>" data-price="<?=(float)$p['price']?>" data-description="<?=e($p['description'])?>" data-owner="<?=e($p['owner_name'])?>" data-condition="<?=(int)$p['condition_percent']?>" <?=((int)($_GET['requested']??0)===(int)$p['id'])?'selected':''?>><?=e($p['title'])?> · <?=e($p['owner_name'])?></option><?php endforeach;?>
</select><div class="reuse-product-preview" id="requested-preview" hidden></div>
<button class="barter-btn" type="submit">Gửi yêu cầu trao đổi</button>
</form>
<?php endif;?>
<p class="barter-hint">Chủ sản phẩm phải chấp nhận, sau đó cả hai xác nhận. Admin duyệt trước khi hai món hàng được đánh dấu đã trao đổi. Điểm sẽ được cộng sau khi hoàn tất.</p></div>
<div class="barter-cols">
<?php foreach([['title'=>'Yêu cầu gửi đến bạn','rows'=>$incomingRequests,'incoming'=>true],['title'=>'Yêu cầu bạn đã gửi','rows'=>$outgoingRequests,'incoming'=>false]] as $section):?>
<div class="barter-box"><h2><?=e($section['title'])?> (<?=count($section['rows'])?>)</h2>
<?php if(!$section['rows']):?><p>Chưa có yêu cầu.</p><?php endif;?>
<?php foreach($section['rows'] as $b):?>
<article class="barter-request"><p><strong><?=e($b['offered_title'])?></strong> ↔ <strong><?=e($b['requested_title'])?></strong></p>
<p><?=e($section['incoming']?$b['sender_name']:$b['receiver_name'])?></p>
<span class="barter-status"><?=e($labels[$b['status']]??$b['status'])?></span>
<div class="barter-actions"><a class="barter-btn" href="layout.php?page=barter-detail&amp;id=<?=(int)$b['id']?>">Xem chi tiết / Chat</a>
<?php if($section['incoming']&&$b['status']==='pending'):?>
<?php foreach(['accept'=>'Đồng ý','reject'=>'Từ chối'] as $value=>$caption):?>
<form method="post" action="layout.php?page=barter"><input type="hidden" name="csrf_token" value="<?=e($_SESSION['csrf_token'])?>"><input type="hidden" name="request_id" value="<?=(int)$b['id']?>"><button class="barter-btn <?=$value==='reject'?'barter-btn-light':''?>" name="barter_action" value="<?=e($value)?>" type="submit"><?=e($caption)?></button></form>
<?php endforeach;endif;?>
<?php if($b['status']==='accepted' && !(int)$b[$section['incoming']?'receiver_confirmed':'sender_confirmed']):?>
<form action="layout.php?page=barter" method="post"><input type="hidden" name="csrf_token" value="<?=e($_SESSION['csrf_token'])?>"><input type="hidden" name="request_id" value="<?=(int)$b['id']?>"><button class="barter-btn" name="barter_action" value="confirm" type="submit">Tôi đồng ý trao đổi</button></form>
<?php endif;?></div>
<?php if($b['status']==='accepted'):?><p class="barter-hint">Bên gửi: <?=(int)$b['sender_confirmed']?'Đã xác nhận':'Chờ xác nhận'?> · Bên nhận: <?=(int)$b['receiver_confirmed']?'Đã xác nhận':'Chờ xác nhận'?></p><?php endif;?>
</article><?php endforeach;?></div><?php endforeach;?></div>
<script src="./assets/js/barter-preview.js" defer></script>
</section>
