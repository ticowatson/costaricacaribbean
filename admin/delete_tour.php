<?php
include '../connect.php';

$id = $_GET['id'];
$stmt = $conn->prepare("DELETE FROM tours WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: admin_tours.php");
exit;
