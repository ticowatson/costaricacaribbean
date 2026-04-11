<?php
require_once __DIR__ . '/../connect.php';

$type   = $_POST['type'] ?? '';
$id     = (int)($_POST['id'] ?? 0);
$action = $_POST['action'] ?? 'contact';

if ($type === '' || ($id <= 0 && $type !== 'platform')) {
  http_response_code(204);
  exit;
}

$page = substr($_POST['page'] ?? '', 0, 255);
$ip   = substr($_SERVER['REMOTE_ADDR'] ?? '', 0, 45);
$ua   = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255);

$stmt = $conn->prepare("
  INSERT INTO whatsapp_clicks (entity_type, entity_id, action, page_url, ip, user_agent)
  VALUES (?, ?, ?, ?, ?, ?)
");
$stmt->bind_param("sissss", $type, $id, $action, $page, $ip, $ua);
$stmt->execute();
$stmt->close();

http_response_code(204);
