<?php
session_start();
require_once 'setting.php';
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
$current_username = $_SESSION['username'];
try {
    $stmt = $sql_db->prepare("SELECT username, email FROM users WHERE username = ?");
    $stmt->execute([$current_username]);
    $user = $stmt->fetch();
}
if (!$user) {
        session_unset();
        session_destroy();
        header("Location: login.php");
        exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Profile</title>
</head>
<body>
    <div class="profile-container">
        <h2>User Profile</h2>
        <div class="profile-info">
            <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
        </div>
        <a href="logout.php">Logout</a>

        <h3>Email Update</h3>
    <form action="update_profile.php" method="POST">
        <div class="form-group">
            <label for="email">New Email:</label>
            <input type="email" id="email" name="email" 
                       value="<?php echo htmlspecialchars($user['email']); ?>" required>
        </div>
    <button type="submit" class="btn-update">Update</button>
    </form>
    <a href="logout.php" class="logout-link">Logout</a>
</div>
</body>
</html>