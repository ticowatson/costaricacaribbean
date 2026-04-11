<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header("Location: log.php");
    exit;
}
include 'connect.php';

$uid = (int)$_SESSION['user_id'];
$img_id = (int)($_GET['id'] ?? 0);
$activity_id = (int)($_GET['activity_id'] ?? 0);

// we must ensure the image belongs to an activity of this user
// 1) get activity_id from image
$imgRes = $conn->query("SELECT activity_id, image_url FROM user_activity_images WHERE id = $img_id");
$img = $imgRes ? $imgRes->fetch_assoc() : null;

if ($img) {
    // 2) check that this activity belongs to this user
    $actRes = $conn->query("SELECT id FROM user_activities WHERE id = {$img['activity_id']} AND user_id = $uid");
    if ($actRes && $actRes->num_rows) {
        // delete file
        if (!empty($img['image_url']) && file_exists($img['image_url'])) {
            @unlink($img['image_url']);
        }
        // delete row
        $conn->query("DELETE FROM user_activity_images WHERE id = $img_id");
    }
}

header("Location: user_activity_edit.php?id=" . $activity_id);
exit;
