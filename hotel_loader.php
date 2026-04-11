<?php require 'functions.php';
$hotel = getHotelBySlug($_GET['slug'] ?? '');
if (!$hotel) { http_response_code(404); echo 'Hotel not found'; exit; }
function C($s){ global $hotel; return getHotelContent($hotel['id'], 'home', $s); }
?>
<!DOCTYPE html><html lang="es"><head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($hotel['name']) ?></title>
  <link rel="stylesheet" href="assets/css/style.css">
</head><body>
  <header class="hero" style="background-image:url('<?= C('hero_image_url') ?>');">
    <div class="overlay"><h1><?= C('hero_title') ?></h1><p><?= C('hero_subtitle') ?></p></div>
  </header>

  <section class="features container"><?= C('feature_1') ?><?= C('feature_2') ?><?= C('feature_3') ?></section>

  <section class="about container">
    <div class="text"><h2><?= C('about_title') ?></h2><p><?= C('about_paragraph') ?></p></div>
    <div class="image"><img src="<?= C('about_image_url') ?>" alt="About"></div>
  </section>

  <section class="rooms-preview container">
    <h2><?= C('rooms_intro_title') ?></h2><div class="rooms-list"><?= C('rooms_preview') ?></div>
  </section>

  <section class="contact-cta container"><?= C('contact_cta') ?></section>
  <footer class="site-footer">
  <div class="container">
    <p>&copy; <?= date('Y') ?> <?= htmlspecialchars($hotel['name']) ?> — Todos los derechos reservados.</p>
  </div>
</footer>
</body></html>