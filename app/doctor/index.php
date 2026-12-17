<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../functions/rbac.php';

// Allow Admin and Doctor
requireRole($pdo, ['Admin', 'Doctor'], '../../login.php');

// Check permission
requirePermission($pdo, 'view_records', '../../login.php');

// Retrieve all patients and their medical records
$sql = "SELECT
            p.patient_id,
            p.full_name,
            pr.record_id,
            pr.medical_notes,
            pr.record_status
        FROM patients p
        LEFT JOIN patient_records pr
            ON p.patient_id = pr.patient_id
        ORDER BY p.patient_id DESC, pr.record_id DESC";

$stmt = $pdo->query($sql);
$patients = $stmt->fetchAll(PDO::FETCH_ASSOC);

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

  <h3>Patient List</h3>

  <table border="1" cellpadding="8">

    <tr>
      <th>Patient ID</th>
      <th>Patient Name</th>
      <th>Medical Record</th>
      <th>Status</th>
      <th>Actions</th>
    </tr>

    <?php foreach ($patients as $patient): ?>

      <tr>
        <td>
          <?= htmlspecialchars($patient['patient_id']) ?>
        </td>

        <td>
          <?= htmlspecialchars($patient['full_name']) ?>
        </td>

        <td>
          <?= $patient['record_id']
            ? htmlspecialchars($patient['medical_notes'])
            : 'No medical record yet' ?>
        </td>

        <td>
          <?= htmlspecialchars($patient['record_status'] ?? 'No Record') ?>
        </td>

        <td>
          <?php if ($patient['record_id']): ?>

            <?php if (can($pdo, 'view_records')): ?>
              <a href="view_record.php?id=<?= urlencode($patient['record_id']) ?>">
                View
              </a>
            <?php endif; ?>

            <?php if (can($pdo, 'edit_records')): ?>
              |
              <a href="edit_record.php?id=<?= urlencode($patient['record_id']) ?>">
                Edit
              </a>
            <?php endif; ?>

          <?php else: ?>

            No actions available

          <?php endif; ?>
        </td>
      </tr>

    <?php endforeach; ?>

  </table>

  <?php if (empty($patients)): ?>
    <p>No patients have been registered yet.</p>
  <?php endif; ?>

  <br>

  <a href="../../auth/logout.php">Sign out</a>

</body>

</html>