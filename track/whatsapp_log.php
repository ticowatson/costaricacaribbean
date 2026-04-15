<?php
require_once __DIR__ . '/../connect.php';
session_start();

$ua  = strtolower($_SERVER['HTTP_USER_AGENT'] ?? '');
$ref = $_SERVER['HTTP_REFERER'] ?? '';
$ip  = $_SERVER['REMOTE_ADDR'] ?? '';

// Block obvious bots / scanners
if (preg_match('/bot|crawl|spider|slurp|bing|google|petal|zgrab|scanner|curl|wget|python|java|libwww|httpclient/i', $ua)) {
  http_response_code(204);
  exit;
}

// Only accept requests coming from your own site
if ($ref !== '' && stripos($ref, 'costaricacaribbean.com') === false) {
  http_response_code(204);
  exit;
}

// Basic session rate limit
if (!isset($_SESSION['last_whatsapp_log_hit'])) {
  $_SESSION['last_whatsapp_log_hit'] = time();
} else {
  if (time() - $_SESSION['last_whatsapp_log_hit'] < 3) {
    http_response_code(204);
    exit;
  }
  $_SESSION['last_whatsapp_log_hit'] = time();
}
$type   = $_POST['type'] ?? '';
$id     = (int)($_POST['id'] ?? 0);
$action = $_POST['action'] ?? 'contact';

if ($type === '' || ($id <= 0 && $type !== 'platform')) {
  http_response_code(204);
  exit;
}
$page = $_POST['page'] ?? '';

if (
    empty($page) ||
    stripos($page, 'costaricacaribbean.com') === false ||
    !preg_match('#/(activities|services|restaurants)/#', $page)
) {
    http_response_code(204);
    exit;
}

$page = substr($page, 0, 255);

$referer = $_SERVER['HTTP_REFERER'] ?? '';

if (
    empty($referer) ||
    stripos($referer, 'costaricacaribbean.com') === false
) {
    http_response_code(204);
    exit;
}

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
