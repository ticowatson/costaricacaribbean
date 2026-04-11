<!-- Add Tour Modal -->
<div class="modal fade" id="addTourModal" tabindex="-1" aria-labelledby="addTourModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="add_tour.php" method="post" enctype="multipart/form-data" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add New Tour</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-2">
          <label class="form-label">Title</label>
          <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-2">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control" required></textarea>
        </div>
        <div class="mb-2">
          <label class="form-label">Price (₡)</label>
          <input type="number" name="price" class="form-control" required>
        </div>
             <div class="mb-2">
                <label>Duration:</label>
<input type="text" name="duration" required>
 
             </div>
        <div class="mb-2">
          <label class="form-label">Image (371x351)</label>
          <input type="file" name="image" accept="image/*" class="form-control" required>
        </div>
        <div class="mb-2">
          <label class="form-label">Status</label>
          <select name="status" class="form-control">
            <option value="active" selected>Active</option>
            <option value="inactive">Inactive</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary">Save Tour</button>
      </div>
    </form>
  </div>
</div>
