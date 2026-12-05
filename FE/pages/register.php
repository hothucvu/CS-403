<?php require_once __DIR__ . '/../../BE/register-data.php'; ?>
<link rel="stylesheet" href="./assets/css/auth.css">
<section class="auth-container">
    <h1><?php _e('auth.register_title'); ?></h1>
    <p class="auth-subtitle"><?php _e('auth.register_subtitle'); ?></p>
    <?php if ($statusMessage !== ''): ?>
        <p class="auth-message <?php echo $isError ? 'auth-error' : 'auth-success'; ?>"><?php echo e($statusMessage); ?></p>
    <?php endif; ?>

    <form method="post" action="layout.php?page=register" class="auth-form">
        <input type="hidden" name="csrf_token" value="<?=e($_SESSION['csrf_token'] ?? '')?>">
        <label for="fullname"><?php _e('auth.fullname'); ?></label>
        <input id="fullname" name="fullname" required maxlength="100" value="<?php echo e($_POST['fullname'] ?? ''); ?>">
        <label for="email"><?php _e('auth.email'); ?></label>
        <input id="email" name="email" type="email" required maxlength="100" value="<?php echo e($_POST['email'] ?? ''); ?>">
        <label for="password"><?php _e('auth.password_min'); ?></label>
        <input id="password" name="password" type="password" minlength="8" required>
        <label for="password_confirmation"><?php _e('auth.password_confirm'); ?></label>
        <input id="password_confirmation" name="password_confirmation" type="password" minlength="8" required>
        <button type="submit"><?php _e('auth.register_btn'); ?></button>
    </form>
    <p class="auth-subtitle"><?php _e('auth.have_account'); ?> <a href="layout.php?page=login"><?php _e('auth.login_btn'); ?></a></p>
</section>