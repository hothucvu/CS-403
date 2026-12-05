<?php
$isLoggedIn = isset($_SESSION['user_id']);
$unreadCount = 0;
if ($isLoggedIn) {
    try {
        require_once __DIR__ . '/../BE/db.php';
        require_once __DIR__ . '/../BE/notifications-lib.php';
        $unreadCount = reuse_unread_count($conn, (int)$_SESSION['user_id']);
    } catch (Throwable $e) {
        error_log('Notification badge: ' . $e->getMessage());
    }
}
$unreadLabel = $unreadCount > 9 ? '9+' : (string)$unreadCount;
$bellLabel = __('nav.notifications') . ($unreadCount > 0 ? ' (' . __('nav.unread', ['n' => $unreadCount]) . ')' : '');

$languages = reuse_languages();
$currentLang = reuse_current_lang();
$currentMeta = $languages[$currentLang];
$queryString = (string)($_SERVER['QUERY_STRING'] ?? '');
$langReturn = 'layout.php?' . ($queryString !== '' ? $queryString : 'page=home');
$csrf = htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="<?php echo e($currentMeta['html']); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php _e('meta.title'); ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">

    <link rel="stylesheet" href="./assets/css/variables.css?v=4">
    <link rel="stylesheet" href="./assets/css/style.css?v=4">
    <link rel="stylesheet" href="./assets/css/layout.css?v=4">
    <link rel="stylesheet" href="./assets/css/password-toggle.css?v=1">
    <script src="./assets/js/password-toggle.js?v=1" defer></script>
    <script src="./assets/js/header-menu.js?v=2" defer></script>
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
        <nav class="header-nav" aria-label="<?php echo e(__('nav.main')); ?>">

            <!-- Icon + cờ dùng chung -->
            <svg class="nav-sprite" aria-hidden="true" focusable="false">
                <symbol id="ico-cart" viewBox="0 0 24 24"><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.6 12.4a1 1 0 0 0 1 .8h9.2a1 1 0 0 0 1-.8L21 7H6"/></symbol>
                <symbol id="ico-swap" viewBox="0 0 24 24"><polyline points="17 1 21 5 17 9"/><path d="M3 11V9a4 4 0 0 1 4-4h14"/><polyline points="7 23 3 19 7 15"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/></symbol>
                <symbol id="ico-orders" viewBox="0 0 24 24"><path d="M21 8l-9-5-9 5v8l9 5 9-5z"/><path d="M3.3 7.5L12 12.5l8.7-5"/><line x1="12" y1="22" x2="12" y2="12.5"/></symbol>
                <symbol id="ico-bell" viewBox="0 0 24 24"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.7 21a2 2 0 0 1-3.4 0"/></symbol>
                <symbol id="ico-wallet" viewBox="0 0 24 24"><rect x="2" y="6" width="20" height="14" rx="2"/><path d="M2 10h20"/><circle cx="17" cy="15" r="1"/></symbol>
                <symbol id="ico-user" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></symbol>
                <symbol id="ico-logout" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></symbol>
                <symbol id="ico-chevron" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></symbol>

                <symbol id="flag-vn" viewBox="0 0 30 20">
                    <rect width="30" height="20" fill="#DA251D"/>
                    <polygon points="15,4 16.35,8.15 20.71,8.15 17.18,10.71 18.53,14.85 15,12.29 11.47,14.85 12.82,10.71 9.29,8.15 13.65,8.15" fill="#FFFF00"/>
                </symbol>
                <symbol id="flag-gb" viewBox="0 0 30 20">
                    <rect width="30" height="20" fill="#012169"/>
                    <path d="M0 0L30 20M30 0L0 20" stroke="#fff" stroke-width="4"/>
                    <path d="M0 0L30 20M30 0L0 20" stroke="#C8102E" stroke-width="1.6"/>
                    <path d="M15 0V20M0 10H30" stroke="#fff" stroke-width="6"/>
                    <path d="M15 0V20M0 10H30" stroke="#C8102E" stroke-width="3.6"/>
                </symbol>
                <symbol id="flag-cn" viewBox="0 0 30 20">
                    <rect width="30" height="20" fill="#DE2910"/>
                    <polygon points="5.00,2.00 5.67,4.07 7.85,4.07 6.09,5.35 6.76,7.43 5.00,6.15 3.24,7.43 3.91,5.35 2.15,4.07 4.33,4.07" fill="#FFDE00"/>
                    <polygon points="9.14,2.51 9.62,1.97 9.25,1.34 9.91,1.63 10.39,1.08 10.33,1.80 11.00,2.09 10.29,2.25 10.22,2.97 9.85,2.35" fill="#FFDE00"/>
                    <polygon points="11.01,4.14 11.66,3.82 11.56,3.10 12.07,3.62 12.72,3.30 12.38,3.95 12.88,4.47 12.17,4.34 11.83,4.99 11.73,4.27" fill="#FFDE00"/>
                    <polygon points="11.04,6.73 11.76,6.70 11.96,6.00 12.21,6.68 12.94,6.66 12.37,7.10 12.62,7.79 12.01,7.38 11.44,7.83 11.64,7.13" fill="#FFDE00"/>
                    <polygon points="9.22,8.38 9.90,8.63 10.35,8.06 10.32,8.79 11.00,9.05 10.30,9.24 10.26,9.96 9.87,9.36 9.16,9.55 9.62,8.98" fill="#FFDE00"/>
                </symbol>
            </svg>

            <a href="layout.php?page=home" class="nav-link"><?php _e('nav.home'); ?></a>

            <?php if ($isLoggedIn): ?>

                <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                    <a href="layout.php?page=admin-orders" class="nav-link nav-admin"><?php _e('nav.admin'); ?></a>
                <?php endif; ?>

                <a href="layout.php?page=create-product" class="nav-cta"><?php _e('nav.post'); ?></a>

                <!-- Chuông thông báo -->
                <a href="layout.php?page=notifications" class="nav-bell"
                   title="<?php echo e(__('nav.notifications')); ?>"
                   aria-label="<?php echo e($bellLabel); ?>">
                    <svg class="nav-ico" aria-hidden="true"><use href="#ico-bell"/></svg>
                    <?php if ($unreadCount > 0): ?>
                        <span class="nav-badge" aria-hidden="true"><?php echo e($unreadLabel); ?></span>
                    <?php endif; ?>
                </a>

            <?php endif; ?>

            <!-- Chọn ngôn ngữ -->
            <div class="nav-dropdown" data-nav-dropdown>
                <button type="button" class="nav-link nav-dropdown-toggle nav-lang-toggle"
                        data-nav-toggle aria-expanded="false" aria-controls="lang-menu"
                        aria-label="<?php echo e(__('lang.change')); ?>">
                    <svg class="flag" aria-hidden="true"><use href="#flag-<?php echo e($currentMeta['flag']); ?>"/></svg>
                    <strong class="nav-lang-code"><?php echo e($currentMeta['code']); ?></strong>
                    <svg class="nav-ico nav-chevron" aria-hidden="true"><use href="#ico-chevron"/></svg>
                </button>

                <div class="nav-dropdown-menu nav-lang-menu" id="lang-menu" data-nav-menu hidden>
                    <form action="../BE/language-data.php" method="POST" data-lang-form>
                        <input type="hidden" name="csrf_token" value="<?php echo $csrf; ?>">
                        <input type="hidden" name="return" value="<?php echo e($langReturn); ?>">
                        <p class="lang-menu-title" id="lang-menu-title">Chọn ngôn ngữ / Language</p>
                        <div role="radiogroup" aria-labelledby="lang-menu-title">
                            <?php foreach ($languages as $code => $meta): ?>
                                <label class="lang-option">
                                    <input type="radio" name="lang" value="<?php echo e($code); ?>"<?php echo $code === $currentLang ? ' checked' : ''; ?>>
                                    <svg class="flag" aria-hidden="true"><use href="#flag-<?php echo e($meta['flag']); ?>"/></svg>
                                    <span><?php echo e($meta['name']); ?></span>
                                    <span class="lang-code"><?php echo e($meta['code']); ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                        <noscript><button type="submit" class="lang-apply"><?php _e('lang.apply'); ?></button></noscript>
                    </form>
                </div>
            </div>

            <?php if ($isLoggedIn): ?>

                <!-- Dropdown Tài khoản -->
                <div class="nav-dropdown" data-nav-dropdown>
                    <button type="button" class="nav-link nav-dropdown-toggle"
                            data-nav-toggle aria-expanded="false" aria-controls="account-menu">
                        <span><?php _e('nav.account'); ?></span>
                        <svg class="nav-ico nav-chevron" aria-hidden="true"><use href="#ico-chevron"/></svg>
                    </button>

                    <div class="nav-dropdown-menu" id="account-menu" data-nav-menu hidden>
                        <div class="nav-menu-head">
                            <?php _e('nav.hello'); ?>
                            <strong><?php echo e($_SESSION['fullname'] ?? __('nav.hello_fallback')); ?></strong>
                        </div>

                        <a href="layout.php?page=cart" class="nav-menu-item">
                            <svg class="nav-ico" aria-hidden="true"><use href="#ico-cart"/></svg><?php _e('nav.cart'); ?>
                        </a>
                        <a href="layout.php?page=barter" class="nav-menu-item is-swap">
                            <svg class="nav-ico" aria-hidden="true"><use href="#ico-swap"/></svg><?php _e('nav.barter'); ?>
                        </a>
                        <a href="layout.php?page=my-orders" class="nav-menu-item">
                            <svg class="nav-ico" aria-hidden="true"><use href="#ico-orders"/></svg><?php _e('nav.orders'); ?>
                        </a>
                        <a href="layout.php?page=wallet" class="nav-menu-item">
                            <svg class="nav-ico" aria-hidden="true"><use href="#ico-wallet"/></svg><?php _e('nav.wallet'); ?>
                        </a>
                        <a href="layout.php?page=profile" class="nav-menu-item">
                            <svg class="nav-ico" aria-hidden="true"><use href="#ico-user"/></svg><?php _e('nav.profile'); ?>
                        </a>

                        <div class="nav-menu-divider" role="separator"></div>

                        <!-- Đăng xuất -->
                        <form action="../BE/logout-data.php" method="POST">
                            <input type="hidden" name="csrf_token" value="<?php echo $csrf; ?>">
                            <button type="submit" class="nav-menu-item is-danger">
                                <svg class="nav-ico" aria-hidden="true"><use href="#ico-logout"/></svg><?php _e('nav.logout'); ?>
                            </button>
                        </form>
                    </div>
                </div>

            <?php else: ?>

                <a href="layout.php?page=login" class="nav-link"><?php _e('nav.login'); ?></a>
                <a href="layout.php?page=register" class="nav-button"><?php _e('nav.register'); ?></a>

            <?php endif; ?>

        </nav>
    </div>
</header>

<main class="main-content">
    <div class="content-container">