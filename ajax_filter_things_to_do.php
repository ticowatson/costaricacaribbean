<?php
include 'connect.php';

$beach_id = intval($_GET['beach_id'] ?? 0);
$category_id = intval($_GET['category_id'] ?? 0);
$subcategory_id = intval($_GET['subcategory_id'] ?? 0);

$sql = "
  SELECT 
    t.*, 
    b.name AS beach_name,
    GROUP_CONCAT(DISTINCT c.name ORDER BY c.name SEPARATOR ', ') AS category_names
  FROM things_to_do t
  LEFT JOIN beaches b ON t.beach_id = b.id
  LEFT JOIN things_to_do_category_links l ON t.id = l.thing_id
  LEFT JOIN things_to_do_categories c ON l.category_id = c.id
  LEFT JOIN things_to_do_subcategory_links sl ON sl.thing_id = t.id
  LEFT JOIN things_to_do_subcategories s ON sl.subcategory_id = s.id
  WHERE 1
";

if ($beach_id > 0) {
  $sql .= " AND t.beach_id = $beach_id";
}
if ($category_id > 0) {
  $sql .= " AND EXISTS (
    SELECT 1 FROM things_to_do_category_links l2
    WHERE l2.thing_id = t.id AND l2.category_id = $category_id
  )";
}
if ($subcategory_id > 0) {
  $sql .= " AND EXISTS (
    SELECT 1 FROM things_to_do_subcategory_links s2
    WHERE s2.thing_id = t.id AND s2.subcategory_id = $subcategory_id
  )";
}

$sql .= " GROUP BY t.id ORDER BY t.label";

$result = $conn->query($sql);

if ($result->num_rows === 0) {
  echo "<p>No results found for your selection.</p>";
  exit;
}

while ($row = $result->fetch_assoc()) {
  ?>
  <div class="thing-card">
    <img src="<?= htmlspecialchars($row['image_url'] ?? '/images/default-thing.jpg') ?>" alt="<?= htmlspecialchars($row['label']) ?>">
    <div class="thing-card-body">
      <h3><?= htmlspecialchars($row['label']) ?></h3>
      <p class="summary"><?= htmlspecialchars($row['summary']) ?></p>
      <div class="thing-contact">
        <?php if (!empty($row['hours'])): ?>
          <p><strong>🕒 Opening Hours:</strong><br>
            <ul>
              <?php foreach (explode("\n", $row['hours']) as $line): ?>
                <li><?= htmlspecialchars(trim($line)) ?></li>
              <?php endforeach; ?>
            </ul>
          </p>
        <?php endif; ?>
        <?php if (!empty($row['phone'])): ?><p><strong>📞 Phone:</strong> <?= htmlspecialchars($row['phone']) ?></p><?php endif; ?>
        <?php if (!empty($row['whatsapp'])): ?>
          <p><strong>💬 WhatsApp:</strong> <a href="https://wa.me/<?= htmlspecialchars($row['whatsapp']) ?>" target="_blank">Chat on WhatsApp</a></p>
        <?php endif; ?>
        <?php if (!empty($row['map_link'])): ?>
          <p><strong>📍 Location:</strong> <a href="<?= htmlspecialchars($row['map_link']) ?>" target="_blank">View on Google Maps</a></p>
        <?php endif; ?>
        <?php if (!empty($row['website'])): ?><p><strong>🌐 Website:</strong> <a href="<?= htmlspecialchars($row['website']) ?>" target="_blank">Visit</a></p><?php endif; ?>
        <?php if (!empty($row['facebook'])): ?><p><strong>📘 Facebook:</strong> <a href="<?= htmlspecialchars($row['facebook']) ?>" target="_blank">View Page</a></p><?php endif; ?>
        <?php if (!empty($row['instagram'])): ?><p><strong>📸 Instagram:</strong> <a href="<?= htmlspecialchars($row['instagram']) ?>" target="_blank">@<?= basename(parse_url($row['instagram'], PHP_URL_PATH)) ?></a></p><?php endif; ?>
      </div>
      <p class="category"><?= htmlspecialchars($row['category_names']) ?> - <?= htmlspecialchars($row['beach_name']) ?></p>
      <a href="things_to_do_detail.php?id=<?= $row['id'] ?>" class="btn-view">View</a>
    </div>
  </div>
  <?php
}
?>

