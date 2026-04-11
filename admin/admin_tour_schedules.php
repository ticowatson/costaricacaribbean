<?php
include '../connect.php';

// Fetch all tours
$tours = $conn->query("SELECT id, title FROM tours WHERE status = 'active' ORDER BY title ASC");

// Optional: get selected tour
$selected_tour_id = $_GET['tour_id'] ?? null;
$schedules = [];

if ($selected_tour_id) {
    $stmt = $conn->prepare("SELECT * FROM tour_schedules WHERE tour_id = ? ORDER BY FIELD(day_of_week, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'), time ASC");
    $stmt->bind_param("i", $selected_tour_id);
    $stmt->execute();
    $schedules = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Tour Schedules</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
</head>
<body class="p-4">
<div class="container">
    <h2 class="mb-4">Manage Tour Schedules</h2>
        <div class="mb-3">
            <a href="dashboard.php" class="btn btn-outline-secondary">Dashboard</a>
              <a href="admin_tours.php" class="btn btn-outline-secondary">Manage Tours</a>
 <a href="admin_tour_schedules.php" class="btn btn-outline-primary me-2">Manage Tour Schedules</a>
 <a href="admin_tour_bookings.php" class="btn btn-outline-secondary">Tour Bookings</a>

        </div>
    <form method="get" class="mb-4">
        <label>Select Tour</label>
        <select name="tour_id" class="form-select" onchange="this.form.submit()">
            <option value="">-- Choose Tour --</option>
            <?php while($tour = $tours->fetch_assoc()): ?>
                <option value="<?= $tour['id'] ?>" <?= ($selected_tour_id == $tour['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($tour['title']) ?>
                </option>
            <?php endwhile; ?>
        </select>
    </form>

    <?php if ($selected_tour_id): ?>
        <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addScheduleModal">Add Schedule</button>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Day</th>
                    <th>Time</th>
                    <th>Min People</th>
                    <th>Max People</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $schedules->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['day_of_week'] ?></td>
                        <td><?= date("g:i A", strtotime($row['time'])) ?></td>
                        <td><?= $row['min_people'] ?></td>
                        <td><?= $row['max_people'] ?></td>
                        <td>
    <button class="btn btn-sm btn-warning me-1" data-bs-toggle="modal" data-bs-target="#editScheduleModal<?= $row['id'] ?>">Edit</button>
    <a href="delete_schedule.php?id=<?= $row['id'] ?>&tour_id=<?= $selected_tour_id ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this schedule?')">Delete</a>
</td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php
$schedules->data_seek(0); // reset pointer
while($row = $schedules->fetch_assoc()):
?>
<div class="modal fade" id="editScheduleModal<?= $row['id'] ?>" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" action="edit_schedule.php" class="modal-content">
      <input type="hidden" name="id" value="<?= $row['id'] ?>">
      <input type="hidden" name="tour_id" value="<?= $selected_tour_id ?>">
      <div class="modal-header">
        <h5 class="modal-title">Edit Schedule</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-2">
          <label>Day of Week</label>
          <select name="day_of_week" class="form-select" required>
            <?php
              $days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
              foreach ($days as $day) {
                  $selected = ($row['day_of_week'] == $day) ? 'selected' : '';
                  echo "<option value=\"$day\" $selected>$day</option>";
              }
            ?>
          </select>
        </div>
        <div class="mb-2">
          <label>Time</label>
          <input type="time" name="time" class="form-control" value="<?= $row['time'] ?>" required>
        </div>
        <div class="mb-2">
          <label>Min People</label>
          <input type="number" name="min_people" class="form-control" value="<?= $row['min_people'] ?>" min="1" required>
        </div>
        <div class="mb-2">
          <label>Max People</label>
          <input type="number" name="max_people" class="form-control" value="<?= $row['max_people'] ?>" min="1" required>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary">Update</button>
      </div>
    </form>
  </div>
</div>
<?php endwhile; ?>

    <?php endif; ?>
</div>

<?php if ($selected_tour_id) include 'modals/add_schedule_modal.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
