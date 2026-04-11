<?php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
    header("Location: index.php");
    exit;
}

include '../connect.php';

// Folder for category / subcategory images
$uploadDir = '../uploads/service_categories/';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $parent_id = isset($_POST['parent_id']) && $_POST['parent_id'] !== ''
        ? (int)$_POST['parent_id']
        : null;

    if ($name === '') {
        // No name, just go back (or you could handle an error message)
        header("Location: admin_service_categories.php?error=noname");
        exit;
    }

    // ---------- IMAGE HANDLING ----------
    $imageFileName = null;

    if (!empty($_FILES['subcat_image']['name']) && $_FILES['subcat_image']['error'] === UPLOAD_ERR_OK) {
        $tmpName  = $_FILES['subcat_image']['tmp_name'];
        $origName = basename($_FILES['subcat_image']['name']);
        $ext      = strtolower(pathinfo($origName, PATHINFO_EXTENSION));

        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (in_array($ext, $allowed)) {
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $imageFileName = uniqid('svc_', true) . '.' . $ext;

            if (!move_uploaded_file($tmpName, $uploadDir . $imageFileName)) {
                $imageFileName = null;
            }
        }
    }

    // ---------- INSERT ----------
    if ($parent_id === null) {
        // Main category
        if ($imageFileName) {
            $stmt = $conn->prepare("
                INSERT INTO service_categories (name, parent_id, main_image)
                VALUES (?, NULL, ?)
            ");
            $stmt->bind_param("ss", $name, $imageFileName);
        } else {
            $stmt = $conn->prepare("
                INSERT INTO service_categories (name, parent_id)
                VALUES (?, NULL)
            ");
            $stmt->bind_param("s", $name);
        }
    } else {
        // Subcategory
        if ($imageFileName) {
            $stmt = $conn->prepare("
                INSERT INTO service_categories (name, parent_id, main_image)
                VALUES (?, ?, ?)
            ");
            $stmt->bind_param("sis", $name, $parent_id, $imageFileName);
        } else {
            $stmt = $conn->prepare("
                INSERT INTO service_categories (name, parent_id)
                VALUES (?, ?)
            ");
            $stmt->bind_param("si", $name, $parent_id);
        }
    }

    if ($stmt) {
        $stmt->execute();
        $stmt->close();
    }
}

header("Location: admin_service_categories.php");
exit;
