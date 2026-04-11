<?php
// admin/restaurant_images.php
include '../connect.php';

$restaurant_id = (int)($_GET['restaurant_id'] ?? 0);
if ($restaurant_id <= 0) {
    die("Invalid restaurant ID.");
}

// get restaurant name (for header)
$resRest = $conn->query("SELECT name, main_photo FROM restaurants WHERE id = $restaurant_id");
if (!$resRest || $resRest->num_rows === 0) {
    die("Restaurant not found.");
}
$restaurant = $resRest->fetch_assoc();

$message = "";

// handle upload
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {

        $image_type = $_POST['image_type'] ?? 'gallery'; // hero | gallery | menu
        if (!in_array($image_type, ['hero','gallery','menu'])) {
            $image_type = 'gallery';
        }

        $caption = trim($_POST['caption'] ?? '');

        // make sure upload dir exists
        $uploadDir = '../uploads/restaurants/';
        if (!is_dir($uploadDir)) {
            @mkdir($uploadDir, 0775, true);
        }

        $ext   = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $fname = 'rest_' . $restaurant_id . '_' . time() . '_' . mt_rand(1000,9999) . '.' . $ext;
        $target = $uploadDir . $fname;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {

            // determine next display_order for this restaurant
            $nextOrder = 1;
            $resOrder = $conn->query("SELECT COALESCE(MAX(display_order),0)+1 AS next_order FROM restaurant_images WHERE restaurant_id = $restaurant_id");
            if ($resOrder && $rowOrder = $resOrder->fetch_assoc()) {
                $nextOrder = (int)$rowOrder['next_order'];
            }

            // insert into restaurant_images
            $sql = "INSERT INTO restaurant_images (restaurant_id, image_path, image_type, caption, display_order)
                    VALUES (?,?,?,?,?)";
            $stmt = $conn->prepare($sql);
            if ($stmt) {
                $stmt->bind_param("isssi", $restaurant_id, $fname, $image_type, $caption, $nextOrder);
                $stmt->execute();
            }

            // if this is a hero image, also update restaurants.main_photo
            if ($image_type === 'hero') {
                $safeName = $conn->real_escape_string($fname);
                $conn->query("UPDATE restaurants SET main_photo = '$safeName' WHERE id = $restaurant_id");
            }

            $message = "Image uploaded successfully.";
        } else {
            $message = "Error moving uploaded file.";
        }
    } else {
        $message = "Please select an image file.";
    }
}

// get all images
$imgs = $conn->query("
    SELECT *
    FROM restaurant_images
    WHERE restaurant_id = $restaurant_id
    ORDER BY image_type = 'hero' DESC,
             image_type = 'menu' DESC,
             display_order, id
");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Restaurant Images – <?php echo htmlspecialchars($restaurant['name']); ?></title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <style>
    body { background:#f5f5f5; }
    .thumb-img { width:100%; height:160px; object-fit:cover; border-radius:6px 6px 0 0; }
    .badge-type { text-transform:uppercase; font-size:0.7rem; }
  </style>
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
  <div class="container">
    <a href="admin_restaurants.php" class="btn btn-sm btn-secondary mb-3">&larr; Back to Restaurants</a>

    <h3>Images for: <?php echo htmlspecialchars($restaurant['name']); ?></h3>

    <?php if ($message): ?>
      <div class="alert alert-info mt-2"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <div class="card my-3">
      <div class="card-body">
        <h5 class="card-title">Upload Image</h5>
        <form method="post" enctype="multipart/form-data" class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Image file</label>
            <input type="file" name="image" class="form-control" required>
          </div>

          <div class="col-md-3">
            <label class="form-label">Image type</label>
            <select name="image_type" class="form-select">
              <option value="hero">Hero / Main image</option>
              <option value="gallery" selected>Gallery image</option>
              <option value="menu">Menu image</option>
            </select>
            <div class="form-text">
              <strong>Hero</strong> will also set the main image of the restaurant.
            </div>
          </div>

          <div class="col-md-5">
            <label class="form-label">Caption (optional)</label>
            <input type="text" name="caption" class="form-control"
                   placeholder="e.g. Front of the restaurant, dessert plate, menu page 1">
          </div>

          <div class="col-12">
            <button class="btn btn-primary">Upload</button>
          </div>
        </form>
      </div>
    </div>

    <?php if ($imgs && $imgs->num_rows > 0): ?>
      <div class="row g-3">
        <?php while($img = $imgs->fetch_assoc()): ?>
          <?php
            $path    = "../uploads/restaurants/" . $img['image_path'];
            $type    = $img['image_type'];
            $caption = $img['caption'] ?? '';
            $badgeClass = 'bg-secondary';
            if ($type === 'hero') $badgeClass = 'bg-success';
            elseif ($type === 'menu') $badgeClass = 'bg-warning text-dark';
          ?>
          <div class="col-md-3">
            <div class="card h-100">
              <img src="<?php echo htmlspecialchars($path); ?>" class="thumb-img" alt="">
              <div class="card-body">
                <span class="badge <?php echo $badgeClass; ?> badge-type mb-2">
                  <?php echo strtoupper($type); ?>
                </span>
                <?php if ($caption): ?>
                  <p class="small mb-1 mb-2"><?php echo htmlspecialchars($caption); ?></p>
                <?php endif; ?>

                <?php if ($type !== 'hero'): ?>
                  <!-- Set as Hero button -->
                  <a href="set_restaurant_hero.php?id=<?php echo (int)$img['id']; ?>&restaurant_id=<?php echo $restaurant_id; ?>"
                     class="btn btn-sm btn-outline-success mb-1">
                    Set as Hero
                  </a>
                <?php endif; ?>
                <br>
                <a href="delete_restaurant_image.php?id=<?php echo (int)$img['id']; ?>&restaurant_id=<?php echo $restaurant_id; ?>"
                   class="btn btn-sm btn-danger"
                   onclick="return confirm('Delete image?');">
                   Delete
                </a>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    <?php else: ?>
      <p>No images yet for this restaurant.</p>
    <?php endif; ?>
  </div>

</body>
</html>
