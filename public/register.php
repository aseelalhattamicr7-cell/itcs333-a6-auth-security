<?php
declare(strict_types=1);

// ITCS333 A6 — Registration page.

require_once __DIR__ . '/../src/users.php';
require_once __DIR__ . '/../src/csrf.php';

ini_set('session.use_strict_mode', '1');

session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
    'path' => '/',
]);

session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!csrf_validate($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        $error = 'Invalid CSRF token.';
    } else {

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            $error = 'Please enter a username and password.';
        } elseif (strlen($username) > 50) {
            $error = 'Username must not exceed 50 characters.';
        } else {

            if (user_create($username, $password)) {
                header('Location: login.php', true, 302);
                exit;
            }

            $error = 'Registration failed. Username may already exist.';
        }
    }
}

$token = csrf_token();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Register</title>
</head>
<body>

    <h1>Register</h1>

    <?php if ($error !== ''): ?>
        <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="post" action="register.php">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>"
        >

        <label>
            Username
            <input type="text" name="username" required>
        </label>

        <br>

        <label>
            Password
            <input type="password" name="password" required>
        </label>

        <br>

        <button type="submit">Register</button>

    </form>

    <p>
        Already have an account?
        <a href="login.php">Login</a>
    </p>

</body>
</html>
