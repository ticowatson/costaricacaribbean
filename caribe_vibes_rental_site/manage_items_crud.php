<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: ../login.php");
    exit;
}
?>
<?php

include '../connect.php';
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";
if (isset($_GET['saved'])) {
    $message = "<div class='alert alert-success'>✅ Pricing updated successfully.</div>";
}
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $result = $conn->query("SELECT ImageURL FROM items WHERE ItemID = $id");
    if ($result && $row = $result->fetch_assoc()) {
        $imgPath = "img/" . $row['ImageURL'];
        if (file_exists($imgPath)) unlink($imgPath);
    }
    $conn->query("DELETE FROM items WHERE ItemID = $id");
    $conn->query("DELETE FROM itempricing WHERE ItemID = $id");
    $message = "<div class='alert alert-danger'>🗑 Item and pricing deleted.</div>";
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update_id"])) {
    $id = $_POST["update_id"];
    $name = $_POST["name"];
    $category = $_POST["category"];
    $description = $_POST["description"];
    $qty = $_POST["qty"];
    $deposit = $_POST["deposit"];
    $image = $_POST["image"];

    $stmt = $conn->prepare("UPDATE items SET Name=?, Category=?, Description=?, QtyAvailable=?, Deposit=?, ImageURL=? WHERE ItemID=?");
    $stmt->bind_param("sssidsi", $name, $category, $description, $qty, $deposit, $image, $id);
    $stmt->execute();
    $stmt->close();
    $message = "<div class='alert alert-success'>✅ Item updated successfully.</div>";
}

$items = $conn->query("SELECT * FROM items");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Items + Modals</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        img.thumb { width: 80px; height: auto; border-radius: 6px; }
        .modal-backdrop.show { opacity: 0.5; }
    </style>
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
    <div class="card p-4 shadow">
        <h2 class="text-primary mb-4">🛠 Manage Rental Items</h2>
        <?php echo $message; ?>
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Name</th><th>Category</th><th>Qty</th><th>Deposit</th><th>Image</th><th>Description</th><th>Pricing</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($row = $items->fetch_assoc()):
                $itemID = $row['ItemID'];
            ?>
                <tr>
                    <form method="post">
                        <input type="hidden" name="update_id" value="<?= $itemID ?>">
                        <td><input name="name" class="form-control" value="<?= htmlspecialchars($row['Name']) ?>"></td>
                        <td><input name="category" class="form-control" value="<?= htmlspecialchars($row['Category']) ?>"></td>
                        <td><input type="number" name="qty" class="form-control" value="<?= $row['QtyAvailable'] ?>"></td>
                        <td><input type="number" step="0.01" name="deposit" class="form-control" value="<?= $row['Deposit'] ?>"></td>
                        <td class="text-center">
                            <img id="thumb<?= $itemID ?>" src="img/<?= htmlspecialchars($row['ImageURL']) ?>" class="thumb mb-2"><br>
                            <input type="hidden" name="image" value="<?= htmlspecialchars($row['ImageURL']) ?>">
                            <button type="button" class="btn btn-sm btn-outline-info mt-1" data-bs-toggle="modal" data-bs-target="#imageModal<?= $itemID ?>">Change</button>
                        </td>
                        <td><textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($row['Description']) ?></textarea></td>
                        <td class="text-center">
                            <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#pricingModal<?= $itemID ?>">🕒 Edit</button>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-success">💾</button>
                            <a href="?delete=<?= $itemID ?>" onclick="return confirm('Delete this item and its pricing?')" class="btn btn-sm btn-danger">🗑</a>
                        </td>
                    </form>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
// Render modals outside the table
$items->data_seek(0);
while ($row = $items->fetch_assoc()):
$itemID = $row['ItemID'];
?>

<!-- Image Modal -->
<div class="modal fade" id="imageModal<?= $itemID ?>" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="uploadForm<?= $itemID ?>" class="modal-content" enctype="multipart/form-data">
      <div class="modal-header">
        <h5 class="modal-title">Change Image - <?= htmlspecialchars($row['Name']) ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="file" name="image" accept="image/*" class="form-control" required>
        <input type="hidden" name="item_id" value="<?= $itemID ?>">
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Upload</button>
      </div>
    </form>
  </div>
</div>

<!-- Pricing Modal -->
<div class="modal fade" id="pricingModal<?= $itemID ?>" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form method="post" action="update_pricing_modal.php" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Pricing - <?= htmlspecialchars($row['Name']) ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="item_id" value="<?= $itemID ?>">
        <div id="pricingRows<?= $itemID ?>">
        <?php
        $prices = $conn->query("SELECT * FROM itempricing WHERE ItemID = $itemID");
        while ($p = $prices->fetch_assoc()):
        ?>
          <div class="row g-2 mb-2">
            <input type="hidden" name="price_id[]" value="<?= $p['PriceID'] ?>">
            <div class="col-md-4"><input class="form-control" name="duration[]" value="<?= $p['DurationLabel'] ?>" required></div>
            <div class="col-md-3"><input type="number" class="form-control" name="hours[]" value="<?= $p['DurationHours'] ?>" required></div>
            <div class="col-md-3"><input type="number" class="form-control" step="0.01" name="price[]" value="<?= $p['Price'] ?>" required></div>
            <div class="col-md-2"><input type="checkbox" name="delete[]" value="<?= $p['PriceID'] ?>"> 🗑</div>
          </div>
        <?php endwhile; ?>
        </div>
        <button type="button" class="btn btn-outline-secondary mt-2" onclick="addPricingRow(<?= $itemID ?>)">➕ Add Row</button>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">💾 Save Pricing</button>
      </div>
    </form>
  </div>
</div>

<script>
document.getElementById("uploadForm<?= $itemID ?>").addEventListener("submit", function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    fetch("upload_image.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === "success") {
            document.getElementById("thumb<?= $itemID ?>").src = "img/" + data.filename;
            alert("Image updated!");
        } else {
            alert("Upload failed: " + data.message);
        }
        const modal = bootstrap.Modal.getInstance(document.getElementById("imageModal<?= $itemID ?>"));
        modal.hide();
    });
});
</script>

<?php endwhile; ?>

<script>
function addPricingRow(id) {
    const container = document.getElementById("pricingRows" + id);
    const row = document.createElement("div");
    row.className = "row g-2 mb-2";
    row.innerHTML = `
        <input type="hidden" name="price_id[]" value="new">
        <div class="col-md-4"><input class="form-control" name="duration[]" placeholder="Label" required></div>
        <div class="col-md-3"><input type="number" class="form-control" name="hours[]" placeholder="Hours" required></div>
        <div class="col-md-3"><input type="number" step="0.01" class="form-control" name="price[]" placeholder="₡ Price" required></div>
        <div class="col-md-2"></div>
    `;
    container.appendChild(row);
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>



