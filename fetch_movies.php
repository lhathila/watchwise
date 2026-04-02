<?php
include 'db.php';
header('Content-Type: application/json');

$result = $conn->query("SELECT * FROM ww_movies WHERE status='Active' ORDER BY id DESC");
$data = [];

while ($row = $result->fetch_assoc()) {
    $row['img'] = $row['poster_url'];
    $row['year'] = $row['release_year'];
    $data[] = $row;
}

echo json_encode([
    "status" => "success",
    "data" => $data
]);
?>