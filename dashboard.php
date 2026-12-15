<?php
use function Dfp40443\e;
require_once __DIR__ . '/session_guard.php';
require_once __DIR__ . '/helpers.php';
require_login();
// Baca kuki lama, kemudian simpan masa baharu (30 hari)
// Read the old cookie, then store the new time (30 days)
$last_visit = (string) filter_input(INPUT_COOKIE, 'last_visit');
setcookie('last_visit', date('d/m/Y H:i'), [
 'expires' => time() + 60 * 60 * 24 * 30,
 'path' => '/',
 'httponly' => true,
 'samesite' => 'Lax',
]);
$title = 'Papan Pemuka';
require __DIR__ . '/header.php';
?>
<h1 class="h3">Selamat datang, <?= e($_SESSION['name']) ?></h1>
<p>Lawatan terakhir: <?= $last_visit !== '' ? e($last_visit) : 'lawatan pertama' ?></p>
<a href="logout.php" class="btn btn-outline-danger">Log Keluar</a>
<?php require __DIR__ . '/footer.php'; ?>