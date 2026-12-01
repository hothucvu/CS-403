<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, private');
header('X-Content-Type-Options: nosniff');
if (session_status()===PHP_SESSION_NONE) session_start();
if (empty($_SESSION['user_id'])) {
    http_response_code(401); echo json_encode(['error'=>'not_authenticated']); exit;
}
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../notifications-lib.php';
try {
    echo json_encode(['unread'=>reuse_unread_count($conn,(int)$_SESSION['user_id'])]);
} catch(Throwable $e) {
    http_response_code(503);
    echo json_encode(['error'=>'notifications_unavailable']);
}
