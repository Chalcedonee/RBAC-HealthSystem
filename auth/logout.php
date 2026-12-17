<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../functions/session_log.php'; // also starts the session

// Record the logout time (must be before the session is cleared)
end_login_log($pdo);

// Clear all session data
$_SESSION = [];

// Delete the session cookie
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(), '', time() - 42000,
        $params['path'], $params['domain'],
        $params['secure'], $params['httponly']
    );
}

// Destroy the session on the server
session_destroy();

header('Location: ../login.php');
exit;