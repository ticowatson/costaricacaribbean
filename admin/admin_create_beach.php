<?php
// admin/admin_create_beach.php
require_once 'admin_header.php';
require_once '../connect.php';
?>

<div class="d-flex align-items-center justify-content-between mb-3">
  <div>
    <h1 class="h3 mb-1">Beaches</h1>
    <div class="text-muted">Beaches are the parent “blog page” (hero + descriptions + keywords + gallery).</div>
  </div>
  <div class="d-flex gap-2">
    <a href="admin_beach_blog_entries.php" class="btn btn-outline-secondary">Beach Blog Entries</a>
    <button id="openAddModal" class="btn btn-success">+ Add New Beach</button>
  </div>
</div>

<div class="admin-card p-3 mb-3">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>Name</th>
          <th>Slug</th>
          <th style="width:260px">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $result = $conn->query("SELECT * FROM beaches ORDER BY name ASC");
        if ($result && $result->num_rows > 0):
          while ($row = $result->fetch_assoc()):
        ?>
          <tr>
            <td class="fw-semibold"><?php echo htmlspecialchars($row['name']); ?></td>
            <td><code><?php echo htmlspecialchars($row['slug']); ?></code></td>
            <td>
              <div class="d-flex gap-2 flex-wrap">
                <a class="btn btn-sm btn-primary" href="edit_beach.php?id=<?php echo (int)$row['id']; ?>">Edit</a>

                <a class="btn btn-sm btn-outline-secondary"
                   href="add_image_beach.php?beach_id=<?php echo (int)$row['id']; ?>">Gallery Images</a>
              </div>
            </td>
          </tr>
        <?php
          endwhile;
        else:
        ?>
          <tr><td colspan="3" class="text-muted">No beaches yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Add Modal -->
<div id="addModal" class="modal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,.5); z-index:9999;">
  <div class="modal-content" style="background:#fff; max-width:820px; margin:4vh auto; padding:18px; border-radius:14px;">
    <div class="d-flex justify-content-between align-items-center mb-2">
      <h2 class="h5 mb-0">Add New Beach</h2>
      <button class="btn btn-sm btn-outline-secondary" onclick="closeModal('addModal')">✕</button>
    </div>

    <form action="add_beach.php" method="POST">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label fw-semibold">Name</label>
          <input type="text" name="name" class="form-control" required>
        </div>

        <div class="col-md-6">
          <label class="form-label fw-semibold">Slug (URL)</label>
          <input type="text" name="slug" class="form-control" required>
          <div class="form-text">Example: manzanillo</div>
        </div>

        <div class="col-12">
          <label class="form-label fw-semibold">Hero Class</label>
          <input type="text" name="hero_class" class="form-control" placeholder="hero-manzanillo">
        </div>

        <div class="col-12">
          <label class="form-label fw-semibold">Description 1</label>
          <textarea name="description1" class="form-control" rows="4" required></textarea>
        </div>

        <div class="col-12">
          <label class="form-label fw-semibold">Description 2</label>
          <textarea name="description2" class="form-control" rows="4"></textarea>
        </div>

        <div class="col-12">
          <label class="form-label fw-semibold">Keywords (comma separated)</label>
          <textarea name="keywords" class="form-control" rows="2" placeholder="manzanillo, playa, snorkeling, surf, wildlife"></textarea>
          <div class="form-text">Used for search + future AI matching.</div>
        </div>
      </div>

      <div class="d-flex justify-content-end gap-2 mt-3">
        <button type="button" class="btn btn-outline-secondary" onclick="closeModal('addModal')">Cancel</button>
        <button type="submit" class="btn btn-success">Save Beach</button>
      </div>
    </form>
  </div>
</div>

<script>
function closeModal(id) {
  document.getElementById(id).style.display = 'none';
}
document.getElementById('openAddModal').onclick = function () {
  document.getElementById('addModal').style.display = 'block';
};
window.onclick = function(e){
  const m = document.getElementById('addModal');
  if (e.target === m) m.style.display = 'none';
};
</script>

<?php require_once 'admin_footer.php'; ?>

