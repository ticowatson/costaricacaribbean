<?php
// admin/save_local_service_detail.php
include '../connect.php'; // ajusta ruta si hace falta

$service_id = isset($_POST['service_id']) ? (int)$_POST['service_id'] : 0;
if ($service_id <= 0) {
    die("Invalid service.");
}

$paragraph1 = trim($_POST['paragraph1'] ?? '');
$paragraph2 = trim($_POST['paragraph2'] ?? '');

// Verificar si ya existe registro para este service_id
$stmt = $conn->prepare("
    SELECT id 
    FROM local_service_details
    WHERE service_id = ?
    LIMIT 1
");


$stmt->bind_param("i", $service_id);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    // Ya existe -> UPDATE
    $stmt->free_result();
    $stmt->close();

    $stmt2 = $conn->prepare("
        UPDATE local_service_details
        SET paragraph1 = ?, paragraph2 = ?, updated_at = NOW()
        WHERE service_id = ?
    ");
    $stmt2->bind_param("ssi", $paragraph1, $paragraph2, $service_id);
    $stmt2->execute();
    $stmt2->close();

} else {
    // No existe -> INSERT
    $stmt->free_result();
    $stmt->close();

    $stmt2 = $conn->prepare("
        INSERT INTO local_service_details (service_id, paragraph1, paragraph2, created_at, updated_at)
        VALUES (?, ?, ?, NOW(), NOW())
    ");
    $stmt2->bind_param("iss", $service_id, $paragraph1, $paragraph2);
    $stmt2->execute();
    $stmt2->close();
}

// Redirigir de vuelta al detalle con mensaje de éxito
header("Location: admin_service_detail.php?service_id=" . $service_id . "&saved=1");
exit;
