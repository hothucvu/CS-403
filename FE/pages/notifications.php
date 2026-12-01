<link rel="stylesheet" href="./assets/css/notifications.css">
<section class="reuse-extra-page">
  <div class="reuse-extra-header"><div><p class="reuse-subtitle">REUSE / TÀI KHOẢN</p><h1>Thông báo của bạn</h1>
  <p>Nhận thông tin khi có người mua sản phẩm, yêu cầu đổi đồ hoặc gửi tin nhắn.</p></div>
  <?php if ($notificationUnread > 0): ?>
  <form method="post" action="layout.php?page=notifications">
    <input type="hidden" name="csrf_token" value="<?=e($_SESSION['csrf_token'])?>">
    <input type="hidden" name="notification_action" value="read_all">
    <button class="reuse-btn" type="submit">Đánh dấu tất cả đã đọc (<?=$notificationUnread?>)</button>
  </form><?php endif; ?></div>
  <?php if ($notificationError): ?><p class="reuse-error"><?=e($notificationError)?></p><?php endif; ?>
  <div class="reuse-panel">
  <?php if (!$notificationList): ?><p>Bạn chưa có thông báo nào.</p><?php endif; ?>
  <?php foreach ($notificationList as $n): ?>
   <article class="reuse-notification <?=((int)$n['is_read'] === 0) ? 'is-unread' : ''?>">
     <div class="reuse-notification-content"><div class="reuse-notification-title">
       <?php if ((int)$n['is_read']===0): ?><span class="reuse-unread-dot" aria-label="Chưa đọc"></span><?php endif; ?>
       <strong><?=e($n['title'])?></strong></div><p><?=e($n['body'])?></p>
       <time><?=e(date('d/m/Y H:i',strtotime($n['created_at'])))?></time>
     </div>
     <div class="reuse-notification-actions">
       <?php $target=(string)$n['target_url'];if (!str_starts_with($target,'layout.php?page='))$target='layout.php?page=notifications'; ?>
       <a class="reuse-btn" href="<?=e($target)?>">Xem chi tiết</a>
       <?php if ((int)$n['is_read']===0): ?>
        <form method="post" action="layout.php?page=notifications">
          <input type="hidden" name="csrf_token" value="<?=e($_SESSION['csrf_token'])?>">
          <input type="hidden" name="notification_action" value="read_one">
          <input type="hidden" name="notification_id" value="<?=(int)$n['id']?>">
          <button class="reuse-btn-light" type="submit">Đã đọc</button>
        </form><?php endif; ?>
     </div>
   </article>
  <?php endforeach; ?>
  </div>
</section>
