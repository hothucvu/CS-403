<?php
// Đổi ngôn ngữ giao diện: lưu session + cookie rồi quay lại trang trước.
require_once __DIR__ . '/../FE/includes/i18n.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

$token = $_POST['csrf_token'] ?? '';
if (!is_string($token) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
    http_response_code(403);
    exit('Invalid request.');
}

$lang = (string)($_POST['lang'] ?? '');
if (isset(reuse_languages()[$lang])) {
    $_SESSION['lang'] = $lang;
    setcookie('reuse_lang', $lang, [
        'expires' => time() + 365 * 24 * 3600,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

// Chỉ cho quay lại các trang trong ứng dụng.
$return = (string)($_POST['return'] ?? '');
$isSafe = str_starts_with($return, 'layout.php?')
    && strlen($return) <= 2000
    && !preg_match('/[\x00-\x1F\x7F\\\\]/', $return);

header('Location: ../FE/' . ($isSafe ? $return : 'layout.php?page=home'), true, 303);
exit;