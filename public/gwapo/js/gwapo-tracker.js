/**
 * F+ CONSTRUCTION — Live Client Project Tracker Controller v2.1
 * Fully modular, zero console errors, vanilla JS.
 */
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    var trackerRoot = document.getElementById('gw-project-tracker');
    if (!trackerRoot) return;

    // Helper: Toast notification (uses existing gw-toast if available)
    function notifyToast(message) {
      var toastEl = document.getElementById('gw-toast');
      var toastMsg = document.getElementById('gw-toast-msg');
      if (toastEl && toastMsg) {
        toastMsg.textContent = message;
        toastEl.classList.add('is-visible');
        setTimeout(function () {
          toastEl.classList.remove('is-visible');
        }, 4200);
      } else {
        alert(message);
      }
    }

    // Helper: LocalStorage for approvals
    var STORAGE_KEY = 'gw_approved_milestones_v1';
    function getStoredApprovals() {
      try {
        var raw = localStorage.getItem(STORAGE_KEY);
        return raw ? JSON.parse(raw) : {};
      } catch (e) {
        return {};
      }
    }
    function saveApproval(phaseId, meta) {
      try {
        var approvals = getStoredApprovals();
        approvals[phaseId] = meta || { approvedAt: new Date().toISOString() };
        localStorage.setItem(STORAGE_KEY, JSON.stringify(approvals));
      } catch (e) {}
    }
    function isPhaseApproved(phaseId) {
      var approvals = getStoredApprovals();
      return !!approvals[phaseId];
    }

    /* ------------------------------------------------------------------------
       1. PHASE STEPPER DATA & INTERACTION
       ------------------------------------------------------------------------ */
    var phasesData = {
      'phase-01': {
        id: 'phase-01',
        sku: 'PH01-EARTHWORKS',
        name: 'Site Prep & Earthworks',
        status: 'Completed',
        statusClass: 'is-completed',
        progress: 100,
        dates: 'Sep 01, 2026 – Sep 14, 2026 (14 Days)',
        notes: 'Geotechnical soil compaction tests reached 250 kPa bearing capacity. Solid bedrock achieved at -2.4m depth with zero subsurface water intrusion.',
        leadEngr: 'Engr. J. Dela Cruz (Geotechnical Lead)',
        deliverables: [
          { name: 'Boundary, Cadastral & Topographic Elevation Survey', sub: 'Verified by Dumangas Municipal Engineering', status: 'Completed', icon: 'is-done fa-check-circle' },
          { name: 'Site Clearing, Grubbing & Topsoil Mass Excavation', sub: 'Completed Sep 07 · 140 cu.m cleared', status: 'Completed', icon: 'is-done fa-check-circle' },
          { name: 'Subgrade Plate Compaction & Moisture Density Testing', sub: 'ASTM D1557 Verified · Exceeded target 98%', status: 'Completed', icon: 'is-done fa-check-circle' },
          { name: 'Temporary Power, Water Supply & Site Perimeter Hoarding', sub: 'Mobilization complete with security station', status: 'Completed', icon: 'is-done fa-check-circle' }
        ]
      },
      'phase-02': {
        id: 'phase-02',
        sku: 'PH02-FOUNDATION',
        name: 'Foundation & Footing',
        status: 'Completed',
        statusClass: 'is-completed',
        progress: 100,
        dates: 'Sep 16, 2026 – Oct 08, 2026 (23 Days)',
        notes: 'Isolated column footings and tie beams cast using ASTM C150 Type 1 Portland cement. 28-day cylinder compressive break test achieved 3,920 PSI (design spec 3,500 PSI).',
        leadEngr: 'Engr. M. Soriano (Structural QC Lead)',
        deliverables: [
          { name: 'Combined & Isolated Footing Rebar Cage Placement', sub: 'Grade 60 deformed rebar · Anti-corrosion spacers', status: 'Completed', icon: 'is-done fa-check-circle' },
          { name: 'Plinth Beam & Tie Beam Shuttering Formwork', sub: 'Marine plywood shuttering with bracing', status: 'Completed', icon: 'is-done fa-check-circle' },
          { name: '3,500 PSI Ready-Mix Monolithic Foundation Pour', sub: 'Batch #IL-9810 · Slump test 120mm verified', status: 'Completed', icon: 'is-done fa-check-circle' },
          { name: 'Bituminous Subterranean Moisture Barrier & Backfill', sub: 'Washed river sand compaction in 200mm layers', status: 'Completed', icon: 'is-done fa-check-circle' }
        ]
      },
      'phase-03': {
        id: 'phase-03',
        sku: 'PH03-FRAMING',
        name: 'Structural Framing & Columns',
        status: 'In Progress',
        statusClass: 'is-inprogress',
        progress: 78,
        dates: 'Oct 10, 2026 – Nov 04, 2026 (25 Days · Active Phase)',
        notes: 'High-tensile Grade 60 column ties inspected and certified. Suspended slab formwork and heavy-duty shoring jacks installed. Final municipal pre-pour inspection scheduled for Oct 28.',
        leadEngr: 'Engr. R. Alonday, PE (Resident Structural Engineer)',
        deliverables: [
          { name: 'Ground-to-Second Floor Column Rebar Cage Assembly', sub: 'Completed Oct 15 · Ultrasonic joint testing verified', status: 'Completed', icon: 'is-done fa-check-circle' },
          { name: 'Suspended Slab Marine Plywood Formwork & Shoring', sub: 'Heavy steel jacks erected · Zero deflection noted', status: 'Completed', icon: 'is-done fa-check-circle' },
          { name: 'Structural Beam Tendon Placement & Double Grid Rebar', sub: 'Completed Oct 23 · Spacing verified at 150mm O.C.', status: 'Completed', icon: 'is-done fa-check-circle' },
          { name: '4,000 PSI Suspended Slab Monolithic Concreting Pour', sub: 'Scheduled for Wednesday, Oct 28 at 06:00 AM PHT', status: 'In Progress', icon: 'is-active fa-spinner fa-spin' },
          { name: '21-Day Formwork Stripping & Structural Deflection Survey', sub: 'Scheduled for Nov 01 – Nov 04', status: 'Scheduled', icon: 'is-pending fa-clock' }
        ]
      },
      'phase-04': {
        id: 'phase-04',
        sku: 'PH04-MEP-ROUGHIN',
        name: 'MEP & Utilities Rough-Ins',
        status: 'Scheduled',
        statusClass: 'is-scheduled',
        progress: 0,
        dates: 'Nov 05, 2026 – Nov 24, 2026 (20 Days)',
        notes: 'PPR-PN20 hot/cold potable water pipes, sanitary PVC series 1000 conduits, and wiring conduits staged in Dumangas yard. Installation begins following 7-day slab curing.',
        leadEngr: 'Engr. C. Bautista (MEP Project Head)',
        deliverables: [
          { name: 'Sanitary Sewer & Storm Drainage Gravity Pipe Layout', sub: 'Series 1000 heavy-gauge PVC pipework', status: 'Scheduled', icon: 'is-pending fa-clock' },
          { name: 'PPR Hot/Cold Water Distribution & Hydrostatic Pressure Test', sub: 'Tested to 10 Bar pressure for 24 hours', status: 'Scheduled', icon: 'is-pending fa-clock' },
          { name: 'Electrical Conduit Embedding & Main Distribution Panel', sub: 'Recessed panel box and home runs pulled', status: 'Scheduled', icon: 'is-pending fa-clock' },
          { name: 'HVAC Refrigerant Copper Piping & Drainage Sleeve Coring', sub: 'Multi-split VRF copper sleeves pre-laid', status: 'Scheduled', icon: 'is-pending fa-clock' }
        ]
      },
      'phase-05': {
        id: 'phase-05',
        sku: 'PH05-FINISHES',
        name: 'Interior & Exterior Finishing',
        status: 'Scheduled',
        statusClass: 'is-scheduled',
        progress: 0,
        dates: 'Nov 26, 2026 – Dec 22, 2026 (27 Days)',
        notes: 'Tile sample boards and elastomeric color swatches delivered to client. High-grade double-screened plastering mortar prepared using washed river sand and Type 1 cement.',
        leadEngr: 'Arch. L. Gomez (Finishing & Architectural Lead)',
        deliverables: [
          { name: '150mm Concrete Hollow Block (CHB) Perimeter Masonry', sub: 'Reinforced every 3 layers with 10mm rebars', status: 'Scheduled', icon: 'is-pending fa-clock' },
          { name: 'Internal Cement Plastering & Multi-Coat Skim Coating', sub: 'Smooth troweled finish ready for primer', status: 'Scheduled', icon: 'is-pending fa-clock' },
          { name: '600x600mm Rectified Vitrified Porcelain Floor Tiling', sub: 'Leveling clips & waterproof epoxy grouting', status: 'Scheduled', icon: 'is-pending fa-clock' },
          { name: 'Elastomeric 3-Coat Exterior Weather-Resistant Coating', sub: 'UV and sea-spray resistant formulation', status: 'Scheduled', icon: 'is-pending fa-clock' }
        ]
      },
      'phase-06': {
        id: 'phase-06',
        sku: 'PH06-HANDOVER',
        name: 'Final Handover & Occupancy',
        status: 'Scheduled',
        statusClass: 'is-scheduled',
        progress: 0,
        dates: 'Dec 23, 2026 – Jan 10, 2027 (19 Days)',
        notes: 'Final comprehensive engineering inspection, municipal LBO certificate of occupancy acquisition, and turnkey client turnover ceremony with 15-year structural warranty dossier.',
        leadEngr: 'Engr. R. Alonday & Management Desk',
        deliverables: [
          { name: 'Comprehensive Punch List Inspection & Rectification', sub: 'Full electrical and plumbing live load trials', status: 'Scheduled', icon: 'is-pending fa-clock' },
          { name: 'Municipal Certificate of Occupancy & Fire Safety Clearance', sub: 'LGU Dumangas Official Inspection', status: 'Scheduled', icon: 'is-pending fa-clock' },
          { name: 'Turnkey Key Turnover & As-Built CAD Architectural Binder', sub: 'Turnover dossier + Warranty Certificates', status: 'Scheduled', icon: 'is-pending fa-clock' },
          { name: '15-Year Structural Integrity Warranty Issuance', sub: 'F+ Construction Official Guarantee', status: 'Scheduled', icon: 'is-pending fa-clock' }
        ]
      }
    };

    var currentSelectedPhase = 'phase-03';
    var stepBtns = trackerRoot.querySelectorAll('.gw-tracker-step-btn');
    var phasePanel = document.getElementById('gw-tracker-phase-panel');

    function renderPhaseDetails(phaseId) {
      var data = phasesData[phaseId];
      if (!data || !phasePanel) return;

      currentSelectedPhase = phaseId;

      // Update button active states
      stepBtns.forEach(function (btn) {
        if (btn.getAttribute('data-phase') === phaseId) {
          btn.classList.add('is-active');
        } else {
          btn.classList.remove('is-active');
        }
      });

      // Status pill styling
      var statusIcon = data.status === 'Completed' ? '<i class="fas fa-check-circle"></i>' : (data.status === 'In Progress' ? '<span class="gw-pulse-dot" style="width:7px;height:7px;"></span>' : '<i class="fas fa-clock"></i>');
      var statusBadgeHtml = '<span class="gw-tracker-phase-status-pill ' + data.statusClass + '">' + statusIcon + ' ' + data.status.toUpperCase() + '</span>';

      // Check if phase is approved
      var approved = isPhaseApproved(phaseId);
      var signoffHtml = '';
      if (approved) {
        signoffHtml = '<div class="gw-tracker-seal">' +
          '<i class="fas fa-certificate gw-tracker-seal-icon"></i>' +
          '<span><strong>CLIENT APPROVED ✓</strong> · Audit Ref #CSO-8824 · Verified</span>' +
        '</div>';
      } else {
        signoffHtml = '<button type="button" class="gw-tracker-signoff-btn" data-signoff-phase="' + data.id + '" data-signoff-name="' + data.name + '">' +
          '<i class="fas fa-file-signature"></i>' +
          '<span>Approve Milestone Phase</span>' +
        '</button>';
      }

      // Progress bar fill style
      var barColor = data.status === 'Completed' ? 'var(--gw-emerald)' : 'linear-gradient(90deg, var(--gw-amber), var(--gw-orange))';

      // Deliverables items HTML
      var deliverablesHtml = '';
      data.deliverables.forEach(function (item) {
        var statusBadgeClass = item.status === 'Completed' ? 'is-completed' : (item.status === 'In Progress' ? 'is-inprogress' : 'is-scheduled');
        deliverablesHtml += '<li class="gw-tracker-deliverable-item">' +
          '<i class="fas ' + item.icon + ' gw-tracker-deliverable-icon ' + (item.status === 'Completed' ? 'is-done' : (item.status === 'In Progress' ? 'is-active' : 'is-pending')) + '"></i>' +
          '<div class="gw-tracker-deliverable-content">' +
            '<div class="gw-tracker-deliverable-name">' + item.name + '</div>' +
            '<div class="gw-tracker-deliverable-sub">' + item.sub + '</div>' +
          '</div>' +
          '<span class="gw-tracker-phase-status-pill ' + statusBadgeClass + '" style="font-size:10px;padding:2px 7px;">' + item.status + '</span>' +
        '</li>';
      });

      phasePanel.innerHTML =
        '<div class="gw-tracker-phase-info">' +
          '<div>' +
            '<div class="gw-tracker-phase-header">' +
              '<span class="gw-tracker-phase-sku">' + data.sku + '</span>' +
              statusBadgeHtml +
            '</div>' +
            '<h3 class="gw-tracker-phase-heading">' + data.name + '</h3>' +
            '<div class="gw-tracker-phase-dates">' +
              '<i class="fas fa-calendar-alt" style="color:var(--gw-amber);"></i>' +
              '<span>' + data.dates + '</span>' +
            '</div>' +
            '<div class="gw-tracker-phase-meter-wrap">' +
              '<div class="gw-tracker-phase-meter-head">' +
                '<span>Phase Completion Level</span>' +
                '<strong>' + data.progress + '%</strong>' +
              '</div>' +
              '<div class="gw-tracker-phase-meter-track">' +
                '<div class="gw-tracker-phase-meter-fill" style="width:' + data.progress + '%;background:' + barColor + ';"></div>' +
              '</div>' +
            '</div>' +
            '<div class="gw-tracker-phase-notes-box">' +
              '<div style="font-family:var(--gw-font-mono);font-size:11px;color:var(--gw-amber);margin-bottom:4px;font-style:normal;">' +
                '<i class="fas fa-hard-hat" style="margin-right:6px;"></i>' + data.leadEngr +
              '</div>' +
              '&ldquo;' + data.notes + '&rdquo;' +
            '</div>' +
          '</div>' +
          '<div class="gw-tracker-phase-actions">' +
            signoffHtml +
            '<button type="button" class="gw-btn-ghost gw-tracker-inquire-trigger" data-inquire-subject="Phase Inquiry: ' + data.sku + ' (' + data.name + ')" style="font-size:12.5px;padding:9px 18px;">' +
              '<i class="fas fa-question-circle"></i>' +
              '<span>Ask Question About This Phase</span>' +
            '</button>' +
            '<button type="button" class="gw-tracker-filter-phase-btn" data-target-phase="' + data.id + '" style="background:transparent;border:none;color:var(--gw-amber-bright);font-family:var(--gw-font-mono);font-size:11.5px;cursor:pointer;display:inline-flex;align-items:center;gap:6px;">' +
              '<i class="fas fa-camera"></i>' +
              '<span>View Phase Photos &rarr;</span>' +
            '</button>' +
          '</div>' +
        '</div>' +
        '<div class="gw-tracker-deliverables-wrap">' +
          '<div class="gw-tracker-deliverables-title">' +
            '<span>Key Engineering Deliverables</span>' +
            '<span>' + data.deliverables.length + ' Items</span>' +
          '</div>' +
          '<ul class="gw-tracker-deliverables-list">' +
            deliverablesHtml +
          '</ul>' +
        '</div>';

      attachDynamicPhaseListeners();
    }

    function attachDynamicPhaseListeners() {
      // Sign-off buttons
      var signBtn = phasePanel.querySelector('[data-signoff-phase]');
      if (signBtn) {
        signBtn.addEventListener('click', function () {
          var pId = signBtn.getAttribute('data-signoff-phase');
          var pName = signBtn.getAttribute('data-signoff-name') || 'Milestone';
          saveApproval(pId, { approvedAt: new Date().toISOString(), signer: 'Engr. Marco Villanueva' });
          renderPhaseDetails(pId);
          notifyToast('Milestone ' + pName + ' officially approved! Sign-off recorded in project audit log.');
        });
      }

      // Inquire triggers
      var inqBtns = phasePanel.querySelectorAll('.gw-tracker-inquire-trigger');
      inqBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
          var subject = btn.getAttribute('data-inquire-subject') || 'Project Status Inquiry';
          handleContextualInquiry(subject);
        });
      });

      // View phase photos button
      var filterPhaseBtn = phasePanel.querySelector('.gw-tracker-filter-phase-btn');
      if (filterPhaseBtn) {
        filterPhaseBtn.addEventListener('click', function () {
          var targetPhase = filterPhaseBtn.getAttribute('data-target-phase');
          // Switch tab to photo feed if not active
          var photoTabBtn = trackerRoot.querySelector('[data-tab="photos"]');
          if (photoTabBtn) photoTabBtn.click();
          // Trigger photo filter
          var filterBtn = trackerRoot.querySelector('.gw-tracker-filter-pill[data-phase-filter="' + targetPhase + '"]');
          if (filterBtn) {
            filterBtn.click();
            filterBtn.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
          }
        });
      }
    }

    // Bind step button clicks
    stepBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var pId = btn.getAttribute('data-phase');
        renderPhaseDetails(pId);
      });
    });

    // Initialize default phase
    renderPhaseDetails(currentSelectedPhase);

    /* ------------------------------------------------------------------------
       2. TABS BAR CONTROLLER (Photos vs Before/After vs Timeline)
       ------------------------------------------------------------------------ */
    var tabBtns = trackerRoot.querySelectorAll('.gw-tracker-tab-btn');
    var tabViews = {
      photos: document.getElementById('gw-tracker-feed-view'),
      slider: document.getElementById('gw-tracker-slider-view'),
      timeline: document.getElementById('gw-tracker-timeline-view')
    };

    tabBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        tabBtns.forEach(function (b) { b.classList.remove('is-active'); });
        btn.classList.add('is-active');

        var tabKey = btn.getAttribute('data-tab');
        Object.keys(tabViews).forEach(function (key) {
          if (tabViews[key]) {
            if (key === tabKey) {
              tabViews[key].style.display = key === 'photos' ? 'flex' : 'block';
            } else {
              tabViews[key].style.display = 'none';
            }
          }
        });
      });
    });

    /* ------------------------------------------------------------------------
       3. PHOTO FEED FILTERING & LIGHTBOX
       ------------------------------------------------------------------------ */
    var photoCards = trackerRoot.querySelectorAll('.gw-tracker-photo-card');
    var filterPills = trackerRoot.querySelectorAll('.gw-tracker-filter-pill');

    filterPills.forEach(function (pill) {
      pill.addEventListener('click', function () {
        filterPills.forEach(function (p) { p.classList.remove('is-active'); });
        pill.classList.add('is-active');

        var filter = pill.getAttribute('data-filter');
        var phaseFilter = pill.getAttribute('data-phase-filter');

        photoCards.forEach(function (card) {
          var cardPhase = card.getAttribute('data-card-phase');
          var isRecent = card.getAttribute('data-recent') === 'true';

          var match = false;
          if (filter === 'all') {
            match = true;
          } else if (filter === 'recent') {
            match = isRecent;
          } else if (phaseFilter) {
            match = cardPhase === phaseFilter;
          }

          card.style.display = match ? 'flex' : 'none';
        });
      });
    });

    // Lightbox modal data
    var lightboxData = [
      {
        id: 'photo-1',
        title: 'Rebar Ultrasonic Testing & QA Certification',
        date: 'Oct 25, 2026 · 11:15 AM PHT',
        phase: 'PHASE 03: STRUCTURAL FRAMING',
        location: 'Gridline 3-C, Second Floor Slab, Villa Estela Residence',
        weather: 'Sunny · 31°C · Low Humidity · Wind 8 km/h',
        batchRef: 'Steel: Grade 60 Pag-Asa · Slump Test #SL-994',
        inspector: 'Engr. R. Alonday (QC Officer) & Dumangas LGU Rep',
        notes: 'Non-destructive ultrasonic pulse velocity test conducted on load-bearing column joints. Tensile yield strength confirmed at 420 MPa. Bar clearance verified with concrete cover blocks at 50mm.',
        imgSrc: trackerRoot.getAttribute('data-img-quality4') || ''
      },
      {
        id: 'photo-2',
        title: 'Suspended Slab Shoring & Column Elevation',
        date: 'Oct 24, 2026 · 03:40 PM PHT',
        phase: 'PHASE 03: STRUCTURAL FRAMING',
        location: 'Suspended Deck Gridlines 1-A to 4-D',
        weather: 'Clear · 30°C · 0% Precipitation',
        batchRef: 'Formwork: 18mm Phenolic Marine Ply + Heavy Jacks',
        inspector: 'Engr. M. Soriano (Structural QC Lead)',
        notes: 'Shoring grid erected on 0.9m centers with double cross-bracing. Total formwork deflection measured under live pre-load was less than 1.2mm, well within the L/360 architectural tolerance.',
        imgSrc: trackerRoot.getAttribute('data-img-photo2') || ''
      },
      {
        id: 'photo-3',
        title: 'Plinth Beam Curing & 28-Day Strength Test',
        date: 'Oct 21, 2026 · 09:30 AM PHT',
        phase: 'PHASE 02: FOUNDATION',
        location: 'Ground Floor Plinth Beams & Tie Grid',
        weather: 'Partly Cloudy · 29°C · Optimal Curing Conditions',
        batchRef: 'ASTM C150 Type 1 Portland Cement · Batch #IL-9810',
        inspector: 'Engr. J. Dela Cruz (Geotechnical & QC)',
        notes: '28-day cylinder compressive break test reached 3,920 PSI against design specification of 3,500 PSI. Subterranean bitumen waterproofing membrane applied over external perimeter beams.',
        imgSrc: trackerRoot.getAttribute('data-img-quality2') || ''
      },
      {
        id: 'photo-4',
        title: 'Footing Rebar Cage Mat & Anchor Bolts',
        date: 'Oct 18, 2026 · 08:20 AM PHT',
        phase: 'PHASE 02: FOUNDATION',
        location: 'Footing Pit #F1 to #F8, Central Axis',
        weather: 'Sunny · 28°C · Dry Subgrade',
        batchRef: 'Deformed Bar: 16mm & 20mm High-Tensile',
        inspector: 'Engr. R. Alonday & Municipal Structural Inspector',
        notes: 'Heavy rebar mat tied with 16-gauge G.I. wire over 100mm lean concrete blinding. Anchor bolt orientations cross-referenced against CAD blueprint revision C-4.',
        imgSrc: trackerRoot.getAttribute('data-img-photo1') || ''
      },
      {
        id: 'photo-5',
        title: 'Civil Earthworks, Site Leveling & Aggregate Dump',
        date: 'Oct 10, 2026 · 07:45 AM PHT',
        phase: 'PHASE 01: SITE PREP',
        location: 'Lot 14-B, Brgy. Ermita, Dumangas, Iloilo',
        weather: 'Sunny · 27°C · Soil Moisture 14%',
        batchRef: 'Dispatch: 40 Tons Washed River Sand + 3/4" Gravel',
        inspector: 'Field Logistics Officer P. Ramos',
        notes: 'Site leveling completed using 10-wheeler backhoe and vibratory roller compactor. Subgrade plate bearing test achieved 250 kPa allowable soil bearing capacity.',
        imgSrc: trackerRoot.getAttribute('data-img-photo3') || ''
      },
      {
        id: 'photo-6',
        title: 'Approved Architectural Perspective & Elevation',
        date: 'Oct 01, 2026 · Architectural Baseline',
        phase: 'PHASE 06: TARGET DESIGN',
        location: 'Villa Estela Architectural Model · 2-Storey Modern',
        weather: 'Design Milestone Baseline',
        batchRef: 'Blueprint SKU: RSDTL-CONST · Version 3.2',
        inspector: 'Arch. L. Gomez & Engr. Marco Villanueva (Client)',
        notes: 'Final 3D architectural rendering approved by client Engr. Marco Villanueva. Features floor-to-ceiling tempered glass, cantilevered master balcony, and energy-efficient cross ventilation.',
        imgSrc: trackerRoot.getAttribute('data-img-ni') || ''
      }
    ];

    var currentLightboxIndex = 0;
    var lightboxBackdrop = document.getElementById('gw-tracker-lightbox');
    var lbImg = document.getElementById('gw-lb-img');
    var lbPhase = document.getElementById('gw-lb-phase');
    var lbTitle = document.getElementById('gw-lb-title');
    var lbTime = document.getElementById('gw-lb-time');
    var lbLoc = document.getElementById('gw-lb-loc');
    var lbWeather = document.getElementById('gw-lb-weather');
    var lbBatch = document.getElementById('gw-lb-batch');
    var lbInspector = document.getElementById('gw-lb-inspector');
    var lbNotes = document.getElementById('gw-lb-notes');
    var lbCloseBtn = document.getElementById('gw-lb-close');
    var lbPrevBtn = document.getElementById('gw-lb-prev');
    var lbNextBtn = document.getElementById('gw-lb-next');
    var lbInquireBtn = document.getElementById('gw-lb-inquire');
    var lbApproveBtn = document.getElementById('gw-lb-approve');

    function openLightbox(index) {
      if (index < 0) index = lightboxData.length - 1;
      if (index >= lightboxData.length) index = 0;
      currentLightboxIndex = index;
      var item = lightboxData[index];
      if (!item || !lightboxBackdrop) return;

      if (lbImg) {
        lbImg.src = item.imgSrc;
        lbImg.alt = item.title;
      }
      if (lbPhase) lbPhase.textContent = item.phase;
      if (lbTitle) lbTitle.textContent = item.title;
      if (lbTime) lbTime.textContent = item.date;
      if (lbLoc) lbLoc.textContent = item.location;
      if (lbWeather) lbWeather.textContent = item.weather;
      if (lbBatch) lbBatch.textContent = item.batchRef;
      if (lbInspector) lbInspector.textContent = item.inspector;
      if (lbNotes) lbNotes.textContent = item.notes;

      lightboxBackdrop.classList.add('is-open');
      document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
      if (!lightboxBackdrop) return;
      lightboxBackdrop.classList.remove('is-open');
      document.body.style.overflow = '';
    }

    // Attach card clicks to lightbox
    photoCards.forEach(function (card, index) {
      var media = card.querySelector('.gw-tracker-photo-media');
      var inspectBtn = card.querySelector('.gw-tracker-photo-inspect-btn');
      var inquireBtn = card.querySelector('.gw-tracker-photo-inquire-btn');

      if (media) {
        media.addEventListener('click', function () { openLightbox(index); });
      }
      if (inspectBtn) {
        inspectBtn.addEventListener('click', function () { openLightbox(index); });
      }
      if (inquireBtn) {
        inquireBtn.addEventListener('click', function () {
          var title = card.querySelector('.gw-tracker-photo-title') ? card.querySelector('.gw-tracker-photo-title').textContent : 'Photo Update';
          var phase = card.getAttribute('data-card-phase') || 'Active Phase';
          handleContextualInquiry('Photo Inquiry: ' + title + ' (' + phase + ')');
        });
      }
    });

    if (lbCloseBtn) lbCloseBtn.addEventListener('click', closeLightbox);
    if (lbPrevBtn) lbPrevBtn.addEventListener('click', function () { openLightbox(currentLightboxIndex - 1); });
    if (lbNextBtn) lbNextBtn.addEventListener('click', function () { openLightbox(currentLightboxIndex + 1); });

    if (lightboxBackdrop) {
      lightboxBackdrop.addEventListener('click', function (e) {
        if (e.target === lightboxBackdrop) closeLightbox();
      });
    }

    document.addEventListener('keydown', function (e) {
      if (lightboxBackdrop && lightboxBackdrop.classList.contains('is-open')) {
        if (e.key === 'Escape') closeLightbox();
        if (e.key === 'ArrowLeft') openLightbox(currentLightboxIndex - 1);
        if (e.key === 'ArrowRight') openLightbox(currentLightboxIndex + 1);
      }
    });

    if (lbInquireBtn) {
      lbInquireBtn.addEventListener('click', function () {
        var item = lightboxData[currentLightboxIndex];
        closeLightbox();
        handleContextualInquiry('Inquiry on ' + item.title + ' (' + item.phase + ')');
      });
    }

    if (lbApproveBtn) {
      lbApproveBtn.addEventListener('click', function () {
        var item = lightboxData[currentLightboxIndex];
        saveApproval(item.id, { approvedAt: new Date().toISOString(), title: item.title });
        notifyToast('Photo update "' + item.title + '" approved and acknowledged by client!');
      });
    }

    /* ------------------------------------------------------------------------
       4. INTERACTIVE BEFORE / AFTER COMPARISON SLIDER
       ------------------------------------------------------------------------ */
    var sliderStage = document.getElementById('gw-slider-stage');
    var sliderOverlay = document.getElementById('gw-slider-overlay');
    var sliderDivider = document.getElementById('gw-slider-divider');
    var sliderRange = document.getElementById('gw-slider-range');
    var sliderImgBefore = document.getElementById('gw-slider-img-before');
    var sliderImgAfter = document.getElementById('gw-slider-img-after');
    var sliderLblBefore = document.getElementById('gw-slider-lbl-before');
    var sliderLblAfter = document.getElementById('gw-slider-lbl-after');

    var isDraggingSlider = false;

    function setSliderPosition(pct) {
      pct = Math.max(0, Math.min(100, pct));
      if (sliderOverlay) {
        sliderOverlay.style.clipPath = 'inset(0 ' + (100 - pct) + '% 0 0)';
      }
      if (sliderDivider) {
        sliderDivider.style.left = pct + '%';
      }
      if (sliderRange) {
        sliderRange.value = pct;
      }
    }

    function handleSliderMove(clientX) {
      if (!sliderStage) return;
      var rect = sliderStage.getBoundingClientRect();
      var x = clientX - rect.left;
      var pct = (x / rect.width) * 100;
      setSliderPosition(pct);
    }

    if (sliderStage) {
      sliderStage.addEventListener('mousedown', function (e) {
        isDraggingSlider = true;
        handleSliderMove(e.clientX);
      });

      window.addEventListener('mousemove', function (e) {
        if (!isDraggingSlider) return;
        handleSliderMove(e.clientX);
      });

      window.addEventListener('mouseup', function () {
        isDraggingSlider = false;
      });

      // Touch events for mobile
      sliderStage.addEventListener('touchstart', function (e) {
        if (e.touches.length > 0) {
          isDraggingSlider = true;
          handleSliderMove(e.touches[0].clientX);
        }
      }, { passive: true });

      window.addEventListener('touchmove', function (e) {
        if (!isDraggingSlider || e.touches.length === 0) return;
        handleSliderMove(e.touches[0].clientX);
      }, { passive: true });

      window.addEventListener('touchend', function () {
        isDraggingSlider = false;
      });
    }

    if (sliderRange) {
      sliderRange.addEventListener('input', function () {
        setSliderPosition(parseFloat(sliderRange.value));
      });
    }

    // Comparison Preset Switcher
    var presetBtns = trackerRoot.querySelectorAll('.gw-tracker-slider-preset-btn');
    var sliderPresets = {
      'preset-1': {
        beforeImg: trackerRoot.getAttribute('data-img-photo3') || '',
        afterImg: trackerRoot.getAttribute('data-img-photo2') || '',
        beforeLbl: 'BEFORE · SITE EXCAVATION (SEP 2026)',
        afterLbl: 'CURRENT · SUSPENDED SLAB SHORING (OCT 2026)'
      },
      'preset-2': {
        beforeImg: trackerRoot.getAttribute('data-img-photo1') || '',
        afterImg: trackerRoot.getAttribute('data-img-photo2') || '',
        beforeLbl: 'BEFORE · FOOTING REBAR MAT (OCT 18)',
        afterLbl: 'AFTER · TWO-STOREY ELEVATION (OCT 24)'
      },
      'preset-3': {
        beforeImg: trackerRoot.getAttribute('data-img-photo2') || '',
        afterImg: trackerRoot.getAttribute('data-img-ni') || '',
        beforeLbl: 'CURRENT · ACTIVE STRUCTURAL SLAB',
        afterLbl: 'GOAL · ARCHITECTURAL ELEVATION'
      }
    };

    presetBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        presetBtns.forEach(function (b) { b.classList.remove('is-active'); });
        btn.classList.add('is-active');

        var presetKey = btn.getAttribute('data-preset');
        var data = sliderPresets[presetKey];
        if (!data) return;

        if (sliderImgBefore) sliderImgBefore.src = data.beforeImg;
        if (sliderImgAfter) sliderImgAfter.src = data.afterImg;
        if (sliderLblBefore) sliderLblBefore.textContent = data.beforeLbl;
        if (sliderLblAfter) sliderLblAfter.textContent = data.afterLbl;

        setSliderPosition(50);
      });
    });

    /* ------------------------------------------------------------------------
       5. DYNAMIC SCHEDULE & LOOKAHEAD TIMELINE FILTERING
       ------------------------------------------------------------------------ */
    var timelineItems = trackerRoot.querySelectorAll('.gw-tracker-timeline-item');
    var timelineFilterBtns = trackerRoot.querySelectorAll('.gw-tracker-timeline-filter-btn');

    timelineFilterBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        timelineFilterBtns.forEach(function (b) { b.classList.remove('is-active'); });
        btn.classList.add('is-active');

        var filter = btn.getAttribute('data-tfilter');
        timelineItems.forEach(function (item) {
          var itemType = item.getAttribute('data-type');
          if (filter === 'all' || itemType === filter) {
            item.style.display = 'block';
          } else {
            item.style.display = 'none';
          }
        });
      });
    });

    // Timeline item contextual inquiry triggers
    var timelineInqBtns = trackerRoot.querySelectorAll('.gw-tracker-timeline-inquire-btn');
    timelineInqBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var title = btn.getAttribute('data-title') || 'Timeline Milestone';
        handleContextualInquiry('Schedule Inquiry: ' + title);
      });
    });

    /* ------------------------------------------------------------------------
       6. ONE-CLICK CONTEXTUAL INQUIRY TO PROJECT DISPATCH FORM
       ------------------------------------------------------------------------ */
    function handleContextualInquiry(referenceText) {
      var dispatchSection = document.getElementById('dispatch');
      var notesField = document.getElementById('gw-project-notes');
      var scopeSelect = document.getElementById('gw-project-scope');

      if (scopeSelect) {
        scopeSelect.value = 'Residential Construction (RSDTL-CONST)';
      }

      if (notesField) {
        var prefix =
          '[LIVE CLIENT TRACKER INQUIRY]\n' +
          '• Project Reference: FP-2026-ILO-088 (Villa Estela Residence, Dumangas)\n' +
          '• Item of Inquiry: ' + referenceText + '\n' +
          '• Client / Inquirer: Engr. Marco Villanueva\n' +
          '• Question / Clarification Request:\n';

        notesField.value = prefix;
      }

      if (dispatchSection) {
        dispatchSection.scrollIntoView({ behavior: 'smooth' });
        setTimeout(function () {
          if (notesField) {
            notesField.focus();
            notesField.setSelectionRange(notesField.value.length, notesField.value.length);
          }
        }, 450);
      }

      notifyToast('Attached milestone reference to Dispatch Form below. Type your question!');
    }
  });
})();
