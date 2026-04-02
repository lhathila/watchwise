<?php
include "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$movie_key = $data['movie_key'];
$action = $data['action'];

if($action == "add"){
    $sql = "INSERT INTO my_lists (movie_key) VALUES ('$movie_key')";
} else {
    $sql = "DELETE FROM my_lists WHERE movie_key='$movie_key'";
}

mysqli_query($conn, $sql);

echo json_encode(["message" => "done"]);
?>