<?php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
    header("Location: index.php");
    exit;
}

include '../connect.php';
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
        $q = $conn->query("SELECT id FROM local_services WHERE slug='$safe' LIMIT 1");
        if (!$q || $q->num_rows === 0) return $slug;
        $slug = $base . '-' . $i;
        $i++;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Business (company) – optional
    $business_id = isset($_POST['business_id']) ? (int)$_POST['business_id'] : null;
    if ($business_id <= 0) {
        $business_id = null;
    }

    // Many-to-many beaches
    $selected_beaches = $_POST['beach_ids'] ?? [];

    // Basic fields
   $name = trim($_POST['name'] ?? '');
if ($name === '') die("Name is required.");

    $description  = $_POST['description']  ?? '';
    // Keywords (comma separated) -> normalized
$keywords_raw = trim($_POST['keywords'] ?? '');

function normalize_keywords(string $raw): string {
    $raw = trim($raw);
    if ($raw === '') return '';
    $parts = array_map('trim', explode(',', $raw));
    $parts = array_filter($parts, fn($k) => $k !== '');
    $parts = array_map(fn($k) => mb_strtolower($k, 'UTF-8'), $parts);
    $parts = array_values(array_unique($parts));
    return implode(', ', $parts);
}

$keywords = normalize_keywords($keywords_raw);

$show_on_homepage  = isset($_POST['show_on_homepage']) ? 1 : 0;
$homepage_priority = (int)($_POST['homepage_priority'] ?? 0);
if ($homepage_priority < 0) $homepage_priority = 0;


    
    $contact_info = $_POST['contact_info'] ?? '';
    $website_url  = $_POST['website_url']  ?? '';
    $address      = $_POST['address']      ?? '';
    $hours        = $_POST['hours']        ?? '';
    $whatsapp     = $_POST['whatsapp']     ?? null;

    // Social media
    $facebook_url  = trim($_POST['facebook_url']  ?? '');
    $instagram_url = trim($_POST['instagram_url'] ?? '');
    $tiktok_url    = trim($_POST['tiktok_url']    ?? '');
$google_maps_url = trim($_POST['google_maps_url'] ?? '');
    // Folder for service images
    $uploadDir = '../uploads/services/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $image_url = null;

    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $origName = basename($_FILES['image']['name']);
        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));

        $allowed = ['jpg','jpeg','png','gif','webp'];
        if (in_array($ext, $allowed)) {
            $filename = uniqid('service_', true) . '.' . $ext;
            $target_path = $uploadDir . $filename;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
                $image_url = $filename; // save only filename
            }
        }
    }
$slugInput = trim($_POST['slug'] ?? '');
$slug = $slugInput !== '' ? slugify($slugInput) : slugify($name);
if ($slug === '') die('Slug could not be generated.');
$slug = uniqueSlug($conn, $slug);

    // Insert into local_services INCLUDING business_id
$stmt = $conn->prepare("
INSERT INTO local_services 
(business_id, name, slug, description, keywords, contact_info, website_url,
 facebook_url, instagram_url, tiktok_url,
 image_url, address, google_maps_url, hours, whatsapp,
 show_on_homepage, homepage_priority)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
  "issssssssssssssii",
  $business_id,
  $name,
  $slug,
  $description,
  $keywords,
  $contact_info,
  $website_url,
  $facebook_url,
  $instagram_url,
  $tiktok_url,
  $image_url,
  $address,
  $google_maps_url,
  $hours,
  $whatsapp,
  $show_on_homepage,
  $homepage_priority
);



    $stmt->execute();
    $service_id = $stmt->insert_id;
    $stmt->close();

    // Many-to-many beaches in service_beach_links
    if (!empty($selected_beaches)) {
        foreach ($selected_beaches as $bId) {
            $bId = (int)$bId;
            if ($bId > 0) {
                $conn->query("
                    INSERT INTO service_beach_links (service_id, beach_id)
                    VALUES ($service_id, $bId)
                ");
            }
        }
    }

    // Many-to-many categories
    if (!empty($_POST['category_ids'])) {
        $category_ids = $_POST['category_ids'];
        $link_stmt = $conn->prepare("
            INSERT INTO service_category_links (service_id, category_id)
            VALUES (?, ?)
        ");
        foreach ($category_ids as $cat_id) {
            $cid = (int)$cat_id;
            if ($cid > 0) {
                $link_stmt->bind_param("ii", $service_id, $cid);
                $link_stmt->execute();
            }
        }
        $link_stmt->close();
    }

    header("Location: admin_local_services.php");
    exit;
}
?>
