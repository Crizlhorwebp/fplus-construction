@props(['hideDispatch' => false])

@php
    $homeUrl = route('home');
    $shopUrl = route('shop.index');
    $servicesUrl = route('services.index');
    $cartUrl = route('cart.index');
    $checkoutUrl = route('checkout.index');
    $accountUrl = route('portal');
    $privacyUrl = route('privacy');
    $serviceUrl = route('products.show', 'construction-development-services');
    $cementUrl = route('products.show', 'portland-cement-type-1-40kg-bag');
    $sandUrl = route('products.show', 'washed-river-sand-per-ton-yard');
    $gravelUrl = route('products.show', 'crushed-gravel-3-4-per-ton-yard');
    $logoUrl = asset('uploads/2026/08/f.png');
    $year = date('Y');
    $isAdmin = auth()->check() && auth()->user()->isAdmin();
@endphp

@if (! $hideDispatch && ! $isAdmin)
<!-- CHAPTER 05: PROJECT DISPATCH & INQUIRY SECTION -->
<section id="dispatch" class="gw-section gw-grid-bg" aria-label="Project Dispatch and Consultation Inquiry">
  <div class="gw-container">
    <div class="gw-chapter-bar">
      <div>
        <div class="gw-chapter-meta">
          <span>[ 05 / DIRECT DISPATCH ]</span>
          <span>·</span>
          <span>ILOILO HEADQUARTERS &amp; SITE CONSULTATION</span>
        </div>
        <h2 class="gw-chapter-title">Initiate Your Build or Supply Order.</h2>
      </div>
      <p class="gw-chapter-desc">
        Connect directly with our engineering desk in Brgy. Ermita, Dumangas, Iloilo for site inspections, blueprint quotations, or bulk aggregate dispatch.
      </p>
    </div>

    <div class="gw-contact-grid">
      <!-- Left Column: Direct Clickable Telemetry Channels -->
      <div class="gw-contact-info-card">
        <div>
          <div style="font-family:var(--gw-font-mono);font-size:11px;color:var(--gw-amber);letter-spacing:0.1em;text-transform:uppercase;margin-bottom:10px;">
            DIRECT FIELD COMMUNICATIONS
          </div>
          <h3 style="font-family:var(--gw-font-display);font-size:24px;font-weight:800;color:#fff;margin:0 0 12px;">
            F+ Construction Operations Desk
          </h3>
          <p style="color:var(--gw-text-muted);font-size:14.5px;margin:0 0 24px;">
            Click any channel below to call, email, or copy our official dispatch coordinates to your clipboard.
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
              <span style="display:block;font-family:var(--gw-font-mono);font-size:11px;color:var(--gw-text-muted);">ENGINEERING &amp; QUOTES DESK · CLICK TO EMAIL &amp; COPY</span>
              <strong style="font-size:16px;color:#ffffff;">jcjamesula@gmail.com</strong>
            </div>
          </a>

          <a href="https://maps.app.goo.gl/zMfGy67Hz6duXvDN9" target="_blank" rel="noopener noreferrer" class="gw-direct-channel" data-copy="Brgy. Ermita, Dumangas, Iloilo, Philippines 5006">
            <div class="gw-channel-icon"><i class="fas fa-location-dot" aria-hidden="true"></i></div>
            <div>
              <span style="display:block;font-family:var(--gw-font-mono);font-size:11px;color:var(--gw-text-muted);">YARD &amp; HEADQUARTERS · GOOGLE MAPS</span>
              <strong style="font-size:15.5px;color:#ffffff;">Brgy. Ermita, Dumangas, Iloilo, Philippines 5006</strong>
            </div>
          </a>
        </div>

        <div style="border-top:1px solid var(--gw-border);padding-top:18px;margin-top:14px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;font-family:var(--gw-font-mono);font-size:11.5px;color:var(--gw-text-muted);">
          <span><i class="fas fa-clock" style="color:var(--gw-amber);margin-right:6px;"></i>MON – SAT: 07:30 AM – 06:00 PM</span>
          <span style="color:var(--gw-emerald);">● DISPATCH FLEET READY</span>
        </div>
      </div>

      <!-- Right Column: Interactive Project & Supply Inquiry Form -->
      <div class="gw-form-card">
        <div style="font-family:var(--gw-font-mono);font-size:11px;color:var(--gw-amber);letter-spacing:0.1em;text-transform:uppercase;margin-bottom:8px;">
          ONLINE REQUISITION &amp; APPOINTMENT
        </div>
        <h3 style="font-family:var(--gw-font-display);font-size:23px;font-weight:800;color:#fff;margin:0 0 20px;">
          Request a Site Quote or Material Dispatch
        </h3>

        <form id="gw-dispatch-form" class="gw-dispatch-form" novalidate>
          <div class="gw-form-row">
            <div>
              <label for="gw-client-name" class="gw-field-label">Full Name / Company *</label>
              <input type="text" id="gw-client-name" name="client_name" class="gw-input" placeholder="e.g. Engr. Juan Dela Cruz" value="{{ auth()->user()?->name }}" required />
            </div>
            <div>
              <label for="gw-client-phone" class="gw-field-label">Mobile / Telephone *</label>
              <input type="tel" id="gw-client-phone" name="client_phone" class="gw-input" placeholder="e.g. 0908 782 7867" value="{{ auth()->user()?->phone }}" required />
            </div>
          </div>

          <div class="gw-form-row">
            <div>
              <label for="gw-client-email" class="gw-field-label">Email Address *</label>
              <input type="email" id="gw-client-email" name="client_email" class="gw-input" placeholder="name@company.com" value="{{ auth()->user()?->email }}" required />
            </div>
            <div>
              <label for="gw-project-scope" class="gw-field-label">Primary Scope *</label>
              <select id="gw-project-scope" name="project_scope" class="gw-select" required>
                <option value="Residential Construction (RSDTL-CONST)">Residential Construction (₱9,000+ Tier)</option>
                <option value="Commercial Building (COM-CONST)">Commercial Building (₱150,000+ Tier)</option>
                <option value="Renovation & Remodeling (REVO&REMOD-CONST)">Renovation &amp; Remodeling (₱450,000+ Tier)</option>
                <option value="Architectural & Civil Works (ARCHI&CIVIL_WORKS)">Architectural &amp; Civil Works (₱40,000+ Tier)</option>
                <option value="Project Management">Turnkey Project Management (₱40,000+ Tier)</option>
                <option value="Bulk Cement, Sand & Gravel Supply">Bulk Cement, River Sand &amp; Crushed Gravel Supply</option>
              </select>
            </div>
          </div>

          <div style="margin-bottom:18px;">
            <label for="gw-project-notes" class="gw-field-label">Project Location &amp; Specifications *</label>
            <textarea id="gw-project-notes" name="project_notes" rows="4" class="gw-textarea" placeholder="Specify your site barangay/municipality in Iloilo, target timeline, or required quantities of cement, sand, and gravel..." required></textarea>
          </div>

          <button type="submit" class="gw-btn-amber" style="width:100%;padding:14px 24px;font-size:14.5px;">
            <i class="fas fa-paper-plane" aria-hidden="true"></i>
            <span>Transmit Project Dispatch Request</span>
          </button>

          <div id="gw-form-error" class="gw-form-feedback" role="alert" aria-live="polite">
            <i class="fas fa-triangle-exclamation" aria-hidden="true"></i>
            <span id="gw-form-error-text">Please complete all required fields with a valid email and contact number.</span>
          </div>

          <div id="gw-form-success" class="gw-form-feedback" role="status" aria-live="polite">
            <i class="fas fa-circle-check" aria-hidden="true"></i>
            <span id="gw-form-success-text">Dispatch logged! Your request was routed directly to jcjamesula@gmail.com. Our Iloilo engineering desk (0908 782 7867) will contact you shortly.</span>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>
@endif

<!-- SWISS-GRID ARCHITECTURAL FOOTER -->
<footer class="gw-footer" role="contentinfo">
  <div class="gw-container">
    <div class="gw-footer-grid">
      <!-- Brand Column -->
      <div>
        <a href="{{ $homeUrl }}" class="gw-brand" style="margin-bottom:16px;">
          <img src="{{ $logoUrl }}" alt="F+ Construction Footer Logo" class="gw-brand-logo" width="44" height="44" loading="lazy" />
          <div class="gw-brand-text">
            <span class="gw-brand-name">F<span>+</span> CONSTRUCTION</span>
            <span class="gw-brand-tag">DESIGN · BUILD · SUPPLY</span>
          </div>
        </a>
        <p style="font-size:14px;line-height:1.65;color:var(--gw-text-muted);margin:0 0 18px;max-width:340px;">
          Full-service architectural engineering, general contracting, and ASTM-grade construction material supply based in Barangay Ermita, Dumangas, Iloilo.
        </p>
        <div style="font-family:var(--gw-font-mono);font-size:11.5px;color:#e2e8f0;">
          <div><i class="fas fa-location-crosshairs" style="color:var(--gw-amber);margin-right:7px;"></i>10°49'N 122°43'E · ILOILO, PH</div>
        </div>
      </div>

      <!-- Construction Services Column -->
      <div>
        <h3 class="gw-footer-heading">01 / Construction Services</h3>
        <ul class="gw-footer-links">
          <li><a href="{{ $servicesUrl }}" style="color:var(--gw-amber);font-weight:700;"><i class="fas fa-arrow-right"></i> All Services Page &rarr;</a></li>
          <li><a href="{{ $servicesUrl }}#cat-residential"><i class="fas fa-angle-right"></i> Residential Construction</a></li>
          <li><a href="{{ $servicesUrl }}#cat-commercial"><i class="fas fa-angle-right"></i> Commercial Building</a></li>
          <li><a href="{{ $servicesUrl }}#cat-renovation"><i class="fas fa-angle-right"></i> Renovation &amp; Remodeling</a></li>
          <li><a href="{{ $servicesUrl }}#cat-civil"><i class="fas fa-angle-right"></i> Architectural &amp; Civil Works</a></li>
          <li><a href="{{ $servicesUrl }}#cat-management"><i class="fas fa-angle-right"></i> Project Management</a></li>
        </ul>
      </div>

      <!-- Material Shop Column -->
      <div>
        <h3 class="gw-footer-heading">02 / Material Shop</h3>
        <ul class="gw-footer-links">
          <li><a href="{{ $cementUrl }}"><i class="fas fa-angle-right"></i> Portland Cement (40kg)</a></li>
          <li><a href="{{ $sandUrl }}"><i class="fas fa-angle-right"></i> Washed River Sand</a></li>
          <li><a href="{{ $gravelUrl }}"><i class="fas fa-angle-right"></i> Crushed Gravel 3/4&quot;</a></li>
          <li><a href="{{ $shopUrl }}"><i class="fas fa-angle-right"></i> Full Supply Storefront</a></li>
          <li><a href="{{ $cartUrl }}"><i class="fas fa-angle-right"></i> Material Cart &amp; Checkout</a></li>
        </ul>
      </div>

      <!-- Direct Coordinates Column -->
      <div>
        <h3 class="gw-footer-heading">03 / Contact &amp; Client Access</h3>
        <ul class="gw-footer-links">
          <li>
            <a href="tel:+639087827867" data-copy="0908 782 7867">
              <i class="fas fa-phone-alt" style="color:var(--gw-amber);"></i>
              <span>0908 782 7867</span>
            </a>
          </li>
          <li>
            <a href="mailto:jcjamesula@gmail.com" data-copy="jcjamesula@gmail.com">
              <i class="fas fa-envelope" style="color:var(--gw-amber);"></i>
              <span>jcjamesula@gmail.com</span>
            </a>
          </li>
          <li>
            <a href="https://maps.app.goo.gl/zMfGy67Hz6duXvDN9" target="_blank" rel="noopener noreferrer" data-copy="Brgy. Ermita, Dumangas, Iloilo, Philippines 5006">
              <i class="fas fa-map-pin" style="color:var(--gw-amber);"></i>
              <span>Brgy. Ermita, Dumangas, Iloilo</span>
            </a>
          </li>
          <li>
            <a href="{{ $accountUrl }}">
              <i class="fas fa-user-shield" style="color:var(--gw-amber);"></i>
              <span>Client Portal / My Account</span>
            </a>
          </li>
          <li>
            <a href="{{ $privacyUrl }}">
              <i class="fas fa-shield-halved" style="color:var(--gw-amber);"></i>
              <span>Privacy Policy &amp; Terms</span>
            </a>
          </li>
        </ul>
      </div>
    </div>

    <div class="gw-footer-bottom">
      <div>
        &copy; {{ $year }} <strong>F+ CONSTRUCTION</strong> (Design | Build | Supply). All Rights Reserved.
      </div>
      <div style="display:flex;gap:18px;flex-wrap:wrap;">
        <a href="{{ asset('sitemap.xml') }}" style="color:var(--gw-text-muted);">Sitemap.xml</a>
        <a href="{{ asset('llms.txt') }}" style="color:var(--gw-text-muted);">LLMs.txt</a>
        <a href="{{ $checkoutUrl }}" style="color:var(--gw-amber-bright);">Checkout &rarr;</a>
      </div>
    </div>
  </div>
</footer>

<!-- DesignSpells Global Floating Toast Notification -->
<div id="gw-toast" class="gw-toast" role="status" aria-live="polite">
  <i class="fas fa-bolt" style="color:var(--gw-amber);"></i>
  <span id="gw-toast-msg">Item added to requisition cart.</span>
  <a href="{{ $cartUrl }}" id="gw-toast-link" class="gw-toast-action">View Cart &rarr;</a>
</div>
