<?php
// /ajax/search_suggest.php
header('Content-Type: application/json; charset=utf-8');

// IMPORTANT: ajax folder is one level deeper than connect.php + config/
require_once __DIR__ . '/../connect.php';
require_once __DIR__ . '/../config/base.php';

$q = trim($_GET['q'] ?? '');
$q = normalize_search_query($q);

if (mb_strlen($q) < 2) {
  echo json_encode(['groups' => []]);
  exit;
}

$like = normalize_like_query($q);


$limit = 3;

function runQuery($conn, $sql, $types, $params) {
  $stmt = $conn->prepare($sql);
  if (!$stmt) return [];
  $stmt->bind_param($types, ...$params);
  $stmt->execute();
  $res = $stmt->get_result();
  $out = [];
  while ($row = $res->fetch_assoc()) $out[] = $row;
  $stmt->close();
  return $out;
}

function activityUrl($row, $BASE_URL){
  if (!empty($row['slug'])) return $BASE_URL . '/activities/' . rawurlencode($row['slug']);
  return $BASE_URL . '/activity_detail.php?id=' . (int)$row['id'];
}

function restaurantUrl($row, $BASE_URL){
  if (!empty($row['slug'])) return $BASE_URL . '/restaurants/' . rawurlencode($row['slug']);
  return $BASE_URL . '/restaurant_detail.php?id=' . (int)$row['id'];
}

function serviceUrl($row, $BASE_URL){
  if (!empty($row['slug'])) return $BASE_URL . '/services/' . rawurlencode($row['slug']);
  return $BASE_URL . '/service_detail.php?id=' . (int)$row['id'];
}

function beachUrl($row, $BASE_URL){
  if (!empty($row['slug'])) return $BASE_URL . '/beaches/' . rawurlencode($row['slug']);
  return $BASE_URL . '/beach/beach.php?slug=' . urlencode($row['slug'] ?? '');
}


$groups = [
  'beaches'     => [],
  'activities'  => [],
  'restaurants' => [],
  'services'    => [],
  'essentials'  => [],
];

// --- Essentials parent id (optional) ---
$essId = null;
$ess = runQuery($conn,
  "SELECT id FROM service_categories WHERE name = ? LIMIT 1",
  "s",
  ["Essentials & Infrastructure"]
);
if ($ess) $essId = (int)$ess[0]['id'];

// 1) Beaches (FULLTEXT + fallback)
// 1) Beaches (FULLTEXT + fallback)
$rows = runQuery($conn, "
  SELECT id, name, slug,
         MATCH(name, description1, description2, keywords) AGAINST (? IN NATURAL LANGUAGE MODE) AS score
  FROM beaches
  WHERE MATCH(name, description1, description2, keywords) AGAINST (? IN NATURAL LANGUAGE MODE)
  ORDER BY score DESC
  LIMIT {$limit}
", "ss", [$q, $q]);

if (empty($rows)) {
  $rows = runQuery($conn, "
    SELECT id, name, slug
    FROM beaches
    WHERE name LIKE ? OR slug LIKE ? OR keywords LIKE ?
    ORDER BY name ASC
    LIMIT {$limit}
  ", "sss", [$like, $like, $like]);
}

foreach ($rows as $r) {
  $groups['beaches'][] = [
    'title'   => $r['name'],
    'subtext' => 'Beach',
    'url'     => beachUrl($r, $BASE_URL)
  ];
}



// 2) Activities (FULLTEXT + fallback)
$rows = runQuery($conn, "
  SELECT a.id, a.title, a.slug, bch.name AS beach_name,
         MATCH(a.title, a.short_description, a.description, a.keywords) AGAINST (? IN NATURAL LANGUAGE MODE) AS score
  FROM activities a
  LEFT JOIN businesses biz ON biz.id = a.business_id
  LEFT JOIN beaches bch ON bch.id = biz.beach_id
  WHERE MATCH(a.title, a.short_description, a.description, a.keywords) AGAINST (? IN NATURAL LANGUAGE MODE)
  ORDER BY score DESC
  LIMIT {$limit}
", "ss", [$q, $q]);

if (empty($rows)) {
  $rows = runQuery($conn, "
    SELECT a.id, a.title, a.slug, bch.name AS beach_name
    FROM activities a
    LEFT JOIN businesses biz ON biz.id = a.business_id
    LEFT JOIN beaches bch ON bch.id = biz.beach_id
    WHERE a.title LIKE ?
       OR a.short_description LIKE ?
       OR a.description LIKE ?
       OR a.keywords LIKE ?
    ORDER BY a.title ASC
    LIMIT {$limit}
  ", "ssss", [$like, $like, $like, $like]);
}

foreach ($rows as $r) {
  $groups['activities'][] = [
    'title'   => $r['title'],
    'subtext' => $r['beach_name'] ? ('Beach: ' . $r['beach_name']) : '',
    'url'     => activityUrl($r, $BASE_URL)
  ];
}


// 3) Restaurants (FULLTEXT + fallback)

// 3b) Restaurants via MENU ITEMS (FULLTEXT + fallback)
$menuRows = runQuery($conn, "
  SELECT 
    r.id, r.name, r.slug,
    GROUP_CONCAT(DISTINCT m.title ORDER BY m.title SEPARATOR ', ') AS matched_items,
    MAX(MATCH(m.title, m.description) AGAINST (? IN NATURAL LANGUAGE MODE)) AS score
  FROM restaurant_menu_items m
  JOIN restaurants r ON r.id = m.restaurant_id
  WHERE m.is_active = 1
    AND r.status = 'active'
    AND MATCH(m.title, m.description) AGAINST (? IN NATURAL LANGUAGE MODE)
  GROUP BY r.id
  ORDER BY score DESC
  LIMIT {$limit}
", "ss", [$q, $q]);

if (empty($menuRows)) {
  $menuRows = runQuery($conn, "
    SELECT 
      r.id, r.name, r.slug,
      GROUP_CONCAT(DISTINCT m.title ORDER BY m.title SEPARATOR ', ') AS matched_items
    FROM restaurant_menu_items m
    JOIN restaurants r ON r.id = m.restaurant_id
    WHERE m.is_active = 1
      AND r.status = 'active'
      AND (m.title LIKE ? OR m.description LIKE ?)
    GROUP BY r.id
    ORDER BY r.name ASC
    LIMIT {$limit}
  ", "ss", [$like, $like]);
}

// Merge menu hits into restaurants suggestions (avoid duplicates by slug)
if (!empty($menuRows)) {
  $seen = [];
  foreach ($groups['restaurants'] as $x) {
    $seen[$x['url']] = true;
  }

  foreach ($menuRows as $r) {
    $url = restaurantUrl($r, $BASE_URL);
    if (isset($seen[$url])) continue;

    $groups['restaurants'][] = [
      'title'   => $r['name'],
      'subtext' => !empty($r['matched_items']) ? ('Menu: ' . $r['matched_items']) : 'Menu match',
      'url'     => $url
    ];
    $seen[$url] = true;

    // keep restaurants group small
    if (count($groups['restaurants']) >= $limit) break;
  }
}




$rows = runQuery($conn, "
  SELECT r.id, r.name, r.slug,
         GROUP_CONCAT(DISTINCT b.name ORDER BY b.name SEPARATOR ', ') AS beaches,
         MATCH(r.name, r.description, r.keywords) AGAINST (? IN NATURAL LANGUAGE MODE) AS score
  FROM restaurants r
  LEFT JOIN restaurant_beach_links rbl ON rbl.restaurant_id = r.id
  LEFT JOIN beaches b ON b.id = rbl.beach_id
WHERE r.status = 'active'
  AND MATCH(r.name, r.description, r.keywords)
      AGAINST (? IN NATURAL LANGUAGE MODE)
  GROUP BY r.id
  ORDER BY score DESC
  LIMIT {$limit}
", "ss", [$q, $q]);

if (empty($rows)) {
  $rows = runQuery($conn, "
    SELECT r.id, r.name, r.slug,
           GROUP_CONCAT(DISTINCT b.name ORDER BY b.name SEPARATOR ', ') AS beaches
    FROM restaurants r
    LEFT JOIN restaurant_beach_links rbl ON rbl.restaurant_id = r.id
    LEFT JOIN beaches b ON b.id = rbl.beach_id
WHERE r.status = 'active'
  AND (
       r.name LIKE ?
    OR r.description LIKE ?
    OR r.keywords LIKE ?
  )

    GROUP BY r.id
    ORDER BY r.name ASC
    LIMIT {$limit}
  ", "sss", [$like, $like, $like]);
}

foreach ($rows as $r) {
  $groups['restaurants'][] = [
    'title'   => $r['name'],
    'subtext' => $r['beaches'] ? ('Beaches: ' . $r['beaches']) : '',
    'url'     => restaurantUrl($r, $BASE_URL)
  ];
}


// 4) Services (FULLTEXT + fallback)
$rows = runQuery($conn, "
  SELECT s.id, s.name, s.slug,
         GROUP_CONCAT(DISTINCT b.name ORDER BY b.name SEPARATOR ', ') AS beaches,
         MATCH(s.name, s.description, s.keywords) AGAINST (? IN NATURAL LANGUAGE MODE) AS score
  FROM local_services s
  LEFT JOIN service_beach_links sbl ON sbl.service_id = s.id
  LEFT JOIN beaches b ON b.id = sbl.beach_id
  WHERE MATCH(s.name, s.description, s.keywords) AGAINST (? IN NATURAL LANGUAGE MODE)
  GROUP BY s.id
  ORDER BY score DESC
  LIMIT {$limit}
", "ss", [$q, $q]);

if (empty($rows)) {
  $rows = runQuery($conn, "
    SELECT s.id, s.name, s.slug,
           GROUP_CONCAT(DISTINCT b.name ORDER BY b.name SEPARATOR ', ') AS beaches
    FROM local_services s
    LEFT JOIN service_beach_links sbl ON sbl.service_id = s.id
    LEFT JOIN beaches b ON b.id = sbl.beach_id
    WHERE s.name LIKE ?
       OR s.description LIKE ?
       OR s.address LIKE ?
       OR s.keywords LIKE ?
    GROUP BY s.id
    ORDER BY s.name ASC
    LIMIT {$limit}
  ", "ssss", [$like, $like, $like, $like]);
}

foreach ($rows as $r) {
  $groups['services'][] = [
    'title'   => $r['name'],
    'subtext' => $r['beaches'] ? ('Beaches: ' . $r['beaches']) : '',
    'url'     => serviceUrl($r, $BASE_URL)
  ];
}


// 5) Essentials (FULLTEXT + fallback)
if ($essId) {
  $rows = runQuery($conn, "
    SELECT s.id, s.name, s.slug,
           GROUP_CONCAT(DISTINCT b.name ORDER BY b.name SEPARATOR ', ') AS beaches,
           MATCH(s.name, s.description, s.keywords) AGAINST (? IN NATURAL LANGUAGE MODE) AS score
    FROM local_services s
    INNER JOIN service_category_links scl ON scl.service_id = s.id
    INNER JOIN service_categories sc ON sc.id = scl.category_id
    LEFT JOIN service_beach_links sbl ON sbl.service_id = s.id
    LEFT JOIN beaches b ON b.id = sbl.beach_id
    WHERE MATCH(s.name, s.description, s.keywords) AGAINST (? IN NATURAL LANGUAGE MODE)
      AND (sc.id = ? OR sc.parent_id = ?)
    GROUP BY s.id
    ORDER BY score DESC
    LIMIT {$limit}
  ", "sii", [$q, $essId, $essId]);

  if (empty($rows)) {
    $rows = runQuery($conn, "
      SELECT s.id, s.name, s.slug,
             GROUP_CONCAT(DISTINCT b.name ORDER BY b.name SEPARATOR ', ') AS beaches
      FROM local_services s
      INNER JOIN service_category_links scl ON scl.service_id = s.id
      INNER JOIN service_categories sc ON sc.id = scl.category_id
      LEFT JOIN service_beach_links sbl ON sbl.service_id = s.id
      LEFT JOIN beaches b ON b.id = sbl.beach_id
      WHERE (s.name LIKE ? OR s.description LIKE ? OR s.address LIKE ? OR s.keywords LIKE ?)
        AND (sc.id = ? OR sc.parent_id = ?)
      GROUP BY s.id
      ORDER BY s.name ASC
      LIMIT {$limit}
    ", "ssssii", [$like, $like, $like, $like, $essId, $essId]);
  }

  foreach ($rows as $r) {
    $groups['essentials'][] = [
      'title'   => $r['name'],
      'subtext' => $r['beaches'] ? ('Beaches: ' . $r['beaches']) : '',
      'url'     => serviceUrl($r, $BASE_URL)
    ];
  }
}


echo json_encode(['groups' => $groups], JSON_UNESCAPED_UNICODE);
 