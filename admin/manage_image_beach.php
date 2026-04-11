<?php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
  header("Location: index.php");
  exit;
}

// Handle delete with file removal
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
  $delete_id = (int)$_GET['delete'];

  // Get filename
  $res = $conn->query("SELECT filename FROM beach_images WHERE id = $delete_id");
  if ($res && $img = $res->fetch_assoc()) {
    $filepath = "../beach/images/" . $img['filename'];
    if (file_exists($filepath)) {
      unlink($filepath); // delete the image file
    }
  }

  // Remove DB record
  $conn->query("DELETE FROM beach_images WHERE id = $delete_id");

  echo "<script>alert('Image deleted.'); window.location='manage_image_beach.php';</script>";
  exit;
}
?>

<div class="admin-container">
  <h1>Manage Beach Images</h1>

  <?php if (isset($_GET['updated'])): ?>
    <div class="success-message">Image updated successfully!</div>
  <?php elseif (isset($_GET['success'])): ?>
    <div class="success-message">Images uploaded successfully!</div>
  <?php endif; ?>

  <table class="admin-table">
    <thead>
      <tr>
        <th>Preview</th>
        <th>Beach</th>
        <th>Caption</th>
        <th>Alt Text</th>
        <th>Order</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $result = $conn->query("SELECT bi.*, b.name AS beach_name FROM beach_images bi LEFT JOIN beaches b ON bi.beach_id = b.id ORDER BY b.name, bi.modal_order ASC");
      while ($row = $result->fetch_assoc()):
      ?>
      <tr>
        <td><img src="../beach/images/<?php echo htmlspecialchars($row['filename']); ?>" style="width:100px;height:auto;"></td>
        <td><?php echo htmlspecialchars($row['beach_name']); ?></td>
        <td><?php echo htmlspecialchars($row['caption']); ?></td>
        <td><?php echo htmlspecialchars($row['alt_text']); ?></td>
        <td><?php echo (int)$row['modal_order']; ?></td>
        <td>
          <a class="btn-edit" href="edit_image_beach.php?id=<?php echo $row['id']; ?>">Edit</a>
          <a class="btn-delete" href="manage_image_beach.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this image?');">Delete</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<?php include('../footer.php'); ?>

<style>
.success-message {
  background-color: #d4edda;
  color: #155724;
  padding: 10px;
  margin: 10px 0;
  border: 1px solid #c3e6cb;
  border-radius: 4px;
}
</style>