<?php
include "db.php";

$user = mysqli_query($conn,"SELECT * FROM users WHERE id='1'");
$row = mysqli_fetch_assoc($user);
?>

<h2>Account Details</h2>
<p>Username: <?php echo $row['username']; ?></p>
<p>Email: <?php echo $row['email']; ?></p>