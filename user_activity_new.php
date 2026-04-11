<?php
session_start();
if (empty($_SESSION['user_id'])) {
    // not logged in, send to your login page
    header("Location: log.php");
    exit;
}
include('connect.php');
$catRes = $conn->query("SELECT id, name FROM activity_categories WHERE is_active = 1 ORDER BY name");

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add Activity – Costa Rica Caribbean</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        body { background:#f3f5f4; }
        .form-shell {
            max-width: 900px;
            margin: 70px auto 60px;
            background: #fff;
            border-radius: 16px;
            padding: 25px 25px 30px;
            box-shadow: 0 12px 28px rgba(0,0,0,0.05);
        }
        .page-title {
            font-weight: 700;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>

<?php include 'partials_site_header.php'; // reuse your site navbar ?>

<div class="form-shell">
    <h1 class="page-title">Add your activity</h1>
    <p class="text-muted">Describe what you offer, set a price, and add pictures so visitors can book it.</p>

    <form action="user_activity_save.php" method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Activity title *</label>
            <input type="text" name="title" class="form-control" required placeholder="Surf lessons in Manzanillo">
        </div>
<div class="mb-3">
  <label class="form-label">Category *</label>
  <select name="category_id" class="form-control" required>
    <option value="">Select a category</option>
    <?php while ($cat = $catRes->fetch_assoc()): ?>
      <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
    <?php endwhile; ?>
  </select>
</div>
        <div class="mb-3">
            <label class="form-label">Description *</label>
            <textarea name="description" rows="5" class="form-control" required placeholder="Tell people what to expect, what is included, and where to meet."></textarea>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Price *</label>
                <input type="number" step="0.01" name="price" class="form-control" value="0" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Currency</label>
                <input type="text" name="currency" class="form-control" value="CRC">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Duration label</label>
                <input type="text" name="duration_label" class="form-control" placeholder="2 hours, Half day...">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Main image</label>
            <input type="file" name="main_image" class="form-control" accept="image/*">
            <small class="text-muted">This will be the big image at the top.</small>
        </div>

        <div class="mb-3">
            <label class="form-label">Gallery images</label>
            <input type="file" name="extra_images[]" multiple class="form-control" accept="image/*">
            <small class="text-muted">You can upload several to show the experience.</small>
        </div>
<!-- SCHEDULING BLOCK (optional) -->
<div class="mb-3">
    <label class="form-label">Does this activity run at fixed times?</label>
    <select name="uses_schedule" id="uses_schedule" class="form-control">
        <option value="0">No, people can book any time</option>
        <option value="1">Yes, I have specific times (9am, 11:30, 2pm)</option>
    </select>
</div>

<div id="schedule_box" style="display:none; border:1px solid #eee; padding:12px; border-radius:10px; margin-bottom:15px;">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <label class="mb-0">Add your times</label>
        <button type="button" class="btn btn-sm btn-secondary" onclick="addScheduleRow()">+ Add time</button>
    </div>
    <small class="text-muted d-block mb-2">Example: 09:00 (min 2), 11:30 (min 2), 14:00 (min 2)</small>
    <div id="schedule_rows"></div>
</div>

        <button class="btn btn-success" type="submit">Save activity</button>
        <a href="partner_dashboard.php" class="btn btn-link">Cancel</a>
    </form>
</div>

<?php include 'partials_site_footer.php'; ?>
<script>
const usesScheduleSelect = document.getElementById('uses_schedule');
const scheduleBox = document.getElementById('schedule_box');

if (usesScheduleSelect) {
    usesScheduleSelect.addEventListener('change', function() {
        scheduleBox.style.display = this.value == '1' ? 'block' : 'none';
        if (this.value == '1' && document.getElementById('schedule_rows').children.length === 0) {
            addScheduleRow();
        }
    });
}

function addScheduleRow(timeVal = '', minVal = '2', maxVal = '') {
    const box = document.getElementById('schedule_rows');
    const row = document.createElement('div');
    row.className = "row g-2 align-items-end mb-2";
    row.innerHTML = `
        <div class="col-md-4">
            <label class="form-label">Time</label>
            <input type="time" name="schedule_time[]" class="form-control" value="${timeVal}">
        </div>
        <div class="col-md-3">
            <label class="form-label">Min people</label>
            <input type="number" name="schedule_min[]" class="form-control" value="${minVal}">
        </div>
        <div class="col-md-3">
            <label class="form-label">Max people</label>
            <input type="number" name="schedule_max[]" class="form-control" value="${maxVal}">
        </div>
        <div class="col-md-2">
            <button type="button" class="btn btn-outline-danger w-100" onclick="this.closest('.row').remove()">X</button>
        </div>
    `;
    box.appendChild(row);
}
</script>

</body>
</html>
