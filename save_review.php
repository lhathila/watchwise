<?php
require "auth.php";
include "db.php";
header("Content-Type: application/json");

$user_id = (int)$_SESSION['user_id'];
$movie_id = isset($_POST['movie_id']) ? (int)$_POST['movie_id'] : 0;
$stars = isset($_POST['stars']) ? (int)$_POST['stars'] : 0;
$review_text = trim($_POST['review_text'] ?? '');

if ($movie_id <= 0 || $stars < 1 || $stars > 5) {
    echo json_encode(["status" => "error", "message" => "Invalid input"]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO reviews (user_id, movie_id, stars, review_text) VALUES (?, ?, ?, ?)");
$stmt->bind_param("iiis", $user_id, $movie_id, $stars, $review_text);

if ($stmt->execute()) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "message" => "Review save failed"]);
}
$stmt->close();
?>