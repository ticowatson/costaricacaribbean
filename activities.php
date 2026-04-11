<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-5WJG29X8');</script>
<!-- End Google Tag Manager -->
<?php
include 'connect.php';

// get all activity categories
$sql = "SELECT * FROM activity_categories WHERE is_active = 1 ORDER BY display_order, name";
$cats = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
    <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-17842239931"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'AW-17842239931');
</script>

<head>
    <title>Things to Do – Costa Rica Caribbean</title>
    <link rel="stylesheet" href="styleblog.css">
   <meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<link rel="stylesheet" href="css/plugins.css">
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/orange.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-yQwArC0f3WgAY7i0U1G3m5kTh4zX6cbEBfJNL1QOczK3lwYBkD1NS1SFeMSU8OwRZtyd8Zgl8oylm4vQZ4y0iQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
 <script src="https://www.google.com/recaptcha/api.js" async defer></script>
 <link href="css/newcss.css" rel="stylesheet" type="text/css"/>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js" crossorigin="anonymous"></script>
<meta name="robots" content="noindex,follow">
<link href="css/search.css" rel="stylesheet" type="text/css"/>
    
    <style>
 

    /* ===== HERO / MAIN IMAGE ===== */
    .hero {
      position: relative;
      width: 100%;
      height: 320px;
      overflow: hidden;
    }
    .hero img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }
    .hero::after {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(to bottom, rgba(0,0,0,0.35), rgba(0,0,0,0.75));
      z-index: 1;
    }
    .hero-title {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      z-index: 2;
      color: #fff;
      font-size: 3rem;
      font-weight: 900;
      text-align: center;
      text-shadow:
        -3px -3px 0 #000,
         3px -3px 0 #000,
        -3px  3px 0 #000,
         3px  3px 0 #000;
      letter-spacing: 1px;
    }
    .hero-subtitle {
      position: absolute;
      top: calc(50% + 70px);
      left: 50%;
      transform: translateX(-50%);
      z-index: 2;
      color: #fff;
      text-align: center;
      max-width: 700px;
      font-size: 1.05rem;
    }
    @media (max-width: 768px) {
      .hero {
        height: 240px;
      }
      .hero-title {
        font-size: 2.1rem;
      }
      .hero-subtitle {
        font-size: 0.9rem;
      }
    }
/* ====== GRID LAYOUT ====== */
.activity-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(360px, 1fr));
  gap: 25px;
  justify-content: center;
}

/* Two columns on tablets/phones */
@media (max-width: 992px) {
  .activity-grid {
    grid-template-columns: repeat(2, 1fr) !important;
  }
}

/* One column on very small phones */
@media (max-width: 480px) {
  .activity-grid {
    grid-template-columns: 1fr !important;
  }
}

/* ====== CARD STYLE ====== */
.activity-card {
  position: relative;
  display: block;
  overflow: hidden;
  border-radius: 12px;
  box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
  text-decoration: none;
  color: #000;
  transition: transform 0.3s ease;
}

.activity-card:hover {
  transform: scale(1.03);
}

/* ====== IMAGE STYLE ====== */
.activity-card img {
  width: 100%;
  aspect-ratio: 4 / 3;
  object-fit: cover;
  display: block;
}

/* Optional: dark fade at bottom (makes white text pop) */
.activity-card::after {
  content: "";
  position: absolute;
  inset: 0;
  background: linear-gradient(to top, rgba(0,0,0,0.4), rgba(0,0,0,0.2));
  z-index: 1;
}

/* ====== TITLE STYLE ====== */
.activity-title {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  margin: 0;
  z-index: 2;

  /* Appearance */
  color: #fff;
  font-size: 3rem;          /* BIG title */
  font-weight: 900;
  text-align: center;
  letter-spacing: 1px;
  line-height: 1.1;

  /* Black border around letters */
  text-shadow:
    -3px -3px 0 #000,
     3px -3px 0 #000,
    -3px  3px 0 #000,
     3px  3px 0 #000,
     0px  0px 8px rgba(0,0,0,0.5);
}

/* Slightly smaller on phones */
@media (max-width: 768px) {
  .activity-title {
    font-size: 2rem;
  }
}
/* footer CSS */
/* ===== DARK FOOTER STYLE ===== */
.footer {
  background: #000; /* deep black */
  border-top: 3px solid #00d68f; /* tropical green accent */
  padding: 50px 20px 25px;
  text-align: center;
  color: #f5f5f5;
  font-family: 'Poppins', sans-serif;
}

.footer-content {
  max-width: 1100px;
  margin: 0 auto;
  display: flex;
  flex-direction: column;
  gap: 28px;
  align-items: center;
}

/* Text section */
.footer-section h4 {
  font-size: 1.5rem;
  margin-bottom: 10px;
  color: #00ffb3; /* neon greenish tone */
  letter-spacing: 1px;
}

.footer-section p,
.footer-section a {
  color: #ddd;
  text-decoration: none;
  font-size: 0.95rem;
}

.footer-section a:hover {
  color: #00d68f;
}

/* Social icons */
.social {
  display: flex;
  gap: 22px;
  justify-content: center;
}

.social-icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 46px;
  height: 46px;
  border-radius: 50%;
  border: 2px solid #fff;
  color: #fff;
  font-size: 1.4rem;
  transition: all 0.3s ease;
}

.social-icon:hover {
  background: #00d68f;
  color: #000;
  transform: scale(1.15);
  box-shadow: 0 0 12px #00d68f;
}

/* Brand highlights */
.fb:hover { background: #1877F2; color: #fff; box-shadow: 0 0 12px #1877F2; }
.ig:hover { background: #E4405F; color: #fff; box-shadow: 0 0 12px #E4405F; }
.wa:hover { background: #25D366; color: #fff; box-shadow: 0 0 12px #25D366; }

/* Legal info */
.legal {
  font-size: 0.9rem;
  color: #aaa;
}

.legal a {
  color: #00d68f;
  text-decoration: none;
}

.legal a:hover {
  text-decoration: underline;
}

/* Responsive */
@media (max-width: 768px) {
  .social-icon {
    width: 40px;
    height: 40px;
    font-size: 1.2rem;
  }
}

/* ===== FLOATING WHATSAPP BUTTON ===== */
.whatsapp-float {
  position: fixed;
  bottom: 25px;
  right: 25px;
  background-color: #25D366;
  color: #fff;
  width: 60px;
  height: 60px;
  border-radius: 50%;
  text-align: center;
  font-size: 2rem;
  box-shadow: 0 0 15px rgba(0, 0, 0, 0.4);
  z-index: 1000;
  transition: all 0.3s ease;
}

.whatsapp-float:hover {
  transform: scale(1.15);
  background-color: #1ebe5d;
  box-shadow: 0 0 15px #25D366;
}

.whatsapp-float i {
  line-height: 60px;
}

        /* ===== MAKE NAVBAR BIGGER ON MOBILE ===== */
@media (max-width: 768px) {

  /* Adjust navbar height and spacing */
  .navbar {
    padding: 12px 16px !important;
  }

  /* Logo smaller but still prominent */
  .navbar-brand img {
    max-height: 80px !important; /* reduced from 90px */
    width: auto;
  }

  /* Hamburger menu sizing */
  .navbar-toggler {
    width: 48px !important;
    height: 38px !important;
    border: none !important;
  }

  .navbar-toggler span {
    background-color: #000;
    display: block;
    height: 3.5px;
    margin: 7px 0;
    border-radius: 3px;
  }

  /* Menu links bigger and easy to tap */
  .navbar-nav .nav-link {
    font-size: 1.3rem !important;   /* comfortable mobile size */
    font-weight: 600 !important;
    padding: 14px 0 !important;
    color: #000 !important;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .navbar-nav .nav-link:hover {
    color: #ef6c00 !important;
  }

  /* Side menu (when opened on small screens) */
  .side-menu {
    padding-top: 90px !important;
  }

  .side-nav .nav-link {
    font-size: 1.4rem !important;
    font-weight: 600 !important;
    padding: 14px 0 !important;
    color: #fff !important;
  }

  .side-nav .nav-link:hover {
    color: #ef6c00 !important;
  }

  .side-nav .nav-item {
    margin-bottom: 10px;
  }
}
</style>
</head>
<body>
<?php
include 'includes/gttranslator.php';
?>
 <!-- header -->
<?php require_once __DIR__ . '/includes/navbar.php'; ?>
 <a href="includes/global_search.php"></a>
<!-- header -->

  <!-- HERO / MAIN IMAGE -->
  <div class="hero">
    <!-- use a nice general photo here -->
    <img src="images/hero_activities_caribbean.jpg" alt="Costa Rica Caribbean">
    <h1 class="hero-title">Things to Do</h1>
    <p class="hero-subtitle">Surf, snorkel, jungle, cacao and local experiences in the South Caribbean of Costa Rica.</p>
  </div>
  <br><br>
  <!-- MAIN CONTENT -->
  
          <?php
$PAGE_WA = '50688902444';
$PAGE_WA_TEXT = 'Hola 👋 Tengo una pregunta sobre CostaRicaCaribbean.com';
include __DIR__ . '/includes/whatsapp_bubble.php';
?>
  
  
  
  
  
  
  
  <div class="page-wrap">
    <div class="activity-grid">
      <?php while($row = $cats->fetch_assoc()): ?>
        <a class="activity-card" href="activity.php?c=<?php echo $row['id']; ?>">
          <img src="<?php echo $row['main_image'] ?: 'images/placeholder.jpg'; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
          <h2 class="activity-title"><?php echo $row['name']; ?></h2>
        </a>
      <?php endwhile; ?>
    </div>
  </div> 
    
 
<div class="activity-grid">
    <?php while($row = $cats->fetch_assoc()): ?>
        <a class="activity-card" href="activity.php?c=<?php echo $row['id']; ?>">
            <img src="<?php echo $row['main_image'] ?: 'images/placeholder.jpg'; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
            <h2 class="activity-title"><?php echo $row['name']; ?></h2>
        </a>
    <?php endwhile; ?>
</div>
  <br><br>
<!-- FOOTER -->
<footer class="footer">
  <div class="footer-content">
    <div class="footer-section">
      <a href="index.php">
        <h4>Costa Rica Caribbean</h4>
      </a>
      <p>
        Manzanillo, Limón, Costa Rica<br />
        WhatsApp:
        <a href="https://wa.me/50688902444" target="_blank">+506 88902444</a><br />
        
        <!-- General contact -->
        <strong>General / General:</strong>
        <a href="mailto:hola@costaricacaribbean.com">hola@costaricacaribbean.com</a><br />

        <!-- Business & partners -->
        <strong>Business & Partners / Socios:</strong>
        <a href="mailto:partners@costaricacaribbean.com">partners@costaricacaribbean.com</a><br />

        <!-- Investors -->
        <strong>Investors / Inversionistas:</strong>
        <a href="mailto:investors@costaricacaribbean.com">investors@costaricacaribbean.com</a>
      </p>
    </div>

<div class="footer-section social">
      <a
        href="https://www.facebook.com/costaricacaribbean"
        target="_blank"
        class="social-icon fb"
      >
        <i class="fa-brands fa-facebook"></i>
      </a>
      <a
        href="https://www.instagram.com/costaricacaribbean"
        target="_blank"
        class="social-icon ig"
      >
        <i class="fa-brands fa-instagram"></i>
      </a>
      <a
        href="https://wa.me/50688902444"
        target="_blank"
        class="social-icon wa"
      >
 <i class="fa-brands fa-whatsapp"></i>

      </a>
    </div>

    <div class="footer-section legal">
      <p>© 2025 Costa Rica Caribbean. All Rights Reserved.</p>

      <p>
        <a href="unete-en.php">Join Us</a> / <a href="unete.php">Únete</a><br>
        <a href="investors-en.php">Looking to Invest?</a> /
        <a href="investors.php">Buscamos inversionistas</a><br>
        <a href="#">Privacy Policy</a> | <a href="#">Terms of Service</a>
      </p>
    </div>

    <br /><br />
  </div>
</footer>



<!-- ✅ Working Font Awesome CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js" crossorigin="anonymous"></script>


<!-- jQuery first, then Popper.js, then Bootstrap JS -->
<script src="js/jquery-3.1.1.min.js"></script>

<!--Bootstrap Core-->
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.min.js"></script>


<!--Google Map API-->
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBJnKEvlwpyjXfS_h-J1Cne2fPMqeb44Mk"></script>
<script src="js/functions.js"></script>
</body>
</html>
