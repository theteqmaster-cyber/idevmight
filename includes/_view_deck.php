<?php
/**
 * _view_deck.php — ZimKnows-Style 5-Slide Interactive Finals Stage Deck (04:00 HUD).
 * Strictly guarded server-side by _guard.php (wish2026).
 */
require_once __DIR__ . '/_guard.php';
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EXORNET — E-Novate Finals Stage Deck</title>
  <meta name="robots" content="noindex, nofollow">
  <link rel="icon" type="image/svg+xml" href="/assets/logo.svg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;600;700&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/teqmaster.css">
  <style>
    body { overflow: hidden; height: 100vh; display: flex; flex-direction: column; }
    .deck-hud {
      position: relative; z-index: 20; display: flex; align-items: center; justify-content: space-between;
      padding: 0.85rem 1.75rem; background: rgba(3, 6, 17, 0.78); border-bottom: 1px solid var(--card-border);
      backdrop-filter: blur(14px); flex-wrap: wrap; gap: 0.75rem;
    }
    .hud-left, .hud-right { display: flex; align-items: center; gap: 0.75rem; }
    .hud-timer {
      font-family: var(--font-mono); font-size: 0.92rem; font-weight: 700; padding: 0.35rem 0.8rem;
      border-radius: 8px; background: rgba(16,185,129,0.12); border: 1px solid rgba(16,185,129,0.4);
      color: var(--accent-emerald); cursor: pointer;
    }
    .hud-timer.warn { background: rgba(245,158,11,0.16); border-color: var(--accent-amber); color: #fcd34d; }
    .hud-timer.over { background: rgba(244,63,94,0.2); border-color: var(--accent-rose); color: #fda4af; }

    .hud-btn {
      font-family: var(--font-mono); font-size: 0.74rem; padding: 0.4rem 0.75rem; border-radius: 8px;
      border: 1px solid var(--card-border); background: rgba(255,255,255,0.04); color: var(--text-secondary);
      text-decoration: none; cursor: pointer; transition: all 0.2s ease;
    }
    .hud-btn:hover { border-color: var(--accent-emerald); color: var(--accent-emerald); }
    .hud-btn.primary { background: linear-gradient(135deg, var(--accent-emerald), var(--accent-cyan)); color: #030611; border: none; font-weight: 700; }

    .deck-stage {
      position: relative; z-index: 5; flex: 1; display: flex; align-items: center; justify-content: center;
      padding: 1.5rem 2.5rem; overflow-y: auto;
    }
    .slide {
      display: none; width: 100%; max-width: 1140px; animation: slideIn 0.38s cubic-bezier(0.16,1,0.3,1) forwards;
    }
    .slide.active { display: block; }
    @keyframes slideIn {
      from { opacity: 0; transform: translateY(14px) scale(0.99); }
      to   { opacity: 1; transform: translateY(0) scale(1); }
    }

    .slide-kicker {
      font-family: var(--font-mono); font-size: 0.78rem; font-weight: 700; letter-spacing: 0.14em;
      color: var(--accent-cyan); text-transform: uppercase; margin-bottom: 0.55rem;
    }
    .slide-h1 {
      font-size: clamp(2rem, 4.2vw, 3.35rem); font-weight: 800; line-height: 1.12; margin-bottom: 0.9rem;
    }
    .slide-h1 span { color: var(--accent-emerald); }
    .slide-lead { font-size: clamp(1rem, 1.5vw, 1.18rem); color: var(--text-secondary); max-width: 850px; margin-bottom: 1.6rem; }

    .step-grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.15rem; }
    .step-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; }
    .s-card {
      background: var(--card-bg); border: 1px solid var(--card-border); border-radius: 14px;
      padding: 1.35rem 1.45rem; backdrop-filter: blur(16px); transition: all 0.35s ease;
    }
    .s-card h3 { font-size: 1.12rem; color: var(--accent-emerald); margin-bottom: 0.45rem; }
    .s-card p { font-size: 0.9rem; color: var(--text-secondary); line-height: 1.55; }
    .s-stat { font-family: var(--font-mono); font-size: 1.85rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.25rem; }

    .reveal-step { opacity: 0.18; transform: translateY(6px); filter: blur(1px); transition: all 0.35s ease; }
    .reveal-step.shown { opacity: 1; transform: translateY(0); filter: none; border-color: rgba(16,185,129,0.38); }

    #immuneCanvas {
      width: 100%; height: 270px; border-radius: 12px; background: rgba(2, 6, 17, 0.82);
      border: 1px solid rgba(16,185,129,0.32); display: block;
    }

    .deck-footer {
      position: relative; z-index: 20; padding: 0.7rem 1.75rem; background: rgba(3, 6, 17, 0.78);
      border-top: 1px solid var(--card-border); display: flex; align-items: center; justify-content: space-between;
      font-family: var(--font-mono); font-size: 0.74rem; color: var(--text-muted);
    }
    .progress-dots { display: flex; gap: 0.45rem; }
    .dot { width: 28px; height: 6px; border-radius: 99px; background: rgba(255,255,255,0.12); cursor: pointer; transition: all 0.25s ease; }
    .dot.active { width: 48px; background: var(--accent-emerald); box-shadow: 0 0 10px var(--accent-emerald); }

    @media (max-width: 860px) {
      body { overflow: auto; height: auto; }
      .step-grid-3, .step-grid-2 { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
  <canvas id="particleCanvas" aria-hidden="true"></canvas>
  <div class="cyber-glow-aura" aria-hidden="true"></div>

  <header class="deck-hud">
    <div class="hud-left">
      <a href="/" class="portal-brand">
        <img src="/assets/logo.svg" alt="Exornet" class="brand-logo-img">
        <span class="brand-title">EXORNET</span>
      </a>
      <span style="font-family:var(--font-mono);font-size:0.72rem;color:var(--text-muted);">HICC FINALS DECK</span>
    </div>

    <div class="hud-right">
      <div id="stageTimer" class="hud-timer" onclick="toggleTimer()" title="Click or press T to pause/resume (R to reset)">⏱ 00:00 / 04:00</div>
      <button type="button" class="hud-btn" onclick="prevStep()">← Prev</button>
      <button type="button" class="hud-btn primary" onclick="nextStep()">Next Step →</button>
      <button type="button" class="hud-btn" onclick="toggleFs()" title="Fullscreen (F)">⛶ Full</button>
      <a href="/" class="hud-btn">⚡ Live App</a>
      <a href="/warroom" class="hud-btn">📋 War-Room</a>
      <a href="/?logout=1" class="hud-btn">🔒</a>
    </div>
  </header>

  <main class="deck-stage">
    <!-- SLIDE 1 -->
    <section class="slide active" data-steps="3">
      <div class="slide-kicker">01 / THE ZIMBABWEAN REALITY (0:00 – 0:45)</div>
      <h1 class="slide-h1">Two Everyday Traps Stealing <span>Money &amp; Health</span> Across Zimbabwe.</h1>
      <p class="slide-lead">Every day from Harare CBD to Gokwe, citizens face an asymmetric trust crisis — and until today, there was no single national verification shield.</p>

      <div class="step-grid-3">
        <div class="s-card reveal-step shown">
          <div class="s-stat" style="color:#fda4af;">Trap #1: Wallet Scams</div>
          <h3>EcoCash &amp; Econet Impersonation</h3>
          <p>Personal `+263` SIMs spoofing `151` Cash-In alerts, fake `$2 Starlink 100GB` phishing links, SIM-swap OTP calls, and disguised `*151*` USSD debit strings draining family savings in seconds.</p>
        </div>
        <div class="s-card reveal-step">
          <div class="s-stat" style="color:#fcd34d;">Trap #2: Counterfeits</div>
          <h3>Fake Drinks, Cosmetics &amp; Meds</h3>
          <p>Saccharin-refilled cordials in recycled bottles, photocopied QR stickers, and illicit bleaching creams printing fake `"MCAZ Approved"` stamps laced with toxic hydroquinone &amp; mercury.</p>
        </div>
        <div class="s-card reveal-step">
          <div class="s-stat" style="color:var(--accent-emerald);">The Gap: Silence</div>
          <h3>Fragmented, Post-Damage Reporting</h3>
          <p>Victims suffer quietly on WhatsApp groups while `Econet Fraud Ops`, `CPC`, `MCAZ`, `SAZ`, and legitimate Zimbabwean brands only learn about syndicates weeks too late.</p>
        </div>
      </div>
    </section>

    <!-- SLIDE 2 -->
    <section class="slide" data-steps="3">
      <div class="slide-kicker">02 / WHY GLOBAL APPS FAIL ZIMBABWE (0:45 – 1:35)</div>
      <h1 class="slide-h1">Meet <span>EXORNET</span> — Built for Local Reality, Zero-Data Reach.</h1>
      <p class="slide-lead">Google Safe Browsing and Truecaller don't understand ChiShona social engineering, Mbare batch codes, or `$10` rural feature phones. Exornet does.</p>

      <div class="step-grid-3">
        <div class="s-card reveal-step shown">
          <div class="card-tag">OMNI-CHANNEL INCLUSION</div>
          <h3>Web + WhatsApp + `*151*9#` USSD</h3>
          <p>Instant verification whether a citizen is on fiber in Borrowdale, a WhatsApp social bundle in Chitungwiza, or dialing `*151*9#` with zero data in rural Masvingo.</p>
        </div>
        <div class="s-card reveal-step">
          <div class="card-tag">DUAL-DOMAIN INTELLIGENCE</div>
          <h3>One Habit for Scams &amp; Products</h3>
          <p><em>"Not sure if an SMS is real? Check Exornet. Not sure if the drink or lotion you bought is genuine? Check Exornet."</em> One memorable national reflex.</p>
        </div>
        <div class="s-card reveal-step">
          <div class="card-tag">TRILINGUAL &amp; SOVEREIGN</div>
          <h3>English, ChiShona &amp; IsiNdebele</h3>
          <p>Powered by Cassava AI `CAIMEx` sovereign routing so warnings land clearly in the citizen's home language while keeping Zimbabwean telemetry inside sovereign guardrails.</p>
        </div>
      </div>
    </section>

    <!-- SLIDE 3 -->
    <section class="slide" data-steps="2">
      <div class="slide-kicker">03 / 4-GATE SOVEREIGN ARCHITECTURE (1:35 – 2:35)</div>
      <h1 class="slide-h1">Deterministic Math First. <span>CAIMEx Sovereign AI</span> Second.</h1>

      <div class="step-grid-2" style="align-items:center;">
        <div>
          <canvas id="immuneCanvas" width="620" height="270"></canvas>
          <div style="display:flex;gap:0.5rem;margin-top:0.65rem;flex-wrap:wrap;">
            <button type="button" class="hud-btn primary" onclick="spawnThreat('scam')">⚡ Simulate Phishing Burst</button>
            <button type="button" class="hud-btn" onclick="spawnThreat('clone')">🧬 Simulate Cloned QR Roll</button>
            <button type="button" class="hud-btn" onclick="spawnThreat('clean')">✅ Simulate Genuine Scan</button>
          </div>
        </div>

        <div style="display:grid;gap:0.75rem;">
          <div class="s-card reveal-step shown" style="padding:1rem 1.2rem;">
            <h3>Gate 0 (CDPA Privacy) → Gate 1 (Deterministic Rules)</h3>
            <p>Scrubs EcoCash PINs, National IDs &amp; balances <strong>on-edge</strong> (`<2ms`). Runs GS1 Modulo-10 barcode math, factory batch regex, multi-city hologram velocity, and `151`/`114` sender spoof checks — saving ~68% AI tokens.</p>
          </div>
          <div class="s-card reveal-step" style="padding:1rem 1.2rem;">
            <h3>Gate 2 (`CAIMEx`) → Gate 3 (Anti-Sabotage Radar)</h3>
            <p>Cassava AI `CAIMEx` synthesizes nuanced Shona/Ndebele/English advice. Gate 3 logarithmic multi-reporter clustering blocks malicious rival shop defamation while auto-routing verified surges (`≥75`) to `CPC`, `MCAZ` &amp; `Econet`.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- SLIDE 4 -->
    <section class="slide" data-steps="3">
      <div class="slide-kicker">04 / LIVE PROOF ON STAGE (2:35 – 3:25)</div>
      <h1 class="slide-h1">Three Live Verifications. <span>Zero Mockups.</span></h1>
      <p class="slide-lead">Every gate is running live right now in pure server-side PHP + SQLite WAL + `CAIMEx` sovereign routing.</p>

      <div class="step-grid-3">
        <div class="s-card reveal-step shown">
          <div class="card-tag">DEMO 1 • SCAM SHIELD</div>
          <h3>PIN Redacted + Phishing Caught</h3>
          <p>Paste a fake `$2 Starlink` SMS containing a real 4-digit EcoCash PIN. Watch Gate 0 redact `[REDACTED-PIN]` before AI and flag `econet-starlink-zw.xyz` (`Risk 99/99`).</p>
        </div>
        <div class="s-card reveal-step">
          <div class="card-tag">DEMO 2 • ANTI-CLONE VELOCITY</div>
          <h3>Photocopied Hologram Caught</h3>
          <p>Scan `EXR-MZ-998877` — a genuine code photocopied onto fake bottles across Harare, Chitungwiza, Bulawayo &amp; Mutare. Exornet catches the impossible geo-velocity instantly.</p>
        </div>
        <div class="s-card reveal-step">
          <div class="card-tag">DEMO 3 • *151*9# USSD</div>
          <h3>Zero-Rated Rural Inclusion</h3>
          <p>Dial `*151*9# → 2 → MZ-FAKE-882` on the feature-phone dialer and inspect a seized Mbare counterfeit cordial lot in under 3 seconds with zero internet data.</p>
        </div>
      </div>
      <div style="margin-top:1.3rem;">
        <a href="/" class="hud-btn primary" style="font-size:0.9rem;padding:0.7rem 1.4rem;">🚀 Switch to Live Shield Console →</a>
      </div>
    </section>

    <!-- SLIDE 5 -->
    <section class="slide" data-steps="3">
      <div class="slide-kicker">05 / COMMERCIAL SCALE &amp; ECONET SYNERGY (3:25 – 4:00)</div>
      <h1 class="slide-h1">100% Free for Citizens. <span>Self-Sustaining B2B Engine.</span></h1>
      <p class="slide-lead">We never charge a citizen to check if their medicine or EcoCash SMS is safe. Businesses pay because counterfeits and fraud cost them millions.</p>

      <div class="step-grid-3">
        <div class="s-card reveal-step shown">
          <div class="s-stat" style="color:var(--accent-emerald);">$450/mo + $0.0025</div>
          <h3>FMCG Brand Shield SaaS</h3>
          <p>Schweppes, Delta, Dairibord, NatPharm &amp; cosmetic distributors enroll batch grammars &amp; serialized QR rolls, receiving live township counterfeit heatmaps.</p>
        </div>
        <div class="s-card reveal-step">
          <div class="s-stat" style="color:var(--accent-cyan);">Day-1 Econet Fit</div>
          <h3>EcoCash + `*151*9#` + `CAIMEx`</h3>
          <p>Cuts EcoCash fraud-desk call volume, turns `*151*9#` into a daily trust utility, and showcases Cassava AI `CAIMEx` protecting millions of Zimbabweans.</p>
        </div>
        <div class="s-card reveal-step">
          <div class="s-stat" style="color:var(--accent-violet);">National Standard</div>
          <h3>Bringing Quality Back</h3>
          <p>Clean-room IP ready for immediate pilot with `Econet`, `CPC`, `MCAZ`, and `SAZ` — restoring consumer confidence across Zimbabwe one scan at a time.</p>
        </div>
      </div>
    </section>
  </main>

  <footer class="deck-footer">
    <div>KEYS: [SPACE / →] NEXT STEP • [←] PREV • [F] FULLSCREEN • [T] PAUSE TIMER • [R] RESET</div>
    <div class="progress-dots" id="dotsWrap"></div>
    <div id="slideCounter">SLIDE 1 / 5</div>
  </footer>

  <script src="/assets/teqmaster.js"></script>
  <script>
    const slides = Array.from(document.querySelectorAll('.slide'));
    let curSlide = 0;
    let curSub = 1;
    let elapsed = 0;
    let timerRunning = true;

    const dotsWrap = document.getElementById('dotsWrap');
    slides.forEach((_, i) => {
      const d = document.createElement('div');
      d.className = 'dot' + (i === 0 ? ' active' : '');
      d.onclick = () => goSlide(i, 99);
      dotsWrap.appendChild(d);
    });

    function syncDeck() {
      slides.forEach((s, i) => {
        s.classList.toggle('active', i === curSlide);
        if (i === curSlide) {
          const steps = s.querySelectorAll('.reveal-step');
          steps.forEach((st, idx) => st.classList.toggle('shown', idx < curSub));
        }
      });
      Array.from(dotsWrap.children).forEach((d, i) => d.classList.toggle('active', i === curSlide));
      document.getElementById('slideCounter').textContent = `SLIDE ${curSlide + 1} / ${slides.length}`;
    }

    function goSlide(idx, sub = 1) {
      curSlide = Math.max(0, Math.min(slides.length - 1, idx));
      const total = slides[curSlide].querySelectorAll('.reveal-step').length || 1;
      curSub = Math.max(1, Math.min(total, sub));
      syncDeck();
    }

    function nextStep() {
      const total = slides[curSlide].querySelectorAll('.reveal-step').length || 1;
      if (curSub < total) { curSub++; syncDeck(); }
      else if (curSlide < slides.length - 1) { goSlide(curSlide + 1, 1); }
    }

    function prevStep() {
      if (curSub > 1) { curSub--; syncDeck(); }
      else if (curSlide > 0) { goSlide(curSlide - 1, 99); }
    }

    function fmtTime(s) {
      return String(Math.floor(s / 60)).padStart(2, '0') + ':' + String(s % 60).padStart(2, '0');
    }

    setInterval(() => {
      if (!timerRunning) return;
      elapsed++;
      const el = document.getElementById('stageTimer');
      el.textContent = `⏱ ${fmtTime(elapsed)} / 04:00`;
      el.className = 'hud-timer' + (elapsed > 240 ? ' over' : (elapsed >= 195 ? ' warn' : ''));
    }, 1000);

    function toggleTimer() { timerRunning = !timerRunning; }
    function toggleFs() {
      if (!document.fullscreenElement) document.documentElement.requestFullscreen?.();
      else document.exitFullscreen?.();
    }

    document.addEventListener('keydown', e => {
      if (['Space', 'ArrowRight', 'Enter'].includes(e.code)) { e.preventDefault(); nextStep(); }
      else if (e.code === 'ArrowLeft') { e.preventDefault(); prevStep(); }
      else if (e.key === 'f' || e.key === 'F') toggleFs();
      else if (e.key === 't' || e.key === 'T') toggleTimer();
      else if (e.key === 'r' || e.key === 'R') { elapsed = 0; goSlide(0, 1); }
    });

    // Live HTML5 Canvas Immune System Simulation on Slide 3
    const ic = document.getElementById('immuneCanvas');
    const ictx = ic.getContext('2d');
    const nodes = [
      { x: 75,  y: 135, lbl: 'CITIZEN', sub: 'SMS / QR / *151*9#', col: '#94a3b8' },
      { x: 215, y: 135, lbl: 'GATE 0+1', sub: 'PII + GS1 + Rules', col: '#10b981' },
      { x: 375, y: 82,  lbl: 'GATE 2', sub: 'CAIMEx AI', col: '#06b6d4' },
      { x: 375, y: 192, lbl: 'GATE 3', sub: 'Crowd Cluster', col: '#a78bfa' },
      { x: 540, y: 135, lbl: 'SHIELD', sub: 'CPC / MCAZ / 151', col: '#10b981' }
    ];
    let pulses = [];
    function spawnThreat(kind) {
      const col = kind === 'scam' ? '#f43f5e' : (kind === 'clone' ? '#f59e0b' : '#10b981');
      for (let i = 0; i < 4; i++) {
        pulses.push({ t: -i * 0.16, kind, col, upper: i % 2 === 0 });
      }
    }
    spawnThreat('scam');

    function drawImmune() {
      ictx.clearRect(0, 0, ic.width, ic.height);
      const edges = [[0,1],[1,2],[1,3],[2,4],[3,4]];
      ictx.strokeStyle = 'rgba(148,163,184,0.22)';
      ictx.lineWidth = 2;
      edges.forEach(([a,b]) => {
        ictx.beginPath(); ictx.moveTo(nodes[a].x, nodes[a].y); ictx.lineTo(nodes[b].x, nodes[b].y); ictx.stroke();
      });

      pulses.forEach(p => {
        p.t += 0.009;
        if (p.t < 0 || p.t > 1) return;
        const mid = p.upper ? nodes[2] : nodes[3];
        let x, y;
        if (p.t < 0.33) {
          const k = p.t / 0.33;
          x = nodes[0].x + (nodes[1].x - nodes[0].x) * k;
          y = nodes[0].y + (nodes[1].y - nodes[0].y) * k;
        } else if (p.t < 0.68) {
          const k = (p.t - 0.33) / 0.35;
          x = nodes[1].x + (mid.x - nodes[1].x) * k;
          y = nodes[1].y + (mid.y - nodes[1].y) * k;
        } else {
          const k = (p.t - 0.68) / 0.32;
          x = mid.x + (nodes[4].x - mid.x) * k;
          y = mid.y + (nodes[4].y - mid.y) * k;
        }
        ictx.beginPath();
        ictx.fillStyle = p.col;
        ictx.shadowBlur = 12; ictx.shadowColor = p.col;
        ictx.arc(x, y, 5.5, 0, Math.PI * 2);
        ictx.fill();
        ictx.shadowBlur = 0;
      });
      pulses = pulses.filter(p => p.t <= 1.05);
      if (Math.random() < 0.025 && pulses.length < 10) spawnThreat(Math.random() < 0.5 ? 'scam' : 'clean');

      nodes.forEach(n => {
        ictx.beginPath();
        ictx.fillStyle = '#071022';
        ictx.strokeStyle = n.col;
        ictx.lineWidth = 2.2;
        ictx.arc(n.x, n.y, 28, 0, Math.PI * 2);
        ictx.fill(); ictx.stroke();
        ictx.fillStyle = '#f8fafc';
        ictx.font = '700 10px "JetBrains Mono", monospace';
        ictx.textAlign = 'center';
        ictx.fillText(n.lbl, n.x, n.y + 3);
        ictx.fillStyle = '#94a3b8';
        ictx.font = '500 9.5px "Inter", sans-serif';
        ictx.fillText(n.sub, n.x, n.y + 44);
      });
      requestAnimationFrame(drawImmune);
    }
    drawImmune();
  </script>
</body>
</html>
