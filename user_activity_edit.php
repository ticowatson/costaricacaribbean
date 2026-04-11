<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header("Location: log.php");
    exit;
}
include 'connect.php';

$uid = (int)$_SESSION['user_id'];
$activity_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// 1) get categories for dropdown
$catRes = $conn->query("SELECT id, name FROM activity_categories WHERE is_active = 1 ORDER BY name");
$categories = [];
while ($row = $catRes->fetch_assoc()) {
    $categories[] = $row;
}

// 2) fetch the activity but make sure it belongs to this user
$stmt = $conn->prepare("SELECT * FROM user_activities WHERE id = ? AND user_id = ? LIMIT 1");
$stmt->bind_param("ii", $activity_id, $uid);
$stmt->execute();
$res = $stmt->get_result();
$act = $res->fetch_assoc();
$stmt->close();

if (!$act) {
    die("Activity not found or you don't have permission.");
}

// 3) fetch gallery
$imgs = $conn->query("SELECT * FROM user_activity_images WHERE activity_id = $activity_id ORDER BY display_order, id");
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Edit Activity – Costa Rica Caribbean</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <style>
    body { background:#f3f5f4; }
    .form-shell {
        max-width: 950px;
        margin: 70px auto 60px;
        background: #fff;
        border-radius: 16px;
        padding: 25px 25px 30px;
        box-shadow: 0 12px 28px rgba(0,0,0,0.05);
    }
    .gallery-box {
        display:flex;
        gap:12px;
        flex-wrap:wrap;
    }
    .gallery-item {
        width:110px;
        background:#f9f9f9;
        border:1px solid #eee;
        border-radius:10px;
        padding:5px;
        text-align:center;
    }
    .gallery-item img {
        width:100%;
        height:70px;
        object-fit:cover;
        border-radius:6px;
    }
  </style>
</head>
<body>

<?php include 'partials_site_header.php'; ?>

<div class="form-shell">
    <h1 class="h4 mb-3">Edit activity</h1>
    <p class="text-muted mb-4">Update your information or add more photos.</p>

  <form action="user_activity_update.php" method="post" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?php echo $act['id']; ?>">

        <div class="mb-3">
            <label class="form-label">Activity title *</label>
            <input type="text" name="title" class="form-control" required value="<?php echo htmlspecialchars($act['title']); ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Description *</label>
            <textarea name="description" rows="5" class="form-control" required><?php echo htmlspecialchars($act['description']); ?></textarea>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Price *</label>
                <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $act['price']; ?>" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Currency</label>
                <input type="text" name="currency" class="form-control" value="<?php echo htmlspecialchars($act['currency']); ?>">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Duration label</label>
                <input type="text" name="duration_label" class="form-control" value="<?php echo htmlspecialchars($act['duration_label']); ?>">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Current main image</label><br>
            <?php if (!empty($act['main_image'])): ?>
                <img src="<?php echo htmlspecialchars($act['main_image']); ?>" style="width:200px; border-radius:10px; margin-bottom:8px;">
            <?php else: ?>
                <p class="text-muted">No main image yet.</p>
            <?php endif; ?>
            <input type="hidden" name="current_image" value="<?php echo htmlspecialchars($act['main_image']); ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Replace main image</label>
            <input type="file" name="main_image" class="form-control" accept="image/*">
        </div>

        <div class="mb-3">
            <label class="form-label">Add more gallery images</label>
            <input type="file" name="extra_images[]" multiple class="form-control" accept="image/*">
        </div>

        <div class="mb-3">
            <label class="form-label">Current gallery</label>
            <div class="gallery-box">
            <?php if ($imgs && $imgs->num_rows): ?>
                <?php while($img = $imgs->fetch_assoc()): ?>
                    <div class="gallery-item">
                        <img src="<?php echo htmlspecialchars($img['image_url']); ?>">
                        <a href="delete_user_activity_image.php?id=<?php echo $img['id']; ?>&activity_id=<?php echo $act['id']; ?>"
                           class="text-danger" style="font-size:0.75rem;"
                           onclick="return confirm('Delete this image?');">delete</a>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-muted">No gallery images yet.</p>
            <?php endif; ?>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Active</label>
            <select name="is_active" class="form-control" style="max-width:180px;">
                <option value="1" <?php if ($act['is_active']) echo 'selected'; ?>>Yes</option>
                <option value="0" <?php if (!$act['is_active']) echo 'selected'; ?>>No</option>
            </select>
        </div>
    <!-- ✅ category select, using $act not $activity -->
    <div class="mb-3">
      <label class="form-label">Category</label>
      <select name="category_id" class="form-control" required>
        <option value="">Select a category</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?php echo $cat['id']; ?>"
            <?php if ((int)$cat['id'] === (int)$act['category_id']) echo 'selected'; ?>>
            <?php echo htmlspecialchars($cat['name']); ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

        <button class="btn btn-success" type="submit">Save changes</button>
        <a href="partner_dashboard.php" class="btn btn-link">Back</a>
    </form>
</div>

<?php include 'partials_site_footer.php'; ?>

</body>
</html>
