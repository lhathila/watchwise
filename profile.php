<?php
require "auth.php";
include "db.php";

$user_id = (int)$_SESSION['user_id'];

$user = [
    'name' => '',
    'email' => '',
    'password' => '',
    'profile_image' => ''
];

$message = "";

/* FETCH USER */
$userStmt = $conn->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
$userStmt->bind_param("i", $user_id);
$userStmt->execute();
$userResult = $userStmt->get_result();
if ($userResult && $userResult->num_rows > 0) {
    $dbUser = $userResult->fetch_assoc();
    if (is_array($dbUser)) {
        $user = array_merge($user, $dbUser);
    }
}
$userStmt->close();

/* UPDATE PROFILE */
if (isset($_POST['update_profile'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($name !== '' && $email !== '') {
        $checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $checkStmt->bind_param("si", $email, $user_id);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();

        if ($checkResult->num_rows > 0) {
            $message = "Email already used by another account.";
        } else {
            $stmt = $conn->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
            $stmt->bind_param("ssi", $name, $email, $user_id);

            if ($stmt->execute()) {
                $message = "Profile updated successfully.";
                $user['name'] = $name;
                $user['email'] = $email;
                $_SESSION['user_name'] = $name;
                $_SESSION['user_email'] = $email;
            } else {
                $message = "Profile update failed.";
            }
            $stmt->close();
        }
        $checkStmt->close();
    } else {
        $message = "Name and email are required.";
    }
}

/* CHANGE PASSWORD */
if (isset($_POST['change_password'])) {
    $current_password = trim($_POST['current_password'] ?? '');
    $new_password = trim($_POST['new_password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');

    if ($current_password === '' || $new_password === '' || $confirm_password === '') {
        $message = "Please fill all password fields.";
    } elseif ($current_password !== ($user['password'] ?? '')) {
        $message = "Current password is incorrect.";
    } elseif ($new_password !== $confirm_password) {
        $message = "New password and confirm password do not match.";
    } else {
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $new_password, $user_id);

        if ($stmt->execute()) {
            $message = "Password changed successfully.";
            $user['password'] = $new_password;
        } else {
            $message = "Password change failed.";
        }
        $stmt->close();
    }
}

/* UPLOAD PROFILE IMAGE */
if (isset($_POST['upload_image'])) {
    if (isset($_FILES['profile_image']) && !empty($_FILES['profile_image']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $fileName = time() . "_" . basename($_FILES["profile_image"]["name"]);
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $targetFile)) {
            $stmt = $conn->prepare("UPDATE users SET profile_image = ? WHERE id = ?");
            $stmt->bind_param("si", $targetFile, $user_id);

            if ($stmt->execute()) {
                $message = "Profile image updated successfully.";
                $user['profile_image'] = $targetFile;
            } else {
                $message = "Image update failed.";
            }
            $stmt->close();
        } else {
            $message = "Image upload failed.";
        }
    } else {
        $message = "Please choose an image.";
    }
}

/* COUNTS */
$myListCount = 0;
$watchCount = 0;
$reviewCount = 0;
$searchCount = 0;

$q1 = $conn->prepare("SELECT COUNT(*) AS total FROM my_list WHERE user_id = ?");
$q1->bind_param("i", $user_id);
$q1->execute();
$myListCount = (int)($q1->get_result()->fetch_assoc()['total'] ?? 0);
$q1->close();

$q2 = $conn->prepare("SELECT COUNT(*) AS total FROM watch_history WHERE user_id = ?");
$q2->bind_param("i", $user_id);
$q2->execute();
$watchCount = (int)($q2->get_result()->fetch_assoc()['total'] ?? 0);
$q2->close();

$q3 = $conn->prepare("SELECT COUNT(*) AS total FROM reviews WHERE user_id = ?");
$q3->bind_param("i", $user_id);
$q3->execute();
$reviewCount = (int)($q3->get_result()->fetch_assoc()['total'] ?? 0);
$q3->close();

$q4 = $conn->prepare("SELECT COUNT(*) AS total FROM search_history WHERE user_id = ?");
$q4->bind_param("i", $user_id);
$q4->execute();
$searchCount = (int)($q4->get_result()->fetch_assoc()['total'] ?? 0);
$q4->close();

/* PREMIUM SUBSCRIPTION */
$subscription = null;
$daysLeft = -1;

$subStmt = $conn->prepare("
    SELECT 
        us.id,
        us.user_id,
        us.plan_id,
        us.start_date,
        us.end_date,
        us.payment_status,
        us.status,
        sp.plan_name,
        sp.price,
        sp.duration
    FROM user_subscriptions us
    INNER JOIN subscription_plans sp ON sp.id = us.plan_id
    WHERE us.user_id = ?
    ORDER BY us.id DESC
    LIMIT 1
");
$subStmt->bind_param("i", $user_id);
$subStmt->execute();
$subResult = $subStmt->get_result();

if ($subResult && $subResult->num_rows > 0) {
    $subscription = $subResult->fetch_assoc();

    $nowTs = time();
    $endTs = strtotime($subscription['end_date']);

    if ($endTs !== false) {
        $daysLeft = (int)floor(($endTs - $nowTs) / 86400);
    }

    if (($subscription['status'] ?? '') === 'Active' && $endTs !== false && $endTs < $nowTs) {
        $updStmt = $conn->prepare("UPDATE user_subscriptions SET status='Expired' WHERE id = ?");
        $updStmt->bind_param("i", $subscription['id']);
        $updStmt->execute();
        $updStmt->close();
        $subscription['status'] = 'Expired';
    }
}
$subStmt->close();

/* MY LIST ITEMS */
$myListItems = [];
$listStmt = $conn->prepare("
    SELECT m.id, m.title, m.category, m.poster_url
    FROM my_list ml
    INNER JOIN movies m ON ml.movie_id = m.id
    WHERE ml.user_id = ?
    ORDER BY ml.id DESC
");
$listStmt->bind_param("i", $user_id);
$listStmt->execute();
$listRes = $listStmt->get_result();
while ($row = $listRes->fetch_assoc()) {
    $myListItems[] = $row;
}
$listStmt->close();

/* WATCH HISTORY ITEMS */
$watchItems = [];
$watchStmt = $conn->prepare("
    SELECT m.title, wh.watched_at, wh.progress_seconds, wh.watched_percent
    FROM watch_history wh
    INNER JOIN movies m ON wh.movie_id = m.id
    WHERE wh.user_id = ?
    ORDER BY wh.watched_at DESC
    LIMIT 20
");
$watchStmt->bind_param("i", $user_id);
$watchStmt->execute();
$watchRes = $watchStmt->get_result();
while ($row = $watchRes->fetch_assoc()) {
    $watchItems[] = $row;
}
$watchStmt->close();

/* SEARCH HISTORY */
$searchItems = [];
$searchStmt = $conn->prepare("
    SELECT search_text, created_at
    FROM search_history
    WHERE user_id = ?
    ORDER BY id DESC
    LIMIT 20
");
$searchStmt->bind_param("i", $user_id);
$searchStmt->execute();
$searchRes = $searchStmt->get_result();
while ($row = $searchRes->fetch_assoc()) {
    $searchItems[] = $row;
}
$searchStmt->close();

$profileImage = !empty($user['profile_image']) ? $user['profile_image'] : 'uploads/default-user.png';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - WatchWise</title>
    <style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: #050a12;
        color: #fff
    }

    .container {
        max-width: 1100px;
        margin: 30px auto;
        padding: 20px
    }

    .profile-box {
        background: #111d2c;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 20px
    }

    .profile-top {
        display: flex;
        align-items: center;
        gap: 20px
    }

    .profile-top img {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #00c8ff
    }

    .stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-top: 20px
    }

    .stat-card {
        background: #0b1624;
        border-radius: 12px;
        padding: 18px;
        text-align: center
    }

    .stat-card h3 {
        margin: 0;
        font-size: 28px;
        color: #00c8ff
    }

    input[type="text"],
    input[type="email"],
    input[type="password"],
    input[type="file"] {
        width: 100%;
        padding: 12px;
        margin-top: 10px;
        margin-bottom: 14px;
        border: none;
        border-radius: 8px;
        background: #0b1624;
        color: #fff
    }

    .btn {
        background: #00c8ff;
        color: #000;
        border: none;
        padding: 12px 20px;
        border-radius: 8px;
        font-weight: bold;
        cursor: pointer;
        text-decoration: none;
        display: inline-block
    }

    .btn-dark {
        background: #22364a;
        color: #fff
    }

    .cards-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 16px
    }

    .movie-card {
        background: #0b1624;
        border-radius: 12px;
        overflow: hidden
    }

    .movie-card img {
        width: 100%;
        height: 240px;
        object-fit: cover;
        display: block
    }

    .movie-card-content {
        padding: 12px
    }

    .history-item,
    .search-item {
        background: #0b1624;
        padding: 12px;
        border-radius: 12px;
        margin-bottom: 10px
    }

    .message {
        background: #0d2234;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 20px
    }

    @media(max-width:768px) {
        .stats {
            grid-template-columns: repeat(2, 1fr)
        }
    }
    </style>
</head>

<body>
    <div class="container">

        <?php if ($message != "") { ?>
        <div class="message"><?php echo htmlspecialchars($message); ?></div>
        <?php } ?>

        <div class="profile-box">
            <div class="profile-top">
                <img src="<?php echo htmlspecialchars($profileImage); ?>" alt="Profile">
                <div>
                    <h2><?php echo htmlspecialchars($user['name'] ?? 'Profile'); ?></h2>
                    <p><?php echo htmlspecialchars($user['email'] ?? ''); ?></p>
                </div>
            </div>

            <div class="stats">
                <div class="stat-card">
                    <h3><?php echo $myListCount; ?></h3>
                    <p>My List</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo $watchCount; ?></h3>
                    <p>Watch History</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo $reviewCount; ?></h3>
                    <p>Reviews</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo $searchCount; ?></h3>
                    <p>Search History</p>
                </div>
            </div>
        </div>

        <div class="profile-box">
            <h3>Account Options</h3>
            <div style="display:flex;gap:20px;flex-wrap:wrap;align-items:center;">
                <a href="create_profile.php" class="btn btn-dark">Switch Profile</a>
                <a href="plans.php" class="btn">Plans</a>
                <a href="logout.php" class="btn btn-dark">Logout</a>
            </div>
        </div>

        <div class="profile-box">
            <h3>Premium Membership</h3>

            <?php if (!empty($subscription)) { ?>
            <div style="background:#0b1624;padding:18px;border-radius:12px;border:1px solid rgba(0,200,255,.25);">
                <h2 style="margin:0 0 10px;color:#00c8ff;">
                    <?php echo htmlspecialchars($subscription['plan_name']); ?>
                </h2>
                <p>Status: <strong><?php echo htmlspecialchars($subscription['status']); ?></strong></p>
                <p>Price: <strong>₹<?php echo htmlspecialchars($subscription['price']); ?></strong></p>
                <p>Duration: <strong><?php echo htmlspecialchars($subscription['duration']); ?></strong></p>
                <p>Start Date: <strong><?php echo htmlspecialchars($subscription['start_date']); ?></strong></p>
                <p>Valid Till: <strong><?php echo htmlspecialchars($subscription['end_date']); ?></strong></p>

                <?php if (($subscription['status'] ?? '') === 'Active' && $daysLeft <= 5 && $daysLeft >= 0) { ?>
                <div style="margin-top:12px;background:#2a1d0b;color:#ffd27a;padding:12px;border-radius:10px;">
                    Your premium plan will expire in <?php echo $daysLeft; ?> day(s).
                </div>
                <?php } elseif (($subscription['status'] ?? '') === 'Expired') { ?>
                <div style="margin-top:12px;background:#2a0b0b;color:#ff9c9c;padding:12px;border-radius:10px;">
                    Your premium plan has expired. You can buy a new plan.
                </div>
                <?php } ?>

                <a href="plans.php" class="btn" style="margin-top:14px;">Manage Plans</a>
            </div>
            <?php } else { ?>
            <div style="background:#0b1624;padding:18px;border-radius:12px;">
                <p style="margin:0 0 12px;">You have not purchased any premium plan yet.</p>
                <a href="plans.php" class="btn">Get Premium</a>
            </div>
            <?php } ?>
        </div>

        <div class="profile-box">
            <h3>Edit Profile</h3>
            <form method="post">
                <input type="text" name="name" value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>" required>
                <input type="email" name="email" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
                <button type="submit" name="update_profile" class="btn">Update Profile</button>
            </form>
        </div>

        <div class="profile-box">
            <h3>Change Password</h3>
            <form method="post">
                <input type="password" name="current_password" placeholder="Current Password" required>
                <input type="password" name="new_password" placeholder="New Password" required>
                <input type="password" name="confirm_password" placeholder="Confirm Password" required>
                <button type="submit" name="change_password" class="btn">Change Password</button>
            </form>
        </div>

        <div class="profile-box">
            <h3>Update Profile Picture</h3>
            <form method="post" enctype="multipart/form-data">
                <input type="file" name="profile_image" required>
                <button type="submit" name="upload_image" class="btn">Upload Image</button>
            </form>
        </div>

        <div class="profile-box">
            <h3>My List</h3>
            <div class="cards-grid">
                <?php if (!empty($myListItems)) { ?>
                <?php foreach ($myListItems as $item) { ?>
                <div class="movie-card">
                    <img src="<?php echo htmlspecialchars($item['poster_url']); ?>" alt="">
                    <div class="movie-card-content">
                        <h4><?php echo htmlspecialchars($item['title']); ?></h4>
                        <p><?php echo htmlspecialchars($item['category']); ?></p>
                    </div>
                </div>
                <?php } ?>
                <?php } else { ?>
                <p>No movies in My List.</p>
                <?php } ?>
            </div>
        </div>

        <div class="profile-box">
            <h3>Watch History</h3>
            <?php if (!empty($watchItems)) { ?>
            <?php foreach ($watchItems as $item) { ?>
            <div class="history-item">
                <strong><?php echo htmlspecialchars($item['title']); ?></strong><br>
                Watched: <?php echo htmlspecialchars($item['watched_at']); ?><br>
                Progress: <?php echo (int)$item['progress_seconds']; ?> sec
                (<?php echo (float)$item['watched_percent']; ?>%)
            </div>
            <?php } ?>
            <?php } else { ?>
            <p>No watch history found.</p>
            <?php } ?>
        </div>

        <div class="profile-box">
            <h3>Search History</h3>
            <?php if (!empty($searchItems)) { ?>
            <?php foreach ($searchItems as $item) { ?>
            <div class="search-item">
                <strong><?php echo htmlspecialchars($item['search_text']); ?></strong><br>
                <?php echo htmlspecialchars($item['created_at']); ?>
            </div>
            <?php } ?>
            <?php } else { ?>
            <p>No search history found.</p>
            <?php } ?>
        </div>

        <div class="profile-box">
            <a href="movie.php" class="btn">Back to Home</a>
        </div>

    </div>
</body>

</html>