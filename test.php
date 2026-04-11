<?php
// /search.php
require_once __DIR__ . '/connect.php';
require_once __DIR__ . '/config/base.php';

$q = trim($_GET['q'] ?? '');
if (mb_strlen($q) < 2) $q = '';

$like = '%' . $q . '%';

function runQuery($conn, $sql, $types, $params) {
  $stmt = $conn->prepare($sql);
  if (!$stmt) return [];
  $stmt->bind_param($types, ...$params);
  $stmt->execute();
  $res = $stmt->get_result();
  $out = [];
  while ($row = $res->fetch_assoc()) $out[] = $row;
  $stmt->close();
  return $out;
}

function activityUrl($row, $BASE_URL){
  if (!empty($row['slug'])) return $BASE_URL . '/activities/' . rawurlencode($row['slug']);
  return $BASE_URL . '/activity_detail.php?id=' . (int)$row['id'];
}

function restaurantUrl($row, $BASE_URL){
  if (!empty($row['slug'])) return $BASE_URL . '/restaurants/' . rawurlencode($row['slug']);
  return $BASE_URL . '/restaurant_detail.php?id=' . (int)$row['id'];
}

function serviceUrl($row, $BASE_URL){
  if (!empty($row['slug'])) return $BASE_URL . '/services/' . rawurlencode($row['slug']);
  return $BASE_URL . '/service_detail.php?id=' . (int)$row['id'];
}


$groups = [
  'beaches' => [],
  'activities' => [],
  'restaurants' => [],
  'services' => [],
  'essentials' => [],
];

$essId = null;
$ess = runQuery($conn, "SELECT id FROM service_categories WHERE name = ? LIMIT 1", "s", ["Essentials & Infrastructure"]);
if ($ess) $essId = (int)$ess[0]['id'];

if ($q !== '') {
  // Beaches
  $groups['beaches'] = runQuery($conn, "
    SELECT id, name, slug
    FROM beaches
    WHERE name LIKE ? OR slug LIKE ?
    ORDER BY name ASC
  ", "ss", [$like, $like]);

  // Activities
  $groups['activities'] = runQuery($conn, "
    SELECT a.id, a.title, a.slug, bch.name AS beach_name
    FROM activities a
    LEFT JOIN businesses biz ON biz.id = a.business_id
    LEFT JOIN beaches bch ON bch.id = biz.beach_id
    WHERE a.title LIKE ? OR a.short_description LIKE ? OR a.description LIKE ?
    ORDER BY a.title ASC
  ", "sss", [$like, $like, $like]);

  // Restaurants
  $groups['restaurants'] = runQuery($conn, "
    SELECT r.id, r.name, r.slug,
           GROUP_CONCAT(DISTINCT b.name ORDER BY b.name SEPARATOR ', ') AS beaches
    FROM restaurants r
    LEFT JOIN restaurant_beach_links rbl ON rbl.restaurant_id = r.id
    LEFT JOIN beaches b ON b.id = rbl.beach_id
    WHERE r.name LIKE ? OR r.description LIKE ?
    GROUP BY r.id
    ORDER BY r.name ASC
  ", "ss", [$like, $like]);

  // Services (all)
  $groups['services'] = runQuery($conn, "
    SELECT s.id, s.name, s.slug,
           GROUP_CONCAT(DISTINCT b.name ORDER BY b.name SEPARATOR ', ') AS beaches
    FROM local_services s
    LEFT JOIN service_beach_links sbl ON sbl.service_id = s.id
    LEFT JOIN beaches b ON b.id = sbl.beach_id
    WHERE s.name LIKE ? OR s.description LIKE ? OR s.address LIKE ?
    GROUP BY s.id
    ORDER BY s.name ASC
  ", "sss", [$like, $like, $like]);

  // Essentials (subset)
  if ($essId) {
    $groups['essentials'] = runQuery($conn, "
      SELECT s.id, s.name, s.slug,
             GROUP_CONCAT(DISTINCT b.name ORDER BY b.name SEPARATOR ', ') AS beaches
      FROM local_services s
      INNER JOIN service_category_links scl ON scl.service_id = s.id
      INNER JOIN service_categories sc ON sc.id = scl.category_id
      LEFT JOIN service_beach_links sbl ON sbl.service_id = s.id
      LEFT JOIN beaches b ON b.id = sbl.beach_id
      WHERE (s.name LIKE ? OR s.description LIKE ? OR s.address LIKE ?)
        AND (sc.id = ? OR sc.parent_id = ?)
      GROUP BY s.id
      ORDER BY s.name ASC
    ", "sssii", [$like, $like, $like, $essId, $essId]);
  }
}

$labels = [
  'essentials' => ['🧭', 'Essentials & Infrastructure'],
  'services' => ['🛠️', 'Local Services'],
  'restaurants' => ['🍽️', 'Restaurants'],
  'activities' => ['🧗', 'Activities'],
  'beaches' => ['🏖️', 'Beaches'],
];

$order = ['essentials','services','restaurants','activities','beaches'];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Search<?php echo $q ? ' - ' . htmlspecialchars($q) : ''; ?></title>
  <link rel="stylesheet" href="css/bootstrap.min.css"><!-- adjust -->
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
  </style>
</head>

<body>
    <div class="gtranslate_wrapper"></div>
<script>window.gtranslateSettings = {"default_language":"en","languages":["en","fr","it","de","es"],"wrapper_selector":".gtranslate_wrapper","switcher_horizontal_position":"right","switcher_vertical_position":"top","alt_flags":{"en":"usa","es":"colombia"}}</script>
<script src="https://cdn.gtranslate.net/widgets/latest/float.js" defer></script>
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

<form action="<?php echo htmlspecialchars($BASE_URL); ?>/search" method="GET" class="mb-4">

    <div class="input-group">
      <input class="form-control" type="search" name="q" value="<?php echo htmlspecialchars($q); ?>" placeholder="Search beaches, activities, restaurants, services..." minlength="2">
      <button class="btn btn-primary" type="submit">Search</button>
    </div>
  </form>

  <?php if ($q === ''): ?>
    <p class="text-muted">Type at least 2 characters to search.</p>
  <?php else: ?>

    <?php
      $total = 0;
      foreach ($groups as $k => $arr) $total += count($arr);
    ?>
    <p class="text-muted">Results for <strong><?php echo htmlspecialchars($q); ?></strong> (<?php echo (int)$total; ?>)</p>

    <?php foreach ($order as $key): ?>
      <?php $items = $groups[$key] ?? []; if (!$items) continue; ?>
      <div class="group-title"><?php echo $labels[$key][0] . ' ' . $labels[$key][1]; ?> (<?php echo count($items); ?>)</div>

      <?php foreach ($items as $r): ?>
        <?php
          $title = $r['title'] ?? $r['name'] ?? '';
          $sub   = $r['beach_name'] ?? ($r['beaches'] ?? '');
          $url   = '#';

     if ($key === 'activities')   $url = activityUrl($r, $BASE_URL);
if ($key === 'restaurants')  $url = restaurantUrl($r, $BASE_URL);
if ($key === 'services' || $key === 'essentials') $url = serviceUrl($r, $BASE_URL);

    if ($key === 'beaches') {
  $url = $BASE_URL . '/beach/beach.php?slug=' . urlencode($r['slug'] ?: $r['id']);
}


        ?>

        <a class="text-decoration-none text-dark" href="<?php echo htmlspecialchars($url); ?>">
          <div class="result-card">
            <div class="fw-semibold"><?php echo htmlspecialchars($title); ?></div>
            <?php if (!empty($sub)): ?>
              <div class="result-sub">
                <?php
                  // normalize sub text depending on group
                  if ($key === 'activities') echo 'Beach: ' . htmlspecialchars($sub);
                  else if ($key === 'beaches') echo 'Beach';
                  else echo 'Beaches: ' . htmlspecialchars($sub);
                ?>
              </div>
            <?php endif; ?>
          </div>
        </a>
      <?php endforeach; ?>
    <?php endforeach; ?>

    <?php if ($total === 0): ?>
      <div class="alert alert-light border">No results found.</div>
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