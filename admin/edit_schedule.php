<?php
include '../connect.php';

$id = $_POST['id'];
$tour_id = $_POST['tour_id'];
$day = $_POST['day_of_week'];
$time = $_POST['time'];
$min = $_POST['min_people'];
$max = $_POST['max_people'];

$stmt = $conn->prepare("UPDATE tour_schedules SET day_of_week = ?, time = ?, min_people = ?, max_people = ? WHERE id = ?");
$stmt->bind_param("ssiii", $day, $time, $min, $max, $id);
$stmt->execute();

header("Location: admin_tour_schedules.php?tour_id=" . $tour_id);
exit;
