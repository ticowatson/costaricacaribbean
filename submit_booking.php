<?php 
// turn on errors while we test
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';
require 'phpmailer/Exception.php';
include 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $tour_id             = isset($_POST['tour_id']) ? (int)$_POST['tour_id'] : 0;
    $activity_option_id  = isset($_POST['activity_option_id']) ? (int)$_POST['activity_option_id'] : 0;
    $partner_activity_id = isset($_POST['partner_activity_id']) ? (int)$_POST['partner_activity_id'] : 0;
    $schedule_id         = isset($_POST['schedule_id']) ? (int)$_POST['schedule_id'] : 0; // NEW

    $name       = $conn->real_escape_string($_POST['name'] ?? '');
    $phone      = $conn->real_escape_string($_POST['phone'] ?? '');
    $email      = $conn->real_escape_string($_POST['email'] ?? '');
    $whatsapp   = $conn->real_escape_string($_POST['whatsapp'] ?? '');
    $lodging    = $conn->real_escape_string($_POST['lodging'] ?? '');
    $date       = $conn->real_escape_string($_POST['date'] ?? '');
    $time       = $conn->real_escape_string($_POST['time'] ?? '');
    $num_people = (int)($_POST['num_people'] ?? 1);
    $price      = (float)($_POST['price'] ?? 0);
    $total      = $price * $num_people;

    if (
        ($tour_id === 0 && $activity_option_id === 0 && $partner_activity_id === 0) ||
        $name === '' || $date === ''
        // note: time might be empty if we are using schedule_id, so we don't require it globally
    ) {
        die("Missing required info.");
    }

    $whatBooked    = '';
    $extraInfo     = '';
    $partner_email = '';

    /* ============================================
       1) REAL TOUR → tour_bookings
       ============================================ */
    if ($tour_id > 0) {

        // for tours you were requiring time, keep that
        if ($time === '') {
            die("Time is required for this tour.");
        }

        $stmt = $conn->prepare("INSERT INTO tour_bookings
            (tour_id, activity_option_id, name, phone, email, whatsapp, lodging, date, time, num_people, total_price, created_at)
            VALUES (?, 0, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param(
            "isssssssid",
            $tour_id,
            $name,
            $phone,
            $email,
            $whatsapp,
            $lodging,
            $date,
            $time,
            $num_people,
            $total
        );
        if (!$stmt->execute()) {
            die("DB error (tour): " . $stmt->error);
        }
        $stmt->close();

        $whatBooked = "Tour ID: $tour_id";
        $extraInfo  = "<li><strong>Lodging:</strong> $lodging</li>";
    }

    /* ============================================
       2) ADMIN ACTIVITY → activity_bookings
       ============================================ */
    elseif ($activity_option_id > 0) {

        // verify activity exists
        $chk = $conn->query("SELECT id, title FROM activity_options WHERE id = $activity_option_id AND is_active = 1");
        if (!$chk || !$chk->num_rows) {
            die("Activity no longer available.");
        }
        $row = $chk->fetch_assoc();
        $activity_title = $row['title'];

        // NEW: if schedule_id was sent, pull schedule and override time + enforce min/max
        if ($schedule_id > 0) {
            $schRes = $conn->query("
                SELECT start_time, min_people, max_people
                FROM activity_option_schedules
                WHERE id = $schedule_id AND option_id = $activity_option_id AND is_active = 1
            ");
            if ($schRes && $schRes->num_rows) {
                $sch = $schRes->fetch_assoc();
                // override time with schedule time
                $time = $sch['start_time'];
                // enforce min
                $minp = (int)$sch['min_people'];
                if ($num_people < $minp) {
                    $num_people = $minp;
                    $total = $price * $num_people;
                }
                // enforce max if exists
                if (!empty($sch['max_people'])) {
                    $maxp = (int)$sch['max_people'];
                    if ($num_people > $maxp) {
                        $num_people = $maxp;
                        $total = $price * $num_people;
                    }
                }
            }
        } else {
            // if no schedule was sent, we still need a time
            if ($time === '') {
                die("Please select a time.");
            }
        }

        // insert – now with schedule_id
        $stmt = $conn->prepare("INSERT INTO activity_bookings
            (activity_option_id, schedule_id, customer_name, customer_email, customer_phone, whatsapp, lodging, date, time, num_people, total)
            VALUES (?,?,?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param(
            "iisssssssid",
            $activity_option_id,
            $schedule_id,
            $name,
            $email,
            $phone,
            $whatsapp,
            $lodging,
            $date,
            $time,
            $num_people,
            $total
        );
        if (!$stmt->execute()) {
            die("DB error (activity): " . $stmt->error);
        }
        $stmt->close();

        $whatBooked = "Activity: " . htmlspecialchars($activity_title);
        $extraInfo  = "<li><strong>Lodging:</strong> $lodging</li>";
    }

    /* ============================================
       3) PARTNER ACTIVITY → user_bookings
       ============================================ */
    elseif ($partner_activity_id > 0) {

        $actRes = $conn->query("SELECT id, user_id, title FROM user_activities WHERE id = $partner_activity_id AND is_active = 1");
        if (!$actRes || !$actRes->num_rows) {
            die("Activity no longer available.");
        }
        $act = $actRes->fetch_assoc();
        $owner_user_id  = (int)$act['user_id'];
        $activity_title = $act['title'];

        // NEW: load partner schedule if provided
        if ($schedule_id > 0) {
            $schRes = $conn->query("
                SELECT start_time, min_people, max_people
                FROM user_activity_schedules
                WHERE id = $schedule_id AND user_activity_id = $partner_activity_id AND is_active = 1
            ");
            if ($schRes && $schRes->num_rows) {
                $sch = $schRes->fetch_assoc();
                $time = $sch['start_time'];
                $minp = (int)$sch['min_people'];
                if ($num_people < $minp) {
                    $num_people = $minp;
                    $total = $price * $num_people;
                }
                if (!empty($sch['max_people'])) {
                    $maxp = (int)$sch['max_people'];
                    if ($num_people > $maxp) {
                        $num_people = $maxp;
                        $total = $price * $num_people;
                    }
                }
            }
        } else {
            // partner without schedule: need time from form
            if ($time === '') {
                die("Please select a time.");
            }
        }

        // get partner email
        if ($owner_user_id) {
            $uRes = $conn->query("SELECT email FROM users WHERE id = $owner_user_id");
            if ($uRes && $uRes->num_rows) {
                $ur = $uRes->fetch_assoc();
                $partner_email = $ur['email'];
            }
        }

        // insert – now with schedule_id
        $stmt = $conn->prepare("INSERT INTO user_bookings
            (activity_id, schedule_id, user_id, customer_name, customer_email, customer_phone, date, time, num_people, total, status)
            VALUES (?,?,?,?,?,?,?,?,?,?, 'new')");
        $stmt->bind_param(
            "iiisssssid",
            $partner_activity_id,
            $schedule_id,
            $owner_user_id,
            $name,
            $email,
            $phone,
            $date,
            $time,
            $num_people,
            $total
        );
        if (!$stmt->execute()) {
            die("DB error (partner): " . $stmt->error);
        }
        $stmt->close();

        $whatBooked = "Partner Activity: " . htmlspecialchars($activity_title);
        $extraInfo  = '';

        /* ===== send whatsapp to the partner (only for partner bookings) ===== */
        $partner_phone_e164 = '';
        $uRes2 = $conn->query("SELECT phone, whatsapp_number FROM users WHERE id = $owner_user_id");
        if ($uRes2 && $uRes2->num_rows) {
            $urow2 = $uRes2->fetch_assoc();
            $number = $urow2['whatsapp_number'] ?? $urow2['phone'] ?? '';
            $partner_phone_e164 = preg_replace('/\D+/', '', $number);
        }

        if (!empty($partner_phone_e164)) {
            $token = 'YOUR_WHATSAPP_TOKEN';
            $phone_number_id = 'YOUR_PHONE_NUMBER_ID';
            $msg = "New booking from Costa Rica Caribbean:\n" .
                   "Activity: $activity_title\n" .
                   "Name: $name\n" .
                   "Date: $date $time\n" .
                   "People: $num_people\n" .
                   "Phone: $phone";

            $payload = [
                "messaging_product" => "whatsapp",
                "to" => $partner_phone_e164,
                "type" => "text",
                "text" => ["body" => $msg]
            ];

            $ch = curl_init("https://graph.facebook.com/v20.0/$phone_number_id/messages");
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                "Content-Type: application/json",
                "Authorization: Bearer $token"
            ]);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $res = curl_exec($ch);
            curl_close($ch);
        }
    }

    /* ============================================
       EMAIL
       ============================================ */
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'your_email@gmail.com';      // TODO
        $mail->Password   = 'your_email_app_password';   // TODO
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('your_email@gmail.com', 'Caribe Vibes');

        if (!empty($email)) {
            $mail->addAddress($email, $name);
        }
        $mail->addAddress('bookings@caribevibes.com', 'Booking Admin');

        if ($partner_activity_id > 0 && !empty($partner_email)) {
            $mail->addCC($partner_email, 'Activity Owner');
        }

        $mail->Subject = 'Booking Confirmation';
        $mail->isHTML(true);
        $mail->Body = "
            <h3>Thank you for your booking, $name!</h3>
            <p>Here are your booking details:</p>
            <ul>
              <li><strong>$whatBooked</strong></li>
              <li><strong>Date:</strong> $date</li>
              <li><strong>Time:</strong> $time</li>
              <li><strong>Number of People:</strong> $num_people</li>
              <li><strong>Total:</strong> ₡" . number_format($total, 2) . "</li>
              $extraInfo
              <li><strong>Phone/WhatsApp:</strong> $phone / $whatsapp</li>
            </ul>
            <p>We look forward to seeing you soon!</p>
            <p>– Caribe Vibes Team</p>
        ";
        $mail->send();
    } catch (Exception $e) {
        error_log("Email error: {$mail->ErrorInfo}");
    }

    echo "<script>alert('Booking submitted successfully!'); window.location.href='index.php';</script>";
} else {
    echo "Invalid request.";
}
?>
