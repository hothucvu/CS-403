<?php require_once __DIR__ . '/../../BE/password-reset-data.php'; ?>
<link rel="stylesheet" href="./assets/css/auth.css">
<section class="auth-container">
    <h1>Đặt lại mật khẩu ReUse</h1>
    <?php if ($resetError !== ''): ?><p class="auth-message auth-error" role="alert"><?= e($resetError) ?></p><?php endif; ?>
    <?php if ($resetTokenValid): ?>
    <p class="auth-subtitle">Nhập mật khẩu mới cho tài khoản của bạn.</p>
    <form method="post" action="layout.php?page=reset-password">
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token'] ?? '') ?>">
        <input type="hidden" name="token" value="<?= e($resetToken) ?>">
        <label for="reset_new_password">Mật khẩu mới (8–72 ký tự)</label>
        <input id="reset_new_password" name="new_password" type="password" minlength="8" maxlength="72" autocomplete="new-password" required>
        <label for="reset_confirm_password">Xác nhận mật khẩu mới</label>
        <input id="reset_confirm_password" name="confirm_password" type="password" minlength="8" maxlength="72" autocomplete="new-password" required>
        <button type="submit">Lưu mật khẩu mới</button>
    </form>
    <?php else: ?>
    <p><a href="layout.php?page=forgot-password">Yêu cầu liên kết khác</a></p>
    <?php endif; ?>
    <p><a href="layout.php?page=login">← Về đăng nhập</a></p>
</section>
