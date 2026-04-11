<?php
// admin/edit_service_category.php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
    header("Location: index.php");
    exit;
}

include '../connect.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    die("Invalid category ID");
}

// Fetch category
$stmt = $conn->prepare("
    SELECT id, name, parent_id, main_image
    FROM service_categories
    WHERE id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$cat = $res->fetch_assoc();
$stmt->close();

if (!$cat) {
    die("Category not found.");
}

$error = "";

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');

    if ($name === '') {
        $error = "Name is required.";
    } else {
        // Keep current image by default
        $main_image_name = $cat['main_image'];

        // Allow image change for BOTH categories and subcategories
        if (!empty($_FILES['main_image']['name']) && $_FILES['main_image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/service_categories/';
            $origName  = $_FILES['main_image']['name'];
            $ext       = strtolower(pathinfo($origName, PATHINFO_EXTENSION));

            // Allowed extensions
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

            if (in_array($ext, $allowed)) {
                // Ensure directory exists
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0775, true);
                }

                // Safe file name based on category name
                $safeName = preg_replace('/[^a-zA-Z0-9_-]/', '_', strtolower($name));
                $newFile  = $safeName . '_' . time() . '.' . $ext;
                $target   = $uploadDir . $newFile;

                if (move_uploaded_file($_FILES['main_image']['tmp_name'], $target)) {
                    // Delete old file if exists
                    if (!empty($main_image_name)) {
                        $oldPath = $uploadDir . $main_image_name;
                        if (is_file($oldPath)) {
                            @unlink($oldPath);
                        }
                    }
                    $main_image_name = $newFile;
                }
            }
        }

        // Update DB
        $stmt = $conn->prepare("
            UPDATE service_categories
            SET name = ?, main_image = ?
            WHERE id = ?
        ");
        $stmt->bind_param("ssi", $name, $main_image_name, $id);
        $stmt->execute();
        $stmt->close();

        header("Location: admin_service_categories.php?msg=updated");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Service Category</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link 
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
    rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-lg-6 col-md-8">
      <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h1 class="h5 mb-0">
            Edit <?php echo $cat['parent_id'] ? 'Subcategory' : 'Category'; ?>
          </h1>
          <a href="admin_service_categories.php" class="btn btn-sm btn-outline-secondary">
            Back
          </a>
        </div>

        <div class="card-body">
          <?php if ($error): ?>
            <div class="alert alert-danger">
              <?php echo htmlspecialchars($error); ?>
            </div>
          <?php endif; ?>

          <form action="" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
              <label class="form-label">
                <?php echo $cat['parent_id'] ? 'Subcategory Name' : 'Category Name'; ?>
              </label>
              <input
                type="text"
                name="name"
                class="form-control"
                value="<?php echo htmlspecialchars($cat['name']); ?>"
                required
              >
            </div>

            <div class="mb-3">
              <label class="form-label">
                Image (<?php echo $cat['parent_id'] ? 'Subcategory' : 'Category'; ?>)
              </label>

              <?php if (!empty($cat['main_image'])): ?>
                <div class="mb-2">
                  <img
                    src="<?php echo '../uploads/service_categories/' . htmlspecialchars($cat['main_image']); ?>"
                    alt="Category image"
                    style="max-width: 280px; height: auto; border-radius: 8px; border:1px solid #ddd;">
                </div>
              <?php else: ?>
                <p class="text-muted mb-2">No image uploaded yet.</p>
              <?php endif; ?>

              <input type="file" name="main_image" class="form-control" accept="image/*">
              <small class="text-muted">
                Upload a new image to replace the current one (optional).
              </small>
            </div>

            <div class="d-flex justify-content-end">
              <button type="submit" class="btn btn-primary">
                Save Changes
              </button>
            </div>
          </form>
        </div>

      </div>
    </div>
  </div>
</div>

<script 
  src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>
</body>
</html>
