<?php
session_start();
require 'connect.php';

$action = trim($_GET['a'] ?? '');
$to     = trim($_GET['to'] ?? '');

// ✅ Add home + join
$allowedActions = ['home','beaches','activities','restaurants','hotels','join'];

if (!in_array($action, $allowedActions, true) || $to === '') {
  header("Location: /scan.php");
  exit;
}

// Basic safety: only allow internal redirects (must start with /)
if (strpos($to, '/') !== 0) {
  header("Location: /scan.php");
  exit;
}

$platformScanId = isset($_SESSION['platform_scan_id']) ? (int)$_SESSION['platform_scan_id'] : 0;
$src = $_SESSION['traffic_src'] ?? 'direct';
$loc = $_SESSION['traffic_loc'] ?? null;

$ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
$ip = $_SERVER['REMOTE_ADDR'] ?? '';
$device = preg_match('/mobile|android|iphone|ipad/i', $ua) ? 'mobile' : 'desktop';

if ($platformScanId <= 0) {
  header("Location: $to", true, 302);
  exit;
}




$ins = $conn->prepare("
  INSERT INTO platform_clicks
    (platform_scan_id, src, loc, action, target_url, user_agent, ip_address, device)
  VALUES
    (?, ?, ?, ?, ?, ?, ?, ?)
");
$ins->bind_param("isssssss", $platformScanId, $src, $loc, $action, $to, $ua, $ip, $device);

// Execute (optional: log error)
$ins->execute();
$ins->close();
header("Location: $to", true, 302);
exit;

