<?php
include '../connect.php';

$id = $_GET['id'] ?? 0;
$stmt = $conn->prepare("DELETE FROM beach_blog_entries WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: admin_beach_blog_entries.php");
exit;
