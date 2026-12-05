<?php require_once __DIR__ . '/../../BE/password-reset-data.php'; ?>
<link rel="stylesheet" href="./assets/css/auth.css">
<section class="auth-container">
    <h1><?php _e('auth.forgot_title'); ?></h1>
    <p class="auth-subtitle"><?php _e('auth.forgot_subtitle'); ?></p>
    <?php if ($resetError !== ''): ?><p class="auth-message auth-error" role="alert"><?= e($resetError) ?></p><?php endif; ?>
    <?php if ($resetNotice !== ''): ?><p class="auth-message auth-success" role="status"><?= e($resetNotice) ?></p><?php endif; ?>
    <form method="post" action="layout.php?page=forgot-password">
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token'] ?? '') ?>">
        <label for="reset_email"><?php _e('auth.reset_email'); ?></label>
        <input type="email" id="reset_email" name="email" maxlength="100" autocomplete="email" placeholder="<?= e(__('auth.email_ph')) ?>" value="<?= e($_POST['email'] ?? '') ?>" required>
        <button type="submit"><?php _e('auth.forgot_btn'); ?></button>
    </form>
    <p><a href="layout.php?page=login"><?php _e('auth.back_to_login'); ?></a></p>
</section>