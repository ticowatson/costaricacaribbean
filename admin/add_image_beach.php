<?php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
  header("Location: index.php");
  exit;
}

include '../connect.php';

// Handle image upload
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $beach_id = $_POST['beach_id'];
  $slug = $_POST['slug'];
  $gallery_images = $_FILES['gallery_images'];
  $hero_image = $_FILES['hero_image'];
  $captions = $_POST['caption'] ?? [];
  $alt_texts = $_POST['alt_text'] ?? [];
  $modal_orders = $_POST['modal_order'] ?? [];

  // Upload gallery images
  for ($i = 0; $i < count($gallery_images['name']); $i++) {
    if ($gallery_images['error'][$i] === UPLOAD_ERR_OK) {
      $tmp_name = $gallery_images['tmp_name'][$i];
      $filename = uniqid('img_') . '_' . basename($gallery_images['name'][$i]);
      move_uploaded_file($tmp_name, "../beach/images/$filename");

      $caption = $conn->real_escape_string($captions[$i] ?? '');
      $alt_text = $conn->real_escape_string($alt_texts[$i] ?? '');
      $order = intval($modal_orders[$i] ?? 0);

      $conn->query("INSERT INTO beach_images (beach_id, filename, caption, alt_text, modal_order) VALUES ($beach_id, '$filename', '$caption', '$alt_text', $order)");
    }
  }

  // Upload hero image and update CSS
  if ($hero_image['error'] === UPLOAD_ERR_OK) {
    $hero_tmp = $hero_image['tmp_name'];
    $hero_filename = uniqid('hero_') . '_' . basename($hero_image['name']);
    move_uploaded_file($hero_tmp, "../beach/images/$hero_filename");

    $css_block = ".hero.$slug { background-image: url('../beach/images/$hero_filename'); background-size: cover; background-position: center; padding: 100px 0; color: white; text-align: center; }\n";
    file_put_contents("../beach/beach_styles.css", $css_block, FILE_APPEND);
  }

  header("Location: add_image_beach.php?success=1");
  exit;
}
?>

<?php include('../header.php'); ?>
<div class="admin-container">
  <h1>Upload Images to Beach</h1>
  <?php if (isset($_GET['success'])): ?>
    <div class="success-message">Images uploaded successfully!</div>
  <?php endif; ?>

  <form action="add_image_beach.php" method="POST" enctype="multipart/form-data">
    <label>Select Beach:</label>
    <select name="beach_id" required>
      <?php
      $beaches = $conn->query("SELECT id, name, slug FROM beaches ORDER BY name ASC");
      while ($b = $beaches->fetch_assoc()) {
        echo "<option value='{$b['id']}' data-slug='{$b['slug']}'>{$b['name']}</option>";
      }
      ?>
    </select>

    <input type="hidden" name="slug" id="slugInput">

    <h3>Gallery Images (up to 4)</h3>
    <?php for ($i = 0; $i < 4; $i++): ?>
      <div class="gallery-upload">
        <input type="file" name="gallery_images[]">
        <input type="text" name="caption[]" placeholder="Caption">
        <input type="text" name="alt_text[]" placeholder="Alt Text">
        <input type="number" name="modal_order[]" placeholder="Order">
      </div>
    <?php endfor; ?>

    <h3>Hero Image</h3>
    <input type="file" name="hero_image" required>

    <button type="submit" class="btn-save">Upload Images</button>
  </form>

  <p style="margin-top: 30px;"><a href="manage_image_beach.php" class="btn-edit">Manage Existing Images</a></p>
</div>
<?php include('../footer.php'); ?>

<script>
document.querySelector('select[name="beach_id"]').addEventListener('change', function () {
  var slug = this.options[this.selectedIndex].getAttribute('data-slug');
  document.getElementById('slugInput').value = slug;
});
</script>

<style>
.gallery-upload {
  margin-bottom: 10px;
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
}
.gallery-upload input[type="text"],
.gallery-upload input[type="number"] {
  flex: 1 1 30%;
}
.success-message {
  background-color: #d4edda;
  color: #155724;
  padding: 10px;
  margin: 10px 0;
  border: 1px solid #c3e6cb;
  border-radius: 4px;
}
</style>