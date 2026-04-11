<?php
// admin/set_restaurant_hero.php
include '../connect.php';

$id = (int)($_GET['id'] ?? 0);
$restaurant_id = (int)($_GET['restaurant_id'] ?? 0);

if ($id <= 0 || $restaurant_id <= 0) {
    die("Invalid parameters.");
}

// get image
$res = $conn->query("SELECT image_path FROM restaurant_images WHERE id = $id AND restaurant_id = $restaurant_id");
if ($res && $row = $res->fetch_assoc()) {
    $fname = $conn->real_escape_string($row['image_path']);

    // set all images to gallery
    $conn->query("UPDATE restaurant_images SET image_type = 'gallery' WHERE restaurant_id = $restaurant_id");

    // set this one as hero
    $conn->query("UPDATE restaurant_images SET image_type = 'hero' WHERE id = $id");

    // update restaurants.main_photo
    $conn->query("UPDATE restaurants SET main_photo = '$fname' WHERE id = $restaurant_id");
}

header("Location: restaurant_images.php?restaurant_id=" . $restaurant_id);
exit;
