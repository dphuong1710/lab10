<?php
session_start();
require_once("settings.php");
$login_error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pwd = $_POST['password'];
}
if (empty($user) || empty($pwd)) {
        $login_error = "Vui lòng nhập cả tên đăng nhập và mật khẩu.";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
            $stmt->execute([$user]);
            $user = $stmt->fetch();
            if ($user && password_verify($pwd, $user['password'])) {
                $_SESSION['loggedin'] = true;
                $_SESSION['username'] = $user['username'];
                header("Location: profile.php");
                exit;
                } else {
                    $login_error = "Incorrect username or password.";
                }
        }
    }
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login</title>
</head>
<body>
    <div class="login-container">
        <h2>Login</h2>
        <form action="login.php" method="POST">
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Login</button>
        </form>
</div>
</body>
</html>