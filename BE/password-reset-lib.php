<?php
/** Hỗ trợ liên kết đặt lại mật khẩu (token ngẫu nhiên; CSDL chỉ giữ SHA-256). */
function reuse_reset_token_is_well_formed(string $token): bool {
    return strlen($token) === 64 && ctype_xdigit($token);
}
function reuse_reset_find(mysqli $conn, string $token, bool $forUpdate = false): ?array {
    if (!reuse_reset_token_is_well_formed($token)) return null;
    $hash = hash('sha256', $token);
    $sql = 'SELECT id, user_id FROM password_reset_tokens WHERE token_hash = ? AND used_at IS NULL AND expires_at > NOW() LIMIT 1';
    if ($forUpdate) $sql .= ' FOR UPDATE';
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $hash);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc() ?: null;
    $stmt->close();
    return $row;
}
function reuse_reset_base_url(): string {
    // Cố định URL cấu hình, KHÔNG lấy từ HTTP_HOST (tránh giả mạo link email).
    $base = trim((string)(getenv('REUSE_PUBLIC_LAYOUT_URL') ?: 'http://localhost:8080/CS-403/FE/layout.php'));
    $parts = parse_url($base);
    $scheme = strtolower((string)($parts['scheme'] ?? ''));
    if (!in_array($scheme, ['https', 'http'], true) || empty($parts['host']) || !empty($parts['user']) || !empty($parts['pass']) || !empty($parts['query']) || !empty($parts['fragment']) || !str_ends_with((string)($parts['path'] ?? ''), '/layout.php')) {
        throw new RuntimeException('URL public REUSE_PUBLIC_LAYOUT_URL chưa hợp lệ');
    }
    if ($scheme === 'http' && !in_array(strtolower($parts['host']), ['localhost', '127.0.0.1', '::1'], true)) {
        throw new RuntimeException('Trang chạy từ xa phải cấu hình URL HTTPS');
    }
    return $base;
}
function reuse_reset_send_email(string $destination, string $url): bool {
    if (!function_exists('mail')) return false;
    $from = trim((string)(getenv('REUSE_RESET_FROM_EMAIL') ?: 'no-reply@localhost'));
    if (!filter_var($from, FILTER_VALIDATE_EMAIL) || preg_match('/[\r\n]/', $from)) {
        error_log('ReUse password reset: địa chỉ gửi mail không hợp lệ');
        return false;
    }
    $subject = '=?UTF-8?B?' . base64_encode('ReUse - Đặt lại mật khẩu') . '?=';
    $body = "Xin chào,\n\nChúng tôi nhận được yêu cầu đặt lại mật khẩu tài khoản ReUse.\n\n" .
        "Mở liên kết sau trong 30 phút:\n" . $url . "\n\n" .
        "Nếu bạn không yêu cầu, hãy bỏ qua email này.\n\nĐội ngũ ReUse";
    $headers = [
        'From: ReUse <' . $from . '>',
        'Content-Type: text/plain; charset=UTF-8',
        'MIME-Version: 1.0',
        'X-Auto-Response-Suppress: All',
    ];
    return @mail($destination, $subject, $body, implode("\r\n", $headers));
}
