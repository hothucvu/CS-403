<?php
$detailStatusLabels=['pending'=>'Chờ phản hồi','accepted'=>'Đã đồng ý','rejected'=>'Từ chối','completed'=>'Hoàn tất'];
?>
<link rel="stylesheet" href="./assets/css/notifications.css">
<section class="reuse-extra-page">
 <div class="reuse-extra-header"><div><p class="reuse-subtitle">REUSE / TRAO ĐỔI</p>
   <h1>Chi tiết yêu cầu #<?=(int)$requestId?></h1><p>Xem sản phẩm, đối tác và trò chuyện trực tiếp trong từng yêu cầu.</p></div>
   <a class="reuse-btn-light" href="layout.php?page=barter">← Danh sách trao đổi</a>
 </div>
 <?php if($barterDetailError):?><p class="reuse-error" role="alert"><?=e($barterDetailError)?></p><?php endif; ?>
 <?php if($barterDetail):?>
 <?php $partnerId=($userId===(int)$barterDetail['sender_id'])?(int)$barterDetail['receiver_id']:(int)$barterDetail['sender_id'];
 $partnerName=($userId===(int)$barterDetail['sender_id'])?$barterDetail['receiver_name']:$barterDetail['sender_name']; ?>
 <div class="reuse-summary-row">
  <span class="reuse-status-tag status-<?=e($barterDetail['status'])?>"><?=e($detailStatusLabels[$barterDetail['status']]??$barterDetail['status'])?></span>
  <span>Tạo lúc <?=e(date('d/m/Y H:i',strtotime($barterDetail['created_at'])))?></span>
 </div>
 <div class="reuse-trade-products">
  <?php foreach ([['id'=>$barterDetail['offered_product_id'],'name'=>$barterDetail['offered_title'],'price'=>$barterDetail['offered_price'],'image'=>$barterDetail['offered_image'],'label'=>'Món mang đi đổi'],['id'=>$barterDetail['requested_product_id'],'name'=>$barterDetail['requested_title'],'price'=>$barterDetail['requested_price'],'image'=>$barterDetail['requested_image'],'label'=>'Món muốn nhận']] as $prod):?>
  <article class="reuse-panel reuse-trade-product"><span class="reuse-subtitle"><?=e($prod['label'])?></span>
   <img src="<?=e(bao_image_src((string)$prod['image']))?>" alt="<?=e($prod['name'])?>">
   <h2><?=e($prod['name'])?></h2><p><?=bao_money((float)$prod['price'])?></p>
   <a class="reuse-btn-light" href="layout.php?page=product-detail&amp;id=<?=(int)$prod['id']?>">Xem thông tin sản phẩm</a>
  </article>
  <?php endforeach;?>
 </div>
 <div class="reuse-panel">
  <h2>Người trao đổi với bạn</h2>
  <p><strong><?=e($partnerName)?></strong></p>
  <p>Đây là hồ sơ công khai, không hiển thị email hoặc địa chỉ cá nhân.</p>
  <a class="reuse-btn" href="layout.php?page=public-profile&amp;id=<?=$partnerId?>">Xem thông tin người trao đổi</a>
 </div>
 <div class="reuse-panel" id="chat">
  <h2>Trò chuyện về yêu cầu #<?=(int)$barterDetail['id']?></h2>
  <div class="reuse-chat-log" id="reuse-chat-messages" data-request-id="<?=(int)$barterDetail['id']?>"
    data-last-id="<?=!empty($barterChatMessages)?(int)end($barterChatMessages)['id']:0?>" aria-live="polite">
   <?php foreach($barterChatMessages as $message):?>
    <article class="reuse-chat-msg <?=((int)$message['sender_id']===$userId)?'mine':''?>" id="chat-msg-<?=(int)$message['id']?>">
      <strong><?=e($message['sender_name'])?></strong><p><?=nl2br(e($message['body']))?></p>
      <time><?=e(date('d/m/Y H:i',strtotime($message['created_at'])))?></time>
    </article>
   <?php endforeach; ?>
   <?php if(!$barterChatMessages):?><p class="reuse-chat-empty">Chưa có tin nhắn. Hãy bắt đầu cuộc trò chuyện.</p><?php endif;?>
  </div>
  <?php if(in_array($barterDetail['status'],['pending','accepted'],true)):?>
   <form method="post" action="layout.php?page=barter-detail&amp;id=<?=(int)$barterDetail['id']?>#chat" class="reuse-chat-form">
    <input type="hidden" name="csrf_token" value="<?=e($_SESSION['csrf_token'])?>">
    <input type="hidden" name="chat_action" value="send">
    <label for="barter-message-input">Tin nhắn</label>
    <textarea id="barter-message-input" name="message" maxlength="2000" rows="3" required placeholder="Trao đổi thời gian, cách bàn giao và tình trạng sản phẩm..."></textarea>
    <button type="submit" class="reuse-btn">Gửi tin nhắn</button>
   </form>
  <?php else: ?><p>Cuộc trao đổi đã kết thúc. Bạn có thể xem lại tin nhắn cũ.</p><?php endif;?>
 </div>
 <script src="./assets/js/barter-chat.js" defer></script>
 <?php endif; ?>
</section>
