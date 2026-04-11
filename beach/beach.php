
<?php

include __DIR__ . '/../connect.php';

$slug = $_GET['slug'] ?? '';
if ($slug === '' && isset($_SERVER['REQUEST_URI'])) {
  // allow /beaches/{slug} style if rewrite is already in place
  if (preg_match('~^/beaches/([a-z0-9\-]+)/?$~i', $_SERVER['REQUEST_URI'], $m)) {
    $slug = $m[1];
  }
}
$stmt = $conn->prepare("SELECT * FROM beaches WHERE slug = ?");
$stmt->bind_param("s", $slug);
$stmt->execute();
$result = $stmt->get_result();
$beach = $result->fetch_assoc();

if (!$beach) {
  echo "<p>Beach not found.</p>";
  include __DIR__ . '/../footer.php';
  exit;
} 

function render_beach_paragraph($html) {
  $html = (string)($html ?? '');

  // Allow only a few safe tags
  $html = strip_tags($html, '<a><br><strong><em><b><i>');

  // Sanitize <a href="">
  $html = preg_replace_callback(
    '~<a\s+[^>]*href\s*=\s*([\'"])(.*?)\1[^>]*>~i',
    function ($m) {
      $href = trim(html_entity_decode($m[2], ENT_QUOTES, 'UTF-8'));

      // allow:
      // 1) internal absolute paths: /something
      // 2) anchors: #something
      // 3) your domain https://costaricacaribbean.com/...
      $isInternal = (strpos($href, '/') === 0);
      $isAnchor   = (strpos($href, '#') === 0);
      $isOwnDomain = preg_match('~^https://(www\.)?costaricacaribbean\.com(/|$)~i', $href);

      // block dangerous schemes (javascript:, data:, vbscript:, etc.)
      $hasScheme = preg_match('~^[a-z][a-z0-9+\-.]*:~i', $href);
      if ($hasScheme && !$isOwnDomain) {
        // if it has a scheme and it's not your domain, reject
        $href = '/';
      } elseif (!$isInternal && !$isAnchor && !$isOwnDomain) {
        // reject anything else
        $href = '/';
      }

      $safeHref = htmlspecialchars($href, ENT_QUOTES, 'UTF-8');

      return '<a href="' . $safeHref . '" rel="noopener">';
    },
    $html
  );

  // Convert new lines to <br>
  return nl2br($html);
}
function restaurant_img_url(string $imagePath = ''): string {
  $imagePath = trim($imagePath);
  if ($imagePath === '') return '/images/placeholder-food.jpg';

  // already a URL or absolute path
  if (preg_match('~^https?://~i', $imagePath)) return $imagePath;
  if ($imagePath[0] === '/') return $imagePath;

  // DB stores just filename -> prepend your real folder
  return '/uploads/restaurants/' . $imagePath; // <-- CHANGE THIS FOLDER IF NEEDED
}

function activity_img_url(string $p = ''): string {
  $p = trim($p);
  if ($p === '') return '/images/placeholder-activity.jpg';
  if (preg_match('~^https?://~i', $p)) return $p;
  if ($p[0] === '/') return $p;
  return '/uploads/activities/' . $p; // change if your folder differs
}

function service_img_url(string $p = ''): string {
  $p = trim($p);
  if ($p === '') return '/images/service.png';
  if (preg_match('~^https?://~i', $p)) return $p;
  if ($p[0] === '/') return $p;
  return '/uploads/services/' . $p;
}


$beach_id = $beach['id'];
// ----------------------
// RIGHT COLUMN DATA
// ----------------------

// TOP RESTAURANTS (via businesses.beach_id)
$restQ = $conn->prepare("
  SELECT 
    r.id,
    r.name,
    r.slug,
    r.price_level,
    COALESCE(NULLIF(r.whatsapp,''), NULLIF(b.whatsapp,'')) AS wa,
    COALESCE(NULLIF(r.phone,''), NULLIF(b.phone,''))       AS phone,
    MIN(ri.image_path) AS image_path
  FROM restaurants r
  JOIN businesses b ON b.id = r.business_id

  LEFT JOIN restaurant_images ri
    ON ri.restaurant_id = r.id
   AND ri.image_type = 'hero'

  WHERE b.status = 'active'
    AND b.type IN ('restaurant','mixed')
    AND r.status = 'active'
    AND b.beach_id = ?

  GROUP BY r.id
  ORDER BY r.price_level IS NULL, r.price_level ASC, r.created_at DESC
  LIMIT 5
");
$restQ->bind_param("i", $beach_id);
$restQ->execute();
$restaurants = $restQ->get_result();


// TOP ACTIVITIES (via businesses.beach_id)
$actQ = $conn->prepare("
  SELECT 
    a.id,
    a.title,
    a.slug,
    a.price,
    a.currency,
    a.duration_label,
    COALESCE(NULLIF(b.whatsapp,''),'') AS wa,
    COALESCE(aih.image_url, aig.image_url) AS image_url
  FROM activities a
  JOIN businesses b ON b.id = a.business_id

  LEFT JOIN (
    SELECT x.activity_id, x.image_url
    FROM activity_images x
    JOIN (
      SELECT activity_id,
             MIN(CONCAT(LPAD(sort_order,10,'0'), '-', LPAD(id,10,'0'))) AS k
      FROM activity_images
      WHERE image_role='hero'
      GROUP BY activity_id
    ) m
      ON m.activity_id = x.activity_id
     AND m.k = CONCAT(LPAD(x.sort_order,10,'0'), '-', LPAD(x.id,10,'0'))
    WHERE x.image_role='hero'
  ) aih ON aih.activity_id = a.id

  LEFT JOIN (
    SELECT x.activity_id, x.image_url
    FROM activity_images x
    JOIN (
      SELECT activity_id,
             MIN(CONCAT(LPAD(sort_order,10,'0'), '-', LPAD(id,10,'0'))) AS k
      FROM activity_images
      WHERE image_role='gallery'
      GROUP BY activity_id
    ) m
      ON m.activity_id = x.activity_id
     AND m.k = CONCAT(LPAD(x.sort_order,10,'0'), '-', LPAD(x.id,10,'0'))
    WHERE x.image_role='gallery'
  ) aig ON aig.activity_id = a.id

  WHERE b.status='active'
    AND b.type IN ('activity','mixed')
    AND a.is_active=1
    AND b.beach_id = ?
  ORDER BY a.display_order ASC, a.created_at DESC
  LIMIT 5
");
$actQ->bind_param("i", $beach_id);
$actQ->execute();
$activities = $actQ->get_result();




// TOP SERVICES (you already have local_services.beach_id)
$svcEssQ = $conn->prepare("
  SELECT 
    s.id,
    s.name,
    s.slug,
    COALESCE(NULLIF(s.whatsapp,''), NULLIF(b.whatsapp,'')) AS wa,
    (
      SELECT lsi.image_url
      FROM local_service_images lsi
      WHERE lsi.service_id = s.id
      ORDER BY (lsi.image_role='hero') DESC, lsi.sort_order ASC, lsi.id ASC
      LIMIT 1
    ) AS image_url
  FROM local_services s
  LEFT JOIN businesses b ON b.id = s.business_id
  JOIN service_beach_links sbl ON sbl.service_id = s.id
  WHERE sbl.beach_id = ?
    AND (b.id IS NULL OR b.status='active')
    AND NOT EXISTS (
      SELECT 1
      FROM service_category_links scl
      WHERE scl.service_id = s.id
        AND scl.category_id IN (82,83,84)
    )
  ORDER BY s.created_at DESC
  LIMIT 5
");
$svcEssQ->bind_param("i", $beach_id);
$svcEssQ->execute();
$servicesEss = $svcEssQ->get_result();




//Top Lodging
$svcLodQ = $conn->prepare("
  SELECT 
    s.id,
    s.name,
    s.slug,
    COALESCE(NULLIF(s.whatsapp,''), NULLIF(b.whatsapp,'')) AS wa,
    (
      SELECT lsi.image_url
      FROM local_service_images lsi
      WHERE lsi.service_id = s.id
      ORDER BY (lsi.image_role='hero') DESC, lsi.sort_order ASC, lsi.id ASC
      LIMIT 1
    ) AS image_url
  FROM local_services s
  LEFT JOIN businesses b ON b.id = s.business_id
  JOIN service_beach_links sbl ON sbl.service_id = s.id
  WHERE sbl.beach_id = ?
    AND (b.id IS NULL OR b.status='active')
    AND EXISTS (
      SELECT 1
      FROM service_category_links scl
      WHERE scl.service_id = s.id
        AND scl.category_id IN (82,83,84)
    )
  ORDER BY s.created_at DESC
  LIMIT 5
");
$svcLodQ->bind_param("i", $beach_id);
$svcLodQ->execute();
$lodging = $svcLodQ->get_result();


?>
<?php
require_once __DIR__ . '/../includes/seo_helpers.php';

/* ---------- OG IMAGE (hero) ---------- */
$ogImage = cv_absolute('/images/og-default-beach.jpg');

$ogImgQ = $conn->prepare("
  SELECT filename
  FROM beach_images
  WHERE beach_id = ?
  ORDER BY modal_order ASC, id ASC
  LIMIT 1
");
$ogImgQ->bind_param("i", $beach_id);
$ogImgQ->execute();
if ($row = $ogImgQ->get_result()->fetch_assoc()) {
  if (!empty($row['filename'])) {
    $ogImage = cv_absolute('/beach/images/' . $row['filename']);
  }
}

/* ---------- SEO VARIABLES ---------- */
$beachName = trim($beach['name'] ?? 'Costa Rica Caribbean');
$beachSlug = trim($beach['slug'] ?? '');
$desc1     = trim($beach['description1'] ?? '');
$desc2     = trim($beach['description2'] ?? '');
$keywords  = trim($beach['keywords'] ?? '');

$seoTitle = "{$beachName} | Things to Do, Beaches, Tours & Services | Costa Rica Caribbean";

$seoDesc = $desc1 ?: $desc2
  ?: "{$beachName}: discover the best things to do, beaches, tours, restaurants, and local services in the South Caribbean of Costa Rica.";

$canonical = cv_canonical('beaches/' . $beachSlug);
$ogType = 'website';
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-5WJG29X8');</script>
<!-- End Google Tag Manager -->
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-17842239931"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'AW-17842239931');
</script>


<?php require_once __DIR__ . '/../includes/seo.php'; ?>
<script type="application/ld+json">
<?php
echo json_encode([
  "@context" => "https://schema.org",
  "@type" => "TouristDestination",
  "name" => $beachName,
  "url" => $canonical,
  "description" => $seoDesc,
  "image" => [$ogImage],
  "address" => [
    "@type" => "PostalAddress",
    "addressRegion" => "Limón",
    "addressCountry" => "CR"
  ]
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
?>
</script>


<?php if (!empty($keywords)): ?>
<meta name="keywords" content="<?php echo htmlspecialchars($keywords); ?>">
<?php endif; ?>

<meta name="robots" content="index,follow">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
 <link rel="apple-touch-icon" sizes="180x180" href="../apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="../favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="../favicon-16x16.png">
<link rel="manifest" href="../site.webmanifest">
<link rel="stylesheet" href="../css/bootstrap.min.css">
<link rel="stylesheet" href="../css/style.css">
<link href="../css/navbar_search.css" rel="stylesheet" type="text/css"/>


 <link rel="stylesheet" href="admin.css" />
 <link rel="stylesheet" href="beach_style.css" />
 <link href="../css/search.css" rel="stylesheet" type="text/css"/>

<style>


/* new from blogcss rest*/


/* Base */




/* Layout */
.container {
  display: flex;
  flex-wrap: wrap;
  max-width: 1200px;
  margin: auto;
  padding: 20px;
  gap: 20px;
}

p{
font-family: 'Open Sans', 'sans-serif';
font-size: 18px; 
color: #333333;
line-height: 1.6;
    
    
}
.hero-cahuita {
   background: url('../images/beaches/cahuita_hero.jpg') center/cover no-repeat;
   height: 300px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  text-shadow: 1px 1px 4px black;
}
.hero-puerto-viejo {
  background: url('../images/beaches/puerto_viejo_hero.jpg') center/cover no-repeat;;  
     height: 300px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  text-shadow: 1px 1px 4px black;
}
.hero-cocles {
  background: url('../images/beaches/hero_68746d1a31cb1_cocles_hero.jpg') center/cover no-repeat;;
     height: 300px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  text-shadow: 1px 1px 4px black;
}
.hero-manzanillo {
  background: url('../images/beaches/manza.jpg') center/cover no-repeat;;
  height: 300px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  text-shadow: 1px 1px 4px black;
}
.hero-punta-uva{
  background: url('../images/beaches/punta_uva.jpg') center/cover no-repeat;;
  height: 300px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  text-shadow: 1px 1px 4px black;
}
.hero-playa-chiquita {
  background: url('../images/beaches/playa_chiquita.jpg') center/cover no-repeat;;
  height: 300px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  text-shadow: 1px 1px 4px black;
}
.hero.bribri{
background: url('../beach/images/hero_6882c7816027b_hero_bribri.jpg') center/cover no-repeat;;
  height: 300px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  text-shadow: 1px 1px 4px black; 
}


/* Footer */
footer {
  background: #222;
  color: white;
  text-align: center;
  padding: 20px 10px;
  margin-top: 50px;
}
footer .social-icons i {
  margin: 0 10px;
  color: white;
}

/* Lightbox */
.image-gallery {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  margin-top: 20px;
}
.image-gallery a {
  width: calc(50% - 10px);
}
.image-gallery img {
  width: 100%;
  border-radius: 8px;
  cursor: pointer;
}

.lightbox {
  display: none;
  position: fixed;
  z-index: 10000;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.9);
  justify-content: center;
  align-items: center;
}
.lightbox img {
  max-width: 90%;
  max-height: 80vh;
  border-radius: 10px;
}
.lightbox:target {
  display: flex;
}
.lightbox-close {
  position: absolute;
  top: 30px;
  right: 40px;
  color: white;
  font-size: 40px;
  text-decoration: none;
  font-weight: bold;
}
.lightbox-nav {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  font-size: 40px;
  color: white;
  padding: 0 20px;
  text-decoration: none;
}
.lightbox-prev {
  left: 10px;
}
.lightbox-next {
  right: 10px;
}
.image-gallery {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  margin-top: 20px;
  justify-content: space-between;
}

.image-gallery figure {
  flex: 1 1 calc(25% - 10px);
  max-width: calc(25% - 10px);
  box-sizing: border-box;
  margin: 0;
  text-align: center;
}

.image-gallery img {
  width: 100%;
  height: 180px;
  object-fit: cover;
  border-radius: 8px;
  cursor: pointer;
}

.image-gallery figcaption {
  font-size: 14px;
  color: #555;
  margin-top: 5px;
}

@media (max-width: 768px) {
  .image-gallery figure {
    flex: 1 1 calc(50% - 10px);
    max-width: calc(50% - 10px);
  }
}
.lightbox-content {
  text-align: center;
  color: white;
}
.lightbox-caption {
  margin-top: 10px;
  font-size: 16px;
  color: #ddd;
}

.accordion {
  border: 1px solid #ccc;
  border-radius: 8px;
  overflow: hidden;
  margin-top: 20px;
}
.accordion-item {
  border-top: 1px solid #ddd;
}
.accordion-toggle {
  background: #f1f1f1;
  display: flex;
  justify-content: space-between;
  align-items: center;
  width: 100%;
  text-align: left;
  padding: 14px;

  font-weight: bold;
  border: none;
  cursor: pointer;
}
.accordion-toggle:hover {
  background: #e8e8e8;
}
.accordion-icon {
  margin-left: 10px;
}

.accordion-content,
.service-details {
  max-height: 0;
  opacity: 0;
  overflow: hidden;
  transition: max-height 0.4s ease, opacity 0.3s ease;
}

.accordion-content.open,
.service-details.open {
  max-height: 1000px;
  opacity: 1;
}

.show-more {
  color: #007bff;
  cursor: pointer;
  font-weight: 500;
  display: inline-block;
  margin-top: 5px;
}


/* Highlight internal links inside beach descriptions and blog entries */
.beach-main p a,
.blog-entry p a {
  color: #ef6c00;          /* your brand orange */
  font-weight: 600;
  text-decoration: none;
  border-bottom: 2px solid rgba(239,108,0,0.3);
  transition: all 0.2s ease;
}

.beach-main p a:hover,
.blog-entry p a:hover {
  color: #c45500;
  border-bottom: 2px solid #ef6c00;
}
    
    
    
    
    
    /*end of blog css test*/
    
    
       
          /* ===== BEACH FILTER BUTTONS ===== */
    .filters-bar {
      margin: 20px auto 30px;
      max-width: 1100px;
      padding: 0 15px;
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      justify-content: flex-start;
    }
    .filters-bar .btn-beach {
      border-radius: 999px;
      border: 1px solid #ef6c00;
      background: #fff;
      color: #ef6c00;
      padding: 6px 14px;
      font-size: 0.9rem;
      cursor: pointer;
      text-decoration: none;
    }
    .filters-bar .btn-beach.active,
    .filters-bar .btn-beach:hover {
      background: #ef6c00;
      color: #fff;
    }
  /* ===== Beach hub layout ===== */
.beach-layout{
  display:flex;
  gap:24px;
  align-items:flex-start;
}

.beach-main{
  flex: 1;
  min-width: 0;
}

.beach-sidebar{
  width: 360px;
  flex: 0 0 360px;
  position: sticky;
  top: 92px; /* below navbar */
  align-self: flex-start;
}

@media (max-width: 992px){
  .beach-layout{ flex-direction: column; }
  .beach-sidebar{ width:100%; position: static; top:auto; }
}

/* sidebar cards */
.sidecard{
  background:#fff;
  border:1px solid #e8e8e8;
  border-radius:14px;
  padding:14px;
  margin-bottom:14px;
  box-shadow: 0 2px 10px rgba(0,0,0,.06);
}

.sidecard-title{
  font-weight:800;
  margin-bottom:10px;
  font-size: 1rem;
}

/* quick actions */
.side-actions{
  display:grid;
  grid-template-columns: repeat(3, 1fr);
  gap:10px;
}

.action-btn{
  display:block;
  text-decoration:none;
  text-align:center;
  padding:10px 10px;
  border-radius:12px;
  background:#ef6c00;
  color:#fff;
  font-weight:800;
}

.action-btn:hover{ opacity:.92; }

/* mini items */
.mini-item{
  display:flex;
  gap:10px;
  align-items:center;
  text-decoration:none;
  padding:10px;
  border-radius:12px;
  border:1px solid #f0f0f0;
  margin-bottom:10px;
  color:#222;
}

.mini-item:hover{
  border-color:#ef6c00;
  box-shadow: 0 3px 10px rgba(239,108,0,.12);
}

.mini-img{
  width:54px;
  height:54px;
  object-fit:cover;
  border-radius:10px;
  background:#f3f3f3;
}

.mini-item--noimg{ padding-left:12px; }
.mini-item--noimg .mini-img{ display:none; }

.mini-meta{ line-height:1.2; }
.mini-name{ font-weight:800; }
.mini-sub{ font-size:.85rem; opacity:.72; margin-top:4px; }
.mini-cta{ font-size:.85rem; color:#ef6c00; font-weight:800; margin-top:6px; }

.side-link{
  display:block;
  text-align:center;
  text-decoration:none;
  padding:10px 12px;
  border-radius:12px;
  border:1px solid #ef6c00;
  color:#ef6c00;
  font-weight:800;
}

.side-link:hover{ background:#ef6c00; color:#fff; }

.side-empty{
  font-size:.9rem;
  opacity:.75;
  margin-bottom:10px;
}
  
.two-columns {
  display: flex;
  flex-direction: column;
  gap: 30px;
  margin-top: 30px;
}

.column {
  flex: 1;
}

@media (min-width: 768px) {
  .two-columns {
    flex-direction: row;
    align-items: flex-start;
  }
}

.local-services {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.service-card {
  display: flex;
  gap: 15px;
  padding: 10px;
  border: 1px solid #ddd;
  border-radius: 8px;
  background-color: #f9f9f9;
}

.service-card img {
  width: 100px;
  height: 100px;
  object-fit: cover;
  border-radius: 6px;
}

.service-info h4 {
  margin: 0;
  font-size: 1.1em;
  color: #333;
}

.service-info p {
  margin: 4px 0;
  font-size: 0.95em;
}

.service-info .category {
  font-weight: bold;
  color: #666;
}
.things-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 20px;
  margin-top: 20px;
}
.thing-card {
  border: 1px solid #ddd;
  border-radius: 8px;
  overflow: hidden;
  background-color: #fff;
  display: flex;
  flex-direction: column;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}
.thing-card img {
  width: 100%;
  height: 140px;
  object-fit: cover;
}
.thing-card-body {
  padding: 15px;
}
.thing-card-body h3 {
  font-size: 1em;
  margin-bottom: 8px;
}
.thing-card-body .category {
  font-size: 0.85em;
  color: #777;
}
.btn-view {
  display: inline-block;
  margin-top: 10px;
  padding: 6px 10px;
  background-color: #007bff;
  color: white;
  border-radius: 4px;
  font-size: 0.85em;
  text-decoration: none;
}
.btn-view:hover {
  background-color: #0056b3;
}
.filters select, .filters button {
  padding: 6px 10px;
  font-size: 0.9em;
}
.sidebar-full-width {
  margin-top: 40px;
  background-color: #f9f9f9;
  padding: 20px;
  border-radius: 8px;
  border: 1px solid #ddd;
}
.blog-entry {
  margin: 40px 0;
}
.blog-entry h2 {
  margin-bottom: 15px;
  color: #333;
}
.blog-entry .blog-image {
  width: 100%;
  height: auto;
  max-height: 400px;
  object-fit: cover;
  margin-bottom: 20px;
  border-radius: 10px;
}
.button {
  background-color: #f77f00; /* Green */
  border: none;
  color: white;
  padding: 20px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 16px;
  margin: 4px 2px;
  cursor: pointer;
}

.button1 {border-radius: 2px;}
.thing-contact ul {
  margin: 0 0 10px 20px;
  padding: 0;
  list-style-type: disc;
}

    /* NAVBAR mobile tweaks (same as your activities file) */
    @media (max-width: 768px) {
      .navbar { padding: 12px 16px !important; }
      .navbar-brand img { max-height: 80px !important; width: auto; }
      .navbar-toggler { width: 48px !important; height: 38px !important; border: none !important; }
      .navbar-toggler span {
        background-color: #000;
        display: block;
        height: 3.5px;
        margin: 7px 0;
        border-radius: 3px;
      }
      .navbar-nav .nav-link {
        font-size: 1.3rem !important;
        font-weight: 600 !important;
        padding: 14px 0 !important;
        color: #000 !important;
        text-transform: uppercase;
        letter-spacing: 0.5px;
      }
      .navbar-nav .nav-link:hover { color: #ef6c00 !important; }
      .side-menu { padding-top: 90px !important; }
    
 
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

            /* Social icons */
            .social {
                display: flex;
                gap: 22px;
                justify-content: center;
            }

            .social-icon {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 46px;
                height: 46px;
                border-radius: 50%;
                border: 2px solid #fff;
                color: #fff;
                font-size: 1.4rem;
                transition: all 0.3s ease;
            }

            .social-icon:hover {
                background: #00d68f;
                color: #000;
                transform: scale(1.15);
                box-shadow: 0 0 12px #00d68f;
            }
                    .whatsapp-button {
                display: inline-block;
                background-color: #25D366;
                color: white;
                padding: 10px 15px;
                margin-top: 10px;
                border-radius: 5px;
                text-decoration: none;
                font-weight: bold;
                transition: background-color 0.3s ease;
            }

            .whatsapp-button:hover {
                background-color: #1ebe5b;
            }

            .whatsapp-button i {
                margin-right: 8px;
            }
            .float{
                position:fixed;
                width:60px;
                height:60px;
                bottom:40px;
                right:40px;
                background-color:#25d366;
                color:#FFF;
                border-radius:50px;
                text-align:center;
                font-size:30px;
                box-shadow: 2px 2px 3px #999;
                z-index:100;
            }

            .my-float{
                margin-top:16px;
            }

/* ===== MOBILE NAV FIX: show links when burger opens ===== */
@media (max-width: 991.98px){

  /* Force the nav list to stack vertically on mobile */
  .navbar .navbar-nav{
    flex-direction: column !important;
    align-items: flex-start !important;
    width: 100%;
  }

  /* Make each item full width */
  .navbar .navbar-nav .nav-item{
    width: 100%;
  }

  /* Make links visible + tappable */
  .navbar .navbar-nav .nav-link{
    display: block;
    width: 100%;
    padding: 12px 0;
    font-size: 18px;
  }

  /* Give the opened menu space to scroll if needed */
  .navbar .navbar-collapse{
    max-height: calc(100vh - 120px);
    overflow-y: auto;
  }
}

/* ensure it sits over everything */



@media (max-width: 991.98px){
  #xenav{ background:#fff; padding:12px 16px; }
  #xenav .nav-link{ color:#111 !important; }
  #xenav .nav-link:hover{ color:#ef6c00 !important; }
}
@media (max-width: 991.98px){
  #xenav.collapse.show{
    display:block !important;
  }
}
@media (max-width: 991.98px){
  #xenav{
    position: relative;
    z-index: 9999;
    background: #fff;
  }
}
</style>
</head>
<body>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5WJG29X8"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<?php
include __DIR__ .  '/../includes/gttranslator.php';
?>
<?php require_once __DIR__ . '/../includes/navbar.php'; ?>



<script>
document.addEventListener('DOMContentLoaded', function(){
  console.log('Bootstrap:', typeof $ !== 'undefined' ? $.fn.tooltip?.Constructor?.VERSION : 'no jquery');
});
</script>

        <?php
$PAGE_WA = '50688902444';
$PAGE_WA_TEXT = 'Hola 👋 Tengo una pregunta sobre CostaRicaCaribbean.com';
include __DIR__ . '/../includes/whatsapp_bubble.php';
?>
     

<div class="hero <?php echo htmlspecialchars($beach['hero_class']); ?>">
  <h1><?php echo htmlspecialchars($beach['name']); ?></h1>
</div>
<div class="filters-bar">
  <a href="/index.php#our-beaches" class="btn-beach">All Places</a>

  <?php
  $current = $beach['slug'] ?? '';

  $tabs = $conn->query("
    SELECT name, slug
    FROM beaches
    ORDER BY name ASC
  ");

  while ($b = $tabs->fetch_assoc()):
    $isActive = ($b['slug'] === $current) ? 'active' : '';
    $isTown   = ($b['slug'] === 'bribri');
  ?>
    <a href="/beaches/<?php echo htmlspecialchars($b['slug']); ?>"
       class="btn-beach <?php echo $isActive; ?>">
      <?php echo htmlspecialchars($b['name']); ?>
      <?php if ($isTown): ?>
        <small style="opacity:.6;">(Town)</small>
      <?php endif; ?>
    </a>
  <?php endwhile; ?>
</div>

<div class="container beach-layout">
  <main class="beach-main">

     <!-- Filter Jump Link -->
<div class="section-title" align="center">Discover <?php echo htmlspecialchars($beach['name']); ?>: Unforgettable Experiences</div>

      
 <p><?php echo render_beach_paragraph($beach['description1']); ?></p>
<p><?php echo render_beach_paragraph($beach['description2']); ?></p>

    <div class="image-gallery">
      <?php
      $img_query = $conn->prepare("SELECT * FROM beach_images WHERE beach_id = ? ORDER BY modal_order ASC");
      $img_query->bind_param("i", $beach_id);
      $img_query->execute();
      $images = $img_query->get_result();
      $count = 1;
      while ($img = $images->fetch_assoc()):
      ?>
        <figure>
          <a href="#img<?php echo $count; ?>"><img src="/beach/images/<?php echo htmlspecialchars($img['filename']); ?>"
 alt="<?php echo htmlspecialchars($img['alt_text']); ?>"></a>
          <figcaption><?php echo htmlspecialchars($img['caption']); ?></figcaption>
        </figure>
      <?php $count++; endwhile; ?>
    </div>

    <!-- Lightbox Modals -->
    <?php
    $images->data_seek(0);
    $count = 1;
    $total = $images->num_rows;
    while ($img = $images->fetch_assoc()):
    ?>
    <div id="img<?php echo $count; ?>" class="lightbox">
      <a href="#" class="lightbox-close">&times;</a>
      <a href="#img<?php echo $count == 1 ? $total : $count - 1; ?>" class="lightbox-nav lightbox-prev">&#10094;</a>
      <div class="lightbox-content">
       <img src="/beach/images/<?php echo htmlspecialchars($img['filename']); ?>"
 alt="<?php echo htmlspecialchars($img['alt_text']); ?>">
        <p class="lightbox-caption"><?php echo htmlspecialchars($img['caption']); ?></p>
      </div>
      <a href="#img<?php echo $count == $total ? 1 : $count + 1; ?>" class="lightbox-nav lightbox-next">&#10095;</a>
    </div>
    <?php $count++; endwhile; ?>

    <hr>


  <!-- Filter Jump Link -->

  
  <!-- Left Column: Things to Do -->

<!--  <h3>Things to Do</h3> -->

<?php
$blog_sql = $conn->prepare("SELECT * FROM beach_blog_entries WHERE beach_id = ? ORDER BY order_position ASC LIMIT 7");
$blog_sql->bind_param("i", $beach_id);
$blog_sql->execute();
$blogs = $blog_sql->get_result();
$blog_count = 1;
?>

<div class="beach-blogs">
  <?php while ($entry = $blogs->fetch_assoc()): ?>
    <div class="blog-entry">
      <h2><?php echo $blog_count . '. ' . htmlspecialchars($entry['title']); ?></h2>
      <img src="../<?php echo htmlspecialchars($entry['image_url']); ?>" alt="<?php echo htmlspecialchars($entry['title']); ?>" class="blog-image">
  <p><?php echo render_beach_paragraph($entry['paragraph1']); ?></p>
<p><?php echo render_beach_paragraph($entry['paragraph2']); ?></p>
    </div>
    <hr>
  <?php $blog_count++; endwhile; ?>
</div>

  </main>

  <aside class="beach-sidebar">
    <!-- QUICK ACTIONS -->
    <div class="sidecard side-actions">
      <a class="action-btn" href="#eat">🍽️ Hungry</a>
      <a class="action-btn" href="#do">🛶 Activities</a>
      <a class="action-btn" href="#fix">🛠️ Services</a>
    </div>

    <!-- TOP RESTAURANTS -->
    <div class="sidecard" id="eat">
      <div class="sidecard-title">🍽️ Top Restaurants in <?php echo htmlspecialchars($beach['name']); ?></div>

      <?php if ($restaurants->num_rows == 0): ?>
        <div class="side-empty">No restaurants added yet.</div>
        <a class="side-link" href="/restaurants.php">Browse all restaurants</a>
      <?php else: ?>
        <?php while($r = $restaurants->fetch_assoc()): ?>
          <a class="mini-item" href="/restaurant_detail.php?id=<?php echo (int)$r['id']; ?>">
<img class="mini-img"
     src="<?php echo htmlspecialchars(restaurant_img_url($r['image_path'] ?? '')); ?>"
     alt="<?php echo htmlspecialchars($r['name']); ?>">            <div class="mini-meta">
              <div class="mini-name"><?php echo htmlspecialchars($r['name']); ?></div>
              <div class="mini-sub">
                <?php
                  $pl = (int)($r['price_level'] ?? 0);
                  echo $pl > 0 ? str_repeat('₡', min($pl, 4)) : 'Local favorite';
                ?>
              </div>
              <?php if (!empty($r['wa'])): ?>
                <div class="mini-cta">💬 WhatsApp</div>
              <?php endif; ?>
            </div>
          </a>
        <?php endwhile; ?>

        <a class="side-link" href="/restaurants.php">View all restaurants</a>
      <?php endif; ?>
    </div>

    <!-- TOP ACTIVITIES -->
    <div class="sidecard" id="do">
  <div class="sidecard-title">🛶 Popular Activities</div>

  <?php if ($activities->num_rows == 0): ?>
    <div class="side-empty">No activities added yet.</div>
    <a class="side-link" href="/activities.php">Browse all activities</a>
  <?php else: ?>
    <?php while($a = $activities->fetch_assoc()): ?>
      <a class="mini-item" href="/activity_detail.php?id=<?php echo (int)$a['id']; ?>">
        
   <img class="mini-img"
     src="<?php echo htmlspecialchars(activity_img_url($a['image_url'] ?? '')); ?>"
     alt="<?php echo htmlspecialchars($a['title']); ?>">

        <div class="mini-meta">
          <div class="mini-name"><?php echo htmlspecialchars($a['title']); ?></div>

          <div class="mini-sub">
            <?php if (!empty($a['duration_label'])) echo htmlspecialchars($a['duration_label']) . ' • '; ?>
            <?php if (!empty($a['price'])) echo htmlspecialchars($a['currency']) . ' ' . htmlspecialchars($a['price']); ?>
          </div>

          <?php if (!empty($a['wa'])): ?>
            <div class="mini-cta">💬 WhatsApp</div>
          <?php endif; ?>
        </div>

      </a>
    <?php endwhile; ?>

    <a class="side-link" href="/activities.php">View all activities</a>
  <?php endif; ?>
</div>

    <!-- SERVICES -->
<div class="sidecard" id="fix">
  <div class="sidecard-title">🛠️ Essentials</div>

  <?php if ($servicesEss->num_rows == 0): ?>
    <div class="side-empty">No services added yet.</div>
    <a class="side-link" href="/services.php">Browse all services</a>
  <?php else: ?>
    <?php while($s = $servicesEss->fetch_assoc()): ?>
      <a class="mini-item" href="/service_detail.php?slug=<?php echo urlencode($s['slug'] ?? ''); ?>">
<img class="mini-img"
     src="<?php echo htmlspecialchars(service_img_url($s['image_url'] ?? '')); ?>"
     alt="">
        <div class="mini-meta">
          <div class="mini-name"><?php echo htmlspecialchars($s['name']); ?></div>
          <?php if (!empty($s['wa'])): ?>
            <div class="mini-cta">💬 WhatsApp</div>
          <?php endif; ?>
        </div>
      </a>
    <?php endwhile; ?>

    <a class="side-link" href="/services.php">View all services</a>
  <?php endif; ?>
</div>


    <!--LODGING -->
 <div class="sidecard" id="lodging">
  <div class="sidecard-title">🏨 Lodging</div>

  <?php if ($lodging->num_rows == 0): ?>
    <div class="side-empty">No lodging added yet.</div>
    <a class="side-link" href="/services.php?main_category_id=81">Browse lodging</a>
  <?php else: ?>
    <?php while($h = $lodging->fetch_assoc()): ?>
      <a class="mini-item" href="/service_detail.php?slug=<?php echo urlencode($h['slug'] ?? ''); ?>">
<img class="mini-img"
     src="<?php echo htmlspecialchars(service_img_url($h['image_url'] ?? '')); ?>"
     alt="">
        <div class="mini-meta">
          <div class="mini-name"><?php echo htmlspecialchars($h['name']); ?></div>
          <?php if (!empty($h['wa'])): ?><div class="mini-cta">💬 WhatsApp</div><?php endif; ?>
        </div>
      </a>
    <?php endwhile; ?>

    <a class="side-link" href="/services.php?main_category_id=81">View all lodging</a>
  <?php endif; ?>
</div>

  <div class="text-center" align="center">
         <a class="button button1" href="../activities.php">View More things to do in the Caribbean</a>
      </div>
  </aside>
     

</div>


  <!-- Right Column: Local Services -->




    <!-- Local Services Sidebar Section -->
  <!--This div comes from sidebar.php -->

<script>
document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("filterForm");
  if (!form) return; // form is not on this page (or commented out)

  form.addEventListener("submit", (e) => {
    e.preventDefault();

    const formData = new FormData(form);
    const slug = formData.get("slug") || "";
    const categoryId = formData.get("category_id") || "";
    const subcategoryId = formData.get("subcategory_id") || "";

    fetch(
      "ajax_things_to_do.php?slug=" + encodeURIComponent(slug) +
      "&category_id=" + encodeURIComponent(categoryId) +
      "&subcategory_id=" + encodeURIComponent(subcategoryId)
    )
    .then(res => res.text())
    .then(html => {
      const results = document.getElementById("thingsResults");
      if (!results) return;
      results.innerHTML = html;
      results.scrollIntoView({ behavior: "smooth" });
    })
    .catch(err => console.error("ThingsToDo filter error:", err));
  });
});
</script>


<!-- Dynammically load subcategories -- ><!--  -->

<script>
document.addEventListener("DOMContentLoaded", function () {
  const categorySelect = document.getElementById('category_id');
  const subcategorySelect = document.getElementById('subcategory_id');
  if (!categorySelect || !subcategorySelect) return;

  categorySelect.addEventListener('change', function () {
    const categoryId = this.value;

    if (!categoryId) {
      subcategorySelect.style.display = 'none';
      subcategorySelect.innerHTML = '';
      return;
    }

    fetch('../get_subcategories_by_category.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'category_id=' + encodeURIComponent(categoryId)
    })
    .then(res => res.json())
    .then(data => {
      if (data.length === 0) {
        subcategorySelect.style.display = 'none';
        subcategorySelect.innerHTML = '';
        return;
      }

      subcategorySelect.style.display = 'inline-block';
      subcategorySelect.innerHTML = '<option value="">All Subcategories</option>';
      data.forEach(sub => {
        const opt = document.createElement('option');
        opt.value = sub.id;
        opt.textContent = sub.name;
        subcategorySelect.appendChild(opt);
      });
    });
  });
});
</script>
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
     <i class="fa-brands fa-facebook-f"></i>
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
<script src="../js/jquery-3.1.1.min.js"></script>
<script src="../js/popper.min.js"></script>
<script src="../js/bootstrap.min.js"></script>



</body>
</html>
