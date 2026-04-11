<?php
// admin/update_restaurant.php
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
    return trim($text, '-');
}

function uniqueSlugExcludeId($conn, $slug, $id) {
    $base = $slug;
    $i = 2;
    while (true) {
        $safe = $conn->real_escape_string($slug);
        $q = $conn->query("SELECT id FROM restaurants WHERE slug='$safe' AND id <> " . (int)$id . " LIMIT 1");
        if (!$q || $q->num_rows === 0) return $slug;
        $slug = $base . '-' . $i;
        $i++;
    }
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if ($id <= 0) {
    die('Invalid restaurant ID');
}

// Arrays
$category_ids = isset($_POST['category_ids']) && is_array($_POST['category_ids'])
    ? array_map('intval', $_POST['category_ids'])
    : [];

$beach_ids = isset($_POST['beach_ids']) && is_array($_POST['beach_ids'])
    ? array_map('intval', $_POST['beach_ids'])
    : [];

// Simple fields
$name            = trim($_POST['name'] ?? '');
$slugInput = trim($_POST['slug'] ?? '');
$slug = $slugInput !== '' ? slugify($slugInput) : slugify($name);

if ($slug === '') {
    die('Slug could not be generated.');
}

$slug = uniqueSlugExcludeId($conn, $slug, $id);

$phone           = trim($_POST['phone'] ?? '');
$whatsapp        = trim($_POST['whatsapp'] ?? '');
$schedule        = trim($_POST['schedule'] ?? '');
$location_label  = trim($_POST['location_label'] ?? '');
$website_url     = trim($_POST['website_url'] ?? '');
$google_maps_url = trim($_POST['google_maps_url'] ?? '');
$description     = trim($_POST['description'] ?? '');
// Keywords (comma separated) -> normalized
$keywords_raw = trim($_POST['keywords'] ?? '');

function normalize_keywords(string $raw): string {
    if ($raw === '') return '';
    $parts = array_map('trim', explode(',', $raw));
    $parts = array_filter($parts, fn($k) => $k !== '');
    $parts = array_map(fn($k) => mb_strtolower($k, 'UTF-8'), $parts);
    $parts = array_values(array_unique($parts));
    return implode(', ', $parts);
}

$keywords = normalize_keywords($keywords_raw);

$instagram_url   = trim($_POST['instagram_url'] ?? '');
$facebook_url    = trim($_POST['facebook_url'] ?? '');
$tiktok_url      = trim($_POST['tiktok_url'] ?? '');

$has_delivery    = isset($_POST['has_delivery']) ? 1 : 0;
$has_pickup      = isset($_POST['has_pickup']) ? 1 : 0;
$has_reservation = isset($_POST['has_reservation']) ? 1 : 0;

$show_on_homepage  = isset($_POST['show_on_homepage']) ? 1 : 0;
$homepage_priority = isset($_POST['homepage_priority']) ? (int)$_POST['homepage_priority'] : 0;
if ($homepage_priority < 0) $homepage_priority = 0;

$status      = $_POST['status'] ?? 'active';
$user_id     = !empty($_POST['user_id']) ? (int)$_POST['user_id'] : null;
$business_id = !empty($_POST['business_id']) ? (int)$_POST['business_id'] : null;

// trial_ends_at from datetime-local
$trial_ends_at_raw = $_POST['trial_ends_at'] ?? '';
$trial_ends_at_db  = null;
if ($trial_ends_at_raw !== '') {
    // "YYYY-MM-DDTHH:MM" -> "YYYY-MM-DD HH:MM:SS"
    $trial_ends_at_db = str_replace('T', ' ', $trial_ends_at_raw) . ':00';
}

// monthly_price
$monthly_price_db = null;
if (isset($_POST['monthly_price']) && $_POST['monthly_price'] !== '') {
    $monthly_price_db = (float)$_POST['monthly_price'];
}

// primary category_id (optional)
$primary_category_id = !empty($category_ids) ? $category_ids[0] : null;

// Build UPDATE
$sql = "
    UPDATE restaurants
    SET
        name            = " . esc($conn, $name) . ",
        slug            = " . esc($conn, $slug) . ",
        description     = " . esc($conn, $description) . ",
        keywords        = " . esc($conn, $keywords) . ",
        phone           = " . esc($conn, $phone) . ",
        whatsapp        = " . esc($conn, $whatsapp) . ",
        schedule        = " . esc($conn, $schedule) . ",
        location_label  = " . esc($conn, $location_label) . ",
        google_maps_url = " . esc($conn, $google_maps_url) . ",
        website_url     = " . esc($conn, $website_url) . ",
        instagram_url   = " . esc($conn, $instagram_url) . ",
        facebook_url    = " . esc($conn, $facebook_url) . ",
        tiktok_url      = " . esc($conn, $tiktok_url) . ",
        has_delivery    = " . (int)$has_delivery . ",
        has_pickup      = " . (int)$has_pickup . ",
        has_reservation = " . (int)$has_reservation . ",
        status          = " . esc($conn, $status) . ",
             show_on_homepage  = " . (int)$show_on_homepage . ",
        homepage_priority = " . (int)$homepage_priority . ",
        trial_ends_at   = " . esc($conn, $trial_ends_at_db) . ",
        monthly_price   = " . esc($conn, $monthly_price_db) . ",
        business_id     = " . esc($conn, $business_id) . ",
        user_id         = " . esc($conn, $user_id) . ",
        category_id     = " . esc($conn, $primary_category_id) . ",
        updated_at      = NOW()
    WHERE id = " . (int)$id . "
";


if (!$conn->query($sql)) {
    die("Error updating restaurant: " . $conn->error . "<br>SQL: " . $sql);
}

// Reset category links
$conn->query("DELETE FROM restaurant_category_links WHERE restaurant_id = $id");
if (!empty($category_ids)) {
    $sqlCat = "INSERT IGNORE INTO restaurant_category_links (restaurant_id, category_id) VALUES (?, ?)";
    $stmtCat = $conn->prepare($sqlCat);
    foreach ($category_ids as $cid) {
        if ($cid <= 0) continue;
        $stmtCat->bind_param("ii", $id, $cid);
        $stmtCat->execute();
    }
    $stmtCat->close();
}

// Reset beach links
$conn->query("DELETE FROM restaurant_beach_links WHERE restaurant_id = $id");
if (!empty($beach_ids)) {
    $sqlBeach = "INSERT IGNORE INTO restaurant_beach_links (restaurant_id, beach_id) VALUES (?, ?)";
    $stmtB = $conn->prepare($sqlBeach);
    foreach ($beach_ids as $bid) {
        if ($bid <= 0) continue;
        $stmtB->bind_param("ii", $id, $bid);
        $stmtB->execute();
    }
    $stmtB->close();
}

header("Location: admin_restaurants.php");
exit;

