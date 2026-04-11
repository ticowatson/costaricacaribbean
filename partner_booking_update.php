<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header("Location: log.php");
    exit;
}

include 'connect.php';

$uid        = (int)$_SESSION['user_id'];
$booking_id = isset($_POST['booking_id']) ? (int)$_POST['booking_id'] : 0;
$status     = $_POST['status'] ?? '';

$allowed = ['new', 'confirmed', 'canceled'];
if ($booking_id <= 0 || !in_array($status, $allowed, true)) {
    die("Invalid data");
}

/*
   We must ensure this booking belongs to an activity of THIS partner.
   user_bookings.activity_id -> user_activities.id -> user_activities.user_id
*/
$sql = "
    SELECT ub.id
    FROM user_bookings ub
    JOIN user_activities ua ON ub.activity_id = ua.id
    WHERE ub.id = $booking_id
      AND ua.user_id = $uid
    LIMIT 1
";
$check = $conn->query($sql);
if (!$check || !$check->num_rows) {
    die("Not allowed");
}

$upd = $conn->prepare("UPDATE user_bookings SET status = ? WHERE id = ?");
$upd->bind_param("si", $status, $booking_id);
$upd->execute();
$upd->close();

header("Location: partner_dashboard.php");
exit;
