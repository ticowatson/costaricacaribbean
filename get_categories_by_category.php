<?php
include 'connect.php';

$category_id = intval($_POST['category_id'] ?? 0);

$subcategories = [];
if ($category_id > 0) {
  $stmt = $conn->prepare("
    SELECT s.id, s.name 
    FROM things_to_do_subcategories s
    JOIN things_to_do_subcategory_category_link l ON s.id = l.subcategory_id
    WHERE l.category_id = ?
    ORDER BY s.name ASC
  ");
  $stmt->bind_param("i", $category_id);
  $stmt->execute();
  $result = $stmt->get_result();
  while ($row = $result->fetch_assoc()) {
    $subcategories[] = $row;
  }
  $stmt->close();
}

header('Content-Type: application/json');
echo json_encode($subcategories);

