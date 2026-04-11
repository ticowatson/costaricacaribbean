<?php
session_start();
if (!isset($_SESSION['admin_user_id'])) { header("Location: index.php"); exit; }
include '../connect.php';

$restaurant_id = (int)($_POST['restaurant_id'] ?? 0);
$id = (int)($_POST['id'] ?? 0);
$section_id = (int)($_POST['section_id'] ?? 0);

$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$price_raw = trim($_POST['price_decimal'] ?? '');
$currency = trim($_POST['currency'] ?? 'CRC');
$display_order = (int)($_POST['display_order'] ?? 1);
$is_active = (int)($_POST['is_active'] ?? 1);

$price_decimal = null;
if ($price_raw !== '') {
  $price_decimal = (float)$price_raw;
}

if ($restaurant_id <= 0 || $section_id <= 0 || $title === '') die("Invalid input.");

$newImageName = null;
if (!empty($_FILES['image']['name']) && is_uploaded_file($_FILES['image']['tmp_name'])) {
  $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
  $allowed = ['jpg','jpeg','png','webp'];
  if (!in_array($ext, $allowed)) die("Invalid image type.");

  $newImageName = 'menuitem_'.$restaurant_id.'_'.time().'_'.mt_rand(1000,9999).'.'.$ext;
  $dest = '../uploads/restaurants/'.$newImageName;
  if (!move_uploaded_file($_FILES['image']['tmp_name'], $dest)) {
    die("Upload failed.");
  }
}

if ($id > 0) {
  // If replacing image, delete old file
  if ($newImageName) {
    $oldQ = $conn->prepare("SELECT image_path FROM restaurant_menu_items WHERE id=? AND restaurant_id=? LIMIT 1");
    $oldQ->bind_param("ii", $id, $restaurant_id);
    $oldQ->execute();
    $old = $oldQ->get_result()->fetch_assoc();
    if ($old && !empty($old['image_path'])) {
      $oldPath = '../uploads/restaurants/'.$old['image_path'];
      if (is_file($oldPath)) @unlink($oldPath);
    }
  }

  $sql = "UPDATE restaurant_menu_items
          SET section_id=?, title=?, description=?, price_decimal=?, currency=?, display_order=?, is_active=?"
        . ($newImageName ? ", image_path=?" : "")
        . " WHERE id=? AND restaurant_id=?";
  if ($newImageName) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issdsiisii",
      $section_id, $title, $description, $price_decimal, $currency, $display_order, $is_active,
      $newImageName, $id, $restaurant_id
    );
  } else {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issdsiisi",
      $section_id, $title, $description, $price_decimal, $currency, $display_order, $is_active,
      $id, $restaurant_id
    );
  }
  $stmt->execute();

} else {
  $stmt = $conn->prepare("INSERT INTO restaurant_menu_items
    (restaurant_id, section_id, title, description, price_decimal, currency, image_path, display_order, is_active)
    VALUES (?,?,?,?,?,?,?,?,?)");
  $stmt->bind_param("iissdssii",
    $restaurant_id, $section_id, $title, $description, $price_decimal, $currency,
    $newImageName, $display_order, $is_active
  );
  $stmt->execute();
}

header("Location: admin_restaurant_menu.php?restaurant_id=".$restaurant_id);
exit;
