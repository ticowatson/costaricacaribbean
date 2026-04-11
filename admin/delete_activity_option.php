<?php
include '../connect.php';

$id = (int)($_GET['id'] ?? 0);
$cat = (int)($_GET['cat'] ?? 0);

if ($id > 0) {
    $conn->query("DELETE FROM activity_options WHERE id = $id");
}

header("Location: admin_activity_options.php?cat=" . $cat);
exit;
