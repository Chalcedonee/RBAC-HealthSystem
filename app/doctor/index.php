<?php


require_once "../auth/auth.php";
require_once "../config/database.php";
require_once "../../functions/rbac.php";
requireRole(2);

// Doctor account details
$fullName = "Doctor Chamberlain";
$username = "doctorchamberlain";
$email = "doctorchamberlain@example.com";
$password = "doctor123";

// Hash the password
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

// Insert Doctor account
$sql = "INSERT INTO users
        (role_id, full_name, username, email, password_hash)
        VALUES
        (:role_id, :full_name, :username, :email, :password_hash)";

$stmt = $pdo->prepare($sql);

// Execute the statement with the provided values
$stmt->execute([
  ":role_id" => 2,
  ":full_name" => $fullName,
  ":username" => $username,
  ":email" => $email,
  ":password_hash" => $passwordHash
]);

echo "Doctor account created successfully!";

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Doctor Panel</title>
</head>

<body>

</body>

</html>