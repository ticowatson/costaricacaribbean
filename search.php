<?php
// /search.php  (HTML results page)

require_once __DIR__ . '/connect.php';
require_once __DIR__ . '/config/base.php';

// 1) Read raw query, trim, and cap length
$q_raw = (string)($_GET['q'] ?? '');
$q_raw = trim($q_raw);
$q_raw = mb_substr($q_raw, 0, 120); // hard cap to stop garbage payloads


// Detect placeholder / junk search terms that should never be treated as real searches
$q_raw_lc = mb_strtolower($q_raw);

$blockedExactTerms = [
  '',
  '{search_term_string}',
  '%7bsearch_term_string%7d',
  '{searchterm}',
  '{search_term}',
  'search_term_string',
  'undefined',
  'null'
];

$isBlockedQuery = in_array($q_raw_lc, $blockedExactTerms, true);

// Optional: block terms that still contain obvious placeholder patterns
if (!$isBlockedQuery) {
  if (strpos($q_raw_lc, '{search_') !== false || strpos($q_raw_lc, 'search_term_string') !== false) {
    $isBlockedQuery = true;
  }
}

// 2) Normalize for searching
$q = $isBlockedQuery ? '' : normalize_search_query($q_raw);
$like = normalize_like_query($q);

function runQuery(mysqli $conn, string $sql, string $types, array $params): array {
  $stmt = $conn->prepare($sql);
  if (!$stmt) return [];
  if ($types !== '' && !empty($params)) {
    $stmt->bind_param($types, ...$params);
  }
  $stmt->execute();
  $res = $stmt->get_result();
  $out = [];
  while ($row = $res->fetch_assoc()) $out[] = $row;
  $stmt->close();
  return $out;
}

function tokensFromQuery(string $q): array {
  $parts = preg_split('/\s+/', trim($q));
  $parts = array_filter($parts, fn($t) => mb_strlen($t) >= 2);
  // remove duplicates
  $parts = array_values(array_unique($parts));
  // cap to avoid huge regex
  return array_slice($parts, 0, 8);
}

function highlightText(string $text, array $tokens): string {
  if ($text === '' || empty($tokens)) return htmlspecialchars($text);
  $safe = htmlspecialchars($text);
  foreach ($tokens as $t) {
    $t = trim($t);
    if ($t === '') continue;
    $re = '/' . preg_quote($t, '/') . '/i';
    $safe = preg_replace($re, '<mark>$0</mark>', $safe);
  }
  return $safe;
}




function urlBeach(array $r, string $BASE_URL): string {
  if (!empty($r['slug'])) return $BASE_URL . '/beaches/' . rawurlencode($r['slug']);
  return $BASE_URL . '/beach/beach.php?slug=' . urlencode($r['slug'] ?? '');
}

function urlActivity(array $r, string $BASE_URL): string {
  if (!empty($r['slug'])) return $BASE_URL . '/activities/' . rawurlencode($r['slug']);
  return $BASE_URL . '/activity_detail.php?id=' . (int)$r['id'];
}
function urlRestaurant(array $r, string $BASE_URL): string {
  if (!empty($r['slug'])) return $BASE_URL . '/restaurants/' . rawurlencode($r['slug']);
 return $BASE_URL . '/restaurant_detail.php?id=' . (int)$r['id'];

}
function urlService(array $r, string $BASE_URL): string {
  if (!empty($r['slug'])) return $BASE_URL . '/services/' . rawurlencode($r['slug']);
  return $BASE_URL . '/service_detail.php?id=' . (int)$r['id'];
}

// Optional filter dropdown (?type=all|beaches|activities|restaurants|services|essentials)
$type = strtolower(trim($_GET['type'] ?? 'all'));
$allowedTypes = ['all','beaches','activities','restaurants','services','essentials'];
if (!in_array($type, $allowedTypes, true)) $type = 'all';

$groups = [
  'essentials'  => [],
  'services'    => [],
  'restaurants' => [],
  'activities'  => [],
  'beaches'     => [],
];

$essId = null;
$ess = runQuery($conn, "SELECT id FROM service_categories WHERE name = ? LIMIT 1", "s", ["Essentials & Infrastructure"]);
if ($ess) $essId = (int)$ess[0]['id'];

if (!$isBlockedQuery && mb_strlen($q) >= 2) {

  // Beaches
  if ($type === 'all' || $type === 'beaches') {

    // FULLTEXT first
    $groups['beaches'] = runQuery($conn, "
      SELECT id, name, slug
      FROM beaches
      WHERE MATCH(name, description1, description2, keywords) AGAINST (? IN NATURAL LANGUAGE MODE)
      ORDER BY MATCH(name, description1, description2, keywords) AGAINST (? IN NATURAL LANGUAGE MODE) DESC
      LIMIT 60
    ", "ss", [$q, $q]);

    // fallback to LIKE if empty
    if (empty($groups['beaches'])) {
      $groups['beaches'] = runQuery($conn, "
        SELECT id, name, slug
        FROM beaches
        WHERE name LIKE ? OR slug LIKE ? OR keywords LIKE ?
        ORDER BY name ASC
        LIMIT 60
      ", "sss", [$like, $like, $like]);
    }
  }

  // Activities
  if ($type === 'all' || $type === 'activities') {

    $groups['activities'] = runQuery($conn, "
      SELECT a.id, a.title, a.slug, bch.name AS beach_name
      FROM activities a
      LEFT JOIN businesses biz ON biz.id = a.business_id
      LEFT JOIN beaches bch ON bch.id = biz.beach_id
      WHERE MATCH(a.title, a.short_description, a.description, a.keywords) AGAINST (? IN NATURAL LANGUAGE MODE)
      ORDER BY MATCH(a.title, a.short_description, a.description, a.keywords) AGAINST (? IN NATURAL LANGUAGE MODE) DESC
      LIMIT 60
    ", "ss", [$q, $q]);

    if (empty($groups['activities'])) {
      $groups['activities'] = runQuery($conn, "
        SELECT a.id, a.title, a.slug, bch.name AS beach_name
        FROM activities a
        LEFT JOIN businesses biz ON biz.id = a.business_id
        LEFT JOIN beaches bch ON bch.id = biz.beach_id
        WHERE a.title LIKE ?
           OR a.short_description LIKE ?
           OR a.description LIKE ?
           OR a.keywords LIKE ?
        ORDER BY a.title ASC
        LIMIT 60
      ", "ssss", [$like, $like, $like, $like]);
    }
  }

  // Restaurants
  if ($type === 'all' || $type === 'restaurants') {

    $groups['restaurants'] = runQuery($conn, "
      SELECT r.id, r.name, r.slug,
             GROUP_CONCAT(DISTINCT b.name ORDER BY b.name SEPARATOR ', ') AS beaches
      FROM restaurants r
      LEFT JOIN restaurant_beach_links rbl ON rbl.restaurant_id = r.id
      LEFT JOIN beaches b ON b.id = rbl.beach_id
      WHERE r.status = 'active'
        AND MATCH(r.name, r.description, r.keywords) AGAINST (? IN NATURAL LANGUAGE MODE)
      GROUP BY r.id
      ORDER BY MATCH(r.name, r.description, r.keywords) AGAINST (? IN NATURAL LANGUAGE MODE) DESC
      LIMIT 60
    ", "ss", [$q, $q]);

    if (empty($groups['restaurants'])) {
      $groups['restaurants'] = runQuery($conn, "
        SELECT r.id, r.name, r.slug,
               GROUP_CONCAT(DISTINCT b.name ORDER BY b.name SEPARATOR ', ') AS beaches
        FROM restaurants r
        LEFT JOIN restaurant_beach_links rbl ON rbl.restaurant_id = r.id
        LEFT JOIN beaches b ON b.id = rbl.beach_id
        WHERE r.status = 'active'
          AND (r.name LIKE ? OR r.description LIKE ? OR r.keywords LIKE ?)
        GROUP BY r.id
        ORDER BY r.name ASC
        LIMIT 60
      ", "sss", [$like, $like, $like]);
    }

    // --- Also search MENU items and merge into restaurants results ---
    $menuRows = runQuery($conn, "
      SELECT 
        r.id, r.name, r.slug,
        GROUP_CONCAT(DISTINCT m.title ORDER BY m.title SEPARATOR ', ') AS matched_items,
        MAX(MATCH(m.title, m.description) AGAINST (? IN NATURAL LANGUAGE MODE)) AS score
      FROM restaurant_menu_items m
      JOIN restaurants r ON r.id = m.restaurant_id
      WHERE m.is_active = 1
        AND r.status = 'active'
        AND MATCH(m.title, m.description) AGAINST (? IN NATURAL LANGUAGE MODE)
      GROUP BY r.id
      ORDER BY score DESC
      LIMIT 60
    ", "ss", [$q, $q]);

    if (empty($menuRows)) {
      $menuRows = runQuery($conn, "
        SELECT 
          r.id, r.name, r.slug,
          GROUP_CONCAT(DISTINCT m.title ORDER BY m.title SEPARATOR ', ') AS matched_items
        FROM restaurant_menu_items m
        JOIN restaurants r ON r.id = m.restaurant_id
        WHERE m.is_active = 1
          AND r.status = 'active'
          AND (m.title LIKE ? OR m.description LIKE ?)
        GROUP BY r.id
        ORDER BY r.name ASC
        LIMIT 60
      ", "ss", [$like, $like]);
    }

    if (!empty($menuRows)) {
      // Deduplicate by restaurant id
      $seen = [];
      foreach ($groups['restaurants'] as $x) $seen[(int)$x['id']] = true;

      foreach ($menuRows as $mr) {
        $rid = (int)$mr['id'];

        if (!isset($seen[$rid])) {
          $mr['menu_match'] = $mr['matched_items'] ?? '';
          $groups['restaurants'][] = $mr;
          $seen[$rid] = true;
        } else {
          for ($i = 0; $i < count($groups['restaurants']); $i++) {
            if ((int)$groups['restaurants'][$i]['id'] === $rid) {
              $groups['restaurants'][$i]['menu_match'] = $mr['matched_items'] ?? '';
              break;
            }
          }
        }
      }
    }
    // --- Also search MENU SECTIONS and merge into restaurants results ---
$secRows = runQuery($conn, "
  SELECT 
    r.id, r.name, r.slug,
    GROUP_CONCAT(DISTINCT s.title ORDER BY s.title SEPARATOR ', ') AS matched_sections,
    MAX(MATCH(s.title, s.description) AGAINST (? IN NATURAL LANGUAGE MODE)) AS score
  FROM restaurant_menu_sections s
  JOIN restaurants r ON r.id = s.restaurant_id
  WHERE s.is_active = 1
    AND r.status = 'active'
    AND MATCH(s.title, s.description) AGAINST (? IN NATURAL LANGUAGE MODE)
  GROUP BY r.id
  ORDER BY score DESC
  LIMIT 60
", "ss", [$q, $q]);

if (empty($secRows)) {
  $secRows = runQuery($conn, "
    SELECT 
      r.id, r.name, r.slug,
      GROUP_CONCAT(DISTINCT s.title ORDER BY s.title SEPARATOR ', ') AS matched_sections
    FROM restaurant_menu_sections s
    JOIN restaurants r ON r.id = s.restaurant_id
    WHERE s.is_active = 1
      AND r.status = 'active'
      AND (s.title LIKE ? OR s.description LIKE ?)
    GROUP BY r.id
    ORDER BY r.name ASC
    LIMIT 60
  ", "ss", [$like, $like]);
}

if (!empty($secRows)) {
    $seenSections = [];
  foreach ($groups['restaurants'] as $x) $seenSections[(int)$x['id']] = true;

  foreach ($secRows as $sr) {
    $rid = (int)$sr['id'];

    if (!isset($seenSections[$rid])) {
      $sr['section_match'] = $sr['matched_sections'] ?? '';
      $groups['restaurants'][] = $sr;
      $seenSections[$rid] = true;
    } else {
      for ($i = 0; $i < count($groups['restaurants']); $i++) {
        if ((int)$groups['restaurants'][$i]['id'] === $rid) {
          $groups['restaurants'][$i]['section_match'] = $sr['matched_sections'] ?? '';
          break;
        }
      }
    }
  }
}

  }

  // Services
  if ($type === 'all' || $type === 'services') {

    $groups['services'] = runQuery($conn, "
      SELECT s.id, s.name, s.slug,
             GROUP_CONCAT(DISTINCT b.name ORDER BY b.name SEPARATOR ', ') AS beaches
      FROM local_services s
      LEFT JOIN service_beach_links sbl ON sbl.service_id = s.id
      LEFT JOIN beaches b ON b.id = sbl.beach_id
      WHERE MATCH(s.name, s.description, s.keywords) AGAINST (? IN NATURAL LANGUAGE MODE)
      GROUP BY s.id
      ORDER BY MATCH(s.name, s.description, s.keywords) AGAINST (? IN NATURAL LANGUAGE MODE) DESC
      LIMIT 60
    ", "ss", [$q, $q]);

    if (empty($groups['services'])) {
      $groups['services'] = runQuery($conn, "
        SELECT s.id, s.name, s.slug,
               GROUP_CONCAT(DISTINCT b.name ORDER BY b.name SEPARATOR ', ') AS beaches
        FROM local_services s
        LEFT JOIN service_beach_links sbl ON sbl.service_id = s.id
        LEFT JOIN beaches b ON b.id = sbl.beach_id
        WHERE s.name LIKE ?
           OR s.description LIKE ?
           OR s.address LIKE ?
           OR s.keywords LIKE ?
        GROUP BY s.id
        ORDER BY s.name ASC
        LIMIT 60
      ", "ssss", [$like, $like, $like, $like]);
    }
  }

  // Essentials subset (by category tree)
  if ($essId && ($type === 'all' || $type === 'essentials')) {

    $groups['essentials'] = runQuery($conn, "
      SELECT s.id, s.name, s.slug,
             GROUP_CONCAT(DISTINCT b.name ORDER BY b.name SEPARATOR ', ') AS beaches
      FROM local_services s
      INNER JOIN service_category_links scl ON scl.service_id = s.id
      INNER JOIN service_categories sc ON sc.id = scl.category_id
      LEFT JOIN service_beach_links sbl ON sbl.service_id = s.id
      LEFT JOIN beaches b ON b.id = sbl.beach_id
      WHERE MATCH(s.name, s.description, s.keywords) AGAINST (? IN NATURAL LANGUAGE MODE)
        AND (sc.id = ? OR sc.parent_id = ?)
      GROUP BY s.id
      ORDER BY MATCH(s.name, s.description, s.keywords) AGAINST (? IN NATURAL LANGUAGE MODE) DESC
      LIMIT 60
    ", "siis", [$q, $essId, $essId, $q]);
  }
}

$labels = [
  'essentials'  => ['🧭', 'Essentials & Infrastructure'],
  'services'    => ['🛠️', 'Services'],
  'restaurants' => ['🍽️', 'Restaurants'],
  'activities'  => ['🧗', 'Activities'],
  'beaches'     => ['🏖️', 'Beaches'],
];

// Count total
$total = 0;
foreach ($groups as $arr) $total += count($arr);
$ip = $_SERVER['REMOTE_ADDR'] ?? null;
$ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
$ua_lc = mb_strtolower($ua);

// Basic bot / crawler detection for analytics filtering
$isLikelyBot = false;

$botSignals = [
  'bot',
  'crawler',
  'spider',
  'slurp',
  'mediapartners-google',
  'adsbot',
  'google',
  'bingpreview',
  'preview',
  'headless',
  'lighthouse'
];

foreach ($botSignals as $signal) {
  if (strpos($ua_lc, $signal) !== false) {
    $isLikelyBot = true;
    break;
  }
}

if ($isBlockedQuery) {
  $isLikelyBot = true;
}

$resultsByGroup = [];
foreach ($groups as $k => $arr) {
  $resultsByGroup[$k] = count($arr);
}

$resultsJson = json_encode($resultsByGroup, JSON_UNESCAPED_UNICODE);

$stmt = $conn->prepare("
  INSERT INTO search_logs
    (query_raw, query_norm, type, total_results, results_json, ip, user_agent)
  VALUES (?, ?, ?, ?, ?, ?, ?)
");

if ($stmt) {
  $query_raw = trim($_GET['q'] ?? '');
  $stmt->bind_param(
    "sssisss",
    $query_raw,
    $q,
    $type,
    $total,
    $resultsJson,
    $ip,
    $ua
  );
  $stmt->execute();
  $stmt->close();
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex,follow">
  <title>Search<?= $q ? ' - ' . htmlspecialchars($q) : '' ?></title>
  <link rel="stylesheet" href="<?= htmlspecialchars($BASE_URL) ?>/css/bootstrap.min.css">
  <link rel="stylesheet" href="styleblog.css">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <link rel="stylesheet" href="css/plugins.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/orange.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="css/newcss.css" rel="stylesheet" type="text/css"/>
 
  <style>
        .whatsapp-float{
  position: fixed;
  width: 60px;
  height: 60px;
  bottom: 40px;
  right: 40px;
  background: #25d366;
  color: #fff;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 2px 2px 3px #999;
  z-index: 9999;
}

.whatsapp-float i{
  font-size: 30px;
  line-height: 1;
}

       /* footer CSS */
            /* ===== DARK FOOTER STYLE ===== */
            .footer {
                background: #000; /* deep black */
                border-top: 3px solid #00d68f; /* tropical green accent */
                padding: 50px 20px 25px;
                text-align: center;
                color: #f5f5f5;
                font-family: 'Poppins', sans-serif;
            }

            .footer-content {
                max-width: 1100px;
                margin: 0 auto;
                display: flex;
                flex-direction: column;
                gap: 28px;
                align-items: center;
            }

            /* Text section */
            .footer-section h4 {
                font-size: 1.5rem;
                margin-bottom: 10px;
                color: #00ffb3; /* neon greenish tone */
                letter-spacing: 1px;
            }

            .footer-section p,
            .footer-section a {
                color: #ddd;
                text-decoration: none;
                font-size: 0.95rem;
            }

            .footer-section a:hover {
                color: #00d68f;
            }
    .result-card{border:1px solid rgba(0,0,0,.08); border-radius:14px; padding:14px; margin-bottom:10px;}
    .result-sub{opacity:.75; font-size:.92rem;}
    .group-title{font-size:1.15rem; font-weight:800; margin:22px 0 10px;}
    /* Bigger search bar on mobile (search.php) */
@media (max-width: 768px){
  /* Make the input feel like a primary action */
  .search-form .form-control[type="search"]{
    font-size: 18px;
    padding: 14px 16px;
    border-radius: 14px;
  }

  .search-form .form-select{
    font-size: 16px;
    padding: 12px 14px;
    border-radius: 14px;
  }

  .search-form .btn{
    padding: 12px 14px;
    font-size: 16px;
    border-radius: 14px;
  }
}

  </style>
</head>
<body>
<?php

include 'includes/gttranslator.php';
?>
<!-- HEADER -->
<header class="site-header">
   <nav class="navbar navbar-expand-lg bg-white static-nav transparent-sidemenu">
      <div class="container">
         <a class="navbar-brand" href="index.php">
           <img src="images/Costa Ricacaribbean logo.png" alt="logo">
         </a>
         <button class="navbar-toggler navbar-toggler-right collapsed" type="button" data-toggle="collapse" data-target="#xenav">
            <span></span><span></span><span></span>
         </button>
         <div class="collapse navbar-collapse" id="xenav">
            <ul class="navbar-nav ml-auto">
               <li class="nav-item active"><a class="nav-link" href="index.php">Home</a></li>
               <li class="nav-item"><a class="nav-link" href="index.php#our-beaches">Our Beaches</a></li>
               <li class="nav-item"><a class="nav-link" href="activities.php">Things to Do</a></li>
               <li class="nav-item"><a class="nav-link" href="restaurants.php">Restaurants</a></li>
               <li class="nav-item active"><a class="nav-link" href="services.php">Services</a></li>
               <li class="nav-item"><a class="nav-link" href="https://costaricacaribbean.com/services.php?main_category_id=81">Hotels</a></li>
               <li class="nav-item"><a class="nav-link" href="index.php#our-pricings">Fun Rentals</a></li>
               <li class="nav-item"><a class="nav-link" href="index.php#contactus">Contact Us</a></li>
           </ul>
         </div>
      </div>
      <a href="javascript:void(0)" class="d-none d-lg-inline-block sidemenu_btn" id="sidemenu_toggle">
          <span></span><span></span><span></span>
       </a>
   </nav>
</header>
<a href="https://api.whatsapp.com/send?phone=50688902444"
   class="whatsapp-float"
   target="_blank" rel="noopener"
   aria-label="Chat on WhatsApp">
  <i class="fa-brands fa-whatsapp"></i>
</a>
<div class="container py-4">
  <h1 class="mb-3">Search</h1>

<form action="<?= htmlspecialchars($BASE_URL) ?>/search" method="GET" class="mb-3 search-form">
  <div class="row g-2">
    <div class="col-12">
      <input class="form-control" type="search" name="q"
        value="<?= htmlspecialchars($q_raw) ?>"
             placeholder="Search beaches, activities, restaurants, services..."
             minlength="2" required>
    </div>

    <div class="col-7">
      <select class="form-select" name="type">
        <option value="all"        <?= $type==='all'?'selected':'' ?>>All</option>
        <option value="beaches"    <?= $type==='beaches'?'selected':'' ?>>Beaches</option>
        <option value="activities" <?= $type==='activities'?'selected':'' ?>>Activities</option>
        <option value="restaurants"<?= $type==='restaurants'?'selected':'' ?>>Restaurants</option>
        <option value="services"   <?= $type==='services'?'selected':'' ?>>Services</option>
        <option value="essentials" <?= $type==='essentials'?'selected':'' ?>>Essentials</option>
      </select>
    </div>

    <div class="col-5 d-grid">
      <button class="btn btn-primary" type="submit">Search</button>
    </div>
  </div>
</form>


  <?php if (mb_strlen($q) < 2): ?>
    <p class="text-muted">Type at least 2 characters to search.</p>
  <?php else: ?>
    <p class="text-muted">
      Results for <strong><?= htmlspecialchars($q) ?></strong>
      (<?= (int)$total ?>)
    </p>


    <?php  
    $tokens = tokensFromQuery($q);
    foreach (['essentials','services','restaurants','activities','beaches'] as $key): ?>
      <?php if (empty($groups[$key])) continue; ?>
      <div class="group-title"><?= $labels[$key][0] ?> <?= htmlspecialchars($labels[$key][1]) ?></div>

      <?php foreach ($groups[$key] as $r): ?>
        <?php
          if ($key === 'beaches') {
            $title = $r['name'] ?? '';
            $sub   = 'Beach';
            $url   = urlBeach($r, $BASE_URL);
          } elseif ($key === 'activities') {
            $title = $r['title'] ?? '';
            $sub   = !empty($r['beach_name']) ? ('Beach: ' . $r['beach_name']) : '';
            $url   = urlActivity($r, $BASE_URL);
    } elseif ($key === 'restaurants') {
  $title = $r['name'] ?? '';

  $subParts = [];
  if (!empty($r['beaches'])) $subParts[] = 'Beaches: ' . $r['beaches'];
  if (!empty($r['menu_match'])) $subParts[] = 'Menu: ' . $r['menu_match'];
  if (!empty($r['section_match'])) $subParts[] = 'Section: ' . $r['section_match'];
  $sub = implode(' • ', $subParts);

  $reasons = [];
  if (!empty($r['menu_match'])) $reasons[] = 'Matched menu item';
  if (!empty($r['section_match'])) $reasons[] = 'Matched menu section';
  if (empty($reasons)) $reasons[] = 'Matched restaurant profile';
  $why = implode(' • ', $reasons);

  $url = urlRestaurant($r, $BASE_URL);
}
 else {
            $title = $r['name'] ?? '';
            $sub   = !empty($r['beaches']) ? ('Beaches: ' . $r['beaches']) : '';
            $url   = urlService($r, $BASE_URL);
          }
        ?>
        <div class="result-card">
          <a href="<?= htmlspecialchars($url) ?>" class="fw-bold text-decoration-none">
         <?= highlightText($title, $tokens) ?>
          </a>
<?php if ($sub): ?>
  <div class="result-sub"><?= highlightText($sub, $tokens) ?></div>
<?php endif; ?>

<?php if ($key === 'restaurants'): ?>
  <div class="result-sub" style="opacity:.65">
    Why: <?= htmlspecialchars($why ?? '') ?>
  </div>
<?php endif; ?>

        </div>
      <?php endforeach; ?>
    <?php endforeach; ?>

    <?php if ($total === 0): ?>
      <p class="text-muted">No results found.</p>
    <?php endif; ?>

  <?php endif; ?>
</div>
    
          <!-- FOOTER -->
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>

</body>
</html>
    
    
</body>
</html>
