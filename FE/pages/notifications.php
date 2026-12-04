<link rel="stylesheet" href="./assets/css/bao.css"><link rel="stylesheet" href="./assets/css/list-cards.css">
<section class="bao-page">
<?php include __DIR__ . '/../includes/list-icons.php'; ?>
<div class="bao-page-heading"><div><p class="bao-eyebrow">REUSE / TÀI KHOẢN</p><h1>Thông báo của bạn</h1>
<p>Nhận thông tin khi có người mua sản phẩm, yêu cầu đổi đồ hoặc gửi tin nhắn.</p></div>
<?php if ($notificationUnread > 0): ?>
<form method="post" action="layout.php?page=notifications">
  <input type="hidden" name="csrf_token" value="<?=e($_SESSION['csrf_token'])?>">
  <input type="hidden" name="notification_action" value="read_all">
  <button class="lc-btn" type="submit">Đánh dấu tất cả đã đọc (<?=$notificationUnread?>)</button>
</form><?php endif; ?></div>
<?php if ($notificationError): ?><p class="bao-alert bao-error"><?=e($notificationError)?></p><?php endif; ?>

<section class="lc-card" aria-labelledby="lc-notice-title">
  <header class="lc-head">
    <span class="lc-icon lc-icon--green"><svg class="lc-ico" aria-hidden="true"><use href="#lc-bell"/></svg></span>
    <h2 id="lc-notice-title">Tất cả thông báo</h2><span class="lc-count"><?=count($notificationList)?></span>
  </header>
  <?php if (!$notificationList): ?>
  <div class="lc-empty">
    <span class="lc-empty-art"><svg class="lc-ico" aria-hidden="true"><use href="#lc-bell"/></svg></span>
    <p class="lc-empty-title">Bạn chưa có thông báo nào</p>
    <a class="lc-empty-link" href="layout.php?page=home">Dạo một vòng chợ đồ cũ <span class="lc-arrow" aria-hidden="true">→</span></a>
  </div>
  <?php else: ?>
  <?php foreach ($notificationList as $n): ?>
  <?php $isUnread=(int)$n['is_read']===0;$target=(string)$n['target_url'];if (!str_starts_with($target,'layout.php?page='))$target='layout.php?page=notifications'; ?>
  <article class="lc-notice<?=$isUnread?' is-unread':''?>">
    <span class="lc-notice-dot"<?=$isUnread?' role="img" aria-label="Chưa đọc"':' aria-hidden="true"'?>></span>
    <div class="lc-notice-body">
      <strong><?=e($n['title'])?></strong>
      <p><?=e($n['body'])?></p>
      <time class="lc-sub"><?=e(date('d/m/Y H:i',strtotime($n['created_at'])))?></time>
    </div>
    <div class="lc-notice-actions">
      <a class="lc-row-link" href="<?=e($target)?>">Xem chi tiết <span class="lc-arrow" aria-hidden="true">→</span></a>
      <?php if ($isUnread): ?>
      <form method="post" action="layout.php?page=notifications">
        <input type="hidden" name="csrf_token" value="<?=e($_SESSION['csrf_token'])?>">
        <input type="hidden" name="notification_action" value="read_one">
        <input type="hidden" name="notification_id" value="<?=(int)$n['id']?>">
        <button class="lc-btn lc-btn--soft" type="submit">Đã đọc</button>
      </form>
      <?php endif; ?>
    </div>
  </article>
  <?php endforeach; ?>
  <?php endif; ?>
</section>
</section>