<?php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
    header("Location: index.php");
    exit;
}

include '../connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: admin_local_services.php");
    exit;
}

$service_id = isset($_POST['service_id']) ? (int)$_POST['service_id'] : 0;
if ($service_id <= 0) {
    die("Invalid service ID");
}

// Max images per service (plan lógica)
$MAX_IMAGES = 25;

// Fetch current images
$currentImages = [];
$res = $conn->query("
    SELECT id, image_url 
    FROM local_service_images 
    WHERE service_id = $service_id
");
while ($row = $res->fetch_assoc()) {
    $currentImages[(int)$row['id']] = $row['image_url'];
}

// 1) Update captions & sort_order
$captions   = $_POST['caption']    ?? [];
$sortOrders = $_POST['sort_order'] ?? [];
$imageRoles = $_POST['image_role'] ?? [];

foreach ($currentImages as $imgId => $fileName) {
    $cap  = isset($captions[$imgId]) ? trim($captions[$imgId]) : null;
    $sort = isset($sortOrders[$imgId]) ? (int)$sortOrders[$imgId] : 0;

    $stmt = $conn->prepare("
        UPDATE local_service_images
        SET caption = ?, sort_order = ?
        WHERE id = ? AND service_id = ?
    ");
    $stmt->bind_param("siii", $cap, $sort, $imgId, $service_id);
    $stmt->execute();
    $stmt->close();
}

// 2) Delete selected images
$deleteIds = $_POST['delete_ids'] ?? [];
$uploadDir = '../uploads/services/';

if (!empty($deleteIds)) {
    foreach ($deleteIds as $delId) {
        $delId = (int)$delId;
        if (isset($currentImages[$delId])) {
            // delete file
            $filePath = $uploadDir . $currentImages[$delId];
            if (is_file($filePath)) {
                @unlink($filePath);
            }

            // delete db row
            $conn->query("
                DELETE FROM local_service_images
                WHERE id = $delId AND service_id = $service_id
            ");

            unset($currentImages[$delId]);
        }
    }
}

// Re-count remaining images
$currentCount = count($currentImages);

// 3) Upload new images (respect max)
if (isset($_FILES['new_images']) && $_FILES['error']['new_images'][0] ?? null !== UPLOAD_ERR_NO_FILE) {
    // NOTA: a veces $_FILES viene con índices distintos, mejor lo leemos así:
}

if (isset($_FILES['new_images']) && $_FILES['new_images']['error'][0] !== UPLOAD_ERR_NO_FILE) {
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $files = $_FILES['new_images'];
    $numFiles = count($files['name']);

    for ($i = 0; $i < $numFiles; $i++) {

        if ($currentCount >= $MAX_IMAGES) {
            break; // Límite alcanzado
        }

        if ($files['error'][$i] !== UPLOAD_ERR_OK) continue;

        $origName = basename($files['name'][$i]);
        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif','webp'];

        if (!in_array($ext, $allowed)) continue;

        $filename = uniqid('service_', true) . '.' . $ext;
        $target   = $uploadDir . $filename;

        if (move_uploaded_file($files['tmp_name'][$i], $target)) {

            // default new images as gallery with sort_order at the end
            $stmt = $conn->prepare("
                INSERT INTO local_service_images (service_id, image_url, caption, sort_order, image_role)
                VALUES (?, ?, '', 999, 'gallery')
            ");
            $stmt->bind_param("is", $service_id, $filename);
            $stmt->execute();
            $stmt->close();

            $currentCount++;
        }
    }
}

// 4) Update image roles (hero / gallery), enforce single hero
$heroAssigned = false;

foreach ($currentImages as $imgId => $fileName) {
    $role = isset($imageRoles[$imgId]) ? $imageRoles[$imgId] : 'gallery';

    // Clean
    if ($role !== 'hero') {
        $role = 'gallery';
    }

    if ($role === 'hero') {
        if ($heroAssigned) {
            $role = 'gallery';
        } else {
            $heroAssigned = true;
        }
    }

    $stmt = $conn->prepare("
        UPDATE local_service_images
        SET image_role = ?
        WHERE id = ? AND service_id = ?
    ");
    $stmt->bind_param("sii", $role, $imgId, $service_id);
    $stmt->execute();
    $stmt->close();
}

header("Location: admin_local_service_images.php?service_id=" . $service_id);
exit;
