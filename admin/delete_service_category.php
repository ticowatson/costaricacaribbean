<?php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
  header("Location: index.php");
  exit;
}
?>
<?php
include '../connect.php';

$id = $_GET['id'] ?? 0;

if ($id) {
  $stmt = $conn->prepare("DELETE FROM service_categories WHERE id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
}

header("Location: admin_service_categories.php");
exit;