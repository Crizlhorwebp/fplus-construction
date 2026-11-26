@php
    $serviceUrl = route('products.show', 'construction-development-services');
    $imgRes = asset('uploads/2026/08/ni.jpg');
    $imgComm = asset('uploads/2026/09/COMMERCIAL-BLDG.png');
    $imgReno = asset('uploads/2026/08/Reno-1.jpg');
    $imgArchi = asset('uploads/2026/09/789726632_1056060350513597_627178512214645436_n.png');
    $imgPm = asset('uploads/2026/09/PROJ_MANAGEMENT.png');
@endphp

<!-- DEDICATED CONSTRUCTION SERVICES SECTION -->
<section id="construction-services" class="gw-section" aria-label="Dedicated Construction and General Contracting Services">
  <div id="capabilities" style="position:relative;top:-90px;visibility:hidden;"></div>
  <div class="gw-container">
    <div class="gw-chapter-bar">
      <div>
        <div class="gw-chapter-meta">
          <span>[ 01 / DEDICATED CONSTRUCTION SERVICES ]</span>
          <span>·</span>
          <span>DESIGN · BUILD · STRUCTURAL GENERAL CONTRACTING</span>
        </div>
        <h2 class="gw-chapter-title">Engineered Construction Services.</h2>
      </div>
      <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
        <p class="gw-chapter-desc">
          Five specialized engineering and contracting divisions operating under licensed civil and structural supervision in Dumangas, Iloilo.
        </p>
        <a href="#dispatch" class="gw-btn-amber" style="padding:10px 20px;font-size:13.5px;">
          <i class="fas fa-clipboard-list" aria-hidden="true"></i>
          <span>Request Build Quote</span>
        </a>
      </div>
    </div>

    <!-- Service Category Filter Bar -->
    <div class="gw-filter-bar">
      <div class="gw-filter-pills" role="tablist" aria-label="Filter Construction Services">
        <button type="button" class="gw-service-filter-btn is-active" data-service-filter="all">All Services (5)</button>
        <button type="button" class="gw-service-filter-btn" data-service-filter="residential">Residential</button>
        <button type="button" class="gw-service-filter-btn" data-service-filter="commercial">Commercial</button>
        <button type="button" class="gw-service-filter-btn" data-service-filter="renovation">Renovation &amp; Remodeling</button>
        <button type="button" class="gw-service-filter-btn" data-service-filter="civil">Architectural &amp; Civil</button>
        <button type="button" class="gw-service-filter-btn" data-service-filter="management">Project Management</button>
      </div>
      <div style="font-family:var(--gw-font-mono);font-size:12px;color:var(--gw-text-muted);">
        <i class="fas fa-shield-halved" style="color:var(--gw-amber);margin-right:6px;"></i>
        DPWH &amp; NSCP Code Compliant · PRC Licensed Engineers
      </div>
    </div>

    <!-- Bento Grid: Core Construction Services -->
    <div class="gw-bento-grid" id="gw-services-grid">
      <!-- Service 01: Residential Construction (Span 7) -->
      <article class="gw-bento-card gw-span-7" data-service-cat="residential">
        <div class="gw-bento-media">
          <span class="gw-bento-sku">SKU: RSDTL-CONST</span>
          <span class="gw-bento-price-tag">FROM ₱9,000 / SQ.M</span>
          <img src="{{ $imgRes }}" alt="Residential Construction and Custom Home Building by F+ Construction" loading="lazy" />
        </div>
        <div class="gw-bento-body">
          <div>
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;">
              <span class="gw-spec-chip" style="background:rgba(245,158,11,0.12);color:var(--gw-amber);border-color:var(--gw-amber);">DIVISION 01</span>
              <span style="font-family:var(--gw-font-mono);font-size:11px;color:var(--gw-text-muted);">TURNKEY HOUSING &amp; VILLAS</span>
            </div>
            <h3 class="gw-bento-title">01. Residential Construction</h3>
            <p class="gw-bento-text">
              Custom single-family residences, modern multi-storey villas, and seismic-resilient reinforced concrete homes tailored to Iloilo’s coastal and inland topography. We handle everything from soil investigation to municipal occupancy turnover.
            </p>
          </div>
          <div class="gw-bento-footer">
            <div class="gw-spec-list">
              <span class="gw-spec-chip">Turnkey Build</span>
              <span class="gw-spec-chip">Reinforced Concrete</span>
              <span class="gw-spec-chip">Seismic Footing</span>
              <span class="gw-spec-chip">Custom Architectural Finish</span>
            </div>
            <div style="display:flex;gap:12px;align-items:center;">
              <a href="#dispatch" class="gw-card-action gw-service-quote-trigger" data-service-name="Residential Construction (RSDTL-CONST)">
                <span>Request Quote</span>
                <i class="fas fa-arrow-down" aria-hidden="true"></i>
              </a>
              <a href="{{ $serviceUrl }}" class="gw-card-action" style="color:var(--gw-text-muted) !important;" title="View Residential Service Tier Details">
                <span>Tier Details &rarr;</span>
              </a>
            </div>
          </div>
        </div>
      </article>

      <!-- Service 02: Commercial Building (Span 5) -->
      <article class="gw-bento-card gw-span-5" data-service-cat="commercial">
        <div class="gw-bento-media">
          <span class="gw-bento-sku">SKU: COM-CONST</span>
          <span class="gw-bento-price-tag">FROM ₱150,000 MOBILIZATION</span>
          <img src="{{ $imgComm }}" alt="Commercial Building and Structural Steel Construction" loading="lazy" />
        </div>
        <div class="gw-bento-body">
          <div>
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;">
              <span class="gw-spec-chip" style="background:rgba(245,158,11,0.12);color:var(--gw-amber);border-color:var(--gw-amber);">DIVISION 02</span>
              <span style="font-family:var(--gw-font-mono);font-size:11px;color:var(--gw-text-muted);">INDUSTRIAL &amp; RETAIL HUBS</span>
            </div>
            <h3 class="gw-bento-title">02. Commercial Building</h3>
            <p class="gw-bento-text">
              High-load commercial complexes, retail establishments, warehouses, logistics depots, and structural steel facilities engineered for operational longevity, fire compliance, and heavy mechanical loading.
            </p>
          </div>
          <div class="gw-bento-footer">
            <div class="gw-spec-list">
              <span class="gw-spec-chip">Structural Steel</span>
              <span class="gw-spec-chip">Composite Deck</span>
              <span class="gw-spec-chip">MEPF Ready</span>
            </div>
            <div style="display:flex;gap:12px;align-items:center;">
              <a href="#dispatch" class="gw-card-action gw-service-quote-trigger" data-service-name="Commercial Building (COM-CONST)">
                <span>Request Quote</span>
                <i class="fas fa-arrow-down" aria-hidden="true"></i>
              </a>
              <a href="{{ $serviceUrl }}" class="gw-card-action" style="color:var(--gw-text-muted) !important;">
                <span>Tier Details &rarr;</span>
              </a>
            </div>
          </div>
        </div>
      </article>

      <!-- Service 03: Renovation & Remodeling (Span 4) -->
      <article class="gw-bento-card gw-span-4" data-service-cat="renovation">
        <div class="gw-bento-media">
          <span class="gw-bento-sku">SKU: REVO&amp;REMOD-CONST</span>
          <span class="gw-bento-price-tag">FROM ₱450,000 PACKAGE</span>
          <img src="{{ $imgReno }}" alt="Renovation, Structural Retrofitting and Remodeling" loading="lazy" />
        </div>
        <div class="gw-bento-body">
          <div>
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;">
              <span class="gw-spec-chip" style="background:rgba(245,158,11,0.12);color:var(--gw-amber);border-color:var(--gw-amber);">DIVISION 03</span>
              <span style="font-family:var(--gw-font-mono);font-size:11px;color:var(--gw-text-muted);">STRUCTURAL RETROFIT</span>
            </div>
            <h3 class="gw-bento-title">03. Renovation &amp; Remodeling</h3>
            <p class="gw-bento-text">
              Full structural retrofitting, facade modernization, beam re-jacketing, spatial reconfigurations, and high-performance interior reconstruction for aging structures and heritage homes.
            </p>
          </div>
          <div class="gw-bento-footer">
            <div class="gw-spec-list">
              <span class="gw-spec-chip">Retrofit Audit</span>
              <span class="gw-spec-chip">Modernization</span>
            </div>
            <a href="#dispatch" class="gw-card-action gw-service-quote-trigger" data-service-name="Renovation & Remodeling (REVO&REMOD-CONST)">
              <span>Book Renovation</span>
              <i class="fas fa-arrow-down" aria-hidden="true"></i>
            </a>
          </div>
        </div>
      </article>

      <!-- Service 04: Architectural & Civil Works (Span 4) -->
      <article class="gw-bento-card gw-span-4" data-service-cat="civil">
        <div class="gw-bento-media">
          <span class="gw-bento-sku">SKU: ARCHI&amp;CIVIL_WORKS</span>
          <span class="gw-bento-price-tag">FROM ₱40,000 BLUEPRINTS</span>
          <img src="{{ $imgArchi }}" alt="Architectural Blueprint Drafting and Civil Works" loading="lazy" />
        </div>
        <div class="gw-bento-body">
          <div>
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;">
              <span class="gw-spec-chip" style="background:rgba(245,158,11,0.12);color:var(--gw-amber);border-color:var(--gw-amber);">DIVISION 04</span>
              <span style="font-family:var(--gw-font-mono);font-size:11px;color:var(--gw-text-muted);">CAD / BIM &amp; SITE WORKS</span>
            </div>
            <h3 class="gw-bento-title">04. Architectural &amp; Civil Works</h3>
            <p class="gw-bento-text">
              Complete signed &amp; sealed CAD/BIM architectural blueprints, 3D photorealistic renderings, structural stress analysis, topographic grading, drainage channels, and civil pavement.
            </p>
          </div>
          <div class="gw-bento-footer">
            <div class="gw-spec-list">
              <span class="gw-spec-chip">CAD/BIM Plans</span>
              <span class="gw-spec-chip">Civil Grading</span>
            </div>
            <a href="#dispatch" class="gw-card-action gw-service-quote-trigger" data-service-name="Architectural & Civil Works (ARCHI&CIVIL_WORKS)">
              <span>Order Plans</span>
              <i class="fas fa-arrow-down" aria-hidden="true"></i>
            </a>
          </div>
        </div>
      </article>

      <!-- Service 05: Project Management (Span 4) -->
      <article class="gw-bento-card gw-span-4" data-service-cat="management">
        <div class="gw-bento-media">
          <span class="gw-bento-sku">SKU: PROJ-MANAGEMENT</span>
          <span class="gw-bento-price-tag">FROM ₱40,000 / MILESTONE</span>
          <img src="{{ $imgPm }}" alt="Construction Project Management and Quantity Surveying" loading="lazy" />
        </div>
        <div class="gw-bento-body">
          <div>
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;">
              <span class="gw-spec-chip" style="background:rgba(245,158,11,0.12);color:var(--gw-amber);border-color:var(--gw-amber);">DIVISION 05</span>
              <span style="font-family:var(--gw-font-mono);font-size:11px;color:var(--gw-text-muted);">SITE SUPERVISION &amp; QA/QC</span>
            </div>
            <h3 class="gw-bento-title">05. Project Management &amp; QA/QC</h3>
            <p class="gw-bento-text">
              Dedicated on-site resident engineer supervision, independent Bill of Quantities (BOQ) auditing, subcontractor coordination, ASTM concrete compression testing, and milestone client sign-offs.
            </p>
          </div>
          <div class="gw-bento-footer">
            <div class="gw-spec-list">
              <span class="gw-spec-chip">BOQ Auditing</span>
              <span class="gw-spec-chip">QA/QC Inspections</span>
            </div>
            <a href="#dispatch" class="gw-card-action gw-service-quote-trigger" data-service-name="Project Management">
              <span>Retain Engineer</span>
              <i class="fas fa-arrow-down" aria-hidden="true"></i>
            </a>
          </div>
        </div>
      </article>
    </div>

    <!-- 4-Stage Construction Execution Roadmap -->
    <div class="gw-service-roadmap" style="margin-top:40px;">
      <div class="gw-roadmap-header">
        <div style="display:flex;align-items:center;gap:10px;">
          <i class="fas fa-diagram-project" style="color:var(--gw-amber);font-size:18px;"></i>
          <h4 style="font-family:var(--gw-font-display);font-size:18px;font-weight:700;color:#fff;margin:0;">
            The F+ Construction Delivery Lifecycle
          </h4>
        </div>
        <span style="font-family:var(--gw-font-mono);font-size:12px;color:var(--gw-text-muted);">
          GUARANTEED TIMELINES · TRANSPARENT MILESTONES
        </span>
      </div>

      <div class="gw-roadmap-grid">
        <div class="gw-roadmap-step">
          <div class="gw-step-num">01</div>
          <div class="gw-step-title">Site Assessment &amp; Blueprints</div>
          <p class="gw-step-text">Soil bearing evaluation, CAD/BIM architectural floor plans, structural framing computations, and 3D architectural renders.</p>
        </div>
        <div class="gw-roadmap-step">
          <div class="gw-step-num">02</div>
          <div class="gw-step-title">BOQ &amp; LGU Permitting</div>
          <p class="gw-step-text">Comprehensive itemized Bill of Quantities, material cost lock-in, and municipal building permit facilitation in Iloilo.</p>
        </div>
        <div class="gw-roadmap-step">
          <div class="gw-step-num">03</div>
          <div class="gw-step-title">Heavy Civil Mobilization</div>
          <p class="gw-step-text">Excavation, rebar fabrication, reinforced concrete casting, structural steel erection, and MEPF rough-ins with daily on-site QA.</p>
        </div>
        <div class="gw-roadmap-step">
          <div class="gw-step-num">04</div>
          <div class="gw-step-title">QA/QC Audit &amp; Handover</div>
          <p class="gw-step-text">Punch-listing, slump &amp; compression test validation, final architectural touchups, Certificate of Occupancy, and warranty handover.</p>
        </div>
      </div>

      <div class="gw-roadmap-cta-strip">
        <div>
          <strong style="color:#ffffff;font-size:14.5px;">Ready to start your construction project in Iloilo?</strong>
          <span style="color:var(--gw-text-muted);font-size:13.5px;margin-left:8px;">Schedule an on-site engineering inspection or request a BOQ consultation.</span>
        </div>
        <div style="display:flex;gap:12px;align-items:center;">
          <a href="tel:+639087827867" class="gw-btn-ghost" data-copy="0908 782 7867" style="padding:9px 16px;font-size:13px;">
            <i class="fas fa-phone-alt"></i> 0908 782 7867
          </a>
          <a href="#dispatch" class="gw-btn-amber" style="padding:9px 18px;font-size:13px;">
            Request Service Proposal &rarr;
          </a>
        </div>
      </div>
    </div>
  </div>
</section>
