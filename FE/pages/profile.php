<link rel="stylesheet" href="./assets/css/marketplace.css">
<section class="mp-page">
    <div class="mp-heading"><div><p class="mp-eyebrow"><?php _e('profile.eyebrow'); ?></p><h1><?php _e('profile.title'); ?></h1><p><?php _e('profile.subtitle'); ?></p></div>
        <a class="pill-link" href="layout.php?page=my-orders&amp;filter=listings"><?php _e('profile.my_listings'); ?> <span class="pill-arrow pill-arrow--next" aria-hidden="true">→</span></a></div>
    <?php if ($profileNotice !== ''): ?><p class="mp-alert mp-success" role="status"><?php echo e($profileNotice); ?></p><?php endif; ?>
    <?php if ($profileError !== ''): ?><p class="mp-alert mp-error" role="alert"><?php echo e($profileError); ?></p><?php endif; ?>
    <?php if ($profileUser): ?>
    <div class="mp-two-cols">
      <section class="mp-panel">
        <h2><?php _e('profile.info_title'); ?></h2>
        <div class="mp-stats"><span><?php _e('profile.reputation'); ?> <strong><?php echo (int)$profileUser['reputation_score']; ?></strong></span><span><?php _e('profile.points'); ?> <strong><?php echo (int)$profileUser['barter_wallet']; ?></strong></span></div>
        <form action="layout.php?page=profile" method="post" class="mp-form">
          <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token']); ?>"><input type="hidden" name="profile_action" value="update_info">
          <label for="profile_fullname"><?php _e('profile.f_fullname'); ?></label><input id="profile_fullname" name="fullname" maxlength="100" required value="<?php echo e($profileUser['fullname']); ?>">
          <label for="profile_email"><?php _e('profile.f_email'); ?></label><input id="profile_email" type="email" value="<?php echo e($profileUser['email']); ?>" disabled><p class="mp-hint"><?php _e('profile.email_hint'); ?></p>
          <label for="profile_phone"><?php _e('profile.f_phone'); ?></label><input id="profile_phone" name="phone" type="tel" maxlength="20" value="<?php echo e($profileUser['phone'] ?? ''); ?>" placeholder="<?php echo e(__('profile.phone_ph')); ?>">
          <label for="profile_address"><?php _e('profile.f_address'); ?></label><textarea id="profile_address" name="address" rows="3" maxlength="500" placeholder="<?php echo e(__('profile.address_ph')); ?>"><?php echo e($profileUser['address'] ?? ''); ?></textarea>
          <button type="submit" class="mp-primary"><?php _e('profile.save'); ?></button>
        </form>
      </section>
      <section class="mp-panel">
        <h2><?php _e('profile.pw_title'); ?></h2><p class="mp-hint"><?php _e('profile.pw_hint'); ?></p>
        <form action="layout.php?page=profile" method="post" class="mp-form">
          <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token']); ?>"><input type="hidden" name="profile_action" value="change_password">
          <label for="current_password"><?php _e('profile.pw_current'); ?></label><input id="current_password" name="current_password" type="password" autocomplete="current-password" required>
          <label for="new_password"><?php _e('profile.pw_new'); ?></label><input id="new_password" name="new_password" type="password" minlength="8" maxlength="72" autocomplete="new-password" required>
          <label for="confirm_password"><?php _e('profile.pw_confirm'); ?></label><input id="confirm_password" name="confirm_password" type="password" minlength="8" maxlength="72" autocomplete="new-password" required>
          <button type="submit" class="mp-primary"><?php _e('profile.pw_submit'); ?></button>
        </form>
      </section>
    </div>
    <?php endif; ?>
</section>