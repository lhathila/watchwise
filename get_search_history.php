<?php
include "db.php";
header("Content-Type: application/json");

$user_id = 1;

$stmt = $conn->prepare("SELECT * FROM search_history WHERE user_id = ? ORDER BY id DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode(["status" => "success", "data" => $data]);
?>