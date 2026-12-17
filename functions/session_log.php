<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Call right after a successful login
function start_login_log(PDO $pdo, $userId) {
    $pdo->prepare("INSERT INTO login_sessions (user_id) VALUES (?)")->execute([$userId]);
    $_SESSION['log_id'] = $pdo->lastInsertId();
}

// Call on sign out, BEFORE session_destroy()
function end_login_log(PDO $pdo) {
    $pdo->prepare("UPDATE login_sessions SET logout_at = NOW(), ended_by = 'user'
                   WHERE log_id = ? AND logout_at IS NULL")
        ->execute([$_SESSION['log_id'] ?? 0]);
}

// Call at the top of every protected page: kicks out forced-out or deleted users
function check_session(PDO $pdo) {
    $stmt = $pdo->prepare("SELECT u.user_id, u.role_id FROM login_sessions s
                           JOIN users u ON u.user_id = s.user_id
                           WHERE s.log_id = ? AND s.logout_at IS NULL AND u.deleted_at IS NULL");
    $stmt->execute([$_SESSION['log_id'] ?? 0]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        $_SESSION = [];
        session_destroy();
        header("Location: /RBAC-HealthSystem/login.php");
        exit;
    }
    return $user;
}