<?php
session_start();
include "db.php";

$user_id = 1; // use $_SESSION later

if(isset($_POST['create'])){

    $name = mysqli_real_escape_string($conn,$_POST['name']);

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    if($image != ""){
        move_uploaded_file($tmp,"uploads/".$image);
    } else {
        $image = "default.png";
    }

    mysqli_query($conn,"INSERT INTO profiles(user_id,profile_name,profile_image)
    VALUES('$user_id','$name','$image')");

    header("Location: profile.php");
}
?>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="name" placeholder="Profile Name" required>
    <input type="file" name="image">
    <button name="create">Create Profile</button>
</form>