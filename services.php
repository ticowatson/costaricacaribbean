<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-5WJG29X8');</script>
<!-- End Google Tag Manager -->
<?php
include 'connect.php';

// beach + filters from URL
$selected_beach_id    = isset($_GET['beach_id']) ? (int)$_GET['beach_id'] : 0;
$selected_main_cat_id = isset($_GET['main_category_id']) ? (int)$_GET['main_category_id'] : 0;
$selected_subcat_id   = isset($_GET['subcategory_id']) ? (int)$_GET['subcategory_id'] : 0;
$search_query         = isset($_GET['q']) ? trim($_GET['q']) : "";

// Decide what to show
if (
    $selected_main_cat_id === 0 &&
    $selected_subcat_id === 0 &&
    $search_query === "" &&
    $selected_beach_id === 0
) {
    $viewMode = 'main_categories';   // first view
} elseif ($selected_main_cat_id > 0 && $selected_subcat_id === 0 && $search_query === "" && $selected_beach_id === 0) {
    $viewMode = 'subcategories';
} else {
    $viewMode = 'list';
}


// For breadcrumb labels
$selectedMainCatName = '';
$selectedSubcatName  = '';

if ($selected_main_cat_id > 0) {
    $resMainName = $conn->query("
        SELECT name 
        FROM service_categories
        WHERE id = {$selected_main_cat_id}
        LIMIT 1
    ");
    if ($resMainName && $resMainName->num_rows > 0) {
        $selectedMainCatName = $resMainName->fetch_assoc()['name'];
    }
}

if ($selected_subcat_id > 0) {
    $resSubName = $conn->query("
        SELECT name 
        FROM service_categories
        WHERE id = {$selected_subcat_id}
        LIMIT 1
    ");
    if ($resSubName && $resSubName->num_rows > 0) {
        $selectedSubcatName = $resSubName->fetch_assoc()['name'];
    }
}

// ---------- HERO TITLE & SUBTITLE (defaults) ----------
// (Always defined so we avoid undefined-variable warnings)
$heroTitle = 'Local Services';
$heroSubtitle = 'Find the right help, in the right beach town.';

// If user clicked a main category and is on the subcategories grid:
if ($viewMode === 'subcategories' && $selectedMainCatName !== '') {
    $heroTitle = $selectedMainCatName;
 //   $heroSubtitle = 'Choose a subcategory under ' . $selectedMainCatName . '.';

// If user is on the list view:
} elseif ($viewMode === 'list') {

    // Subcategory selected → hero shows subcategory
    if ($selectedSubcatName !== '') {
        $heroTitle = $selectedSubcatName;
        $heroSubtitle = 'Services in ' . $selectedSubcatName . '.';

    // Only main category selected → hero shows main category
    } elseif ($selectedMainCatName !== '') {
        $heroTitle = $selectedMainCatName;
        $heroSubtitle = 'Services in ' . $selectedMainCatName . '.';

    // No category but some filters/search
    } elseif ($search_query !== '' || $selected_beach_id > 0) {
        $heroTitle = 'Service results';
        $heroSubtitle = 'Filtered services in the Costa Rica South Caribbean.';
    }
}

// --- beaches for chips + filter select ---
$sql_beaches = "SELECT id, name FROM beaches ORDER BY name";
$beaches = $conn->query($sql_beaches);

// --- main service categories (for hero and grid) ---
$mainCatsRes = $conn->query("
    SELECT id, name
    FROM service_categories
    WHERE parent_id IS NULL
    ORDER BY name
");

// --- subcategories (for JS) ---
$subcatsRes = $conn->query("
    SELECT id, name, parent_id
    FROM service_categories
    WHERE parent_id IS NOT NULL
    ORDER BY name
");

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
$subcatsJson = json_encode($subcatsByParent);

// Categories for main squares
$cats = $conn->query("
    SELECT id, name, main_image
    FROM service_categories
    WHERE parent_id IS NULL
    ORDER BY name
");
$main_cat_count = ($cats) ? $cats->num_rows : 0;
// ---------- HERO IMAGE (dynamic based on selected category/subcategory) ----------
// Default hero image
$heroImage = 'images/21.png';

// If a SUBCATEGORY is selected, try its image first
if ($selected_subcat_id > 0) {
    $resHero = $conn->query("
        SELECT main_image, parent_id
        FROM service_categories
        WHERE id = {$selected_subcat_id}
        LIMIT 1
    ");
    if ($resHero && $resHero->num_rows > 0) {
        $h = $resHero->fetch_assoc();

        if (!empty($h['main_image'])) {
            $heroImage = 'uploads/service_categories/' . $h['main_image'];
        } elseif (!empty($h['parent_id'])) {
            // fallback: parent (main category) image
            $pid = (int)$h['parent_id'];
            $resParent = $conn->query("
                SELECT main_image
                FROM service_categories
                WHERE id = {$pid}
                LIMIT 1
            ");
            if ($resParent && $resParent->num_rows > 0) {
                $p = $resParent->fetch_assoc();
                if (!empty($p['main_image'])) {
                    $heroImage = 'uploads/service_categories/' . $p['main_image'];
                }
            }
        }
    }

// Else if only MAIN CATEGORY is selected, try its image
} elseif ($selected_main_cat_id > 0) {
    $resHero = $conn->query("
        SELECT main_image
        FROM service_categories
        WHERE id = {$selected_main_cat_id}
        LIMIT 1
    ");
    if ($resHero && $resHero->num_rows > 0) {
        $h = $resHero->fetch_assoc();
        if (!empty($h['main_image'])) {
            $heroImage = 'uploads/service_categories/' . $h['main_image'];
        }
    }
}

// ========== LIST VIEW QUERY (BUSINESS CARDS) ==========


// Helpers (same as services_list.php)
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

function cv_whatsapp_link($number) {
    $clean = preg_replace('/\D+/', '', $number ?? '');
    if ($clean === '') return '';
    return 'https://wa.me/' . $clean;
}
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
    <?php
$isResults =
  (!empty($_GET['q'])) ||
  (!empty($_GET['beach_id']) && (int)$_GET['beach_id'] > 0) ||
  (!empty($_GET['main_category_id']) && (int)$_GET['main_category_id'] > 0) ||
  (!empty($_GET['subcategory_id']) && (int)$_GET['subcategory_id'] > 0);

if ($isResults) {
  echo '<meta name="robots" content="noindex,follow">' . PHP_EOL;
}
?>
 <link rel="stylesheet" href="/styleblog.css?v=20260116">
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
    <link href="css/services.css" rel="stylesheet" type="text/css"/>
    <link href="css/search.css" rel="stylesheet" type="text/css"/>
    <style>
  .service-rating {
    margin-top: 8px;
    margin-bottom: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    font-size: 0.9rem;
  }
  .service-rating .stars {
    font-size: 1rem;
  }
  .service-rating .rating-text {
    color: #555;
    font-size: 0.85rem;
  }
  .service-rating .no-reviews {
    color: #888;
    font-size: 0.8rem;
  }
  /* When there are fewer than 3 services, keep cards narrower and centered */
.services-grid.few-services {
    max-width: 900px;                 /* similar to restaurants */
    margin: 0 auto;                   /* center the grid */
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    justify-items: center;            /* center individual cards */
}

/* Prevent a single card from becoming super wide */
.services-grid.few-services .service-card {
    max-width: 360px;
    width: 100%;
}
/* When there are only 1–3 main categories, make the grid narrower & centered */
.activity-grid.few-main-categories {
    max-width: 900px;                         /* not full screen */
    margin: 0 auto;                           /* center grid */
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    justify-items: center;                    /* center cards inside */
}

/* Prevent a single card from stretching too wide on big screens */
.activity-grid.few-main-categories .activity-card {
    max-width: 360px;
    width: 100%;
}
/* When there are only 1–3 subcategories, make the grid narrower & centered */
.activity-grid.few-subcategories {
    max-width: 900px;                        /* narrower than full width */
    margin: 0 auto;                          /* center grid */
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    justify-items: center;                   /* center each card */
}

/* Prevent a single card from going huge on big screens */
.activity-grid.few-subcategories .activity-card {
    max-width: 360px;
    width: 100%;
}

</style>

</head>
<body>
<?php
include 'includes/gttranslator.php';
?>
<!-- header -->
<?php require_once __DIR__ . '/includes/navbar.php'; ?>
<!-- header -->
<?php
// Back URL used inside hero (when not on main view)
$backUrl = 'services.php';
if ($selected_beach_id > 0) {
    $backUrl .= '?beach_id=' . $selected_beach_id;
}
?>

<!-- HERO / MAIN IMAGE -->
<!-- HERO / MAIN IMAGE -->
<div class="hero">
  <img src="<?php echo htmlspecialchars($heroImage); ?>" alt="Local Services Costa Rica Caribbean">
  <div class="hero-inner">

      <h1 class="hero-title">
        <?php echo htmlspecialchars($heroTitle); ?>
      </h1>
      <p class="hero-subtitle">
        <?php echo htmlspecialchars($heroSubtitle); ?>
      </p>

      <div class="breadcrumb-hero">
        <nav class="breadcrumb">
          <a href="index.php">Home</a>
          <span>&raquo;</span>
          <a href="services.php">Services</a>

          <?php if ($selectedMainCatName !== ''): ?>
            <span>&raquo;</span>
            <span class="current"><?php echo htmlspecialchars($selectedMainCatName); ?></span>
          <?php endif; ?>

          <?php if ($selectedSubcatName !== ''): ?>
            <span>&raquo;</span>
            <span class="current"><?php echo htmlspecialchars($selectedSubcatName); ?></span>
          <?php endif; ?>

          <?php if ($viewMode === 'list' && $search_query !== ""): ?>
            <span>&raquo;</span>
            <span class="current">Search results</span>
          <?php endif; ?>
        </nav>

        <?php if ($viewMode !== 'main_categories'): ?>
          <a href="<?php echo $backUrl; ?>" class="hero-back-link">
            <i class="fa-solid fa-arrow-left"></i>
            Back to all service categories
          </a>
        <?php endif; ?>
      </div>
  </div>
</div>


<!-- GLOBAL FILTER BAR -->
<div class="services-filter-bar">
   <form method="get" action="services.php">

        <div class="filter-group">
            <label for="filter_beach">Beach</label>
            <select name="beach_id" id="filter_beach">
                <option value="0">All beaches</option>
                <?php
                $beachesForFilter = $conn->query("SELECT id, name FROM beaches ORDER BY name");
                if ($beachesForFilter && $beachesForFilter->num_rows > 0):
                    while ($b = $beachesForFilter->fetch_assoc()):
                        $bId = (int)$b['id'];
                ?>
                    <option 
                        value="<?php echo $bId; ?>"
                        <?php if ($selected_beach_id === $bId) echo 'selected'; ?>
                    >
                        <?php echo htmlspecialchars($b['name']); ?>
                    </option>
                <?php
                    endwhile;
                endif;
                ?>
            </select>
        </div>

        <div class="filter-group">
            <label for="filter_main_cat">Category</label>
            <select name="main_category_id" id="filter_main_cat">
                <option value="0">All categories</option>
                <?php
                $mainCatsForFilter = $conn->query("
                    SELECT id, name
                    FROM service_categories
                    WHERE parent_id IS NULL
                    ORDER BY name
                ");
                if ($mainCatsForFilter && $mainCatsForFilter->num_rows > 0):
                    while ($c = $mainCatsForFilter->fetch_assoc()):
                        $cId = (int)$c['id'];
                ?>
                    <option 
                        value="<?php echo $cId; ?>"
                        <?php if ($selected_main_cat_id === $cId) echo 'selected'; ?>
                    >
                        <?php echo htmlspecialchars($c['name']); ?>
                    </option>
                <?php
                    endwhile;
                endif;
                ?>
            </select>
        </div>

        <div class="filter-group">
            <label for="filter_subcat">Subcategory</label>
            <select name="subcategory_id" id="filter_subcat">
                <option value="0">All subcategories</option>
                <!-- Will be filled by JS -->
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
                <a href="services.php" class="btn-clear">
                    Clear
                </a>
            <?php endif; ?>
        </div>
    </form>
</div>


<?php
// Back to categories if we’re not in the root view
if ($viewMode !== 'main_categories'):
    $backUrl = 'services.php';
    if ($selected_beach_id > 0) {
        $backUrl .= '?beach_id=' . $selected_beach_id;
    }
?>

<?php endif; ?>

<br>

<?php if ($viewMode === 'main_categories'): ?>

    <!-- MAIN CONTENT: SERVICE CATEGORY SQUARES -->
    <div class="page-wrap view-section">
      <div class="activity-grid <?php echo ($main_cat_count > 0 && $main_cat_count <= 3 ? 'few-main-categories' : ''); ?>">
        <?php while($row = $cats->fetch_assoc()): ?>

          <?php
            $catId = (int)$row['id'];
            $url = "services.php?main_category_id=" . $catId;
            if ($selected_beach_id > 0) {
                $url .= "&beach_id=" . $selected_beach_id;
            }
            if (!empty($row['main_image'])) {
                $img = 'uploads/service_categories/' . $row['main_image'];
            } else {
                $img = 'images/hero_services_lg.jpg';
            }
          ?>
          <a class="activity-card" href="<?php echo $url; ?>">
            <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
            <h2 class="activity-title"><?php echo htmlspecialchars($row['name']); ?></h2>
          </a>
        <?php endwhile; ?>
      </div>
    </div>

<?php elseif ($viewMode === 'subcategories'): ?>

    <?php
    $mainCatRow = null;
    $resMain = $conn->query("
        SELECT id, name, main_image 
        FROM service_categories
        WHERE id = {$selected_main_cat_id} AND parent_id IS NULL
        LIMIT 1
    ");
    if ($resMain && $resMain->num_rows > 0) {
        $mainCatRow = $resMain->fetch_assoc();
    }

  $subcatsForMain = $conn->query("
    SELECT id, name, main_image
    FROM service_categories
    WHERE parent_id = {$selected_main_cat_id}
    ORDER BY name
");

$subcat_count = ($subcatsForMain) ? $subcatsForMain->num_rows : 0;
?>

<div class="page-wrap view-section">
 <!-- <h2 style="text-align:center;margin-bottom:20px;">
  <?php //echo htmlspecialchars($mainCatRow['name'] ?? 'Subcategories'); ?>
  </h2> -->

  <div class="activity-grid <?php echo ($subcat_count > 0 && $subcat_count <= 3 ? 'few-subcategories' : ''); ?>">
    <?php if ($subcatsForMain && $subcatsForMain->num_rows > 0): ?>
      <?php while($sub = $subcatsForMain->fetch_assoc()): ?>

            <?php
              $subId = (int)$sub['id'];
              $img = !empty($sub['main_image'])
                  ? 'uploads/service_categories/' . $sub['main_image']
                  : 'images/hero_services_lg.jpg';

              $url = "services.php?main_category_id={$selected_main_cat_id}&subcategory_id={$subId}";
              if ($selected_beach_id > 0) {
                  $url .= "&beach_id={$selected_beach_id}";
              }
            ?>
            <a class="activity-card" href="<?php echo $url; ?>">
              <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($sub['name']); ?>">
              <h2 class="activity-title"><?php echo htmlspecialchars($sub['name']); ?></h2>
            </a>
          <?php endwhile; ?>
        <?php else: ?>
          <p style="text-align:center;padding:30px;">
            No subcategories defined yet for this category.
          </p>
        <?php endif; ?>
      </div>
    </div>

<?php else:  // $viewMode === 'list' ?>

    <?php
    // Build SQL similar to services_list.php
// Build SQL similar to services_list.php, now with reviews
// Build SQL similar to services_list.php, now with reviews + hero image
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
        s.image_url AS legacy_image,
        -- hero image from local_service_images
        (
            SELECT li.image_url
            FROM local_service_images li
            WHERE li.service_id = s.id
              AND li.image_role = 'hero'
            ORDER BY li.sort_order ASC, li.id ASC
            LIMIT 1
        ) AS hero_image,
        GROUP_CONCAT(DISTINCT b.name ORDER BY b.name SEPARATOR ', ') AS beaches,
        GROUP_CONCAT(DISTINCT c.name ORDER BY c.name SEPARATOR ', ') AS categories,
        AVG(r.rating) AS avg_rating,
        COUNT(r.id)   AS review_count
    FROM local_services s
    LEFT JOIN service_beach_links bl  ON s.id = bl.service_id
    LEFT JOIN beaches b               ON bl.beach_id = b.id
    LEFT JOIN service_category_links scl ON s.id = scl.service_id
    LEFT JOIN service_categories c    ON scl.category_id = c.id
    LEFT JOIN reviews r
           ON r.entity_type = 'service'
          AND r.entity_id   = s.id
          AND r.status      = 'approved'
    WHERE 1
";



    if ($selected_beach_id > 0) {
        $sql .= " AND s.id IN (
                    SELECT service_id 
                    FROM service_beach_links 
                    WHERE beach_id = " . $selected_beach_id . "
                )";
    }

    if ($selected_subcat_id > 0) {
        $sql .= " AND s.id IN (
                    SELECT service_id 
                    FROM service_category_links 
                    WHERE category_id = " . $selected_subcat_id . "
                )";
    } elseif ($selected_main_cat_id > 0) {
        $sql .= " AND s.id IN (
                    SELECT scl2.service_id
                    FROM service_category_links scl2
                    JOIN service_categories sc2 ON scl2.category_id = sc2.id
                    WHERE sc2.id = " . $selected_main_cat_id . "
                       OR sc2.parent_id = " . $selected_main_cat_id . "
                )";
    }

    if ($search_query !== "") {
        $safe_q = $conn->real_escape_string($search_query);
        $like = "'%" . $safe_q . "%'";
        $sql .= " AND (
                    s.name LIKE $like
                    OR s.description LIKE $like
                    OR s.address LIKE $like
                )";
    }

    $sql .= " GROUP BY s.id ORDER BY s.name ASC";
    $servicesRes = $conn->query($sql);
    $service_count = ($servicesRes) ? $servicesRes->num_rows : 0;

    ?>
    <!-- the rest of your list view (services-page-wrap, services-grid, cards...) stays the same -->


    <div class="services-page-wrap view-section">
      <!--       <h2 style="text-align:center;margin:0 0 18px;">
       // <?php 
          //  if ($selectedSubcatName !== '') {
          //      echo htmlspecialchars($selectedSubcatName);
          //  } elseif ($selectedMainCatName !== '') {
          //      echo htmlspecialchars($selectedMainCatName);
          //  } else {
               // echo 'All Services';
          //  }
        ?>
    </h2> -->

   <?php if ($servicesRes && $servicesRes->num_rows > 0): ?>
    <div class="services-grid <?php echo ($service_count < 3 ? 'few-services' : ''); ?>">

 <?php while ($row = $servicesRes->fetch_assoc()): ?>
    <?php
      $beachList   = $row['beaches'] ? explode(', ', $row['beaches']) : [];
    $catList     = $row['categories'] ? explode(', ', $row['categories']) : [];
  

    // MAIN service image for the business card
    // 1) Intentar hero desde local_service_images
    $hero = trim($row['hero_image'] ?? '');

    if ($hero !== '') {
        $imagePath = 'uploads/services/' . $hero;
    } else {
        // 2) Fallback: imagen vieja en local_services.image_url (si aún existe)
        $legacy = trim($row['legacy_image'] ?? '');
        if ($legacy !== '') {
            $imagePath = 'uploads/services/' . $legacy;
        } else {
            // 3) Fallback final: hero de categoría (la $heroImage que ya traes arriba)
            $imagePath = $heroImage;
        }
    }

    // Detail page URL
    $detailUrl = 'service_detail.php?id=' . (int)$row['id'];

    // ratings
    $avg   = $row['avg_rating'] ? round($row['avg_rating'], 1) : 0;
    $count = (int)$row['review_count'];
    $roundedStars = $avg ? round($avg) : 0;


    ?>
    <article class="service-card">
        <div class="service-image-wrapper">
            <a href="<?php echo $detailUrl; ?>" class="service-image-link">
                <?php if ($imagePath !== ''): ?>
                    <img src="<?php echo htmlspecialchars($imagePath); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                <?php else: ?>
                    <div class="service-image-placeholder">
                        <i class="fa-solid fa-briefcase"></i>
                    </div>
                <?php endif; ?>
            </a>
        </div>

        <div class="service-card-body">
                        <div class="service-rating">
                <?php if ($count > 0): ?>
                    <span class="stars">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <?php echo ($i <= $roundedStars) ? '⭐' : '☆'; ?>
                        <?php endfor; ?>
                    </span>
                    <span class="rating-text">
                        <?php echo $avg; ?>/5 (<?php echo $count; ?>)
                    </span>
                <?php else: ?>
                    <span class="rating-text no-reviews">
                        No reviews yet
                    </span>
                <?php endif; ?>
            </div>

            <h2 class="service-card-title">
                <a href="<?php echo $detailUrl; ?>">
                    <?php echo htmlspecialchars($row['name']); ?>
                </a>
            </h2>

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
                <a href="<?php echo $detailUrl; ?>" class="service-btn service-btn-website">
                    More details
                </a>

 <a href="/track/whatsapp.php?type=service&id=<?php echo (int)$row['id']; ?>&action=contact"
   target="_blank"
   rel="noopener"
   class="service-btn service-btn-whatsapp">
   <i class="fa-brands fa-whatsapp"></i> WhatsApp
</a>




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

<?php endif; ?>

<br><br>

<!-- FOOTER -->
<footer class="footer">
  <div class="footer-content">
    <div class="footer-section">
      <a href="index.php">
        <h4>Costa Rica Caribbean</h4>
      </a>
      <p>
        Manzanillo, Limón, Costa Rica<br />
        WhatsApp:
        <a href="https://wa.me/50688902444" target="_blank">+506 88902444</a><br />
        
        <!-- General contact -->
        <strong>General / General:</strong>
        <a href="mailto:hola@costaricacaribbean.com">hola@costaricacaribbean.com</a><br />

        <!-- Business & partners -->
        <strong>Business & Partners / Socios:</strong>
        <a href="mailto:partners@costaricacaribbean.com">partners@costaricacaribbean.com</a><br />

        <!-- Investors -->
        <strong>Investors / Inversionistas:</strong>
        <a href="mailto:investors@costaricacaribbean.com">investors@costaricacaribbean.com</a>
      </p>
    </div>


    <div class="footer-section social">
      <a
        href="https://www.facebook.com/costaricacaribbean"
        target="_blank"
        class="social-icon fb"
      >
        <i class="fa-brands fa-facebook"></i>
      </a>
      <a
        href="https://www.instagram.com/costaricacaribbean"
        target="_blank"
        class="social-icon ig"
      >
        <i class="fa-brands fa-instagram"></i>
      </a>
      <a
        href="https://wa.me/50688902444"
        target="_blank"
        class="social-icon wa"
      >
 <i class="fa-brands fa-whatsapp"></i>

      </a>
    </div>

    <div class="footer-section legal">
      <p>© 2025 Costa Rica Caribbean. All Rights Reserved.</p>

      <p>
        <a href="unete-en.php">Join Us</a> / <a href="unete.php">Únete</a><br>
        <a href="investors-en.php">Looking to Invest?</a> /
        <a href="investors.php">Buscamos inversionistas</a><br>
        <a href="#">Privacy Policy</a> | <a href="#">Terms of Service</a>
      </p>
    </div>

    <br /><br />
  </div>
</footer>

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
                const subSelect = document.getElementById('filter_subcat');
                if (subSelect) subSelect.value = "0";
                populateSubcategories();
            });
            populateSubcategories();
        }
    });
</script>

</body>
</html>
