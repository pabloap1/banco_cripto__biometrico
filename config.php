<?php
define('APP_NAME', 'Banco Cripto Biometrico');

function default_biometric_api_url() {
    if (!empty($_SERVER['HTTP_HOST'])) {
        $host = preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST']);
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        return $scheme . '://' . $host . ':8000';
    }

    return 'http://127.0.0.1:8000';
}

define('BIOMETRIC_API_URL', getenv('BIOMETRIC_API_URL') ?: default_biometric_api_url());

function money_fmt($value) {
    return '$ ' . number_format((float)$value, 2, ',', '.') . ' USD';
}

function active_class($page) {
    return basename($_SERVER['PHP_SELF']) === $page ? 'is-active' : '';
}

function require_login() {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit();
    }
}
