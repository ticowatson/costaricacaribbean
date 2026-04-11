<?php
include '../connect.php';

$title = $_POST['title'];
$description = $_POST['description'];
$price = $_POST['price'];
$status = $_POST['status'];
$duration = $_POST['duration'];
// Handle image upload
$imagePath = '';
if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
    $folder = "../images/tours/";
    if (!is_dir($folder)) mkdir($folder, 0777, true);
    $filename = time() . '_' . basename($_FILES["image"]["name"]);
    $targetFile = $folder . $filename;
    move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile);
    $imagePath = "images/tours/" . $filename;
}

$stmt = $conn->prepare("INSERT INTO tours (title, description, image, price, duration, status) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssds", $title, $description, $imagePath, $price, $duration, $status);
$stmt->execute();

header("Location: admin_tours.php");
exit;
