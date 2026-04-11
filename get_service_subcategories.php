<?php
// get_service_subcategories.php
header('Content-Type: application/json');

require 'connect.php';

$parent_id = isset($_GET['parent_id']) ? (int)$_GET['parent_id'] : 0;
if ($parent_id <= 0) {
    echo json_encode([]);
    exit;
}

$sql = "SELECT id, name 
        FROM service_categories 
        WHERE parent_id = ? 
        ORDER BY name";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $parent_id);
$stmt->execute();
$res = $stmt->get_result();

$rows = [];
while ($row = $res->fetch_assoc()) {
    $rows[] = [
        'id'   => (int)$row['id'],
        'name' => $row['name']
    ];
}

echo json_encode($rows);
