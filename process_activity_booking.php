<?php
// process_activity_booking.php
include 'connect.php';

// --- sanitize inputs ---
$activity_option_id = isset($_POST['activity_option_id']) ? (int)$_POST['activity_option_id'] : 0;
$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$whatsapp = trim($_POST['whatsapp'] ?? '');
$lodging = trim($_POST['lodging'] ?? '');
$date = trim($_POST['date'] ?? '');
$time = trim($_POST['time'] ?? '');
$num_people = (int)($_POST['num_people'] ?? 1);
$total_price = (float)($_POST['total_price'] ?? 0);
$email = trim($_POST['email'] ?? '');
$status = 'In Progress';

// --- validation ---
if (!$activity_option_id || !$name || !$date) {
    die("❌ Missing required information. Please go back and fill out all fields.");
}

// --- insert booking into shared tour_bookings table ---
$stmt = $conn->prepare("
    INSERT INTO tour_bookings 
    (tour_id, activity_option_id, name, phone, whatsapp, lodging, date, time, num_people, total_price, email, status)
    VALUES (NULL, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");
$stmt->bind_param(
    "isssssssdss",
    $activity_option_id, $name, $phone, $whatsapp, $lodging, $date, $time, $num_people, $total_price, $email, $status
);

if ($stmt->execute()) {
    echo "
    <div style='text-align:center; font-family:sans-serif; margin-top:80px;'>
      <h2>✅ Reservation Received!</h2>
      <p>Thank you, $name — your booking has been submitted.</p>
      <p>We'll confirm availability shortly via WhatsApp or email.</p>
      <a href='activities.php' style='display:inline-block; margin-top:20px; background:#00d68f; color:#fff; padding:10px 18px; border-radius:6px; text-decoration:none;'>Back to Activities</a>
    </div>
    ";
} else {
    echo "
    <div style='text-align:center; font-family:sans-serif; margin-top:80px;'>
      <h2>❌ Something went wrong.</h2>
      <p>Please try again or contact us on WhatsApp.</p>
    </div>
    ";
}

$stmt->close();
$conn->close();
?>
