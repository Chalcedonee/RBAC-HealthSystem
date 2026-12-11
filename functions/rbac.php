
<?php

require_once __DIR__ . '/../auth/auth.php';

// Check if the logged-in user has the required role
function requireRole(int $requiredRoleId): void
{
  requireLogin();

  if ($_SESSION['role_id'] !== $requiredRoleId) {
    http_response_code(403);
    exit("Access denied. You do not have permission to access this page.");
  }
}

?>
