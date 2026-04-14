<?php
// add_activity_category.php
include '../connect.php';

// show errors while testing
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = $conn->real_escape_string($_POST['name'] ?? '');
    $slug        = $conn->real_escape_string($_POST['slug'] ?? '');
    $short_desc  = $conn->real_escape_string($_POST['short_description'] ?? '');
    $order       = (int)($_POST['display_order'] ?? 0);
    $is_active   = (int)($_POST['is_active'] ?? 1);

    // handle main image upload
$main_image = '';
if (!empty($_FILES['main_image']['name'])) {
    $upload_dir = __DIR__ . '/../uploads/activity_categories/';

    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    $original_name = basename($_FILES['main_image']['name']);
    $safe_name = preg_replace('/[^A-Za-z0-9._-]/', '_', $original_name);
    $filename = time() . '_' . $safe_name;
    $target = $upload_dir . $filename;

    if (move_uploaded_file($_FILES['main_image']['tmp_name'], $target)) {
        $main_image = 'uploads/activity_categories/' . $filename;
    } else {
        die('Image upload failed.');
    }
}
    $sql = "INSERT INTO activity_categories (name, slug, main_image, short_description, is_active, display_order)
            VALUES ('$name', '$slug', '$main_image', '$short_desc', '$is_active', '$order')";

    if ($conn->query($sql)) {
        header('Location: admin_activity_categories.php?success=1');
        exit;
    } else {
        echo "Database error: " . $conn->error;
    }
} else {
    echo "Invalid request.";
}
?>
