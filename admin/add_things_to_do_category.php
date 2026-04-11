<?php
// add_things_to_do_category.php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
  header("Location: index.php");
  exit;
}

include '../connect.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name']);
  if (!empty($name)) {
    $stmt = $conn->prepare("INSERT INTO things_to_do_categories (name) VALUES (?)");
    $stmt->bind_param("s", $name);
    $stmt->execute();
  }
  header("Location: admin_things_to_do_categories.php?success=1");
  exit;
}
