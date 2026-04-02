<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "invalid";
        exit;
    }

    $check = mysqli_query($conn, "SELECT id FROM users_email WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        echo "exists";
        exit;
    }

    $insert = mysqli_query($conn, "INSERT INTO users_email (email) VALUES ('$email')");

    if ($insert) echo "success";
    else echo "error";
}
?>