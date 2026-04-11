<?php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
  http_response_code(403);
  exit;
}
include '../connect.php';

$thing_id = $_GET['thing_id'] ?? 0;

$stmt = $conn->prepare("SELECT paragraph, image1, caption1, image2, caption2, image3, caption3, image4, caption4 FROM things_to_do_content WHERE thing_id = ?");
$stmt->bind_param("i", $thing_id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

header('Content-Type: application/json');
echo json_encode($data);

