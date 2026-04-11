<?php ob_start();
include 'connect.php';
function toRoot($p){
  $p = trim((string)$p);
  if ($p === '') return '';
  if (preg_match('~^https?://~', $p)) return $p;
  return '/' . ltrim($p, '/');
}

// TEMP: show errors while testing (you can remove these 3 lines later)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Accept BOTH id and slug
$service_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$slug       = isset($_GET['slug']) ? trim($_GET['slug']) : '';

if ($service_id <= 0 && $slug === '') {
    die("Invalid service.");
}
$slugEsc = $conn->real_escape_string($slug);
/**
 * 1) BASIC SERVICE INFO + CATEGORIES + SOCIAL + MAP + HERO IMAGE
 */
$sql = "
    SELECT
        s.id,
        s.slug,
        s.business_id,
        s.name,
        s.description,
        s.contact_info,
        s.whatsapp,
        s.website_url,
        s.address,
        s.hours,
        s.image_url,              -- legacy main image
        s.facebook_url,
        s.instagram_url,
        s.tiktok_url,
        s.google_maps_url,
        (
            SELECT li.image_url
            FROM local_service_images li
            WHERE li.service_id = s.id
              AND li.image_role = 'hero'
            ORDER BY li.sort_order ASC, li.id ASC
            LIMIT 1
        ) AS hero_image,
        b.name   AS business_name,
        b.status AS business_status,
        GROUP_CONCAT(c.id ORDER BY c.parent_id ASC SEPARATOR ',')        AS cat_ids,
        GROUP_CONCAT(c.parent_id ORDER BY c.parent_id ASC SEPARATOR ',') AS parent_ids,
        GROUP_CONCAT(c.name ORDER BY c.parent_id ASC SEPARATOR ', ')     AS cat_names
    FROM local_services s
    LEFT JOIN service_category_links scl ON s.id = scl.service_id
    LEFT JOIN service_categories c       ON scl.category_id = c.id
    LEFT JOIN businesses b               ON s.business_id = b.id
   WHERE 
(
  (s.id = {$service_id} AND {$service_id} > 0)
  OR
  (s.slug = '{$slugEsc}' AND '{$slugEsc}' <> '')
)
    AND (b.id IS NULL OR b.status = 'active')
    GROUP BY s.id
    LIMIT 1
";

$res = $conn->query($sql);
$service = $res && $res->num_rows > 0 ? $res->fetch_assoc() : null;
if ($service && isset($_GET['id']) && !isset($_GET['slug']) && !empty($service['slug'])) {
    header("Location: /services/" . $service['slug'], true, 301);
    exit;
}

// Redirect old ID URLs to slug version
if ($service && $service_id > 0 && !empty($service['slug'])) {
    $canonical = "/services/" . $service['slug'];
    if (!str_contains($_SERVER['REQUEST_URI'], $service['slug'])) {
        header("Location: $canonical", true, 301);
        exit;
    }
}


if (!$service) {
    die("Service not found or inactive.");
}
$service_id = (int)$service['id'];

// ===== WhatsApp bubble: on detail page use the business WhatsApp (or hide if none) =====
$PAGE_WA = $service['whatsapp'] ?? '';
$PAGE_WA_TEXT = "Hola 👋 Vi tu servicio en CostaRicaCaribbean.com y necesito este servicio.";
$PAGE_WA_ENTITY_TYPE = 'service';
$PAGE_WA_ENTITY_ID = (int)$service_id;
$PAGE_WA_ACTION = 'bubble';
include __DIR__ . '/includes/whatsapp_bubble.php';


// IMPORTANT: when using slug routes, id in URL is 0.
// overwrite $service_id with the real DB id
$service_id = (int)$service['id'];
$business_id = (int)($service['business_id'] ?? 0);

$serviceName = $service['name'];
$business_id   = (int)($service['business_id'] ?? 0);
$businessName  = $service['business_name'] ?? '';
// Build cat list for badges
$catList = [];
if (!empty($service['cat_names'])) {
    $catList = explode(', ', $service['cat_names']);
}

/**
 * 2) PRIMARY CATEGORY (for meta / breadcrumb if needed)
 */
$mainCategoryName = "";
$mainCategoryID   = 0;
$categoryIDs = [];
$parentIDs   = [];

if (!empty($service['cat_ids'])) {
    $categoryIDs = array_map('intval', explode(',', $service['cat_ids']));
}
if (!empty($service['parent_ids'])) {
    $parentIDs = array_map(function($v){
        $v = trim($v);
        return $v === '' ? 0 : (int)$v;
    }, explode(',', $service['parent_ids']));
}

$len = min(count($categoryIDs), count($parentIDs));

// Try first subcategory (parent_id > 0)
for ($i = 0; $i < $len; $i++) {
    if ($parentIDs[$i] > 0) {
        $subcatID = $categoryIDs[$i];
        $pid      = $parentIDs[$i];

        $resP = $conn->query("SELECT name FROM service_categories WHERE id = {$pid} LIMIT 1");
        if ($resP && $rowP = $resP->fetch_assoc()) {
            $mainCategoryName = $rowP['name'];
            $mainCategoryID   = $pid;
        }
        break;
    }
}

// If no subcategory, use first category as main
if ($mainCategoryName === "" && $len > 0) {
    $cid = $categoryIDs[0];
    $resM = $conn->query("SELECT name FROM service_categories WHERE id = {$cid} LIMIT 1");
    if ($resM && $rowM = $resM->fetch_assoc()) {
        $mainCategoryName = $rowM['name'];
        $mainCategoryID   = $cid;
    }
}

/**
 * 3) OPTIONAL: DETAIL CONTENT (paragraphs, map_url fallback)
 */
$detail = null;
if ($conn->query("SHOW TABLES LIKE 'local_service_details'")->num_rows > 0) {
    $detailSql = "
        SELECT paragraph1, paragraph2
        FROM local_service_details
        WHERE service_id = {$service_id}
        LIMIT 1
    ";
    $detailRes = $conn->query($detailSql);
    $detail = ($detailRes && $detailRes->num_rows > 0)
        ? $detailRes->fetch_assoc()
        : null;
}


/**
 * 4) BEACHES
 */
$beachList = [];
if ($conn->query("SHOW TABLES LIKE 'service_beach_links'")->num_rows > 0) {
    $bSql = "
        SELECT b.name
        FROM service_beach_links bl
        JOIN beaches b ON bl.beach_id = b.id
        WHERE bl.service_id = {$service_id}
        ORDER BY b.name
    ";
    if ($bRes = $conn->query($bSql)) {
        while ($bRow = $bRes->fetch_assoc()) {
            $beachList[] = $bRow['name'];
        }
    }
}

// helper: whatsapp url
function cv_whatsapp_link($number) {
    $clean = preg_replace('/\D+/', '', $number ?? '');
    if ($clean === '') return '';
    return 'https://wa.me/' . $clean;
}

$waLink   = $service['whatsapp'] ? cv_whatsapp_link($service['whatsapp']) : '';
$waNumber = preg_replace('/\D+/', '', $service['whatsapp'] ?? '50688902444');
$waMsg    = urlencode("Hi! I found your service '{$serviceName}' on CostaRicaCaribbean.com and I’d like more information.");

// HERO image: hero_image from images table, then legacy image_url, then default
$heroFromTable   = trim($service['hero_image'] ?? '');
$legacyImageFile = trim($service['image_url'] ?? '');

if ($heroFromTable !== '') {
    // already absolute URL
    if (preg_match('~^https?://~i', $heroFromTable)) {
        $heroImage = $heroFromTable;
    }
    // already a rooted/relative path
    elseif (strpos($heroFromTable, 'uploads/') === 0 || strpos($heroFromTable, 'images/') === 0) {
        $heroImage = $heroFromTable;
    }
    // filename only
    else {
        $heroImage = 'uploads/services/' . $heroFromTable;
    }
}
elseif ($legacyImageFile !== '') {
    if (preg_match('~^https?://~i', $legacyImageFile)) $heroImage = $legacyImageFile;
    elseif (strpos($legacyImageFile, 'uploads/') === 0 || strpos($legacyImageFile, 'images/') === 0) $heroImage = $legacyImageFile;
    else $heroImage = 'uploads/services/' . $legacyImageFile;
}
else {
    $heroImage = 'images/hero_services_lg.jpg';
}

/**
 * 5) REVIEWS
 */
$reviewSuccess = isset($_GET['review']) && $_GET['review'] === 'success';

// Stats
$reviewSql = "
    SELECT
        AVG(rating) AS avg_rating,
        COUNT(*)    AS review_count
    FROM reviews
    WHERE entity_type = 'service'
      AND entity_id   = {$service_id}
      AND status      = 'approved'
";
$reviewStatsRes = $conn->query($reviewSql);
$avgRating  = 0;
$reviewCount = 0;
if ($reviewStatsRes && $rowR = $reviewStatsRes->fetch_assoc()) {
    $avgRating   = $rowR['avg_rating'] ? round($rowR['avg_rating'], 1) : 0;
    $reviewCount = (int)($rowR['review_count'] ?? 0);
}

// List
$reviews = [];
$reviewsSql = "
    SELECT name, rating, comment, created_at
    FROM reviews
    WHERE entity_type = 'service'
      AND entity_id   = {$service_id}
      AND status      = 'approved'
    ORDER BY created_at DESC
    LIMIT 50
";
$reviewsRes = $conn->query($reviewsSql);
if ($reviewsRes && $reviewsRes->num_rows > 0) {
    while ($rw = $reviewsRes->fetch_assoc()) {
        $reviews[] = $rw;
    }
}

/**
 * 6) GALLERY FROM local_service_images
 *    hero + gallery images for lightbox
 */
$gallery = [];

// hero as first
$gallery[] = [
    'src'     => $heroImage,
    'caption' => $serviceName
];

function cv_img_src($src) {
    $src = trim($src ?? '');
    if ($src === '') return '';

    // if already full URL or already rooted path, keep it
    if (preg_match('~^https?://~', $src)) return $src;
    if (strpos($src, 'uploads/') === 0) return $src;
    if (strpos($src, 'images/') === 0) return $src;

    // otherwise, assume it's a filename in uploads/services
    return 'uploads/services/' . $src;
}

$gallerySql = "
    SELECT image_url, caption, image_role
    FROM local_service_images
    WHERE service_id = {$service_id}
    ORDER BY sort_order ASC, id ASC
";

if ($gRes = $conn->query($gallerySql)) {
    while ($gRow = $gRes->fetch_assoc()) {
        if (!empty($gRow['image_url'])) {
            $full = cv_img_src($gRow['image_url']);

            // avoid duplicating hero if same file
            if ($full === $heroImage && $gRow['image_role'] === 'hero') {
                continue;
            }

            $gallery[] = [
                'src'     => $full,
                'caption' => $gRow['caption'] ?? ''
            ];
        }
    }
}


/**
 * 7) MORE SERVICES FROM SAME BUSINESS
 */
$moreServices = [];

if ($business_id > 0) {
    $sqlMore = "
        SELECT 
            s.id,
            s.name,
            s.description,
            s.image_url,
            b.name AS business_name
        FROM local_services s
        LEFT JOIN businesses b ON b.id = s.business_id
        WHERE s.business_id = {$business_id}
          AND s.id <> {$service_id}
        ORDER BY s.name ASC
    ";

    if ($resMore = $conn->query($sqlMore)) {
        if ($resMore->num_rows > 0) {
            while ($m = $resMore->fetch_assoc()) {

                $srvId = (int)$m['id'];

                // Buscar hero o primera imagen en local_service_images
                $imgCardRes = $conn->query("
                    SELECT image_url, image_role
                    FROM local_service_images
                    WHERE service_id = {$srvId}
                    ORDER BY 
                        CASE WHEN image_role = 'hero' THEN 0 ELSE 1 END,
                        sort_order ASC,
                        id ASC
                    LIMIT 1
                ");

                $thumbSrc = '';

                if ($imgCardRes && $imgCardRes->num_rows) {
                    $imgCardRow = $imgCardRes->fetch_assoc();
                    $thumbSrc = trim($imgCardRow['image_url'] ?? '');
                    if ($thumbSrc !== '') {
                        // normalizar ruta
                        if (!preg_match('~^https?://~', $thumbSrc)
                            && strpos($thumbSrc, 'uploads/') !== 0
                            && strpos($thumbSrc, 'images/') !== 0
                        ) {
                            $thumbSrc = 'uploads/services/' . $thumbSrc;
                        }
                    }
                }

                // Fallback: usar el image_url viejo del servicio
                if ($thumbSrc === '' && !empty($m['image_url'])) {
                    $tmp = trim($m['image_url']);
                    if (preg_match('~^https?://~', $tmp)
                        || strpos($tmp, 'uploads/') === 0
                        || strpos($tmp, 'images/') === 0
                    ) {
                        $thumbSrc = $tmp;
                    } else {
                        $thumbSrc = 'uploads/services/' . $tmp;
                    }
                }

                // Fallback final: placeholder
                if ($thumbSrc === '') {
                    $thumbSrc = 'images/placeholder3.jpg';
                }

                $m['thumb_image'] = $thumbSrc;
                $moreServices[]   = $m;
            }
        }
    }
}

// --------------------
// MAP: keep TWO urls
// --------------------
$mapEmbedUrl = '';
$mapOpenUrl  = '';

if (!empty($service['google_maps_url'])) {
    $rawMap = trim($service['google_maps_url']);

    // If it's already an embed link, use it for iframe
    if (strpos($rawMap, 'google.com/maps/embed') !== false) {
        $mapEmbedUrl = $rawMap;
    } else {
        // Otherwise treat it as the "open in maps" link (maps.app.goo.gl or google.com/maps/place...)
        $mapOpenUrl = $rawMap;
    }
}

// If we don't have an open-url, build a safe fallback using address (works everywhere)
if ($mapOpenUrl === '' && !empty($service['address'])) {
    $mapOpenUrl = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($service['address']);
}


// =======================
// SEO / META / OG (CLEAN)
// =======================

require_once __DIR__ . '/includes/seo_helpers.php';

$seoTitle = "{$serviceName} | Local Service | Costa Rica Caribbean";

// Description priority
$seoDesc = '';
if (!empty($detail['paragraph1'])) $seoDesc = $detail['paragraph1'];
elseif (!empty($service['description'])) $seoDesc = $service['description'];
else $seoDesc = "Local service in the Costa Rica South Caribbean. Find contact info, location, and details on CostaRicaCaribbean.com.";

$seoDesc = trim(preg_replace('/\s+/', ' ', strip_tags($seoDesc)));
if (mb_strlen($seoDesc) > 160) $seoDesc = mb_substr($seoDesc, 0, 157) . '...';

$canonical = cv_canonical('services/' . ($service['slug'] ?? ''));

$ogType  = 'website';
// default logo fallback
$defaultOG = '/images/1.png';

$ogImage = $heroImage ?? '';

if ($ogImage === '') {
    $ogImage = $defaultOG;
}

// if webp, optionally fallback to logo (WhatsApp safer)
if (preg_match('~\.webp(\?.*)?$~i', $ogImage)) {
    $ogImage = $defaultOG;
}

// make absolute
$ogImage = cv_absolute($ogImage);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <base href="/" />
    <meta charset="UTF-8">
 <?php
// --- FINAL SEO OUTPUT (NO seo.php) ---

$seoTitle = trim((string)$seoTitle);
$seoDesc  = trim(preg_replace('/\s+/', ' ', strip_tags((string)$seoDesc)));

if ($seoTitle === '') $seoTitle = 'Local Services | Costa Rica Caribbean';
if ($seoDesc === '')  $seoDesc  = 'Find trusted local services in the Caribbean side of Costa Rica.';

if (mb_strlen($seoDesc) > 160) $seoDesc = mb_substr($seoDesc, 0, 157) . '...';

$canonical = $canonical ?: cv_canonical('services/' . ($service['slug'] ?? ''));

$ogImage = $ogImage ?: cv_absolute('/images/og-default.jpg');

// Force https (helps WhatsApp/Facebook)
$canonical = preg_replace('~^http://~i', 'https://', $canonical);
$ogImage   = preg_replace('~^http://~i', 'https://', $ogImage);

$ogType = $ogType ?: 'article'; // better for detail pages than website
?>
<title><?= htmlspecialchars($seoTitle, ENT_QUOTES, 'UTF-8') ?></title>
<meta name="description" content="<?= htmlspecialchars($seoDesc, ENT_QUOTES, 'UTF-8') ?>">
<link rel="canonical" href="<?= htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8') ?>">
<meta name="robots" content="index,follow">

<meta property="og:site_name" content="CostaRicaCaribbean.com">
<meta property="og:type" content="<?= htmlspecialchars($ogType, ENT_QUOTES, 'UTF-8') ?>">
<meta property="og:title" content="<?= htmlspecialchars($seoTitle, ENT_QUOTES, 'UTF-8') ?>">
<meta property="og:description" content="<?= htmlspecialchars($seoDesc, ENT_QUOTES, 'UTF-8') ?>">
<meta property="og:url" content="<?= htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8') ?>">
<meta property="og:image" content="<?= htmlspecialchars($ogImage, ENT_QUOTES, 'UTF-8') ?>">
<meta property="og:image:secure_url" content="<?= htmlspecialchars($ogImage, ENT_QUOTES, 'UTF-8') ?>">
<meta property="og:image:alt" content="<?= htmlspecialchars($serviceName ?: $seoTitle, ENT_QUOTES, 'UTF-8') ?>">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= htmlspecialchars($seoTitle, ENT_QUOTES, 'UTF-8') ?>">
<meta name="twitter:description" content="<?= htmlspecialchars($seoDesc, ENT_QUOTES, 'UTF-8') ?>">
<meta name="twitter:image" content="<?= htmlspecialchars($ogImage, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
      <!-- Google Tag Manager -->
  <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
  new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
  j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
  'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
  })(window,document,'script','dataLayer','GTM-5WJG29X8');</script>



<meta name="robots" content="index,follow">




    <!-- existing CSS stack -->
  
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="stylesheet" href="/styleblog.css">
<link rel="stylesheet" href="/css/plugins.css">
<link rel="stylesheet" href="/css/style.css">
<link rel="stylesheet" href="/css/orange.css">
<link href="/css/newcss.css" rel="stylesheet">
<link href="css/search.css" rel="stylesheet" type="text/css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="manifest" href="/site.webmanifest">
    <style>
        :root {
            --green: #007b5e;
            --green-dark: #005c48;
            --bg: #f3f5f4;
        }
        body {
            margin: 0;
            background: var(--bg);
            color: #222;
        }
        html { font-size: 15px; }
        a { text-decoration: none; }

        /* HERO (same style as activity template) */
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
          top: 42%;
          left: 50%;
          transform: translate(-50%, -50%);
          z-index: 2;
          color: #fff;
          font-size: 3rem;
          font-weight: 900;
          text-align: center;
          text-shadow:
            -3px -3px 0 #000,
             3px -3px 0 #000,
            -3px  3px 0 #000,
             3px  3px 0 #000;
        }
        .hero-subtitle {
          position: absolute;
          top: calc(42% + 60px);
          left: 50%;
          transform: translateX(-50%);
          z-index: 2;
          color: #fff;
          text-align: center;
          max-width: 750px;
          font-size: 1.0rem;
        }
        .hero-rating {
            position: absolute;
            top: calc(42% + 105px);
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
        .back-link {
          position: absolute;
          bottom: 18px;
          left: 50%;
          transform: translateX(-50%);
          z-index: 2;
          color: #fff;
          background: rgba(0,0,0,0.35);
          padding: 5px 14px;
          border-radius: 999px;
          font-size: 0.85rem;
        }
        .back-link:hover { background: rgba(0,0,0,0.6); }

        @media (max-width: 768px) {
          .hero { height: 260px; }
          .hero-title { font-size: 2.2rem; }
          .hero-subtitle { font-size: 0.9rem; top: calc(42% + 50px); }
          .hero-rating { top: calc(42% + 90px); }
        }

        /* MAIN LAYOUT (same grid logic) */
        .detail-wrap {
            max-width: 1100px;
            margin: 30px auto 40px;
            padding: 0 15px;
            display: grid;
            grid-template-columns: 3fr 2fr;
            gap: 25px;
            align-items: flex-start;
        }
        @media (max-width: 980px) {
            .detail-wrap { grid-template-columns: 1fr; }
        }

        .left-box {
            display: flex;
            flex-direction: column;
            gap: 22px;
        }
        .gallery-main {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 12px 28px rgba(0,0,0,0.04);
        }
        .gallery-main img {
            width: 100%;
            display: block;
            object-fit: cover;
            max-height: 400px;
        }
        .details-box {
            background: #fff;
            border-radius: 16px;
            padding: 18px 20px 20px;
            box-shadow: 0 12px 28px rgba(0,0,0,0.04);
        }
        .details-box h2,
        .details-box h3 {
            margin-top: 0;
        }
        .details-box p {
            line-height: 1.6;
            color: #555;
            font-size: 0.98rem;
        }
        .meta-line p {
            margin: 4px 0;
            font-size: 0.9rem;
            color: #555;
        }

        /* social block (same style as activity) */
        .activity-social {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 14px;
            margin-top: 6px;
        }
        .activity-social a {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.9rem;
            color: var(--green);
        }
        .activity-social a i {
            font-size: 1rem;
        }
        .activity-social a:hover {
            text-decoration: underline;
        }

        /* gallery block + lightbox */
        .gallery-block {
            background: #fff;
            border-radius: 16px;
            padding: 16px 16px 20px;
            box-shadow: 0 12px 28px rgba(0,0,0,0.04);
            margin-top: 10px;
        }
        .gallery-title {
            font-weight: 700;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 12px;
            margin-top: 12px;
        }
        .gallery-item {
            position: relative;
            border-radius: 10px;
            overflow: hidden;
            cursor: pointer;
        }
        .gallery-item img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            display: block;
            transition: transform 0.2s ease;
        }
        .gallery-item:hover img { transform: scale(1.03); }
        .gallery-caption {
            position: absolute;
            bottom: 6px;
            left: 6px;
            right: 6px;
            background: rgba(0,0,0,0.45);
            color: #fff;
            font-size: 0.65rem;
            padding: 2px 6px;
            border-radius: 8px;
        }
        @media (max-width: 768px) {
            .gallery-item img { height: 140px; }
        }

        .img-lightbox {
          display: none;
          position: fixed;
          z-index: 2000;
          inset: 0;
          background: rgba(0,0,0,0.85);
          text-align: center;
        }
        .img-lightbox-content {
          max-width: 90%;
          max-height: 85%;
          margin-top: 4rem;
          border-radius: 10px;
          box-shadow: 0 14px 40px rgba(0,0,0,0.4);
        }
        .img-lightbox-caption {
          margin-top: 12px;
          color: #fff;
          font-size: 0.9rem;
        }
        .img-lightbox-close {
          position: absolute;
          top: 18px;
          right: 30px;
          color: #fff;
          font-size: 2.5rem;
          cursor: pointer;
        }
        .img-lightbox-prev,
        .img-lightbox-next {
          position: absolute;
          top: 50%;
          transform: translateY(-50%);
          color: #fff;
          font-size: 2.2rem;
          padding: 10px 14px;
          cursor: pointer;
          user-select: none;
        }
        .img-lightbox-prev { left: 20px; }
        .img-lightbox-next { right: 20px; }
        @media (max-width: 600px) {
          .img-lightbox-content {
            max-width: 94%;
            max-height: 70%;
          }
        }

        /* RIGHT COLUMN: CONTACT CARD */
        .right-box {
            position: sticky;
            top: 90px;
            height: max-content;
        }
        @media (max-width: 980px) {
            .right-box { position: static; }
        }
        .book-box {
            background: #fff;
            border-radius: 16px;
            padding: 18px 20px 22px;
            box-shadow: 0 12px 28px rgba(0,0,0,0.04);
            font-size: 0.95rem;
        }
        .book-box h2 {
            margin-top: 0;
            margin-bottom: 10px;
        }
        .book-box p {
            margin: 0 0 8px;
            color: #555;
        }
        .sidebar-row {
            margin-bottom: 8px;
            word-break: break-word;
        }
        .sidebar-row i {
            margin-right: 6px;
            color: #00897b;
        }
        .sidebar-actions {
            margin-top: 12px;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .sidebar-btn {
            font-size: 0.9rem;
            border-radius: 999px;
            padding: 7px 13px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .sidebar-btn-wa {
            background: #25D366;
            color: #fff;
        }
        .sidebar-btn-call {
            background: #e3f2fd;
            color: #1565c0;
        }
        .sidebar-btn-site {
            background: #fff3e0;
            color: #e65100;
        }
        .sidebar-btn-map {
            background: #f3e5f5;
            color: #6a1b9a;
        }

        /* Reviews */
        .review-box {
          margin: 12px 0;
          background: #fafafa;
          border-radius: 10px;
          padding: 12px 15px;
          box-shadow: 0 2px 6px rgba(0,0,0,0.06);
        }
        .review-rating {
          font-size: 1.1rem;
          margin-bottom: 3px;
        }
        .review-item-name {
            font-weight: 600;
            font-size: 0.95rem;
        }
        .review-item-meta {
            font-size: 0.8rem;
            color: #777;
        }
        .review-item-comment {
            margin-top: 4px;
            font-size: 0.93rem;
        }
        /* More services from same company (reuse activity card style) */
        .more-activities-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 14px;
            margin-top: 10px;
        }
        .more-activity-item {
            display: flex;
            gap: 10px;
            background: #fafafa;
            border-radius: 12px;
            overflow: hidden;
            text-decoration: none;
            color: #222;
            border: 1px solid #eee;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .more-activity-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0,0,0,0.08);
        }
        .more-activity-img img {
            width: 110px;
            height: 90px;
            object-fit: cover;
            display: block;
        }
        .more-activity-text {
            padding: 8px 10px 8px 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .more-activity-title {
            font-weight: 600;
            margin-bottom: 4px;
            font-size: 0.95rem;
        }
        .more-activity-cat {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #888;
            margin-bottom: 4px;
        }
        .more-activity-meta span {
            font-size: 0.8rem;
            margin-right: 8px;
            color: #555;
        }

        /* footer + whatsapp float (same as activity) */
        .footer {
          background: #000;
          border-top: 3px solid #00d68f;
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
        .footer-section h4 { font-size: 1.5rem; margin-bottom: 10px; color: #00ffb3; letter-spacing: 1px; }
        .footer-section p,
        .footer-section a { color: #ddd; text-decoration: none; font-size: 0.95rem; }
        .footer-section a:hover { color: #00d68f; }
        .social { display: flex; gap: 22px; justify-content: center; }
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
        .social-icon:hover { background: #00d68f; color: #000; transform: scale(1.15); box-shadow: 0 0 12px #00d68f; }
        .legal { font-size: 0.9rem; color: #aaa; }
        .legal a { color: #00d68f; }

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
        .whatsapp-float:hover { transform: scale(1.15); background-color: #1ebe5d; box-shadow: 0 0 15px #25D366; }
        .whatsapp-float i { line-height: 60px; }
        @media (max-width: 768px) {
          .whatsapp-float { width: 52px; height: 52px; font-size: 1.7rem; bottom: 18px; right: 18px; }
          .whatsapp-float i { line-height: 52px; }
        }

        /* NAVBAR mobile tweaks */
        @media (max-width: 768px) {
          .navbar { padding: 12px 16px !important; }
          .navbar-brand img {
            max-height: 80px !important;
            width: auto;
          }
          .navbar-toggler {
            width: 48px !important;
            height: 38px !important;
            border: none !important;
          }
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
          .navbar-nav .nav-link:hover {
            color: #ef6c00 !important;
          }
          .side-menu { padding-top: 90px !important; }
          .side-nav .nav-link {
            font-size: 1.4rem !important;
            font-weight: 600 !important;
            padding: 14px 0 !important;
            color: #fff !important;
          }
          .side-nav .nav-link:hover {
            color: #ef6c00 !important;
          }
          .side-nav .nav-item { margin-bottom: 10px; }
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
<?php if ($reviewSuccess): ?>
  <div style="max-width:1180px;margin:10px auto 0;padding:0 20px;">
    <div class="alert alert-success">
      ✅ Thank you! Your review was submitted and is pending approval.
    </div>
  </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/navbar.php'; ?>

<!-- HERO -->
<?php
$heroesInt = $avgRating ? round($avgRating) : 0;
$subtitleParts = [];
if (!empty($beachList))  $subtitleParts[] = implode(' · ', $beachList);
if (!empty($mainCategoryName)) $subtitleParts[] = $mainCategoryName;
$heroSubtitle = !empty($subtitleParts)
    ? implode(' • ', $subtitleParts)
    : (!empty($service['address']) ? $service['address'] : 'Local service in the Costa Rica South Caribbean.');
?>
<div class="hero">
    <img src="<?php echo htmlspecialchars(toRoot($heroImage)); ?>" alt="<?php echo htmlspecialchars($serviceName); ?>">
    <h1 class="hero-title"><?php echo htmlspecialchars($serviceName); ?></h1>

    <p class="hero-subtitle">
        <?php echo htmlspecialchars($heroSubtitle); ?>
    </p>

    <div class="hero-rating">
        <?php if ($reviewCount > 0): ?>
            <span class="stars">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <?php echo ($i <= $heroesInt) ? "⭐" : "☆"; ?>
                <?php endfor; ?>
            </span>
            <span><?php echo $avgRating; ?>/5 (<?php echo $reviewCount; ?>)</span>
            <button type="button"
                    class="btn btn-sm btn-light"
                    style="margin-left:6px;padding:2px 10px;border-radius:999px;font-size:0.8rem;"
                    data-toggle="modal"
                    data-target="#reviewModal">
                Write a review
            </button>
        <?php else: ?>
            <span class="no-reviews">No reviews yet</span>
            <button type="button"
                    class="btn btn-sm btn-light"
                    style="margin-left:6px;padding:2px 10px;border-radius:999px;font-size:0.8rem;"
                    data-toggle="modal"
                    data-target="#reviewModal">
                Be the first to review
            </button>
        <?php endif; ?>
    </div>

    <a href="/services.php" class="back-link">← Back to Services</a>
</div>

<!-- MAIN DETAIL + CONTACT -->
<div class="detail-wrap">
 <!-- GALLERY (shared layout logic) -->
   <!-- LEFT -->
    <div class="left-box">

        <!-- Big hero image -->
        <div class="gallery-main">
            <img src="<?php echo htmlspecialchars(toRoot($heroImage)); ?>" alt="<?php echo htmlspecialchars($serviceName); ?>">
        </div>
<div id="gallery-mobile-anchor"></div>
        <!-- Details -->
        <div class="details-box">
            <div style="margin-bottom:15px;">
                <button type="button"
                        class="btn btn-outline-primary btn-sm"
                        data-toggle="modal"
                        data-target="#reviewModal">
                    ⭐ Write a Review
                </button>
            </div>

            <h3>About this service</h3>

            <?php if ($detail && (!empty($detail['paragraph1']) || !empty($detail['paragraph2']))): ?>
                <?php if (!empty($detail['paragraph1'])): ?>
                    <p><?php echo nl2br(htmlspecialchars($detail['paragraph1'])); ?></p>
                <?php endif; ?>
                <?php if (!empty($detail['paragraph2'])): ?>
                    <p><?php echo nl2br(htmlspecialchars($detail['paragraph2'])); ?></p>
                <?php endif; ?>
            <?php elseif (!empty($service['description'])): ?>
                <p><?php echo nl2br(htmlspecialchars($service['description'])); ?></p>
            <?php else: ?>
                <p>Details coming soon.</p>
            <?php endif; ?>

            <div class="meta-line">
                <?php if (!empty($mainCategoryName)): ?>
                    <p><strong>Category:</strong> <?php echo htmlspecialchars($mainCategoryName); ?></p>
                <?php endif; ?>
                <?php if (!empty($beachList)): ?>
                    <p><strong>Beach area:</strong> <?php echo htmlspecialchars(implode(' · ', $beachList)); ?></p>
                <?php endif; ?>
                <?php if (!empty($service['hours'])): ?>
                    <p><i class="fa-regular fa-clock"></i> <?php echo htmlspecialchars($service['hours']); ?></p>
                <?php endif; ?>
                <?php if (!empty($service['address'])): ?>
                    <p><i class="fa-solid fa-location-dot"></i> <?php echo htmlspecialchars($service['address']); ?></p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Social + online presence -->
        <?php if (
            !empty($service['website_url']) ||
            !empty($service['instagram_url']) ||
            !empty($service['facebook_url']) ||
            !empty($service['tiktok_url']) ||
            !empty($service['whatsapp'])
        ): ?>
            <div class="details-box">
                <h3>Find this business online</h3>
                <div class="activity-social">
                    <?php if (!empty($service['website_url'])): ?>
                        <a href="<?php echo htmlspecialchars($service['website_url']); ?>" target="_blank" rel="noopener">
                            <i class="fa-solid fa-globe"></i> Website
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($service['instagram_url'])): ?>
                        <a href="<?php echo htmlspecialchars($service['instagram_url']); ?>" target="_blank" rel="noopener">
                            <i class="fa-brands fa-instagram"></i> Instagram
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($service['facebook_url'])): ?>
                        <a href="<?php echo htmlspecialchars($service['facebook_url']); ?>" target="_blank" rel="noopener">
                            <i class="fa-brands fa-facebook"></i> Facebook
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($service['tiktok_url'])): ?>
                        <a href="<?php echo htmlspecialchars($service['tiktok_url']); ?>" target="_blank" rel="noopener">
                            <i class="fa-brands fa-tiktok"></i> TikTok
                        </a>
                    <?php endif; ?>

               <?php if (!empty($service['whatsapp'])): ?>
  <a href="/track/whatsapp.php?type=service&id=<?php echo (int)$service_id; ?>&action=contact"
     target="_blank" rel="noopener"
     class="sidebar-btn sidebar-btn-wa">
    <i class="fa-brands fa-whatsapp"></i> WhatsApp
  </a>
<?php endif; ?>

                </div>
            </div>
        <?php endif; ?>

        <!-- Location map (embedded) -->
<?php if (!empty($mapEmbedUrl) || !empty($mapOpenUrl)): ?>
  <div class="details-box" id="map">
    <h3>Location</h3>
    <p style="font-size:0.9rem;color:#555;">
      Approximate location or meeting point for this service.
    </p>

    <?php if (!empty($mapEmbedUrl)): ?>
      <div style="border-radius:12px;overflow:hidden;margin-bottom:10px;">
        <iframe
          src="<?php echo htmlspecialchars($mapEmbedUrl); ?>"
          width="100%" height="260"
          style="border:0;" allowfullscreen="" loading="lazy"
          referrerpolicy="no-referrer-when-downgrade">
        </iframe>
      </div>
    <?php endif; ?>

    
  </div>
<?php endif; ?>

    <!-- Reviews list -->
        <div class="details-box" id="reviews">
            <h3>⭐ Reviews</h3>
            <?php if (empty($reviews)): ?>
                <p>No reviews yet. Be the first to leave one!</p>
            <?php else: ?>
                <?php foreach ($reviews as $rev): ?>
                    <?php
                        $rStars = (int)$rev['rating'];
                        $rName  = $rev['name'] ?: 'Anonymous';
                        $rDate  = !empty($rev['created_at'])
                            ? date('M j, Y', strtotime($rev['created_at']))
                            : '';
                    ?>
                    <div class="review-box">
                        <div class="review-rating">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <?php echo ($i <= $rStars) ? "⭐" : "☆"; ?>
                            <?php endfor; ?>
                        </div>
                        <div class="review-item-name">
                            <?php echo htmlspecialchars($rName); ?>
                        </div>
                        <?php if ($rDate): ?>
                            <div class="review-item-meta">
                                <?php echo htmlspecialchars($rDate); ?>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($rev['comment'])): ?>
                            <div class="review-item-comment">
                                <?php echo nl2br(htmlspecialchars($rev['comment'])); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
                <!-- More services from same company -->
        <?php if (!empty($moreServices)): ?>
            <div class="details-box">
                <h3>More services from this company</h3>
                <p style="font-size:0.9rem;color:#555;margin-bottom:10px;">
                    Other services offered by the same business in the Caribbean.
                </p>

                <div class="more-activities-grid">
                    <?php foreach ($moreServices as $s): ?>
                        <a class="more-activity-item"
                           href="service_detail.php?id=<?php echo (int)$s['id']; ?>">
                            <div class="more-activity-img">
                                <img src="<?php echo htmlspecialchars(toRoot($s['thumb_image'])); ?>"
                                     alt="<?php echo htmlspecialchars($s['name']); ?>"
                                     onerror="this.onerror=null;this.src='/images/placeholder3.jpg';
;">
                            </div>
                            <div class="more-activity-text">
                                <div class="more-activity-title">
                                    <?php echo htmlspecialchars($s['name']); ?>
                                </div>

                                <?php if (!empty($s['business_name'])): ?>
                                    <div class="more-activity-cat">
                                        <?php echo htmlspecialchars($s['business_name']); ?>
                                    </div>
                                <?php endif; ?>

                                <div class="more-activity-meta">
                                    <?php if (!empty($s['description'])): ?>
                                        <span>
                                            <?php echo htmlspecialchars(mb_strimwidth($s['description'], 0, 70, '...')); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        
        
    </div>

    <!-- RIGHT: CONTACT CARD -->
    <div class="right-box">
        
        <div class="book-box">
  <h3>Contact this Service</h3>
  <p>Get in touch directly to ask about prices, availability, or emergency help.</p>

  <?php if (!empty($service['address'])): ?>
    <div class="sidebar-row">
      <i class="fa-solid fa-location-dot"></i>
      <?php echo htmlspecialchars($service['address']); ?>
    </div>
  <?php endif; ?>

  <?php if (!empty($service['hours'])): ?>
    <div class="sidebar-row">
      <i class="fa-regular fa-clock"></i>
      <?php echo htmlspecialchars($service['hours']); ?>
    </div>
  <?php endif; ?>

  <?php if (!empty($service['contact_info'])): ?>
    <div class="sidebar-row">
      <i class="fa-solid fa-phone"></i>
      <?php echo htmlspecialchars($service['contact_info']); ?>
    </div>
  <?php endif; ?>

  <?php if (!empty($service['whatsapp'])): ?>
    <div class="sidebar-row">
      <i class="fa-brands fa-whatsapp"></i>
      <?php echo htmlspecialchars($service['whatsapp']); ?>
    </div>
  <?php endif; ?>

  <?php if (!empty($service['website_url'])): ?>
    <div class="sidebar-row">
      <i class="fa-solid fa-globe"></i>
      <?php echo htmlspecialchars($service['website_url']); ?>
    </div>
  <?php endif; ?>

  <div class="sidebar-actions">

    <?php if (!empty($service['whatsapp'])): ?>
      <a href="/track/whatsapp.php?type=service&id=<?php echo (int)$service_id; ?>&action=contact"
         class="sidebar-btn sidebar-btn-wa"
         onclick="trackWhatsApp(event,'service',<?php echo (int)$service_id; ?>,'contact')">
        <i class="fa-brands fa-whatsapp"></i> WhatsApp
      </a>
    <?php endif; ?>

    <?php if (!empty($service['contact_info'])): ?>
      <a href="tel:<?php echo preg_replace('/\D+/', '', $service['contact_info']); ?>"
         class="sidebar-btn sidebar-btn-call">
        <i class="fa-solid fa-phone"></i> Call
      </a>
    <?php endif; ?>

    <?php if (!empty($service['website_url'])): ?>
      <a href="<?php echo htmlspecialchars($service['website_url']); ?>"
         target="_blank"
         class="sidebar-btn sidebar-btn-site">
        <i class="fa-solid fa-globe"></i> Website
      </a>
    <?php endif; ?>

    <?php if (!empty($mapOpenUrl)): ?>
      <a href="#map" class="sidebar-btn sidebar-btn-map">
        <i class="fa-solid fa-map-location-dot"></i> Map
      </a>
    <?php endif; ?>

  </div>

  <p style="font-size:0.78rem;color:#777;margin-top:12px;">
    You won’t be charged on this website. Payment and appointments are arranged directly with the business.
  </p>
</div>
        
        
        <div class="gallery-block" id="serviceGalleryBlock">
    <div class="gallery-title">
        <i class="fa-regular fa-images"></i> More pictures
    </div>

    <div class="gallery-grid" id="serviceGallery">
        <?php if (!empty($gallery)): ?>
            <?php foreach ($gallery as $index => $g): ?>
                <div class="gallery-item">
                    <img src="<?php echo htmlspecialchars(toRoot($g['src'])); ?>"
                         alt="Service photo"
                         data-index="<?php echo (int)$index; ?>"
                         data-caption="<?php echo htmlspecialchars($g['caption'] ?? $serviceName); ?>">
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="gallery-item">
                <img src="<?php echo htmlspecialchars(toRoot($heroImage)); ?>"
                     alt="Service photo"
                     data-index="0"
                     data-caption="<?php echo htmlspecialchars($serviceName); ?>">
            </div>
        <?php endif; ?>
    </div>
</div>



    </div>
</div>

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

        <strong>General / General:</strong>
        <a href="mailto:hola@costaricacaribbean.com">hola@costaricacaribbean.com</a><br />
        <strong>Business & Partners / Socios:</strong>
        <a href="mailto:partners@costaricacaribbean.com">partners@costaricacaribbean.com</a><br />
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

<!-- REVIEW MODAL (same style as activity) -->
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
        <input type="hidden" name="entity_type" value="service">
        <input type="hidden" name="entity_id" value="<?php echo $service_id; ?>">
        <input type="hidden" name="redirect_url"
               value="service_detail.php?id=<?php echo $service_id; ?>&review=success#reviews">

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



<!-- LIGHTBOX -->
<div id="imgLightbox" class="img-lightbox">
  <span class="img-lightbox-close" id="lbClose">&times;</span>
  <img class="img-lightbox-content" id="lbImg" src="" alt="">
  <div class="img-lightbox-caption" id="lbCaption"></div>
  <span class="img-lightbox-prev" id="lbPrev">&#10094;</span>
  <span class="img-lightbox-next" id="lbNext">&#10095;</span>
</div>

<!-- scripts -->
<script src="/js/jquery-3.1.1.min.js"></script>
<script src="/js/popper.min.js"></script>
<script src="/js/bootstrap.min.js"></script>
<script src="/js/functions.js"></script>


<script>
// LIGHTBOX like in activities
(function() {
  const gallery = document.getElementById('serviceGallery');
  const lb = document.getElementById('imgLightbox');
  const lbImg = document.getElementById('lbImg');
  const lbCaption = document.getElementById('lbCaption');
  const lbClose = document.getElementById('lbClose');
  const lbPrev = document.getElementById('lbPrev');
  const lbNext = document.getElementById('lbNext');

  if (!gallery) return;

  const thumbs = Array.from(gallery.querySelectorAll('img[data-index]'));
  let currentIndex = 0;

  function openLightbox(index) {
    const img = thumbs[index];
    if (!img) return;
    currentIndex = index;
    lbImg.src = img.src;
    lbCaption.textContent = img.dataset.caption || '';
    lb.style.display = 'block';
  }

  function closeLightbox() {
    lb.style.display = 'none';
  }

  function showNext(delta) {
    const total = thumbs.length;
    currentIndex = (currentIndex + delta + total) % total;
    openLightbox(currentIndex);
  }

  thumbs.forEach(function(img) {
    img.addEventListener('click', function() {
      const idx = parseInt(this.dataset.index, 10) || 0;
      openLightbox(idx);
    });
  });

  lbClose.addEventListener('click', closeLightbox);
  lbPrev.addEventListener('click', function() { showNext(-1); });
  lbNext.addEventListener('click', function() { showNext(1); });

  lb.addEventListener('click', function(e) {
    if (e.target === lb) closeLightbox();
  });

  document.addEventListener('keydown', function(e) {
    if (lb.style.display === 'block') {
      if (e.key === 'Escape') closeLightbox();
      if (e.key === 'ArrowRight') showNext(1);
      if (e.key === 'ArrowLeft') showNext(-1);
    }
  });
})();
</script>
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
  const galleryBlock = document.getElementById('serviceGalleryBlock');
  const mobileAnchor = document.getElementById('gallery-mobile-anchor');
  const rightBox     = document.querySelector('.right-box');

  if (!galleryBlock || !mobileAnchor || !rightBox) return;

  function placeGallery(){
    if (window.matchMedia('(max-width: 980px)').matches) {
      // Mobile: move under hero image (before details/write review)
      if (galleryBlock.parentElement !== mobileAnchor.parentElement) {
        mobileAnchor.parentElement.insertBefore(galleryBlock, mobileAnchor.nextSibling);
      }
    } else {
      // Desktop: put back into right column above book-box
      if (galleryBlock.parentElement !== rightBox) {
        rightBox.insertBefore(galleryBlock, rightBox.firstChild);
      }
    }
  }

  window.addEventListener('resize', placeGallery);
  placeGallery();
})();
</script>

</body>
</html>
