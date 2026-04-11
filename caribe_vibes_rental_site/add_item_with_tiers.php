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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $category = $_POST["category"];
    $description = $_POST["description"];
    $qty = $_POST["qty"];
    $image = "";

    // Image Upload
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
        $targetDir = "img/";
        $fileName = basename($_FILES["image"]["name"]);
     $uniqueName = time() . "_" . $fileName;
$targetFile = $targetDir . $uniqueName;
if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
    $image = $uniqueName; // ✅ just save the filename in DB
}
    }

    $stmt = $conn->prepare("INSERT INTO Items (Name, Category, Description, QtyAvailable, ImageURL) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssis", $name, $category, $description, $qty, $image);
    $stmt->execute();
    $itemID = $stmt->insert_id;
    $stmt->close();

    // Insert pricing tiers
    $durations = $_POST["duration"];
    $hours = $_POST["hours"];
    $prices = $_POST["price"];

    $stmt = $conn->prepare("INSERT INTO ItemPricing (ItemID, DurationLabel, DurationHours, Price) VALUES (?, ?, ?, ?)");
    for ($i = 0; $i < count($durations); $i++) {
        if ($durations[$i] && $hours[$i] && $prices[$i]) {
            $stmt->bind_param("isid", $itemID, $durations[$i], $hours[$i], $prices[$i]);
            $stmt->execute();
        }
    }
    $stmt->close();

    $message = "<div class='alert alert-success mt-3'>✅ Item and pricing tiers added!</div>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Tiered Item</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
        <h2 class="mb-4 text-primary">➕ Add New Item with Tiered Pricing</h2>
        <?= $message ?>
        <form method="post" enctype="multipart/form-data">
            <div class="row g-3 mb-3">
                <div class="col-md-6"><input class="form-control" name="name" placeholder="Item Name" required></div>
                <div class="col-md-6"><input class="form-control" name="category" placeholder="Category" required></div>
                <div class="col-md-12"><textarea class="form-control" name="description" placeholder="Description"></textarea></div>
                <div class="col-md-6"><input type="number" class="form-control" name="qty" placeholder="Quantity Available" required></div>
                <div class="col-md-6"><input type="file" name="image" class="form-control" accept="image/*"></div>
            </div>

            <h5 class="mt-4">Pricing Tiers</h5>
            <div id="pricingRows">
                <div class="row g-2 mb-2">
                    <div class="col-md-4"><input class="form-control" name="duration[]" placeholder="Label (e.g. 1h, 3h)" required></div>
                    <div class="col-md-4"><input type="number" class="form-control" name="hours[]" placeholder="Hours (e.g. 1, 3)" required></div>
                    <div class="col-md-4"><input type="number" step="0.01" class="form-control" name="price[]" placeholder="Price ₡" required></div>
                </div>
            </div>
            <button type="button" class="btn btn-outline-secondary" onclick="addRow()">➕ Add More Tiers</button>

            <div class="text-center mt-4">
                <button class="btn btn-success btn-lg">💾 Save Item</button>
            </div>
        </form>
    </div>
</div>

<script>
function addRow() {
    const container = document.getElementById('pricingRows');
    const row = document.createElement('div');
    row.className = 'row g-2 mb-2';
    row.innerHTML = `
        <div class="col-md-4"><input class="form-control" name="duration[]" placeholder="Label (e.g. 1h, 3h)" required></div>
        <div class="col-md-4"><input type="number" class="form-control" name="hours[]" placeholder="Hours (e.g. 1, 3)" required></div>
        <div class="col-md-4"><input type="number" step="0.01" class="form-control" name="price[]" placeholder="Price ₡" required></div>
    `;
    container.appendChild(row);
}
</script>
</body>
</html>
