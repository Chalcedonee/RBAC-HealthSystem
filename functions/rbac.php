<?php
require_once __DIR__ . '/../auth/auth.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function currentRoleName(PDO $pdo): ?string {
    if (!isset($_SESSION['role_name'])) {
        $stmt = $pdo->prepare("SELECT role_name FROM roles WHERE role_id = :role_id");
        $stmt->execute([':role_id' => $_SESSION['role_id'] ?? 0]);
        $_SESSION['role_name'] = $stmt->fetchColumn() ?: null;
    }
    return $_SESSION['role_name'];
}

function can(PDO $pdo, string $permission): bool {
    if (!isLoggedIn()) return false;

    if (!isset($_SESSION['permissions'])) {
        $stmt = $pdo->prepare(
            "SELECT p.permission_name
             FROM role_permissions rp
             JOIN permissions p ON p.permission_id = rp.permission_id
             WHERE rp.role_id = :role_id"
        );
        $stmt->execute([':role_id' => $_SESSION['role_id']]);
        $_SESSION['permissions'] = $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
    return in_array($permission, $_SESSION['permissions'], true);
}

function requireLoggedIn(string $loginPath): void {
    if (!isLoggedIn()) {
        header("Location: $loginPath");
        exit;
    }
}

function requireRole(PDO $pdo, array $roles, string $loginPath): void {
    requireLoggedIn($loginPath);
    if (!in_array(currentRoleName($pdo), $roles, true)) {
        http_response_code(403);
        exit("403 - You don't have access to this page.");
    }
}

function requirePermission(PDO $pdo, string $permission, string $loginPath): void {
    requireLoggedIn($loginPath);
    if (!can($pdo, $permission)) {
        http_response_code(403);
        exit("403 - You don't have permission to do that.");
    }
}