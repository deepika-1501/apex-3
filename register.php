<?php

require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/helpers.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName = trim($_POST['last_name'] ?? '');
    $name = trim($firstName . ' ' . $lastName);
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';

    if ($firstName === '' || $lastName === '' || !$email || strlen($password) < 8) {
        $error = 'Enter first name, last name, valid email, and password of minimum 8 characters.';
    } else {
        try {
            $statement = $pdo->prepare('INSERT INTO users (role_id, name, email, password_hash) VALUES (2, ?, ?, ?)');
            $statement->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            redirect('login.php');
        } catch (PDOException $exception) {
            $error = 'Email already exists.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <main class="auth-shell">
        <section class="login-card register-card">
            <h1>Register</h1>
            <?php if ($error): ?><div class="alert"><?= e($error); ?></div><?php endif; ?>
            <form method="post">
                <label>First Name</label>
                <input name="first_name" type="text" required>
                <label>Last Name</label>
                <input name="last_name" type="text" required>
                <label>Username / Email</label>
                <input name="email" type="email" required>
                <label>Password</label>
                <div class="password-field">
                    <input id="password" name="password" type="password" minlength="8" required>
                    <button type="button" onclick="togglePassword()">Show</button>
                </div>
                <button class="login-button" type="submit">Register</button>
                <p class="auth-link">Already have an account? <a href="login.php">Login here</a></p>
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
