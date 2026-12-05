<link rel="stylesheet" href="./assets/css/auth.css">
<section class="auth-container"><h1><?php _e('auth.login_title'); ?></h1>
<?php if ($statusMessage !== ''): ?><p class="auth-message auth-error" role="alert"><?=e($statusMessage)?></p><?php endif; ?>
<form method="post" action="layout.php?page=login">
<input type="hidden" name="csrf_token" value="<?=e($_SESSION['csrf_token'])?>">
<label for="login-email"><?php _e('auth.email'); ?></label><input id="login-email" name="email" type="email" autocomplete="username" maxlength="100" required>
<label for="login-password"><?php _e('auth.password'); ?></label><input id="login-password" name="password" type="password" autocomplete="current-password" required>
<button type="submit"><?php _e('auth.login_btn'); ?></button></form>
<p><a href="layout.php?page=forgot-password"><?php _e('auth.forgot_link'); ?></a></p>
<p><?php _e('auth.no_account'); ?> <a href="layout.php?page=register"><?php _e('auth.register_now'); ?></a></p></section>