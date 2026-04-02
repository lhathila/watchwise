<?php
require "auth.php";
include "db.php";

header('Content-Type: application/json');

$user_id = (int)$_SESSION['user_id'];
$movie_id = (int)($_POST['movie_id'] ?? 0);
$progress_seconds = (int)($_POST['progress_seconds'] ?? 0);
$duration_seconds = (int)($_POST['duration_seconds'] ?? 0);

if ($movie_id <= 0) {
    echo json_encode(["status" => "error", "message" => "Invalid movie id"]);
    exit;
}

if ($progress_seconds < 0) $progress_seconds = 0;
if ($duration_seconds < 0) $duration_seconds = 0;

$check = $conn->prepare("SELECT id FROM watch_history WHERE user_id = ? AND movie_id = ? LIMIT 1");
$check->bind_param("ii", $user_id, $movie_id);
$check->execute();
$res = $check->get_result();

if ($row = $res->fetch_assoc()) {
    $id = (int)$row['id'];

    $upd = $conn->prepare("
        UPDATE watch_history
        SET progress_seconds = ?, duration_seconds = ?, watched_at = NOW()
        WHERE id = ?
    ");
    $upd->bind_param("iii", $progress_seconds, $duration_seconds, $id);
    $ok = $upd->execute();
    $upd->close();
} else {
    $ins = $conn->prepare("
        INSERT INTO watch_history (user_id, movie_id, progress_seconds, duration_seconds, watched_at)
        VALUES (?, ?, ?, ?, NOW())
    ");
    $ins->bind_param("iiii", $user_id, $movie_id, $progress_seconds, $duration_seconds);
    $ok = $ins->execute();
    $ins->close();
}

$check->close();

echo json_encode([
    "status" => $ok ? "success" : "error"
]);