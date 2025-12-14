<?php
// Auth helpers: require_login() and require_admin()
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!defined('BASE_URL')) {
    define('BASE_URL', '/intranet');
}

function require_login()
{
    if (empty($_SESSION['user'])) {
        header('Location: ' . BASE_URL . '/modules/auth/login.php');
        exit;
    }
}

function require_admin()
{
    require_login();
    if (!isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'admin') {
        header('Location: ' . BASE_URL . '/index.php');
        exit;
    }
}

?>
