<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-5WJG29X8');</script>
<!-- End Google Tag Manager -->
<?php

include 'connect.php';

$category_id = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;
$selected_beach_id = isset($_GET['beach_id']) ? (int)$_GET['beach_id'] : 0;

if ($category_id <= 0) { die("No category selected."); }

// Fetch category
$catRes = $conn->query("
    SELECT id, name, main_image, short_description
    FROM restaurant_categories
    WHERE id = $category_id AND is_active = 1
");

if (!$catRes || $catRes->num_rows === 0) { die("Category not found."); }

$category = $catRes->fetch_assoc();

// Hero image
$hero_img = !empty($category["main_image"])
            ? "uploads/restaurant_categories/".$category["main_image"]
            : "images/hero_restaurants_caribbean.jpg";

// Beaches
$beaches = $conn->query("SELECT id, name FROM beaches ORDER BY name");

// Selected beach name
$selected_beach_name = "";
if ($selected_beach_id > 0) {
    $bRes = $conn->query("SELECT name FROM beaches WHERE id = $selected_beach_id");
    if ($bRes && $bRes->num_rows > 0) {
        $selected_beach_name = $bRes->fetch_assoc()['name'];
    }
}

// Restaurants query
$sql_rest = "
    SELECT
        r.*,
        GROUP_CONCAT(DISTINCT b.name ORDER BY b.name SEPARATOR ', ') AS beach_names,
        AVG(rev.rating) AS avg_rating,
        COUNT(rev.id) AS review_count
    FROM restaurants r
    JOIN restaurant_category_links rc 
        ON rc.restaurant_id = r.id
    -- link to BUSINESS that owns the restaurant
    LEFT JOIN businesses biz
        ON biz.id = r.business_id
    LEFT JOIN restaurant_beach_links l 
        ON l.restaurant_id = r.id
    LEFT JOIN beaches b 
        ON l.beach_id = b.id
    LEFT JOIN reviews rev
      ON rev.entity_type = 'restaurant'
     AND rev.entity_id = r.id
     AND rev.status = 'approved'
    WHERE r.status = 'active'
      AND rc.category_id = $category_id
      AND (biz.id IS NULL OR biz.status = 'active')
";

if ($selected_beach_id > 0) {
    $sql_rest .= " AND l.beach_id = $selected_beach_id";
}

$sql_rest .= "
    GROUP BY r.id
    ORDER BY r.name
";

$restaurants = $conn->query($sql_rest);
$rest_count = ($restaurants) ? $restaurants->num_rows : 0;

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

    <title>Restaurants – <?= htmlspecialchars($category['name']); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="styleblog.css">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <link rel="stylesheet" href="css/plugins.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/orange.css">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <link href="css/newcss.css" rel="stylesheet" type="text/css">
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.5/css/lightbox.min.css" />
<link href="css/search.css" rel="stylesheet" type="text/css"/>
    <style>
        body, html { font-size: 17px !important; }

        /* HERO */
        .hero {
            position: relative;
            width: 100%;
            height: 320px;
            overflow: hidden;
        }
        .hero img {
            width: 100%; height: 100%;
            object-fit: cover;
        }
        .hero::after {
            content: "";
            position: absolute; inset: 0;
            background: linear-gradient(to bottom, rgba(0,0,0,0.35), rgba(0,0,0,0.75));
            z-index: 1;
        }
        .hero-title {
            position: absolute; z-index: 2;
            top: 47%; left: 50%; transform: translate(-50%, -50%);
            color: #fff; font-size: 2.6rem; font-weight: 900;
            text-shadow: -3px -3px 0 #000, 3px -3px 0 #000, -3px 3px 0 #000, 3px 3px 0 #000;
        }
        .hero-subtitle {
            position: absolute; z-index: 2;
            top: calc(47% + 55px);
            left: 50%; transform: translateX(-50%);
            color: #fff; text-align: center; max-width: 700px;
        }

        /* FILTERS */
        .filters-bar {
            margin: 20px auto;
            max-width: 1100px;
            display: flex; flex-wrap: wrap;
            gap: 8px;
        }
        .btn-beach {
            border-radius: 999px; padding: 6px 14px;
            border: 1px solid #ef6c00;
            background: #fff; color: #ef6c00;
            text-decoration: none;
        }
        .btn-beach.active,
        .btn-beach:hover {
            background: #ef6c00;
            color: #fff;
        }

        /* GRID — EXACT SAME AS ACTIVITIES */
        .page-wrap {
            max-width: 1180px;
            margin: 0 auto;
            padding: 35px 20px 70px;
        }

        .option-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(330px, 1fr));
            gap: 25px;
            justify-content: center;
        }

        .option-card {
            display: flex;
            flex-direction: column;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(0,0,0,0.08);
            background: #fff;
            transition: 0.3s ease;
        }
        .option-card:hover { transform: scale(1.03); }

        .option-card img {
            width: 100%;
            aspect-ratio: 4/3;
            object-fit: cover;
        }

        .option-card h3 {
            margin: 12px 15px 4px;
            font-size: 1.35rem;
            font-weight: 700;
        }

        .option-body {
            padding: 0 15px 18px;
        }

        .option-rating {
            font-size: 1rem;
            margin-bottom: 6px;
        }

        .btn-book {
            background: #ef6c00;
            color: #fff;
            padding: 7px 12px;
            border-radius: 6px;
            font-weight: 600;
            display: inline-block;
            margin-top: 10px;
        }
        /* When there are fewer than 3 restaurants, keep cards narrower and centered */
.option-list.few-restaurants{
  max-width: 900px;
  margin: 0 auto;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  justify-items: center;
}

/* Prevent a single card from stretching too wide */
.option-list.few-restaurants .option-card{
  max-width: 360px;
  width: 100%;
}

    </style>
</head>

<body>
<?php
include 'includes/gttranslator.php';
?>
<!-- HEADER -->
<?php require_once __DIR__ . '/includes/navbar.php'; ?>
<!-- header -->
<!-- HERO -->
<div class="hero">
    <img src="<?= htmlspecialchars($hero_img); ?>">
    <h1 class="hero-title">
        <?= htmlspecialchars($category['name']); ?>
        <?php if ($selected_beach_name): ?> – <?= htmlspecialchars($selected_beach_name); ?> <?php endif; ?>
    </h1>
    <p class="hero-subtitle">
        <?= !empty($category['short_description'])
            ? htmlspecialchars($category['short_description'])
            : "Restaurants in the South Caribbean of Costa Rica."; ?>
    </p>
</div>

<!-- BACK + FILTERS -->
<div class="page-wrap">
    <a href="restaurants.php" class="back-link" style="display:inline-block;margin-bottom:15px;">
        ← Back to restaurants
    </a>

    <div class="filters-bar">
        <a href="restaurants_list.php?category_id=<?= $category_id; ?>" 
           class="btn-beach <?= ($selected_beach_id === 0 ? 'active':''); ?>">
           All Beaches
        </a>

        <?php while($b = $beaches->fetch_assoc()): ?>
            <a href="restaurants_list.php?category_id=<?= $category_id; ?>&beach_id=<?= $b['id']; ?>"
               class="btn-beach <?= ($selected_beach_id == $b['id'] ? 'active':''); ?>">
               <?= htmlspecialchars($b['name']); ?>
            </a>
        <?php endwhile; ?>
    </div>

    <!-- GRID -->
  <div class="option-list <?php echo ($rest_count > 0 && $rest_count <= 3) ? 'few-restaurants' : ''; ?>">


        <?php if ($restaurants && $restaurants->num_rows > 0): ?>
            <?php while($r = $restaurants->fetch_assoc()): ?>

                <?php

if (!empty($r['main_photo'])) {
    $img = 'uploads/restaurants/' . $r['main_photo'];
} elseif (!empty($category['main_image'])) {
    $img = 'uploads/restaurant_categories/' . $category['main_image'];
} else {
    $img = 'images/placeholder.jpg';
}


                    $short = !empty($r['short_description'])
                            ? $r['short_description']
                            : substr(strip_tags($r['description']), 0, 110) . "...";

                    $avg   = $r['avg_rating'] ? round($r['avg_rating'],1) : 0;
                    $count = (int)$r['review_count'];
                    $roundedStars = round($avg);

                    $waRaw = preg_replace('/\D+/', '', $r['whatsapp'] ?? '');
                    $waText = urlencode("Hola, quiero información sobre ".$r['name']." que vi en CostaRicaCaribbean.com");

                    $menuCheck = $conn->query("SELECT COUNT(*) AS total FROM restaurant_images 
                                               WHERE restaurant_id={$r['id']} AND image_type='menu'");
                    $menuHas = $menuCheck->fetch_assoc()['total'] > 0;
                ?>

                <div class="option-card">
                    <a href="restaurant_detail.php?id=<?= $r['id']; ?>">
                        <img src="<?= htmlspecialchars($img); ?>">
                    </a>

                    <h3><?= htmlspecialchars($r['name']); ?></h3>

                    <div class="option-body">

                        <div class="option-rating">
                            <?php if ($count > 0): ?>
                                <?php for ($i=1; $i<=5; $i++): ?>
                                    <?= ($i <= $roundedStars) ? "⭐" : "☆"; ?>
                                <?php endfor; ?>
                                <?= $avg; ?>/5 (<?= $count; ?>)
                            <?php else: ?>
                                <span class="no-reviews">No reviews yet</span>
                            <?php endif; ?>
                        </div>

                        <p><?= htmlspecialchars($short); ?></p>

                        <?php if (!empty($r['beach_names'])): ?>
                            <p><strong>Beach:</strong> <?= htmlspecialchars($r['beach_names']); ?></p>
                        <?php endif; ?>

                        <div style="margin-top:10px;">
                            <?php if ($menuHas): ?>
                                <a class="btn btn-outline-secondary btn-sm" 
                                   href="restaurant_detail.php?id=<?= $r['id']; ?>#menu-anchor">📖 Menu</a>
                            <?php endif; ?>

   <?php if ($waRaw && $r['has_delivery']): ?>
  <a class="btn btn-success btn-sm"
     href="/track/whatsapp.php?type=restaurant&id=<?php echo (int)$r['id']; ?>&action=delivery"
     target="_blank" rel="noopener">
     🚗 Delivery
  </a>
<?php endif; ?>

<?php if ($waRaw && $r['has_pickup']): ?>
  <a class="btn btn-primary btn-sm"
     href="/track/whatsapp.php?type=restaurant&id=<?php echo (int)$r['id']; ?>&action=pickup"
     target="_blank" rel="noopener">
     🛍️ Pickup
  </a>
<?php endif; ?>
<?php if ($waRaw && $r['has_reservation']): ?>
  <a class="btn btn-warning btn-sm"
     href="/track/whatsapp.php?type=restaurant&id=<?php echo (int)$r['id']; ?>&action=reservation"
     target="_blank" rel="noopener">
     📅 Reservation
  </a>
<?php endif; ?>

                        </div>

                        <a href="restaurant_detail.php?id=<?= $r['id']; ?>" class="btn-book">View details</a>

                    </div>
                </div>

            <?php endwhile; ?>

        <?php else: ?>
            <p>No restaurants found in this category.</p>
        <?php endif; ?>

    </div>
</div>

<!-- FOOTER -->
<?php include "footer_green.php"; ?>
<!-- Floating WhatsApp Button -->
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

<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.5/js/lightbox.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js" crossorigin="anonymous"></script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBJnKEvlwpyjXfS_h-J1Cne2fPMqeb44Mk"></script>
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

</body>
</html>
