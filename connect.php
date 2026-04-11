<?php
$conn = new mysqli('localhost', 'caribe_user', 'CRCaribbean_DB!2026$Secure', 'watson_costaricacaribbean');

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}
?>

