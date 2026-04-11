<?php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
  header("Location: index.php");
  exit;
}

include '../connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = intval($_POST['id']);
  $name = trim($_POST['name']);
  $category_id = intval($_POST['category_id']);

  if ($id && $name !== '' && $category_id) {
    $stmt = $conn->prepare("UPDATE things_to_do_subcategories SET name = ?, category_id = ? WHERE id = ?");
    $stmt->bind_param("sii", $name, $category_id, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: admin_things_to_do_categories.php?success=1");
    exit;
  } else {
    header("Location: admin_things_to_do_categories.php?error=1");
    exit;
  }
}
?>
