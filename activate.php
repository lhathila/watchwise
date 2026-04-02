<?php
include "db.php";

$token = isset($_GET['token']) ? trim($_GET['token']) : '';

if ($token == '') {
    die("Invalid activation link.");
}

$stmt = $conn->prepare("SELECT * FROM users WHERE activation_token = ?");
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    die("Activation token is invalid or expired.");
}

$update = $conn->prepare("UPDATE users SET is_active = 1, activation_token = NULL WHERE id = ?");
$update->bind_param("i", $user['id']);

if ($update->execute()) {
    echo "<h2 style='font-family:Arial;background:#050a12;color:white;padding:40px;'>Account activated successfully. <a href='profile.php' style='color:#00c8ff;'>Go to Profile</a></h2>";
} else {
    echo "Activation failed.";
}
?>