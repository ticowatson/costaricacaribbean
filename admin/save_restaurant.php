<?php
// admin/save_restaurant.php
session_start();
include '../connect.php';

function esc($conn, $val) {
    return $val === null ? 'NULL' : "'" . $conn->real_escape_string($val) . "'";
}

function slugify($text) {
    $text = trim($text);
    if ($text === '') return '';
    $text = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    $text = trim($text, '-');
    return $text;
}

function uniqueSlug($conn, $table, $slug) {
    $base = $slug;
    $i = 2;

    while (true) {
        $s = $conn->real_escape_string($slug);
        $chk = $conn->query("SELECT id FROM {$table} WHERE slug='{$s}' LIMIT 1");
        if (!$chk || $chk->num_rows === 0) return $slug;

        $slug = $base . '-' . $i;
        $i++;
    }
}



$name = trim($_POST['name'] ?? '');
if ($name === '') {
    die('Name is required.');
}

$slugInput = trim($_POST['slug'] ?? '');
$slug = $slugInput !== '' ? slugify($slugInput) : slugify($name);

if ($slug === '') {
    die('Slug could not be generated.');
}

$slug = uniqueSlug($conn, 'restaurants', $slug);



$phone          = trim($_POST['phone'] ?? '');
$whatsapp       = trim($_POST['whatsapp'] ?? '');
$schedule       = trim($_POST['schedule'] ?? '');
$location_label = trim($_POST['location_label'] ?? '');
$website_url    = trim($_POST['website_url'] ?? '');
$google_maps_url= trim($_POST['google_maps_url'] ?? '');
$description    = trim($_POST['description'] ?? '');
$instagram_url  = trim($_POST['instagram_url'] ?? '');
$facebook_url   = trim($_POST['facebook_url'] ?? '');
$tiktok_url     = trim($_POST['tiktok_url'] ?? '');

$status         = $_POST['status'] ?? 'active';
$user_id        = !empty($_POST['user_id']) ? (int)$_POST['user_id'] : null;
$business_id = isset($_POST['business_id']) ? (int)$_POST['business_id'] : 0;
if ($business_id <= 0) {
    $msg = urlencode("Business is required for a restaurant.");
    header("Location: admin_restaurants.php?msg={$msg}");
    exit;
}


$has_delivery    = isset($_POST['has_delivery']) ? 1 : 0;
$has_pickup      = isset($_POST['has_pickup']) ? 1 : 0;
$has_reservation = isset($_POST['has_reservation']) ? 1 : 0;

$show_on_homepage  = isset($_POST['show_on_homepage']) ? 1 : 0;
$homepage_priority = isset($_POST['homepage_priority']) ? (int)$_POST['homepage_priority'] : 0;
if ($homepage_priority < 0) $homepage_priority = 0;



$category_ids = isset($_POST['category_ids']) && is_array($_POST['category_ids'])
    ? array_map('intval', $_POST['category_ids'])
    : [];

$beach_ids = isset($_POST['beach_ids']) && is_array($_POST['beach_ids'])
    ? array_map('intval', $_POST['beach_ids'])
    : [];


$sql = "
INSERT INTO restaurants
(
    business_id,
    user_id,
    category_id,
    name,
    slug,
    description,
    phone,
    whatsapp,
    schedule,
    location_label,
    google_maps_url,
    website_url,
    instagram_url,
    facebook_url,
    tiktok_url,
    main_photo,
    has_delivery,
    has_pickup,
    has_reservation,
    status,
    show_on_homepage,
homepage_priority,
    trial_ends_at,
    monthly_price,
    created_at,
    updated_at
) VALUES (
    " . esc($conn, $business_id) . ",
    " . esc($conn, $user_id) . ",
    NULL,
        " . esc($conn, $name) . ",
    " . esc($conn, $slug) . ",
    " . esc($conn, $description) . ",

    " . esc($conn, $phone) . ",
    " . esc($conn, $whatsapp) . ",
    " . esc($conn, $schedule) . ",
    " . esc($conn, $location_label) . ",
    " . esc($conn, $google_maps_url) . ",
    " . esc($conn, $website_url) . ",
    " . esc($conn, $instagram_url) . ",
    " . esc($conn, $facebook_url) . ",
    " . esc($conn, $tiktok_url) . ",
    '', 
    " . (int)$has_delivery . ",
    " . (int)$has_pickup . ",
    " . (int)$has_reservation . ",
    " . esc($conn, $status) . ",
     " . (int)$show_on_homepage . ",
" . (int)$homepage_priority . ",   
    " . esc($conn, $trial_ends_at_db) . ",
    " . esc($conn, $monthly_price_db) . ",
    NOW(), NOW()
)
";


if (!$conn->query($sql)) {
    die('Insert failed: ' . $conn->error . "<br>SQL: " . $sql);
}

$restaurant_id = $conn->insert_id;

// Insert categories links
if (!empty($category_ids)) {
    foreach ($category_ids as $cid) {
        $cid = (int)$cid;
        $conn->query("
            INSERT INTO restaurant_category_links (restaurant_id, category_id)
            VALUES ($restaurant_id, $cid)
        ");
    }
}

// Insert beach links
if (!empty($beach_ids)) {
    foreach ($beach_ids as $bid) {
        $bid = (int)$bid;
        $conn->query("
            INSERT INTO restaurant_beach_links (restaurant_id, beach_id)
            VALUES ($restaurant_id, $bid)
        ");
    }
}

// Redirect back
header("Location: admin_restaurants.php");
exit;
