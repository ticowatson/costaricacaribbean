<?php
// /admin/admin_analytics.php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
  header("Location: index.php");
  exit;
}
require_once '../connect.php';

/** ------------------------
 *  Basic inputs
 *  ------------------------ */
$type = $_GET['type'] ?? 'all';
$id   = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$date_from = $_GET['from'] ?? '';
$date_to   = $_GET['to']   ?? '';

$preset = $_GET['preset'] ?? ''; // today|7d|30d
$export = $_GET['export'] ?? ''; // csv
$export_scope = $_GET['scope'] ?? 'owner'; // owner|platform_sources|platform_recent|platform_clicks|qr_top|qr_recent|wa_top|wa_recent

$allowed = ['all','service','restaurant','activity','platform'];
if (!in_array($type, $allowed, true)) $type = 'all';

/** ------------------------
 *  Apply presets
 *  ------------------------ */
if ($preset === 'today') {
  $date_from = date('Y-m-d');
  $date_to   = date('Y-m-d');
} elseif ($preset === '7d') {
  $date_from = date('Y-m-d', strtotime('-6 days'));
  $date_to   = date('Y-m-d');
} elseif ($preset === '30d') {
  $date_from = date('Y-m-d', strtotime('-29 days'));
  $date_to   = date('Y-m-d');
}

/** ------------------------
 *  Helpers
 *  ------------------------ */
function buildWhere($type, $id, $date_from, $date_to, $dateField) {
  $where = [];
  $params = [];
  $types  = "";

  if ($type !== 'all' && $type !== 'platform') { $where[]="entity_type=?"; $params[]=$type; $types.="s"; }
  if ($id > 0)                                  { $where[]="entity_id=?";   $params[]=$id;   $types.="i"; }
  if ($date_from!=='')                          { $where[]="$dateField>=?"; $params[]=$date_from." 00:00:00"; $types.="s"; }
  if ($date_to!=='')                            { $where[]="$dateField<=?"; $params[]=$date_to." 23:59:59";   $types.="s"; }

  $whereSql = $where ? ("WHERE ".implode(" AND ", $where)) : "";
  return [$whereSql, $types, $params];
}

function buildPlatformWhere($date_from, $date_to, $field = "scanned_at") {
  $where = [];
  $params = [];
  $types  = "";

  if ($date_from!=='') { $where[]="$field>=?"; $params[]=$date_from." 00:00:00"; $types.="s"; }
  if ($date_to!=='')   { $where[]="$field<=?"; $params[]=$date_to." 23:59:59";   $types.="s"; }

  $whereSql = $where ? ("WHERE ".implode(" AND ", $where)) : "";
  return [$whereSql, $types, $params];
}

function entityUrl($t, $id) {
  if ($t === 'restaurant') return "../restaurant_detail.php?id=".$id;
  if ($t === 'service')    return "../service_detail.php?id=".$id;
  if ($t === 'activity')   return "../activity_detail.php?id=".$id;
  return "#";
}

/** ------------------------
 *  Entity dropdown options
 *  ------------------------ */
$entityOptions = []; // [id => name]
if ($type === 'restaurant') {
  $q = $conn->query("SELECT id, name FROM restaurants ORDER BY name ASC");
  while ($q && ($r = $q->fetch_assoc())) $entityOptions[(int)$r['id']] = $r['name'];
} elseif ($type === 'service') {
  $q = $conn->query("SELECT id, name FROM local_services ORDER BY name ASC");
  while ($q && ($r = $q->fetch_assoc())) $entityOptions[(int)$r['id']] = $r['name'];
} elseif ($type === 'activity') {
  $q = $conn->query("SELECT id, title FROM activities ORDER BY title ASC");
  while ($q && ($r = $q->fetch_assoc())) $entityOptions[(int)$r['id']] = $r['title'];
}

/** ------------------------
 *  Table existence checks (no fatal errors)
 *  ------------------------ */
$hasPlatformClicks = false;
$chk = $conn->query("SHOW TABLES LIKE 'platform_clicks'");
if ($chk && $chk->num_rows > 0) $hasPlatformClicks = true;

/** ------------------------
 *  GLOBAL KPI counters
 *  ------------------------ */
/*  SEARCHES   */
$searchToday  = (int)$conn->query("SELECT COUNT(*) c FROM search_logs WHERE DATE(created_at)=CURDATE()")->fetch_assoc()['c'];
$searchMonth  = (int)$conn->query("SELECT COUNT(*) c FROM search_logs WHERE created_at>=DATE_FORMAT(NOW(),'%Y-%m-01')")->fetch_assoc()['c'];
$searchLast30 = (int)$conn->query("SELECT COUNT(*) c FROM search_logs WHERE created_at>= (NOW() - INTERVAL 30 DAY)")->fetch_assoc()['c'];


$qrToday  = (int)$conn->query("SELECT COUNT(*) c FROM qr_scans WHERE DATE(scanned_at)=CURDATE()")->fetch_assoc()['c'];
$qrMonth  = (int)$conn->query("SELECT COUNT(*) c FROM qr_scans WHERE scanned_at>=DATE_FORMAT(NOW(),'%Y-%m-01')")->fetch_assoc()['c'];
$qrLast30 = (int)$conn->query("SELECT COUNT(*) c FROM qr_scans WHERE scanned_at>= (NOW() - INTERVAL 30 DAY)")->fetch_assoc()['c'];

$waToday  = (int)$conn->query("SELECT COUNT(*) c FROM whatsapp_clicks WHERE DATE(created_at)=CURDATE()")->fetch_assoc()['c'];
$waMonth  = (int)$conn->query("SELECT COUNT(*) c FROM whatsapp_clicks WHERE created_at>=DATE_FORMAT(NOW(),'%Y-%m-01')")->fetch_assoc()['c'];
$waLast30 = (int)$conn->query("SELECT COUNT(*) c FROM whatsapp_clicks WHERE created_at>= (NOW() - INTERVAL 30 DAY)")->fetch_assoc()['c'];

$psToday  = (int)$conn->query("SELECT COUNT(*) c FROM platform_scans WHERE DATE(scanned_at)=CURDATE()")->fetch_assoc()['c'];
$psMonth  = (int)$conn->query("SELECT COUNT(*) c FROM platform_scans WHERE scanned_at>=DATE_FORMAT(NOW(),'%Y-%m-01')")->fetch_assoc()['c'];
$psLast30 = (int)$conn->query("SELECT COUNT(*) c FROM platform_scans WHERE scanned_at>= (NOW() - INTERVAL 30 DAY)")->fetch_assoc()['c'];

$pcToday = $pcMonth = $pcLast30 = 0;
if ($hasPlatformClicks) {
  $pcToday  = (int)$conn->query("SELECT COUNT(*) c FROM platform_clicks WHERE DATE(clicked_at)=CURDATE()")->fetch_assoc()['c'];
  $pcMonth  = (int)$conn->query("SELECT COUNT(*) c FROM platform_clicks WHERE clicked_at>=DATE_FORMAT(NOW(),'%Y-%m-01')")->fetch_assoc()['c'];
  $pcLast30 = (int)$conn->query("SELECT COUNT(*) c FROM platform_clicks WHERE clicked_at>= (NOW() - INTERVAL 30 DAY)")->fetch_assoc()['c'];
}

/** ------------------------
 *  Owner report comparisons + hot now
 *  ------------------------ */
$psLast7   = (int)$conn->query("SELECT COUNT(*) c FROM platform_scans WHERE scanned_at>= (NOW() - INTERVAL 7 DAY)")->fetch_assoc()['c'];
$waLast7   = (int)$conn->query("SELECT COUNT(*) c FROM whatsapp_clicks WHERE created_at>= (NOW() - INTERVAL 7 DAY)")->fetch_assoc()['c'];
$qrLast7   = (int)$conn->query("SELECT COUNT(*) c FROM qr_scans WHERE scanned_at>= (NOW() - INTERVAL 7 DAY)")->fetch_assoc()['c'];

$psLast60m = (int)$conn->query("SELECT COUNT(*) c FROM platform_scans WHERE scanned_at>= (NOW() - INTERVAL 60 MINUTE)")->fetch_assoc()['c'];
$waLast60m = (int)$conn->query("SELECT COUNT(*) c FROM whatsapp_clicks WHERE created_at>= (NOW() - INTERVAL 60 MINUTE)")->fetch_assoc()['c'];

$pcLast7 = $pcLast60m = 0;
if ($hasPlatformClicks) {
  $pcLast7   = (int)$conn->query("SELECT COUNT(*) c FROM platform_clicks WHERE clicked_at>= (NOW() - INTERVAL 7 DAY)")->fetch_assoc()['c'];
  $pcLast60m = (int)$conn->query("SELECT COUNT(*) c FROM platform_clicks WHERE clicked_at>= (NOW() - INTERVAL 60 MINUTE)")->fetch_assoc()['c'];
}

/** ------------------------
 *  Filtered WHERE clauses (entity)
 *  ------------------------ */
[$qrWhere, $qrBindTypes, $qrParams] = buildWhere($type, $id, $date_from, $date_to, "scanned_at");
[$waWhere, $waBindTypes, $waParams] = buildWhere($type, $id, $date_from, $date_to, "created_at");
/** ------------------------
 *  Filtered WHERE (search logs)
 *  ------------------------ */
[$slWhere, $slBindTypes, $slParams] = buildPlatformWhere($date_from, $date_to, "created_at");

/** ------------------------
 *  Filtered totals (entity)
 *  ------------------------ */
$stmtQrTotal = $conn->prepare("SELECT COUNT(*) AS total FROM qr_scans $qrWhere");
if ($qrBindTypes) $stmtQrTotal->bind_param($qrBindTypes, ...$qrParams);
$stmtQrTotal->execute();
$qrFilteredTotal = (int)$stmtQrTotal->get_result()->fetch_assoc()['total'];
$stmtQrTotal->close();

$stmtWaTotal = $conn->prepare("SELECT COUNT(*) AS total FROM whatsapp_clicks $waWhere");
if ($waBindTypes) $stmtWaTotal->bind_param($waBindTypes, ...$waParams);
$stmtWaTotal->execute();
$waFilteredTotal = (int)$stmtWaTotal->get_result()->fetch_assoc()['total'];
$stmtWaTotal->close();

/** ------------------------
 *  QR: Top + Recent (with names)
 *  ------------------------ */
$sqlQrTop = "
  SELECT 
    qs.entity_type, qs.entity_id, COUNT(*) AS scans,
    CASE 
      WHEN qs.entity_type='restaurant' THEN (SELECT r.name FROM restaurants r WHERE r.id=qs.entity_id)
      WHEN qs.entity_type='service'    THEN (SELECT s.name FROM local_services s WHERE s.id=qs.entity_id)
      WHEN qs.entity_type='activity'   THEN (SELECT a.title FROM activities a WHERE a.id=qs.entity_id)
      ELSE NULL
    END AS entity_name
  FROM qr_scans qs
  $qrWhere
  GROUP BY qs.entity_type, qs.entity_id
  ORDER BY scans DESC
  LIMIT 30
";
$stmtQrTop = $conn->prepare($sqlQrTop);
if ($qrBindTypes) $stmtQrTop->bind_param($qrBindTypes, ...$qrParams);
$stmtQrTop->execute();
$qrTopRes = $stmtQrTop->get_result();

$sqlQrRecent = "
  SELECT entity_type, entity_id, device, scanned_at
  FROM qr_scans
  $qrWhere
  ORDER BY scanned_at DESC
  LIMIT 200
";
$stmtQrRecent = $conn->prepare($sqlQrRecent);
if ($qrBindTypes) $stmtQrRecent->bind_param($qrBindTypes, ...$qrParams);
$stmtQrRecent->execute();
$qrRecentRes = $stmtQrRecent->get_result();

/** ------------------------
 *  WhatsApp: Top + Recent (with names)
 *  ------------------------ */
$sqlWaTop = "
  SELECT 
    wc.entity_type, wc.entity_id, wc.action, COUNT(*) AS clicks,
    CASE 
      WHEN wc.entity_type='restaurant' THEN (SELECT r.name FROM restaurants r WHERE r.id=wc.entity_id)
      WHEN wc.entity_type='service'    THEN (SELECT s.name FROM local_services s WHERE s.id=wc.entity_id)
      WHEN wc.entity_type='activity'   THEN (SELECT a.title FROM activities a WHERE a.id=wc.entity_id)
      ELSE NULL
    END AS entity_name
  FROM whatsapp_clicks wc
  $waWhere
  GROUP BY wc.entity_type, wc.entity_id, wc.action
  ORDER BY clicks DESC
  LIMIT 50
";
$stmtWaTop = $conn->prepare($sqlWaTop);
if ($waBindTypes) $stmtWaTop->bind_param($waBindTypes, ...$waParams);
$stmtWaTop->execute();
$waTopRes = $stmtWaTop->get_result();

$sqlWaRecent = "
  SELECT entity_type, entity_id, action, created_at, page_url
  FROM whatsapp_clicks
  $waWhere
  ORDER BY created_at DESC
  LIMIT 200
";
$stmtWaRecent = $conn->prepare($sqlWaRecent);
if ($waBindTypes) $stmtWaRecent->bind_param($waBindTypes, ...$waParams); // FIXED
$stmtWaRecent->execute();
$waRecentRes = $stmtWaRecent->get_result();

/** ------------------------
 *  SEARCH LOGS: Top Queries
 *  ------------------------ */
$stmtSlTop = $conn->prepare("
  SELECT query_norm, COUNT(*) AS searches
  FROM search_logs
  $slWhere
  GROUP BY query_norm
  ORDER BY searches DESC
  LIMIT 50
");

if ($slBindTypes) {
  $stmtSlTop->bind_param($slBindTypes, ...$slParams);
}

$stmtSlTop->execute();
$slTopRes = $stmtSlTop->get_result();

$stmtSlRecent = $conn->prepare("
  SELECT created_at, query_raw, query_norm, type, total_results, ip, user_agent
  FROM search_logs
  $slWhere
  ORDER BY created_at DESC
  LIMIT 200
");
if ($slBindTypes) $stmtSlRecent->bind_param($slBindTypes, ...$slParams);
$stmtSlRecent->execute();
$slRecentRes = $stmtSlRecent->get_result();


/** ------------------------
 *  PLATFORM: filtered totals + top sources + recent
 *  ------------------------ */
[$psWhere, $psBindTypes, $psParams] = buildPlatformWhere($date_from, $date_to, "scanned_at");

$stmtPsTotal = $conn->prepare("SELECT COUNT(*) AS total FROM platform_scans $psWhere");
if ($psBindTypes) $stmtPsTotal->bind_param($psBindTypes, ...$psParams);
$stmtPsTotal->execute();
$psFilteredTotal = (int)$stmtPsTotal->get_result()->fetch_assoc()['total'];
$stmtPsTotal->close();

$stmtPsTop = $conn->prepare("
  SELECT src, loc, COUNT(*) AS scans
  FROM platform_scans
  $psWhere
  GROUP BY src, loc
  ORDER BY scans DESC
  LIMIT 30
");
if ($psBindTypes) $stmtPsTop->bind_param($psBindTypes, ...$psParams);
$stmtPsTop->execute();
$psTopRes = $stmtPsTop->get_result();

$stmtPsRecent = $conn->prepare("
  SELECT scanned_at, src, loc, device, landing_path
  FROM platform_scans
  $psWhere
  ORDER BY scanned_at DESC
  LIMIT 200
");
if ($psBindTypes) $stmtPsRecent->bind_param($psBindTypes, ...$psParams);
$stmtPsRecent->execute();
$psRecentRes = $stmtPsRecent->get_result();

/** ------------------------
 *  PLATFORM clicks: top actions + recent (SAFE if no table)
 *  ------------------------ */
$pcFilteredTotal = 0;
$pcTopRes = false;
$pcRecentRes = false;

if ($hasPlatformClicks) {
  [$pcWhere, $pcBindTypes, $pcParams] = buildPlatformWhere($date_from, $date_to, "clicked_at");

  $stmtPcTotal = $conn->prepare("SELECT COUNT(*) AS total FROM platform_clicks $pcWhere");
  if ($pcBindTypes) $stmtPcTotal->bind_param($pcBindTypes, ...$pcParams);
  $stmtPcTotal->execute();
  $pcFilteredTotal = (int)$stmtPcTotal->get_result()->fetch_assoc()['total'];
  $stmtPcTotal->close();

  $stmtPcTop = $conn->prepare("
    SELECT action, COUNT(*) AS clicks
    FROM platform_clicks
    $pcWhere
    GROUP BY action
    ORDER BY clicks DESC
    LIMIT 20
  ");
  if ($pcBindTypes) $stmtPcTop->bind_param($pcBindTypes, ...$pcParams);
  $stmtPcTop->execute();
  $pcTopRes = $stmtPcTop->get_result();

$stmtPcRecent = $conn->prepare("
  SELECT
    clicked_at,
    platform_scan_id,
    src,
    loc,
    action,
    target_url,
    device,
    ip_address,
    user_agent
  FROM platform_clicks
  $pcWhere
  ORDER BY clicked_at DESC
  LIMIT 200
");


  if ($pcBindTypes) $stmtPcRecent->bind_param($pcBindTypes, ...$pcParams);
  $stmtPcRecent->execute();
  $pcRecentRes = $stmtPcRecent->get_result();
}


/** ------------------------
 *  Charts (last 14 days) helper
 *  ------------------------ */
function lastNDaysSeries($conn, $table, $dateField, $n=14) {
  $rows = [];
  $start = date('Y-m-d', strtotime("-".($n-1)." days"));
  $sql = "
    SELECT DATE($dateField) d, COUNT(*) c
    FROM $table
    WHERE $dateField >= ?
    GROUP BY DATE($dateField)
    ORDER BY d ASC
  ";
  $stmt = $conn->prepare($sql);
  $startDT = $start." 00:00:00";
  $stmt->bind_param("s", $startDT);
  $stmt->execute();
  $res = $stmt->get_result();
  while ($r = $res->fetch_assoc()) $rows[$r['d']] = (int)$r['c'];
  $stmt->close();

  $labels = [];
  $values = [];
  for ($i=0; $i<$n; $i++) {
    $d = date('Y-m-d', strtotime("$start +$i days"));
    $labels[] = $d;
    $values[] = $rows[$d] ?? 0;
  }
  return [$labels, $values];
}

/** ------------------------
 *  Tiny SVG line chart
 *  ------------------------ */
function svgLineChart($labels, $values, $w=520, $h=120) {
  $max = max(1, max($values));
  $pad = 10;

  $count = count($values);
  $dx = ($w - 2*$pad) / max(1, ($count-1));

  $pts = [];
  for ($i=0; $i<$count; $i++) {
    $x = $pad + $i*$dx;
    $y = $h - $pad - (($values[$i]/$max) * ($h - 2*$pad));
    $pts[] = $x . "," . $y;
  }
  $poly = implode(" ", $pts);

  $last = end($values);
  $title = htmlspecialchars($labels[0]." → ".end($labels)." | last: ".$last." | max: ".$max);

  return '
  <svg width="'.$w.'" height="'.$h.'" viewBox="0 0 '.$w.' '.$h.'" role="img" aria-label="'.$title.'">
    <rect x="0" y="0" width="'.$w.'" height="'.$h.'" fill="#fff"/>
    <polyline fill="none" stroke="#0d6efd" stroke-width="2" points="'.$poly.'"/>
    <circle r="3" cx="'.(explode(",",$pts[$count-1])[0]).'" cy="'.(explode(",",$pts[$count-1])[1]).'" fill="#0d6efd"/>
    <text x="'.$pad.'" y="'.($h-4).'" font-size="10" fill="#666">'.htmlspecialchars($labels[0]).'</text>
    <text x="'.($w-($pad+90)).'" y="'.($h-4).'" font-size="10" fill="#666">'.htmlspecialchars(end($labels)).'</text>
  </svg>';
}

/** ------------------------
 *  Build series
 *  ------------------------ */
[$labPS, $valPS] = lastNDaysSeries($conn, "platform_scans", "scanned_at", 14);
[$labQR, $valQR] = lastNDaysSeries($conn, "qr_scans", "scanned_at", 14);
[$labWA, $valWA] = lastNDaysSeries($conn, "whatsapp_clicks", "created_at", 14);

/** ------------------------
 *  CSV Export (single endpoint)
 *  ------------------------ */
function csvOut($filename, $header, $rows) {
  header("Content-Type: text/csv; charset=utf-8");
  header("Content-Disposition: attachment; filename=".$filename);
  $out = fopen("php://output", "w");
  fputcsv($out, $header);
  foreach ($rows as $r) fputcsv($out, $r);
  fclose($out);
  exit;
}

if ($export === 'csv') {
  // Decide scope
  if ($export_scope === 'owner') {
    $rows = [
      ["Platform Scans", $psLast7, $psLast30, $psLast60m],
      ["Platform Clicks", $pcLast7, $pcLast30, $pcLast60m],
      ["WhatsApp Clicks", $waLast7, $waLast30, $waLast60m],
      ["Business QR Scans", $qrLast7, $qrLast30, ""],
    ];
    csvOut("owner_report.csv", ["Metric","Last 7d","Last 30d","Last 60m"], $rows);
  }

  if ($export_scope === 'platform_sources') {
    $rows = [];
    $stmt = $conn->prepare("
      SELECT src, loc, COUNT(*) scans
      FROM platform_scans
      $psWhere
      GROUP BY src, loc
      ORDER BY scans DESC
    ");
    if ($psBindTypes) $stmt->bind_param($psBindTypes, ...$psParams);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($r = $res->fetch_assoc()) $rows[] = [$r['src'], $r['loc'], (int)$r['scans']];
    $stmt->close();
    csvOut("platform_sources.csv", ["src","loc","scans"], $rows);
  }

  if ($export_scope === 'platform_recent') {
    $rows = [];
    $stmt = $conn->prepare("
      SELECT scanned_at, src, loc, device, landing_path
      FROM platform_scans
      $psWhere
      ORDER BY scanned_at DESC
      LIMIT 2000
    ");
    if ($psBindTypes) $stmt->bind_param($psBindTypes, ...$psParams);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($r = $res->fetch_assoc()) $rows[] = [$r['scanned_at'], $r['src'], $r['loc'], $r['device'], $r['landing_path']];
    $stmt->close();
    csvOut("platform_recent.csv", ["scanned_at","src","loc","device","landing_path"], $rows);
  }

  if ($export_scope === 'platform_clicks' && $hasPlatformClicks) {
    $rows = [];
    [$pcWhereX, $pcBindTypesX, $pcParamsX] = buildPlatformWhere($date_from, $date_to, "clicked_at");
    $stmt = $conn->prepare("
   SELECT clicked_at, action, target_url, device
FROM platform_clicks

      $pcWhereX
      ORDER BY clicked_at DESC
      LIMIT 2000
    ");
    if ($pcBindTypesX) $stmt->bind_param($pcBindTypesX, ...$pcParamsX);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($r = $res->fetch_assoc()) $rows[] = [$r['clicked_at'], $r['action'], $r['target_url'], $r['device']];
    $stmt->close();
    csvOut("platform_clicks.csv", ["clicked_at","action","page_url","device"], $rows);
  }

  if ($export_scope === 'qr_top') {
    $rows = [];
    $stmt = $conn->prepare($sqlQrTop);
    if ($qrBindTypes) $stmt->bind_param($qrBindTypes, ...$qrParams);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($r = $res->fetch_assoc()) $rows[] = [$r['entity_type'], (int)$r['entity_id'], $r['entity_name'], (int)$r['scans']];
    $stmt->close();
    csvOut("qr_top.csv", ["entity_type","entity_id","entity_name","scans"], $rows);
  }

  if ($export_scope === 'wa_top') {
    $rows = [];
    $stmt = $conn->prepare($sqlWaTop);
    if ($waBindTypes) $stmt->bind_param($waBindTypes, ...$waParams);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($r = $res->fetch_assoc()) $rows[] = [$r['entity_type'], (int)$r['entity_id'], $r['entity_name'], $r['action'], (int)$r['clicks']];
    $stmt->close();
    csvOut("wa_top.csv", ["entity_type","entity_id","entity_name","action","clicks"], $rows);
  }

  // fallback
  csvOut("export.csv", ["info"], [["No valid export scope or missing table."]]);
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Analytics Admin</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body{font-family:Arial, sans-serif;background:#f6f6f6;margin:0}
    .wrap{max-width:1200px;margin:0 auto;padding:20px}
    .kpis{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;margin-bottom:12px}
    .kpi,.card{background:#fff;border-radius:12px;padding:16px;box-shadow:0 6px 18px rgba(0,0,0,.08)}
    .kpi .n{font-size:2rem;font-weight:800}
    .filters{display:flex;flex-wrap:wrap;gap:10px;align-items:end}
    label{font-size:.9rem}
    input,select{padding:8px;border:1px solid #ddd;border-radius:8px;min-width:180px}
    .btn{padding:9px 14px;border-radius:10px;border:1px solid #ccc;background:#fff;cursor:pointer;display:inline-block}
    .btn.primary{background:#0d6efd;color:#fff;border-color:#0d6efd}
    .btn.small{padding:6px 10px;border-radius:999px;font-size:.85rem}
    table{width:100%;border-collapse:collapse}
    th,td{padding:10px;border-bottom:1px solid #eee;text-align:left;vertical-align:top}
    .pill{display:inline-block;border:1px solid #ddd;border-radius:999px;padding:3px 10px;font-size:.85rem;background:#fff}
    a{color:#0d6efd;text-decoration:none}
    .section-title{display:flex;align-items:center;justify-content:space-between;gap:10px}
    .muted{color:#666;font-size:.9rem}
    .alert{background:#fff0f0;border:1px solid #ffcccc;color:#a40000;padding:10px 12px;border-radius:12px;margin:10px 0}
    .ok{background:#f0fff4;border:1px solid #c6f6d5;color:#22543d}
    .charts{display:grid;grid-template-columns:1fr;gap:12px}
    @media(min-width:900px){ .charts{grid-template-columns:1fr 1fr} }
    .chartbox{display:flex;flex-direction:column;gap:8px}
    .charttitle{font-weight:800}
    code.inline{background:#f2f2f2;padding:2px 6px;border-radius:6px}
  </style>
</head>
<body>
<div class="wrap">
  <h2>Analytics</h2>

  <div style="margin:10px 0 14px 0;">
    <a href="dashboard.php" class="btn">← Back to Dashboard</a>
  </div>

  <div class="muted">Owner report + Platform scans/clicks + Business QR scans + WhatsApp clicks. Same date range applies.</div>

  <?php
    // Alerts (today)
    $alerts = [];
    if ($psToday === 0) $alerts[] = "No PLATFORM scans today. That means stickers/hostels are not being scanned today.";
    if ($waToday === 0) $alerts[] = "No WhatsApp clicks today. That means traffic isn't converting today.";
    if ($qrToday === 0) $alerts[] = "No BUSINESS QR scans today. That means partners aren't getting scans today.";
    if ($hasPlatformClicks && $pcToday === 0) $alerts[] = "No platform menu clicks today. People may scan but not choose a section.";
    if (!$hasPlatformClicks) $alerts[] = "platform_clicks table not found — platform menu click tracking is not enabled yet.";
  ?>
  <?php if (!empty($alerts)): ?>
    <div class="alert">
      <strong>⚠️ Alerts</strong>
      <ul style="margin:8px 0 0 18px;">
        <?php foreach($alerts as $a): ?><li><?php echo htmlspecialchars($a); ?></li><?php endforeach; ?>
      </ul>
    </div>
  <?php else: ?>
    <div class="alert ok"><strong>✅ All good today.</strong> You have scans and conversions happening.</div>
  <?php endif; ?>

  <div class="card" style="margin:12px 0;">
    <form method="get" class="filters">
      <div>
        <label>Type</label><br>
        <select name="type" onchange="document.querySelector('select[name=id]').value='0'; this.form.submit();">
          <?php foreach (['all','restaurant','service','activity','platform'] as $opt): ?>
            <option value="<?php echo $opt; ?>" <?php echo ($type===$opt?'selected':''); ?>>
              <?php echo strtoupper($opt); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div <?php echo ($type==='platform' ? 'style="display:none"' : ''); ?>>
        <label>Entity</label><br>
        <select name="id">
          <option value="0"><?php echo ($type === 'all') ? 'Select a Type first' : 'All (no specific entity)'; ?></option>
          <?php if ($type !== 'all' && $type !== 'platform'): ?>
            <?php foreach ($entityOptions as $eid => $ename): ?>
              <option value="<?php echo $eid; ?>" <?php echo ($id === $eid ? 'selected' : ''); ?>>
                <?php echo $eid . " — " . htmlspecialchars($ename); ?>
              </option>
            <?php endforeach; ?>
          <?php endif; ?>
        </select>
      </div>

      <div>
        <label>Date From</label><br>
        <input type="date" name="from" value="<?php echo htmlspecialchars($date_from); ?>">
      </div>

      <div>
        <label>Date To</label><br>
        <input type="date" name="to" value="<?php echo htmlspecialchars($date_to); ?>">
      </div>

      <div>
        <button class="btn primary" type="submit">Filter</button>
        <a class="btn" href="admin_analytics.php">Reset</a>

        <a class="btn" target="_blank"
           href="admin_analytics_report.php?type=<?php echo urlencode($type); ?>&id=<?php echo (int)$id; ?>&from=<?php echo urlencode($date_from); ?>&to=<?php echo urlencode($date_to); ?>&preset=<?php echo urlencode($preset); ?>">
          Download PDF
        </a>

        <a class="btn"
           href="admin_analytics.php?export=csv&scope=owner&type=<?php echo urlencode($type); ?>&id=<?php echo (int)$id; ?>&from=<?php echo urlencode($date_from); ?>&to=<?php echo urlencode($date_to); ?>&preset=<?php echo urlencode($preset); ?>">
          Export CSV (Owner)
        </a>
      </div>

      <div style="margin-left:auto;display:flex;gap:8px;flex-wrap:wrap;">
        <a class="btn small" href="admin_analytics.php?preset=today&type=<?php echo urlencode($type); ?>&id=<?php echo (int)$id; ?>">Today</a>
        <a class="btn small" href="admin_analytics.php?preset=7d&type=<?php echo urlencode($type); ?>&id=<?php echo (int)$id; ?>">Last 7d</a>
        <a class="btn small" href="admin_analytics.php?preset=30d&type=<?php echo urlencode($type); ?>&id=<?php echo (int)$id; ?>">Last 30d</a>
      </div>
    </form>
  </div>

  <!-- KPI GRID -->
  <div class="kpis">
    <div class="kpi">
      <div><strong>Business QR Scans</strong> — Today</div>
      <div class="n"><?php echo $qrToday; ?></div>
      <div class="muted">This Month: <?php echo $qrMonth; ?> • Last 30d: <?php echo $qrLast30; ?></div>
    </div>

    <div class="kpi">
      <div><strong>WhatsApp Clicks</strong> — Today</div>
      <div class="n"><?php echo $waToday; ?></div>
      <div class="muted">This Month: <?php echo $waMonth; ?> • Last 30d: <?php echo $waLast30; ?></div>
    </div>

    <div class="kpi">
      <div><strong>Platform Scans</strong> — Today</div>
      <div class="n"><?php echo $psToday; ?></div>
      <div class="muted">This Month: <?php echo $psMonth; ?> • Last 30d: <?php echo $psLast30; ?></div>
    </div>

    <div class="kpi">
      <div><strong>Platform Clicks</strong> — Today</div>
      <div class="n"><?php echo (int)$pcToday; ?></div>
      <div class="muted"><?php echo $hasPlatformClicks ? ("This Month: $pcMonth • Last 30d: $pcLast30") : "Tracking not enabled"; ?></div>
    </div>
  </div>
<div class="kpi">
  <div><strong>Searches</strong> — Today</div>
  <div class="n"><?php echo $searchToday; ?></div>
  <div class="muted">This Month: <?php echo $searchMonth; ?> • Last 30d: <?php echo $searchLast30; ?></div>
</div>

  <!-- OWNER REPORT -->
  <div class="card" style="margin-top:12px;">
    <div class="section-title">
      <h3 style="margin:0;">Owner Report (7d vs 30d)</h3>
      <div class="pill">
        Hot now (60m):
        <strong><?php echo $psLast60m; ?></strong> scans •
        <strong><?php echo $pcLast60m; ?></strong> clicks •
        <strong><?php echo $waLast60m; ?></strong> WhatsApp
      </div>
    </div>

    <table>
      <thead><tr><th>Metric</th><th>Last 7d</th><th>Last 30d</th></tr></thead>
      <tbody>
        <tr><td>Platform Scans</td><td><strong><?php echo $psLast7; ?></strong></td><td><?php echo $psLast30; ?></td></tr>
        <tr><td>Platform Clicks</td><td><strong><?php echo $pcLast7; ?></strong></td><td><?php echo $pcLast30; ?></td></tr>
        <tr><td>WhatsApp Clicks</td><td><strong><?php echo $waLast7; ?></strong></td><td><?php echo $waLast30; ?></td></tr>
        <tr><td>Business QR Scans</td><td><strong><?php echo $qrLast7; ?></strong></td><td><?php echo $qrLast30; ?></td></tr>
      </tbody>
    </table>
  </div>

  <!-- CHARTS -->
  <div class="card" style="margin-top:12px;">
    <div class="section-title">
      <h3 style="margin:0;">Charts (last 14 days)</h3>
      <div class="pill">No external library</div>
    </div>
    <div class="charts" style="margin-top:10px;">
      <div class="chartbox">
        <div class="charttitle">Platform Scans</div>
        <?php echo svgLineChart($labPS, $valPS); ?>
      </div>
      <div class="chartbox">
        <div class="charttitle">Business QR Scans</div>
        <?php echo svgLineChart($labQR, $valQR); ?>
      </div>
      <div class="chartbox">
        <div class="charttitle">WhatsApp Clicks</div>
        <?php echo svgLineChart($labWA, $valWA); ?>
      </div>
    </div>
  </div>

  <!-- PLATFORM SECTION -->
  <div class="card" style="margin-top:12px;">
    <div class="section-title">
      <h3 style="margin:0;">Platform Scans (Sticker / Hostels)</h3>
      <span class="pill">Filtered total: <strong><?php echo $psFilteredTotal; ?></strong></span>
    </div>

    <div style="margin:10px 0;">
      <a class="btn small"
         href="admin_analytics.php?export=csv&scope=platform_sources&type=<?php echo urlencode($type); ?>&id=<?php echo (int)$id; ?>&from=<?php echo urlencode($date_from); ?>&to=<?php echo urlencode($date_to); ?>&preset=<?php echo urlencode($preset); ?>">
        Export CSV (Sources)
      </a>
      <a class="btn small"
         href="admin_analytics.php?export=csv&scope=platform_recent&type=<?php echo urlencode($type); ?>&id=<?php echo (int)$id; ?>&from=<?php echo urlencode($date_from); ?>&to=<?php echo urlencode($date_to); ?>&preset=<?php echo urlencode($preset); ?>">
        Export CSV (Recent)
      </a>
    </div>

    <h4 style="margin-top:14px;">Top Sources</h4>
    <table>
      <thead><tr><th>Source</th><th>Location</th><th>Scans</th></tr></thead>
      <tbody>
      <?php if ($psTopRes && $psTopRes->num_rows): ?>
        <?php while($t = $psTopRes->fetch_assoc()): ?>
          <tr>
            <td><span class="pill"><?php echo htmlspecialchars($t['src'] ?? ''); ?></span></td>
            <td><?php echo htmlspecialchars($t['loc'] ?? ''); ?></td>
            <td><strong><?php echo (int)$t['scans']; ?></strong></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="3">No platform scans found.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>

    <h4 style="margin-top:18px;">Recent Platform Scans</h4>
    <table>
      <thead><tr><th>When</th><th>Source</th><th>Location</th><th>Device</th><th>Landing</th></tr></thead>
      <tbody>
      <?php if ($psRecentRes && $psRecentRes->num_rows): ?>
        <?php while($r = $psRecentRes->fetch_assoc()): ?>
          <tr>
            <td><?php echo htmlspecialchars($r['scanned_at']); ?></td>
            <td><?php echo htmlspecialchars($r['src'] ?? ''); ?></td>
            <td><?php echo htmlspecialchars($r['loc'] ?? ''); ?></td>
            <td><?php echo htmlspecialchars($r['device'] ?? ''); ?></td>
       <td class="muted"><?php echo htmlspecialchars($r['landing_path'] ?? ''); ?></td>


          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="5">No platform scans found.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- PLATFORM CLICKS SECTION -->
  <div class="card" style="margin-top:12px;">
    <div class="section-title">
      <h3 style="margin:0;">Platform Navigation Clicks</h3>
      <span class="pill">Filtered total: <strong><?php echo (int)$pcFilteredTotal; ?></strong></span>
    </div>

    <div style="margin:10px 0;">
      <?php if ($hasPlatformClicks): ?>
        <a class="btn small"
           href="admin_analytics.php?export=csv&scope=platform_clicks&type=<?php echo urlencode($type); ?>&id=<?php echo (int)$id; ?>&from=<?php echo urlencode($date_from); ?>&to=<?php echo urlencode($date_to); ?>&preset=<?php echo urlencode($preset); ?>">
          Export CSV (Clicks)
        </a>
      <?php else: ?>
        <span class="pill">Tracking not enabled</span>
      <?php endif; ?>
    </div>

    <h4 style="margin-top:14px;">Top Sections</h4>
    <table>
      <thead><tr><th>Action</th><th>Clicks</th></tr></thead>
      <tbody>
        <?php if ($pcTopRes && $pcTopRes->num_rows): ?>
          <?php while($t = $pcTopRes->fetch_assoc()): ?>
            <tr>
              <td><span class="pill"><?php echo htmlspecialchars($t['action']); ?></span></td>
              <td><strong><?php echo (int)$t['clicks']; ?></strong></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="2"><?php echo $hasPlatformClicks ? "No platform clicks found." : "platform_clicks not enabled."; ?></td></tr>
        <?php endif; ?>
      </tbody>
    </table>

    <h4 style="margin-top:18px;">Recent Clicks</h4>
    <table>
<thead>
  <tr>
    <th>When</th>
    <th>Scan ID</th>
    <th>Source</th>
    <th>Location</th>
    <th>Action</th>
    <th>Target URL</th>
    <th>Device</th>
    <th>IP</th>
    <th>User Agent</th>
  </tr>
</thead>

      <tbody>
        <?php if ($pcRecentRes && $pcRecentRes->num_rows): ?>
          <?php while($r = $pcRecentRes->fetch_assoc()): ?>
<tr>
  <td><?php echo htmlspecialchars($r['clicked_at'] ?? ''); ?></td>
  <td><?php echo (int)($r['platform_scan_id'] ?? 0); ?></td>
  <td><?php echo htmlspecialchars($r['src'] ?? ''); ?></td>
  <td><?php echo htmlspecialchars($r['loc'] ?? ''); ?></td>
  <td><?php echo htmlspecialchars($r['action'] ?? ''); ?></td>
  <td class="muted"><?php echo htmlspecialchars($r['target_url'] ?? ''); ?></td>
  <td><?php echo htmlspecialchars($r['device'] ?? ''); ?></td>
  <td class="muted"><?php echo htmlspecialchars($r['ip_address'] ?? ''); ?></td>
  <td class="muted"><?php echo htmlspecialchars($r['user_agent'] ?? ''); ?></td>
</tr>

          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="4"><?php echo $hasPlatformClicks ? "No clicks found." : "platform_clicks not enabled."; ?></td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- QR SECTION -->
  <div class="card" style="margin-top:12px;">
    <div class="section-title">
      <h3 style="margin:0;">Business QR Scans</h3>
      <span class="pill">Filtered total: <strong><?php echo $qrFilteredTotal; ?></strong></span>
    </div>

    <div style="margin:10px 0;">
      <a class="btn small"
         href="admin_analytics.php?export=csv&scope=qr_top&type=<?php echo urlencode($type); ?>&id=<?php echo (int)$id; ?>&from=<?php echo urlencode($date_from); ?>&to=<?php echo urlencode($date_to); ?>&preset=<?php echo urlencode($preset); ?>">
        Export CSV (QR Top)
      </a>
    </div>

    <h4 style="margin-top:14px;">Top Entities</h4>
    <table>
      <thead><tr><th>Entity</th><th>ID</th><th>Name</th><th>Scans</th><th>Link</th></tr></thead>
      <tbody>
      <?php if ($qrTopRes && $qrTopRes->num_rows): ?>
        <?php while($t = $qrTopRes->fetch_assoc()): ?>
          <tr>
            <td><span class="pill"><?php echo htmlspecialchars($t['entity_type']); ?></span></td>
            <td><?php echo (int)$t['entity_id']; ?></td>
            <td><?php echo htmlspecialchars($t['entity_name'] ?? ''); ?></td>
            <td><strong><?php echo (int)$t['scans']; ?></strong></td>
            <td><a href="<?php echo htmlspecialchars(entityUrl($t['entity_type'], (int)$t['entity_id'])); ?>" target="_blank">Open</a></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="5">No QR scans found.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>

    <h4 style="margin-top:18px;">Recent QR Scans</h4>
    <table>
      <thead><tr><th>When</th><th>Type</th><th>ID</th><th>Device</th></tr></thead>
      <tbody>
      <?php if ($qrRecentRes && $qrRecentRes->num_rows): ?>
        <?php while($r = $qrRecentRes->fetch_assoc()): ?>
          <tr>
            <td><?php echo htmlspecialchars($r['scanned_at']); ?></td>
            <td><?php echo htmlspecialchars($r['entity_type']); ?></td>
            <td><?php echo (int)$r['entity_id']; ?></td>
            <td><?php echo htmlspecialchars($r['device']); ?></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="4">No recent scans.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- WHATSAPP SECTION -->
  <div class="card" style="margin-top:12px;">
    <div class="section-title">
      <h3 style="margin:0;">WhatsApp Clicks</h3>
      <span class="pill">Filtered total: <strong><?php echo $waFilteredTotal; ?></strong></span>
    </div>

    <div style="margin:10px 0;">
      <a class="btn small"
         href="admin_analytics.php?export=csv&scope=wa_top&type=<?php echo urlencode($type); ?>&id=<?php echo (int)$id; ?>&from=<?php echo urlencode($date_from); ?>&to=<?php echo urlencode($date_to); ?>&preset=<?php echo urlencode($preset); ?>">
        Export CSV (WA Top)
      </a>
    </div>

    <h4 style="margin-top:14px;">Top WhatsApp Actions</h4>
    <table>
      <thead><tr><th>Entity</th><th>ID</th><th>Name</th><th>Action</th><th>Clicks</th></tr></thead>
      <tbody>
      <?php if ($waTopRes && $waTopRes->num_rows): ?>
        <?php while($t = $waTopRes->fetch_assoc()): ?>
          <tr>
            <td><span class="pill"><?php echo htmlspecialchars($t['entity_type']); ?></span></td>
            <td><?php echo (int)$t['entity_id']; ?></td>
            <td><?php echo htmlspecialchars($t['entity_name'] ?? ''); ?></td>
            <td><?php echo htmlspecialchars($t['action']); ?></td>
            <td><strong><?php echo (int)$t['clicks']; ?></strong></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="5">No WhatsApp clicks found.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>

    <h4 style="margin-top:18px;">Recent WhatsApp Clicks</h4>
    <table>
      <thead><tr><th>When</th><th>Type</th><th>ID</th><th>Action</th><th>Page</th></tr></thead>
      <tbody>
      <?php if ($waRecentRes && $waRecentRes->num_rows): ?>
        <?php while($r = $waRecentRes->fetch_assoc()): ?>
          <tr>
            <td><?php echo htmlspecialchars($r['created_at']); ?></td>
            <td><?php echo htmlspecialchars($r['entity_type']); ?></td>
            <td><?php echo (int)$r['entity_id']; ?></td>
            <td><?php echo htmlspecialchars($r['action']); ?></td>
         <td class="muted"><?php echo htmlspecialchars($r['target_url'] ?? ''); ?></td>

          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="5">No recent clicks.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
<!-- SEARCH LOGS SECTION -->
<div class="card" style="margin-top:12px;">
  <div class="section-title">
    <h3 style="margin:0;">Search Logs</h3>
  </div>

  <h4 style="margin-top:14px;">Top Search Terms</h4>
  <table>
    <thead><tr><th>Query</th><th>Searches</th></tr></thead>
    <tbody>
      <?php if ($slTopRes && $slTopRes->num_rows): ?>
        <?php while($t = $slTopRes->fetch_assoc()): ?>
          <tr>
            <td><span class="pill"><?php echo htmlspecialchars($t['query_norm'] ?? ''); ?></span></td>
            <td><strong><?php echo (int)$t['searches']; ?></strong></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="2">No searches found.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <h4 style="margin-top:18px;">Recent Searches</h4>
  <table>
    <thead>
      <tr>
        <th>When</th>
        <th>Raw</th>
        <th>Normalized</th>
        <th>Type</th>
        <th>Results</th>
        <th>IP</th>
        <th>User Agent</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($slRecentRes && $slRecentRes->num_rows): ?>
        <?php while($r = $slRecentRes->fetch_assoc()): ?>
          <tr>
            <td><?php echo htmlspecialchars($r['created_at'] ?? ''); ?></td>
            <td><?php echo htmlspecialchars($r['query_raw'] ?? ''); ?></td>
            <td class="muted"><?php echo htmlspecialchars($r['query_norm'] ?? ''); ?></td>
            <td><?php echo htmlspecialchars($r['type'] ?? ''); ?></td>
            <td><strong><?php echo (int)($r['total_results'] ?? 0); ?></strong></td>
            <td class="muted"><?php echo htmlspecialchars($r['ip'] ?? ''); ?></td>
            <td class="muted"><?php echo htmlspecialchars($r['user_agent'] ?? ''); ?></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="7">No recent searches.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

</div>
</body>
</html>

