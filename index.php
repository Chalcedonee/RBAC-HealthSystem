<?php

require_once "auth/auth.php";

if (isLoggedIn()) {
  echo "Login successful!";
  echo "<br>Welcome, " . htmlspecialchars($_SESSION["full_name"]);
  echo "<br>User ID: " . $_SESSION["user_id"];
  echo "<br>Role ID: " . $_SESSION["role_id"];
  echo '<br><br><a href="auth/logout.php">Sign out</a>';
} else {
  echo "You are not logged in.";
}