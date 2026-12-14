<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!empty($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
if (isset($_GET['timeout'])) {
    $error = 'Sesi telah tamat masa. Sila log masuk semula.';
} elseif (isset($_GET['error'])) {
    $error = 'Emel atau kata laluan tidak sah.';
}

$pageTitle = 'Log Masuk';
require_once __DIR__ . '/header.php';
?>

<h2>Log Masuk</h2>

<?php if ($error !== ''): ?>
    <p style="color: red;"><?= e($error) ?></p>
<?php endif; ?>

<form method="POST" action="login_action.php">
    <div>
        <label for="email">Emel:</label><br>
        <input type="email" id="email" name="email" required>
    </div>
    <br>
    <div>
        <label for="password">Kata Laluan:</label><br>
        <input type="password" id="password" name="password" required>
    </div>
    <br>
    <button type="submit">Log Masuk</button>
</form>

<?php require_once __DIR__ . '/footer.php'; ?>