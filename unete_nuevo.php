<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHPWebPage.php to edit this template
-->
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
                
                font-size: 20px;
               
            }
            .como-funciona py-5{
                font-size: 30px;
                p{
                    font-size: 40px;
                }
            }
            /* NAVBAR */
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
    
    </style>
    </head>
    <body>
 <!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light navbar-crc fixed-top">
    <div class="container">

        <!-- LOGO -->
        <a class="navbar-brand d-flex align-items-center" href="/">
            <img src="images/logo-crc.png" alt="Costa Rica Caribbean" class="navbar-logo">
        </a>

        <!-- Mobile Burger -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#crcNavbar" aria-controls="crcNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse" id="crcNavbar">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link" href="/beaches.php">Playas</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/things_to_do.php">Cosas por hacer</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/restaurants.php">Restaurantes</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/services.php">Servicios</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/tours.php">Tours</a>
                </li>

                <!-- Botón Únete -->
                <li class="nav-item ms-lg-3">
                    <a class="btn btn-primary btn-unete" href="/unete.php">Únete</a>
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
     
     
     
     
     <!-- CÓMO FUNCIONA -->
<section id="como-funciona" class="como-funciona py-5">
  <div class="container">
    <!-- Título -->
    <div class="row mb-4 text-center">
      <div class="col-lg-8 mx-auto">
        <h2 class="section-title">¿Cómo funciona CostaRicaCaribbean.com para ti?</h2>
        <p class="section-subtitle">
          Es sencillo: tú sigues haciendo lo que amas (tus actividades, tours, restaurante o servicios) 
          y nosotros mostramos tu negocio a turistas que ya están buscando qué hacer en el Caribe.
        </p>
      </div>
    </div>

    <!-- Pasos -->
    <div class="row g-4 mb-5">
      <!-- Paso 1 -->
      <div class="col-md-4">
        <div class="step-card h-100">
          <div class="step-number">1</div>
          <h3>Envíanos tu información</h3>
          <p>
            Completa el formulario con los datos de tu negocio: tipo de actividad, ubicación, 
            horarios, precios, fotos y contacto.
          </p>
          <ul class="step-list">
            <li>Nombre del negocio y descripción</li>
            <li>Fotos llamativas</li>
            <li>WhatsApp, teléfono, redes sociales</li>
          </ul>
        </div>
      </div>

      <!-- Paso 2 -->
      <div class="col-md-4">
        <div class="step-card h-100">
          <div class="step-number">2</div>
          <h3>Publicamos tu perfil</h3>
          <p>
            Configuramos tu perfil dentro de CostaRicaCaribbean.com y lo conectamos con 
            nuestras secciones de <strong>Actividades</strong>, <strong>Restaurantes</strong> y <strong>Servicios</strong>.
          </p>
          <ul class="step-list">
            <li>Mapa y ubicación precisa</li>
            <li>Botones de WhatsApp / reservas</li>
            <li>Traducción al inglés si la necesitas</li>
          </ul>
        </div>
      </div>

      <!-- Paso 3 -->
      <div class="col-md-4">
        <div class="step-card h-100">
          <div class="step-number">3</div>
          <h3>Recibes contactos y reservas</h3>
          <p>
            Los turistas te encuentran en el sitio, te escriben por WhatsApp o completan un 
            formulario de reserva y tú confirmas directamente con ellos.
          </p>
          <ul class="step-list">
            <li>Más visibilidad en el Caribe</li>
            <li>Reservas organizadas</li>
            <li>Soporte local cuando lo necesites</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Galería de screenshots y fotos -->
    <div class="row align-items-center gy-4">
      <!-- Texto + bullets -->
      <div class="col-lg-5">
        <h3 class="gallery-title">Así se ve tu negocio dentro de la plataforma</h3>
        <p>
          Usa esta galería para enseñar a los futuros socios cómo se verá todo: 
          la ficha del negocio, el listado de actividades, el mapa y los botones de contacto.
        </p>
        <ul class="gallery-list">
          <li>Capturas de pantalla del panel y de la web (desktop y móvil)</li>
          <li>Fotos reales de tus actividades, comida o lugar</li>
          <li>Diseño limpio, fácil de usar para turistas</li>
        </ul>
        <a href="#form-unete" class="btn btn-primary mt-2">
          Quiero aparecer en la plataforma
        </a>
      </div>

      <!-- Grid de imágenes -->
      <div class="col-lg-7">
        <div class="screens-grid">
          <!-- Reemplaza los src con tus imágenes reales -->
          <div class="screen-item main">
            <img src="images/app-listado-actividades.webp" alt="Listado de actividades" />
            <div class="screen-overlay">
              <span>Listado de actividades</span>
            </div>
          </div>

          <div class="screen-item">
            <img src="images/detalles_actividades.webp" alt="Detalle de una actividad" />
            <div class="screen-overlay">
              <span>Detalle de actividad</span>
            </div>
          </div>

          <div class="screen-item">
            <img src="images/screens/app-restaurante-perfil.jpg" alt="Perfil de restaurante" />
            <div class="screen-overlay">
              <span>Perfil de restaurante</span>
            </div>
          </div>

          <div class="screen-item landscape">
            <img src="images/photos/caribe-playa-atardecer.jpg" alt="Playa Caribe Costa Rica" />
            <div class="screen-overlay">
              <span>Experiencias en el Caribe</span>
            </div>
          </div>
        </div>
        <p class="mt-2 small text-muted">
          *Puedes usar screenshots reales de tu panel, del listado de actividades y fotos profesionales 
          de tu negocio para hacer esta sección súper visual.
        </p>
      </div>
    </div>
  </div>
</section>
     <!-- ============================= -->
<!-- MEMBERSHIP PLANS SECTION     -->
<!-- ============================= -->
<section id="membership-plans" class="py-5 bg-light">
  <div class="container">
    <!-- Section Header -->
    <div class="text-center mb-5">
      <h2 class="fw-bold mb-2">Planes de Membresía</h2>
      <p class="text-muted mb-1">Elige cómo quieres aparecer en CostaRicaCaribbean.com</p>
      <p class="text-muted small">
        <span class="fw-semibold">Grow your visibility in the South Caribbean</span> — restaurants, tours and services in one powerful platform.
      </p>
    </div>

    <div class="row g-4 justify-content-center">
      <!-- BASIC LISTING -->
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm border-0">
          <div class="card-header bg-white border-0 text-center pt-4">
            <h5 class="fw-bold mb-1">Plan Básico</h5>
            <p class="text-muted small mb-2">Listado + WhatsApp directo</p>
            <div class="fs-4 fw-bold text-primary">₡10,000<span class="fs-6 text-muted"> / mes</span></div>
          </div>
          <div class="card-body">
            <ul class="list-unstyled small mb-4">
              <li class="mb-2">
                <i class="fa-solid fa-check text-success me-1"></i>
                Aparece en la categoría (Restaurantes, Tours o Servicios)
              </li>
              <li class="mb-2">
                <i class="fa-solid fa-check text-success me-1"></i>
                1–2 fotos del negocio
              </li>
              <li class="mb-2">
                <i class="fa-solid fa-check text-success me-1"></i>
                Descripción corta (quién eres y qué ofreces)
              </li>
              <li class="mb-2">
                <i class="fa-solid fa-check text-success me-1"></i>
                Enlace a Google Maps
              </li>
              <li class="mb-2">
                <i class="fa-solid fa-check text-success me-1"></i>
                Botón de <strong>WhatsApp directo</strong> (hablan contigo, no con intermediarios)
              </li>
              <li class="mb-2">
                <i class="fa-solid fa-check text-success me-1"></i>
                Presencia en la página de la playa correspondiente
              </li>
            </ul>
            <p class="small text-muted mb-3">
              Ideal para negocios pequeños que quieren empezar a tener presencia online en el Caribe Sur.
            </p>
          </div>
          <div class="card-footer bg-white border-0 text-center pb-4">
            <a href="#contacto" class="btn btn-outline-primary w-100">
              Unirme con Plan Básico
            </a>
          </div>
        </div>
      </div>

      <!-- FULL PROFILE (RECOMMENDED) -->
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-lg border-2 border-primary position-relative">
          <div class="position-absolute top-0 start-50 translate-middle badge rounded-pill bg-primary text-white px-3 py-1">
            Más recomendado
          </div>
          <div class="card-header bg-primary text-white text-center pt-5 pb-4">
            <h5 class="fw-bold mb-1">Perfil Completo</h5>
            <p class="small mb-2">Mayor visibilidad + mejores clientes</p>
            <div class="fs-4 fw-bold">
              ₡20,000–₡30,000<span class="fs-6"> / mes</span>
            </div>
          </div>
          <div class="card-body">
            <ul class="list-unstyled small mb-4">
              <li class="mb-2">
                <i class="fa-solid fa-check text-success me-1"></i>
                Todo lo del Plan Básico
              </li>
              <li class="mb-2">
                <i class="fa-solid fa-check text-success me-1"></i>
                Página de perfil completa con hasta <strong>10 fotos</strong>
              </li>
              <li class="mb-2">
                <i class="fa-solid fa-check text-success me-1"></i>
                Menú o galería detallada (ideal restaurantes y tours)
              </li>
              <li class="mb-2">
                <i class="fa-solid fa-check text-success me-1"></i>
                Horarios, teléfono, WhatsApp, redes y web en un solo lugar
              </li>
              <li class="mb-2">
                <i class="fa-solid fa-check text-success me-1"></i>
                <strong>Posición destacada</strong> en las listas de la categoría
              </li>
              <li class="mb-2">
                <i class="fa-solid fa-check text-success me-1"></i>
                Sello de <strong>“Destacado en CostaRicaCaribbean.com”</strong>
              </li>
              <li class="mb-2">
                <i class="fa-solid fa-chart-line text-success me-1"></i>
                Estadísticas de clics a WhatsApp (sabes cuánta gente te contacta)
              </li>
              <li class="mb-2">
                <i class="fa-solid fa-pen-nib text-success me-1"></i>
                Mención en el blog o sección “Things to do” (1 vez al año)
              </li>
            </ul>
            <p class="small text-muted mb-3">
              Perfecto para negocios que quieren destacar sobre la competencia y medir resultados.
            </p>
          </div>
          <div class="card-footer bg-light border-0 text-center pb-4">
            <a href="#contacto" class="btn btn-primary w-100">
              Quiero Perfil Completo
            </a>
          </div>
        </div>
      </div>

      <!-- MARKETPLACE / COMMISSION -->
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm border-0">
          <div class="card-header bg-white border-0 text-center pt-4">
            <h5 class="fw-bold mb-1">Marketplace</h5>
            <p class="text-muted small mb-2">Sin mensualidad + comisión por reserva</p>
            <div class="fs-4 fw-bold text-success">₡0<span class="fs-6 text-muted"> / mes</span></div>
            <div class="small text-muted">+ 15–20% por reserva confirmada</div>
          </div>
          <div class="card-body">
            <ul class="list-unstyled small mb-4">
              <li class="mb-2">
                <i class="fa-solid fa-check text-success me-1"></i>
                Formulario de reserva personalizado para tu tour o actividad
              </li>
              <li class="mb-2">
                <i class="fa-solid fa-check text-success me-1"></i>
                Manejo de pagos y confirmaciones (según integración)
              </li>
              <li class="mb-2">
                <i class="fa-solid fa-check text-success me-1"></i>
                Notificaciones por <strong>WhatsApp y correo</strong> cuando te reservan
              </li>
              <li class="mb-2">
                <i class="fa-solid fa-check text-success me-1"></i>
                Aparición por encima de los listados básicos
              </li>
              <li class="mb-2">
                <i class="fa-solid fa-check text-success me-1"></i>
                Acceso a panel con lista de reservas y datos de los clientes
              </li>
              <li class="mb-2">
                <i class="fa-solid fa-check text-success me-1"></i>
                Sin riesgo: solo pagas cuando vendes
              </li>
            </ul>
            <p class="small text-muted mb-3">
              Pensado para actividades y tours que quieren un sistema de reservas completo sin pagar mensualidad.
            </p>
          </div>
          <div class="card-footer bg-white border-0 text-center pb-4">
            <a href="#contacto" class="btn btn-outline-success w-100">
              Unirme al Marketplace
            </a>
          </div>
        </div>
      </div>

    </div>

    <!-- Optional note -->
    <div class="mt-4 text-center small text-muted">
      *Los precios pueden ajustarse según el tipo de negocio, ubicación y nivel de exposición.
    </div>
  </div>
</section>

     <footer class="footer">
            <div class="footer-content">
                <div class="footer-section">
                    <h4>Costa Rica Caribbean</h4>
                    <p>Manzanillo, Limón, Costa Rica<br>
                        WhatsApp: <a href="https://wa.me/50688902444" target="_blank">+506 88902444</a><br>
                        Email: <a href="mailto:hola@costaricacaribbean.com">hola@costaricacaribbean.com</a></p>
                </div>

                <div class="footer-section social">
                    <a href="https://www.facebook.com/costaricacaribbean" target="_blank" class="social-icon fb">
                        <i class="fa fa-facebook"></i>
                    </a>
                    <a href="https://www.instagram.com/costaricacaribbean" target="_blank" class="social-icon ig">
                        <i class="fa fa-instagram"></i>
                    </a>
                    <a href="https://wa.me/50688902444" target="_blank" class="social-icon wa">
                        <i class="fa fa-whatsapp"></i>
                    </a>
                </div>

                <div class="footer-section legal">
                    <p>© 2025 Costa Rica Caribbean. All Rights Reserved.</p>
                    <a href="#">Privacy Policy</a> | <a href="#">Terms of Service</a>
                </div>
                <br><br><br><br><br><br><br><br><br><br>
            </div>
        </footer>
     <!-- Floating WhatsApp Button -->
<a href="https://wa.me/50688902444"
   class="whatsapp-float"
   target="_blank"
   aria-label="Chat on WhatsApp">
   <i class="fa-brands fa-whatsapp"></i>
</a>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    </body>
</html>
