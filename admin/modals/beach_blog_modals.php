<?php
include '../../connect.php';
$beaches = $conn->query("SELECT id, name FROM beaches ORDER BY name ASC");
?>

<!-- Add Entry Modal -->
<div id="addModal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal('addModal')">&times;</span>
    <h2>Add Blog Entry</h2>
    <form action="add_beach_blog_entry.php" method="POST" enctype="multipart/form-data">
      <label>Beach:</label>
      <select name="beach_id" required>
        <?php while ($b = $beaches->fetch_assoc()): ?>
          <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['name']) ?></option>
        <?php endwhile; ?>
      </select>

      <label>Title:</label>
      <input type="text" name="title" required>

      <label>Image:</label>
      <input type="file" name="image" required>

      <label>Paragraph 1:</label>
      <textarea name="paragraph1" rows="3" required></textarea>

      <label>Paragraph 2:</label>
      <textarea name="paragraph2" rows="3" required></textarea>

      <label>Order Position:</label>
      <input type="number" name="order_position" min="1" max="7" required>

      <button type="submit" class="btn-save">Save</button>
    </form>
  </div>
</div>

<!-- Edit Entry Modal -->
<div id="editModal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal('editModal')">&times;</span>
    <h2>Edit Blog Entry</h2>
    <form id="editForm" action="edit_beach_blog_entry.php" method="POST" enctype="multipart/form-data">
      <input type="hidden" name="id" id="editId">
<select name="beach_id" id="editBeachId" required>
  <?php
  $beaches->data_seek(0); // reset pointer
  while ($b = $beaches->fetch_assoc()):
  ?>
    <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['name']) ?></option>
  <?php endwhile; ?>
      <label>Title:</label>
      <input type="text" name="title" id="editTitle" required>

      <label>Current Image:</label>
      <div id="editCurrentImage"></div>

      <label>Change Image:</label>
      <input type="file" name="image">

      <label>Paragraph 1:</label>
      <textarea name="paragraph1" id="editParagraph1" rows="3" required></textarea>

      <label>Paragraph 2:</label>
      <textarea name="paragraph2" id="editParagraph2" rows="3" required></textarea>

      <label>Order Position:</label>
      <input type="number" name="order_position" id="editOrderPosition" min="1" max="7" required>

      <button type="submit" class="btn-save">Update</button>
    </form>
  </div>
</div>
