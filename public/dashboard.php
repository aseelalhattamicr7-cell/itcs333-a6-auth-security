<?php
declare(strict_types=1);

// ITCS333 A6 — Protected dashboard.

ini_set('session.use_strict_mode', '1');

session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
    'path' => '/',
]);

session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php', true, 302);
    exit;
}

$username = htmlspecialchars(
    $_SESSION['username'] ?? 'User',
    ENT_QUOTES,
    'UTF-8'
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Dashboard</title>
</head>
<body>

    <h1>Dashboard</h1>

    <p>
        Welcome, <?= $username ?>!
    </p>

    <p>You are successfully logged in.</p>

    <p>
        <a href="logout.php">Logout</a>
    </p>

</body>
</html>
