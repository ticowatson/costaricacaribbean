<?php
include '../connect.php';

$service_id = $_GET['id'] ?? 0;

// Fetch service details
$stmt = $conn->prepare("SELECT * FROM local_services WHERE id = ?");
$stmt->bind_param("i", $service_id);
$stmt->execute();
$service = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Fetch selected category IDs
$category_ids = [];
$res = $conn->query("SELECT category_id FROM service_category_links WHERE service_id = $service_id");
while ($row = $res->fetch_assoc()) {
  $category_ids[] = $row['category_id'];
}

$response = [
  "service" => $service,
  "categories" => $category_ids
];

header('Content-Type: application/json');
echo json_encode($response);
?>
