<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, private');
header('X-Content-Type-Options: nosniff');
if (session_status()===PHP_SESSION_NONE) session_start();
$userId=(int)($_SESSION['user_id']??0);
if ($userId<1) {
 http_response_code(401);echo json_encode(['error'=>'not_authenticated']);exit;
}
require_once __DIR__ . '/../db.php';
$id=filter_var($_GET['request_id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
$since=filter_var($_GET['since_id']??0,FILTER_VALIDATE_INT,['options'=>['min_range'=>0]]);
if (!$id || $since===false) {
 http_response_code(400);echo json_encode(['error'=>'bad_request']);exit;
}
try {
 $stmt=$conn->prepare("SELECT id FROM barter_requests WHERE id=? AND status IN ('accepted','review','completed') AND (sender_id=? OR receiver_id=?) LIMIT 1");
 $stmt->bind_param('iii',$id,$userId,$userId);$stmt->execute();$allowed=(bool)$stmt->get_result()->fetch_assoc();$stmt->close();
 if (!$allowed) {http_response_code(404);echo json_encode(['error'=>'not_found']);exit;}
 $stmt=$conn->prepare('SELECT m.id,m.sender_id,m.body,m.created_at,u.fullname AS sender_name
    FROM barter_messages m JOIN users u ON u.id=m.sender_id
    WHERE m.barter_request_id=? AND m.id>? ORDER BY m.id ASC LIMIT 100');
 $stmt->bind_param('ii',$id,$since);$stmt->execute();$rows=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);$stmt->close();
 $messages=[];foreach($rows as $row) $messages[]=[
   'id'=>(int)$row['id'], 'mine'=>(int)$row['sender_id']===$userId,
   'sender_name'=>$row['sender_name'],'body'=>$row['body'],
   'created_at'=>date('d/m/Y H:i',strtotime($row['created_at']))
 ];
 echo json_encode(['messages'=>$messages],JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE);
} catch(Throwable $e) {
 error_log('Chat poll: '.$e->getMessage());http_response_code(503);echo json_encode(['error'=>'unavailable']);
}
