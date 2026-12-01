<?php
/** Tương thích PHP 8.1+ khi bản cài chưa bật mbstring (ví dụ một số XAMPP). */
if (!function_exists('mb_strlen')) {
    function mb_strlen(string $str, ?string $encoding = null): int {
        if (function_exists('iconv_strlen')) {
            $length = iconv_strlen($str, $encoding ?: 'UTF-8');
            if ($length !== false) return $length;
        }
        $matches = preg_split('//u', $str, -1, PREG_SPLIT_NO_EMPTY);
        return is_array($matches) ? count($matches) : strlen($str);
    }
}
if (!function_exists('mb_substr')) {
    function mb_substr(string $str, int $start, ?int $length = null, ?string $encoding = null): string {
        if (function_exists('iconv_substr')) {
            $s = $length === null
                ? iconv_substr($str, $start, iconv_strlen($str, $encoding ?: 'UTF-8'), $encoding ?: 'UTF-8')
                : iconv_substr($str, $start, $length, $encoding ?: 'UTF-8');
            if ($s !== false) return $s;
        }
        $arr = preg_split('//u', $str, -1, PREG_SPLIT_NO_EMPTY);
        if (!is_array($arr)) return substr($str, $start, $length);
        return implode('', array_slice($arr, $start, $length));
    }
}
if (!function_exists('mb_strimwidth')) {
    function mb_strimwidth(string $str, int $start, int $width, string $trimMarker = '', ?string $encoding = null): string {
        $value = mb_substr($str, $start, null, $encoding);
        if (mb_strlen($value, $encoding) <= $width) return $value;
        $available = max(0, $width - mb_strlen($trimMarker, $encoding));
        return mb_substr($value, 0, $available, $encoding) . $trimMarker;
    }
}
