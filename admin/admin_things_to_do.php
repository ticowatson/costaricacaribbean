<?php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
  header("Location: index.php");
  exit;
}

include '../connect.php';

?>
<?php
include('../header.php');
?>

<div class="admin-container">
    <div style="margin-bottom: 20px;">
  <a href="dashboard.php" class="btn-back">🏠 Dashboard</a>
  <a href="admin_things_to_do_categories.php" class="btn-back">🗂 Manage Categories</a>
</div>
  <h1>Manage Things to Do</h1>
<?php if (isset($_GET['success'])): ?>
  <div class="success-message">Thing to Do added successfully!</div>
<?php endif; ?>
 <button id="openAddModal" class="btn-add">+ Add New Thing to Do</button>

<!-- Add Modal -->
<div id="addModal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal('addModal')">&times;</span>
    <h2>Add New Thing to Do</h2>
   <form action="add_things_to_do.php" method="POST" enctype="multipart/form-data">
      <label>Beach:</label>
      <select name="beach_id" required>
        <?php
        $beaches = $conn->query("SELECT id, name FROM beaches ORDER BY name ASC");
        while ($b = $beaches->fetch_assoc()) {
          echo "<option value='{$b['id']}'>" . htmlspecialchars($b['name']) . "</option>";
        }
        ?>
      </select>
   
   <label>Categories (select one or more):</label>
<select name="category_ids[]" id="category_ids" multiple required>

  <?php
  $categories = $conn->query("SELECT id, name FROM things_to_do_categories ORDER BY name ASC");
  while ($cat = $categories->fetch_assoc()) {
    echo "<option value='{$cat['id']}'>" . htmlspecialchars($cat['name']) . "</option>";
  }
  ?>
</select>
 <br><hr>
<div class="form-group">
  <label for="subcategory_ids">Subcategories</label>
  <select name="subcategory_ids[]" id="subcategory_ids" class="form-control" multiple>
    <!-- Options will be populated via JS -->
  </select>
</div>

 
 
 
<label>Summary:</label>
<textarea name="summary" rows="3" required></textarea>

      <label>Name:</label>
      <input type="text" name="label" required>
 <br><hr>
      <label>URL:</label>
      <input type="url" name="url">

     <label>Main Image:</label>
<input type="file" name="image">
 <br><hr>
<label>Opening Hours:</label>
<textarea name="hours" rows="2" placeholder="e.g. Mon–Thu: 9am–7pm, Fri–Sat: 9am–10pm, Sun: Closed"></textarea>

<label>Phone:</label>
<input type="text" name="phone" placeholder="+506 1234 5678">

<label>WhatsApp:</label>
<input type="text" name="whatsapp" placeholder="50612345678">

<label>Google Maps Link:</label>
<input type="url" name="map_link" placeholder="https://maps.google.com/?q=...">
<label>Website:</label>
<input type="url" name="website" value="<?= htmlspecialchars($thing['website'] ?? '') ?>" placeholder="https://www.example.com">

<label>Facebook:</label>
<input type="url" name="facebook" value="<?= htmlspecialchars($thing['facebook'] ?? '') ?>" placeholder="https://facebook.com/yourpage">

<label>Instagram:</label>
<input type="url" name="instagram" value="<?= htmlspecialchars($thing['instagram'] ?? '') ?>" placeholder="https://instagram.com/yourprofile">
<bR>
<label for="image_type">Choose type of images:</label>
<select name="image_type" id="image_type" class="form-control">
  <option value="gallery">Gallery</option>
  <option value="menu">Menu (for restaurants)</option>
</select>
<label>Upload up to 6 images:</label>
<input type="file" name="images[]" multiple accept="image/*" class="form-control">

<br><hr>
<button type="submit" class="btn-save">Save</button>
    </form>
  </div>
    
</div>
 
 
  <table class="admin-table">
 <thead>
  <tr>
    <th>Image</th> <!-- NEW COLUMN -->
    <th>Label</th>
    <th>Beach</th>
    <th>Category</th>
    <th>Subcategories</th>

    <th>URL</th>
    <th>Actions</th>
  </tr>
</thead>
<tbody>
  <?php
$sql = "
  SELECT 
    t.id, t.label, t.url, t.image_url, b.name AS beach, 
    GROUP_CONCAT(DISTINCT c.name ORDER BY c.name SEPARATOR ', ') AS categories,
    GROUP_CONCAT(DISTINCT s.name ORDER BY s.name SEPARATOR ', ') AS subcategories
  FROM things_to_do t
  LEFT JOIN beaches b ON t.beach_id = b.id
  LEFT JOIN things_to_do_category_links l ON t.id = l.thing_id
  LEFT JOIN things_to_do_categories c ON l.category_id = c.id
  LEFT JOIN things_to_do_subcategory_links scl ON t.id = scl.thing_id
  LEFT JOIN things_to_do_subcategories s ON scl.subcategory_id = s.id
  GROUP BY t.id, t.label, t.url, t.image_url, b.name
  ORDER BY b.name, t.label
";
  $result = $conn->query($sql);
  while ($row = $result->fetch_assoc()):
  ?>
  <tr>
  <td>
    <img src="../<?php echo htmlspecialchars($row['image_url'] ?? '/images/default-thing.jpg'); ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 6px;">
  </td>
  <td><?php echo htmlspecialchars($row['label']); ?></td>
  <td><?php echo htmlspecialchars($row['beach']); ?></td>
  <td><?php echo htmlspecialchars($row['categories']); ?></td>
  <td><?php echo htmlspecialchars($row['subcategories']); ?></td>
  <td><a href="<?php echo htmlspecialchars($row['url']); ?>" target="_blank">View</a></td>
  <td>
    <a class="btn-edit" href="edit_thing_to_do.php?id=<?php echo $row['id']; ?>">Edit</a>
    <a class="btn-delete" href="delete_thing_to_do.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?');">Delete</a>
  </td>
</tr>

  <?php endwhile; ?>
</tbody>
  </table>
</div>
<style>
.success-message {
  background: #d4edda;
  color: #155724;
  padding: 10px 15px;
  border-radius: 4px;
  border: 1px solid #c3e6cb;
  margin-bottom: 20px;
}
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
<script>
document.addEventListener("DOMContentLoaded", function () {
  const categorySelect = document.getElementById('category_ids');
  const subcatSelect = document.getElementById('subcategory_ids');

  categorySelect.addEventListener('change', function () {
    const selected = Array.from(categorySelect.selectedOptions).map(opt => opt.value);
    subcatSelect.innerHTML = '<option disabled>Loading...</option>';

    fetch('get_subcategories_by_categories.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ category_ids: selected })
    })
    .then(res => res.json())
    .then(data => {
      subcatSelect.innerHTML = '';
      data.forEach(sub => {
        const option = document.createElement('option');
        option.value = sub.id;
        option.textContent = sub.name;
        subcatSelect.appendChild(option);
      });
    });
  });
});
</script>
