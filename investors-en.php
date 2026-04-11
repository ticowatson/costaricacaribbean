<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Investors | CostaRicaCaribbean.com</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <!-- Bootstrap -->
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

    .card-soft {
      border-radius: 1rem;
      border: 1px solid #e5e7eb;
      background: #ffffff;
      box-shadow: 0 10px 40px rgba(15, 23, 42, 0.04);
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

    .contact-card {
      background: radial-gradient(circle at top left, #00c4a7 0, #007bff 35%, #0f172a 95%);
      color: #e5e7eb;
      border-radius: 1.25rem;
      padding: 2rem;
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

<!-- HERO -->
<section class="hero-investors">
  <div class="container">
    <div class="hero-pill">
      <i class="fa-solid fa-location-dot"></i>&nbsp; Costa Rica – South Caribbean
    </div>
    <h1 class="fw-bold mb-2">Investors · CostaRicaCaribbean.com</h1>
    <p class="mb-4" style="max-width:700px;margin:auto;">
      We are building the digital platform that organizes restaurants, activities, tours,
      local services, and lodging across the entire South Caribbean of Costa Rica.  
      A hybrid model of monthly memberships, booking commissions, strategic advertising
      and — in the next phase — a dedicated <strong>AI assistant</strong> capable of answering:
      <em>“What should I do today in the Caribbean?”</em>
    </p>

    <div class="hero-cta">
        <a href="index.php" class="btn btn-outline-light btn-sm">Home</a>
      <a href="#model" class="btn btn-outline-light btn-sm">Business Model</a>
      <a href="#projections" class="btn btn-outline-light btn-sm">Projections</a>
      <a href="#contact-investor" class="btn btn-outline-light btn-sm">Contact</a>
    </div>
  </div>
</section>

<!-- MAIN -->
<main class="py-5">
     <div class="container">
  <section class="mb-5" id="opportunity">
      <div class="row g-4 align-items-start">

        <!-- LEFT COLUMN -->
        <div class="col-lg-6">
          <div class="section-label">Opportunity</div>
          <h2 class="section-title">The South Caribbean has tourism — but no unified platform.</h2>

          <p class="section-subtitle">
            Manzanillo, Puerto Viejo, Cocles, Playa Chiquita, Punta Uva and Cahuita attract thousands of tourists every year.
            However, information is fragmented across Instagram, Google Maps, old blogs, Facebook groups,
            WhatsApp chats and word-of-mouth.
          </p>

          <ul class="list-unstyled small mb-3">
            <li class="mb-2">
              <i class="fa-solid fa-circle-check text-success me-2"></i>
              Local businesses lack a professional tool to showcase themselves and attract customers consistently.
            </li>
            <li class="mb-2">
              <i class="fa-solid fa-circle-check text-success me-2"></i>
              Travelers waste time searching for information, prices, hours and trustworthy recommendations.
            </li>
            <li class="mb-2">
              <i class="fa-solid fa-circle-check text-success me-2"></i>
              There is no unified digital layer organizing food, tours, activities, services and lodging
              by beach, interest or budget.
            </li>
          </ul>

          <p class="small text-muted mb-0">
            CostaRicaCaribbean.com exists to become that “digital brain” of the South Caribbean —
            starting as a structured directory and evolving into an intelligent booking platform powered by a
            <strong>Caribbean-focused AI assistant.</strong>
          </p>
        </div>

        <!-- RIGHT COLUMN — Metrics + Key Market Insights -->
        <div class="col-lg-6">
           
          <div class="card-soft p-3 p-md-4 h-100">

            <!-- METRICS GRID -->
       <!-- KEY MARKET INSIGHTS -->
            <h4 class="fw-bold mb-2">Key Market Insights</h4>

            <p class="small text-muted">
              The South Caribbean is experiencing rapid tourism growth and a strong shift
              toward digital-first discovery, yet still lacks a unified platform connecting
              tourists with restaurants, tours, and local services.
            </p>

            <ul class="small text-muted ps-3 mb-0" style="line-height:1.7;">
              <li><strong>3–5 million visitors</strong> enter Costa Rica each year.</li>
              <li><strong>Over 150,000 annual visitors</strong> annually in the South Caribbean corridor.</li>
              <li><strong>300+ restaurants</strong> and <strong>250+ tours/services</strong> lack
                  centralized digital presence.</li>
              <li>Travelers rely heavily on <strong>QR codes, Google Maps, and WhatsApp</strong>.</li>
              <li>There is <strong>no dominant platform</strong> organizing the region.</li>
            </ul>

            <!-- DIVIDER (optional) -->
            <hr class="divider-soft">
           <div class="row g-3 mb-3">

              <div class="col-6">
                <div class="tag">
                  <i class="fa-solid fa-plane-arrival"></i> Tourism
                </div>
                <div class="metric-number">+150K</div>
                <div class="metric-label">
                  Annual visitors between Limón and the South Caribbean (estimated)
                </div>
              </div>

              <div class="col-6">
                <div class="tag">
                  <i class="fa-solid fa-utensils"></i> Businesses
                </div>
                <div class="metric-number">200–300</div>
                <div class="metric-label">
                  Restaurants, tours and local services with marketing potential
                </div>
              </div>

              <div class="col-6">
                <div class="tag">
                  <i class="fa-solid fa-globe"></i> Behavior
                </div>
                <div class="metric-number">+70%</div>
                <div class="metric-label">
                  Travelers planning activities directly from their phone
                </div>
              </div>

              <div class="col-6">
                <div class="tag">
                  <i class="fa-solid fa-receipt"></i> Monetization
                </div>
                <div class="metric-number">₡10K–₡30K</div>
                <div class="metric-label">
                  Monthly membership per business, plus commissions
                </div>
              </div>

            </div>
      

          </div>
        </div>

      </div>
    </section>


<!-- BUSINESS MODEL -->
<section class="mb-5" id="business-model" class="model">
  <div class="section-label">Business Model</div>
  <h2 class="section-title">Memberships + commissions + advertising + AI.</h2>
  <p class="section-subtitle">
    A hybrid model that combines recurring B2B revenue with marketplace commissions,
    and in the next phase, AI-powered products.
  </p>

  <!-- Quick list of how the business works -->
  <ul class="small text-muted mb-3" style="line-height:1.7;">
    <li>Recurring B2B revenue (monthly memberships).</li>
    <li>Commission model for each booked activity or tour.</li>
    <li>Advertising and sponsorships in high-visibility sections of the site.</li>
    <li>Printed tourist maps with QR codes leading to the platform.</li>
    <li>Hotel partnerships for direct exposure and referrals.</li>
    <li>Local services directory (health, wellness, transportation, emergencies, etc.).</li>
    <li>Premium listings with better position and visibility.</li>
    <li>User traffic driven by blogs, SEO and local marketing.</li>
  </ul>

  <div class="row g-4">
    <!-- Memberships -->
    <div class="col-md-6 col-lg-3">
      <div class="card-soft h-100 p-3">
<h6 class="fw-bold mb-1">
  <i class="fa-solid fa-id-card-clip me-1 text-primary"></i> Memberships
</h6>
<p class="small text-muted mb-2">
  Regular Plan: ₡12,000 / month · Growth Plan: ₡19,500 / month · Tour Plan: ₡0 / month (commission-based).
</p>
<ul class="small ps-3 mb-0">
  <li>Regular: ₡12,000/mo · basic listing, WhatsApp contact and map.</li>
  <li>Growth: ₡20,000/mo · full profile with photos, menu/services, map, social media and better positioning.</li>
  <li>Tours: ₡0/mo · only pay a commission per confirmed booking.</li>
</ul>

      </div>
    </div>

    <!-- Commissions -->
    <div class="col-md-6 col-lg-3">
      <div class="card-soft h-100 p-3">
     <h6 class="fw-bold mb-1">
  <i class="fa-solid fa-hand-holding-dollar me-1 text-success"></i> Commissions
</h6>
<p class="small text-muted mb-2">
  15–20% per reservation for tours and activities. Tour-only partners pay <strong>₡0/month</strong> and only share commission on successful bookings.
</p>
<ul class="small ps-3 mb-0">
  <li>Own booking form</li>
  <li>Centralized payments (Stripe / bank)</li>
  <li>Internal reservation dashboard</li>
</ul>

      </div>
    </div>

    <!-- Advertising -->
    <div class="col-md-6 col-lg-3">
      <div class="card-soft h-100 p-3">
        <h6 class="fw-bold mb-1"><i class="fa-solid fa-rectangle-ad me-1 text-warning"></i> Advertising</h6>
        <p class="small text-muted mb-2">Banners, printed maps, highlighted placements.</p>
        <ul class="small ps-3 mb-0">
          <li>On-site banner ads</li>
          <li>Printed tourist maps with ads</li>
          <li>Partnerships with hotels and cabinas</li>
        </ul>
      </div>
    </div>

    <!-- Future AI -->
    <div class="col-md-6 col-lg-3">
      <div class="card-soft h-100 p-3">
        <h6 class="fw-bold mb-1"><i class="fa-solid fa-robot me-1 text-info"></i> AI · Next phase</h6>
        <p class="small text-muted mb-2">Caribbean-specialized AI assistant.</p>
        <ul class="small ps-3 mb-0">
          <li>“Caribbean AI Concierge” for tourists</li>
          <li>AI that helps businesses reply to messages and adjust prices</li>
          <li>Premium plans with AI included</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- PROJECTIONS -->
<!-- PROJECTIONS -->
<section class="mb-5" id="projections">
  <div class="section-label">Numbers & Scalability</div>
  <h2 class="section-title">Realistic projections (12–24 months).</h2>
  <p class="section-subtitle">
    The numbers below are conservative estimates based on business density per beach
    and gradual sales growth. They do not yet include AI-related revenue from later phases.
  </p>

  <div class="row g-4">
    <div class="col-lg-6">
      <div class="card-soft p-3 p-md-4 h-100">
        <h6 class="fw-bold mb-3">
          <i class="fa-solid fa-chart-line me-1 text-primary"></i>
          12-month scenario (conservative)
        </h6>
        <ul class="small mb-3">
          <li>60 businesses on Regular Plan · ₡12,000/mo = <strong>₡720,000</strong></li>
          <li>40 businesses on Growth Plan · ₡20,000/mo = <strong>₡800,000</strong></li>
        </ul>
        <p class="small mb-1">
          <strong>Total membership revenue:</strong> ≈ <strong>₡1,520,000 / month</strong>
        </p>
        <p class="small mb-3">
          If we process only 3 tours per day at $50 with 20% commission:
          ≈ $900/month extra (≈₡450,000).
        </p>
        <div class="divider-soft"></div>
        <p class="small fw-semibold mb-1">Estimated total revenue (12 months):</p>
        <p class="small mb-0">
          <strong>≈ ₡1,970,000 / month</strong> (around $3,800/month), with organic growth
          as more beaches, businesses and commissions are added.
        </p>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="card-soft p-3 p-md-4 h-100">
        <h6 class="fw-bold mb-3">
          <i class="fa-solid fa-mountain-sun me-1 text-success"></i>
          24-month scenario (expansion)
        </h6>
        <ul class="small mb-3">
          <li>120 businesses on Regular Plan (all beaches) · ₡12,000/mo = <strong>₡1,440,000</strong></li>
          <li>80 businesses on Growth Plan · ₡20,000/mo = <strong>₡1,600,000</strong></li>
          <li>40 tour-focused or marketplace-active businesses with constant bookings</li>
        </ul>
        <p class="small mb-2">
          <strong>Memberships:</strong> ≈ <strong>₡3,040,000 / month</strong>
        </p>
        <p class="small mb-2">
          <strong>Booking commissions:</strong> with 8–10 tours booked per day,
          monthly extra revenue can easily reach <strong>$3,000–$5,000</strong>.
        </p>
        <div class="divider-soft"></div>
        <p class="small fw-semibold mb-1">Estimated total revenue (24 months):</p>
        <p class="small mb-0">
          Target range: <strong>$8,000–$12,000 / month</strong>, not including future AI products
          that can unlock high-value premium plans.
        </p>
      </div>
    </div>
  </div>
</section>


<!-- ROADMAP + AI -->
<section class="mb-5" id="roadmap-ai">
  <div class="row g-4 align-items-start">

    <div class="col-lg-6">
      <div class="section-label">Roadmap</div>
      <h2 class="section-title">12–24 months: from structured directory to “Caribbean AI Concierge”.</h2>
      <p class="section-subtitle">
        The vision isn’t just listing businesses. It’s building an intelligent layer on top of the Caribbean,
        where tourists and businesses interact through an AI assistant that understands beaches, weather,
        activities, schedules, transportation and visitor preferences.
      </p>

      <div class="roadmap-step">
        <h6 class="fw-bold mb-1">0–6 months · Directory consolidation</h6>
        <p class="small mb-1">
          Onboard key businesses (restaurants, tours, services), secure hotel partnerships,
          stabilize the website experience and admin panels.
        </p>
        <ul class="small ps-3 mb-1">
          <li>Minimum 50–80 active businesses</li>
          <li>Strong “Things to Do” content by beach</li>
          <li>Organic traffic + local partnerships</li>
        </ul>
      </div>

      <div class="roadmap-step">
        <h6 class="fw-bold mb-1">6–12 months · Marketplace & bookings</h6>
        <p class="small mb-1">
          Activate bookings for selected activities and begin managing payment flow
          and confirmations through the platform.
        </p>
        <ul class="small ps-3 mb-1">
          <li>Unified booking form</li>
          <li>Commission per tour sold</li>
          <li>Dashboard with booking and customer history</li>
        </ul>
      </div>

      <div class="roadmap-step">
        <h6 class="fw-bold mb-1">12–24 months · Caribbean AI Concierge</h6>
        <p class="small mb-1">
          Integrate AI to transform the site into a conversational assistant where travelers can ask:
        </p>
        <p class="small fst-italic mb-1">
          “I’m traveling with my family to Punta Uva — what can we do tomorrow with kids, without spending too much?”
        </p>
        <ul class="small ps-3 mb-1">
          <li>AI recommends activities, restaurants and services filtered by beach, weather and budget.</li>
          <li>Direct booking or WhatsApp button for each suggestion.</li>
          <li>For businesses: AI that writes descriptions, answers FAQs and suggests pricing adjustments.</li>
        </ul>
        <p class="small mb-0">
          Depending on investment level, this phase can be accelerated and become the main competitive advantage
          against any generic travel guide.
        </p>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="card-soft p-3 p-md-4 h-100">
        <h6 class="fw-bold mb-3"><i class="fa-solid fa-lightbulb me-1 text-warning"></i> Why AI makes sense here</h6>
        <ul class="small mb-3">
          <li class="mb-2">
            <strong>Very specific context:</strong> few beaches but many combinations (rain, kids, couples, budget, transportation).
          </li>
          <li class="mb-2">
            <strong>Small businesses:</strong> they don’t have time or expertise for professional digital marketing.
          </li>
          <li class="mb-2">
            <strong>WhatsApp is the standard:</strong> AI can draft messages, responses and flows for each business.
          </li>
          <li class="mb-2">
            <strong>First-party data:</strong> over time the system learns who books what, on which beach, and when —
            enabling recommendations better than any generic blog.
          </li>
        </ul>

        <div class="divider-soft"></div>

        <h6 class="fw-bold mb-2">Possible future AI product lines:</h6>
        <ul class="small mb-1">
          <li><strong>AI Pro Plan for businesses:</strong> text, translations, price suggestions, quick replies.</li>
          <li><strong>“Travel AI Chat” for tourists:</strong> embedded chat on the website, shareable via QR in hotels and maps.</li>
          <li><strong>Predictive analytics:</strong> suggest promo timing based on demand and seasonality.</li>
        </ul>
        <p class="small text-muted mb-0">
          In summary: the directory and marketplace generate cash; AI creates a moat and long-term upside.
        </p>
      </div>
    </div>

  </div>
</section>

<!-- USE OF FUNDS -->
<section class="mb-5" id="use-of-funds">
  <div class="section-label">Use of Funds</div>
  <h2 class="section-title">How will the capital be used?</h2>
  <p class="section-subtitle">
    The goal is not to burn money on massive campaigns — but to build a solid base of businesses in the South Caribbean,
    optimize product and open the door to the AI phase.
  </p>

  <div class="row g-4">
    <div class="col-md-6 col-lg-3">
      <div class="card-soft h-100 p-3">
        <h6 class="fw-bold mb-1"><i class="fa-solid fa-user-tie me-1 text-primary"></i> Sales team</h6>
        <p class="small mb-0">
          1–2 people focused on closing memberships with restaurants, tours and services beach by beach.
        </p>
      </div>
    </div>

    <div class="col-md-6 col-lg-3">
      <div class="card-soft h-100 p-3">
        <h6 class="fw-bold mb-1"><i class="fa-solid fa-laptop-code me-1 text-success"></i> Development & UX</h6>
        <p class="small mb-0">
          Improvements to admin panels, booking system and technical preparation for the AI assistant.
        </p>
      </div>
    </div>

    <div class="col-md-6 col-lg-3">
      <div class="card-soft h-100 p-3">
        <h6 class="fw-bold mb-1"><i class="fa-solid fa-map-location-dot me-1 text-warning"></i> Local marketing</h6>
        <p class="small mb-0">
          Printed maps, signage, hotel partnerships, QR placement in strategic spots.
        </p>
      </div>
    </div>

    <div class="col-md-6 col-lg-3">
      <div class="card-soft h-100 p-3">
        <h6 class="fw-bold mb-1"><i class="fa-solid fa-robot me-1 text-info"></i> AI phase</h6>
        <p class="small mb-0">
          Integrations with LLMs, infrastructure and design of the “Caribbean AI Concierge”.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- INVESTMENT STRUCTURE -->
<section class="mb-5" id="investment">
  <div class="section-label">Investment Structure</div>
  <h2 class="section-title">How much we're raising and what investors get.</h2>
  <p class="section-subtitle">
    At this stage we are seeking one or several angel investors to accelerate sales,
    consolidate the marketplace and fast-track the AI phase. In return we offer direct participation
    in the company (equity) and, in some cases, the option for a revenue-share mechanism.
  </p>

  <div class="row g-4">
    <div class="col-md-6 col-lg-4">
      <div class="card-soft p-3 h-100">
        <h6 class="fw-bold mb-1">Option 1 · Seed Partner</h6>
        <p class="small text-muted mb-2">Typical ticket: <strong>$10,000 USD</strong></p>
        <ul class="small ps-3 mb-2">
          <li>Estimated equity: <strong>3%</strong>.</li>
          <li>Role: Support the first 12 months of growth.</li>
          <li>Ideal for angel investors familiar with the region or tourism sector.</li>
        </ul>
        <p class="small text-muted mb-0">
          Implied valuation in the $300K–$400K range (adjustable based on traction).
        </p>
      </div>
    </div>

    <div class="col-md-6 col-lg-4">
      <div class="card-soft p-3 h-100">
        <h6 class="fw-bold mb-1">Option 2 · Growth Partner</h6>
        <p class="small text-muted mb-2">Typical ticket: <strong>$25,000 USD</strong></p>
        <ul class="small ps-3 mb-2">
          <li>Estimated equity: <strong>7%</strong>.</li>
          <li>Role: Accelerate sales, commercial team and expansion to all beaches.</li>
          <li>Meaningful involvement in strategic decisions.</li>
        </ul>
        <p class="small text-muted mb-0">
          Designed for a more engaged investor or a small fund/club deal.
        </p>
      </div>
    </div>

    <div class="col-md-6 col-lg-4">
      <div class="card-soft p-3 h-100">
        <h6 class="fw-bold mb-1">Option 3 · Strategic Partner</h6>
        <p class="small text-muted mb-2">Typical ticket: <strong>$50,000 USD</strong></p>
        <ul class="small ps-3 mb-2">
          <li>Estimated equity: <strong>up to 12%</strong>.</li>
          <li>Role: Long-term strategic partner for scaling AI, product and marketing.</li>
          <li>Possible informal seat in the advisory/oversight committee.</li>
        </ul>
        <p class="small text-muted mb-0">
          For higher amounts or more complex structures (SAFE, convertible note, revenue share),
          terms are evaluated case by case.
        </p>
      </div>
    </div>
  </div>

  <p class="small text-muted mt-3">
    Note: percentages and amounts adjust based on real metrics (MRR, bookings, traction)
    and investor involvement. The goal is a win–win agreement: capital accelerates the building of the
    “Caribbean AI Concierge”, and the investor participates in the company’s growth and long-term value.
  </p>
</section>

<section class="mb-5" id="faq">
  <div class="section-label">FAQ</div>
  <h2 class="section-title">Investor Frequently Asked Questions</h2>
  <p class="section-subtitle">
    Clear answers to the most common questions investors ask before joining a digital tourism project like ours.
  </p>

  <div class="card-soft p-4">

    <h6 class="fw-bold mt-3">1. How do investors make money?</h6>
    <p class="small text-muted">
      Through equity appreciation, exit events, optional revenue-share structures, and potential dividends if the company becomes highly profitable.
    </p>

    <h6 class="fw-bold mt-3">2. What equity percentage do investors receive?</h6>
    <p class="small text-muted">
      We offer early-stage tiers: $10k → ~3%, $25k → ~7%, and $50k → up to 12%. Percentages may adjust based on traction and investor involvement.
    </p>

    <h6 class="fw-bold mt-3">3. What valuation are you using?</h6>
    <p class="small text-muted">
      We are targeting an early-stage valuation in the $300k–$400k range. Simple and realistic to keep the company fundable.
    </p>

    <h6 class="fw-bold mt-3">4. What if an investor wants revenue instead of equity?</h6>
    <p class="small text-muted">
      We offer revenue-share options: 5–10% of net platform revenue until 2–3× return is reached, then the agreement ends.
    </p>

    <h6 class="fw-bold mt-3">5. When do investors realistically see a return?</h6>
    <p class="small text-muted">
      6–18 months for revenue-share; 2–6 years for equity-based returns depending on growth, bookings and strategic opportunities.
    </p>

    <h6 class="fw-bold mt-3">6. What are you using the investment for?</h6>
    <p class="small text-muted">
      Sales, marketplace development, hotel partnerships, marketing, AI tools, and expansion across all beaches.
    </p>

    <h6 class="fw-bold mt-3">7. What are the main risks?</h6>
    <p class="small text-muted">
      Adoption speed, tourism seasonality, potential competitors, and execution risk. Mitigated through strong local presence and diversification.
    </p>

    <h6 class="fw-bold mt-3">8. How big is the potential market?</h6>
<p class="small text-muted">
  150k+ annual visitors, 200–300 potential businesses, high WhatsApp usage, and near-zero competition in the region.
</p>

    <h6 class="fw-bold mt-3">9. What is your long-term vision?</h6>
    <p class="small text-muted">
      To build the digital infrastructure of the South Caribbean, powered by a travel-specific AI assistant (“Caribbean AI Concierge”).
    </p>

    <h6 class="fw-bold mt-3">10. How can investors track progress?</h6>
    <p class="small text-muted">
      Monthly metrics, quarterly calls, and dashboard access. Transparency is a core value.
    </p>

    <h6 class="fw-bold mt-3">11. Can investors be involved operationally?</h6>
    <p class="small text-muted">
      Yes, especially in tourism, marketing, sales, hospitality or tech strategy. Daily operations remain with the core team.
    </p>

    <h6 class="fw-bold mt-3">12. Can multiple investors join?</h6>
    <p class="small text-muted">
      Yes — single angel, multiple angels, or a strategic investor. We keep the cap table simple.
    </p>
<h6 class="fw-bold mt-3">13. How can equity investors receive their money back if there are no monthly payments?</h6>
<p class="small text-muted">
  Equity investors get paid when a <strong>liquidity event</strong> occurs — not through monthly revenue. These events typically happen within <strong>2–6 years</strong> for digital marketplaces. Liquidity events include full acquisition, partial acquisition, investor buyouts during bigger rounds, secondary share sales, or profit distributions once the company becomes highly profitable. Equity is a long-term return that becomes valuable as the platform grows and achieves market dominance.
</p>
<h6 class="fw-bold mt-3">14. How do you protect investor capital?</h6>
<p class="small text-muted">
  Startup investments always involve risk, and no company can guarantee full protection of capital. 
  However, we mitigate risk through diversified revenue streams, a lean cost structure, strong local partnerships, 
  transparent reporting, scalable technology, an optional revenue-share structure for faster returns, 
  and multiple potential exit opportunities as the platform grows. 
  These mechanisms significantly improve investment security without compromising long-term upside.
</p>
<h6 class="fw-bold mt-3">15. What legal protections do investors have?</h6>
<p class="small text-muted">
  Investor protection comes from corporate structure, legal agreements and clear governance. 
  We provide binding ownership contracts (equity, SAFE or convertible note), official cap table 
  registration, transparent dilution terms, voting and information rights, structured reporting, 
  proportional exit/liquidation rights, and enforceable agreements under Costa Rican corporate law. 
  These measures ensure investors are legally recognized and protected in all major scenarios.
</p>

  </div>
</section>
<section class="mb-5" id="legal-structure">
  <div class="section-label">Legal Structure</div>
  <h2 class="section-title">Corporate Structure & Investor Protection</h2>
  <p class="section-subtitle">How ownership, rights, and protections are legally established.</p>

  <div class="card-soft p-4">

    <h6 class="fw-bold mt-3">1. Corporate Entity: S.R.L.</h6>
    <p class="small text-muted">
      We operate under a Sociedad de Responsabilidad Limitada (S.R.L.), the Costa Rican equivalent of an LLC.
      It offers liability protection, flexible ownership, and easier investor onboarding.
    </p>

    <h6 class="fw-bold mt-3">2. Ownership Through Participation Units</h6>
    <p class="small text-muted">
      Investors receive legally registered participation units, representing their exact ownership percentage.
    </p>

    <h6 class="fw-bold mt-3">3. Cap Table Management</h6>
    <p class="small text-muted">
      All ownership is recorded in a formal cap table to ensure transparency, accuracy, and legal protection.
    </p>

    <h6 class="fw-bold mt-3">4. Investor Agreements</h6>
    <p class="small text-muted">
      Investors sign equity agreements, SAFE contracts, convertible notes, or revenue-share agreements,
      each defining rights, dilution, exit terms, and protections.
    </p>

    <h6 class="fw-bold mt-3">5. Voting & Information Rights</h6>
    <p class="small text-muted">
      Depending on investment tier, investors receive reporting access, strategic participation,
      and limited voting rights for major decisions.
    </p>

    <h6 class="fw-bold mt-3">6. Exit & Liquidation Rights</h6>
    <p class="small text-muted">
      Investors receive their proportional share during acquisitions, partial sales, or liquidation events.
    </p>

    <h6 class="fw-bold mt-3">7. Legal Enforcement</h6>
    <p class="small text-muted">
      All agreements are enforceable under Costa Rican corporate law, ensuring real legal protection.
    </p>

  </div>
</section>
<section class="mb-5" id="key-terms">
  <div class="section-label">Terms</div>
  <h2 class="section-title">Investment Terms Summary</h2>
  <p class="section-subtitle">
    A clear one-page snapshot of how the investment is structured,
    how much we are raising, and how the investor participates in the upside.
  </p>

  <div class="card-soft p-4">

    <h6 class="fw-bold mt-2">1. Type of investment</h6>
    <p class="small text-muted">
      Early-stage angel investment, primarily equity-based, with the option
      to structure a hybrid revenue-share component for investors focused on cash flow.
    </p>

    <h6 class="fw-bold mt-2">2. Ticket sizes and ownership</h6>
    <p class="small text-muted">
      Seed Partner: around $10,000 → ≈3% equity. Growth Partner: around $25,000 → ≈7% equity.
      Strategic Partner: around $50,000 → up to 12% equity. Exact percentages depend on traction
      and the investor’s level of involvement.
    </p>

    <h6 class="fw-bold mt-2">3. Valuation</h6>
    <p class="small text-muted">
      Target initial post-money valuation range: $300,000–$400,000 USD — realistic,
      and designed to allow future rounds without friction.
    </p>

    <h6 class="fw-bold mt-2">4. Revenue-share option</h6>
    <p class="small text-muted">
      5–10% of net platform revenue until 2–3× the initial investment is returned;
      afterwards the revenue-share ends, or may be reduced to a small residual percentage if agreed.
    </p>

    <h6 class="fw-bold mt-2">5. Use of capital</h6>
    <p class="small text-muted">
      Sales and partnerships team, marketplace and booking development, local marketing
      (maps, QR codes, signage), AI assistant integration, and expansion to all beaches
      in the South Caribbean — while keeping a lean cost structure.
    </p>

    <h6 class="fw-bold mt-2">6. Expected return horizon</h6>
    <p class="small text-muted">
      Revenue-share returns: roughly 6–18 months after monetization is activated.
      Equity returns: 2–6 year horizon via acquisitions, buyouts or larger funding rounds.
    </p>

    <h6 class="fw-bold mt-2">7. Legal structure & protection</h6>
    <p class="small text-muted">
      Costa Rican S.R.L. (similar to an LLC), participation units on a formal cap table,
      binding investor agreements (equity/SAFE/convertible note/revenue-share),
      clear terms on dilution and exit, and enforceability under Costa Rican corporate law
      with transparent reporting.
    </p>

    <h6 class="fw-bold mt-2">8. Key risks</h6>
    <p class="small text-muted">
      Adoption speed, seasonality, potential competitors and execution risk — mitigated through
      diversified revenue streams, low fixed costs, strong local presence and a differentiated
      AI roadmap.
    </p>

  </div>
</section>


<section class="mb-5" id="use-of-capital">
  <div class="section-label">Use of Capital</div>
  <h2 class="section-title">How the $50,000 Round Will Be Invested</h2>
  <p class="section-subtitle">
    A strategic 6–12 month plan to launch, scale, and move the project toward
    self-sustainability with recurring revenue.
  </p>

  <div class="row g-4">
    <!-- LEFT SIDE: TEXT -->
    <div class="col-lg-6">
      <div class="card-soft p-4 h-100">

        <h6 class="fw-bold">1. Sales & Partner Acquisition — $15,000 (30%)</h6>
        <p class="small text-muted">
          Sales team, transportation, commissions, commercial materials, and the acquisition 
          of the first 150–200 businesses (restaurants, tours, services).
        </p>

        <h6 class="fw-bold mt-3">2. Marketing & Physical Presence — $10,000 (20%)</h6>
        <p class="small text-muted">
          Street signs, maps, brochures, hotel display stands, and stickers for cars/businesses. 
          Goal: ensure every tourist sees the brand when arriving in the Caribbean.
        </p>

        <h6 class="fw-bold mt-3">3. Product Development — $12,000 (24%)</h6>
        <p class="small text-muted">
          Marketplace improvements, partner dashboard, booking system, WhatsApp integration, 
          and technical preparation for the AI assistant.
        </p>

        <h6 class="fw-bold mt-3">4. Content Production — $6,000 (12%)</h6>
        <p class="small text-muted">
          Professional photography, tour videos, beach-specific “things to do” content and SEO, 
          plus materials for social media and hotels.
        </p>

        <h6 class="fw-bold mt-3">5. Operations & Buffer — $5,000 (10%)</h6>
        <p class="small text-muted">
          Accounting, legal, hosting, transportation, and a contingency buffer to ensure 
          the project never stops due to unexpected expenses.
        </p>
      </div>
    </div>

    <!-- RIGHT SIDE: PIE CHART -->
    <div class="col-lg-6 d-flex flex-column align-items-center justify-content-center">
      <div class="pie-container"></div>

      <div class="pie-legend mt-3">
        <div><span style="background:#007bff;"></span> Sales & Partner Acquisition — 30%</div>
        <div><span style="background:#00c4a7;"></span> Marketing & Physical Presence — 20%</div>
        <div><span style="background:#ff9800;"></span> Product Development — 24%</div>
        <div><span style="background:#9c27b0;"></span> Content Production — 12%</div>
        <div><span style="background:#e91e63;"></span> Operations & Buffer — 10%</div>
      </div>
    </div>
  </div>
</section>



<!-- INVESTOR CONTACT -->
<section id="contact-investor" class="mb-4">
  <div class="contact-card">
    <div class="contact-card-inner">
      <div class="row g-4 align-items-center">

        <div class="col-md-7">
          <h3 class="fw-bold mb-2">Interested in exploring an investment?</h3>
          <p class="small mb-3">
            We are seeking strategic partners who understand the potential of the South Caribbean,
            the strength of tourism, and the impact of a digital platform enhanced with 
            destination-specific AI.
          </p>

          <ul class="small mb-3">
            <li>Possible tickets from moderate amounts (e.g., $10K, $25K, $50K).</li>
            <li>Possible structures: revenue-share, equity, or convertible note.</li>
            <li>Regular reporting of metrics: active businesses, MRR, bookings, AI assistant usage.</li>
          </ul>
        </div>

        <div class="col-md-5">
          <div class="card border-0 bg-white bg-opacity-10 text-sm p-3">
            <p class="small mb-2">Direct contact:</p>

            <p class="mb-2">
              <i class="fa-solid fa-envelope me-2"></i>
              <a href="mailto:investors@costaricacaribbean.com"
                 class="link-light text-decoration-underline">
               investors@costaricacaribbean.com
              </a>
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
              We can also share a detailed financial summary and a platform demo upon request.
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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
