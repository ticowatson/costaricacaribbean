<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';
require 'phpmailer/Exception.php';

// reCAPTCHA secret key (must match the same project as your site key)
$recaptchaSecret = '6LdkTZErAAAAADn4r8l51QL9wZDz-QQILmdqXEPv';

// Make sure it is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "Invalid request method.";
    exit;
}

// Check reCAPTCHA response presence
if (empty($_POST['g-recaptcha-response'])) {
    echo "Please complete the reCAPTCHA.";
    exit;
}

$recaptchaResponse = $_POST['g-recaptcha-response'];
$verifyUrl = "https://www.google.com/recaptcha/api/siteverify";
$verifyData = [
    'secret'   => $recaptchaSecret,
    'response' => $recaptchaResponse,
    'remoteip' => $_SERVER['REMOTE_ADDR'] ?? ''
];

// Verify with Google
$options = [
    'http' => [
        'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
        'method'  => 'POST',
        'content' => http_build_query($verifyData),
        'timeout' => 10
    ]
];

$context  = stream_context_create($options);
$result   = @file_get_contents($verifyUrl, false, $context);

if ($result === false) {
    echo "Error contacting reCAPTCHA verification server.";
    exit;
}

$responseData = json_decode($result, true);

if (!is_array($responseData) || !isset($responseData['success'])) {
    echo "Invalid reCAPTCHA response from server: " . $result;
    exit;
}

// 🔍 Show error codes if it failed
if (!$responseData['success']) {
    $errors = isset($responseData['error-codes']) ? implode(', ', $responseData['error-codes']) : 'unknown-error';
    echo "reCAPTCHA failed with error(s): " . $errors;
    exit;
}


// Collect form data
$firstName = $_POST['first_name'] ?? '';
$lastName  = $_POST['last_name'] ?? '';
$email     = $_POST['email'] ?? '';
$phone     = $_POST['phone'] ?? '';
$message   = $_POST['message'] ?? '';

$mail = new PHPMailer(true);

try {
    // SMTP settings for HostGator
    $mail->isSMTP();
    $mail->Host       = 'costaricacaribbean.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'hola@costaricacaribbean.com';
    $mail->Password   = 'Manzanillo27@'; // move to config later
    $mail->SMTPSecure = 'ssl';
    $mail->Port       = 465;

    $mail->setFrom('hola@costaricacaribbean.com', 'Costa Rica Caribbean');
    $mail->addAddress('hola@costaricacaribbean.com');

    if (!empty($email)) {
        $mail->addReplyTo($email, trim($firstName . ' ' . $lastName));
    }

    $mail->isHTML(true);
    $mail->Subject = "New Contact Form Message from $firstName $lastName";
    $mail->Body = "
        <h3>New Message from Costa Rica Caribbean Contact Form</h3>
        <p><strong>Name:</strong> " . htmlspecialchars($firstName . ' ' . $lastName) . "</p>
        <p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>
        <p><strong>Phone:</strong> " . htmlspecialchars($phone) . "</p>
        <p><strong>Message:</strong><br>" . nl2br(htmlspecialchars($message)) . "</p>
    ";

    $mail->send();
    echo "OK";
} catch (Exception $e) {
    echo "ERROR: something went wrong" . $mail->ErrorInfo;
}
