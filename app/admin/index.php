<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../functions/rbac.php';

// Only Admin accounts can access this dashboard
requireRole($pdo, ['Admin'], '../../login.php');

// Admin must have permission to manage user accounts
requirePermission($pdo, 'manage_users', '../../login.php');

// Retrieve all user accounts
$users = $pdo->query(
  "SELECT
        u.user_id,
        u.full_name,
        u.username,
        r.role_name,
        u.account_status
     FROM users u
     JOIN roles r ON r.role_id = u.role_id
     ORDER BY u.user_id ASC"
)->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
</head>

<body>

  <h2>Admin Dashboard</h2>

  <p>
    Welcome, <?= htmlspecialchars($_SESSION['full_name'] ?? '') ?>!
  </p>

  <h3>User Account Management</h3>

  <p>View all registered accounts in the healthcare system.</p>

  <table border="1" cellpadding="6">

    <tr>
      <th>User ID</th>
      <th>Full Name</th>
      <th>Username</th>
      <th>Role</th>
      <th>Account Status</th>
    </tr>

    <?php foreach ($users as $u): ?>

      <tr>
        <td><?= htmlspecialchars($u['user_id']) ?></td>
        <td><?= htmlspecialchars($u['full_name']) ?></td>
        <td><?= htmlspecialchars($u['username']) ?></td>
        <td><?= htmlspecialchars($u['role_name']) ?></td>
        <td><?= htmlspecialchars($u['account_status']) ?></td>
      </tr>

    <?php endforeach; ?>

  </table>

  <br>

  <a href="../../auth/logout.php">Sign out</a>

</body>

</html>