@php
    $serviceUrl = route('products.show', 'construction-development-services');
    $imgRes = asset('uploads/2026/08/ni.jpg');
    $imgComm = asset('uploads/2026/09/COMMERCIAL-BLDG.png');
    $imgReno = asset('uploads/2026/08/Reno-1.jpg');
    $imgArchi = asset('uploads/2026/09/789726632_1056060350513597_627178512214645436_n.png');
    $imgPm = asset('uploads/2026/09/PROJ_MANAGEMENT.png');
@endphp

<x-public-layout
    title="Specialized Construction Services — F+ CONSTRUCTION"
    description="Explore F+ Construction 5 core engineering divisions in Dumangas, Iloilo: Residential Construction, Commercial Building, Renovation & Remodeling, Architectural & Civil Works, and Project Management."
    body-class="gw-services-page"
>
<div class="gw-services-page-wrap">
  <!-- 1. EDITORIAL SUBPAGE HERO -->
  <header class="gw-subpage-hero gw-grid-bg" aria-label="F+ Construction Services Introduction">
    <div class="gw-container">
      <div class="gw-eyebrow-pill" style="margin-bottom:14px;">
        <i class="fas fa-compass-drafting" aria-hidden="true"></i>
        <span>F+ CONSTRUCTION · LICENSED ENGINEERING DIVISIONS · ILOILO</span>
      </div>
      <h1>
        Specialized <span class="gw-gradient-text">Construction Services</span>
      </h1>
      <p style="color:var(--gw-text-muted);font-size:16.5px;max-width:760px;margin:0 auto 28px;line-height:1.7;">
        Full-service architectural engineering, structural contracting, and turnkey project execution based in Barangay Ermita, Dumangas, Iloilo. Explore our 5 core contracting divisions below.
      </p>

      <div style="display:flex;justify-content:center;gap:18px;flex-wrap:wrap;font-family:var(--gw-font-mono);font-size:12px;color:#cbd5e1;">
        <span><i class="fas fa-check-circle" style="color:var(--gw-amber);margin-right:6px;"></i>5 Core Divisions</span>
        <span>·</span>
        <span><i class="fas fa-certificate" style="color:var(--gw-amber);margin-right:6px;"></i>PRC Licensed Civil &amp; Structural Engineers</span>
        <span>·</span>
        <span><i class="fas fa-shield-halved" style="color:var(--gw-amber);margin-right:6px;"></i>DPWH &amp; NSCP Code Compliant</span>
        <span>·</span>
        <span><i class="fas fa-cubes" style="color:var(--gw-amber);margin-right:6px;"></i>Integrated Aggregate Supply Chain</span>
      </div>
    </div>
  </header>

  <!-- 2. CATEGORY FILTER BAR & SHOWCASE -->
  <section class="gw-section" style="padding-top:0;" aria-label="Construction Services Catalog">
    <div class="gw-container">
      <div class="gw-filter-bar" style="margin-bottom:40px;">
        <div class="gw-filter-pills" role="tablist" aria-label="Filter Construction Service Divisions">
          <button type="button" class="gw-service-filter-btn is-active" data-service-filter="all">All Divisions (5)</button>
          <button type="button" class="gw-service-filter-btn" data-service-filter="residential">Residential Construction</button>
          <button type="button" class="gw-service-filter-btn" data-service-filter="commercial">Commercial Building</button>
          <button type="button" class="gw-service-filter-btn" data-service-filter="renovation">Renovation &amp; Remodeling</button>
          <button type="button" class="gw-service-filter-btn" data-service-filter="civil">Architectural &amp; Civil Works</button>
          <button type="button" class="gw-service-filter-btn" data-service-filter="management">Project Management</button>
        </div>
        <div style="display:flex;gap:10px;align-items:center;">
          <a href="#services-inquiry" class="gw-btn-amber" style="padding:10px 18px;font-size:13px;">
            <i class="fas fa-paper-plane" aria-hidden="true"></i>
            <span>Request Proposal</span>
          </a>
        </div>
      </div>

      <!-- 3. IN-DEPTH SERVICE CATEGORY SHOWCASE -->
      <div class="gw-bento-grid" id="gw-services-grid">
        <article class="gw-bento-card gw-span-7" data-service-cat="residential" id="cat-residential">
          <div class="gw-bento-media" style="height:270px;">
            <span class="gw-bento-sku">SKU: RSDTL-CONST</span>
            <span class="gw-bento-price-tag">FROM ₱9,000 / SQ.M</span>
            <img src="{{ $imgRes }}" alt="Residential Construction and Custom Home Building in Iloilo" loading="lazy" />
          </div>
          <div class="gw-bento-body">
            <div>
              <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;">
                <span class="gw-spec-chip" style="background:rgba(245,158,11,0.12);color:var(--gw-amber);border-color:var(--gw-amber);">DIVISION 01</span>
                <span style="font-family:var(--gw-font-mono);font-size:11px;color:var(--gw-text-muted);">CUSTOM HOMES · VILLAS · SUBDIVISIONS</span>
              </div>
              <h2 class="gw-bento-title" style="font-size:24px;">Residential Construction</h2>
              <p class="gw-bento-text">
                Turnkey custom residences, multi-storey modern villas, and seismic-resilient reinforced concrete homes designed specifically for Western Visayas coastal and inland soils. We execute complete builds from geotechnical soil boring through to occupancy permits and key handover.
              </p>

              <div style="display:grid;grid-template-columns:repeat(2, 1fr);gap:12px;margin:18px 0;background:rgba(255,255,255,0.02);padding:14px;border-radius:8px;border:1px solid var(--gw-border);">
                <div>
                  <span style="display:block;font-family:var(--gw-font-mono);font-size:10.5px;color:var(--gw-amber);text-transform:uppercase;">Core Scope</span>
                  <strong style="font-size:13px;color:#fff;">Turnkey Single &amp; Multi-Family</strong>
                </div>
                <div>
                  <span style="display:block;font-family:var(--gw-font-mono);font-size:10.5px;color:var(--gw-amber);text-transform:uppercase;">Structural Type</span>
                  <strong style="font-size:13px;color:#fff;">Reinforced Concrete (NSCP 2015)</strong>
                </div>
                <div>
                  <span style="display:block;font-family:var(--gw-font-mono);font-size:10.5px;color:var(--gw-amber);text-transform:uppercase;">Permits Included</span>
                  <strong style="font-size:13px;color:#fff;">LGU Dumangas / Iloilo City</strong>
                </div>
                <div>
                  <span style="display:block;font-family:var(--gw-font-mono);font-size:10.5px;color:var(--gw-amber);text-transform:uppercase;">Warranty</span>
                  <strong style="font-size:13px;color:#fff;">Comprehensive Structural Guarantee</strong>
                </div>
              </div>
            </div>

            <div class="gw-bento-footer">
              <div class="gw-spec-list">
                <span class="gw-spec-chip">Turnkey Build</span>
                <span class="gw-spec-chip">Rebar Fabrication</span>
                <span class="gw-spec-chip">Seismic Footings</span>
                <span class="gw-spec-chip">Custom Interior Finish</span>
              </div>
              <div style="display:flex;gap:10px;align-items:center;">
                <a href="#services-inquiry" class="gw-btn-amber gw-service-quote-trigger" data-service-name="Residential Construction (RSDTL-CONST)" style="padding:8px 16px;font-size:12.5px;">
                  <span>Request Quote</span>
                  <i class="fas fa-arrow-down" aria-hidden="true"></i>
                </a>
              </div>
            </div>
          </div>
        </article>

        <article class="gw-bento-card gw-span-5" data-service-cat="commercial" id="cat-commercial">
          <div class="gw-bento-media" style="height:270px;">
            <span class="gw-bento-sku">SKU: COM-CONST</span>
            <span class="gw-bento-price-tag">FROM ₱150,000 MOBILIZATION</span>
            <img src="{{ $imgComm }}" alt="Commercial Building and Structural Steel Engineering" loading="lazy" />
          </div>
          <div class="gw-bento-body">
            <div>
              <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;">
                <span class="gw-spec-chip" style="background:rgba(245,158,11,0.12);color:var(--gw-amber);border-color:var(--gw-amber);">DIVISION 02</span>
                <span style="font-family:var(--gw-font-mono);font-size:11px;color:var(--gw-text-muted);">MID-RISE · WAREHOUSES · RETAIL</span>
              </div>
              <h2 class="gw-bento-title" style="font-size:24px;">Commercial Building</h2>
              <p class="gw-bento-text">
                High-load commercial complexes, corporate offices, retail developments, logistics warehouses, and heavy structural steel facilities. Engineered for maximum operational uptime, municipal fire safety, and heavy machinery loads.
              </p>

              <div style="display:grid;grid-template-columns:1fr;gap:10px;margin:18px 0;background:rgba(255,255,255,0.02);padding:14px;border-radius:8px;border:1px solid var(--gw-border);">
                <div>
                  <span style="display:block;font-family:var(--gw-font-mono);font-size:10.5px;color:var(--gw-amber);text-transform:uppercase;">Engineering Scope</span>
                  <strong style="font-size:13px;color:#fff;">Structural Steel Framing + Post-Tensioned Slabs</strong>
                </div>
                <div>
                  <span style="display:block;font-family:var(--gw-font-mono);font-size:10.5px;color:var(--gw-amber);text-transform:uppercase;">Compliance</span>
                  <strong style="font-size:13px;color:#fff;">BFP Fire Sprinkler &amp; DPWH Highway Setbacks</strong>
                </div>
              </div>
            </div>

            <div class="gw-bento-footer">
              <div class="gw-spec-list">
                <span class="gw-spec-chip">Structural Steel</span>
                <span class="gw-spec-chip">Composite Deck</span>
                <span class="gw-spec-chip">MEPF Ready</span>
              </div>
              <div style="display:flex;gap:10px;align-items:center;">
                <a href="#services-inquiry" class="gw-btn-amber gw-service-quote-trigger" data-service-name="Commercial Building (COM-CONST)" style="padding:8px 16px;font-size:12.5px;">
                  <span>Request Quote</span>
                  <i class="fas fa-arrow-down" aria-hidden="true"></i>
                </a>
              </div>
            </div>
          </div>
        </article>

        <article class="gw-bento-card gw-span-4" data-service-cat="renovation" id="cat-renovation">
          <div class="gw-bento-media" style="height:230px;">
            <span class="gw-bento-sku">SKU: REVO&amp;REMOD-CONST</span>
            <span class="gw-bento-price-tag">FROM ₱450,000 PACKAGE</span>
            <img src="{{ $imgReno }}" alt="Renovation, Structural Retrofitting and Interior Remodeling" loading="lazy" />
          </div>
          <div class="gw-bento-body">
            <div>
              <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;">
                <span class="gw-spec-chip" style="background:rgba(245,158,11,0.12);color:var(--gw-amber);border-color:var(--gw-amber);">DIVISION 03</span>
                <span style="font-family:var(--gw-font-mono);font-size:11px;color:var(--gw-text-muted);">RETROFITTING &amp; RESTORATION</span>
              </div>
              <h2 class="gw-bento-title">Renovation &amp; Remodeling</h2>
              <p class="gw-bento-text">
                Full structural retrofitting, beam re-jacketing, heritage home restoration, interior spatial redesign, modern facade claddings, and complete finish overhaul for aging properties.
              </p>

              <div style="background:rgba(255,255,255,0.02);padding:12px;border-radius:8px;border:1px solid var(--gw-border);margin-bottom:14px;font-size:12.5px;color:var(--gw-text-muted);">
                <i class="fas fa-hammer" style="color:var(--gw-amber);margin-right:6px;"></i>
                Includes as-built structural integrity audit &amp; non-destructive concrete scanning.
              </div>
            </div>

            <div class="gw-bento-footer">
              <div class="gw-spec-list">
                <span class="gw-spec-chip">Retrofit Audit</span>
                <span class="gw-spec-chip">Facade Cladding</span>
              </div>
              <a href="#services-inquiry" class="gw-card-action gw-service-quote-trigger" data-service-name="Renovation & Remodeling (REVO&REMOD-CONST)">
                <span>Book Renovation &darr;</span>
              </a>
            </div>
          </div>
        </article>

        <article class="gw-bento-card gw-span-4" data-service-cat="civil" id="cat-civil">
          <div class="gw-bento-media" style="height:230px;">
            <span class="gw-bento-sku">SKU: ARCHI&amp;CIVIL_WORKS</span>
            <span class="gw-bento-price-tag">FROM ₱40,000 BLUEPRINTS</span>
            <img src="{{ $imgArchi }}" alt="Architectural Blueprint Drafting and Civil Infrastructure" loading="lazy" />
          </div>
          <div class="gw-bento-body">
            <div>
              <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;">
                <span class="gw-spec-chip" style="background:rgba(245,158,11,0.12);color:var(--gw-amber);border-color:var(--gw-amber);">DIVISION 04</span>
                <span style="font-family:var(--gw-font-mono);font-size:11px;color:var(--gw-text-muted);">CAD/BIM · DRAINAGE · GRADING</span>
              </div>
              <h2 class="gw-bento-title">Architectural &amp; Civil Works</h2>
              <p class="gw-bento-text">
                Signed &amp; sealed CAD/BIM blueprints, structural stress analysis books, site grading, cut-and-fill excavations, perimeter retaining walls, and civil storm drainage systems.
              </p>

              <div style="background:rgba(255,255,255,0.02);padding:12px;border-radius:8px;border:1px solid var(--gw-border);margin-bottom:14px;font-size:12.5px;color:var(--gw-text-muted);">
                <i class="fas fa-file-signature" style="color:var(--gw-amber);margin-right:6px;"></i>
                5 Blueprint Sets signed &amp; sealed by registered Civil, Structural &amp; Master Plumber.
              </div>
            </div>

            <div class="gw-bento-footer">
              <div class="gw-spec-list">
                <span class="gw-spec-chip">CAD/BIM Plans</span>
                <span class="gw-spec-chip">Civil Grading</span>
              </div>
              <a href="#services-inquiry" class="gw-card-action gw-service-quote-trigger" data-service-name="Architectural & Civil Works (ARCHI&CIVIL_WORKS)">
                <span>Order Plans &darr;</span>
              </a>
            </div>
          </div>
        </article>

        <article class="gw-bento-card gw-span-4" data-service-cat="management" id="cat-management">
          <div class="gw-bento-media" style="height:230px;">
            <span class="gw-bento-sku">SKU: PROJ-MANAGEMENT</span>
            <span class="gw-bento-price-tag">FROM ₱40,000 / MILESTONE</span>
            <img src="{{ $imgPm }}" alt="Construction Project Management and Quantity Surveying in Iloilo" loading="lazy" />
          </div>
          <div class="gw-bento-body">
            <div>
              <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;">
                <span class="gw-spec-chip" style="background:rgba(245,158,11,0.12);color:var(--gw-amber);border-color:var(--gw-amber);">DIVISION 05</span>
                <span style="font-family:var(--gw-font-mono);font-size:11px;color:var(--gw-text-muted);">RESIDENT QA/QC · BOQ AUDIT</span>
              </div>
              <h2 class="gw-bento-title">Project Management</h2>
              <p class="gw-bento-text">
                Full-time resident civil engineer supervision, independent Bill of Quantities (BOQ) auditing, ASTM concrete compression testing, subcontractor oversight, and milestone sign-offs.
              </p>

              <div style="background:rgba(255,255,255,0.02);padding:12px;border-radius:8px;border:1px solid var(--gw-border);margin-bottom:14px;font-size:12.5px;color:var(--gw-text-muted);">
                <i class="fas fa-clipboard-check" style="color:var(--gw-amber);margin-right:6px;"></i>
                Weekly photo/drone telemetry logs &amp; slump/cylinder compression test verification.
              </div>
            </div>

            <div class="gw-bento-footer">
              <div class="gw-spec-list">
                <span class="gw-spec-chip">BOQ Auditing</span>
                <span class="gw-spec-chip">QA/QC Inspections</span>
              </div>
              <a href="#services-inquiry" class="gw-card-action gw-service-quote-trigger" data-service-name="Project Management">
                <span>Retain Engineer &darr;</span>
              </a>
            </div>
          </div>
        </article>
      </div>

      <!-- 4. ENGINEERING WORKFLOW ROADMAP -->
      <div class="gw-service-roadmap" style="margin-top:48px;">
        <div class="gw-roadmap-header">
          <div style="display:flex;align-items:center;gap:10px;">
            <i class="fas fa-diagram-project" style="color:var(--gw-amber);font-size:20px;"></i>
            <h3 style="font-family:var(--gw-font-display);font-size:20px;font-weight:700;color:#fff;margin:0;">
              Our 4-Stage Construction Execution Protocol
            </h3>
          </div>
          <span style="font-family:var(--gw-font-mono);font-size:12px;color:var(--gw-text-muted);">
            TRANSPARENT SCHEDULES · LOCKED COST ESTIMATES
          </span>
        </div>

        <div class="gw-roadmap-grid">
          <div class="gw-roadmap-step">
            <div class="gw-step-num">01</div>
            <div class="gw-step-title">Site Assessment &amp; Blueprints</div>
            <p class="gw-step-text">Topographic site surveying, soil bearing test evaluation, CAD/BIM architectural floor plans, structural computations, and 3D photorealistic visualization.</p>
          </div>
          <div class="gw-roadmap-step">
            <div class="gw-step-num">02</div>
            <div class="gw-step-title">BOQ &amp; LGU Permitting</div>
            <p class="gw-step-text">Comprehensive itemized Bill of Quantities (BOQ) with fixed material cost lock-in, and municipal building permit facilitation in Iloilo.</p>
          </div>
          <div class="gw-roadmap-step">
            <div class="gw-step-num">03</div>
            <div class="gw-step-title">Heavy Civil Mobilization</div>
            <p class="gw-step-text">Excavation, rebar fabrication, structural concrete batching, framing erection, and MEPF rough-in installations supervised by resident civil engineers.</p>
          </div>
          <div class="gw-roadmap-step">
            <div class="gw-step-num">04</div>
            <div class="gw-step-title">QA/QC Audit &amp; Handover</div>
            <p class="gw-step-text">Strict slump &amp; compression test validation, comprehensive punch-list closeout, Certificate of Occupancy sign-off, and warranty handover.</p>
          </div>
        </div>

        <div class="gw-roadmap-cta-strip">
          <div>
            <strong style="color:#ffffff;font-size:15px;">Need a custom engineering consultation for your lot or property?</strong>
            <span style="color:var(--gw-text-muted);font-size:13.5px;margin-left:8px;">Call our operations desk at <strong>0908 782 7867</strong> or transmit your specifications below.</span>
          </div>
          <a href="tel:+639087827867" class="gw-btn-ghost" data-copy="0908 782 7867" style="padding:9px 18px;font-size:13px;">
            <i class="fas fa-phone-alt"></i> Call 0908 782 7867
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- 5. DEDICATED INLINE PROJECT DISPATCH & CONSULTATION INQUIRY FORM -->
  <section id="services-inquiry" class="gw-section gw-section-alt" aria-label="Services Inquiry and Requisition Form">
    <div class="gw-container">
      <div class="gw-chapter-bar">
        <div>
          <div class="gw-chapter-meta">
            <span>[ CONSULTATION &amp; QUOTE DISPATCH ]</span>
            <span>·</span>
            <span>DIRECT ILOILO ENGINEERING OPERATIONS</span>
          </div>
          <h2 class="gw-chapter-title">Request a Construction Proposal.</h2>
        </div>
        <p class="gw-chapter-desc">
          Submit your project requirements, target location in Iloilo, and desired construction service division. Our resident engineering team will review your specifications and reply promptly.
        </p>
      </div>

      <div class="gw-contact-grid">
        <div class="gw-contact-info-card">
          <div>
            <div style="font-family:var(--gw-font-mono);font-size:11px;color:var(--gw-amber);letter-spacing:0.1em;text-transform:uppercase;margin-bottom:10px;">
              ENGINEERING HEADQUARTERS
            </div>
            <h3 style="font-family:var(--gw-font-display);font-size:24px;font-weight:800;color:#fff;margin:0 0 12px;">
              F+ Construction Operations
            </h3>
            <p style="color:var(--gw-text-muted);font-size:14.5px;margin:0 0 24px;">
              Direct field lines to our resident civil engineers, estimators, and project managers in Dumangas, Iloilo.
            </p>

            <a href="tel:+639087827867" class="gw-direct-channel" data-copy="0908 782 7867">
              <div class="gw-channel-icon"><i class="fas fa-phone-volume" aria-hidden="true"></i></div>
              <div>
                <span style="display:block;font-family:var(--gw-font-mono);font-size:11px;color:var(--gw-text-muted);">DIRECT HOTLINE · CLICK TO CALL &amp; COPY</span>
                <strong style="font-size:17px;color:#ffffff;">0908 782 7867 (+63 908 782 7867)</strong>
              </div>
            </a>

            <a href="mailto:jcjamesula@gmail.com" class="gw-direct-channel" data-copy="jcjamesula@gmail.com">
              <div class="gw-channel-icon"><i class="fas fa-envelope-open-text" aria-hidden="true"></i></div>
              <div>
                <span style="display:block;font-family:var(--gw-font-mono);font-size:11px;color:var(--gw-text-muted);">ESTIMATES &amp; BLUEPRINTS EMAIL · CLICK TO EMAIL &amp; COPY</span>
                <strong style="font-size:16px;color:#ffffff;">jcjamesula@gmail.com</strong>
              </div>
            </a>

            <a href="https://maps.app.goo.gl/zMfGy67Hz6duXvDN9" target="_blank" rel="noopener noreferrer" class="gw-direct-channel" data-copy="Brgy. Ermita, Dumangas, Iloilo, 5006">
              <div class="gw-channel-icon"><i class="fas fa-location-dot" aria-hidden="true"></i></div>
              <div>
                <span style="display:block;font-family:var(--gw-font-mono);font-size:11px;color:var(--gw-text-muted);">OFFICE &amp; YARD COORDINATES · GOOGLE MAPS</span>
                <strong style="font-size:15.5px;color:#ffffff;">Brgy. Ermita, Dumangas, Iloilo, 5006</strong>
              </div>
            </a>
          </div>

          <div style="border-top:1px solid var(--gw-border);padding-top:18px;margin-top:14px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;font-family:var(--gw-font-mono);font-size:11.5px;color:var(--gw-text-muted);">
            <span><i class="fas fa-clock" style="color:var(--gw-amber);margin-right:6px;"></i>MON – SAT: 07:30 AM – 06:00 PM</span>
            <span style="color:var(--gw-emerald);">● ENGINEERING DESK ACTIVE</span>
          </div>
        </div>

        <div class="gw-form-card">
          <div style="font-family:var(--gw-font-mono);font-size:11px;color:var(--gw-amber);letter-spacing:0.1em;text-transform:uppercase;margin-bottom:8px;">
            PROJECT INTAKE DOSSIER
          </div>
          <h3 style="font-family:var(--gw-font-display);font-size:23px;font-weight:800;color:#fff;margin:0 0 20px;">
            Submit Project Specifications
          </h3>

          <form id="gw-services-inquiry-form" class="gw-dispatch-form" novalidate>
            <div class="gw-form-row">
              <div>
                <label for="gw-svc-client-name" class="gw-field-label">Full Name / Company *</label>
                <input type="text" id="gw-svc-client-name" name="client_name" class="gw-input" placeholder="e.g. Engr. Maria Santos" value="{{ auth()->user()?->name }}" required />
              </div>
              <div>
                <label for="gw-svc-client-phone" class="gw-field-label">Mobile Number *</label>
                <input type="tel" id="gw-svc-client-phone" name="client_phone" class="gw-input" placeholder="e.g. 0908 782 7867" value="{{ auth()->user()?->phone }}" required />
              </div>
            </div>

            <div class="gw-form-row">
              <div>
                <label for="gw-svc-client-email" class="gw-field-label">Email Address *</label>
                <input type="email" id="gw-svc-client-email" name="client_email" class="gw-input" placeholder="name@company.com" value="{{ auth()->user()?->email }}" required />
              </div>
              <div>
                <label for="gw-svc-project-scope" class="gw-field-label">Target Service Category *</label>
                <select id="gw-svc-project-scope" name="project_scope" class="gw-select" required>
                  <option value="Residential Construction (RSDTL-CONST)">Residential Construction (₱9,000+ Tier)</option>
                  <option value="Commercial Building (COM-CONST)">Commercial Building (₱150,000+ Tier)</option>
                  <option value="Renovation & Remodeling (REVO&REMOD-CONST)">Renovation &amp; Remodeling (₱450,000+ Tier)</option>
                  <option value="Architectural & Civil Works (ARCHI&CIVIL_WORKS)">Architectural &amp; Civil Works (₱40,000+ Tier)</option>
                  <option value="Project Management">Project Management &amp; QA/QC (₱40,000+ Tier)</option>
                  <option value="Bulk Cement, Sand & Gravel Supply">Bulk Construction Supply &amp; Aggregates</option>
                </select>
              </div>
            </div>

            <div class="gw-form-row">
              <div>
                <label for="gw-svc-site-location" class="gw-field-label">Site Location (Municipality / Barangay)</label>
                <input type="text" id="gw-svc-site-location" name="site_location" class="gw-input" placeholder="e.g. Brgy. Ermita, Dumangas, Iloilo" />
              </div>
              <div>
                <label for="gw-svc-floor-area" class="gw-field-label">Estimated Floor Area (sq.m)</label>
                <input type="number" id="gw-svc-floor-area" name="floor_area_sqm" min="1" class="gw-input" placeholder="e.g. 120" />
              </div>
            </div>

            <div style="margin-bottom:18px;">
              <label for="gw-svc-project-notes" class="gw-field-label">Project Location &amp; Scope Details *</label>
              <textarea id="gw-svc-project-notes" name="project_notes" rows="4" class="gw-textarea" placeholder="Detail your project site in Iloilo (barangay/municipality), estimated floor area in sq.m, target timeline, or specific blueprint needs..." required></textarea>
            </div>

            <button type="submit" class="gw-btn-amber" style="width:100%;padding:14px 24px;font-size:14.5px;">
              <i class="fas fa-paper-plane" aria-hidden="true"></i>
              <span>Transmit Project Specifications</span>
            </button>

            <div id="gw-svc-form-error" class="gw-form-feedback" role="alert" aria-live="polite">
              <i class="fas fa-triangle-exclamation" aria-hidden="true"></i>
              <span id="gw-svc-form-error-text">Please complete all required fields with a valid email and mobile number.</span>
            </div>

            <div id="gw-svc-form-success" class="gw-form-feedback" role="status" aria-live="polite">
              <i class="fas fa-circle-check" aria-hidden="true"></i>
              <span id="gw-svc-form-success-text">Project dossier logged! Your request was routed directly to jcjamesula@gmail.com. Our resident Iloilo civil engineer (0908 782 7867) will review your scope and provide a formal estimate.</span>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>
</div>
</x-public-layout>
