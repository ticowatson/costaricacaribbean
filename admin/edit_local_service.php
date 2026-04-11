<?php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
    header("Location: index.php");
    exit;
}

include '../connect.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    echo "<p>Invalid service ID.</p>";
    exit;
}

// Fetch main service info
$stmt = $conn->prepare("SELECT * FROM local_services WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$service = $result->fetch_assoc();
$stmt->close();

if (!$service) {
    echo "<p>Service not found.</p>";
    exit;
}
// --------------------
// QR TRACKING (service)
// --------------------
$qr_type = 'service';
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

$qr_url = "https://costaricacaribbean.com/qr.php?type={$qr_type}&id={$entity_id}";
$qr_admin_url = "admin_qr_scans.php?type={$qr_type}&id={$entity_id}";

// Fetch linked categories
$category_ids = [];
$res = $conn->query("SELECT category_id FROM service_category_links WHERE service_id = $id");
while ($row = $res->fetch_assoc()) {
    $category_ids[] = (int)$row['category_id'];
}

// Fetch existing beach links
$beach_ids = [];
$res = $conn->query("SELECT beach_id FROM service_beach_links WHERE service_id = $id");
while ($row = $res->fetch_assoc()) {
    $beach_ids[] = (int)$row['beach_id'];
}

// Handle POST (update)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$business_id = isset($_POST['business_id']) ? (int)$_POST['business_id'] : null;
if ($business_id <= 0) {
    $business_id = null;
}

$show_on_homepage  = isset($_POST['show_on_homepage']) ? 1 : 0;
$homepage_priority = (int)($_POST['homepage_priority'] ?? 0);
if ($homepage_priority < 0) $homepage_priority = 0;


    $beach_ids_new     = $_POST['beach_ids']     ?? [];
    $category_ids_new  = $_POST['category_ids']  ?? [];

    $name         = $_POST['name']         ?? '';
    function slugify($text) {
    $text = trim($text);
    if ($text === '') return '';
    $text = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim($text, '-');
}
function uniqueSlugExcludeId($conn, $slug, $id) {
    $base = $slug;
    $i = 2;
    while (true) {
        $safe = $conn->real_escape_string($slug);
        $q = $conn->query("SELECT id FROM local_services WHERE slug='$safe' AND id <> " . (int)$id . " LIMIT 1");
        if (!$q || $q->num_rows === 0) return $slug;
        $slug = $base . '-' . $i;
        $i++;
    }
}

$slugInput = trim($_POST['slug'] ?? '');
$slug = $slugInput !== '' ? slugify($slugInput) : slugify($name);
if ($slug === '') die("Slug could not be generated.");
$slug = uniqueSlugExcludeId($conn, $slug, $id);

    $description  = $_POST['description']  ?? '';
    $keywords_raw = trim($_POST['keywords'] ?? '');

function normalize_keywords(string $raw): string {
    $raw = trim($raw);
    if ($raw === '') return '';
    $parts = array_map('trim', explode(',', $raw));
    $parts = array_filter($parts, fn($k) => $k !== '');
    $parts = array_map(fn($k) => mb_strtolower($k, 'UTF-8'), $parts);
    $parts = array_values(array_unique($parts));
    return implode(', ', $parts);
}

$keywords = normalize_keywords($keywords_raw);

    $contact_info = $_POST['contact_info'] ?? '';
    $website_url  = $_POST['website_url']  ?? '';
    $address      = $_POST['address']      ?? '';
    $hours        = $_POST['hours']        ?? '';
    $whatsapp     = $_POST['whatsapp']     ?? null;

    // Social media
    $facebook_url  = trim($_POST['facebook_url']  ?? '');
    $instagram_url = trim($_POST['instagram_url'] ?? '');
    $tiktok_url    = trim($_POST['tiktok_url']    ?? '');
$google_maps_url = trim($_POST['google_maps_url'] ?? '');

    // Keep current image by default
    $image_url = $service['image_url'];

    // Folder for service images
    $uploadDir = '../uploads/services/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    // If new image uploaded
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $origName = basename($_FILES['image']['name']);
        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif','webp'];

        if (in_array($ext, $allowed)) {
            $filename = uniqid('service_', true) . '.' . $ext;
            $target   = $uploadDir . $filename;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                // Optional: delete previous image
                if (!empty($image_url)) {
                    $oldPath1 = $uploadDir . $image_url;   // new folder
                    $oldPath2 = '../images/' . $image_url; // old folder fallback
                    if (file_exists($oldPath1)) @unlink($oldPath1);
                    // if (file_exists($oldPath2)) @unlink($oldPath2);
                }
                $image_url = $filename;
            }
        }
    }

    // Update main local_services row
    // IMPORTANT: we no longer touch beach_id here (we use service_beach_links instead)
$stmt = $conn->prepare("
UPDATE local_services
SET business_id = ?,
    name = ?,
    slug = ?,
    description = ?,
    keywords = ?,
    contact_info = ?,
    website_url = ?,
    facebook_url = ?,
    instagram_url = ?,
    tiktok_url = ?,
    image_url = ?,
    address = ?,
    google_maps_url = ?,
    hours = ?,
    whatsapp = ?,
    show_on_homepage = ?,
    homepage_priority = ?
WHERE id = ?
");



    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }
$stmt->bind_param(
  "issssssssssssssiii",
  $business_id,
  $name,
  $slug,
  $description,
  $keywords,
  $contact_info,
  $website_url,
  $facebook_url,
  $instagram_url,
  $tiktok_url,
  $image_url,
  $address,
  $google_maps_url,
  $hours,
  $whatsapp,
  $show_on_homepage,
  $homepage_priority,
  $id
);




    $stmt->execute();
    $stmt->close();

    // Refresh category links (many-to-many)
    $conn->query("DELETE FROM service_category_links WHERE service_id = $id");
    if (!empty($category_ids_new)) {
        $link_stmt = $conn->prepare("
            INSERT INTO service_category_links (service_id, category_id)
            VALUES (?, ?)
        ");
        foreach ($category_ids_new as $cat_id) {
            $cid = (int)$cat_id;
            if ($cid > 0) {
                $link_stmt->bind_param("ii", $id, $cid);
                $link_stmt->execute();
            }
        }
        $link_stmt->close();
    }

    // Refresh beach links (many-to-many)
    $conn->query("DELETE FROM service_beach_links WHERE service_id = $id");
    if (!empty($beach_ids_new)) {
        $link_stmt = $conn->prepare("
            INSERT INTO service_beach_links (service_id, beach_id)
            VALUES (?, ?)
        ");
        foreach ($beach_ids_new as $bId) {
            $bid = (int)$bId;
            if ($bid > 0) {
                $link_stmt->bind_param("ii", $id, $bid);
                $link_stmt->execute();
            }
        }
        $link_stmt->close();
    }

    header("Location: admin_local_services.php");
    exit;
}

// ---- Build current image path for display ----
$imgFile = $service['image_url'] ?? '';
$displayImage = '';

if ($imgFile !== '') {
    $pathUploads = '../uploads/services/' . $imgFile;
    $pathImages  = '../images/' . $imgFile; // fallback old folder

    if (file_exists($pathUploads)) {
        $displayImage = $pathUploads;
    } elseif (file_exists($pathImages)) {
        $displayImage = $pathImages;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Local Service | Costa Rica Caribbean</title>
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
            padding-top: 70px;
        }
        .page-title {
            font-weight: 600;
        }
        .form-section {
            background-color: #ffffff;
            border-radius: 0.75rem;
            padding: 1rem 1.25rem;
            margin-bottom: 1rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08);
        }
        .form-section-title {
            font-size: 0.9rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #6c757d;
            margin-bottom: 0.75rem;
        }
        .form-label {
            font-weight: 500;
        }
    </style>
</head>
<body>

<!-- NAVBAR (same style as other admin pages) -->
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
                    <a class="nav-link active" href="admin_local_services.php">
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
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="page-title h3 mb-1">Edit Local Service</h1>
                    <p class="text-muted mb-0">
                        Update information, beaches, categories and online presence.
                    </p>
                </div>
                <div>
                    <a href="admin_local_services.php" class="btn btn-outline-secondary">
                        <i class="fa-solid fa-arrow-left-long me-1"></i>Back to List
                    </a>
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <div class="row">
            <div class="col-12 col-xl-10 col-xxl-8">
                <form method="post" action="edit_local_service.php?id=<?php echo $id; ?>" enctype="multipart/form-data">
<div class="alert alert-light border d-flex flex-wrap justify-content-between align-items-center gap-2">
  <div>
    <div class="fw-bold">QR Tracking</div>
    <div class="small text-muted">
      Scans this month: <strong><?php echo $scans_this_month; ?></strong>
    </div>
  </div>

  <div class="d-flex flex-wrap gap-2 align-items-center">
    <input id="qrLinkInput"
           class="form-control"
           style="min-width: 340px;"
           type="text"
           readonly
           value="<?php echo htmlspecialchars($qr_url); ?>">

    <button type="button" class="btn btn-primary" onclick="copyQrLink()">
      Copy QR Link
    </button>

    <a class="btn btn-outline-secondary" href="<?php echo htmlspecialchars($qr_admin_url); ?>">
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

                    <!-- Section: Location & Categories -->
                    <div class="form-section">
                        <div class="form-section-title">Location & Category</div>

                        <!-- Beaches -->
                        <div class="mb-3">
                            <label class="form-label">Beaches</label>
                            <select name="beach_ids[]" class="form-select" multiple required>
                                <?php
                                $beaches = $conn->query("SELECT id, name FROM beaches ORDER BY name ASC");
                                while ($beach = $beaches->fetch_assoc()):
                                    $selected = in_array($beach['id'], $beach_ids) ? 'selected' : '';
                                ?>
                                    <option value="<?php echo (int)$beach['id']; ?>" <?php echo $selected; ?>>
                                        <?php echo htmlspecialchars($beach['name']); ?>
                                    </option>
                                <?php endwhile; ?>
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
        $currentBusinessId = (int)($service['business_id'] ?? 0);
        $bizRes = $conn->query("SELECT id, name FROM businesses ORDER BY name ASC");
        while ($biz = $bizRes->fetch_assoc()):
            $selected = ($biz['id'] == $currentBusinessId) ? 'selected' : '';
        ?>
            <option value="<?php echo (int)$biz['id']; ?>" <?php echo $selected; ?>>
                <?php echo htmlspecialchars($biz['name']); ?>
            </option>
        <?php endwhile; ?>
    </select>
    <div class="form-text">
        This lets you know which company owns this listing for billing & contracts.
    </div>
</div>

                        <!-- Categories & Subcategories -->
                        <div class="mb-0">
                            <label class="form-label" for="category_ids">Categories &amp; Subcategories</label>
                            <select name="category_ids[]" id="category_ids" class="form-select" multiple required>
                                <?php
                                $main = $conn->query("SELECT id, name FROM service_categories WHERE parent_id IS NULL ORDER BY name ASC");
                                while ($m = $main->fetch_assoc()):
                                    echo "<optgroup label='" . htmlspecialchars($m['name']) . "'>";
                                    $subs = $conn->query("SELECT id, name FROM service_categories WHERE parent_id = " . (int)$m['id'] . " ORDER BY name ASC");
                                    while ($s = $subs->fetch_assoc()):
                                        $selected = in_array($s['id'], $category_ids) ? 'selected' : '';
                                        echo "<option value='" . (int)$s['id'] . "' $selected>" . htmlspecialchars($s['name']) . "</option>";
                                    endwhile;
                                    echo "</optgroup>";
                                endwhile;
                                ?>
                            </select>
                            <div class="form-text">
                                You can pick multiple subcategories across different main categories.
                            </div>
                        </div>
                    </div>

                    <!-- Section: Basic Info -->
                    <div class="form-section">
                        <div class="form-section-title">Basic Information</div>

                        <div class="mb-3">
                            <label for="name" class="form-label">Service Name</label>
                            <input 
                              type="text" 
                              name="name" 
                              id="name" 
                              class="form-control" 
                              value="<?php echo htmlspecialchars($service['name']); ?>" 
                              required>
                        </div>
<div class="mb-3">
  <label for="slug" class="form-label">Slug</label>
  <input type="text" name="slug" id="slug" class="form-control"
         value="<?php echo htmlspecialchars($service['slug'] ?? ''); ?>"
         placeholder="auto-generated if empty">
  <small class="text-muted">URL: /services/<?php echo htmlspecialchars($service['slug'] ?? ''); ?></small>
</div>

                        <div class="mb-0">
                            <label for="description" class="form-label">Short Description</label>
                            <textarea 
                              name="description" 
                              id="description" 
                              rows="3" 
                              class="form-control"><?php echo htmlspecialchars($service['description']); ?></textarea>
                        </div>
             <div class="mb-0 mt-3">
  <label for="keywords" class="form-label">
    Keywords (comma separated)
    <small class="text-muted d-block">Examples: refrigerador, lavadora, aire acondicionado, técnico, reparación</small>
  </label>
  <input type="text" name="keywords" id="keywords" class="form-control"
         value="<?php echo htmlspecialchars($service['keywords'] ?? ''); ?>"
         placeholder="refrigerador, lavadora, aire acondicionado, técnico, reparación">
</div>
           
   <hr class="my-3">

<div class="row g-3">
  <div class="col-md-6">
    <div class="form-check mt-1">
      <input class="form-check-input" type="checkbox" name="show_on_homepage" value="1" id="showHome"
        <?php echo ((int)($service['show_on_homepage'] ?? 0) === 1) ? 'checked' : ''; ?>>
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
    <input type="number" name="homepage_priority" class="form-control"
           value="<?php echo (int)($service['homepage_priority'] ?? 0); ?>"
           min="0" step="1">
    <div class="form-text">Higher number = shows first.</div>
  </div>
</div>
                     
                        
                    </div>

                    <!-- Section: Contact & Online -->
                    <div class="form-section">
                        <div class="form-section-title">Contact & Online Presence</div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="contact_info" class="form-label">Phone</label>
                                <input 
                                  type="text" 
                                  name="contact_info" 
                                  id="contact_info" 
                                  class="form-control" 
                                  value="<?php echo htmlspecialchars($service['contact_info']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="whatsapp" class="form-label">WhatsApp Number</label>
                                <input 
                                  type="text" 
                                  name="whatsapp" 
                                  id="whatsapp" 
                                  class="form-control" 
                                  value="<?php echo htmlspecialchars($service['whatsapp'] ?? ''); ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="website_url" class="form-label">Website URL</label>
                            <input 
                              type="url" 
                              name="website_url" 
                              id="website_url" 
                              class="form-control" 
                              value="<?php echo htmlspecialchars($service['website_url']); ?>">
                        </div>

                        <div class="row g-3 mb-0">
                            <div class="col-md-4">
                                <label class="form-label" for="facebook_url">Facebook URL</label>
                                <input 
                                  type="url" 
                                  class="form-control" 
                                  name="facebook_url" 
                                  id="facebook_url"
                                  value="<?php echo htmlspecialchars($service['facebook_url'] ?? ''); ?>"
                                  placeholder="https://facebook.com/tu-negocio">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="instagram_url">Instagram URL</label>
                                <input 
                                  type="url" 
                                  class="form-control" 
                                  name="instagram_url" 
                                  id="instagram_url"
                                  value="<?php echo htmlspecialchars($service['instagram_url'] ?? ''); ?>"
                                  placeholder="https://instagram.com/tu-negocio">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="tiktok_url">TikTok URL</label>
                                <input 
                                  type="url" 
                                  class="form-control" 
                                  name="tiktok_url" 
                                  id="tiktok_url"
                                  value="<?php echo htmlspecialchars($service['tiktok_url'] ?? ''); ?>"
                                  placeholder="https://www.tiktok.com/@tu-negocio">
                            </div>
                        </div>
                    </div>

                    <!-- Section: Address, Hours & Image -->
                    <div class="form-section mb-3">
                        <div class="form-section-title">Location Details & Image</div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="address" class="form-label">Address</label>
                                <input 
                                  type="text" 
                                  name="address" 
                                  id="address" 
                                  class="form-control" 
                                  value="<?php echo htmlspecialchars($service['address']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="hours" class="form-label">Hours</label>
                                <input 
                                  type="text" 
                                  name="hours" 
                                  id="hours" 
                                  class="form-control" 
                                  value="<?php echo htmlspecialchars($service['hours']); ?>">
                            </div>
                        </div>
<div class="mb-3">
    <label class="form-label" for="google_maps_url">Google Maps Link</label>
    <input 
      type="url" 
      class="form-control" 
      name="google_maps_url" 
      id="google_maps_url"
      value="<?php echo htmlspecialchars($service['google_maps_url'] ?? ''); ?>"
      placeholder="https://maps.app.goo.gl/xxxxxxxx">
</div>

                        <div class="mb-3">
                            <label class="form-label d-block">Current Image</label>
                            <?php if ($displayImage !== ''): ?>
                                <img 
                                  src="<?php echo htmlspecialchars($displayImage); ?>" 
                                  style="width:140px; height:auto; border-radius:8px; border:1px solid #ccc;">
                            <?php else: ?>
                                <p class="text-muted mb-0"><em>No image uploaded.</em></p>
                            <?php endif; ?>
                        </div>

                        <div class="mb-0">
                            <label for="image" class="form-label">Change Image (optional)</label>
                            <input type="file" name="image" id="image" class="form-control">
                            <div class="form-text">
                                Recommended: horizontal image, around 800×500px.
                            </div>
                        </div>
                    </div>

                    <!-- Footer buttons -->
                    <div class="d-flex justify-content-between mb-5">
                        <a href="admin_local_services.php" class="btn btn-outline-secondary">
                            Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-floppy-disk me-1"></i>Update Service
                        </button>
                    </div>

                </form>
            </div>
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
