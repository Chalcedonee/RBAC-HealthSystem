<?php


require_once "../auth/auth.php";
require_once "../config/database.php";
require_once "../../functions/rbac.php";
requireRole(4);

// Nurse account details
$fullName = "Nurse Sage";
$username = "nursesage";
$email = "nursesage@example.com";
$password = "nurse123";

// Hash the password
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

// Insert Nurse account
$sql = "INSERT INTO users
        (role_id, full_name, username, email, password_hash)
        VALUES
        (:role_id, :full_name, :username, :email, :password_hash)";

$stmt = $pdo->prepare($sql);

// Execute the statement with the provided values
$stmt->execute([
  ":role_id" => 4,
  ":full_name" => $fullName,
  ":username" => $username,
  ":email" => $email,
  ":password_hash" => $passwordHash
]);

echo "Nurse account created successfully!";

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nurse Panel</title>
</head>

<body>

</body>

</html>