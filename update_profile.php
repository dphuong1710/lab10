<?php
session_start();
require_once 'setting.php';
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_email = $_POST['email'];
    $current_username = $_SESSION['username'];
    if (empty($new_email)) {
        $_SESSION['message'] = "Error: Email cannot be empty.";
        header("Location: profile.php");
        exit;
    }
    if (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['message'] = "Error: Invalid email format.";
        header("Location: profile.php");
        exit;
    }
    try {
        $sql = "UPDATE users SET email = ? WHERE username = ?";
        $stmt = $sql_db->prepare($sql);
        $stmt->execute([$new_email, $user]);
    }
}
header("Location: profile.php");
exit;
else {
    header("Location: profile.php");
    exit;
}
?>