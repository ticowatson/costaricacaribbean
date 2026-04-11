<?php
session_start();
require 'connect.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// -------------------------
// GET PARAMS
// -------------------------
$src      = trim($_GET['src'] ?? 'sticker');
$campaign = trim($_GET['campaign'] ?? ($_GET['season'] ?? ''));
$loc      = trim($_GET['loc'] ?? '');

// -------------------------
// DEVICE INFO
// -------------------------
$ua      = $_SERVER['HTTP_USER_AGENT'] ?? '';
$ip      = $_SERVER['REMOTE_ADDR'] ?? '';
$device  = preg_match('/mobile|android|iphone|ipad/i', $ua) ? 'mobile' : 'desktop';
$landing = $_SERVER['REQUEST_URI'] ?? '/scan.php';

// -------------------------
// NORMALIZE LOCATION
// loc_key = key used by welcome-style config
// slug    = pretty URL slug used by /beaches/... routes
// -------------------------
$loc_key = strtolower($loc);
$loc_key = preg_replace('/[^a-z0-9]/', '', $loc_key);

$slug = $loc_key;
$alias = [
    'puertoviejo' => 'puerto-viejo',
    'puntauva'    => 'punta-uva',
];

if (isset($alias[$slug])) {
    $slug = $alias[$slug];
}

// -------------------------
// STORE SESSION
// -------------------------
$_SESSION['traffic_src']      = $src;
$_SESSION['traffic_campaign'] = $campaign;
$_SESSION['traffic_loc']      = $slug;

// -------------------------
// LOG SCAN
// campaign column must exist in platform_scans
// -------------------------
$ins = $conn->prepare("
    INSERT INTO platform_scans
    (src, campaign, loc, landing_path, user_agent, ip_address, device)
    VALUES (?, ?, ?, ?, ?, ?, ?)
");

$locToLog = ($slug !== '') ? $slug : $loc;
$ins->bind_param("sssssss", $src, $campaign, $locToLog, $landing, $ua, $ip, $device);
$ins->execute();

$_SESSION['platform_scan_id'] = $conn->insert_id;

// -------------------------
// SAFE OUTPUT VARS
// -------------------------
$src_safe      = htmlspecialchars($src, ENT_QUOTES, 'UTF-8');
$campaign_safe = htmlspecialchars($campaign, ENT_QUOTES, 'UTF-8');
$loc_safe      = htmlspecialchars($loc_key, ENT_QUOTES, 'UTF-8');

// -------------------------
// TRACKING QUERY
// -------------------------
$tracking = [];
if ($src !== '') $tracking['src'] = $src;
if ($campaign !== '') $tracking['campaign'] = $campaign;
if ($loc_key !== '') $tracking['loc'] = $loc_key;

$tracking_query = http_build_query($tracking);

function with_tracking(string $url, string $tracking_query): string {
    if ($tracking_query === '') return $url;
    return $url . (strpos($url, '?') !== false ? '&' : '?') . $tracking_query;
}

// -------------------------
// LOCATION CONFIG
// same idea as welcome.php
// -------------------------
$locations = [
    'puertoviejo' => [
        'name' => 'Puerto Viejo',
        'subtitle' => 'Find the best things to do, eat, and explore nearby',
        'hero' => '/images/welcome/puerto-viejo-hero.webp',
        'guide_url' => '/beaches/puerto-viejo',
        'restaurants_url' => '/restaurants.php?beach=puerto-viejo',
        'beaches_url' => '/beaches/puerto-viejo',
        'tours_url' => '/activities.php',
        'services_url' => '/services.php',
        'accent' => '#0c6b61'
    ],
    'cahuita' => [
        'name' => 'Cahuita',
        'subtitle' => 'Explore beaches, food, and local experiences nearby',
        'hero' => '/images/welcome/cahuita-hero.jpg',
        'guide_url' => '/cahuita',
        'restaurants_url' => '/restaurants.php?beach=cahuita',
        'beaches_url' => '/beaches/cahuita',
        'tours_url' => '/activities.php',
        'services_url' => '/local_services.php?location=cahuita',
        'accent' => '#0f6d51'
    ],
    'manzanillo' => [
        'name' => 'Manzanillo',
        'subtitle' => 'Discover the beaches, tours, and local spots nearby',
        'hero' => '/images/welcome/manzanillo-hero.jpg',
        'guide_url' => '/manzanillo',
        'restaurants_url' => '/restaurants.php?beach=manzanillo',
        'beaches_url' => '/beaches/manzanillo',
        'tours_url' => '/activities.php',
        'services_url' => '/local_services.php?location=manzanillo',
        'accent' => '#115f56'
    ],
    'cocles' => [
        'name' => 'Cocles',
        'subtitle' => 'Find what to do, where to eat, and what to explore nearby',
        'hero' => '/images/welcome/cocles-hero.jpg',
        'guide_url' => '/cocles',
        'restaurants_url' => '/restaurants.php?beach=cocles',
        'beaches_url' => '/beaches/cocles',
        'tours_url' => '/activities.php',
        'services_url' => '/local_services.php?location=cocles',
        'accent' => '#0d6a5d'
    ],
    'puntauva' => [
        'name' => 'Punta Uva',
        'subtitle' => 'Discover beaches, kayaking, food, and local experiences nearby',
        'hero' => '/images/welcome/punta-uva-hero.jpg',
        'guide_url' => '/punta-uva',
        'restaurants_url' => '/restaurants.php?beach=punta-uva',
        'beaches_url' => '/beaches/punta-uva',
        'tours_url' => '/activities.php',
        'services_url' => '/local_services.php?location=punta-uva',
        'accent' => '#0c6b61'
    ]
];

// Default general experience if no valid loc
$is_general = !isset($locations[$loc_key]);

if ($is_general) {
    $current = [
        'name' => 'Costa Rica Caribbean',
        'subtitle' => 'Find beaches, restaurants, tours, and local services in the South Caribbean',
        'hero' => '/images/playa_chiquita.webp',
        'guide_url' => '/index.php',
        'restaurants_url' => '/restaurants.php',
        'beaches_url' => '/index.php#our-beaches',
        'tours_url' => '/activities.php',
        'services_url' => '/services.php',
        'accent' => '#0c6b61'
    ];
} else {
    $current = $locations[$loc_key];
}

// -------------------------
// PAGE VARS
// -------------------------
$page_title    = $is_general ? 'Discover the Costa Rica Caribbean' : 'Welcome to ' . $current['name'];
$page_subtitle = $current['subtitle'];
$hero_image    = $current['hero'];
$accent        = $current['accent'];
// -------------------------
// OVERRIDES BY SOURCE
// -------------------------
if ($src === 'car' && $is_general) {
   $page_title = 'Discover the Caribbean 🌴';
    $page_subtitle = "Beaches, restaurants, tours and local services in seconds.";
}
// -------------------------
// WHATSAPP CTA
// -------------------------
$wa_text = $is_general
    ? 'Hola 👋 vi CostaRicaCaribbean.com y quiero anunciar mi negocio.'
    : 'Hola 👋 vi CostaRicaCaribbean.com y quiero anunciar mi negocio en ' . $current['name'] . '.';

// -------------------------
// OPTIONAL: if you still want billboard to go to welcome.php,
// keep this block. If not, leave it commented.
// -------------------------
/*
if ($src === 'billboard' && !$is_general) {
    header("Location: /welcome.php?loc=" . urlencode($loc_key) . ($campaign !== '' ? '&campaign=' . urlencode($campaign) : ''));
    exit;
}
*/
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?> | CostaRicaCaribbean.com</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars($page_subtitle, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="theme-color" content="<?php echo htmlspecialchars($accent, ENT_QUOTES, 'UTF-8'); ?>">
    <style>
        :root{
            --accent: <?php echo htmlspecialchars($accent, ENT_QUOTES, 'UTF-8'); ?>;
            --bg: #f7f5ef;
            --card: rgba(255,255,255,0.92);
            --text: #1f2a2e;
            --shadow: 0 10px 30px rgba(0,0,0,0.14);
            --radius: 24px;
        }

        *{
            box-sizing:border-box;
            margin:0;
            padding:0;
        }

        body{
            font-family: Arial, Helvetica, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height:1.4;
        }

        a{
            text-decoration:none;
            color:inherit;
        }

        .page{
            max-width: 760px;
            margin: 0 auto;
            min-height: 100vh;
            background: #fff;
            box-shadow: 0 0 0 1px rgba(0,0,0,0.04);
        }

        .hero{
            position: relative;
            min-height: 340px;
            background-image:
                linear-gradient(to bottom, rgba(0,0,0,0.18), rgba(0,0,0,0.28)),
                url('<?php echo htmlspecialchars($hero_image, ENT_QUOTES, 'UTF-8'); ?>');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: end;
            padding: 22px;
        }

        .hero-content{
            width: 100%;
            background: rgba(255,255,255,0.84);
            backdrop-filter: blur(3px);
            border-radius: 22px;
            padding: 22px 20px;
        }

        .hero h1{
            font-size: clamp(2rem, 6vw, 3.2rem);
            line-height: 1.04;
            margin-bottom: 10px;
            color: #122128;
        }

        .hero p{
            font-size: 1.05rem;
            color: #33454d;
        }

        .content{
            padding: 18px 16px 30px;
        }

        .search-box{
            background:#fff;
            border-radius:20px;
            box-shadow: var(--shadow);
            padding:16px;
            margin-top:-22px;
            position:relative;
            z-index:2;
            margin-bottom:18px;
        }

        .search{
            display:flex;
            gap:10px;
        }

        .search input{
            flex:1;
            border:1px solid #d7dee5;
            border-radius:14px;
            padding:14px;
            font-size:16px;
            background:#fff;
        }

        .search button{
            border:0;
            border-radius:14px;
            padding:14px 18px;
            font-size:15px;
            font-weight:900;
            background:#00b074;
            color:#fff;
            cursor:pointer;
        }

        .button-grid{
            display:grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin-top: 16px;
            margin-bottom: 22px;
        }

        .action-card{
            border-radius: 20px;
            min-height: 96px;
            padding: 16px 18px;
            color:#fff;
            box-shadow: var(--shadow);
            display:flex;
            align-items:center;
            gap:14px;
            transition: transform .18s ease, box-shadow .18s ease;
        }

        .action-card:active,
        .action-card:hover{
            transform: translateY(-2px);
            box-shadow: 0 14px 34px rgba(0,0,0,0.16);
        }

        .action-card.full{
            grid-column: 1 / -1;
        }

        .icon{
            width:54px;
            height:54px;
            border-radius: 16px;
            background: rgba(255,255,255,0.18);
            display:flex;
            align-items:center;
            justify-content:center;
            font-size: 1.7rem;
            flex-shrink:0;
        }

        .action-text h2{
            font-size: 1.35rem;
            line-height:1.1;
            margin-bottom:4px;
        }

        .action-text span{
            font-size: .92rem;
            opacity:.95;
        }

        .restaurants{ background: linear-gradient(135deg, #ff7a18, #e24f00); }
        .beaches{ background: linear-gradient(135deg, #47b3ff, #1467dd); }
        .tours{ background: linear-gradient(135deg, #38c86a, #13995f); }
        .services{ background: linear-gradient(135deg, #8f5cff, #6943da); }
        .guide{ background: linear-gradient(135deg, #ffc928, #d79a00); color:#fff; }

        .promo-box{
            background: linear-gradient(135deg, #0c6b61, #0a4f47);
            color: #fff;
            border-radius: 22px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.18);
            margin-top: 18px;
        }

        .promo-box h3{
            font-size: 1.4rem;
            margin-bottom: 8px;
        }

        .promo-box p{
            font-size: 0.95rem;
            opacity: 0.95;
            margin-bottom: 14px;
        }

        .whatsapp-btn{
            display: inline-block;
            background: #25D366;
            color: #fff;
            padding: 12px 18px;
            border-radius: 12px;
            font-weight: bold;
            font-size: 1rem;
            text-decoration: none;
        }

        .whatsapp-btn:hover{
            background: #1ebe5d;
        }

        .footer-note{
            margin-top: 10px;
            text-align:center;
            color:#687980;
            font-size:.9rem;
        }

        @media (max-width: 560px){
            .hero{
                min-height: 290px;
                padding: 14px;
            }

            .hero-content{
                padding: 18px 16px;
            }

            .button-grid{
                grid-template-columns: 1fr;
            }

            .action-card.full{
                grid-column: auto;
            }

            .action-card{
                min-height: 88px;
            }

            .action-text h2{
                font-size: 1.22rem;
            }

            .search{
                flex-direction:column;
            }
        }
    </style>
</head>
<body>
<?php
include 'includes/gttranslator.php';
$beaches_target = '/index.php#our-beaches';
?>
<script>
function appendTracking(url) {
    const finalUrl = new URL(url, window.location.origin);
    const current = new URLSearchParams(window.location.search);

    ['src', 'campaign', 'loc'].forEach(function(key){
        const val = current.get(key);
        if (val) finalUrl.searchParams.set(key, val);
    });

    return finalUrl.toString();
}
</script>

<div class="page">
    <section class="hero">
        <div class="hero-content">
            <h1><?php echo htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?> 🌴</h1>
            <p><?php echo htmlspecialchars($page_subtitle, ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
    </section>

    <main class="content">
        <div class="search-box">
            <form class="search" method="get" action="/search" autocomplete="off">
                <input type="text" name="q" placeholder="Search: pizza, taxi, snorkel, pharmacy..." />
                <?php if ($src_safe !== ''): ?>
                    <input type="hidden" name="src" value="<?php echo $src_safe; ?>">
                <?php endif; ?>
                <?php if ($campaign_safe !== ''): ?>
                    <input type="hidden" name="campaign" value="<?php echo $campaign_safe; ?>">
                <?php endif; ?>
                <?php if ($loc_safe !== ''): ?>
                    <input type="hidden" name="loc" value="<?php echo $loc_safe; ?>">
                <?php endif; ?>
                <button type="submit">Search</button>
            </form>
        </div>

        <div class="button-grid">
                   <a class="action-card guide full"
               href="<?php echo htmlspecialchars(with_tracking($current['guide_url'], $tracking_query), ENT_QUOTES, 'UTF-8'); ?>">
                <div class="icon">🗺️</div>
                <div class="action-text">
                    <h2><?php echo $is_general ? 'Area Guide' : htmlspecialchars($current['name'], ENT_QUOTES, 'UTF-8') . ' Guide'; ?></h2>
                    <span>Read more about the area before you explore</span>
                </div>
            </a>
            <a class="action-card beaches"
   href="<?php echo with_tracking('/scan_click.php?a=beaches&to=' . urlencode($beaches_target), $tracking_query); ?>">
    <div class="icon">🏖️</div>
    <div class="action-text">
        <h2>Beaches</h2>
        <span>Best beaches nearby</span>
    </div>
</a>
            <a class="action-card restaurants"
               href="<?php echo htmlspecialchars(with_tracking($current['restaurants_url'], $tracking_query), ENT_QUOTES, 'UTF-8'); ?>">
                <div class="icon">🍽️</div>
                <div class="action-text">
                    <h2>Restaurants</h2>
                    <span>Food, drinks, and local favorites</span>
                </div>
            </a>

            <a class="action-card tours"
               href="<?php echo htmlspecialchars(with_tracking($current['tours_url'], $tracking_query), ENT_QUOTES, 'UTF-8'); ?>">
                <div class="icon">🚤</div>
                <div class="action-text">
                    <h2>Activities & Tours</h2>
                    <span>Adventures and experiences</span>
                </div>
            </a>

            <a class="action-card services"
               href="<?php echo htmlspecialchars(with_tracking($current['services_url'], $tracking_query), ENT_QUOTES, 'UTF-8'); ?>">
                <div class="icon">🛍️</div>
                <div class="action-text">
                    <h2>Local Services</h2>
                    <span>Useful businesses and help nearby</span>
                </div>
            </a>

     
        </div><br><br>

        <div class="promo-box">
            <h3>Promote your business 🚀</h3>
            <p>
                Get more customers in <?php echo $is_general ? 'the South Caribbean' : htmlspecialchars($current['name'], ENT_QUOTES, 'UTF-8'); ?>.
                Join CostaRicaCaribbean.com and grow your visibility.
            </p>

            <a class="whatsapp-btn"
               href="https://wa.me/50688902444?text=<?php echo urlencode($wa_text); ?>"
               target="_blank" rel="noopener">
               💬 Contact us on WhatsApp
            </a>
        </div>

        <div class="footer-note">
            CostaRicaCaribbean.com
        </div>
    </main>
</div>
</body>
</html>