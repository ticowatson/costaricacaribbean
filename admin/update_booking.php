<?php
include '../connect.php';

$id         = intval($_POST['booking_id']);
$tour_id    = intval($_POST['tour_id']);
$name       = $conn->real_escape_string($_POST['name']);
$phone      = $conn->real_escape_string($_POST['phone']);
$email      = $conn->real_escape_string($_POST['email']);
$whatsapp   = $conn->real_escape_string($_POST['whatsapp']);
$lodging    = $conn->real_escape_string($_POST['lodging']);
$date       = $conn->real_escape_string($_POST['date']);
$time       = $conn->real_escape_string($_POST['time']);
$num_people = intval($_POST['num_people']);
$status     = $conn->real_escape_string($_POST['status']);

// Get tour price to update total
$price_query = $conn->query("SELECT price FROM tours WHERE id = $tour_id");
$tour = $price_query->fetch_assoc();
$total_price = $tour ? $tour['price'] * $num_people : 0;

$stmt = $conn->prepare("UPDATE tour_bookings 
  SET name=?, phone=?, email=?, whatsapp=?, lodging=?, date=?, time=?, num_people=?, total_price=?, status=? 
  WHERE id=?");

$stmt->bind_param("ssssssssdsi", 
  $name, $phone, $email, $whatsapp, $lodging, $date, $time, $num_people, $total_price, $status, $id
);

if ($stmt->execute()) {
  echo "<script>alert('Booking updated successfully.'); window.location.href='admin_tour_bookings.php';</script>";
} else {
  echo "<script>alert('Error: " . $conn->error . "'); window.history.back();</script>";
}
?>
