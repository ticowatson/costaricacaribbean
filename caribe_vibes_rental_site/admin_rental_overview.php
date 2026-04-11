<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: ../login.php");
    exit;
}

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
require_once '../connect.php';
$conn->set_charset('utf8mb4');

/* -------- helpers -------- */
function isIdent(string $s): bool { return (bool)preg_match('/^[A-Za-z0-9_]+$/', $s); }
function tableExists(mysqli $conn, string $t): bool {
    if (!isIdent($t)) return false;
    $t = $conn->real_escape_string($t);
    $res = $conn->query("SHOW TABLES LIKE '{$t}'");
    return $res && $res->num_rows > 0;
}
function colExists(mysqli $conn, string $t, string $c): bool {
    if (!isIdent($t) || !isIdent($c)) return false;
    $t = $conn->real_escape_string($t);
    $c = $conn->real_escape_string($c);
    $res = $conn->query("SHOW COLUMNS FROM `{$t}` LIKE '{$c}'");
    return $res && $res->num_rows > 0;
}
function pickTable(mysqli $conn, array $candidates): string {
    foreach ($candidates as $t) if (tableExists($conn, $t)) return $t;
    throw new RuntimeException('Missing tables: '.implode(', ', $candidates));
}

/* -------- resolve table names (case-sensitive en Linux) -------- */
$T_RENTALS     = pickTable($conn, ['rentals','Rentals']);
$T_CUSTOMERS   = pickTable($conn, ['customers','Customers']);
$T_ITEMS       = pickTable($conn, ['items','Items']);
$T_ITEMPRICING = tableExists($conn,'itempricing') ? 'itempricing' : (tableExists($conn,'ItemPricing') ? 'ItemPricing' : null);
$T_RD          = tableExists($conn,'rentaldetails') ? 'rentaldetails' :
                 (tableExists($conn,'rentalDetails') ? 'rentalDetails' :
                 (tableExists($conn,'RentalDetails') ? 'RentalDetails' : null));

/* -------- main list: rentals + customers -------- */
$sql = "
SELECT r.RentalID, r.CustomerID, r.ItemID, r.StartDateTime, r.DepositType, r.Status, r.CreatedAt, r.Comments, r.TotalPrice,
       c.FullName, c.Email, c.Phone
FROM `{$T_RENTALS}` r
JOIN `{$T_CUSTOMERS}` c ON r.CustomerID = c.CustomerID
ORDER BY r.CreatedAt DESC
";
$rentals = $conn->query($sql);

/* -------- decide details path -------- */
$useDetails = ($T_RD !== null); // existe tabla rentaldetails
$hasPricingID      = $useDetails ? colExists($conn, $T_RD, 'PricingID')      : false;
$hasRDLabel        = $useDetails ? colExists($conn, $T_RD, 'DurationLabel')  : false;
$hasRDHours        = $useDetails ? colExists($conn, $T_RD, 'DurationHours')  : false;
$ipHasLabel        = $T_ITEMPRICING ? colExists($conn, $T_ITEMPRICING, 'DurationLabel') : false;
$ipHasHours        = $T_ITEMPRICING ? colExists($conn, $T_ITEMPRICING, 'DurationHours') : false;

$detailStmt = null;
if ($useDetails) {
    if ($hasPricingID) {
        $detailSql = "
        SELECT rd.Quantity, i.Name, ip.Price, ip.DurationLabel
        FROM `{$T_RD}` rd
        JOIN `{$T_ITEMS}` i        ON rd.ItemID = i.ItemID
        JOIN `{$T_ITEMPRICING}` ip ON ip.PricingID = rd.PricingID
        WHERE rd.RentalID = ?
        ORDER BY i.Name ASC
        ";
    } elseif ($hasRDLabel && $ipHasLabel) {
        $detailSql = "
        SELECT rd.Quantity, i.Name, ip.Price, ip.DurationLabel
        FROM `{$T_RD}` rd
        JOIN `{$T_ITEMS}` i ON rd.ItemID = i.ItemID
        JOIN `{$T_ITEMPRICING}` ip
          ON ip.ItemID = rd.ItemID
         AND ip.DurationLabel = rd.DurationLabel
        WHERE rd.RentalID = ?
        ORDER BY i.Name ASC
        ";
    } elseif ($hasRDHours && $ipHasHours) {
        $detailSql = "
        SELECT rd.Quantity, i.Name, ip.Price,
               COALESCE(ip.DurationLabel, CONCAT(ip.DurationHours, ' Hours')) AS DurationLabel
        FROM `{$T_RD}` rd
        JOIN `{$T_ITEMS}` i ON rd.ItemID = i.ItemID
        JOIN `{$T_ITEMPRICING}` ip
          ON ip.ItemID = rd.ItemID
         AND ip.DurationHours = rd.DurationHours
        WHERE rd.RentalID = ?
        ORDER BY i.Name ASC
        ";
    } else {
        // fallback determinístico por ítem (tier más barato)
        $detailSql = "
        SELECT rd.Quantity, i.Name,
               (SELECT ip2.Price
                  FROM `{$T_ITEMPRICING}` ip2
                 WHERE ip2.ItemID = rd.ItemID
                 ORDER BY ip2.Price ASC
                 LIMIT 1) AS Price,
               (SELECT ip2.DurationLabel
                  FROM `{$T_ITEMPRICING}` ip2
                 WHERE ip2.ItemID = rd.ItemID
                 ORDER BY ip2.Price ASC
                 LIMIT 1) AS DurationLabel
        FROM `{$T_RD}` rd
        JOIN `{$T_ITEMS}` i ON rd.ItemID = i.ItemID
        WHERE rd.RentalID = ?
        ORDER BY i.Name ASC
        ";
    }
    $detailStmt = $conn->prepare($detailSql);
}

/* -------- build array -------- */
$rentalData = [];
while ($rental = $rentals->fetch_assoc()) {
    $rentalID = (int)$rental['RentalID'];
    $rental['items'] = [];
    $rental['total'] = (float)($rental['TotalPrice'] ?? 0);

    if ($useDetails && $detailStmt) {
        $detailStmt->bind_param("i", $rentalID);
        $detailStmt->execute();
        $details = $detailStmt->get_result();

        $computedTotal = 0.0;
        while ($item = $details->fetch_assoc()) {
            $qty   = (int)($item['Quantity'] ?? 1);
            $price = (float)($item['Price'] ?? 0);
            $name  = $item['Name'] ?? 'Item';
            $label = $item['DurationLabel'] ?? '';
            $rental['items'][] = $label ? "{$qty} × {$name} ({$label})" : "{$qty} × {$name}";
            $computedTotal += $qty * $price;
        }
        // Si no hay TotalPrice en rentals, usa el calculado
        if ($rental['total'] <= 0 && $computedTotal > 0) {
            $rental['total'] = $computedTotal;
        }
    } else {
        /* --- ESQUEMA SIMPLE: 1 item por renta en Rentals.ItemID --- */
        $itemName = null;
        if (!empty($rental['ItemID'])) {
            $stmt = $conn->prepare("SELECT Name FROM `{$T_ITEMS}` WHERE ItemID = ?");
            $stmt->bind_param("i", $rental['ItemID']);
            $stmt->execute();
            $resI = $stmt->get_result();
            if ($rowI = $resI->fetch_assoc()) $itemName = $rowI['Name'];
            $stmt->close();
        }
        if ($itemName) {
            $rental['items'][] = "1 × {$itemName}";
        } else {
            $rental['items'][] = "—";
        }

        // Si no hay TotalPrice, intenta un precio de respaldo
        if ($rental['total'] <= 0 && $T_ITEMPRICING && !empty($rental['ItemID'])) {
            $stmt = $conn->prepare("
                SELECT Price FROM `{$T_ITEMPRICING}` WHERE ItemID = ? ORDER BY Price ASC LIMIT 1
            ");
            $stmt->bind_param("i", $rental['ItemID']);
            $stmt->execute();
            $resP = $stmt->get_result();
            if ($rowP = $resP->fetch_assoc()) $rental['total'] = (float)$rowP['Price'];
            $stmt->close();
        }
    }

    $rentalData[] = $rental;
}
if ($detailStmt) $detailStmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin - Rentals Overview</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f9f9f9; }
    .table thead th { background-color: #343a40; color: white; }
    .status-badge { font-size: 0.85rem; }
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

<div class="container mt-5">
  <div class="card shadow">
    <div class="card-header bg-primary text-white">
      <h4 class="mb-0">📋 All Rentals</h4>
    </div>
    <div class="card-body">
      <table class="table table-bordered table-hover align-middle">
        <thead>
          <tr>
            <th>#</th>
            <th>Customer</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Start Date</th>
            <th>Created At</th>
            <th>Deposit Type</th>
            <th>Status</th>
            <th>Items (Duration)</th>
            <th>Total (₡)</th>
            <th>Comments</th>
            <th>Update Status</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($rentalData as $index => $r): ?>
          <tr>
            <td><?= $index + 1 ?></td>
            <td><?= htmlspecialchars($r['FullName'] ?? '') ?></td>
            <td><?= htmlspecialchars($r['Email'] ?? '') ?></td>
            <td><?= htmlspecialchars($r['Phone'] ?? '') ?></td>
            <td><?= $r['StartDateTime'] ? date("Y-m-d H:i", strtotime($r['StartDateTime'])) : '' ?></td>
            <td><?= !empty($r['CreatedAt']) ? date("Y-m-d H:i", strtotime($r['CreatedAt'])) : '' ?></td>
            <td><?= htmlspecialchars($r['DepositType'] ?? '') ?></td>
            <td><span class="badge bg-info status-badge"><?= htmlspecialchars($r['Status'] ?? '') ?></span></td>
            <td>
              <ul class="mb-0">
                <?php foreach ($r['items'] as $item): ?>
                  <li><?= htmlspecialchars($item) ?></li>
                <?php endforeach; ?>
              </ul>
            </td>
            <td><strong>₡<?= number_format((float)$r['total'], 0) ?></strong></td>
            <td><?= nl2br(htmlspecialchars($r['Comments'] ?? '')) ?></td>
            <td style="min-width: 160px;">
              <form method="POST" action="update_rental_status.php" class="d-flex">
                <input type="hidden" name="rental_id" value="<?= (int)$r['RentalID'] ?>">
                <select name="status" class="form-select form-select-sm me-2">
                  <option <?= ($r['Status'] ?? '') === 'Rented' ? 'selected' : '' ?>>Rented</option>
                  <option <?= ($r['Status'] ?? '') === 'Returned' ? 'selected' : '' ?>>Returned</option>
                  <option <?= ($r['Status'] ?? '') === 'Canceled' ? 'selected' : '' ?>>Canceled</option>
                </select>
                <button class="btn btn-sm btn-primary">✔</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</body>
</html>
