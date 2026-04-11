<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include 'connect.php';



function cv_service_img_src($image_url) {
  $image_url = trim($image_url ?? '');
  if ($image_url === '') return '/images/placeholder.jpg';

  // already absolute URL
  if (preg_match('#^https?://#i', $image_url)) return $image_url;

  // already absolute-from-root
  if (strpos($image_url, '/') === 0) return $image_url;

  // if they stored a folder path like uploads/services/xxx.webp
  if (strpos($image_url, 'uploads/') === 0) return '/' . $image_url;

  // default: filename only
  return '/uploads/services/' . ltrim($image_url, '/');
}


?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <!-- Google tag (gtag.js) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-Z66G9HKVHC"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag() {
                dataLayer.push(arguments);
            }
            gtag('js', new Date());

            gtag('config', 'G-Z66G9HKVHC');
        </script>

        <!-- Google Tag Manager -->
        <script>(function (w, d, s, l, i) {
                w[l] = w[l] || [];
                w[l].push({'gtm.start':
                            new Date().getTime(), event: 'gtm.js'});
                var f = d.getElementsByTagName(s)[0],
                        j = d.createElement(s), dl = l != 'dataLayer' ? '&l=' + l : '';
                j.async = true;
                j.src =
                        'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
                f.parentNode.insertBefore(j, f);
            })(window, document, 'script', 'dataLayer', 'GTM-5WJG29X8');</script>
        <!-- End Google Tag Manager -->
        <!-- Required meta tags -->
        <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-17842239931"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'AW-17842239931');
</script>
<meta name="msvalidate.01" content="3926277E86363C9B57FDF836904CAC3E" />
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
  <title>Puerto Viejo & South Caribbean Costa Rica | Things to Do, Beaches, Tours</title>

<meta name="description" content="Discover the best things to do in Puerto Viejo and the South Caribbean of Costa Rica: beaches, tours, restaurants, nightlife, and local services from Cahuita to Manzanillo.">

<link rel="canonical" href="https://costaricacaribbean.com/" />

<meta property="og:type" content="website">
<meta property="og:title" content="Puerto Viejo & South Caribbean Costa Rica | Things to Do, Beaches, Tours">
<meta property="og:description" content="Beaches, tours, restaurants, nightlife, and local services in Puerto Viejo, Cahuita, Punta Uva, Cocles, and Manzanillo.">
<meta property="og:url" content="https://costaricacaribbean.com/">
<meta property="og:image" content="https://costaricacaribbean.com/images/1.png">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Puerto Viejo & South Caribbean Costa Rica | Things to Do, Beaches, Tours">
<meta name="twitter:description" content="Discover beaches, tours, restaurants, and things to do in Costa Rica’s Caribbean coast.">
<meta name="twitter:image" content="https://costaricacaribbean.com/images/1.png">
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "name": "Costa Rica Caribbean",
  "url": "https://costaricacaribbean.com/",
  "potentialAction": {
    "@type": "SearchAction",
    "target": "https://costaricacaribbean.com/search.php?q={search_term_string}",
    "query-input": "required name=search_term_string"
  }
}
</script>
   <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">

    <!-- CSS (these will be render-blocking, which is normal for main styles) -->
      <link href="css/navbar_search.css" rel="stylesheet" type="text/css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="css/plugins.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/orange.css">
    <link rel="stylesheet" href="css/newcss.css">

    <!-- Font Awesome (can stay in head) -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
          integrity="sha512-yQwArC0f3WgAY7i0U1G3m5kTh4zX6cbEBfJNL1QOczK3lwYBkD1NS1SFeMSU8OwRZtyd8Zgl8oylm4vQZ4y0iQ=="
          crossorigin="anonymous"
          referrerpolicy="no-referrer">

    <!-- reCAPTCHA – async + defer, fine -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>


        <!-- Bootstrap 5 CSS -->
        <style>
            /* Limpiar cualquier sombra o fondo extraño en el modal */

            p{
                font-size: 20px;
            }
html { overflow-y: scroll; }  /* keeps scrollbar space stable */

            .modal-content {
                background: #fff;
                box-shadow: none !important;
                border: none;
            }
#revo_main_wrapper{
  min-height: 520px;       /* match your typical hero height */
}
@media (max-width: 768px){
  #revo_main_wrapper{ min-height: 360px; }
}

            /* Asegurar que no haya sombra o fondo en las flechas */
            .carousel-control-prev,
            .carousel-control-next {
                width: 10%;
                opacity: 1;
                background: none !important;
                box-shadow: none !important;
            }

            /* Eliminar íconos negros por defecto */
            .carousel-control-prev-icon,
            .carousel-control-next-icon {
                background-image: none !important;
                background-color: orange;
                border-radius: 50%;
                width: 40px;
                height: 40px;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            /* Agregar flechas personalizadas en blanco dentro del botón naranja */
            .carousel-control-prev-icon::after,
            .carousel-control-next-icon::after {
                content: '';
                border: solid white;
                border-width: 0 3px 3px 0;
                padding: 8px;
                display: inline-block;
                transform: rotate(135deg);
            }

            .carousel-control-next-icon::after {
                transform: rotate(-45deg);
            }
            .close-modal-btn {
                position: absolute;
                top: 10px;
                right: 15px;
                background: orange;
                color: white;
                border: none;
                font-size: 24px;
                font-weight: bold;
                border-radius: 50%;
                width: 36px;
                height: 36px;
                z-index: 1056;
                line-height: 30px;
                cursor: pointer;
                box-shadow: 0 0 5px rgba(0,0,0,0.3);
            }

            .close-modal-btn:hover {
                background: darkorange;
            }
            .whatsapp-button {
                display: inline-block;
                background-color: #25D366;
                color: white;
                padding: 10px 15px;
                margin-top: 10px;
                border-radius: 5px;
                text-decoration: none;
                font-weight: bold;
                transition: background-color 0.3s ease;
            }

            .whatsapp-button:hover {
                background-color: #1ebe5b;
            }

            .whatsapp-button i {
                margin-right: 8px;
            }
         .float{
  position:fixed;
  width:60px;
  height:60px;
  bottom:40px;
  right:40px;
  background-color:#25d366;
  color:#fff;
  border-radius:50%;
  box-shadow:2px 2px 3px #999;
  z-index:100;

  display:flex;
  align-items:center;
  justify-content:center;
  text-align:center;
  font-size:30px;
}

.my-float{ margin-top:0; }


            .explore-beaches {
                padding: 3rem 1rem;
                text-align: center;
            }

            .explore-beaches h2 {
                font-size: 2.2rem;
                margin-bottom: 2.5rem;
                font-weight: 700;
            }

            .beach-carousel {
                display: flex;
                justify-content: center;
                align-items: center;
                flex-wrap: wrap;
                gap: 2rem;
                max-width: 1300px;
                margin: 0 auto;
                position: relative;
            }

            .beach-item {
                text-align: center;
                max-width: 200px;
            }

            .beach-link {
                text-decoration: none;
                display: block;
            }

            .beach-circle {
                width: 150px;
                height: 150px;
                border-radius: 50%;
                background-size: cover;
                background-position: center;
                position: relative;
                overflow: hidden;
                cursor: pointer;
                transition: transform .3s ease, box-shadow .3s ease;
                box-shadow: 0 10px 25px rgba(0,0,0,.25);
                margin: 0 auto;
            }

            .beach-circle:hover {
                transform: scale(1.05);
                box-shadow: 0 12px 30px rgba(0,0,0,.3);
            }

            .beach-overlay {
                position: absolute;
                inset: 0;
                background: rgba(0,0,0,.4);
                color: #fff;
                opacity: 0;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                text-align: center;
                transition: opacity .3s ease;
            }

            .beach-circle:hover .beach-overlay {
                opacity: 1;
            }
            /* White text with black outline (stroke) */
            .beach-overlay h3,
            .beach-overlay p {
                color: #fff !important;
                text-shadow:
                    -1px -1px 0 #000,
                    1px -1px 0 #000,
                    -1px  1px 0 #000,
                    1px  1px 0 #000;
            }

            .beach-overlay h3 {
                font-size: 1.3rem;
                font-weight: 700;
                margin: 0;
            }

            .beach-overlay p {
                font-size: .9rem;
                font-weight: 500;
                margin-top: .3rem;
            }

            .beach-item h3 {
                margin-top: .8rem;
                font-size: 25px;
                font-weight: 600;
                color: #222;
            }

            .beach-desc {
                margin-top: .5rem;
                font-size: 20px;
                color: #444;
                line-height: 1.4;
                max-width: 200px;
                margin-inline: auto;
            }

            /*rentals */
            .activity-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(360px, 1fr));
                gap: 25px;
                justify-content: center;
            }

            @media (max-width: 992px) {
                .activity-grid {
                    grid-template-columns: repeat(2, 1fr) !important;
                }
            }

            @media (max-width: 480px) {
                .activity-grid {
                    grid-template-columns: 1fr !important;
                }
            }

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

            .activity-card img {
                width: 100%;
                aspect-ratio: 4 / 3;
                object-fit: cover;
                display: block;
            }

            .activity-card::after {
                content: "";
                position: absolute;
                inset: 0;
                background: linear-gradient(to top, rgba(0,0,0,0.4), rgba(0,0,0,0.2));
                z-index: 1;
            }

            .activity-title {
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                margin: 0;
                z-index: 2;
                color: #fff;
                font-size: 3rem;
                font-weight: 900;
                text-align: center;
                letter-spacing: 1px;
                line-height: 1.1;
                text-shadow:
                    -3px -3px 0 #000,
                    3px -3px 0 #000,
                    -3px  3px 0 #000,
                    3px  3px 0 #000,
                    0px  0px 8px rgba(0,0,0,0.5);
            }

            @media (max-width: 768px) {
                .activity-title {
                    font-size: 2rem;
                }
            }
            /* extra wrapper for rentals under the image */
            .rental-card-wrapper {
                display: flex;
                flex-direction: column;
                gap: 12px;
            }

            /* box under the image */
            .rental-meta {
                background: rgba(255,255,255,0.9);
                border-radius: 12px;
                padding: 12px 15px 15px;
                box-shadow: 0 3px 8px rgba(0,0,0,0.05);
            }

            .rental-desc {
                margin: 0 0 8px;
                font-size: 0.9rem;
                color: #333;
            }

            .rental-prices {
                list-style: none;
                padding: 0;
                margin: 0 0 10px;
            }

            .rental-prices li {
                font-size: 0.85rem;
                background: #f5f5f5;
                border-radius: 6px;
                padding: 4px 8px;
                margin-bottom: 4px;
            }

            .rental-btn {
                display: inline-block;
                background: #ef6c00;
                color: #fff;
                padding: 7px 15px;
                border-radius: 6px;
                text-decoration: none;
                font-weight: 600;
                transition: background .2s ease;
            }

            .rental-btn:hover {
                background: #d15700;
            }



            /* Arrows centered vertically between circles */
            .arrow {
                font-size: 2.2rem;
                color: #444;
                display: flex;
                align-items: center;
                justify-content: center;
                height: 150px; /* match circle height */
                transition: transform .3s ease;
            }

            .arrow:hover {
                transform: translateX(5px);
            }

            /* ✅ Responsive layout */
            @media (max-width: 900px) {
                .beach-carousel {
                    flex-direction: column;
                }

                .arrow {
                    transform: rotate(90deg);
                    height: auto;
                    margin: .5rem 0;
                }
            }
            #contactus{
                background-image: url('images/background_contact.jpg'); /* Replace with the image path */
                background-repeat: no-repeat; /* Prevents the image from repeating */
                background-size: cover; /* Scales the image to cover the entire background */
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

/* New style beaches */

/* container */
.explore-beaches{
  padding: 20px 0;
}

/* grid container */
.beach-cards{
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 14px;
  display: grid;
  gap: 16px;

  /* mobile default: 1 per row */
  grid-template-columns: 1fr;
}

/* tablet: 2 columns */
@media (min-width: 768px){
  .beach-cards{
    grid-template-columns: repeat(2, 1fr);
  }
}

/* desktop: 3 columns */
@media (min-width: 1100px){
  .beach-cards{
    grid-template-columns: repeat(3, 1fr);
  }
}

.beach-card{
  display: block;
  text-decoration: none;
  color: inherit;
  background: #fff;
  border-radius: 16px;
  overflow: hidden;
  border: 1px solid #eee;
  box-shadow: 0 6px 18px rgba(0,0,0,.08);
  transition: transform .15s ease, box-shadow .15s ease;
    position: relative;
}

.beach-card:hover{
  transform: translateY(-2px);
  box-shadow: 0 10px 26px rgba(0,0,0,.12);
}

/* badge */
.beach-card[data-stop]::after{
  content: attr(data-stop);
  position: absolute;
  top: 12px;
  right: 12px;
  background: #ff7a00;
  color: #fff;
  font-size: 0.75rem;
  font-weight: 800;
  padding: 6px 10px;
  border-radius: 20px;
  letter-spacing: .3px;
  box-shadow: 0 4px 12px rgba(0,0,0,.25);
  z-index: 3;
}

/* hide badge if empty */
.beach-card[data-stop=""]::after{
  display: none;
}
/* BIGGER image */
.beach-card-img{
  position: relative;
  width: 100%;
  height: 220px;
  background-size: cover;
  background-position: center;
overflow: hidden;
}
.beach-card-img::before{
  content: "";
  position: absolute;
    z-index: 1;
  inset: 0;
  background: linear-gradient(
    rgba(0,0,0,.15),
    rgba(0,0,0,.15)
  );
}
.beach-card-img::after{
  content:"";
  position:absolute;
  inset:0;
  background: linear-gradient(to top, rgba(0,0,0,0.45), rgba(0,0,0,0.20));
  z-index: 1;
}
/* TITLE IN THE CENTER (like activity-title) */
.beach-card-title{
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  margin: 0;
  z-index: 2;

  color: #fff;
  font-size: 2.4rem;
  font-weight: 900;
  text-align: center;
  letter-spacing: 1px;
  line-height: 1.1;

  text-shadow:
    -3px -3px 0 #000,
     3px -3px 0 #000,
    -3px  3px 0 #000,
     3px  3px 0 #000,
     0px  0px 8px rgba(0,0,0,0.5);
}

/* responsive */
@media (max-width: 768px){
  .beach-card-title{ font-size: 1.9rem; }
}
@media (min-width: 768px){
  .beach-card-img{ height: 240px; }
}
@media (min-width: 1100px){
  .beach-card-img{ height: 260px; }
}

.beach-card-body{
  padding: 14px 14px 16px;
}

.beach-card-body h3{
  margin: 0 0 6px;
  font-size: 1.15rem;
  font-weight: 800;
}

.beach-card-body p{
  margin: 0;
  opacity: .85;
  line-height: 1.35;
  font-size: .95rem;
}
/* === Home section color separators (subtle) === */
.section-soft-restaurants{
  background: #fff7ef; /* soft warm */
}
.section-soft-services{
  background: #f2fbf7; /* soft green */
}

/* Optional: keep same padding style as others */
.home-section{
  padding: 70px 0;
}
/* pills container */
.home-card-pills{
  position: absolute;
  top: 12px;
  left: 12px;
  right: 12px;
  display: flex;
  justify-content: space-between;
  gap: 10px;
  z-index: 3; /* above gradient overlay */
  pointer-events: none;
}

/* pill base (same style as beach "time" badge) */
.home-pill{
  background: #ff7a00;
  color: #fff;
  font-size: 0.75rem;
  font-weight: 800;
  padding: 6px 10px;
  border-radius: 20px;
  letter-spacing: .3px;
  box-shadow: 0 4px 12px rgba(0,0,0,.25);
  max-width: 70%;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

/* optional: let categories wrap on desktop (if you want full text) */
/*
@media (min-width: 992px){
  .home-pill{
    white-space: normal;
  }
}
*/

  </style>
  <link href="css/search.css" rel="stylesheet" type="text/css"/>

    </head>
    <body  data-spy="scroll" data-target=".navbar" data-offset="90">
        <!-- Google Tag Manager (noscript) -->
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5WJG29X8"
                          height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
        <!-- End Google Tag Manager (noscript) -->
<?php
include 'includes/gttranslator.php';
?>
        <!--PreLoader-->
        <div class="loader">
            <div class="loader-inner">
                <div class="loader-blocks">
                    <span class="block-1"></span>
                    <span class="block-2"></span>
                    <span class="block-3"></span>
                    <span class="block-4"></span>
                    <span class="block-5"></span>
                    <span class="block-6"></span>
                    <span class="block-7"></span>
                    <span class="block-8"></span>
                    <span class="block-9"></span>
                    <span class="block-10"></span>
                    <span class="block-11"></span>
                    <span class="block-12"></span>
                    <span class="block-13"></span>
                    <span class="block-14"></span>
                    <span class="block-15"></span>
                    <span class="block-16"></span>
                </div>
            </div>
        </div>
        <!--PreLoader Ends-->
<div class="weather-slot">
<a class="weatherwidget-io" href="https://forecast7.com/en/9d65n82d75/puerto-viejo-de-talamanca/" data-label_1="Puerto Viejo" data-label_2="WEATHER" data-mode="Current" data-days="3" data-theme="sky" >Puerto Viejo WEATHER</a>
</div>
<script>
!function(d,s,id){var js,fjs=d.getElementsByTagName(s)[0];if(!d.getElementById(id)){js=d.createElement(s);js.id=id;js.src='https://weatherwidget.io/js/widget.min.js';fjs.parentNode.insertBefore(js,fjs);}}(document,'script','weatherwidget-io-js');
</script>

<?php require_once __DIR__ . '/includes/navbar.php'; ?>

  <!--Main Slider-->
        <div id="revo_main_wrapper" class="rev_slider_wrapper fullwidthbanner-container" data-alias="classic4export" style="margin:0px auto;background-color:transparent;padding:0px;margin-top:0px;margin-bottom:0px;">
            <!-- START REVOLUTION SLIDER 5.4.1 fullwidth mode -->
           <div id="rev_arrows" class="rev_slider fullwidthabanner" data-version="5.4.1">

                <ul>	<!-- SLIDE  -->
                    <li data-index="rs-first" data-transition="fadeout" data-slotamount="default" data-hideafterloop="0" data-hideslideonmobile="off"  data-easein="Power4.easeInOut" data-easeout="Power4.easeInOut" data-masterspeed="2000"  data-thumb="images/arrow-slide1.jpg"  data-rotate="0"  data-fstransition="fade" data-fsmasterspeed="1500" data-fsslotamount="7" data-saveperformance="off">
                        <!-- MAIN IMAGE -->
                        <img src="images/punta_uva.webp"  alt=""  data-bgposition="center center" data-bgfit="cover" data-bgrepeat="no-repeat" data-bgparallax="10" class="rev-slidebg" data-no-retina>
                 
                        <!-- LAYER NR. 1 -->	
                        <div class="tp-caption tp-resizeme" 
                             data-x="['center','center','center','center']" data-hoffset="['0','0','0','0']" 
                             data-y="['middle','middle','middle','middle']" data-voffset="['-60','-60','-50','-50']" 
                             data-width="none" data-height="none" data-type="text" 
                             data-textAlign="['center','center','center','center']" 
                             data-responsive_offset="on" data-start="1000"
                             data-frames='[{"from":"y:[100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0;","mask":"x:0px;y:[100%];s:inherit;e:inherit;","speed":2000,"to":"o:1;","delay":1500,"ease":"Power4.easeInOut"},{"delay":"wait","speed":1000,"to":"y:[100%];","mask":"x:inherit;y:inherit;s:inherit;e:inherit;","ease":"Power2.easeInOut"}]'>
                            <h1 class="text-capitalize font-xlight whitecolor text-center">Welcome</h1> </div>

                        <!-- LAYER NR. 2 -->
                        <div class="tp-caption tp-resizeme" 
                             data-x="['center','center','center','center']" data-hoffset="['0','0','0','0']" 
                             data-y="['middle','middle','middle','middle']" data-voffset="['0','0','0','0']" 
                             data-width="none" data-height="none" data-type="text" 
                             data-textAlign="['center','center','center','center']" 
                             data-responsive_offset="on" data-start="1500"
                             data-frames='[{"from":"y:[100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0;","mask":"x:0px;y:[100%];s:inherit;e:inherit;","speed":2000,"to":"o:1;","delay":1500,"ease":"Power4.easeInOut"},{"delay":"wait","speed":1000,"to":"y:[100%];","mask":"x:inherit;y:inherit;s:inherit;e:inherit;","ease":"Power2.easeInOut"}]'>
                            <h1 class="text-capitalize fontbold whitecolor text-center">Costa Rica Caribbean</h1> </div>

                        <!-- LAYER NR. 3 -->
                        <div class="tp-caption tp-resizeme" 
                             data-x="['center','center','center','center']" data-hoffset="['0','0','0','0']" 
                             data-y="['middle','middle','middle','middle']" data-voffset="['70','70','70','70']" 
                             data-width="none" data-height="none" data-whitespace="nowrap" data-type="text"
                             data-textAlign="['center','center','center','center']"  
                             data-responsive_offset="on" data-start="2000"
                             data-frames='[{"from":"y:[100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0;","mask":"x:0px;y:[100%];s:inherit;e:inherit;","speed":1500,"to":"o:1;","delay":2000,"ease":"Power4.easeInOut"},{"delay":"wait","speed":1000,"to":"y:[100%];","mask":"x:inherit;y:inherit;s:inherit;e:inherit;","ease":"Power2.easeInOut"}]'>
                            <h4 class="whitecolor font-light text-center">Your Information Center</h4> </div>
                    </li>

                    <!-- SLIDE  -->
                    <li data-index="rs-second" data-transition="fadetotopfadefrombottom" data-slotamount="default" data-hideafterloop="0" data-hideslideonmobile="off"  data-easein="Power3.easeInOut" data-easeout="Power3.easeInOut" data-masterspeed="1500"  data-thumb="images/arrow-slide2.jpg">
                        <!-- MAIN IMAGE -->
                        <img src="images/beaches/Manzanillo-costa-rica.webp" alt="" data-bgposition="center center" data-bgfit="cover" data-bgrepeat="no-repeat" data-bgparallax="10" class="rev-slidebg" data-no-retina>

                        <!-- LAYER NR. 1 -->	
                        <div class="tp-caption tp-resizeme" 
                             data-x="['center','center','center','center']" data-hoffset="['0','0','0','0']" 
                             data-y="['middle','middle','middle','middle']" data-voffset="['-60','-60','-50','-50']" 
                             data-width="none" data-height="none" data-type="text" 
                             data-textAlign="['center','center','center','center']" 
                             data-responsive_offset="on" data-start="1000"
                             data-frames='[{"from":"y:[100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0;","mask":"x:0px;y:[100%];s:inherit;e:inherit;","speed":2000,"to":"o:1;","delay":1500,"ease":"Power4.easeInOut"},{"delay":"wait","speed":1000,"to":"y:[100%];","mask":"x:inherit;y:inherit;s:inherit;e:inherit;","ease":"Power2.easeInOut"}]'>
                            <h1 class="text-capitalize font-xlight whitecolor text-center">Information Center</h1> </div>

                        <!-- LAYER NR. 2 -->
                        <div class="tp-caption tp-resizeme" 
                             data-x="['center','center','center','center']" data-hoffset="['0','0','0','0']" 
                             data-y="['middle','middle','middle','middle']" data-voffset="['0','0','0','0']" 
                             data-width="none" data-height="none" data-type="text" 
                             data-textAlign="['center','center','center','center']" 
                             data-responsive_offset="on" data-start="1500"
                             data-frames='[{"from":"y:[100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0;","mask":"x:0px;y:[100%];s:inherit;e:inherit;","speed":2000,"to":"o:1;","delay":1500,"ease":"Power4.easeInOut"},{"delay":"wait","speed":1000,"to":"y:[100%];","mask":"x:inherit;y:inherit;s:inherit;e:inherit;","ease":"Power2.easeInOut"}]'>
                            <h1 class="text-capitalize fontbold whitecolor text-center">Discover All The Hidden Gems</h1> </div>

                        <!-- LAYER NR. 3 -->
                        <div class="tp-caption tp-resizeme" 
                             data-x="['center','center','center','center']" data-hoffset="['0','0','0','0']" 
                             data-y="['middle','middle','middle','middle']" data-voffset="['70','70','70','70']" 
                             data-width="none" data-height="none" data-whitespace="nowrap" data-type="text"
                             data-textAlign="['center','center','center','center']"  
                             data-responsive_offset="on" data-start="2000"
                             data-frames='[{"from":"y:[100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0;","mask":"x:0px;y:[100%];s:inherit;e:inherit;","speed":1500,"to":"o:1;","delay":2000,"ease":"Power4.easeInOut"},{"delay":"wait","speed":1000,"to":"y:[100%];","mask":"x:inherit;y:inherit;s:inherit;e:inherit;","ease":"Power2.easeInOut"}]'>
                            <h4 class="whitecolor font-light text-center">Costa Rica Caribbean</h4> </div>
                    </li>

                    <!-- SLIDE  -->
                    <li data-index="rs-third" data-transition="zoomout" data-slotamount="default" data-hideafterloop="0" data-hideslideonmobile="off"  data-easein="Power4.easeInOut" data-easeout="Power4.easeInOut" data-masterspeed="2000" data-thumb="images/arrow-slide3.jpg">
                        <!-- MAIN IMAGE -->
                        <img src="images/3.jpg" alt="" data-bgposition="center center" data-ease="Linear.easeNone" data-rotatestart="0"  data-bgparallax="10" class="rev-slidebg" data-no-retina>

                        <!-- LAYER NR. 1 -->	
                        <div class="tp-caption tp-resizeme" 
                             data-x="['center','center','center','center']" data-hoffset="['0','0','0','0']" 
                             data-y="['middle','middle','middle','middle']" data-voffset="['-60','-60','-50','-50']" 
                             data-width="none" data-height="none" data-type="text" 
                             data-textAlign="['center','center','center','center']" 
                             data-responsive_offset="on" data-start="1000"
                             data-frames='[{"from":"y:[100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0;","mask":"x:0px;y:[100%];s:inherit;e:inherit;","speed":2000,"to":"o:1;","delay":1500,"ease":"Power4.easeInOut"},{"delay":"wait","speed":1000,"to":"y:[100%];","mask":"x:inherit;y:inherit;s:inherit;e:inherit;","ease":"Power2.easeInOut"}]'>
                            <h1 class="text-capitalize font-xlight whitecolor text-center">Costa Rica Caribbean</h1> </div>

                        <!-- LAYER NR. 2 -->
                        <div class="tp-caption tp-resizeme" 
                             data-x="['center','center','center','center']" data-hoffset="['0','0','0','0']" 
                             data-y="['middle','middle','middle','middle']" data-voffset="['0','0','0','0']" 
                             data-width="none" data-height="none" data-type="text" 
                             data-textAlign="['center','center','center','center']" 
                             data-responsive_offset="on" data-start="1500"
                             data-frames='[{"from":"y:[100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0;","mask":"x:0px;y:[100%];s:inherit;e:inherit;","speed":2000,"to":"o:1;","delay":1500,"ease":"Power4.easeInOut"},{"delay":"wait","speed":1000,"to":"y:[100%];","mask":"x:inherit;y:inherit;s:inherit;e:inherit;","ease":"Power2.easeInOut"}]'>
                            <h1 class="text-capitalize fontbold whitecolor text-center">Don't Miss Out</h1> </div>

                        <!-- LAYER NR. 3 -->
                        <div class="tp-caption tp-resizeme" 
                             data-x="['center','center','center','center']" data-hoffset="['0','0','0','0']" 
                             data-y="['middle','middle','middle','middle']" data-voffset="['70','70','70','70']" 
                             data-width="none" data-height="none" data-whitespace="nowrap" data-type="text"
                             data-textAlign="['center','center','center','center']"  
                             data-responsive_offset="on" data-start="2000"
                             data-frames='[{"from":"y:[100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0;","mask":"x:0px;y:[100%];s:inherit;e:inherit;","speed":1500,"to":"o:1;","delay":2000,"ease":"Power4.easeInOut"},{"delay":"wait","speed":1000,"to":"y:[100%];","mask":"x:inherit;y:inherit;s:inherit;e:inherit;","ease":"Power2.easeInOut"}]'>
                            <h4 class="whitecolor font-light text-center">Lets Create the Best Memories</h4> </div>
                    </li>
                </ul>
            </div>
        </div>
        <!--Main Slider ends -->

        <!--Some Services-->  
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div id="services-slider" class="owl-carousel">
                        <div class="item">
                            <div class="service-box">
                                <span class="bottom25"><i class="fa fa-camera-retro"></i></span>
                                <h4 class="bottom10"><a href="javascript:void(0)">Tortuguero</a></h4>
                                <p>Tortuguero, Costa Rica, is a wildlife paradise known for its lush canals, exotic rainforest, and sea turtle nesting beaches. Explore this remote gem by boat and experience the untouched beauty of Costa Rica’s Caribbean coast.</p>
                            </div>        
                        </div>
                        <div class="item">
                            <div class="service-box">
                                <span class="bottom25"> <a href="/beaches/cahuita">  <i class="fa fa-sun-o"></i></a></span>
                                <h4 class="bottom10"><a href="/beaches/cahuita">Cahuita</a></h4>
                                <a href="/beaches/cahuita">  <p>Cahuita, Costa Rica, is a hidden Caribbean gem known for its stunning beaches, lush jungle, and rich Afro-Caribbean culture. Explore Cahuita National Park, snorkel in vibrant coral reefs, and experience pura vida at its finest!</p>
                                </a></div>      
                        </div>
                        <div class="item">
                            <div class="service-box">
                                <span class="bottom25"><a href="/beaches/puerto-viejo"><i class="fa fa-cutlery"></i></a></span>
                                <h4 class="bottom10"><a href="/beaches/puerto-viejo" >Puerto Viejo</a></h4>
                                   <a href="/beaches/puerto-viejo">  <p>Puerto Viejo, Costa Rica, is a vibrant Caribbean town famous for its stunning beaches, reggae vibes, and world-class surf. With lush jungles, diverse wildlife, and a rich Afro-Caribbean culture, it’s the perfect destination for adventure and relaxation.</p>
                           </a> </div>        
                        </div>
                        <div class="item">
                            <div class="service-box">
                                <span class="bottom25"><a href="/beaches/cocles"><i class="fa fa-glass"></i></a></span>
                                <h4 class="bottom10"><a href="/beaches/cocles">Cocles</a></h4>
                             <a href="/beaches/cocles"><p>Cocles, Costa Rica, is a laid-back beach paradise known for its powerful surf breaks and vibrant beach volleyball scene. Just minutes from Puerto Viejo, it’s the perfect spot to ride the waves, play in the sand, and soak in the Caribbean sun.</p>
                             </a></div>        
                        </div>
                        <div class="item">
                            <div class="service-box">
                                <span class="bottom25"><a href="/beaches/playa-chiquita"><i class="fa fa-umbrella"></i></a></span>
                                <h4 class="bottom10"><a href="/beaches/playa-chiquita">Playa Chiquita</a></h4>
                              <a href="/beaches/playa-chiquita">  <p>Playa Chiquita, Costa Rica, is a secluded Caribbean gem with pristine beaches, turquoise waters, and lush jungle surroundings. Perfect for those seeking tranquility, wildlife encounters, and a true connection with nature.</p>
                              </a> </div>        
                        </div>
                        <div class="item">
                            <div class="service-box">
                                <span class="bottom25"><a href="/beaches/punta-uva"><i class="fa fa-bicycle"></i></a></span>
                                <h4 class="bottom10"><a href="/beaches/punta-uva">Punta Uva</a></h4>
                               <a href="/beaches/punta-uva"> <p>Punta Uva, Costa Rica, is a breathtaking Caribbean paradise with calm turquoise waters, golden sand, and lush rainforest. It’s the perfect spot for kayaking along serene rivers, exploring marine life, and soaking in the peaceful tropical beauty.</p>
                               </a> </div>        
                        </div>
                        <div class="item">
                            <div class="service-box">
                                <span class="bottom25"><a href="/beaches/manzanillo"><i class="fa fa-anchor"></i></a></span>
                                <h4 class="bottom10"><a href="/beaches/manzanillo">Manzanillo</a></h4>
                               <a href="/beaches/manzanillo"> <p>Manzanillo, Costa Rica, is a hidden Caribbean treasure known for its pristine beaches, vibrant coral reefs, and lush Gandoca-Manzanillo Wildlife Refuge. Perfect for snorkeling, wildlife spotting, and experiencing the untouched beauty of the coast.</p>
                               </a> </div>        
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
$PAGE_WA = '50688902444';
$PAGE_WA_TEXT = 'Hola 👋 Tengo una pregunta sobre CostaRicaCaribbean.com';
include __DIR__ . '/includes/whatsapp_bubble.php';
?>
       <!-- <a href="https://api.whatsapp.com/send?phone=50688902444" class="float" target="_blank">
            <i class="fa fa-whatsapp my-float"></i>
        </a>
        <!-- Video Click -->  
        <section id="video-bg" class="video-parallax padding_top">
            <div class="container">
                <div class="row">
                    <div class="col-md-7 col-sm-7">
                        <div class="heading-title text-md-left text-center padding_bottom wow fadeInUp" data-wow-delay="300ms">
                            <span>This is a little part of our paradise</span>
                            <h2 class="fontregular bottom20 darkcolor">The Magic of Costa Rica’s Caribbean</h2>
                            <p>Experience the beauty, culture, and adventure of Costa Rica’s Caribbean coast. From lush jungles and stunning beaches to vibrant wildlife and rich Afro-Caribbean traditions, this video captures the true essence of pura vida. Dive in and explore paradise!</p> 
                            <!--    <a href="#contactus" class="button btnprimary top20 pagescroll">Buy Now</a>-->
                        </div>
                    </div>
                    <div class="col-md-5 col-sm-5 padding_bottom wow fadeInUp" data-wow-delay="350ms">
                        <div class="image hover-effect">
                            <img alt="video img" src="images/costa rica caribbean.jpg">
                            <a data-fancybox href="https://www.youtube.com/watch?v=b06U7CRRc9g&autoplay=1&rel=0&controls=1&showinfo=0" class="button-play fontmedium"><i class="fa fa-play"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--Video Click-->

        <section id="our-beaches" class="padding gradient_bg_default">

            <div class="row">
                <div class="col-md-12 col-sm-12 text-center">
                    <div class="heading-title wow fadeInUp" data-wow-delay="300ms">
                        <h2 class="whitecolor">Explore <span class="fontregular">Our Beaches</span> </h2>
                        <p style="color:white">Beaches from start to finish</p>
                    </div>
                </div>
            </div>
<section class="explore-beaches">
  <div class="beach-cards">

    <a href="/beaches/cahuita" class="beach-card" data-stop="Start here">
      <div class="beach-card-img" style="background-image:url('/images/cahuita.jpg');">
        <div class="beach-card-title">Cahuita</div>
        </div>
      <div class="beach-card-body">
      
        <p>1st place to stop in the South Caribbean — don’t forget the natural pool and the National Park.</p>
      </div>
    </a>

    <a href="/beaches/bribri" class="beach-card" data-stop="22 min - Detour">
      <div class="beach-card-img" style="background-image:url('/images/tours/1762388406_bribri-river.jpg');">
       <div class="beach-card-title">Bribrí</div></div>
      <div class="beach-card-body">
      
        <p>Not a beach — a hidden gem with waterfalls and indigenous community experiences.</p>
      </div>
    </a>

    <a href="/beaches/puerto-viejo" class="beach-card" data-stop="20 min later from Cahuita">
      <div class="beach-card-img" style="background-image:url('/images/beaches/puerto_viejo_hero.jpg');">
      <div class="beach-card-title">Puerto Viejo</div></div>
      <div class="beach-card-body">
     
        <p>Music, party, shopping, beach vibes — the place everybody talks about.</p>
      </div>
    </a>

    <a href="/beaches/cocles" class="beach-card" data-stop="5 min later">
      <div class="beach-card-img" style="background-image:url('/images/beaches/cocles_costa_rica.jpg');">
       <div class="beach-card-title">Cocles</div></div>
      <div class="beach-card-body">
    
        <p>Surf, volleyball, golden sand, and good vibes — super close to Puerto Viejo.</p>
      </div>
    </a>

    <a href="/beaches/playa-chiquita" class="beach-card" data-stop="3 min later">
      <div class="beach-card-img" style="background-image:url('/images/beaches/playa_chiquita.jpg');">
      <div class="beach-card-title">Playa Chiquita</div></div>
      <div class="beach-card-body">
       
        <p>Quiet coves, natural pools, relax mode — watch for rip currents on rough days.</p>
      </div>
    </a>

    <a href="/beaches/punta-uva" class="beach-card" data-stop="6 min later">
      <div class="beach-card-img" style="background-image:url('/images/beaches/punta_uva.jpg');">
     <div class="beach-card-title">Punta Uva</div></div>
      <div class="beach-card-body">
      
        <p>Calm turquoise water, snorkeling, kayaking — one of the most scenic beaches.</p>
      </div>
    </a>

    <a href="/beaches/manzanillo" class="beach-card" data-stop="5 min later">
      <div class="beach-card-img" style="background-image:url('/images/beaches/Manzanillo-costa-rica.jpg');">
      <div class="beach-card-title">Manzanillo</div></div>
      <div class="beach-card-body">
      
        <p>Natural pools, viewpoints, and the Gandoca Wildlife Refuge where beach meets jungle.</p>
      </div>
    </a>

  </div>
</section>



        </section> 

        <!--Things to Do -->
        <?php
// ======================
// HOME: Activities (6)
// ======================
$homeActivities = [];

try {
 $aq = $conn->query("
  SELECT a.id, a.title, a.slug,
         hi.image_url AS hero_image
  FROM activities a
  LEFT JOIN (
      SELECT x.activity_id, x.image_url
      FROM activity_images x
      JOIN (
          SELECT activity_id, MIN(sort_order) AS min_sort
          FROM activity_images
          WHERE image_role = 'hero'
          GROUP BY activity_id
      ) m ON m.activity_id = x.activity_id AND m.min_sort = x.sort_order
      WHERE x.image_role = 'hero'
  ) hi ON hi.activity_id = a.id
  WHERE a.is_active = 1
    AND a.show_on_homepage = 1
  ORDER BY a.homepage_priority DESC, a.created_at DESC
  LIMIT 6
");
  if ($aq) {
    while ($a = $aq->fetch_assoc()) $homeActivities[] = $a;
    $aq->free();
  }
} catch (Throwable $e) {
  error_log('HOME ACTIVITIES ERROR: ' . $e->getMessage());
}
        
 ?>       
    <!-- Activities -->
<section id="home-activities" class="home-section section-soft-services">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-8 offset-md-2 col-sm-12 text-center">

        <div class="heading-title wow fadeInUp" data-wow-delay="300ms">
          <span>Adventure Time</span>
          <h2 class="darkcolor bottom10">Activities</h2>
          <p class="heading_space">A few popular experiences to get you started.</p>
        </div>

        <div class="activity-grid" style="margin-bottom:25px;">
          <?php if (!empty($homeActivities)): ?>
<?php foreach ($homeActivities as $a):
  $title = $a['title'] ?? '';
  $slug  = $a['slug'] ?? '';

  $href = '/activities/' . rawurlencode($slug);   // ✅ DEFINE THIS

  $hero = $a['hero_image'] ?? '';
  if ($hero === '') {
    $img = 'images/placeholder.jpg';
  } else {
    if (str_starts_with($hero, 'uploads/')) {
      $img = ltrim($hero, '/');
    } else {
      $img = 'uploads/activities/' . ltrim($hero, '/');
    }
  }
?>
  <a class="activity-card" href="<?= htmlspecialchars($href) ?>">
    <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($title) ?>">
    <h2 class="activity-title"><?= htmlspecialchars($title) ?></h2>
  </a>
<?php endforeach; 
          else: ?>
            <p class="text-muted">No activities found yet.</p>
          <?php endif; ?>
        </div>

        <div class="text-center">
          <a class="button btnsecondary top30" href="/activities">View More</a>
        </div>

      </div>
    </div>
  </div>
</section>    
        
        
       <!-- <section id="our-portfolio" class="bglight padding">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-8 offset-md-2 col-sm-12 text-center">
                        <div class="heading-title wow fadeInUp" data-wow-delay="300ms">
                            <span>Let's Create Memories</span>
                            <h2 class="darkcolor bottom10">Things To Do</h2>
                            <p class="heading_space">
                                The Caribbean coast of Costa Rica offers a perfect blend of adventure, culture, and relaxation,
                                with something for everyone to enjoy. Explore breathtaking national parks, indulge in delicious Afro-Caribbean cuisine,
                                shop for unique artisan crafts, dance to reggae beats at lively nightlife spots, and experience vibrant local events
                                that bring the spirit of the Caribbean to life.
                            </p>
                        </div>

                        <?php
                        // get 3 activities (adjust table/fields to your real names)
                        // example: from activity_options
                        $three_acts = $conn->query("SELECT id, name, main_image FROM activity_categories ORDER BY id DESC LIMIT 4");
                        ?>

                        <div class="activity-grid" style="margin-bottom: 25px;">
                            <?php while ($row = $three_acts->fetch_assoc()): ?>
                                <a class="activity-card" href="activity.php?c=<?= $row['id']; ?>">
                                    <img src="<?= $row['main_image'] ?: 'images/placeholder.jpg'; ?>" alt="<?= htmlspecialchars($row['name']); ?>">
                                    <h2 class="activity-title"><?= htmlspecialchars($row['name']); ?></h2>
                                </a>
                            <?php endwhile; ?>
                        </div>

                        <div class="text-center">
                            <a class="button btnsecondary top30" href="activities.php">View More</a>
                        </div>

                    </div>
                </div>
            </div>
        </section> -->
<?php
// ======================
// HOME: Restaurants (6)
// ======================
// HOME: 6 Restaurants
$homeRestaurants = [];

try {
 $rq = $conn->query("
  SELECT
    r.id, r.name, r.slug, r.main_photo,
    GROUP_CONCAT(DISTINCT rc.name ORDER BY rc.name SEPARATOR ', ') AS categories,
    GROUP_CONCAT(DISTINCT b.name  ORDER BY b.name  SEPARATOR ', ') AS beaches
  FROM restaurants r
  LEFT JOIN restaurant_category_links rcl ON rcl.restaurant_id = r.id
  LEFT JOIN restaurant_categories rc      ON rc.id = rcl.category_id
  LEFT JOIN restaurant_beach_links rbl    ON rbl.restaurant_id = r.id
  LEFT JOIN beaches b                     ON b.id = rbl.beach_id
  WHERE r.status = 'active'
    AND r.show_on_homepage = 1
  GROUP BY r.id
  ORDER BY r.homepage_priority DESC, r.created_at DESC
  LIMIT 6
");


    if ($rq) {
        while ($r = $rq->fetch_assoc()) {
            $homeRestaurants[] = $r;
        }
        $rq->free();
    }

} catch (Throwable $e) {
    error_log("HOME RESTAURANTS ERROR: " . $e->getMessage());
}

// ======================
// HOME: Services (6)
// ======================
// ======================
// HOME: Services (6)
// ======================
// ======================
// HOME: Services (6)
// ======================
$homeServices = [];
try {
  $sq = $conn->query("
    SELECT 
      s.id,
      s.name,
      s.slug,
      s.show_on_homepage,
      s.homepage_priority,

      -- pick ONE hero image (lowest sort_order, newest tie-breaker)
      (
        SELECT lsi.image_url
        FROM local_service_images lsi
        WHERE lsi.service_id = s.id
          AND lsi.image_role = 'hero'
        ORDER BY lsi.sort_order ASC, lsi.id DESC
        LIMIT 1
      ) AS hero_image,

      GROUP_CONCAT(DISTINCT c.name ORDER BY c.name SEPARATOR ', ') AS categories,
      GROUP_CONCAT(DISTINCT b.name ORDER BY b.name SEPARATOR ', ') AS beaches

    FROM local_services s
    LEFT JOIN service_category_links scl ON scl.service_id = s.id
    LEFT JOIN service_categories c       ON c.id = scl.category_id
    LEFT JOIN service_beach_links bl     ON bl.service_id = s.id
    LEFT JOIN beaches b                  ON b.id = bl.beach_id

    WHERE s.show_on_homepage = 1
    GROUP BY s.id
    ORDER BY s.homepage_priority DESC, s.id DESC
    LIMIT 8
  ");

  if ($sq) {
    while ($s = $sq->fetch_assoc()) $homeServices[] = $s;
    $sq->free();
  }
} catch (Throwable $e) {
  error_log('HOME SERVICES ERROR: ' . $e->getMessage());
}

?>

<!-- Restaurants -->
<section id="home-restaurants" class="home-section section-soft-restaurants">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-8 offset-md-2 col-sm-12 text-center">

        <div class="heading-title wow fadeInUp" data-wow-delay="300ms">
          <span>Eat Like a Local</span>
          <h2 class="darkcolor bottom10">Restaurants</h2>
          <p class="heading_space">A few popular spots to get you started.</p>
        </div>

        <div class="activity-grid" style="margin-bottom:25px;">
          <?php if (!empty($homeRestaurants)): ?>
            <?php foreach ($homeRestaurants as $r):
              $title = $r['name'] ?? '';

              // image
              $img = !empty($r['main_photo'])
                      
               ? 'uploads/restaurants/' . ltrim($r['main_photo'], '/')
                : 'images/placeholder.jpg';

              // ✅ pick ONE routing style (use whatever you already use):
              // $href = "/restaurants/" . urlencode($r['slug']);
            $href = "/restaurants/" . rawurlencode($r['slug']);// or restaurant.php?slug=...
            ?>
           <a class="activity-card" href="<?= $href ?>">
  <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($title) ?>">

  <!-- NEW: pills row -->
  <div class="home-card-pills">
    <?php if (!empty($r['categories'])): ?>
      <span class="home-pill home-pill-left">
        <?= htmlspecialchars($r['categories']) ?>
      </span>
    <?php endif; ?>

    <?php if (!empty($r['beaches'])): ?>
      <span class="home-pill home-pill-right">
        <?= htmlspecialchars($r['beaches']) ?>
      </span>
    <?php endif; ?>
  </div>

  <h2 class="activity-title"><?= htmlspecialchars($title) ?></h2>
</a>
            <?php endforeach; ?>
          <?php else: ?>
            <p class="text-muted">No restaurants found yet.</p>
          <?php endif; ?>
        </div>

        <div class="text-center">
          <a class="button btnsecondary top30" href="restaurants.php">View More</a>
        </div>

      </div>
    </div>
  </div>
</section>


<!-- Services -->
<?php
// Total beaches (for "All Beaches" logic)
$totalBeaches = 0;
$tb = $conn->query("SELECT COUNT(*) AS c FROM beaches");
if ($tb) {
  $totalBeaches = (int)($tb->fetch_assoc()['c'] ?? 0);
  $tb->free();
}
?>
<section id="home-services" class="home-section section-soft-services">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-8 offset-md-2 col-sm-12 text-center">
        <div class="heading-title wow fadeInUp" data-wow-delay="300ms">
          <span>Need Help?</span>
          <h2 class="darkcolor bottom10">Local Services</h2>
          <p class="heading_space">
            Mechanics, technicians, tours support, and more — quick access to local help.
          </p>
        </div>
<div class="activity-grid" style="margin-bottom: 25px;">
  <?php if (!empty($homeServices)): ?>
    <?php foreach ($homeServices as $s):

      $title = $s['name'] ?? '';

      // Image (from local_service_images hero)
      $img = !empty($s['hero_image'])
        ? '/uploads/services/' . ltrim($s['hero_image'], '/')
        : '/images/placeholder.jpg';

      // URL
      $href = !empty($s['slug'])
        ? '/services/' . rawurlencode($s['slug'])
        : 'service.php?id=' . (int)$s['id'];

      // Pills
      $catsText = trim($s['categories'] ?? '');
      $beachesText = trim($s['beaches'] ?? '');

      // "All Beaches" logic:
      // If beaches linked count == total beaches -> show All Beaches
      $beachCount = ($beachesText !== '') ? count(array_filter(array_map('trim', explode(',', $beachesText)))) : 0;
      if ($totalBeaches > 0 && $beachCount >= $totalBeaches) {
        $beachesText = 'All Beaches';
      }
    ?>
      <a class="activity-card" href="<?= htmlspecialchars($href) ?>">
        <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($title) ?>">

        <!-- pills row -->
        <div class="home-card-pills">
          <?php if ($catsText !== ''): ?>
            <span class="home-pill home-pill-left">
              <?= htmlspecialchars($catsText) ?>
            </span>
          <?php endif; ?>

          <?php if ($beachesText !== ''): ?>
            <span class="home-pill home-pill-right">
              <?= htmlspecialchars($beachesText) ?>
            </span>
          <?php else: ?>
            <span class="home-pill home-pill-right">
              All Beaches
            </span>
          <?php endif; ?>
        </div>

        <h2 class="activity-title"><?= htmlspecialchars($title) ?></h2>
      </a>
    <?php endforeach; ?>
  <?php else: ?>
    <p class="text-muted">No services found yet.</p>
  <?php endif; ?>
</div>

        <div class="text-center">
          <a class="button btnsecondary top30" href="services.php">View More</a>
        </div>
      </div>
    </div>
  </div>
</section>

  <!-- Contact US -->  
        <section id="contactus" class="padding_top">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 col-sm-12">
                        <div class="heading-title heading_space wow fadeInUp" data-wow-delay="300ms">
                            <span>Lets Get In Touch</span>
                            <h2 class="darkcolor">Contact Costa Rica Caribbean</h2>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12 margin_bottom wow fadeInUp" data-wow-delay="300ms" style='color:black !important'>
                        <p>If you’d like to get in touch with us — whether it’s to ask a question, promote your business, advertise on our site, or even just say hello
                            — we’d love to hear from you. Don’t hesitate to reach out. Pura Vida!</p>
                        <div class="row">
                            <div class="col-md-6 col-sm-6 our-address top40">
                                <h5 class="bottom25">Our Address</h5>
                                <p class="bottom15">Manzanillo, Costa Rica </p>
                                <!--  <a class="pickus" href="#." data-text="Get Directions">Get Directions</a>
                                -->  </div> 
                            <div class="col-md-6 col-sm-6 our-address top40">
                                <h5 class="bottom25">Our Phone</h5>
                                <a class="pickus" href="https://wa.me/50688902444" target="_blank" style='color:green !important'>
                                    <i class="fa fa-whatsapp"></i> Chat with us on WhatsApp </a>

                 <!-- <p class="bottom15">WhatsApp : 001 01085379709 <span class="block"> 
                     Mobile : +506 8890 2444-->
                                </span> </p>
                                <a class="pickus" href="tel:+50684921548" data-text="Call Us" style='color:lightskyblue'> Call Us</a>
                            </div>
                            <!--div class="col-md-6 col-sm-6 our-address top40">
                               <h5 class="bottom25">Our Email</h5>
                               <p class="bottom15">Main Email : admin@website.com <span class="block">Inquiries : email@website.com</span> </p>
                               <a class="pickus" href="#." data-text="Send a Message">Send a Message</a>
                            </div>
                            <div class="col-md-6 col-sm-6 our-address top40">
                               <h5 class="bottom25">Our Support</h5>
                               <p class="bottom15">Main Support : info@website.com <span>Sales : support@website</span> </p>
                               <a class="pickus" href="#." data-text="Open a Ticket">Open a Ticket</a>
                            </div>-->
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12 margin_bottom">
                        <form  action="contact.php" method="POST" data-wow-delay="400ms" id="contactForm">
                            <div class="row">

                                <div class="col-sm-12" id="result"></div>

                                <div class="col-md-6 col-sm-6">
                                    <div class="form-group bottom35">
                                        <input class="form-control" type="text" placeholder="First Name:" required id="first_name" name="first_name">
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <div class="form-group bottom35">
                                        <input class="form-control" type="text" placeholder="Last Name:" required id="last_name" name="last_name">
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <div class="form-group bottom35">
                                        <input class="form-control" type="email" placeholder="Email:" required id="email" name="email">
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <div class="form-group bottom35">
                                        <input class="form-control" type="tel" placeholder="Phone:" id="phone" name="phone">
                                    </div>
                                </div>
                                <div class="col-md-12 col-sm-12">
                                    <div class="form-group bottom35">
                                        <textarea class="form-control" placeholder="Message" id="message" name="message"></textarea>
                                    </div>
                                </div>
                                <div class="g-recaptcha" data-sitekey="6LdkTZErAAAAAAbOGXt-8JbkFCIEPAfqTTEq_vde"></div>
                                <div class="col-sm-12">
                                    <button type="submit" class="button btnprimary" id="submit_btn">submit request</button>
                                </div>
                            </div>
                        </form>  
                    
                    </div>
                </div>
            </div>
        </section>
        <!--Location Map here-->
        <!--<div id="map-container"></div>   
        </section>
        <!--Contact US Ends-->   

        <!--Site Footer Here-->

         <!-- FOOTER -->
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
        <i class="fa fa-facebook"></i>
      </a>
      <a
        href="https://www.instagram.com/costaricacaribbean"
        target="_blank"
        class="social-icon ig"
      >
        <i class="fa fa-instagram"></i>
      </a>
      <a
        href="https://wa.me/50688902444"
        target="_blank"
        class="social-icon wa"
      >
        <i class="fa fa-whatsapp"></i>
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



        <!--Footer ends-->   
        <!-- Modal for Image Gallery/Menu -->
        <!-- Modal (sin cambios, pero por claridad lo dejo aquí) -->
<div class="modal fade" id="galleryModal" tabindex="-1" role="dialog" aria-labelledby="galleryModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
    <div class="modal-content">

      <button type="button" class="close-modal-btn" data-dismiss="modal" aria-label="Close">
        &times;
      </button>

      <div class="modal-header">
        <h5 class="modal-title" id="galleryModalLabel">Image Viewer</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
        <div id="galleryCarousel" class="carousel slide" data-ride="carousel">
          <div class="carousel-inner" id="carouselInner"></div>

          <a class="carousel-control-prev" href="#galleryCarousel" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          </a>

          <a class="carousel-control-next" href="#galleryCarousel" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
          </a>

        </div>
      </div>

    </div>
  </div>
</div>




        <!-- jQuery first, then Popper.js, then Bootstrap JS -->
        <script src="js/jquery-3.1.1.min.js"></script>

        <!--Bootstrap Core-->
        <script src="js/popper.min.js"></script>
        <script src="js/bootstrap.min.js"></script>
        <script>
  // Bootstrap 4: ensure the menu closes when you tap a link
  $(document).on('click', '#xenav .nav-link', function () {
    $('#xenav').collapse('hide');
  });
</script>


        <!--to view items on reach-->
        <script src="js/jquery.appear.js"></script>

        <!--Equal-Heights-->
        <script src="js/jquery.matchHeight-min.js"></script>

        <!--Owl Slider-->
        <script src="js/owl.carousel.min.js"></script>

        <!--number counters-->
        <script src="js/jquery-countTo.js"></script>

        <!--Parallax Background-->
        <script src="js/parallaxie.js"></script>

        <!--Cubefolio Gallery-->
        <script src="js/jquery.cubeportfolio.min.js"></script>

        <!--FancyBox popup-->
        <script src="js/jquery.fancybox.min.js"></script>          

        <!-- Video Background-->
        <script src="js/jquery.background-video.js"></script>

        <!--TypeWriter-->
        <script src="js/typewriter.js"></script> 

        <!--Particles-->
        <script src="js/particles.min.js"></script>            

        <!--WOw animations-->
        <script src="js/wow.min.js"></script>

        <!--Revolution SLider-->
        <script src="js/revolution/jquery.themepunch.tools.min.js"></script>
        <script src="js/revolution/jquery.themepunch.revolution.min.js"></script>
        <!-- SLIDER REVOLUTION 5.0 EXTENSIONS  (Load Extensions only on Local File Systems !  The following part can be removed on Server for On Demand Loading) -->
        <script src="js/revolution/extensions/revolution.extension.actions.min.js"></script>
        <script src="js/revolution/extensions/revolution.extension.carousel.min.js"></script>
        <script src="js/revolution/extensions/revolution.extension.kenburn.min.js"></script>
        <script src="js/revolution/extensions/revolution.extension.layeranimation.min.js"></script>
        <script src="js/revolution/extensions/revolution.extension.migration.min.js"></script>
        <script src="js/revolution/extensions/revolution.extension.navigation.min.js"></script>
        <script src="js/revolution/extensions/revolution.extension.parallax.min.js"></script>
        <script src="js/revolution/extensions/revolution.extension.slideanims.min.js"></script>
        <script src="js/revolution/extensions/revolution.extension.video.min.js"></script>
        <!-- Bootstrap 5 JS bundle (includes Popper for modals) -->
    

        <!--Google Map API-->
        <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBJnKEvlwpyjXfS_h-J1Cne2fPMqeb44Mk"></script>
        <script src="js/functions.js"></script>
        <!--Modal for images gallery or menu of restaurants  -->
        <script>
            document.addEventListener('click', function (e) {
                if (e.target.classList.contains('open-gallery-btn')) {
                    const type = e.target.dataset.type;
                    const images = JSON.parse(e.target.dataset.images);

                    const carouselInner = document.getElementById('carouselInner');
                    carouselInner.innerHTML = ''; // clear old images

                    images.forEach((img, index) => {
                        const div = document.createElement('div');
                        div.className = 'carousel-item' + (index === 0 ? ' active' : '');
                        div.innerHTML = `
                <img src="${img.image_path}" class="d-block w-100" alt="${img.caption || ''}">
                <div class="carousel-caption d-none d-md-block">
                  <p>${img.caption || ''}</p>
                </div>`;
                        carouselInner.appendChild(div);
                    });

                    // Set modal title
                    document.getElementById('galleryModalLabel').textContent = (type === 'menu') ? 'Menu' : 'Gallery';

                    // Show modal (Bootstrap 5)
                 $('#galleryModal').modal('show');

                }
            });

            const subcategory_id = document.getElementById('subcategory_id').value;
            fetch(`get_things_to_do_filtered.php?beach_id=${beach_id}&category_id=${category_id}&subcategory_id=${subcategory_id}`)

        </script>
        <script>
            document.getElementById("filterForm").addEventListener("submit", function (e) {
                e.preventDefault();

                const beachId = document.getElementById("beach_id").value;
                const categoryId = document.getElementById("category_id").value;
                const subcategoryId = document.getElementById("subcategory_id").value;

                fetch(`thing_filter_ajax_main.php?beach_id=${beachId}&category_id=${categoryId}&subcategory_id=${subcategoryId}`)
                        .then(response => response.text())
                        .then(html => {
                            document.getElementById("things-results").innerHTML = html;
                        });
            });

            document.addEventListener("DOMContentLoaded", function () {
                // Trigger default load on page load (show all)
                fetch("thing_filter_ajax_main.php")
                        .then(response => response.text())
                        .then(html => {
                            document.getElementById("things-results").innerHTML = html;
                        });
            });

            document.addEventListener("DOMContentLoaded", function () {
                const categorySelect = document.getElementById('category_id');
                const subcategorySelect = document.createElement('select');
                subcategorySelect.id = 'subcategory_id';
                subcategorySelect.name = 'subcategory_id';
                subcategorySelect.innerHTML = '<option value="">All Subcategories</option>';
                categorySelect.parentNode.insertBefore(subcategorySelect, categorySelect.nextSibling);

                categorySelect.addEventListener('change', function () {
                    const categoryId = this.value;
                    subcategorySelect.innerHTML = '<option>Loading...</option>';

                    fetch('get_subcategories_by_category.php', {
                        method: 'POST',
                        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                        body: 'category_id=' + encodeURIComponent(categoryId)
                    })
                            .then(res => res.json())
                            .then(data => {
                                subcategorySelect.innerHTML = '<option value="">All Subcategories</option>';
                                data.forEach(sub => {
                                    const option = document.createElement('option');
                                    option.value = sub.id;
                                    option.textContent = sub.name;
                                    subcategorySelect.appendChild(option);
                                });
                            });
                });
            });
        </script>


        <script>
            document.querySelectorAll('.accordion-toggle').forEach(button => {
                button.addEventListener('click', () => {
                    button.classList.toggle('active');
                    const content = button.nextElementSibling;
                    content.style.display = (content.style.display === 'block') ? 'none' : 'block';
                });
            });

            function toggleDetails(el) {
                const details = el.nextElementSibling;
                details.style.display = details.style.display === 'block' ? 'none' : 'block';
            }

        // Main filter function (can be called on load and on change)
            function filterServicesByBeach(beachId) {
                const services = document.querySelectorAll('.service-summary');

                services.forEach(service => {
                    const beachIds = service.getAttribute('data-beach-ids')?.split(',') || [];
                    const match = beachId === 'all' || beachIds.includes(beachId);
                    service.style.display = match ? 'flex' : 'none';
                });

                document.querySelectorAll('.accordion-item').forEach(item => {
                    const hasVisible = item.querySelector('.service-summary[style*="display: flex"]');
                    item.style.display = hasVisible ? 'block' : 'none';
                });
            }

            document.getElementById('beachFilter').addEventListener('change', function () {
                const selectedBeach = this.value;
                filterServicesByBeach(selectedBeach);
            });

        // Run on page load (auto-apply current filter)
            document.addEventListener('DOMContentLoaded', function () {
                const selected = document.getElementById('beachFilter').value;
                filterServicesByBeach(selected);
            });
        </script>


        <!--Script for contact form -->
      
<script>
document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("contactForm");
    const resultDiv = document.getElementById("result");

    if (!form || !resultDiv) {
        console.error("contactForm or result div not found");
        return;
    }

    form.addEventListener("submit", function (e) {
        e.preventDefault();

        // Get reCAPTCHA token
        let recaptchaResponse = "";
        try {
            recaptchaResponse = grecaptcha.getResponse();
        } catch (err) {
            console.error("reCAPTCHA not loaded:", err);
            resultDiv.innerHTML =
                '<div class="alert alert-danger">reCAPTCHA is not loaded correctly. Please refresh the page.</div>';
            return;
        }

        if (!recaptchaResponse) {
            resultDiv.innerHTML =
                '<div class="alert alert-danger">Please verify that you are not a robot.</div>';
            return;
        }

        const formData = new FormData(form);
        formData.append("g-recaptcha-response", recaptchaResponse);

        fetch("contact.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            console.log("Raw contact.php response:", data);
            const trimmed = (data || "").trim();

            // Always reset reCAPTCHA after response
            try { grecaptcha.reset(); } catch (e) {}

            if (!trimmed) {
                resultDiv.innerHTML =
                    '<div class="alert alert-danger">Something went wrong and no response was returned. Please try again or contact us via WhatsApp.</div>';
            }
            // ✅ Success cases: contact.php returns "OK" OR a message containing "thank you"
            else if (
                trimmed === "OK" ||
                trimmed.toLowerCase().includes("thank you")
            ) {
                resultDiv.innerHTML =
                    '<div class="alert alert-success">Thank you! Your message was sent successfully.</div>';
                form.reset();
            } else {
                // Any other server message (errors, warnings, etc.)
                resultDiv.innerHTML =
                    '<div class="alert alert-warning">' + trimmed + '</div>';
            }
        })
        .catch(error => {
            console.error("Fetch error:", error);
            try { grecaptcha.reset(); } catch (e) {}

            resultDiv.innerHTML =
                '<div class="alert alert-danger">Error: ' + error + '</div>';
        });
    });
});
</script>



        <!--Script for tour dates -->
            <script src="https://cdn.jsdelivr.net/npm/flatpickr" defer></script>

   
    
        <script>
            let flatpickrInstance = null;
            console.log("✅ JS file loaded!");

            function openBookingModal(tourId, title, price) {
                // Set modal fields
                document.getElementById('modalTourId').value = tourId;
                document.getElementById('modalTourName').textContent = title;
                document.getElementById('modalPrice').value = price;
                document.getElementById('num_people').value = 1;
                updateTotal();

                const dateInput = document.getElementById('date');
                const timeInput = document.getElementById('time');
                const numInput = document.getElementById('num_people');

                // Clear previous options
                timeInput.innerHTML = '<option value="">Select time</option>';
                numInput.min = 1;
                numInput.max = 1;

                fetch(`get_schedule_options.php?tour_id=${tourId}`)
                        .then(res => res.json())
                        .then(data => {
                            const allowedDays = [...new Set(data.map(d => d.day_of_week))];

                            // Init or update flatpickr
                            if (flatpickrInstance) {
                                flatpickrInstance.destroy(); // 🛠 Clear previous
                            }

                            flatpickrInstance = flatpickr(dateInput, {
                                minDate: "today",
                                dateFormat: "Y-m-d",
                                disable: [
                                    function (date) {
                                        const weekday = date.toLocaleString('en-US', {weekday: 'long'}).toLowerCase();
                                        return !allowedDays.map(d => d.toLowerCase()).includes(weekday);
                                    }
                                ],
                                onChange: function (selectedDates, dateStr) {
                                    const selectedDay = selectedDates[0].toLocaleString('en-US', {weekday: 'long'}).toLowerCase();
                                    console.log("✅ Correct selected day:", selectedDay);
                                    const times = data.filter(d => d.day_of_week.toLowerCase() === selectedDay);
                                    console.log("Matching times:", times);

                                    timeInput.innerHTML = times.length
                                            ? '<option value="">Select time</option>'
                                            : '<option>No available times</option>';

                                    times.forEach(opt => {
                                        timeInput.innerHTML += `<option value="${opt.time}" data-min="${opt.min_people}" data-max="${opt.max_people}">
                      ${opt.time}
                    </option>`;
                                    });
                                }
                            }); // ✅ <-- this was missing

                            // Time select updates min/max people
                            timeInput.onchange = function () {
                                const sel = this.options[this.selectedIndex];
                                const min = sel.getAttribute('data-min') || 1;
                                const max = sel.getAttribute('data-max') || 10;
                                numInput.min = min;
                                numInput.max = max;
                                numInput.value = min;
                                updateTotal();
                            };

                            // Recalculate when people count changes
                            numInput.oninput = updateTotal;
                        });
            }

            function updateTotal() {
                const price = parseFloat(document.getElementById('modalPrice').value);
                const qty = parseInt(document.getElementById('num_people').value || 1);
                document.getElementById('total_display').textContent = '₡' + (price * qty).toFixed(2);
            }

        </script>
        <script>
        // sucbategory uopodate
            document.addEventListener("DOMContentLoaded", function () {
                const beachSelect = document.getElementById('beach_id');
                const categorySelect = document.getElementById('category_id');
                const subcategorySelect = document.getElementById('subcategory_id');

                categorySelect.addEventListener('change', function () {
                    const categoryId = categorySelect.value;
                    const beachId = beachSelect.value;

                    if (!categoryId) {
                        subcategorySelect.style.display = 'none';
                        subcategorySelect.innerHTML = '';
                        return;
                    }

                    fetch('get_subcategories_by_category.php', {
                        method: 'POST',
                        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                        body: `category_id=${encodeURIComponent(categoryId)}&beach_id=${encodeURIComponent(beachId)}`
                    })
                            .then(res => res.json())
                            .then(data => {
                                if (data.length === 0) {
                                    subcategorySelect.style.display = 'none';
                                    subcategorySelect.innerHTML = '';
                                    return;
                                }

                                subcategorySelect.style.display = 'inline-block';
                                subcategorySelect.innerHTML = '<option value="">All Subcategories</option>';
                                data.forEach(sub => {
                                    const opt = document.createElement('option');
                                    opt.value = sub.id;
                                    opt.textContent = sub.name;
                                    subcategorySelect.appendChild(opt);
                                });
                            });
                });

                // Optional: refresh subcategories again if beach changes after a category is selected
                beachSelect.addEventListener('change', () => {
                    if (categorySelect.value) {
                        categorySelect.dispatchEvent(new Event('change'));
                    }
                });
            });

        </script>
<script>

(function () {

  function attachSearch(inputId, dropdownId){
    const input = document.getElementById(inputId);
    const dd    = document.getElementById(dropdownId);
    if (!input || !dd) return;

    let t = null;
    let last = "";

    function closeDD(){
      dd.classList.remove('show');
      dd.innerHTML = '';
    }

    function openDD(html){
      dd.innerHTML = html;
      dd.classList.add('show');
    }

    async function fetchSuggest(q){
      const res = await fetch("<?= $BASE_URL ?>/ajax/search_suggest.php?q=" + encodeURIComponent(q), {
        headers: { 'Accept': 'application/json' }
      });
      if (!res.ok) throw new Error('Suggest failed');
      return await res.json();
    }

    function escapeHtml(s){
      return String(s).replace(/[&<>"']/g, m => ({
        '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'
      }[m]));
    }

    function render(data, q){
      if (!data || !data.groups) return '';

      let html = '';
      const groups = data.groups;

      const order = ['beaches','activities','restaurants','services','essentials'];
      const labels = {
        beaches: 'Beaches',
        activities: 'Activities',
        restaurants: 'Restaurants',
        services: 'Local Services',
        essentials: 'Essentials & Infrastructure'
      };

      const icons = {
        beaches: '🏖️',
        activities: '🧗',
        restaurants: '🍽️',
        services: '🛠️',
        essentials: '🧭'
      };

      let any = false;

      order.forEach(key => {
        const items = groups[key] || [];
        if (!items.length) return;

        any = true;
        html += `<div class="group-title">${icons[key]} ${labels[key]}</div>`;

        items.forEach(it => {
          const sub = it.subtext ? `<small class="d-block">${it.subtext}</small>` : '';
          html += `
            <a class="dropdown-item" href="${it.url}">
              <div class="fw-semibold">${it.title}</div>
              ${sub}
            </a>
          `;
        });

        html += `<div class="divider"></div>`;
      });

      if (!any) {
        html = `<div class="px-3 py-2 text-muted">No results for “${escapeHtml(q)}”.</div>`;
      }

      html += `
        <a class="dropdown-item text-primary fw-semibold" href="<?= $BASE_URL ?>/search?q=${encodeURIComponent(q)}">
          🔎 View all results for “${escapeHtml(q)}”
        </a>
      `;

      return html;
    }

    input.addEventListener('input', () => {
      const q = input.value.trim();
      if (q.length < 2) { closeDD(); return; }
      if (q === last) return;
      last = q;

      clearTimeout(t);
      t = setTimeout(async () => {
        try {
          const data = await fetchSuggest(q);
          openDD(render(data, q));
        } catch (e) {
          closeDD();
        }
      }, 180);
    });

    document.addEventListener('click', (e) => {
      if (!dd.contains(e.target) && e.target !== input) closeDD();
    });

    input.addEventListener('focus', () => {
      const q = input.value.trim();
      if (q.length >= 2) input.dispatchEvent(new Event('input'));
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') closeDD();
    });
  }

  // Desktop navbar search (existing)
  attachSearch('siteSearchInput', 'siteSearchDropdown');

  // Mobile homepage search (new)
  attachSearch('siteSearchInputMobile', 'siteSearchDropdownMobile');

})();
</script>



    </body>
</html>
