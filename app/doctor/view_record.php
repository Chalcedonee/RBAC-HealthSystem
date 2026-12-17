<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../functions/rbac.php';

// Allow Admin and Doctor
requireRole($pdo, ['Admin', 'Doctor'], '../../login.php');

// Check viewing permission
requirePermission($pdo, 'view_records', '../../login.php');

// Get and validate record ID
$record_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$record_id || $record_id <= 0) {
  http_response_code(400);
  exit("Invalid record ID.");
}

// Retrieve the selected record and patient information
$sql = "SELECT
            pr.record_id,
            pr.medical_notes,
            pr.record_status,
            pr.created_at,
            pr.updated_at,
            p.patient_id,
            p.full_name,
            p.date_of_birth,
            p.sex,
            p.contact_number,
            p.address,
            u.full_name AS nurse_name
        FROM patient_records pr
        JOIN patients p ON p.patient_id = pr.patient_id
        JOIN users u ON u.user_id = pr.created_by
        WHERE pr.record_id = :record_id
        LIMIT 1";

$stmt = $pdo->prepare($sql);
$stmt->execute([':record_id' => $record_id]);

$record = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$record) {
  http_response_code(404);
  exit("Patient record not found.");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Patient Record</title>
</head>

<body>

  <h2>Patient Record Details</h2>

  <h3>Patient Information</h3>

  <p><strong>Patient ID:</strong>
    <?= htmlspecialchars($record['patient_id']) ?>
  </p>

  <p><strong>Full Name:</strong>
    <?= htmlspecialchars($record['full_name']) ?>
  </p>

  <p><strong>Date of Birth:</strong>
    <?= htmlspecialchars($record['date_of_birth']) ?>
  </p>

  <p><strong>Sex:</strong>
    <?= htmlspecialchars($record['sex']) ?>
  </p>

  <p><strong>Contact Number:</strong>
    <?= htmlspecialchars($record['contact_number'] ?? '') ?>
  </p>

  <p><strong>Address:</strong>
    <?= htmlspecialchars($record['address'] ?? '') ?>
  </p>

  <hr>

  <h3>Medical Record</h3>

  <p><strong>Record ID:</strong>
    <?= htmlspecialchars($record['record_id']) ?>
  </p>

  <p><strong>Medical Notes:</strong></p>

  <p><?= nl2br(htmlspecialchars($record['medical_notes'])) ?></p>

  <p><strong>Status:</strong>
    <?= htmlspecialchars($record['record_status']) ?>
  </p>

  <p><strong>Record Created By:</strong>
    <?= htmlspecialchars($record['nurse_name']) ?>
  </p>

  <p><strong>Date Created:</strong>
    <?= htmlspecialchars($record['created_at']) ?>
  </p>

  <p><strong>Last Updated:</strong>
    <?= htmlspecialchars($record['updated_at']) ?>
  </p>

  <br>

  <a href="index.php">Back to Doctor Dashboard</a>

</body>

</html>