<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_admin();

$users = mysqli_query($conn, "SELECT users.id, users.name, users.email, users.status, roles.role_name
    FROM users INNER JOIN roles ON roles.id = users.role_id ORDER BY users.id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Users | ApexSecure</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="php-dashboard">
    <section class="table-panel">
      <div class="table-tools">
        <div>
          <p class="eyebrow">Admin CRUD</p>
          <h1>User Records</h1>
        </div>
        <a class="ghost-btn" href="dashboard.php">Back</a>
      </div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th></tr></thead>
          <tbody>
          <?php while ($row = mysqli_fetch_assoc($users)): ?>
            <tr>
              <td><?php echo htmlspecialchars($row['name']); ?></td>
              <td><?php echo htmlspecialchars($row['email']); ?></td>
              <td><span class="role-chip"><?php echo htmlspecialchars($row['role_name']); ?></span></td>
              <td><span class="status-chip <?php echo htmlspecialchars($row['status']); ?>"><?php echo htmlspecialchars($row['status']); ?></span></td>
            </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
      </div>
      <p class="validation-note">Full create/update/delete support is available through <code>api/users.php</code> using prepared statements.</p>
    </section>
  </main>
</body>
</html>
