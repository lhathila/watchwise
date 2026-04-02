<?php
require "auth.php";
include "db.php";

header('Content-Type: application/json');

$user_id = (int)($_SESSION['user_id'] ?? 0);
$profile_id = (int)($_SESSION['profile_id'] ?? 0);
$movie_id = (int)($_POST['movie_id'] ?? 0);
$progress_seconds = (int)($_POST['progress_seconds'] ?? 0);
$duration_seconds = (int)($_POST['duration_seconds'] ?? 0);

if ($user_id <= 0 || $movie_id <= 0) {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
    exit;
}

$watched_percent = 0;
if ($duration_seconds > 0) {
    $watched_percent = round(($progress_seconds / $duration_seconds) * 100, 2);
    if ($watched_percent > 100) {
        $watched_percent = 100;
    }
}

$sql = "INSERT INTO watch_history
        (user_id, movie_id, profile_id, progress_seconds, duration_seconds, watched_percent, watched_at)
        VALUES (?, ?, ?, ?, ?, ?, NOW())
        ON DUPLICATE KEY UPDATE
        progress_seconds = VALUES(progress_seconds),
        duration_seconds = VALUES(duration_seconds),
        watched_percent = VALUES(watched_percent),
        watched_at = NOW()";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iiiiid", $user_id, $movie_id, $profile_id, $progress_seconds, $duration_seconds, $watched_percent);

if ($stmt->execute()) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to save watch history"]);
}