<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../functions/rbac.php';

// Allow Admin and Receptionist
requireRole($pdo, ['Admin', 'Receptionist'], '../../login.php');

// Check registration permission
requirePermission($pdo, 'register_patients', '../../login.php');

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $full_name = trim($_POST['full_name'] ?? '');
  $date_of_birth = $_POST['date_of_birth'] ?? '';
  $sex = $_POST['sex'] ?? '';
  $contact_number = trim($_POST['contact_number'] ?? '');
  $address = trim($_POST['address'] ?? '');

  if (empty($full_name) || empty($date_of_birth) || empty($sex)) {

    $error = 'Please complete all required fields.';
  } elseif (!in_array($sex, ['Male', 'Female'], true)) {

    $error = 'Invalid sex selection.';
  } else {

    $sql = "INSERT INTO patients
                (full_name, date_of_birth, sex, contact_number, address)
                VALUES
                (:full_name, :date_of_birth, :sex, :contact_number, :address)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
      ':full_name' => $full_name,
      ':date_of_birth' => $date_of_birth,
      ':sex' => $sex,
      ':contact_number' => $contact_number,
      ':address' => $address
    ]);

    $success = 'Patient successfully registered!';
  }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register Patient</title>
</head>

<body>

  <h2>Register New Patient</h2>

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

    <label for="full_name">Full Name:</label><br>
    <input type="text" id="full_name" name="full_name" required>
    <br><br>

    <label for="date_of_birth">Date of Birth:</label><br>
    <input type="date" id="date_of_birth" name="date_of_birth" required>
    <br><br>

    <label for="sex">Sex:</label><br>
    <select id="sex" name="sex" required>
      <option value="">Select Sex</option>
      <option value="Male">Male</option>
      <option value="Female">Female</option>
    </select>
    <br><br>

    <label for="contact_number">Contact Number:</label><br>
    <input type="text" id="contact_number" name="contact_number">
    <br><br>

    <label for="address">Address:</label><br>
    <textarea id="address" name="address"></textarea>
    <br><br>

    <button type="submit">Register Patient</button>

  </form>

</body>

</html>