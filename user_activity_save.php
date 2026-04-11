<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header("Location: log.php");
    exit;
}
include 'connect.php';

$user_id      = (int)$_SESSION['user_id'];
$title        = $conn->real_escape_string($_POST['title'] ?? '');
$category_id  = (int)($_POST['category_id'] ?? 0);
$description  = $conn->real_escape_string($_POST['description'] ?? '');
$price        = (float)($_POST['price'] ?? 0);
$currency     = $conn->real_escape_string($_POST['currency'] ?? 'CRC');
$duration     = $conn->real_escape_string($_POST['duration_label'] ?? '');
$uses_schedule= isset($_POST['uses_schedule']) ? (int)$_POST['uses_schedule'] : 0;

// 1) main image upload
$main_image_path = '';
if (!empty($_FILES['main_image']['name'])) {
    $uploadDir = 'uploads/user_activities/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    $fname = time() . '_' . basename($_FILES['main_image']['name']);
    $target = $uploadDir . $fname;
    if (move_uploaded_file($_FILES['main_image']['tmp_name'], $target)) {
        $main_image_path = $target; // store relative path
    }
}

// 2) insert activity
$stmt = $conn->prepare("INSERT INTO user_activities (user_id, category_id, title, description, price, currency, duration_label, main_image, is_active, uses_schedule) VALUES (?,?,?,?,?,?,?,?,1,?)");
$stmt->bind_param(
    "iissdsssi",
    $user_id,
    $category_id,
    $title,
    $description,
    $price,
    $currency,
    $duration,
    $main_image_path,
    $uses_schedule
);
$stmt->execute();
$activity_id = $stmt->insert_id;
$stmt->close();

// 3) extra/gallery images
if (!empty($_FILES['extra_images']['name'][0])) {
    $uploadDir = 'uploads/user_activity_gallery/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    foreach ($_FILES['extra_images']['name'] as $idx => $name) {
        if (empty($name)) continue;
        $tmpName = $_FILES['extra_images']['tmp_name'][$idx];
        $fname = time() . '_' . $idx . '_' . basename($name);
        $target = $uploadDir . $fname;
        if (move_uploaded_file($tmpName, $target)) {
            $imgPath = $target;
            $conn->query("INSERT INTO user_activity_images (user_activity_id, image_url) VALUES ($activity_id, '".$conn->real_escape_string($imgPath)."')");
        }
    }
}

// 4) schedules (if used)
if ($uses_schedule == 1 && !empty($_POST['schedule_time'])) {
    $times = $_POST['schedule_time'];
    $mins  = $_POST['schedule_min'] ?? [];
    $maxs  = $_POST['schedule_max'] ?? [];

    foreach ($times as $i => $t) {
        if (empty($t)) continue;
        $time      = $conn->real_escape_string($t);
        $minPeople = isset($mins[$i]) ? (int)$mins[$i] : 1;
        $maxPeople = isset($maxs[$i]) && $maxs[$i] !== '' ? (int)$maxs[$i] : null;

        if ($maxPeople !== null) {
            $conn->query("INSERT INTO user_activity_schedules (user_activity_id, start_time, min_people, max_people, is_active)
                          VALUES ($activity_id, '$time', $minPeople, $maxPeople, 1)");
        } else {
            $conn->query("INSERT INTO user_activity_schedules (user_activity_id, start_time, min_people, is_active)
                          VALUES ($activity_id, '$time', $minPeople, 1)");
        }
    }
}

header("Location: partner_dashboard.php");
exit;
?>
