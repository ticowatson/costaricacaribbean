<?php
session_start();
if (!isset($_SESSION['admin_user_id'])) { die("Unauthorized"); }
require_once '../connect.php';

$type = $_GET['type'] ?? 'all';
$id   = (int)($_GET['id'] ?? 0);
$date_from = $_GET['from'] ?? '';
$date_to   = $_GET['to'] ?? '';

$allowed = ['all','service','restaurant','activity','platform'];
if (!in_array($type, $allowed, true)) $type = 'all';

function buildWhere($type, $id, $date_from, $date_to, $dateField) {
  $where = []; $params = []; $types = "";
  if ($type !== 'all') { $where[]="entity_type=?"; $params[]=$type; $types.="s"; }
  if ($id > 0)         { $where[]="entity_id=?";   $params[]=$id;   $types.="i"; }
  if ($date_from!=='') { $where[]="$dateField>=?"; $params[]=$date_from." 00:00:00"; $types.="s"; }
  if ($date_to!=='')   { $where[]="$dateField<=?"; $params[]=$date_to." 23:59:59";   $types.="s"; }
  $whereSql = $where ? ("WHERE ".implode(" AND ", $where)) : "";
  return [$whereSql, $types, $params];
}

[$qrWhere, $qrBindTypes, $qrParams] = buildWhere($type,$id,$date_from,$date_to,'scanned_at');
[$waWhere, $waBindTypes, $waParams] = buildWhere($type,$id,$date_from,$date_to,'created_at');

// Totals
$stmt = $conn->prepare("SELECT COUNT(*) total FROM qr_scans $qrWhere");
if ($qrBindTypes) $stmt->bind_param($qrBindTypes, ...$qrParams);
$stmt->execute();
$qrTotal = (int)$stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

$stmt = $conn->prepare("SELECT COUNT(*) total FROM whatsapp_clicks $waWhere");
if ($waBindTypes) $stmt->bind_param($waBindTypes, ...$waParams);
$stmt->execute();
$waTotal = (int)$stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

// Recent (limit to keep PDF small)
$stmtQr = $conn->prepare("SELECT entity_type, entity_id, device, scanned_at FROM qr_scans $qrWhere ORDER BY scanned_at DESC LIMIT 200");
if ($qrBindTypes) $stmtQr->bind_param($qrBindTypes, ...$qrParams);
$stmtQr->execute();
$qrRecent = $stmtQr->get_result();

$stmtWa = $conn->prepare("SELECT entity_type, entity_id, action, created_at, page_url FROM whatsapp_clicks $waWhere ORDER BY created_at DESC LIMIT 200");
if ($waBindTypes) $stmtWa->bind_param($waBindTypes, ...$waParams);
$stmtWa->execute();
$waRecent = $stmtWa->get_result();

?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Analytics Report</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<style>
  body{font-family:Arial,sans-serif;padding:20px}
  h1,h2{margin:0 0 10px}
  .meta{color:#555;margin:8px 0 18px}
  .kpis{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:18px}
  .kpi{border:1px solid #ddd;border-radius:10px;padding:10px 14px;min-width:240px}
  table{width:100%;border-collapse:collapse;margin:10px 0 20px}
  th,td{border-bottom:1px solid #eee;padding:8px;text-align:left;font-size:12px}
  @media print { .no-print{display:none} }
</style>
</head>
<body>
<div class="no-print" style="margin-bottom:14px;">
  <button onclick="window.print()">Print / Save as PDF</button>
  <a href="admin_analytics.php?<?php echo htmlspecialchars($_SERVER['QUERY_STRING']); ?>" style="margin-left:10px;">Back</a>
</div>

<h1>Analytics Report</h1>

<div class="meta">
  Filters:
  Type=<strong><?php echo htmlspecialchars($type); ?></strong>,
  Entity ID=<strong><?php echo (int)$id; ?></strong>,
  From=<strong><?php echo htmlspecialchars($date_from ?: '—'); ?></strong>,
  To=<strong><?php echo htmlspecialchars($date_to ?: '—'); ?></strong>
</div>

<div class="kpis">
  <div class="kpi"><strong>QR Scans (filtered total)</strong><div style="font-size:26px;font-weight:800;"><?php echo $qrTotal; ?></div></div>
  <div class="kpi"><strong>WhatsApp Clicks (filtered total)</strong><div style="font-size:26px;font-weight:800;"><?php echo $waTotal; ?></div></div>
</div>

<h2>Recent QR Scans (max 200)</h2>
<table>
  <thead><tr><th>When</th><th>Type</th><th>ID</th><th>Device</th></tr></thead>
  <tbody>
  <?php while($r = $qrRecent->fetch_assoc()): ?>
    <tr>
      <td><?php echo htmlspecialchars($r['scanned_at']); ?></td>
      <td><?php echo htmlspecialchars($r['entity_type']); ?></td>
      <td><?php echo (int)$r['entity_id']; ?></td>
      <td><?php echo htmlspecialchars($r['device']); ?></td>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>

<h2>Recent WhatsApp Clicks (max 200)</h2>
<table>
  <thead><tr><th>When</th><th>Type</th><th>ID</th><th>Action</th><th>Page</th></tr></thead>
  <tbody>
  <?php while($r = $waRecent->fetch_assoc()): ?>
    <tr>
      <td><?php echo htmlspecialchars($r['created_at']); ?></td>
      <td><?php echo htmlspecialchars($r['entity_type']); ?></td>
      <td><?php echo (int)$r['entity_id']; ?></td>
      <td><?php echo htmlspecialchars($r['action']); ?></td>
      <td><?php echo htmlspecialchars(mb_strimwidth($r['page_url'] ?? '', 0, 60, '...')); ?></td>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>

</body>
</html>


