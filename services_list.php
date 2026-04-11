<?php
// services_list.php - list of services with filters

include 'connect.php';

// Read filters from URL
$selected_beach_id     = isset($_GET['beach_id']) ? (int)$_GET['beach_id'] : 0;
$selected_main_cat_id  = isset($_GET['main_category_id']) ? (int)$_GET['main_category_id'] : 0;
$selected_subcat_id    = isset($_GET['subcategory_id']) ? (int)$_GET['subcategory_id'] : 0;
$search_query          = isset($_GET['q']) ? trim($_GET['q']) : "";

// Beaches
$beachesRes = $conn->query("SELECT id, name FROM beaches ORDER BY name");

// Main categories (parent_id IS NULL)
$mainCatsRes = $conn->query("
    SELECT id, name 
    FROM service_categories 
    WHERE parent_id IS NULL 
    ORDER BY name
");

// Subcategories (parent_id IS NOT NULL) – we’ll use this both in PHP and JS
$subcatsRes = $conn->query("
    SELECT id, name, parent_id
    FROM service_categories
    WHERE parent_id IS NOT NULL
    ORDER BY name
");

// Build a PHP array for subcategories grouped by parent
$subcatsByParent = [];
if ($subcatsRes && $subcatsRes->num_rows > 0) {
    while ($sc = $subcatsRes->fetch_assoc()) {
        $pid = (int)$sc['parent_id'];
        if (!isset($subcatsByParent[$pid])) {
            $subcatsByParent[$pid] = [];
        }
        $subcatsByParent[$pid][] = [
            'id'   => (int)$sc['id'],
            'name' => $sc['name'],
        ];
    }
}

// Base query for services (using joins so filters are easier)
$sql = "
    SELECT 
        s.id,
        s.name,
        s.description,
        s.contact_info,
        s.whatsapp,
        s.website_url,
        s.address,
        s.hours,
        s.image,
        GROUP_CONCAT(DISTINCT b.name ORDER BY b.name SEPARATOR ', ') AS beaches,
        GROUP_CONCAT(DISTINCT c.name ORDER BY c.name SEPARATOR ', ') AS categories
    FROM local_services s
    LEFT JOIN service_beach_links bl         ON s.id = bl.service_id
    LEFT JOIN beaches b                      ON bl.beach_id = b.id
    LEFT JOIN service_category_links scl     ON s.id = scl.service_id
    LEFT JOIN service_categories c           ON scl.category_id = c.id
    LEFT JOIN service_categories parent_cat  ON c.parent_id = parent_cat.id
    LEFT JOIN businesses biz                 ON biz.id = s.business_id
    WHERE 1 = 1
";


// Build dynamic WHERE parts
$whereParts = [];
// Always enforce: business must be active (or no business linked)
$whereParts[] = "(biz.id IS NULL OR biz.status = 'active')";
// 🔹 Filter: beach dropdown / hero / chips
if ($selected_beach_id > 0) {
    $whereParts[] = "bl.beach_id = " . $selected_beach_id;
}

// 🔹 Filter: subcategory (most specific)
if ($selected_subcat_id > 0) {
    $whereParts[] = "c.id = " . $selected_subcat_id;
}
// 🔹 Else filter: main category (either the parent itself or any of its children)
elseif ($selected_main_cat_id > 0) {
    $whereParts[] = "(c.id = {$selected_main_cat_id} OR parent_cat.id = {$selected_main_cat_id})";
}

// 🔹 Filter: global search (includes beach + category names)
if ($search_query !== "") {
    $safe_q = $conn->real_escape_string($search_query);
    $like   = "'%" . $safe_q . "%'";

    $whereParts[] = "
      (
        s.name         LIKE $like OR
        s.description  LIKE $like OR
        s.address      LIKE $like OR
        s.contact_info LIKE $like OR
        b.name         LIKE $like OR
        c.name         LIKE $like
      )
    ";
}

// Attach WHERE parts
if (!empty($whereParts)) {
    $sql .= " AND " . implode(" AND ", $whereParts);
}

$sql .= "
    GROUP BY s.id
    ORDER BY s.name ASC
";

$servicesRes = $conn->query($sql);


// Helper: truncate description
function cv_truncate($text, $maxChars = 160) {
    $text = trim(strip_tags($text ?? ''));
    if (strlen($text) <= $maxChars) return $text;
    $cut = substr($text, 0, $maxChars);
    $spacePos = strrpos($cut, ' ');
    if ($spacePos !== false) {
        $cut = substr($cut, 0, $spacePos);
    }
    return $cut . '…';
}

// Helper: WhatsApp link
function cv_whatsapp_link($number) {
    $clean = preg_replace('/\D+/', '', $number ?? '');
    if ($clean === '') return '';
    return 'https://wa.me/' . $clean;
}

// Export subcategories for JS
$subcatsJson = json_encode($subcatsByParent);
?>
<!DOCTYPE html>
<html>
<head>
    <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-17842239931"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'AW-17842239931');
</script>

    <title>Local Services – Costa Rica Caribbean</title>
    <link rel="stylesheet" href="styleblog.css">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">
    <link rel="stylesheet" href="css/plugins.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/orange.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="css/newcss.css" rel="stylesheet" type="text/css"/>
    <link href="css/search.css" rel="stylesheet" type="text/css"/>
    <style>
        body{
            font-size: 17px !important;
        }
        html{
            font-size: 17px !important;
        }

        /* HERO */
        .hero {
          position: relative;
          width: 100%;
          height: 260px;
          overflow: hidden;
        }
        .hero img {
          width: 100%;
          height: 100%;
          object-fit: cover;
          display: block;
        }
        .hero::after {
          content: "";
          position: absolute;
          inset: 0;
          background: linear-gradient(to bottom, rgba(0,0,0,0.35), rgba(0,0,0,0.7));
          z-index: 1;
        }
        .hero-title {
          position: absolute;
          top: 50%;
          left: 50%;
          transform: translate(-50%, -50%);
          z-index: 2;
          color: #fff;
          font-size: 2.4rem;
          font-weight: 900;
          text-align: center;
          text-shadow:
            -3px -3px 0 #000,
             3px -3px 0 #000,
            -3px  3px 0 #000,
             3px  3px 0 #000;
          letter-spacing: 1px;
        }
        .hero-subtitle {
          position: absolute;
          top: calc(50% + 55px);
          left: 50%;
          transform: translateX(-50%);
          z-index: 2;
          color: #fff;
          text-align: center;
          max-width: 700px;
          font-size: 1rem;
        }
        @media (max-width: 768px) {
          .hero {
            height: 220px;
          }
          .hero-title {
            font-size: 1.9rem;
          }
          .hero-subtitle {
            font-size: 0.9rem;
          }
        }

        /* FILTER BAR */
        .services-filter-bar {
            max-width: 1100px;
            margin: 20px auto 30px;
            padding: 12px 15px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }
        .services-filter-bar form {
            display: flex;
            flex-wrap: wrap;
            gap: 10px 14px;
            align-items: flex-end;
        }
        .filter-group {
            flex: 1 1 180px;
            min-width: 160px;
        }
        .filter-group label {
            display: block;
            font-size: 0.82rem;
            margin-bottom: 4px;
            font-weight: 600;
        }
        .filter-group select,
        .filter-group input[type="text"] {
            width: 100%;
            padding: 6px 8px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 0.9rem;
        }
        .services-filter-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .services-filter-actions button,
        .services-filter-actions a {
            border-radius: 999px;
            padding: 7px 16px;
            font-size: 0.9rem;
            border: none;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-apply {
            background: #00897b;
            color: #fff;
            font-weight: 600;
        }
        .btn-clear {
            background: #f1f1f1;
            color: #333;
        }

        /* GRID OF SERVICE CARDS */
        .services-page-wrap {
            max-width: 1100px;
            margin: 0 auto 40px;
            padding: 0 15px;
        }
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 20px;
        }
        .service-card {
            background: #fff;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            display: flex;
            flex-direction: column;
        }
        .service-image-wrapper {
            width: 100%;
            padding-top: 62%;
            position: relative;
            overflow: hidden;
        }
        .service-image-wrapper img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .service-image-placeholder {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, #e0f7fa, #fff3e0);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
            font-size: 2rem;
        }
        .service-card-body {
            padding: 10px 12px 12px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }
        .service-card-title {
            font-size: 1.05rem;
            font-weight: 700;
            margin: 0 0 4px;
        }
        .service-badges {
            margin-bottom: 6px;
            font-size: 0.75rem;
        }
        .badge-pill {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 999px;
            margin: 0 4px 4px 0;
            font-size: 0.74rem;
        }
        .badge-beach {
            background: #e0f7fa;
            color: #006064;
        }
        .badge-category {
            background: #fff3e0;
            color: #e65100;
        }
        .service-desc {
            font-size: 0.86rem;
            color: #555;
            margin-bottom: 4px;
        }
        .service-meta {
            font-size: 0.78rem;
            color: #666;
            margin-bottom: 2px;
        }
        .service-meta i {
            margin-right: 4px;
        }
        .service-card-footer {
            margin-top: auto;
            padding-top: 4px;
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }
        .service-btn {
            font-size: 0.8rem;
            border-radius: 999px;
            padding: 4px 9px;
            border: none;
            cursor: pointer;
            text-decoration: none;
        }
        .service-btn-whatsapp {
            background: #25D366;
            color: #fff;
        }
        .service-btn-website {
            background: #e3f2fd;
            color: #1565c0;
        }

        .services-empty {
            text-align: center;
            padding: 30px 10px;
            color: #777;
        }

        /* footer & whatsapp button same as other pages */
        .footer {
          background: #000;
          border-top: 3px solid #00d68f;
          padding: 50px 20px 25px;
          text-align: center;
          color: #f5f5f5;
          font-family: 'Poppins', sans-serif;
        }
        .footer-content { max-width: 1100px; margin: 0 auto; display: flex; flex-direction: column; gap: 28px; align-items: center; }
        .footer-section h4 { font-size: 1.5rem; margin-bottom: 10px; color: #00ffb3; letter-spacing: 1px; }
        .footer-section p, .footer-section a { color: #ddd; text-decoration: none; font-size: 0.95rem; }
        .footer-section a:hover { color: #00d68f; }
        .social { display: flex; gap: 22px; justify-content: center; }
        .social-icon { display: inline-flex; align-items: center; justify-content: center; width: 46px; height: 46px; border-radius: 50%; border: 2px solid #fff; color: #fff; font-size: 1.4rem; transition: all 0.3s ease; }
        .social-icon:hover { background: #00d68f; color: #000; transform: scale(1.15); box-shadow: 0 0 12px #00d68f; }
        .fb:hover { background: #1877F2; color: #fff; box-shadow: 0 0 12px #1877F2; }
        .ig:hover { background: #E4405F; color: #fff; box-shadow: 0 0 12px #E4405F; }
        .wa:hover { background: #25D366; color: #fff; box-shadow: 0 0 12px #25D366; }
        .legal { font-size: 0.9rem; color: #aaa; }
        .legal a { color: #00d68f; text-decoration: none; }
        .legal a:hover { text-decoration: underline; }
        .whatsapp-float {
          position: fixed;
          bottom: 25px;
          right: 25px;
          background-color: #25D366;
          color: #fff;
          width: 60px;
          height: 60px;
          border-radius: 50%;
          text-align: center;
          font-size: 2rem;
          box-shadow: 0 0 15px rgba(0, 0, 0, 0.4);
          z-index: 1000;
          transition: all 0.3s ease;
        }
        .whatsapp-float:hover {
          transform: scale(1.15);
          background-color: #1ebe5d;
          box-shadow: 0 0 15px #25D366;
        }
        .whatsapp-float i { line-height: 60px; }
    </style>
</head>
<body>
<?php
include 'includes/gttranslator.php';
?>
<!-- header (same as restaurants, just change active menu when you want) -->
<?php require_once __DIR__ . '/includes/navbar.php'; ?>

<!-- HERO -->
<div class="hero">
  <img src="images/hero_services_lg.jpg" alt="Local Services Costa Rica Caribbean">
  <h1 class="hero-title">Find Local Services</h1>
  <p class="hero-subtitle">Filter by beach, category or subcategory, or search by name and description.</p>
</div>

<!-- FILTER BAR -->
<div class="services-filter-bar">
    <form method="get" action="services_list.php">
        <div class="filter-group">
            <label for="filter_beach">Beach</label>
            <select name="beach_id" id="filter_beach">
                <option value="0">All beaches</option>
                <?php if ($beachesRes && $beachesRes->num_rows > 0): ?>
                    <?php while ($b = $beachesRes->fetch_assoc()): ?>
                        <option 
                            value="<?php echo (int)$b['id']; ?>"
                            <?php if ($selected_beach_id === (int)$b['id']) echo 'selected'; ?>
                        >
                            <?php echo htmlspecialchars($b['name']); ?>
                        </option>
                    <?php endwhile; ?>
                <?php endif; ?>
            </select>
        </div>

        <div class="filter-group">
            <label for="filter_main_cat">Category</label>
            <select name="main_category_id" id="filter_main_cat">
                <option value="0">All categories</option>
                <?php if ($mainCatsRes && $mainCatsRes->num_rows > 0): ?>
                    <?php while ($c = $mainCatsRes->fetch_assoc()): ?>
                        <option 
                            value="<?php echo (int)$c['id']; ?>"
                            <?php if ($selected_main_cat_id === (int)$c['id']) echo 'selected'; ?>
                        >
                            <?php echo htmlspecialchars($c['name']); ?>
                        </option>
                    <?php endwhile; ?>
                <?php endif; ?>
            </select>
        </div>

        <div class="filter-group">
            <label for="filter_subcat">Subcategory</label>
            <select name="subcategory_id" id="filter_subcat">
                <option value="0">All subcategories</option>
                <!-- Options will be filled by JS using main_category_id + subcatsJson -->
            </select>
        </div>

        <div class="filter-group">
            <label for="filter_search">Search</label>
            <input 
              type="text" 
              name="q" 
              id="filter_search"
              placeholder="e.g. taxi, massage, tour, clinic..."
              value="<?php echo htmlspecialchars($search_query); ?>"
            >
        </div>

        <div class="services-filter-actions">
            <button type="submit" class="btn-apply">
                <i class="fa-solid fa-magnifying-glass"></i> Apply filters
            </button>
            <?php if ($selected_beach_id || $selected_main_cat_id || $selected_subcat_id || $search_query !== ""): ?>
                <a href="services_list.php" class="btn-clear">
                    Clear
                </a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- SERVICES GRID -->
<div class="services-page-wrap">
    <?php if ($servicesRes && $servicesRes->num_rows > 0): ?>
        <div class="services-grid">
            <?php while ($row = $servicesRes->fetch_assoc()): ?>
                <?php
                    $beachList   = $row['beaches'] ? explode(', ', $row['beaches']) : [];
                    $catList     = $row['categories'] ? explode(', ', $row['categories']) : [];
                    $waLink      = $row['whatsapp'] ? cv_whatsapp_link($row['whatsapp']) : '';
                    $imagePath   = trim($row['image'] ?? '');
                    // If you store only filename, you can prepend folder here:
                    // if ($imagePath !== '') $imagePath = 'uploads/services/' . $imagePath;
                ?>
                <article class="service-card">
                    <div class="service-image-wrapper">
                        <?php if ($imagePath !== ''): ?>
                            <img src="<?php echo htmlspecialchars($imagePath); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                        <?php else: ?>
                            <div class="service-image-placeholder">
                                <i class="fa-solid fa-briefcase"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="service-card-body">
                        <h2 class="service-card-title"><?php echo htmlspecialchars($row['name']); ?></h2>
                        <div class="service-badges">
                            <?php foreach ($beachList as $bname): ?>
                                <span class="badge-pill badge-beach"><?php echo htmlspecialchars($bname); ?></span>
                            <?php endforeach; ?>
                            <?php foreach ($catList as $cname): ?>
                                <span class="badge-pill badge-category"><?php echo htmlspecialchars($cname); ?></span>
                            <?php endforeach; ?>
                        </div>

                        <?php if (!empty($row['description'])): ?>
                            <p class="service-desc">
                                <?php echo htmlspecialchars(cv_truncate($row['description'])); ?>
                            </p>
                        <?php endif; ?>

                        <?php if (!empty($row['address'])): ?>
                            <div class="service-meta">
                                <i class="fa-solid fa-location-dot"></i>
                                <?php echo htmlspecialchars($row['address']); ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($row['hours'])): ?>
                            <div class="service-meta">
                                <i class="fa-regular fa-clock"></i>
                                <?php echo htmlspecialchars($row['hours']); ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($row['contact_info']) || !empty($row['whatsapp'])): ?>
                            <div class="service-meta">
                                <i class="fa-solid fa-phone"></i>
                                <?php
                                    $contact = trim(($row['contact_info'] ?? '') . ' ' . ($row['whatsapp'] ?? ''));
                                    echo htmlspecialchars($contact);
                                ?>
                            </div>
                        <?php endif; ?>

                        <div class="service-card-footer">
                            <?php if ($waLink): ?>
                                <a href="<?php echo $waLink; ?>" target="_blank" class="service-btn service-btn-whatsapp">
                                    <i class="fa-brands fa-whatsapp"></i> WhatsApp
                                </a>
                            <?php endif; ?>
                            <?php if (!empty($row['website_url'])): ?>
                                <a href="<?php echo htmlspecialchars($row['website_url']); ?>" target="_blank" class="service-btn service-btn-website">
                                    Website
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="services-empty">
            No services found with these filters.<br>
            Try another beach, category or search term.
        </div>
    <?php endif; ?>
</div>

<?php include "footer_green.php"; ?>

<!-- Floating WhatsApp Button -->
<a href="https://wa.me/50688902444" 
   class="whatsapp-float" 
   target="_blank" 
   aria-label="Chat on WhatsApp">
   <i class="fa-brands fa-whatsapp"></i>
</a>

<script src="js/jquery-3.1.1.min.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script>
    // Subcategories data from PHP
    const subcatsByParent = <?php echo $subcatsJson ?: '{}'; ?>;
    const selectedMainCat = <?php echo (int)$selected_main_cat_id; ?>;
    const selectedSubcat  = <?php echo (int)$selected_subcat_id; ?>;

    function populateSubcategories() {
        const mainSelect = document.getElementById('filter_main_cat');
        const subSelect  = document.getElementById('filter_subcat');
        if (!mainSelect || !subSelect) return;

        const mainId = parseInt(mainSelect.value, 10) || 0;
        subSelect.innerHTML = '<option value="0">All subcategories</option>';

        if (mainId > 0 && subcatsByParent[mainId]) {
            subcatsByParent[mainId].forEach(sc => {
                const opt = document.createElement('option');
                opt.value = sc.id;
                opt.textContent = sc.name;
                if (sc.id === selectedSubcat) {
                    opt.selected = true;
                }
                subSelect.appendChild(opt);
            });
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const mainSelect = document.getElementById('filter_main_cat');
        if (mainSelect) {
            mainSelect.addEventListener('change', function() {
                // When changing main category, clear selected subcat
                const subSelect = document.getElementById('filter_subcat');
                if (subSelect) subSelect.value = "0";
                populateSubcategories();
            });
            // Initial population on page load
            populateSubcategories();
        }
    });
</script>
</body>
</html>
