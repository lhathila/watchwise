<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: Signup.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$profile_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($profile_id <= 0) {
    header("Location: cook.php");
    exit;
}

$stmt = $conn->prepare("SELECT id, profile_name FROM profiles WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $profile_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $profile = $result->fetch_assoc();
    $_SESSION['profile_id'] = $profile['id'];
    $_SESSION['profile_name'] = $profile['profile_name'];

    header("Location: movie.php");
    exit;
}

$stmt->close();
header("Location: cook.php");
exit;
?>