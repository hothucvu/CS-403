<?php require_once __DIR__ . '/../../BE/password-reset-data.php'; ?>
<link rel="stylesheet" href="./assets/css/auth.css">
<section class="auth-container">
    <h1><?php _e('auth.reset_title'); ?></h1>
    <?php if ($resetError !== ''): ?><p class="auth-message auth-error" role="alert"><?= e($resetError) ?></p><?php endif; ?>
    <?php if ($resetTokenValid): ?>
    <p class="auth-subtitle"><?php _e('auth.reset_subtitle'); ?></p>
    <form method="post" action="layout.php?page=reset-password">
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token'] ?? '') ?>">
        <input type="hidden" name="token" value="<?= e($resetToken) ?>">
        <label for="reset_new_password"><?php _e('auth.new_password'); ?></label>
        <input id="reset_new_password" name="new_password" type="password" minlength="8" maxlength="72" autocomplete="new-password" required>
        <label for="reset_confirm_password"><?php _e('auth.new_password_confirm'); ?></label>
        <input id="reset_confirm_password" name="confirm_password" type="password" minlength="8" maxlength="72" autocomplete="new-password" required>
        <button type="submit"><?php _e('auth.reset_btn'); ?></button>
    </form>
    <?php else: ?>
    <p><a href="layout.php?page=forgot-password"><?php _e('auth.request_another'); ?></a></p>
    <?php endif; ?>
    <p><a href="layout.php?page=login"><?php _e('auth.back_to_login'); ?></a></p>
</section>