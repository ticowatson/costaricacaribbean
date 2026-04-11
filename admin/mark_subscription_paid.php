<?php
// admin/mark_subcription_paid.php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
    header("Location: index.php");
    exit;
}

require_once '../connect.php';

if (!isset($_GET['id'])) {
    header("Location: admin_businesses.php?msg=" . urlencode("Missing subscription ID."));
    exit;
}

$sub_id = (int)$_GET['id'];
if ($sub_id <= 0) {
    header("Location: admin_businesses.php?msg=" . urlencode("Invalid subscription ID."));
    exit;
}

// 1) Load current subscription
$sql = "
    SELECT id, business_id, status, last_paid_date, next_due_date
    FROM business_subscriptions
    WHERE id = ?
    LIMIT 1
";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Prepare failed: " . htmlspecialchars($conn->error));
}
$stmt->bind_param("i", $sub_id);
$stmt->execute();
$res = $stmt->get_result();

if (!$res || !$res->num_rows) {
    $stmt->close();
    header("Location: admin_businesses.php?msg=" . urlencode("Subscription not found."));
    exit;
}

$sub = $res->fetch_assoc();
$stmt->close();

$today = date('Y-m-d');

// 2) Decide from which date to add +1 month
//    If there's already a next_due_date in the future, continue from there.
//    Otherwise, start from today.
$baseDate = $today;

if (!empty($sub['next_due_date'])) {
    $nextDueTs = strtotime($sub['next_due_date']);
    $todayTs   = strtotime($today);

    if ($nextDueTs !== false && $nextDueTs > $todayTs) {
        $baseDate = date('Y-m-d', $nextDueTs);
    }
}

// +1 month from baseDate
$newNextDueTs = strtotime('+1 month', strtotime($baseDate));
$newNextDue   = $newNextDueTs ? date('Y-m-d', $newNextDueTs) : null;

// 3) Update subscription: mark paid and move next_due_date
$sqlUpd = "
    UPDATE business_subscriptions
    SET
        last_paid_date = ?,
        next_due_date  = ?,
        billing_status = 'paid',
        status         = IF(status = 'canceled', status, 'active'),
        updated_at     = NOW()
    WHERE id = ?
";
$stmtUpd = $conn->prepare($sqlUpd);
if (!$stmtUpd) {
    die("Prepare update failed: " . htmlspecialchars($conn->error));
}

$stmtUpd->bind_param("ssi", $today, $newNextDue, $sub_id);

if (!$stmtUpd->execute()) {
    $err = htmlspecialchars($stmtUpd->error);
    $stmtUpd->close();
    die("Execute update failed: " . $err);
}
$stmtUpd->close();

// 4) Redirect back (you can choose which page; I’ll default to businesses list)
header("Location: admin_businesses.php?msg=" . urlencode("Subscription marked as paid and next due date moved +1 month."));
exit;
