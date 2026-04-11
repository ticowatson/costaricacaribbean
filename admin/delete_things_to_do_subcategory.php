<?php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
  header("Location: index.php");
  exit;
}

include '../connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = intval($_POST['id']);

  if ($id) {
    // Remove related links first
    $conn->query("DELETE FROM things_to_do_subcategory_links WHERE subcategory_id = $id");

    // Then delete the subcategory itself
    $stmt = $conn->prepare("DELETE FROM things_to_do_subcategories WHERE id = ?");
    $stmt->bind_param("i", $id);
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
