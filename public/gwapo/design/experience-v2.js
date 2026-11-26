/* Presentation-only motion. Theme scripts still own commerce, auth, forms, filters and tracking. */
(() => {
  const root = document.documentElement;
  const header = document.querySelector('.gw-header-wrap');
  const hero = document.querySelector('.gf-hero');
  const cover = document.querySelector('.gf-hero-cover');
  const clamp = (value, min = 0, max = 1) => Math.min(max, Math.max(min, value));
  const easeInOutCubic = t => t < .5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;

  if (header && !header.querySelector('.gs-scroll-progress')) {
    const progress = document.createElement('div');
    progress.className = 'gs-scroll-progress';
    progress.setAttribute('aria-hidden', 'true');
    header.append(progress);
  }

  let track = null;
  let stage = null;
  let cards = [];
  let targetScrollProgress = 0;
  let smoothProgress = 0;

  if (hero && !hero.parentElement.classList.contains('gf-hero-track')) {
    track = document.createElement('div');
    track.className = 'gf-hero-track';
    hero.parentNode.insertBefore(track, hero);
    track.append(hero);
  } else if (hero) {
    track = hero.parentElement;
  }

  document.querySelectorAll('main section[id], .gw-portal-section, .gw-shop-archive-section, .gw-cart-section, .gw-checkout-section').forEach(section => {
    if (section.classList.contains('gf-hero') || section.querySelector(':scope > .gf-crosshair')) return;
    const marker = document.createElement('span');
    marker.className = 'gf-crosshair';
    marker.setAttribute('aria-hidden', 'true');
    section.prepend(marker);
  });

  if (hero && cover && window.innerWidth > 1180) {
    hero.querySelector('.gf-project-orbit')?.remove();
    hero.querySelector('.gf-project-stage')?.remove();
    hero.querySelector('.gf-hero-watermark')?.remove();
    hero.querySelector('.gf-stage-intro')?.remove();
    hero.querySelectorAll('.gf-stage-corner').forEach(marker => marker.remove());
    const watermark = document.createElement('div');
    watermark.className = 'gf-hero-watermark';
    watermark.innerHTML = '<span>Design. Build. Supply.</span><span>Engineered for <em>(Iloilo)</em></span>';
    watermark.setAttribute('aria-hidden', 'true');
    const intro = document.createElement('div');
    intro.className = 'gf-stage-intro';
    intro.setAttribute('aria-hidden', 'true');
    intro.innerHTML = '<span class="gf-stage-pill">[ EST. DUMANGAS, ILOILO &bull; DESIGN &mdash; BUILD &mdash; SUPPLY ]</span><span class="gf-stage-scroll">[ SCROLL TO ASSEMBLE STRUCTURE <b>&darr;</b> ]</span>';
    stage = document.createElement('div');
    stage.className = 'gf-project-stage';
    stage.setAttribute('aria-hidden', 'true');

    const source = `${window.location.origin}/gwapo/assets/`;
    const media = [
      '1.jpg', 'interior3.jpg', '4.jpg', 'interior8.jpg',
      '7.jpg', 'interior11.jpg', '10.jpg', 'interior13.jpg',
      '2.jpg', 'interior6.jpg', '11.jpg', 'interior12.jpg'
    ];

    media.forEach((filename, index) => {
      const card = document.createElement('div');
      card.className = 'gf-project-card';
      card.dataset.cardIndex = String(index);
      const inner = document.createElement('div');
      inner.className = 'gf-project-card-inner';
      const image = document.createElement('img');
      image.src = source + filename;
      image.alt = '';
      image.loading = index < 6 ? 'eager' : 'lazy';
      image.decoding = 'async';
      inner.append(image);
      card.append(inner);
      stage.append(card);
    });

    const visual = hero.querySelector('.gf-hero-visual');
    visual.append(watermark, intro, stage);
    ['tl', 'tr', 'bl', 'br'].forEach(corner => {
      const marker = document.createElement('span');
      marker.className = `gf-stage-corner gf-stage-corner--${corner}`;
      marker.setAttribute('aria-hidden', 'true');
      visual.append(marker);
    });
    cards = [...stage.children];
    hero.classList.add('gf-orbit-ready');
  } else if (hero) {
    hero.classList.add('is-unfolded');
  }

  const serviceMedia = [...document.querySelectorAll('#gw-services-grid .gw-bento-media')];

  const renderHero = time => {
    if (!hero || !track || !cards.length || window.innerWidth <= 1180) return;

    const trackBox = track.getBoundingClientRect();
    const scrollableDistance = Math.max(1, track.offsetHeight - hero.offsetHeight);
    // Reach the visual end state just before the track releases. This gives the
    // damped interpolation a calm, visible settling interval rather than
    // cutting the final grid short at the sticky boundary.
    targetScrollProgress = clamp((-trackBox.top / scrollableDistance) / .88);
    smoothProgress += (targetScrollProgress - smoothProgress) * .06;
    if (Math.abs(targetScrollProgress - smoothProgress) < .00005) smoothProgress = targetScrollProgress;

    const idleTime = time * .001;
    const totalCards = cards.length;

    const watermarkOpacity = 1 - easeInOutCubic(clamp(smoothProgress / .22));
    hero.style.setProperty('--gf-watermark-opacity', watermarkOpacity.toFixed(4));
    hero.style.setProperty('--gf-stage-intro-opacity', (1 - easeInOutCubic(clamp(smoothProgress / .15))).toFixed(4));

    const scatterOffsets = [
      { x: -380, y: -210, z: 220, rx: 18, ry: -28, rz: -24 },
      { x: 420, y: -190, z: 180, rx: -14, ry: 32, rz: 28 },
      { x: -240, y: 210, z: 260, rx: 22, ry: 18, rz: -18 },
      { x: 340, y: 230, z: 140, rx: -20, ry: -24, rz: 22 },
      { x: -520, y: 40, z: 90, rx: 12, ry: 40, rz: -32 },
      { x: 540, y: -30, z: 240, rx: -18, ry: -35, rz: 35 },
      { x: -80, y: -260, z: 310, rx: 25, ry: -12, rz: 14 },
      { x: 110, y: 270, z: 290, rx: -22, ry: 15, rz: -16 },
      { x: -310, y: -40, z: 360, rx: 14, ry: -22, rz: 20 },
      { x: 260, y: -70, z: 330, rx: -16, ry: 26, rz: -25 },
      { x: -150, y: 120, z: -120, rx: 10, ry: -18, rz: 12 },
      { x: 180, y: 90, z: -140, rx: -12, ry: 20, rz: -14 }
    ];

    cards.forEach((card, i) => {
      const s = scatterOffsets[i % scatterOffsets.length];
      const floatY = Math.sin(idleTime * 1.4 + i) * 10;
      const ringGatherT = easeInOutCubic(clamp((smoothProgress - i * .008) / .28));
      const ringAngle = (i / totalCards) * Math.PI * 2 + (smoothProgress * 2.6) + idleTime * .18;
      const ringX = Math.sin(ringAngle) * 255;
      const ringY = Math.cos(ringAngle) * 24;
      const ringZ = Math.cos(ringAngle) * 255;
      const ringRotY = (ringAngle * 180 / Math.PI) + 90;

      const stage12X = s.x + (ringX - s.x) * ringGatherT;
      const stage12Y = (s.y + floatY) + (ringY - (s.y + floatY)) * ringGatherT;
      const stage12Z = s.z + (ringZ - s.z) * ringGatherT;
      const stage12RX = s.rx * (1 - ringGatherT);
      const stage12RY = s.ry + (ringRotY - s.ry) * ringGatherT;
      const stage12RZ = s.rz * (1 - ringGatherT);

      const col = i % 3;
      const row = Math.floor(i / 3);
      const localX = (col - 1) * 192;
      const localY = (row - 1.3) * 242 + (col % 2 === 1 ? -32 : 0);
      const rad = -22 * (Math.PI / 180);
      const gridX = (localX * Math.cos(rad) - localY * Math.sin(rad)) - window.innerWidth * .31;
      const gridY = (localX * Math.sin(rad) + localY * Math.cos(rad)) + 18;

      const peelT = easeInOutCubic(clamp((smoothProgress - .34 - i * .025) / .46));
      const arcLiftY = Math.sin(peelT * Math.PI) * -90;
      const arcBoostZ = Math.sin(peelT * Math.PI) * 145;

      const x = stage12X + (gridX - stage12X) * peelT;
      const y = stage12Y + (gridY - stage12Y) * peelT + arcLiftY;
      const z = stage12Z * (1 - peelT) + arcBoostZ;
      const rx = stage12RX * (1 - peelT);
      const ry = stage12RY * (1 - peelT);
      const rz = stage12RZ * (1 - peelT) + (-22 * peelT);

      card.style.transform = `translate3d(calc(-50% + ${x}px), calc(-50% + ${y}px), ${z}px) rotateX(${rx}deg) rotateY(${ry}deg) rotateZ(${rz}deg)`;
      card.style.zIndex = String(Math.round(1000 + z));
    });

    const copyProgress = easeInOutCubic(clamp((smoothProgress - .62) / .26));
    hero.style.setProperty('--gf-copy-opacity', copyProgress.toFixed(4));
    hero.style.setProperty('--gf-copy-y', `${(1 - copyProgress) * 32}px`);
    const gridHold = easeInOutCubic(clamp((smoothProgress - .78) / .22));
    hero.style.setProperty('--gf-grid-stage-scale', (1 - gridHold * .42).toFixed(4));
    hero.style.setProperty('--gf-grid-stage-y', `${-gridHold * 20}px`);
  };

  const renderPage = time => {
    const viewport = window.innerHeight;
    if (header) header.classList.toggle('is-scrolled', window.scrollY > 18);
    const range = root.scrollHeight - viewport;
    root.style.setProperty('--gs-progress', String(range > 0 ? clamp(window.scrollY / range) : 0));
    renderHero(time);

    if (window.innerWidth > 800) {
      serviceMedia.forEach(element => {
        const box = element.getBoundingClientRect();
        if (box.top > viewport + 120 || box.bottom < -120) return;
        const progress = clamp((viewport - box.top) / (viewport + box.height));
        element.style.setProperty('--gs-image-y', `${(progress - .5) * 18}px`);
      });
    }
    requestAnimationFrame(renderPage);
  };

  if (hero && window.matchMedia('(hover:hover) and (pointer:fine)').matches) {
    hero.addEventListener('pointermove', event => {
      const box = hero.getBoundingClientRect();
      hero.style.setProperty('--gf-pointer-x', `${((event.clientX - box.left) / box.width - .5) * 10}px`);
      hero.style.setProperty('--gf-pointer-y', `${((event.clientY - box.top) / box.height - .5) * 8}px`);
    }, { passive: true });
    hero.addEventListener('pointerleave', () => {
      hero.style.setProperty('--gf-pointer-x', '0px');
      hero.style.setProperty('--gf-pointer-y', '0px');
    });
  }

  if ('IntersectionObserver' in window) {
    const targets = document.querySelectorAll('.gw-chapter-bar,.gw-filter-bar,.gw-service-roadmap,.gw-yard-banner,.gw-estimator-wrap,.gw-contact-grid,.gw-tracker-project-header,.gw-portal-hero,.gw-portal-nav-bar,.gw-portal-card');
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target);
      });
    }, { threshold: .09, rootMargin: '0px 0px -5% 0px' });
    targets.forEach(element => {
      element.classList.add('gf-reveal');
      observer.observe(element);
    });
  }

  // Presentation-layer repair for the comparison viewer. The tracker continues
  // to own its tabs and inquiry actions; this only corrects imagery, labels,
  // and pointer precision on the existing slider controls.
  const tracker = document.getElementById('gw-project-tracker');
  if (tracker) {
    const setupTrackerLayout = () => {
      // The tracker has already bound its existing controls; remove only the
      // explicitly retired schedule view while retaining every phase action.
      tracker.querySelector('[data-tab="timeline"]')?.remove();
      tracker.querySelector('#gw-tracker-timeline-view')?.remove();
      // Keep the comparison available as the tracker’s remaining media view.
      const comparisonTab = tracker.querySelector('.gw-tracker-tab-btn[data-tab="slider"]');
      comparisonTab?.click();
      comparisonTab?.setAttribute('aria-selected', 'true');
      tracker.querySelector('.gw-tracker-tab-btn[data-tab="photos"]')?.setAttribute('aria-selected', 'false');
      const stepper = tracker.querySelector('.gw-tracker-stepper-wrap');
      if (stepper && !stepper.querySelector('.gf-journey')) {
        const journey = document.createElement('div');
        journey.className = 'gf-journey';
        journey.setAttribute('aria-label', 'Project journey');
        journey.innerHTML = '<div class="gf-journey-step is-done"><b>✓</b><span><strong>01. Site &amp; Foundation</strong><small>Done</small></span></div><div class="gf-journey-step is-done"><b>✓</b><span><strong>02. Structural Columns</strong><small>Done</small></span></div><div class="gf-journey-step is-current"><b>●</b><span><strong>03. Framing &amp; Slab</strong><small>Active · 78%</small></span></div><div class="gf-journey-step is-next"><b>○</b><span><strong>04. Architectural Finish</strong><small>Next</small></span></div>';
        stepper.prepend(journey);
        const label = document.createElement('div');
        label.className = 'gf-phase-selector-label';
        label.textContent = 'Explore project phases';
        stepper.querySelector('.gw-tracker-stepper-nav')?.before(label);
      }
      const panel = tracker.querySelector('#gw-tracker-phase-panel');
      if (!panel) return;
      const enhancePhase = () => {
        const seal = panel.querySelector('.gw-tracker-seal');
        if (seal && !seal.dataset.verificationReady) {
          seal.dataset.verificationReady = 'true';
          const label = seal.querySelector('span');
          if (label) label.textContent = 'CLIENT APPROVED ✓ · Verified';
          seal.setAttribute('role', 'button');
          seal.setAttribute('tabindex', '0');
          seal.setAttribute('aria-label', 'View milestone approval information');
          const showApproval = () => window.alert('Milestone approval: This phase has been marked as approved in this browser.');
          seal.addEventListener('click', showApproval);
          seal.addEventListener('keydown', event => {
            if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); showApproval(); }
          });
        }
        const heading = panel.querySelector('.gw-tracker-phase-heading');
        const meter = panel.querySelector('.gw-tracker-phase-meter-head');
        if (!heading || !meter || panel.querySelector('.gf-phase-summary')) return;
        const selected = tracker.querySelector('.gw-tracker-step-btn.is-active');
        const phase = selected?.dataset.phase || '';
        const originalName = heading.textContent.trim();
        const title = phase === 'phase-03' ? 'Current Stage: Phase 03 — Structural Framing & Slab' : `Phase ${phase.slice(-2)} — ${originalName}`;
        const summary = document.createElement('div');
        summary.className = 'gf-phase-summary';
        const name = document.createElement('h3');
        name.textContent = title;
        const progress = document.createElement('span');
        progress.className = 'gf-phase-progress';
        progress.textContent = `${meter.querySelector('strong')?.textContent.trim() || '0%'} Complete`;
        summary.append(name, progress);
        heading.before(summary);
      };
      new MutationObserver(enhancePhase).observe(panel, { childList: true });
      enhancePhase();
    };
    if (document.readyState === 'complete') setupTrackerLayout();
    else window.addEventListener('load', setupTrackerLayout, { once: true });
  }
  const comparisonStage = document.getElementById('gw-slider-stage');
  const setupPaymentSelector = () => {
    const list = document.querySelector('.woocommerce-checkout #payment ul.payment_methods');
    if (!list) return;
    list.parentElement.querySelector('.gf-payment-choice')?.remove();
    const radios = [...list.querySelectorAll('input[name="payment_method"]')];
    if (!radios.length) return;
    const wrapper = document.createElement('div');
    wrapper.className = 'gf-payment-choice';
    const label = document.createElement('label');
    label.htmlFor = 'gf-payment-method';
    label.textContent = 'Payment method';
    const select = document.createElement('select');
    select.id = 'gf-payment-method';
    radios.forEach(radio => {
      const option = document.createElement('option');
      option.value = radio.value;
      option.textContent = (list.querySelector(`label[for="${CSS.escape(radio.id)}"]`)?.textContent || radio.value).trim();
      option.selected = radio.checked;
      select.append(option);
    });
    select.addEventListener('change', () => {
      const radio = radios.find(item => item.value === select.value);
      if (radio) radio.click();
    });
    wrapper.append(label, select);
    list.before(wrapper);
    list.classList.add('gf-payment-list');
  };
  if (document.body.classList.contains('woocommerce-checkout')) {
    setupPaymentSelector();
    if (window.jQuery) window.jQuery(document.body).on('updated_checkout', setupPaymentSelector);
  }
  document.querySelectorAll('.woocommerce-checkout .showcoupon').forEach(link => {
    link.addEventListener('click', event => {
      const form = document.querySelector('form.checkout_coupon');
      if (!form) return;
      event.preventDefault();
      event.stopPropagation();
      let wrap = form.parentElement.classList.contains('gf-coupon-wrap') ? form.parentElement : null;
      if (!wrap) {
        wrap = document.createElement('div');
        wrap.className = 'gf-coupon-wrap';
        form.before(wrap);
        wrap.append(form);
        wrap.hidden = true;
      }
      const opening = link.getAttribute('aria-expanded') !== 'true';
      const currentHeight = wrap.hidden ? 0 : wrap.getBoundingClientRect().height;
      wrap.getAnimations().forEach(animation => animation.cancel());
      wrap.hidden = false;
      form.style.display = 'block';
      const height = form.getBoundingClientRect().height + parseFloat(getComputedStyle(form).marginBottom);
      link.setAttribute('aria-expanded', String(opening));
      const animation = wrap.animate(opening
        ? [{ height: `${currentHeight}px`, opacity: 0 }, { height: `${height}px`, opacity: 1 }]
        : [{ height: `${currentHeight}px`, opacity: 1 }, { height: '0px', opacity: 0 }],
        { duration: 280, easing: 'cubic-bezier(.16,1,.3,1)' });
      animation.onfinish = () => {
        if (!opening) { wrap.hidden = true; form.style.display = 'none'; }
      };
    }, true);
  });
  const comparisonOverlay = document.getElementById('gw-slider-overlay');
  const comparisonDivider = document.getElementById('gw-slider-divider');
  const comparisonRange = document.getElementById('gw-slider-range');
  const comparisonBefore = document.getElementById('gw-slider-img-before');
  const comparisonAfter = document.getElementById('gw-slider-img-after');
  const comparisonBeforeLabel = document.getElementById('gw-slider-lbl-before');
  const comparisonAfterLabel = document.getElementById('gw-slider-lbl-after');

  const initializeComparison = () => {
    if (!tracker || !comparisonStage || !comparisonOverlay) return;
    const uploadRoot = `${window.location.origin}/uploads/2026/08/`;
    const comparisons = {
      'preset-1': {
        before: 'quality-1.jpg', after: 'quality-4.jpg',
        beforeLabel: 'CURRENT \u2022 SITE EXCAVATION & CLEARING',
        afterLabel: 'GOAL \u2022 MONOLITHIC STRUCTURAL SLAB'
      },
      'preset-2': {
        before: 'quality-1.jpg', after: 'quality-4.jpg',
        beforeLabel: 'CURRENT \u2022 FOUNDATION & COLUMN FOOTING',
        afterLabel: 'GOAL \u2022 2-STOREY STRUCTURAL FRAME'
      },
      'preset-3': {
        before: 'quality-2.jpg', after: '788897282_1764455898170861_7125406319656812613_n.jpg',
        beforeLabel: 'CURRENT \u2022 ACTIVE STRUCTURAL STAGE',
        afterLabel: 'GOAL \u2022 COMPLETED ARCHITECTURAL FINISH'
      }
    };
    let comparisonDragging = false;
    const setComparisonPosition = value => {
      const pct = clamp(value, 0, 100);
      comparisonStage.style.setProperty('--slider-pos', `${pct}%`);
      comparisonOverlay.style.clipPath = `inset(0 calc(100% - ${pct}%) 0 0)`;
      if (comparisonDivider) comparisonDivider.style.left = `${pct}%`;
      if (comparisonRange) comparisonRange.value = pct;
    };
    const positionFromEvent = event => {
      const rect = comparisonStage.getBoundingClientRect();
      setComparisonPosition(((event.clientX - rect.left) / rect.width) * 100);
    };
    comparisonStage.addEventListener('pointerdown', event => {
      comparisonDragging = true;
      comparisonStage.setPointerCapture?.(event.pointerId);
      positionFromEvent(event);
    });
    comparisonStage.addEventListener('pointermove', event => {
      if (comparisonDragging) positionFromEvent(event);
    });
    ['pointerup', 'pointercancel', 'lostpointercapture'].forEach(type => {
      comparisonStage.addEventListener(type, () => { comparisonDragging = false; });
    });
    comparisonRange?.addEventListener('input', () => setComparisonPosition(Number(comparisonRange.value)));

    tracker.querySelectorAll('.gw-tracker-slider-preset-btn').forEach(button => {
      button.addEventListener('click', () => {
        const preset = comparisons[button.dataset.preset];
        if (!preset) return;
        if (comparisonBefore) comparisonBefore.src = uploadRoot + preset.before;
        if (comparisonAfter) comparisonAfter.src = uploadRoot + preset.after;
        if (comparisonBeforeLabel) comparisonBeforeLabel.textContent = preset.beforeLabel;
        if (comparisonAfterLabel) comparisonAfterLabel.textContent = preset.afterLabel;
        setComparisonPosition(50);
      });
    });
    const initialComparison = comparisons['preset-1'];
    if (comparisonBefore) comparisonBefore.src = uploadRoot + initialComparison.before;
    if (comparisonAfter) comparisonAfter.src = uploadRoot + initialComparison.after;
    if (comparisonBeforeLabel) comparisonBeforeLabel.textContent = initialComparison.beforeLabel;
    if (comparisonAfterLabel) comparisonAfterLabel.textContent = initialComparison.afterLabel;
    setComparisonPosition(50);
  };
  if (document.readyState === 'complete') initializeComparison();
  else window.addEventListener('load', initializeComparison, { once: true });

  requestAnimationFrame(renderPage);
})();
