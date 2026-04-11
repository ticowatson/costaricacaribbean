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
        $upload_dir = '../uploads/activity_categories/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $filename = time() . '_' . basename($_FILES['main_image']['name']);
        $target   = $upload_dir . $filename;
        if (move_uploaded_file($_FILES['main_image']['tmp_name'], $target)) {
            // store path relative to admin root
            $main_image = 'uploads/activity_categories/' . $filename;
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
