<?php
require_once __DIR__ . '/db.php';

$email = trim($_GET['email'] ?? '');
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = trim($_POST['password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');

    if ($email === '') {
        $error = 'Invalid request.';
    } elseif ($password === '' || $confirm_password === '') {
        $error = 'Please fill all fields.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $con->prepare("UPDATE admins SET password = ?, otp_code = NULL, otp_expiry = NULL WHERE email = ?");
        if (!$stmt) {
            $error = 'Prepare failed: ' . $con->error;
        } else {
            $stmt->bind_param("ss", $hashedPassword, $email);

            if ($stmt->execute()) {
                $success = 'Password changed successfully.';
            } else {
                $error = 'Password update failed: ' . $stmt->error;
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - WatchWise Admin</title>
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
        <h2 class="text-center text-info mb-2">Set New Password</h2>
        <p class="text-center text-secondary mb-4">Enter your new admin password</p>

        <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($success !== ''): ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($success); ?>
            <div class="mt-2">
                <a href="admin_login.php">Go to Login</a>
            </div>
        </div>
        <?php endif; ?>

        <div class="mb-3">
            <label class="form-label">New Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <input type="password" name="confirm_password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-info w-100">Change Password</button>
    </form>
</body>

</html>