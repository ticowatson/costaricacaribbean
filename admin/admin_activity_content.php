<?php
// admin/admin_activity_content.php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
    header("Location: index.php");
    exit;
}

require_once '../connect.php';

$activity_id = isset($_GET['activity_id']) ? (int)$_GET['activity_id'] : 0;
if ($activity_id <= 0) {
    die("Invalid activity.");
}

// 1) Traer info básica de la actividad
$sqlAct = "SELECT id, title FROM activities WHERE id = ? LIMIT 1";
$stmt = $conn->prepare($sqlAct);
if (!$stmt) {
    die("SQL error (activity): " . $conn->error);
}
$stmt->bind_param("i", $activity_id);
$stmt->execute();
$activity = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$activity) {
    die("Activity not found.");
}

// 2) Traer contenido (solo párrafos) de activity_content
$sqlContent = "
    SELECT
        id,
        paragraph1,
        paragraph2
    FROM activity_content
    WHERE activity_id = ?
    LIMIT 1
";
$stmt = $conn->prepare($sqlContent);
if (!$stmt) {
    die("SQL error (content): " . $conn->error);
}
$stmt->bind_param("i", $activity_id);
$stmt->execute();
$content = $stmt->get_result()->fetch_assoc();
$stmt->close();

$paragraph1 = $content['paragraph1'] ?? '';
$paragraph2 = $content['paragraph2'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Activity Content – <?php echo htmlspecialchars($activity['title']); ?></title>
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
<div class="container py-4">

    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h3 class="mb-0">Activity Content</h3>
            <small class="text-muted">
                <?php echo htmlspecialchars($activity['title']); ?>
            </small>
        </div>
        <a href="admin_activities.php" class="btn btn-outline-secondary">
            <i class="fa-solid fa-arrow-left"></i> Back to Activities
        </a>
    </div>

    <?php if (!empty($_GET['msg'])): ?>
        <div class="alert alert-info py-2">
            <?php echo htmlspecialchars($_GET['msg']); ?>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="save_activity_content.php" method="post">
                <input type="hidden" name="activity_id" value="<?php echo (int)$activity_id; ?>">

                <div class="mb-4">
                    <label class="form-label fw-semibold">Paragraph 1</label>
                    <textarea name="paragraph1" class="form-control" rows="5"
                              placeholder="Intro / main part of the story"><?php echo htmlspecialchars($paragraph1); ?></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Paragraph 2</label>
                    <textarea name="paragraph2" class="form-control" rows="5"
                              placeholder="Second part / details / wrap up"><?php echo htmlspecialchars($paragraph2); ?></textarea>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="admin_activities.php" class="btn btn-outline-secondary">
                        <i class="fa-solid fa-arrow-left"></i> Back
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i> Save Content
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
