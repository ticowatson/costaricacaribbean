<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
require_once '../connect.php';
$conn->set_charset('utf8mb4');

/* helpers for case-sensitive servers */
function isIdent(string $s): bool { return (bool)preg_match('/^[A-Za-z0-9_]+$/', $s); }
function tableExists(mysqli $conn, string $t): bool {
  if (!isIdent($t)) return false;
  $t = $conn->real_escape_string($t);
  $res = $conn->query("SHOW TABLES LIKE '{$t}'");
  return $res && $res->num_rows > 0;
}
function pickTable(mysqli $conn, array $candidates): string {
  foreach ($candidates as $t) if (tableExists($conn, $t)) return $t;
  throw new RuntimeException('Missing tables: '.implode(', ', $candidates));
}

/* resolve real table names */
$T_ITEMS       = pickTable($conn, ['items','Items']);
$T_ITEMPRICING = pickTable($conn, ['itempricing','ItemPricing']);

/* fetch items */
$items = $conn->query("
  SELECT ItemID, Name, ImageURL, QtyAvailable, COALESCE(Status,'Available') AS Status
  FROM `{$T_ITEMS}`
  ORDER BY Name ASC
");

$all_items = [];
/* prepared statement for pricing */
$stmtP = $conn->prepare("
  SELECT PriceID, ItemID, DurationLabel, DurationHours, Price
  FROM `{$T_ITEMPRICING}`
  WHERE ItemID = ?
  ORDER BY COALESCE(DurationHours, 999999), Price ASC
");

while ($item = $items->fetch_assoc()) {
    // (opcional) si quieres ocultar items no disponibles:
    // if (strcasecmp($item['Status'], 'Available') !== 0) continue;

    $itemID = (int)$item['ItemID'];
    $item['prices'] = [];

    $stmtP->bind_param("i", $itemID);
    $stmtP->execute();
    $pricing = $stmtP->get_result();
    while ($row = $pricing->fetch_assoc()) {
        $item['prices'][] = $row;
    }
    $all_items[] = $item;
}
$stmtP->close();
$conn->close();
?>


<!DOCTYPE html>

<html lang="en">
<head>
<meta charset="utf-8"/>
<title>Book Rental</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container-fluid">
    <a class="navbar-brand" href="../admin/dashboard.php">Admin Panel</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="admin_rental_overview.php">Bookings</a></li>
        <li class="nav-item"><a class="nav-link" href="final_booking_form_tiered.php">Create Booking</a></li>
        <li class="nav-item"><a class="nav-link" href="manage_items_crud.php">Inventory</a></li>
        <li class="nav-item"><a class="nav-link" href="add_item_with_tiers.php">Add Item</a></li>
        <li class="nav-item"><a class="nav-link active" href="admin_rental_history.php">History</a></li>
      </ul>
      <a href="logout.php" class="btn btn-outline-light btn-sm">🚪 Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
<div class="card shadow p-4">
<h2 class="mb-4 text-primary">📆 Reserve Your Rental</h2>
<form action="process_booking.php" method="POST">
<div class="row mb-3">
<div class="col-md-4"><input class="form-control" name="FullName" placeholder="Full Name" required=""/></div>
<div class="col-md-4"><input class="form-control" name="email" placeholder="Email" required=""/></div>
<div class="col-md-4"><input class="form-control" name="Phone" placeholder="Phone" required=""/></div>
</div>
<div class="row mb-3">
<div class="col-md-6"><input class="form-control" name="IDPassport" placeholder="ID / Passport" required=""/></div>
<div class="col-md-6"><input class="form-control" name="Lodging" placeholder="Lodging or Hotel Name" required=""/></div>
</div>
<h5>🧳 Choose Your Items</h5>
<div class="row mb-4">
<div class="col-md-6">
<label>Do you want it delivered?</label>
<select class="form-select" id="deliverySelect" name="delivery">
<option value="no">No</option>
<option value="yes">Yes (Free Delivery)</option>
</select>
<small id="freeDeliveryMsg" style="color: red; display: none;">
  Delivery time will be set automatically starting at 9:00 AM. If the request is made after 4 PM, it will begin the next day at 9:00 AM.
</small>

</div>
<div class="col-md-6" id="deliveryTimeField" style="display:none;">
<label>Delivery Time (auto set from start):</label>
<input class="form-control" id="deliveryTime" name="delivery_time" readonly="" type="text"/>
</div>
</div>
<div class="row row-cols-1 row-cols-md-4 g-3 mb-4">
<?php foreach ($all_items as $item): ?>
<div class="col text-center border p-2">
<img src="img/<?= $item['ImageURL'] ?>" style="max-width:100%; height:150px; object-fit:cover;"/><br/>
<strong><?= $item['Name'] ?></strong>
<select class="form-select mt-2 item-qty"
        data-prices='<?= htmlspecialchars(json_encode($item["prices"]), ENT_QUOTES, "UTF-8") ?>'
        name="item_qty[<?= (int)$item['ItemID'] ?>]">
<option value="">QTY</option>
<?php for ($i = 1; $i <= $item['QtyAvailable']; $i++): ?>
<option value="<?= $i ?>"><?= $i ?></option>
<?php endfor; ?>

</select>

<select class="form-select mt-2 item-duration" data-item-id="<?= $item['ItemID'] ?>" name="item_duration[<?= $item['ItemID'] ?>]">
  <option value="">-- Duration --</option>
  <?php foreach ($item['prices'] as $price): ?>
    <option value="<?= $price['DurationHours'] ?>" data-price="<?= $price['Price'] ?>">
      <?= $price['DurationLabel'] ?> - ₡<?= number_format($price['Price']) ?>
    </option>
  <?php endforeach; ?>
</select>

</div>
<?php endforeach; ?>
</div>
<div class="row mb-4">
<div class="col-md-6">
<label>Start Time:</label>
<input class="form-control" id="startTime" name="start" required="" type="datetime-local"/>
<div id="rentalSummary" class="mt-3 mb-3"></div>
</div>
<div class="col-md-6">
</div>
</div>
<div class="row mb-4">
<div class="col-md-6" id="deliveryTimeField" style="display:none;">
<label>Delivery Time (auto set from start):</label>
<input class="form-control" id="deliveryTime" name="delivery_time" readonly="" type="text"/>
</div>
</div>
<div class="mb-3">
<label>Deposit Type:</label>
<select class="form-select" name="deposit_type">
<option value="passport">Passport</option>
<option value="license">Driver License</option>
<option value="cash">Cash</option>

</select>
</div>
<div class="mb-3">
  <label>Additional Comments:</label>
  <textarea class="form-control" name="comments" rows="3" placeholder="Any special requests or notes..."></textarea>
</div>

<div class="text-end">
<h4>Total: <span id="totalPrice">₡0.00</span></h4>
<div id="rentalSummary" class="mt-4"></div>
<button class="btn btn-success btn-lg">✅ Confirm Booking</button>
</div>
</form>
</div>
</div>


</script>


<script>
    // Get Costa Rica time from server (PHP)
    const costaRicaNow = new Date("<?= date('Y-m-d\TH:i:s', time()) ?>");
    const crHour = costaRicaNow.getHours();

    document.getElementById("deliverySelect").addEventListener("change", function () {
        const isFree = this.value === "yes";
        const message = document.getElementById("freeDeliveryMsg");
        const deliveryInput = document.getElementById("startTime");

        if (isFree) {
            message.style.display = "block";

            let deliveryTime = new Date(costaRicaNow);

            if (crHour >= 16) {
                deliveryTime.setDate(deliveryTime.getDate() + 1);
                deliveryTime.setHours(9, 0, 0, 0);
            } else {
                deliveryTime.setHours(crHour + 1, 0, 0, 0);
                if (deliveryTime.getHours() < 9) {
                    deliveryTime.setHours(9, 0, 0, 0);
                }
            }

            const yyyy = deliveryTime.getFullYear();
            const mm = String(deliveryTime.getMonth() + 1).padStart(2, '0');
            const dd = String(deliveryTime.getDate()).padStart(2, '0');
            const hh = String(deliveryTime.getHours()).padStart(2, '0');
            const mi = String(deliveryTime.getMinutes()).padStart(2, '0');

            deliveryInput.value = `${yyyy}-${mm}-${dd}T${hh}:${mi}`;
        } else {
            message.style.display = "none";
            deliveryInput.value = "";
        }
    });
</script>


<script>
document.addEventListener("DOMContentLoaded", () => {
    const totalPriceDisplay = document.getElementById("totalPrice");

    function updateTotal() {
        let total = 0;
        document.querySelectorAll(".item-qty").forEach(qtySelect => {
            const itemBlock = qtySelect.closest(".col");
            const durationSelect = itemBlock.querySelector(".item-duration");

            const qty = parseInt(qtySelect.value) || 0;
            const selectedOption = durationSelect.options[durationSelect.selectedIndex];
            const price = selectedOption && selectedOption.dataset.price ? parseFloat(selectedOption.dataset.price) : 0;

            total += qty * price;
        });

        totalPriceDisplay.textContent = "₡" + total.toLocaleString("en-US", {minimumFractionDigits: 2});
    }

    document.querySelectorAll(".item-qty, .item-duration").forEach(select => {
        select.addEventListener("change", updateTotal);
    });
});
</script>


<script>
document.addEventListener("DOMContentLoaded", () => {
    const startInput = document.getElementById("startTime");
    const summaryDiv = document.getElementById("rentalSummary");

    function updateSummary() {
        const startTime = new Date(startInput.value);
        if (isNaN(startTime.getTime())) {
            summaryDiv.innerHTML = "";
            return;
        }

        let summaryHTML = "<h5>Rental Summary</h5><ul class='list-group'>";
        document.querySelectorAll(".item-qty").forEach(qtySelect => {
            const itemBlock = qtySelect.closest(".col");
            const durationSelect = itemBlock.querySelector(".item-duration");
            const nameElement = itemBlock.querySelector("strong");

            const qty = parseInt(qtySelect.value);
            const selectedOption = durationSelect.options[durationSelect.selectedIndex];
            const durationHours = selectedOption?.value ? parseInt(selectedOption.value) : 0;

            if (qty > 0 && durationHours > 0) {
                const endTime = new Date(startTime.getTime() + durationHours * 60 * 60 * 1000);
                const itemName = nameElement?.innerText || "Item";

                summaryHTML += `<li class='list-group-item'>${qty} × ${itemName} → ends at ${endTime.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}</li>`;
            }
        });

        summaryHTML += "</ul>";
        summaryDiv.innerHTML = summaryHTML;
    }

    // Update summary when start time or item data changes
    startInput.addEventListener("change", updateSummary);
    document.querySelectorAll(".item-qty, .item-duration").forEach(el => {
        el.addEventListener("change", updateSummary);
    });
});
</script>

</body>
</html>


