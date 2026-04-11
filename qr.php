<?php
session_start();
require 'connect.php';

$type = $_GET['type'] ?? '';
$id   = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$src = trim($_GET['src'] ?? '');
$loc = trim($_GET['loc'] ?? '');

$allowed = ['service','restaurant','activity'];
if (!in_array($type, $allowed, true) || $id <= 0) {
  header("Location: /");
  exit;
}

$dest = [
  'service'    => "/service_detail.php?id=",
  'restaurant' => "/restaurant_detail.php?id=",
  'activity'   => "/activity_detail.php?id="
];

$ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
$ip = $_SERVER['REMOTE_ADDR'] ?? '';
$device = preg_match('/mobile|android|iphone|ipad/i', $ua) ? 'mobile' : 'desktop';
$landing = $_SERVER['REQUEST_URI'] ?? '';

if ($src !== '') $_SESSION['traffic_src'] = $src;
if ($loc !== '') $_SESSION['traffic_loc'] = $loc;

$ins = $conn->prepare("
  INSERT INTO qr_scans (entity_type, entity_id, scanned_at, user_agent, ip_address, device, src, loc, landing_path)
  VALUES (?, ?, NOW(), ?, ?, ?, ?, ?, ?)
");
$ins->bind_param("sissssss", $type, $id, $ua, $ip, $device, $src, $loc, $landing);

if (!$ins->execute()) {
  // error_log("qr_scans insert failed: " . $ins->error);
}

header("Location: " . $dest[$type] . $id, true, 302);
exit;
