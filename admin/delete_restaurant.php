<?php
require_once __DIR__ . '/admin_auth.php';
include '../connect.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    die("Invalid ID");
}

try {
    $conn->begin_transaction();

    $basePath = __DIR__ . '/../uploads/restaurants/';

    // 1. Delete main photo
    $stmt = $conn->prepare("SELECT main_photo FROM restaurants WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();
    $stmt->close();

    if ($row && !empty($row['main_photo'])) {
        $file = $basePath . basename($row['main_photo']);
        if (is_file($file)) {
            @unlink($file);
        }
    }

    // 2. Delete gallery/menu images
    $stmt = $conn->prepare("SELECT image_path FROM restaurant_images WHERE restaurant_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resImgs = $stmt->get_result();

    while ($img = $resImgs->fetch_assoc()) {
        if (!empty($img['image_path'])) {
            $file = $basePath . basename($img['image_path']);
            if (is_file($file)) {
                @unlink($file);
            }
        }
    }
    $stmt->close();

    // 3. Delete menu item images
    $stmt = $conn->prepare("SELECT image_path FROM restaurant_menu_items WHERE restaurant_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resMenuImgs = $stmt->get_result();

    while ($img = $resMenuImgs->fetch_assoc()) {
        if (!empty($img['image_path'])) {
            $file = $basePath . basename($img['image_path']);
            if (is_file($file)) {
                @unlink($file);
            }
        }
    }
    $stmt->close();

    // 4. Delete DB child records
    $tables = [
        "restaurant_images",
        "restaurant_content",
        "restaurant_menu_items",
        "restaurant_menu_sections",
        "restaurant_beach_links",
        "restaurant_category_links"
    ];

    foreach ($tables as $table) {
        $stmt = $conn->prepare("DELETE FROM $table WHERE restaurant_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }

    // 5. Delete restaurant
    $stmt = $conn->prepare("DELETE FROM restaurants WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    $conn->commit();

    header("Location: admin_restaurants.php?deleted=1");
    exit;

} catch (Throwable $e) {
    $conn->rollback();
    die("Delete failed: " . $e->getMessage());
}
