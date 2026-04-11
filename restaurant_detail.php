<?php ob_start();
include 'connect.php';
// Accept BOTH id and slug
$id   = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$slug = trim($_GET['slug'] ?? '');

if ($id <= 0 && $slug === '') {
    die("Restaurant not found.");
}


// get restaurant with beaches + categories + primary_category_id
// Only show if RESTAURANT is active AND its BUSINESS (if any) is active.
$sql = "
    SELECT
        r.*,
        GROUP_CONCAT(DISTINCT c.name ORDER BY c.name SEPARATOR ', ') AS category_names,
        GROUP_CONCAT(DISTINCT b.name ORDER BY b.name SEPARATOR ', ') AS beach_names,
        MIN(rc.category_id) AS primary_category_id
    FROM restaurants r
    LEFT JOIN restaurant_category_links rc ON rc.restaurant_id = r.id
    LEFT JOIN restaurant_categories c      ON c.id = rc.category_id
    LEFT JOIN restaurant_beach_links l     ON l.restaurant_id = r.id
    LEFT JOIN beaches b                    ON b.id = l.beach_id
    LEFT JOIN businesses biz               ON biz.id = r.business_id
WHERE (
        (r.id = $id AND $id > 0)
        OR
        (r.slug = '" . $conn->real_escape_string($slug) . "' AND '" . $conn->real_escape_string($slug) . "' <> '')
      )
  AND r.status = 'active'
  AND (biz.id IS NULL OR biz.status = 'active')
    GROUP BY r.id
";

$res = $conn->query($sql);
if (!$res || $res->num_rows === 0) {
    die("Restaurant not found or inactive.");
}
$r = $res->fetch_assoc();

// Ensure we have the real numeric id for all downstream queries
$id = (int)$r['id'];
// ===== WhatsApp bubble: on detail page use business WhatsApp (or hide if none) =====
$PAGE_WA = $r['whatsapp'] ?? '';
$PAGE_WA_TEXT = "Hola 👋 Vi tu restaurante en CostaRicaCaribbean.com y quiero información sobre: " . ($r['name'] ?? '') . ".";
$PAGE_WA_ENTITY_TYPE = 'restaurant';
$PAGE_WA_ENTITY_ID = (int)$id;
$PAGE_WA_ACTION = 'bubble';


// =======================
// MENU SECTIONS (used by top "View menu" button AND menu render)
// =======================
$sections = [];
$secStmt = $conn->prepare("
    SELECT id, title, description
    FROM restaurant_menu_sections
    WHERE restaurant_id = ?
      AND is_active = 1
    ORDER BY display_order, id
");
$secStmt->bind_param("i", $id);
$secStmt->execute();
$secRes = $secStmt->get_result();
while ($s = $secRes->fetch_assoc()) {
    $sections[] = $s;
}

if (!empty($r['slug']) && isset($_GET['id']) && !isset($_GET['slug'])) {
    header("Location: /restaurants/" . $r['slug'], true, 301);
    exit;
}

// primary category id (for back link)
$primaryCatId = !empty($r['primary_category_id']) ? (int)$r['primary_category_id'] : 0;

// content (slogan + paragraphs)
$contentRes = $conn->query("
    SELECT *
    FROM restaurant_content
    WHERE restaurant_id = $id
    LIMIT 1
");
$content = $contentRes && $contentRes->num_rows > 0 ? $contentRes->fetch_assoc() : null;

$slogan = $content['slogan'] ?? '';

// gallery images (gallery type)
$galleryRes = $conn->query("
    SELECT *
    FROM restaurant_images
    WHERE restaurant_id = $id
      AND (image_type = 'gallery' OR image_type IS NULL)
    ORDER BY display_order, id
");
$galleryImages = [];
if ($galleryRes) {
    while($g = $galleryRes->fetch_assoc()) {
        $galleryImages[] = $g;
    }
}

// menu images
$menuRes = $conn->query("
    SELECT *
    FROM restaurant_images
    WHERE restaurant_id = $id
      AND image_type = 'menu'
    ORDER BY display_order, id
");
$menuImages = [];
if ($menuRes) {
    while($m = $menuRes->fetch_assoc()) {
        $menuImages[] = $m;
    }
}

// hero image
$heroImage = !empty($r['main_photo'])
    ? 'uploads/restaurants/' . $r['main_photo']
    : 'images/placeholder.jpg';

// WhatsApp setup
$waRaw  = isset($r['whatsapp']) ? preg_replace('/\D+/', '', $r['whatsapp']) : '';
$waText = urlencode("Hola, quiero información sobre " . $r['name'] . " que vi en CostaRicaCaribbean.com");
// Reviews stats
$avgRating = 0;
$reviewCount = 0;

$statsRes = $conn->query("
    SELECT AVG(rating) AS avg_rating, COUNT(id) AS review_count
    FROM reviews
    WHERE entity_type = 'restaurant'
      AND entity_id = $id
      AND status = 'approved'
");
if ($statsRes && $statsRes->num_rows) {
    $st = $statsRes->fetch_assoc();
    $avgRating   = $st['avg_rating'] ? round($st['avg_rating'], 1) : 0;
    $reviewCount = (int)$st['review_count'];
}

// Approved reviews list
$reviewsRes = $conn->query("
    SELECT name, rating, comment, created_at
    FROM reviews
    WHERE entity_type = 'restaurant'
      AND entity_id = $id
      AND status = 'approved'
    ORDER BY created_at DESC
");

// =======================
// SEO / OG META
// =======================
// =======================
// SEO / META / OG (CLEAN)
// =======================
// =======================
// SEO / META / OG (CLEAN)
// =======================
require_once __DIR__ . '/includes/seo_helpers.php';

// Description priority
$seoDesc = '';
if (!empty($slogan)) $seoDesc = $slogan;
elseif (!empty($content['paragraph1'])) $seoDesc = $content['paragraph1'];
elseif (!empty($r['description'])) $seoDesc = $r['description'];
else $seoDesc = "Discover {$r['name']} in the South Caribbean of Costa Rica. Photos, menu, and contact info on CostaRicaCaribbean.com.";

$seoDesc = trim(preg_replace('/\s+/', ' ', strip_tags($seoDesc)));
if (mb_strlen($seoDesc) > 160) $seoDesc = mb_substr($seoDesc, 0, 157) . '...';

// Title
$seoTitle = "{$r['name']} | Restaurant in Costa Rica Caribbean";

// Canonical
$canonical = cv_canonical('restaurants/' . ($r['slug'] ?? ''));

// OG image
$ogImage = $heroImage ?: '/images/og-default.jpg';
$ogImage = cv_absolute($ogImage);

// OG type
$ogType = 'website';


?>
<!DOCTYPE html>
<html>
<head>
    <base href="/" />
    <!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-5WJG29X8');</script>
<!-- End Google Tag Manager -->

<meta name="robots" content="index,follow">

<?php require_once __DIR__ . '/includes/seo.php'; ?>


    <link rel="stylesheet" href="/styleblog.css">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link href="css/search.css" rel="stylesheet" type="text/css"/>
    <link rel="stylesheet" href="css/plugins.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/orange.css">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <link href="css/newcss.css" rel="stylesheet" type="text/css">
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.5/css/lightbox.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        *, *::before, *::after { box-sizing: border-box; }

:root {
    --bg: #f3f5f4;
 --orange-main:#F28C28;
  --orange-dark:#D87416;
    --menu-primary: var(--orange-main);
  --menu-primary-dark: var(--orange-dark);
  --menu-primary-light: #FFE2CC;
 --menu-border:#e9e9e9;
  --menu-text:#222;
  --menu-muted:#666;
}

body {
    margin: 0;
    background: var(--bg); /* same as services */
    color: #222;
    font-size: 17px !important;
}
/* prevent weird horizontal shifts on mobile */
html, body { overflow-x: auto; }

.menu-cta-bar { max-width: 100%; }
.menu-cta-bar a { max-width: 100%; }
.rest-info-box, .rest-main-text { overflow-wrap: anywhere; }

/* Card-style boxes like in services detail */
.rest-main-text,
.rest-info-box,
.rest-location-wrap,
.rest-reviews-wrap {
    background: #fff;
    border-radius: 16px;
    padding: 18px 20px 20px;
    box-shadow: 0 12px 28px rgba(0, 0, 0, 0.04);
}

/* Layout of main content */
.rest-body {
    margin-top: 15px;
    display: grid;
    grid-template-columns: 3fr 2fr;
    gap: 25px;
}
@media (max-width: 768px) {
    .rest-body {
        grid-template-columns: 1fr;
    }
}

.rest-location-wrap,
.rest-reviews-wrap {
    margin-top: 35px;
}

/* Right column sticky card like services */
.right-box {
    position: sticky;
    top: 90px;
    height: max-content;
}
@media (max-width: 980px) {
    .right-box {
        position: static;
    }
}

/* ROWS + GREEN ICONS ON RIGHT SIDE */
.rest-info-row {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    font-size: 0.95rem;
    color: #444;
    margin-bottom: 6px;
}

.rest-info-row i {
    color: #00897b !important;
    margin-top: 2px;
    min-width: 16px;
}

.rest-info-row a {
    color: #0066cc;
}

.rest-info-row a:hover {
    text-decoration: underline;
}

    /* ===== HERO / MAIN IMAGE ===== */
    .hero {
      position: relative;
      width: 100%;
      height: 320px;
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
      background: linear-gradient(to bottom, rgba(0,0,0,0.35), rgba(0,0,0,0.75));
      z-index: 1;
    }
    .hero-title {
      position: absolute;
      top: 45%;
      left: 50%;
      transform: translate(-50%, -50%);
      z-index: 2;
      color: #fff;
      font-size: 2.7rem;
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
      top: calc(45% + 60px);
      left: 50%;
      transform: translateX(-50%);
      z-index: 2;
      color: #fff;
      text-align: center;
      max-width: 750px;
      font-size: 1rem;
    }
    @media (max-width: 768px) {
      .hero { height: 240px; }
      .hero-title { font-size: 2.1rem; }
      .hero-subtitle { font-size: 0.9rem; }
    }

    .page-wrap {
      max-width: 1100px;
      margin: 30px auto 40px;
      padding: 0 15px;
    }
@media (max-width: 768px) {
  .page-wrap {
    padding-left: 8px;
    padding-right: 8px;
  }
}
@media (max-width: 768px) {
  #menuWrap {
    margin-left: 0 !important;
    margin-right: 0 !important;
  }
}
@media (max-width: 420px){
  .menu-item-top{ flex-wrap: wrap; }
  .menu-item-price{ width: 100%; text-align: right; }
}

    .back-link {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 0.9rem;
      margin-bottom: 12px;
      text-decoration: none;
      color: #555;
    }
    .back-link:hover {
      color: #ef6c00;
      text-decoration: underline;
    }

.menu-link {
  font-size: 0.9rem;
  padding: 6px 14px;
  border-radius: 999px;
  border: 1px solid #ef6c00;
  color: #ef6c00;
  text-decoration: none;
}

.menu-link:hover {
  background-color: #ef6c00;
  color: #fff;
  text-decoration: none;
}
    .rest-header-bar {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 15px;
    }

    .rest-tags {
      font-size: 0.9rem;
      color: #555;
    }
    .rest-tag-pill {
      display: inline-block;
      background: #f1f1f1;
      border-radius: 999px;
      padding: 3px 10px;
      margin-right: 6px;
      margin-bottom: 3px;
      font-size: 0.85rem;
    }

    .rest-cta-top {
      display: flex;
      flex-wrap: wrap;
      gap: 6px;
      justify-content: flex-end;
    }
    .rest-cta-top .btn-sm {
      border-radius: 999px;
      font-size: 0.8rem;
      padding: 5px 12px;
    }

    .rest-body {
      margin-top: 10px;
      display: grid;
      grid-template-columns: 3fr 2fr;
      gap: 25px;
    }
    @media (max-width: 768px) {
      .rest-body {
        grid-template-columns: 1fr;
      }
    }

    .rest-main-text p {
      margin-bottom: 0.9rem;
      font-size: 0.98rem;
      line-height: 1.6;
    }
   .rest-main-image {
      background: #fff;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 12px 28px rgba(0,0,0,0.04);
      margin-bottom: 18px;
    }
    .rest-main-image img {
      width: 100%;
      max-height: 400px;
      object-fit: cover;
      display: block;
    }

    .rest-info-line {
      margin-bottom: 6px;
    }
    .rest-info-line strong {
      color: #444;
    }

    .rest-actions-bottom {
      margin-top: 10px;
    }

    .rest-actions-bottom .btn-sm {
      margin-right: 5px;
      margin-bottom: 5px;
      font-size: 0.8rem;
      border-radius: 999px;
    }

    /* Section titles */
    .rest-section-title {
      margin-top: 35px;
      margin-bottom: 10px;
      font-size: 1.4rem;
      font-weight: 700;
    }

    /* Carousels */
    .carousel-inner img {
      width: 100%;
      max-height: 420px;
      object-fit: cover;
      border-radius: 12px;
    }
/* =========================
   LIGHTBOX ARROWS – PURE CSS
   ========================= */

.lb-nav a.lb-prev,
.lb-nav a.lb-next {
    opacity: 1 !important;
    width: 70px;
    height: 100%;
    position: absolute;
    top: 0;
    background: none !important;
}

.lb-nav a.lb-prev { left: 0; }
.lb-nav a.lb-next { right: 0; }

.lb-nav a.lb-prev::before,
.lb-nav a.lb-next::before {
    content: "";
    position: absolute;
    top: 50%;
    width: 18px;
    height: 18px;
    border-top: 4px solid black;
    border-right: 4px solid black;
    transform: translateY(-50%) rotate(135deg);
}

.lb-nav a.lb-next::before {
    transform: translateY(-50%) rotate(-45deg);
}

/* Bigger on phones */
@media (max-width: 768px) {
    .lb-nav a.lb-prev::before,
    .lb-nav a.lb-next::before {
        width: 26px;
        height: 26px;
        border-width: 5px;
    }
}

/* =========================
   LIGHTBOX CLOSE BUTTON
   ========================= */
.lb-data .lb-close {
    opacity: 1 !important;
    background: none !important;
    text-indent: 0 !important;
    position: fixed;
    top: 20px;
    right: 20px;
    width: 40px;
    height: 40px;
    cursor: pointer;
    z-index: 99999;
}

.lb-data .lb-close::before {
    content: "";
    position: absolute;
    top: 50%;
    left: 50%;
    width: 28px;
    height: 4px;
    background: black;
    transform: translate(-50%, -50%) rotate(45deg);
}

.lb-data .lb-close::after {
    content: "";
    position: absolute;
    top: 50%;
    left: 50%;
    width: 28px;
    height: 4px;
    background: black;
    transform: translate(-50%, -50%) rotate(-45deg);
}

/* Smaller on very small screens */
@media (max-width: 480px) {
    .lb-data .lb-close {
        width: 50px;
        height: 50px;
        top: 50px;
        right: 12px;
    }

    .lb-data .lb-close::before,
    .lb-data .lb-close::after {
        width: 35px;
        height: 3px;
    }
}
    .hero-rating {
      position: absolute;
      top: calc(45% + 105px);
      left: 50%;
      transform: translateX(-50%);
      z-index: 2;
      display: flex;
      align-items: center;
      gap: 6px;
      font-size: 0.95rem;
      color: #ffecb3;
    }
    .hero-rating .stars {
      font-size: 1.2rem;
    }
    .hero-rating .no-reviews {
      color: #ffecb3;
    }
    .hero-rating .btn-hero-review {
      margin-left: 6px;
      padding: 2px 10px;
      border-radius: 999px;
      font-size: 0.8rem;
      border: none;
      background: #ffffffdd;
      color: #333;
      cursor: pointer;
      text-decoration: none;
    }
    .hero-rating .btn-hero-review:hover {
      background: #fff;
    }

    @media (max-width: 768px) {
      .hero-rating {
        top: calc(45% + 90px);
        font-size: 0.9rem;
      }
      .hero-rating .stars {
        font-size: 1.05rem;
      }
    }

.rating-summary {
  margin-top: 10px;
  margin-bottom: 20px;
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 0.95rem;
}

.rating-summary .stars {
  font-size: 1.1rem;
}

.rating-summary .count {
  color: #555;
}

.rating-summary .no-reviews {
  color: #888;
  font-size: 0.9rem;
}

.rest-reviews-wrap {
  margin-top: 40px;
}

.review-form-wrap {
  margin-bottom: 25px;
}

.review-form-wrap form {
  max-width: 450px;
}

.review-form-wrap label {
  font-size: 0.9rem;
  font-weight: 600;
}

.review-form-wrap input[type="text"],
.review-form-wrap textarea,
.review-form-wrap select {
  width: 100%;
  padding: 7px 9px;
  margin-bottom: 10px;
  border-radius: 6px;
  border: 1px solid #ccc;
  font-size: 0.9rem;
}

.review-form-wrap button {
  border: none;
  background: #ef6c00;
  color: #fff;
  padding: 7px 16px;
  border-radius: 999px;
  font-size: 0.9rem;
  font-weight: 600;
  cursor: pointer;
}

.review-form-wrap button:hover {
  background: #c55300;
}

.review-list {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.review-card {
  padding: 10px 12px;
  border-radius: 10px;
  background: #fafafa;
  border: 1px solid #eee;
  font-size: 0.9rem;
}

.review-card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 4px;
}

.review-card-name {
  font-weight: 600;
}

.review-card-date {
  font-size: 0.8rem;
  color: #777;
}

.review-card-stars {
  font-size: 1rem;
  margin-bottom: 4px;
}

.review-card-comment {
  white-space: pre-wrap;
}


    /* footer, whatsapp, navbar mobile tweaks (same as other pages) */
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
    @media (max-width: 768px) {
      .social-icon { width: 40px; height: 40px; font-size: 1.2rem; }
    }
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
      .side-nav .nav-link {
        font-size: 1.4rem !important;
        font-weight: 600 !important;
        padding: 14px 0 !important;
        color: #fff !important;
      }
      .side-nav .nav-link:hover { color: #ef6c00 !important; }
      .side-nav .nav-item { margin-bottom: 10px; }
    }
    .rest-gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
    gap: 12px;
    margin-top: 12px;
}

.rest-gallery-grid img {
    width: 100%;
    height: 150px;
    object-fit: cover;
    border-radius: 10px;
    cursor: pointer;
    transition: transform .2s;
}

.rest-gallery-grid img:hover {
    transform: scale(1.03);
}

    .rest-location-wrap {
  margin-top: 40px;
}

.rest-location-title {
  font-size: 1.6rem;
  margin-bottom: 6px;
}

.rest-location-sub {
  font-size: 0.95rem;
  color: #555;
  margin-bottom: 12px;
}

.map-embed iframe {
  border-radius: 12px;
  box-shadow: 0 3px 12px rgba(0,0,0,0.15);
}
@media (max-width: 768px) {
  .map-embed iframe {
    height: 220px !important;
  }
}
.review-success-box {
  background: #d4edda;
  color: #155724;
  padding: 12px 18px;
  border: 1px solid #c3e6cb;
  border-radius: 6px;
  font-size: 1rem;
  margin: 20px auto;
  max-width: 600px;
  text-align: center;
}
/* Redes sociales dentro de la caja derecha – verdes y centradas */
.rest-social {
  margin-top: 18px;
  display: flex;
  justify-content: center;   /* centro horizontal */
  gap: 16px;
  font-size: 1.6rem;         /* tamaño del ícono */
}

.rest-social a {
  color: #00897b !important; /* verde principal */
}

.rest-social a:hover {
  color: #005c48 !important; /* verde más oscuro al hover */
}

/* Forzar color aunque Font Awesome use SVG */
.rest-social i.fa-brands,
.rest-social svg.fa-brands {
  color: #00897b !important;
  fill: #00897b !important;
}
/* Bigger, easier reading on phones */
@media (max-width: 768px) {
  .rest-main-text p {
    font-size: 1.15rem !important;  /* ~18px */
    line-height: 1.75 !important;
  }

  .rest-main-text h2 {
    font-size: 1.55rem !important;
  }

  .rest-section-title {
    font-size: 1.35rem !important;
  }
}

/* Extra boost for tiny phones */
@media (max-width: 420px) {
  .rest-main-text p {
    font-size: 1.2rem !important;  /* ~19px */
    line-height: 1.8 !important;
  }
}

@media (max-width: 768px) {
  body { font-size: 18px !important; }
}

@media (max-width: 768px){
  .rest-gallery-grid{
    grid-template-columns: repeat(2, 1fr) !important;
  }
  .rest-gallery-grid img{
    height: 140px;
  }
}
.right-box .btn.btn-success{
  width: 100%;
  display: block;
}
.whatsapp-top {
  background: #25D366;
  color: #fff !important;
  padding: 6px 12px;
  border-radius: 18px;
  margin-left: 8px;
  font-weight: 600;
  display: inline-flex;
  align-items: center;
  gap: 6px;
}

.whatsapp-top:hover {
  background: #1ebe5d;
  color: #fff;
}
.menu-filter-bar{ display:flex; flex-wrap:wrap; gap:8px; }
.menu-filter-bar .btn.active{ border-width:2px; }
.menu-filter-bar .btn{
  border-color: var(--orange-main) !important;
  color: var(--orange-main) !important;
  border-radius: 999px !important;
}
.menu-filter-bar .btn.active,
.menu-filter-bar .btn:hover{
  background: var(--orange-main) !important;
  color: #fff !important;
}
.menu-item-card{
  display:flex; 
  gap:12px;
  padding:10px;
 border:1px solid var(--menu-border);
  border-radius:14px;
  background:#fff;
  margin-bottom:10px;
}
.menu-item-img{
 width:110px;
  min-width:110px;
  height:86px;
  border-radius:12px;
  overflow:hidden;
  background:#f1f1f1;
  display:block;
  object-fit:cover;
}
.menu-item-top { min-width: 0; }
.menu-item-title { min-width: 0; } /* allow ellipsis to actually work */
.menu-item-price { flex-shrink: 0; }

.menu-item-img img{ width:100%; height:100%; object-fit:cover; display:block; }
.menu-item-img.placeholder{ width:110px; min-width:110px; height:86px; border-radius:10px; background:#eee; }
.menu-item-body{ flex:1; min-width:0; }
.menu-item-top{ display:flex; justify-content:space-between; gap:10px; align-items:flex-start; }
.menu-item-title{ font-weight:700; line-height:1.15; font-size:1rem; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
.menu-item-price{ font-weight:800; white-space:nowrap; }
.menu-item-desc{
  color:#666; font-size:.92rem; line-height:1.25; margin-top:4px;
  display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;
}
@media (max-width:420px){
  .menu-item-img, .menu-item-img.placeholder{ width:92px; min-width:92px; height:76px; }
}
.menu-filter-bar .btn{
  border-color: var(--menu-primary);
  color: var(--menu-primary);
}
.menu-filter-bar .btn.active,
.menu-filter-bar .btn:hover{
  background: var(--menu-primary);
  color: #fff;
}
.menu-item-card{
  border:1px solid var(--menu-border);
}
.menu-item-title{
  color: var(--menu-text);
}
.menu-item-desc{
  color: var(--menu-muted);
}
.menu-item-price{
  color: var(--menu-primary-dark);
}
.rest-section-title,
.menu-section-block h4{
  color: var(--menu-primary-dark);
}
/* CTA BAR */
.menu-cta-bar{
  display:flex;
  gap:10px;
  flex-wrap:wrap;
  margin-bottom:14px;
}

/* BASE BUTTON */
.cta-btn{
  display:inline-flex;
  align-items:center;
  gap:6px;
  padding:8px 14px;
  border-radius:999px; /* pill */
  font-weight:600;
  font-size:.95rem;
  text-decoration:none;
  line-height:1;
  white-space:nowrap;
  transition:all .2s ease;
}

/* ORANGE PRIMARY */
.cta-menu{
  background:var(--orange-main);
  color:#fff;
  border:1px solid var(--orange-main);
}
.cta-menu:hover{
  background:var(--orange-dark);
  border-color:var(--orange-dark);
  color:#fff;
}

/* OUTLINE (LOCATION) */
.cta-outline{
  background:#fff;
  color:var(--orange-main);
  border:1.5px solid var(--orange-main);
}
.cta-outline:hover{
  background:var(--orange-main);
  color:#fff;
}

/* WHATSAPP */
.cta-whatsapp{
  background:#25D366;
  color:#fff;
  border:1px solid #25D366;
}
.cta-whatsapp:hover{
  background:#1EBE5D;
  border-color:#1EBE5D;
  color:#fff;
}

/* MOBILE TUNING */
@media (max-width:420px){
  .cta-btn{
    font-size:.9rem;
    padding:7px 12px;
  }
}
/* keep button sizing stable when active */
.menu-filter-bar .btn { white-space: nowrap; }
.menu-filter-bar { display:flex; gap:8px; flex-wrap:wrap; }

/* MOBILE: make the whole content area truly full-width and stop right-gap */
@media (max-width: 768px) {

  /* critical: avoid layout math issues */
  *, *::before, *::after { box-sizing: border-box; }

  /* the wrapper that controls everything */
  .page-wrap {
    width: 100% !important;
    max-width: 100% !important;
    margin: 0 auto !important;
    padding-left: 12px !important;
    padding-right: 12px !important;
  }

  /* ensure the 2-column container can't create a phantom right column */
  .rest-body {
    display: block !important;
    width: 100% !important;
    max-width: 100% !important;
  }

  .rest-main-text,
  .right-box {
    width: 100% !important;
    max-width: 100% !important;
  }

  /* images/iframes can cause overflow and "fake margin" */
  img, iframe {
    max-width: 100% !important;
    height: auto;
    display: block;
  }

  /* kill any hidden overflow that clips text */
  html, body { overflow-x: hidden; }
}

/* FORCE WhatsApp bubble to float (restaurant) */
#whatsapp_bubble,
#whatsapp-bubble,
#whatsappBubble,
.wa-bubble,
.whatsapp-bubble,
.whatsappBubble,
.whatsapp_float,
.whatsapp-float,
a.whatsapp-float,
a.whatsapp_float {
  position: fixed !important;
  right: 18px !important;
  bottom: 18px !important;
  top: auto !important;
  left: auto !important;
  z-index: 999999 !important;
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
}

/* If it's just an <a> icon, make it look like a round button */
#whatsapp_bubble a,
#whatsapp-bubble a,
.whatsapp-bubble a,
.wa-bubble a {
  background: #25D366 !important;
  color: #fff !important;
  width: 60px !important;
  height: 60px !important;
  border-radius: 999px !important;
  font-size: 28px !important;
  box-shadow: 0 10px 24px rgba(0,0,0,.25) !important;
}


    </style>
</head>
<body>
    
    <!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5WJG29X8"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-17842239931"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'AW-17842239931');
</script>
<?php
include 'includes/gttranslator.php';
?>

    <?php if (isset($_GET['review']) && $_GET['review'] === 'success'): ?>
<div class="review-success-box">
  ✅ Thank you! Your review has been submitted and is pending approval.
</div>
<?php endif; ?>
<?php include __DIR__ . '/includes/whatsapp_bubble.php'; ?>
<?php require_once __DIR__ . '/includes/navbar.php'; ?>
<!-- header -->

<!-- HERO -->
<!-- HERO -->
<!-- HERO -->
<div class="hero">
    <img src="<?php echo htmlspecialchars($heroImage); ?>" alt="<?php echo htmlspecialchars($r['name']); ?>">
    <h1 class="hero-title"><?php echo htmlspecialchars($r['name']); ?></h1>

    <p class="hero-subtitle">
        <?php if (!empty($slogan)): ?>
            <?php echo htmlspecialchars($slogan); ?>
        <?php else: ?>
            <?php if (!empty($r['category_names'])): ?>
                <?php echo htmlspecialchars($r['category_names']); ?>
            <?php endif; ?>
            <?php if (!empty($r['beach_names'])): ?>
                &nbsp;·&nbsp; <?php echo htmlspecialchars($r['beach_names']); ?>
            <?php endif; ?>
        <?php endif; ?>
    </p>

    <?php
      $roundedHero = $avgRating ? round($avgRating) : 0;
    ?>
    <div class="hero-rating">
      <?php if ($reviewCount > 0): ?>
        <span class="stars">
          <?php for ($i = 1; $i <= 5; $i++): ?>
            <?php echo ($i <= $roundedHero) ? "⭐" : "☆"; ?>
          <?php endfor; ?>
        </span>
        <span><?php echo $avgRating; ?>/5 (<?php echo $reviewCount; ?>)</span>
    <a href="/restaurants/<?php echo urlencode($r['slug']); ?>#reviews-section" class="menu-link" style="margin-left:8px;">⭐ Reviews</a>
      
      <?php else: ?>
        <span class="no-reviews">No reviews yet</span>
        <a href="#reviews-section" class="btn-hero-review">
          Be the first to review
        </a>
      <?php endif; ?>
    </div>
</div>



  <!-- TOP BAR: tags + WhatsApp CTAs -->
<div class="page-wrap">

  <!-- Back + Menu links -->
  <div class="top-links">
    <a
      href="<?php echo $primaryCatId ? 'restaurants_list.php?category_id=' . $primaryCatId : 'restaurants.php'; ?>"
      class="back-link">
      <i class="fa-solid fa-arrow-left"></i> Back to restaurants
    </a>

     <div>
<?php if (!empty($sections) && count($sections) > 0): ?>
  <a href="/restaurants/<?php echo urlencode($r['slug']); ?>#menu-anchor" class="menu-link">📖 View menu</a>
<?php endif; ?>


      <?php if (!empty($r['google_maps_url'])): ?>
     <a href="/restaurants/<?php echo urlencode($r['slug']); ?>#location-section" class="menu-link" style="margin-left:8px;">📍 Location</a>

      <?php endif; ?>
     <a href="/restaurants/<?php echo urlencode($r['slug']); ?>#reviews-section" class="menu-link" style="margin-left:8px;">⭐ Reviews</a>

           <?php if (!empty($r['whatsapp'])): ?>
  <a href="/track/whatsapp.php?type=restaurant&id=<?php echo (int)$id; ?>&action=top"
   class="menu-link whatsapp-top">
  <i class="fa-brands fa-whatsapp"></i> WhatsApp
</a>

    <?php endif; ?>
    </div>
  </div>


  

<div class="rest-body">
    <!-- Left: description / text + gallery after 2nd paragraph -->
    <div class="rest-main-text">

        <!-- Big hero image before text (like activities/services) -->
    <div class="rest-main-image">
  <img src="<?php echo htmlspecialchars($heroImage); ?>" alt="<?php echo htmlspecialchars($r['name']); ?>">
</div>
<div id="mobile-menu-contact-anchor"></div>

<div id="rest-gallery-mobile-anchor"></div>


    <?php
        $galleryInserted = false;
?>
           <div class="review-top-cta" style="margin-bottom:15px;">
      <button type="button"
              class="btn btn-outline-primary btn-sm"
              data-toggle="modal"
              data-target="#reviewModal">
        ⭐ Write a review
      </button>
                 <h2>About Us</h2>
    </div>
        <?php
        if ($content) {
       

            $paras = [];
            if (!empty($content['paragraph1'])) $paras[] = $content['paragraph1'];
            if (!empty($content['paragraph2'])) $paras[] = $content['paragraph2'];
            if (!empty($content['paragraph3'])) $paras[] = $content['paragraph3'];
            if (!empty($content['paragraph4'])) $paras[] = $content['paragraph4'];

            if (!empty($paras)) {
                $idx = 0;
                foreach ($paras as $p) {
                    $idx++;
                    echo '<p>' . nl2br(htmlspecialchars($p)) . '</p>';

                }

                // if we never inserted gallery after paragraph 2 but we have images, show after all text
       
            } else {
                // no paragraphs, fallback to description only
                if (!empty($r['description'])) {
                    echo '<p>' . nl2br(htmlspecialchars($r['description'])) . '</p>';
                } else {
                    echo '<p>Enjoy local flavors and Caribbean vibes at this restaurant in the South Caribbean of Costa Rica.</p>';
                }
      
            }
        } else {
            // no content row at all
            if (!empty($r['description'])) {
                echo '<p>' . nl2br(htmlspecialchars($r['description'])) . '</p>';
            } else {
                echo '<p>Enjoy local flavors and Caribbean vibes at this restaurant in the South Caribbean of Costa Rica.</p>';
            }

       
        }
    ?>


<?php if (!empty($r['google_maps_url'])): ?>
  <div class="rest-location-wrap" id="location-section" style="margin-top:25px;">
      <h2 class="rest-location-title">Location</h2>
      <p class="rest-location-sub">
          Find <?php echo htmlspecialchars($r['name']); ?> on the map.
      </p>

      <div class="map-embed">
        <iframe
            src="<?php echo htmlspecialchars($r['google_maps_url']); ?>"
            width="100%"
            height="260"
            style="border:0;"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
      </div>
  </div>
<?php endif; ?>
<div class="rest-reviews-wrap" id="reviews-section" style="margin-top:25px;">
  <h2 class="rest-section-title">Reviews</h2>

  <div class="rating-summary">
    <?php if ($reviewCount > 0): ?>
      <span class="stars">
        <?php
          $rounded2 = $avgRating ? round($avgRating) : 0;
          for ($i = 1; $i <= 5; $i++) {
              echo ($i <= $rounded2) ? '⭐' : '☆';
          }
        ?>
      </span>
      <span class="count">
        <?php echo $avgRating; ?>/5 (<?php echo $reviewCount; ?> reviews)
      </span>
    <?php else: ?>
      <span class="no-reviews">No reviews yet. Be the first to review!</span>
    <?php endif; ?>
  </div>

  <div class="review-form-wrap">
    <h3 class="rest-section-title" style="font-size:1.2rem;">Write a review</h3>

    <button type="button"
            class="btn btn-primary"
            style="border-radius:999px;font-size:0.9rem;padding:7px 16px;"
            data-toggle="modal"
            data-target="#reviewModal">
      Open review form
    </button>
  </div>

  <?php if ($reviewsRes && $reviewsRes->num_rows > 0): ?>
    <div class="review-list">
      <?php while($rev = $reviewsRes->fetch_assoc()): ?>
        <?php
          $name = $rev['name'] ?: 'Guest';
          $rating = (int)$rev['rating'];
          $dateStr = !empty($rev['created_at']) ? date('M j, Y', strtotime($rev['created_at'])) : '';
        ?>
        <div class="review-card">
          <div class="review-card-header">
            <span class="review-card-name"><?php echo htmlspecialchars($name); ?></span>
            <?php if ($dateStr): ?>
              <span class="review-card-date"><?php echo $dateStr; ?></span>
            <?php endif; ?>
          </div>
          <div class="review-card-stars">
            <?php for ($i = 1; $i <= 5; $i++): ?>
              <?php echo ($i <= $rating) ? '⭐' : '☆'; ?>
            <?php endfor; ?>
          </div>
          <div class="review-card-comment">
            <?php echo nl2br(htmlspecialchars($rev['comment'])); ?>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php endif; ?>
</div>


  </div>


<div class="right-box">
       <!-- ✅ MENU (sections + items + filter  buttons) -->
<?php
// ===== LOAD SECTIONS =====
$secStmt = $conn->prepare("SELECT id, title, description
                           FROM restaurant_menu_sections
                           WHERE restaurant_id=? AND is_active=1
                           ORDER BY display_order, id");
$secStmt->bind_param("i", $r['id']);
$secStmt->execute();
$secRes = $secStmt->get_result();



// ===== LOAD ITEMS =====
$itemStmt = $conn->prepare("SELECT id, section_id, title, description, price_decimal, currency, image_path
                            FROM restaurant_menu_items
                            WHERE restaurant_id=? AND is_active=1
                            ORDER BY section_id, display_order, id");
$itemStmt->bind_param("i", $r['id']);
$itemStmt->execute();
$itemRes = $itemStmt->get_result();

$itemsBySection = [];
while ($it = $itemRes->fetch_assoc()) {
  $itemsBySection[(int)$it['section_id']][] = $it;
}
?>

<?php if (count($sections) > 0): ?>
<!-- ===================== -->
<!-- MENU (WRAPPED + SAFE) -->
<!-- ===================== -->
<div id="menu-anchor" style="position:relative; top:-90px;"></div>
<div id="menuWrap">

  <h3 class="rest-section-title" id="menu-section">Menu</h3>

  <!-- Filter buttons -->
  <div class="menu-filter-bar mb-3">
    <button class="btn btn-sm btn-outline-secondary active" type="button" data-filter="all">All</button>
    <?php foreach ($sections as $sb): ?>
      <?php $sidBtn = (int)$sb['id']; ?>
      <button class="btn btn-sm btn-outline-secondary" type="button" data-filter="sec-<?php echo $sidBtn; ?>">
        <?php echo htmlspecialchars($sb['title']); ?>
      </button>
    <?php endforeach; ?>
  </div>

  <?php foreach ($sections as $sec): ?>
    <?php
      $sid = (int)$sec['id'];
      $items = $itemsBySection[$sid] ?? [];
      if (count($items) === 0) continue;
    ?>

    <!-- IMPORTANT: this wrapper enables filtering + scrolling -->
    <div class="menu-section-block" id="sec-<?php echo $sid; ?>" data-sec="sec-<?php echo $sid; ?>">
      <div class="rest-info-box" style="margin-bottom:16px;">
        <h4 style="margin:0 0 6px 0;"><?php echo htmlspecialchars($sec['title']); ?></h4>

        <?php if (!empty($sec['description'])): ?>
          <div class="text-muted" style="margin-bottom:10px;">
            <?php echo htmlspecialchars($sec['description']); ?>
          </div>
        <?php endif; ?>

        <!-- Media cards (image LEFT, info RIGHT) -->
        <div class="menu-items">
          <?php foreach ($items as $it): ?>
            <?php
              $img = !empty($it['image_path']) ? 'uploads/restaurants/' . $it['image_path'] : '';
              $price = ($it['price_decimal'] !== null && $it['price_decimal'] !== '') ? number_format((float)$it['price_decimal'], 0) : '';
              $cur = $it['currency'] ?? 'CRC';
            ?>
            <div class="menu-item-card">
              <?php if ($img): ?>
                <a class="menu-item-img"
                   href="<?php echo htmlspecialchars($img); ?>"
                   data-lightbox="restaurant-menu-items-<?php echo $sid; ?>"
                   data-title="<?php echo htmlspecialchars($it['title']); ?>">
                  <img src="<?php echo htmlspecialchars($img); ?>" alt="">
                </a>
              <?php else: ?>
                <div class="menu-item-img placeholder"></div>
              <?php endif; ?>

              <div class="menu-item-body">
                <div class="menu-item-top">
                  <div class="menu-item-title"><?php echo htmlspecialchars($it['title']); ?></div>
                  <?php if ($price !== ''): ?>
                    <div class="menu-item-price"><?php echo htmlspecialchars($cur); ?> <?php echo $price; ?></div>
                  <?php endif; ?>
                </div>

                <?php if (!empty($it['description'])): ?>
                  <div class="menu-item-desc"><?php echo htmlspecialchars($it['description']); ?></div>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

      </div>
    </div>
  <?php endforeach; ?>

<?php else: ?>
  <?php if (!empty($menuImages) && count($menuImages) > 0): ?>
    <!-- fallback to old menu images -->
    <h3 class="rest-section-title" id="menu-section">Menu</h3>
    <div class="rest-gallery-grid">
      <?php foreach ($menuImages as $m): ?>
        <?php $menuPath = 'uploads/restaurants/' . $m['image_path']; ?>
        <a href="<?php echo htmlspecialchars($menuPath); ?>"
           data-lightbox="restaurant-menu"
           data-title="Menu – <?php echo htmlspecialchars($r['name']); ?>">
          <img src="<?php echo htmlspecialchars($menuPath); ?>" alt="">
        </a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
<?php endif; ?>  
</div>
<div class="rest-info-box" id="contactRestaurantBox">

    <!-- Título + texto arriba -->
    <h3 style="margin-top:0; margin-bottom:6px;">Contact this Restaurant</h3>
    <p style="font-size:0.9rem; color:#555; margin-bottom:14px;">
      Get in touch directly to ask about reservations, delivery options, or today’s specials.
    </p>

    <?php if (!empty($r['location_label'])): ?>
        <div class="rest-info-row">
            <i class="fa-solid fa-location-dot" style="color:#00897b;"></i>
            <?php echo htmlspecialchars($r['location_label']); ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($r['beach_names'])): ?>
        <div class="rest-info-row">
            <i class="fa-solid fa-umbrella-beach" style="color:#00897b;"></i>
            <?php echo htmlspecialchars($r['beach_names']); ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($r['schedule'])): ?>
        <div class="rest-info-row">
            <i class="fa-regular fa-clock" style="color:#00897b;"></i>
            <?php echo htmlspecialchars($r['schedule']); ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($r['phone'])): ?>
        <div class="rest-info-row">
            <i class="fa-solid fa-phone" style="color:#00897b;"></i>
            <a href="tel:<?php echo htmlspecialchars($r['phone']); ?>">
                <?php echo htmlspecialchars($r['phone']); ?>
            </a>
        </div>
    <?php endif; ?>

 <?php if (!empty($r['whatsapp'])): ?>
  <div class="rest-info-row">
    <i class="fa-brands fa-whatsapp"></i>
    <a href="/track/whatsapp.php?type=restaurant&id=<?php echo (int)$id; ?>&action=contact"
       target="_blank"
       rel="noopener">
      <?php echo htmlspecialchars($r['whatsapp']); ?>
    </a>
  </div>
<?php endif; ?>


   

    <?php if (!empty($r['website_url'])): ?>
        <div class="rest-info-row">
            <i class="fa-solid fa-globe" style="color:#00897b;"></i>
            <a href="<?php echo htmlspecialchars($r['website_url']); ?>" target="_blank">
                Website
            </a>
        </div>
    <?php endif; ?>

    <?php if (!empty($r['google_maps_url'])): ?>
        <div class="rest-info-row">
            <i class="fa-solid fa-map-location-dot" style="color:#00897b;"></i>
          <a href="/restaurants/<?php echo urlencode($r['slug']); ?>#location-section" class="menu-link">📍 Location</a>

        </div>
    <?php endif; ?>

    <?php if ($waRaw && ($r['has_delivery'] || $r['has_pickup'] || $r['has_reservation'])): ?>
        <div class="rest-main-cta" style="margin-top:16px; padding-top:14px; border-top:1px solid #eee;">

            <div style="font-size:0.95rem; font-weight:600; margin-bottom:4px;">
                They offer:
            </div>

            <div style="font-size:0.9rem; color:#444; margin-bottom:14px;">
                <?php
                    $offers = [];
                    if ($r['has_delivery'])    $offers[] = 'Delivery';
                    if ($r['has_pickup'])      $offers[] = 'Pick Up';
                    if ($r['has_reservation']) $offers[] = 'Reservations';
                    echo htmlspecialchars(implode(' • ', $offers));
                ?>
            </div>
<a class="btn btn-success w-100" style="display:block;"
   href="/track/whatsapp.php?type=restaurant&id=<?php echo (int)$id; ?>&action=contact">
  <i class="fa-brands fa-whatsapp" style="font-size:1.2rem;"></i>
  Contact here
</a>
   <div style="font-size:0.75rem; color:#666; margin-top:6px; text-align:center;">
                Opens chat in WhatsApp
            </div>
        </div>
    <?php endif; ?>

    <!-- Redes sociales al fondo, centradas -->
    <?php if (!empty($r['instagram_url']) || !empty($r['facebook_url']) || !empty($r['tiktok_url'])): ?>
      <div class="rest-social">
        <?php if (!empty($r['instagram_url'])): ?>
          <a href="<?php echo htmlspecialchars($r['instagram_url']); ?>" target="_blank" aria-label="Instagram">
            <i class="fa-brands fa-instagram"></i>
          </a>
        <?php endif; ?>

        <?php if (!empty($r['facebook_url'])): ?>
          <a href="<?php echo htmlspecialchars($r['facebook_url']); ?>" target="_blank" aria-label="Facebook">
            <i class="fa-brands fa-facebook"></i>
          </a>
        <?php endif; ?>

        <?php if (!empty($r['tiktok_url'])): ?>
          <a href="<?php echo htmlspecialchars($r['tiktok_url']); ?>" target="_blank" aria-label="TikTok">
            <i class="fa-brands fa-tiktok"></i>
          </a>
        <?php endif; ?>
      </div>
    <?php endif; ?>

  </div><!-- /.rest-info-box -->
  <!-- Restaurant Gallery (desktop: right column) -->
<?php if (count($galleryImages) > 0): ?>
  <div class="rest-info-box" id="restGalleryBlock" style="margin-bottom:16px;">
    <h3 style="margin-top:0;">Photos</h3>

    <div class="rest-gallery-grid">
      <?php foreach ($galleryImages as $g): ?>
        <?php $imgPath = 'uploads/restaurants/' . $g['image_path']; ?>
        <a href="<?php echo htmlspecialchars($imgPath); ?>"
           data-lightbox="restaurant-gallery"
           data-title="<?php echo htmlspecialchars($r['name']); ?>">
          <img src="<?php echo htmlspecialchars($imgPath); ?>" alt="">
        </a>
      <?php endforeach; ?>
    </div>
  </div>
<?php endif; ?>
 

<script>
(function () {
  const menuWrap = document.getElementById('menuWrap');
  if (!menuWrap) return;

  const buttons = menuWrap.querySelectorAll('.menu-filter-bar button[data-filter]');
  const blocks  = menuWrap.querySelectorAll('.menu-section-block');

  buttons.forEach(btn => {
    btn.addEventListener('click', () => {
      // active state only inside this bar
      buttons.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');

      const filter = btn.getAttribute('data-filter');

      if (filter === 'all') {
        blocks.forEach(b => b.style.display = '');
        return;
      }

      blocks.forEach(b => {
        b.style.display = (b.getAttribute('data-sec') === filter) ? '' : 'none';
      });
    });
  });
})();
</script>

<!-- ✅ END MENU --> 
   
</div><!-- /.right-box -->
 
</div> <!-- ✅ close .rest-body here -->


  <!-- REVIEWS -->
</div> <!-- ✅ this closes .page-wrap, NOT .rest-body anymore -->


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

<!-- REVIEW MODAL -->
<div class="modal fade" id="reviewModal" tabindex="-1" role="dialog" aria-labelledby="reviewModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form class="modal-content" method="post" action="create_submit_review.php">
      <div class="modal-header">
        <h5 class="modal-title" id="reviewModalLabel">Write a Review</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
        <input type="hidden" name="entity_type" value="restaurant">
        <input type="hidden" name="entity_id" value="<?php echo $id; ?>">
        <input type="hidden" name="redirect_url"
               value="<?php echo htmlspecialchars($currentUrl . '#reviews-section'); ?>">

        <div class="form-group">
          <label class="form-label">Your Name</label>
          <input type="text" name="name" class="form-control" required>
        </div>

        <div class="form-group">
          <label class="form-label mt-3">Rating</label>
          <select name="rating" class="form-control" required>
            <option value="">Select rating</option>
            <option value="5">⭐⭐⭐⭐⭐ 5</option>
            <option value="4">⭐⭐⭐⭐ 4</option>
            <option value="3">⭐⭐⭐ 3</option>
            <option value="2">⭐⭐ 2</option>
            <option value="1">⭐ 1</option>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label mt-3">Your Review</label>
          <textarea name="comment" class="form-control" rows="4" required></textarea>
        </div>

        <div class="form-group">
          <label class="form-label mt-3">Email (optional)</label>
          <input type="email" name="email" class="form-control">
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-success">Submit</button>
      </div>
    </form>
  </div>
</div>

<script src="js/jquery-3.1.1.min.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.5/js/lightbox.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.appear/0.4.1/jquery.appear.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.matchHeight/0.7.2/jquery.matchHeight-min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/parallaxie/0.5.0/parallaxie.min.js"></script>

<script src="js/functions.js"></script>

<script>
function trackWhatsApp(e, type, id, action) {
  e.preventDefault();

  const url = e.currentTarget.href;

  navigator.sendBeacon(
    '/track/whatsapp_log.php',
    new URLSearchParams({
      type,
      id,
      action,
      page: window.location.href
    })
  );

  // Give the beacon a split second, then open WhatsApp
  setTimeout(() => {
    window.location.href = url;
  }, 150);
}
</script>

<script>
(function(){
  const gallery = document.getElementById('restGalleryBlock');
  const anchor  = document.getElementById('rest-gallery-mobile-anchor');
  const rightBox = document.querySelector('.right-box');

  if (!gallery || !anchor || !rightBox) return;

  function place(){
    if (window.matchMedia('(max-width: 980px)').matches) {
      // move under main image
      if (gallery.parentElement !== anchor.parentElement) {
        anchor.parentElement.insertBefore(gallery, anchor.nextSibling);
      }
    } else {
      // move back to right column (top)
      if (gallery.parentElement !== rightBox) {
   const contactBox = rightBox.querySelector('.rest-info-box'); // first card is contact
if (contactBox) contactBox.insertAdjacentElement('afterend', gallery);
else rightBox.appendChild(gallery);

      }
    }
  }

  window.addEventListener('resize', place);
  place();
})();
</script>
<script>
(function(){
  const anchor  = document.getElementById('mobile-menu-contact-anchor');
  const rightBox = document.querySelector('.right-box');

  const menuWrap = document.getElementById('menuWrap');
  const contactBox = document.getElementById('contactRestaurantBox');

  if (!anchor || !rightBox || !menuWrap || !contactBox) return;

  function place(){
    const isMobile = window.matchMedia('(max-width: 980px)').matches;

    if (isMobile) {
      // Move MENU then CONTACT right after the main image
      if (menuWrap.parentElement !== anchor.parentElement) {
        anchor.insertAdjacentElement('afterend', menuWrap);
        menuWrap.insertAdjacentElement('afterend', contactBox);
      } else {
        // same parent, just ensure order
        if (menuWrap.nextElementSibling !== contactBox) {
          menuWrap.insertAdjacentElement('afterend', contactBox);
        }
      }
    } else {
      // Move them back into the right column (menu first, then contact)
      if (menuWrap.parentElement !== rightBox) rightBox.prepend(menuWrap);
      if (contactBox.parentElement !== rightBox) menuWrap.insertAdjacentElement('afterend', contactBox);
    }
  }

  window.addEventListener('resize', place);
  place();
})();
</script>

</body>
</html>

