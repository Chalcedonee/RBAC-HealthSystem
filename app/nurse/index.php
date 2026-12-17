<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../functions/rbac.php';

requireRole($pdo, ['Admin', 'Nurse'], '../../login.php');
requirePermission($pdo, 'view_patients', '../../login.php');
?>
<h2>Patients</h2>
<p>Patient list goes here.</p>

<?php if (can($pdo, 'record_vitals')): ?>
  <a href="#">Record Vitals</a><br>
<?php endif; ?>

<?php if (can($pdo, 'delete_patients')): ?>
  <a href="#">Delete Patient</a><br>
<?php endif; ?>

<br>
<a href="../../auth/logout.php">Sign out</a>