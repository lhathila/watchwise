<?php
require "auth.php";
include "db.php";
header("Content-Type: application/json");

$movie_id = isset($_GET['movie_id']) ? (int)$_GET['movie_id'] : 0;

$stmt = $conn->prepare("
    SELECT reviews.stars, reviews.review_text, reviews.created_at, users.name
    FROM reviews
    LEFT JOIN users ON reviews.user_id = users.id
    WHERE reviews.movie_id = ?
    ORDER BY reviews.id DESC
");
$stmt->bind_param("i", $movie_id);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}
$stmt->close();

echo json_encode(["status" => "success", "data" => $data]);
?>