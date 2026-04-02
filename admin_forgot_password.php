<?php
require_once __DIR__ . '/db.php';

require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/src/SMTP.php';
require_once __DIR__ . '/PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    if ($email === '') {
        $error = 'Please enter admin email.';
    } else {
        $stmt = $con->prepare("SELECT id, name, email FROM admins WHERE email = ? LIMIT 1");
        if (!$stmt) {
            $error = 'Prepare failed: ' . $con->error;
        } else {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            $admin = $result->fetch_assoc();
            $stmt->close();

            if (!$admin) {
                $error = 'Admin email not found.';
            } else {
               
             $otp = rand(100000, 999999);
$expiry = date('Y-m-d H:i:s', strtotime('+10 minutes'));

echo "Generated OTP: $otp <br>";

$stmt = $con->prepare("UPDATE admins SET otp_code=?, otp_expiry=? WHERE id=?");
$stmt->bind_param("ssi", $otp, $expiry, $admin['id']);

if($stmt->execute()){
    echo "✅ OTP SAVED IN DATABASE";
} else {
    echo "❌ ERROR: " . $stmt->error;
}
$stmt->close();

                if ($error === '') {
                    try {
                        $mail = new PHPMailer(true);

                        $mail->isSMTP();
                        $mail->Host = 'smtp.gmail.com';
                        $mail->SMTPAuth = true;
                        $mail->Username = 'moniibagda@gmail.com';
                        $mail->Password = 'ylss trko rzao wekg';
                        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                        $mail->Port = 587;

                        $mail->setFrom('moniibagda@gmail.com', 'WatchWise Admin');
                        $mail->addAddress($admin['email'], $admin['name']);

                        $mail->isHTML(true);
                        $mail->Subject = 'WatchWise Admin OTP';
                        $mail->Body = "
                            <div style='font-family:Arial,sans-serif;padding:20px'>
                                <h2>WatchWise Admin Password Reset OTP</h2>
                                <p>Hello <b>" . htmlspecialchars($admin['name']) . "</b>,</p>
                                <p>Your OTP is:</p>
                                <h1 style='letter-spacing:4px;color:#0dcaf0;'>{$otp}</h1>
                                <p>This OTP is valid for 10 minutes.</p>
                            </div>
                        ";
                        $mail->AltBody = "Your WatchWise Admin OTP is: {$otp}. Valid for 10 minutes.";

                        $mail->send();

                        header("Location: admin_verify_otp.php?email=" . urlencode($admin['email']));
                        exit;
                    } catch (Exception $e) {
                        $error = 'Email could not be sent. Mailer Error: ' . $mail->ErrorInfo;
                    }
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - WatchWise Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        margin: 0;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #0b0f19;
        color: #fff;
        font-family: Arial, sans-serif;
    }

    .box {
        width: 100%;
        max-width: 450px;
        background: #111827;
        padding: 34px;
        border-radius: 22px;
        border: 1px solid #1f2937;
        box-shadow: 0 20px 50px rgba(0, 0, 0, .4);
    }

    .form-control,
    .form-control:focus {
        background: #0b1624;
        color: #fff;
        border-color: #334155;
        box-shadow: none;
    }

    a {
        color: #00d2ff;
        text-decoration: none;
    }
    </style>
</head>

<body>
    <form method="post" class="box">
        <h2 class="text-center text-info mb-2">Forgot Password</h2>
        <p class="text-center text-secondary mb-4">Enter admin email to get OTP</p>

        <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($message !== ''): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <div class="mb-3">
            <label class="form-label">Admin Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-info w-100">Send OTP</button>

        <div class="text-center mt-3">
            <a href="admin_login.php">Back to Login</a>
        </div>
    </form>
</body>

</html>