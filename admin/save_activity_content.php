<?php
// admin/save_activity_content.php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
    header("Location: index.php");
    exit;
}

require_once '../connect.php';

$activity_id = isset($_POST['activity_id']) ? (int)$_POST['activity_id'] : 0;
if ($activity_id <= 0) {
    die("Invalid activity.");
}

$paragraph1 = trim($_POST['paragraph1'] ?? '');
$paragraph2 = trim($_POST['paragraph2'] ?? '');

// optional: basic validation
// if ($paragraph1 === '' && $paragraph2 === '') {
//     header("Location: admin_activity_content.php?activity_id={$activity_id}&msg=" . urlencode("No content to save"));
//     exit;
// }

// Check if there is already a row for this activity
$sqlCheck = "SELECT id FROM activity_content WHERE activity_id = ? LIMIT 1";
$stmt = $conn->prepare($sqlCheck);
if (!$stmt) {
    die("SQL error (check): " . $conn->error);
}
$stmt->bind_param("i", $activity_id);
$stmt->execute();
$res = $stmt->get_result();
$existing = $res->fetch_assoc();
$stmt->close();

if ($existing) {
    // UPDATE existing content
    $sqlUpdate = "
        UPDATE activity_content
        SET paragraph1 = ?, paragraph2 = ?, updated_at = NOW()
        WHERE activity_id = ?
        LIMIT 1
    ";
    $stmt = $conn->prepare($sqlUpdate);
    if (!$stmt) {
        die("SQL error (update): " . $conn->error);
    }
    $stmt->bind_param("ssi", $paragraph1, $paragraph2, $activity_id);
    $stmt->execute();
    $stmt->close();
} else {
    // INSERT new content
    $sqlInsert = "
        INSERT INTO activity_content (activity_id, paragraph1, paragraph2, created_at, updated_at)
        VALUES (?, ?, ?, NOW(), NOW())
    ";
    $stmt = $conn->prepare($sqlInsert);
    if (!$stmt) {
        die("SQL error (insert): " . $conn->error);
    }
    $stmt->bind_param("iss", $activity_id, $paragraph1, $paragraph2);
    $stmt->execute();
    $stmt->close();
}

header("Location: admin_activity_content.php?activity_id={$activity_id}&msg=" . urlencode("Content saved"));
exit;
