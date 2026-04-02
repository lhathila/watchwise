<?php
require "auth.php";
include "db.php";

header('Content-Type: application/json');

$user_id = (int)$_SESSION['user_id'];

$sql = "
    SELECT 
        m.id,
        m.category,
        m.title,
        m.description,
        m.poster_url,
        m.banner_url,
        m.release_year,
        m.age_rating,
        m.match_rating,
        m.trailer_url,
        m.video_path,
        m.moods,
        m.genre,
        m.duration,
        m.cast_names,
        wh.progress_seconds,
        wh.duration_seconds,
        wh.watched_at
    FROM watch_history wh
    INNER JOIN movies m ON m.id = wh.movie_id
    WHERE wh.user_id = ?
    ORDER BY wh.watched_at DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

$stmt->close();

echo json_encode([
    "status" => "success",
    "data" => $data
]);