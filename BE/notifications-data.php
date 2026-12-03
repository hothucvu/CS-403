<?php
require_once __DIR__ . '/bao-helpers.php';
require_once __DIR__ . '/notifications-lib.php';
$userId = bao_require_login();
$notificationError = '';
$notificationList = [];
$notificationUnread = 0;
try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!bao_csrf_ok()) throw new RuntimeException('Phiên thao tác không hợp lệ.');
        $action = (string)($_POST['notification_action'] ?? '');
        if ($action === 'read_all') {
            $stmt = $conn->prepare('UPDATE notifications SET is_read=1 WHERE user_id=? AND is_read=0');
            $stmt->bind_param('i',$userId);
        } elseif ($action === 'read_one') {
            $id=bao_int($_POST['notification_id']??null);
            if (!$id) throw new RuntimeException('Mã thông báo không hợp lệ.');
            $stmt=$conn->prepare('UPDATE notifications SET is_read=1 WHERE id=? AND user_id=?');
            $stmt->bind_param('ii',$id,$userId);
        } else {
            throw new RuntimeException('Thao tác không hợp lệ.');
        }
        $stmt->execute();$stmt->close();
        bao_redirect('notifications');
    }
    $stmt=$conn->prepare('SELECT id,type,title,body,target_url,is_read,created_at FROM notifications
                          WHERE user_id=? ORDER BY id DESC LIMIT 100');
    $stmt->bind_param('i',$userId);$stmt->execute();
    $notificationList=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);$stmt->close();
    $notificationUnread=reuse_unread_count($conn,$userId);
} catch (RuntimeException $e) {
    $notificationError=$e->getMessage();
} catch (Throwable $e) {
    error_log('Notifications: '.$e->getMessage());
    $notificationError='Không tải được thông báo. Hãy chạy migration 002 trong HeidiSQL.';
}
