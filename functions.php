<?php
$host = 'localhost';
$db   = 'caribe_vibes';        // use your existing DB name
$user = 'root';                // adjust credentials
$pass = '';
//$host = 'localhost';
//$db   = 'watson_pymesweb';        // use your existing DB name
//$user = 'watson_costaricacaribbean';                // adjust credentials
//$pass = 'Wickedwat1977lola@';


$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    throw new PDOException($e->getMessage(), (int)$e->getCode());
}

function getHotelBySlug(string $slug): ?array {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM hotels WHERE slug = ?');
    $stmt->execute([$slug]);
    return $stmt->fetch() ?: null;
}

function getHotelContent(int $hotel_id, string $page, string $section): string {
    global $pdo;
    $stmt = $pdo->prepare('SELECT content FROM content_blocks WHERE hotel_id = ? AND page = ? AND section = ?');
    $stmt->execute([$hotel_id, $page, $section]);
    $row = $stmt->fetch();
    return $row ? $row['content'] : '';
}
?>