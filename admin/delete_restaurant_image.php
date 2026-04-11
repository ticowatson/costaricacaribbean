<?php
// admin/delete_restaurant_image.php
include '../connect.php';

$id = (int)$_GET['id'];
$restaurant_id = (int)$_GET['restaurant_id'];

$res = $conn->query("SELECT image_path FROM restaurant_images WHERE id = $id");
if ($res && $row = $res->fetch_assoc()) {
    $file = '../uploads/restaurants/' . $row['image_path'];
    if (is_file($file)) {
        @unlink($file);
    }
    $conn->query("DELETE FROM restaurant_images WHERE id = $id");
}

header("Location: restaurant_images.php?restaurant_id=$restaurant_id");
exit;
