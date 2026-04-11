<?php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
  header("Location: index.php");
  exit;
}
include '../connect.php';

$id = intval($_GET['id'] ?? 0);

// Fetch thing to do
$stmt = $conn->prepare("SELECT * FROM things_to_do WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$thing = $result->fetch_assoc();

if (!$thing) {
  echo "<p>Thing to do not found.</p>";
  exit;
}

// Fetch linked categories
$linked_result = $conn->query("SELECT category_id FROM things_to_do_category_links WHERE thing_id = $id");
$linked_categories = [];

while ($row = $linked_result->fetch_assoc()) {
  $linked_categories[] = $row['category_id'];
}
$linked_subcategories = [];
$sub_result = $conn->query("SELECT subcategory_id FROM things_to_do_subcategory_links WHERE thing_id = $id");
while ($row = $sub_result->fetch_assoc()) {
  $linked_subcategories[] = $row['subcategory_id'];
}


// Fetch existing gallery/menu images
$existing_images = [];
$result_images = $conn->query("SELECT * FROM things_to_do_images WHERE thing_id = $id ORDER BY id ASC");
while ($img = $result_images->fetch_assoc()) {
  $existing_images[] = $img;
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $beach_id = $_POST['beach_id'];
  $label = $_POST['label'];
  $summary = $_POST['summary'];
  $url = $_POST['url'];
  $hours = $_POST['hours'];
  $phone = $_POST['phone'];
  $whatsapp = $_POST['whatsapp'];
  $map_link = $_POST['map_link'];
  $category_ids = $_POST['category_ids'] ?? [];
  $image_url = $thing['image_url'];
  $website = $conn->real_escape_string($_POST['website'] ?? '');
  $facebook = $conn->real_escape_string($_POST['facebook'] ?? '');
  $instagram = $conn->real_escape_string($_POST['instagram'] ?? '');
$subcategory_ids = $_POST['subcategory_ids'] ?? [];
  if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $filename = uniqid("thing_") . "_" . basename($_FILES['image']['name']);
    $target_path = "../images/" . $filename;
    if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
      $image_url = "images/" . $filename;
    }
  }

  $update = $conn->prepare("UPDATE things_to_do 
    SET beach_id=?, label=?, summary=?, url=?, image_url=?, hours=?, phone=?, whatsapp=?, map_link=?, website=?, facebook=?, instagram=? 
    WHERE id=?");
  $update->bind_param(
    "isssssssssssi", 
    $beach_id, $label, $summary, $url, $image_url, $hours, $phone, $whatsapp, $map_link,
    $website, $facebook, $instagram, $id
  );
  $update->execute();

  $conn->query("DELETE FROM things_to_do_category_links WHERE thing_id = $id");
  if (!empty($category_ids)) {
    $link_stmt = $conn->prepare("INSERT INTO things_to_do_category_links (thing_id, category_id) VALUES (?, ?)");
    foreach ($category_ids as $cat_id) {
      $cat_id = intval($cat_id);
      $link_stmt->bind_param("ii", $id, $cat_id);
      $link_stmt->execute();
    }
    $link_stmt->close();
  }

  
  // Clear and re-insert subcategory links
$conn->query("DELETE FROM things_to_do_subcategory_links WHERE thing_id = $id");

if (!empty($subcategory_ids)) {
  $sub_stmt = $conn->prepare("INSERT INTO things_to_do_subcategory_links (thing_id, subcategory_id) VALUES (?, ?)");
  foreach ($subcategory_ids as $sub_id) {
    $sub_id = intval($sub_id);
    $sub_stmt->bind_param("ii", $id, $sub_id);
    $sub_stmt->execute();
  }
  $sub_stmt->close();
}

  $conn->query("DELETE FROM things_to_do_images WHERE thing_id = $id");

  $image_type = $_POST['image_type'] ?? 'gallery';
  $captions = $_POST['captions'] ?? [];
  $images = $_FILES['images'] ?? [];
  $target_dir = "../images/";

  for ($i = 0; $i < count($images['name']); $i++) {
    if ($images['error'][$i] === UPLOAD_ERR_OK && !empty($images['name'][$i])) {
      $filename = uniqid("img_") . "_" . basename($images['name'][$i]);
      $target_file = $target_dir . $filename;
      if (move_uploaded_file($images['tmp_name'][$i], $target_file)) {
        $image_path = "images/" . $filename;
        $caption = $conn->real_escape_string($captions[$i]);
        $img_stmt = $conn->prepare("INSERT INTO things_to_do_images (thing_id, image_path, caption, type) VALUES (?, ?, ?, ?)");
        $img_stmt->bind_param("isss", $id, $image_path, $caption, $image_type);
        $img_stmt->execute();
      }
    }
  }

  header("Location: admin_things_to_do.php?success=1");
  exit;
}
?>

<?php include('../header.php'); ?>
<div class="admin-container">
  <div style="margin-bottom: 20px;">
    <a href="admin_things_to_do.php" class="btn-back">← Back</a>
    <a href="dashboard.php" class="btn-back">🏠 Dashboard</a>
    <a href="admin_things_to_do_categories.php" class="btn-back">🗂 Manage Categories</a>
  </div>
  <h1>Edit Thing to Do</h1>
  <form method="post" enctype="multipart/form-data" class="admin-form">
    <label>Beach:</label>
    <select name="beach_id" required>
      <?php
      $beaches = $conn->query("SELECT id, name FROM beaches ORDER BY name ASC");
      while ($b = $beaches->fetch_assoc()) {
        $selected = $b['id'] == $thing['beach_id'] ? 'selected' : '';
        echo "<option value='{$b['id']}' $selected>" . htmlspecialchars($b['name']) . "</option>";
      }
      ?>
    </select>

    <label>Categories (select one or more):</label>
    <select name="category_ids[]" multiple required>
      <?php
      $categories = $conn->query("SELECT id, name FROM things_to_do_categories ORDER BY name ASC");
      while ($cat = $categories->fetch_assoc()) {
        $selected = in_array($cat['id'], $linked_categories) ? 'selected' : '';
        echo "<option value='{$cat['id']}' $selected>" . htmlspecialchars($cat['name']) . "</option>";
      }
      ?>
    </select>
<label>Subcategories (select one or more):</label>
<select name="subcategory_ids[]" multiple>
  <?php
  $subcats = $conn->query("SELECT id, name FROM things_to_do_subcategories ORDER BY name ASC");
  while ($sub = $subcats->fetch_assoc()) {
    $selected = in_array($sub['id'], $linked_subcategories ?? []) ? 'selected' : '';
    echo "<option value='{$sub['id']}' $selected>" . htmlspecialchars($sub['name']) . "</option>";
  }
  ?>
</select>
    <label>Label:</label>
    <input type="text" name="label" value="<?= htmlspecialchars($thing['label']) ?>" required>

    <label>Summary:</label>
    <textarea name="summary" rows="3"><?= htmlspecialchars($thing['summary']) ?></textarea>

    <label>URL:</label>
    <input type="url" name="url" value="<?= htmlspecialchars($thing['url']) ?>">

    <label>Current Image:</label><br>
    <?php if (!empty($thing['image_url'])): ?>
      <img src="../<?= htmlspecialchars($thing['image_url']) ?>" style="width:120px;height:auto;margin:10px 0;">
    <?php else: ?>
      <p>No image uploaded.</p>
    <?php endif; ?>

    <label>Replace Image:</label>
    <input type="file" name="image"><br>

    <label>Opening Hours:</label>
    <textarea name="hours" rows="2"><?= htmlspecialchars($thing['hours']) ?></textarea>

    <label>Phone:</label>
    <input type="text" name="phone" value="<?= htmlspecialchars($thing['phone']) ?>">

    <label>WhatsApp:</label>
    <input type="text" name="whatsapp" value="<?= htmlspecialchars($thing['whatsapp']) ?>">

    <label>Google Maps Link:</label>
    <input type="url" name="map_link" value="<?= htmlspecialchars($thing['map_link']) ?>">
    <label>Website:</label>
<input type="url" name="website" value="<?= htmlspecialchars($thing['website'] ?? '') ?>" placeholder="https://www.example.com">

<label>Facebook:</label>
<input type="url" name="facebook" value="<?= htmlspecialchars($thing['facebook'] ?? '') ?>" placeholder="https://facebook.com/yourpage">

<label>Instagram:</label>
<input type="url" name="instagram" value="<?= htmlspecialchars($thing['instagram'] ?? '') ?>" placeholder="https://instagram.com/yourprofile">
<hr>
<h3>Gallery / Menu Images</h3>

<?php
$image_type_current = $existing_images[0]['type'] ?? 'gallery';
?>
<label>Image Type:</label>
<select name="image_type" required>
  <option value="gallery" <?= $image_type_current === 'gallery' ? 'selected' : '' ?>>Gallery</option>
  <option value="menu" <?= $image_type_current === 'menu' ? 'selected' : '' ?>>Menu</option>
</select>

<?php for ($i = 0; $i < 6; $i++): 
  $img = $existing_images[$i] ?? null;
?>
  <div style="margin-bottom: 15px; border: 1px solid #ccc; padding: 10px;">
    <label>Image <?= $i + 1 ?>:</label><br>

    <?php if ($img): ?>
      <img src="../<?= htmlspecialchars($img['image_path']) ?>" style="max-width: 120px; display:block; margin-bottom:8px;">
      <input type="hidden" name="existing_ids[]" value="<?= $img['id'] ?>">
    <?php endif; ?>

    <input type="file" name="images[]"><br>

    <label>Caption:</label>
    <input type="text" name="captions[]" value="<?= $img ? htmlspecialchars($img['caption']) : '' ?>" placeholder="Image caption">
  </div>
<?php endfor; ?>



    <button type="submit" class="btn-save">Update</button>
    <a href="admin_things_to_do.php" class="btn-cancel">Cancel</a>
  </form>
</div>
<style>
.btn-back {
  display: inline-block;
  background-color: #eee;
  color: #333;
  text-decoration: none;
  padding: 8px 12px;
  border-radius: 6px;
  margin-right: 10px;
  font-size: 0.95em;
  border: 1px solid #ccc;
  transition: background 0.2s ease;
}
.btn-back:hover {
  background-color: #ddd;
}
</style>
<?php include('../footer.php'); ?>
