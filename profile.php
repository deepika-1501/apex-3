<?php

require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/helpers.php';
require_login();

$error = '';
$userId = (int) current_user()['id'];
$statement = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$statement->execute([$userId]);
$profile = $statement->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $bio = trim($_POST['bio'] ?? '');
    $image = $profile['profile_image'];

    try {
        $newImage = upload_image($_FILES['profile_image'] ?? []);
        if ($newImage) {
            $image = $newImage;
        }
    } catch (RuntimeException $exception) {
        $error = $exception->getMessage();
    }

    if (!$error && $name !== '') {
        $statement = $pdo->prepare('UPDATE users SET name = ?, phone = ?, bio = ?, profile_image = ? WHERE id = ?');
        $statement->execute([$name, $phone, $bio, $image, $userId]);
        refresh_user($pdo);
        redirect('dashboard.php');
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profile</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <main class="shell">
        <nav class="topbar">
            <a class="brand" href="dashboard.php">User Management System</a>
            <div class="nav">
                <a class="nav-link" href="dashboard.php">Dashboard</a>
                <a class="nav-link active" href="profile.php">Profile</a>
                <?php if (is_admin()): ?><a class="nav-link" href="users.php">Users</a><?php endif; ?>
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </nav>

        <section class="page-area">
            <h1 class="center-title">Edit Your Profile</h1>
            <p class="subtitle">Manage your account information and upload your profile picture</p>
            <?php if ($error): ?><div class="alert"><?= e($error); ?></div><?php endif; ?>

            <form method="post" enctype="multipart/form-data">
                <div class="profile-edit-grid">
                    <div class="white-card">
                        <h2 class="card-title">Your Photo</h2>
                        <?php $avatar = $profile['profile_image'] ? UPLOAD_URL . $profile['profile_image'] : 'https://ui-avatars.com/api/?name=' . urlencode($profile['name']) . '&background=f6c453&color=1f2937'; ?>
                        <div class="photo-frame edit-photo-frame">
                            <img class="profile-photo" src="<?= e($avatar); ?>" alt="Profile picture">
                        </div>
                        <label>Profile Picture</label>
                        <input name="profile_image" type="file" accept="image/jpeg,image/png,image/webp">
                        <p class="help-text">Upload JPG, PNG, or WEBP image below 2 MB.</p>
                    </div>

                    <div class="white-card">
                        <h2 class="card-title">Account Information</h2>
                        <div class="card-line"></div>

                        <label>Username</label>
                        <input value="<?= e(strtok($profile['email'], '@')); ?>" disabled>
                        <p class="help-text">Your username cannot be changed</p>

                        <div class="grid">
                            <div>
                                <label>Full Name</label>
                                <input name="name" value="<?= e($profile['name']); ?>" required>
                            </div>
                            <div>
                                <label>Phone</label>
                                <input name="phone" value="<?= e($profile['phone']); ?>">
                            </div>
                        </div>

                        <label>Email Address</label>
                        <input value="<?= e($profile['email']); ?>" disabled>

                        <label>Bio</label>
                        <textarea name="bio"><?= e($profile['bio']); ?></textarea>

                        <div class="actions left-actions">
                            <button class="primary-action" type="submit">Save Profile</button>
                            <a class="secondary-action" href="dashboard.php">Cancel</a>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
