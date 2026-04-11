<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

require_once '../connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  exit('Method Not Allowed');
}

/* --------- GET + VALIDATE INPUTS --------- */
$id        = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$beach_id  = isset($_POST['beach_id']) ? (int)$_POST['beach_id'] : 0;
$title     = trim($_POST['title'] ?? '');
$paragraph1 = $_POST['paragraph1'] ?? '';
$paragraph2 = $_POST['paragraph2'] ?? '';
$order     = isset($_POST['order_position']) ? (int)$_POST['order_position'] : 0;

if ($id <= 0) exit('Invalid id');
if ($beach_id <= 0) exit('Invalid beach_id');
if ($title === '') exit('Title is required');
if ($order < 1 || $order > 7) exit('Order must be between 1 and 7');

/* --------- IMAGE UPLOAD (OPTIONAL) --------- */
$image_url = null;

if (!empty($_FILES['image']['name'])) {

  if (!isset($_FILES['image']['tmp_name']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    exit('Upload error code: ' . ($_FILES['image']['error'] ?? 'unknown'));
  }

  $target_dir = __DIR__ . "/../images/blog_entries/";
  if (!is_dir($target_dir)) {
    if (!mkdir($target_dir, 0755, true)) {
      exit("Failed to create upload folder: $target_dir");
    }
  }

  $origName = basename($_FILES['image']['name']);

  // make a safer filename
  $safeName = preg_replace('~[^a-zA-Z0-9._-]+~', '_', $origName);
  $newName  = time() . "_" . $safeName;

  $target_file = $target_dir . $newName;

  if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
    exit('Failed to move uploaded file.');
  }

  // store relative path (what your frontend expects: "../" + image_url)
  $image_url = "images/blog_entries/" . $newName;
}

/* --------- UPDATE --------- */
if ($image_url !== null) {
  $stmt = $conn->prepare("
    UPDATE beach_blog_entries
    SET beach_id=?, title=?, image_url=?, paragraph1=?, paragraph2=?, order_position=?
    WHERE id=?
  ");
  $stmt->bind_param("issssii", $beach_id, $title, $image_url, $paragraph1, $paragraph2, $order, $id);
} else {
  $stmt = $conn->prepare("
    UPDATE beach_blog_entries
    SET beach_id=?, title=?, paragraph1=?, paragraph2=?, order_position=?
    WHERE id=?
  ");
  $stmt->bind_param("isssii", $beach_id, $title, $paragraph1, $paragraph2, $order, $id);
}

$stmt->execute();

header("Location: admin_beach_blog_entries.php");
exit;