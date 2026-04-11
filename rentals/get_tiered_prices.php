
<?php
include '../connect.php';
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT ItemID, DurationLabel, DurationHours, Price FROM ItemPricing");
$prices = [];

while ($row = $result->fetch_assoc()) {
    $itemId = $row['ItemID'];
    if (!isset($prices[$itemId])) {
        $prices[$itemId] = [];
    }
    $prices[$itemId][] = [
        "label" => $row['DurationLabel'],
        "hours" => (int)$row['DurationHours'],
        "price" => (float)$row['Price']
    ];
}

header('Content-Type: application/json');
echo json_encode($prices);
$conn->close();
?>
