<?php
/** Đa ngôn ngữ: vi (mặc định), en, zh. Lưu trong $_SESSION['lang'] và cookie reuse_lang. */

if (!function_exists('reuse_languages')) {
    function reuse_languages(): array {
        return [
            'vi' => ['name' => 'Tiếng Việt', 'code' => 'VI', 'locale' => 'vi-VN', 'html' => 'vi', 'flag' => 'vn'],
            'en' => ['name' => 'English', 'code' => 'EN', 'locale' => 'en-US', 'html' => 'en', 'flag' => 'gb'],
            'zh' => ['name' => '中文 (简体)', 'code' => 'ZH', 'locale' => 'zh-CN', 'html' => 'zh-CN', 'flag' => 'cn'],
        ];
    }
}

if (!function_exists('reuse_current_lang')) {
    function reuse_current_lang(): string {
        static $lang = null;
        if ($lang !== null) {
            return $lang;
        }
        $candidate = (string)($_SESSION['lang'] ?? $_COOKIE['reuse_lang'] ?? 'vi');
        $lang = isset(reuse_languages()[$candidate]) ? $candidate : 'vi';
        return $lang;
    }
}

if (!function_exists('__')) {
    function __(string $key, array $params = []): string {
        static $dictionaries = [];
        $text = null;
        foreach (array_unique([reuse_current_lang(), 'vi']) as $code) {
            if (!isset($dictionaries[$code])) {
                $file = __DIR__ . '/../lang/' . $code . '.php';
                $dictionaries[$code] = is_file($file) ? (require $file) : [];
            }
            if (isset($dictionaries[$code][$key])) {
                $text = $dictionaries[$code][$key];
                break;
            }
        }
        $text ??= $key;
        if ($params) {
            $pairs = [];
            foreach ($params as $name => $value) {
                $pairs['{' . $name . '}'] = (string)$value;
            }
            $text = strtr($text, $pairs);
        }
        return $text;
    }
}

if (!function_exists('_e')) {
    function _e(string $key, array $params = []): void {
        echo htmlspecialchars(__($key, $params), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('reuse_number')) {
    function reuse_number(float $value, int $decimals = 0): string {
        return reuse_current_lang() === 'vi'
            ? number_format($value, $decimals, ',', '.')
            : number_format($value, $decimals, '.', ',');
    }
}