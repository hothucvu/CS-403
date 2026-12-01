
<?php
// BE/login-data.php
// Xử lý đăng nhập tài khoản người dùng

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/db.php';

$statusMessage = (string)($_SESSION['auth_notice'] ?? '');
unset($_SESSION['auth_notice']);
$isError = false;
$loginSuccess = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($_SESSION['csrf_token']) || !hash_equals((string)$_SESSION['csrf_token'], (string)($_POST['csrf_token'] ?? ''))) {
        http_response_code(403);
        $isError = true;
        $statusMessage = 'Phiên làm việc không hợp lệ. Hãy tải lại trang.';
    } elseif ($email === '' || $password === '') {
        $isError = true;
        $statusMessage = 'Vui lòng nhập đầy đủ thông tin.';
    } else {
        try {
            // Tìm người dùng theo email
            $sql = "SELECT id, fullname, email, password, role
                    FROM users
                    WHERE email = ?
                    LIMIT 1";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $email);
            $stmt->execute();

            $result = $stmt->get_result();
            $user = $result->fetch_assoc();

            $stmt->close();

            // Kiểm tra mật khẩu
            if ($user && password_verify(
                $password,
                $user['password']
            )) {

                // Tạo lại session ID sau khi đăng nhập
                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['fullname'] = $user['fullname'];
                $_SESSION['role'] = $user['role'];

                // Chuyển ngay về Trang chủ sau khi xác thực thành công.
                // Controller được gọi từ FE/layout.php trước khi xuất HTML.
                // HTTP 303 ngăn trình duyệt gửi lại POST khi tải lại trang.
                header('Location: layout.php?page=home', true, 303);
                exit;

            } else {
                $isError = true;
                $statusMessage = 'Email hoặc mật khẩu không đúng.';
            }

        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());

            $isError = true;
            $statusMessage = 'Lỗi hệ thống. Vui lòng thử lại.';
        }
    }
}
?>
