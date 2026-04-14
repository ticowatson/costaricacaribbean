<?php
include '../connect.php';

$id    = (int)($_POST['id'] ?? 0);
$name  = $_POST['name'] ?? '';
$slug  = $_POST['slug'] ?? '';
$short = $_POST['short_description'] ?? '';
$order = (int)($_POST['display_order'] ?? 0);
$active = (int)($_POST['is_active'] ?? 1);
$current_image = $_POST['current_image'] ?? '';

$imagePath = $current_image;

if (!empty($_FILES['main_image']['name'])) {
$uploadDir = __DIR__ . '/../uploads/activity_categories/';

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$original_name = basename($_FILES['main_image']['name']);
$safe_name = preg_replace('/[^A-Za-z0-9._-]/', '_', $original_name);
$fname = time() . '_' . $safe_name;

$target = $uploadDir . $fname;

if (move_uploaded_file($_FILES['main_image']['tmp_name'], $target)) {
    $imagePath = 'uploads/activity_categories/' . $fname;
} else {
    die('Upload failed');
}
}

$stmt = $conn->prepare("UPDATE activity_categories
                        SET name=?, slug=?, main_image=?, short_description=?, is_active=?, display_order=?
                        WHERE id=?");
$stmt->bind_param("ssssiii", $name, $slug, $imagePath, $short, $active, $order, $id);
$stmt->execute();
$stmt->close();

header("Location: admin_activity_categories.php");
exit;

