<?php
// admin/delete_activity_schedule.php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
    header("Location: index.php");
    exit;
}

require_once '../connect.php';

$id          = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$activity_id = isset($_GET['activity_id']) ? (int)$_GET['activity_id'] : 0;

if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM activity_schedules WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    $msg = "Schedule deleted.";
} else {
    $msg = "Invalid schedule ID.";
}

header("Location: admin_activity_schedules.php?activity_id={$activity_id}&msg=" . urlencode($msg));
exit;
