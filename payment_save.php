<?php
include "db.php";

$method = $_POST['method'];
$amount = $_POST['amount'];
$plan   = $_POST['plan'];

$sql = "INSERT INTO payments (payment_method, amount, plan)
        VALUES ('$method', '$amount', '$plan')";

if (mysqli_query($conn, $sql)) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error"]);
}
?>