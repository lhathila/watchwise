<?php
require "auth.php";
include "db.php";

$user_id = (int)($_SESSION['user_id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: plans.php");
    exit;
}

$plan_id = (int)($_POST['plan_id'] ?? 0);

if ($user_id <= 0 || $plan_id <= 0) {
    header("Location: plans.php");
    exit;
}

/* Selected plan fetch */
$stmt = $conn->prepare("
    SELECT id, plan_name, price, duration, duration_days, status
    FROM subscription_plans
    WHERE id = ? AND status = 'Active'
    LIMIT 1
");
$stmt->bind_param("i", $plan_id);
$stmt->execute();
$res = $stmt->get_result();
$plan = $res->fetch_assoc();
$stmt->close();

if (!$plan) {
    die("Plan not found.");
}

$plan_name = $plan['plan_name'];
$plan_price = (float)$plan['price'];
$plan_duration = $plan['duration'];

$days = (int)($plan['duration_days'] ?? 0);
if ($days <= 0) {
    if (stripos($plan_duration, 'year') !== false) {
        $days = 365;
    } elseif (stripos($plan_duration, 'month') !== false) {
        $days = 30;
    } else {
        $days = 30;
    }
}

$start_date = date('Y-m-d H:i:s');
$end_date = date('Y-m-d H:i:s', strtotime("+$days days"));
$payment_status = 'Paid';
$status = 'Active';
$transaction_id = 'TXN' . time() . rand(100, 999);
$payment_method = 'Manual';
$amount_paid = $plan_price;

/* Old active subscription expire */
$exp = $conn->prepare("
    UPDATE user_subscriptions
    SET status = 'Expired', updated_at = NOW()
    WHERE user_id = ? AND status = 'Active'
");
$exp->bind_param("i", $user_id);
$exp->execute();
$exp->close();

/* New subscription insert */
$ins = $conn->prepare("
    INSERT INTO user_subscriptions
    (
        user_id,
        plan_id,
        plan_name,
        plan_price,
        plan_duration,
        start_date,
        end_date,
        payment_status,
        status,
        created_at,
        transaction_id,
        payment_method,
        amount_paid,
        auto_renew,
        updated_at
    )
    VALUES
    (
        ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?, ?, ?, 0, NOW()
    )
");

if (!$ins) {
    die("Prepare failed: " . $conn->error);
}

$ins->bind_param(
    "iisdsssssssd",
    $user_id,
    $plan_id,
    $plan_name,
    $plan_price,
    $plan_duration,
    $start_date,
    $end_date,
    $payment_status,
    $status,
    $transaction_id,
    $payment_method,
    $amount_paid
);

if (!$ins->execute()) {
    die("Insert failed: " . $ins->error);
}

$subscription_id = $ins->insert_id;
$ins->close();

/* Payment record insert only if columns exist */
$checkPlanId = $conn->query("SHOW COLUMNS FROM payment_records LIKE 'plan_id'");
$checkSubId  = $conn->query("SHOW COLUMNS FROM payment_records LIKE 'subscription_id'");
$checkAmount = $conn->query("SHOW COLUMNS FROM payment_records LIKE 'amount'");

if ($checkPlanId && $checkPlanId->num_rows > 0 && $checkSubId && $checkSubId->num_rows > 0 && $checkAmount && $checkAmount->num_rows > 0) {
    $pay = $conn->prepare("
        INSERT INTO payment_records
        (
            user_id,
            plan_id,
            subscription_id,
            transaction_id,
            payment_method,
            amount,
            payment_status,
            paid_at,
            created_at
        )
        VALUES
        (
            ?, ?, ?, ?, ?, ?, 'Paid', NOW(), NOW()
        )
    ");

    if ($pay) {
        $pay->bind_param(
            "iiissd",
            $user_id,
            $plan_id,
            $subscription_id,
            $transaction_id,
            $payment_method,
            $amount_paid
        );
        $pay->execute();
        $pay->close();
    }
}

/* Redirect to profile */
header("Location: profile.php?success=1");
exit;
?>