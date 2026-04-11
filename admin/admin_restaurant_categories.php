<?php
// admin/admin_restaurant_categories.php
include '../connect.php';

$error = '';
$success = '';

// ensure upload dir exists (you may need to create this folder manually on the server)
$uploadDir = '../uploads/restaurant_categories/';
if (!is_dir($uploadDir)) {
    @mkdir($uploadDir, 0775, true);
}

// simple slug generator
function make_slug($str) {
    $str = strtolower(trim($str));
    $str = preg_replace('/[^a-z0-9]+/i', '-', $str);
    $str = preg_replace('/-+/', '-', $str);
    return trim($str, '-');
}

// ----- HANDLE DELETE -----
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];

    // optional: delete image file
    $resImg = $conn->query("SELECT main_image FROM restaurant_categories WHERE id = $del_id");
    if ($resImg && $rowImg = $resImg->fetch_assoc()) {
        if (!empty($rowImg['main_image'])) {
            $path = $uploadDir . $rowImg['main_image'];
            if (file_exists($path)) {
                @unlink($path);
            }
        }
    }

    $conn->query("DELETE FROM restaurant_categories WHERE id = $del_id");
    $success = "Category deleted.";
}

// ----- HANDLE ADD / EDIT -----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    $name = trim($_POST['name'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $short_description = trim($_POST['short_description'] ?? '');
    $display_order = (int)($_POST['display_order'] ?? 0);
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    if ($slug === '' && $name !== '') {
        $slug = make_slug($name);
    }

    // handle image upload (optional)
    $newImageName = null;
    if (!empty($_FILES['main_image']['name']) && $_FILES['main_image']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['main_image']['name'], PATHINFO_EXTENSION);
        $base = 'cat_' . time() . '_' . mt_rand(1000, 9999);
        $newImageName = $base . '.' . $ext;
        $dest = $uploadDir . $newImageName;

        if (!move_uploaded_file($_FILES['main_image']['tmp_name'], $dest)) {
            $error = "Error uploading image.";
        }
    }

    if ($name === '' || $slug === '') {
        $error = "Name and slug are required.";
    }

    if ($error === '') {
        if ($action === 'add') {
            $sql = "INSERT INTO restaurant_categories
                    (name, slug, short_description, main_image, display_order, is_active)
                    VALUES (?,?,?,?,?,?)";
            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                $error = "Prepare failed: " . $conn->error;
            } else {
                $stmt->bind_param(
                    "ssssii",
                    $name,
                    $slug,
                    $short_description,
                    $newImageName,
                    $display_order,
                    $is_active
                );
                if ($stmt->execute()) {
                    $success = "Category added.";
                } else {
                    $error = "Error inserting: " . $stmt->error;
                }
            }
        } elseif ($action === 'edit') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id <= 0) {
                $error = "Invalid category ID.";
            } else {
                // get old image
                $oldImg = '';
                $resOld = $conn->query("SELECT main_image FROM restaurant_categories WHERE id = $id");
                if ($resOld && $ro = $resOld->fetch_assoc()) {
                    $oldImg = $ro['main_image'];
                }

                // if a new image uploaded, we replace
                $imgToStore = $oldImg;
                if ($newImageName !== null) {
                    // optional: delete old file
                    if ($oldImg) {
                        $oldPath = $uploadDir . $oldImg;
                        if (file_exists($oldPath)) {
                            @unlink($oldPath);
                        }
                    }
                    $imgToStore = $newImageName;
                }

                $sql = "UPDATE restaurant_categories
                        SET name = ?, slug = ?, short_description = ?, main_image = ?,
                            display_order = ?, is_active = ?, updated_at = NOW()
                        WHERE id = ?";
                $stmt = $conn->prepare($sql);
                if (!$stmt) {
                    $error = "Prepare failed: " . $conn->error;
                } else {
                    $stmt->bind_param(
                        "ssssiii",
                        $name,
                        $slug,
                        $short_description,
                        $imgToStore,
                        $display_order,
                        $is_active,
                        $id
                    );
                    if ($stmt->execute()) {
                        $success = "Category updated.";
                    } else {
                        $error = "Error updating: " . $stmt->error;
                    }
                }
            }
        }
    }
}

// if editing, load the row
$editCategory = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $resEdit = $conn->query("SELECT * FROM restaurant_categories WHERE id = $edit_id");
    if ($resEdit && $resEdit->num_rows > 0) {
        $editCategory = $resEdit->fetch_assoc();
    }
}

// get all categories for listing
$cats = $conn->query("SELECT * FROM restaurant_categories ORDER BY display_order, name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin – Restaurant Categories</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CDN for admin -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f5f5; }
        .navbar-brand { font-weight: 700; }
        .container-main { max-width: 1100px; margin-top: 30px; }
        .thumb-img { width: 80px; height: 60px; object-fit: cover; border-radius: 6px; }
        .card { box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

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

<div class="container container-main">

    <h1 class="mb-3">Restaurant Categories</h1>
    <p class="text-muted">Manage restaurant types: category name, slug, main image, short description and display order.</p>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <!-- ADD / EDIT FORM -->
    <div class="card mb-4">
      <div class="card-body">
        <h5 class="card-title">
          <?php echo $editCategory ? 'Edit Category' : 'Add New Category'; ?>
        </h5>

        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="action" value="<?php echo $editCategory ? 'edit' : 'add'; ?>">
            <?php if ($editCategory): ?>
                <input type="hidden" name="id" value="<?php echo (int)$editCategory['id']; ?>">
            <?php endif; ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Name *</label>
                    <input type="text" name="name" class="form-control" required
                           value="<?php echo htmlspecialchars($editCategory['name'] ?? ''); ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Slug *</label>
                    <input type="text" name="slug" class="form-control"
                           placeholder="e.g. pizza-pasta"
                           value="<?php echo htmlspecialchars($editCategory['slug'] ?? ''); ?>">
                    <div class="form-text">If empty, it will be generated from the name.</div>
                </div>

                <div class="col-md-12">
                    <label class="form-label">Short Description</label>
                    <input type="text" name="short_description" class="form-control"
                           value="<?php echo htmlspecialchars($editCategory['short_description'] ?? ''); ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Main Image (hero for this category)</label>
                    <input type="file" name="main_image" class="form-control">
                    <?php if ($editCategory && !empty($editCategory['main_image'])): ?>
                        <div class="mt-2">
                            <img src="../uploads/restaurant_categories/<?php echo htmlspecialchars($editCategory['main_image']); ?>"
                                 class="thumb-img" alt="">
                        </div>
                    <?php endif; ?>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Display Order</label>
                    <input type="number" name="display_order" class="form-control"
                           value="<?php echo (int)($editCategory['display_order'] ?? 0); ?>">
                </div>

                <div class="col-md-3 d-flex align-items-center">
                    <div class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active"
                               <?php
                               $active = $editCategory ? (int)$editCategory['is_active'] : 1;
                               echo $active ? 'checked' : '';
                               ?>>
                        <label class="form-check-label" for="is_active">
                            Active
                        </label>
                    </div>
                </div>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">
                    <?php echo $editCategory ? 'Save Changes' : 'Add Category'; ?>
                </button>
                <?php if ($editCategory): ?>
                    <a href="admin_restaurant_categories.php" class="btn btn-secondary ms-2">Cancel</a>
                <?php endif; ?>
            </div>
        </form>
      </div>
    </div>

    <!-- LIST OF CATEGORIES -->
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Existing Categories</h5>
        <div class="table-responsive">
          <table class="table table-striped align-middle">
            <thead>
              <tr>
                <th>#</th>
                <th>Image</th>
                <th>Name</th>
                <th>Slug</th>
                <th>Description</th>
                <th>Order</th>
                <th>Active</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
            <?php if ($cats && $cats->num_rows > 0): ?>
              <?php while($c = $cats->fetch_assoc()): ?>
                <tr>
                  <td><?php echo (int)$c['id']; ?></td>
                  <td>
                    <?php if (!empty($c['main_image'])): ?>
                      <img src="../uploads/restaurant_categories/<?php echo htmlspecialchars($c['main_image']); ?>"
                           class="thumb-img" alt="">
                    <?php else: ?>
                      <span class="text-muted">No image</span>
                    <?php endif; ?>
                  </td>
                  <td><?php echo htmlspecialchars($c['name']); ?></td>
                  <td><small><?php echo htmlspecialchars($c['slug']); ?></small></td>
                  <td><small><?php echo htmlspecialchars($c['short_description']); ?></small></td>
                  <td><?php echo (int)$c['display_order']; ?></td>
                  <td>
                    <?php if (!empty($c['is_active'])): ?>
                      <span class="badge bg-success">Active</span>
                    <?php else: ?>
                      <span class="badge bg-secondary">Inactive</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <a href="admin_restaurant_categories.php?edit=<?php echo (int)$c['id']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                    <a href="admin_restaurant_categories.php?delete=<?php echo (int)$c['id']; ?>"
                       class="btn btn-sm btn-outline-danger"
                       onclick="return confirm('Delete this category?');">
                       Delete
                    </a>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr><td colspan="8">No restaurant categories yet.</td></tr>
            <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
