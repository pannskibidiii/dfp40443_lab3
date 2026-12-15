<?php
const TIMEOUT = 900; // 15 minit, dalam saat | 15 minutes, in seconds
date_default_timezone_set('Asia/Kuala_Lumpur');


// Kuki sesi yang selamat | A secure session cookie
session_set_cookie_params([
 'httponly' => true,
 'samesite' => 'Lax',
 'secure' => !empty($_SERVER['HTTPS']), // aktif dengan HTTPS | on with HTTPS
]);
session_start();


/** Tamatkan sesi sepenuhnya | End the session completely */
function end_session(): void
{
 session_unset();
 setcookie(session_name(), '', time() - 3600, '/'); // padam kuki | delete cookie
 session_destroy();
}


/** Benarkan pengguna yang telah log masuk sahaja | Allow logged-in users only */
function require_login(): void
{
 if (($_SESSION['authenticated'] ?? false) !== true) {
    header('Location: login.php?error=login');
    exit;
    }

    if (time() - $_SESSION['last_activity'] > TIMEOUT) {end_session();
        header('Location: login.php?error=timeout');
        exit;
    }

 $_SESSION['last_activity'] = time();
 
}