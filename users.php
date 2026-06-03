<?php

require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/helpers.php';
require_admin();

$users = $pdo->query(
    'SELECT users.id, users.name, users.email, users.phone, users.created_at, roles.name AS role
     FROM users
     INNER JOIN roles ON roles.id = users.role_id
     ORDER BY users.id DESC'
)->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>User Management</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <main class="shell">
        <nav class="topbar">
            <a class="brand" href="dashboard.php">User Management System</a>
            <div class="nav">
                <a class="nav-link" href="dashboard.php">Dashboard</a>
                <a class="nav-link" href="profile.php">Profile</a>
                <a class="nav-link active" href="users.php">Users</a>
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </nav>
        <section class="panel">
            <h1>User Management</h1>
            <p class="muted">Admin dashboard with all registered users.</p>
        </section>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Phone</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= (int) $user['id']; ?></td>
                            <td><?= e($user['name']); ?></td>
                            <td><?= e($user['email']); ?></td>
                            <td><?= e($user['role']); ?></td>
                            <td><?= e($user['phone']); ?></td>
                            <td><?= e($user['created_at']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
