<?php
// admin/admin_activity_schedules.php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
    header("Location: index.php");
    exit;
}

require_once '../connect.php';

$activity_id = isset($_GET['activity_id']) ? (int)$_GET['activity_id'] : 0;

// Fetch all activities (for dropdown)
$activities = [];
$resAct = $conn->query("SELECT id, title FROM activities ORDER BY title ASC");
while ($row = $resAct->fetch_assoc()) {
    $activities[$row['id']] = $row['title'];
}

// If no activity_id sent, pick first one if exists
if ($activity_id <= 0 && !empty($activities)) {
    $activity_id = (int) array_key_first($activities);
}

// Fetch schedules for this activity
$schedules = null;
if ($activity_id > 0) {
    $stmt = $conn->prepare("
        SELECT id, day_of_week, start_time, min_people, max_people, is_active
        FROM activity_schedules
        WHERE activity_id = ?
ORDER BY FIELD(day_of_week,
    'Mon','Tue','Wed','Thu','Fri','Sat','Sun'
), start_time ASC

    ");
    $stmt->bind_param("i", $activity_id);
    $stmt->execute();
    $schedules = $stmt->get_result();
    $stmt->close();
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Admin – Activity Schedules</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

    <link rel="stylesheet" href="admin.css">

    <style>
        body {
            background: #f3f4f6;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }
        .page-header {
            padding: 1.5rem 0;
        }
        .badge-status {
            font-size: 0.75rem;
        }
          .modal {
            z-index: 20000 !important;
        }
        .modal-backdrop {
            z-index: 10000 !important;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">
      <i class="fa-solid fa-sun me-2"></i>
      <span>Costa Rica Caribbean</span> | Admin
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="adminNavbar">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="dashboard.php">
            <i class="fa-solid fa-gauge-high me-1"></i>Dashboard
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="admin_activities.php">
            <i class="fa-solid fa-person-hiking me-1"></i>Activities
          </a>
        </li>
      </ul>
      <div class="d-flex">
        <a href="logout.php" class="btn btn-outline-light btn-sm">
          <i class="fa-solid fa-right-from-bracket me-1"></i>Logout
        </a>
      </div>
    </div>
  </div>
</nav><br>
<div class="container-fluid py-3">
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h3 class="mb-0">Activity Schedules</h3>
            <small class="text-muted">
                Set days, times and min/max people per activity
            </small>
        </div>
        <div>
            <a href="admin_activities.php" class="btn btn-outline-secondary btn-sm">
                <i class="fa-solid fa-arrow-left"></i> Back to Activities
            </a>
        </div>
    </div>

    <?php if (!empty($_GET['msg'])): ?>
        <div class="alert alert-success py-2">
            <?= htmlspecialchars($_GET['msg']); ?>
        </div>
    <?php endif; ?>

    <!-- Activity selector -->
    <form method="get" class="card mb-3">
        <div class="card-body d-flex flex-wrap gap-2 align-items-center">
            <label for="activity_id" class="me-2 fw-semibold">Activity:</label>
            <select name="activity_id" id="activity_id" class="form-select w-auto">
                <?php foreach ($activities as $id => $title): ?>
                    <option value="<?= (int)$id; ?>"
                        <?= $activity_id === (int)$id ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($title); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button class="btn btn-primary btn-sm ms-2" type="submit">
                Load
            </button>

            <?php if ($activity_id > 0): ?>
                <button
                    type="button"
                    class="btn btn-success btn-sm ms-auto"
                    data-bs-toggle="modal"
                    data-bs-target="#scheduleModal"
                    data-mode="create"
                >
                    <i class="fa-solid fa-plus"></i> Add Schedule Slot
                </button>
            <?php endif; ?>
        </div>
    </form>

    <?php if ($activity_id <= 0): ?>
        <div class="alert alert-warning">
            No activities yet. Create one in <strong>Activities</strong> first.
        </div>
    <?php else: ?>
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-3">
                    Schedules for: <strong><?= htmlspecialchars($activities[$activity_id] ?? ''); ?></strong>
                </h5>

                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Day</th>
                            <th>Time</th>
                            <th>Min–Max people</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if ($schedules && $schedules->num_rows > 0): ?>
                            <?php while ($row = $schedules->fetch_assoc()): ?>
                                <tr>
                                    <td><?= (int)$row['id']; ?></td>
                                  <?php
$dayLabels = [
    'Mon' => 'Monday',
    'Tue' => 'Tuesday',
    'Wed' => 'Wednesday',
    'Thu' => 'Thursday',
    'Fri' => 'Friday',
    'Sat' => 'Saturday',
    'Sun' => 'Sunday',
];
?>
...
<td>
    <?php
    $d = $row['day_of_week'];
    echo htmlspecialchars($dayLabels[$d] ?? $d);
    ?>
</td>

                                    <td><?= htmlspecialchars(substr($row['start_time'], 0, 5)); ?></td>
                                    <td><?= (int)$row['min_people']; ?> – <?= (int)$row['max_people']; ?></td>
                                    <td>
                                        <?php if ((int)$row['is_active'] === 1): ?>
                                            <span class="badge bg-success badge-status">Active</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary badge-status">Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <button
                                            class="btn btn-sm btn-outline-primary btn-edit-schedule"
                                            data-bs-toggle="modal"
                                            data-bs-target="#scheduleModal"
                                            data-mode="edit"
                                            data-id="<?= (int)$row['id']; ?>"
                                            data-activity_id="<?= $activity_id; ?>"
                                            data-day_of_week="<?= htmlspecialchars($row['day_of_week'], ENT_QUOTES); ?>"
                                            data-start_time="<?= htmlspecialchars(substr($row['start_time'], 0, 5)); ?>"
                                            data-min_people="<?= (int)$row['min_people']; ?>"
                                            data-max_people="<?= (int)$row['max_people']; ?>"
                                            data-is_active="<?= (int)$row['is_active']; ?>"
                                        >
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>

                                        <a href="delete_activity_schedule.php?id=<?= (int)$row['id']; ?>&activity_id=<?= $activity_id; ?>"
                                           class="btn btn-sm btn-outline-danger"
                                           onclick="return confirm('Delete this schedule slot?');">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-3">
                                    No schedule slots yet for this activity.
                                </td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    <?php endif; ?>
</div>

<!-- MODAL: Add/Edit Schedule -->
<div class="modal fade" id="scheduleModal" tabindex="-1" aria-labelledby="scheduleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" method="post" action="save_activity_schedule.php">
            <div class="modal-header">
                <h5 class="modal-title" id="scheduleModalLabel">New Schedule Slot</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" name="id" id="schedule-id" value="">
                <input type="hidden" name="activity_id" id="schedule-activity-id"
                       value="<?= $activity_id > 0 ? (int)$activity_id : ''; ?>">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Day of week</label>
                    <select name="day_of_week" id="schedule-day-of-week" class="form-select" required>
                        <option value="">Select day</option>
                <?php
$days = [
    'Mon' => 'Monday',
    'Tue' => 'Tuesday',
    'Wed' => 'Wednesday',
    'Thu' => 'Thursday',
    'Fri' => 'Friday',
    'Sat' => 'Saturday',
    'Sun' => 'Sunday',
];
foreach ($days as $value => $label): ?>
    <option value="<?= $value; ?>"><?= $label; ?></option>
<?php endforeach; ?>

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Start time</label>
                    <input type="time" name="start_time" id="schedule-start-time"
                           class="form-control" required>
                </div>

                <div class="row g-3">
                    <div class="col">
                        <label class="form-label fw-semibold">Min people</label>
                        <input type="number" name="min_people" id="schedule-min-people"
                               class="form-control" min="1" value="1">
                    </div>
                    <div class="col">
                        <label class="form-label fw-semibold">Max people</label>
                        <input type="number" name="max_people" id="schedule-max-people"
                               class="form-control" min="1" value="10">
                    </div>
                </div>

                <div class="form-check mt-3">
                    <input class="form-check-input" type="checkbox"
                           name="is_active" id="schedule-is-active" value="1" checked>
                    <label class="form-check-label" for="schedule-is-active">
                        Active slot
                    </label>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button"
                        class="btn btn-outline-secondary"
                        data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">
                    Save schedule
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
const scheduleModal = document.getElementById('scheduleModal');
if (scheduleModal) {
    scheduleModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const mode = button.getAttribute('data-mode') || 'create';

        const idEl = document.getElementById('schedule-id');
        const actIdEl = document.getElementById('schedule-activity-id');
        const dayEl = document.getElementById('schedule-day-of-week');
        const timeEl = document.getElementById('schedule-start-time');
        const minEl = document.getElementById('schedule-min-people');
        const maxEl = document.getElementById('schedule-max-people');
        const activeEl = document.getElementById('schedule-is-active');
        const titleEl = document.getElementById('scheduleModalLabel');

        if (mode === 'create') {
            titleEl.textContent = 'New Schedule Slot';
            idEl.value = '';
            // activity_id already set from PHP in hidden field
            dayEl.value = '';
            timeEl.value = '';
            minEl.value = '1';
            maxEl.value = '10';
            activeEl.checked = true;
        } else {
            titleEl.textContent = 'Edit Schedule Slot';
            idEl.value = button.getAttribute('data-id') || '';
            actIdEl.value = button.getAttribute('data-activity_id') || '';
            dayEl.value = button.getAttribute('data-day_of_week') || '';
            timeEl.value = button.getAttribute('data-start_time') || '';
            minEl.value = button.getAttribute('data-min_people') || '1';
            maxEl.value = button.getAttribute('data-max_people') || '10';
            activeEl.checked = (button.getAttribute('data-is_active') === '1');
        }
    });
}
</script>
</body>
</html>
