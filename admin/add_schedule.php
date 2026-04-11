<?php
include '../connect.php';

$tour_id = $_POST['tour_id'];
$day = $_POST['day_of_week'];
$time = $_POST['time'];
$min = $_POST['min_people'];
$max = $_POST['max_people'];

$stmt = $conn->prepare("INSERT INTO tour_schedules (tour_id, day_of_week, time, min_people, max_people) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("issii", $tour_id, $day, $time, $min, $max);
$stmt->execute();

header("Location: admin_tour_schedules.php?tour_id=" . $tour_id);
exit;
