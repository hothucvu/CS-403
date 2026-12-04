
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

if (!function_exists('page_url')) {
    function page_url(string $page, array $params = []): string {
        return 'layout.php?' . http_build_query(
            ['page' => $page] + $params
        );
    }
}

// Fallback khi PHP thiếu extension mbstring; ưu tiên iconv để xử lý Unicode.
if (!function_exists('mb_strlen')) {
    function mb_strlen(string $value, ?string $encoding='UTF-8'): int {
        return function_exists('iconv_strlen') ? (int)iconv_strlen($value,$encoding ?: 'UTF-8') : strlen($value);
    }
}
if (!function_exists('mb_substr')) {
    function mb_substr(string $text,int $start,?int $length=null,?string $encoding='UTF-8'): string {
        if(function_exists('iconv_substr'))return (string)iconv_substr($text,$start,$length??PHP_INT_MAX,$encoding ?: 'UTF-8');
        return $length===null?substr($text,$start):substr($text,$start,$length);
    }
}
if (!function_exists('mb_strimwidth')) {
    function mb_strimwidth(string $text,int $start,int $width,string $trimMarker='',?string $encoding='UTF-8'): string {
        $short=mb_substr($text,$start,$width,$encoding);
        return mb_strlen($text,$encoding)>$width?$short.$trimMarker:$short;
    }
}
