<?php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
    header("Location: index.php");
    exit;
}

include '../connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Costa Rica Caribbean - Admin Local Services</title>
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

        .badge-beach {
            background-color: #e0f7fa;
            color: #006064;
            margin: 0 2px 2px 0;
            font-size: 0.75rem;
        }

        .badge-category {
            background-color: #fff3e0;
            color: #e65100;
            margin: 0 2px 2px 0;
            font-size: 0.75rem;
        }

        .table td,
        .table th {
            vertical-align: middle;
        }

        .small-text-muted {
            font-size: 0.85rem;
        }

        /* Modal layout improvements */
        #addServiceModal .modal-dialog {
            max-width: 900px;
        }

        #addServiceModal .modal-content {
            max-height: calc(100vh - 3.5rem);
            border-radius: 0.75rem;
        }

        #addServiceModal .modal-body {
            overflow-y: auto;
            background-color: #f4f6f9;
        }

        #addServiceModal .form-section {
            background-color: #ffffff;
            border-radius: 0.75rem;
            padding: 1rem 1.25rem;
            margin-bottom: 1rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08);
        }

        #addServiceModal .form-section-title {
            font-size: 0.9rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #6c757d;
            margin-bottom: 0.75rem;
        }

        #addServiceModal .form-label {
            font-weight: 500;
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
                    <a class="nav-link active" aria-current="page" href="admin_local_services.php">
                        <i class="fa-solid fa-briefcase me-1"></i>Local Services
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="admin_service_categories.php">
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
        <!-- PAGE HEADER ROW -->
        <div class="row mb-4">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="page-title h3 mb-1">Manage Local Services</h1>
                    <p class="text-muted small-text-muted mb-0">
                        Add, edit and organize local services by beach and category.
                    </p>
                </div>
                <div class="d-flex gap-2">
                    <a href="admin_service_categories.php" class="btn btn-outline-secondary">
                        <i class="fa-solid fa-layer-group me-1"></i>Categories
                    </a>
                    <button 
                      type="button" 
                      class="btn btn-primary"
                      data-bs-toggle="modal" 
                      data-bs-target="#addServiceModal">
                        <i class="fa-solid fa-plus me-1"></i>Add New Service
                    </button>
                </div>
            </div>
        </div>

        <!-- MAIN CARD -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <!-- TABLE -->
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle mb-0">
                      <thead class="table-light">
    <tr>
        <th>Name</th>
        <th>Business</th>
        <th style="min-width:180px;">Categories</th>
        <th style="min-width:160px;">Beaches</th>
        <th>Phone / WhatsApp</th>
        <th>Website / Social</th>
          <th>Homepage</th>
        <th>Content</th>
        <th class="text-end">Actions</th>
      
    </tr>
</thead>
                                <tbody>
                                    <?php
$sql = "
    SELECT 
        s.id, 
        s.name, 
                s.show_on_homepage,
        s.homepage_priority,

        s.contact_info,
        s.whatsapp,
        s.website_url,
        s.facebook_url,
        s.instagram_url,
        s.tiktok_url,
        s.google_maps_url,
        biz.name AS business_name,
        GROUP_CONCAT(DISTINCT c.name ORDER BY c.name SEPARATOR ', ') AS categories, 
        GROUP_CONCAT(DISTINCT b.name ORDER BY b.name SEPARATOR ', ') AS beaches
    FROM local_services s
    LEFT JOIN businesses biz ON s.business_id = biz.id
    LEFT JOIN service_beach_links bl ON s.id = bl.service_id
    LEFT JOIN beaches b ON bl.beach_id = b.id
    LEFT JOIN service_category_links scl ON s.id = scl.service_id
    LEFT JOIN service_categories c ON scl.category_id = c.id
    GROUP BY s.id
    ORDER BY s.name
";




                                    $result = $conn->query($sql);
                                    if ($result && $result->num_rows > 0):
                                        while ($row = $result->fetch_assoc()):
                                            $cats  = $row['categories'] ? explode(', ', $row['categories']) : [];
                                            $bechs = $row['beaches'] ? explode(', ', $row['beaches']) : [];
                                    ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                                            <td>
    <?php 
    if (!empty($row['business_name'])) {
        echo htmlspecialchars($row['business_name']);
    } else {
        echo '<span class="text-muted">—</span>';
    }
    ?>
</td>

                                            <td>
                                                
                                                <?php if (!empty($cats)): ?>
                                                    <?php foreach ($cats as $cat): ?>
                                                        <span class="badge badge-category"><?php echo htmlspecialchars($cat); ?></span>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <span class="text-muted">—</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if (!empty($bechs)): ?>
                                                    <?php foreach ($bechs as $bname): ?>
                                                        <span class="badge badge-beach"><?php echo htmlspecialchars($bname); ?></span>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <span class="text-muted">—</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php
                                                    $contact = trim(($row['contact_info'] ?? '') . ' ' . ($row['whatsapp'] ?? ''));
                                                    echo $contact !== '' ? htmlspecialchars($contact) : '<span class="text-muted">—</span>';
                                                ?>
                                            </td>
<td>
    <?php
        $hasWeb = !empty($row['website_url']);
        $hasFb  = !empty($row['facebook_url']);
        $hasIg  = !empty($row['instagram_url']);
        $hasTt  = !empty($row['tiktok_url']);
        $hasMap = !empty($row['google_maps_url']);

        if ($hasWeb || $hasFb || $hasIg || $hasTt || $hasMap):
    ?>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <?php if ($hasWeb): ?>
                <a 
                  href="<?php echo htmlspecialchars($row['website_url']); ?>" 
                  target="_blank" 
                  class="btn btn-sm btn-outline-primary">
                    <i class="fa-solid fa-globe me-1"></i> Website
                </a>
            <?php endif; ?>

            <?php if ($hasFb): ?>
                <a 
                  href="<?php echo htmlspecialchars($row['facebook_url']); ?>" 
                  target="_blank" 
                  class="btn btn-sm btn-outline-secondary">
                    <i class="fab fa-facebook-f me-1"></i> Facebook
                </a>
            <?php endif; ?>

            <?php if ($hasIg): ?>
                <a 
                  href="<?php echo htmlspecialchars($row['instagram_url']); ?>" 
                  target="_blank" 
                  class="btn btn-sm btn-outline-secondary">
                    <i class="fab fa-instagram me-1"></i> Instagram
                </a>
            <?php endif; ?>

            <?php if ($hasTt): ?>
                <a 
                  href="<?php echo htmlspecialchars($row['tiktok_url']); ?>" 
                  target="_blank" 
                  class="btn btn-sm btn-outline-secondary">
                    <i class="fab fa-tiktok me-1"></i> TikTok
                </a>
            <?php endif; ?>

            <?php if ($hasMap): ?>
                <a 
                  href="<?php echo htmlspecialchars($row['google_maps_url']); ?>" 
                  target="_blank" 
                  class="btn btn-sm btn-outline-success">
                    <i class="fa-solid fa-map-location-dot me-1"></i> Map
                </a>
            <?php endif; ?>
        </div>
    
    <?php else: ?>
        <span class="text-muted">—</span>
    <?php endif; ?>
</td>
<td>
  <?php if ((int)$row['show_on_homepage'] === 1): ?>
    <span class="badge bg-success">Yes</span>
    <span class="badge bg-dark">Priority: <?php echo (int)$row['homepage_priority']; ?></span>
  <?php else: ?>
    <span class="badge bg-secondary">No</span>
  <?php endif; ?>
</td>

   <td>
        <a href="admin_service_detail.php?service_id=<?php echo (int)$row['id']; ?>"
           class="btn btn-sm btn-info">
           Content
        </a>
      </td>
                                            <td class="text-end">
                                                 <a 
      class="btn btn-sm btn-outline-info me-1"
      href="admin_local_service_images.php?service_id=<?php echo (int)$row['id']; ?>">
        <i class="fa-solid fa-images me-1"></i>Images
    </a>
                                                <a 
                                                  class="btn btn-sm btn-outline-secondary me-1" 
                                                  href="edit_local_service.php?id=<?php echo (int)$row['id']; ?>">
                                                    <i class="fa-solid fa-pen-to-square"></i>Edit
                                                </a>
                                                <a 
                                                  class="btn btn-sm btn-outline-danger"
                                                  href="delete_local_service.php?id=<?php echo (int)$row['id']; ?>"
                                                  onclick="return confirm('Are you sure you want to delete this service?');">
                                                    <i class="fa-solid fa-trash-can"></i>Delete
                                                </a>
                                            </td>
                                        </tr>
                                    <?php
                                        endwhile;
                                    else:
                                    ?>
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">
                                                No services found yet. Click 
                                                <strong>“Add New Service”</strong> 
                                                to create one.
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

<!-- ADD SERVICE MODAL -->
<div class="modal fade" id="addServiceModal" tabindex="-1" aria-labelledby="addServiceModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <form action="add_local_service.php" method="POST" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title" id="addServiceModalLabel">Add New Service</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">

          <!-- Section 1: Location (Beaches & Categories) -->
          <div class="form-section">
            <div class="form-section-title">Location & Category</div>

            <!-- Beaches -->
            <div class="mb-3">
              <label class="form-label">Beaches</label>
              <select name="beach_ids[]" class="form-select" multiple required>
                <?php
                $beaches = $conn->query("SELECT id, name FROM beaches ORDER BY name ASC");
                while ($beach = $beaches->fetch_assoc()) {
                    echo "<option value='{$beach['id']}'>" . htmlspecialchars($beach['name']) . "</option>";
                }
                ?>
              </select>
              <div class="form-text">
                Hold <strong>Ctrl</strong> (Windows) or <strong>Cmd</strong> (Mac) to select multiple beaches.
              </div>
            </div>
<!-- Business (optional) -->
<div class="mb-3">
  <label class="form-label">Business (optional)</label>
  <select name="business_id" class="form-select">
    <option value="">— No company / independent —</option>
    <?php
    $bizRes = $conn->query("SELECT id, name FROM businesses ORDER BY name ASC");
    while ($biz = $bizRes->fetch_assoc()):
    ?>
      <option value="<?php echo (int)$biz['id']; ?>">
        <?php echo htmlspecialchars($biz['name']); ?>
      </option>
    <?php endwhile; ?>
  </select>
  <div class="form-text">
    Link this service to a company. Billing and contracts are per business.
  </div>
</div>

            <!-- Categories & Subcategories -->
            <div class="mb-0">
              <label class="form-label">Categories &amp; Subcategories</label>
              <select name="category_ids[]" class="form-select" multiple required>
                <?php
                $groups = $conn->query("SELECT id, name FROM service_categories WHERE parent_id IS NULL ORDER BY name");
                while ($group = $groups->fetch_assoc()):
                    echo "<optgroup label='" . htmlspecialchars($group['name']) . "'>";
                    $subs = $conn->query("SELECT id, name FROM service_categories WHERE parent_id = " . (int)$group['id'] . " ORDER BY name");
                    while ($sub = $subs->fetch_assoc()) {
                        echo "<option value='{$sub['id']}'>" . htmlspecialchars($sub['name']) . "</option>";
                    }
                    echo "</optgroup>";
                endwhile;
                ?>
              </select>
              <div class="form-text">
                Select one or more subcategories for this service.
              </div>
            </div>
          </div>

          <!-- Section 2: Basic Info -->
          <div class="form-section">
            <div class="form-section-title">Basic Information</div>

            <!-- Name -->
            <div class="mb-3">
              <label class="form-label">Service Name</label>
              <input type="text" name="name" class="form-control" required>
            </div>
<div class="mb-3">
  <label class="form-label">Slug (optional)</label>
  <input type="text" name="slug" class="form-control"
         placeholder="leave blank to auto-generate (example: ac-technician-cahuita)">
  <small class="text-muted">URL will be: /services/your-slug</small>
</div>

        <!-- Description -->
<div class="mb-3">
  <label class="form-label">Description</label>
  <textarea name="description" class="form-control" rows="3" required></textarea>
</div>

<!-- Keywords -->
<div class="mb-0">
  <label class="form-label">
    Keywords (comma separated)
    <small class="text-muted d-block">Examples: refrigerador, lavadora, aire acondicionado, técnico, reparación</small>
  </label>
  <input
    type="text"
    name="keywords"
    class="form-control"
    placeholder="refrigerador, lavadora, aire acondicionado, técnico, reparación">
</div>

<hr class="my-3">

<div class="row g-3">
  <div class="col-md-6">
    <div class="form-check mt-1">
      <input class="form-check-input" type="checkbox" name="show_on_homepage" value="1" id="showHome">
      <label class="form-check-label" for="showHome">
        Show on Homepage
      </label>
      <div class="form-text">
        Turn this on for Premium / Founder listings that should appear on the homepage.
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <label class="form-label">Homepage Priority</label>
    <input type="number" name="homepage_priority" class="form-control" value="0" min="0" step="1">
    <div class="form-text">Higher number = shows first.</div>
  </div>
</div>


          </div>

          <!-- Section 3: Contact & Online -->
          <div class="form-section">
            <div class="form-section-title">Contact & Online Presence</div>

            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label">Contact Info (phone)</label>
                <input type="text" name="contact_info" class="form-control" placeholder="e.g. +506 8888-4444">
              </div>
              <div class="col-md-6">
                <label class="form-label" for="whatsapp">WhatsApp Number</label>
                <input 
                  type="text" 
                  class="form-control" 
                  name="whatsapp" 
                  id="whatsapp" 
                  placeholder="e.g. 50688902444">
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label">Website URL</label>
              <input type="url" name="website_url" class="form-control" placeholder="https://example.com">
            </div>

            <!-- NEW: Social Media -->
            <div class="row g-3 mb-0">
              <div class="col-md-4">
                <label class="form-label">Facebook URL</label>
                <input type="url" name="facebook_url" class="form-control" placeholder="https://facebook.com/tu-negocio">
              </div>
              <div class="col-md-4">
                <label class="form-label">Instagram URL</label>
                <input type="url" name="instagram_url" class="form-control" placeholder="https://instagram.com/tu-negocio">
              </div>
              <div class="col-md-4">
                <label class="form-label">TikTok URL</label>
                <input type="url" name="tiktok_url" class="form-control" placeholder="https://www.tiktok.com/@tu-negocio">
              </div>
            </div>
          </div>

          <!-- Section 4: Address, Hours & Image -->
          <div class="form-section mb-0">
            <div class="form-section-title">Location Details & Image</div>

            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label">Address</label>
                <input type="text" name="address" class="form-control" placeholder="E.g. In front of the school, Manzanillo">
              </div>
              <div class="col-md-6">
                <label class="form-label">Hours</label>
                <input type="text" name="hours" class="form-control" placeholder="E.g. Mon–Sun 8:00am–6:00pm">
              </div>
            </div>
<div class="mb-3">
    <label class="form-label">Google Maps Link</label>
    <input 
      type="url" 
      name="google_maps_url" 
      class="form-control"
      placeholder="https://maps.app.goo.gl/xxxxxxxx">
    <div class="form-text">Paste the direct Google Maps URL for this service.</div>
</div>  <div class="mb-0">
              <label class="form-label"></label>
              <input type="hidden" name="image" class="form-control">
              <div class="form-text">
             <!--   Recommended: horizontal image, around 800×500px. -->
              </div>
            </div>
          </div>

        </div> <!-- /modal-body -->
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Save Service</button>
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
