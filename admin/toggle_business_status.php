<?php
// admin/toggle_business_status.php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
    header("Location: index.php");
    exit;
}

require_once '../connect.php';

$bizId  = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$return = isset($_GET['return']) && $_GET['return'] !== ''
    ? $_GET['return']
    : 'admin_businesses.php';   // default

if ($bizId <= 0) {
    header("Location: {$return}?msg=" . urlencode("Invalid business ID."));
    exit;
}

// 1) Leer estado actual
$sqlSel = "SELECT status FROM businesses WHERE id = ? LIMIT 1";
$stmtSel = $conn->prepare($sqlSel);
if (!$stmtSel) {
    die("Prepare failed: " . htmlspecialchars($conn->error));
}
$stmtSel->bind_param("i", $bizId);
$stmtSel->execute();
$resSel = $stmtSel->get_result();
if (!$resSel || !$resSel->num_rows) {
    $stmtSel->close();
    header("Location: {$return}?msg=" . urlencode("Business not found."));
    exit;
}
$row = $resSel->fetch_assoc();
$stmtSel->close();

$currentStatus = ($row['status'] === 'active') ? 'active' : 'inactive';

// 2) Invertir estado
$newStatus = ($currentStatus === 'active') ? 'inactive' : 'active';

// 3) Actualizar
$sqlUpd = "
    UPDATE businesses
    SET status = ?, updated_at = NOW()
    WHERE id = ?
";
$stmtUpd = $conn->prepare($sqlUpd);
if (!$stmtUpd) {
    die("Prepare update failed: " . htmlspecialchars($conn->error));
}
$stmtUpd->bind_param("si", $newStatus, $bizId);

if (!$stmtUpd->execute()) {
    $err = htmlspecialchars($stmtUpd->error);
    $stmtUpd->close();
    die("Execute update failed: " . $err);
}
$stmtUpd->close();

$msg = "Business status changed to " . strtoupper($newStatus) . ".";
header("Location: {$return}?msg=" . urlencode($msg));
exit;
