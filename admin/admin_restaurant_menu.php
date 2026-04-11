<?php
// admin/admin_restaurant_menu.php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
  header("Location: index.php");
  exit;
}
include '../connect.php';

$restaurant_id = isset($_GET['restaurant_id']) ? (int)$_GET['restaurant_id'] : 0;
if ($restaurant_id <= 0) die("Invalid restaurant_id");

// Restaurant
$rst = $conn->prepare("SELECT id, name FROM restaurants WHERE id=? LIMIT 1");
$rst->bind_param("i", $restaurant_id);
$rst->execute();
$r = $rst->get_result()->fetch_assoc();
if (!$r) die("Restaurant not found.");

// Sections
$secQ = $conn->prepare("
  SELECT * FROM restaurant_menu_sections
  WHERE restaurant_id=?
  ORDER BY display_order, id
");
$secQ->bind_param("i", $restaurant_id);
$secQ->execute();
$sections = $secQ->get_result();

// Items (all)
$itemQ = $conn->prepare("
  SELECT i.*, s.title AS section_title
  FROM restaurant_menu_items i
  LEFT JOIN restaurant_menu_sections s ON s.id=i.section_id
  WHERE i.restaurant_id=?
  ORDER BY i.section_id, i.display_order, i.id
");
$itemQ->bind_param("i", $restaurant_id);
$itemQ->execute();
$items = $itemQ->get_result();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admin – Restaurant Menu</title>
  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <style>
    .thumb {width:90px;height:70px;object-fit:cover;border-radius:8px;background:#eee;}
  </style>
</head>
<body class="p-4">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-3">
  <div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php">Costa Rica Caribbean – Admin</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="adminNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="admin_restaurants.php">Restaurants</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h2 class="mb-0">Menu: <?php echo htmlspecialchars($r['name']); ?></h2>
    <div class="text-muted">Sections (Breakfast/Lunch/Drinks) + Menu items</div>
  </div>
  <div class="d-flex gap-2">
    <a class="btn btn-outline-secondary btn-sm" href="admin_restaurants.php">← Back</a>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddSection">+ Add Section</button>
    <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddItem">+ Add Item</button>
  </div>
</div>

<div class="row g-3">
  <!-- SECTIONS -->
  <div class="col-12 col-lg-5">
    <div class="card">
      <div class="card-header fw-bold">Sections</div>
      <div class="card-body p-0">
        <table class="table table-sm mb-0 align-middle">
          <thead>
            <tr>
              <th style="width:60px;">ID</th>
              <th>Title</th>
              <th style="width:90px;">Order</th>
              <th style="width:90px;">Active</th>
              <th style="width:160px;">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($sections && $sections->num_rows): ?>
              <?php while($s = $sections->fetch_assoc()): ?>
                <tr>
                  <td><?php echo (int)$s['id']; ?></td>
                  <td>
                    <div class="fw-semibold"><?php echo htmlspecialchars($s['title']); ?></div>
                    <?php if (!empty($s['description'])): ?>
                      <div class="text-muted small"><?php echo htmlspecialchars($s['description']); ?></div>
                    <?php endif; ?>
                  </td>
                  <td><?php echo (int)$s['display_order']; ?></td>
                  <td><?php echo (int)$s['is_active'] ? 'Yes' : 'No'; ?></td>
                  <td class="d-flex gap-1">
                    <button class="btn btn-outline-primary btn-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#modalEditSection"
                            data-id="<?php echo (int)$s['id']; ?>"
                            data-title="<?php echo htmlspecialchars($s['title'], ENT_QUOTES); ?>"
                            data-desc="<?php echo htmlspecialchars($s['description'] ?? '', ENT_QUOTES); ?>"
                            data-order="<?php echo (int)$s['display_order']; ?>"
                            data-active="<?php echo (int)$s['is_active']; ?>">
                      Edit
                    </button>
                    <a class="btn btn-outline-danger btn-sm"
                       href="menu_section_delete.php?id=<?php echo (int)$s['id']; ?>&restaurant_id=<?php echo $restaurant_id; ?>"
                       onclick="return confirm('Delete this section and its items?');">
                      Del
                    </a>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr><td colspan="5" class="p-3">No sections yet.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- ITEMS -->
  <div class="col-12 col-lg-7">
    <div class="card">
      <div class="card-header fw-bold">Items</div>
      <div class="card-body p-0">
        <table class="table table-sm mb-0 align-middle">
          <thead>
            <tr>
              <th style="width:110px;">Image</th>
              <th>Item</th>
              <th style="width:110px;">Section</th>
              <th style="width:90px;">Order</th>
              <th style="width:90px;">Active</th>
              <th style="width:190px;">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($items && $items->num_rows): ?>
              <?php while($it = $items->fetch_assoc()): ?>
                <tr>
                  <td>
                    <?php if (!empty($it['image_path'])): ?>
                      <img class="thumb" src="../uploads/restaurants/<?php echo htmlspecialchars($it['image_path']); ?>" alt="">
                    <?php else: ?>
                      <div class="thumb d-flex align-items-center justify-content-center small text-muted">No image</div>
                    <?php endif; ?>
                  </td>
                  <td>
                    <div class="fw-semibold"><?php echo htmlspecialchars($it['title']); ?></div>
                    <?php if (!empty($it['description'])): ?>
                      <div class="text-muted small"><?php echo htmlspecialchars($it['description']); ?></div>
                    <?php endif; ?>
                    <?php if ($it['price_decimal'] !== null): ?>
                      <div class="small"><span class="fw-bold"><?php echo htmlspecialchars($it['currency']); ?></span>
                        <?php echo number_format((float)$it['price_decimal'], 2); ?>
                      </div>
                    <?php endif; ?>
                  </td>
                  <td class="small"><?php echo htmlspecialchars($it['section_title'] ?? ''); ?></td>
                  <td><?php echo (int)$it['display_order']; ?></td>
                  <td><?php echo (int)$it['is_active'] ? 'Yes' : 'No'; ?></td>
                  <td class="d-flex gap-1">
                    <button class="btn btn-outline-primary btn-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#modalEditItem"
                            data-id="<?php echo (int)$it['id']; ?>"
                            data-section="<?php echo (int)$it['section_id']; ?>"
                            data-title="<?php echo htmlspecialchars($it['title'], ENT_QUOTES); ?>"
                            data-desc="<?php echo htmlspecialchars($it['description'] ?? '', ENT_QUOTES); ?>"
                            data-price="<?php echo htmlspecialchars($it['price_decimal'] ?? '', ENT_QUOTES); ?>"
                            data-currency="<?php echo htmlspecialchars($it['currency'] ?? 'CRC', ENT_QUOTES); ?>"
                            data-order="<?php echo (int)$it['display_order']; ?>"
                            data-active="<?php echo (int)$it['is_active']; ?>">
                      Edit
                    </button>
                    <a class="btn btn-outline-danger btn-sm"
                       href="menu_item_delete.php?id=<?php echo (int)$it['id']; ?>&restaurant_id=<?php echo $restaurant_id; ?>"
                       onclick="return confirm('Delete this item?');">
                      Del
                    </a>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr><td colspan="6" class="p-3">No items yet.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- ====== MODALS ====== -->

<!-- Add Section -->
<div class="modal fade" id="modalAddSection" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" method="post" action="menu_section_save.php">
      <div class="modal-header">
        <h5 class="modal-title">Add Section</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="restaurant_id" value="<?php echo $restaurant_id; ?>">
        <input type="hidden" name="id" value="">
        <div class="mb-2">
          <label class="form-label fw-semibold">Title</label>
          <input class="form-control" name="title" required>
        </div>
        <div class="mb-2">
          <label class="form-label fw-semibold">Description</label>
          <input class="form-control" name="description">
        </div>
        <div class="row g-2">
          <div class="col-6">
            <label class="form-label fw-semibold">Display order</label>
            <input class="form-control" name="display_order" type="number" value="1">
          </div>
          <div class="col-6">
            <label class="form-label fw-semibold">Active</label>
            <select class="form-select" name="is_active">
              <option value="1" selected>Yes</option>
              <option value="0">No</option>
            </select>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-primary" type="submit">Save</button>
      </div>
    </form>
  </div>
</div>

<!-- Edit Section -->
<div class="modal fade" id="modalEditSection" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" method="post" action="menu_section_save.php">
      <div class="modal-header">
        <h5 class="modal-title">Edit Section</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="restaurant_id" value="<?php echo $restaurant_id; ?>">
        <input type="hidden" name="id" id="edit-sec-id">
        <div class="mb-2">
          <label class="form-label fw-semibold">Title</label>
          <input class="form-control" name="title" id="edit-sec-title" required>
        </div>
        <div class="mb-2">
          <label class="form-label fw-semibold">Description</label>
          <input class="form-control" name="description" id="edit-sec-desc">
        </div>
        <div class="row g-2">
          <div class="col-6">
            <label class="form-label fw-semibold">Display order</label>
            <input class="form-control" name="display_order" id="edit-sec-order" type="number">
          </div>
          <div class="col-6">
            <label class="form-label fw-semibold">Active</label>
            <select class="form-select" name="is_active" id="edit-sec-active">
              <option value="1">Yes</option>
              <option value="0">No</option>
            </select>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-primary" type="submit">Save changes</button>
      </div>
    </form>
  </div>
</div>

<!-- Add Item -->
<div class="modal fade" id="modalAddItem" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form class="modal-content" method="post" action="menu_item_save.php" enctype="multipart/form-data">
      <div class="modal-header">
        <h5 class="modal-title">Add Menu Item</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="restaurant_id" value="<?php echo $restaurant_id; ?>">
        <input type="hidden" name="id" value="">
        <div class="row g-2">
          <div class="col-md-6">
            <label class="form-label fw-semibold">Section</label>
            <select class="form-select" name="section_id" required>
              <option value="">Choose…</option>
              <?php
              // reload sections for select
              $sec2 = $conn->prepare("SELECT id,title FROM restaurant_menu_sections WHERE restaurant_id=? ORDER BY display_order,id");
              $sec2->bind_param("i", $restaurant_id);
              $sec2->execute();
              $sec2r = $sec2->get_result();
              while($ss = $sec2r->fetch_assoc()):
              ?>
                <option value="<?php echo (int)$ss['id']; ?>"><?php echo htmlspecialchars($ss['title']); ?></option>
              <?php endwhile; ?>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold">Image (optional)</label>
            <input class="form-control" type="file" name="image" accept="image/*">
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold">Title</label>
            <input class="form-control" name="title" required>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold">Price (optional)</label>
            <input class="form-control" name="price_decimal" placeholder="4500.00">
          </div>
          <div class="col-md-12">
            <label class="form-label fw-semibold">Description</label>
            <textarea class="form-control" name="description" rows="3"></textarea>
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold">Currency</label>
            <select class="form-select" name="currency">
              <option value="CRC" selected>CRC</option>
              <option value="USD">USD</option>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold">Display order</label>
            <input class="form-control" name="display_order" type="number" value="1">
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold">Active</label>
            <select class="form-select" name="is_active">
              <option value="1" selected>Yes</option>
              <option value="0">No</option>
            </select>
          </div>
        </div>
        <div class="small text-muted mt-2">
          Tip: upload real food photos — menu screenshots are useless on mobile.
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-success" type="submit">Save</button>
      </div>
    </form>
  </div>
</div>

<!-- Edit Item -->
<div class="modal fade" id="modalEditItem" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form class="modal-content" method="post" action="menu_item_save.php" enctype="multipart/form-data">
      <div class="modal-header">
        <h5 class="modal-title">Edit Menu Item</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="restaurant_id" value="<?php echo $restaurant_id; ?>">
        <input type="hidden" name="id" id="edit-item-id">

        <div class="row g-2">
          <div class="col-md-6">
            <label class="form-label fw-semibold">Section</label>
            <select class="form-select" name="section_id" id="edit-item-section" required>
              <option value="">Choose…</option>
              <?php
              $sec3 = $conn->prepare("SELECT id,title FROM restaurant_menu_sections WHERE restaurant_id=? ORDER BY display_order,id");
              $sec3->bind_param("i", $restaurant_id);
              $sec3->execute();
              $sec3r = $sec3->get_result();
              while($ss = $sec3r->fetch_assoc()):
              ?>
                <option value="<?php echo (int)$ss['id']; ?>"><?php echo htmlspecialchars($ss['title']); ?></option>
              <?php endwhile; ?>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold">Replace image (optional)</label>
            <input class="form-control" type="file" name="image" accept="image/*">
            <div class="small text-muted mt-1">Leave empty to keep existing image.</div>
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold">Title</label>
            <input class="form-control" name="title" id="edit-item-title" required>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold">Price</label>
            <input class="form-control" name="price_decimal" id="edit-item-price">
          </div>
          <div class="col-md-12">
            <label class="form-label fw-semibold">Description</label>
            <textarea class="form-control" name="description" id="edit-item-desc" rows="3"></textarea>
          </div>

          <div class="col-md-4">
            <label class="form-label fw-semibold">Currency</label>
            <select class="form-select" name="currency" id="edit-item-currency">
              <option value="CRC">CRC</option>
              <option value="USD">USD</option>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold">Display order</label>
            <input class="form-control" name="display_order" id="edit-item-order" type="number">
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold">Active</label>
            <select class="form-select" name="is_active" id="edit-item-active">
              <option value="1">Yes</option>
              <option value="0">No</option>
            </select>
          </div>
        </div>

      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-primary" type="submit">Save changes</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Fill Edit Section modal
document.getElementById('modalEditSection').addEventListener('show.bs.modal', function (event) {
  const b = event.relatedTarget;
  document.getElementById('edit-sec-id').value = b.getAttribute('data-id');
  document.getElementById('edit-sec-title').value = b.getAttribute('data-title') || '';
  document.getElementById('edit-sec-desc').value = b.getAttribute('data-desc') || '';
  document.getElementById('edit-sec-order').value = b.getAttribute('data-order') || '1';
  document.getElementById('edit-sec-active').value = b.getAttribute('data-active') || '1';
});

// Fill Edit Item modal
document.getElementById('modalEditItem').addEventListener('show.bs.modal', function (event) {
  const b = event.relatedTarget;
  document.getElementById('edit-item-id').value = b.getAttribute('data-id');
  document.getElementById('edit-item-section').value = b.getAttribute('data-section') || '';
  document.getElementById('edit-item-title').value = b.getAttribute('data-title') || '';
  document.getElementById('edit-item-desc').value = b.getAttribute('data-desc') || '';
  document.getElementById('edit-item-price').value = b.getAttribute('data-price') || '';
  document.getElementById('edit-item-currency').value = b.getAttribute('data-currency') || 'CRC';
  document.getElementById('edit-item-order').value = b.getAttribute('data-order') || '1';
  document.getElementById('edit-item-active').value = b.getAttribute('data-active') || '1';
});
</script>
</body>
</html>
