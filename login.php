<?php

require_once "config/database.php";
require_once "auth/auth.php";
require_once "functions/session_log.php";

$error = "";

// Check if the login form was submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    // Check if fields are empty
    if (empty($username) || empty($password)) {

        $error = "Please enter your username and password.";
    } else {

        // Find the user account
        $sql = "SELECT user_id, role_id, full_name, username,
                       password_hash, account_status
                FROM users
                WHERE username = :username AND deleted_at IS NULL
                LIMIT 1";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ":username" => $username
        ]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verify account and password
        if (
            $user &&
            $user["account_status"] === "Active" &&
            password_verify($password, $user["password_hash"])
        ) {

            // Regenerate session ID after login
            session_regenerate_id(true);

            // Store user information in session
            $_SESSION["user_id"] = (int) $user["user_id"];
            $_SESSION["role_id"] = (int) $user["role_id"];
            $_SESSION["full_name"] = $user["full_name"];
            $_SESSION["username"] = $user["username"];

            // Clear cached role and permission data
            unset($_SESSION["role_name"]);
            unset($_SESSION["permissions"]);

            // Record the login time
            start_login_log($pdo, $user["user_id"]);

            // Redirect users based on their role
            switch ($_SESSION["role_id"]) {

                case 1:
                    header("Location: app/admin/index.php");
                    break;

                case 2:
                    header("Location: app/doctor/index.php");
                    break;

                case 3:
                    header("Location: app/receptionist/index.php");
                    break;

                case 4:
                    header("Location: app/nurse/index.php");
                    break;

                default:
                    session_destroy();
                    header("Location: login.php");
                    exit;
            }

            exit;
        } else {

            $error = "Invalid username or password.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Healthcare Management System</title>
</head>

<body>

    <h2>Healthcare Management System</h2>
    <h3>Login</h3>

    <?php if (!empty($error)): ?>
        <p style="color: red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="">

        <label for="username">Username:</label>
        <br>
        <input type="text" id="username" name="username" required>

        <br><br>

        <label for="password">Password:</label>
        <br>
        <input type="password" id="password" name="password" required>

        <br><br>

        <button type="submit">Login</button>

    </form>

</body>

</html>