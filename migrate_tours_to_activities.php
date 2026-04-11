<?php
// migrate_tours_to_activities.php
// this version uses your existing connect.php credentials

ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'connect.php'; // <-- this should set $conn to your main DB (watson_costricacaribbean)

echo "<pre>";

// 1) make sure tables exist
$q1 = "CREATE TABLE IF NOT EXISTS activity_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    slug VARCHAR(150) NOT NULL,
    main_image VARCHAR(255) DEFAULT NULL,
    short_description TEXT,
    is_active TINYINT(1) DEFAULT 1,
    display_order INT DEFAULT 0
) ENGINE=InnoDB";
if (!$conn->query($q1)) {
    die("Failed creating activity_categories: " . $conn->error);
}

$q2 = "CREATE TABLE IF NOT EXISTS activity_options (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) DEFAULT 0,
    currency VARCHAR(10) DEFAULT 'CRC',
    duration_label VARCHAR(100),
    main_image VARCHAR(255),
    gallery_images TEXT,
    is_active TINYINT(1) DEFAULT 1,
    display_order INT DEFAULT 0,
    CONSTRAINT fk_activity_cat FOREIGN KEY (category_id) REFERENCES activity_categories(id) ON DELETE CASCADE
) ENGINE=InnoDB";
if (!$conn->query($q2)) {
    die("Failed creating activity_options: " . $conn->error);
}

echo "Tables OK\n";

// 2) make sure 'Tours' category exists
$toursCatId = 0;
$res = $conn->query("SELECT id FROM activity_categories WHERE slug='tours' LIMIT 1");
if ($res && $res->num_rows) {
    $row = $res->fetch_assoc();
    $toursCatId = (int)$row['id'];
    echo "Tours category exists: $toursCatId\n";
} else {
    $conn->query("INSERT INTO activity_categories (name, slug, main_image, short_description, is_active, display_order)
                  VALUES ('Tours', 'tours', 'images/tours.jpg', 'Jungle, snorkeling, Cahuita and more.', 1, 10)");
    $toursCatId = $conn->insert_id;
    echo "Tours category created: $toursCatId\n";
}

// 3) read from SAME DB: table 'tours'
$toursRes = $conn->query("SELECT * FROM tours");
if (!$toursRes) {
    die("Could not read from tours table in this DB: " . $conn->error . "\nMake sure the 'tours' table exists in this same database.");
}

$imported = 0;
while ($tour = $toursRes->fetch_assoc()) {
    $title = $tour['title'] ?? $tour['name'] ?? $tour['tour_name'] ?? 'Tour sin nombre';
    $description = $tour['description'] ?? $tour['long_description'] ?? $tour['short_description'] ?? '';

    // price
    if (isset($tour['price_crc'])) {
        $price = (float)$tour['price_crc'];
        $currency = 'CRC';
    } elseif (isset($tour['price'])) {
        $price = (float)$tour['price'];
        $currency = 'CRC';
    } elseif (isset($tour['price_usd'])) {
        $price = (float)$tour['price_usd'];
        $currency = 'USD';
    } else {
        $price = 0;
        $currency = 'CRC';
    }

    $duration = $tour['duration'] ?? $tour['tour_duration'] ?? '';
    $main_image = $tour['image_main'] ?? $tour['main_image'] ?? '';

    $stmt = $conn->prepare("INSERT INTO activity_options
        (category_id, title, description, price, currency, duration_label, main_image, is_active, display_order)
        VALUES (?, ?, ?, ?, ?, ?, ?, 1, 0)");
    $stmt->bind_param("issdsss", $toursCatId, $title, $description, $price, $currency, $duration, $main_image);
    $stmt->execute();
    $stmt->close();

    $imported++;
}

echo "Imported $imported tours.\n";
echo "Done.\n";
echo "</pre>";
