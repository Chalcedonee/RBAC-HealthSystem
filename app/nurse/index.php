<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../functions/rbac.php';

// Only Admin and Nurse accounts can access this dashboard
requireRole($pdo, ['Admin', 'Nurse'], '../../login.php');

// Check Nurse permissions
requirePermission($pdo, 'view_records', '../../login.php');

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nurse Dashboard</title>
</head>

<body>

  <h2>Nurse Dashboard</h2>

  <p>
    Welcome, <?= htmlspecialchars($_SESSION['full_name'] ?? '') ?>!
  </p>

  <h3>Patient Records</h3>

  <p>View the patient records you have created.</p>

  <?php if (can($pdo, 'create_records')): ?>
    <a href="create_record.php">Create Patient Record</a>
  <?php endif; ?>

  <br><br>

  <a href="../../auth/logout.php">Sign out</a>

</body>

</html>