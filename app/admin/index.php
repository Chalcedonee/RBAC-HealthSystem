<?php

require_once "../../functions/rbac.php";

// Only Admin accounts can access this page
requireRole(1);

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
</head>

<body>

  <h1>Admin Dashboard</h1>

  <h2>
    Welcome, <?= htmlspecialchars($_SESSION["full_name"]) ?>!
  </h2>

  <p>You are logged in as an Administrator.</p>

  <a href="../../auth/logout.php">Logout</a>

</body>

</html>