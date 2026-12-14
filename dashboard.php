<?php
require_once __DIR__ . '/session_guard.php';

$pageTitle = 'Dashboard';
require_once __DIR__ . '/header.php';

$user = $_SESSION['user'];
?>

<h2>Dashboard</h2>
<p>Nama: <?= e($user['name']) ?></p>
<p>Emel: <?= e($user['email']) ?></p>
<p>Peranan: <?= e($user['role']) ?></p>

<p><a href="logout.php">Log Keluar</a></p>

<?php require_once __DIR__ . '/footer.php'; ?>
