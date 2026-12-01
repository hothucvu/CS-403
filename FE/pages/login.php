
<?php
require_once __DIR__ . '/../../BE/login-data.php';
?>

<link rel="stylesheet" href="./assets/css/auth.css">

<div class="auth-container">
    <h2>Đăng nhập ReUse</h2>

    <?php if ($statusMessage !== ''): ?>
        <p class="<?php echo $isError ? 'error' : 'success'; ?>">
            <?php echo htmlspecialchars($statusMessage, ENT_QUOTES, 'UTF-8'); ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="layout.php?page=login">

            <input type="hidden"
                   name="csrf_token"
                   value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

            <label for="login_email">Email</label>
            <input id="login_email"
                   type="email"
                   name="email"
                   autocomplete="username"
                   maxlength="100"
                   value="<?php echo e($_POST['email'] ?? ''); ?>"
                   placeholder="Nhập email"
                   required>

            <label for="login_password">Mật khẩu</label>
            <input id="login_password"
                   type="password"
                   name="password"
                   autocomplete="current-password"
                   placeholder="Nhập mật khẩu"
                   required>
            <div class="auth-actions"><a href="layout.php?page=forgot-password">Quên mật khẩu?</a></div>

            <button type="submit">Đăng nhập</button>
    </form>

    <p>Chưa có tài khoản?
        <a href="layout.php?page=register">Đăng ký ngay</a>
    </p>
</div>
