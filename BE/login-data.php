<?php
require_once __DIR__ . '/db.php';
if (session_status()===PHP_SESSION_NONE) session_start();
$statusMessage='';$isError=false;
if (($_SERVER['REQUEST_METHOD']??'GET')==='POST') {
    $email=trim((string)($_POST['email']??''));
    $password=(string)($_POST['password']??'');
    if (empty($_SESSION['csrf_token']) || !hash_equals((string)$_SESSION['csrf_token'],(string)($_POST['csrf_token']??''))) {
        http_response_code(403);$isError=true;$statusMessage='Phiên thao tác không hợp lệ. Hãy tải lại trang.';
    } elseif (!filter_var($email,FILTER_VALIDATE_EMAIL) || $password==='') {
        $isError=true;$statusMessage='Vui lòng nhập đúng email và mật khẩu.';
    } else {
        try {
            $stmt=$conn->prepare('SELECT id,fullname,password,role FROM users WHERE email=? LIMIT 1');
            $stmt->bind_param('s',$email);$stmt->execute();$user=$stmt->get_result()->fetch_assoc();$stmt->close();
            if ($user && password_verify($password,$user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id']=(int)$user['id'];$_SESSION['fullname']=$user['fullname'];$_SESSION['role']=$user['role'];
                header('Location: layout.php?page=home',true,303);exit;
            }
            $isError=true;$statusMessage='Email hoặc mật khẩu không đúng.';
        } catch(Throwable $e) {error_log('Login: '.$e->getMessage());$isError=true;$statusMessage='Không thể đăng nhập lúc này.';}
    }
}
