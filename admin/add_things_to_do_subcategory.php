<?php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
  header("Location: index.php");
  exit;
}

include '../connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $category_id = intval($_POST['category_id']);
  $name = trim($_POST['name']);

  if ($category_id && $name !== '') {
    // Step 1: Insert into subcategories table
    $stmt = $conn->prepare("INSERT INTO things_to_do_subcategories (name) VALUES (?)");
    $stmt->bind_param("s", $name);
    $stmt->execute();
    $subcategory_id = $stmt->insert_id;
    $stmt->close();

    // Step 2: Link to category in the join table
    $link = $conn->prepare("INSERT INTO things_to_do_subcategory_category_link (subcategory_id, category_id) VALUES (?, ?)");
    $link->bind_param("ii", $subcategory_id, $category_id);
    $link->execute();
    $link->close();

    header("Location: admin_things_to_do_categories.php?success=1");
    exit;
  } else {
    header("Location: admin_things_to_do_categories.php?error=1");
    exit;
  }
}
?>
