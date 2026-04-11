<?php
session_start();
if (!isset($_SESSION['admin_user_id'])) { header("Location: index.php"); exit; }
include '../connect.php';

$restaurant_id = (int)($_POST['restaurant_id'] ?? 0);
$id = (int)($_POST['id'] ?? 0);

$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$display_order = (int)($_POST['display_order'] ?? 1);
$is_active = (int)($_POST['is_active'] ?? 1);

if ($restaurant_id <= 0 || $title === '') die("Invalid input.");

if ($id > 0) {
  $stmt = $conn->prepare("UPDATE restaurant_menu_sections
    SET title=?, description=?, display_order=?, is_active=?
    WHERE id=? AND restaurant_id=?");
  $stmt->bind_param("ssiiii", $title, $description, $display_order, $is_active, $id, $restaurant_id);
  $stmt->execute();
} else {
  $stmt = $conn->prepare("INSERT INTO restaurant_menu_sections
    (restaurant_id, title, description, display_order, is_active)
    VALUES (?,?,?,?,?)");
  $stmt->bind_param("issii", $restaurant_id, $title, $description, $display_order, $is_active);
  $stmt->execute();
}

header("Location: admin_restaurant_menu.php?restaurant_id=".$restaurant_id);
exit;
