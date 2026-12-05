<link rel="stylesheet" href="./assets/css/bao.css"><link rel="stylesheet" href="./assets/css/list-cards.css">
<section class="bao-page">
<?php include __DIR__ . '/../includes/list-icons.php'; ?>
<div class="bao-page-heading"><div><p class="bao-eyebrow"><?php _e('account.eyebrow'); ?></p><h1><?php _e('notif.title'); ?></h1>
<p><?php _e('notif.subtitle'); ?></p></div>
<?php if ($notificationUnread > 0): ?>
<form method="post" action="layout.php?page=notifications">
  <input type="hidden" name="csrf_token" value="<?=e($_SESSION['csrf_token'])?>">
  <input type="hidden" name="notification_action" value="read_all">
  <button class="lc-btn" type="submit"><?php _e('notif.read_all', ['n' => (int)$notificationUnread]); ?></button>
</form><?php endif; ?></div>
<?php if ($notificationError): ?><p class="bao-alert bao-error"><?=e($notificationError)?></p><?php endif; ?>

<section class="lc-card" aria-labelledby="lc-notice-title">
  <header class="lc-head">
    <span class="lc-icon lc-icon--green"><svg class="lc-ico" aria-hidden="true"><use href="#lc-bell"/></svg></span>
    <h2 id="lc-notice-title"><?php _e('notif.card_title'); ?></h2><span class="lc-count"><?=count($notificationList)?></span>
  </header>
  <?php if (!$notificationList): ?>
  <div class="lc-empty">
    <span class="lc-empty-art"><svg class="lc-ico" aria-hidden="true"><use href="#lc-bell"/></svg></span>
    <p class="lc-empty-title"><?php _e('notif.empty'); ?></p>
    <a class="lc-empty-link" href="layout.php?page=home"><?php _e('notif.empty_link'); ?> <span class="lc-arrow" aria-hidden="true">→</span></a>
  </div>
  <?php else: ?>
  <?php foreach ($notificationList as $n): ?>
  <?php $isUnread=(int)$n['is_read']===0;$target=(string)$n['target_url'];if (!str_starts_with($target,'layout.php?page='))$target='layout.php?page=notifications'; ?>
  <article class="lc-notice<?=$isUnread?' is-unread':''?>">
    <span class="lc-notice-dot"<?=$isUnread?' role="img" aria-label="'.e(__('notif.unread')).'"':' aria-hidden="true"'?>></span>
    <div class="lc-notice-body">
      <strong><?=e($n['title'])?></strong>
      <p><?=e($n['body'])?></p>
      <time class="lc-sub"><?=e(date('d/m/Y H:i',strtotime($n['created_at'])))?></time>
    </div>
    <div class="lc-notice-actions">
      <a class="lc-row-link" href="<?=e($target)?>"><?php _e('notif.view'); ?> <span class="lc-arrow" aria-hidden="true">→</span></a>
      <?php if ($isUnread): ?>
      <form method="post" action="layout.php?page=notifications">
        <input type="hidden" name="csrf_token" value="<?=e($_SESSION['csrf_token'])?>">
        <input type="hidden" name="notification_action" value="read_one">
        <input type="hidden" name="notification_id" value="<?=(int)$n['id']?>">
        <button class="lc-btn lc-btn--soft" type="submit"><?php _e('notif.mark_read'); ?></button>
      </form>
      <?php endif; ?>
    </div>
  </article>
  <?php endforeach; ?>
  <?php endif; ?>
</section>
</section>