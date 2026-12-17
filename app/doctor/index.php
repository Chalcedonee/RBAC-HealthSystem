<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../functions/rbac.php';

// Only Doctors can access this dashboard
requireRole($pdo, ['Doctor'], '../../login.php');

// Doctor must have permission to view records
requirePermission($pdo, 'view_records', '../../login.php');

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Doctor Dashboard</title>
</head>

<body>

  <h2>Doctor Dashboard</h2>

  <p>
    Welcome, <?= htmlspecialchars($_SESSION['full_name'] ?? '') ?>!
  </p>

  <h3>Patient Records</h3>

  <p>View and manage patient medical records.</p>

  <?php if (can($pdo, 'view_records')): ?>
    <a href="#">View Medical Records</a><br>
  <?php endif; ?>

  <?php if (can($pdo, 'edit_records')): ?>
    <a href="#">Edit Medical Records</a><br>
  <?php endif; ?>

  <?php if (can($pdo, 'mark_records_done')): ?>
    <a href="#">Mark Records as Done</a><br>
  <?php endif; ?>

  <br>

  <a href="../../auth/logout.php">Sign out</a>

</body>

</html>