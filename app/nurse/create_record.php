<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../functions/rbac.php';

// Allow Admin and Nurse
requireRole($pdo, ['Admin', 'Nurse'], '../../login.php');

// Check permission
requirePermission($pdo, 'create_records', '../../login.php');

$error = '';
$success = '';

// Get registered patients
$stmt = $pdo->query(
  "SELECT patient_id, full_name
     FROM patients
     ORDER BY full_name ASC"
);

$patients = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $patient_id = $_POST['patient_id'] ?? '';
  $medical_notes = trim($_POST['medical_notes'] ?? '');

  if (empty($patient_id) || empty($medical_notes)) {

    $error = 'Please select a patient and enter medical notes.';
  } else {

    // Verify that the selected patient exists
    $check = $pdo->prepare(
      "SELECT patient_id FROM patients WHERE patient_id = :patient_id"
    );

    $check->execute([
      ':patient_id' => $patient_id
    ]);

    if (!$check->fetch()) {

      $error = 'Selected patient does not exist.';
    } else {

      $sql = "INSERT INTO patient_records
                    (patient_id, created_by, medical_notes)
                    VALUES
                    (:patient_id, :created_by, :medical_notes)";

      $stmt = $pdo->prepare($sql);

      $stmt->execute([
        ':patient_id' => $patient_id,
        ':created_by' => $_SESSION['user_id'],
        ':medical_notes' => $medical_notes
      ]);

      $success = 'Patient record successfully created!';
    }
  }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Patient Record</title>
</head>

<body>

  <h2>Create Patient Record</h2>

  <a href="index.php">Back to Dashboard</a>

  <?php if ($error): ?>
    <p style="color: red;">
      <?= htmlspecialchars($error) ?>
    </p>
  <?php endif; ?>

  <?php if ($success): ?>
    <p style="color: green;">
      <?= htmlspecialchars($success) ?>
    </p>
  <?php endif; ?>

  <form method="POST">

    <label for="patient_id">Select Patient:</label><br>

    <select name="patient_id" id="patient_id" required>

      <option value="">Choose a patient</option>

      <?php foreach ($patients as $patient): ?>

        <option value="<?= htmlspecialchars($patient['patient_id']) ?>">
          <?= htmlspecialchars($patient['full_name']) ?>
        </option>

      <?php endforeach; ?>

    </select>

    <br><br>

    <label for="medical_notes">Medical Notes:</label><br>

    <textarea
      name="medical_notes"
      id="medical_notes"
      rows="5"
      cols="40"
      required></textarea>

    <br><br>

    <button type="submit">Save Patient Record</button>

  </form>

</body>

</html>