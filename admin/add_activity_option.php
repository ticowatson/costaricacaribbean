<?php
// add_activity_option.php
include '../connect.php';

// safety
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: admin_activity_options.php");
    exit;
}

$category_id    = (int)($_POST['category_id'] ?? 0);
$title          = $conn->real_escape_string($_POST['title'] ?? '');
$description    = $conn->real_escape_string($_POST['description'] ?? '');
$price          = (float)($_POST['price'] ?? 0);
$currency       = $conn->real_escape_string($_POST['currency'] ?? 'CRC');
$duration_label = $conn->real_escape_string($_POST['duration_label'] ?? '');
$display_order  = (int)($_POST['display_order'] ?? 0);
$is_active      = isset($_POST['is_active']) ? (int)$_POST['is_active'] : 1;
$uses_schedule  = isset($_POST['uses_schedule']) ? (int)$_POST['uses_schedule'] : 0;
// --- Plan & booking mode ---
$plan_type    = $conn->real_escape_string($_POST['plan_type'] ?? 'free');       // free/basic/full
$booking_mode = $conn->real_escape_string($_POST['booking_mode'] ?? 'whatsapp'); // whatsapp/marketplace

// --- Operator / internal guide data ---
$operator_name     = $conn->real_escape_string($_POST['operator_name'] ?? '');
$operator_phone    = $conn->real_escape_string($_POST['operator_phone'] ?? '');
$operator_whatsapp = $conn->real_escape_string($_POST['operator_whatsapp'] ?? '');
$operator_notes    = $conn->real_escape_string($_POST['operator_notes'] ?? '');

// --- Tour details (visible to customer) ---
$min_age       = isset($_POST['min_age']) && $_POST['min_age'] !== '' ? (int)$_POST['min_age'] : 0;
$max_age       = isset($_POST['max_age']) && $_POST['max_age'] !== '' ? (int)$_POST['max_age'] : 0;
$kids_allowed  = isset($_POST['kids_allowed']) ? (int)$_POST['kids_allowed'] : 1;

$difficulty_level = $conn->real_escape_string($_POST['difficulty_level'] ?? '');

// checkboxes: if not sent => 0
$good_for_families = isset($_POST['good_for_families']) ? 1 : 0;
$good_for_couples  = isset($_POST['good_for_couples']) ? 1 : 0;
$good_for_groups   = isset($_POST['good_for_groups']) ? 1 : 0;

$languages      = $conn->real_escape_string($_POST['languages'] ?? '');
$includes_text  = $conn->real_escape_string($_POST['includes_text'] ?? '');
$excludes_text  = $conn->real_escape_string($_POST['excludes_text'] ?? '');
$what_to_bring  = $conn->real_escape_string($_POST['what_to_bring'] ?? '');
$important_notes= $conn->real_escape_string($_POST['important_notes'] ?? '');

// 1) handle main image upload
$main_image_path = '';
if (!empty($_FILES['main_image']['name'])) {
    $uploadDir = '../uploads/activity_options/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    $fname  = time() . '_' . basename($_FILES['main_image']['name']);
    $target = $uploadDir . $fname;
    if (move_uploaded_file($_FILES['main_image']['tmp_name'], $target)) {
        // store relative to admin root
        $main_image_path = 'uploads/activity_options/' . $fname;
    }
}

// 2) insert option (now with operator + tour detail fields)
$sql = "INSERT INTO activity_options
(
    category_id,
    title,
    description,
    price,
    currency,
    duration_label,
    main_image,
    display_order,
    is_active,
    plan_type,
    booking_mode,
    uses_schedule,
    operator_name,
    operator_phone,
    operator_whatsapp,
    operator_notes,
    min_age,
    max_age,
    kids_allowed,
    difficulty_level,
    good_for_families,
    good_for_couples,
    good_for_groups,
    languages,
    includes_text,
    excludes_text,
    what_to_bring,
    important_notes
)
VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "issdsssiississssiiisiiisssss",
    $category_id,        // i
    $title,              // s
    $description,        // s
    $price,              // d
    $currency,           // s
    $duration_label,     // s
    $main_image_path,    // s
    $display_order,      // i
    $is_active,          // i
    $plan_type,          // s
    $booking_mode,       // s
    $uses_schedule,      // i
    $operator_name,      // s
    $operator_phone,     // s
    $operator_whatsapp,  // s
    $operator_notes,     // s
    $min_age,            // i
    $max_age,            // i
    $kids_allowed,       // i
    $difficulty_level,   // s
    $good_for_families,  // i
    $good_for_couples,   // i
    $good_for_groups,    // i
    $languages,          // s
    $includes_text,      // s
    $excludes_text,      // s
    $what_to_bring,      // s
    $important_notes     // s
);

$stmt->execute();
$option_id = $stmt->insert_id;
$stmt->close();

// 3) extra gallery images
if (!empty($_FILES['extra_images']['name'][0])) {
    $uploadDir = '../uploads/activity_option_gallery/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    foreach ($_FILES['extra_images']['name'] as $idx => $name) {
        if (empty($name)) continue;
        $tmpName = $_FILES['extra_images']['tmp_name'][$idx];
        $fname   = time() . '_' . $idx . '_' . basename($name);
        $target  = $uploadDir . $fname;
        if (move_uploaded_file($tmpName, $target)) {
            $imgPath = 'uploads/activity_option_gallery/' . $fname;
            $conn->query("
                INSERT INTO activity_option_images (option_id, image_url)
                VALUES ($option_id, '".$conn->real_escape_string($imgPath)."')
            ");
        }
    }
}

// 4) schedules (if any)
if ($uses_schedule == 1 && !empty($_POST['schedule_time'])) {
    $times = $_POST['schedule_time'];
    $mins  = $_POST['schedule_min'] ?? [];
    $maxs  = $_POST['schedule_max'] ?? [];

    foreach ($times as $i => $t) {
        if (empty($t)) continue;
        $time      = $conn->real_escape_string($t); // format HH:MM
        $minPeople = isset($mins[$i]) ? (int)$mins[$i] : 1;
        $maxPeople = isset($maxs[$i]) && $maxs[$i] !== '' ? (int)$maxs[$i] : null;

        if ($maxPeople !== null) {
            $conn->query("
                INSERT INTO activity_option_schedules
                    (option_id, start_time, min_people, max_people, is_active)
                VALUES
                    ($option_id, '$time', $minPeople, $maxPeople, 1)
            ");
        } else {
            $conn->query("
                INSERT INTO activity_option_schedules
                    (option_id, start_time, min_people, is_active)
                VALUES
                    ($option_id, '$time', $minPeople, 1)
            ");
        }
    }
}

// back to list
header("Location: admin_activity_options.php?cat=" . $category_id);
exit;
?>
