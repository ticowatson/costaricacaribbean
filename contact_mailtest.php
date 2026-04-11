<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';
require 'phpmailer/Exception.php';

echo "Starting mail test...\n";

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'costaricacaribbean.com'; // or 'costaricacaribbean.com'
    $mail->SMTPAuth   = true;
    $mail->Username   = 'hola@costaricacaribbean.com';
    $mail->Password   = 'Manzanillo27@';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port       = 465;

    $mail->setFrom('hola@costaricacaribbean.com', 'Costa Rica Caribbean');
    $mail->addAddress('hola@costaricacaribbean.com');

    $mail->isHTML(true);
    $mail->Subject = "Test from contact_mailtest.php";
    $mail->Body    = "<p>This is a test email.</p>";

    $mail->send();
    echo "OK: mail sent.";
} catch (Exception $e) {
    echo "Mailer error: " . $mail->ErrorInfo;
}
