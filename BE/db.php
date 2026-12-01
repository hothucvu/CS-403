<?php
/** Kết nối chung, chạy trên Laragon hoặc XAMPP. */
require_once __DIR__ . '/compat.php';
$host = getenv('REUSE_DB_HOST') ?: 'localhost';
$username = getenv('REUSE_DB_USER') ?: 'root';
$password = getenv('REUSE_DB_PASSWORD') !== false ? getenv('REUSE_DB_PASSWORD') : '';
$database = getenv('REUSE_DB_NAME') ?: 'cs403';
$port = (int)(getenv('REUSE_DB_PORT') ?: 3306);
try {
    if (!class_exists('mysqli')) throw new RuntimeException('Chưa bật mysqli trong PHP.');
    $conn = new mysqli($host, $username, $password, $database, $port);
    if (!$conn->set_charset('utf8mb4')) throw new RuntimeException('Cannot set utf8mb4 charset');
} catch (Throwable $error) {
    error_log('ReUse DB: ' . get_class($error) . ': ' . $error->getMessage());
    if (PHP_SAPI !== 'cli') http_response_code(503);
    exit('Không kết nối được CSDL cs403. Kiểm tra MySQL và cấu hình BE/db.php.');
}
