<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

session_start();
if (!isset($_SESSION['admin_user_id'])) {
  header("Location: index.php");
  exit;
}

require_once '../connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header("Location: admin_activities.php");
  exit;
}

function slugify($text) {
  $text = trim($text);
  if ($text === '') return '';
  $text = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
  $text = strtolower($text);
  $text = preg_replace('/[^a-z0-9]+/', '-', $text);
  return trim($text, '-');
}

function uniqueSlug($conn, $slug) {
  $base = $slug;
  $i = 2;
  while (true) {
    $safe = $conn->real_escape_string($slug);
    $q = $conn->query("SELECT id FROM activities WHERE slug='$safe' LIMIT 1");
    if (!$q || $q->num_rows === 0) return $slug;
    $slug = $base . '-' . $i;
    $i++;
  }
}

function uniqueSlugExcludeId($conn, $slug, $id) {
  $base = $slug;
  $i = 2;
  while (true) {
    $safe = $conn->real_escape_string($slug);
    $q = $conn->query("SELECT id FROM activities WHERE slug='$safe' AND id <> " . (int)$id . " LIMIT 1");
    if (!$q || $q->num_rows === 0) return $slug;
    $slug = $base . '-' . $i;
    $i++;
  }
}

function normalize_keywords(string $raw): string {
  $raw = trim($raw);
  if ($raw === '') return '';
  $parts = array_map('trim', explode(',', $raw));
  $parts = array_filter($parts, fn($k) => $k !== '');
  $parts = array_map(fn($k) => mb_strtolower($k, 'UTF-8'), $parts);
  $parts = array_values(array_unique($parts));
  return implode(', ', $parts);
}

// ------- INPUTS -------
$id          = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$business_id = isset($_POST['business_id']) ? (int)$_POST['business_id'] : 0;
$category_id = isset($_POST['category_id']) ? (int)$_POST['category_id'] : 0;

$title     = trim($_POST['title'] ?? '');
$slugInput = trim($_POST['slug'] ?? '');

$short_description = trim($_POST['short_description'] ?? '');
$description       = trim($_POST['description'] ?? '');

$keywords = normalize_keywords(trim($_POST['keywords'] ?? ''));

$google_maps_url = trim($_POST['google_maps_url'] ?? '');
$website_url     = trim($_POST['website_url'] ?? '');
$instagram_url   = trim($_POST['instagram_url'] ?? '');
$facebook_url    = trim($_POST['facebook_url'] ?? '');
$tiktok_url      = trim($_POST['tiktok_url'] ?? '');

$price          = (($_POST['price'] ?? '') === '' ? null : (float)$_POST['price']);
$currency       = trim($_POST['currency'] ?? 'CRC');
$duration_label = trim($_POST['duration_label'] ?? '');
$difficulty_level = trim($_POST['difficulty_level'] ?? '');

$good_for_families = isset($_POST['good_for_families']) ? 1 : 0;
$good_for_couples  = isset($_POST['good_for_couples'])  ? 1 : 0;
$good_for_groups   = isset($_POST['good_for_groups'])   ? 1 : 0;

$kids_allowed = (($_POST['kids_allowed'] ?? '') === '' ? 1 : (int)$_POST['kids_allowed']);
$min_age      = (($_POST['min_age'] ?? '') === '' ? null : (int)$_POST['min_age']);
$max_age      = (($_POST['max_age'] ?? '') === '' ? null : (int)$_POST['max_age']);

$languages             = trim($_POST['languages'] ?? '');
$physical_requirements = trim($_POST['physical_requirements'] ?? '');
$what_to_bring         = trim($_POST['what_to_bring'] ?? '');
$includes_text         = trim($_POST['includes_text'] ?? '');
$excludes_text         = trim($_POST['excludes_text'] ?? '');
$important_notes       = trim($_POST['important_notes'] ?? '');

$private_available   = isset($_POST['private_available']) ? 1 : 0;
$cancellation_policy = trim($_POST['cancellation_policy'] ?? '');

$min_people = (($_POST['min_people'] ?? '') === '' ? null : (int)$_POST['min_people']);
$max_people = (($_POST['max_people'] ?? '') === '' ? null : (int)$_POST['max_people']);

$uses_schedule = isset($_POST['uses_schedule']) ? 1 : 0;
$is_active     = isset($_POST['is_active']) ? 1 : 0;
$display_order = (($_POST['display_order'] ?? '') === '' ? 0 : (int)$_POST['display_order']);

// NEW: homepage fields
$show_on_homepage  = isset($_POST['show_on_homepage']) ? 1 : 0;
$homepage_priority = (($_POST['homepage_priority'] ?? '') === '' ? 0 : (int)$_POST['homepage_priority']);
if ($homepage_priority < 0) $homepage_priority = 0;

// ------- VALIDATION -------
if ($business_id <= 0 || $category_id <= 0 || $title === '') {
  $msg = urlencode("Business, category and title are required.");
  header("Location: admin_activities.php?msg={$msg}");
  exit;
}

// Slug generate + uniqueness
$slug = $slugInput !== '' ? slugify($slugInput) : slugify($title);
if ($slug === '') die("Slug could not be generated.");

if ($id > 0) {
  $slug = uniqueSlugExcludeId($conn, $slug, $id);
} else {
  $slug = uniqueSlug($conn, $slug);
}

// Normalize min/max people
if ($min_people !== null && $min_people < 1) $min_people = 1;
if ($max_people !== null && $min_people !== null && $max_people < $min_people) $max_people = $min_people;

// ------- UPDATE -------
if ($id > 0) {

  $sql = "
    UPDATE activities SET
      business_id=?,
      title=?,
      slug=?,
      short_description=?,
      description=?,
      keywords=?,
      google_maps_url=?,
      website_url=?,
      instagram_url=?,
      facebook_url=?,
      tiktok_url=?,
      price=?,
      currency=?,
      duration_label=?,
      difficulty_level=?,
      good_for_families=?,
      good_for_couples=?,
      good_for_groups=?,
      kids_allowed=?,
      min_age=?,
      max_age=?,
      languages=?,
      physical_requirements=?,
      what_to_bring=?,
      includes_text=?,
      excludes_text=?,
      important_notes=?,
      private_available=?,
      cancellation_policy=?,
      category_id=?,
      min_people=?,
      max_people=?,
      uses_schedule=?,
      is_active=?,
      display_order=?,
      show_on_homepage=?,
      homepage_priority=?,
      updated_at=NOW()
    WHERE id=?
  ";

  $stmt = $conn->prepare($sql);


$types = "issssssssssdsssiiiiiissssssssiiiiiiiii"; // ✅ 38 chars for 38 params

$stmt->bind_param(
  $types,
  $business_id,
  $title,
  $slug,
  $short_description,
  $description,
  $keywords,
  $google_maps_url,
  $website_url,
  $instagram_url,
  $facebook_url,
  $tiktok_url,
  $price,
  $currency,
  $duration_label,
  $difficulty_level,
  $good_for_families,
  $good_for_couples,
  $good_for_groups,
  $kids_allowed,
  $min_age,
  $max_age,
  $languages,
  $physical_requirements,
  $what_to_bring,
  $includes_text,
  $excludes_text,
  $important_notes,
  $private_available,
  $cancellation_policy,
  $category_id,
  $min_people,
  $max_people,
  $uses_schedule,
  $is_active,
  $display_order,
  $show_on_homepage,
  $homepage_priority,
  $id
);

$stmt->execute();
$stmt->close();


  $msg = "Activity updated successfully.";

} else {

  // ------- INSERT -------
$sql = "
  INSERT INTO activities (
    business_id, title, slug, short_description, description, keywords,
    google_maps_url, website_url, instagram_url, facebook_url, tiktok_url,
    price, currency, duration_label, difficulty_level,
    good_for_families, good_for_couples, good_for_groups,
    kids_allowed, min_age, max_age,
    languages, physical_requirements, what_to_bring,
    includes_text, excludes_text, important_notes,
    private_available, cancellation_policy,
    category_id, min_people, max_people,
    uses_schedule, is_active, display_order,
    show_on_homepage, homepage_priority,
    created_at, updated_at
  ) VALUES (
    ?, ?, ?, ?, ?, ?,
    ?, ?, ?, ?, ?,
    ?, ?, ?, ?,
    ?, ?, ?,
    ?, ?, ?,
    ?, ?, ?,
    ?, ?, ?,
    ?, ?,
    ?, ?, ?,
    ?, ?, ?,
    ?, ?,
    NOW(), NOW()
  )
";

  $stmt = $conn->prepare($sql);
  
error_log("Placeholders: " . substr_count($sql, '?'));
$types = "issssssssss"  // business_id + 10 strings
       . "dsss"         // price (double), currency, duration_label, difficulty_level
       . "iii"          // good_for_families, good_for_couples, good_for_groups
       . "iii"          // kids_allowed, min_age, max_age
       . "ssssss"       // languages, physical_requirements, what_to_bring, includes_text, excludes_text, important_notes
       . "is"           // private_available, cancellation_policy
       . "iii"          // category_id, min_people, max_people
       . "iii"          // uses_schedule, is_active, display_order
       . "ii";          // show_on_homepage, homepage_priority

$stmt->bind_param(
  $types,
  $business_id,
  $title,
  $slug,
  $short_description,
  $description,
  $keywords,
  $google_maps_url,
  $website_url,
  $instagram_url,
  $facebook_url,
  $tiktok_url,
  $price,
  $currency,
  $duration_label,
  $difficulty_level,
  $good_for_families,
  $good_for_couples,
  $good_for_groups,
  $kids_allowed,
  $min_age,
  $max_age,
  $languages,
  $physical_requirements,
  $what_to_bring,
  $includes_text,
  $excludes_text,
  $important_notes,
  $private_available,
  $cancellation_policy,
  $category_id,
  $min_people,
  $max_people,
  $uses_schedule,
  $is_active,
  $display_order,
  $show_on_homepage,
  $homepage_priority
);

$stmt->execute();
$stmt->close();
$id = $conn->insert_id;
  $msg = "Activity created successfully.";
}
// ---- SAVE BEACH LINKS ----
$beach_ids = $_POST['beach_ids'] ?? [];

// Clear old links
$conn->query("DELETE FROM activity_beach_links WHERE activity_id = " . (int)$id);

// Insert new links
if (!empty($beach_ids)) {
  $stmtBeach = $conn->prepare("INSERT INTO activity_beach_links (activity_id, beach_id) VALUES (?, ?)");

  foreach ($beach_ids as $bid) {
    $bid = (int)$bid;
    if ($bid > 0) {
      $stmtBeach->bind_param("ii", $id, $bid);
      $stmtBeach->execute();
    }
  }

  $stmtBeach->close();
}
// ---- SAVE BEACH LINKS ----
$beach_ids = $_POST['beach_ids'] ?? [];

// Clear old links
$conn->query("DELETE FROM activity_beach_links WHERE activity_id = " . (int)$id);

// Insert new links
if (!empty($beach_ids)) {
  $stmtBeach = $conn->prepare("INSERT INTO activity_beach_links (activity_id, beach_id) VALUES (?, ?)");

  foreach ($beach_ids as $bid) {
    $bid = (int)$bid;
    if ($bid > 0) {
      $stmtBeach->bind_param("ii", $id, $bid);
      $stmtBeach->execute();
    }
  }

  $stmtBeach->close();
}
header("Location: admin_activities.php?msg=" . urlencode($msg));
exit;
