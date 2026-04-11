<?php
include 'connect.php';

$category_id = $_GET['category_id'] ?? '';

if (empty($category_id)) {
  echo json_encode([]);
  exit;
}

$sql = "
  SELECT s.id, s.name 
  FROM things_to_do_subcategories s
  JOIN things_to_do_subcategory_category_link l ON s.id = l.subcategory_id
  WHERE l.category_id = ?
  ORDER BY s.name ASC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $category_id);
$stmt->execute();
$result = $stmt->get_result();

$subcategories = [];
while ($row = $result->fetch_assoc()) {
  $subcategories[] = $row;
}

header('Content-Type: application/json');
echo json_encode($subcategories);
