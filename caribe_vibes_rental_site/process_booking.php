<?php
include '../connect.php';
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Sanitize and gather inputs
$name = trim($_POST["FullName"]);
$email = trim($_POST["email"]);
$phone = trim($_POST["Phone"]);
$start = $_POST["start"];
$depositType = $_POST["deposit_type"];
$items = $_POST["item_qty"]; // array of itemID => qty
$comments = $_POST['comments'] ?? '';

$conn->begin_transaction();

try {
    // Insert into Customers
    $stmt = $conn->prepare("INSERT INTO Customers (FullName, Email, Phone) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $phone);
    $stmt->execute();
    $customerID = $stmt->insert_id;
    $stmt->close();

    // Insert into Rentals
    $stmt = $conn->prepare("INSERT INTO Rentals (CustomerID, StartDateTime, DepositType, Status, Comments) VALUES (?, ?, ?, 'Rented',?)");
    $stmt->bind_param("isss", $customerID, $start, $depositType, $comments);

    $stmt->execute();
    $rentalID = $stmt->insert_id;
    $stmt->close();

    // Insert into RentalDetails
    $stmt = $conn->prepare("INSERT INTO RentalDetails (RentalID, ItemID, Quantity) VALUES (?, ?, ?)");
    foreach ($items as $itemID => $qty) {
        if (intval($qty) > 0) {
            $stmt->bind_param("iii", $rentalID, $itemID, $qty);
            $stmt->execute();
        }
    }
    $stmt->close();

    $conn->commit();
    echo "
    <div style='padding: 20px; font-family: sans-serif;'>
        <h2>✅ Booking Confirmed</h2>
        <p>Thank you, <strong>" . htmlspecialchars($name) . "</strong>! Your rental has been processed successfully.</p>
        <a href='final_booking_form_tiered.php'>&larr; Back to Booking</a>
         <a href='../index.php'>&larr; Back to Costa Rica Caribbean</a>
    </div>";
} catch (Exception $e) {
    $conn->rollback();
    echo "
    <div style='padding: 20px; font-family: sans-serif; color: red;'>
        ❌ Error processing booking: " . $e->getMessage() . "
    </div>";
}

$conn->close();
?>