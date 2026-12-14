<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Nilai rujukan TIMEOUT (samakan dengan login_action.php: 900 atau 10 semasa uji)
$timeoutLimit = $_SESSION['user']['timeout'] ?? 900;

// Kawalan laluan: jika belum log masuk, hantar semula ke login.php (Langkah 4)
if (empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

// Semakan tamat masa sesi (Langkah 5)
$lastActivity = $_SESSION['user']['last_activity'] ?? 0;
if ((time() - $lastActivity) > $timeoutLimit) {
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
    header('Location: login.php?timeout=1');
    exit;
}

// Kemas kini masa aktiviti terakhir
$_SESSION['user']['last_activity'] = time();