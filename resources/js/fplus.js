/***************************************************************************
 * 1. 12 ALBUM CARDS CONFIG (Authentic F+ Projects from /assets/)
 ***************************************************************************/
const ALBUM_CARDS = [
  { id: 1,  title: 'Contemporary Villa Ermita',   sub: '01 // RESIDENTIAL',       local1: '/assets/1.jpg',  local2: '/assets/interior.jpg',   fallback: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=600&q=80' },
  { id: 2,  title: 'Dumangas Agro Warehouse',    sub: '02 // STRUCTURAL STEEL',  local1: '/assets/2.jpg',  local2: '/assets/interior2.jpg',  fallback: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=600&q=80' },
  { id: 3,  title: 'Commercial Hub Complex',     sub: '03 // COMMERCIAL',        local1: '/assets/3.jpg',  local2: '/assets/interior3.jpg',  fallback: 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=600&q=80' },
  { id: 4,  title: 'Structural Modernization',   sub: '04 // RETROFITTING',      local1: '/assets/4.jpg',  local2: '/assets/interior4.jpg',  fallback: 'https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?auto=format&fit=crop&w=600&q=80' },
  { id: 5,  title: 'Foundation & Site Grading',  sub: '05 // CIVIL WORKS',       local1: '/assets/5.jpg',  local2: '/assets/interior5.jpg',  fallback: 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=600&q=80' },
  { id: 6,  title: 'Turnkey Residence Panay',    sub: '06 // ARCHITECTURE',      local1: '/assets/6.jpg',  local2: '/assets/interior6.jpg',  fallback: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=600&q=80' },
  { id: 7,  title: 'ASTM C150 Type 1 Cement',    sub: '07 // HYDRAULIC BINDERS', local1: '/assets/7.jpg',  local2: '/assets/interior7.jpg',  fallback: 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=600&q=80' },
  { id: 8,  title: 'Screened Washed River Sand', sub: '08 // FINE AGGREGATES',   local1: '/assets/8.jpg',  local2: '/assets/interior8.jpg',  fallback: 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=600&q=80' },
  { id: 9,  title: 'Crushed 3/4" Blue Gravel',   sub: '09 // COARSE AGGREGATES', local1: '/assets/9.jpg',  local2: '/assets/interior9.jpg',  fallback: 'https://images.unsplash.com/photo-1488161628813-04466f872be2?auto=format&fit=crop&w=600&q=80' },
  { id: 10, title: 'NSCP Zone 4 Concrete Core',  sub: '10 // PROJECT QA',        local1: '/assets/10.jpg', local2: '/assets/interior10.jpg', fallback: 'https://images.unsplash.com/photo-1463453091185-61582044d556?auto=format&fit=crop&w=600&q=80' },
  { id: 11, title: 'Bespoke Architectural Trim', sub: '11 // INTERIORS',         local1: '/assets/11.jpg', local2: '/assets/interior11.jpg', fallback: 'https://images.unsplash.com/photo-1501196354995-cbb51c65aaea?auto=format&fit=crop&w=600&q=80' },
  { id: 12, title: 'Live Site Dispatch Fleet',   sub: '12 // FIELD OPERATIONS',  local1: '/assets/12.jpg', local2: '/assets/interior12.jpg', fallback: 'https://images.unsplash.com/photo-1522075469751-3a6694fb2f61?auto=format&fit=crop&w=600&q=80' },
];

const STAGE1_SCATTER = [
  { x: -44, y: -26, z: -80,  rx: 8,   ry: 18,  rz: -14, scale: 0.68 },
  { x: -42, y: 1,   z: -120, rx: -4,  ry: 16,  rz: 8,   scale: 0.66 },
  { x: -44, y: 26,  z: -60,  rx: 10,  ry: 14,  rz: -12, scale: 0.68 },
  { x: -25, y: -38, z: -100, rx: 14,  ry: 8,   rz: -8,  scale: 0.62 },
  { x: 0,   y: -40, z: -140, rx: 18,  ry: 0,   rz: 4,   scale: 0.60 },
  { x: 25,  y: -38, z: -90,  rx: 14,  ry: -8,  rz: 10,  scale: 0.62 },
  { x: 44,  y: -26, z: -60,  rx: 8,   ry: -18, rz: 14,  scale: 0.68 },
  { x: 42,  y: 1,   z: -110, rx: -4,  ry: -16, rz: -8,  scale: 0.66 },
  { x: 44,  y: 26,  z: -50,  rx: 10,  ry: -14, rz: 12,  scale: 0.68 },
  { x: 25,  y: 38,  z: -90,  rx: -12, ry: -8,  rz: -10, scale: 0.62 },
  { x: -25, y: 38,  z: -100, rx: -12, ry: 8,   rz: 12,  scale: 0.62 },
  { x: 38,  y: 13,  z: -70,  rx: 6,   ry: -12, rz: -6,  scale: 0.65 },
];

const clamp = (val, min, max) => Math.max(min, Math.min(max, val));
const lerp = (start, end, amt) => start + (end - start) * amt;
const easeInOutCubic = (t) => (t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2);

document.addEventListener('DOMContentLoaded', () => {
  /* =======================================================================
   * 1. PREMOTIO 3-STAGE 3D ALBUM CHOREOGRAPHY
   * ======================================================================= */
  const premotioWorld = document.getElementById('premotio3DWorld');
  const premotioTrack = document.getElementById('premotio-scene');
  const stage1Text = document.getElementById('premotioStage1Text');
  const stage3Text = document.getElementById('premotioStage3Text');
  const hasPremotio = Boolean(premotioWorld && premotioTrack && stage1Text && stage3Text);
  const cardElements = [];

  if (hasPremotio) {
    premotioWorld.innerHTML = '';

    ALBUM_CARDS.forEach((item) => {
      const card = document.createElement('div');
      card.className = 'fx-album-card';
      card.innerHTML = `
        <img src="${item.local1}" alt="${item.title}"
             onerror="if (this.src.indexOf('interior') === -1) { this.src = '${item.local2}'; } else { this.onerror = null; this.src = '${item.fallback}'; }" />
        <div class="fx-album-sheen"></div>
        <div class="absolute bottom-0 inset-x-0 p-2.5 bg-gradient-to-t from-black/85 via-black/40 to-transparent text-white">
          <p class="text-[9px] font-mono uppercase tracking-wider opacity-75">${item.sub}</p>
          <p class="text-[11px] font-bold truncate">${item.title}</p>
        </div>
      `;
      premotioWorld.appendChild(card);
      cardElements.push(card);
    });
  }

  let targetScrollProgress = 0;
  let smoothScrollProgress = 0;
  let mouseX = window.innerWidth / 2;
  let mouseY = window.innerHeight / 2;
  let smoothMouseX = mouseX;
  let smoothMouseY = mouseY;

  window.addEventListener('mousemove', (e) => {
    mouseX = e.clientX;
    mouseY = e.clientY;
  });

  function updatePremotioChoreography(p) {
    const vw = window.innerWidth;
    const vh = window.innerHeight;
    const isMobile = vw < 768;
    const fitScale = clamp(Math.min(vw / 1400, vh / 800), 0.74, 0.96);

    const s1Alpha = clamp(1 - p / 0.26, 0, 1);
    const s1Scale = lerp(1, 0.90, clamp(p / 0.30, 0, 1));
    stage1Text.style.opacity = s1Alpha;
    stage1Text.style.transform = `scale(${s1Scale})`;
    stage1Text.style.pointerEvents = s1Alpha > 0.5 ? 'auto' : 'none';

    const s3Progress = easeInOutCubic(clamp((p - 0.65) / 0.25, 0, 1));
    stage3Text.style.opacity = s3Progress;
    stage3Text.style.transform = `translate3d(0, ${lerp(40, 0, s3Progress)}px, 0)`;

    const total = cardElements.length;
    const normMouseX = (smoothMouseX / vw - 0.5) * 2;
    const normMouseY = (smoothMouseY / vh - 0.5) * 2;

    cardElements.forEach((card, i) => {
      const s1 = STAGE1_SCATTER[i];
      const x1 = (s1.x / 100) * vw + normMouseX * 16 * (i % 2 === 0 ? 1 : -1);
      const y1 = (s1.y / 100) * vh + normMouseY * 16;
      const z1 = s1.z;
      const rx1 = s1.rx;
      const ry1 = s1.ry;
      const rz1 = s1.rz;
      const sc1 = s1.scale * fitScale;

      const centerOffset = i - (total - 1) / 2;
      const fanSpreadX = (isMobile ? 15 : 26) * fitScale;
      const x2 = centerOffset * fanSpreadX;
      const y2 = 0;
      const z2 = -Math.abs(centerOffset) * 24;
      const rx2 = 4;
      const ry2 = centerOffset < 0
        ? lerp(-72, -16, i / (total / 2))
        : lerp(16, 72, (i - total / 2) / (total / 2));
      const rz2 = centerOffset * 1.2;
      const sc2 = (isMobile ? 0.86 : 0.98) * fitScale;

      const col = i % 3;
      const row = Math.floor(i / 3);
      const cardW = (isMobile ? 116 : 176) * fitScale;
      const cardH = (isMobile ? 154 : 230) * fitScale;
      const gap = (isMobile ? 10 : 16) * fitScale;

      const driftProgress = clamp((p - 0.65) / 0.35, 0, 1);
      const colDrift = (col === 1 ? -1 : 1) * driftProgress * (34 * fitScale);

      const localX = (col - 1) * (cardW + gap);
      const localY = (row - 1.42) * (cardH + gap) + colDrift;

      const isoGroupOffsetX = isMobile ? -vw * 0.08 : -vw * 0.22;
      const isoAngleZ = -16 * (Math.PI / 180);
      const rotX = localX * Math.cos(isoAngleZ) - localY * Math.sin(isoAngleZ);
      const rotY = localX * Math.sin(isoAngleZ) + localY * Math.cos(isoAngleZ);

      const x3 = isoGroupOffsetX + rotX;
      const y3 = rotY * 0.85;
      const z3 = (col - 1) * 32 - row * 18;
      const rx3 = 22;
      const ry3 = -18;
      const rz3 = -16;
      const sc3 = (isMobile ? 0.70 : 0.82) * fitScale;

      let x, y, z, rx, ry, rz, sc;

      if (p <= 0.48) {
        const t = easeInOutCubic(clamp(p / 0.44, 0, 1));
        x = lerp(x1, x2, t);
        y = lerp(y1, y2, t);
        z = lerp(z1, z2, t);
        rx = lerp(rx1, rx2, t);
        ry = lerp(ry1, ry2, t);
        rz = lerp(rz1, rz2, t);
        sc = lerp(sc1, sc2, t);
      } else {
        const t = easeInOutCubic(clamp((p - 0.50) / 0.42, 0, 1));
        x = lerp(x2, x3, t);
        y = lerp(y2, y3, t);
        z = lerp(z2, z3, t);
        rx = lerp(rx2, rx3, t);
        ry = lerp(ry2, ry3, t);
        rz = lerp(rz2, rz3, t);
        sc = lerp(sc2, sc3, t);
      }

      card.style.transform = `translate3d(${x.toFixed(1)}px, ${y.toFixed(1)}px, ${z.toFixed(1)}px) rotateX(${rx.toFixed(1)}deg) rotateY(${ry.toFixed(1)}deg) rotateZ(${rz.toFixed(1)}deg) scale(${sc.toFixed(3)})`;
    });
  }

  /* =======================================================================
   * 2. 3D ORBITAL PROJECT WHEEL ENGINE
   * ======================================================================= */
  const orbitalRing = document.getElementById('orbitalRing');
  const orbitalSec = document.getElementById('orbital');
  const splitLeft = document.getElementById('splitLeft');
  const splitRight = document.getElementById('splitRight');
  const orbPrev = document.getElementById('orbPrev');
  const orbNext = document.getElementById('orbNext');
  const orbAutoToggle = document.getElementById('orbAutoToggle');
  const hasOrbital = Boolean(orbitalRing && orbitalSec && splitLeft && splitRight);

  let userDragAngle = 0;
  let smoothDragAngle = 0;
  let isDraggingWheel = false;
  let dragStartX = 0;
  let isAutoSpinning = true;

  if (hasOrbital) {
    const totalOrbital = 10;

    for (let i = 0; i < totalOrbital; i++) {
      const item = document.createElement('div');
      item.className = 'fx-orbital-item';
      const angle = (360 / totalOrbital) * i;
      const numLabel = String(i + 1).padStart(2, '0');
      item.style.transform = `rotateY(${angle}deg) translateZ(350px)`;
      item.innerHTML = `
        <img src="/assets/${i + 1}.jpg" onerror="this.src='/assets/interior.jpg'" alt="F+ Project ${numLabel}" />
        <span class="orb-tag">PROJECT #${numLabel}</span>
      `;
      orbitalRing.appendChild(item);
    }

    if (orbPrev && orbAutoToggle) {
      orbPrev.addEventListener('click', () => {
        userDragAngle -= 36;
        isAutoSpinning = false;
        orbAutoToggle.textContent = 'Auto-Rotate: Paused';
      });
    }

    if (orbNext && orbAutoToggle) {
      orbNext.addEventListener('click', () => {
        userDragAngle += 36;
        isAutoSpinning = false;
        orbAutoToggle.textContent = 'Auto-Rotate: Paused';
      });
    }

    if (orbAutoToggle) {
      orbAutoToggle.addEventListener('click', (e) => {
        isAutoSpinning = !isAutoSpinning;
        e.target.textContent = isAutoSpinning ? 'Auto-Rotate: On' : 'Auto-Rotate: Paused';
      });
    }

    orbitalSec.addEventListener('mousedown', (e) => {
      isDraggingWheel = true;
      dragStartX = e.clientX;
      isAutoSpinning = false;
      if (orbAutoToggle) {
        orbAutoToggle.textContent = 'Auto-Rotate: Paused';
      }
    });

    window.addEventListener('mouseup', () => {
      isDraggingWheel = false;
    });

    window.addEventListener('mousemove', (e) => {
      if (isDraggingWheel) {
        userDragAngle += (e.clientX - dragStartX) * 0.45;
        dragStartX = e.clientX;
      }
    });

    orbitalSec.addEventListener('touchstart', (e) => {
      if (e.touches && e.touches[0]) {
        isDraggingWheel = true;
        dragStartX = e.touches[0].clientX;
        isAutoSpinning = false;
        if (orbAutoToggle) {
          orbAutoToggle.textContent = 'Auto-Rotate: Paused';
        }
      }
    }, { passive: true });

    window.addEventListener('touchmove', (e) => {
      if (isDraggingWheel && e.touches && e.touches[0]) {
        userDragAngle += (e.touches[0].clientX - dragStartX) * 0.55;
        dragStartX = e.touches[0].clientX;
      }
    }, { passive: true });

    window.addEventListener('touchend', () => {
      isDraggingWheel = false;
    });
  }

  /* =======================================================================
   * 3. FLOATING VELOCITY-TILTED PREVIEW CARD
   * ======================================================================= */
  const preview = document.getElementById('hoverPreview');
  const previewTitle = document.getElementById('previewTitle');
  const previewSub = document.getElementById('previewSub');
  const previewImg = document.getElementById('previewImg');
  const hoverRows = document.querySelectorAll('.fx-row');

  if (preview && previewTitle && previewSub && previewImg && hoverRows.length > 0) {
    let px = window.innerWidth / 2;
    let py = window.innerHeight / 2;
    let tx = px;
    let ty = py;
    let lastX = px;

    hoverRows.forEach((row) => {
      row.addEventListener('mouseenter', () => {
        previewTitle.textContent = row.dataset.title || 'Division Spec';
        previewSub.textContent = row.dataset.sub || 'F+ SPECIFICATION';
        previewImg.src = row.dataset.img || '/assets/1.jpg';
        preview.style.opacity = '1';
      });

      row.addEventListener('mouseleave', () => {
        preview.style.opacity = '0';
      });
    });

    window.addEventListener('mousemove', (e) => {
      tx = e.clientX + 24;
      ty = e.clientY + 24;
    });

    function onPreviewFrame() {
      px = lerp(px, tx, 0.2);
      py = lerp(py, ty, 0.2);
      const vx = px - lastX;
      lastX = px;
      const tilt = clamp(vx * 1.2, -18, 18);
      preview.style.transform = `translate3d(${px.toFixed(1)}px, ${py.toFixed(1)}px, 0) rotateZ(${tilt.toFixed(2)}deg)`;
      requestAnimationFrame(onPreviewFrame);
    }

    requestAnimationFrame(onPreviewFrame);
  }

  /* =======================================================================
   * 4. INTERACTIVE BOQ ESTIMATOR LOGIC
   * ======================================================================= */
  const sliderArea = document.getElementById('sliderArea');
  const sliderStories = document.getElementById('sliderStories');
  const sliderTier = document.getElementById('sliderTier');
  const dispArea = document.getElementById('dispArea');
  const dispStories = document.getElementById('dispStories');
  const dispTier = document.getElementById('dispTier');
  const resCement = document.getElementById('resCement');
  const resSand = document.getElementById('resSand');
  const resGravel = document.getElementById('resGravel');
  const resRebar = document.getElementById('resRebar');
  const resTimeline = document.getElementById('resTimeline');
  const resBudget = document.getElementById('resBudget');
  const boqLockBtn = document.getElementById('boqLockBtn');

  if (sliderArea && sliderStories && sliderTier && dispArea && dispStories && dispTier) {
    const storiesMap = {
      1: 'Single-Storey Bungalow',
      2: 'Two-Storey Modern Villa',
      3: 'Three-Storey Commercial',
      4: 'Four-Storey Multi-Family',
    };
    const tierMap = {
      1: { name: 'Standard Residential', rate: 12000 },
      2: { name: 'Semi-Commercial Finish', rate: 18000 },
      3: { name: 'High-End Luxury Turnkey', rate: 26000 },
    };

    const updateEstimator = () => {
      const area = parseInt(sliderArea.value, 10);
      const stories = parseInt(sliderStories.value, 10);
      const tierVal = parseInt(sliderTier.value, 10);
      const tierObj = tierMap[tierVal];

      dispArea.textContent = `${area} sq.m`;
      dispStories.textContent = storiesMap[stories];
      dispTier.textContent = `${tierObj.name} (₱${tierObj.rate.toLocaleString()} / sq.m)`;

      const totalFloorArea = area * stories;
      const cementBags = Math.round(totalFloorArea * 4.5);
      const sandVolume = Math.round(totalFloorArea * 0.225);
      const gravelVolume = Math.round(totalFloorArea * 0.45);
      const rebarKg = Math.round(totalFloorArea * 16);
      const months = Math.max(3, Math.round(3 + totalFloorArea / 60));
      const budget = totalFloorArea * tierObj.rate;

      if (resCement) resCement.textContent = `${cementBags.toLocaleString()} Bags`;
      if (resSand) resSand.textContent = `${sandVolume.toLocaleString()} m³`;
      if (resGravel) resGravel.textContent = `${gravelVolume.toLocaleString()} m³`;
      if (resRebar) resRebar.textContent = `${rebarKg.toLocaleString()} kg`;
      if (resTimeline) resTimeline.textContent = `${months} – ${months + 2} Months`;
      if (resBudget) resBudget.textContent = `₱${budget.toLocaleString()}`;

      if (boqLockBtn && boqLockBtn.dataset.baseUrl) {
        const params = new URLSearchParams({
          area: String(area),
          stories: String(stories),
          tier: String(tierVal),
          budget: String(budget),
        });
        boqLockBtn.href = `${boqLockBtn.dataset.baseUrl}?${params.toString()}#quote-form`;
      }
    };

    sliderArea.addEventListener('input', updateEstimator);
    sliderStories.addEventListener('input', updateEstimator);
    sliderTier.addEventListener('input', updateEstimator);
    updateEstimator();
  }

  /* =======================================================================
   * 5. LIVE SWISS DIGITAL CLOCK (Footer)
   * ======================================================================= */
  const clockHH = document.getElementById('clockHH');
  const clockMM = document.getElementById('clockMM');
  const clockSS = document.getElementById('clockSS');

  if (clockHH && clockMM && clockSS) {
    const updateClock = () => {
      const now = new Date();
      clockHH.textContent = String(now.getHours()).padStart(2, '0');
      clockMM.textContent = String(now.getMinutes()).padStart(2, '0');
      clockSS.textContent = String(now.getSeconds()).padStart(2, '0');
    };

    setInterval(updateClock, 1000);
    updateClock();
  }

  /* =======================================================================
   * 6. MAIN 60FPS RAF RENDER LOOP
   * ======================================================================= */
  if (hasPremotio || hasOrbital) {
    function animateLoop() {
      smoothMouseX = lerp(smoothMouseX, mouseX, 0.14);
      smoothMouseY = lerp(smoothMouseY, mouseY, 0.14);

      if (hasPremotio) {
        const rect = premotioTrack.getBoundingClientRect();
        const totalScrollable = Math.max(1, premotioTrack.offsetHeight - window.innerHeight);
        targetScrollProgress = clamp(-rect.top / totalScrollable, 0, 1);
        smoothScrollProgress = lerp(smoothScrollProgress, targetScrollProgress, 0.1);
        updatePremotioChoreography(smoothScrollProgress);
      }

      if (hasOrbital) {
        const vh = window.innerHeight;
        const orbRect = orbitalSec.getBoundingClientRect();
        const orbProgress = clamp(1 - orbRect.top / vh, 0, 2);
        const splitOffset = clamp(orbProgress * 140, 0, 200);
        splitLeft.style.transform = `translate3d(-${splitOffset.toFixed(1)}px, 0, 0)`;
        splitRight.style.transform = `translate3d(${splitOffset.toFixed(1)}px, 0, 0)`;

        if (isAutoSpinning && !isDraggingWheel) {
          userDragAngle += 0.22;
        }
        smoothDragAngle = lerp(smoothDragAngle, userDragAngle, 0.12);
        const totalAngle = orbProgress * 100 + smoothDragAngle;
        orbitalRing.style.transform = `rotateX(-8deg) rotateY(${totalAngle.toFixed(2)}deg)`;
      }

      requestAnimationFrame(animateLoop);
    }

    requestAnimationFrame(animateLoop);
  }
});
