<?php
require "auth.php";
include "db.php";

header('Content-Type: application/json');

$user_id = (int)($_SESSION['user_id'] ?? 0);
$profile_id = (int)($_SESSION['profile_id'] ?? 0);

$sql = "SELECT 
            m.*,
            wh.progress_seconds,
            wh.duration_seconds,
            wh.watched_percent,
            wh.watched_at
        FROM watch_history wh
        INNER JOIN movies m ON wh.movie_id = m.id
        WHERE wh.user_id = ?";

if ($profile_id > 0) {
    $sql .= " AND (wh.profile_id = ? OR wh.profile_id IS NULL)";
}
$sql .= " ORDER BY wh.watched_at DESC LIMIT 20";

$stmt = $conn->prepare($sql);

if ($profile_id > 0) {
    $stmt->bind_param("ii", $user_id, $profile_id);
} else {
    $stmt->bind_param("i", $user_id);
}

$stmt->execute();
$res = $stmt->get_result();

$data = [];
while ($row = $res->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode(["status" => "success", "data" => $data]);