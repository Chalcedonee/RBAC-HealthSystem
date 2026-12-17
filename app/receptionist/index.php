<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../functions/rbac.php';

// Only Receptionists can access this dashboard
requireRole($pdo, ['Receptionist'], '../../login.php');

// Check registration permission
requirePermission($pdo, 'register_patients', '../../login.php');

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Receptionist Dashboard</title>
</head>

<body>

  <h2>Receptionist Dashboard</h2>

  <p>
    Welcome, <?= htmlspecialchars($_SESSION['full_name'] ?? '') ?>!
  </p>

  <h3>Patient Registration</h3>

  <p>Register new patients in the healthcare system.</p>

  <?php if (can($pdo, 'register_patients')): ?>
    <a href="register_patient.php">Register New Patient</a>
  <?php endif; ?>

  <br><br>

  <a href="../../auth/logout.php">Sign out</a>

</body>

</html>