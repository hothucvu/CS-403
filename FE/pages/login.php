<link rel="stylesheet" href="./assets/css/auth.css">
<section class="auth-container"><h1>Đăng nhập ReUse</h1>
<?php if ($statusMessage !== ''): ?><p class="auth-message auth-error" role="alert"><?=e($statusMessage)?></p><?php endif; ?>
<form method="post" action="layout.php?page=login">
<input type="hidden" name="csrf_token" value="<?=e($_SESSION['csrf_token'])?>">
<label for="login-email">Email</label><input id="login-email" name="email" type="email" autocomplete="username" maxlength="100" required>
<label for="login-password">Mật khẩu</label><input id="login-password" name="password" type="password" autocomplete="current-password" required>
<button type="submit">Đăng nhập</button></form>
<p><a href="layout.php?page=forgot-password">Quên mật khẩu?</a></p>
<p>Chưa có tài khoản? <a href="layout.php?page=register">Đăng ký ngay</a></p></section>
