<?php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
  header("Location: ../index.php");
  exit;
}
include '../connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $thing_id = $_POST['thing_id'];
  $paragraph1 = $conn->real_escape_string($_POST['paragraph1']);
  $paragraph2 = $conn->real_escape_string($_POST['paragraph2']);

  $uploads_dir = '../images';
  $images = [];
  for ($i = 1; $i <= 4; $i++) {
    $fileKey = "image$i";
    if (isset($_FILES[$fileKey]) && $_FILES[$fileKey]['error'] === UPLOAD_ERR_OK) {
      $tmp_name = $_FILES[$fileKey]['tmp_name'];
      $name = basename($_FILES[$fileKey]['name']);
      move_uploaded_file($tmp_name, "$uploads_dir/$name");
      $images[$i] = "/images/$name";
    } else {
      $images[$i] = $_POST["current_image$i"] ?? '';
    }
  }

  $captions = [];
  for ($i = 1; $i <= 4; $i++) {
    $captions[$i] = $conn->real_escape_string($_POST["caption$i"] ?? '');
  }

  $stmt = $conn->prepare("REPLACE INTO things_to_do_content (thing_id, paragraph1, image1, caption1, image2, caption2, image3, caption3, image4, caption4, paragraph2) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
  $stmt->bind_param(
    "isssssssssss",
    $thing_id,
    $paragraph1,
    $images[1], $captions[1],
    $images[2], $captions[2],
    $images[3], $captions[3],
    $images[4], $captions[4],
    $paragraph2
  );

  if ($stmt->execute()) {
    header("Location: admin_things_to_do_detail.php?success=1");
    exit;
  } else {
    echo "Error updating detail: " . $stmt->error;
  }
} else {
  echo "Invalid access.";
  exit;
}
