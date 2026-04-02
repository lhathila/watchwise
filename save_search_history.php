<?php
require "auth.php";
include "db.php";
header("Content-Type: application/json");

$user_id = (int)$_SESSION['user_id'];
$search_text = trim($_POST['search_text'] ?? '');

if ($search_text === '') {
    echo json_encode(["status" => "error"]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO search_history (user_id, search_text) VALUES (?, ?)");
$stmt->bind_param("is", $user_id, $search_text);
$stmt->execute();
$stmt->close();

echo json_encode(["status" => "success"]);
?>