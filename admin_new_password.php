<?php
require_once 'db.php';

$email = $_GET['email'] ?? '';
$error = '';

if(isset($_POST['change'])){
    $pass = $_POST['password'];

    // 🔐 password hash karo
    $hash = password_hash($pass, PASSWORD_DEFAULT);

    $stmt = $con->prepare("UPDATE admins SET password=?, otp_code=NULL, otp_expiry=NULL WHERE email=?");
    $stmt->bind_param("ss", $hash, $email);
    $stmt->execute();

    header("Location: admin_login.php");
    exit;
}
?>

<form method="post">
    <h2>New Password</h2>
    <input type="password" name="password" required placeholder="Enter new password">
    <button name="change">Change Password</button>
</form>