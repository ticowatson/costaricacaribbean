<?php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
  header("Location: index.php");
  exit;
}

include '../connect.php';
include('../header.php');
?>

<div class="admin-container">
  <h1>Manage Things to Do Categories</h1>

  <div class="nav-links">
    <a href="dashboard.php">&larr; Back to Dashboard</a>
    <a href="admin_things_to_do.php">&larr; Back to Things to Do</a>
  </div>

  <?php if (isset($_GET['success'])): ?>
    <div class="success-message">Category saved successfully!</div>
  <?php endif; ?>

  <button id="openAddModal" class="btn-add">+ Add New Category</button>

  <!-- Add Category Modal -->
  <div id="addModal" class="modal">
    <div class="modal-content">
      <span class="close" onclick="closeModal('addModal')">&times;</span>
      <h2>Add New Category</h2>
      <form action="add_things_to_do_category.php" method="POST">
        <label>Name:</label>
        <input type="text" name="name" required>
        <button type="submit" class="btn-save">Save</button>
      </form>
    </div>
  </div>

  <?php
  $result = $conn->query("SELECT * FROM things_to_do_categories ORDER BY name ASC");
  $categories = $result->fetch_all(MYSQLI_ASSOC);
  ?>

  <table class="admin-table">
    <thead>
      <tr>
        <th>Name</th>
        <th>Subcategories</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($categories as $row): ?>
        <?php
        $cat_id = $row['id'];
        $sub_result = $conn->query("SELECT s.id, s.name 
    FROM things_to_do_subcategories s
    JOIN things_to_do_subcategory_category_link l ON s.id = l.subcategory_id
    WHERE l.category_id = $cat_id ORDER BY name ASC");
  $subcategories = $sub_result->fetch_all(MYSQLI_ASSOC);
        ?>
        <tr>
          <td><?php echo htmlspecialchars($row['name']); ?></td>
          <td>
            <?php foreach ($subcategories as $sub): ?>
              <div style="margin-bottom: 5px;">
                - <?php echo htmlspecialchars($sub['name']); ?>
              </div>
            <?php endforeach; ?>
            <button class="btn-add" onclick="openSubcategoryModal(<?php echo $row['id']; ?>)">+ Add Subcategory</button>
          </td>
          <td>
            <button class="btn-edit" onclick="openEditModal(<?php echo $row['id']; ?>, '<?php echo htmlspecialchars($row['name']); ?>')">Edit</button>
            <button class="btn-delete" onclick="openDeleteModal(<?php echo $row['id']; ?>)">Delete</button>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  
  <table class="admin-table">
  <thead>
    <tr>
      <th>Name</th>
      <th>Main Category</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php
$subs = $conn->query("
  SELECT s.id, s.name, l.category_id, c.name AS category_name
  FROM things_to_do_subcategories s
  JOIN things_to_do_subcategory_category_link l ON s.id = l.subcategory_id
  JOIN things_to_do_categories c ON l.category_id = c.id
  ORDER BY c.name ASC, s.name ASC
");
    while ($row = $subs->fetch_assoc()):
    ?>
      <tr>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['category_name']) ?></td>
        <td>
          <button class="btn-edit" onclick="openEditSubModal(<?= $row['id'] ?>, '<?= htmlspecialchars($row['name'], ENT_QUOTES) ?>', <?= $row['category_id'] ?>)">Edit</button>
          <button class="btn-delete" onclick="openDeleteSubModal(<?= $row['id'] ?>)">Delete</button>
        </td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>
</div>

<!-- Edit Modal -->
<div id="editModal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal('editModal')">&times;</span>
    <h2>Edit Category</h2>
    <form id="editForm" action="edit_things_to_do_category.php" method="POST">
      <input type="hidden" name="id" id="editCategoryId">
      <label>Name:</label>
      <input type="text" name="name" id="editCategoryName" required>
      <button type="submit" class="btn-save">Update</button>
    </form>
  </div>
</div>

<!-- Delete Modal -->
<div id="deleteModal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal('deleteModal')">&times;</span>
    <h2>Confirm Delete</h2>
    <p>Are you sure you want to delete this category?</p>
    <form id="deleteForm" action="delete_things_to_do_category.php" method="POST">
      <input type="hidden" name="id" id="deleteCategoryId">
      <button type="submit" class="btn-delete">Delete</button>
      <button type="button" onclick="closeModal('deleteModal')">Cancel</button>
    </form>
  </div>
</div>

<!-- Add Subcategory Modal -->
<div id="subcategoryModal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal('subcategoryModal')">&times;</span>
    <h2>Add Subcategory</h2>
    <form id="subcategoryForm" action="add_things_to_do_subcategory.php" method="POST">
      <input type="hidden" name="category_id" id="subcategoryCategoryId">
      <label>Name:</label>
      <input type="text" name="name" required>
      <button type="submit" class="btn-save">Save</button>
    </form>
  </div>
</div>

<!-- Edit Subcategory Modal -->
<div id="editSubModal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal('editSubModal')">&times;</span>
    <h2>Edit Subcategory</h2>
    <form id="editSubForm" action="edit_things_to_do_subcategory.php" method="POST">
      <input type="hidden" name="id" id="editSubId">
      
      <label>Subcategory Name:</label>
      <input type="text" name="name" id="editSubName" required>

      <label>Main Category:</label>
      <select name="category_id" id="editSubCategoryId" required>
        <?php
        $main_categories = $conn->query("SELECT id, name FROM things_to_do_categories ORDER BY name ASC");
        while ($mc = $main_categories->fetch_assoc()) {
          echo "<option value='{$mc['id']}'>" . htmlspecialchars($mc['name']) . "</option>";
        }
        ?>
      </select>

      <button type="submit" class="btn-save">Update</button>
    </form>
  </div>
</div>

<!-- Delete Subcategory Modal -->
<div id="deleteSubModal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal('deleteSubModal')">&times;</span>
    <h2>Confirm Subcategory Deletion</h2>
    <p>Are you sure you want to delete this subcategory?</p>
    <form id="deleteSubForm" action="delete_things_to_do_subcategory.php" method="POST">
      <input type="hidden" name="id" id="deleteSubId">
      <button type="submit" class="btn-delete">Delete</button>
      <button type="button" onclick="closeModal('deleteSubModal')">Cancel</button>
    </form>
  </div>
</div>
<?php include('../footer.php'); ?>

<style>
.success-message {
  background: #d4edda;
  color: #155724;
  padding: 10px;
  margin-bottom: 20px;
  border-radius: 5px;
  border: 1px solid #c3e6cb;
}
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
</style>

<script>
function closeModal(id) {
  document.getElementById(id).style.display = "none";
}

document.getElementById("openAddModal").onclick = function() {
  document.getElementById("addModal").style.display = "block";
};

function openEditModal(id, name) {
  document.getElementById("editCategoryId").value = id;
  document.getElementById("editCategoryName").value = name;
  document.getElementById("editModal").style.display = "block";
}

function openDeleteModal(id) {
  document.getElementById("deleteCategoryId").value = id;
  document.getElementById("deleteModal").style.display = "block";
}

function openSubcategoryModal(catId) {
  document.getElementById("subcategoryCategoryId").value = catId;
  document.getElementById("subcategoryModal").style.display = "block";
}

window.onclick = function(event) {
  const modals = ["addModal", "editModal", "deleteModal", "subcategoryModal"];
  modals.forEach(id => {
    const modal = document.getElementById(id);
    if (event.target === modal) closeModal(id);
  });
};

function openEditSubModal(id, name, category_id) {
  document.getElementById("editSubId").value = id;
  document.getElementById("editSubName").value = name;
  document.getElementById("editSubCategoryId").value = category_id;
  document.getElementById("editSubModal").style.display = "block";
}

function openDeleteSubModal(id) {
  document.getElementById("deleteSubId").value = id;
  document.getElementById("deleteSubModal").style.display = "block";
}

</script>
