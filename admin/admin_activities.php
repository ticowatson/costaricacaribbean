
<?php
// admin/admin_activities.php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
    header("Location: index.php");
    exit;
}

require_once '../connect.php';

// Fetch businesses for dropdown
$businesses = [];
$sqlBiz = "SELECT id, name FROM businesses ORDER BY name ASC";
if ($resBiz = $conn->query($sqlBiz)) {
    while ($row = $resBiz->fetch_assoc()) {
        $businesses[$row['id']] = $row['name'];
    }
}

// Fetch categories for dropdown
$categories = [];
$sqlCat = "SELECT id, name FROM activity_categories ORDER BY name ASC";
if ($resCat = $conn->query($sqlCat)) {
    while ($row = $resCat->fetch_assoc()) {
        $categories[$row['id']] = $row['name'];
    }
}

// Fetch beaches for multi-select
$beaches = [];
$resBea = $conn->query("SELECT id, name FROM beaches ORDER BY name ASC");
while ($row = $resBea->fetch_assoc()) {
  $beaches[] = $row;
}
// Fetch activities list
$sqlAct = "
  SELECT 
    a.*,
    b.name AS business_name,
  b.whatsapp AS business_whatsapp, 
   c.name AS category_name,
    (
      SELECT ai.image_url
      FROM activity_images ai
      WHERE ai.activity_id = a.id AND ai.image_role='hero'
      ORDER BY ai.sort_order ASC, ai.id ASC
      LIMIT 1
    ) AS hero_image,
   (
      SELECT GROUP_CONCAT(abl.beach_id ORDER BY abl.beach_id SEPARATOR ',')
      FROM activity_beach_links abl
      WHERE abl.activity_id = a.id
    ) AS beach_ids,
    COALESCE(qm.scans_month, 0) AS qr_scans_month
  FROM activities a
  LEFT JOIN businesses b ON a.business_id = b.id
  LEFT JOIN activity_categories c ON a.category_id = c.id
  LEFT JOIN (
    SELECT entity_id, COUNT(*) AS scans_month
    FROM qr_scans
    WHERE entity_type = 'activity'
      AND scanned_at >= DATE_FORMAT(NOW(), '%Y-%m-01')
    GROUP BY entity_id
  ) qm ON qm.entity_id = a.id
  ORDER BY a.created_at DESC, a.id DESC
";


$activities = $conn->query($sqlAct);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Admin – Activities</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

    <link rel="stylesheet" href="admin.css">

    <style>
        body {
            background: #f3f4f6;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }
        .page-header {
            padding: 1.5rem 0;
        }
        .table-sm td, .table-sm th {
            font-size: 0.88rem;
        }
        .badge-status {
            font-size: 0.75rem;
        }
        .modal {
  z-index: 20000 !important;
}
.modal-backdrop {
  z-index: 10000 !important;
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
          <a class="nav-link" href="admin_activities.php">
            <i class="fa-solid fa-person-hiking me-1"></i>Activities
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
    <br><br>
<div class="container-fluid py-3">
    <!-- Header -->
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h3 class="mb-0">Activities</h3>
            <small class="text-muted">Manage tours & activities linked to businesses</small>
        </div>
        <button class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#activityModal"
                data-mode="create">
            <i class="fa-solid fa-plus"></i> New Activity
        </button>
    </div>

    <!-- Flash message via GET ?msg -->
    <?php if (!empty($_GET['msg'])): ?>
        <div class="alert alert-success alert-sm py-2">
            <?php echo htmlspecialchars($_GET['msg']); ?>
        </div>
    <?php endif; ?>

    <!-- Activities table -->
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Business</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Duration</th>
                        <th>People</th>
                        <th>Schedule</th>
                        <th>Status</th>
                        <th>Homepage</th>
                        <th>Order</th>
                        <th>QR Scans (Month)</th>

                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if ($activities && $activities->num_rows > 0): ?>
                        <?php while ($row = $activities->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo (int)$row['id']; ?></td>
                                <td>
                                    <?php echo htmlspecialchars($row['business_name'] ?? '—'); ?>
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($row['title']); ?></strong><br>
                                    <small class="text-muted">
                                        <?php echo htmlspecialchars($row['short_description']); ?>
                                    </small>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($row['category_name'] ?? '—'); ?>
                                </td>
                                <td>
                                    <?php
                                    $price = $row['price'];
                                    $cur   = $row['currency'] ?: 'CRC';
                                    if ($price !== null && $price !== '') {
                                        echo htmlspecialchars($cur) . ' ' . number_format($price, 2);
                                    } else {
                                        echo '<span class="text-muted">N/A</span>';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($row['duration_label'] ?? ''); ?>
                                </td>
                                <td>
                                    <?php
                                    $min = $row['min_people'];
                                    $max = $row['max_people'];
                                    if ($min || $max) {
                                        echo (int)$min . '–' . (int)$max;
                                    } else {
                                        echo '<span class="text-muted">N/A</span>';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php if ((int)$row['uses_schedule'] === 1): ?>
                                        <span class="badge bg-info badge-status">Uses schedule</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary badge-status">No schedule</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ((int)$row['is_active'] === 1): ?>
                                        <span class="badge bg-success badge-status">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger badge-status">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
  <?php if ((int)($row['show_on_homepage'] ?? 0) === 1): ?>
    <span class="badge bg-success" title="Shown on homepage">
      <i class="fa-solid fa-check"></i>
    </span>
    <?php if ((int)($row['homepage_priority'] ?? 0) > 0): ?>
      <div class="small text-muted">P: <?php echo (int)$row['homepage_priority']; ?></div>
    <?php endif; ?>
  <?php else: ?>
    <span class="badge bg-secondary" title="Not on homepage">
      <i class="fa-solid fa-xmark"></i>
    </span>
  <?php endif; ?>
</td>
                                <td><?php echo (int)$row['display_order']; ?></td>
                              
                                <td>
  <span class="badge bg-primary">
    <?php echo (int)$row['qr_scans_month']; ?>
  </span>
</td>
<td>
<button
  type="button"
  class="btn btn-sm btn-outline-success"
  onclick="copyQr('<?php echo (int)$row['id']; ?>')"
  title="Copy QR Link">
  <i class="fa-solid fa-qrcode"></i>
</button>

<a
  class="btn btn-sm btn-outline-secondary"
  href="admin_qr_scans.php?type=activity&id=<?php echo (int)$row['id']; ?>"
  title="View QR Report">
  <i class="fa-solid fa-chart-line"></i>
</a>


<button
    class="btn btn-sm btn-outline-primary btn-edit-activity"
    data-bs-toggle="modal"
    data-bs-target="#activityModal"
    data-mode="edit"
    data-id="<?php echo (int)$row['id']; ?>"
    data-business_id="<?php echo (int)$row['business_id']; ?>"
    data-title="<?php echo htmlspecialchars($row['title'], ENT_QUOTES); ?>"
    data-slug="<?php echo htmlspecialchars($row['slug'] ?? '', ENT_QUOTES); ?>"
data-keywords="<?php echo htmlspecialchars($row['keywords'] ?? '', ENT_QUOTES); ?>"

    data-short_description="<?php echo htmlspecialchars($row['short_description'], ENT_QUOTES); ?>"
    data-description="<?php echo htmlspecialchars($row['description'], ENT_QUOTES); ?>"
    data-price="<?php echo htmlspecialchars($row['price']); ?>"
    data-currency="<?php echo htmlspecialchars($row['currency']); ?>"
    data-duration_label="<?php echo htmlspecialchars($row['duration_label'], ENT_QUOTES); ?>"
    data-category_id="<?php echo (int)$row['category_id']; ?>"
    data-min_people="<?php echo (int)$row['min_people']; ?>"
    data-max_people="<?php echo (int)$row['max_people']; ?>"
    data-uses_schedule="<?php echo (int)$row['uses_schedule']; ?>"
    data-is_active="<?php echo (int)$row['is_active']; ?>"
    data-display_order="<?php echo (int)$row['display_order']; ?>"

data-google_maps_url="<?php echo htmlspecialchars($row['google_maps_url'] ?? '', ENT_QUOTES); ?>"
data-beach_ids="<?php echo htmlspecialchars($row['beach_ids'] ?? '', ENT_QUOTES); ?>"
    data-kids_allowed="<?php echo htmlspecialchars((string)($row['kids_allowed'] ?? ''), ENT_QUOTES); ?>"
    data-min_age="<?php echo (int)($row['min_age'] ?? 0); ?>"
    data-max_age="<?php echo (int)($row['max_age'] ?? 0); ?>"
    data-difficulty_level="<?php echo htmlspecialchars($row['difficulty_level'] ?? '', ENT_QUOTES); ?>"

    data-good_for_families="<?php echo (int)($row['good_for_families'] ?? 0); ?>"
    data-good_for_couples="<?php echo (int)($row['good_for_couples'] ?? 0); ?>"
    data-good_for_groups="<?php echo (int)($row['good_for_groups'] ?? 0); ?>"
data-business_whatsapp="<?php echo htmlspecialchars($row['business_whatsapp'] ?? '', ENT_QUOTES); ?>"

    data-languages="<?php echo htmlspecialchars($row['languages'] ?? '', ENT_QUOTES); ?>"
    data-includes_text="<?php echo htmlspecialchars($row['includes_text'] ?? '', ENT_QUOTES); ?>"
    data-excludes_text="<?php echo htmlspecialchars($row['excludes_text'] ?? '', ENT_QUOTES); ?>"
    data-what_to_bring="<?php echo htmlspecialchars($row['what_to_bring'] ?? '', ENT_QUOTES); ?>"
    data-important_notes="<?php echo htmlspecialchars($row['important_notes'] ?? '', ENT_QUOTES); ?>"
    
 
    data-website_url="<?php echo htmlspecialchars($row['website_url'] ?? '', ENT_QUOTES); ?>"
    data-instagram_url="<?php echo htmlspecialchars($row['instagram_url'] ?? '', ENT_QUOTES); ?>"
    data-facebook_url="<?php echo htmlspecialchars($row['facebook_url'] ?? '', ENT_QUOTES); ?>"
data-tiktok_url="<?php echo htmlspecialchars($row['tiktok_url'] ?? '', ENT_QUOTES); ?>"
data-show_on_homepage="<?php echo (int)($row['show_on_homepage'] ?? 0); ?>"
data-homepage_priority="<?php echo (int)($row['homepage_priority'] ?? 0); ?>">
<i class="fa-solid fa-pen-to-square"></i>
</button>


                                    
    <a href="admin_activity_schedules.php?activity_id=<?= (int)$row['id']; ?>" 
       class="btn btn-sm btn-outline-secondary">
        <i class="fa-solid fa-clock"></i>
    </a>

    <a href="admin_activity_content.php?activity_id=<?= (int)$row['id']; ?>" 
       class="btn btn-sm btn-outline-info">
        <i class="fa-solid fa-file-lines"></i>
    </a>
     <a 
  class="btn btn-sm btn-outline-info"
  href="admin_activity_images.php?activity_id=<?php echo (int)$row['id']; ?>">
    <i class="fa-solid fa-images me-1"></i>Images
</a>
                               
                                    <!-- If you want delete later, add a delete button here -->
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                     <td colspan="13" class="text-center text-muted py-3">
                                No activities created yet.
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <small class="text-muted">
                Note: detailed storytelling (4 photos + paragraphs) and schedules are managed in
                <strong>activity_content</strong> and <strong>activity_schedules</strong> (we’ll hook those screens after this).
            </small>
        </div>
    </div>
</div>

<!-- MODAL: Create / Edit Activity -->
<div class="modal fade" id="activityModal" tabindex="-1" aria-labelledby="activityModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <form class="modal-content" method="post" action="save_activity.php" enctype="multipart/form-data">

            <div class="modal-header">
                <h5 class="modal-title" id="activityModalLabel">New Activity</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" name="id" id="activity-id" value="">
<div class="alert alert-light border d-flex flex-wrap justify-content-between align-items-center gap-2">
  <div>
    <div class="fw-bold">QR Link</div>
    <div class="small text-muted">Use this for stickers and tracking.</div>
  </div>

  <div class="d-flex flex-wrap gap-2 align-items-center">
    <input id="activity-qr-link" class="form-control" style="min-width:340px;"
           type="text" readonly value="">
    <button type="button" class="btn btn-primary" onclick="copyActivityQrFromModal()">Copy</button>
  <a id="activity-qr-report" class="btn btn-outline-secondary disabled" href="#" tabindex="-1" aria-disabled="true">Report</a>

  </div>
</div>

                <div class="row g-3">
                    <!-- Business -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Business <span class="text-danger">*</span></label>
                        <select name="business_id" id="activity-business" class="form-select" required>
                            <option value="">Select business</option>
                            <?php foreach ($businesses as $bid => $bname): ?>
                                <option value="<?php echo (int)$bid; ?>">
                                    <?php echo htmlspecialchars($bname); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
<div class="col-md-6">
    <label class="form-label fw-semibold">Business WhatsApp</label>
    <input type="text" name="business_whatsapp" id="activity-business-whatsapp" class="form-control">
</div>
                    <!-- Category -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                        <select name="category_id" id="activity-category" class="form-select" required>
                            <option value="">Select category</option>
                            <?php foreach ($categories as $cid => $cname): ?>
                                <option value="<?php echo (int)$cid; ?>">
                                    <?php echo htmlspecialchars($cname); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
<div class="col-12">
  <label class="form-label fw-semibold">Beaches <span class="text-danger">*</span></label>
  <select name="beach_ids[]" id="activity-beaches" class="form-select" multiple required>
    <?php foreach ($beaches as $b): ?>
      <option value="<?php echo (int)$b['id']; ?>">
        <?php echo htmlspecialchars($b['name']); ?>
      </option>
    <?php endforeach; ?>
  </select>
  <small class="text-muted">Hold Ctrl/Cmd to select multiple.</small>
</div>
                    <!-- Title -->
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="title" id="activity-title" required>
                    </div>
<div class="col-md-4">
  <label class="form-label fw-semibold">Slug</label>
  <input type="text" class="form-control" name="slug" id="activity-slug"
         placeholder="auto if empty">
  <small class="text-muted">URL: /activities/your-slug</small>
</div>

                    <!-- Duration label -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Duration label</label>
                        <input type="text" class="form-control"
                               name="duration_label"
                               id="activity-duration"
                               placeholder="e.g. 3 hours, Full day">
                    </div>

                    <!-- Short description -->
                    <div class="col-12">
                        <label class="form-label fw-semibold">Short description</label>
                        <input type="text" class="form-control"
                               name="short_description"
                               id="activity-short-description"
                               maxlength="255">
                    </div>

                    <!-- Full description -->
                    <div class="col-12">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea class="form-control"
                                  name="description"
                                  id="activity-description"
                                  rows="4"
                                  placeholder="What is the experience about?"></textarea>
                    </div>
      <!-- Keywords -->
<div class="col-12">
  <label class="form-label fw-semibold">
    Keywords (comma separated)
    <small class="text-muted d-block">Examples: snorkeling, kayak, whale watching, jungle tour, family</small>
  </label>
  <input type="text" class="form-control"
         name="keywords"
         id="activity-keywords"
         placeholder="snorkeling, kayak, jungle tour, family">
</div>
              
                    
<!-- Website -->
<div class="col-md-6">
    <label class="form-label">Website</label>
    <input type="text" name="website_url" id="activity-website" class="form-control">
</div>

<!-- Instagram -->
<div class="col-md-6">
    <label class="form-label">Instagram</label>
    <input type="text" name="instagram_url" id="activity-instagram" class="form-control">
</div>

<!-- Facebook -->
<div class="col-md-6">
    <label class="form-label">Facebook</label>
    <input type="text" name="facebook_url" id="activity-facebook" class="form-control">
</div>

<!-- TikTok -->
<div class="col-md-6">
    <label class="form-label">TikTok</label>
    <input type="text" name="tiktok_url" id="activity-tiktok" class="form-control">
</div>


                    <!-- Price & currency -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Price</label>
                        <input type="number" step="0.01" class="form-control" name="price" id="activity-price">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Currency</label>
                        <input type="text" class="form-control" name="currency" id="activity-currency" value="CRC">
                    </div>

                    <!-- People -->
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Min people</label>
                        <input type="number" min="1" class="form-control" name="min_people" id="activity-min-people">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Max people</label>
                        <input type="number" min="1" class="form-control" name="max_people" id="activity-max-people">
                    </div>

                    <!-- ===== Extra info: edades, dificultad, público, idiomas ===== -->
<hr class="mt-4">

<h5 class="mb-2">Audience & difficulty</h5>

<div class="col-md-3">
    <label class="form-label fw-semibold">Kids allowed?</label>
    <select name="kids_allowed" id="activity-kids-allowed" class="form-select">
        <option value="">Not specified</option>
        <option value="1">Yes</option>
        <option value="0">No</option>
    </select>
</div>

<div class="col-md-3">
    <label class="form-label fw-semibold">Min age</label>
    <input type="number" min="0" class="form-control"
           name="min_age" id="activity-min-age">
</div>

<div class="col-md-3">
    <label class="form-label fw-semibold">Max age</label>
    <input type="number" min="0" class="form-control"
           name="max_age" id="activity-max-age">
</div>

<div class="col-md-3">
    <label class="form-label fw-semibold">Difficulty level</label>
    <select name="difficulty_level" id="activity-difficulty" class="form-select">
        <option value="">Not specified</option>
        <option value="Easy">Easy</option>
        <option value="Moderate">Moderate</option>
        <option value="Challenging">Challenging</option>
    </select>
</div>

<div class="col-12 mt-2">
    <label class="form-label fw-semibold">Best for</label><br>
    <div class="form-check form-check-inline">
        <input class="form-check-input" type="checkbox"
               id="activity-good-families" name="good_for_families" value="1">
        <label class="form-check-label" for="activity-good-families">Families</label>
    </div>
    <div class="form-check form-check-inline">
        <input class="form-check-input" type="checkbox"
               id="activity-good-couples" name="good_for_couples" value="1">
        <label class="form-check-label" for="activity-good-couples">Couples</label>
    </div>
    <div class="form-check form-check-inline">
        <input class="form-check-input" type="checkbox"
               id="activity-good-groups" name="good_for_groups" value="1">
        <label class="form-check-label" for="activity-good-groups">Groups</label>
    </div>
</div>

<div class="col-md-6 mt-3">
    <label class="form-label fw-semibold">Languages</label>
    <input type="text" class="form-control"
           name="languages"
           id="activity-languages"
           placeholder="English, Spanish">
</div>

<div class="col-12 mt-4">
    <label class="form-label fw-semibold">What’s included</label>
    <textarea class="form-control" name="includes_text" id="activity-includes"
              rows="3"
              placeholder="One item per line"></textarea>
</div>

<div class="col-12 mt-3">
    <label class="form-label fw-semibold">Not included</label>
    <textarea class="form-control" name="excludes_text" id="activity-excludes"
              rows="3"
              placeholder="One item per line"></textarea>
</div>

<div class="col-12 mt-3">
    <label class="form-label fw-semibold">What to bring</label>
    <textarea class="form-control" name="what_to_bring" id="activity-what-to-bring"
              rows="3"
              placeholder="One item per line (e.g. Comfortable shoes, Water, Sunscreen)"></textarea>
</div>

<div class="col-12 mt-3 mb-2">
    <label class="form-label fw-semibold">Important notes</label>
    <textarea class="form-control" name="important_notes" id="activity-important-notes"
              rows="3"
              placeholder="Restrictions, health considerations, weather, etc."></textarea>
</div>

                    
                    <!-- Flags -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Display order</label>
                        <input type="number" class="form-control" name="display_order" id="activity-display-order" value="0">
                    </div>

                    <div class="col-md-4 d-flex align-items-center">
                        <div class="form-check mt-3">
                            <input class="form-check-input" type="checkbox" id="activity-uses-schedule" name="uses_schedule" value="1">
                            <label class="form-check-label" for="activity-uses-schedule">
                                Uses schedule
                            </label>
                        </div>
                    </div>

                    <div class="col-md-4 d-flex align-items-center">
                        <div class="form-check mt-3">
                            <input class="form-check-input" type="checkbox" id="activity-is-active" name="is_active" value="1" checked>
                            <label class="form-check-label" for="activity-is-active">
                                Active
                            </label>
                        </div>
                    </div>
<hr class="mt-4">
<h5 class="mb-2">Homepage</h5>

<div class="col-md-6">
  <div class="form-check mt-2">
    <input class="form-check-input" type="checkbox" id="activity-show-home" name="show_on_homepage" value="1">
    <label class="form-check-label" for="activity-show-home">Show on Homepage</label>
  </div>
</div>

<div class="col-md-6">
  <label class="form-label fw-semibold">Homepage Priority</label>
  <input type="number" class="form-control" name="homepage_priority" id="activity-home-priority" value="0" min="0" step="1">
  <small class="text-muted">Higher number shows first.</small>
</div>
<!-- Google Maps link -->
<div class="col-md-6">
    <label class="form-label fw-semibold">Google Maps link</label>
    <input type="text" class="form-control"
           name="google_maps_url"
           id="activity-google-maps"
           placeholder="Paste Google Maps URL here">
    <small class="text-muted">
        Ej: la URL que te da Google Maps al compartir la ubicación del punto de salida.
    </small>
</div>

                </div>
            </div>

            <div class="modal-footer">
                <button type="button"
                        class="btn btn-outline-secondary"
                        data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">
                    Save activity
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Handle create/edit modal
const activityModal = document.getElementById('activityModal');
activityModal.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const mode = button.getAttribute('data-mode') || 'create';
const keywordsInput = document.getElementById('activity-keywords');
const slugInput = document.getElementById('activity-slug'); // also missing right now

    const titleEl = document.getElementById('activityModalLabel');
    const businessWhatsappInput = document.getElementById('activity-business-whatsapp');

    const idEl = document.getElementById('activity-id');
    const businessEl = document.getElementById('activity-business');
    const categoryEl = document.getElementById('activity-category');
    const titleInput = document.getElementById('activity-title');
    const shortDescInput = document.getElementById('activity-short-description');
    const descInput = document.getElementById('activity-description');
    const priceInput = document.getElementById('activity-price');
    const currencyInput = document.getElementById('activity-currency');
    const durationInput = document.getElementById('activity-duration');
    const websiteInput   = document.getElementById('activity-website');
const instagramInput = document.getElementById('activity-instagram');
const facebookInput  = document.getElementById('activity-facebook');
const tiktokInput    = document.getElementById('activity-tiktok');
const showHomeInput = document.getElementById('activity-show-home');
const homePriorityInput = document.getElementById('activity-home-priority');
    const minPeopleInput = document.getElementById('activity-min-people');
    const maxPeopleInput = document.getElementById('activity-max-people');
    const usesScheduleInput = document.getElementById('activity-uses-schedule');
    const isActiveInput = document.getElementById('activity-is-active');
    const kidsAllowedSelect = document.getElementById('activity-kids-allowed');
const minAgeInput = document.getElementById('activity-min-age');
const maxAgeInput = document.getElementById('activity-max-age');
const difficultyInput = document.getElementById('activity-difficulty');
const goodFamiliesInput = document.getElementById('activity-good-families');
const goodCouplesInput = document.getElementById('activity-good-couples');
const goodGroupsInput = document.getElementById('activity-good-groups');
const languagesInput = document.getElementById('activity-languages');
const includesInput = document.getElementById('activity-includes');
const excludesInput = document.getElementById('activity-excludes');
const whatToBringInput = document.getElementById('activity-what-to-bring');
const importantNotesInput = document.getElementById('activity-important-notes');

    const displayOrderInput = document.getElementById('activity-display-order');

const googleMapsInput = document.getElementById('activity-google-maps');
const beachesSelect = document.getElementById('activity-beaches');
if (mode === 'create') {
for (const option of beachesSelect.options) {
    option.selected = false;
}
    titleEl.textContent = 'New Activity';
    idEl.value = '';
    setActivityQrUI(''); // ✅ ok
    businessEl.value = '';
    categoryEl.value = '';
    titleInput.value = '';
    shortDescInput.value = '';
    descInput.value = '';
    
    priceInput.value = '';
    currencyInput.value = 'CRC';
    durationInput.value = '';
    minPeopleInput.value = '';
    maxPeopleInput.value = '';
    displayOrderInput.value = '0';
    usesScheduleInput.checked = false;
    isActiveInput.checked = true;
    if (keywordsInput) keywordsInput.value = '';
    if (kidsAllowedSelect) kidsAllowedSelect.value = '';
    if (minAgeInput) minAgeInput.value = '';
    if (maxAgeInput) maxAgeInput.value = '';
    if (difficultyInput) difficultyInput.value = '';
if (slugInput) slugInput.value = '';
if (showHomeInput) showHomeInput.checked = false;
if (homePriorityInput) homePriorityInput.value = '0';
    if (goodFamiliesInput) goodFamiliesInput.checked = false;
    if (goodCouplesInput) goodCouplesInput.checked = false;
    if (goodGroupsInput) goodGroupsInput.checked = false;
if (businessWhatsappInput) businessWhatsappInput.value = '';
    if (languagesInput) languagesInput.value = '';
    if (includesInput) includesInput.value = '';
    if (excludesInput) excludesInput.value = '';
    if (whatToBringInput) whatToBringInput.value = '';
    if (importantNotesInput) importantNotesInput.value = '';
if (websiteInput)   websiteInput.value   = '';
if (instagramInput) instagramInput.value = '';
if (facebookInput)  facebookInput.value  = '';
if (tiktokInput)    tiktokInput.value    = '';

    if (heroCurrentInput) heroCurrentInput.value = '';
    if (heroPreview) heroPreview.textContent = 'No image uploaded yet.';
    if (googleMapsInput) googleMapsInput.value = '';
} else {
    titleEl.textContent = 'Edit Activity';
idEl.value = button.getAttribute('data-id') || '';
setActivityQrUI(idEl.value);
    businessEl.value = button.getAttribute('data-business_id') || '';
    categoryEl.value = button.getAttribute('data-category_id') || '';
    titleInput.value = button.getAttribute('data-title') || '';
    shortDescInput.value = button.getAttribute('data-short_description') || '';
    descInput.value = button.getAttribute('data-description') || '';
    priceInput.value = button.getAttribute('data-price') || '';
    currencyInput.value = button.getAttribute('data-currency') || 'CRC';
    durationInput.value = button.getAttribute('data-duration_label') || '';
    minPeopleInput.value = button.getAttribute('data-min_people') || '';
    maxPeopleInput.value = button.getAttribute('data-max_people') || '';
    displayOrderInput.value = button.getAttribute('data-display_order') || '0';

    usesScheduleInput.checked = (button.getAttribute('data-uses_schedule') === '1');
    isActiveInput.checked = (button.getAttribute('data-is_active') === '1');
    if (kidsAllowedSelect) {
        const kidsVal = button.getAttribute('data-kids_allowed');
        kidsAllowedSelect.value = (kidsVal === '0' || kidsVal === '1') ? kidsVal : '';
    }
if (slugInput) slugInput.value = button.getAttribute('data-slug') || '';

    if (minAgeInput) {
        const v = button.getAttribute('data-min_age');
        minAgeInput.value = v && v !== '0' ? v : '';
    }
if (keywordsInput) keywordsInput.value = button.getAttribute('data-keywords') || '';

    if (maxAgeInput) {
        const v = button.getAttribute('data-max_age');
        maxAgeInput.value = v && v !== '0' ? v : '';
    }
if (showHomeInput) {
  showHomeInput.checked = (button.getAttribute('data-show_on_homepage') === '1');
}
if (homePriorityInput) {
  homePriorityInput.value = button.getAttribute('data-homepage_priority') || '0';
}
    if (difficultyInput) {
        difficultyInput.value = button.getAttribute('data-difficulty_level') || '';
    }

    if (goodFamiliesInput) {
        goodFamiliesInput.checked = (button.getAttribute('data-good_for_families') === '1');
    }
    if (goodCouplesInput) {
        goodCouplesInput.checked = (button.getAttribute('data-good_for_couples') === '1');
    }
    if (goodGroupsInput) {
        goodGroupsInput.checked = (button.getAttribute('data-good_for_groups') === '1');
    }

    if (languagesInput) {
        languagesInput.value = button.getAttribute('data-languages') || '';
    }
    if (includesInput) {
        includesInput.value = button.getAttribute('data-includes_text') || '';
    }
    if (excludesInput) {
        excludesInput.value = button.getAttribute('data-excludes_text') || '';
    }
    if (whatToBringInput) {
        whatToBringInput.value = button.getAttribute('data-what_to_bring') || '';
    }
    if (importantNotesInput) {
        importantNotesInput.value = button.getAttribute('data-important_notes') || '';
    }
if (businessWhatsappInput) {
    businessWhatsappInput.value = button.getAttribute('data-business_whatsapp') || '';
}
if (websiteInput) {
    websiteInput.value = button.getAttribute('data-website_url') || '';
}
if (instagramInput) {
    instagramInput.value = button.getAttribute('data-instagram_url') || '';
}
if (facebookInput) {
    facebookInput.value = button.getAttribute('data-facebook_url') || '';
}
if (tiktokInput) {
    tiktokInput.value = button.getAttribute('data-tiktok_url') || '';
}

  
    if (heroCurrentInput) heroCurrentInput.value = heroImage;
    if (heroPreview) {
        if (heroImage) {
            heroPreview.innerHTML = 'Current: <code>' + heroImage + '</code>';
        } else {
            heroPreview.textContent = 'No image uploaded yet.';
        }
    }

   // Set Google Maps
if (googleMapsInput) {
    googleMapsInput.value = button.getAttribute('data-google_maps_url') || '';
}

// Set Beaches
const selectedBeachIds = (button.getAttribute('data-beach_ids') || '')
    .split(',')
    .map(v => v.trim())
    .filter(v => v !== '');

for (const option of beachesSelect.options) {
    option.selected = selectedBeachIds.includes(option.value);
}
}

});
</script>
<script>
    function setActivityQrUI(id){
  const input = document.getElementById('activity-qr-link');
  const report = document.getElementById('activity-qr-report');

  if (!input || !report) return;

  if (!id) {
    input.value = '';
    report.href = '#';
    report.classList.add('disabled');
    return;
  } input.value = `https://costaricacaribbean.com/qr.php?type=activity&id=${id}`;
  report.href = `admin_qr_scans.php?type=activity&id=${id}`;
  report.classList.remove('disabled');
}
function copyQr(activityId){
  const url = `https://costaricacaribbean.com/qr.php?type=activity&id=${activityId}`;
  if (navigator.clipboard && window.isSecureContext) {
    navigator.clipboard.writeText(url).then(() => {
      alert("✅ QR link copied:\n" + url);
    }).catch(() => {
      fallbackCopy(url);
    });
  } else {
    fallbackCopy(url);
  }
}

function fallbackCopy(text){
  const tmp = document.createElement('textarea');
  tmp.value = text;
  document.body.appendChild(tmp);
  tmp.select();
  document.execCommand('copy');
  document.body.removeChild(tmp);
  alert("✅ QR link copied:\n" + text);
}
function copyText(text){
  if (!text) return;
  if (navigator.clipboard && window.isSecureContext) {
    navigator.clipboard.writeText(text).then(() => alert("✅ Copied!"));
  } else {
    const tmp = document.createElement('textarea');
    tmp.value = text;
    document.body.appendChild(tmp);
    tmp.select();
    document.execCommand('copy');
    document.body.removeChild(tmp);
    alert("✅ Copied!");
  }
}

</script>

</body>
</html>



























</script>

</body>
</html>

























</script>

</body>
</html>
