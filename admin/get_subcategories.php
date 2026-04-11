<?php
include '../connect.php';
$parent_id = intval($_GET['parent_id']);
$result = $conn->query("SELECT id, name FROM service_categories WHERE parent_id = $parent_id ORDER BY name ASC");

$subs = [];
while ($row = $result->fetch_assoc()) {
  $subs[] = $row;
}

header('Content-Type: application/json');
echo json_encode($subs);
