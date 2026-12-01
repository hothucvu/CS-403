
<?php

if (!function_exists('e')) {
    function e($value): string {
        return htmlspecialchars(
            (string)$value,
            ENT_QUOTES,
            'UTF-8'
        );
    }
}

if (!function_exists('reuse_image_src')) {
    function reuse_image_src(?string $value): string {
        $value = trim((string)$value);
        $fallback = './assets/image/ban-phim-co.png';
        if ($value === '' || str_contains($value, '..') || preg_match('/[\x00-\x1F\\?#]/', $value)) return $fallback;
        foreach (['./assets/image/', './assets/images/', './assets/uploads/'] as $prefix) {
            if (str_starts_with($value, $prefix) && preg_match('/^[a-zA-Z0-9_\/.\-]+$/', $value)) {
                return is_file(dirname(__DIR__) . '/' . substr($value, 2)) ? $value : $fallback;
            }
        }
        return $fallback;
    }
}

if (!function_exists('page_url')) {
    function page_url(string $page, array $params = []): string {
        return 'layout.php?' . http_build_query(
            ['page' => $page] + $params
        );
    }
}
