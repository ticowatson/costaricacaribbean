<?php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
  header("Location: index.php");
  exit;
}
?>
<?php
include '../connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name']);

  if (!empty($name)) {
    $stmt = $conn->prepare("INSERT INTO service_categories (name) VALUES (?)");
    $stmt->bind_param("s", $name);
    $stmt->execute();
  }
}

header("Location: admin_service_categories.php");
exit;