<?php
require "auth.php";
include "db.php";
header("Content-Type: application/json");

$user_id = (int)$_SESSION['user_id'];
$movie_id = isset($_POST['movie_id']) ? (int)$_POST['movie_id'] : 0;

if ($movie_id <= 0) {
    echo json_encode(["status" => "error", "message" => "Invalid movie id"]);
    exit;
}

$check = $conn->prepare("SELECT id FROM my_list WHERE user_id = ? AND movie_id = ?");
$check->bind_param("ii", $user_id, $movie_id);
$check->execute();
$res = $check->get_result();

if ($res->num_rows > 0) {
    $delete = $conn->prepare("DELETE FROM my_list WHERE user_id = ? AND movie_id = ?");
    $delete->bind_param("ii", $user_id, $movie_id);
    $delete->execute();
    $delete->close();
    echo json_encode(["status" => "success", "action" => "removed"]);
} else {
    $insert = $conn->prepare("INSERT INTO my_list (user_id, movie_id) VALUES (?, ?)");
    $insert->bind_param("ii", $user_id, $movie_id);
    $insert->execute();
    $insert->close();
    echo json_encode(["status" => "success", "action" => "added"]);
}
$check->close();
?>