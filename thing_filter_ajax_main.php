<?php
include 'connect.php';

$beach_id = $_GET['beach_id'] ?? '';
$category_id = $_GET['category_id'] ?? '';
$subcategory_id = $_GET['subcategory_id'] ?? '';

$sql = "
  SELECT 
    t.*, 
    b.name AS beach_name,
    GROUP_CONCAT(DISTINCT c.name ORDER BY c.name SEPARATOR ', ') AS category_names
  FROM things_to_do t
  LEFT JOIN beaches b ON t.beach_id = b.id
  LEFT JOIN things_to_do_category_links cl ON t.id = cl.thing_id
  LEFT JOIN things_to_do_categories c ON cl.category_id = c.id
  WHERE 1
";

if ($beach_id !== '') {
    $sql .= " AND t.beach_id = " . intval($beach_id);
}

if ($category_id !== '') {
    $sql .= " AND EXISTS (
      SELECT 1 FROM things_to_do_category_links cl2 
      WHERE cl2.thing_id = t.id AND cl2.category_id = " . intval($category_id) . "
    )";
}

if ($subcategory_id !== '') {
    $sql .= " AND EXISTS (
      SELECT 1 FROM things_to_do_subcategory_links sl 
      WHERE sl.thing_id = t.id AND sl.subcategory_id = " . intval($subcategory_id) . "
    )";
}

$sql .= " GROUP BY t.id ORDER BY t.label";

$result = $conn->query($sql);

while ($row = $result->fetch_assoc()):
    $thing_id = $row['id'];
    $row['images'] = [];

    $img_result = $conn->query("SELECT image_path, caption, type FROM things_to_do_images WHERE thing_id = $thing_id ORDER BY id ASC");
    while ($img = $img_result->fetch_assoc()) {
        $row['images'][] = $img;
    }

    $menuImages = array_filter($row['images'], fn($img) => $img['type'] === 'menu');
    $galleryImages = array_filter($row['images'], fn($img) => $img['type'] === 'gallery');
?>

<div class="thing-card">
  <img src="<?php echo htmlspecialchars($row['image_url'] ?? '/images/default-thing.jpg'); ?>" alt="<?php echo htmlspecialchars($row['label']); ?>">
  <div class="thing-card-body">
    <h3><?php echo htmlspecialchars($row['label']); ?></h3>
    <p class="summary"><?php echo htmlspecialchars($row['summary']); ?></p>

    <div class="thing-contact">
      <?php if (!empty($row['hours'])): ?>
        <p><strong>🕒 Opening Hours:</strong><ul>
          <?php foreach (explode("\n", $row['hours']) as $line): ?>
            <li><?= htmlspecialchars(trim($line)) ?></li>
          <?php endforeach; ?>
        </ul></p>
      <?php endif; ?>

      <?php if (!empty($row['phone'])): ?>
        <p><strong>📞 Phone:</strong> <?= htmlspecialchars($row['phone']) ?></p>
      <?php endif; ?>

      <?php if (!empty($row['whatsapp'])): ?>
        <p><strong>💬 WhatsApp:</strong> 
          <a href="https://wa.me/<?= htmlspecialchars($row['whatsapp']) ?>" target="_blank">Chat on WhatsApp</a>
        </p>
      <?php endif; ?>

      <?php if (!empty($row['map_link'])): ?>
        <p><strong>📍 Location:</strong><br>
          <a href="<?= htmlspecialchars($row['map_link']) ?>" target="_blank">View on Google Maps</a>
        </p>
      <?php endif; ?>
    </div>

    <?php if (!empty($row['website'])): ?>
      <p><strong>🌐 Website:</strong> 
        <a href="<?= htmlspecialchars($row['website']) ?>" target="_blank">Visit</a>
      </p>
    <?php endif; ?>

    <?php if (!empty($row['facebook'])): ?>
      <p><strong>📘 Facebook:</strong> 
        <a href="<?= htmlspecialchars($row['facebook']) ?>" target="_blank">View Page</a>
      </p>
    <?php endif; ?>

    <?php if (!empty($row['instagram'])): ?>
      <p><strong>📸 Instagram:</strong> 
        <a href="<?= htmlspecialchars($row['instagram']) ?>" target="_blank">@<?= basename(parse_url($row['instagram'], PHP_URL_PATH)) ?></a>
      </p>
    <?php endif; ?>

    <p><strong>🏝️ Category:</strong> <?= htmlspecialchars($row['category_names']) ?> - <?= htmlspecialchars($row['beach_name']) ?></p>

    <?php if (!empty($menuImages)): ?>
      <button class="btn btn-primary open-gallery-btn" 
              data-images='<?= json_encode(array_values($menuImages)) ?>' 
              data-type="menu">Check the Menu Here</button>
    <?php elseif (!empty($galleryImages)): ?>
      <button class="btn btn-secondary open-gallery-btn" 
              data-images='<?= json_encode(array_values($galleryImages)) ?>' 
              data-type="gallery">View Gallery</button>
    <?php endif; ?>
  </div>
</div>

<?php endwhile; ?>
