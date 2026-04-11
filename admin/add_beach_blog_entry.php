<?php
include '../connect.php';

$title = $_POST['title'];
$paragraph1 = $_POST['paragraph1'];
$paragraph2 = $_POST['paragraph2'];
$order = $_POST['order_position'];
$beach_id = $_POST['beach_id'];

$image_url = '';
if (!empty($_FILES['image']['name'])) {
  $target_dir = "../images/blog_entries/";
  if (!is_dir($target_dir)) mkdir($target_dir, 0755, true);
  $filename = basename($_FILES['image']['name']);
  $target_file = $target_dir . time() . "_" . $filename;

  if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
    $image_url = str_replace("../", "", $target_file);
  }
}

$stmt = $conn->prepare("INSERT INTO beach_blog_entries (beach_id, title, image_url, paragraph1, paragraph2, order_position) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("issssi", $beach_id, $title, $image_url, $paragraph1, $paragraph2, $order);
$stmt->execute();

header("Location: admin_beach_blog_entries.php");
exit;
