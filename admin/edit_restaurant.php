<?php
// admin/edit_restaurant.php
session_start();
include '../connect.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    die('Invalid restaurant ID');
}

// Restaurant
$sql = "SELECT * FROM restaurants WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$restaurant = $res->fetch_assoc();
$stmt->close();

if (!$restaurant) {
    die('Restaurant not found.');
}
// --------------------
// QR TRACKING (restaurant)
// --------------------
$qr_type = 'restaurant';
$entity_id = $id;

// Scans this month
$scanStmt = $conn->prepare("
  SELECT COUNT(*) AS c
  FROM qr_scans
  WHERE entity_type = ?
    AND entity_id = ?
    AND scanned_at >= DATE_FORMAT(NOW(), '%Y-%m-01')
");
$scanStmt->bind_param("si", $qr_type, $entity_id);
$scanStmt->execute();
$scanRow = $scanStmt->get_result()->fetch_assoc();
$scans_this_month = (int)($scanRow['c'] ?? 0);
$scanStmt->close();

// QR link + report link
$qr_url = "https://costaricacaribbean.com/qr.php?type={$qr_type}&id={$entity_id}";
$qr_admin_url = "admin_qr_scans.php?type={$qr_type}&id={$entity_id}";

// All categories
$cats_all = $conn->query("
    SELECT id, name
    FROM restaurant_categories
    WHERE is_active = 1
    ORDER BY display_order, name
");

// Selected categories
$selected_cats = [];
$resCats = $conn->query("
    SELECT category_id
    FROM restaurant_category_links
    WHERE restaurant_id = $id
");
while ($row = $resCats->fetch_assoc()) {
    $selected_cats[] = (int)$row['category_id'];
}

// All beaches
$beaches_all = $conn->query("SELECT id, name FROM beaches ORDER BY name");

// Selected beaches
$selected_beaches = [];
$resBeaches = $conn->query("
    SELECT beach_id
    FROM restaurant_beach_links
    WHERE restaurant_id = $id
");
while ($row = $resBeaches->fetch_assoc()) {
    $selected_beaches[] = (int)$row['beach_id'];
}

// Businesses for dropdown
$businesses_all = $conn->query("
    SELECT id, name
    FROM businesses
    ORDER BY name
");

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Restaurant #<?php echo $id; ?></title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php">Costa Rica Caribbean – Admin</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav"
            aria-controls="adminNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="adminNav">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="dashboard.php">Dashboard</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="admin_restaurants.php">Restaurants</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="admin_restaurant_categories.php">
            Restaurant Categories
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="mb-3 d-flex justify-content-between align-items-center">
    <h3>Edit Restaurant #<?php echo $id; ?></h3>
    <a href="admin_restaurants.php" class="btn btn-sm btn-secondary">← Back</a>
</div>
<div class="alert alert-light border d-flex flex-wrap justify-content-between align-items-center gap-2">
  <div>
    <div class="fw-bold">QR Tracking</div>
    <div class="small text-muted">
      Scans this month: <strong><?php echo $scans_this_month; ?></strong>
    </div>
  </div>

  <div class="d-flex flex-wrap gap-2 align-items-center">
    <input id="qrLinkInput"
           class="form-control form-control-sm"
           style="min-width: 340px;"
           type="text"
           readonly
           value="<?php echo htmlspecialchars($qr_url); ?>">

    <button type="button" class="btn btn-sm btn-primary" onclick="copyQrLink()">
      Copy QR Link
    </button>

    <a class="btn btn-sm btn-outline-secondary" href="<?php echo htmlspecialchars($qr_admin_url); ?>">
      View QR Report
    </a>
  </div>

  <div id="copyMsg" class="small text-success w-100" style="display:none;">
    ✅ Copied!
  </div>
</div>

<script>
function copyQrLink(){
  const input = document.getElementById('qrLinkInput');
  input.select();
  input.setSelectionRange(0, 99999);

  if (navigator.clipboard && window.isSecureContext) {
    navigator.clipboard.writeText(input.value).then(showCopyMsg).catch(() => {
      document.execCommand('copy');
      showCopyMsg();
    });
  } else {
    document.execCommand('copy');
    showCopyMsg();
  }
}

function showCopyMsg(){
  const msg = document.getElementById('copyMsg');
  msg.style.display = 'block';
  setTimeout(() => msg.style.display = 'none', 1400);
}
</script>

<form method="post" action="update_restaurant.php">
    <input type="hidden" name="id" value="<?php echo $id; ?>">

    <div class="row g-3">

        <!-- Business (REQUIRED, same logic as add_restaurant) -->
        <div class="col-md-6">
            <label class="form-label">Business (owner) *</label>
            <?php if ($businesses_all && $businesses_all->num_rows > 0): ?>
                <?php $current_business_id = (int)$restaurant['business_id']; ?>
                <select name="business_id" class="form-select" required>
                    <option value="">-- Select business --</option>
                    <?php while ($b = $businesses_all->fetch_assoc()): ?>
                        <?php
                        $bid   = (int)$b['id'];
                        $bname = htmlspecialchars($b['name']);
                        ?>
                        <option value="<?php echo $bid; ?>"
                            <?php echo ($bid === $current_business_id) ? 'selected' : ''; ?>>
                            <?php echo $bname; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <small class="form-text text-muted">
                    If the business is not in the list,
                    create it first in <strong>Admin → Businesses</strong>.
                </small>
            <?php else: ?>
                <div class="alert alert-warning">
                    There are no businesses yet. Create one first in
                    <strong>Admin → Businesses</strong>.
                </div>
                <input type="hidden" name="business_id" value="">
            <?php endif; ?>
        </div>

        <!-- BASIC INFO -->
        <div class="col-md-6">
            <label class="form-label">Name *</label>
            <input type="text" name="name" class="form-control"
                   value="<?php echo htmlspecialchars($restaurant['name']); ?>" required>
        </div>
<div class="col-md-6">
    <label class="form-label">Slug</label>
    <input type="text" name="slug" class="form-control"
           value="<?php echo htmlspecialchars($restaurant['slug'] ?? ''); ?>"
           placeholder="auto-generated if empty">
    <small class="text-muted">URL: /restaurants/your-slug</small>
</div>

        <div class="col-md-6">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control"
                   value="<?php echo htmlspecialchars($restaurant['phone']); ?>">
        </div>

        <div class="col-md-6">
            <label class="form-label">WhatsApp</label>
            <input type="text" name="whatsapp" class="form-control"
                   value="<?php echo htmlspecialchars($restaurant['whatsapp']); ?>">
        </div>

        <div class="col-md-6">
            <label class="form-label">Schedule</label>
            <input type="text" name="schedule" class="form-control"
                   value="<?php echo htmlspecialchars($restaurant['schedule']); ?>">
        </div>

        <div class="col-md-6">
            <label class="form-label">Location label</label>
            <input type="text" name="location_label" class="form-control"
                   value="<?php echo htmlspecialchars($restaurant['location_label']); ?>">
        </div>

        <div class="col-md-6">
            <label class="form-label">Website</label>
            <input type="text" name="website_url" class="form-control"
                   value="<?php echo htmlspecialchars($restaurant['website_url']); ?>">
        </div>

        <div class="col-md-6">
            <label class="form-label">Instagram</label>
            <input type="text" name="instagram_url" class="form-control"
                   value="<?php echo htmlspecialchars($restaurant['instagram_url'] ?? ''); ?>"
                   placeholder="https://www.instagram.com/tu_restaurante">
        </div>

        <div class="col-md-6">
            <label class="form-label">Facebook</label>
            <input type="text" name="facebook_url" class="form-control"
                   value="<?php echo htmlspecialchars($restaurant['facebook_url'] ?? ''); ?>"
                   placeholder="https://www.facebook.com/tu_restaurante">
        </div>

        <div class="col-md-6">
            <label class="form-label">TikTok</label>
            <input type="text" name="tiktok_url" class="form-control"
                   value="<?php echo htmlspecialchars($restaurant['tiktok_url'] ?? ''); ?>"
                   placeholder="https://www.tiktok.com/@tu_restaurante">
        </div>

        <div class="col-12">
            <label class="form-label">Google Maps URL</label>
            <input type="text" name="google_maps_url" class="form-control"
                   value="<?php echo htmlspecialchars($restaurant['google_maps_url']); ?>">
        </div>

        <div class="col-12">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3"><?php
                echo htmlspecialchars($restaurant['description']);
            ?></textarea>
        </div>
<div class="mb-3">
  <label class="form-label fw-semibold">
    Keywords (comma separated)
    <small class="text-muted d-block">Examples: ev, electric car, charging station, bombas, gasolinera</small>
  </label>
  <input type="text" class="form-control" name="keywords"
         value="<?php echo htmlspecialchars($restaurant['keywords'] ?? ''); ?>"
         placeholder="ev, electric car, charging station, bombas, gasolinera">
</div>


        <!-- Categories -->
        <div class="col-md-6">
            <label class="form-label">Categories (type of food)</label>
            <select name="category_ids[]" class="form-select" multiple size="6">
                <?php while($c = $cats_all->fetch_assoc()): ?>
                    <?php $cid = (int)$c['id']; ?>
                    <option value="<?php echo $cid; ?>"
                        <?php echo in_array($cid, $selected_cats) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($c['name']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
            <small class="text-muted">Hold CTRL (CMD on Mac) to select several.</small>
        </div>

        <!-- Beaches -->
        <div class="col-md-6">
            <label class="form-label">Beaches</label>
            <select name="beach_ids[]" class="form-select" multiple size="6">
                <?php while($b = $beaches_all->fetch_assoc()): ?>
                    <?php $bid = (int)$b['id']; ?>
                    <option value="<?php echo $bid; ?>"
                        <?php echo in_array($bid, $selected_beaches) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($b['name']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Flags -->
        <div class="col-md-4">
            <div class="form-check mt-4">
                <input class="form-check-input" type="checkbox" name="has_delivery" value="1"
                    id="deliv"
                    <?php echo $restaurant['has_delivery'] ? 'checked' : ''; ?>>
                <label class="form-check-label" for="deliv">Delivery</label>
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-check mt-4">
                <input class="form-check-input" type="checkbox" name="has_pickup" value="1"
                    id="pickup"
                    <?php echo $restaurant['has_pickup'] ? 'checked' : ''; ?>>
                <label class="form-check-label" for="pickup">Pickup</label>
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-check mt-4">
                <input class="form-check-input" type="checkbox" name="has_reservation" value="1"
                    id="resv"
                    <?php echo $restaurant['has_reservation'] ? 'checked' : ''; ?>>
                <label class="form-check-label" for="resv">Reservation</label>
            </div>
        </div>

        <!-- Status -->
        <div class="col-md-4">
            <label class="form-label">Status</label>
            <?php $status = $restaurant['status']; ?>
            <select name="status" class="form-select">
                <option value="active"   <?php echo $status === 'active'   ? 'selected' : ''; ?>>active</option>
                <option value="pending"  <?php echo $status === 'pending'  ? 'selected' : ''; ?>>pending</option>
                <option value="inactive" <?php echo $status === 'inactive' ? 'selected' : ''; ?>>inactive</option>
            </select>
        </div>
        
        <!-- Homepage Featured -->
<div class="col-md-4">
  <div class="form-check mt-4">
    <input class="form-check-input" type="checkbox" name="show_on_homepage" value="1" id="show_home"
      <?php echo !empty($restaurant['show_on_homepage']) ? 'checked' : ''; ?>>
    <label class="form-check-label" for="show_home">Show on Homepage (Featured)</label>
  </div>
</div>

<div class="col-md-4">
  <label class="form-label">Homepage Priority</label>
  <input type="number" name="homepage_priority" class="form-control"
         value="<?php echo (int)($restaurant['homepage_priority'] ?? 0); ?>" min="0" step="1">
  <small class="text-muted">Higher shows first (Founder: 100, Premium: 50)</small>
</div>

        

        <!-- NOTE: removed User, Trial, Monthly price from restaurant.
             Those are now controlled at business/subscription level. -->

    </div>

    <div class="mt-4">
        <button type="submit" class="btn btn-primary">Save changes</button>
        <a href="admin_restaurants.php" class="btn btn-secondary">Cancel</a>
    </div>

</form>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
