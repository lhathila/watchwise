<?php
require "auth.php";
include "db.php";
$user_id = $_SESSION['user_id'];

$profiles = [];

$stmt = $conn->prepare("SELECT id, profile_name, avatar_icon, avatar_class FROM profiles WHERE user_id = ? ORDER BY id ASC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $profiles[] = $row;
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Watchwise – Choose Profile</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
    }

    body {
        background: #020617;
        color: #fff;
        min-height: 100vh;
        overflow-x: hidden;
    }

    .bg {
        position: fixed;
        inset: 0;
        background-size: cover;
        background-position: center;
        animation: zoom 25s linear infinite;
        transition: opacity 1.2s ease-in-out;
        z-index: -3;
    }

    .overlay {
        position: fixed;
        inset: 0;
        background:
            linear-gradient(to top, rgba(2, 6, 23, 1) 15%, rgba(15, 23, 42, 0.6) 60%, rgba(2, 6, 23, 0.4)),
            linear-gradient(to bottom, rgba(15, 23, 42, 0.8) 0%, transparent 40%);
        backdrop-filter: blur(2px);
        z-index: -2;
    }

    @keyframes zoom {
        from {
            transform: scale(1);
        }

        to {
            transform: scale(1.15);
        }
    }

    .header {
        padding: 25px 40px;
    }

    .logo {
        color: #0ea5e9;
        font-size: 34px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
        text-shadow: 0 2px 10px rgba(14, 165, 233, 0.4);
    }

    .container {
        text-align: center;
        margin-top: 100px;
        position: relative;
        z-index: 1;
        padding: 0 20px 40px;
    }

    .release {
        font-size: 14px;
        color: #38bdf8;
        font-weight: 500;
        letter-spacing: 1px;
        text-transform: uppercase;
        margin-bottom: 20px;
        background: rgba(14, 165, 233, 0.1);
        display: inline-block;
        padding: 6px 16px;
        border-radius: 20px;
        border: 1px solid rgba(14, 165, 233, 0.3);
    }

    h2 {
        font-size: 32px;
        font-weight: 600;
        margin-bottom: 50px;
        color: #f8fafc;
        text-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);
    }

    .profiles {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 35px;
        max-width: 900px;
        margin: 0 auto;
    }

    .profile {
        text-align: center;
        cursor: pointer;
        transition: transform 0.3s ease;
        text-decoration: none;
        color: inherit;
    }

    .avatar {
        width: 110px;
        height: 110px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 45px;
        transition: all 0.3s ease;
        border: 3px solid transparent;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.4);
    }

    .profile:hover {
        transform: translateY(-8px);
    }

    .profile:hover .avatar {
        border-color: #0ea5e9;
        box-shadow: 0 10px 25px rgba(14, 165, 233, 0.4);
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

    .name {
        margin-top: 15px;
        font-size: 16px;
        font-weight: 500;
        color: #cbd5e1;
        transition: color 0.3s;
    }

    .profile:hover .name {
        color: #fff;
    }

    .empty-box {
        max-width: 500px;
        margin: 0 auto;
        background: rgba(15, 23, 42, 0.8);
        padding: 25px;
        border-radius: 18px;
    }

    .btn {
        display: inline-block;
        margin-top: 15px;
        padding: 12px 20px;
        border-radius: 10px;
        background: #0ea5e9;
        color: #fff;
        text-decoration: none;
        font-weight: 600;
    }

    @media (max-width: 600px) {
        .avatar {
            width: 90px;
            height: 90px;
            font-size: 35px;
        }

        h2 {
            font-size: 26px;
        }

        .profiles {
            gap: 20px;
        }
    }
    </style>
</head>

<body>

    <div class="bg" id="bg"></div>
    <div class="overlay"></div>

    <div class="header">
        <div class="logo">WATCHWISE</div>
    </div>

    <div class="container">

        <h2>Who’s watching?</h2>

        <?php if (!empty($profiles)) { ?>
        <div class="profiles">
            <?php foreach ($profiles as $profile) { 
                    $profileId = (int)$profile['id'];
                    $profileName = $profile['profile_name'] ?? 'Profile';
                    $avatarIcon = $profile['avatar_icon'] ?: '👤';
                    $avatarClass = $profile['avatar_class'] ?: 'blue';

                    $allowedClasses = ['blue', 'dark', 'cyan', 'purple'];
                    if (!in_array($avatarClass, $allowedClasses, true)) {
                        $avatarClass = 'blue';
                    }
                ?>
            <a class="profile" href="select_profile.php?id=<?php echo $profileId; ?>">
                <div class="avatar <?php echo htmlspecialchars($avatarClass); ?>">
                    <?php echo htmlspecialchars($avatarIcon); ?>
                </div>
                <div class="name"><?php echo htmlspecialchars($profileName); ?></div>
            </a>
            <?php } ?>
        </div>
        <?php } else { ?>
        <div class="empty-box">
            <p>No profiles found for this account.</p>
            <a href="create_profile.php" class="btn">Create Profile</a>
        </div>
        <?php } ?>
    </div>
    <script>
    let index = 0;
    const bg = document.getElementById("bg");

    function changeBackground() {
        bg.style.opacity = 0;
        setTimeout(() => {
            bg.style.backgroundImage = `url(${images[index]})`;
            bg.style.opacity = 1;
            index = (index + 1) % images.length;
        }, 800);
    }

    changeBackground();
    setInterval(changeBackground, 5000);
    </script>

</body>

</html>