<?php
include '../connect.php';

$option_id = (int)($_GET['id'] ?? 0);
$out = [];

$res = $conn->query("SELECT id, image_url, caption, display_order FROM activity_option_images WHERE option_id = $option_id ORDER BY display_order, id");
while ($row = $res->fetch_assoc()) {
    $out[] = $row;
}

header('Content-Type: application/json');
echo json_encode($out);
