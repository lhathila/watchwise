<?php
require "auth.php";
include "db.php";

$user_id = (int)($_SESSION['user_id'] ?? 0);

$currentSub = null;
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
$subRes = $subStmt->get_result();

if ($subRes && $subRes->num_rows > 0) {
    $currentSub = $subRes->fetch_assoc();

    $endTs = strtotime($currentSub['end_date']);
    $nowTs = time();

    if ($endTs !== false) {
        $daysLeft = (int)floor(($endTs - $nowTs) / 86400);
    }

    if (($currentSub['status'] ?? '') === 'Active' && $endTs !== false && $endTs < $nowTs) {
        $upd = $conn->prepare("UPDATE user_subscriptions SET status='Expired' WHERE id = ?");
        $upd->bind_param("i", $currentSub['id']);
        $upd->execute();
        $upd->close();
        $currentSub['status'] = 'Expired';
    }
}
$subStmt->close();

$plans = [];
$res = $conn->query("SELECT * FROM subscription_plans WHERE status = 'Active' ORDER BY price ASC");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $plans[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plans - WatchWise</title>
    <style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: #050a12;
        color: #fff
    }

    .container {
        max-width: 1200px;
        margin: 40px auto;
        padding: 20px
    }

    .box,
    .plan-card {
        background: #111d2c;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 20px
    }

    h1,
    h2 {
        margin-top: 0
    }

    h1 {
        color: #00c8ff
    }

    .plans-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 20px
    }

    .price {
        font-size: 34px;
        font-weight: bold;
        color: #00c8ff;
        margin: 12px 0
    }

    .muted {
        color: #a8bfd6
    }

    .btn {
        display: inline-block;
        background: #00c8ff;
        color: #000;
        border: none;
        padding: 12px 18px;
        border-radius: 8px;
        font-weight: bold;
        text-decoration: none;
        cursor: pointer
    }

    .btn-dark {
        background: #22364a;
        color: #fff
    }

    .status-active {
        color: #7dffb3;
        font-weight: bold
    }

    .status-expired {
        color: #ff9f9f;
        font-weight: bold
    }

    .note {
        background: #0b1624;
        padding: 12px;
        border-radius: 10px;
        margin-top: 12px
    }
    </style>
</head>

<body>
    <div class="container">

        <div class="box">
            <h1>Choose Your Premium Plan</h1>

            <?php if (!empty($currentSub)) { ?>
            <p><strong>Current Plan:</strong> <?php echo htmlspecialchars($currentSub['plan_name']); ?></p>
            <p><strong>Status:</strong>
                <?php if (($currentSub['status'] ?? '') === 'Active') { ?>
                <span class="status-active"><?php echo htmlspecialchars($currentSub['status']); ?></span>
                <?php } else { ?>
                <span class="status-expired"><?php echo htmlspecialchars($currentSub['status']); ?></span>
                <?php } ?>
            </p>
            <p><strong>Start Date:</strong> <?php echo htmlspecialchars($currentSub['start_date']); ?></p>
            <p><strong>End Date:</strong> <?php echo htmlspecialchars($currentSub['end_date']); ?></p>

            <?php if (($currentSub['status'] ?? '') === 'Active' && $daysLeft >= 0) { ?>
            <div class="note"><?php echo $daysLeft; ?> day(s) remaining on your current plan.</div>
            <?php } elseif (($currentSub['status'] ?? '') === 'Expired') { ?>
            <div class="note">Your plan has expired. You can buy a new plan below.</div>
            <?php } ?>
            <?php } else { ?>
            <p class="muted">You have not purchased any premium plan yet.</p>
            <?php } ?>
        </div>

        <div class="plans-grid">
            <?php if (!empty($plans)) { ?>
            <?php foreach ($plans as $plan) { ?>
            <div class="plan-card">
                <h2><?php echo htmlspecialchars($plan['plan_name']); ?></h2>
                <div class="price">₹<?php echo htmlspecialchars($plan['price']); ?></div>
                <p><strong>Duration:</strong> <?php echo htmlspecialchars($plan['duration']); ?></p>
                <p class="muted">Access premium content with this plan.</p>

                <form action="buy_plan.php" method="post">
                    <input type="hidden" name="plan_id" value="<?php echo (int)$plan['id']; ?>">
                    <button type="submit" class="btn">Buy Now</button>
                </form>
            </div>
            <?php } ?>
            <?php } else { ?>
            <div class="plan-card">
                <p>No active plans found in database.</p>
            </div>
            <?php } ?>
        </div>

        <div class="box">
            <a href="profile.php" class="btn btn-dark">Back to Profile</a>
        </div>

    </div>
</body>

</html>