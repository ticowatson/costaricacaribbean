<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header("Location: log.php");
    exit;
}
include 'connect.php';

$uid = (int)$_SESSION['user_id'];
$activity_id = (int)($_POST['id'] ?? 0);

$title       = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$price       = (float)($_POST['price'] ?? 0);
$currency    = trim($_POST['currency'] ?? 'CRC');
$duration    = trim($_POST['duration_label'] ?? '');
$is_active   = isset($_POST['is_active']) ? (int)$_POST['is_active'] : 1;
$current_img = trim($_POST['current_image'] ?? '');
$category_id = isset($_POST['category_id']) ? (int)$_POST['category_id'] : null;

// 1) make sure this activity belongs to this user
$stmt = $conn->prepare("SELECT id FROM user_activities WHERE id = ? AND user_id = ? LIMIT 1");
$stmt->bind_param("ii", $activity_id, $uid);
$stmt->execute();
$res = $stmt->get_result();
if (!$res->num_rows) {
    die("Not allowed.");
}
$stmt->close();

// 2) handle main image replacement
$mainImagePath = $current_img;
if (!empty($_FILES['main_image']['name'])) {
    $dir = 'uploads/partner_activities/';
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
    $origName = basename($_FILES['main_image']['name']);
    $ext = pathinfo($origName, PATHINFO_EXTENSION);
    $newName = 'act_' . time() . '_' . mt_rand(1000,9999) . '.' . $ext;
    $target = $dir . $newName;
    if (move_uploaded_file($_FILES['main_image']['tmp_name'], $target)) {
        $mainImagePath = $target;
    }
}

// 3) update the activity
$upd = $conn->prepare("UPDATE user_activities
                       SET category_id=?, title=?, description=?, price=?, currency=?, duration_label=?, main_image=?, is_active=?
                       WHERE id=? AND user_id=?");
$upd->bind_param(
    "issdsssiii",
    $category_id,
    $title,
    $description,
    $price,
    $currency,
    $duration,
    $mainImagePath,
    $is_active,
    $activity_id,
    $uid
);
$upd->execute();
$upd->close();

// 4) handle new gallery images
if (!empty($_FILES['extra_images']['name'][0])) {
    $gdir = 'uploads/partner_activity_images/';
    if (!is_dir($gdir)) {
        mkdir($gdir, 0777, true);
    }

    foreach ($_FILES['extra_images']['name'] as $idx => $imgName) {
        if (empty($imgName)) continue;

        $tmpName = $_FILES['extra_images']['tmp_name'][$idx];
        $ext = pathinfo($imgName, PATHINFO_EXTENSION);
        $newName = 'g_' . time() . '_' . mt_rand(1000,9999) . '.' . $ext;
        $gTarget = $gdir . $newName;

        if (move_uploaded_file($tmpName, $gTarget)) {
            $ins = $conn->prepare("INSERT INTO user_activity_images (activity_id, image_url) VALUES (?, ?)");
            $ins->bind_param("is", $activity_id, $gTarget);
            $ins->execute();
            $ins->close();
        }
    }
}

header("Location: user_activity_edit.php?id=" . $activity_id);
exit;
