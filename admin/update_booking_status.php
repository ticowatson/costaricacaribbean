<?php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
    http_response_code(403);
    echo "Not authorized.";
    exit;
}

include '../connect.php';

$id     = (int)($_POST['id'] ?? 0);
$type   = $_POST['type'] ?? '';
$status = $_POST['status'] ?? '';

if ($id <= 0 || $status === '' || $type === '') {
    http_response_code(400);
    echo "Invalid data.";
    exit;
}

$table = '';
switch ($type) {
    case 'Activity':
        $table = 'activity_bookings';
        break;
    case 'Tour':
        $table = 'tour_bookings';
        break;
    case 'Partner/User':
        $table = 'user_bookings';
        break;
    default:
        http_response_code(400);
        echo "Unknown type.";
        exit;
}

$sql = "UPDATE $table SET status = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    http_response_code(500);
    echo "Prepare failed: " . $conn->error;
    exit;
}

$stmt->bind_param("si", $status, $id);
$ok = $stmt->execute();
$stmt->close();

if ($ok) {
    echo "ok";
} else {
    http_response_code(500);
    echo "Error updating.";
}
?>
