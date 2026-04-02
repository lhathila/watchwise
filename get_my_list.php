<?php
require "auth.php";
include "db.php";
header("Content-Type: application/json");

$user_id = (int)$_SESSION['user_id'];

$sql = "SELECT 
            my_list.id AS my_list_id,
            movies.id AS movie_id,
            movies.category,
            movies.title,
            movies.description,
            movies.poster_url,
            movies.banner_url,
            movies.release_year,
            movies.age_rating,
            movies.match_rating,
            movies.trailer_url,
            movies.video_path,
            movies.moods,
            movies.genre,
            movies.duration,
            movies.cast_names
        FROM my_list
        INNER JOIN movies ON my_list.movie_id = movies.id
        WHERE my_list.user_id = ?
        ORDER BY my_list.id DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}
$stmt->close();

echo json_encode(["status" => "success", "data" => $data]);
?>