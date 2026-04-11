<?php
// admin/add_category.php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
    header("Location: index.php");
    exit;
}

include '../connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');

    if ($name === '') {
        // simple fallback, you could also redirect with an error param
        header("Location: admin_service_categories.php?error=noname");
        exit;
    }

    $main_image_name = null;

    // ✅ OPTIONAL IMAGE UPLOAD
    if (!empty($_FILES['main_image']['name'])) {
        $uploadDir  = '../uploads/service_categories/';   // filesystem path
        $ext        = pathinfo($_FILES['main_image']['name'], PATHINFO_EXTENSION);

        // safe base name from category name
        $safeName   = preg_replace('/[^a-zA-Z0-9_-]/', '_', strtolower($name));
        $newFile    = $safeName . '_' . time() . '.' . $ext;
        $targetPath = $uploadDir . $newFile;

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        if (move_uploaded_file($_FILES['main_image']['tmp_name'], $targetPath)) {
            // we store just the filename in DB, and prepend folder when displaying
            $main_image_name = $newFile;
        }
    }

    // Insert as MAIN CATEGORY (parent_id = NULL)
    $stmt = $conn->prepare("
        INSERT INTO service_categories (name, parent_id, main_image)
        VALUES (?, NULL, ?)
    ");
    $stmt->bind_param("ss", $name, $main_image_name);
    $stmt->execute();
    $stmt->close();
}

// Always go back to the list
header("Location: admin_service_categories.php");
exit;
