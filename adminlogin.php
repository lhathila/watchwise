<?php
require_once __DIR__ . '/admin_auth.php';
require_once __DIR__ . '/db.php';

if (!empty($_SESSION['is_admin'])) {
    header('Location: admin_dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $error = 'Please enter admin email and password.';
    } else {
        $stmt = $con->prepare("SELECT id, name, email, phone, password, profile_image FROM admins WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();
        $stmt->close();

        if ($admin) {
            if (password_verify($password, $admin['password']) || $password === $admin['password']) {
                $_SESSION['is_admin'] = true;
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_name'] = $admin['name'];
                $_SESSION['admin_email'] = $admin['email'];
                $_SESSION['admin_phone'] = $admin['phone'] ?? '';
                $_SESSION['admin_image'] = !empty($admin['profile_image']) ? $admin['profile_image'] : 'img/admin-avatar.png';

                header('Location: admin_dashboard.php');
                exit;
            } else {
                $error = 'Invalid admin email or password.';
            }
        } else {
            $error = 'Invalid admin email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WatchWise Admin Login</title>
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
        max-width: 420px;
        background: #111827;
        padding: 34px;
        border-radius: 22px;
        border: 1px solid #1f2937;
        box-shadow: 0 20px 50px rgba(0, 0, 0, .4);
    }

    h2 {
        color: #00d2ff;
        text-align: center;
        margin-bottom: 8px;
    }

    p {
        color: #94a3b8;
        text-align: center;
        margin-bottom: 24px;
    }

    .form-control,
    .form-control:focus {
        background: #0b1624;
        color: #fff;
        border-color: #334155;
        box-shadow: none;
    }

    .btn-info {
        font-weight: 600;
    }

    a {
        color: #00d2ff;
        text-decoration: none;
    }

    a:hover {
        text-decoration: underline;
    }
    </style>
</head>

<body>
    <form method="post" class="box">
        <h2>WatchWise</h2>
        <p>Admin panel login</p>

        <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="mb-3">
            <label class="form-label">Admin Email</label>
            <input type="email" name="email" class="form-control"
                value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-info w-100">Login to Dashboard</button>

        <div class="text-center mt-3">
            <a href="admin_forgot_password.php">Forgot Password?</a>
        </div>
    </form>
</body>

</html>