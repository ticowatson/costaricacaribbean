<?php
require_once __DIR__ . '/../connect.php';
session_start();
// ==============================
// BASIC BOT + SPAM PROTECTION
// ==============================

$ua = strtolower($_SERVER['HTTP_USER_AGENT'] ?? '');
$ref = $_SERVER['HTTP_REFERER'] ?? '';
$ip  = $_SERVER['REMOTE_ADDR'] ?? '';
// Only allow requests coming from this site
if ($ref !== '' && stripos($ref, 'costaricacaribbean.com') === false) {
    http_response_code(204);
    exit;
}
// 1. Block obvious bots / scanners
if (preg_match('/bot|crawl|spider|slurp|bing|google|petal|zgrab|scanner|vpn/i', $ua)) {
    http_response_code(204);
    exit;
}


// 3. Basic rate limit (per session)
if (!isset($_SESSION['last_whatsapp_hit'])) {
    $_SESSION['last_whatsapp_hit'] = time();
} else {
    if (time() - $_SESSION['last_whatsapp_hit'] < 3) {
        http_response_code(204);
        exit;
    }
    $_SESSION['last_whatsapp_hit'] = time();
}
/**
 * Toggle debug:
 * - set to true to print phone/redirect and stop
 * - set back to false for production
 */
$DEBUG = false;

function normalize_cr_whatsapp($raw) {
  $digits = preg_replace('/\D+/', '', (string)$raw);

  // Handle 00 prefix (00506...)
  if (strpos($digits, '00') === 0) {
    $digits = substr($digits, 2);
  }

  // CR with country code
  if (strlen($digits) === 11 && strpos($digits, '506') === 0) {
    return $digits;
  }

  // CR local (8 digits)
  if (strlen($digits) === 8) {
    return '506' . $digits;
  }

  // If starts with 506 but has extra junk, keep last 8 digits
  if (strpos($digits, '506') === 0 && strlen($digits) > 11) {
    return '506' . substr($digits, -8);
  }

  // Other countries basic accept
  if (strlen($digits) >= 10 && strlen($digits) <= 15) {
    return $digits;
  }

  return '';
}

$type   = trim($_GET['type'] ?? '');
$id     = (int)($_GET['id'] ?? 0);
$action = trim($_GET['action'] ?? 'contact');

if ($type === '' || $id <= 0) {
  http_response_code(400);
  exit("Bad request");
}

$phone = '';
$name  = '';
$msg   = '';

/**
 * Load entity info
 */
if ($type === 'service') {
  $res = $conn->query("
    SELECT name, whatsapp, contact_info
    FROM local_services
    WHERE id = {$id}
    LIMIT 1
  ");
  if (!$res || !$res->num_rows) {
    http_response_code(404);
    exit("Service not found");
  }
  $row = $res->fetch_assoc();
  $name  = $row['name'] ?? '';
  $phone = normalize_cr_whatsapp($row['whatsapp'] ?: ($row['contact_info'] ?? ''));

} elseif ($type === 'restaurant') {
  $res = $conn->query("
    SELECT name, whatsapp
    FROM restaurants
    WHERE id = {$id}
    LIMIT 1
  ");
  if (!$res || !$res->num_rows) {
    http_response_code(404);
    exit("Restaurant not found");
  }
  $row = $res->fetch_assoc();
  $name  = $row['name'] ?? '';
$phone = normalize_cr_whatsapp($row['whatsapp'] ?? '');
} elseif ($type === 'platform') {
  $name  = 'CostaRicaCaribbean.com';
  $phone = '50688902444';

} elseif ($type === 'activity') {
  $res = $conn->query("
    SELECT a.title, b.whatsapp
    FROM activities a
    LEFT JOIN businesses b ON b.id = a.business_id
    WHERE a.id = {$id}
    LIMIT 1
  ");
  if (!$res || !$res->num_rows) {
    http_response_code(404);
    exit("Activity not found");
  }
  $row = $res->fetch_assoc();
  $name  = $row['title'] ?? '';
 $phone = normalize_cr_whatsapp($row['whatsapp'] ?? '');

} else {
  http_response_code(400);
  exit("Invalid type");
}

// Final validation
if ($phone === '' || !preg_match('/^\d{10,15}$/', $phone)) {
  http_response_code(404);
  exit("WhatsApp phone invalid or missing for type={$type} id={$id}");
}

/**
 * Message templates by action
 */
switch ($action) {
  case 'delivery':
    $msg = "Hola! Quiero pedir *delivery* en {$name}. Lo vi en CostaRicaCaribbean.com";
    break;

  case 'pickup':
    $msg = "Hola! Quiero ordenar para *pickup* en {$name}. Lo vi en CostaRicaCaribbean.com";
    break;

  case 'reservation':
    $msg = "Hola! Quiero hacer una *reservación* en {$name}. Lo vi en CostaRicaCaribbean.com";
    break;

  case 'info':
    if ($type === 'activity') {
      $msg = "Hola! Quisiera más información sobre la actividad '{$name}' que vi en CostaRicaCaribbean.com";
    } else {
      $msg = "Hola! Quisiera información de {$name}. Lo vi en CostaRicaCaribbean.com";
    }
    break;

  case 'contact':
  default:
    if ($type === 'activity') {
      $msg = "Hola! Quiero información o reservar la actividad '{$name}' que vi en CostaRicaCaribbean.com";
    } else {
      $msg = "Hola! Me interesa {$name}. Lo vi en CostaRicaCaribbean.com";
    }
    break;
}

/**
 * Log click
 */
$page = substr($_SERVER['HTTP_REFERER'] ?? '', 0, 255);
$ip   = substr($_SERVER['REMOTE_ADDR'] ?? '', 0, 45);
$ua   = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255);

$stmt = $conn->prepare("
  INSERT INTO whatsapp_clicks (entity_type, entity_id, action, phone, page_url, ip, user_agent)
  VALUES (?, ?, ?, ?, ?, ?, ?)
");
$stmt->bind_param("sisssss", $type, $id, $action, $phone, $page, $ip, $ua);
$stmt->execute();
$stmt->close();

/**
 * Redirect to WhatsApp (more reliable than wa.me)
 */
$redirect = "https://api.whatsapp.com/send?phone={$phone}&text=" . urlencode($msg);

if ($DEBUG) {
  header('Content-Type: text/plain; charset=utf-8');
  echo "type={$type}\n";
  echo "id={$id}\n";
  echo "name={$name}\n";
  echo "phone=[{$phone}] len=" . strlen($phone) . "\n";
  echo "redirect={$redirect}\n";
  exit;
}

header("Location: {$redirect}", true, 302);
exit;
