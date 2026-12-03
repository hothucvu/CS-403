<?php
// Chỉ gọi sau khi database/migrations/002_notifications_chat.sql đã chạy.
if (!function_exists('reuse_notify')) {
    function reuse_notify(mysqli $conn, int $userId, ?int $actorId, string $type,
                          string $title, string $body, string $targetUrl): void {
        if ($userId <= 0) return;
        // Chỉ lưu đường dẫn trong ứng dụng, không nhận URL ngoài.
        if (!str_starts_with($targetUrl, 'layout.php?page=')) {
            throw new InvalidArgumentException('Đường dẫn thông báo không hợp lệ.');
        }
        $stmt = $conn->prepare('INSERT INTO notifications
            (user_id,actor_id,type,title,body,target_url) VALUES(?,?,?,?,?,?)');
        $stmt->bind_param('iissss', $userId, $actorId, $type, $title, $body, $targetUrl);
        $stmt->execute();
        $stmt->close();
    }
}
if (!function_exists('reuse_unread_count')) {
    function reuse_unread_count(mysqli $conn, int $userId): int {
        $stmt = $conn->prepare('SELECT COUNT(*) FROM notifications WHERE user_id=? AND is_read=0');
        $stmt->bind_param('i',$userId);
        $stmt->execute();$count=(int)$stmt->get_result()->fetch_column();$stmt->close();
        return $count;
    }
}
