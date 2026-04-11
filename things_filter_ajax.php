<?php
include 'connect.php';

$beach_id = $_GET['beach_id'] ?? '';
$category_id = $_GET['category_id'] ?? '';

// NEW QUERY using the many-to-many structure
$sql = "
  SELECT 
    t.*, 
    b.name AS beach_name,
    GROUP_CONCAT(DISTINCT c.name ORDER BY c.name SEPARATOR ', ') AS category_names
  FROM things_to_do t
  LEFT JOIN beaches b ON t.beach_id = b.id
  LEFT JOIN things_to_do_category_links l ON t.id = l.thing_id
  LEFT JOIN things_to_do_categories c ON l.category_id = c.id
  WHERE 1
";

if ($beach_id !== '') {
    $sql .= " AND t.beach_id = " . intval($beach_id);
}
if ($category_id !== '') {
    $sql .= " AND EXISTS (
      SELECT 1 FROM things_to_do_category_links l2 
      WHERE l2.thing_id = t.id AND l2.category_id = " . intval($category_id) . "
    )";
}

$sql .= " GROUP BY t.id ORDER BY t.label";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()):
?>
  <div class="thing-card">
    <img src="../<?php echo htmlspecialchars($row['image_url'] ?? '/images/default-thing.jpg'); ?>" alt="<?php echo htmlspecialchars($row['label']); ?>">
    <div class="thing-card-body">
      <h3><?php echo htmlspecialchars($row['label']); ?></h3>
      <p class="summary"><?php echo htmlspecialchars($row['summary']); ?></p>
      <p class="category">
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

        <?php echo htmlspecialchars($row['category_names']); ?> - <?php echo htmlspecialchars($row['beach_name']); ?>
      </p>
      <a href="things_to_do_detail.php?id=<?php echo $row['id']; ?>" class="btn-view">View</a>
    </div>
  </div>
<?php endwhile; ?>
