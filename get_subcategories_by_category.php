<?php
include 'connect.php';

$category_id = intval($_POST['category_id'] ?? 0);
$beach_id = intval($_POST['beach_id'] ?? 0);
$subcategories = [];

if ($category_id > 0) {
  $query = "
    SELECT DISTINCT s.id, s.name 
    FROM things_to_do_subcategories s
    JOIN things_to_do_subcategory_category_link l ON s.id = l.subcategory_id
    JOIN things_to_do_subcategory_links sl ON sl.subcategory_id = s.id
    JOIN things_to_do t ON t.id = sl.thing_id
    WHERE l.category_id = ?
  ";

  if ($beach_id > 0) {
    $query .= " AND t.beach_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $category_id, $beach_id);
  } else {
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $category_id);
  }

  $stmt->execute();
  $result = $stmt->get_result();

  while ($row = $result->fetch_assoc()) {
    $subcategories[] = $row;
  }
  $stmt->close();
}

header('Content-Type: application/json');
echo json_encode($subcategories);
