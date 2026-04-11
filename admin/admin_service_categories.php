<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if (!isset($_SESSION['admin_user_id'])) {
    header("Location: index.php");
    exit;
}

include('../connect.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Costa Rica Caribbean - Service Categories</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 CSS -->
    <link 
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
      rel="stylesheet" 
      integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" 
      crossorigin="anonymous"
    >

    <!-- Font Awesome -->
    <link 
      rel="stylesheet" 
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" 
      integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" 
      crossorigin="anonymous" 
      referrerpolicy="no-referrer"
    />

    <style>
        body {
            background-color: #f4f6f9;
        }

        .admin-page-wrapper {
            padding-top: 70px; /* space for fixed navbar */
        }

        .navbar-brand span {
            font-weight: 600;
        }

        .page-title {
            font-weight: 600;
        }

        .card {
            border-radius: 0.75rem;
        }

        .table thead th {
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .table td,
        .table th {
            vertical-align: middle;
        }

        .small-text-muted {
            font-size: 0.85rem;
        }

        .sub-row td:first-child {
            padding-left: 2.5rem;
        }

        .sub-arrow {
            color: #6c757d;
            margin-right: 0.3rem;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">
            <i class="fa-solid fa-sun me-2"></i>
            <span>Costa Rica Caribbean</span> | Admin
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar" aria-controls="adminNavbar" aria-expanded="false" aria-label="Toggle navigation">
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
                    <a class="nav-link" href="admin_local_services.php">
                        <i class="fa-solid fa-briefcase me-1"></i>Local Services
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="admin_service_categories.php">
                        <i class="fa-solid fa-layer-group me-1"></i>Service Categories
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
        <!-- PAGE HEADER -->
        <div class="row mb-4">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="page-title h3 mb-1">Service Categories</h1>
                    <p class="text-muted small-text-muted mb-0">
                        Main categories and their subcategories for Local Services.
                    </p>
                </div>
                <div class="d-flex gap-2">
                    <a href="admin_local_services.php" class="btn btn-outline-secondary">
                        <i class="fa-solid fa-briefcase me-1"></i>Manage Services
                    </a>
                    <button 
                      type="button" 
                      class="btn btn-primary"
                      data-bs-toggle="modal" 
                      data-bs-target="#addCategoryModal">
                        <i class="fa-solid fa-plus me-1"></i>New Category
                    </button>
                    <button 
                      type="button" 
                      class="btn btn-outline-primary"
                      data-bs-toggle="modal" 
                      data-bs-target="#addSubcategoryModal">
                        <i class="fa-solid fa-plus me-1"></i>New Subcategory
                    </button>
                </div>
            </div>
        </div>

        <!-- MAIN CARD -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Name</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php
                                $main_cats = $conn->query("SELECT * FROM service_categories WHERE parent_id IS NULL ORDER BY name ASC");

                                if ($main_cats && $main_cats->num_rows > 0):
                                    while ($main = $main_cats->fetch_assoc()):
                                ?>
                                    <!-- MAIN CATEGORY ROW -->
                                    <tr>
                                        <td>
                                            <strong><?= htmlspecialchars($main['name']) ?></strong>
                                        </td>
                                        <td class="text-end">
                                            <a 
                                              class="btn btn-sm btn-secondary me-1" 
                                              href="edit_service_category.php?id=<?= (int)$main['id'] ?>">
                                                <i class="fa-solid fa-pen-to-square me-1"></i>Edit
                                            </a>
                                            <a 
                                              class="btn btn-sm btn-danger"
                                              href="delete_service_category.php?id=<?= (int)$main['id'] ?>"
                                              onclick="return confirm('Are you sure you want to delete this category?');">
                                                <i class="fa-solid fa-trash-can me-1"></i>Delete
                                            </a>
                                        </td>
                                    </tr>

                                    <?php
                                    // SUBCATEGORIES for this main category
                                    $subcats = $conn->query("SELECT * FROM service_categories WHERE parent_id = {$main['id']} ORDER BY name ASC");
                                    while ($sub = $subcats->fetch_assoc()):
                                    ?>
                                        <tr class="sub-row">
                                            <td>
                                                <span class="sub-arrow">↳</span>
                                                <?= htmlspecialchars($sub['name']) ?>
                                            </td>
                                            <td class="text-end">
                                                <a 
                                                  class="btn btn-sm btn-outline-secondary me-1" 
                                                  href="edit_service_category.php?id=<?= (int)$sub['id'] ?>">
                                                    <i class="fa-solid fa-pen-to-square me-1"></i>Edit
                                                </a>
                                                <a 
                                                  class="btn btn-sm btn-outline-danger"
                                                  href="delete_service_category.php?id=<?= (int)$sub['id'] ?>"
                                                  onclick="return confirm('Are you sure you want to delete this subcategory?');">
                                                    <i class="fa-solid fa-trash-can me-1"></i>Delete
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>

                                <?php
                                    endwhile;
                                else:
                                ?>
                                    <tr>
                                        <td colspan="2" class="text-center text-muted py-4">
                                            No service categories found. Use <strong>New Category</strong> or <strong>New Subcategory</strong>.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div> <!-- /table-responsive -->
                    </div> <!-- /card-body -->
                </div> <!-- /card -->
            </div>
        </div>
    </div>
</div>

<!-- ADD CATEGORY (MAIN CATEGORY) MODAL -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-md modal-dialog-centered">
    <div class="modal-content">
      <form action="add_category.php" method="POST" enctype="multipart/form-data">

        <div class="modal-header">
          <h5 class="modal-title">Add New Service Category</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Category Name</label>
            <input type="text" name="name" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Main Image (optional)</label>
            <input type="file" name="main_image" class="form-control">
            <small class="text-muted">Recommended: 800×500px horizontal image</small>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Save Category</button>
        </div>

      </form>
    </div>
  </div>
</div>


<!-- ADD SUBCATEGORY MODAL -->
<div class="modal fade" id="addSubcategoryModal" tabindex="-1" aria-labelledby="addSubcategoryModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
    <form method="post" action="add_service_subcategory.php" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title" id="addSubcategoryModalLabel">Add New Subcategory</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Subcategory Name</label>
            <input type="text" name="name" class="form-control" required>
          </div>

          <div class="mb-0">
            <label class="form-label">Parent Category</label>
            <select name="parent_id" class="form-select" required>
              <option value="">Select parent category</option>
              <?php
              $parents = $conn->query("SELECT id, name FROM service_categories WHERE parent_id IS NULL ORDER BY name ASC");
              while ($parent = $parents->fetch_assoc()):
              ?>
                <option value="<?= (int)$parent['id'] ?>">
                  <?= htmlspecialchars($parent['name']) ?>
                </option>
              <?php endwhile; ?>
            </select>
          </div>
       <div class="mb-3">
        <label class="form-label">Subcategory Image (optional)</label>
       <input type="file" name="subcat_image" />
    </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Save Subcategory</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script 
  src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" 
  integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" 
  crossorigin="anonymous">
</script>

</body>
</html>
