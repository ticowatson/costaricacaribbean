<?php
include '../connect.php';
$category_id = intval($_GET['category_id']);
$results = [];

$sql = "SELECT id, name FROM things_to_do_subcategories WHERE category_id = $category_id ORDER BY name ASC";
$query = $conn->query($sql);

while ($row = $query->fetch_assoc()) {
  $results[] = $row;
}

echo json_encode($results);
?>
