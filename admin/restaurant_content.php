<?php
// admin/restaurant_content.php
include '../connect.php';

$restaurant_id = isset($_GET['restaurant_id']) ? (int)$_GET['restaurant_id'] : 0;
if ($restaurant_id <= 0) {
    die("No restaurant selected.");
}

// get restaurant name
$resRest = $conn->query("SELECT name FROM restaurants WHERE id = $restaurant_id");
if (!$resRest || $resRest->num_rows === 0) {
    die("Restaurant not found.");
}
$restRow = $resRest->fetch_assoc();

// get existing content (if any)
$contentRes = $conn->query("
    SELECT *
    FROM restaurant_content
    WHERE restaurant_id = $restaurant_id
    LIMIT 1
");
$content = $contentRes && $contentRes->num_rows > 0 ? $contentRes->fetch_assoc() : null;

$slogan     = $content['slogan']     ?? '';
$paragraph1 = $content['paragraph1'] ?? '';
$paragraph2 = $content['paragraph2'] ?? '';
$paragraph3 = $content['paragraph3'] ?? '';
$paragraph4 = $content['paragraph4'] ?? '';

// handle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $slogan     = $_POST['slogan']     ?? '';
    $paragraph1 = $_POST['paragraph1'] ?? '';
    $paragraph2 = $_POST['paragraph2'] ?? '';
    $paragraph3 = $_POST['paragraph3'] ?? '';
    $paragraph4 = $_POST['paragraph4'] ?? '';

    $sql = "
        INSERT INTO restaurant_content
            (restaurant_id, slogan, paragraph1, paragraph2, paragraph3, paragraph4)
        VALUES (?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            slogan     = VALUES(slogan),
            paragraph1 = VALUES(paragraph1),
            paragraph2 = VALUES(paragraph2),
            paragraph3 = VALUES(paragraph3),
            paragraph4 = VALUES(paragraph4),
            updated_at = CURRENT_TIMESTAMP
    ";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param(
        "isssss",
        $restaurant_id,
        $slogan,
        $paragraph1,
        $paragraph2,
        $paragraph3,
        $paragraph4
    );

    if ($stmt->execute()) {
        header("Location: restaurant_content.php?restaurant_id=".$restaurant_id."&saved=1");
        exit;
    } else {
        echo "Error saving content: " . $stmt->error;
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Restaurant Content – <?php echo htmlspecialchars($restRow['name']); ?></title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php">Costa Rica Caribbean – Admin</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav" aria-controls="adminNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="adminNav">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="dashboard.php">Dashboard</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="admin_restaurants.php">Restaurants</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="admin_restaurant_categories.php">Restaurant Categories</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
  <div class="container">
    <h3>Content for: <?php echo htmlspecialchars($restRow['name']); ?></h3>

    <?php if (isset($_GET['saved'])): ?>
      <div class="alert alert-success">Content saved.</div>
    <?php endif; ?>

    <a href="admin_restaurants.php" class="btn btn-link mb-3">&larr; Back to restaurants</a>

    <form method="post">
      <div class="mb-3">
        <label class="form-label">Slogan / Short phrase</label>
        <input type="text" name="slogan" class="form-control" maxlength="255"
               value="<?php echo htmlspecialchars($slogan); ?>">
        <div class="form-text">Shows under the restaurant name in the hero, if filled.</div>
      </div>

      <div class="mb-3">
        <label class="form-label">Paragraph 1</label>
        <textarea name="paragraph1" class="form-control" rows="3"><?php echo htmlspecialchars($paragraph1); ?></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">Paragraph 2</label>
        <textarea name="paragraph2" class="form-control" rows="3"><?php echo htmlspecialchars($paragraph2); ?></textarea>
        <div class="form-text">After this paragraph we’ll show the main photo gallery.</div>
      </div>

      <div class="mb-3">
        <label class="form-label">Paragraph 3 (optional)</label>
        <textarea name="paragraph3" class="form-control" rows="3"><?php echo htmlspecialchars($paragraph3); ?></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">Paragraph 4 (optional)</label>
        <textarea name="paragraph4" class="form-control" rows="3"><?php echo htmlspecialchars($paragraph4); ?></textarea>
      </div>

      <button class="btn btn-primary">Save Content</button>
    </form>
  </div>
</body>
</html>
