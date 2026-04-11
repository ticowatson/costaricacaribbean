<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Inversionistas | CostaRicaCaribbean.com</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <!-- Bootstrap CSS (if not already loaded globally) -->
<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" />

  <!-- Icons -->
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

  <style>
    body {
      font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
      background: #f8fafc;
      color: #111827;
    }
.section-subtitle,
.card-soft p,
.card-soft ul,
.card-soft li,
.small.text-muted,
.small {
    font-size: 0.95rem !important; /* default ~0.8rem → now slightly bigger */
    line-height: 1.55 !important;
}

.section-title {
    font-size: 1.85rem !important; /* bigger section titles */
}

h6.fw-bold {
    font-size: 1rem !important; /* FAQ question titles */
}

    .hero-investors {
      position: relative;
      min-height: 65vh;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: #fff;
      background: radial-gradient(circle at top left, #00c4a7 0, #007bff 40%, #001f3f 85%);
      overflow: hidden;
    }

    .hero-investors::before {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(135deg, rgba(0,0,0,0.45), rgba(0,0,0,0.75));
    }

    .hero-investors .container {
      position: relative;
      z-index: 1;
    }

    .hero-pill {
      display: inline-flex;
      align-items: center;
      padding: 6px 12px;
      border-radius: 999px;
      background: rgba(15, 23, 42, 0.7);
      font-size: 0.8rem;
      margin-bottom: 1rem;
    }

    .hero-pill i {
      margin-right: 8px;
    }

    .hero-title {
      font-weight: 800;
      font-size: clamp(2rem, 3vw, 2.8rem);
      margin-bottom: 0.75rem;
    }

    .hero-subtitle {
      max-width: 700px;
      margin: 0 auto 1.5rem auto;
      font-size: 0.98rem;
      opacity: 0.9;
    }

    .hero-badges {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 0.5rem;
      margin-bottom: 1.5rem;
    }

    .hero-badges .badge {
      background: rgba(15, 23, 42, 0.7);
      border: 1px solid rgba(148, 163, 184, 0.4);
    }

    .hero-cta a.btn {
      margin: 0.25rem;
    }

    .section-label {
      text-transform: uppercase;
      letter-spacing: 0.12em;
      font-size: 0.72rem;
      color: #6b7280;
      margin-bottom: 0.35rem;
      font-weight: 600;
    }

    .section-title {
      font-size: 1.5rem;
      font-weight: 700;
      color: #111827;
      margin-bottom: 0.75rem;
    }

    .section-subtitle {
      font-size: 0.95rem;
      color: #6b7280;
      margin-bottom: 1.5rem;
      max-width: 650px;
    }

    .card-soft {
      border-radius: 1rem;
      border: 1px solid #e5e7eb;
      background: #ffffff;
      box-shadow: 0 10px 40px rgba(15, 23, 42, 0.04);
    }

    .tag {
      display: inline-flex;
      align-items: center;
      border-radius: 999px;
      padding: 4px 10px;
      font-size: 0.7rem;
      background: #eff6ff;
      color: #1d4ed8;
      margin-bottom: 0.5rem;
    }

    .tag i {
      font-size: 0.65rem;
      margin-right: 6px;
    }

    .metric-number {
      font-size: 1.35rem;
      font-weight: 700;
      color: #0f172a;
    }

    .metric-label {
      font-size: 0.8rem;
      color: #6b7280;
    }

    .divider-soft {
      border-top: 1px dashed #e5e7eb;
      margin: 1.5rem 0;
    }

    .roadmap-step {
      position: relative;
      padding-left: 2rem;
      margin-bottom: 1.5rem;
    }

    .roadmap-step::before {
      content: "";
      position: absolute;
      left: 0.4rem;
      top: 0.25rem;
      width: 9px;
      height: 9px;
      border-radius: 999px;
      background: #3b82f6;
    }

    .roadmap-step::after {
      content: "";
      position: absolute;
      left: 0.6rem;
      top: 1.2rem;
      width: 1px;
      height: calc(100% - 1.2rem);
      background: linear-gradient(to bottom, #d1d5db, transparent);
    }

    .roadmap-step:last-child::after {
      height: 0;
    }

    .contact-card {
      background: radial-gradient(circle at top left, #00c4a7 0, #007bff 35%, #0f172a 95%);
      color: #e5e7eb;
      border-radius: 1.25rem;
      padding: 2rem;
      position: relative;
      overflow: hidden;
    }

    .contact-card::before {
      content: "";
      position: absolute;
      inset: 0;
      background: radial-gradient(circle at bottom right, rgba(15, 23, 42, 0.5), transparent 60%);
      opacity: 0.8;
    }

    .contact-card-inner {
      position: relative;
      z-index: 1;
    }

    .contact-card h3 {
      color: #f9fafb;
    }

    .contact-card a {
      text-decoration: none;
    }

    @media (max-width: 768px) {
      .hero-investors {
        min-height: 70vh;
      }
    }
    .pie-container {
  width: 280px;
  height: 280px;
  border-radius: 50%;
  background: conic-gradient(
    #007bff 0% 30%,          /* Sales 30% */
    #00c4a7 30% 50%,         /* Marketing 20% */
    #ff9800 50% 74%,         /* Development 24% */
    #9c27b0 74% 86%,         /* Content 12% */
    #e91e63 86% 96%          /* Ops 10% */
  );
  margin: 0 auto;
  border: 8px solid white;
  box-shadow: 0 4px 18px rgba(0,0,0,0.15);
}
.pie-legend {
  margin-top: 20px;
}
.pie-legend div {
  display: flex;
  align-items: center;
  margin-bottom: 8px;
  font-size: 0.95rem;
}
.pie-legend span {
  width: 16px;
  height: 16px;
  display: inline-block;
  margin-right: 8px;
  border-radius: 3px;
}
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
<!-- LANGUAGE SWITCH -->
<div class="position-fixed top-0 end-0 p-3" style="z-index:9999;">
  <a href="investors.php" class="btn btn-sm me-2"
     style="background-color:#d70000; color:#fff; font-weight:600;">
    Español
  </a>
  
  <a href="investors-en.php" class="btn btn-sm btn-light"
     style="color:#000; font-weight:600; border:1px solid #fff;">
     English
  </a>
</div>

  <!-- HERO / HEADER -->
  <section class="hero-investors">
    <div class="container">
      <div class="hero-pill">
        <i class="fa-solid fa-location-dot"></i>
        Costa Rica – Caribe Sur · Digital + Turismo
      </div>
      <h1 class="hero-title">Inversionistas · CostaRicaCaribbean.com</h1>
      <p class="hero-subtitle">
        Construimos la plataforma digital que organiza restaurantes, actividades, tours, servicios locales
        y alojamiento en el Caribe Sur de Costa Rica. Un modelo híbrido de membresías mensuales,
        comisiones por reservas y, a futuro, un <strong>asistente de IA</strong> donde cualquier viajero
        pueda preguntar: <em>“¿Qué hago hoy en el Caribe?”</em> y obtener una respuesta instantánea y reservable.
      </p>
      <div class="hero-badges mb-3">
        <span class="badge rounded-pill text-light">
          <i class="fa-solid fa-repeat me-1"></i> Ingresos mensuales recurrentes
        </span>
        <span class="badge rounded-pill text-light">
          <i class="fa-solid fa-percent me-1"></i> Comisiones por reservas
        </span>
        <span class="badge rounded-pill text-light">
          <i class="fa-solid fa-robot me-1"></i> Roadmap IA · “Caribbean AI Concierge”
        </span>
      </div>
      <div class="hero-cta">
             <a href="index.php" class="btn btn-outline-light btn-sm">Home</a>
        <a href="#modelo" class="btn btn-outline-light btn-sm">
          Ver modelo de negocio
        </a>
        <a href="#proyecciones" class="btn btn-outline-light btn-sm">
          Ver números y proyecciones
        </a>
        <a href="#contacto-inversor" class="btn btn-outline-light btn-sm">
          Hablar sobre inversión
        </a>
      </div>
    </div>
  </section>

  <!-- MAIN CONTENT -->
  <main class="py-5">
    <div class="container">

<section class="mb-5" id="oportunidad">
  <div class="row g-4 align-items-start">

    <!-- COLUMNA IZQUIERDA -->
    <div class="col-lg-6">
      <div class="section-label">La oportunidad</div>
      <h2 class="section-title">El Caribe Sur tiene turismo — pero no una plataforma unificada.</h2>

      <p class="section-subtitle">
        Manzanillo, Puerto Viejo, Cocles, Playa Chiquita, Punta Uva y Cahuita atraen miles de turistas cada año.
        Sin embargo, la información está fragmentada entre Instagram, Google Maps, blogs viejos, grupos de Facebook,
        chats de WhatsApp y recomendaciones boca a boca.
      </p>

      <ul class="list-unstyled small mb-3">
        <li class="mb-2">
          <i class="fa-solid fa-circle-check text-success me-2"></i>
          Los negocios locales no tienen una herramienta profesional para mostrarse y atraer turistas de forma constante.
        </li>
        <li class="mb-2">
          <i class="fa-solid fa-circle-check text-success me-2"></i>
          Los turistas pierden tiempo buscando información, precios, horarios y recomendaciones confiables.
        </li>
        <li class="mb-2">
          <i class="fa-solid fa-circle-check text-success me-2"></i>
          No existe una “capa digital” unificada que organice comidas, tours, actividades, servicios y hospedaje
          por playa, interés y presupuesto.
        </li>
      </ul>

      <p class="small text-muted mb-0">
        CostaRicaCaribbean.com nace para ser ese “cerebro digital” del Caribe Sur — iniciando como un directorio organizado
        y evolucionando hacia una plataforma inteligente de reservas impulsada por un
        <strong>asistente de IA especializado en el Caribe.</strong>
      </p>
    </div>

    <!-- COLUMNA DERECHA — Insights + Métricas -->
    <div class="col-lg-6">
      <div class="card-soft p-3 p-md-4 h-100">

        <!-- INSIGHTS CLAVE DEL MERCADO -->
        <h4 class="fw-bold mb-2">Insights clave del mercado</h4>

        <p class="small text-muted">
          El Caribe Sur vive un crecimiento constante en turismo y un cambio fuerte hacia la búsqueda digital,
          pero todavía no existe una plataforma unificada que conecte a los turistas con restaurantes, tours
          y servicios locales.
        </p>

        <ul class="small text-muted ps-3 mb-0" style="line-height:1.7;">
          <li><strong>3-5 millones de turistas</strong> ingresan a Costa Rica cada año.</li>
          <li><strong>Más de 150,000 visitantes</strong> al año en el corredor turístico del Caribe Sur.</li>
          <li><strong>300+ restaurantes</strong> y <strong>250+ tours/servicios</strong> sin presencia digital centralizada.</li>
          <li>Los turistas dependen fuertemente de <strong>códigos QR, Google Maps y WhatsApp</strong>.</li>
          <li>No hay una <strong>plataforma dominante</strong> que organice la región.</li>
        </ul>

        <!-- DIVISOR -->
        <hr class="divider-soft">

        <!-- MÉTRICAS -->
        <div class="row g-3 mb-3">

          <div class="col-6">
            <div class="tag">
              <i class="fa-solid fa-plane-arrival"></i> Turismo
            </div>
            <div class="metric-number">+150K</div>
            <div class="metric-label">
              Visitantes anuales entre Limón y Caribe Sur (estimado)
            </div>
          </div>

          <div class="col-6">
            <div class="tag">
              <i class="fa-solid fa-utensils"></i> Negocios
            </div>
            <div class="metric-number">200–300</div>
            <div class="metric-label">
              Restaurantes, tours y servicios con potencial de monetización
            </div>
          </div>

          <div class="col-6">
            <div class="tag">
              <i class="fa-solid fa-globe"></i> Comportamiento
            </div>
            <div class="metric-number">+70%</div>
            <div class="metric-label">
              Viajeros que planifican actividades directamente desde el celular
            </div>
          </div>

          <div class="col-6">
   <div class="tag">
  <i class="fa-solid fa-receipt"></i> Monetización
</div>
<div class="metric-number">₡12K–₡20K</div>
<div class="metric-label">
  Membresía mensual por negocio + comisiones por reservas
</div>

          </div>

        </div>

      </div>
    </div>

  </div>
</section>


<!-- MODELO DE NEGOCIO -->
<section class="mb-5" id="modelo" class="model">
  <div class="section-label">Modelo de negocio</div>
  <h2 class="section-title">Membresías + comisiones + publicidad + IA.</h2>
  <p class="section-subtitle">
    Un modelo híbrido que combina ingresos B2B recurrentes con comisiones de marketplace
    y, en la siguiente etapa, productos impulsados por IA.
  </p>

  <!-- Lista rápida de cómo funciona el negocio -->
  <ul class="small text-muted mb-3" style="line-height:1.7;">
    <li>Ingresos recurrentes B2B (membresías mensuales).</li>
    <li>Modelo de comisiones por cada actividad o tour reservado.</li>
    <li>Publicidad y patrocinios en zonas de alta visibilidad del sitio.</li>
    <li>Distribución de mapas impresos con códigos QR hacia la plataforma.</li>
    <li>Alianzas con hoteles para exposición directa y referidos.</li>
    <li>Directorio de servicios locales (salud, bienestar, transporte, emergencias, etc.).</li>
    <li>Listados premium con mejor posición y visibilidad.</li>
    <li>Tráfico de usuarios generado por blogs, SEO y marketing local.</li>
  </ul>

  <div class="row g-4">
    <!-- Membresías -->
 <!-- Membresías -->
<div class="col-md-6 col-lg-3">
  <div class="card-soft h-100 p-3">
    <h6 class="fw-bold mb-1">
      <i class="fa-solid fa-id-card-clip me-1 text-primary"></i> Membresías
    </h6>
    <p class="small text-muted mb-2">
      Plan Regular: ₡12,000 / mes · Plan Crecimiento: ₡20,000 / mes · Plan Tours: ₡0 / mes (solo comisión).
    </p>
    <ul class="small ps-3 mb-0">
      <li>Regular: ₡12,000/mes · ficha básica, WhatsApp y mapa.</li>
      <li>Crecimiento: ₡20,000/mes · perfil completo con fotos, menú/servicios, mapa, redes y mejor posición.</li>
      <li>Tours: ₡0/mes · solo pagan una comisión por cada reserva confirmada.</li>
    </ul>
  </div>
</div>

    <!-- Comisiones -->
    <div class="col-md-6 col-lg-3">
      <div class="card-soft h-100 p-3">
        <h6 class="fw-bold mb-1"><i class="fa-solid fa-hand-holding-dollar me-1 text-success"></i> Comisiones</h6>
        <p class="small text-muted mb-2">15–20% por reserva para tours y actividades.</p>
        <ul class="small ps-3 mb-0">
          <li>Formulario de reserva propio</li>
          <li>Pagos centralizados (Stripe / banco)</li>
          <li>Panel interno de reservas</li>
        </ul>
      </div>
    </div>
    <!-- Publicidad -->
    <div class="col-md-6 col-lg-3">
      <div class="card-soft h-100 p-3">
        <h6 class="fw-bold mb-1"><i class="fa-solid fa-rectangle-ad me-1 text-warning"></i> Publicidad</h6>
        <p class="small text-muted mb-2">Banners, mapas impresos, espacios destacados.</p>
        <ul class="small ps-3 mb-0">
          <li>Banners en el sitio</li>
          <li>Mapas turísticos impresos con anuncios</li>
          <li>Alianzas con hoteles y cabinas</li>
        </ul>
      </div>
    </div>
    <!-- IA futura -->
    <div class="col-md-6 col-lg-3">
      <div class="card-soft h-100 p-3">
        <h6 class="fw-bold mb-1"><i class="fa-solid fa-robot me-1 text-info"></i> IA · Próxima fase</h6>
        <p class="small text-muted mb-2">Asistente de IA especializado en el Caribe.</p>
        <ul class="small ps-3 mb-0">
          <li>“Caribbean AI Concierge” para turistas</li>
          <li>IA que ayuda a negocios a responder consultas y ajustar precios</li>
          <li>Planes premium con IA incluida</li>
        </ul>
      </div>
    </div>
  </div>
</section>


      <!-- PROYECCIONES -->
  <section class="mb-5" id="proyecciones">
  <div class="section-label">Números y escalabilidad</div>
  <h2 class="section-title">Proyecciones realistas (12–24 meses).</h2>
  <p class="section-subtitle">
    Los números de abajo son estimados conservadores basados en la cantidad de negocios por playa
    y un crecimiento gradual de ventas. No incluyen ingresos adicionales por IA en fases posteriores.
  </p>

  <div class="row g-4">
    <div class="col-lg-6">
      <div class="card-soft p-3 p-md-4 h-100">
        <h6 class="fw-bold mb-3">
          <i class="fa-solid fa-chart-line me-1 text-primary"></i>
          Escenario 12 meses (conservador)
        </h6>
        <ul class="small mb-3">
          <li>60 negocios en Plan Regular · ₡12,000/mes = <strong>₡720,000</strong></li>
          <li>40 negocios en Plan Crecimiento · ₡20,000/mes = <strong>₡800,000</strong></li>
        </ul>
        <p class="small mb-1">
          <strong>Membresías mensuales totales:</strong> ≈ <strong>₡1,520,000 / mes</strong>
        </p>
        <p class="small mb-3">
          Si procesamos solo 3 tours diarios a $50 con 20% de comisión:
          ≈ $900/mes adicionales (≈₡450,000).
        </p>
        <div class="divider-soft"></div>
        <p class="small fw-semibold mb-1">
          Ingresos totales estimados (12 meses):
        </p>
        <p class="small mb-0">
          <strong>≈ ₡1,970,000 / mes</strong> (unos $3,800 / mes), con margen de crecimiento
          orgánico al sumar nuevas playas, negocios y comisiones.
        </p>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="card-soft p-3 p-md-4 h-100">
        <h6 class="fw-bold mb-3">
          <i class="fa-solid fa-mountain-sun me-1 text-success"></i>
          Escenario 24 meses (expansión)
        </h6>
        <ul class="small mb-3">
          <li>120 negocios en Plan Regular (todas las playas) · ₡12,000/mes = <strong>₡1,440,000</strong></li>
          <li>80 negocios en Plan Crecimiento · ₡20,000/mes = <strong>₡1,600,000</strong></li>
          <li>40 negocios enfocados en tours o marketplace activos con reservas constantes</li>
        </ul>
        <p class="small mb-2">
          <strong>Membresías:</strong> ≈ <strong>₡3,040,000 / mes</strong>
        </p>
        <p class="small mb-2">
          <strong>Comisiones por reservas:</strong> con 8–10 tours reservados por día,
          el modelo puede superar fácilmente los <strong>$3,000–$5,000 / mes</strong> extras.
        </p>
        <div class="divider-soft"></div>
        <p class="small fw-semibold mb-1">Ingresos totales estimados (24 meses):</p>
        <p class="small mb-0">
          Rango objetivo: <strong>$8,000–$12,000 / mes</strong>, sin contar productos
          adicionales de IA que pueden derivar en planes premium de mayor valor.
        </p>
      </div>
    </div>
  </div>
</section>


      <!-- ROADMAP + IA -->
      <section class="mb-5" id="roadmap-ia">
        <div class="row g-4 align-items-start">
          <div class="col-lg-6">
            <div class="section-label">Roadmap</div>
            <h2 class="section-title">12–24 meses: de directorio organizado a “Caribbean AI Concierge”.</h2>
            <p class="section-subtitle">
              La visión no es solo listar negocios. Es crear una capa de inteligencia encima del Caribe Sur,
              donde turistas y negocios interactúan con un asistente de IA que conoce playas, clima, actividades,
              horarios, transporte y preferencias del viajero.
            </p>

            <div class="roadmap-step">
              <h6 class="fw-bold mb-1">0–6 meses · Consolidación del directorio</h6>
              <p class="small mb-1">
                Captar negocios clave (restaurantes, tours, servicios), cerrar acuerdos con hoteles,
                estabilizar la experiencia web y los paneles de administración.
              </p>
              <ul class="small ps-3 mb-1">
                <li>Mínimo 50–80 negocios activos</li>
                <li>Contenido fuerte de “Things to do” por playa</li>
                <li>Tráfico orgánico y por alianzas locales</li>
              </ul>
            </div>

            <div class="roadmap-step">
              <h6 class="fw-bold mb-1">6–12 meses · Marketplace y reservas</h6>
              <p class="small mb-1">
                Activar reservas para actividades seleccionadas y empezar a manejar flujo de pagos
                y confirmaciones a través de la plataforma.
              </p>
              <ul class="small ps-3 mb-1">
                <li>Formulario de reserva unificado</li>
                <li>Comisiones por tour vendido</li>
                <li>Dashboard con historial de reservas y clientes</li>
              </ul>
            </div>

            <div class="roadmap-step">
              <h6 class="fw-bold mb-1">12–24 meses · Asistente de IA “Caribbean AI Concierge”</h6>
              <p class="small mb-1">
                Integrar IA para transformar el sitio en un asistente conversacional donde el viajero pueda preguntar:
              </p>
              <p class="small fst-italic mb-1">
                “Voy con mi familia a Punta Uva, ¿qué puedo hacer mañana con niños, sin gastar demasiado?”
              </p>
              <ul class="small ps-3 mb-1">
                <li>IA recomienda actividades, restaurantes y servicios filtrados por playa, clima y presupuesto.</li>
                <li>Botón directo de reserva o contacto por WhatsApp para cada sugerencia.</li>
                <li>Para negocios: IA que redacta descripciones, responde preguntas frecuentes y sugiere ajustes de precio.</li>
              </ul>
              <p class="small mb-0">
                Dependiendo del nivel de inversión, esta fase puede adelantarse y convertirse en el diferencial principal
                frente a cualquier otra guía o directorio generalista.
              </p>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="card-soft p-3 p-md-4 h-100">
              <h6 class="fw-bold mb-3"><i class="fa-solid fa-lightbulb me-1 text-warning"></i> ¿Por qué la IA tiene sentido aquí?</h6>
              <ul class="small mb-3">
                <li class="mb-2">
                  <strong>Contexto muy específico:</strong> pocas playas, pero muchas combinaciones (lluvia, niños, pareja, presupuesto, transporte).
                </li>
                <li class="mb-2">
                  <strong>Negocios pequeños:</strong> no tienen tiempo ni conocimiento para hacer marketing digital profesional.
                </li>
                <li class="mb-2">
                  <strong>WhatsApp como estándar:</strong> la IA puede preparar mensajes, respuestas y flujos de conversación para cada negocio.
                </li>
                <li class="mb-2">
                  <strong>Datos propios:</strong> con el tiempo, el sistema sabrá quién reserva qué, en qué playa, en qué fechas, y podrá recomendar mejor que cualquier blog genérico.
                </li>
              </ul>

              <div class="divider-soft"></div>

              <h6 class="fw-bold mb-2">
                Líneas posibles de producto IA (futuro):
              </h6>
              <ul class="small mb-1">
                <li><strong>Plan IA Pro para negocios:</strong> textos, traducciones, sugerencias de precios, respuestas rápidas.</li>
                <li><strong>“Travel AI Chat” para turistas:</strong> chat embebido en la web y compartible por QR en hoteles y mapas impresos.</li>
                <li><strong>Analítica predictiva:</strong> recomendar a negocios cuándo lanzar promos según demanda y temporada.</li>
              </ul>
              <p class="small text-muted mb-0">
                En resumen: el directorio y marketplace generan efectivo; la IA construye un foso defensivo (moat) y un upside
                mayor a mediano plazo.
              </p>
            </div>
          </div>
        </div>
      </section>

      <!-- USO DE FONDOS -->
      <section class="mb-5" id="uso-fondos">
        <div class="section-label">Uso de fondos</div>
        <h2 class="section-title">¿En qué se usaría el capital?</h2>
        <p class="section-subtitle">
          El objetivo no es “quemar” dinero en campañas gigantes, sino consolidar una base sólida de negocios en el Caribe Sur,
          optimizar producto y abrir la puerta a la fase de IA.
        </p>

        <div class="row g-4">
          <div class="col-md-6 col-lg-3">
            <div class="card-soft h-100 p-3">
              <h6 class="fw-bold mb-1"><i class="fa-solid fa-user-tie me-1 text-primary"></i> Equipo de ventas</h6>
              <p class="small mb-0">
                1–2 personas dedicadas a cerrar membresías con restaurantes, tours y servicios, playa por playa.
              </p>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="card-soft h-100 p-3">
              <h6 class="fw-bold mb-1"><i class="fa-solid fa-laptop-code me-1 text-success"></i> Desarrollo y UX</h6>
              <p class="small mb-0">
                Mejoras en paneles admin, sistema de reservas y preparación técnica para el asistente de IA.
              </p>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="card-soft h-100 p-3">
              <h6 class="fw-bold mb-1"><i class="fa-solid fa-map-location-dot me-1 text-warning"></i> Marketing local</h6>
              <p class="small mb-0">
                Mapas impresos, señalización, acuerdos con hoteles y cabinas, QR en puntos estratégicos.
              </p>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="card-soft h-100 p-3">
              <h6 class="fw-bold mb-1"><i class="fa-solid fa-robot me-1 text-info"></i> Fase IA</h6>
              <p class="small mb-0">
                Integraciones con modelos de lenguaje, infraestructura y diseño de la experiencia “Caribbean AI Concierge”.
              </p>
            </div>
          </div>
        </div>
      </section>
<section class="mb-5" id="inversion">
  <div class="section-label">Estructura de inversión</div>
  <h2 class="section-title">¿Cuánto buscamos y qué obtiene el inversor?</h2>
  <p class="section-subtitle">
    En esta etapa buscamos uno o varios inversionistas ángeles que nos permitan acelerar ventas,
    consolidar el marketplace y adelantar la fase de IA. A cambio ofrecemos una participación directa
    en la empresa (equity) y, en algunos casos, la posibilidad de un esquema de revenue share.
  </p>

  <div class="row g-4">
    <div class="col-md-6 col-lg-4">
      <div class="card-soft p-3 h-100">
        <h6 class="fw-bold mb-1">Opción 1 · Seed Partner</h6>
        <p class="small text-muted mb-2">Ticket aproximado: <strong>$10,000 USD</strong></p>
        <ul class="small ps-3 mb-2">
          <li>Participación estimada: <strong>3% equity</strong>.</li>
          <li>Rol: acompañar los primeros 12 meses de crecimiento.</li>
          <li>Ideal para ángeles individuales que conocen la zona o el sector turismo.</li>
        </ul>
        <p class="small text-muted mb-0">
          Implied valuation en el rango de $300K–$400K (ajustable según métricas y negociación).
        </p>
      </div>
    </div>

    <div class="col-md-6 col-lg-4">
      <div class="card-soft p-3 h-100">
        <h6 class="fw-bold mb-1">Opción 2 · Growth Partner</h6>
        <p class="small text-muted mb-2">Ticket aproximado: <strong>$25,000 USD</strong></p>
        <ul class="small ps-3 mb-2">
          <li>Participación estimada: <strong>7% equity</strong>.</li>
          <li>Rol: acelerar ventas, equipo comercial y expansión a todas las playas.</li>
          <li>Participación relevante en decisiones estratégicas.</li>
        </ul>
        <p class="small text-muted mb-0">
          Pensado para un inversor más involucrado o fondo pequeño/club deal.
        </p>
      </div>
    </div>

    <div class="col-md-6 col-lg-4">
      <div class="card-soft p-3 h-100">
        <h6 class="fw-bold mb-1">Opción 3 · Strategic Partner</h6>
        <p class="small text-muted mb-2">Ticket aproximado: <strong>$50,000 USD</strong></p>
        <ul class="small ps-3 mb-2">
          <li>Participación estimada: <strong>hasta 12% equity</strong>.</li>
          <li>Rol: socio estratégico de largo plazo para escalar IA, producto y marketing.</li>
          <li>Posible asiento informal en comité de seguimiento.</li>
        </ul>
        <p class="small text-muted mb-0">
          Por encima de estos montos o estructuras más complejas (SAFE, nota convertible, revenue share),
          se analizan caso por caso.
        </p>
      </div>
    </div>
  </div>

  <p class="small text-muted mt-3">
    Nota: los porcentajes y montos exactos se ajustan según métricas reales (MRR, reservas, tracción)
    y el nivel de acompañamiento del inversor. El objetivo es crear un acuerdo win–win: el capital acelera
    la construcción del “Caribbean AI Concierge” y el inversor participa del crecimiento del valor de la plataforma.
  </p>
</section>
<section class="mb-5" id="faq">
  <div class="section-label">FAQ</div>
  <h2 class="section-title">Preguntas Frecuentes de Inversión</h2>
  <p class="section-subtitle">
    Respuestas claras a las preguntas más comunes que un inversionista hace antes de unirse a un proyecto digital en turismo.
  </p>

  <div class="card-soft p-4">

    <h6 class="fw-bold mt-3">1. ¿Cómo ganan dinero los inversionistas?</h6>
    <p class="small text-muted">
      Por apreciación del equity, eventos de salida, modelos de revenue-share opcionales, y dividendos en etapas avanzadas.
    </p>

    <h6 class="fw-bold mt-3">2. ¿Qué porcentaje de participación reciben?</h6>
    <p class="small text-muted">
      Tres niveles iniciales: $10k → ~3%, $25k → ~7%, $50k → hasta 12%. Ajustables por tracción y negociación.
    </p>

    <h6 class="fw-bold mt-3">3. ¿Qué valoración están usando?</h6>
    <p class="small text-muted">
      Una valoración temprana entre $300k–$400k USD. Realista y diseñada para permitir futuras rondas.
    </p>

    <h6 class="fw-bold mt-3">4. ¿Qué pasa si un inversionista prefiere ingresos en vez de equity?</h6>
    <p class="small text-muted">
      Podemos ofrecer revenue-share: 5–10% de los ingresos netos hasta recuperar 2–3× la inversión.
    </p>

    <h6 class="fw-bold mt-3">5. ¿Cuándo reciben retorno?</h6>
    <p class="small text-muted">
      6–18 meses con revenue-share; 2–6 años con equity dependiendo de crecimiento, reservas y oportunidades estratégicas.
    </p>

    <h6 class="fw-bold mt-3">6. ¿En qué se utilizará la inversión?</h6>
    <p class="small text-muted">
      Ventas, marketplace, alianzas con hoteles, marketing local, IA y expansión a todas las playas.
    </p>

    <h6 class="fw-bold mt-3">7. ¿Cuáles son los riesgos?</h6>
    <p class="small text-muted">
      Adopción, estacionalidad, nuevas competencias y ejecución. Mitigados con presencia local, SEO y diversificación.
    </p>

    <h6 class="fw-bold mt-3">8. ¿Qué tan grande es el mercado?</h6>
<p class="small text-muted">
  150k+ visitantes anuales, 200–300 negocios, fuerte uso de WhatsApp y casi nula competencia digital profesional.
</p>

    <h6 class="fw-bold mt-3">9. ¿Cuál es la visión a largo plazo?</h6>
    <p class="small text-muted">
      Construir la infraestructura digital del Caribe Sur con un asistente de IA turístico (Caribbean AI Concierge).
    </p>

    <h6 class="fw-bold mt-3">10. ¿Cómo pueden monitorear el progreso?</h6>
    <p class="small text-muted">
      Reportes mensuales, llamadas trimestrales y acceso a dashboard en desarrollo.
    </p>

    <h6 class="fw-bold mt-3">11. ¿Pueden participar en la operación?</h6>
    <p class="small text-muted">
      Sí, en áreas como turismo, marketing, tecnología o ventas. La operación diaria la maneja el equipo.
    </p>

    <h6 class="fw-bold mt-3">12. ¿Pueden participar varios inversionistas?</h6>
    <p class="small text-muted">
      Sí — un ángel, varios ángeles o un socio estratégico. Mantenemos el cap table simple.
    </p>
<h6 class="fw-bold mt-3">13. ¿Cómo pueden recuperar su dinero los inversionistas si no hay pagos mensuales?</h6>
<p class="small text-muted">
  Los inversionistas en equity reciben dinero cuando ocurre un <strong>evento de liquidez</strong>, no por ingresos mensuales. Estos eventos usualmente suceden entre <strong>2–6 años</strong> en plataformas digitales. Incluyen venta total o parcial de la empresa, buyouts durante rondas futuras, venta secundaria de acciones, o distribución de utilidades cuando la empresa es altamente rentable. El equity es un retorno a largo plazo cuyo valor crece a medida que la plataforma escala y se vuelve atractiva para adquisiciones o inversores mayores.
</p>
<h6 class="fw-bold mt-3">14. ¿Cómo se protege el capital del inversionista?</h6>
<p class="small text-muted">
  Toda inversión en startups conlleva riesgo, y ninguna empresa puede garantizar la protección total del capital. 
  Sin embargo, mitigamos el riesgo mediante diversificación de ingresos, operación liviana, fuertes alianzas locales, 
  reportes transparentes, tecnología escalable, la opción de revenue-share para retornos más rápidos, 
  y múltiples posibles rutas de salida a medida que la plataforma crece. 
  Estos mecanismos mejoran notablemente la seguridad del capital sin perder el potencial de crecimiento.
</p>
<h6 class="fw-bold mt-3">15. ¿Qué protección legal tienen los inversionistas?</h6>
<p class="small text-muted">
  La protección del inversionista proviene de la estructura corporativa, contratos formales y 
  gobernanza clara. Ofrecemos contratos vinculantes (equity, SAFE o nota convertible), 
  registro oficial en el cap table, claridad sobre dilución, derechos de información y voto, 
  reportes estructurados, derechos proporcionales en eventos de salida o liquidación, 
  y acuerdos ejecutables bajo la ley corporativa costarricense. 
  Esto asegura reconocimiento legal y protección en los escenarios clave.
</p>
<section class="mb-5" id="estructura-legal">
  <div class="section-label">Estructura Legal</div>
  <h2 class="section-title">Estructura Corporativa y Protección al Inversionista</h2>
  <p class="section-subtitle">Cómo se establece legalmente la propiedad y los derechos.</p>

  <div class="card-soft p-4">

    <h6 class="fw-bold mt-3">1. Entidad Corporativa: S.R.L.</h6>
    <p class="small text-muted">
      Operamos bajo una Sociedad de Responsabilidad Limitada (S.R.L.), equivalente a una LLC, 
      con flexibilidad para inversionistas y protección de responsabilidad.
    </p>

    <h6 class="fw-bold mt-3">2. Unidades de Participación</h6>
    <p class="small text-muted">
      Los inversionistas reciben unidades de participación registradas legalmente, que representan
      su porcentaje exacto en la empresa.
    </p>

    <h6 class="fw-bold mt-3">3. Cap Table Oficial</h6>
    <p class="small text-muted">
      Toda la propiedad se registra en un cap table formal para garantizar transparencia y protección legal.
    </p>

    <h6 class="fw-bold mt-3">4. Contratos para Inversionistas</h6>
    <p class="small text-muted">
      Se utilizan contratos de equity, SAFEs, notas convertibles o revenue-share, con derechos,
      dilución, cláusulas de salida y protecciones claras.
    </p>

    <h6 class="fw-bold mt-3">5. Derechos de Información y Voto</h6>
    <p class="small text-muted">
      Dependiendo del nivel, los inversionistas reciben reportes, participación estratégica,
      y derechos de voto limitados en decisiones mayores.
    </p>

    <h6 class="fw-bold mt-3">6. Derechos de Salida y Liquidación</h6>
    <p class="small text-muted">
      En adquisiciones, ventas parciales o liquidaciones, el inversionista recibe su proporción legal.
    </p>

    <h6 class="fw-bold mt-3">7. Respaldo Legal</h6>
    <p class="small text-muted">
      Todos los contratos son ejecutables bajo la ley corporativa costarricense,
      ofreciendo protección real y verificable.
    </p>

  </div>
</section>

  </div>
</section>
<section class="mb-5" id="resumen-terminos">
  <div class="section-label">Términos</div>
  <h2 class="section-title">Resumen de Términos de Inversión</h2>
  <p class="section-subtitle">
    Una vista clara en una página de cómo está estructurada la inversión, 
    qué buscamos levantar y cómo participa el inversionista en el upside.
  </p>

  <div class="card-soft p-4">

    <h6 class="fw-bold mt-2">1. Tipo de inversión</h6>
    <p class="small text-muted">
      Inversión ángel en etapa temprana, principalmente basada en equity, con opción de 
      estructurar un componente híbrido de revenue-share para inversionistas orientados a flujo de caja.
    </p>

    <h6 class="fw-bold mt-2">2. Montos y porcentaje de participación</h6>
    <p class="small text-muted">
      Seed Partner: alrededor de $10,000 → ≈3% equity. Growth Partner: alrededor de $25,000 → ≈7% equity.
      Strategic Partner: alrededor de $50,000 → hasta 12% equity. Los porcentajes exactos dependen de la 
      tracción y del nivel de involucramiento del inversionista.
    </p>

    <h6 class="fw-bold mt-2">3. Valuación</h6>
    <p class="small text-muted">
      Rango de valuación inicial objetivo: $300,000–$400,000 USD (post-money), realista y diseñado 
      para permitir futuras rondas sin fricción.
    </p>

    <h6 class="fw-bold mt-2">4. Opción de revenue-share</h6>
    <p class="small text-muted">
      5–10% de los ingresos netos de la plataforma hasta recuperar 2–3× la inversión inicial; 
      luego el revenue-share termina o puede reducirse a un porcentaje residual si se acuerda.
    </p>

    <h6 class="fw-bold mt-2">5. Uso del capital</h6>
    <p class="small text-muted">
      Equipo de ventas y alianzas, desarrollo del marketplace y reservas, marketing local 
      (mapas, QR, señalización), integración del asistente de IA y expansión a todas las playas 
      del Caribe Sur, manteniendo una estructura de costos liviana.
    </p>

    <h6 class="fw-bold mt-2">6. Horizonte de retorno esperado</h6>
    <p class="small text-muted">
      Retornos por revenue-share entre 6–18 meses tras activar monetización. 
      Retornos por equity en un horizonte de 2–6 años mediante adquisiciones, buyouts o rondas mayores.
    </p>

    <h6 class="fw-bold mt-2">7. Estructura legal y protección</h6>
    <p class="small text-muted">
      S.R.L. costarricense (equivalente a LLC), unidades de participación en un cap table formal, 
      contratos vinculantes para inversionistas (equity/SAFE/nota convertible/revenue-share), 
      términos claros de dilución y salida, y ejecutabilidad bajo la ley corporativa costarricense 
      con reportes transparentes.
    </p>

    <h6 class="fw-bold mt-2">8. Principales riesgos</h6>
    <p class="small text-muted">
      Velocidad de adopción, estacionalidad, posibles competidores y riesgo de ejecución, 
      mitigados mediante diversificación de ingresos, costos fijos bajos, presencia local fuerte 
      y un roadmap de IA diferenciador.
    </p>

  </div>
</section>
<section class="mb-5" id="uso-del-capital">
  <div class="section-label">Uso del Capital</div>
  <h2 class="section-title">Cómo se invertirá la ronda de $50,000</h2>
  <p class="section-subtitle">
    Plan estratégico de 6–12 meses para lanzar, escalar y llegar a que el proyecto sea
    autosostenible con ingresos recurrentes.
  </p>

  <div class="row g-4">
    <!-- IZQUIERDA: texto -->
    <div class="col-lg-6">
      <div class="card-soft p-4 h-100">
        <h6 class="fw-bold">1. Ventas &amp; Adquisición de Socios — $15,000 (30%)</h6>
        <p class="small text-muted">
          Equipo de ventas, transporte, comisiones, materiales comerciales y cierre de los primeros
          150–200 negocios (restaurantes, tours, servicios).
        </p>

        <h6 class="fw-bold mt-3">2. Marketing &amp; Presencia Física — $10,000 (20%)</h6>
        <p class="small text-muted">
          Rótulos, mapas, brochures, exhibidores en hoteles y stickers para autos/negocios. Objetivo:
          que todo turista vea la marca al llegar al Caribe.
        </p>

        <h6 class="fw-bold mt-3">3. Desarrollo del Producto — $12,000 (24%)</h6>
        <p class="small text-muted">
          Mejoras al marketplace, panel de socios, sistema de reservas, integración con WhatsApp
          y preparación técnica para el asistente de IA.
        </p>

        <h6 class="fw-bold mt-3">4. Producción de Contenido — $6,000 (12%)</h6>
        <p class="small text-muted">
          Fotografía profesional, video de tours, contenido para “things to do” y SEO por playa,
          más material para redes y hoteles.
        </p>

        <h6 class="fw-bold mt-3">5. Operaciones &amp; Reserva — $5,000 (10%)</h6>
        <p class="small text-muted">
          Contabilidad, legal, hosting, traslados y colchón de imprevistos para que el proyecto no
          se detenga por gastos inesperados.
        </p>
      </div>
    </div>

    <!-- DERECHA: pie chart -->
    <div class="col-lg-6 d-flex flex-column align-items-center justify-content-center">
      <div class="pie-container"></div>

      <div class="pie-legend mt-3">
        <div><span style="background:#007bff;"></span> Ventas &amp; Adquisición de Socios — 30%</div>
        <div><span style="background:#00c4a7;"></span> Marketing &amp; Presencia Física — 20%</div>
        <div><span style="background:#ff9800;"></span> Desarrollo del Producto — 24%</div>
        <div><span style="background:#9c27b0;"></span> Producción de Contenido — 12%</div>
        <div><span style="background:#e91e63;"></span> Operaciones &amp; Reserva — 10%</div>
      </div>
    </div>
  </div>
</section>




      <!-- CONTACTO INVERSOR -->
      <section id="contacto-inversor" class="mb-4">
        <div class="contact-card">
          <div class="contact-card-inner">
            <div class="row g-4 align-items-center">
              <div class="col-md-7">
                <h3 class="fw-bold mb-2">¿Te interesa explorar una inversión?</h3>
                <p class="small mb-3">
                  Buscamos aliados estratégicos que entiendan el potencial del Caribe Sur, el valor del turismo
                  y el impacto de una plataforma digital con IA aplicada a un destino específico.
                </p>
                <ul class="small mb-3">
                  <li>Tickets posibles desde montos moderados (ej: $10K, $25K, $50K).</li>
                  <li>Estructuras posibles: participación en ingresos, equity o nota convertible.</li>
                  <li>Reporte periódico de métricas: negocios activos, MRR, reservas, uso del asistente de IA.</li>
                </ul>
              </div>
              <div class="col-md-5">
                <div class="card border-0 bg-white bg-opacity-10 text-sm p-3">
                  <p class="small mb-2">Contacto directo:</p>
                  <p class="mb-2">
                    <i class="fa-solid fa-envelope me-2"></i>
                    <a href="mailto:investors@costaricacaribbean.com"
                       class="link-light text-decoration-underline">investors@costaricacaribbean.com@costaricacaribbean.com</a>
                  </p>
                  <p class="mb-2">
                    <i class="fa-brands fa-whatsapp me-2"></i>
                    <a href="https://wa.me/50688902444"
                       class="link-light text-decoration-underline"
                       target="_blank" rel="noopener">
                      WhatsApp — CostaRicaCaribbean
                    </a>
                  </p>
                  <p class="small mb-0">
                    También podemos compartir un resumen financiero detallado y demo de la plataforma bajo solicitud.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

    </div>
  </main>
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

<a href="https://wa.me/50688902444"
   class="whatsapp-float"
   target="_blank"
   aria-label="Chat on WhatsApp">
   <i class="fa-brands fa-whatsapp"></i>
</a>
  <!-- Bootstrap JS (if not already loaded globally) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</body>
</html>

