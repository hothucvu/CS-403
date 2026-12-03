<?php
// Kết nối chung cho dự án ReUse trên Laragon / MySQL.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'cs403';
try {
    $conn = new mysqli($host, $username, $password, $database);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $exception) {
    error_log('ReUse DB unavailable: ' . $exception->getMessage());
    http_response_code(503);
    exit('Cơ sở dữ liệu ReUse chưa sẵn sàng. Hãy kiểm tra MySQL Laragon và database cs403.');
}
