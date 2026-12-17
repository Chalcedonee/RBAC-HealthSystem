<?php
require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../functions/session_log.php";

const ADMIN_ROLE_ID = 1;

$me = check_session($pdo);
if ((int)$me['role_id'] !== ADMIN_ROLE_ID) {
    http_response_code(403);
    exit("Access denied.");
}

$_SESSION['csrf'] = $_SESSION['csrf'] ?? bin2hex(random_bytes(16));

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        exit("Invalid request.");
    }
    $id = (int)($_POST['user_id'] ?? 0);

    if ($id !== (int)$me['user_id']) { // admin can't remove themselves
        if (($_POST['action'] ?? '') === 'delete') {
            $pdo->prepare("UPDATE users SET deleted_at = NOW() WHERE user_id = ?")->execute([$id]);
        }
        // both "logout" and "delete" end the open sessions
        $pdo->prepare("UPDATE login_sessions SET logout_at = NOW(), ended_by = 'admin'
                       WHERE user_id = ? AND logout_at IS NULL")->execute([$id]);
    }
    header("Location: manage.php");
    exit;
}

$stmt = $pdo->prepare("SELECT u.user_id, u.full_name, u.username, u.created_at,
        (SELECT COUNT(*) FROM login_sessions s WHERE s.user_id = u.user_id AND s.logout_at IS NULL) AS online
    FROM users u WHERE u.deleted_at IS NULL AND u.role_id <> ? ORDER BY u.user_id");
$stmt->execute([ADMIN_ROLE_ID]);
$staff = $stmt->fetchAll(PDO::FETCH_ASSOC);

$logs = $pdo->query("SELECT u.username, s.login_at, s.logout_at, s.ended_by
    FROM login_sessions s JOIN users u ON u.user_id = s.user_id
    ORDER BY s.log_id DESC LIMIT 50")->fetchAll(PDO::FETCH_ASSOC);

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Manage Staff</title></head>
<body>
<h2>Manage Staff</h2>
<p><a href="index.php">Back to dashboard</a></p>

<table border="1" cellpadding="8">
<tr><th>Full Name</th><th>Username</th><th>Created</th><th>Status</th><th>Actions</th></tr>
<?php foreach ($staff as $u): ?>
<tr>
  <td><?= e($u['full_name']) ?></td>
  <td><?= e($u['username']) ?></td>
  <td><?= e($u['created_at']) ?></td>
  <td><?= $u['online'] ? 'Logged in' : 'Logged out' ?></td>
  <td>
    <form method="post">
      <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
      <input type="hidden" name="user_id" value="<?= e($u['user_id']) ?>">
      <button name="action" value="logout" <?= $u['online'] ? '' : 'disabled' ?>>Force Logout</button>
      <button name="action" value="delete" onclick="return confirm('Delete this account?')">Delete</button>
    </form>
  </td>
</tr>
<?php endforeach; ?>
</table>

<h3>Login History (last 50)</h3>
<table border="1" cellpadding="8">
<tr><th>Username</th><th>Logged In</th><th>Logged Out</th><th>Ended By</th></tr>
<?php foreach ($logs as $l): ?>
<tr>
  <td><?= e($l['username']) ?></td>
  <td><?= e($l['login_at']) ?></td>
  <td><?= e($l['logout_at'] ?? '—') ?></td>
  <td><?= e($l['ended_by'] ?? '—') ?></td>
</tr>
<?php endforeach; ?>
</table>
</body>
</html>