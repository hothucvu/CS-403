<?php
require_once __DIR__ . '/db.php';
$publicUser=null;$publicProducts=[];$publicProfileError='';
$profileUserId=filter_var($_GET['id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
if (!$profileUserId) {
  http_response_code(400);$publicProfileError='Mã người dùng không hợp lệ.';
} else {
  try {
    $stmt=$conn->prepare('SELECT id,fullname,reputation_score,created_at FROM users WHERE id=? LIMIT 1');
    $stmt->bind_param('i',$profileUserId);$stmt->execute();
    $publicUser=$stmt->get_result()->fetch_assoc();$stmt->close();
    if (!$publicUser) {http_response_code(404);$publicProfileError='Không tìm thấy người dùng.';}
    else {
      $stmt=$conn->prepare("SELECT id,title,price FROM products WHERE user_id=?
          AND status='active' AND moderation_status='approved' ORDER BY id DESC LIMIT 18");
      $stmt->bind_param('i',$profileUserId);$stmt->execute();
      $publicProducts=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);$stmt->close();
    }
  } catch(Throwable $e) {error_log('Public profile: '.$e->getMessage());$publicProfileError='Không tải được hồ sơ.';}
}
