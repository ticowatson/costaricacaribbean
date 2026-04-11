<?php
// admin/add_restaurant.php
session_start();
include '../connect.php';

// Categories
$cats_all = $conn->query("SELECT id, name FROM restaurant_categories WHERE is_active = 1 ORDER BY display_order, name");

// Beaches (for links table)
$beaches_all = $conn->query("SELECT id, name FROM beaches ORDER BY name");



// Businesses for dropdown (rename table/columns if needed)
$businesses_all = $conn->query("
    SELECT id, name
    FROM businesses
    ORDER BY name
");

if (!$businesses_all) {
    die("Businesses query failed: " . $conn->error);
}


?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Add Restaurant</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php">Costa Rica Caribbean – Admin</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav" aria-controls="adminNav" aria-expanded="false" aria-label="Toggle navigation">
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
          <a class="nav-link active" aria-current="page" href="admin_restaurant_categories.php">Restaurant Categories</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
    <div class="mb-3 d-flex justify-content-between align-items-center">
        <h3>Add Restaurant</h3>
        <a href="admin_restaurants.php" class="btn btn-sm btn-secondary">← Back</a>
    </div>

    <form method="post" action="save_restaurant.php">
        <div class="row g-3">
<!-- Business (REQUIRED) -->
<div class="col-md-6">
    <label class="form-label">Business (owner) *</label>
    <?php if ($businesses_all && $businesses_all->num_rows > 0): ?>
        <select name="business_id" class="form-select" required>
            <option value="">-- Select business --</option>
            <?php while($b = $businesses_all->fetch_assoc()): ?>
                <option value="<?php echo (int)$b['id']; ?>">
                    <?php echo htmlspecialchars($b['name']); ?>
                </option>
            <?php endwhile; ?>
        </select>
        <small class="form-text text-muted">
            If the business is not in the list, create it first in <strong>Admin → Businesses</strong>.
        </small>
    <?php else: ?>
        <div class="alert alert-warning">
            There are no businesses yet. Create one first in <strong>Admin → Businesses</strong>.
        </div>
        <input type="hidden" name="business_id" value="">
    <?php endif; ?>
</div>

   <div class="col-md-6">
                <label class="form-label">Name *</label>
                <input type="text" name="name" class="form-control" required>
            </div>
<div class="col-md-6">
  <label class="form-label">Slug (optional)</label>
  <input type="text" name="slug" class="form-control"
         placeholder="leave blank to auto-generate (example: soda-el-patty)">
  <small class="text-muted">Used for the URL: /restaurants/your-slug</small>
</div>
            <div class="col-md-6">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control">
            </div>

            <div class="col-md-6">
                <label class="form-label">WhatsApp</label>
                <input type="text" name="whatsapp" class="form-control">
            </div>

            <div class="col-md-6">
                <label class="form-label">Schedule</label>
                <input type="text" name="schedule" class="form-control"
                       placeholder="Mon–Sun 11:00–21:00">
            </div>

            <div class="col-md-6">
                <label class="form-label">Location label</label>
                <input type="text" name="location_label" class="form-control"
                       placeholder="Cahuita centro">
            </div>

            <div class="col-md-6">
                <label class="form-label">Website</label>
                <input type="text" name="website_url" class="form-control"
                       placeholder="https://www.myrestaurant.com">
            </div>
<div class="col-md-6">
    <label class="form-label">Instagram</label>
    <input type="text" name="instagram_url" class="form-control"
           placeholder="https://www.instagram.com/tu_restaurante">
</div>

<div class="col-md-6">
    <label class="form-label">Facebook</label>
    <input type="text" name="facebook_url" class="form-control"
           placeholder="https://www.facebook.com/tu_restaurante">
</div>

<div class="col-md-6">
    <label class="form-label">TikTok</label>
    <input type="text" name="tiktok_url" class="form-control"
           placeholder="https://www.tiktok.com/@tu_restaurante">
</div>

            <div class="col-12">
                <label class="form-label">Google Maps URL</label>
                <input type="text" name="google_maps_url" class="form-control">
            </div>

            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3"></textarea>
            </div>
<div class="col-12">
  <label class="form-label fw-semibold">
    Keywords (comma separated)
    <small class="text-muted d-block">Examples: ev, electric car, charging station, bombas, gasolinera</small>
  </label>
  <input type="text" name="keywords" class="form-control"
         placeholder="ev, electric car, charging station, bombas, gasolinera">
</div>
            <!-- Categories (multi) -->
            <div class="col-md-6">
                <label class="form-label">Categories (type of food)</label>
                <select name="category_ids[]" class="form-select" multiple size="6">
                    <?php while($c = $cats_all->fetch_assoc()): ?>
                        <option value="<?php echo (int)$c['id']; ?>">
                            <?php echo htmlspecialchars($c['name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <small class="text-muted">Hold CTRL (CMD on Mac) to select several.</small>
            </div>

            <!-- Beaches (multi) -->
            <div class="col-md-6">
                <label class="form-label">Beaches</label>
                <select name="beach_ids[]" class="form-select" multiple size="6">
                    <?php while($b = $beaches_all->fetch_assoc()): ?>
                        <option value="<?php echo (int)$b['id']; ?>">
                            <?php echo htmlspecialchars($b['name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <small class="text-muted">You can choose multiple beaches (for links).</small>
            </div>

            <!-- Flags -->
            <div class="col-md-4">
                <div class="form-check mt-4">
                    <input class="form-check-input" type="checkbox" name="has_delivery" value="1" id="deliv">
                    <label class="form-check-label" for="deliv">Delivery</label>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-check mt-4">
                    <input class="form-check-input" type="checkbox" name="has_pickup" value="1" id="pickup">
                    <label class="form-check-label" for="pickup">Pickup</label>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-check mt-4">
                    <input class="form-check-input" type="checkbox" name="has_reservation" value="1" id="resv">
                    <label class="form-check-label" for="resv">Reservation</label>
                </div>
            </div>

            <!-- Status -->
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="active">active</option>
                    <option value="pending">pending</option>
                    <option value="inactive">inactive</option>
                </select>
            </div>
<!-- Homepage Featured -->
<div class="col-md-4">
  <div class="form-check mt-4">
    <input class="form-check-input" type="checkbox" name="show_on_homepage" value="1" id="show_home">
    <label class="form-check-label" for="show_home">Show on Homepage (Featured)</label>
  </div>
</div>

<div class="col-md-4">
  <label class="form-label">Homepage Priority</label>
  <input type="number" name="homepage_priority" class="form-control" value="0" min="0" step="1">
  <small class="text-muted">Higher shows first (Founder: 100, Premium: 50)</small>
</div>



  </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary">Save restaurant</button>
            <a href="admin_restaurants.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
