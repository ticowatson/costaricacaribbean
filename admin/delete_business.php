<?php
// admin/delete_business.php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
    header("Location: index.php");
    exit;
}

require_once '../connect.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: admin_businesses.php?msg=" . urlencode("Invalid business ID."));
    exit;
}

// Try hard delete first
$sql = "DELETE FROM businesses WHERE id = ? LIMIT 1";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    header("Location: admin_businesses.php?msg=" . urlencode("DB error: " . $conn->error));
    exit;
}

$stmt->bind_param("i", $id);
if (!$stmt->execute()) {
    // If there is a foreign key constraint (e.g. activities linked), mark inactive
    if ($stmt->errno == 1451) { // Cannot delete or update a parent row: a foreign key constraint fails
        $stmt->close();

        $sql2 = "UPDATE businesses SET status = 'inactive' WHERE id = ? LIMIT 1";
        $stmt2 = $conn->prepare($sql2);
        if ($stmt2) {
            $stmt2->bind_param("i", $id);
            $stmt2->execute();
            $stmt2->close();
            header("Location: admin_businesses.php?msg=" . urlencode("Business has linked records, set to inactive instead of deleted."));
            exit;
        } else {
            header("Location: admin_businesses.php?msg=" . urlencode("Could not delete or disable business."));
            exit;
        }
    } else {
        $err = "Delete failed: " . $stmt->error;
        $stmt->close();
        header("Location: admin_businesses.php?msg=" . urlencode($err));
        exit;
    }
}

$stmt->close();
header("Location: admin_businesses.php?msg=" . urlencode("Business deleted successfully."));
exit;
