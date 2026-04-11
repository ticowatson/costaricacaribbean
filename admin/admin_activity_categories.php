<?php
// admin_activity_categories.php
// show list + modals to add/edit

include '../connect.php'; // adjust path if needed

$cats = $conn->query("SELECT * FROM activity_categories ORDER BY display_order, name");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin – Activity Categories</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
    <?php include 'admin_nav.php'; ?>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Activity Categories</h1>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">Add Category</button>
    </div>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Image</th>
                <th>Name</th>
                <th>Slug</th>
                <th>Active</th>
                <th>Order</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = $cats->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td>
                    <?php if ($row['main_image']): ?>
                        <img src="<?php echo $row['main_image']; ?>" style="width:60px;height:40px;object-fit:cover;">
                    <?php endif; ?>
                </td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['slug']; ?></td>
                <td><?php echo $row['is_active'] ? 'Yes' : 'No'; ?></td>
                <td><?php echo $row['display_order']; ?></td>
                <td>
                    <button class="btn btn-sm btn-warning"
                        data-bs-toggle="modal"
                        data-bs-target="#editCategoryModal"
                        data-id="<?php echo $row['id']; ?>"
                        data-name="<?php echo htmlspecialchars($row['name']); ?>"
                        data-slug="<?php echo htmlspecialchars($row['slug']); ?>"
                        data-img="../<?php echo htmlspecialchars($row['main_image']); ?>"
                        data-desc="<?php echo htmlspecialchars($row['short_description']); ?>"
                        data-active="<?php echo $row['is_active']; ?>"
                        data-order="<?php echo $row['display_order']; ?>"
                    >Edit</button>
                    <a class="btn btn-sm btn-danger" href="delete_activity_category.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this category?')">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <!-- Add Modal -->
    <div class="modal fade" id="addCategoryModal" tabindex="-1">
      <div class="modal-dialog">
        <form class="modal-content" method="post" action="add_activity_category.php" enctype="multipart/form-data">
          <div class="modal-header">
            <h5 class="modal-title">Add Activity Category</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
                <div class="mb-3">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Slug</label>
                    <input type="text" name="slug" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Short description</label>
                    <textarea name="short_description" class="form-control"></textarea>
                </div>
                <div class="mb-3">
                    <label>Main Image</label>
                    <input type="file" name="main_image" class="form-control">
                    <small class="text-muted">Recommended square image</small>
                </div>
                <div class="mb-3">
                    <label>Display order</label>
                    <input type="number" name="display_order" class="form-control" value="0">
                </div>
                <div class="mb-3">
                    <label>Active</label>
                    <select name="is_active" class="form-control">
                        <option value="1">Yes</option>
                        <option value="0">No</option>
                    </select>
                </div>
          </div>
          <div class="modal-footer">
            <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button class="btn btn-primary" type="submit">Save</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editCategoryModal" tabindex="-1">
      <div class="modal-dialog">
        <form class="modal-content" method="post" action="edit_activity_category.php" enctype="multipart/form-data">
          <div class="modal-header">
            <h5 class="modal-title">Edit Activity Category</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
                <input type="hidden" name="id" id="edit-id">
                <div class="mb-3">
                    <label>Name</label>
                    <input type="text" name="name" id="edit-name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Slug</label>
                    <input type="text" name="slug" id="edit-slug" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Short description</label>
                    <textarea name="short_description" id="edit-desc" class="form-control"></textarea>
                </div>
                <div class="mb-3">
                    <label>Main Image (upload to replace)</label>
                    <input type="file" name="main_image" class="form-control">
                    <input type="hidden" name="current_image" id="edit-img">
                </div>
                <div class="mb-3">
                    <label>Display order</label>
                    <input type="number" name="display_order" id="edit-order" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Active</label>
                    <select name="is_active" id="edit-active" class="form-control">
                        <option value="1">Yes</option>
                        <option value="0">No</option>
                    </select>
                </div>
          </div>
          <div class="modal-footer">
            <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button class="btn btn-primary" type="submit">Save changes</button>
          </div>
        </form>
      </div>
    </div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
const editModal = document.getElementById('editCategoryModal');
editModal.addEventListener('show.bs.modal', function (event) {
  const btn = event.relatedTarget;
  document.getElementById('edit-id').value = btn.getAttribute('data-id');
  document.getElementById('edit-name').value = btn.getAttribute('data-name');
  document.getElementById('edit-slug').value = btn.getAttribute('data-slug');
  document.getElementById('edit-desc').value = btn.getAttribute('data-desc');
  document.getElementById('edit-img').value = btn.getAttribute('data-img');
  document.getElementById('edit-order').value = btn.getAttribute('data-order');
  document.getElementById('edit-active').value = btn.getAttribute('data-active');
});
</script>
</body>
</html>

