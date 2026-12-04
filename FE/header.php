<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ReUse - Chợ đồ cũ thông minh</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">

    <link rel="stylesheet" href="./assets/css/variables.css?v=2">
    <link rel="stylesheet" href="./assets/css/style.css?v=2">
    <link rel="stylesheet" href="./assets/css/layout.css?v=2">
    <link rel="stylesheet" href="./assets/css/password-toggle.css?v=1">
    <script src="./assets/js/password-toggle.js?v=1" defer></script>
</head>
<body>

<header class="reuse-header">
    <div class="header-container">

        <!-- Logo -->
        <a href="layout.php?page=home" class="logo">
            <span class="logo-icon">R</span>
            <span class="logo-text">Re<span>Use</span></span>
        </a>

        <!-- Menu -->
        <nav class="header-nav">

            <a href="layout.php?page=home" class="nav-link">Trang chủ</a>
            <a href="layout.php?page=home" class="nav-link">Sản phẩm</a>

            <?php if (isset($_SESSION['user_id'])): ?>

                <a href="layout.php?page=cart" class="nav-link">🛒 Giỏ hàng</a>
                <a href="layout.php?page=barter" class="nav-link">Trao đổi</a>
                <a href="layout.php?page=my-orders" class="nav-link">Đơn hàng</a>
                <a href="layout.php?page=notifications" class="nav-link">🔔 Thông báo<?php
                    try {
                        require_once __DIR__ . '/../BE/db.php';
                        require_once __DIR__ . '/../BE/notifications-lib.php';
                        $unread=reuse_unread_count($conn,(int)$_SESSION['user_id']);
                        if ($unread > 0) echo ' ('.(int)$unread.')';
                    } catch(Throwable $e){error_log('Notification badge: '.$e->getMessage());}
                ?></a>
                <a href="layout.php?page=wallet" class="nav-link">Ví điểm</a>
                <a href="layout.php?page=profile" class="nav-link">Tài khoản</a>

                <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                    <a href="layout.php?page=admin-orders" class="nav-link nav-admin">Quản trị giao dịch</a>
                <?php endif; ?>

                <a href="layout.php?page=create-product" class="nav-cta">+ Đăng bán</a>

                <!-- Đăng xuất -->
                <form action="../BE/logout-data.php" method="POST">
                    <input type="hidden"
                           name="csrf_token"
                           value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                    <button type="submit" class="nav-link nav-logout">Đăng xuất</button>
                </form>

            <?php else: ?>

                <a href="layout.php?page=login" class="nav-link">Đăng nhập</a>
                <a href="layout.php?page=register" class="nav-button">Đăng ký</a>

            <?php endif; ?>

        </nav>
    </div>
</header>

<main class="main-content">
    <div class="content-container">