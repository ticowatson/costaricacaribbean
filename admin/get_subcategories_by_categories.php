<?php
include '../connect.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$category_ids = $data['category_ids'] ?? [];

if (empty($category_ids)) {
  echo json_encode([]);
  exit;
}

$in = implode(',', array_map('intval', $category_ids));

$sql = "
  SELECT DISTINCT s.id, s.name
  FROM things_to_do_subcategories s
  JOIN things_to_do_subcategory_category_link scl ON s.id = scl.subcategory_id
  WHERE scl.category_id IN ($in)
  ORDER BY s.name ASC
";

$result = $conn->query($sql);
$subcategories = [];

while ($row = $result->fetch_assoc()) {
  $subcategories[] = ['id' => $row['id'], 'name' => $row['name']];
}

echo json_encode($subcategories);
