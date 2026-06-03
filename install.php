<?php
declare(strict_types=1);

$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'apex_secure';

$server = mysqli_connect($host, $user, $pass);

if (!$server) {
    exit('MySQL connection failed. Start MySQL in XAMPP first.');
}

mysqli_query($server, "CREATE DATABASE IF NOT EXISTS $db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
mysqli_select_db($server, $db);

mysqli_query($server, "CREATE TABLE IF NOT EXISTS roles (
  id INT PRIMARY KEY AUTO_INCREMENT,
  role_name VARCHAR(30) NOT NULL UNIQUE,
  description VARCHAR(160) NOT NULL
)");

mysqli_query($server, "CREATE TABLE IF NOT EXISTS users (
  id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(80) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role_id INT NOT NULL,
  status ENUM('Active', 'Pending', 'Locked') NOT NULL DEFAULT 'Active',
  bio TEXT,
  profile_photo VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_users_roles FOREIGN KEY (role_id) REFERENCES roles(id)
)");

mysqli_query($server, "INSERT IGNORE INTO roles (id, role_name, description) VALUES
(1, 'Admin', 'Can create, read, update, and delete users'),
(2, 'User', 'Can login and manage personal profile')");

$adminPassword = password_hash('Admin@123', PASSWORD_DEFAULT);
$stmt = mysqli_prepare($server, "INSERT INTO users (id, name, email, password_hash, role_id, status, bio)
    VALUES (1, ?, ?, ?, 1, 'Active', ?)
    ON DUPLICATE KEY UPDATE name = VALUES(name), password_hash = VALUES(password_hash), role_id = 1, status = 'Active'");
$name = 'Admin Root';
$email = 'admin@apex.local';
$bio = 'System administrator for the demo.';
mysqli_stmt_bind_param($stmt, 'ssss', $name, $email, $adminPassword, $bio);
mysqli_stmt_execute($stmt);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Installed | ApexSecure</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="auth-page">
  <main class="auth-card">
    <p class="eyebrow">Setup Complete</p>
    <h1>ApexSecure is ready</h1>
    <p class="validation-note">Database, tables, roles, and seeded admin account were created.</p>
    <p><strong>Email:</strong> admin@apex.local<br><strong>Password:</strong> Admin@123</p>
    <a class="primary-btn" href="login.php">Go to Login</a>
  </main>
</body>
</html>
