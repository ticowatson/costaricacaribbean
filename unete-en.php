<?php
if (isset($_GET['plan']) && $_GET['plan'] !== '') {
    $plan = htmlspecialchars($_GET['plan'], ENT_QUOTES, 'UTF-8');
} else {
    // Default recomendado
    $plan = 'Full Profile (Recommended)';
}
?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8" />
    <title>Join | CostaRicaCaribbean.com</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <!-- Bootstrap (only for this page) -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
    />
    <!-- Icons -->
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />

    <style>
      body {
        font-size: 17px;
      }
.como-funciona.py-5 {
  font-size: 30px;
}
.como-funciona.py-5 p {
  font-size: 40px;
}

      /* NAVBAR */
      .navbar-brand img {
        max-height: 75px; /* perfect standard navbar size */
        width: auto;
        height: auto;
        object-fit: contain;
      }

      .navbar-crc {
        background: #ffffffcc;
        backdrop-filter: blur(10px);
        box-shadow: 0 4px 25px rgba(0, 0, 0, 0.07);
        padding: 0.6rem 0;
        transition: background 0.3s ease, box-shadow 0.3s ease;
      }

      /* Logo */
      .navbar-logo {
        height: 42px;
        width: auto;
      }

      /* Links */
      .nav-link {
        font-weight: 500;
        color: #222 !important;
        padding: 0.6rem 0.9rem !important;
        transition: color 0.25s ease;
      }

      .nav-link:hover {
        color: #007bff !important;
      }

      /* Join button */
      .btn-unete {
        padding: 0.45rem 1.1rem;
        font-weight: 600;
        border-radius: 50px;
        background: linear-gradient(135deg, #007bff, #00c4a7);
        border: none;
      }

      .btn-unete:hover {
        background: linear-gradient(135deg, #005fcc, #00a98f);
        color: #fff;
      }

      /* Burger icon fix */
      .navbar-toggler {
        border: none;
      }

      .navbar-toggler:focus {
        box-shadow: none;
      }

      .navbar-toggler-icon {
        filter: brightness(0);
      }

      /* Responsive padding fix */
      @media (max-width: 991.98px) {
        .nav-link {
          padding: 0.8rem 0 !important;
        }
        .btn-unete {
          width: 100%;
          margin-top: 0.8rem;
        }
      }

      .hero-slider {
        position: relative;
        overflow: hidden;
      }

      .hero-slider .carousel,
      .hero-slider .carousel-inner,
      .hero-slider .carousel-item {
        height: 70vh;
        min-height: 420px;
      }

      .hero-slide {
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        position: relative;
      }

      .hero-slide-1 {
        background-image: url("images/computadora_playa.webp");
      }
      .hero-slide-2 {
        background-image: url("images/rservaciones.webp");
      }
      .hero-slide-3 {
        background-image: url("images/playapp.webp");
      }

      .hero-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(
          135deg,
          rgba(0, 0, 0, 0.45),
          rgba(0, 0, 0, 0.55),
          rgba(0, 0, 0, 0.65)
        );
      }

      .hero-content {
        position: relative;
        z-index: 2;
        color: #fff;
        padding: 1.5rem 0;
      }

      .hero-content h1,
      .hero-content h2 {
        font-weight: 700;
        text-shadow: 0 3px 10px rgba(0, 0, 0, 0.45);
      }

      .hero-content h1 {
        font-size: clamp(2rem, 3vw + 1rem, 3.2rem);
        margin-bottom: 0.8rem;
      }

      .hero-content h2 {
        font-size: clamp(1.8rem, 2.6vw + 1rem, 2.6rem);
        margin-bottom: 0.8rem;
      }

      .hero-content p {
        font-size: 1rem;
        max-width: 520px;
        margin-bottom: 1.2rem;
      }

      .hero-buttons .btn {
        border-radius: 999px;
        font-weight: 600;
        padding-inline: 1.5rem;
      }

      .hero-badges .badge {
        font-size: 0.85rem;
        border-radius: 999px;
      }

      .hero-slider .carousel-indicators [data-bs-target] {
        width: 10px;
        height: 10px;
        border-radius: 50%;
      }

      @media (max-width: 767.98px) {
        .hero-slider .carousel,
        .hero-slider .carousel-inner,
        .hero-slider .carousel-item {
          height: 70vh;
          min-height: 380px;
        }

        .hero-content p {
          max-width: 100%;
        }

        .hero-buttons .btn {
          display: block;
          width: 100%;
          margin-bottom: 0.5rem;
        }
      }

      .como-funciona {
        background: #f5f7fb;
      }

      .section-title {
        font-weight: 700;
        font-size: clamp(1.8rem, 2.4vw + 1rem, 2.4rem);
        margin-bottom: 0.5rem;
      }

      .section-subtitle {
        color: #555;
        font-size: 0.98rem;
      }

      /* Problem section */
      .problem-section {
        background: #f5f7fb;
        color: #0f172a;
      }

      .step-card {
        background: #fff;
        border-radius: 18px;
        padding: 1.5rem 1.4rem 1.6rem;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
        position: relative;
        overflow: hidden;
      }

      .step-number {
        position: absolute;
        top: 0.9rem;
        right: 1.2rem;
        font-size: 2.6rem;
        font-weight: 700;
        color: rgba(0, 0, 0, 0.04);
      }

      .step-card h3 {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 0.4rem;
      }

      .step-card p {
        font-size: 0.95rem;
        color: #555;
        margin-bottom: 0.6rem;
      }

      .step-list {
        padding-left: 1.1rem;
        margin: 0;
        font-size: 0.9rem;
        color: #555;
      }

      .step-list li {
        margin-bottom: 0.2rem;
      }

      .gallery-title {
        font-weight: 600;
        margin-bottom: 0.6rem;
      }

      .gallery-list {
        padding-left: 1.1rem;
        font-size: 0.95rem;
        color: #555;
      }

      .gallery-list li {
        margin-bottom: 0.3rem;
      }

      .screens-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        grid-template-rows: masonry;
        gap: 0.6rem;
      }

      .screens-grid .screen-item.main {
        grid-column: span 2;
        grid-row: span 2;
      }

      .screens-grid .screen-item.landscape {
        grid-column: span 2;
      }

      .screen-item {
        position: relative;
        border-radius: 18px;
        overflow: hidden;
        background: #000;
        min-height: 100px;
      }

      .screen-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.35s ease, opacity 0.35s ease;
      }

      .screen-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(
          135deg,
          rgba(0, 123, 255, 0.4),
          rgba(0, 196, 167, 0.55)
        );
        opacity: 0;
        display: flex;
        align-items: flex-end;
        justify-content: flex-start;
        padding: 0.7rem 0.9rem;
        transition: opacity 0.3s ease;
      }

      .screen-overlay span {
        color: #fff;
        font-size: 0.8rem;
        font-weight: 600;
        text-shadow: 0 2px 6px rgba(0, 0, 0, 0.35);
        max-width: 80%;
      }

      .screen-item:hover img {
        transform: scale(1.05);
        opacity: 0.9;
      }

      .screen-item:hover .screen-overlay {
        opacity: 1;
      }

      @media (max-width: 991.98px) {
        .screens-grid {
          grid-template-columns: repeat(2, 1fr);
        }
        .screens-grid .screen-item.main {
          grid-column: span 2;
        }
        .screens-grid .screen-item.landscape {
          grid-column: span 2;
        }
      }

      @media (max-width: 575.98px) {
        .step-card {
          padding: 1.3rem 1.1rem 1.4rem;
        }
        .step-number {
          font-size: 2.2rem;
          right: 0.9rem;
        }
      }

      /* Footer */
      .footer {
        background: #000;
        border-top: 3px solid #00d68f;
        padding: 50px 20px 25px;
        text-align: center;
        color: #f5f5f5;
        font-family: "Poppins", sans-serif;
      }
      .footer-content {
        max-width: 1100px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 28px;
        align-items: center;
      }
      .footer-section h4 {
        font-size: 1.5rem;
        margin-bottom: 10px;
        color: #00ffb3;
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
      .fb:hover {
        background: #1877f2;
        color: #fff;
        box-shadow: 0 0 12px #1877f2;
      }
      .ig:hover {
        background: #e4405f;
        color: #fff;
        box-shadow: 0 0 12px #e4405f;
      }
      .wa:hover {
        background: #25d366;
        color: #fff;
        box-shadow: 0 0 12px #25d366;
      }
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
      @media (max-width: 768px) {
        .social-icon {
          width: 40px;
          height: 40px;
          font-size: 1.2rem;
        }
      }

      /* WhatsApp float */
      .whatsapp-float {
        position: fixed;
        bottom: 25px;
        right: 25px;
        background-color: #25d366;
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
        box-shadow: 0 0 15px #25d366;
      }
      .whatsapp-float i {
        line-height: 60px;
      }
      @media (max-width: 768px) {
        .whatsapp-float {
          width: 52px;
          height: 52px;
          font-size: 1.7rem;
          bottom: 18px;
          right: 18px;
        }
        .whatsapp-float i {
          line-height: 52px;
        }
      }

      /* SaaS sections */
      .saas-section {
        background: #f5f7fb;
      }

      .saas-section .section-label {
        font-size: 0.8rem;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: #2563eb;
        font-weight: 600;
      }

      .saas-eyebrow-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.25rem 0.75rem;
        border-radius: 999px;
        background: #e0f2fe;
        color: #0369a1;
        font-size: 0.78rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        margin-bottom: 0.75rem;
      }

      .saas-eyebrow-badge i {
        font-size: 0.9rem;
      }

      .saas-bullet-list {
        list-style: none;
        padding-left: 0;
        margin: 0;
      }

      .saas-bullet-list li {
        display: flex;
        align-items: flex-start;
        gap: 0.55rem;
        font-size: 0.95rem;
        color: #374151;
        margin-bottom: 0.45rem;
      }

      .saas-bullet-icon {
        width: 20px;
        height: 20px;
        border-radius: 999px;
        background: #fee2e2;
        color: #b91c1c;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        flex-shrink: 0;
      }

      .phone-mockup-wrapper {
        display: flex;
        justify-content: center;
      }

      .phone-mockup {
        max-width: 320px;
        width: 100%;
        border-radius: 28px;
        padding: 0.6rem;
        background: linear-gradient(145deg, #0f172a, #1f2933);
        box-shadow: 0 18px 45px rgba(15, 23, 42, 0.45);
      }

      .phone-inner {
        border-radius: 22px;
        overflow: hidden;
        background: #020617;
        border: 1px solid rgba(148, 163, 184, 0.4);
      }

      .phone-inner img {
        width: 100%;
        display: block;
      }

      .phone-status-bar {
        height: 8px;
        background: linear-gradient(90deg, #22c55e, #0ea5e9);
      }

      .solution-section {
        background: #ffffff;
      }

      .solution-card {
        background: #f9fafb;
        border-radius: 18px;
        padding: 1.35rem 1.25rem 1.45rem;
        border: 1px solid rgba(148, 163, 184, 0.35);
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.06);
        height: 100%;
      }

      .solution-icon {
        width: 32px;
        height: 32px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #e0f2fe;
        color: #0369a1;
        margin-bottom: 0.5rem;
      }

      .solution-card h5 {
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 0.3rem;
      }

      .solution-card p {
        font-size: 0.9rem;
        color: #4b5563;
        margin-bottom: 0.5rem;
      }

      .solution-card ul {
        padding-left: 1.1rem;
        font-size: 0.85rem;
        color: #4b5563;
        margin-bottom: 0;
      }

      .solution-tagline {
        font-size: 0.85rem;
        color: #6b7280;
      }

      .steps-section {
        background: #f5f7fb;
      }

      .step-box {
        background: #ffffff;
        border-radius: 18px;
        padding: 1.4rem 1.3rem 1.5rem;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.05);
        height: 100%;
        position: relative;
      }

      .step-number-circle {
        width: 28px;
        height: 28px;
        border-radius: 999px;
        background: #eff6ff;
        color: #1d4ed8;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
      }

      .step-box h5 {
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 0.3rem;
      }

      .step-box p {
        font-size: 0.9rem;
        color: #4b5563;
        margin-bottom: 0.5rem;
      }

      .step-box ul {
        padding-left: 1.1rem;
        font-size: 0.85rem;
        color: #4b5563;
        margin-bottom: 0;
      }

      @media (max-width: 991.98px) {
        .phone-mockup {
          max-width: 260px;
          margin-top: 1.5rem;
        }
      }

      /* Funnel */
      .funnel-section-title {
        display: flex;
        justify-content: center;
        align-items: center;
      }
      .funnel-section {
        background: #ffffff;
      }

      .funnel-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        background: #eef6ff;
        color: #1e3a8a;
        padding: 0.6rem 1.1rem;
        border-radius: 50px;
        font-weight: 600;
        font-size: 1rem;
        border: 1px solid #d0e2ff;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
      }

      .funnel-badge i {
        font-size: 0.9rem;
      }

      .funnel-subtitle {
        color: #4b5563;
        font-size: 0.95rem;
      }

      .funnel-flow {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        justify-content: space-between;
        margin-top: 1.5rem;
      }

      .funnel-step {
        width: 100%;
        background: #ffffff;
        border-radius: 16px;
        padding: 1.4rem 1.4rem;
        margin-bottom: 1rem;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(0, 0, 0, 0.08);
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.06);
      }

      .funnel-step-number {
        background: linear-gradient(135deg, #007bff, #00c4a7);
        color: white;
        font-size: 1rem;
        font-weight: 700;
        border-radius: 50%;
        width: 38px;
        height: 38px;
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 0 auto 10px auto;
      }

      .funnel-step-title {
        font-size: 1.05rem;
        font-weight: 600;
        margin-bottom: 6px;
        text-align: center;
        color: #111;
      }

      .funnel-step p {
        font-size: 0.95rem;
        color: #555;
        margin: 0;
        text-align: center;
      }

      .funnel-arrow {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
        align-self: center;
        font-size: 1.3rem;
        color: #9ca3af;
      }

      @media (max-width: 767.98px) {
        .funnel-flow {
          gap: 0.75rem;
        }
        .funnel-arrow {
          display: none;
        }
      }

      .funnel-image-wrapper img {
        border-radius: 20px;
        box-shadow: 0 10px 35px rgba(0, 0, 0, 0.15);
      }

      @media (min-width: 992px) {
        .funnel-flow {
          gap: 1rem;
        }
        .funnel-arrow {
          display: none !important;
        }
      }

      /* Pricing cards */
      #membership-plans {
        background: radial-gradient(circle at top, #eef2ff, #e5f3ff, #f5f7fb);
      }

      .pricing-card {
        position: relative;
        border-radius: 22px;
        background: rgba(255, 255, 255, 0.9);
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.15);
        padding: 3.5rem 1.8rem 1.8rem;
        text-align: center;
        overflow: visible;
        border: 1px solid rgba(148, 163, 184, 0.35);
        padding-top: 3.5rem;
      }

      .pricing-ribbon {
        position: absolute;
        top: 0;
        left: 50%;
        transform: translate(-50%, -40%);
        padding: 0.55rem 2.8rem;
        border-radius: 12px 12px 0 0;
        color: #fff;
        font-weight: 700;
        font-size: 1rem;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        background: linear-gradient(
            to bottom,
            rgba(255, 255, 255, 0.65),
            rgba(255, 255, 255, 0.15) 25%,
            rgba(0, 0, 0, 0.15) 75%
          ),
          var(--ribbon-color);
        background-blend-mode: overlay;
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.18),
          0 2px 3px rgba(255, 255, 255, 0.4) inset,
          0 -2px 4px rgba(0, 0, 0, 0.1) inset;
        z-index: 15;
      }

      .pricing-ribbon.basic {
        background: linear-gradient(135deg, #ec4899, #db2777);
      }
      .pricing-ribbon.full {
        background: linear-gradient(135deg, #0ea5e9, #2563eb);
      }
      .pricing-ribbon.marketplace {
        background: linear-gradient(135deg, #f97316, #ea580c);
      }

      .pricing-price {
        font-size: 2.4rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 0.2rem;
      }
      .pricing-price span {
        font-size: 0.95rem;
        color: #6b7280;
        font-weight: 500;
      }

      .pricing-subtext {
        font-size: 0.8rem;
        color: #6b7280;
        margin-bottom: 0.8rem;
      }

      .pricing-features {
        list-style: none;
        padding-left: 0;
        margin: 0 0 1rem 0;
        font-size: 0.9rem;
        text-align: left;
      }

      .pricing-features li {
        display: flex;
        align-items: flex-start;
        gap: 0.45rem;
        margin-bottom: 0.35rem;
        color: #374151;
      }

      /* Keep long feature text in one column */
.pricing-features li {
  display: flex;
  align-items: flex-start;
  gap: 0.45rem;
}

/* Wrapper for text so it uses all the width */
.pricing-features .feature-text {
  flex: 1;
}

/* Small note in parentheses */
.pricing-features .feature-note {
  font-weight: 400;
  font-size: 0.85em;
  color: #4b5563;
  margin-left: 0.25rem;
}

      
      .pricing-features i {
        margin-top: 2px;
      }

      .pricing-card.recommended {
        transform: translateY(-8px);
        border-width: 2px;
      }
      .pricing-card.recommended .pricing-price {
        color: #1d4ed8;
      }

      .pricing-card .btn {
        border-radius: 999px;
        font-weight: 600;
      }

      @media (max-width: 991.98px) {
        .pricing-card.recommended {
          transform: none;
        }
      }

      .ribbon-basic {
        --ribbon-color: #d83185;
      }

      .ribbon-standard {
        --ribbon-color: #1a7fd4;
      }

      .ribbon-premium {
        --ribbon-color: #d49a1a;
      }
      .navbar-nav .nav-item .nav-link.small {
  font-size: 0.8rem;
}

.join-ready-section {
  background-image: linear-gradient(
       rgba(0, 0, 0, 0.40),
      rgba(0, 0, 0, 0.40)
    ),
    url('images/bus_res.webp'); /* cambia por la imagen */
 background-repeat: no-repeat;
  background-size: cover;
  background-position: center center;
  background-attachment: fixed; /* Nice desktop parallax */
  padding: 140px 20px;
  color: #fff;
  text-align: center;
}

.join-ready-title {
  font-weight: 800;
  font-size: clamp(2rem, 6vw, 4rem);
  text-transform: uppercase;
  letter-spacing: 0.04em;
  margin: 0;
}


/* Mobile */
/* Mobile corrections */
@media (max-width: 991px) {
  .join-ready-section {
    background-attachment: scroll; /* fixes iOS bugs */
    padding: 110px 20px;
  }
}

    </style>
  </head>
  <body>
      <?php
include 'includes/gttranslator.php';
?>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-light navbar-crc fixed-top">
      <div class="container">
        <!-- LOGO -->
        <a class="navbar-brand d-flex align-items-center" href="index.php">
          <img src="images/Costa Ricacaribbean logo.png" alt="logo" />
        </a>

        <!-- Mobile Burger -->
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#crcNavbar"
          aria-controls="crcNavbar"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse" id="crcNavbar">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
            <li class="nav-item">
              <a class="nav-link pagescroll" href="index.php">Home</a>
            </li>

            <li class="nav-item">
              <a class="nav-link pagescroll" href="index.php#our-beaches"
                >Our Beaches</a
              >
            </li>

            <li class="nav-item">
              <a class="nav-link" href="activities.php">Things To Do</a>
            </li>
<li class="nav-item">
                  <a class="nav-link" href="restaurants.php">Restaurants</a>
               </li>
         
                               <li class="nav-item">
                  <a class="nav-link" href="https://costaricacaribbean.com/services.php?main_category_id=81">Hotels</a>
               </li>
         
                     <li class="nav-item">
              <a class="nav-link pagescroll" href="index.php#contactus">Contact Us</a>
            </li>

            <!-- Language toggle -->
            <li class="nav-item d-flex align-items-center ms-lg-3">
              <a href="unete.php" class="nav-link px-1 small">
                ES
              </a>
              <span class="text-muted">|</span>
              <a href="unete-en.php" class="nav-link px-1 small fw-semibold">
                EN
              </a>
            </li>

            <!-- Join button -->
            <li class="nav-item ms-lg-3">
                <a class="btn btn-primary btn-unete" href="#form-unete" >Join </a>
              <!-- adjust href to whatever you use for this EN page -->
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <!-- HERO SLIDER -->
    <section id="unete-slider" class="hero-slider">
      <div
        id="uneteCarousel"
        class="carousel slide"
        data-bs-ride="carousel"
      >
        <!-- Indicators -->
        <div class="carousel-indicators">
          <button
            type="button"
            data-bs-target="#uneteCarousel"
            data-bs-slide-to="0"
            class="active"
            aria-current="true"
            aria-label="Slide 1"
          ></button>
          <button
            type="button"
            data-bs-target="#uneteCarousel"
            data-bs-slide-to="1"
            aria-label="Slide 2"
          ></button>
          <button
            type="button"
            data-bs-target="#uneteCarousel"
            data-bs-slide-to="2"
            aria-label="Slide 3"
          ></button>
        </div>

        <div class="carousel-inner">
          <!-- SLIDE 1 -->
          <div class="carousel-item active hero-slide hero-slide-1">
            <div class="hero-overlay"></div>
            <div class="container h-100">
              <div class="row align-items-center h-100">
                <div class="col-lg-7">
                  <div class="hero-content">
                    <h1>Join the activities network of the Caribbean</h1>
                    <p>
                      If you offer tours, activities or services on the Costa
                      Rican Caribbean coast,
                      <strong>CostaRicaCaribbean.com</strong> helps you get more
                      bookings and visibility.
                    </p>
                    <div class="hero-buttons">
                      <a href="#problema" class="btn btn-light me-2">
                        See how it works
                      </a>
                      <a href="#form-unete" class="btn btn-outline-light">
                        I want to become a partner
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- SLIDE 2 -->
          <div class="carousel-item hero-slide hero-slide-2">
            <div class="hero-overlay"></div>
            <div class="container h-100">
              <div class="row align-items-center h-100">
                <div class="col-lg-7">
                  <div class="hero-content">
                    <h2>More bookings, less hassle</h2>
                    <p>
                      We take care of the marketing, website and attracting
                      tourists. You focus on delivering amazing experiences.
                    </p>
                    <div class="hero-badges">
                      <span class="badge bg-light text-dark me-2 mb-2">
                        No setup fees
                      </span>
                      <span class="badge bg-light text-dark me-2 mb-2">
                        Clear commissions
                      </span>
                      <span class="badge bg-light text-dark mb-2">
                        Local support
                      </span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- SLIDE 3 -->
          <div class="carousel-item hero-slide hero-slide-3">
            <div class="hero-overlay"></div>
            <div class="container h-100">
              <div class="row align-items-center h-100">
                <div class="col-lg-7">
                  <div class="hero-content">
                    <h2>Perfect for tours, restaurants and services</h2>
                    <p>
                      Activities, transportation, surf lessons, restaurants,
                      wellness and more. If you help tourists, there’s a place
                      for you here.
                    </p>
                    <div class="hero-buttons">
                      <a href="#solucion" class="btn btn-light me-2">
                        Benefits for partners
                      </a>
                      <a href="#form-unete" class="btn btn-outline-light">
                        Send my information
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Controls -->
        <button
          class="carousel-control-prev"
          type="button"
          data-bs-target="#uneteCarousel"
          data-bs-slide="prev"
        >
          <span
            class="carousel-control-prev-icon"
            aria-hidden="true"
          ></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button
          class="carousel-control-next"
          type="button"
          data-bs-target="#uneteCarousel"
          data-bs-slide="next"
        >
          <span
            class="carousel-control-next-icon"
            aria-hidden="true"
          ></span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>
    </section>

    <!-- PROBLEM SECTION -->
    <section id="problema" class="py-5 saas-section">
      <div class="container">
        <div class="row g-4 align-items-center">
          <!-- LEFT: problem copy -->
          <div class="col-lg-6">
            <div class="saas-eyebrow-badge">
              <i class="fa-solid fa-triangle-exclamation"></i>
              The problem in the South Caribbean
            </div>

            <h2 class="section-title mb-2">
              Your business loses money every day if you’re not using real
              digital tools.
            </h2>

            <p class="section-subtitle mb-3">
              It’s not enough to have an Instagram profile or an abandoned
              Google listing. Tourists make fast decisions from their phone and
              compare who looks more professional, trustworthy and easy to
              contact.
            </p>

            <ul class="saas-bullet-list mb-3">
              <li>
                <span class="saas-bullet-icon">
                  <i class="fa-solid fa-xmark"></i>
                </span>
                Depending on word-of-mouth and “lucky” walk-ins during high
                season.
              </li>
              <li>
                <span class="saas-bullet-icon">
                  <i class="fa-solid fa-xmark"></i>
                </span>
                Outdated Google or social profiles, with no clear hours or good
                content.
              </li>
              <li>
                <span class="saas-bullet-icon">
                  <i class="fa-solid fa-xmark"></i>
                </span>
                Tourists end up booking with a competitor because they look more
                organized online.
              </li>
            </ul>

            <p class="small text-muted mb-3">
              The problem isn’t that there are no tourists in the South
              Caribbean. The problem is there’s no platform putting your
              business in front of them, with the right information, at the
              right moment.
            </p>

            <a href="#solucion" class="btn btn-primary btn-sm">
              See how CostaRicaCaribbean.com helps you
            </a>
          </div>

          <!-- RIGHT: phone mockup -->
          <div class="col-lg-6">
            <div class="phone-mockup-wrapper">
              <div class="phone-mockup">
                <div class="phone-inner">
                  <div class="phone-status-bar"></div>
                  <img
                    src="images/pin_restaurant_logo.webp"
                    alt="Business view on CostaRicaCaribbean.com"
                  />
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- SOLUTION SECTION -->
    <section id="solucion" class="py-5 solution-section">
      <div class="container">
        <div class="row mb-4 text-center">
          <div class="col-lg-8 mx-auto">
            <div class="section-label mb-1">The solution</div>
            <h2 class="section-title mb-2">
              A platform built so tourists can find you and book easily.
            </h2>
            <p class="section-subtitle">
              <strong>CostaRicaCaribbean.com</strong> organizes restaurants,
              tours and services by beach, experience type and budget, with
              100% focus on the South Caribbean. Your business stops depending
              on luck and starts working with constant visibility.
            </p>
          </div>
        </div>

        <div class="row g-4">
          <!-- Card 1 -->
          <div class="col-md-4">
            <div class="solution-card">
              <div class="solution-icon">
                <i class="fa-solid fa-location-dot"></i>
              </div>
              <h5>Professional presence by beach</h5>
              <p>
                Complete profile with photos, map, opening hours and direct
                contact buttons.
              </p>
              <ul>
                <li>Listings by beach (Manzanillo, PV, Cocles, etc.)</li>
                <li>Photos that actually sell your experience</li>
                <li>Clear information in Spanish and English</li>
              </ul>
            </div>
          </div>

          <!-- Card 2 -->
          <div class="col-md-4">
            <div class="solution-card">
              <div class="solution-icon">
                <i class="fa-solid fa-mobile-screen-button"></i>
              </div>
              <h5>Optimized for mobile</h5>
              <p>
                Most decisions are made from the phone. Your business looks good
                where it matters.
              </p>
              <ul>
                <li>Design made for mobile browsing</li>
                <li>One-tap WhatsApp button</li>
                <li>Links to Google Maps and social media</li>
              </ul>
            </div>
          </div>

          <!-- Card 3 -->
          <div class="col-md-4">
            <div class="solution-card">
              <div class="solution-icon">
                <i class="fa-solid fa-chart-line"></i>
              </div>
              <h5>Traffic ready to book</h5>
              <p>
                We work content, maps and hotel agreements to send you tourists
                that already want to do something.
              </p>
              <ul>
                <li>Recommendations from hotels and cabins</li>
                <li>Maps with QR code to your profile</li>
                <li>Blog and “Things to do” bringing organic traffic</li>
              </ul>
            </div>
          </div>
        </div>

        <p class="text-center mt-4 solution-tagline">
          <strong>Result:</strong> more people find you, message you and walk
          through your door because your digital presence works for you every
          single day.
        </p>
      </div>
    </section>

    <!-- CUSTOMER FUNNEL -->
    <section id="flujo-clientes" class="py-5 funnel-section">
      <div class="funnel-section-title text-center mb-4">
        <div class="funnel-badge">
          <i class="fa-solid fa-route"></i>
          How tourists get from CostaRicaCaribbean.com to your business
        </div>
      </div>
      <div class="container">
        <div class="row g-4 align-items-center">
          <!-- LEFT IMAGE -->
          <div class="col-lg-5">
            <div class="funnel-image-wrapper" style="padding: 20px">
              <img
                src="images/beach_celphone_map.png"
                alt="Customer funnel image"
                class="img-fluid rounded shadow"
              />
            </div>
          </div>

          <!-- RIGHT FUNNEL CONTENT -->
          <div class="col-lg-7">
            <h2 class="section-title mb-2">
              From the sign to your WhatsApp: the customer journey in 4 steps.
            </h2>

            <p class="funnel-subtitle mb-4">
              This is how a tourist goes from seeing CostaRicaCaribbean.com in
              the Caribbean to sending you a message to book or ask for
              information.
            </p>

            <div class="funnel-flow flex-column">
              <!-- Step 1 -->
              <div class="funnel-step w-100">
                <div class="funnel-step-number">1</div>
                <div class="funnel-step-title">They see the brand in the Caribbean</div>
                <p>
                  They discover <strong>CostaRicaCaribbean.com</strong> on
                  street signs, hotel maps, brochures, tour desks and digital
                  ads.
                </p>
              </div>

              <!-- Step 2 -->
              <div class="funnel-step w-100">
                <div class="funnel-step-number">2</div>
                <div class="funnel-step-title">
                  They scan the QR code or go to the site
                </div>
                <p>
                  With one tap or QR scan they land on the site and choose a
                  <strong>beach</strong> and
                  <strong>category</strong>.
                </p>
              </div>

              <!-- Step 3 -->
              <div class="funnel-step w-100">
                <div class="funnel-step-number">3</div>
                <div class="funnel-step-title">They find your business</div>
                <p>
                  They see your professional profile with photos, map, opening
                  hours and menu or services.
                </p>
              </div>

              <!-- Step 4 -->
              <div class="funnel-step w-100">
                <div class="funnel-step-number">4</div>
                <div class="funnel-step-title">They write to you or book</div>
                <p>
                  They click your <strong>WhatsApp</strong> or the booking
                  button and you receive the message directly.
                </p>
              </div>
            </div>

            <div class="mt-4">
              <a href="#form-unete" class="btn btn-primary btn-sm">
                I want my business in that journey
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- MEMBERSHIP PLANS -->
    <section id="membership-plans" class="py-5">
      <div class="container">
        <!-- Section Header -->
        <div class="text-center mb-5">
          <h2 class="fw-bold mb-2">Membership Plans</h2>
          <p class="text-muted mb-1">
            Choose how you want your business to appear on
            <strong>CostaRicaCaribbean.com</strong>
          </p>
          <p class="text-muted small mb-0">
            <span class="fw-semibold">
              Grow your visibility in the South Caribbean
            </span>
            — restaurants, tours and services in one powerful platform.
          </p>
          <p class="text-muted small">
            Paid plans start with <strong>1 free month, no commitment.</strong>
          </p>
        </div>
<div class="alert alert-warning text-center mb-4">
  🎉 Launch Offer: First 20 businesses get the Full Profile plan for <strong>₡15,000/month</strong> with <strong>3 months included</strong>.
</div>
        <div class="row g-4 justify-content-center">
          <!-- BASIC -->
          <div class="col-md-6 col-lg-4">
            <div class="pricing-card h-100">
              <div class="pricing-ribbon ribbon-basic">Basic</div>

              <h5 class="fw-bold mb-1 mt-2">Basic Plan</h5>
              <p class="text-muted small mb-2">
                Listing + direct WhatsApp
              </p>

              <div class="pricing-price">
                ₡12,000 <span>/ month</span>
              </div>
              <div class="pricing-subtext text-success fw-semibold">
                First month free
              </div>

         <ul class="pricing-features mb-3">

  <li>
    <i class="fa-solid fa-check text-success"></i>
    <div class="feature-text">
      1 activity included in your category
    </div>
  </li>

  <li>
    <i class="fa-solid fa-check text-success"></i>
    <div class="feature-text">
      Add extra activities for <strong>₡2,500/month</strong> each
    </div>
  </li>

  <li>
    <i class="fa-solid fa-check text-success"></i>
    <div class="feature-text">
      1–2 photos of your business
    </div>
  </li>

  <li>
    <i class="fa-solid fa-check text-success"></i>
    <div class="feature-text">
      Short description of your tour or service
    </div>
  </li>

  <li>
    <i class="fa-solid fa-check text-success"></i>
    <div class="feature-text">
      Link to Google Maps
    </div>
  </li>

  <li>
    <i class="fa-solid fa-check text-success"></i>
    <div class="feature-text">
      <strong>Direct WhatsApp</strong> button
    </div>
  </li>

  <li>
    <i class="fa-solid fa-check text-success"></i>
    <div class="feature-text">
      Presence on the corresponding beach page
    </div>
  </li>

</ul>


              <div class="mt-3">
                <!-- WhatsApp direct -->
                <a
                  href="https://wa.me/50688902444?text=Hi!%20I%20want%20to%20join%20the%20Basic%20Plan%20on%20CostaRicaCaribbean.com"
                  target="_blank"
                  class="btn btn-success w-100 mb-2"
                >
                  Chat on WhatsApp now
                </a>

                <!-- Form -->
           <a href="unete-en.php?plan=Basic+Plan#form-unete"
   class="btn btn-outline-primary w-100">
  Send my information
</a>
              </div>
            </div>
          </div>

<!-- FULL PROFILE (RECOMMENDED) -->
<div class="col-md-6 col-lg-4">
  <div class="pricing-card h-100 recommended">
    <div class="pricing-ribbon full">Full Profile</div>


    <h5 class="fw-bold mb-1 mt-2">Full Profile</h5>
    <p class="text-muted small mb-2">
      Greater visibility + better customers
    </p>

    <!-- MAIN LAUNCH PRICE: FOUNDING PARTNER -->
    <div class="founder-badge bg-warning text-dark rounded px-2 py-1 d-inline-flex align-items-center mb-2">
      <i class="fa-solid fa-crown me-2"></i>
      <strong>Founding Partner Offer</strong>
    </div>

    <div class="pricing-price">
      ₡15,000 <span>/ month</span>
    </div>

    <div class="pricing-subtext text-success fw-semibold mb-1">
      Launch offer: 2 months included
    </div>

    <p class="text-muted small mb-1">
      Normal price: <strong>₡20,000 / month</strong> with 1 month free,
      after the first 20 Founding Partners.
    </p>
    <p class="text-muted small mb-3">
      Only <strong>20 businesses</strong> qualify as Founding Partners and lock this price for 2 years.
    </p>
<p class="text-center small text-muted">
  Founding Partner spots: <strong>6/30 reserved</strong>
</p>
    <hr class="my-2" />

<ul class="pricing-features mb-3">
  <li>
    <i class="fa-solid fa-check text-success"></i>
    Everything in the Basic Plan
  </li>
  <li>
    <i class="fa-solid fa-check text-success"></i>
    Full profile page with up to <strong>10 photos</strong>
  </li>
  <li>
    <i class="fa-solid fa-check text-success"></i>
    Detailed menu or gallery (ideal for restaurants and tours)
  </li>
  <li>
  <i class="fa-solid fa-check text-success"></i>
  Hours, phone, WhatsApp, social media, and website in one place
</li>

<li>
  <i class="fa-solid fa-check text-success"></i>
  <div class="feature-text">
    Up to <strong>4 different activities</strong> listed under your business
    <span class="feature-note">(your own tours &amp; activities only)</span>
  </div>
</li>
 <li>
  <i class="fa-solid fa-check text-success"></i>
  <div class="feature-text">
    <strong>Booking form + direct WhatsApp</strong>
    <span class="feature-note">(tours &amp; activities only)</span>
  </div>
</li>

  <li>
    <i class="fa-solid fa-star text-success"></i>
    <strong>Featured placement / priority in the category</strong>
  </li>
<li>
  <i class="fa-solid fa-share-nodes text-success"></i>
  <div class="feature-text">
    <strong>Weekly social media mentions + reposts</strong>
    on CostaRicaCaribbean channels
    <span class="feature-note">(according to editorial calendar)</span>
  </div>
</li>

  <li>
    <i class="fa-solid fa-chart-line text-success"></i>
    Click statistics to WhatsApp
  </li>
  <li>
    <i class="fa-solid fa-pen-nib text-success"></i>
    Mention in the blog or “Things to do” (at least once a year)
  </li>
</ul>

    <div class="mt-3">
      <!-- WhatsApp direct -->
      <a
        href="https://wa.me/50688902444?text=Hi!%20I%20am%20interested%20in%20the%20Founding%20Partner%20Full%20Profile%20Plan%20on%20CostaRicaCaribbean.com"
        target="_blank"
        class="btn btn-success w-100 mb-2"
      >
        Become a Founding Partner
      </a>

      <!-- Form -->
      <a href="unete-en.php?plan=Full+Profile#form-unete"
         class="btn btn-primary w-100">
        Send my information
      </a>
    </div>
  </div>
</div>


          <!-- MARKETPLACE -->
          <div class="col-md-6 col-lg-4">
            <div class="pricing-card h-100">
              <div class="pricing-ribbon marketplace">Marketplace</div>

              <h5 class="fw-bold mb-1 mt-2">Marketplace</h5>
              <p class="text-muted small mb-2">
                No monthly fee + commission per booking
              </p>

              <div class="pricing-price text-success">
                ₡0 <span>/ month</span>
              </div>
              <div class="pricing-subtext">
                + 15–20% per confirmed booking
              </div>

  <ul class="pricing-features mb-3">
<li>
  <i class="fa-solid fa-check text-success"></i>
  <div class="feature-text">
    <strong>Custom booking form</strong> for your tour or activity
    <span class="feature-note">(tours &amp; activities only)</span>
  </div>
</li>

  <li>
    <i class="fa-solid fa-check text-success"></i>
    Handling of payments and confirmations (depending on integration)
  </li>
<li>
  <i class="fa-solid fa-check text-success"></i>
  <div class="feature-text">
    Notifications via <strong>WhatsApp and email</strong>
    when you get a booking
  </div>
</li>

  <li>
    <i class="fa-solid fa-check text-success"></i>
    Appears above basic listings
  </li>
  <li>
    <i class="fa-solid fa-check text-success"></i>
    Access to a dashboard with list of bookings and customer data
  </li>
  <li>
    <i class="fa-solid fa-check text-success"></i>
    No risk: you only pay when you sell
  </li>
</ul>


              <div class="mt-3">
                <!-- WhatsApp direct -->
                <a
                  href="https://wa.me/50688902444?text=Hi!%20I%20want%20to%20join%20the%20Marketplace%20on%20CostaRicaCaribbean.com"
                  target="_blank"
                  class="btn btn-success w-100 mb-2"
                >
                  Chat on WhatsApp now
                </a>

                <!-- Form -->
       <a href="unete-en.php?plan=Marketplace#form-unete"
   class="btn btn-outline-success w-100">
  Send my information
</a>

              </div>
            </div>
          </div>
        </div>

        <div class="mt-4 text-center small text-muted">
          *Prices may vary depending on business type, location and level of
          exposure.
        </div>
      </div>
    </section>
<section class="join-ready-section d-flex align-items-center justify-content-center">
  <div class="container">
    <h2 class="join-ready-title">
      ARE YOU READY TO JOIN OUR TEAM?
    </h2>
  </div>
</section>

<!-- ============================= -->
<!-- PARTNER FORM (SAME PAGE)     -->
<!-- ============================= -->
<section id="form-unete" class="py-5" style="background:#f5f7fb;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="join-card bg-white rounded-4 shadow-lg p-4 p-md-5">

          <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-3"
               style="background:#e0f2fe;color:#0369a1;font-size:0.78rem;font-weight:600;letter-spacing:0.08em;text-transform:uppercase;">
            <i class="fa-solid fa-handshake-angle"></i>
            Partner form
          </div>

          <h2 class="fw-bold mb-2">
            Send us your business information
          </h2>
          <p class="text-muted mb-4">
            Fill out this form and we will contact you to activate your profile on CostaRicaCaribbean.com.
          </p>

          <form action="procesar_unete.php" method="post">
            <div class="mb-3">
              <label class="form-label fw-semibold">
                Business name <span class="text-danger">*</span>
              </label>
              <input type="text" name="business_name" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold">
                Contact name <span class="text-danger">*</span>
              </label>
              <input type="text" name="contact_name" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold">
                WhatsApp <span class="text-danger">*</span>
              </label>
              <input type="tel" name="whatsapp" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold">Email</label>
              <input type="email" name="email" class="form-control">
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold">Beach where your business is</label>
              <input type="text"
                     name="beach"
                     class="form-control"
                     placeholder="Example: Manzanillo, Puerto Viejo, Cocles">
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold">Business type</label>
              <select name="business_type" class="form-select">
                <option value="">Select an option</option>
                <option>Restaurant</option>
                <option>Tour / Activity</option>
                <option>Service</option>
                <option>Accommodation</option>
                <option>Other</option>
              </select>
            </div>

<div class="mb-3">
  <label class="form-label fw-semibold">Selected plan</label>
  <input type="text"
         name="plan"
         class="form-control"
         value="<?php echo $plan; ?>"
         readonly>

  <div class="form-text mt-1">
    Want to change? <a href="#membership-plans">View plans</a>
  </div>
</div>


            <div class="mb-3">
              <label class="form-label fw-semibold">Comments or details</label>
              <textarea name="message"
                        class="form-control"
                        rows="3"
                        placeholder="Briefly tell us what you offer and what you need."></textarea>
            </div>

            <div class="form-check mb-3">
              <input
                class="form-check-input"
                type="checkbox"
                id="freeMonth"
                name="free_month"
                checked
              />
              <label class="form-check-label" for="freeMonth">
                I want to take advantage of the
                <strong>first free month</strong> on my paid plan.
              </label>
            </div>

             <div class="mb-3">
  <div class="g-recaptcha" data-sitekey="6LdkTZErAAAAAAbOGXt-8JbkFCIEPAfqTTEq_vde"></div>
</div>

<div class="d-flex justify-content-between flex-wrap gap-2">
  <a href="#membership-plans" class="btn btn-outline-secondary">← View plans</a>
  <button type="submit" class="btn btn-primary">Send request</button>
</div>
          </form>

        </div>
      </div>
    </div>
  </div>
</section>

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


    <!-- Floating WhatsApp Button -->
    <a
      href="https://wa.me/50688902444"
      class="whatsapp-float"
      target="_blank"
      aria-label="Chat on WhatsApp"
    >
      <i class="fa-brands fa-whatsapp"></i>
    </a>


    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>

  </body>
</html>
