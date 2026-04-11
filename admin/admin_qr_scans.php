<?php
// /admin/admin_qr_scans.php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
  header("Location: index.php");
  exit;
}
require_once '../connect.php';

$type = $_GET['type'] ?? 'all';
$id   = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$date_from = $_GET['from'] ?? '';
$date_to   = $_GET['to'] ?? '';

$allowed = ['all','service','restaurant','activity'];
if (!in_array($type, $allowed, true)) $type = 'all';

$where = [];
$params = [];
$types  = "";

if ($type !== 'all') { $where[]="entity_type=?"; $params[]=$type; $types.="s"; }
if ($id > 0)        { $where[]="entity_id=?";   $params[]=$id;   $types.="i"; }
if ($date_from!==''){ $where[]="scanned_at>=?"; $params[]=$date_from." 00:00:00"; $types.="s"; }
if ($date_to!=='')  { $where[]="scanned_at<=?"; $params[]=$date_to." 23:59:59"; $types.="s"; }

$whereSql = $where ? ("WHERE ".implode(" AND ", $where)) : "";

// KPIs (global)
$todayC  = (int)$conn->query("SELECT COUNT(*) c FROM qr_scans WHERE DATE(scanned_at)=CURDATE()")->fetch_assoc()['c'];
$monthC  = (int)$conn->query("SELECT COUNT(*) c FROM qr_scans WHERE scanned_at>=DATE_FORMAT(NOW(),'%Y-%m-01')")->fetch_assoc()['c'];
$last30C = (int)$conn->query("SELECT COUNT(*) c FROM qr_scans WHERE scanned_at>= (NOW() - INTERVAL 30 DAY)")->fetch_assoc()['c'];

function entityUrl($t, $id) {
  if ($t === 'restaurant') return "../restaurant_detail.php?id=".$id;
  if ($t === 'service')    return "../service_detail.php?id=".$id;
  if ($t === 'activity')   return "../activity_detail.php?id=".$id;
  return "#";
}

// Top
$sqlTop = "
  SELECT entity_type, entity_id, COUNT(*) AS scans
  FROM qr_scans
  $whereSql
  GROUP BY entity_type, entity_id
  ORDER BY scans DESC
  LIMIT 30
";
$stmtTop = $conn->prepare($sqlTop);
if ($types) $stmtTop->bind_param($types, ...$params);
$stmtTop->execute();
$topRes = $stmtTop->get_result();

// Recent
$sqlRecent = "
  SELECT entity_type, entity_id, device, scanned_at
  FROM qr_scans
  $whereSql
  ORDER BY scanned_at DESC
  LIMIT 200
";
$stmtR = $conn->prepare($sqlRecent);
if ($types) $stmtR->bind_param($types, ...$params);
$stmtR->execute();
$recentRes = $stmtR->get_result();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>QR Scans Admin</title>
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
    .btn{padding:9px 14px;border-radius:10px;border:1px solid #ccc;background:#fff;cursor:pointer}
    .btn.primary{background:#0d6efd;color:#fff;border-color:#0d6efd}
    table{width:100%;border-collapse:collapse}
    th,td{padding:10px;border-bottom:1px solid #eee;text-align:left}
    .pill{display:inline-block;border:1px solid #ddd;border-radius:999px;padding:3px 10px;font-size:.85rem}
    a{color:#0d6efd;text-decoration:none}
  </style>
</head>
<body>
<div class="wrap">
  <h2>QR Scan Analytics</h2>

  <div class="kpis">
    <div class="kpi"><div>Today</div><div class="n"><?php echo $todayC; ?></div></div>
    <div class="kpi"><div>This Month</div><div class="n"><?php echo $monthC; ?></div></div>
    <div class="kpi"><div>Last 30 Days</div><div class="n"><?php echo $last30C; ?></div></div>
  </div>

  <div class="card">
    <form method="get" class="filters">
      <div>
        <label>Type</label><br>
        <select name="type">
          <?php foreach (['all','restaurant','service','activity'] as $opt): ?>
            <option value="<?php echo $opt; ?>" <?php echo ($type===$opt?'selected':''); ?>>
              <?php echo strtoupper($opt); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div>
        <label>Entity ID</label><br>
        <input type="number" name="id" value="<?php echo ($id>0?$id:''); ?>" placeholder="ex: 18">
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
        <a class="btn" href="admin_qr_scans.php">Reset</a>
      </div>
    </form>
  </div>

  <div class="card" style="margin-top:12px;">
    <h3>Top QR Links (Filtered)</h3>
    <table>
      <thead><tr><th>Entity</th><th>Scans</th><th>Open</th></tr></thead>
      <tbody>
      <?php if ($topRes && $topRes->num_rows): ?>
        <?php while($t = $topRes->fetch_assoc()): ?>
          <tr>
            <td><span class="pill"><?php echo htmlspecialchars($t['entity_type']); ?></span> #<?php echo (int)$t['entity_id']; ?></td>
            <td><strong><?php echo (int)$t['scans']; ?></strong></td>
            <td><a target="_blank" href="<?php echo entityUrl($t['entity_type'], (int)$t['entity_id']); ?>">View</a></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="3">No scans found.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>

  <div class="card" style="margin-top:12px;">
    <h3>Recent Scans (Filtered)</h3>
    <table>
      <thead><tr><th>When</th><th>Entity</th><th>Device</th><th>Open</th></tr></thead>
      <tbody>
      <?php if ($recentRes && $recentRes->num_rows): ?>
        <?php while($r = $recentRes->fetch_assoc()): ?>
          <tr>
            <td><?php echo htmlspecialchars($r['scanned_at']); ?></td>
            <td><span class="pill"><?php echo htmlspecialchars($r['entity_type']); ?></span> #<?php echo (int)$r['entity_id']; ?></td>
            <td><?php echo htmlspecialchars($r['device']); ?></td>
            <td><a target="_blank" href="<?php echo entityUrl($r['entity_type'], (int)$r['entity_id']); ?>">View</a></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="4">No scans found.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>

</div>
</body>
</html>
