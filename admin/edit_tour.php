<?php
include '../connect.php';

$id = $_POST['id'];
$title = $_POST['title'];
$description = $_POST['description'];
$price = $_POST['price'];
$duration = $_POST['duration'];
$status = $_POST['status'];

// Handle image upload if any
$imageClause = "";
if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
    $folder = "../images/tours/";
    if (!is_dir($folder)) mkdir($folder, 0777, true);
    $filename = time() . '_' . basename($_FILES["image"]["name"]);
    $targetFile = $folder . $filename;
    move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile);
    $imagePath = "images/tours/" . $filename;
    $imageClause = ", image = '$imagePath'";
}

$sql = "UPDATE tours SET title = ?, description = ?, price = ?, duration = ?, status = ? $imageClause WHERE id = ?";
$stmt = $conn->prepare($sql);
if ($imageClause) {
    $sql = "UPDATE tours SET title = ?, description = ?, price = ?, duration = ?, status = ?, image = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssi", $title, $description, $price, $duration, $status, $imagePath, $id);
} else {
    $sql = "UPDATE tours SET title = ?, description = ?, price = ?, duration = ?, status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssi", $title, $description, $price, $duration, $status, $id);
}
$stmt->execute();

header("Location: admin_tours.php");
exit;
