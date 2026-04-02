<?php
require "auth.php";
include "db.php";
$user_id = (int)$_SESSION['user_id'];

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['profile_name'] ?? '');
    $icon = trim($_POST['avatar_icon'] ?? '👤');
    $class = trim($_POST['avatar_class'] ?? 'blue');

    if ($name !== "") {
        $allowedClasses = ['blue', 'dark', 'cyan', 'purple'];
        if (!in_array($class, $allowedClasses, true)) {
            $class = 'blue';
        }

        $stmt = $conn->prepare("INSERT INTO profiles (user_id, profile_name, avatar_icon, avatar_class) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $user_id, $name, $icon, $class);

        if ($stmt->execute()) {
            $stmt->close();
            header("Location: cook.php");
            exit;
        } else {
            $message = "Profile create failed.";
            $messageType = "error";
        }

        $stmt->close();
    } else {
        $message = "Please enter profile name.";
        $messageType = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Profile - WatchWise</title>
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
    }

    body {
        min-height: 100vh;
        background:
            linear-gradient(135deg, rgba(2, 6, 23, 0.92), rgba(15, 23, 42, 0.88)),
            url('https://image.tmdb.org/t/p/original/9z4jRr43JdtU66P0iy8h18OyLql.jpg') center/cover no-repeat;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 30px 15px;
    }

    .card {
        width: 100%;
        max-width: 520px;
        background: rgba(17, 29, 44, 0.88);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 24px;
        padding: 35px 28px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.45);
        backdrop-filter: blur(10px);
    }

    .top-badge {
        display: inline-block;
        padding: 6px 14px;
        font-size: 12px;
        letter-spacing: 1px;
        text-transform: uppercase;
        border-radius: 999px;
        background: rgba(14, 165, 233, 0.12);
        color: #38bdf8;
        border: 1px solid rgba(56, 189, 248, 0.25);
        margin-bottom: 16px;
    }

    h2 {
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .subtitle {
        color: #b8c7d9;
        font-size: 14px;
        margin-bottom: 26px;
        line-height: 1.6;
    }

    .message {
        padding: 12px 14px;
        border-radius: 12px;
        margin-bottom: 18px;
        font-size: 14px;
    }

    .message.error {
        background: rgba(239, 68, 68, 0.12);
        border: 1px solid rgba(239, 68, 68, 0.25);
        color: #fecaca;
    }

    .form-group {
        margin-bottom: 18px;
        text-align: left;
    }

    label {
        display: block;
        margin-bottom: 8px;
        color: #dce8f5;
        font-size: 14px;
        font-weight: 500;
    }

    input,
    select {
        width: 100%;
        padding: 14px 16px;
        border-radius: 14px;
        border: 1px solid rgba(255, 255, 255, 0.08);
        background: #0b1624;
        color: #fff;
        font-size: 15px;
        outline: none;
        transition: 0.25s ease;
    }

    input:focus,
    select:focus {
        border-color: #0ea5e9;
        box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.12);
    }

    .preview-wrap {
        margin: 22px 0 26px;
        padding: 20px;
        background: rgba(11, 22, 36, 0.8);
        border-radius: 18px;
        text-align: center;
    }

    .preview-title {
        font-size: 14px;
        color: #9fb3c8;
        margin-bottom: 14px;
    }

    .profile-preview {
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
    }

    .avatar-preview {
        width: 100px;
        height: 100px;
        border-radius: 22px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 42px;
        border: 3px solid rgba(255, 255, 255, 0.08);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.35);
        transition: 0.3s ease;
    }

    .preview-name {
        font-size: 16px;
        font-weight: 600;
        color: #e8f4ff;
    }

    .blue {
        background: linear-gradient(135deg, #0284c7, #0369a1);
    }

    .dark {
        background: linear-gradient(135deg, #334155, #1e293b);
    }

    .cyan {
        background: linear-gradient(135deg, #06b6d4, #0891b2);
    }

    .purple {
        background: linear-gradient(135deg, #8b5cf6, #6d28d9);
    }

    .btn-row {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 10px;
    }

    .btn {
        flex: 1;
        min-width: 160px;
        text-align: center;
        padding: 14px 18px;
        border-radius: 14px;
        border: none;
        cursor: pointer;
        font-size: 15px;
        font-weight: 700;
        text-decoration: none;
        transition: 0.25s ease;
    }

    .btn-primary {
        background: linear-gradient(135deg, #0ea5e9, #0284c7);
        color: #fff;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 24px rgba(14, 165, 233, 0.28);
    }

    .btn-secondary {
        background: #1b2a3b;
        color: #dbeafe;
        border: 1px solid rgba(255, 255, 255, 0.08);
    }

    .btn-secondary:hover {
        background: #223247;
    }

    @media (max-width: 600px) {
        .card {
            padding: 24px 18px;
            border-radius: 18px;
        }

        h2 {
            font-size: 26px;
        }

        .avatar-preview {
            width: 88px;
            height: 88px;
            font-size: 36px;
        }
    }
    </style>
</head>

<body>

    <div class="card">
        <div class="top-badge">WatchWise</div>
        <h2>Create Profile</h2>
        <p class="subtitle">Create a new profile for your account. Choose a name, emoji, and color theme.</p>

        <?php if ($message !== "") { ?>
        <div class="message <?php echo htmlspecialchars($messageType); ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
        <?php } ?>

        <form method="post">
            <div class="form-group">
                <label for="profile_name">Profile Name</label>
                <input type="text" id="profile_name" name="profile_name" placeholder="Enter profile name" required>
            </div>

            <div class="form-group">
                <label for="avatar_icon">Profile Emoji</label>
                <input type="text" id="avatar_icon" name="avatar_icon" value="👤" placeholder="Enter emoji">
            </div>

            <div class="form-group">
                <label for="avatar_class">Profile Color</label>
                <select name="avatar_class" id="avatar_class">
                    <option value="blue">Blue</option>
                    <option value="dark">Dark</option>
                    <option value="cyan">Cyan</option>
                    <option value="purple">Purple</option>
                </select>
            </div>

            <div class="preview-wrap">
                <div class="preview-title">Live Preview</div>
                <div class="profile-preview">
                    <div class="avatar-preview blue" id="previewAvatar">👤</div>
                    <div class="preview-name" id="previewName">Profile Name</div>
                </div>
            </div>

            <div class="btn-row">
                <button type="submit" class="btn btn-primary">Create Profile</button>
                <a href="cook.php" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>

    <script>
    const nameInput = document.getElementById('profile_name');
    const iconInput = document.getElementById('avatar_icon');
    const classInput = document.getElementById('avatar_class');
    const previewAvatar = document.getElementById('previewAvatar');
    const previewName = document.getElementById('previewName');

    function updatePreview() {
        const name = nameInput.value.trim();
        const icon = iconInput.value.trim();
        const selectedClass = classInput.value;

        previewName.textContent = name !== "" ? name : "Profile Name";
        previewAvatar.textContent = icon !== "" ? icon : "👤";
        previewAvatar.className = "avatar-preview " + selectedClass;
    }

    nameInput.addEventListener('input', updatePreview);
    iconInput.addEventListener('input', updatePreview);
    classInput.addEventListener('change', updatePreview);

    updatePreview();
    </script>

</body>

</html>