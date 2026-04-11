<?php
// admin/save_activity_schedule.php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
    header("Location: index.php");
    exit;
}

require_once '../connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: admin_activity_schedules.php");
    exit;
}

$id          = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$activity_id = isset($_POST['activity_id']) ? (int)$_POST['activity_id'] : 0;
$day_of_week = trim($_POST['day_of_week'] ?? '');
$start_time  = trim($_POST['start_time'] ?? '');
$min_people  = isset($_POST['min_people']) ? (int)$_POST['min_people'] : 1;
$max_people  = isset($_POST['max_people']) ? (int)$_POST['max_people'] : 10;
$is_active   = isset($_POST['is_active']) ? 1 : 0;

if ($activity_id <= 0 || $day_of_week === '' || $start_time === '') {
    $msg = urlencode("Activity, day and time are required.");
    header("Location: admin_activity_schedules.php?activity_id={$activity_id}&msg={$msg}");
    exit;
}

if ($min_people <= 0) $min_people = 1;
if ($max_people < $min_people) $max_people = $min_people;

// INSERT or UPDATE
if ($id > 0) {
    $sql = "
        UPDATE activity_schedules
        SET day_of_week = ?, start_time = ?, min_people = ?, max_people = ?, is_active = ?, updated_at = NOW()
        WHERE id = ? AND activity_id = ?
    ";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Prepare failed: " . htmlspecialchars($conn->error));
    }
    $stmt->bind_param(
        "ssiiiii",
        $day_of_week,
        $start_time,
        $min_people,
        $max_people,
        $is_active,
        $id,
        $activity_id
    );
    $stmt->execute();
    $stmt->close();
    $msg = "Schedule updated.";
} else {
    $sql = "
        INSERT INTO activity_schedules
            (activity_id, day_of_week, start_time, min_people, max_people, is_active, created_at, updated_at)
        VALUES
            (?, ?, ?, ?, ?, ?, NOW(), NOW())
    ";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Prepare failed: " . htmlspecialchars($conn->error));
    }
    $stmt->bind_param(
        "issiii",
        $activity_id,
        $day_of_week,
        $start_time,
        $min_people,
        $max_people,
        $is_active
    );
    $stmt->execute();
    $stmt->close();
    $msg = "Schedule slot created.";
}

header("Location: admin_activity_schedules.php?activity_id={$activity_id}&msg=" . urlencode($msg));
exit;
