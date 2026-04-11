<?php
include 'connect.php';
$tour_id = intval($_GET['tour_id']);

$sql = "SELECT day_of_week, time, min_people, max_people FROM tour_schedules WHERE tour_id = $tour_id";
$result = $conn->query($sql);

$data = [];
while($row = $result->fetch_assoc()) {
  $data[] = [
    'day_of_week' => strtolower($row['day_of_week']), // ✅ force lowercase
    'time' => $row['time'],
    'min_people' => $row['min_people'],
    'max_people' => $row['max_people']
  ];
}

header('Content-Type: application/json');
echo json_encode($data);
?>
