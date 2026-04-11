<?php
include '../connect.php';

$id = $_GET['id'];
$tour_id = $_GET['tour_id'];

$stmt = $conn->prepare("DELETE FROM tour_schedules WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: admin_tour_schedules.php?tour_id=" . $tour_id);
exit;
