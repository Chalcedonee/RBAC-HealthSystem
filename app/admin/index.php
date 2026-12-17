<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../functions/rbac.php';

requireRole($pdo, ['Admin'], '../../login.php');
requirePermission($pdo, 'manage_users', '../../login.php');

$users = $pdo->query(
    "SELECT u.user_id, u.full_name, u.username, r.role_name, u.account_status
     FROM users u JOIN roles r ON r.role_id = u.role_id"
)->fetchAll(PDO::FETCH_ASSOC);
?>
<h2>All Accounts</h2>
<table border="1" cellpadding="6">
  <tr>
    <th>Name</th><th>Username</th><th>Role</th><th>Status</th>
  </tr>
<?php foreach ($users as $u): ?>
  <tr>
    <td><?= htmlspecialchars($u['full_name']) ?></td>
    <td><?= htmlspecialchars($u['username']) ?></td>
    <td><?= htmlspecialchars($u['role_name']) ?></td>
    <td><?= htmlspecialchars($u['account_status']) ?></td>
  </tr>
<?php endforeach; ?>
</table>
<br>
<a href="../../auth/logout.php">Sign out</a>