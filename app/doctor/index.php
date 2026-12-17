<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../functions/rbac.php';

requireRole($pdo, ['Admin', 'Doctor'], '../../login.php');
requirePermission($pdo, 'view_patients', '../../login.php');
?>
<h2>Doctor Dashboard</h2>
<p>Welcome, <?= htmlspecialchars($_SESSION['full_name'] ?? '') ?></p>

<h3>Patients</h3>
<p>Patient list goes here.</p>

<?php if (can($pdo, 'view_records')): ?>
  <a href="#">View Medical Records</a><br>
<?php endif; ?>

<?php if (can($pdo, 'edit_records')): ?>
  <a href="#">Edit Medical Records</a><br>
<?php endif; ?>

<?php if (can($pdo, 'edit_patients')): ?>
  <a href="#">Edit Patient Info</a><br>
<?php endif; ?>

<?php if (can($pdo, 'prescribe')): ?>
  <a href="#">Write Prescription</a><br>
<?php endif; ?>

<?php if (can($pdo, 'delete_patients')): ?>
  <a href="#">Delete Patient</a><br> <!-- doctor never sees this -->
<?php endif; ?>

<br>
<a href="../../auth/logout.php">Sign out</a>