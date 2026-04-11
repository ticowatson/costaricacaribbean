<?php
include '../connect.php';

$id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("SELECT * FROM beach_blog_entries WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();

header('Content-Type: application/json');

if (!$result) {
  echo json_encode(['error' => 'Entry not found']);
  exit;
}

echo json_encode($result);
