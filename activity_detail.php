<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'connect.php';

$act_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$slug   = trim($_GET['slug'] ?? '');

if ($act_id <= 0 && $slug === '') {
    die("Activity not found.");
}
$slugEsc = $conn->real_escape_string($slug);
// Build clean WHERE clause (avoid SQL errors and weird OR logic)
if ($act_id > 0) {
    $where = "a.id = {$act_id}";
} else {
    $where = "a.slug = '{$slugEsc}'";
}
// =======================
// 1) LOAD MAIN ACTIVITY
// =======================
$sql = "
    SELECT 
        a.*,
        ac.name AS category_name,
        ac.short_description AS cat_desc,
        ac.main_image AS cat_image,

        b.name         AS business_name,
        b.status       AS business_status,
        b.whatsapp     AS business_whatsapp,
        b.display_name AS business_display_name,
        b.plan         AS business_plan,
        b.website      AS business_website,
        b.instagram    AS business_instagram,
        b.facebook     AS business_facebook,
        b.email        AS business_email,
        b.phone        AS business_phone

    FROM activities a
    LEFT JOIN activity_categories ac ON ac.id = a.category_id
    LEFT JOIN businesses b           ON b.id = a.business_id
WHERE {$where}


      AND a.is_active = 1
      AND (b.id IS NULL OR b.status = 'active')
    LIMIT 1
";
$res = $conn->query($sql);
if (!$res || !$res->num_rows) 
{
    http_response_code(404);
    die("This activity is not available at the moment.");
}
$row = $res->fetch_assoc();
$act_id = (int)$row['id'];



if (!empty($row['slug']) && isset($_GET['id']) && !isset($_GET['slug'])) {
    header("Location: /activities/" . $row['slug'], true, 301);
    exit;
}




// ===== WhatsApp bubble: on detail page use the BUSINESS WhatsApp (or hide if none) =====
$PAGE_WA = $row['business_whatsapp'] ?? '';
$PAGE_WA_TEXT = "Hola 👋 Vi tu actividad en CostaRicaCaribbean.com y quiero información sobre: " . ($row['title'] ?? '') . ".";
$PAGE_WA_ENTITY_TYPE = 'activity';
$PAGE_WA_ENTITY_ID = (int)$act_id;
$PAGE_WA_ACTION = 'bubble';
include __DIR__ . '/includes/whatsapp_bubble.php';



$title         = $row['title'];
$category_name = $row['category_name'] ?? '';
$category_desc = $row['cat_desc']      ?? '';
$category_id   = (int)($row['category_id'] ?? 0);
$business_name = $row['business_name'] ?? '';
$business_id   = (int)($row['business_id'] ?? 0);

$price           = (float)$row['price'];
$currency        = $row['currency'] ?: 'CRC';
$duration_label  = $row['duration_label'] ?? '';
$description     = $row['description']    ?? '';
$short_desc      = $row['short_description'] ?? '';

$uses_schedule   = isset($row['uses_schedule']) ? (int)$row['uses_schedule'] : 0;
$min_people      = isset($row['min_people']) ? (int)$row['min_people'] : null;
$max_people      = isset($row['max_people']) ? (int)$row['max_people'] : null;
$google_maps_url = trim($row['google_maps_url'] ?? '');

// Good-to-know from activities
$min_age           = isset($row['min_age']) ? (int)$row['min_age'] : null;
$max_age           = isset($row['max_age']) ? (int)$row['max_age'] : null;
$kids_allowed      = isset($row['kids_allowed']) ? (int)$row['kids_allowed'] : 1;
$difficulty_level  = $row['difficulty_level'] ?? '';
$good_for_families = isset($row['good_for_families']) ? (int)$row['good_for_families'] : 0;
$good_for_couples  = isset($row['good_for_couples'])  ? (int)$row['good_for_couples']  : 0;
$good_for_groups   = isset($row['good_for_groups'])   ? (int)$row['good_for_groups']   : 0;
$languages         = $row['languages'] ?? '';

$includes_text     = $row['includes_text']     ?? '';
$excludes_text     = $row['excludes_text']     ?? '';
$what_to_bring_opt = $row['what_to_bring']     ?? '';
$important_notes   = $row['important_notes']   ?? '';

$plan_type = !empty($row['business_plan']) ? $row['business_plan'] : 'basic';
$booking_mode = 'whatsapp';

$operator_whatsapp = trim($row['business_whatsapp'] ?? '');
$operator_name_display = '';
if (!empty($row['business_display_name'])) {
    $operator_name_display = trim($row['business_display_name']);
} elseif (!empty($row['business_name'])) {
    $operator_name_display = trim($row['business_name']);
}

// WEBSITE
if (!empty($row['website_url'])) {
    $website_url = trim($row['website_url']);
} elseif (!empty($row['business_website'])) {
    $website_url = trim($row['business_website']);
} else $website_url = '';

// INSTAGRAM
if (!empty($row['instagram_url'])) {
    $instagram_url = trim($row['instagram_url']);
} elseif (!empty($row['business_instagram'])) {
    $instagram_url = trim($row['business_instagram']);
} else $instagram_url = '';

// FACEBOOK
if (!empty($row['facebook_url'])) {
    $facebook_url = trim($row['facebook_url']);
} elseif (!empty($row['business_facebook'])) {
    $facebook_url = trim($row['business_facebook']);
} else $facebook_url = '';

$tiktok_url = trim($row['tiktok_url'] ?? '');

// ---- LOAD IMAGES FROM activity_images ----
$heroFromTable = null;
$galleryImgs   = [];

$imgRes = $conn->query("
    SELECT image_url, caption, image_role, sort_order
    FROM activity_images
    WHERE activity_id = {$act_id}
    ORDER BY 
        CASE WHEN image_role = 'hero' THEN 0 ELSE 1 END,
        sort_order ASC,
        id ASC
");

if ($imgRes && $imgRes->num_rows) {
    while ($imgRow = $imgRes->fetch_assoc()) {
        $url = trim($imgRow['image_url'] ?? '');
        if ($url === '') continue;

        if (!preg_match('~^https?://~', $url)
            && strpos($url, 'uploads/') !== 0
            && strpos($url, 'images/') !== 0
        ) {
            $url = 'uploads/activities/' . $url;
        }

        if ($imgRow['image_role'] === 'hero' && $heroFromTable === null) {
            $heroFromTable = [
                'src'     => $url,
                'caption' => $imgRow['caption'] ?: $title
            ];
        } else {
            $galleryImgs[] = [
                'src'     => $url,
                'caption' => $imgRow['caption'] ?? ''
            ];
        }
    }

    if ($heroFromTable === null && !empty($galleryImgs)) {
        $heroFromTable = array_shift($galleryImgs);
    }
}

// =======================
// 2) LOAD CONTENT (story)
// =======================
$sqlContent = "
    SELECT paragraph1, paragraph2
    FROM activity_content
    WHERE activity_id = {$act_id}
    LIMIT 1
";
$cRes    = $conn->query($sqlContent);
$content = ($cRes && $cRes->num_rows > 0) ? $cRes->fetch_assoc() : null;

$paragraph1 = $content['paragraph1'] ?? '';
$paragraph2 = $content['paragraph2'] ?? '';

// =======================
// HERO IMAGE RESOLUTION
// =======================
$cat_image      = $row['cat_image'] ?? '';
$hero_image_raw = '';

if (!empty($row['hero_image'])) $hero_image_raw = $row['hero_image'];
elseif (!empty($row['main_image'])) $hero_image_raw = $row['main_image'];

$mainImage = 'images/placeholder3.jpg';

if ($heroFromTable && !empty($heroFromTable['src'])) {
    $mainImage = $heroFromTable['src'];
} elseif (!empty($hero_image_raw)) {
    if (preg_match('~^https?://~', $hero_image_raw)) $mainImage = $hero_image_raw;
    elseif (strpos($hero_image_raw, 'uploads/') === 0 || strpos($hero_image_raw, 'images/') === 0) $mainImage = $hero_image_raw;
    else $mainImage = 'uploads/activities/' . $hero_image_raw;
} elseif (!empty($cat_image)) {
    if (preg_match('~^https?://~', $cat_image)
        || strpos($cat_image, 'uploads/') === 0
        || strpos($cat_image, 'images/') === 0
    ) $mainImage = $cat_image;
    else $mainImage = 'uploads/activities/' . $cat_image;
}
if (empty($mainImage)) $mainImage = 'images/placeholder3.jpg';

// =======================
// 3) SCHEDULES
// =======================
$schedules = [];
if ($uses_schedule === 1) {
    $schRes = $conn->query("
        SELECT id, day_of_week, start_time, min_people, max_people, price_override
        FROM activity_schedules
        WHERE activity_id = {$act_id}
          AND is_active = 1
        ORDER BY FIELD(day_of_week,'Mon','Tue','Wed','Thu','Fri','Sat','Sun'), start_time
    ");
    if ($schRes && $schRes->num_rows) {
        while ($s = $schRes->fetch_assoc()) $schedules[] = $s;
    }
}

// =======================
// 4) REVIEWS
// =======================
$reviewEntityType    = 'activity';
$reviewEntityTypeEsc = $conn->real_escape_string($reviewEntityType);

$revQ = $conn->query("
  SELECT name, rating, comment, created_at
  FROM reviews
  WHERE entity_type = '{$reviewEntityTypeEsc}'
    AND entity_id = {$act_id}
    AND status = 'approved'
  ORDER BY created_at DESC
");

$reviewStatsQ = $conn->query("
  SELECT AVG(rating) AS avg_rating, COUNT(*) AS review_count
  FROM reviews
  WHERE entity_type = '{$reviewEntityTypeEsc}'
    AND entity_id = {$act_id}
    AND status = 'approved'
");
$avgRating   = 0;
$reviewCount = 0;
if ($reviewStatsQ && $rowRS = $reviewStatsQ->fetch_assoc()) {
    $avgRating   = $rowRS['avg_rating'] ? round($rowRS['avg_rating'], 1) : 0;
    $reviewCount = (int)($rowRS['review_count'] ?? 0);
}

// =======================
// 5) MORE ACTIVITIES WITH SAME BUSINESS
// =======================
$moreWithGuide = [];
if ($business_id > 0) {
    $sqlMore = "
      SELECT a.id, a.slug, a.title, a.price, a.currency, a.duration_label, ac.name AS category_name

        FROM activities a
        LEFT JOIN activity_categories ac ON ac.id = a.category_id
        WHERE a.is_active = 1
          AND a.business_id = {$business_id}
          AND a.id <> {$act_id}
        ORDER BY ac.name, a.display_order, a.title
    ";
    $resMore = $conn->query($sqlMore);
    if ($resMore && $resMore->num_rows) {
        while ($m = $resMore->fetch_assoc()) {
            $actIdCard = (int)$m['id'];
            $imgCardRes = $conn->query("
                SELECT image_url, image_role
                FROM activity_images
                WHERE activity_id = {$actIdCard}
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
                    if (!preg_match('~^https?://~', $thumbSrc)
                        && strpos($thumbSrc, 'uploads/') !== 0
                        && strpos($thumbSrc, 'images/') !== 0
                    ) $thumbSrc = 'uploads/activities/' . $thumbSrc;
                }
            }
            if ($thumbSrc === '') $thumbSrc = 'images/placeholder3.jpg';
            $m['thumb_image'] = $thumbSrc;
            $moreWithGuide[] = $m;
        }
    }
}

// =======================
// 6) WHATSAPP SETUP
// =======================
$waNumber      = $operator_whatsapp !== '' ? $operator_whatsapp : '50688902444';
$waNumberClean = preg_replace('/\D+/', '', $waNumber);
$waMsg = urlencode("Hi! I saw your activity '{$title}' on CostaRicaCaribbean.com and I’d like to book or get more information.");

function nl2ul($text) {
    $lines = array_filter(array_map('trim', explode("\n", (string)$text)));
    if (empty($lines)) return '';
    $html = "<ul>";
    foreach ($lines as $line) $html .= "<li>" . htmlspecialchars($line) . "</li>";
    $html .= "</ul>";
    return $html;
}

function render_stars($rating) {
    $rating = floatval($rating);
    $fullStars = floor($rating);
    $fraction  = $rating - $fullStars;
    $halfStar = ($fraction >= 0.25 && $fraction < 0.75) ? 1 : 0;
    if ($fraction >= 0.75 && $fullStars < 5) { $fullStars++; $halfStar = 0; }
    $emptyStars = 5 - $fullStars - $halfStar;

    $html = '';
    for ($i = 0; $i < $fullStars; $i++) $html .= '<i class="fa-solid fa-star" style="color:#FFD700;"></i>';
    if ($halfStar) $html .= '<i class="fa-solid fa-star-half-stroke" style="color:#FFD700;"></i>';
    for ($i = 0; $i < $emptyStars; $i++) $html .= '<i class="fa-regular fa-star" style="color:#FFD700;"></i>';
    return $html;
}

// =======================
// 7) GALLERY BUILD
// =======================
$gallery = [];
$gallery[] = [
    'src'     => $mainImage,
    'caption' => $heroFromTable['caption'] ?? $title
];
if (!empty($galleryImgs)) {
    foreach ($galleryImgs as $g) if (!empty($g['src'])) $gallery[] = $g;
}

$reviewSuccess = isset($_GET['review']) && $_GET['review'] === 'success';
function toRoot($p){
  $p = trim((string)$p);
  if ($p === '') return '';
  if (preg_match('~^https?://~', $p)) return $p;
  return '/' . ltrim($p, '/');
}
// =======================
// SEO / META / OG
// =======================
// =======================
// SEO / META / OG  (CLEAN VERSION)
// =======================
require_once __DIR__ . '/includes/seo_helpers.php';

$seoTitle = trim($title) . " | Activities | Costa Rica Caribbean";

// Description priority
$seoDesc = '';
if (!empty($short_desc)) $seoDesc = $short_desc;
elseif (!empty($paragraph1)) $seoDesc = $paragraph1;
elseif (!empty($description)) $seoDesc = $description;
else $seoDesc = "Discover {$title} in the Caribbean side of Costa Rica. Book local tours and activities with trusted guides.";

$seoDesc = trim(preg_replace('/\s+/', ' ', strip_tags($seoDesc)));

// Canonical (always your real domain, not HTTP_HOST)
$canonical = cv_canonical('activities/' . ($row['slug'] ?? ''));

// OG image (absolute)
$defaultOG = '/images/1.png';

$ogImage = $mainImage ?? '';

if ($ogImage === '') {
    $ogImage = $defaultOG;
}

if (preg_match('~\.webp(\?.*)?$~i', $ogImage)) {
    $ogImage = $defaultOG;
}

$ogImage = cv_absolute($ogImage);

$ogType = 'article'; // detail page = article (better than website)
?>
<!DOCTYPE html>
<html>
   
<head>

<meta name="robots" content="index,follow">
  <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-17842239931"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'AW-17842239931');
</script>

    <!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-5WJG29X8');</script>
<!-- End Google Tag Manager -->
 <meta name="viewport" content="width=device-width, initial-scale=1">
<?php
// --- FINAL SEO OUTPUT (NO seo.php include) ---

$seoTitle = trim((string)$seoTitle);
$seoDesc  = trim(preg_replace('/\s+/', ' ', strip_tags((string)$seoDesc)));

if ($seoTitle === '') $seoTitle = 'Activities | Costa Rica Caribbean';
if ($seoDesc === '')  $seoDesc  = "Discover activities in the Caribbean side of Costa Rica. Book tours with trusted local operators.";

if (mb_strlen($seoDesc) > 160) $seoDesc = mb_substr($seoDesc, 0, 157) . '...';

// Canonical should already be absolute from cv_canonical()
$canonical = $canonical ?: cv_canonical('activities/' . ($row['slug'] ?? ''));

// OG image must be absolute AND preferably start with https
$ogImage = $ogImage ?: cv_absolute('/images/og-default.jpg');

// Optional: if your site supports https only, force https in OG (helps scrapers)
$canonical = preg_replace('~^http://~i', 'https://', $canonical);
$ogImage   = preg_replace('~^http://~i', 'https://', $ogImage);

$ogType = $ogType ?: 'article';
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
<meta property="og:image:alt" content="<?= htmlspecialchars($title ?: $seoTitle, ENT_QUOTES, 'UTF-8') ?>">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= htmlspecialchars($seoTitle, ENT_QUOTES, 'UTF-8') ?>">
<meta name="twitter:description" content="<?= htmlspecialchars($seoDesc, ENT_QUOTES, 'UTF-8') ?>">
<meta name="twitter:image" content="<?= htmlspecialchars($ogImage, ENT_QUOTES, 'UTF-8') ?>">
    <!-- existing CSS stack -->
    <link rel="stylesheet" href="/styleblog.css">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <link rel="stylesheet" href="/css/plugins.css">
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="/css/orange.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="/css/newcss.css" rel="stylesheet" type="text/css"/>
    <link href="css/search.css" rel="stylesheet" type="text/css"/>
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
        html {
            font-size: 15px;
        }
        a { text-decoration: none; }
        p { font-size: 20px; }

        /* HERO */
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
          max-width: 700px;
          font-size: 1.05rem;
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

        /* MAIN LAYOUT */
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
        .details-box h2 { margin-top: 0; }
        .details-box p { line-height: 1.6; color: #555; }
        .meta-line {
            margin-top: 12px;
            font-size: 0.9rem;
            color: #555;
        }

        /* gallery block */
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

        /* LIGHTBOX */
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

        /* RIGHT BOX */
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
        }
        .book-box h2 {
            margin-top: 0;
            margin-bottom: 10px;
        }
        .price-big {
            font-size: 1.3rem;
            font-weight: bold;
            margin-bottom: 15px;
            color: var(--green);
        }
        label {
            font-weight: 600;
            font-size: 0.85rem;
            display: block;
            margin-bottom: 4px;
        }
        input, select, textarea {
            width: 100%;
            padding: 8px;
            margin-bottom: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 0.9rem;
        }
        button {
            background: var(--green);
            color: #fff;
            border: none;
            padding: 10px 15px;
            border-radius: 999px;
            cursor: pointer;
            width: 100%;
            font-size: 1rem;
            font-weight: 600;
        }
        button:hover { background: var(--green-dark); }
        #total_display { font-weight: bold; }

        .review-box {
          margin: 12px 0;
          background: #fafafa;
          border-radius: 10px;
          padding: 12px 15px;
          box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }
        .review-rating {
          font-size: 1.2rem;
          margin-bottom: 6px;
        }

        .good-to-know-list {
            list-style: none;
            padding-left: 0;
            margin: 8px 0 0;
        }
        .good-to-know-list li {
            margin-bottom: 6px;
            font-size: 0.95rem;
        }
        .good-to-know-tags span {
            display: inline-block;
            background: #e9f7f2;
            border-radius: 999px;
            padding: 3px 10px;
            margin: 2px 4px 0 0;
            font-size: 0.8rem;
        }

        /* "More activities with this guide" */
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

        /* footer / whatsapp button – same as before */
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

        /* NAVBAR mobile tweaks (same as before) */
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
      /* Desktop: keep normal grid layout */
.detail-wrap { display: grid; }

/* Mobile reorder: Gallery + Book appear before long content + reviews */


    </style>
</head>
<body>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5WJG29X8"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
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

<!-- HEADER -->
<?php require_once __DIR__ . '/includes/navbar.php'; ?>

<!-- HERO -->
<div class="hero">
<img src="<?php echo htmlspecialchars(toRoot($mainImage)); ?>">

    <h1 class="hero-title"><?php echo htmlspecialchars($title); ?></h1>

    <p class="hero-subtitle">
        <?php
        if (!empty($short_desc)) echo htmlspecialchars($short_desc);
        elseif (!empty($category_desc)) echo htmlspecialchars($category_desc);
        else echo "Discover the Caribbean side of Costa Rica.";
        ?>
    </p>

    <div class="hero-rating" style="margin-top:10px; text-align:center;">
    <?php if ($reviewCount > 0): ?>
        <span class="stars" style="font-size:1.4rem;"><?php echo render_stars($avgRating); ?></span>
        <span style="color:#fff; font-size:1.1rem; margin-left:6px;">
            <?php echo number_format($avgRating, 1); ?> (<?php echo $reviewCount; ?>)
        </span>
    <?php else: ?>
        <span style="color:#ddd;">No reviews yet</span>
    <?php endif; ?>
    </div>

    <?php if ($category_id): ?>
        <a href="/activity.php?c=<?php echo $category_id; ?>" class="back-link">
            ← Back to <?php echo htmlspecialchars($category_name); ?>
        </a>
    <?php else: ?>
        <a href="/activities.php" class="back-link">← All Activities</a>
    <?php endif; ?>
</div>

<!-- MAIN DETAIL + FORM -->
<div class="detail-wrap">

    <!-- LEFT -->
    <div class="left-box">

        <!-- Main image (big) -->
        <div class="gallery-main">
          <img src="<?php echo htmlspecialchars(toRoot($mainImage)); ?>" alt="<?php echo htmlspecialchars($title); ?>">

        </div>

        <?php
          $goodTags = [];
          if ($good_for_families) $goodTags[] = 'Families';
          if ($good_for_couples)  $goodTags[] = 'Couples';
          if ($good_for_groups)   $goodTags[] = 'Groups';

          $showGoodToKnow = (
              $min_age !== null ||
              $max_age !== null ||
              $kids_allowed === 0 ||
              !empty($difficulty_level) ||
              !empty($languages) ||
              !empty($goodTags)
          );
        ?>

        <?php if ($showGoodToKnow): ?>
          <div class="details-box">
            <h3>Good to know</h3>
            <ul class="good-to-know-list">
              <?php if ($kids_allowed === 0): ?>
                <li>🚫 Not suitable for children.</li>
              <?php elseif ($min_age !== null || $max_age !== null): ?>
                <li>
                  👧 Recommended age:
                  <?php
                    if ($min_age !== null && $max_age !== null) echo htmlspecialchars($min_age) . '–' . htmlspecialchars($max_age) . ' years';
                    elseif ($min_age !== null) echo 'From ' . htmlspecialchars($min_age) . '+ years';
                    elseif ($max_age !== null) echo 'Up to ' . htmlspecialchars($max_age) . ' years';
                  ?>
                </li>
              <?php endif; ?>

              <?php if (!empty($difficulty_level)): ?>
                <li>⛰️ Difficulty: <?php echo htmlspecialchars($difficulty_level); ?></li>
              <?php endif; ?>

              <?php if (!empty($languages)): ?>
                <li>🗣️ Languages: <?php echo htmlspecialchars($languages); ?></li>
              <?php endif; ?>
            </ul>

            <?php if (!empty($goodTags)): ?>
              <div class="good-to-know-tags" style="margin-top:10px;">
                <?php foreach ($goodTags as $tg): ?>
                  <span><?php echo htmlspecialchars($tg); ?></span>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>
        <?php endif; ?>

        <!-- THIS is the correct anchor position: AFTER good-to-know and BEFORE write review -->
        <div id="gallery-mobile-anchor"></div>

        <div class="details-box">
            <div class="review-action" style="margin-bottom:15px;">
                <button type="button"
                        class="btn btn-outline-primary"
                        data-toggle="modal"
                        data-target="#reviewModal">
                    ⭐ Write a Review
                </button>
            </div>

            <h2>Details</h2>

            <?php if ($content && (!empty($content['paragraph1']) || !empty($content['paragraph2']))): ?>
                <?php if (!empty($content['paragraph1'])): ?>
                    <p><?php echo nl2br(htmlspecialchars($content['paragraph1'])); ?></p>
                <?php endif; ?>
                <?php if (!empty($content['paragraph2'])): ?>
                    <p><?php echo nl2br(htmlspecialchars($content['paragraph2'])); ?></p>
                <?php endif; ?>
            <?php else: ?>
                <p>
                    <?php
                    if (!empty($description)) echo nl2br(htmlspecialchars($description));
                    else echo "Amazing activity in the Caribbean coast.";
                    ?>
                </p>
            <?php endif; ?>

            <div class="meta-line">
                <?php if (!empty($duration_label)): ?>
                    <p><i class="fa-regular fa-clock"></i> Duration: <?php echo htmlspecialchars($duration_label); ?></p>
                <?php endif; ?>
                <?php if (!empty($category_name)): ?>
                    <p><strong>Category:</strong> <?php echo htmlspecialchars($category_name); ?></p>
                <?php endif; ?>
                <?php if (!empty($business_name)): ?>
                    <p><strong>Operator:</strong> <?php echo htmlspecialchars($business_name); ?></p>
                <?php endif; ?>
            </div>

            <?php if ($website_url || $instagram_url || $facebook_url || $tiktok_url || $operator_whatsapp): ?>
                <div style="margin-top:15px;">
                    <h3>Find this operator online</h3>
                    <div class="activity-social">
                        <?php if ($website_url): ?>
                            <a href="<?php echo htmlspecialchars($website_url); ?>" target="_blank" rel="noopener">
                                <i class="fa-solid fa-globe"></i> Website
                            </a>
                        <?php endif; ?>
                        <?php if ($instagram_url): ?>
                            <a href="<?php echo htmlspecialchars($instagram_url); ?>" target="_blank" rel="noopener">
                                <i class="fa-brands fa-instagram"></i> Instagram
                            </a>
                        <?php endif; ?>
                        <?php if ($facebook_url): ?>
                            <a href="<?php echo htmlspecialchars($facebook_url); ?>" target="_blank" rel="noopener">
                                <i class="fa-brands fa-facebook"></i> Facebook
                            </a>
                        <?php endif; ?>
                        <?php if ($tiktok_url): ?>
                            <a href="<?php echo htmlspecialchars($tiktok_url); ?>" target="_blank" rel="noopener">
                                <i class="fa-brands fa-tiktok"></i> TikTok
                            </a>
                        <?php endif; ?>
                        <?php if (!empty($operator_whatsapp)): ?>
                            <a href="https://wa.me/<?php echo $waNumberClean; ?>?text=<?php echo $waMsg; ?>"
                               onclick="trackWhatsApp(event, 'activity', <?php echo (int)$act_id; ?>, 'contact')"
                               target="_blank" rel="noopener">
                                <i class="fa-brands fa-whatsapp"></i> WhatsApp
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <?php if (!empty($what_to_bring_opt)): ?>
            <div class="details-box">
                <h3>What to bring</h3>
                <?php echo nl2ul($what_to_bring_opt); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($important_notes)): ?>
            <div class="details-box">
                <h3>Important notes</h3>
                <p><?php echo nl2br(htmlspecialchars($important_notes)); ?></p>
            </div>
        <?php endif; ?>
<?php if (!empty($google_maps_url)): ?>
    <div class="details-box">
        <h3>📍 Location</h3>

        <div class="map-container" style="margin-top:10px;">
            <iframe
                src="<?php echo htmlspecialchars($google_maps_url); ?>"
                width="100%"
                height="300"
                style="border:0; border-radius:12px;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>

        <div style="margin-top:10px;">
            <a href="<?php echo htmlspecialchars($google_maps_url); ?>"
               target="_blank"
               class="btn btn-outline-primary btn-sm">
               📍 Open in Google Maps
            </a>
        </div>
    </div>
<?php endif; ?>

        
        <!-- SECOND CONTACT / BOOKING CTA (after important notes) -->
<div class="details-box" style="margin-top:20px;">
    <h3>Ready to book?</h3>

    <p class="price-big">
        <?php if ($price > 0): ?>
            Price: <?php echo htmlspecialchars($currency) . " " . number_format($price, 0); ?>
        <?php else: ?>
            Ask for price and availability
        <?php endif; ?>
    </p>

    <a class="btn btn-success btn-lg w-100"
       href="https://wa.me/<?php echo $waNumberClean; ?>?text=<?php echo $waMsg; ?>"
       onclick="trackWhatsApp(event, 'activity', <?php echo (int)$act_id; ?>, 'book_bottom')"
       target="_blank"
       rel="noopener noreferrer"
       style="display:block;text-align:center;padding:14px;border-radius:12px;">
        <i class="fa-brands fa-whatsapp"></i> Book on WhatsApp
    </a>
</div>

        
             <!-- Reviews (LEFT column, so booking stays high on mobile) -->
        <div class="reviews-block">
          <div class="details-box">
              <h3 class="mt-4">⭐ Reviews</h3>
              <?php if (!$revQ || $revQ->num_rows == 0): ?>
                  <p>No reviews yet. Be the first to leave one!</p>
              <?php else: ?>
                  <?php while($rv = $revQ->fetch_assoc()): ?>
                      <div class="review-box">
                          <div class="review-rating">
                              <?php for($i=1; $i<=5; $i++): ?>
                                  <?php echo $i <= (int)$rv['rating'] ? '⭐' : '☆'; ?>
                              <?php endfor; ?>
                          </div>
                          <strong><?php echo htmlspecialchars($rv['name']); ?></strong><br>
                          <p><?php echo nl2br(htmlspecialchars($rv['comment'])); ?></p>
                          <small><?php echo htmlspecialchars($rv['created_at']); ?></small>
                      </div>
                  <?php endwhile; ?>
              <?php endif; ?>
          </div>
        </div> 
        
        
        
        
        
        <?php if (!empty($moreWithGuide)): ?>
            <div class="details-box">
                <h3>More activities from this operator</h3>
                <div class="more-activities-grid">
                    <?php foreach ($moreWithGuide as $m): ?>
                 <a class="more-activity-item" href="/activities/<?php echo $m['slug']; ?>">

                            <div class="more-activity-img">
                            <img src="<?php echo htmlspecialchars(toRoot($m['thumb_image'])); ?>"
     alt="<?php echo htmlspecialchars($m['title']); ?>"
     onerror="this.onerror=null;this.src='/images/placeholder3.jpg';">

                            </div>
                            <div class="more-activity-text">
                                <div class="more-activity-cat"><?php echo htmlspecialchars($m['category_name'] ?? ''); ?></div>
                                <div class="more-activity-title"><?php echo htmlspecialchars($m['title']); ?></div>
                                <div class="more-activity-meta">
                                    <?php if (!empty($m['duration_label'])): ?>
                                        <span><i class="fa-regular fa-clock"></i> <?php echo htmlspecialchars($m['duration_label']); ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($m['price']) && $m['price'] > 0): ?>
                                        <span><i class="fa-solid fa-tag"></i>
                                            <?php echo htmlspecialchars($m['currency'] ?? 'CRC'); ?> <?php echo number_format((float)$m['price'], 0); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

  

    </div><!-- /left-box -->

    <!-- RIGHT -->
    <div class="right-box">
      <!-- Booking / contact -->
        <div class="book-box" style="margin-top:15px;">

            <?php if ($booking_mode === 'marketplace'): ?>

                <h2>Book this activity</h2>

                <p class="price-big">
                    <?php if ($price > 0): ?>
                        Price: <?php echo htmlspecialchars($currency) . " " . number_format($price, 0); ?>
                    <?php else: ?>
                        Ask for price and availability
                    <?php endif; ?>
                </p>

                <form action="submit_booking.php" method="post" id="activityBookingForm">
                    <input type="hidden" name="activity_id" value="<?php echo $act_id; ?>">
                    <input type="hidden" name="price" id="price" value="<?php echo $price; ?>">

                    <label>Name *</label>
                    <input type="text" name="name" required>

                    <label>Phone</label>
                    <input type="text" name="phone">

                    <label>WhatsApp</label>
                    <input type="text" name="whatsapp">

                    <label>Email *</label>
                    <input type="email" name="email" required>

                    <label>Where are you staying?</label>
                    <input type="text" name="lodging" placeholder="Hotel / Airbnb / Location">

                    <?php if ($uses_schedule === 1 && count($schedules)): ?>
                        <label>Schedule *</label>
                        <select name="schedule_id" id="scheduleSelect" required onchange="updatePeopleLimits(); updateTotal();">
                            <option value="">Select a schedule</option>
                            <?php foreach($schedules as $s): ?>
                                <option value="<?php echo (int)$s['id']; ?>"
                                        data-min="<?php echo (int)($s['min_people'] ?? 1); ?>"
                                        data-max="<?php echo (int)($s['max_people'] ?? 0); ?>"
                                        data-price="<?php echo htmlspecialchars($s['price_override'] ?? ''); ?>">
                                    <?php echo htmlspecialchars($s['day_of_week'] . " " . substr($s['start_time'],0,5)); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    <?php endif; ?>

                    <label>Number of people *</label>
                    <input type="number" name="num_people" id="num_people" min="1" value="1" required onchange="updateTotal();">

                    <p>Total: <span id="total_display"><?php echo $currency; ?> <?php echo number_format($price, 0); ?></span></p>

                    <button type="submit">Submit Booking</button>
                </form>

            <?php else: ?>

                <h3>Contact to book</h3>

                <p class="price-big">
                    <?php if ($price > 0): ?>
                        Price: <?php echo htmlspecialchars($currency) . " " . number_format($price, 0); ?>
                    <?php else: ?>
                        Ask for price and availability
                    <?php endif; ?>
                </p>

                <a class="btn btn-success btn-lg w-100"
                   href="https://wa.me/<?php echo $waNumberClean; ?>?text=<?php echo $waMsg; ?>"
                   onclick="trackWhatsApp(event, 'activity', <?php echo (int)$act_id; ?>, 'book')"
                   target="_blank"  rel="noopener noreferrer"
                   style="display:block;text-align:center;padding:12px 14px;border-radius:12px;">
                    <i class="fa-brands fa-whatsapp"></i> Book on WhatsApp
                </a>

            <?php endif; ?>

        </div>
        <!-- Gallery (DESKTOP home). JS will move it into #gallery-mobile-anchor on mobile -->
        <div class="gallery-block" id="activityGalleryBlock">
            <div class="gallery-title"><i class="fa-regular fa-images"></i> More pictures</div>

            <div class="gallery-grid" id="activityGallery">
                <?php if (!empty($gallery)): ?>
                    <?php foreach ($gallery as $index => $g): ?>
                        <?php
                        $src = trim($g['src'] ?? '');
                        $caption = $g['caption'] ?? '';
                        if ($src === '') continue;
                        ?>
                        <div class="gallery-item">
                       <img src="<?php echo htmlspecialchars(toRoot($src)); ?>"

                                 alt="Activity photo"
                                 data-index="<?php echo (int)$index; ?>"
                                 data-caption="<?php echo htmlspecialchars($caption); ?>"
                                 onerror="this.onerror=null;this.src='/images/placeholder3.jpg';">
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="gallery-item">
             <img src="<?php echo htmlspecialchars(toRoot($mainImage)); ?>"
     alt="Activity photo"
     data-index="0"
     data-caption=""
     onerror="this.onerror=null;this.src='/images/placeholder3.jpg';">

                    </div>
                <?php endif; ?>
            </div>
        </div>

  <!-- /book-box -->

    </div><!-- /right-box -->

</div><!-- /detail-wrap -->


<!-- LIGHTBOX -->
<div class="img-lightbox" id="imgLightbox">
  <span class="img-lightbox-close" id="lbClose">&times;</span>
  <span class="img-lightbox-prev" id="lbPrev">&#10094;</span>
  <span class="img-lightbox-next" id="lbNext">&#10095;</span>
  <img class="img-lightbox-content" id="lbImg" src="" alt="">
  <div class="img-lightbox-caption" id="lbCaption"></div>
</div>

<!-- REVIEW MODAL -->
<div class="modal fade" id="reviewModal" tabindex="-1" role="dialog" aria-labelledby="reviewModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form action="create_submit_review.php" method="post" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="reviewModalLabel">Write a Review</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
        <input type="hidden" name="entity_type" value="activity">
        <input type="hidden" name="entity_id" value="<?php echo (int)$act_id; ?>">
        <input type="hidden" name="redirect_url" value="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>">

        <div class="form-group">
          <label>Your Name *</label>
          <input type="text" name="name" class="form-control" required>
        </div>

        <div class="form-group">
          <label>Your Email (optional)</label>
          <input type="email" name="email" class="form-control">
        </div>

        <div class="form-group">
          <label>Rating *</label>
          <select name="rating" class="form-control" required>
            <option value="">Select</option>
            <option value="5">★★★★★ (5)</option>
            <option value="4">★★★★☆ (4)</option>
            <option value="3">★★★☆☆ (3)</option>
            <option value="2">★★☆☆☆ (2)</option>
            <option value="1">★☆☆☆☆ (1)</option>
          </select>
        </div>

        <div class="form-group">
          <label>Comment *</label>
          <textarea name="comment" class="form-control" rows="4" required></textarea>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Submit Review</button>
      </div>
    </form>
  </div>
</div>
<?php
                include 'footer_green.php';
?>
<!-- scripts -->
<script src="/js/jquery-3.1.1.min.js"></script>
<script src="/js/popper.min.js"></script>
<script src="/js/bootstrap.min.js"></script>
<script src="/js/functions.js"></script>


<script>
// price * people (with possible schedule price override)
function getBasePrice() {
    var price = parseFloat(document.getElementById('price') ? document.getElementById('price').value : '0') || 0;
    var sel = document.getElementById('scheduleSelect');
    if (sel && sel.value) {
        var opt = sel.options[sel.selectedIndex];
        var override = parseFloat(opt.getAttribute('data-price') || '');
        if (!isNaN(override) && override > 0) price = override;
    }
    return price;
}

function updateTotal() {
    var base = getBasePrice();
    var qty  = parseInt(document.getElementById('num_people') ? document.getElementById('num_people').value : '1') || 1;
    var total = base * qty;
    var el = document.getElementById('total_display');
    if (el) el.innerText = '<?php echo $currency; ?> ' + total.toLocaleString();
}

function updatePeopleLimits() {
    var sel = document.getElementById('scheduleSelect');
    var num = document.getElementById('num_people');
    if (!sel || !num) return;

    var opt = sel.options[sel.selectedIndex];
    var min = parseInt(opt.getAttribute('data-min') || '1', 10);
    var max = parseInt(opt.getAttribute('data-max') || '0', 10);

    num.min = min;
    num.value = min;
    if (max > 0) num.max = max; else num.removeAttribute('max');

    updateTotal();
}

// LIGHTBOX
(function() {
  const gallery = document.getElementById('activityGallery');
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

  function closeLightbox() { lb.style.display = 'none'; }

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
    new URLSearchParams({ type, id, action, page: window.location.href })
  );

  setTimeout(() => { window.location.href = url; }, 150);
}
</script>

<!-- MOVE GALLERY: desktop right, mobile after good-to-know before write-review -->
<script>
(function(){
  const galleryBlock = document.getElementById('activityGalleryBlock');
  const anchor = document.getElementById('gallery-mobile-anchor');
  const rightBox = document.querySelector('.right-box');
  if (!galleryBlock || !anchor || !rightBox) return;

  function moveGallery(){
    const isMobile = window.matchMedia('(max-width: 980px)').matches;

    if (isMobile){
      // Mobile: after good-to-know, before write review (your anchor is there)
      anchor.insertAdjacentElement('afterend', galleryBlock);
    } else {
      // Desktop: BELOW contact-to-book
      const bookBox = rightBox.querySelector('.book-box');
      if (bookBox) bookBox.insertAdjacentElement('afterend', galleryBlock);
      else rightBox.appendChild(galleryBlock);
    }
  }

  moveGallery();
  window.addEventListener('resize', moveGallery);
})();
</script>


</body>
</html>