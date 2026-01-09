<?php
if (!defined('APPPATH')) {
    define('APPPATH', __DIR__ . '/../');
}

if (!function_exists('base_url')) {
    function base_url($path = '') {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
        $base = $scriptDir === '/' ? '' : $scriptDir;
        $normalized = $base . '/' . ltrim($path, '/');
        return $scheme . '://' . $host . $normalized;
    }
}
