<?php
// admin_tours.php
include '../connect.php'; // adjust path

$tours = $conn->query("SELECT * FROM tours ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin – Tours</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
  <h1 class="mb-4">Tours</h1>
  <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addTourModal">Add Tour</button>

  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>#</th>
        <th>Title</th>
        <th>Price</th>
        <th>Active</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
    <?php while($row = $tours->fetch_assoc()): ?>
      <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo htmlspecialchars($row['title']); ?></td>
        <td><?php echo isset($row['price']) ? $row['price'] : ''; ?></td>
        <td><?php echo !empty($row['is_active']) ? 'Yes' : 'No'; ?></td>
        <td>
          <button class="btn btn-sm btn-warning"
                  data-bs-toggle="modal"
                  data-bs-target="#editTourModal"
                  data-id="<?php echo $row['id']; ?>"
                  data-title="<?php echo htmlspecialchars($row['title']); ?>"
                  data-desc="<?php echo htmlspecialchars($row['description'] ?? ''); ?>"
                  data-price="<?php echo $row['price'] ?? 0; ?>"
                  data-active="<?php echo $row['is_active'] ?? 1; ?>"
          >Edit</button>
          <a href="delete_tour.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this tour?')">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>

  <!-- Add Tour Modal -->
  <div class="modal fade" id="addTourModal" tabindex="-1">
    <div class="modal-dialog">
      <form class="modal-content" action="add_tour.php" method="post">
        <div class="modal-header">
          <h5 class="modal-title">Add Tour</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label>Title</label>
            <input name="title" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control"></textarea>
          </div>
          <div class="mb-3">
            <label>Price</label>
            <input name="price" type="number" step="0.01" class="form-control" value="0">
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

  <!-- Edit Tour Modal -->
  <div class="modal fade" id="editTourModal" tabindex="-1">
    <div class="modal-dialog">
      <form class="modal-content" action="edit_tour.php" method="post">
        <div class="modal-header">
          <h5 class="modal-title">Edit Tour</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="edit-id">
          <div class="mb-3">
            <label>Title</label>
            <input name="title" id="edit-title" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Description</label>
            <textarea name="description" id="edit-desc" class="form-control"></textarea>
          </div>
          <div class="mb-3">
            <label>Price</label>
            <input name="price" id="edit-price" type="number" step="0.01" class="form-control">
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
          <button class="btn btn-primary" type="submit">Save</button>
        </div>
      </form>
    </div>
  </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
const editModal = document.getElementById('editTourModal');
editModal.addEventListener('show.bs.modal', function (event) {
  const btn = event.relatedTarget;
  document.getElementById('edit-id').value = btn.getAttribute('data-id');
  document.getElementById('edit-title').value = btn.getAttribute('data-title');
  document.getElementById('edit-desc').value = btn.getAttribute('data-desc');
  document.getElementById('edit-price').value = btn.getAttribute('data-price');
  document.getElementById('edit-active').value = btn.getAttribute('data-active');
});
</script>
</body>
</html>
