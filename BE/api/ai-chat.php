<?php
/** Endpoint AJAX cho chatbox nổi, không hiển thị HTML hoặc chi tiết lỗi nội bộ. */
declare(strict_types=1);
ini_set('display_errors', '0');
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, private, max-age=0');
header('X-Content-Type-Options: nosniff');
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
require_once __DIR__ . '/../../AI/chatbox/ai-chat-core.php';

function reuse_chat_reply(int $status, array $payload): never {
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    reuse_chat_reply(405, ['ok'=>false, 'error'=>'Chỉ hỗ trợ POST.']);
}
$ctype = strtolower((string)($_SERVER['CONTENT_TYPE'] ?? ''));
if (!str_starts_with($ctype, 'application/json')) reuse_chat_reply(415, ['ok'=>false, 'error'=>'Cần gửi JSON.']);
if ((int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 12000) reuse_chat_reply(413, ['ok'=>false,'error'=>'Dữ liệu quá lớn.']);
$input = json_decode((string)file_get_contents('php://input'), true);
if (!is_array($input)) reuse_chat_reply(400, ['ok'=>false,'error'=>'Nội dung không hợp lệ.']);
$csrf = (string)($input['csrf_token'] ?? '');
if ($csrf === '' || !hash_equals((string)$_SESSION['csrf_token'], $csrf)) {
    reuse_chat_reply(403, ['ok'=>false,'error'=>'Phiên đã hết hạn. Hãy tải lại trang.']);
}
if (($input['action'] ?? '') === 'reset') {
    unset($_SESSION['reuse_chat_history']);
    reuse_chat_reply(200, ['ok'=>true, 'message'=>'Đã xóa lịch sử chat của phiên này.']);
}
if (($input['action'] ?? '') !== 'send') reuse_chat_reply(400, ['ok'=>false,'error'=>'Thao tác không hợp lệ.']);

$now = time();
$times = array_filter($_SESSION['reuse_chat_request_times'] ?? [], static fn($t)=>is_int($t) && $t > $now - 60);
if (count($times) >= 12) reuse_chat_reply(429, ['ok'=>false,'error'=>'Bạn đã gửi nhiều tin nhắn. Hãy thử lại sau một lúc.']);
$times[] = $now;
$_SESSION['reuse_chat_request_times'] = array_values($times);

$message = trim((string)($input['message'] ?? ''));
if ($message === '' || reuse_chat_length($message) > 600) {
    reuse_chat_reply(422, ['ok'=>false,'error'=>'Tin nhắn phải có từ 1 đến 600 ký tự.']);
}
$history = is_array($_SESSION['reuse_chat_history'] ?? null) ? $_SESSION['reuse_chat_history'] : [];
// CHẾ ĐỘ HƯỚNG DẪN TỰ ĐỘNG (OFFLINE): không gọi API trả phí, kể cả khi có API key.
// Khi nhóm có hạn mức API, có thể chuyển lại chế độ AI ở bản Chatbox trước.
$mode = 'guide';
try {
    $answer = reuse_chat_local_answer($message);
} catch (Throwable $e) {
    // Không làm lộ đường dẫn máy chủ hoặc dữ liệu kỹ thuật trong trình duyệt.
    error_log('ReUse chat guide error: ' . get_class($e));
    reuse_chat_reply(503, ['ok'=>false, 'error'=>'Không xử lý được câu hỏi. Hãy thử lại.']);
}
$history[] = ['role'=>'user','content'=>$message];
$history[] = ['role'=>'assistant','content'=>$answer];
$_SESSION['reuse_chat_history'] = array_slice($history, -16);
reuse_chat_reply(200, ['ok'=>true,'reply'=>$answer,'mode'=>$mode]);
