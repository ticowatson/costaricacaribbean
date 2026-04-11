<?php
header('Content-Type: application/xml; charset=UTF-8');
require __DIR__ . '/connect.php';

$host = 'https://costaricacaribbean.com';

function url_node(string $loc, ?string $lastmod = null): string {
  $loc = htmlspecialchars($loc, ENT_QUOTES);
  $xml = "<url><loc>{$loc}</loc>";
  if ($lastmod) $xml .= "<lastmod>{$lastmod}</lastmod>";
  $xml .= "</url>";
  return $xml;
}

echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
echo "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";

echo url_node($host . "/") . "\n";

// Beaches
$res = $conn->query("SELECT slug FROM beaches WHERE slug <> ''");
if ($res) while ($r = $res->fetch_assoc()) {
  echo url_node($host . "/beaches/" . rawurlencode($r['slug'])) . "\n";
}

// Restaurants (active)
$res = $conn->query("SELECT slug FROM restaurants WHERE slug <> '' AND status='active'");
if ($res) while ($r = $res->fetch_assoc()) {
  echo url_node($host . "/restaurants/" . rawurlencode($r['slug'])) . "\n";
}

// Services (if you have slugs; otherwise skip)
$res = $conn->query("SELECT slug FROM local_services WHERE slug IS NOT NULL AND slug <> ''");
if ($res) while ($r = $res->fetch_assoc()) {
  echo url_node($host . "/services/" . rawurlencode($r['slug'])) . "\n";
}

// Activities (active)
$res = $conn->query("SELECT slug FROM activities WHERE slug <> '' AND is_active=1");
if ($res) while ($r = $res->fetch_assoc()) {
  echo url_node($host . "/activities/" . rawurlencode($r['slug'])) . "\n";
}

echo "</urlset>";
