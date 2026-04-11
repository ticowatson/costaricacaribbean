<?php
include '../connect.php';

$slug = $_GET['slug'] ?? '';
$category_id = $_GET['category_id'] ?? '';
$subcategory_id = $_GET['subcategory_id'] ?? '';

// Get the beach ID by slug
$stmt = $conn->prepare("SELECT id FROM beaches WHERE slug = ?");
$stmt->bind_param("s", $slug);
$stmt->execute();
$result = $stmt->get_result();
$beach = $result->fetch_assoc();

if (!$beach) {
  echo "<p>Beach not found.</p>";
  exit;
}

$beach_id = $beach['id'];

// Build the base SQL
$sql = "
  SELECT 
    t.*, 
    GROUP_CONCAT(DISTINCT c.name ORDER BY c.name SEPARATOR ', ') AS category_names
  FROM things_to_do t
  LEFT JOIN things_to_do_category_links l ON t.id = l.thing_id
  LEFT JOIN things_to_do_categories c ON l.category_id = c.id
";

// Add subcategory join only if needed
if (!empty($subcategory_id)) {
  $sql .= " LEFT JOIN things_to_do_subcategory_links scl ON t.id = scl.thing_id ";
}

$sql .= " WHERE t.beach_id = ?";

// Category filter
if (!empty($category_id)) {
  $sql .= " AND EXISTS (
    SELECT 1 FROM things_to_do_category_links l2
    WHERE l2.thing_id = t.id AND l2.category_id = ?
  )";
}

// Subcategory filter
if (!empty($subcategory_id)) {
  $sql .= " AND EXISTS (
    SELECT 1 FROM things_to_do_subcategory_links scl2
    WHERE scl2.thing_id = t.id AND scl2.subcategory_id = ?
  )";
}

$sql .= " GROUP BY t.id ORDER BY t.label";

// Prepare and bind parameters dynamically
if (!empty($category_id) && !empty($subcategory_id)) {
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("iii", $beach_id, $category_id, $subcategory_id);
} elseif (!empty($category_id)) {
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("ii", $beach_id, $category_id);
} elseif (!empty($subcategory_id)) {
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("ii", $beach_id, $subcategory_id);
} else {
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("i", $beach_id);
}

$stmt->execute();
$items = $stmt->get_result();

while ($row = $items->fetch_assoc()):
?>
  <div class="thing-card">
    <img src="../<?= htmlspecialchars($row['image_url'] ?? '/images/default-thing.jpg') ?>" alt="<?= htmlspecialchars($row['label']) ?>">
    <div class="thing-card-body">
      <h3><?= htmlspecialchars($row['label']) ?></h3>
      <?php if (!empty($row['summary'])): ?>
        <p class="summary"><?= htmlspecialchars($row['summary']) ?></p>
      <?php endif; ?>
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
      <p class="category"><?= htmlspecialchars($row['category_names']) ?></p>
      <a href="/costaricacaribbean/things_to_do_detail.php?id=<?= $row['id'] ?>" class="btn-view">View</a>
    </div>
  </div>
<?php endwhile; ?>
