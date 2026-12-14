<?php
// Tetapan HttpOnly pada kuki sesi sebelum session_start() (Langkah 6)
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

// Tempoh tamat masa lalai: 900 saat (tukar kepada 10 untuk Langkah 5)
define('TIMEOUT', 900);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

$users = require __DIR__ . '/users.php';
$matchedUser = null;

foreach ($users as $user) {
    if (strcasecmp($user['email'], $email) === 0) {
        $matchedUser = $user;
        break;
    }
}

if (!$matchedUser || !password_verify($password, $matchedUser['password_hash'])) {
    header('Location: login.php?error=1');
    exit;
}

// Jana semula Session ID baharu setiap kali berjaya log masuk (Langkah 6)
session_regenerate_id(true);

$_SESSION['user'] = [
    'id'            => $matchedUser['id'],
    'name'          => $matchedUser['name'],
    'email'         => $matchedUser['email'],
    'role'          => $matchedUser['role'],
    'timeout'       => TIMEOUT,
    'last_activity' => time(),
];

header('Location: dashboard.php');
exit;