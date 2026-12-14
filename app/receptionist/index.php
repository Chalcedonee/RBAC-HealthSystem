<?php


require_once "../auth/auth.php";
require_once "../config/database.php";
require_once "../../functions/rbac.php";
requireRole(3);

// Receptionist account details
$fullName = "Jett";
$username = "receptionist";
$email = "receptionist@example.com";
$password = "receptionist123";

// Hash the password
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

// Insert Receptionist account
$sql = "INSERT INTO users
        (role_id, full_name, username, email, password_hash)
        VALUES
        (:role_id, :full_name, :username, :email, :password_hash)";

$stmt = $pdo->prepare($sql);

// Execute the statement with the provided values
$stmt->execute([
  ":role_id" => 3,
  ":full_name" => $fullName,
  ":username" => $username,
  ":email" => $email,
  ":password_hash" => $passwordHash
]);

echo "Receptionist account created successfully!";

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Receptionist Panel</title>
</head>

<body>

</body>

</html>