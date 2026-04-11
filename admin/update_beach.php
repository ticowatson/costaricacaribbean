<?php
ob_start();
// admin/update_beach.php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
  header("Location: index.php");
  exit;
}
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

function uniqueSlugBeach($conn, $slug, $excludeId = 0) {
  $base = $slug;
  $i = 2;
  while (true) {
    $safe = $conn->real_escape_string($slug);
    $sql = "SELECT id FROM beaches WHERE slug='$safe'";
    if ($excludeId > 0) $sql .= " AND id <> " . (int)$excludeId;
    $sql .= " LIMIT 1";
    $q = $conn->query($sql);
    if (!$q || $q->num_rows === 0) return $slug;
    $slug = $base . '-' . $i;
    $i++;
  }
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if ($id <= 0) die("Invalid beach id.");

$name = trim($_POST['name'] ?? '');
if ($name === '') die("Name is required.");

$slugInput = trim($_POST['slug'] ?? '');
$slug = $slugInput !== '' ? slugify($slugInput) : slugify($name);
if ($slug === '') die("Slug could not be generated.");
$slug = uniqueSlugBeach($conn, $slug, $id);

$hero_class   = trim($_POST['hero_class'] ?? '');
$description1 = trim($_POST['description1'] ?? '');
$description2 = trim($_POST['description2'] ?? '');
$keywords     = normalize_keywords(trim($_POST['keywords'] ?? ''));

$stmt = $conn->prepare("
  UPDATE beaches SET
    name = ?,
    slug = ?,
    hero_class = ?,
    description1 = ?,
    description2 = ?,
    keywords = ?
  WHERE id = ?
  LIMIT 1
");
$stmt->bind_param(
  "ssssssi",
  $name,
  $slug,
  $hero_class,
  $description1,
  $description2,
  $keywords,
  $id
);

$stmt->execute();
$stmt->close();

header("Location: admin_create_beach.php?msg=" . urlencode("Beach updated."));
exit;
