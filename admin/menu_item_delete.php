<?php
session_start();
if (!isset($_SESSION['admin_user_id'])) { header("Location: index.php"); exit; }
include '../connect.php';

$id = (int)($_GET['id'] ?? 0);
$restaurant_id = (int)($_GET['restaurant_id'] ?? 0);
if ($id <= 0 || $restaurant_id <= 0) die("Invalid.");

$oldQ = $conn->prepare("SELECT image_path FROM restaurant_menu_items WHERE id=? AND restaurant_id=? LIMIT 1");
$oldQ->bind_param("ii", $id, $restaurant_id);
$oldQ->execute();
$old = $oldQ->get_result()->fetch_assoc();

$stmt = $conn->prepare("DELETE FROM restaurant_menu_items WHERE id=? AND restaurant_id=?");
$stmt->bind_param("ii", $id, $restaurant_id);
$stmt->execute();

if ($old && !empty($old['image_path'])) {
  $oldPath = '../uploads/restaurants/'.$old['image_path'];
  if (is_file($oldPath)) @unlink($oldPath);
}

header("Location: admin_restaurant_menu.php?restaurant_id=".$restaurant_id);
exit;

