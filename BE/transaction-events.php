<?php
require_once __DIR__ . '/notifications-lib.php';
/** Chỉ gọi bên trong MySQL transaction, sao cho thông báo và trạng thái commit cùng nhau. */
function reuse_event(mysqli $conn,int $userId,?int $actorId,string $type,string $title,string $body,string $url): void {
    reuse_notify($conn,$userId,$actorId,$type,$title,$body,$url);
}
/** Điểm thưởng từ hoạt động đã HOÀN TẤT, không phải tiền, không có giá trị quy đổi. */
function reuse_reward(mysqli $conn,int $userId,int $points,string $note): void {
    if ($userId < 1 || $points < 1 || $points > 1000) throw new RuntimeException('Điểm thưởng không hợp lệ.');
    $s=$conn->prepare('SELECT barter_wallet FROM users WHERE id=? FOR UPDATE');
    $s->bind_param('i',$userId);$s->execute();$balance=$s->get_result()->fetch_column();$s->close();
    if ($balance===false) throw new RuntimeException('Không tìm thấy ví điểm.');
    $before=(int)$balance;$after=$before+$points;
    $s=$conn->prepare('UPDATE users SET barter_wallet=? WHERE id=?');
    $s->bind_param('ii',$after,$userId);$s->execute();$s->close();
    // actor_id = chủ ví; đây là thưởng hệ thống, không phải chuyển điểm giữa người dùng.
    $s=$conn->prepare('INSERT INTO wallet_transactions(user_id,actor_id,change_amount,balance_before,balance_after,note) VALUES(?,?,?,?,?,?)');
    $s->bind_param('iiiiis',$userId,$userId,$points,$before,$after,$note);$s->execute();$s->close();
}
