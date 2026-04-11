<?php
include '../connect.php';
$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    $conn->query("DELETE FROM activity_categories WHERE id = $id");
}
header("Location: admin_activity_categories.php");
exit;

