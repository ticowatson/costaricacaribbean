<?php 
session_start();
if (!isset($_SESSION['admin_user_id'])) {
  header("Location: index.php");
  exit;
}

include '../connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $beach_id = intval($_POST['beach_id']);
  $label = $conn->real_escape_string($_POST['label']);
  $summary = $conn->real_escape_string($_POST['summary']);
  $url = $conn->real_escape_string($_POST['url']);
  $category_ids = $_POST['category_ids'] ?? []; // array of selected categories
  $hours = $conn->real_escape_string($_POST['hours'] ?? '');
  $phone = $conn->real_escape_string($_POST['phone'] ?? '');
  $whatsapp = $conn->real_escape_string($_POST['whatsapp'] ?? '');
  $map_link = $conn->real_escape_string($_POST['map_link'] ?? '');
  $website = $conn->real_escape_string($_POST['website'] ?? '');
  $facebook = $conn->real_escape_string($_POST['facebook'] ?? '');
  $instagram = $conn->real_escape_string($_POST['instagram'] ?? '');
  $image_type = $_POST['image_type'] ?? 'gallery';
$subcategory_ids = $_POST['subcategory_ids'] ?? [];

  $image_url = null;

  // Handle main image upload
  if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $target_dir = "../images/";
    $filename = uniqid("thing_") . "_" . basename($_FILES['image']['name']);
    $target_path = $target_dir . $filename;

    if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
      $image_url = "images/" . $filename;
    } else {
      echo "<script>alert('Failed to move uploaded image.');</script>";
    }
  }

  // Insert into things_to_do table
  $stmt = $conn->prepare("INSERT INTO things_to_do 
    (beach_id, label, summary, url, image_url, hours, phone, whatsapp, map_link, website, facebook, instagram) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("isssssssssss", $beach_id, $label, $summary, $url, $image_url, $hours, $phone, $whatsapp, $map_link, $website, $facebook, $instagram);
  $stmt->execute();
  $thing_id = $stmt->insert_id;
// Handle subcategory links
if (!empty($_POST['subcategory_ids'])) {
  $subcategory_ids = $_POST['subcategory_ids'];
  $link_stmt = $conn->prepare("INSERT INTO things_to_do_subcategory_links (thing_id, subcategory_id) VALUES (?, ?)");
  foreach ($subcategory_ids as $sub_id) {
    $sub_id = intval($sub_id);
    $link_stmt->bind_param("ii", $thing_id, $sub_id);
    $link_stmt->execute();
  }
  $link_stmt->close();
}
  // Insert multiple categories into linking table
  if (!empty($category_ids)) {
    $cat_stmt = $conn->prepare("INSERT INTO things_to_do_category_links (thing_id, category_id) VALUES (?, ?)");
    foreach ($category_ids as $cat_id) {
      $cat_id = intval($cat_id);
      $cat_stmt->bind_param("ii", $thing_id, $cat_id);
      $cat_stmt->execute();
    }
    $cat_stmt->close();
  }

  
  // Handle 6 gallery/menu images upload
  $upload_dir = '../uploads/things_to_do/';
  for ($i = 1; $i <= 6; $i++) {
    $file_input = 'image' . $i;
    if (!empty($_FILES[$file_input]['name'])) {
      $file_name = time() . '_' . basename($_FILES[$file_input]['name']);
      $target_file = $upload_dir . $file_name;

      if (move_uploaded_file($_FILES[$file_input]['tmp_name'], $target_file)) {
        $img_stmt = $conn->prepare("INSERT INTO things_to_do_images (thing_id, image_type, image_path, image_order) VALUES (?, ?, ?, ?)");
        $img_stmt->bind_param("issi", $thing_id, $image_type, $file_name, $i);
        $img_stmt->execute();
        $img_stmt->close();
      }
    }
  }

  header("Location: admin_things_to_do.php?success=1");
  exit;
} else {
  header("Location: admin_things_to_do.php");
  exit;
}
?>

