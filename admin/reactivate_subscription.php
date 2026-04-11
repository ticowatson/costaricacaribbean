<?php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
    header("Location: index.php");
    exit;
}

require_once '../connect.php';
require_once 'subscription_helpers.php';

if (!isset($_GET['id']) || (int)$_GET['id'] <= 0) {
    die("Invalid subscription ID.");
}

$subId    = (int)$_GET['id'];
$admin_id = (int)$_SESSION['admin_user_id'];

// Get current values
$sqlSel = "
    SELECT status, billing_status, next_due_date
    FROM business_subscriptions
    WHERE id = ?
    LIMIT 1
";
$stmtSel = $conn->prepare($sqlSel);
$stmtSel->bind_param("i", $subId);
$stmtSel->execute();
$resSel = $stmtSel->get_result();
if ($resSel->num_rows === 0) {
    die("Subscription not found.");
}
$current = $resSel->fetch_assoc();
$stmtSel->close();

$oldStatus     = $current['status'];
$oldBilling    = $current['billing_status'];
$oldNextDue    = $current['next_due_date'];

$newStatus     = 'active';
$newBilling    = 'pending';   // or keep same, your choice
$newNextDue    = $oldNextDue; // we don't touch dates; billing handled by "mark paid" flow

$sqlUpd = "
    UPDATE business_subscriptions
    SET 
        status = ?,
        billing_status = ?,
        updated_at = NOW()
    WHERE id = ?
";
$stmtUpd = $conn->prepare($sqlUpd);
$stmtUpd->bind_param("ssi", $newStatus, $newBilling, $subId);

if ($stmtUpd->execute()) {
    $stmtUpd->close();

    log_subscription_history(
        $conn,
        $subId,
        'reactivated',
        $oldStatus,
        $newStatus,
        $oldBilling,
        $newBilling,
        $oldNextDue,
        $newNextDue,
        'Reactivated from admin panel',
        $admin_id
    );

    header("Location: admin_business_subscriptions.php?msg=Subscription+reactivated");
    exit;
} else {
    $err = $conn->error;
    $stmtUpd->close();
    echo "Error updating subscription: " . htmlspecialchars($err);
}

