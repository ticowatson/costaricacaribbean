<?php
include 'connect.php';

$loc = trim($_GET['loc'] ?? 'puertoviejo');

$locations = [
    'puertoviejo' => [
        'name' => 'Puerto Viejo',
        'subtitle' => 'Find the best things to do, eat, and explore nearby',
        'hero' => '/images/welcome/puerto-viejo-hero.webp',
        'guide_url' => '/beaches/puerto-viejo',
        'restaurants_url' => '/restaurants.php?beach=puerto-viejo',
        'beaches_url' => '/index.php#our-beaches',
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
    ]
];

if (!isset($locations[$loc])) {
    $loc = 'puertoviejo';
}

$current = $locations[$loc];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome to <?php echo htmlspecialchars($current['name']); ?> | CostaRicaCaribbean.com</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Welcome to <?php echo htmlspecialchars($current['name']); ?>. Find restaurants, beaches, tours, local services, and local guides on CostaRicaCaribbean.com">
    <style>
        :root{
            --accent: <?php echo htmlspecialchars($current['accent']); ?>;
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
                url('<?php echo htmlspecialchars($current['hero']); ?>');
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

        .section-title{
            font-size: 1.55rem;
            margin: 6px 4px 14px;
            color: #183038;
        }

        .info-box{
            background: #ffffff;
            border-radius: 22px;
            padding: 18px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.08);
            margin-bottom: 18px;
        }

        .info-box p{
            color:#445760;
            font-size:1rem;
        }

        .quick-links{
            display:flex;
            flex-wrap:wrap;
            gap:10px;
            margin-top:14px;
        }

        .chip{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            padding:10px 14px;
            border-radius: 999px;
            background:#eef5f4;
            color: var(--accent);
            font-weight:700;
            font-size:.95rem;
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
        }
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
    </style>
</head>
<body>
    <?php
include 'includes/gttranslator.php';
?>
    <div class="page">
        <section class="hero">
            <div class="hero-content">
                <h1>Welcome to <?php echo htmlspecialchars($current['name']); ?> 🌴</h1>
                <p><?php echo htmlspecialchars($current['subtitle']); ?></p>
            </div>
        </section>

        <main class="content">
            <div class="button-grid">
                <a class="action-card restaurants" href="<?php echo htmlspecialchars($current['restaurants_url']); ?>">
                    <div class="icon">🍽️</div>
                    <div class="action-text">
                        <h2>Restaurants</h2>
                        <span>Food, drinks, and local favorites</span>
                    </div>
                </a>

                <a class="action-card beaches" href="<?php echo htmlspecialchars($current['beaches_url']); ?>">
                    <div class="icon">🏖️</div>
                    <div class="action-text">
                        <h2>Beaches</h2>
                        <span>Best beaches nearby</span>
                    </div>
                </a>

                <a class="action-card tours" href="<?php echo htmlspecialchars($current['tours_url']); ?>">
                    <div class="icon">🚤</div>
                    <div class="action-text">
                        <h2>Activities & Tours</h2>
                        <span>Adventures and experiences</span>
                    </div>
                </a>

                <a class="action-card services" href="<?php echo htmlspecialchars($current['services_url']); ?>">
                    <div class="icon">🛍️</div>
                    <div class="action-text">
                        <h2>Local Services</h2>
                        <span>Useful businesses and help nearby</span>
                    </div>
                </a>

                <a class="action-card guide full" href="<?php echo htmlspecialchars($current['guide_url']); ?>">
                    <div class="icon">🗺️</div>
                    <div class="action-text">
                        <h2><?php echo htmlspecialchars($current['name']); ?> Guide</h2>
                        <span>Read more about the area before you explore</span>
                    </div>
                </a>
            </div>

           <!--    <h3 class="section-title">Quick Explore</h3>
         <div class="info-box">
                <p>
                    You just arrived in <strong><?php echo htmlspecialchars($current['name']); ?></strong>.
                    Start with the quick buttons above or jump into the local guide for a deeper look at the town, beaches, restaurants, and things to do.
                </p>

                <div class="quick-links">
                    <a class="chip" href="<?php echo htmlspecialchars($current['restaurants_url']); ?>">Top Eats</a>
                    <a class="chip" href="<?php echo htmlspecialchars($current['beaches_url']); ?>">Best Beaches</a>
                    <a class="chip" href="<?php echo htmlspecialchars($current['tours_url']); ?>">Book a Tour</a>
                    <a class="chip" href="<?php echo htmlspecialchars($current['guide_url']); ?>">Area Guide</a>
                </div>
            </div> -->

           <br><Br> <br>  <div class="promo-box">
  <h3>Promote your business 🚀</h3>
  <p>Get more customers in Puerto Viejo. Join CostaRicaCaribbean.com and grow your visibility.</p>

  <a class="whatsapp-btn" 
     href="https://wa.me/50688902444?text=Hola,%20vi%20la%20plataforma%20CostaRicaCaribbean.com%20y%20quiero%20anunciar%20mi%20negocio."
     target="_blank">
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
