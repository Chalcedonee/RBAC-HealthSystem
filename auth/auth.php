
<?php

// Start the PHP session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if a user is logged in
function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

// Require the user to be logged in
function requireLogin(): void
{
    if (!isLoggedIn()) {
        header("Location: /RBAC-HealthSystem/login.php");
        exit;
    }
}

?>
