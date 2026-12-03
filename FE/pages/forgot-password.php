<?php require_once __DIR__ . '/../../BE/password-reset-data.php'; ?>
<link rel="stylesheet" href="./assets/css/auth.css">
<section class="auth-container">
    <h1>Quên mật khẩu?</h1>
    <p class="auth-subtitle">Nhập email đã đăng ký để yêu cầu liên kết đặt lại mật khẩu. Liên kết có hiệu lực trong 30 phút.</p>
    <?php if ($resetError !== ''): ?><p class="auth-message auth-error" role="alert"><?= e($resetError) ?></p><?php endif; ?>
    <?php if ($resetNotice !== ''): ?><p class="auth-message auth-success" role="status"><?= e($resetNotice) ?></p><?php endif; ?>
    <form method="post" action="layout.php?page=forgot-password">
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token'] ?? '') ?>">
        <label for="reset_email">Email tài khoản ReUse</label>
        <input type="email" id="reset_email" name="email" maxlength="100" autocomplete="email" placeholder="ten@example.com" value="<?= e($_POST['email'] ?? '') ?>" required>
        <button type="submit">Gửi liên kết đặt lại mật khẩu</button>
    </form>
    <p><a href="layout.php?page=login">← Quay lại đăng nhập</a></p>
</section>
