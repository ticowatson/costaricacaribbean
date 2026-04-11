<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: ../login.php");
    exit;
}

/* DEBUG (quitar al final) */
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
require_once '../connect.php';
$conn->set_charset('utf8mb4');

/* ----------------- helpers: case-sensitive + detección de columnas ----------------- */
function isIdent(string $s): bool { return (bool)preg_match('/^[A-Za-z0-9_]+$/', $s); }
function tableExists(mysqli $conn, string $t): bool {
  if (!isIdent($t)) return false;
  $t = $conn->real_escape_string($t);
  $res = $conn->query("SHOW TABLES LIKE '{$t}'");
  return $res && $res->num_rows > 0;
}
function pickTable(mysqli $conn, array $cands): string {
  foreach ($cands as $t) if (tableExists($conn, $t)) return $t;
  throw new RuntimeException('Missing tables: '.implode(', ', $cands));
}
function colExists(mysqli $conn, string $t, string $c): bool {
  if (!isIdent($t) || !isIdent($c)) return false;
  $t = $conn->real_escape_string($t);
  $c = $conn->real_escape_string($c);
  $res = $conn->query("SHOW COLUMNS FROM `{$t}` LIKE '{$c}'");
  return $res && $res->num_rows > 0;
}

/* ----------------- resolver nombres reales de tablas ----------------- */
$T_RENTALS     = pickTable($conn, ['rentals','Rentals']);
$T_CUSTOMERS   = pickTable($conn, ['customers','Customers']);
$T_ITEMS       = pickTable($conn, ['items','Items']);
$T_ITEMPRICING = pickTable($conn, ['itempricing','ItemPricing']);

$T_RD = null;
foreach (['rentaldetails','rentalDetails','RentalDetails'] as $cand) {
    if (tableExists($conn, $cand)) { $T_RD = $cand; break; }
}

/* ----------------- rango de fechas (zona CR) ----------------- */
$tz = new DateTimeZone('America/Costa_Rica');
$todayCR = (new DateTime('now', $tz))->format('Y-m-d');

$start = $_GET['start'] ?? $todayCR;
$end   = $_GET['end']   ?? $todayCR;

if (isset($_GET['preset'])) {
    $now   = new DateTime('now', $tz);
    $first = clone $now;
    switch ($_GET['preset']) {
        case 'week':  $first->modify('monday this week'); break;
        case 'month': $first->modify('first day of this month'); break;
        default:      $first = clone $now;
    }
    $start = $first->format('Y-m-d');
    $end   = $now->format('Y-m-d');
}

/* ----------------- construir consulta según esquema ----------------- */
$rows = [];
$grandTotal = 0;

if ($T_RD !== null) {
    /* ---- esquema con rentaldetails ---- */
    $hasPricingID   = colExists($conn, $T_RD, 'PricingID');
    $hasRDLabel     = colExists($conn, $T_RD, 'DurationLabel');
    $hasRDHours     = colExists($conn, $T_RD, 'DurationHours');
    $hasRDQty       = colExists($conn, $T_RD, 'Quantity');
    $ipHasLabel     = colExists($conn, $T_ITEMPRICING, 'DurationLabel');
    $ipHasHours     = colExists($conn, $T_ITEMPRICING, 'DurationHours');

    $qtyExpr = $hasRDQty ? 'rd.Quantity' : '1';

    if ($hasPricingID) {
        // Nota: tu PK en itempricing es PriceID; rentaldetails suele guardar PricingID (FK a PriceID)
        $sql = "
        SELECT r.RentalID, r.CreatedAt, r.Status, r.Comments,
               c.FullName,
               {$qtyExpr} AS Quantity,
               i.Name AS ItemName,
               ip.DurationLabel,
               ip.Price
        FROM `{$T_RENTALS}` r
        JOIN `{$T_CUSTOMERS}`   c  ON c.CustomerID = r.CustomerID
        JOIN `{$T_RD}`          rd ON rd.RentalID  = r.RentalID
        JOIN `{$T_ITEMS}`       i  ON i.ItemID     = rd.ItemID
        JOIN `{$T_ITEMPRICING}` ip ON ip.PriceID   = rd.PricingID
        WHERE DATE(r.CreatedAt) BETWEEN ? AND ?
        ORDER BY r.CreatedAt DESC, r.RentalID DESC";
    } elseif ($hasRDLabel && $ipHasLabel) {
        $sql = "
        SELECT r.RentalID, r.CreatedAt, r.Status, r.Comments,
               c.FullName,
               {$qtyExpr} AS Quantity,
               i.Name AS ItemName,
               ip.DurationLabel,
               ip.Price
        FROM `{$T_RENTALS}` r
        JOIN `{$T_CUSTOMERS}`   c  ON c.CustomerID = r.CustomerID
        JOIN `{$T_RD}`          rd ON rd.RentalID  = r.RentalID
        JOIN `{$T_ITEMS}`       i  ON i.ItemID     = rd.ItemID
        JOIN `{$T_ITEMPRICING}` ip
             ON ip.ItemID = rd.ItemID AND ip.DurationLabel = rd.DurationLabel
        WHERE DATE(r.CreatedAt) BETWEEN ? AND ?
        ORDER BY r.CreatedAt DESC, r.RentalID DESC";
    } elseif ($hasRDHours && $ipHasHours) {
        $sql = "
        SELECT r.RentalID, r.CreatedAt, r.Status, r.Comments,
               c.FullName,
               {$qtyExpr} AS Quantity,
               i.Name AS ItemName,
               COALESCE(ip.DurationLabel, CONCAT(ip.DurationHours,' Hours')) AS DurationLabel,
               ip.Price
        FROM `{$T_RENTALS}` r
        JOIN `{$T_CUSTOMERS}`   c  ON c.CustomerID = r.CustomerID
        JOIN `{$T_RD}`          rd ON rd.RentalID  = r.RentalID
        JOIN `{$T_ITEMS}`       i  ON i.ItemID     = rd.ItemID
        JOIN `{$T_ITEMPRICING}` ip
             ON ip.ItemID = rd.ItemID AND ip.DurationHours = rd.DurationHours
        WHERE DATE(r.CreatedAt) BETWEEN ? AND ?
        ORDER BY r.CreatedAt DESC, r.RentalID DESC";
    } else {
        // Fallback determinístico: tomar el tier más barato por ítem
        $sql = "
        SELECT r.RentalID, r.CreatedAt, r.Status, r.Comments,
               c.FullName,
               {$qtyExpr} AS Quantity,
               i.Name AS ItemName,
               (SELECT ip2.DurationLabel
                  FROM `{$T_ITEMPRICING}` ip2
                 WHERE ip2.ItemID = rd.ItemID
                 ORDER BY ip2.Price ASC
                 LIMIT 1) AS DurationLabel,
               (SELECT ip2.Price
                  FROM `{$T_ITEMPRICING}` ip2
                 WHERE ip2.ItemID = rd.ItemID
                 ORDER BY ip2.Price ASC
                 LIMIT 1) AS Price
        FROM `{$T_RENTALS}` r
        JOIN `{$T_CUSTOMERS}` c  ON c.CustomerID = r.CustomerID
        JOIN `{$T_RD}`        rd ON rd.RentalID  = r.RentalID
        JOIN `{$T_ITEMS}`     i  ON i.ItemID     = rd.ItemID
        WHERE DATE(r.CreatedAt) BETWEEN ? AND ?
        ORDER BY r.CreatedAt DESC, r.RentalID DESC";
    }

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $start, $end);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $qty = (int)$row['Quantity'];
        $price = (float)$row['Price'];
        $row['LineTotal'] = $qty * $price;
        $grandTotal += $row['LineTotal'];
        $rows[] = $row;
    }
    $stmt->close();

} else {
    /* ---- esquema simple: sin rentaldetails; Rentals tiene ItemID (1 ítem por renta) ---- */
    // Trae rentals con item y (opcional) el tier más barato como proxy de precio
    $sql = "
    SELECT r.RentalID, r.CreatedAt, r.Status, r.Comments,
           c.FullName,
           i.Name AS ItemName,
           (SELECT ip.DurationLabel
              FROM `{$T_ITEMPRICING}` ip
             WHERE ip.ItemID = r.ItemID
             ORDER BY ip.Price ASC
             LIMIT 1) AS DurationLabel,
           CASE
             WHEN r.TotalPrice IS NOT NULL AND r.TotalPrice > 0 THEN r.TotalPrice
             ELSE (SELECT ip.Price FROM `{$T_ITEMPRICING}` ip
                    WHERE ip.ItemID = r.ItemID
                    ORDER BY ip.Price ASC
                    LIMIT 1)
           END AS Price
    FROM `{$T_RENTALS}` r
    JOIN `{$T_CUSTOMERS}` c ON c.CustomerID = r.CustomerID
    JOIN `{$T_ITEMS}`     i ON i.ItemID     = r.ItemID
    WHERE DATE(r.CreatedAt) BETWEEN ? AND ?
    ORDER BY r.CreatedAt DESC, r.RentalID DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $start, $end);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $row['Quantity'] = 1;
        $row['LineTotal'] = (float)($row['Price'] ?? 0); // 1 * precio
        $grandTotal += $row['LineTotal'];
        $rows[] = $row;
    }
    $stmt->close();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Rental History</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css"  rel="stylesheet">
<style>
  body{background:#f9f9f9;}
  .table thead th{background:#343a40;color:#fff}
  .quick-btns .btn{margin-right:.5rem;margin-bottom:.5rem}
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container-fluid">
    <a class="navbar-brand" href="../admin/dashboard.php">Admin Panel</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="admin_rental_overview.php">Bookings</a></li>
        <li class="nav-item"><a class="nav-link" href="final_booking_form_tiered.php">Create Booking</a></li>
        <li class="nav-item"><a class="nav-link" href="manage_items_crud.php">Inventory</a></li>
        <li class="nav-item"><a class="nav-link" href="add_item_with_tiers.php">Add Item</a></li>
        <li class="nav-item"><a class="nav-link active" href="admin_rental_history.php">History</a></li>
      </ul>
      <a href="logout.php" class="btn btn-outline-light btn-sm">🚪 Logout</a>
    </div>
  </div>
</nav>

<div class="container">
  <!-- FILTER BAR -->
  <div class="card shadow mb-4">
    <div class="card-body">
      <form class="row g-3" method="get" id="dateForm">
        <div class="col-md-4">
          <label class="form-label">From</label>
          <input type="text" class="form-control datepick" name="start" value="<?= htmlspecialchars($start) ?>">
        </div>
        <div class="col-md-4">
          <label class="form-label">To</label>
          <input type="text" class="form-control datepick" name="end" value="<?= htmlspecialchars($end) ?>">
        </div>
        <div class="col-md-4 d-flex align-items-end">
          <button class="btn btn-primary me-2" type="submit">Apply</button>
          <div class="quick-btns">
            <a class="btn btn-outline-secondary" href="?preset=today">Today</a>
            <a class="btn btn-outline-secondary" href="?preset=week">This Week</a>
            <a class="btn btn-outline-secondary" href="?preset=month">This Month</a>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- HISTORY TABLE -->
  <div class="card shadow">
    <div class="card-header bg-primary text-white">
      <h4 class="mb-0">Rental History (<?= htmlspecialchars($start) ?> → <?= htmlspecialchars($end) ?>)</h4>
    </div>
    <div class="card-body table-responsive">
      <table class="table table-bordered align-middle">
        <thead>
          <tr>
            <th>Date/Time</th>
            <th>Customer</th>
            <th>Item</th>
            <th>Qty</th>
            <th>Duration</th>
            <th>Unit Price (₡)</th>
            <th>Line Total (₡)</th>
            <th>Status</th>
            <th>Comments</th>
          </tr>
        </thead>
        <tbody>
        <?php if (!$rows): ?>
          <tr><td colspan="9" class="text-center">No rentals in this period.</td></tr>
        <?php else: foreach ($rows as $r): ?>
          <tr>
            <td><?= $r['CreatedAt'] ? date('Y-m-d H:i', strtotime($r['CreatedAt'])) : '' ?></td>
            <td><?= htmlspecialchars($r['FullName'] ?? '') ?></td>
            <td><?= htmlspecialchars($r['ItemName'] ?? '') ?></td>
            <td><?= (int)($r['Quantity'] ?? 1) ?></td>
            <td><?= htmlspecialchars($r['DurationLabel'] ?? '') ?></td>
            <td><?= number_format((float)($r['Price'] ?? 0), 0) ?></td>
            <td><strong><?= number_format((float)($r['LineTotal'] ?? 0), 0) ?></strong></td>
            <td><?= htmlspecialchars($r['Status'] ?? '') ?></td>
            <td><?= htmlspecialchars($r['Comments'] ?? '') ?></td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
        <?php if ($rows): ?>
        <tfoot>
          <tr>
            <th colspan="6" class="text-end">Grand Total:</th>
            <th colspan="3" class="text-start">₡<?= number_format($grandTotal, 0) ?></th>
          </tr>
        </tfoot>
        <?php endif; ?>
      </table>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>flatpickr(".datepick",{dateFormat:"Y-m-d"});</script>
</body>
</html>

