<?php
// admin/admin_beach_blog_entries.php
require_once 'admin_header.php';
require_once '../connect.php';
?>

<div class="d-flex align-items-center justify-content-between mb-3">
  <div>
    <h1 class="h3 mb-1">Beach Blog Entries</h1>
    <div class="text-muted">Manage the 7 blog-style entries per beach.</div>
  </div>
  <div class="d-flex gap-2">
    <a href="admin_create_beach.php" class="btn btn-outline-secondary">Manage Beaches</a>
    <button class="btn btn-success" onclick="document.getElementById('addModal').style.display='block'">
      + Add New Entry
    </button>
  </div>
</div>

<div class="admin-card p-3">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr>
          <th style="width:48%">Title</th>
          <th>Beach</th>
          <th style="width:90px">Order</th>
          <th style="width:180px">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $sql = "SELECT e.*, b.name AS beach_name
                FROM beach_blog_entries e
                LEFT JOIN beaches b ON e.beach_id = b.id
                ORDER BY b.name, e.order_position";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0):
          while ($row = $result->fetch_assoc()):
        ?>
          <tr>
            <td>
              <div class="fw-semibold"><?= htmlspecialchars($row['title']) ?></div>
              <div class="text-muted small">ID: <?= (int)$row['id'] ?></div>
            </td>
            <td>
              <span class="badge badge-soft"><?= htmlspecialchars($row['beach_name'] ?? '—') ?></span>
            </td>
            <td class="fw-semibold"><?= (int)$row['order_position'] ?></td>
            <td>
              <div class="d-flex gap-2">
                <button class="btn btn-sm btn-primary" onclick="openEditModal(<?= (int)$row['id'] ?>)">Edit</button>
                <a class="btn btn-sm btn-danger"
                   href="delete_beach_blog_entry.php?id=<?= (int)$row['id'] ?>"
                   onclick="return confirm('Delete this entry?')">Delete</a>
              </div>
            </td>
          </tr>
        <?php
          endwhile;
        else:
        ?>
          <tr><td colspan="4" class="text-muted">No entries yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include('modals/beach_blog_modals.php'); ?>

<script>
function openEditModal(id) {
  fetch('get_blog_entry.php?id=' + id)
    .then(r => r.json())
    .then(data => {
      document.getElementById('editId').value = id;
      document.getElementById('editBeachId').value = data.beach_id;
      document.getElementById('editTitle').value = data.title;
      document.getElementById('editParagraph1').value = data.paragraph1;
      document.getElementById('editParagraph2').value = data.paragraph2;
      document.getElementById('editOrderPosition').value = data.order_position;
      document.getElementById('editModal').style.display = 'block';

      const preview = document.getElementById('editCurrentImage');
      if (preview) {
        if (data.image_url) {
          preview.innerHTML = '<img src="../' + data.image_url + '" style="max-width:150px;border-radius:10px;">';
        } else {
          preview.innerHTML = '';
        }
      }
    });
}

function closeModal(id) {
  document.getElementById(id).style.display = "none";
}

window.onclick = function(event) {
  ['addModal','editModal'].forEach(id => {
    const modal = document.getElementById(id);
    if (modal && event.target === modal) modal.style.display = "none";
  });
};
</script>

<?php require_once 'admin_footer.php'; ?>

