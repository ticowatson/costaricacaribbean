<?php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
  header("Location: index.php");
  exit;
}

include '../connect.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  die("Invalid image ID.");
}

$id = (int)$_GET['id'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $caption = $conn->real_escape_string($_POST['caption'] ?? '');
  $alt_text = $conn->real_escape_string($_POST['alt_text'] ?? '');
  $modal_order = (int)($_POST['modal_order'] ?? 0);
  $image_file = $_FILES['image'] ?? null;

  if ($image_file && $image_file['error'] === UPLOAD_ERR_OK) {
    $tmp_name = $image_file['tmp_name'];
    $filename = uniqid('img_') . '_' . basename($image_file['name']);
    move_uploaded_file($tmp_name, "../beach/images/$filename");

    // Replace image and update data
    $conn->query("UPDATE beach_images SET filename = '$filename', caption = '$caption', alt_text = '$alt_text', modal_order = $modal_order WHERE id = $id");
  } else {
    // Only update text fields
    $conn->query("UPDATE beach_images SET caption = '$caption', alt_text = '$alt_text', modal_order = $modal_order WHERE id = $id");
  }

  header("Location: manage_image_beach.php?updated=1");
  exit;
}

// Fetch existing image data
$result = $conn->query("SELECT * FROM beach_images WHERE id = $id LIMIT 1");
$image = $result->fetch_assoc();
if (!$image) {
  die("Image not found.");
}

include('../header.php');
?>

<div class="admin-container">
  <h1>Edit Beach Image</h1>

  <form method="POST" enctype="multipart/form-data">
    <p><strong>Current Image:</strong></p>
    <img src="../beach/images/<?php echo htmlspecialchars($image['filename']); ?>" style="width:200px;height:auto;"><br><br>

    <label>New Image (optional):</label>
    <input type="file" name="image"><br><br>

    <label>Caption:</label>
    <input type="text" name="caption" value="<?php echo htmlspecialchars($image['caption']); ?>" required><br><br>

    <label>Alt Text:</label>
    <input type="text" name="alt_text" value="<?php echo htmlspecialchars($image['alt_text']); ?>"><br><br>

    <label>Modal Order:</label>
    <input type="number" name="modal_order" value="<?php echo (int)$image['modal_order']; ?>"><br><br>

    <button type="submit" class="btn-save">Save Changes</button>
    <a href="manage_image_beach.php" class="btn-cancel">Cancel</a>
  </form>
</div>

<?php include('../footer.php'); ?>