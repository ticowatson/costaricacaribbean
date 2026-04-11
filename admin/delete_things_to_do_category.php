<?php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
  header("Location: index.php");
  exit;
}

include '../connect.php';

// Accept POST only
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = intval($_POST['id'] ?? 0);
  if ($id > 0) {
    $conn->query("DELETE FROM things_to_do_categories WHERE id = $id");
  }
}

header("Location: admin_things_to_do_categories.php?success=1");
exit;
?>
