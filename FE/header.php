<?php
// Số thông báo chưa đọc (hiện ở nút "Tài khoản" và mục "Thông báo").
$unreadCount = 0;
if (isset($_SESSION['user_id'])) {
    try {
        require_once __DIR__ . '/../BE/db.php';
        require_once __DIR__ . '/../BE/notifications-lib.php';
        $unreadCount = reuse_unread_count($conn, (int)$_SESSION['user_id']);
    } catch (Throwable $e) {
        error_log('Notification badge: ' . $e->getMessage());
    }
}
$unreadLabel = $unreadCount > 99 ? '99+' : (string)$unreadCount;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ReUse - Chợ đồ cũ thông minh</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">

    <link rel="stylesheet" href="./assets/css/variables.css?v=3">
    <link rel="stylesheet" href="./assets/css/style.css?v=3">
    <link rel="stylesheet" href="./assets/css/layout.css?v=3">
    <link rel="stylesheet" href="./assets/css/password-toggle.css?v=1">
    <script src="./assets/js/password-toggle.js?v=1" defer></script>
    <script src="./assets/js/header-menu.js?v=1" defer></script>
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
        <nav class="header-nav" aria-label="Điều hướng chính">

            <a href="layout.php?page=home" class="nav-link">Trang chủ</a>
            <a href="layout.php?page=home" class="nav-link">Sản phẩm</a>

            <?php if (isset($_SESSION['user_id'])): ?>

                <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                    <a href="layout.php?page=admin-orders" class="nav-link nav-admin">Quản trị giao dịch</a>
                <?php endif; ?>

                <a href="layout.php?page=create-product" class="nav-cta">+ Đăng tin</a>

                <!-- Icon dùng chung cho dropdown -->
                <svg class="nav-sprite" aria-hidden="true" focusable="false">
                    <symbol id="ico-cart" viewBox="0 0 24 24"><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.6 12.4a1 1 0 0 0 1 .8h9.2a1 1 0 0 0 1-.8L21 7H6"/></symbol>
                    <symbol id="ico-swap" viewBox="0 0 24 24"><polyline points="17 1 21 5 17 9"/><path d="M3 11V9a4 4 0 0 1 4-4h14"/><polyline points="7 23 3 19 7 15"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/></symbol>
                    <symbol id="ico-orders" viewBox="0 0 24 24"><path d="M21 8l-9-5-9 5v8l9 5 9-5z"/><path d="M3.3 7.5L12 12.5l8.7-5"/><line x1="12" y1="22" x2="12" y2="12.5"/></symbol>
                    <symbol id="ico-bell" viewBox="0 0 24 24"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.7 21a2 2 0 0 1-3.4 0"/></symbol>
                    <symbol id="ico-wallet" viewBox="0 0 24 24"><rect x="2" y="6" width="20" height="14" rx="2"/><path d="M2 10h20"/><circle cx="17" cy="15" r="1"/></symbol>
                    <symbol id="ico-user" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></symbol>
                    <symbol id="ico-logout" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></symbol>
                    <symbol id="ico-chevron" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></symbol>
                </svg>

                <!-- Dropdown Tài khoản -->
                <div class="nav-dropdown" data-nav-dropdown>
                    <button type="button" class="nav-link nav-dropdown-toggle"
                            data-nav-toggle aria-expanded="false" aria-controls="account-menu">
                        <span>Tài khoản</span>
                        <?php if ($unreadCount > 0): ?>
                            <span class="nav-badge"><?php echo e($unreadLabel); ?></span>
                            <span class="visually-hidden">thông báo chưa đọc</span>
                        <?php endif; ?>
                        <svg class="nav-ico nav-chevron" aria-hidden="true"><use href="#ico-chevron"/></svg>
                    </button>

                    <div class="nav-dropdown-menu" id="account-menu" data-nav-menu hidden>
                        <div class="nav-menu-head">
                            Xin chào
                            <strong><?php echo e($_SESSION['fullname'] ?? 'bạn'); ?></strong>
                        </div>

                        <a href="layout.php?page=cart" class="nav-menu-item">
                            <svg class="nav-ico" aria-hidden="true"><use href="#ico-cart"/></svg>Giỏ hàng
                        </a>
                        <a href="layout.php?page=barter" class="nav-menu-item is-swap">
                            <svg class="nav-ico" aria-hidden="true"><use href="#ico-swap"/></svg>Trao đổi
                        </a>
                        <a href="layout.php?page=my-orders" class="nav-menu-item">
                            <svg class="nav-ico" aria-hidden="true"><use href="#ico-orders"/></svg>Đơn hàng
                        </a>
                        <a href="layout.php?page=notifications" class="nav-menu-item">
                            <svg class="nav-ico" aria-hidden="true"><use href="#ico-bell"/></svg>Thông báo
                            <?php if ($unreadCount > 0): ?><span class="nav-badge"><?php echo e($unreadLabel); ?></span><?php endif; ?>
                        </a>
                        <a href="layout.php?page=wallet" class="nav-menu-item">
                            <svg class="nav-ico" aria-hidden="true"><use href="#ico-wallet"/></svg>Ví điểm
                        </a>
                        <a href="layout.php?page=profile" class="nav-menu-item">
                            <svg class="nav-ico" aria-hidden="true"><use href="#ico-user"/></svg>Hồ sơ cá nhân
                        </a>

                        <div class="nav-menu-divider" role="separator"></div>

                        <!-- Đăng xuất -->
                        <form action="../BE/logout-data.php" method="POST">
                            <input type="hidden"
                                   name="csrf_token"
                                   value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                            <button type="submit" class="nav-menu-item is-danger">
                                <svg class="nav-ico" aria-hidden="true"><use href="#ico-logout"/></svg>Đăng xuất
                            </button>
                        </form>
                    </div>
                </div>

            <?php else: ?>

                <a href="layout.php?page=login" class="nav-link">Đăng nhập</a>
                <a href="layout.php?page=register" class="nav-button">Đăng ký</a>

            <?php endif; ?>

        </nav>
    </div>
</header>

<main class="main-content">
    <div class="content-container">