<?php
require "auth.php";
include "db.php";

header('Content-Type: application/json');

if (isset($_GET['series_id']) && (int)$_GET['series_id'] > 0) {
    $series_id = (int)$_GET['series_id'];

    $stmt = $conn->prepare("
        SELECT *
        FROM movies
        WHERE parent_series_id = ?
          AND content_type = 'episode'
        ORDER BY season_no ASC, episode_no ASC, id ASC
    ");
    $stmt->bind_param("i", $series_id);
    $stmt->execute();
    $res = $stmt->get_result();

    $data = [];
    while ($row = $res->fetch_assoc()) {
        $data[] = $row;
    }

    echo json_encode(["status" => "success", "data" => $data]);
    exit;
}

$sql = "
    SELECT *
    FROM movies
    WHERE status = 'Active'
      AND (content_type IS NULL OR content_type != 'episode')
    ORDER BY id DESC
";
$res = $conn->query($sql);

$data = [];
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $data[] = $row;
    }
}

echo json_encode(["status" => "success", "data" => $data]);