<?php
session_start();
require 'connect.php';

$src = trim($_GET['src'] ?? 'business_banner');
$loc = trim($_GET['loc'] ?? '');

$ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
$ip = $_SERVER['REMOTE_ADDR'] ?? '';
$device = preg_match('/mobile|android|iphone|ipad/i', $ua) ? 'mobile' : 'desktop';
$landing = $_SERVER['REQUEST_URI'] ?? '/scan_business.php';

// Canonical slug
$slug = '';
if ($loc !== '') {
    $slug = strtolower($loc);
    $slug = preg_replace('/[^a-z0-9\-]/', '', $slug);

    $alias = [
        'puertoviejo' => 'puerto-viejo',
        'puntauva'    => 'punta-uva',
    ];

    if (isset($alias[$slug])) {
        $slug = $alias[$slug];
    }
}

// Save session attribution
$_SESSION['traffic_src'] = $src;
$_SESSION['traffic_loc'] = $slug;

// Log scan
$ins = $conn->prepare("
  INSERT INTO platform_scans (src, loc, landing_path, user_agent, ip_address, device)
  VALUES (?, ?, ?, ?, ?, ?)
");

$locToLog = ($slug !== '') ? $slug : $loc;
$ins->bind_param("ssssss", $src, $locToLog, $landing, $ua, $ip, $device);
$ins->execute();
$_SESSION['platform_scan_id'] = $conn->insert_id;

// WhatsApp message
$message = "Hola, vi el banner de CostaRicaCaribbean.com y me interesa anunciar mi negocio en la plataforma. ¿Me pueden dar información?";

// YOUR NUMBER HERE
$wa = "https://wa.me/50688902444?text=" . urlencode($message);

// Redirect
header("Location: " . $wa);
exit;
?>