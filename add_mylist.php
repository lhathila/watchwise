<?php
include "db.php";

$movie = $_GET['movie'];
$profile = $_GET['profile'];

mysqli_query($conn,"INSERT INTO my_list(profile_id,movie_id)
VALUES('$profile','$movie')");

header("Location: mylist.php?profile=$profile");
?>