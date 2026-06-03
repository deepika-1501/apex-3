<?php

require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/helpers.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';

    $statement = $pdo->prepare(
        'SELECT users.id, users.name, users.email, users.password_hash, users.profile_image, roles.name AS role
         FROM users
         INNER JOIN roles ON roles.id = users.role_id
         WHERE users.email = ?'
    );
    $statement->execute([$email]);
    $user = $statement->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        unset($user['password_hash']);
        $_SESSION['user'] = $user;
        redirect('dashboard.php');
    }

    $error = 'Invalid email or password.';
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <main class="auth-shell">
        <section class="login-card">
            <h1>Login</h1>
            <?php if ($error): ?><div class="alert"><?= e($error); ?></div><?php endif; ?>
            <form method="post">
                <label>Username</label>
                <input name="email" type="text" required>
                <label>Password</label>
                <div class="password-field">
                    <input id="password" name="password" type="password" required>
                    <button type="button" onclick="togglePassword()">Show</button>
                </div>
                <button class="login-button" type="submit">Login</button>
                <p class="auth-link">Don't have an account? <a href="register.php">Register here</a></p>
            </form>
        </section>
    </main>
    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>
</html>
