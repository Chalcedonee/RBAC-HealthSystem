<?php

// Include the authentication script to check if the user is logged in
require_once "../auth/auth.php";
require_once "../config/database.php";

// Admin account details
$fullName = "System Administrator";
$username = "admin";
$email = "admin@example.com";
$password = "admin123";

// Hash the password
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

// Insert Admin account
$sql = "INSERT INTO users
        (role_id, full_name, username, email, password_hash)
        VALUES
        (:role_id, :full_name, :username, :email, :password_hash)";

$stmt = $pdo->prepare($sql);

// Execute the statement with the provided values
$stmt->execute([
  ":role_id" => 1,
  ":full_name" => $fullName,
  ":username" => $username,
  ":email" => $email,
  ":password_hash" => $passwordHash
]);

echo "Admin account created successfully!";

?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Panel</title>
</head>

<body>

</body>

</html>