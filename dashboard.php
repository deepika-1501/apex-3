<?php

require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/helpers.php';
require_login();

$statement = $pdo->prepare(
    'SELECT users.*, roles.name AS role
     FROM users
     INNER JOIN roles ON roles.id = users.role_id
     WHERE users.id = ?'
);
$statement->execute([(int) current_user()['id']]);
$profile = $statement->fetch();
$avatar = $profile['profile_image'] ? UPLOAD_URL . $profile['profile_image'] : 'https://ui-avatars.com/api/?name=' . urlencode($profile['name']) . '&background=f6c453&color=1f2937';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <main class="shell">
        <nav class="topbar">
            <a class="brand" href="dashboard.php">User Management System</a>
            <div class="nav">
                <a class="nav-link active" href="dashboard.php">Dashboard</a>
                <a class="nav-link" href="profile.php">Profile</a>
                <?php if (is_admin()): ?><a class="nav-link" href="users.php">Users</a><?php endif; ?>
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </nav>

        <section class="page-area">
            <h1 class="page-title">Welcome, <?= e($profile['name']); ?>!</h1>
            <div class="title-line"></div>
            <p class="login-note">You are logged in as a <strong><?= e(strtolower($profile['role'])); ?></strong> user.</p>

            <div class="dashboard-grid">
                <div>
                    <h2 class="section-title">Your Profile Picture</h2>
                    <div class="photo-frame">
                        <img class="profile-photo" src="<?= e($avatar); ?>" alt="Profile picture">
                    </div>
                </div>

                <div>
                    <h2 class="section-title">Your Information</h2>
                    <div class="info-card">
                        <p><strong>Username:</strong> <?= e(strtok($profile['email'], '@')); ?></p>
                        <p><strong>Email:</strong> <?= e($profile['email']); ?></p>
                        <p><strong>Full Name:</strong> <?= e($profile['name']); ?></p>
                        <p><strong>Role:</strong> <span class="role-pill"><?= e($profile['role']); ?></span></p>
                        <p><strong>Member Since:</strong> <?= e(date('F d, Y', strtotime($profile['created_at']))); ?></p>
                        <a class="primary-action" href="profile.php">Edit Profile</a>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
