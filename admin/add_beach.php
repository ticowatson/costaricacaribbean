<?php
// admin/add_beach.php
require_once 'admin_header.php';
require_once '../connect.php';

function slugify($text) {
  $text = trim($text);
  if ($text === '') return '';
  $text = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
  $text = strtolower($text);
  $text = preg_replace('/[^a-z0-9]+/', '-', $text);
  return trim($text, '-');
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

function uniqueSlugBeach($conn, $slug) {
  $base = $slug;
  $i = 2;
  while (true) {
    $safe = $conn->real_escape_string($slug);
    $q = $conn->query("SELECT id FROM beaches WHERE slug='$safe' LIMIT 1");
    if (!$q || $q->num_rows === 0) return $slug;
    $slug = $base . '-' . $i;
    $i++;
  }
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header("Location: admin_create_beach.php");
  exit;
}

$name = trim($_POST['name'] ?? '');
if ($name === '') die("Name is required.");

$slugInput = trim($_POST['slug'] ?? '');
$slug = $slugInput !== '' ? slugify($slugInput) : slugify($name);
if ($slug === '') die("Slug could not be generated.");
$slug = uniqueSlugBeach($conn, $slug);

$hero_class   = trim($_POST['hero_class'] ?? '');
$description1 = trim($_POST['description1'] ?? '');
$description2 = trim($_POST['description2'] ?? '');
$keywords     = normalize_keywords(trim($_POST['keywords'] ?? ''));

// Basic validation
if ($description1 === '') {
  die("Description 1 is required.");
}

$stmt = $conn->prepare("
  INSERT INTO beaches (name, slug, hero_class, description1, description2, keywords)
  VALUES (?, ?, ?, ?, ?, ?)
");
$stmt->bind_param("ssssss", $name, $slug, $hero_class, $description1, $description2, $keywords);
$stmt->execute();
$stmt->close();

header("Location: admin_create_beach.php?msg=" . urlencode("Beach added."));
exit;
