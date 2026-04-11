<?php
// get_activity_option_schedules.php
include '../connect.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$rows = [];
$res = $conn->query("SELECT id, start_time, min_people, max_people FROM activity_option_schedules WHERE option_id = $id AND is_active = 1 ORDER BY start_time");
while ($r = $res->fetch_assoc()) {
    $rows[] = $r;
}

header('Content-Type: application/json');
echo json_encode($rows);
