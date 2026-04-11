<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-5WJG29X8');</script>
<!-- End Google Tag Manager -->
<?php
include 'connect.php';

$cat_id = isset($_GET['c']) ? (int)$_GET['c'] : 0;

// 1) Load category
$cat = null;
if ($cat_id > 0) {
    $catRes = $conn->query("
        SELECT id, name, short_description, main_image
        FROM activity_categories
        WHERE id = $cat_id
        LIMIT 1
    ");
    $cat = ($catRes && $catRes->num_rows) ? $catRes->fetch_assoc() : null;
}

// 2) Load activities for that category from NEW `activities` table
// 2) Load activities for that category from NEW `activities` table
//    Only show activities whose BUSINESS is active
$options = $conn->query("
    SELECT 
        a.*,
        img.hero_file,
        img.any_file,
        AVG(r.rating) AS avg_rating,
        COUNT(r.id)   AS review_count
    FROM activities a
    -- link to the business that owns the activity
    INNER JOIN businesses b 
        ON b.id = a.business_id
       AND b.status = 'active'
    LEFT JOIN (
        SELECT
            activity_id,
            -- prefer an image marked as 'hero'
            SUBSTRING_INDEX(
                GROUP_CONCAT(
                    CASE WHEN image_role = 'hero' THEN image_url END
                    ORDER BY sort_order, id
                ),
                ',', 1
            ) AS hero_file,
            -- fallback: first image of any role
            SUBSTRING_INDEX(
                GROUP_CONCAT(
                    image_url
                    ORDER BY sort_order, id
                ),
                ',', 1
            ) AS any_file
        FROM activity_images
        GROUP BY activity_id
    ) AS img
        ON img.activity_id = a.id
    LEFT JOIN reviews r
        ON r.entity_type = 'activity'
       AND r.entity_id   = a.id
       AND r.status      = 'approved'
    WHERE a.category_id = $cat_id
      AND a.is_active   = 1
    GROUP BY a.id
    ORDER BY a.display_order, a.title
");


if (!$options) {
    echo "<p>SQL error (activities list): " . htmlspecialchars($conn->error) . "</p>";
}

// 3) For now we don’t mix in old partner activities – we’ll rebuild
//    the new partner flow on top of the `activities` world later.
$partnerRes = false;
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

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo $cat ? $cat['name'] : 'Activity'; ?> – Costa Rica Caribbean</title>
<meta name="robots" content="noindex,follow">
  <!-- your existing styles -->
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
  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js" crossorigin="anonymous"></script>
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
  <link href="css/search.css" rel="stylesheet" type="text/css"/>
  <style>
    :root {
      --green: #007b5e;
      --green-dark: #005c48;
      --bg: #f3f5f4;
    }
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: var(--bg);
      color: #222;
    }
    a { text-decoration: none; }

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
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      z-index: 2;
      color: #fff;
      font-size: 3rem;
      font-weight: 900;
      text-align: center;
      /* black edge look */
      text-shadow:
        -3px -3px 0 #000,
         3px -3px 0 #000,
        -3px  3px 0 #000,
         3px  3px 0 #000;
      letter-spacing: 1px;
    }
    .hero-subtitle {
      position: absolute;
      top: calc(50% + 70px);
      left: 50%;
      transform: translateX(-50%);
      z-index: 2;
      color: #fff;
      text-align: center;
      max-width: 700px;
      font-size: 1.05rem;
    }
    /* back link on hero */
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
    .back-link:hover {
      background: rgba(0,0,0,0.6);
    }

    @media (max-width: 768px) {
      .hero { height: 240px; }
      .hero-title { font-size: 2.1rem; }
      .hero-subtitle { font-size: 0.9rem; top: calc(50% + 55px); }
    }

    /* wrapper for cards */
    .page-wrap {
      max-width: 1180px;
      margin: 0 auto;
      padding: 35px 20px 70px;
    }

    /* grid */
    .option-list {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(330px, 1fr));
      gap: 25px;
      justify-content: center;
    }
    @media (max-width: 992px) {
      .option-list {
        grid-template-columns: repeat(2, 1fr);
      }
    }
    @media (max-width: 540px) {
      .option-list {
        grid-template-columns: 1fr;
      }
    }

    /* card */
 .option-card {
  position: relative;
  background: #fff;
  border-radius: 16px;
  overflow: hidden;
  box-shadow: 0 12px 28px rgba(0,0,0,0.05);
  transition: transform 0.25s ease, box-shadow 0.25s ease;
  cursor: pointer; /* 👈 visually clickable */
}

.option-card-link {
  display: block;
  height: 100%;
  color: inherit;
  text-decoration: none;
}

/* keep hover effect on the card */
.option-card-link:hover {
  text-decoration: none;
}

/* optional: a tiny pop on the fake button when hovering card */
.option-card-link:hover .btn-book {
  filter: brightness(1.05);
}

    .option-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 14px 35px rgba(0,0,0,0.08);
    }
    .option-card img {
      width: 100%;
      aspect-ratio: 4 / 3;
      object-fit: cover;
      display: block;
    }

/* Title over image */
.option-card h3 {
  position: absolute;
  top: 38%; /* instead of 50% – keeps it in the image area */
  left: 50%;
  transform: translate(-50%, -50%);
  margin: 0;
  background: rgba(0,0,0,0.45);
  padding: 10px 18px;
  border-radius: 12px;
  border: 1px solid rgba(255,255,255,0.45);
  color: #fff;
  font-size: 1.6rem;
  font-weight: 700;
  text-align: center;
  text-shadow: 0 2px 6px rgba(0,0,0,0.55);
  z-index: 2; /* back on top of the image */
}

    @media (max-width: 460px) {
      .option-card h3 {
        font-size: 1.3rem;
        max-width: 90%;
      }
    }
.option-rating {
  margin: 8px auto 10px;
  display: flex;
  justify-content: center;     /* centers horizontally */
  align-items: center;
  gap: 6px;
  font-size: 0.95rem;
  text-align: center;
}

.option-rating .stars {
  font-size: 1.2rem;           /* star size */
}

.option-rating .rating-text {
  color: #555;
  font-size: 0.85rem;
}

.option-rating .no-reviews {
  color: #888;
  font-size: 0.8rem;
}


@media (max-width: 768px) {
  .option-rating {
    font-size: 0.85rem;
  }
}

 /* Card body */
.option-body {
  padding: 18px 18px 20px;
  text-align: center;
  background: #fff;
  position: relative;
               /* 🔼 above the title overlay */
}
    .option-body p {
      margin: 0 0 10px;
      color: #555;
      font-size: 0.95rem;
      min-height: 40px;
    }
    .price-line {
      font-weight: 700;
      color: var(--green);
      margin-bottom: 15px;
    }
    .btn-book {
      display: inline-block;
      background: var(--green);
      color: #fff;
      padding: 8px 16px;
      border-radius: 999px;
      font-weight: 600;
      font-size: 0.9rem;
    }
    .btn-book:hover {
      background: var(--green-dark);
    }
.plan-badge {
  display: inline-block;
  padding: 4px 10px;
  border-radius: 999px;
  font-size: 0.78rem;
  font-weight: 600;
  margin-bottom: 8px;
  margin-top: 4px; /* 👈 small top margin */
}


.plan-booking-marketplace {
  background: #e3f5ec;
  color: #007b5e;
}

.plan-booking-whatsapp {
  background: #e1f3ff;
  color: #0b74c9;
}

    /* ===== FOOTER (as you had it) ===== */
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
    .footer-section h4 {
      font-size: 1.5rem;
      margin-bottom: 10px;
      color: #00ffb3;
      letter-spacing: 1px;
    }
    .footer-section p,
    .footer-section a {
      color: #ddd;
      text-decoration: none;
      font-size: 0.95rem;
    }
    .footer-section a:hover { color: #00d68f; }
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
    .fb:hover { background: #1877F2; color: #fff; box-shadow: 0 0 12px #1877F2; }
    .ig:hover { background: #E4405F; color: #fff; box-shadow: 0 0 12px #E4405F; }
    .wa:hover { background: #25D366; color: #fff; box-shadow: 0 0 12px #25D366; }
    .legal {
      font-size: 0.9rem;
      color: #aaa;
    }
    .legal a {
      color: #00d68f;
      text-decoration: none;
    }
    .legal a:hover { text-decoration: underline; }
    @media (max-width: 768px) {
      .social-icon { width: 40px; height: 40px; font-size: 1.2rem; }
    }

    /* whatsapp float */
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
    .whatsapp-float i {
      line-height: 60px;
    }
    @media (max-width: 768px) {
      .whatsapp-float {
        width: 52px;
        height: 52px;
        font-size: 1.7rem;
        bottom: 18px;
        right: 18px;
      }
      .whatsapp-float i {
        line-height: 52px;
      }
    }
        /* ===== MAKE NAVBAR BIGGER ON MOBILE ===== */
@media (max-width: 768px) {

  /* Adjust navbar height and spacing */
  .navbar {
    padding: 12px 16px !important;
  }

  /* Logo smaller but still prominent */
  .navbar-brand img {
    max-height: 80px !important; /* reduced from 90px */
    width: auto;
  }

  /* Hamburger menu sizing */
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

  /* Menu links bigger and easy to tap */
  .navbar-nav .nav-link {
    font-size: 1.3rem !important;   /* comfortable mobile size */
    font-weight: 600 !important;
    padding: 14px 0 !important;
    color: #000 !important;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .navbar-nav .nav-link:hover {
    color: #ef6c00 !important;
  }

  /* Side menu (when opened on small screens) */
  .side-menu {
    padding-top: 90px !important;
  }

  .side-nav .nav-link {
    font-size: 1.4rem !important;
    font-weight: 600 !important;
    padding: 14px 0 !important;
    color: #fff !important;
  }

  .side-nav .nav-link:hover {
    color: #ef6c00 !important;
  }

  .side-nav .nav-item {
    margin-bottom: 10px;
  }
}

  </style>
</head>
<body>
<!-- header -->
<?php
include 'includes/gttranslator.php';
?>
<?php require_once __DIR__ . '/includes/navbar.php'; ?>
<!-- /header -->

<!-- HERO -->
<div class="hero">
  <img
    src="<?php echo ($cat && !empty($cat['main_image']))
              ? htmlspecialchars($cat['main_image'])
              : 'images/hero_surfing.jpg'; ?>"
    alt="<?php echo $cat ? htmlspecialchars($cat['name']) : 'Activities'; ?>"
  />
  <h1 class="hero-title">
    <?php echo $cat ? htmlspecialchars($cat['name']) : 'Activities'; ?>
  </h1>
  <p class="hero-subtitle">
    <?php
      echo ($cat && $cat['short_description'])
        ? htmlspecialchars($cat['short_description'])
        : 'Find experiences, lessons and activities in the Caribbean coast of Costa Rica.';
    ?>
  </p>
  <a href="activities.php" class="back-link">← All Activities</a>
</div>

<br><br>

<div class="page-wrap">
  <div class="option-list">
    <?php
    $hasAny = false;
    ?>


<!-- ADMIN ACTIVITIES (now from `activities`) -->
<?php if ($options && $options->num_rows): ?>
  <?php while ($o = $options->fetch_assoc()):
$hasAny = true;

// default
$img = 'images/placeholder2.jpg';

// 1) Prefer hero from activity_images (hero_file)
if (!empty($o['hero_file'])) {
    $img = $o['hero_file'];

    // 2) Then any image from activity_images
} elseif (!empty($o['any_file'])) {
    $img = $o['any_file'];

    // 3) Then hero_image from activities (old field – fallback only)
} elseif (!empty($o['hero_image'])) {
    $img = $o['hero_image'];

    // 4) Then category hero
} elseif (!empty($cat['main_image'])) {
    $img = $cat['main_image'];
}

// Normalize if it's just a filename
if (
    !preg_match('~^https?://~', $img) &&          // not full URL
    strpos($img, 'uploads/') !== 0 &&            // not starting with uploads/
    strpos($img, 'images/') !== 0               // not starting with images/
) {
    // assume just filename stored
    $img = 'uploads/activities/' . $img;
}



    // short text → prefer short_description
    if (!empty($o['short_description'])) {
        $short = $o['short_description'];
    } elseif (!empty($o['description'])) {
        $short = substr(strip_tags($o['description']), 0, 110) . '...';
    } else {
        $short = '';
    }

    // ratings
    $avg   = $o['avg_rating'] ? round($o['avg_rating'], 1) : 0;
    $count = (int)$o['review_count'];
    $roundedStars = $avg ? round($avg) : 0;
  ?>
    <div class="option-card">
      <a href="activity_detail.php?id=<?php echo (int)$o['id']; ?>" class="option-card-link">
    <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($o['title']); ?>">


        <h3><?php echo htmlspecialchars($o['title']); ?></h3>

        <div class="option-body">
          <!-- Simple badge: WhatsApp contact (we’ll later hook to plan_type) -->
          <div class="plan-badge plan-booking-whatsapp">
            Contact on WhatsApp
          </div>

          <!-- rating -->
          <div class="option-rating">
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

          <p><?php echo htmlspecialchars($short); ?></p>

          <p class="price-line">
            <?php
              if ($o['price'] !== null && $o['price'] !== '') {
                  $cur = $o['currency'] ?: 'CRC';
                  echo htmlspecialchars($cur) . ' ' . number_format($o['price'], 0);
                  if (!empty($o['duration_label'])) {
                      echo ' · ' . htmlspecialchars($o['duration_label']);
                  }
              } else {
                  echo 'Ask for price and availability';
              }
            ?>
          </p>

          <span class="btn-book">
            View details
          </span>
        </div>
      </a>
    </div>
  <?php endwhile; ?>
<?php endif; ?>

<?php if (!$hasAny): ?>
  <p>No activities found in this category.</p>
<?php endif; ?>

    <!-- PARTNER ACTIVITIES -->
    <?php if ($partnerRes && $partnerRes->num_rows): ?>
      <?php while($p = $partnerRes->fetch_assoc()):
        $hasAny = true;
        $img = !empty($p['main_image'])
          ? $p['main_image']
          : ($cat['main_image'] ?? 'images/placeholder2.jpg');
        $short = !empty($p['description'])
          ? substr(strip_tags($p['description']), 0, 110) . '...'
          : '';
      ?>
<div class="option-card">
  <a href="activity_detail.php?partner=1&id=<?php echo $p['id']; ?>" class="option-card-link">
    <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($p['title']); ?>">
    <h3><?php echo htmlspecialchars($p['title']); ?></h3>

    <div class="option-body">
      <p><?php echo $short; ?></p>

      <p class="price-line">
        <?php
          echo htmlspecialchars($p['currency']) . ' ' . number_format($p['price'], 0);
          if (!empty($p['duration_label'])) {
            echo ' · ' . htmlspecialchars($p['duration_label']);
          }
        ?>
      </p>

      <span class="btn-book">View &amp; Book</span>
    </div>
  </a>
</div>

      <?php endwhile; ?>
    <?php endif; ?>

    <?php if (!$hasAny): ?>
      <p>No activities found in this category.</p>
    <?php endif; ?>
  </div>
</div>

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


        <?php
$PAGE_WA = '50688902444';
$PAGE_WA_TEXT = 'Hola 👋 Tengo una pregunta sobre CostaRicaCaribbean.com';
include __DIR__ . '/includes/whatsapp_bubble.php';
?>

<!-- scripts -->
<script src="js/jquery-3.1.1.min.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.min.js"></script>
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

