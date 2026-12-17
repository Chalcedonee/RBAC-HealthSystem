<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../functions/rbac.php';

// Allow Admin and Doctor
requireRole($pdo, ['Admin', 'Doctor'], '../../login.php');

// Check editing permission
requirePermission($pdo, 'edit_records', '../../login.php');

// Get and validate record ID
$record_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$record_id || $record_id <= 0) {
  http_response_code(400);
  exit("Invalid record ID.");
}

// Retrieve the selected record
$stmt = $pdo->prepare(
  "SELECT record_id, medical_notes, record_status
     FROM patient_records
     WHERE record_id = :record_id
     LIMIT 1"
);

$stmt->execute([':record_id' => $record_id]);
$record = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$record) {
  http_response_code(404);
  exit("Patient record not found.");
}

$message = "";

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $medical_notes = trim($_POST['medical_notes'] ?? '');
  $record_status = $_POST['record_status'] ?? '';

  $allowed_statuses = ['Pending', 'In Progress', 'Done'];

  if ($medical_notes === '') {
    $message = "Medical notes cannot be empty.";
  } elseif (!in_array($record_status, $allowed_statuses, true)) {
    $message = "Invalid record status.";
  } else {

    $update = $pdo->prepare(
      "UPDATE patient_records
             SET medical_notes = :medical_notes,
                 record_status = :record_status
             WHERE record_id = :record_id"
    );

    $update->execute([
      ':medical_notes' => $medical_notes,
      ':record_status' => $record_status,
      ':record_id' => $record_id
    ]);

    // Redirect to avoid resubmitting the form
    header("Location: edit_record.php?id=" . $record_id . "&success=1");
    exit;
  }
}

// Show success message after saving
if (isset($_GET['success'])) {
  $message = "Patient record successfully updated!";
}

// Refresh displayed values
$stmt = $pdo->prepare(
  "SELECT record_id, medical_notes, record_status
     FROM patient_records
     WHERE record_id = :record_id"
);

$stmt->execute([':record_id' => $record_id]);
$record = $stmt->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Patient Record</title>
</head>

<body>

  <h2>Edit Patient Record</h2>

  <?php if ($message !== ''): ?>
    <p><?= htmlspecialchars($message) ?></p>
  <?php endif; ?>

  <form method="POST">

    <label for="medical_notes">Medical Notes:</label>
    <br>

    <textarea
      id="medical_notes"
      name="medical_notes"
      rows="6"
      cols="50"
      required><?= htmlspecialchars($record['medical_notes']) ?></textarea>

    <br><br>

    <label for="record_status">Record Status:</label>
    <br>

    <select id="record_status" name="record_status" required>
      <option value="Pending"
        <?= $record['record_status'] === 'Pending' ? 'selected' : '' ?>>
        Pending
      </option>

      <option value="In Progress"
        <?= $record['record_status'] === 'In Progress' ? 'selected' : '' ?>>
        In Progress
      </option>

      <option value="Done"
        <?= $record['record_status'] === 'Done' ? 'selected' : '' ?>>
        Done
      </option>
    </select>

    <br><br>

    <button type="submit">Save Changes</button>

  </form>

  <br>

  <a href="index.php">Back to Doctor Dashboard</a>

</body>

</html>