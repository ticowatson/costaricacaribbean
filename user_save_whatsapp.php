<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header("Location: log.php");
    exit;
}
include 'connect.php';

$uid = (int)$_SESSION['user_id'];
$wa  = $_POST['whatsapp_number'] ?? '';
// quick normalize: remove spaces/dots/dashes
$wa = preg_replace('/\D+/', '', $wa);

$stmt = $conn->prepare("UPDATE users SET whatsapp_number = ? WHERE id = ?");
$stmt->bind_param("si", $wa, $uid);
$stmt->execute();
$stmt->close();

header("Location: partner_dashboard.php");
exit;
