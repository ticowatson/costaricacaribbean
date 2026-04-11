<?php
include '../connect.php';
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$rental_id = $_POST['rental_id'] ?? 0;
$status = $_POST['status'] ?? '';

if ($rental_id && in_array($status, ['Rented', 'Returned', 'Canceled'])) {
    $stmt = $conn->prepare("UPDATE Rentals SET Status = ? WHERE RentalID = ?");
    $stmt->bind_param("si", $status, $rental_id);
    $stmt->execute();
    $stmt->close();
}

$conn->close();
header("Location:admin_rental_overview.php");
exit;
