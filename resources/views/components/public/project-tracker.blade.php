@php
    $p1 = asset('uploads/2026/08/788665775_1513438660586558_6947713688017097130_n.jpg');
    $p2 = asset('uploads/2026/08/788072695_2117478319163200_7586398824398787696_n.jpg');
    $p3 = asset('uploads/2026/08/788897282_1764455898170861_7125406319656812613_n.jpg');
    $imgQuality4 = asset('uploads/2026/08/quality-4.jpg');
    $imgQuality2 = asset('uploads/2026/08/quality-2.jpg');
    $imgNi = asset('uploads/2026/08/ni.jpg');
@endphp

<section id="portfolio" class="gw-section gw-section-alt" aria-label="Live Client Project Tracker and Field Documentation">
  <div id="tracker" style="position:relative;top:-90px;visibility:hidden;"></div>
  <div class="gw-container">
    <div class="gw-chapter-bar">
      <div>
        <div class="gw-chapter-meta">
          <span>[ 04 / LIVE CLIENT PROJECT TRACKER ]</span>
          <span>·</span>
          <span>REAL-TIME DUMANGAS &amp; ILOILO FIELD TELEMETRY</span>
        </div>
        <h2 class="gw-chapter-title">Live Client Project Tracker &amp; Field Execution.</h2>
      </div>
      <p class="gw-chapter-desc">
        Real-time construction milestones, filterable site photo feeds, lookahead engineering schedule, and one-click digital milestone approval for active Iloilo projects.
      </p>
    </div>

    <!-- MAIN INTERACTIVE LIVE PROJECT TRACKER COMPONENT -->
    <div id="gw-project-tracker" class="gw-tracker-root"
         data-img-photo1="{{ $p1 }}"
         data-img-photo2="{{ $p2 }}"
         data-img-photo3="{{ $p3 }}"
         data-img-quality4="{{ $imgQuality4 }}"
         data-img-quality2="{{ $imgQuality2 }}"
         data-img-ni="{{ $imgNi }}">

      <!-- 1. LIVE SITE STATUS SUMMARY BANNER -->
      <div class="gw-tracker-telemetry-grid">
        <div class="gw-tracker-telemetry-card">
          <div class="gw-tracker-telemetry-header">
            <span class="gw-tracker-telemetry-label">LAST TELEMETRY UPDATE</span>
            <i class="fas fa-satellite-dish gw-tracker-telemetry-icon" aria-hidden="true"></i>
          </div>
          <div class="gw-tracker-telemetry-value">Today, 11:45 AM PHT</div>
          <div class="gw-tracker-telemetry-sub is-live">
            <span class="gw-pulse-dot" style="width:6px;height:6px;" aria-hidden="true"></span>
            <span>Live Field Station Ermita (2h ago)</span>
          </div>
        </div>

        <div class="gw-tracker-telemetry-card">
          <div class="gw-tracker-telemetry-header">
            <span class="gw-tracker-telemetry-label">CURRENT ACTIVE PHASE</span>
            <i class="fas fa-hard-hat gw-tracker-telemetry-icon" aria-hidden="true"></i>
          </div>
          <div class="gw-tracker-telemetry-value">Phase 03: Framing &amp; Slab</div>
          <div class="gw-tracker-telemetry-sub">
            <i class="fas fa-users" aria-hidden="true"></i>
            <span>14 Ironworkers &amp; Masons On Site</span>
          </div>
        </div>

        <div class="gw-tracker-telemetry-card">
          <div class="gw-tracker-telemetry-header">
            <span class="gw-tracker-telemetry-label">NEXT SCHEDULED INSPECTION</span>
            <i class="fas fa-clipboard-check gw-tracker-telemetry-icon" aria-hidden="true"></i>
          </div>
          <div class="gw-tracker-telemetry-value">Wed, Oct 28, 2026</div>
          <div class="gw-tracker-telemetry-sub">
            <i class="fas fa-building" aria-hidden="true"></i>
            <span>LGU Municipal &amp; Structural QA</span>
          </div>
        </div>

        <div class="gw-tracker-telemetry-card">
          <div class="gw-tracker-telemetry-header">
            <span class="gw-tracker-telemetry-label">ENVIRONMENTAL CURING INDEX</span>
            <i class="fas fa-cloud-sun gw-tracker-telemetry-icon" aria-hidden="true"></i>
          </div>
          <div class="gw-tracker-telemetry-value">31°C · Clear Sky</div>
          <div class="gw-tracker-telemetry-sub is-live">
            <i class="fas fa-temperature-arrow-up" aria-hidden="true"></i>
            <span>Concrete Curing Index: 98% Optimal</span>
          </div>
        </div>
      </div>

      <!-- 2. PROJECT IDENTITY & OVERALL PROGRESS -->
      <div class="gw-tracker-project-header">
        <div class="gw-tracker-project-meta">
          <div class="gw-tracker-project-tagline">
            <i class="fas fa-shield-halved" aria-hidden="true"></i>
            <span>AUTHENTICATED CLIENT PORTAL · PROJECT REF #FP-2026-ILO-088</span>
          </div>
          <h3 class="gw-tracker-project-title">Villa Estela Two-Storey Modern Residence</h3>
          <div class="gw-tracker-project-details">
            <span><i class="fas fa-user-check" style="color:var(--gw-amber);"></i> Client: Engr. Marco Villanueva</span>
            <span><i class="fas fa-map-marker-alt" style="color:var(--gw-amber);"></i> Brgy. Ermita, Dumangas, Iloilo</span>
            <span><i class="fas fa-compass-drafting" style="color:var(--gw-amber);"></i> Lead: Engr. R. Alonday, PE</span>
          </div>
        </div>

        <div class="gw-tracker-overall-progress">
          <div class="gw-tracker-progress-top">
            <span class="gw-tracker-progress-lbl">OVERALL COMPLETION</span>
            <span class="gw-tracker-progress-pct">68%</span>
          </div>
          <div class="gw-tracker-progress-track">
            <div class="gw-tracker-progress-bar" style="width:68%;"></div>
          </div>
          <div class="gw-tracker-progress-footer">
            <span>Started: Sep 01, 2026</span>
            <span style="color:var(--gw-amber-bright);">Target Handover: Jan 10, 2027</span>
          </div>
        </div>
      </div>

      <!-- 3. INTERACTIVE MILESTONE STEPPER -->
      <div class="gw-tracker-stepper-wrap">
        <div class="gw-tracker-stepper-nav" role="tablist" aria-label="Construction Phases Stepper">
          <button type="button" class="gw-tracker-step-btn" data-phase="phase-01" role="tab" aria-selected="false">
            <div class="gw-tracker-step-top">
              <span class="gw-tracker-step-num">01 / PHASE</span>
              <span class="gw-tracker-step-badge is-completed"><i class="fas fa-check"></i></span>
            </div>
            <div class="gw-tracker-step-name">Site Prep</div>
            <div class="gw-tracker-step-status-text">100% · Completed</div>
          </button>

          <button type="button" class="gw-tracker-step-btn" data-phase="phase-02" role="tab" aria-selected="false">
            <div class="gw-tracker-step-top">
              <span class="gw-tracker-step-num">02 / PHASE</span>
              <span class="gw-tracker-step-badge is-completed"><i class="fas fa-check"></i></span>
            </div>
            <div class="gw-tracker-step-name">Foundation</div>
            <div class="gw-tracker-step-status-text">100% · Completed</div>
          </button>

          <button type="button" class="gw-tracker-step-btn is-active" data-phase="phase-03" role="tab" aria-selected="true">
            <div class="gw-tracker-step-top">
              <span class="gw-tracker-step-num">03 / PHASE</span>
              <span class="gw-tracker-step-badge is-current"><span class="gw-pulse-dot" style="width:6px;height:6px;"></span></span>
            </div>
            <div class="gw-tracker-step-name">Framing &amp; Slab</div>
            <div class="gw-tracker-step-status-text" style="color:var(--gw-amber-bright);">78% · In Progress</div>
          </button>

          <button type="button" class="gw-tracker-step-btn" data-phase="phase-04" role="tab" aria-selected="false">
            <div class="gw-tracker-step-top">
              <span class="gw-tracker-step-num">04 / PHASE</span>
              <span class="gw-tracker-step-badge is-scheduled"><i class="fas fa-clock"></i></span>
            </div>
            <div class="gw-tracker-step-name">MEP &amp; Utilities</div>
            <div class="gw-tracker-step-status-text">0% · Scheduled</div>
          </button>

          <button type="button" class="gw-tracker-step-btn" data-phase="phase-05" role="tab" aria-selected="false">
            <div class="gw-tracker-step-top">
              <span class="gw-tracker-step-num">05 / PHASE</span>
              <span class="gw-tracker-step-badge is-scheduled"><i class="fas fa-clock"></i></span>
            </div>
            <div class="gw-tracker-step-name">Finishing Works</div>
            <div class="gw-tracker-step-status-text">0% · Scheduled</div>
          </button>

          <button type="button" class="gw-tracker-step-btn" data-phase="phase-06" role="tab" aria-selected="false">
            <div class="gw-tracker-step-top">
              <span class="gw-tracker-step-num">06 / PHASE</span>
              <span class="gw-tracker-step-badge is-scheduled"><i class="fas fa-flag-checkered"></i></span>
            </div>
            <div class="gw-tracker-step-name">Final Handover</div>
            <div class="gw-tracker-step-status-text">0% · Scheduled</div>
          </button>
        </div>

        <!-- Dynamic Phase Detail Display Card -->
        <div id="gw-tracker-phase-panel" class="gw-tracker-phase-panel" role="region" aria-live="polite"></div>
      </div>

      <!-- 4. SUB-NAVIGATION TABS -->
      <div class="gw-tracker-tabs-bar">
        <div class="gw-tracker-tabs" role="tablist" aria-label="Tracker Views">
          <button type="button" class="gw-tracker-tab-btn is-active" data-tab="photos" role="tab" aria-selected="true">
            <i class="fas fa-images" aria-hidden="true"></i>
            <span>Progress Photo Feed</span>
          </button>
          <button type="button" class="gw-tracker-tab-btn" data-tab="slider" role="tab" aria-selected="false">
            <i class="fas fa-sliders" aria-hidden="true"></i>
            <span>Before / After Comparison</span>
          </button>
          <button type="button" class="gw-tracker-tab-btn" data-tab="timeline" role="tab" aria-selected="false">
            <i class="fas fa-timeline" aria-hidden="true"></i>
            <span>Schedule &amp; 2-Week Lookahead</span>
          </button>
        </div>

        <div style="font-family:var(--gw-font-mono);font-size:12px;color:var(--gw-text-muted);">
          <i class="fas fa-camera-retro" style="color:var(--gw-amber);margin-right:6px;"></i>
          <span>Verified Dumangas, Iloilo Construction Media Logs</span>
        </div>
      </div>

      <!-- TAB VIEW A: FILTERABLE PROGRESS PHOTO FEED -->
      <div id="gw-tracker-feed-view" class="gw-tracker-feed-view" role="tabpanel">
        <div class="gw-tracker-photo-filters" role="tablist" aria-label="Photo Filter Pills">
          <button type="button" class="gw-tracker-filter-pill is-active" data-filter="all">All Photos (6)</button>
          <button type="button" class="gw-tracker-filter-pill" data-filter="recent">Latest Week (3)</button>
          <button type="button" class="gw-tracker-filter-pill" data-phase-filter="phase-03">Phase 03: Framing (2)</button>
          <button type="button" class="gw-tracker-filter-pill" data-phase-filter="phase-02">Phase 02: Foundation (2)</button>
          <button type="button" class="gw-tracker-filter-pill" data-phase-filter="phase-01">Phase 01: Site Prep (1)</button>
          <button type="button" class="gw-tracker-filter-pill" data-phase-filter="phase-06">Target Design (1)</button>
        </div>

        <div class="gw-tracker-photo-grid">
          <article class="gw-tracker-photo-card" data-card-phase="phase-03" data-recent="true">
            <div class="gw-tracker-photo-media" title="Click to open inspection lightbox">
              <span class="gw-tracker-photo-tag"><span class="gw-pulse-dot" style="width:6px;height:6px;"></span> PHASE 03 · OCT 25</span>
              <div class="gw-tracker-photo-zoom-icon"><i class="fas fa-expand"></i></div>
              <img src="{{ $imgQuality4 }}" alt="Rebar Ultrasonic Testing and QA Certification in Dumangas" loading="lazy" />
            </div>
            <div class="gw-tracker-photo-body">
              <div>
                <div class="gw-tracker-photo-date">
                  <i class="fas fa-calendar-check"></i>
                  <span>Oct 25, 2026 · 11:15 AM PHT</span>
                </div>
                <h4 class="gw-tracker-photo-title">Rebar Ultrasonic Testing &amp; QA Certification</h4>
                <p class="gw-tracker-photo-desc">Non-destructive weld testing and Grade 60 tie inspection completed on second-floor load-bearing columns.</p>
              </div>
              <div class="gw-tracker-photo-footer">
                <button type="button" class="gw-tracker-photo-inspect-btn">
                  <i class="fas fa-clipboard-list"></i> Inspect Notes &rarr;
                </button>
                <button type="button" class="gw-tracker-photo-inquire-btn" title="Ask a question about this update">
                  <i class="fas fa-comment-dots"></i> Inquire
                </button>
              </div>
            </div>
          </article>

          <article class="gw-tracker-photo-card" data-card-phase="phase-03" data-recent="true">
            <div class="gw-tracker-photo-media" title="Click to open inspection lightbox">
              <span class="gw-tracker-photo-tag"><i class="fas fa-layer-group"></i> PHASE 03 · OCT 24</span>
              <div class="gw-tracker-photo-zoom-icon"><i class="fas fa-expand"></i></div>
              <img src="{{ $p2 }}" alt="Suspended Slab Shoring and Column Elevation in Iloilo" loading="lazy" />
            </div>
            <div class="gw-tracker-photo-body">
              <div>
                <div class="gw-tracker-photo-date">
                  <i class="fas fa-calendar-check"></i>
                  <span>Oct 24, 2026 · 03:40 PM PHT</span>
                </div>
                <h4 class="gw-tracker-photo-title">Suspended Slab Shoring &amp; Column Elevation</h4>
                <p class="gw-tracker-photo-desc">Formwork, scaffolding, and cantilever beam shoring erected under direct resident engineer supervision.</p>
              </div>
              <div class="gw-tracker-photo-footer">
                <button type="button" class="gw-tracker-photo-inspect-btn">
                  <i class="fas fa-clipboard-list"></i> Inspect Notes &rarr;
                </button>
                <button type="button" class="gw-tracker-photo-inquire-btn" title="Ask a question about this update">
                  <i class="fas fa-comment-dots"></i> Inquire
                </button>
              </div>
            </div>
          </article>

          <article class="gw-tracker-photo-card" data-card-phase="phase-02" data-recent="true">
            <div class="gw-tracker-photo-media" title="Click to open inspection lightbox">
              <span class="gw-tracker-photo-tag"><i class="fas fa-check-circle" style="color:var(--gw-emerald);"></i> PHASE 02 · OCT 21</span>
              <div class="gw-tracker-photo-zoom-icon"><i class="fas fa-expand"></i></div>
              <img src="{{ $imgQuality2 }}" alt="Plinth Beam Curing and 28-Day Strength Test in Iloilo" loading="lazy" />
            </div>
            <div class="gw-tracker-photo-body">
              <div>
                <div class="gw-tracker-photo-date">
                  <i class="fas fa-calendar-check"></i>
                  <span>Oct 21, 2026 · 09:30 AM PHT</span>
                </div>
                <h4 class="gw-tracker-photo-title">Plinth Beam Curing &amp; 28-Day Strength Test</h4>
                <p class="gw-tracker-photo-desc">Compressive break tests achieved 3,920 PSI against 3,500 PSI spec. Moisture barrier applied over perimeter.</p>
              </div>
              <div class="gw-tracker-photo-footer">
                <button type="button" class="gw-tracker-photo-inspect-btn">
                  <i class="fas fa-clipboard-list"></i> Inspect Notes &rarr;
                </button>
                <button type="button" class="gw-tracker-photo-inquire-btn" title="Ask a question about this update">
                  <i class="fas fa-comment-dots"></i> Inquire
                </button>
              </div>
            </div>
          </article>

          <article class="gw-tracker-photo-card" data-card-phase="phase-02" data-recent="false">
            <div class="gw-tracker-photo-media" title="Click to open inspection lightbox">
              <span class="gw-tracker-photo-tag"><i class="fas fa-check-circle" style="color:var(--gw-emerald);"></i> PHASE 02 · OCT 18</span>
              <div class="gw-tracker-photo-zoom-icon"><i class="fas fa-expand"></i></div>
              <img src="{{ $p1 }}" alt="Footing Rebar Cage Mat and Anchor Bolts Assembly" loading="lazy" />
            </div>
            <div class="gw-tracker-photo-body">
              <div>
                <div class="gw-tracker-photo-date">
                  <i class="fas fa-calendar-check"></i>
                  <span>Oct 18, 2026 · 08:20 AM PHT</span>
                </div>
                <h4 class="gw-tracker-photo-title">Footing Rebar Cage Mat &amp; Anchor Bolts</h4>
                <p class="gw-tracker-photo-desc">Deformed bar mat placed over 100mm lean concrete base with anti-corrosion spacers and tie-beam alignments.</p>
              </div>
              <div class="gw-tracker-photo-footer">
                <button type="button" class="gw-tracker-photo-inspect-btn">
                  <i class="fas fa-clipboard-list"></i> Inspect Notes &rarr;
                </button>
                <button type="button" class="gw-tracker-photo-inquire-btn" title="Ask a question about this update">
                  <i class="fas fa-comment-dots"></i> Inquire
                </button>
              </div>
            </div>
          </article>

          <article class="gw-tracker-photo-card" data-card-phase="phase-01" data-recent="false">
            <div class="gw-tracker-photo-media" title="Click to open inspection lightbox">
              <span class="gw-tracker-photo-tag"><i class="fas fa-check-circle" style="color:var(--gw-emerald);"></i> PHASE 01 · OCT 10</span>
              <div class="gw-tracker-photo-zoom-icon"><i class="fas fa-expand"></i></div>
              <img src="{{ $p3 }}" alt="Civil Earthworks, Site Leveling and Aggregate Delivery" loading="lazy" />
            </div>
            <div class="gw-tracker-photo-body">
              <div>
                <div class="gw-tracker-photo-date">
                  <i class="fas fa-calendar-check"></i>
                  <span>Oct 10, 2026 · 07:45 AM PHT</span>
                </div>
                <h4 class="gw-tracker-photo-title">Civil Earthworks, Site Leveling &amp; Aggregate Dump</h4>
                <p class="gw-tracker-photo-desc">Excavator grading, subgrade compaction, and washed river sand delivery at Dumangas site.</p>
              </div>
              <div class="gw-tracker-photo-footer">
                <button type="button" class="gw-tracker-photo-inspect-btn">
                  <i class="fas fa-clipboard-list"></i> Inspect Notes &rarr;
                </button>
                <button type="button" class="gw-tracker-photo-inquire-btn" title="Ask a question about this update">
                  <i class="fas fa-comment-dots"></i> Inquire
                </button>
              </div>
            </div>
          </article>

          <article class="gw-tracker-photo-card" data-card-phase="phase-06" data-recent="false">
            <div class="gw-tracker-photo-media" title="Click to open inspection lightbox">
              <span class="gw-tracker-photo-tag"><i class="fas fa-award" style="color:var(--gw-amber);"></i> TARGET DESIGN</span>
              <div class="gw-tracker-photo-zoom-icon"><i class="fas fa-expand"></i></div>
              <img src="{{ $imgNi }}" alt="Approved Architectural Perspective and Elevation" loading="lazy" />
            </div>
            <div class="gw-tracker-photo-body">
              <div>
                <div class="gw-tracker-photo-date">
                  <i class="fas fa-calendar-check"></i>
                  <span>Oct 01, 2026 · Approved Architectural Perspective</span>
                </div>
                <h4 class="gw-tracker-photo-title">Approved Architectural Perspective &amp; Elevation</h4>
                <p class="gw-tracker-photo-desc">Turnkey residential 3D render approved by client Engr. Marco Villanueva for Dumangas site completion.</p>
              </div>
              <div class="gw-tracker-photo-footer">
                <button type="button" class="gw-tracker-photo-inspect-btn">
                  <i class="fas fa-clipboard-list"></i> Inspect Notes &rarr;
                </button>
                <button type="button" class="gw-tracker-photo-inquire-btn" title="Ask a question about this update">
                  <i class="fas fa-comment-dots"></i> Inquire
                </button>
              </div>
            </div>
          </article>
        </div>
      </div>

      <!-- TAB VIEW B: INTERACTIVE BEFORE / AFTER COMPARISON SLIDER -->
      <div id="gw-tracker-slider-view" class="gw-tracker-slider-view" role="tabpanel" style="display:none;">
        <div class="gw-tracker-slider-topbar">
          <div class="gw-tracker-slider-title-wrap">
            <h3>Interactive Site Progress Comparison Slider</h3>
            <p>Drag the circular handle or select an engineering phase comparison preset below to inspect structural evolution.</p>
          </div>
          <div class="gw-tracker-slider-presets" role="tablist" aria-label="Comparison Presets">
            <button type="button" class="gw-tracker-slider-preset-btn is-active" data-preset="preset-1">Site Clearing vs. Slab</button>
            <button type="button" class="gw-tracker-slider-preset-btn" data-preset="preset-2">Footing vs. 2-Storey Frame</button>
            <button type="button" class="gw-tracker-slider-preset-btn" data-preset="preset-3">Current vs. Target Elevation</button>
          </div>
        </div>

        <div id="gw-slider-stage" class="gw-tracker-slider-stage" aria-label="Before and After visual comparison">
          <img id="gw-slider-img-after" class="gw-tracker-slider-img-after" src="{{ $p2 }}" alt="After / Current Progress Photo" />
          <span id="gw-slider-lbl-after" class="gw-tracker-slider-pill-after">CURRENT · SUSPENDED SLAB SHORING (OCT 2026)</span>

          <div id="gw-slider-overlay" class="gw-tracker-slider-overlay">
            <img id="gw-slider-img-before" class="gw-tracker-slider-img-before" src="{{ $p3 }}" alt="Before / Past Progress Photo" />
            <span id="gw-slider-lbl-before" class="gw-tracker-slider-pill-before">BEFORE · SITE EXCAVATION (SEP 2026)</span>
          </div>

          <div id="gw-slider-divider" class="gw-tracker-slider-divider">
            <div class="gw-tracker-slider-handle" aria-hidden="true">
              <i class="fas fa-left-right"></i>
            </div>
          </div>

          <input type="range" id="gw-slider-range" class="gw-tracker-slider-range-input" min="0" max="100" value="50" aria-label="Before / After Comparison Split Slider" />
        </div>

        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;font-family:var(--gw-font-mono);font-size:12px;color:var(--gw-text-muted);">
          <span><i class="fas fa-hand-pointer" style="color:var(--gw-amber);margin-right:6px;"></i>Click &amp; drag anywhere across the frame to compare</span>
          <button type="button" class="gw-btn-ghost gw-tracker-inquire-trigger" data-inquire-subject="Before/After Comparison Inquiry (FP-2026-ILO-088)" style="font-size:12px;padding:6px 16px;">
            <i class="fas fa-comment-dots"></i> Ask Question on This Comparison
          </button>
        </div>
      </div>

      <!-- TAB VIEW C: DYNAMIC SCHEDULE & 2-WEEK LOOKAHEAD TIMELINE -->
      <div id="gw-tracker-timeline-view" class="gw-tracker-timeline-view" role="tabpanel" style="display:none;">
        <div class="gw-tracker-timeline-filters" role="tablist" aria-label="Timeline Filters">
          <button type="button" class="gw-tracker-timeline-filter-btn is-active" data-tfilter="all">All Timeline (8 Items)</button>
          <button type="button" class="gw-tracker-timeline-filter-btn" data-tfilter="completed">Completed Milestones (3)</button>
          <button type="button" class="gw-tracker-timeline-filter-btn" data-tfilter="active">Current Active Work (2)</button>
          <button type="button" class="gw-tracker-timeline-filter-btn" data-tfilter="lookahead">2-Week Lookahead (3)</button>
        </div>

        <div class="gw-tracker-timeline-list">
          <div class="gw-tracker-timeline-item" data-type="completed">
            <div class="gw-tracker-timeline-node is-completed"><i class="fas fa-check"></i></div>
            <div class="gw-tracker-timeline-card">
              <div class="gw-tracker-timeline-header">
                <span class="gw-tracker-timeline-date"><i class="fas fa-calendar"></i> Sep 14, 2026</span>
                <span class="gw-tracker-timeline-chip is-completed">COMPLETED · SIGN-OFF #SO-01</span>
              </div>
              <h4 class="gw-tracker-timeline-title">Site Prep, Geotechnical Soil Compaction &amp; Earthworks</h4>
              <p class="gw-tracker-timeline-details">Lot 14-B grubbing, boundary stakeout, temporary utility hookups, and soil density verification to 250 kPa allowable bearing capacity.</p>
              <div class="gw-tracker-timeline-footer">
                <span class="gw-tracker-timeline-req"><i class="fas fa-truck-ramp-box" style="color:var(--gw-amber);"></i> 40 Tons Washed River Sand + Site Equipment</span>
                <button type="button" class="gw-tracker-timeline-inquire-btn gw-btn-ghost" data-title="Phase 01 Earthworks" style="padding:4px 12px;font-size:11.5px;">Ask Question</button>
              </div>
            </div>
          </div>

          <div class="gw-tracker-timeline-item" data-type="completed">
            <div class="gw-tracker-timeline-node is-completed"><i class="fas fa-check"></i></div>
            <div class="gw-tracker-timeline-card">
              <div class="gw-tracker-timeline-header">
                <span class="gw-tracker-timeline-date"><i class="fas fa-calendar"></i> Oct 02, 2026</span>
                <span class="gw-tracker-timeline-chip is-completed">COMPLETED · SIGN-OFF #SO-02</span>
              </div>
              <h4 class="gw-tracker-timeline-title">Foundation Footing &amp; Plinth Tie-Beam Monolithic Pour</h4>
              <p class="gw-tracker-timeline-details">Monolithic concreting of isolated column footings and tie-beams using 3,500 PSI mix. Slump test 120mm confirmed on site.</p>
              <div class="gw-tracker-timeline-footer">
                <span class="gw-tracker-timeline-req"><i class="fas fa-truck-ramp-box" style="color:var(--gw-amber);"></i> 180 Bags Type 1 Cement + 24 Tons 3/4" Crushed Gravel</span>
                <button type="button" class="gw-tracker-timeline-inquire-btn gw-btn-ghost" data-title="Foundation Concreting" style="padding:4px 12px;font-size:11.5px;">Ask Question</button>
              </div>
            </div>
          </div>

          <div class="gw-tracker-timeline-item" data-type="completed">
            <div class="gw-tracker-timeline-node is-completed"><i class="fas fa-check"></i></div>
            <div class="gw-tracker-timeline-card">
              <div class="gw-tracker-timeline-header">
                <span class="gw-tracker-timeline-date"><i class="fas fa-calendar"></i> Oct 19, 2026</span>
                <span class="gw-tracker-timeline-chip is-completed">COMPLETED · SIGN-OFF #SO-03</span>
              </div>
              <h4 class="gw-tracker-timeline-title">Ground-Floor Columns &amp; Suspended Slab Shoring Erection</h4>
              <p class="gw-tracker-timeline-details">Grade 60 column cages tied, formwork aligned, and steel jack falsework framework positioned for suspended slab.</p>
              <div class="gw-tracker-timeline-footer">
                <span class="gw-tracker-timeline-req"><i class="fas fa-truck-ramp-box" style="color:var(--gw-amber);"></i> Grade 60 Rebars + Heavy Steel Shoring Jacks</span>
                <button type="button" class="gw-tracker-timeline-inquire-btn gw-btn-ghost" data-title="Slab Shoring Erection" style="padding:4px 12px;font-size:11.5px;">Ask Question</button>
              </div>
            </div>
          </div>

          <div class="gw-tracker-timeline-item" data-type="active">
            <div class="gw-tracker-timeline-node is-active"><i class="fas fa-hammer"></i></div>
            <div class="gw-tracker-timeline-card" style="border-color:var(--gw-border-amber);">
              <div class="gw-tracker-timeline-header">
                <span class="gw-tracker-timeline-date"><i class="fas fa-clock"></i> Today · Oct 25, 2026</span>
                <span class="gw-tracker-timeline-chip is-active">IN PROGRESS · CREW ON SITE</span>
              </div>
              <h4 class="gw-tracker-timeline-title">Column Rebar Ultrasonic Testing &amp; Pre-Pour Slab Layout</h4>
              <p class="gw-tracker-timeline-details">Non-destructive testing on column splice welds and conduit layout for second-floor electrical and plumbing penetrations.</p>
              <div class="gw-tracker-timeline-footer">
                <span class="gw-tracker-timeline-req"><i class="fas fa-users" style="color:var(--gw-amber);"></i> Active Crew: 14 Structural Specialists &amp; QA Lead</span>
                <button type="button" class="gw-tracker-timeline-inquire-btn gw-btn-amber" data-title="Active Column QA Inspection" style="padding:4px 14px;font-size:11.5px;">Ask Question Today</button>
              </div>
            </div>
          </div>

          <div class="gw-tracker-timeline-item" data-type="active">
            <div class="gw-tracker-timeline-node is-active"><span class="gw-pulse-dot" style="width:7px;height:7px;"></span></div>
            <div class="gw-tracker-timeline-card">
              <div class="gw-tracker-timeline-header">
                <span class="gw-tracker-timeline-date"><i class="fas fa-calendar-alt"></i> Wed, Oct 28, 2026 · 06:00 AM</span>
                <span class="gw-tracker-timeline-chip is-active">MAJOR MILESTONE · CONCRETING</span>
              </div>
              <h4 class="gw-tracker-timeline-title">4,000 PSI Monolithic Suspended Slab Concrete Pour</h4>
              <p class="gw-tracker-timeline-details">Continuous early-morning pour of second-floor suspended slab deck. Ready-mix transit mixers staged from Dumangas plant.</p>
              <div class="gw-tracker-timeline-footer">
                <span class="gw-tracker-timeline-req"><i class="fas fa-cubes" style="color:var(--gw-amber);"></i> 4,000 PSI Ready-Mix Concrete + Concrete Pump Unit</span>
                <button type="button" class="gw-tracker-timeline-inquire-btn gw-btn-ghost" data-title="Suspended Slab Concrete Pour" style="padding:4px 12px;font-size:11.5px;">Ask Question</button>
              </div>
            </div>
          </div>

          <div class="gw-tracker-timeline-item" data-type="lookahead">
            <div class="gw-tracker-timeline-node is-lookahead"><i class="fas fa-arrow-right"></i></div>
            <div class="gw-tracker-timeline-card">
              <div class="gw-tracker-timeline-header">
                <span class="gw-tracker-timeline-date"><i class="fas fa-calendar-day"></i> Nov 02 – Nov 04, 2026</span>
                <span class="gw-tracker-timeline-chip is-lookahead">LOOKAHEAD · 7-DAY CURE</span>
              </div>
              <h4 class="gw-tracker-timeline-title">7-Day Concrete Cylinder Break Test &amp; Slab Curing Survey</h4>
              <p class="gw-tracker-timeline-details">Ponding cure verification, test cylinder compression laboratory break test, and secondary formwork deflection analysis.</p>
              <div class="gw-tracker-timeline-footer">
                <span class="gw-tracker-timeline-req"><i class="fas fa-vial" style="color:var(--gw-amber);"></i> Certified Laboratory Compression Machine Trial</span>
                <button type="button" class="gw-tracker-timeline-inquire-btn gw-btn-ghost" data-title="Cylinder Break Test" style="padding:4px 12px;font-size:11.5px;">Ask Question</button>
              </div>
            </div>
          </div>

          <div class="gw-tracker-timeline-item" data-type="lookahead">
            <div class="gw-tracker-timeline-node is-lookahead"><i class="fas fa-arrow-right"></i></div>
            <div class="gw-tracker-timeline-card">
              <div class="gw-tracker-timeline-header">
                <span class="gw-tracker-timeline-date"><i class="fas fa-calendar-day"></i> Nov 06, 2026</span>
                <span class="gw-tracker-timeline-chip is-lookahead">LOOKAHEAD · MEP MOBILIZATION</span>
              </div>
              <h4 class="gw-tracker-timeline-title">Plumbing &amp; Electrical Rough-In Crew Mobilization</h4>
              <p class="gw-tracker-timeline-details">Phase 04 kickoff: installation of Series 1000 sanitary piping, PPR-PN20 water distribution lines, and electrical conduits.</p>
              <div class="gw-tracker-timeline-footer">
                <span class="gw-tracker-timeline-req"><i class="fas fa-faucet" style="color:var(--gw-amber);"></i> PPR-PN20 Pipes + PVC Conduit Fittings Staged</span>
                <button type="button" class="gw-tracker-timeline-inquire-btn gw-btn-ghost" data-title="MEP Rough-in Mobilization" style="padding:4px 12px;font-size:11.5px;">Ask Question</button>
              </div>
            </div>
          </div>

          <div class="gw-tracker-timeline-item" data-type="lookahead">
            <div class="gw-tracker-timeline-node is-lookahead"><i class="fas fa-arrow-right"></i></div>
            <div class="gw-tracker-timeline-card">
              <div class="gw-tracker-timeline-header">
                <span class="gw-tracker-timeline-date"><i class="fas fa-calendar-day"></i> Nov 11, 2026</span>
                <span class="gw-tracker-timeline-chip is-lookahead">LOOKAHEAD · MASONRY</span>
              </div>
              <h4 class="gw-tracker-timeline-title">Second Floor 150mm CHB Perimeter Masonry Laying</h4>
              <p class="gw-tracker-timeline-details">Laying structural concrete hollow blocks reinforced with 10mm steel rebar dowels every 3 courses.</p>
              <div class="gw-tracker-timeline-footer">
                <span class="gw-tracker-timeline-req"><i class="fas fa-cubes-stacked" style="color:var(--gw-amber);"></i> 1,800 CHB Blocks + 60 Bags Portland Cement</span>
                <button type="button" class="gw-tracker-timeline-inquire-btn gw-btn-ghost" data-title="CHB Masonry Laying" style="padding:4px 12px;font-size:11.5px;">Ask Question</button>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>

    <!-- 5. LIGHTBOX MODAL WITH BUILDER NOTES -->
    <div id="gw-tracker-lightbox" class="gw-tracker-lightbox-backdrop" role="dialog" aria-modal="true" aria-label="Construction Photo Lightbox">
      <div class="gw-tracker-lightbox-modal">
        <button type="button" id="gw-lb-close" class="gw-tracker-lightbox-close" aria-label="Close Lightbox">
          <i class="fas fa-times"></i>
        </button>

        <div class="gw-tracker-lightbox-media-wrap">
          <button type="button" id="gw-lb-prev" class="gw-tracker-lightbox-nav-btn is-prev" aria-label="Previous Photo">
            <i class="fas fa-chevron-left"></i>
          </button>
          <img id="gw-lb-img" src="" alt="Construction site update preview" />
          <button type="button" id="gw-lb-next" class="gw-tracker-lightbox-nav-btn is-next" aria-label="Next Photo">
            <i class="fas fa-chevron-right"></i>
          </button>
        </div>

        <div class="gw-tracker-lightbox-drawer">
          <div class="gw-tracker-lightbox-header">
            <div id="gw-lb-phase" class="gw-tracker-lightbox-phase-badge">PHASE 03: STRUCTURAL FRAMING</div>
            <h3 id="gw-lb-title" class="gw-tracker-lightbox-title">Rebar Ultrasonic Testing &amp; QA Certification</h3>
            <div id="gw-lb-time" class="gw-tracker-lightbox-timestamp">Oct 25, 2026 · 11:15 AM PHT</div>
          </div>

          <div class="gw-tracker-lightbox-metadata-grid">
            <div class="gw-tracker-meta-cell">
              <span class="gw-tracker-meta-lbl">LOCATION COORDINATE</span>
              <span id="gw-lb-loc" class="gw-tracker-meta-val">Gridline 3-C, Second Floor</span>
            </div>
            <div class="gw-tracker-meta-cell">
              <span class="gw-tracker-meta-lbl">WEATHER TELEMETRY</span>
              <span id="gw-lb-weather" class="gw-tracker-meta-val">Sunny · 31°C · Humidity 68%</span>
            </div>
            <div class="gw-tracker-meta-cell">
              <span class="gw-tracker-meta-lbl">MATERIAL / BATCH</span>
              <span id="gw-lb-batch" class="gw-tracker-meta-val">ASTM Type 1 · Batch #IL-994</span>
            </div>
            <div class="gw-tracker-meta-cell">
              <span class="gw-tracker-meta-lbl">SUPERVISING QC</span>
              <span id="gw-lb-inspector" class="gw-tracker-meta-val">Engr. R. Alonday, PE</span>
            </div>
          </div>

          <div>
            <div class="gw-tracker-lightbox-notes-title">BUILDER &amp; RESIDENT QC NOTES</div>
            <p id="gw-lb-notes" class="gw-tracker-lightbox-notes-text">
              Non-destructive ultrasonic testing conducted on second-floor columns. Steel grade tensile yield verified at 420 MPa.
            </p>
          </div>

          <div class="gw-tracker-lightbox-actions">
            <button type="button" id="gw-lb-approve" class="gw-tracker-signoff-btn" style="width:100%;justify-content:center;">
              <i class="fas fa-check-circle"></i>
              <span>Approve &amp; Sign Off on This Milestone Update</span>
            </button>
            <button type="button" id="gw-lb-inquire" class="gw-btn-ghost" style="width:100%;justify-content:center;">
              <i class="fas fa-question-circle"></i>
              <span>Ask a Question About This Update</span>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- 6. VERIFIED CLIENT LOGS & TESTIMONIALS -->
    <div class="gw-chapter-bar" style="margin-top:20px;">
      <div>
        <div class="gw-chapter-meta">
          <span>[ VERIFIED REVIEWS ]</span>
          <span>·</span>
          <span>CLIENT SATISFACTION AUDIT</span>
        </div>
        <h3 class="gw-chapter-title" style="font-size:26px;">Signed Client Endorsements.</h3>
      </div>
    </div>

    <div class="gw-bento-grid">
      <div class="gw-bento-card gw-span-4" style="padding:26px;">
        <div>
          <div style="color:var(--gw-amber);font-size:13px;margin-bottom:12px;">
            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
            <span style="font-family:var(--gw-font-mono);font-size:11px;color:var(--gw-text-muted);margin-left:8px;">VERIFIED CLIENT</span>
          </div>
          <p style="color:#e2e8f0;font-size:14.5px;line-height:1.65;margin:0 0 18px;">
            &ldquo;F+ Construction handled our residential build in Dumangas from blueprint drafting to roof framing. The live milestone updates and photo logs kept us completely informed without having to drive to site daily.&rdquo;
          </p>
        </div>
        <div style="border-top:1px solid var(--gw-border);padding-top:14px;display:flex;justify-content:space-between;align-items:center;">
          <div>
            <strong style="display:block;font-size:14px;color:#fff;">Engr. Marco Villanueva</strong>
            <span style="font-family:var(--gw-font-mono);font-size:11px;color:var(--gw-text-muted);">Residential Owner · Iloilo</span>
          </div>
          <span class="gw-spec-chip">RSDTL-CONST</span>
        </div>
      </div>

      <div class="gw-bento-card gw-span-4" style="padding:26px;">
        <div>
          <div style="color:var(--gw-amber);font-size:13px;margin-bottom:12px;">
            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
            <span style="font-family:var(--gw-font-mono);font-size:11px;color:var(--gw-text-muted);margin-left:8px;">VERIFIED CLIENT</span>
          </div>
          <p style="color:#e2e8f0;font-size:14.5px;line-height:1.65;margin:0 0 18px;">
            &ldquo;We source all our washed river sand, 3/4 crushed gravel, and Type 1 Portland cement directly from F+ Construction in Brgy. Ermita. Clean aggregates, reliable batch certificates, and transparent pricing.&rdquo;
          </p>
        </div>
        <div style="border-top:1px solid var(--gw-border);padding-top:14px;display:flex;justify-content:space-between;align-items:center;">
          <div>
            <strong style="display:block;font-size:14px;color:#fff;">Clarisse Ledesma</strong>
            <span style="font-family:var(--gw-font-mono);font-size:11px;color:var(--gw-text-muted);">Commercial Developer · Iloilo City</span>
          </div>
          <span class="gw-spec-chip">SUPPLY PORTAL</span>
        </div>
      </div>

      <div class="gw-bento-card gw-span-4" style="padding:26px;">
        <div>
          <div style="color:var(--gw-amber);font-size:13px;margin-bottom:12px;">
            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
            <span style="font-family:var(--gw-font-mono);font-size:11px;color:var(--gw-text-muted);margin-left:8px;">VERIFIED CLIENT</span>
          </div>
          <p style="color:#e2e8f0;font-size:14.5px;line-height:1.65;margin:0 0 18px;">
            &ldquo;Zero guesswork on site. Their project management team gave us weekly structural progress reports and finished our commercial space renovation two weeks ahead of target.&rdquo;
          </p>
        </div>
        <div style="border-top:1px solid var(--gw-border);padding-top:14px;display:flex;justify-content:space-between;align-items:center;">
          <div>
            <strong style="display:block;font-size:14px;color:#fff;">Roberto Soriano</strong>
            <span style="font-family:var(--gw-font-mono);font-size:11px;color:var(--gw-text-muted);">Retail Facility Director · Panay</span>
          </div>
          <span class="gw-spec-chip">REVO&amp;REMOD</span>
        </div>
      </div>
    </div>
  </div>
</section>
