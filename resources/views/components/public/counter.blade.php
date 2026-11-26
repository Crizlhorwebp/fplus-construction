@php
    $shopUrl = route('shop.index');
@endphp

<section id="estimator" class="gw-section gw-grid-bg" aria-label="Interactive Material and Project Cost Estimator">
  <div class="gw-container">
    <div class="gw-chapter-bar">
      <div>
        <div class="gw-chapter-meta">
          <span>[ 03 / COST ESTIMATOR ]</span>
          <span>·</span>
          <span>LIVE BOQ &amp; AGGREGATE CALCULATOR</span>
        </div>
        <h2 class="gw-chapter-title">Instant Material &amp; Build Estimator.</h2>
      </div>
      <p class="gw-chapter-desc">
        Configure your required cement bags, sand/gravel tonnage, and engineering retainer tier to compute a live Iloilo yard estimate.
      </p>
    </div>

    <div class="gw-estimator-wrap">
      <!-- Left Interactive Sliders -->
      <div class="gw-calc-controls">
        <div class="gw-calc-group">
          <div class="gw-calc-label-row">
            <label for="gw-calc-cement" class="gw-calc-label">
              <i class="fas fa-cube" style="color:var(--gw-amber);margin-right:8px;"></i>
              Portland Cement Type 1 (40kg Bags · ₱250/bag)
            </label>
            <span class="gw-calc-value-badge" id="gw-calc-cement-val">20 Bags</span>
          </div>
          <input type="range" id="gw-calc-cement" class="gw-range-slider" min="0" max="200" step="5" value="20" />
        </div>

        <div class="gw-calc-group">
          <div class="gw-calc-label-row">
            <label for="gw-calc-sand" class="gw-calc-label">
              <i class="fas fa-mound" style="color:var(--gw-amber);margin-right:8px;"></i>
              Washed River Sand (Tons / Yards · ₱1,100/ton)
            </label>
            <span class="gw-calc-value-badge" id="gw-calc-sand-val">4 Tons</span>
          </div>
          <input type="range" id="gw-calc-sand" class="gw-range-slider" min="0" max="50" step="1" value="4" />
        </div>

        <div class="gw-calc-group">
          <div class="gw-calc-label-row">
            <label for="gw-calc-gravel" class="gw-calc-label">
              <i class="fas fa-hill-rockslide" style="color:var(--gw-amber);margin-right:8px;"></i>
              Crushed Gravel 3/4&quot; (Tons / Yards · ₱1,320/ton)
            </label>
            <span class="gw-calc-value-badge" id="gw-calc-gravel-val">4 Tons</span>
          </div>
          <input type="range" id="gw-calc-gravel" class="gw-range-slider" min="0" max="50" step="1" value="4" />
        </div>

        <div class="gw-calc-group">
          <div class="gw-calc-label-row">
            <label for="gw-calc-service" class="gw-calc-label">
              <i class="fas fa-hard-hat" style="color:var(--gw-amber);margin-right:8px;"></i>
              Contracting &amp; Engineering Service Tier (Optional)
            </label>
          </div>
          <select id="gw-calc-service" class="gw-select">
            <option value="0" data-label="Supply Only (No Contracting Retainer)">Supply Only (₱0.00)</option>
            <option value="9000" data-label="Residential Construction (RSDTL-CONST)" selected>Residential Construction Base Tier (₱9,000.00)</option>
            <option value="40000" data-label="Architectural & Civil Works (ARCHI&CIVIL_WORKS)">Architectural &amp; Civil Works (₱40,000.00)</option>
            <option value="40000" data-label="Project Management Retainer">Turnkey Project Management (₱40,000.00)</option>
            <option value="150000" data-label="Commercial Building (COM-CONST)">Commercial Building Mobilization (₱150,000.00)</option>
            <option value="450000" data-label="Renovation & Remodeling (REVO&REMOD-CONST)">Full Structural Renovation &amp; Remodeling (₱450,000.00)</option>
          </select>
        </div>
      </div>

      <!-- Right Live Telemetry Summary Box -->
      <div class="gw-calc-summary">
        <div>
          <div style="font-family:var(--gw-font-mono);font-size:11px;letter-spacing:0.12em;color:var(--gw-text-muted);text-transform:uppercase;">
            LIVE BILL OF QUANTITIES ESTIMATE
          </div>
          <div class="gw-calc-total-num" id="gw-calc-total">₱23,680.00</div>

          <div class="gw-calc-breakdown">
            <div class="gw-calc-line">
              <span>Portland Cement (<span id="gw-line-cement-qty">20</span> bags)</span>
              <strong id="gw-line-cement-cost">₱5,000.00</strong>
            </div>
            <div class="gw-calc-line">
              <span>Washed River Sand (<span id="gw-line-sand-qty">4</span> tons)</span>
              <strong id="gw-line-sand-cost">₱4,400.00</strong>
            </div>
            <div class="gw-calc-line">
              <span>Crushed Gravel 3/4&quot; (<span id="gw-line-gravel-qty">4</span> tons)</span>
              <strong id="gw-line-gravel-cost">₱5,280.00</strong>
            </div>
            <div class="gw-calc-line" style="color:var(--gw-amber-bright);">
              <span id="gw-line-service-name">Residential Construction Tier</span>
              <strong id="gw-line-service-cost">₱9,000.00</strong>
            </div>
          </div>
        </div>

        <div style="display:flex;flex-direction:column;gap:10px;">
          <button type="button" id="gw-apply-estimate-btn" class="gw-btn-amber" style="width:100%;">
            <i class="fas fa-file-signature" aria-hidden="true"></i>
            <span>Send Estimate to Dispatch Form</span>
          </button>
          <a href="{{ $shopUrl }}" class="gw-btn-ghost" style="width:100%;text-align:center;">
            <i class="fas fa-shopping-cart" aria-hidden="true"></i>
            <span>Order Individual Items in Store</span>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>
