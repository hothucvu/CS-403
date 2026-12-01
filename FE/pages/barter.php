<?php
// BE/barter-data.php được nạp trong FE/layout.php trước khi hiển thị trang.
require_once __DIR__ . '/../../BE/bao-helpers.php';
$statusLabels = [
    'pending' => 'Chờ phản hồi',
    'accepted' => 'Đã đồng ý',
    'rejected' => 'Đã từ chối',
    'completed' => 'Đã hoàn tất'
];
?>
<link rel="stylesheet" href="./assets/css/barter.css">
<section class="barter-page">
  <div class="barter-head">
    <div>
      <p class="barter-eyebrow">REUSE · SMART TRADE</p>
      <h1>Quản lý trao đổi sản phẩm</h1>
      <p>Theo dõi yêu cầu, xem món hàng và trò chuyện với người trao đổi.</p>
    </div>
    <a href="layout.php?page=notifications">🔔 Xem thông báo</a>
  </div>

  <?php if($barterNotice):?><p role="status" class="barter-message barter-ok"><?=e($barterNotice)?></p><?php endif; ?>
  <?php if($barterError):?><p role="alert" class="barter-message barter-err"><?=e($barterError)?></p><?php endif; ?>

  <div class="barter-box">
    <h2>Gửi yêu cầu trao đổi mới</h2>
    <?php if (!$myBarterProducts): ?>
      <p>Bạn chưa có sản phẩm được duyệt để trao đổi. Hãy đăng sản phẩm với hình thức "Trao đổi" hoặc "Cả hai".</p>
      <a class="barter-btn barter-link-btn" href="layout.php?page=create-product">Đăng sản phẩm</a>
    <?php elseif (!$otherBarterProducts): ?>
      <p>Chưa có món hàng của người khác sẵn sàng trao đổi.</p>
    <?php else: ?>
      <form method="post" action="layout.php?page=barter" class="barter-form">
        <input type="hidden" name="csrf_token" value="<?=e($_SESSION['csrf_token'])?>">
        <input type="hidden" name="barter_action" value="create">
        <label for="offered_product_id">Sản phẩm của bạn đem đổi</label>
        <select id="offered_product_id" name="offered_product_id" required>
          <option value="">-- Chọn món của bạn --</option>
          <?php foreach($myBarterProducts as $p):?><option value="<?=(int)$p['id']?>"><?=e($p['title'])?> · <?=bao_money((float)$p['price'])?></option><?php endforeach;?>
        </select>
        <label for="requested_product_id">Sản phẩm bạn muốn nhận</label>
        <select id="requested_product_id" name="requested_product_id" required>
          <option value="">-- Chọn món muốn đổi --</option>
          <?php foreach($otherBarterProducts as $p):?><option value="<?=(int)$p['id']?>"><?=e($p['title'])?> · <?=e($p['owner_name'])?></option><?php endforeach;?>
        </select>
        <button class="barter-btn" type="submit">Gửi đề xuất trao đổi</button>
      </form>
    <?php endif; ?>
    <p class="barter-hint">Yêu cầu sẽ được gửi thông báo cho chủ sản phẩm. Sau khi đồng ý, hai bên phải xác nhận bàn giao để hoàn tất.</p>
  </div>

  <?php foreach ([['label'=>'Yêu cầu gửi đến bạn','rows'=>$incomingRequests,'incoming'=>true],
                   ['label'=>'Yêu cầu bạn đã gửi','rows'=>$outgoingRequests,'incoming'=>false]] as $group):?>
  <div class="barter-box">
    <h2><?=e($group['label'])?> (<?=count($group['rows'])?>)</h2>
    <?php if(!$group['rows']):?><p>Chưa có yêu cầu nào trong mục này.</p><?php else:?>
    <div class="barter-table-scroll">
      <table class="barter-table">
        <thead><tr><th>Yêu cầu</th><th>Sản phẩm của người gửi</th><th>Sản phẩm muốn nhận</th><th>Người trao đổi</th><th>Trạng thái</th><th>Thao tác</th></tr></thead>
        <tbody>
        <?php foreach($group['rows'] as $request):?>
         <?php
           $incoming=(bool)$group['incoming'];
           $partnerId=$incoming?(int)$request['sender_id']:(int)$request['receiver_id'];
           $partnerName=$incoming?$request['sender_name']:$request['receiver_name'];
           $status=(string)$request['status'];
         ?>
         <tr>
           <td><strong>#<?=(int)$request['id']?></strong><small><?=e(date('d/m/Y H:i',strtotime($request['created_at'])))?></small></td>
           <td><div class="barter-product-cell">
             <img src="<?=e(bao_image_src((string)$request['offered_image']))?>" alt="">
             <div><strong><?=e($request['offered_title'])?></strong>
               <a href="layout.php?page=product-detail&amp;id=<?=(int)$request['offered_product_id']?>">Xem sản phẩm</a></div>
           </div></td>
           <td><div class="barter-product-cell">
             <img src="<?=e(bao_image_src((string)$request['requested_image']))?>" alt="">
             <div><strong><?=e($request['requested_title'])?></strong>
               <a href="layout.php?page=product-detail&amp;id=<?=(int)$request['requested_product_id']?>">Xem sản phẩm</a></div>
           </div></td>
           <td><strong><?=e($partnerName)?></strong><a class="barter-text-link" href="layout.php?page=public-profile&amp;id=<?=$partnerId?>">Xem hồ sơ</a></td>
           <td><span class="barter-status status-<?=e($status)?>"><?=e($statusLabels[$status]??$status)?></span>
           <?php if($status==='accepted'):?>
             <small>Gửi: <?=((int)$request['sender_confirmed'])?'Đã xác nhận':'Chưa xác nhận'?></small>
             <small>Nhận: <?=((int)$request['receiver_confirmed'])?'Đã xác nhận':'Chưa xác nhận'?></small>
           <?php endif;?></td>
           <td><div class="barter-row-actions">
             <a href="layout.php?page=barter-detail&amp;id=<?=(int)$request['id']?>" class="barter-btn barter-link-btn">Chi tiết</a>
             <a href="layout.php?page=barter-detail&amp;id=<?=(int)$request['id']?>#chat" class="barter-btn barter-btn-outline barter-link-btn">Trò chuyện</a>
             <?php if($incoming && $status==='pending'):?>
               <form method="post" action="layout.php?page=barter">
                 <input type="hidden" name="csrf_token" value="<?=e($_SESSION['csrf_token'])?>">
                 <input type="hidden" name="request_id" value="<?=(int)$request['id']?>">
                 <button type="submit" name="barter_action" value="accept" class="barter-btn">Đồng ý</button>
               </form>
               <form method="post" action="layout.php?page=barter">
                 <input type="hidden" name="csrf_token" value="<?=e($_SESSION['csrf_token'])?>">
                 <input type="hidden" name="request_id" value="<?=(int)$request['id']?>">
                 <button type="submit" name="barter_action" value="reject" class="barter-btn barter-btn-light">Từ chối</button>
               </form>
             <?php endif;?>
             <?php if($status==='accepted' && !((int)($incoming?$request['receiver_confirmed']:$request['sender_confirmed']))):?>
               <form method="post" action="layout.php?page=barter">
                 <input type="hidden" name="csrf_token" value="<?=e($_SESSION['csrf_token'])?>">
                 <input type="hidden" name="request_id" value="<?=(int)$request['id']?>">
                 <button type="submit" name="barter_action" value="confirm" class="barter-btn">Đã bàn giao</button>
               </form>
             <?php endif;?>
           </div></td>
         </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>
  <?php endforeach;?>
</section>
