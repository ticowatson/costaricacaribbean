<?php
// admin/delete_restaurant.php
include '../connect.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    die("Invalid ID");
}

// get main/menu photos if you want to delete files
$res = $conn->query("SELECT main_photo, menu_photo FROM restaurants WHERE id = $id");
if ($res && $row = $res->fetch_assoc()) {
    $basePath = '../uploads/restaurants/';

    if (!empty($row['main_photo'])) {
        $file = $basePath . $row['main_photo'];
        if (is_file($file)) @unlink($file);
    }
    if (!empty($row['menu_photo'])) {
        $file = $basePath . $row['menu_photo'];
        if (is_file($file)) @unlink($file);
    }
}

// delete extra images
$resImgs = $conn->query("SELECT image_path FROM restaurant_images WHERE restaurant_id = $id");
$basePath = '../uploads/restaurants/';
while($img = $resImgs->fetch_assoc()) {
    $file = $basePath . $img['image_path'];
    if (is_file($file)) @unlink($file);
}
$conn->query("DELETE FROM restaurant_images WHERE restaurant_id = $id");

// finally delete restaurant
$conn->query("DELETE FROM restaurants WHERE id = $id");

header("Location: admin_restaurants.php?deleted=1");
exit;
