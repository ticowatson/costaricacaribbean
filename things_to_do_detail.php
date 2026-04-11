<?php
header("Location: https://costaricacaribbean.com/activities.php");
exit();
?>
<?php
session_start();
include('header_main.php');
include 'connect.php';

$id = $_GET['id'] ?? 0;
$stmt = $conn->prepare("SELECT t.label, t.image_url, b.name AS beach_name, c.name AS category_name 
                        FROM things_to_do t 
                        LEFT JOIN beaches b ON t.beach_id = b.id 
                        LEFT JOIN things_to_do_categories c ON t.category_id = c.id 
                        WHERE t.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$thing = $stmt->get_result()->fetch_assoc();

if (!$thing) {
  echo "<p>Thing to Do not found.</p>";
  include('footer.php');
  exit;
}

$content = $conn->prepare("SELECT * FROM things_to_do_content WHERE thing_id = ?");
$content->bind_param("i", $id);
$content->execute();
$content_data = $content->get_result()->fetch_assoc();
?>

<div class="hero things-to-do-hero">
  <h1><?php echo htmlspecialchars($thing['label']); ?></h1>
</div>

<div class="container with-sidebar">
  <main class="main-content">
    <button onclick="history.back()" class="btn-back">&larr; Go Back</button>

    <p><?php echo nl2br(htmlspecialchars($content_data['paragraph1'] ?? '')); ?></p>

    <div class="image-gallery">
      <?php
      $lightboxCount = 0;
      for ($i = 1; $i <= 4; $i++) {
        $img = $content_data["image$i"] ?? '';
        $caption = $content_data["caption$i"] ?? '';
        if ($img) {
          $lightboxCount++;
          echo "<figure>
                  <a href='#img{$lightboxCount}'><img src='" . htmlspecialchars($img) . "'></a>
                  <figcaption>" . htmlspecialchars($caption) . "</figcaption>
                </figure>";
        }
      }
      ?>
    </div>

    <?php
    $lightboxCount = 0;
    for ($i = 1; $i <= 4; $i++) {
      $img = $content_data["image$i"] ?? '';
      $caption = $content_data["caption$i"] ?? '';
      if ($img) {
        $lightboxCount++;
        $prev = ($lightboxCount == 1) ? $lightboxCount : $lightboxCount - 1;
        $next = $lightboxCount + 1;
        echo "<div id='img{$lightboxCount}' class='lightbox'>
                <a href='#' class='lightbox-close'>&times;</a>
                <a href='#img{$prev}' class='lightbox-nav lightbox-prev'>&#10094;</a>
                <div class='lightbox-content'>
                  <img src='" . htmlspecialchars($img) . "'>
                  <p class='lightbox-caption'>" . htmlspecialchars($caption) . "</p>
                </div>
                <a href='#img{$next}' class='lightbox-nav lightbox-next'>&#10095;</a>
              </div>";
      }
    }
    ?>

    <p><?php echo nl2br(htmlspecialchars($content_data['paragraph2'] ?? '')); ?></p>
  </main>

  <aside class="sidebar">
    <h3>Sponsored</h3>
    <div class="sponsor-grid">
      <a href="https://sponsor1.com" target="_blank" class="sponsor-card">
        <img src="/images/sample-ad.jpg" alt="Sponsor 1">
        <p>Visit Sponsor 1</p>
      </a>
      <a href="https://sponsor2.com" target="_blank" class="sponsor-card">
        <img src="/images/sample-ad2.jpg" alt="Sponsor 2">
        <p>Discover Caribbean Adventures</p>
      </a>
    </div>
  </aside>
</div>

<?php include('footer.php'); ?>
