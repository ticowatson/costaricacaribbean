<?php
session_start();
if (!isset($_SESSION['admin_user_id'])) { http_response_code(403); exit; }
require_once '../connect.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { http_response_code(400); exit; }

$stmt = $conn->prepare("SELECT * FROM activities WHERE id=? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$a = $stmt->get_result()->fetch_assoc();
$stmt->close();

$beach_ids = [];
$res = $conn->query("SELECT beach_id FROM activity_beach_links WHERE activity_id=".(int)$id);
while ($r = $res->fetch_assoc()) $beach_ids[] = (int)$r['beach_id'];

header('Content-Type: application/json; charset=utf-8');
echo json_encode([
  'activity' => $a,
  'beach_ids' => $beach_ids
]);