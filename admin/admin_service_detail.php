<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
if (!isset($_SESSION['admin_user_id'])) {
    header("Location: index.php");
    exit;
}

// admin/admin_service_detail.php
include '../connect.php'; // ajusta la ruta si hace falta

$service_id = isset($_GET['service_id']) ? (int)$_GET['service_id'] : 0;
if ($service_id <= 0) {
    die("Invalid service.");
}

// 1) Cargar info básica del servicio
$svcRes = $conn->query("
    SELECT ls.*, b.name AS business_name
    FROM local_services ls
    LEFT JOIN businesses b ON b.id = ls.business_id
    WHERE ls.id = {$service_id}
    LIMIT 1
");
if (!$svcRes || !$svcRes->num_rows) {
    die("Service not found.");
}
$service = $svcRes->fetch_assoc();

// 2) Cargar detalle (local_service_detail)
$detailRes = $conn->query("
    SELECT * 
    FROM local_service_details
    WHERE service_id = {$service_id}
    LIMIT 1
");

$detail = null;
if ($detailRes && $detailRes->num_rows) {
    $detail = $detailRes->fetch_assoc();
}

$paragraph1 = $detail['paragraph1'] ?? '';
$paragraph2 = $detail['paragraph2'] ?? '';

// Mensaje si viene de guardado
$saved = isset($_GET['saved']) && $_GET['saved'] == 1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Service Detail - <?php echo htmlspecialchars($service['name']); ?></title>
  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body class="p-4">
    <!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">
            <i class="fa-solid fa-sun me-2"></i>
            <span>Costa Rica Caribbean</span> | Admin
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar" aria-controls="adminNavbar" aria-expanded="false" aria-label="Toggle navigation">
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
                    <a class="nav-link active" aria-current="page" href="admin_local_services.php">
                        <i class="fa-solid fa-briefcase me-1"></i>Local Services
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="admin_service_categories.php">
                        <i class="fa-solid fa-layer-group me-1"></i>Service Categories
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
</nav><br><br>
  <div class="container">
    <h1 class="mb-3">Service Detail</h1>

    <p>
      <strong>Service:</strong> <?php echo htmlspecialchars($service['name']); ?><br>
      <?php if (!empty($service['business_name'])): ?>
        <strong>Business:</strong> <?php echo htmlspecialchars($service['business_name']); ?><br>
      <?php endif; ?>
      <strong>ID:</strong> <?php echo (int)$service['id']; ?>
    </p>

    <?php if ($saved): ?>
      <div class="alert alert-success">
        Content saved successfully.
      </div>
    <?php endif; ?>

    <form action="save_local_service_detail.php" method="post">
      <input type="hidden" name="service_id" value="<?php echo $service_id; ?>">

      <div class="mb-3">
        <label class="form-label">
          Paragraph 1 (main description)
        </label>
        <textarea name="paragraph1" class="form-control" rows="5"><?php
          echo htmlspecialchars($paragraph1);
        ?></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">
          Paragraph 2 (extra info, story, etc.)
        </label>
        <textarea name="paragraph2" class="form-control" rows="5"><?php
          echo htmlspecialchars($paragraph2);
        ?></textarea>
      </div>

      <button type="submit" class="btn btn-success">
        Save Detail
      </button>
      <a href="admin_local_services.php" class="btn btn-secondary">
        Back to Services
      </a>
    </form>
  </div>
</body>
</html>
