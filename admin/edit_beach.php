<?php
// admin/edit_beach.php
require_once 'admin_header.php';
require_once '../connect.php';

function slugify($text) {
  $text = trim($text);
  if ($text === '') return '';
  $text = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
  $text = strtolower($text);
  $text = preg_replace('/[^a-z0-9]+/', '-', $text);
  return trim($text, '-');
}

function normalize_keywords(string $raw): string {
  $raw = trim($raw);
  if ($raw === '') return '';
  $parts = array_map('trim', explode(',', $raw));
  $parts = array_filter($parts, fn($k) => $k !== '');
  $parts = array_map(fn($k) => mb_strtolower($k, 'UTF-8'), $parts);
  $parts = array_values(array_unique($parts));
  return implode(', ', $parts);
}

function uniqueSlugBeach($conn, $slug, $excludeId = 0) {
  $base = $slug;
  $i = 2;
  while (true) {
    $safe = $conn->real_escape_string($slug);
    $sql = "SELECT id FROM beaches WHERE slug='$safe'";
    if ($excludeId > 0) $sql .= " AND id <> " . (int)$excludeId;
    $sql .= " LIMIT 1";
    $q = $conn->query($sql);
    if (!$q || $q->num_rows === 0) return $slug;
    $slug = $base . '-' . $i;
    $i++;
  }
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
  header("Location: admin_create_beach.php?msg=" . urlencode("Invalid beach id."));
  exit;
}

// Load beach
$stmt = $conn->prepare("SELECT * FROM beaches WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$beach = $res ? $res->fetch_assoc() : null;
$stmt->close();

if (!$beach) {
  header("Location: admin_create_beach.php?msg=" . urlencode("Beach not found."));
  exit;
}
?>

<div class="d-flex align-items-center justify-content-between mb-3">
  <div>
    <h1 class="h3 mb-1">Edit Beach</h1>
    <div class="text-muted">Update the main beach page content + keywords used for search and AI.</div>
  </div>
  <div class="d-flex gap-2">
    <a href="admin_create_beach.php" class="btn btn-outline-secondary">&larr; Back</a>
    <a href="add_image_beach.php?beach_id=<?= (int)$beach['id'] ?>" class="btn btn-outline-secondary">Gallery Images</a>
  </div>
</div>

<div class="admin-card p-3">
  <form action="update_beach.php" method="POST">
    <input type="hidden" name="id" value="<?= (int)$beach['id'] ?>">

    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label fw-semibold">Name</label>
        <input type="text" name="name" class="form-control" required
               value="<?= htmlspecialchars($beach['name'] ?? '') ?>">
      </div>

      <div class="col-md-6">
        <label class="form-label fw-semibold">Slug (URL)</label>
        <input type="text" name="slug" class="form-control" required
               value="<?= htmlspecialchars($beach['slug'] ?? '') ?>">
        <div class="form-text">Example: manzanillo</div>
      </div>

      <div class="col-12">
        <label class="form-label fw-semibold">Hero Class</label>
        <input type="text" name="hero_class" class="form-control"
               value="<?= htmlspecialchars($beach['hero_class'] ?? '') ?>"
               placeholder="hero-manzanillo">
      </div>

      <div class="col-12">
        <label class="form-label fw-semibold">Description 1</label>
        <textarea name="description1" class="form-control" rows="5" required><?= htmlspecialchars($beach['description1'] ?? '') ?></textarea>
      </div>

      <div class="col-12">
        <label class="form-label fw-semibold">Description 2</label>
        <textarea name="description2" class="form-control" rows="5"><?= htmlspecialchars($beach['description2'] ?? '') ?></textarea>
      </div>

      <div class="col-12">
        <label class="form-label fw-semibold">Keywords (comma separated)</label>
        <textarea name="keywords" class="form-control" rows="2"
          placeholder="manzanillo, playa, snorkeling, surf, wildlife"><?= htmlspecialchars($beach['keywords'] ?? '') ?></textarea>
        <div class="form-text">We’ll normalize to lowercase + remove duplicates on save.</div>
      </div>
    </div>

    <div class="d-flex justify-content-end gap-2 mt-3">
      <a href="admin_create_beach.php" class="btn btn-outline-secondary">Cancel</a>
      <button type="submit" class="btn btn-primary">Update Beach</button>
    </div>
  </form>
</div>

<?php require_once 'admin_footer.php'; ?>
