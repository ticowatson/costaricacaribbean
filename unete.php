<?php
if (isset($_GET['plan']) && $_GET['plan'] !== '') {
    $plan = htmlspecialchars($_GET['plan'], ENT_QUOTES, 'UTF-8');
} else {
    // Default recomendado
    $plan = 'Perfil Completo (Recomendado)';
}
?>
<!DOCTYPE html>
<html>
  <head>


     <meta charset="UTF-8" />
  <title>Únete | CostaRicaCaribbean.com</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <!-- Bootstrap (solo para esta página) -->
  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" />
  <!-- Icons -->
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />


        <style>
            body{
                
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
    max-height: 75px;      /* perfect standard navbar size */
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

/* Botón Únete */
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

/* Reemplaza estas imágenes con las tuyas */
.hero-slide-1 {
  background-image: url('images/computadora_playa.webp');
}
.hero-slide-2 {
  background-image: url('images/rservaciones.webp');
}
.hero-slide-3 {
  background-image: url('images/playapp.webp');
  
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

/* Indicadores un poco más grandes */
.hero-slider .carousel-indicators [data-bs-target] {
  width: 10px;
  height: 10px;
  border-radius: 50%;
}

/* Responsive tweaks */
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
/* Sección Cómo funciona */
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
/* ==== PROBLEMA / RIESGO DIGITAL ==== */
/* ==== PROBLEMA / RIESGO DIGITAL ==== */
.problem-section {
  background: #f5f7fb;            /* same vibe as the rest of the site */
  color: #0f172a;
}



/* Tarjetas de pasos */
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

/* Galería de screenshots */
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
  grid-template-rows: masonry; /* no todos los navegadores, pero ayuda */
  gap: 0.6rem;
}

/* Imagen principal más grande */
.screens-grid .screen-item.main {
  grid-column: span 2;
  grid-row: span 2;
}

/* Imagen tipo paisaje */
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

/* Hover */
.screen-item:hover img {
  transform: scale(1.05);
  opacity: 0.9;
}

.screen-item:hover .screen-overlay {
  opacity: 1;
}

/* Responsive */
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
   /* ===== FOOTER (as you had it) ===== */
    .footer {
      background: #000;
      border-top: 3px solid #00d68f;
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
    .footer-section a:hover { color: #00d68f; }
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
    .fb:hover { background: #1877F2; color: #fff; box-shadow: 0 0 12px #1877F2; }
    .ig:hover { background: #E4405F; color: #fff; box-shadow: 0 0 12px #E4405F; }
    .wa:hover { background: #25D366; color: #fff; box-shadow: 0 0 12px #25D366; }
    .legal {
      font-size: 0.9rem;
      color: #aaa;
    }
    .legal a {
      color: #00d68f;
      text-decoration: none;
    }
    .legal a:hover { text-decoration: underline; }
    @media (max-width: 768px) {
      .social-icon { width: 40px; height: 40px; font-size: 1.2rem; }
    }

    /* whatsapp float */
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
    /* === FINAL OVERRIDES FOR PROBLEM SECTION TEXT === */

/* ========= B2B SaaS LANDING SECTIONS ========= */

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

/* Problem bullets */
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

/* Phone mockup */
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

/* Solution cards */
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

/* How it works – steps */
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
/* ========= CUSTOMER FUNNEL SECTION ========= */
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
  box-shadow: 0 2px 8px rgba(0,0,0,0.04);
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

/* Make funnel steps full-width and clean */
/* Make funnel steps centered */
.funnel-step {
  width: 100%;
  background: #ffffff;
  border-radius: 16px;
  padding: 1.4rem 1.4rem;
  margin-bottom: 1rem;

  text-align: center;            /* CENTER ALL TEXT */
  display: flex;
  flex-direction: column;
  align-items: center;           /* CENTER CHILDREN */
  justify-content: center;

  border: 1px solid rgba(0,0,0,0.08);
  box-shadow: 0 4px 14px rgba(0,0,0,0.06);
}

/* Make the number more modern and aligned */
/* Number circle centered */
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

  margin: 0 auto 10px auto;     /* CENTER CIRCLE */
}
/* Title inside each card */
/* Subtitle/Title centered */
.funnel-step-title {
  font-size: 1.05rem;
  font-weight: 600;
  margin-bottom: 6px;
  text-align: center;            /* ensure centered */
  color: #111;
}

/* Paragraph centered */
.funnel-step p {
  font-size: 0.95rem;
  color: #555;
  margin: 0;
  text-align: center;            /* center on old browsers */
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
    display: none; /* en móvil que se vean solo las tarjetas */
  }
}
/* Image wrapper */
.funnel-image-wrapper img {
  border-radius: 20px;
  box-shadow: 0 10px 35px rgba(0,0,0,0.15);
}

/* In 2-column mode, hide arrows */
@media (min-width: 992px) {
  .funnel-flow {
    gap: 1rem;
  }
  .funnel-arrow {
    display: none !important;
  }
}
/* ====== PRICING CARDS (UNETE) ====== */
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
    padding-top: 3.5rem; /* creates space so ribbon doesn’t overlap text */
}

/* Top colored tab like the image */
/* ===== BEAUTIFUL 3D RIBBON (LIKE EXAMPLE) ===== */
.pricing-ribbon {
  position: absolute;
  top: 0;
  left: 50%;
  transform: translate(-50%, -40%);
  padding: 0.55rem 2.8rem;

  /* Rounded top corners like example */
  border-radius: 12px 12px 0 0;

  /* Text */
  color: #fff;
  font-weight: 700;
  font-size: 1rem;
  text-transform: uppercase;
  letter-spacing: 0.03em;

  /* Glossy 3D effect */
  background: linear-gradient(
    to bottom,
    rgba(255, 255, 255, 0.65),
    rgba(255, 255, 255, 0.15) 25%,
    rgba(0, 0, 0, 0.15) 75%
  ), var(--ribbon-color);

  background-blend-mode: overlay;

  /* Shadow like example */
  box-shadow: 
      0 6px 12px rgba(0,0,0,0.18),
      0 2px 3px rgba(255,255,255,0.4) inset,
      0 -2px 4px rgba(0,0,0,0.1) inset;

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

/* Price area */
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

/* Small label under price */
.pricing-subtext {
  font-size: 0.8rem;
  color: #6b7280;
  margin-bottom: 0.8rem;
}

/* Perks list */
/* RESET list layout */
.pricing-features {
  list-style: none;
  padding-left: 0;
  margin: 0 0 1rem 0;
}

/* EACH LI behaves like US version */
.pricing-features li {
  font-size: 0.9rem;
  line-height: 1.45;
  color: #374151;
  margin-bottom: 0.6rem;
  padding-left: 1.6rem;
  text-align: left;               /* 👈 Forzado a izquierda */
}

/* ICON positioned over text */
.pricing-features li i {
  position: absolute;
  margin-left: -1.6rem;
  margin-top: 0.1rem;
}

/* Strong text consistent */
.pricing-features li strong {
  font-weight: 600;
}



.feature-note {
  display: block;
  font-size: 0.82rem;
  color: #6b7280; /* gris bonito */
  margin-left: 1.4rem; /* alinea icono */
}

/* Hace que el texto ocupe todo el ancho disponible y no intente
   comportarse como “columnas raras” */
.pricing-features li > span {
  flex: 1;
}

/* Opcional: nota en paréntesis un poco más pequeña */
.pricing-features li small {
  font-size: 0.85em;
}

.pricing-features i {
  margin-top: 2px;
}

/* Recommended middle card “pop” */
.pricing-card.recommended {
  transform: translateY(-8px);
  border-width: 2px;
}
.pricing-card.recommended .pricing-price {
  color: #1d4ed8;
}

/* Buttons */
.pricing-card .btn {
  border-radius: 999px;
  font-weight: 600;
}

/* Responsive tweak */
@media (max-width: 991.98px) {
  .pricing-card.recommended {
    transform: none;
  }
}
.ribbon-basic {
  --ribbon-color: #d83185; /* pink */
}

.ribbon-standard {
  --ribbon-color: #1a7fd4; /* blue */
}

.ribbon-premium {
  --ribbon-color: #d49a1a; /* gold */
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
 <!-- NAVBAR -->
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
     <!-- HERO SLIDER ÚNETE -->
<section id="unete-slider" class="hero-slider">
  <div id="uneteCarousel" class="carousel slide" data-bs-ride="carousel">
    
    <!-- Indicadores -->
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#uneteCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
      <button type="button" data-bs-target="#uneteCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
      <button type="button" data-bs-target="#uneteCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
    </div>

    <div class="carousel-inner">

      <!-- SLIDE 1 -->
      <div class="carousel-item active hero-slide hero-slide-1">
        <div class="hero-overlay"></div>
        <div class="container h-100">
          <div class="row align-items-center h-100">
            <div class="col-lg-7">
              <div class="hero-content">
                <h1>Únete a la red de actividades del Caribe</h1>
                <p>
                  Si tienes tours, actividades o servicios en la Costa Caribe de Costa Rica,
                  CostaRicaCaribbean.com te ayuda a conseguir más reservas y visibilidad.
                </p>
                <div class="hero-buttons">
                  <a href="#como-funciona" class="btn btn-light me-2">
                    Ver cómo funciona
                  </a>
                  <a href="#form-unete" class="btn btn-outline-light">
                    Quiero ser socio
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
                <h2>Más reservas, menos complicaciones</h2>
                <p>
                  Nosotros nos encargamos del marketing, del sitio web y de atraer turistas.
                  Tú te enfocas en brindar experiencias increíbles.
                </p>
                <div class="hero-badges">
                  <span class="badge bg-light text-dark me-2 mb-2">Sin costo de inicio</span>
                  <span class="badge bg-light text-dark me-2 mb-2">Comisiones claras</span>
                  <span class="badge bg-light text-dark mb-2">Soporte local</span>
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
                <h2>Ideal para tours, restaurantes y servicios</h2>
                <p>
                  Actividades, transporte, clases de surf, restaurantes, wellness y más.
                  Si ayudas a turistas, aquí tienes tu espacio.
                </p>
                <div class="hero-buttons">
                  <a href="#beneficios" class="btn btn-light me-2">
                    Beneficios para socios
                  </a>
                  <a href="#form-unete" class="btn btn-outline-light">
                    Enviar mi información
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>

    <!-- Controles -->
    <button class="carousel-control-prev" type="button" data-bs-target="#uneteCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Anterior</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#uneteCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Siguiente</span>
    </button>
  </div>
</section>
 <section id="problema" class="py-5 saas-section">
  <div class="container">
    <div class="row g-4 align-items-center">
      
      <!-- LEFT: problem copy -->
      <div class="col-lg-6">
        <div class="saas-eyebrow-badge">
          <i class="fa-solid fa-triangle-exclamation"></i>
          El problema en el Caribe Sur
        </div>

        <h2 class="section-title mb-2">
          Tu negocio pierde cada día si no usa herramientas digitales de verdad.
        </h2>

        <p class="section-subtitle mb-3">
          No basta con tener un perfil en Instagram o un “Google My Business” olvidado.
          Los turistas toman decisiones rápidas desde el celular y comparan quién se ve
          más profesional, confiable y fácil de contactar.
        </p>

        <ul class="saas-bullet-list mb-3">
          <li>
            <span class="saas-bullet-icon">
              <i class="fa-solid fa-xmark"></i>
            </span>
            Dependencia de boca a boca y clientes que llegan “de suerte” en temporada alta.
          </li>
          <li>
            <span class="saas-bullet-icon">
              <i class="fa-solid fa-xmark"></i>
            </span>
            Perfiles desactualizados en Google o redes, sin horarios claros ni buen contenido.
          </li>
          <li>
            <span class="saas-bullet-icon">
              <i class="fa-solid fa-xmark"></i>
            </span>
            Turistas que terminan reservando con la competencia porque se ve más organizada online.
          </li>
        </ul>

        <p class="small text-muted mb-3">
          No es que falten turistas en el Caribe Sur. Lo que falta es una plataforma que
          ponga tu negocio frente a ellos, con la información correcta, en el momento correcto.
        </p>

        <a href="#solucion" class="btn btn-primary btn-sm">
          Ver cómo CostaRicaCaribbean.com te ayuda
        </a>
      </div>

      <!-- RIGHT: phone mockup -->
      <div class="col-lg-6">
        <div class="phone-mockup-wrapper">
          <div class="phone-mockup">
            <div class="phone-inner">
              <div class="phone-status-bar"></div>
              <!-- Usa aquí un screenshot real de tu web/app -->
         
              <img src="images/pin_restaurant_logo.webp"
                   alt="Vista de negocio en CostaRicaCaribbean.com">
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>
<section id="solucion" class="py-5 solution-section">
  <div class="container">
    <div class="row mb-4 text-center">
      <div class="col-lg-8 mx-auto">
        <div class="section-label mb-1">La solución</div>
        <h2 class="section-title mb-2">
          Una plataforma pensada para que los turistas te encuentren y reserven fácil.
        </h2>
        <p class="section-subtitle">
          CostaRicaCaribbean.com organiza restaurantes, tours y servicios por playa, tipo de experiencia
          y presupuesto, con foco 100% en el Caribe Sur. Tu negocio deja de depender de la suerte y
          empieza a trabajar con visibilidad constante.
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
          <h5>Presencia profesional por playa</h5>
          <p>
            Perfil completo de tu negocio, fotos, mapa, horarios y botones de contacto directo.
          </p>
          <ul>
            <li>Listados por playa (Manzanillo, PV, Cocles, etc.)</li>
            <li>Fotos que realmente venden tu experiencia</li>
            <li>Información clara en español e inglés</li>
          </ul>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-md-4">
        <div class="solution-card">
          <div class="solution-icon">
            <i class="fa-solid fa-mobile-screen-button"></i>
          </div>
          <h5>Optimizado para el celular</h5>
          <p>
            La mayoría de las decisiones se toman desde el teléfono. Tu negocio se ve bien donde importa.
          </p>
          <ul>
            <li>Diseño pensado para móviles</li>
            <li>Botón de WhatsApp a un toque</li>
            <li>Enlaces a Google Maps y redes</li>
          </ul>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-md-4">
        <div class="solution-card">
          <div class="solution-icon">
            <i class="fa-solid fa-chart-line"></i>
          </div>
          <h5>Tráfico que llega listo para reservar</h5>
          <p>
            Trabajamos contenido, mapas y acuerdos con hoteles para enviarte turistas que ya quieren hacer algo.
          </p>
          <ul>
            <li>Recomendaciones desde hoteles y cabinas</li>
            <li>Mapas con código QR hacia tu perfil</li>
            <li>Blog y “Things to do” trayendo tráfico orgánico</li>
          </ul>
        </div>
      </div>
    </div>

    <p class="text-center mt-4 solution-tagline">
      <strong>Resultado:</strong> más personas te encuentran, te escriben y llegan a tu puerta
      porque tu presencia digital trabaja por ti todos los días.
    </p>
  </div>
</section>

    <section id="flujo-clientes" class="py-5 funnel-section">
       <div class="funnel-section-title text-center mb-4">
  <div class="funnel-badge">
    <i class="fa-solid fa-route"></i>
    Cómo llegan los turistas hasta tu negocio
  </div>
</div> 
  <div class="container">
    <div class="row g-4 align-items-center">

      <!-- LEFT IMAGE -->
      <div class="col-lg-5">
       <div class="funnel-image-wrapper" style="padding: 20px;">
          <img src="images/beach_celphone_map.png" alt="Customer funnel image" class="img-fluid rounded shadow">
        </div>
      </div>
  
      <!-- RIGHT FUNNEL CONTENT -->
      <div class="col-lg-7">
    

        <h2 class="section-title mb-2">
          Del anuncio al WhatsApp: el recorrido del cliente en 4 pasos.
        </h2>

        <p class="funnel-subtitle mb-4">
          Así es como un turista pasa de ver un anuncio de CostaRicaCaribbean.com
          a terminar escribiéndote para reservar o pedir información.
        </p>

        <div class="funnel-flow flex-column">

          <!-- Paso 1 -->
          <div class="funnel-step w-100">
            <div class="funnel-step-number">1</div>
            <div class="funnel-step-title">Ve la marca en el Caribe</div>
            <p>
              Descubre <strong>CostaRicaCaribbean.com</strong> en rótulos, mapas de hotel,
              brochures, tour desks y anuncios digitales.
            </p>
          </div>

          <!-- Paso 2 -->
          <div class="funnel-step w-100">
            <div class="funnel-step-number">2</div>
            <div class="funnel-step-title">Escanea el código QR o entra al sitio</div>
            <p>
              Con un tap o un QR llega directo al sitio y elige <strong>playa</strong> y
              <strong>categoría</strong>.
            </p>
          </div>

          <!-- Paso 3 -->
          <div class="funnel-step w-100">
            <div class="funnel-step-number">3</div>
            <div class="funnel-step-title">Encuentra tu negocio</div>
            <p>
              Ve tu ficha profesional con fotos, mapa, horarios y menú o servicios.
            </p>
          </div>

          <!-- Paso 4 -->
          <div class="funnel-step w-100">
            <div class="funnel-step-number">4</div>
            <div class="funnel-step-title">Te escribe o reserva</div>
            <p>
              Hace clic en tu <strong>WhatsApp</strong> o en el botón de reserva
              y tú recibes el mensaje directo.
            </p>
          </div>

        </div>

        <div class="mt-4">
          <a href="#form-unete" class="btn btn-primary btn-sm">
            Quiero aparecer en ese recorrido
          </a>
        </div>

      </div>
    </div>
  </div>
</section>
  

<!-- MEMBERSHIP PLANS SECTION     -->
<!-- ============================= -->
<section id="membership-plans" class="py-5">
  <div class="container">
    <!-- Section Header -->
    <div class="text-center mb-5">
      <h2 class="fw-bold mb-2">Planes de Membresía</h2>
      <p class="text-muted mb-1">Elige cómo quieres aparecer en CostaRicaCaribbean.com</p>
      <p class="text-muted small mb-0">
        <span class="fw-semibold">Grow your visibility in the South Caribbean</span> — restaurants,
        tours and services in one powerful platform.
      </p>
      <p class="text-muted small">
        Los planes pagados comienzan con <strong>1 mes gratis, sin compromiso.</strong>
      </p>
    </div>
<div class="alert alert-warning text-center mb-4">
  🎉 Oferta de lanzamiento: los primeros 20 negocios obtienen el plan <strong>Perfil Completo</strong> por <strong>₡15,000/mes</strong> con <strong>3 meses incluidos</strong>.
</div>

    <div class="row g-4 justify-content-center">

<!-- BASIC PLAN -->
<div class="col-md-6 col-lg-4">
  <div class="pricing-card h-100">
    <div class="pricing-ribbon ribbon-basic">Basic</div>

    <h5 class="fw-bold mb-1 mt-2">Plan Básico</h5>
    <p class="text-muted small mb-2">
      Presencia digital + contacto directo
    </p>

    <div class="pricing-price">
      ₡12,000 <span>/ mes</span>
    </div>
    <div class="pricing-subtext text-success fw-semibold">
      Primer mes gratis
    </div>

    <ul class="pricing-features mb-3">

      <li>
        <i class="fa-solid fa-check text-success"></i>
        1 actividad incluida en tu categoría
      </li>

      <li>
        <i class="fa-solid fa-check text-success"></i>
        Añade actividades extra por <strong>₡2,500/mes</strong> cada una
      </li>

      <li>
        <i class="fa-solid fa-check text-success"></i>
        1–2 fotos del negocio
      </li>

      <li>
        <i class="fa-solid fa-check text-success"></i>
        Breve descripción del tour o servicio
      </li>

      <li>
        <i class="fa-solid fa-check text-success"></i>
        Enlace a Google Maps
      </li>

      <li>
        <i class="fa-solid fa-check text-success"></i>
        Botón de <strong>WhatsApp directo</strong>
      </li>

      <li>
        <i class="fa-solid fa-check text-success"></i>
        Presencia en la página de la playa correspondiente
      </li>
    </ul>

    <div class="mt-3">
      <a
        href="https://wa.me/50688902444?text=Hola!%20Quiero%20el%20Plan%20Básico%20en%20CostaRicaCaribbean.com"
        target="_blank"
        class="btn btn-success w-100 mb-2"
      >
        Hablar por WhatsApp ahora
      </a>

      <a href="unete-en.php?plan=Plan+Básico#form-unete"
         class="btn btn-outline-primary w-100">
        Enviar mi información
      </a>
    </div>
  </div>
</div>

<!-- PERFIL COMPLETO (RECOMENDADO) -->
<div class="col-md-6 col-lg-4">
  <div class="pricing-card h-100 recommended">
    <div class="pricing-ribbon full">Perfil Completo</div>

    <h5 class="fw-bold mb-1 mt-2">Perfil Completo</h5>
    <p class="text-muted small mb-2">
      Mayor visibilidad + mejores clientes
    </p>

    <!-- OFERTA PRINCIPAL: SOCIO FUNDADOR -->
    <div class="founder-badge bg-warning text-dark rounded px-2 py-1 d-inline-flex align-items-center mb-2">
      <i class="fa-solid fa-crown me-2"></i>
      <strong>Oferta Socio Fundador</strong>
    </div>

    <div class="pricing-price">
      ₡15,000 <span>/ mes</span>
    </div>

    <div class="pricing-subtext text-success fw-semibold mb-1">
      Oferta de lanzamiento: 2 meses incluidos
    </div>

    <p class="text-muted small mb-1">
      Precio normal: <strong>₡20,000 / mes</strong> con 1 mes gratis,
      después de los primeros 20 Socios Fundadores.
    </p>
    <p class="text-muted small mb-2">
      Solo <strong>20 negocios</strong> califican como Socios Fundadores y bloquean este precio por dos años.
    </p>

    <p class="text-center small text-muted mb-3">
      Cupos de Socio Fundador: <strong>6/30 reservados</strong>
    </p>

    <hr class="my-2" />

 <ul class="pricing-features mb-3">
  <li>
    <i class="fa-solid fa-check text-success"></i>
    Todo lo del Plan Básico
  </li>

  <li>
    <i class="fa-solid fa-check text-success"></i>
    Página de perfil completa con hasta <strong>25 fotos</strong>
  </li>

  <li>
    <i class="fa-solid fa-check text-success"></i>
    Menú detallado o galería (ideal para restaurantes y tours)
  </li>

  <li>
    <i class="fa-solid fa-check text-success"></i>
    Horarios, teléfono, WhatsApp, redes sociales y sitio web en un solo lugar
  </li>

  <li>
    <i class="fa-solid fa-check text-success"></i>
    Hasta <strong>4 actividades diferentes</strong> listadas bajo tu negocio
    (solo tours y actividades)
  </li>

  <li>
    <i class="fa-solid fa-check text-success"></i>
    <strong>Formulario de reserva + WhatsApp directo</strong>
    (solo tours y actividades)
  </li>

  <li>
    <i class="fa-solid fa-star text-success"></i>
    <strong>Posición destacada / prioridad en la categoría</strong>
  </li>

  <li>
    <i class="fa-solid fa-share-nodes text-success"></i>
    <strong>Menciones semanales en redes + reposts</strong>
    en los canales de CostaRicaCaribbean (según calendario editorial)
  </li>

  <li>
    <i class="fa-solid fa-chart-line text-success"></i>
    Estadísticas de clics a WhatsApp
  </li>

  <li>
    <i class="fa-solid fa-pen-nib text-success"></i>
    Mención en el blog o “Cosas para hacer” (mínimo 1 vez al año)
  </li>
</ul>

    <div class="mt-3">
      <!-- WhatsApp directo -->
      <a
        href="https://wa.me/50688902444?text=Hola!%20Quiero%20unirme%20como%20Socio%20Fundador%20al%20plan%20Perfil%20Completo%20en%20CostaRicaCaribbean.com"
        target="_blank"
        class="btn btn-success w-100 mb-2"
      >
        Convertirme en Socio Fundador
      </a>

      <!-- Formulario -->
      <a href="unete.php?plan=Perfil+Completo#form-unete"
         class="btn btn-primary w-100">
        Enviar mi información
      </a>
    </div>
  </div>
</div>



      <!-- MARKETPLACE -->
      <div class="col-md-6 col-lg-4">
        <div class="pricing-card h-100">
          <div class="pricing-ribbon marketplace">Marketplace</div>

          <h5 class="fw-bold mb-1 mt-2">Marketplace</h5>
          <p class="text-muted small mb-2">Sin mensualidad + comisión por reserva</p>

          <div class="pricing-price text-success">
            ₡0 <span>/ mes</span>
          </div>
          <div class="pricing-subtext">
            + 15–20% por reserva confirmada
          </div>

          <ul class="pricing-features mb-3">
            <li>
              <i class="fa-solid fa-check text-success"></i>
              Formulario de reserva personalizado para tu tour o actividad
            </li>
            <li>
              <i class="fa-solid fa-check text-success"></i>
              Manejo de pagos y confirmaciones (según integración)
            </li>
        <li>
  <i class="fa-solid fa-check text-success"></i>
  <span>
    Notificaciones por <strong>WhatsApp y correo</strong> cuando te reservan
  </span>
</li>

            <li>
              <i class="fa-solid fa-check text-success"></i>
              Aparición por encima de los listados básicos
            </li>
            <li>
              <i class="fa-solid fa-check text-success"></i>
              Acceso a panel con lista de reservas y datos de los clientes
            </li>
            <li>
              <i class="fa-solid fa-check text-success"></i>
              Sin riesgo: solo pagas cuando vendes
            </li>
          </ul>

  <div class="mt-3">
  <!-- WhatsApp directo -->
  <a href="https://wa.me/50688902444?text=Hola!%20Quiero%20unirme%20al%20Marketplace%20de%20CostaRicaCaribbean.com"
     target="_blank"
     class="btn btn-success w-100 mb-2">
    Hablar por WhatsApp ahora
  </a>

  <!-- Formulario -->
<a href="unete.php?plan=Marketplace#form-unete"
   class="btn btn-outline-success w-100">
  Enviar mi información
</a>


</div>
        </div>
      </div>

    </div>

    <div class="mt-4 text-center small text-muted">
      *Los precios pueden ajustarse según el tipo de negocio, ubicación y nivel de exposición.
    </div>
  </div>
</section>

<section class="join-ready-section d-flex align-items-center justify-content-center">
  <div class="container">
    <h2 class="join-ready-title">
      ¿ESTÁS LISTO PARA UNIRTE A NUESTRO EQUIPO?
    </h2>
  </div>
</section>
<!-- ============================= -->
<!-- FORMULARIO SOCIOS (MISMA PÁGINA) -->
<!-- ============================= -->
<section id="form-unete" class="py-5" style="background:#f5f7fb;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="join-card bg-white rounded-4 shadow-lg p-4 p-md-5">

          <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-3"
               style="background:#e0f2fe;color:#0369a1;font-size:0.78rem;font-weight:600;letter-spacing:0.08em;text-transform:uppercase;">
            <i class="fa-solid fa-handshake-angle"></i>
            Formulario para socios
          </div>

          <h2 class="fw-bold mb-2">
            Envíanos la información de tu negocio
          </h2>
          <p class="text-muted mb-4">
            Completa este formulario y te contactaremos para activar tu perfil en CostaRicaCaribbean.com.
          </p>

          <form action="procesar_unete.php" method="post">
            <div class="mb-3">
              <label class="form-label fw-semibold">
                Nombre del negocio <span class="text-danger">*</span>
              </label>
              <input type="text" name="business_name" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold">
                Nombre de contacto <span class="text-danger">*</span>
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
              <label class="form-label fw-semibold">Correo electrónico</label>
              <input type="email" name="email" class="form-control">
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold">Playa donde está tu negocio</label>
              <input type="text" name="beach" class="form-control"
                     placeholder="Ej: Manzanillo, Puerto Viejo, Cocles">
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold">Tipo de negocio</label>
              <select name="business_type" class="form-select">
                <option value="">Selecciona una opción</option>
                <option>Restaurante</option>
                <option>Tour / Actividad</option>
                <option>Servicio</option>
                <option>Alojamiento</option>
                <option>Otro</option>
              </select>
            </div>

<div class="mb-3">
  <label class="form-label fw-semibold">Plan seleccionado</label>
  <input type="text"
         name="plan"
         class="form-control"
         value="<?php echo $plan; ?>"
         readonly>

  <div class="form-text mt-1">
    ¿Cambiar de plan? <a href="#membership-plans">Ver planes</a>
  </div>
</div>


            <div class="mb-3">
              <label class="form-label fw-semibold">Comentarios o detalles</label>
              <textarea name="message" class="form-control" rows="3"
                        placeholder="Cuéntanos brevemente qué ofreces y qué necesitas."></textarea>
            </div>

            <div class="form-check mb-3">
              <input class="form-check-input" type="checkbox" id="freeMonth" name="free_month" checked>
              <label class="form-check-label" for="freeMonth">
                Quiero aprovechar el <strong>primer mes gratis</strong> en mi plan pagado.
              </label>
            </div>

        <div class="mb-3">
  <div class="g-recaptcha" data-sitekey="6LdkTZErAAAAAAbOGXt-8JbkFCIEPAfqTTEq_vde"></div>
</div>

<div class="d-flex justify-content-between flex-wrap gap-2">
  <a href="#membership-plans" class="btn btn-outline-secondary">← Ver planes</a>
  <button type="submit" class="btn btn-primary">Enviar solicitud</button>
</div>
          </form>

        </div>
      </div>
    </div>
  </div>
</section>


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
<a href="https://wa.me/50688902444"
   class="whatsapp-float"
   target="_blank"
   aria-label="Chat on WhatsApp">
   <i class="fa-brands fa-whatsapp"></i>
</a>


<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>



    </body>
</html>
