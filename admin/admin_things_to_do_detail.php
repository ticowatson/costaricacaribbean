<?php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
  header("Location: ../index.php");
  exit;
}
include '../connect.php';
include('../header.php');
?>

<div class="admin-container">
  <h1>Manage Detailed Content for Things to Do</h1>

  <div class="nav-links">
    <a href="dashboard.php">&larr; Back to Dashboard</a>
    <a href="admin_things_to_do.php">&larr; Back to Things to Do</a>
  </div>

  <button id="openAddModal" class="btn-add">+ Add New Detail</button>

  <table class="admin-table">
    <thead>
      <tr>
        <th>Thing to Do</th>
        <th>Beach</th>
        <th>Category</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $sql = "SELECT d.thing_id, t.label, t.beach_id, t.category_id, b.name AS beach, c.name AS category
              FROM things_to_do_content d
              LEFT JOIN things_to_do t ON d.thing_id = t.id
              LEFT JOIN beaches b ON t.beach_id = b.id
              LEFT JOIN things_to_do_categories c ON t.category_id = c.id
              ORDER BY b.name, c.name, t.label";
      $result = $conn->query($sql);
      while ($row = $result->fetch_assoc()):
      ?>
        <tr>
          <td><?php echo htmlspecialchars($row['label']); ?></td>
          <td><?php echo htmlspecialchars($row['beach']); ?></td>
          <td><?php echo htmlspecialchars($row['category']); ?></td>
          <td>
            <button 
              class="btn-edit" 
              onclick="openEditModal(<?php echo $row['thing_id']; ?>)">Edit</button>
            <button 
              class="btn-delete" 
              onclick="openDeleteModal(<?php echo $row['thing_id']; ?>)">Delete</button>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<!-- Add Detail Modal -->
<!-- Add Detail Modal -->
<div id="addDetailModal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal('addDetailModal')">&times;</span>
    <h2>Add Detailed Content</h2>
    <form action="add_things_to_do_detail.php" method="POST" enctype="multipart/form-data">
      <label>Thing to Do:</label>
      <select name="thing_id" required>
        <?php
        $things = $conn->query("SELECT t.id, t.label, b.name AS beach, c.name AS category FROM things_to_do t LEFT JOIN beaches b ON t.beach_id = b.id LEFT JOIN things_to_do_categories c ON t.category_id = c.id ORDER BY b.name, c.name, t.label");
        while ($t = $things->fetch_assoc()) {
          echo "<option value='{$t['id']}'>" . htmlspecialchars("{$t['label']} ({$t['beach']} - {$t['category']})") . "</option>";
        }
        ?>
      </select>

      <label>Paragraph:</label>
      <textarea name="paragraph" rows="4" required></textarea>

      <?php for ($i = 1; $i <= 4; $i++): ?>
        <label>Image <?php echo $i; ?>:</label>
        <input type="file" name="image<?php echo $i; ?>">

        <label>Caption <?php echo $i; ?>:</label>
        <input type="text" name="caption<?php echo $i; ?>">
      <?php endfor; ?>

      <button type="submit" class="btn-save">Save Detail</button>
    </form>
  </div>
</div>
 
<!-- Edit Detail Modal -->
<div id="editModal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal('editModal')">&times;</span>
    <h2>Edit Detailed Content</h2>
    <form id="editForm" action="edit_things_to_do_detail.php" method="POST" enctype="multipart/form-data">
      <input type="hidden" name="thing_id" id="editThingId">

      <label>Paragraph:</label>
      <textarea name="paragraph" id="editParagraph" rows="4" required></textarea>

      <?php for ($i = 1; $i <= 4; $i++): ?>
        <label>Image <?php echo $i; ?>:</label>
        <input type="file" name="image<?php echo $i; ?>">
        <div id="currentImage<?php echo $i; ?>"></div>

        <label>Caption <?php echo $i; ?>:</label>
        <input type="text" name="caption<?php echo $i; ?>" id="caption<?php echo $i; ?>">
      <?php endfor; ?>

      <button type="submit" class="btn-save">Update Detail</button>
    </form>
  </div>
</div>

<?php include('../footer.php'); ?>

<style>
.nav-links {
  margin-bottom: 20px;
}
.nav-links a {
  margin-right: 15px;
  color: #007bff;
  text-decoration: none;
  font-weight: bold;
}
.nav-links a:hover {
  text-decoration: underline;
}
.modal {
  display: none;
  position: fixed;
  z-index: 9999;
  left: 0; top: 0;
  width: 100%; height: 100%;
  background: rgba(0,0,0,0.5);
  overflow: auto;
}
.modal-content {
  background: white;
  margin: 5% auto;
  padding: 20px;
  max-width: 600px;
  border-radius: 8px;
}
</style>

<script>
function openAddDetailModal() {
  document.getElementById("addDetailModal").style.display = "block";
}

function closeModal(id) {
  document.getElementById(id).style.display = "none";
}

function openDeleteModal(id) {
  if (confirm('Are you sure you want to delete this detail?')) {
    window.location.href = 'delete_things_to_do_detail.php?thing_id=' + id;
  }
}

// Initialize modal open button
document.getElementById("openAddModal").addEventListener("click", openAddDetailModal);

// Close modal when clicking outside
window.onclick = function(event) {
  const modal = document.getElementById("addDetailModal");
  if (event.target === modal) {
    modal.style.display = "none";
  }
}
</script>
<script>
function openEditModal(thingId) {
  fetch('get_thing_to_do_detail.php?thing_id=' + thingId)
    .then(response => response.json())
    .then(data => {
      document.getElementById('editThingId').value = thingId;
      document.getElementById('editParagraph').value = data.paragraph || '';

      for (let i = 1; i <= 4; i++) {
        const captionInput = document.getElementById('caption' + i);
        captionInput.value = data['caption' + i] || '';

        const currentImage = document.getElementById('currentImage' + i);
        if (data['image' + i]) {
          currentImage.innerHTML = `<p><strong>Current:</strong><br><img src="${data['image' + i]}" style="max-width:100px;"></p>`;
        } else {
          currentImage.innerHTML = '';
        }
      }

      document.getElementById('editModal').style.display = 'block';
    });
}
window.onclick = function(event) {
  const addModal = document.getElementById("addDetailModal");
  const editModal = document.getElementById("editModal");

  if (event.target === addModal) addModal.style.display = "none";
  if (event.target === editModal) editModal.style.display = "none";
};
</script>

