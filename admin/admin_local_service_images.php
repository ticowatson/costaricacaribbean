<?php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
    header("Location: index.php");
    exit;
}

include '../connect.php';

$service_id = isset($_GET['service_id']) ? (int)$_GET['service_id'] : 0;
if ($service_id <= 0) {
    die("Invalid service ID");
}

// Fetch basic service info
$stmt = $conn->prepare("SELECT id, name FROM local_services WHERE id = ?");
$stmt->bind_param("i", $service_id);
$stmt->execute();
$res = $stmt->get_result();
$service = $res->fetch_assoc();
$stmt->close();

if (!$service) {
    die("Service not found");
}

// Fetch existing images
$images = [];
$imgRes = $conn->query("
    SELECT id, image_url, caption, sort_order, image_role
    FROM local_service_images
    WHERE service_id = $service_id
    ORDER BY image_role = 'hero' DESC, sort_order ASC, id ASC
");
while ($row = $imgRes->fetch_assoc()) {
    $images[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Service Images | Costa Rica Caribbean</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

  <style>
    body { background-color: #f4f6f9; }
    .admin-page-wrapper { padding-top: 70px; }
    .thumb-img {
        width: 90px;
        height: 60px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #ddd;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">
      <i class="fa-solid fa-sun me-2"></i>
      <span>Costa Rica Caribbean</span> | Admin
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="adminNavbar">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="dashboard.php">
            <i class="fa-solid fa-gauge-high me-1"></i>Dashboard
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="admin_local_services.php">
            <i class="fa-solid fa-briefcase me-1"></i>Local Services
          </a>
        </li>
      </ul>
      <div class="d-flex">
        <a href="logout.php" class="btn btn-outline-light btn-sm">
          <i class="fa-solid fa-right-from-bracket me-1"></i>Logout
        </a>
      </div>
    </div>
  </div>
</nav>

<div class="admin-page-wrapper">
  <div class="container-fluid">
    <div class="row mb-4">
      <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
          <h1 class="h3 mb-1">Manage Images: <?php echo htmlspecialchars($service['name']); ?></h1>
          <p class="text-muted mb-0">Set hero image, captions and order (max 25 images).</p>
        </div>
        <div>
          <a href="admin_local_services.php" class="btn btn-outline-secondary">
            <i class="fa-solid fa-arrow-left-long me-1"></i>Back to Local Services
          </a>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-12 col-xl-10 col-xxl-8">
        <form action="save_local_service_images.php" method="POST" enctype="multipart/form-data" class="card shadow-sm">
          <div class="card-body">
            <input type="hidden" name="service_id" value="<?php echo $service_id; ?>">

            <!-- Existing images table -->
            <h5 class="mb-3">Existing Images</h5>

            <?php if (!empty($images)): ?>
              <div class="table-responsive mb-4">
                <table class="table align-middle">
                  <thead class="table-light">
                    <tr>
                      <th style="width:130px;">Role</th>
                      <th>Image</th>
                      <th>Caption</th>
                      <th style="width:90px;">Order</th>
                      <th>Delete</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($images as $img):
                        $id   = (int)$img['id'];
                        $role = $img['image_role']; // hero or gallery
                    ?>
                      <tr>
                        <td>
                          <select name="image_role[<?php echo $id; ?>]" class="form-select form-select-sm">
                            <option value="gallery" <?php echo ($role === 'gallery') ? 'selected' : ''; ?>>
                              Gallery
                            </option>
                            <option value="hero" <?php echo ($role === 'hero') ? 'selected' : ''; ?>>
                              Hero
                            </option>
                          </select>
                          <div class="form-text small">
                            Only one hero per service.
                          </div>
                        </td>
                        <td>
                          <?php $imgPath = '../uploads/services/' . $img['image_url']; ?>
                          <img src="<?php echo htmlspecialchars($imgPath); ?>" class="thumb-img mb-1">
                        </td>
                        <td>
                          <input 
                            type="text" 
                            name="caption[<?php echo $id; ?>]" 
                            class="form-control form-control-sm"
                            value="<?php echo htmlspecialchars($img['caption'] ?? ''); ?>">
                        </td>
                        <td>
                          <input 
                            type="number" 
                            name="sort_order[<?php echo $id; ?>]" 
                            class="form-control form-control-sm"
                            value="<?php echo (int)$img['sort_order']; ?>">
                        </td>
                        <td>
                          <div class="form-check">
                            <input 
                              class="form-check-input" 
                              type="checkbox" 
                              name="delete_ids[]" 
                              value="<?php echo $id; ?>">
                            <label class="form-check-label small">Delete</label>
                          </div>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            <?php else: ?>
              <p class="text-muted">No images yet for this service.</p>
            <?php endif; ?>

            <!-- Upload new images -->
            <h5 class="mb-3">Add New Images</h5>

            <p class="text-muted small">
              You can upload multiple images. Total (existing + new) will be limited to 25.
            </p>

            <div class="mb-3">
              <input 
                type="file" 
                name="new_images[]" 
                class="form-control" 
                accept="image/*" 
                multiple>
              <div class="form-text">
                Recommended: horizontal images, around 800×500px.
              </div>
            </div>

          </div>

          <div class="card-footer d-flex justify-content-between">
            <a href="admin_local_services.php" class="btn btn-outline-secondary">
              Cancel
            </a>
            <button type="submit" class="btn btn-primary">
              <i class="fa-solid fa-floppy-disk me-1"></i>Save Changes
            </button>
          </div>
        </form>
      </div>
    </div>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
