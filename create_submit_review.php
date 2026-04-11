<?php
include 'connect.php';

$entityType = $_POST['entity_type'] ?? '';
$entityId   = isset($_POST['entity_id']) ? (int)$_POST['entity_id'] : 0;

$name    = trim($_POST['name'] ?? $_POST['user_name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$rating  = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
$comment = trim($_POST['comment'] ?? '');
$redirectUrl = trim($_POST['redirect_url'] ?? ''); // optional custom redirect

// ---- Basic validation ----
if ($entityType === '' || $entityId <= 0 || $name === '' || $rating <= 0) {
    die("Invalid review submission.");
}

// force rating between 1 and 5
if ($rating < 1 || $rating > 5) {
    die("Invalid rating value.");
}

// comment required (extra safety)
if ($comment === '') {
    die("Comment is required.");
}

// whitelist entity types
$allowedTypes = ['activity', 'partner_activity', 'restaurant', 'service'];
if (!in_array($entityType, $allowedTypes, true)) {
    die("Invalid entity type.");
}

// IP (truncate to 45 chars for IPv4/IPv6)
$ip = $_SERVER['REMOTE_ADDR'] ?? '';
$ip = substr($ip, 0, 45);

// ---- Insert using prepared statement ----
$sql = "
    INSERT INTO reviews
        (entity_type, entity_id, name, email, rating, comment, status, ip_address, created_at)
    VALUES
        (?, ?, ?, ?, ?, ?, 'pending', ?, NOW())
";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Prepare failed: " . htmlspecialchars($conn->error));
}

$stmt->bind_param(
    'sississ',
    $entityType,  // s
    $entityId,    // i
    $name,        // s
    $email,       // s
    $rating,      // i
    $comment,     // s
    $ip           // s
);

if (!$stmt->execute()) {
    $err = htmlspecialchars($stmt->error);
    $stmt->close();
    die("Execute failed: " . $err);
}

$stmt->close();

// ---- REDIRECT (NO MORE $conn->query HERE) ----

// If a redirect_url is provided by the form, respect it
if ($redirectUrl !== '') {
    if (strpos($redirectUrl, 'review=success') === false) {
        $redirectUrl .= (strpos($redirectUrl, '?') === false ? '?' : '&') . "review=success";
    }
    header("Location: $redirectUrl");
    exit;
}

// Fallback: based on entity_type
switch ($entityType) {
    case 'activity':
        $redirect = "activity_detail.php?id=" . $entityId;
        break;
    case 'partner_activity':
        $redirect = "activity_detail.php?id=" . $entityId . "&partner=1";
        break;
    case 'restaurant':
        $redirect = "restaurant_detail.php?id=" . $entityId;
        break;
    case 'service':
        $redirect = "service_detail.php?id=" . $entityId;
        break;
    default:
        $redirect = "index.php";
}

$redirect .= (strpos($redirect, '?') === false ? '?' : '&') . "review=success";
header("Location: $redirect");
exit;
