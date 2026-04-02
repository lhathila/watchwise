<?php
require_once __DIR__ . '/db.php';

$email = trim($_GET['email'] ?? '');
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $otp = trim($_POST['otp'] ?? '');

    if ($email === '' || $otp === '') {
        $error = 'Please enter OTP.';
    } else {
        $stmt = $con->prepare("SELECT id, otp_code, otp_expiry FROM admins WHERE email = ? LIMIT 1");
        if (!$stmt) {
            $error = 'Prepare failed: ' . $con->error;
        } else {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            $admin = $result->fetch_assoc();
            $stmt->close();

            if (!$admin) {
                $error = 'Admin not found.';
            } elseif ($admin['otp_code'] !== $otp) {
                $error = 'Invalid OTP.';
            } elseif (empty($admin['otp_expiry']) || strtotime($admin['otp_expiry']) < time()) {
                $error = 'OTP expired.';
            } else {
                header("Location: admin_reset_password.php?email=" . urlencode($email));
                exit;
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
    <title>Verify OTP - WatchWise Admin</title>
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
        <h2 class="text-center text-info mb-2">Verify OTP</h2>
        <p class="text-center text-secondary mb-4">
            OTP sent to <?php echo htmlspecialchars($email); ?>
        </p>

        <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="mb-3">
            <label class="form-label">Enter OTP</label>
            <input type="text" name="otp" class="form-control" maxlength="6" required>
        </div>

        <button type="submit" class="btn btn-info w-100">Verify OTP</button>

        <div class="text-center mt-3">
            <a href="admin_forgot_password.php">Back</a>
        </div>
    </form>
</body>

</html>