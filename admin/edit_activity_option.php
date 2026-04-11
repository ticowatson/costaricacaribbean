<?php
// edit_activity_option.php
include '../connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: admin_activity_options.php");
    exit;
}

$id            = (int)($_POST['id'] ?? 0);
$category_id   = (int)($_POST['category_id'] ?? 0);

if ($id <= 0) {
    die("Invalid activity option ID");
}

// BASIC FIELDS
$title          = $conn->real_escape_string($_POST['title'] ?? '');
$description    = $conn->real_escape_string($_POST['description'] ?? '');
$price          = (float)($_POST['price'] ?? 0);
$currency       = $conn->real_escape_string($_POST['currency'] ?? 'CRC');
$duration_label = $conn->real_escape_string($_POST['duration_label'] ?? '');
$display_order  = (int)($_POST['display_order'] ?? 0);
$is_active      = isset($_POST['is_active']) ? (int)$_POST['is_active'] : 1;
$uses_schedule  = isset($_POST['uses_schedule']) ? (int)$_POST['uses_schedule'] : 0;

// CURRENT IMAGE + POSSIBLE NEW UPLOAD
$current_image   = $_POST['current_image'] ?? '';
$main_image_path = $current_image;

// --- Operator / internal fields ---
$operator_name     = $conn->real_escape_string($_POST['operator_name'] ?? '');
$operator_phone    = $conn->real_escape_string($_POST['operator_phone'] ?? '');
$operator_whatsapp = $conn->real_escape_string($_POST['operator_whatsapp'] ?? '');
$operator_notes    = $conn->real_escape_string($_POST['operator_notes'] ?? '');

// --- Tour detail fields (visible to customer) ---
$min_age = null;
if (isset($_POST['min_age']) && $_POST['min_age'] !== '') {
    $min_age = (int)$_POST['min_age'];
}

$max_age = null;
if (isset($_POST['max_age']) && $_POST['max_age'] !== '') {
    $max_age = (int)$_POST['max_age'];
}

$kids_allowed = isset($_POST['kids_allowed']) ? (int)$_POST['kids_allowed'] : 1;

$difficulty_level = $conn->real_escape_string($_POST['difficulty_level'] ?? '');

$good_for_families = isset($_POST['good_for_families']) ? 1 : 0;
$good_for_couples  = isset($_POST['good_for_couples'])  ? 1 : 0;
$good_for_groups   = isset($_POST['good_for_groups'])   ? 1 : 0;

$languages       = $conn->real_escape_string($_POST['languages'] ?? '');
$includes_text   = $conn->real_escape_string($_POST['includes_text'] ?? '');
$excludes_text   = $conn->real_escape_string($_POST['excludes_text'] ?? '');
$what_to_bring   = $conn->real_escape_string($_POST['what_to_bring'] ?? '');
$important_notes = $conn->real_escape_string($_POST['important_notes'] ?? '');

// OPTIONAL: plan & booking_mode (if you have them in your edit form later)
$plan_type    = $conn->real_escape_string($_POST['plan_type'] ?? 'free');
$booking_mode = $conn->real_escape_string($_POST['booking_mode'] ?? 'whatsapp');

// HANDLE MAIN IMAGE UPLOAD
if (!empty($_FILES['main_image']['name'])) {
    $uploadDir = '../uploads/activity_options/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    $fname  = time() . '_' . basename($_FILES['main_image']['name']);
    $target = $uploadDir . $fname;
    if (move_uploaded_file($_FILES['main_image']['tmp_name'], $target)) {
        $main_image_path = 'uploads/activity_options/' . $fname;
    }
}

// UPDATE QUERY (NOW WITH ALL FIELDS)
// Build proper NULL strings for optional ages
$min_age_sql = ($min_age === null) ? "NULL" : (int)$min_age;
$max_age_sql = ($max_age === null) ? "NULL" : (int)$max_age;

// Build the UPDATE query directly (we already escaped strings)
$sql = "
    UPDATE activity_options
    SET
        title            = '$title',
        description      = '$description',
        price            = $price,
        currency         = '$currency',
        duration_label   = '$duration_label',
        main_image       = '$main_image_path',
        display_order    = $display_order,
        is_active        = $is_active,
        uses_schedule    = $uses_schedule,
        operator_name    = '$operator_name',
        operator_phone   = '$operator_phone',
        operator_whatsapp= '$operator_whatsapp',
        operator_notes   = '$operator_notes',
        min_age          = $min_age_sql,
        max_age          = $max_age_sql,
        kids_allowed     = $kids_allowed,
        difficulty_level = '$difficulty_level',
        good_for_families= $good_for_families,
        good_for_couples = $good_for_couples,
        good_for_groups  = $good_for_groups,
        languages        = '$languages',
        includes_text    = '$includes_text',
        excludes_text    = '$excludes_text',
        what_to_bring    = '$what_to_bring',
        important_notes  = '$important_notes',
        plan_type        = '$plan_type',
        booking_mode     = '$booking_mode'
    WHERE id = $id
";

// Debug if something goes wrong
if (!$conn->query($sql)) {
    die("Update failed: " . $conn->error . "<br>SQL: " . $sql);
}

// APPEND EXTRA GALLERY IMAGES (if you later add this field to the edit form)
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
                VALUES ($id, '".$conn->real_escape_string($imgPath)."')
            ");
        }
    }
}

// SCHEDULES
// wipe old ones
$conn->query("DELETE FROM activity_option_schedules WHERE option_id = $id");

if ($uses_schedule == 1 && !empty($_POST['edit_schedule_time'])) {
    $times = $_POST['edit_schedule_time'];
    $mins  = $_POST['edit_schedule_min'] ?? [];
    $maxs  = $_POST['edit_schedule_max'] ?? [];

    foreach ($times as $i => $t) {
        if (empty($t)) continue;
        $time      = $conn->real_escape_string($t);
        $minPeople = isset($mins[$i]) ? (int)$mins[$i] : 1;
        $maxPeople = isset($maxs[$i]) && $maxs[$i] !== '' ? (int)$maxs[$i] : null;

        if ($maxPeople !== null) {
            $conn->query("
                INSERT INTO activity_option_schedules
                    (option_id, start_time, min_people, max_people, is_active)
                VALUES
                    ($id, '$time', $minPeople, $maxPeople, 1)
            ");
        } else {
            $conn->query("
                INSERT INTO activity_option_schedules
                    (option_id, start_time, min_people, is_active)
                VALUES
                    ($id, '$time', $minPeople, 1)
            ");
        }
    }
}

header("Location: admin_activity_options.php?cat=" . $category_id);
exit;
?>

