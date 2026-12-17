<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../functions/rbac.php';

// Only Admin can access this dashboard
requireRole($pdo, ['Admin'], '../../login.php');

// Check permission
requirePermission($pdo, 'manage_users', '../../login.php');

$message = "";

// Create staff account
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $full_name = trim($_POST['full_name'] ?? '');
  $username = trim($_POST['username'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';
  $role_name = $_POST['role'] ?? '';

  // Only these roles can be created
  $allowed_roles = ['Doctor', 'Nurse', 'Receptionist'];

  if (
    $full_name === '' ||
    $username === '' ||
    $email === '' ||
    $password === '' ||
    !in_array($role_name, $allowed_roles, true)
  ) {
    $message = "Please complete all fields.";
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $message = "Please enter a valid email address.";
  } elseif (strlen($password) < 8) {
    $message = "Password must be at least 8 characters.";
  } else {

    // Check if username or email already exists
    $check = $pdo->prepare(
      "SELECT user_id FROM users
             WHERE username = :username OR email = :email"
    );

    $check->execute([
      ':username' => $username,
      ':email' => $email
    ]);

    if ($check->fetch()) {
      $message = "Username or email already exists.";
    } else {

      // Get the selected role ID
      $roleStmt = $pdo->prepare(
        "SELECT role_id FROM roles WHERE role_name = :role_name"
      );

      $roleStmt->execute([':role_name' => $role_name]);
      $role_id = $roleStmt->fetchColumn();

      if (!$role_id) {
        $message = "Selected role was not found.";
      } else {

        // Securely hash the password
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        // Save the new account
        $insert = $pdo->prepare(
          "INSERT INTO users
                     (role_id, full_name, username, email, password_hash, account_status)
                     VALUES
                     (:role_id, :full_name, :username, :email, :password_hash, 'Active')"
        );

        $insert->execute([
          ':role_id' => $role_id,
          ':full_name' => $full_name,
          ':username' => $username,
          ':email' => $email,
          ':password_hash' => $password_hash
        ]);

        $message = "Staff account created successfully!";
      }
    }
  }
}

// Retrieve staff accounts only
$users = $pdo->query(
  "SELECT
        u.user_id,
        u.full_name,
        u.username,
        r.role_name,
        u.account_status
     FROM users u
     JOIN roles r ON r.role_id = u.role_id
     WHERE r.role_name IN ('Doctor', 'Nurse', 'Receptionist')
     ORDER BY u.user_id ASC"
)->fetchAll(PDO::FETCH_ASSOC);

// Retrieve login history (last 50)
// NOTE: if your column names differ, copy the query from manage.php instead
$history = $pdo->query(
  "SELECT
        u.username,
        ls.login_at,
        ls.logout_at,
        ls.ended_by
     FROM login_sessions ls
     JOIN users u ON u.user_id = ls.user_id
     ORDER BY ls.login_at DESC
     LIMIT 50"
)->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
</head>

<body>

  <h2>Admin Dashboard</h2>

  <p>Welcome, <?= htmlspecialchars($_SESSION['full_name'] ?? '') ?>!</p>

  <p><a href="manage.php"><button type="button">Manage Staff</button></a></p>

  <hr>

  <h3>Create Staff Account</h3>

  <?php if ($message !== ''): ?>
    <p><?= htmlspecialchars($message) ?></p>
  <?php endif; ?>

  <form method="POST">

    <label>Full Name:</label><br>
    <input type="text" name="full_name" required>
    <br><br>

    <label>Username:</label><br>
    <input type="text" name="username" required>
    <br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required>
    <br><br>

    <label>Password:</label><br>
    <input type="password" name="password" minlength="8" required>
    <br><br>

    <label>Role:</label><br>
    <select name="role" required>
      <option value="">Select Role</option>
      <option value="Doctor">Doctor</option>
      <option value="Nurse">Nurse</option>
      <option value="Receptionist">Receptionist</option>
    </select>

    <br><br>

    <button type="submit">Create Account</button>

  </form>

  <hr>

  <h3>Staff Accounts</h3>

  <table border="1" cellpadding="6">

    <tr>
      <th>User ID</th>
      <th>Full Name</th>
      <th>Username</th>
      <th>Role</th>
      <th>Account Status</th>
    </tr>

    <?php foreach ($users as $u): ?>

      <tr>
        <td><?= htmlspecialchars($u['user_id']) ?></td>
        <td><?= htmlspecialchars($u['full_name']) ?></td>
        <td><?= htmlspecialchars($u['username']) ?></td>
        <td><?= htmlspecialchars($u['role_name']) ?></td>
        <td><?= htmlspecialchars($u['account_status']) ?></td>
      </tr>

    <?php endforeach; ?>

  </table>

  <hr>

  <h3>Login History (last 50)</h3>

  <table border="1" cellpadding="6">

    <tr>
      <th>Username</th>
      <th>Logged In</th>
      <th>Logged Out</th>
      <th>Ended By</th>
    </tr>

    <?php foreach ($history as $h): ?>

      <tr>
        <td><?= htmlspecialchars($h['username']) ?></td>
        <td><?= htmlspecialchars($h['login_at']) ?></td>
        <td><?= $h['logout_at'] ? htmlspecialchars($h['logout_at']) : '—' ?></td>
        <td><?= $h['ended_by'] ? htmlspecialchars($h['ended_by']) : '—' ?></td>
      </tr>

    <?php endforeach; ?>

  </table>

  <br>

  <a href="../../auth/logout.php">Sign out</a>

</body>

</html>