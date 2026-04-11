<?php
include '../connect.php';
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$itemID = $_POST['item_id'];
$price_ids = $_POST['price_id'];
$durations = $_POST['duration'];
$hours = $_POST['hours'];
$prices = $_POST['price'];
$to_delete = isset($_POST['delete']) ? $_POST['delete'] : [];

foreach ($price_ids as $index => $pid) {
    $duration = $durations[$index];
    $hour = $hours[$index];
    $price = $prices[$index];

    if (in_array($pid, $to_delete)) {
        $conn->query("DELETE FROM itempricing WHERE PriceID = " . intval($pid));
        continue;
    }

    if ($pid === "new") {
        $stmt = $conn->prepare("INSERT INTO itempricing (ItemID, DurationLabel, DurationHours, Price) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isid", $itemID, $duration, $hour, $price);
        $stmt->execute();
        $stmt->close();
    } else {
        $stmt = $conn->prepare("UPDATE itempricing SET DurationLabel=?, DurationHours=?, Price=? WHERE PriceID=?");
        $stmt->bind_param("sidi", $duration, $hour, $price, $pid);
        $stmt->execute();
        $stmt->close();
    }
}

// Redirect back with success message
header("Location: manage_items_crud.php?saved=1");
exit;
?>
