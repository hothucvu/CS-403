<?php
/** Chỉ cho môi trường phát triển: tạo link test tại CMD/PowerShell. KHÔNG chạy qua website. */
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
if (getenv('REUSE_ALLOW_LOCAL_RESET_CLI') !== '1') {
    fwrite(STDERR, "Để tránh dùng nhầm trong production, đặt REUSE_ALLOW_LOCAL_RESET_CLI=1 trên PowerShell local.\n");
    exit(1);
}
$email = strtolower(trim((string)($argv[1] ?? '')));
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { fwrite(STDERR, "Dùng: php tools/dev_reset_link.php email-da-dang-ky@example.com\n"); exit(1); }
require_once __DIR__ . '/../BE/db.php';
require_once __DIR__ . '/../BE/password-reset-lib.php';
try {
    $stmt = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
    $stmt->bind_param('s', $email); $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc(); $stmt->close();
    if (!$row) { fwrite(STDERR, "Email không tồn tại trong database local.\n"); exit(1); }
    $uid = (int)$row['id'];
    $token = bin2hex(random_bytes(32));
    $hash = hash('sha256', $token);
    $conn->begin_transaction();
    $stmt = $conn->prepare('UPDATE password_reset_tokens SET used_at = NOW() WHERE user_id = ? AND used_at IS NULL');
    $stmt->bind_param('i', $uid); $stmt->execute(); $stmt->close();
    $stmt = $conn->prepare('INSERT INTO password_reset_tokens (user_id, token_hash, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 30 MINUTE))');
    $stmt->bind_param('is', $uid, $hash); $stmt->execute(); $stmt->close();
    $conn->commit();
    echo "\nLink đặt lại mật khẩu, dùng trong 30 phút, chỉ dành cho máy local:\n";
    echo reuse_reset_base_url() . '?page=reset-password&token=' . $token . "\n";
    echo "KHÔNG gửi liên kết này cho người khác.\n";
} catch (Throwable $e) {
    try { $conn->rollback(); } catch (Throwable $ignore) {}
    fwrite(STDERR, "Lỗi khi tạo link test. Kiểm tra đã chạy database/migrations/003_password_reset.sql.\n");
    exit(1);
}
