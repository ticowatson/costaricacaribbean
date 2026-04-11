<?php
// admin/get_service_detail.php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Not authorized']);
    exit;
}

include '../connect.php';

$service_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($service_id <= 0) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Invalid service ID']);
    exit;
}

// verificar que el servicio exista
$svcStmt = $conn->prepare("SELECT id, name FROM local_services WHERE id = ? LIMIT 1");
$svcStmt->bind_param("i", $service_id);
$svcStmt->execute();
$svcRes = $svcStmt->get_result();
$svcStmt->close();

if (!$svcRes || $svcRes->num_rows === 0) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Service not found']);
    exit;
}

// leer detalle (usamos service_id, da igual que la PK sea id)
$detStmt = $conn->prepare("
    SELECT 
        service_id,
        paragraph1,
        paragraph2,
        image1,
        image2,
        image3,
        image4,
        map_url
    FROM local_service_details
    WHERE service_id = ?
    LIMIT 1
");
$detStmt->bind_param("i", $service_id);
$detStmt->execute();
$detailRes = $detStmt->get_result();
$detStmt->close();

$detail = null;
if ($detailRes && $detailRes->num_rows > 0) {
    $detail = $detailRes->fetch_assoc();
}

header('Content-Type: application/json');
echo json_encode([
    'success' => true,
    'detail'  => $detail
]);

