<?php

const TIMEOUT = 900; // 15 menit sebelum sesi tamat

date_default_timezone_set('Asia/Kuala_Lumpur');

// Kuki sesi yang selamat
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS']),
]);

session_start();

/** Tamatkan sesi sepenuhnya */
function end_session(): void
{
    session_unset();
    setcookie(session_name(), '', time() - 3600, '/');
    session_destroy();
}

/** Benarkan pengguna yang telah log masuk sahaja */
function require_login(): void
{
    if (($_SESSION['authenticated'] ?? false) !== true) {
        header('Location: login.php?error=login');
        exit;
    }

    if (time() - $_SESSION['last_activity'] > TIMEOUT) {
        end_session();
        header('Location: login.php?error=timeout');
        exit;
    }

    $_SESSION['last_activity'] = time();
}