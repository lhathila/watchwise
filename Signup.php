<?php
session_start();
include "db.php";

// Already login hoy to redirect
if (isset($_SESSION['user_id'])) {
    header("Location: cook.php");
    exit;
}

$message = '';
$mode = $_GET['mode'] ?? 'signin';

// Signup field errors
$nameErr = '';
$emailErr = '';
$passwordErr = '';

// Login field errors
$loginEmailErr = '';
$loginPasswordErr = '';

// Old values
$oldName = '';
$oldEmail = '';
$oldLoginEmail = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'signin';

    if ($action === 'signup') {
        $mode = 'signup';

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        $oldName = $name;
        $oldEmail = $email;

        $isValid = true;

        if ($name === '') {
            $nameErr = 'Full name is required.';
            $isValid = false;
        }

        if ($email === '') {
            $emailErr = 'Email is required.';
            $isValid = false;
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = 'Enter valid email address.';
            $isValid = false;
        }

        if ($password === '') {
            $passwordErr = 'Password is required.';
            $isValid = false;
        } elseif (strlen($password) < 6) {
            $passwordErr = 'Password must be at least 6 characters.';
            $isValid = false;
        }

        if ($isValid) {
            $check = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
            $check->bind_param("s", $email);
            $check->execute();
            $exists = $check->get_result()->num_rows > 0;
            $check->close();

            if ($exists) {
                $emailErr = 'Email already exists.';
            } else {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                $stmt = $conn->prepare("INSERT INTO users (name, email, password, profile_image, is_active, subscription_status) VALUES (?, ?, ?, 'uploads/default-user.png', 1, 'active')");
                $stmt->bind_param("sss", $name, $email, $hashedPassword);

                if ($stmt->execute()) {
                    $userId = $stmt->insert_id;
                    $stmt->close();

                    $avatarIcon = '👤';
                    $avatarClass = 'blue';

                    $p = $conn->prepare("INSERT INTO profiles (user_id, profile_name, avatar_icon, avatar_class) VALUES (?, ?, ?, ?)");
                    $p->bind_param("isss", $userId, $name, $avatarIcon, $avatarClass);
                    $p->execute();
                    $p->close();

                    $_SESSION['user_id'] = $userId;
                    $_SESSION['user_name'] = $name;
                    $_SESSION['user_email'] = $email;

                    header("Location: cook.php");
                    exit;
                } else {
                    $message = 'Signup failed. Please try again.';
                }
            }
        }
    } else {
        $mode = 'signin';

        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        $oldLoginEmail = $email;

        $isValid = true;

        if ($email === '') {
            $loginEmailErr = 'Email is required.';
            $isValid = false;
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $loginEmailErr = 'Enter valid email address.';
            $isValid = false;
        }

        if ($password === '') {
            $loginPasswordErr = 'Password is required.';
            $isValid = false;
        }

        if ($isValid) {
            $stmt = $conn->prepare("SELECT id, name, email, password, is_active FROM users WHERE email = ? LIMIT 1");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result ? $result->fetch_assoc() : null;
            $stmt->close();

            if (!$user) {
                $loginEmailErr = 'Account not found.';
            } elseif ((int)$user['is_active'] !== 1) {
                $message = 'Your account is inactive.';
            } elseif (!password_verify($password, $user['password'])) {
                $loginPasswordErr = 'Invalid password.';
            } else {
                $_SESSION['user_id'] = (int)$user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];

                header("Location: cook.php");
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
    <title>WatchWise | Sign In / Sign Up</title>
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: Arial, sans-serif;
        min-height: 100vh;
        background:
            linear-gradient(rgba(2, 6, 23, 0.82), rgba(15, 23, 42, 0.92)),
            url('img/login-bg.jpg') center/cover no-repeat;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px;
    }

    .wrap {
        width: 100%;
        max-width: 1020px;
        display: grid;
        grid-template-columns: 1.1fr 0.9fr;
        background: rgba(8, 17, 29, 0.88);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 26px;
        overflow: hidden;
        box-shadow: 0 30px 70px rgba(0, 0, 0, 0.45);
        backdrop-filter: blur(8px);
    }

    .left {
        padding: 55px 48px;
        background:
            linear-gradient(160deg, rgba(0, 200, 255, 0.15), transparent 55%),
            linear-gradient(180deg, rgba(0, 0, 0, 0.08), rgba(0, 0, 0, 0.18)),
            #08111d;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .brand {
        font-size: 40px;
        font-weight: 800;
        color: #00c8ff;
        letter-spacing: 2px;
        margin-bottom: 18px;
    }

    .left h1 {
        font-size: 42px;
        line-height: 1.15;
        margin-bottom: 16px;
    }

    .left p {
        color: #b8cadb;
        line-height: 1.8;
        font-size: 15px;
    }

    .badges {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 28px;
    }

    .badge {
        padding: 10px 14px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.08);
        color: #dbe8f7;
        font-size: 14px;
    }

    .right {
        width: 100%;
        padding: 36px 28px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .tabs {
        width: 100%;
        max-width: 410px;
        display: flex;
        background: #08111d;
        border-radius: 14px;
        padding: 6px;
        margin-bottom: 20px;
    }

    .tabs a {
        flex: 1;
        text-align: center;
        text-decoration: none;
        padding: 12px;
        border-radius: 10px;
        color: #c7d5e5;
        font-weight: 600;
        transition: 0.3s ease;
    }

    .tabs a.active {
        background: #00c8ff;
        color: #000;
        font-weight: 700;
    }

    .box {
        width: 100%;
        max-width: 410px;
        background: rgba(8, 17, 29, 0.95);
        border: 1px solid rgba(255, 255, 255, 0.06);
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 18px 45px rgba(0, 0, 0, 0.35);
    }

    .box h2 {
        text-align: center;
        margin-bottom: 22px;
        font-size: 28px;
    }

    .field {
        margin-bottom: 16px;
    }

    input {
        width: 100%;
        padding: 14px 16px;
        border-radius: 12px;
        border: 1px solid #28405a;
        background: #0c1624;
        color: #fff;
        font-size: 15px;
        transition: 0.3s ease;
    }

    input::placeholder {
        color: #8da2b7;
    }

    input:focus {
        outline: none;
        border-color: #00c8ff;
        box-shadow: 0 0 0 3px rgba(0, 200, 255, 0.12);
    }

    input.input-error {
        border-color: #ff4d6d;
    }

    .error-text {
        color: #ff4d6d;
        font-size: 13px;
        margin-top: 6px;
        padding-left: 4px;
    }

    .msg {
        background: rgba(255, 77, 109, 0.12);
        color: #ffd2db;
        border: 1px solid rgba(255, 77, 109, 0.2);
        border-radius: 12px;
        padding: 12px 14px;
        margin-bottom: 16px;
        font-size: 14px;
    }

    button {
        width: 100%;
        padding: 14px;
        border: none;
        border-radius: 12px;
        background: linear-gradient(90deg, #00c8ff, #12e0ff);
        color: #000;
        font-weight: 700;
        font-size: 15px;
        cursor: pointer;
        transition: 0.3s ease;
        margin-top: 4px;
    }

    button:hover {
        transform: translateY(-1px);
        box-shadow: 0 10px 24px rgba(0, 200, 255, 0.28);
    }

    .link {
        margin-top: 14px;
        text-align: center;
        color: #9fb4ca;
        font-size: 14px;
    }

    .link a {
        color: #00c8ff;
        text-decoration: none;
        font-weight: 600;
    }

    .link a:hover {
        text-decoration: underline;
    }

    @media (max-width: 900px) {
        .wrap {
            grid-template-columns: 1fr;
            max-width: 460px;
        }

        .left {
            display: none;
        }

        .right {
            padding: 28px 18px;
        }

        .tabs,
        .box {
            max-width: 100%;
        }
    }

    @media (max-width: 480px) {
        body {
            padding: 14px;
        }

        .box {
            padding: 22px 18px;
        }

        .box h2 {
            font-size: 24px;
        }

        .tabs a {
            padding: 11px 8px;
            font-size: 14px;
        }
    }

    body {
        margin: 0;
        font-family: Arial;
        min-height: 100vh;

        background:
            linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.9)),
            url('img/imgb.jpg') center/cover no-repeat fixed;

        display: flex;
        justify-content: center;
        align-items: center;
    }
    </style>
</head>

<body>



    <div class="right">
        <div class="tabs">
            <a class="<?php echo $mode !== 'signup' ? 'active' : ''; ?>" href="Signup.php?mode=signin">Sign In</a>
            <a class="<?php echo $mode === 'signup' ? 'active' : ''; ?>" href="Signup.php?mode=signup">Sign Up</a>
        </div>

        <div class="box">
            <?php if ($message !== ''): ?>
            <div class="msg"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <?php if ($mode === 'signup'): ?>
            <h2>Create Account</h2>

            <form method="post" novalidate>
                <input type="hidden" name="action" value="signup">

                <div class="field">
                    <input type="text" name="name" placeholder="Full name"
                        value="<?php echo htmlspecialchars($oldName); ?>"
                        class="<?php echo $nameErr !== '' ? 'input-error' : ''; ?>">
                    <?php if ($nameErr !== ''): ?>
                    <div class="error-text"><?php echo htmlspecialchars($nameErr); ?></div>
                    <?php endif; ?>
                </div>

                <div class="field">
                    <input type="text" name="email" placeholder="Email address"
                        value="<?php echo htmlspecialchars($oldEmail); ?>"
                        class="<?php echo $emailErr !== '' ? 'input-error' : ''; ?>">
                    <?php if ($emailErr !== ''): ?>
                    <div class="error-text"><?php echo htmlspecialchars($emailErr); ?></div>
                    <?php endif; ?>
                </div>

                <div class="field">
                    <input type="password" name="password" placeholder="Password"
                        class="<?php echo $passwordErr !== '' ? 'input-error' : ''; ?>">
                    <?php if ($passwordErr !== ''): ?>
                    <div class="error-text"><?php echo htmlspecialchars($passwordErr); ?></div>
                    <?php endif; ?>
                </div>

                <button type="submit">Create Account</button>
            </form>

            <div class="link">
                Already have an account? <a href="Signup.php?mode=signin">Sign in</a>
            </div>
            <?php else: ?>
            <h2>Welcome Back</h2>

            <form method="post" novalidate>
                <input type="hidden" name="action" value="signin">

                <div class="field">
                    <input type="text" name="email" placeholder="Email address"
                        value="<?php echo htmlspecialchars($oldLoginEmail); ?>"
                        class="<?php echo $loginEmailErr !== '' ? 'input-error' : ''; ?>">
                    <?php if ($loginEmailErr !== ''): ?>
                    <div class="error-text"><?php echo htmlspecialchars($loginEmailErr); ?></div>
                    <?php endif; ?>
                </div>

                <div class="field">
                    <input type="password" name="password" placeholder="Password"
                        class="<?php echo $loginPasswordErr !== '' ? 'input-error' : ''; ?>">
                    <?php if ($loginPasswordErr !== ''): ?>
                    <div class="error-text"><?php echo htmlspecialchars($loginPasswordErr); ?></div>
                    <?php endif; ?>
                </div>

                <button type="submit">Login</button>
            </form>

            <div class="link">
                New user? <a href="Signup.php?mode=signup">Create account</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
    </div>

</body>

</html>