<?php
/**
 * _view_deck.php — Clean, Breathable 5-Slide Public Presentation Deck.
 * Desktop keyboard + Mobile touch friendly. Public-safe (no private strategy exposed).
 */
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EXORNET — Slide Deck</title>
  <link rel="icon" type="image/svg+xml" href="/assets/logo.svg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500;600&family=Outfit:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/exornet.css">
  <style>
    body { display: flex; flex-direction: column; min-height: 100vh; }
    .deck-main {
      flex: 1; display: flex; align-items: center; justify-content: center;
      padding: clamp(1.8rem, 5vw, 3.5rem) clamp(1.1rem, 4vw, 2rem);
    }
    .slide { display: none; width: 100%; max-width: 960px; animation: fadeSlide 0.3s var(--ease) both; }
    .slide.active { display: block; }
    @keyframes fadeSlide {
      from { opacity: 0; transform: translateY(10px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    .slide-h1 {
      font-family: var(--font-display); font-size: clamp(1.9rem, 4.4vw, 3rem);
      font-weight: 700; line-height: 1.15; letter-spacing: -0.02em; margin-bottom: 0.9rem;
    }
    .slide-h1 span { color: var(--accent); }
    .slide-lead { font-size: clamp(1rem, 1.7vw, 1.12rem); color: var(--text-2); max-width: 720px; margin-bottom: 2rem; }
    .s-grid-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1.1rem; }
    .s-grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1.25rem; align-items: center; }
    .s-box {
      padding: 1.5rem; border-radius: var(--radius); background: var(--surface); border: 1px solid var(--border);
    }
    .s-box h3 { font-family: var(--font-display); font-size: 1.12rem; margin-bottom: 0.45rem; }
    .s-box p { font-size: 0.9rem; color: var(--text-2); line-height: 1.6; }
    .s-stat { font-family: var(--font-mono); font-size: 1.5rem; font-weight: 700; color: var(--accent); margin-bottom: 0.35rem; }
    #flowCanvas {
      width: 100%; height: 240px; border-radius: var(--radius);
      background: var(--bg-subtle); border: 1px solid var(--border); display: block;
    }
    .deck-bar {
      position: sticky; bottom: 0; border-top: 1px solid var(--border);
      background: rgba(6, 10, 20, 0.9); backdrop-filter: blur(12px); padding: 0.85rem 0;
    }
    [data-theme="light"] .deck-bar { background: rgba(248, 250, 252, 0.92); }
    .deck-controls { display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; }
    .dots { display: flex; gap: 0.4rem; align-items: center; }
    .dot { width: 22px; height: 5px; border-radius: 99px; background: var(--border-strong); cursor: pointer; transition: all 0.2s ease; }
    .dot.active { width: 40px; background: var(--accent); }
    .timer-pill {
      font-family: var(--font-mono); font-size: 0.78rem; padding: 0.38rem 0.75rem;
      border-radius: 8px; border: 1px solid var(--border); color: var(--text-2); cursor: pointer;
    }
    @media (max-width: 820px) {
      .s-grid-3, .s-grid-2 { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
  <header class="site-header">
    <div class="wrap nav-bar">
      <a href="/?nosplash=1" class="brand-lockup">
        <img src="/assets/logo.svg" alt="EXORNET" width="28" height="28">
        <span>EXORNET</span>
      </a>

      <nav class="nav-links" aria-label="Deck Navigation">
        <a href="/demo" class="nav-item" data-i18n="nav_demo">Live Demo</a>
        <a href="/video" class="nav-item" data-i18n="nav_video">Video</a>
        <a href="/deck" class="nav-item active" data-i18n="nav_deck">Slide Deck</a>
        <a href="/?nosplash=1#team" class="nav-item" data-i18n="nav_team">Team</a>
        <a href="https://github.com/theteqmaster-cyber/exornet" target="_blank" rel="noopener noreferrer" class="nav-item">GitHub ↗</a>
      </nav>

      <div class="nav-right">
        <div id="langPickerMount"></div>
        <span id="deckTimer" class="timer-pill" onclick="toggleTimer()" title="Click to pause or resume">00:00 / 04:00</span>
        <button id="themeToggleBtn" class="icon-btn" aria-label="Toggle theme">
          <svg class="sun-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
          <svg class="moon-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
        </button>
      </div>
    </div>
  </header>

  <main class="deck-main">
    <!-- SLIDE 1 -->
    <section class="slide active">
      <div class="eyebrow">01 / THE PROBLEM</div>
      <h1 class="slide-h1">Two everyday risks costing Zimbabweans <span>money and health</span>.</h1>
      <p class="slide-lead">Citizens lose savings to mobile-wallet social engineering and face dangerous counterfeit drinks, cosmetics, and medicines on everyday shelves.</p>
      <div class="s-grid-3">
        <div class="s-box">
          <div class="s-stat">Wallet Scams</div>
          <h3>Spoofed EcoCash &amp; Econet Alerts</h3>
          <p>Personal numbers impersonating official shortcodes, fake cheap-data promos, and disguised <code>*151*</code> debit codes trick victims in seconds.</p>
        </div>
        <div class="s-box">
          <div class="s-stat">$1.2B / yr</div>
          <h3>Counterfeit Goods Flood</h3>
          <p>Refilled beverages, photocopied QR stickers, and illicit cosmetics carrying banned ingredients harm consumers before crackdowns arrive.</p>
        </div>
        <div class="s-box">
          <div class="s-stat">Zero Tools</div>
          <h3>Built Elsewhere, Not Here</h3>
          <p>Global apps miss ChiShona/IsiNdebele scripts, local batch formats, and citizens on basic phones without mobile data.</p>
        </div>
      </div>
    </section>

    <!-- SLIDE 2 -->
    <section class="slide">
      <div class="eyebrow">02 / THE SOLUTION</div>
      <h1 class="slide-h1">One habit for every consumer: <span>Check Exornet.</span></h1>
      <p class="slide-lead">A clean, conversational web &amp; mobile web app built today—with an honest roadmap to reach zero-data feature phones next.</p>
      <div class="s-grid-3">
        <div class="s-box">
          <div class="eyebrow">BUILT TODAY</div>
          <h3>Conversational Web App</h3>
          <p>Paste a message, send a product code, or attach a screenshot/photo and get a color-coded likelihood index in seconds.</p>
        </div>
        <div class="s-box">
          <div class="eyebrow">INCLUSIVE BY DESIGN</div>
          <h3>All 16 Official Languages</h3>
          <p>Supports every constitutional language of Zimbabwe—from Shona, Ndebele, Tonga &amp; Venda to Kalanga, Shangani &amp; Sign Language Visual Mode.</p>
        </div>
        <div class="s-box">
          <div class="eyebrow">FUTURE ROADMAP</div>
          <h3>WhatsApp Bot &amp; Zero-Data USSD</h3>
          <p>Next phase expands the same backend into a +263 WhatsApp bot and a zero-rated USSD menu for rural feature phones.</p>
        </div>
      </div>
    </section>

    <!-- SLIDE 3 -->
    <section class="slide">
      <div class="eyebrow">03 / HOW IT WORKS</div>
      <h1 class="slide-h1">Deterministic checks first. <span>CAIMEx AI</span> second.</h1>
      <div class="s-grid-2">
        <div>
          <canvas id="flowCanvas" width="520" height="240"></canvas>
          <div style="display:flex;gap:0.5rem;margin-top:0.75rem;flex-wrap:wrap;">
            <button type="button" class="chip" onclick="pulse('scam')">Simulate Scam Alert</button>
            <button type="button" class="chip" onclick="pulse('clean')">Simulate Genuine Scan</button>
          </div>
        </div>
        <div style="display:grid;gap:0.9rem;">
          <div class="s-box" style="padding:1.2rem;">
            <h3>1. Privacy &amp; Instant Math (&lt;15ms)</h3>
            <p>Scrubs PINs and IDs on-edge before AI. Verifies official shortcodes, GS1 EAN-13 checksums, factory lot rules, and cross-city QR clone velocity.</p>
          </div>
          <div class="s-box" style="padding:1.2rem;">
            <h3>2. Sovereign CAIMEx Guidance</h3>
            <p>Routes scrubbed context to Cassava AI <strong>CAIMEx</strong> for fast trilingual safety guidance, with built-in offline resilience.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- SLIDE 4 -->
    <section class="slide">
      <div class="eyebrow">04 / LIVE PROOF</div>
      <h1 class="slide-h1">Working end-to-end <span>right now</span>.</h1>
      <p class="slide-lead">Try our live web app immediately—simple chat flow, color-coded likelihood index, zero heavy forms.</p>
      <div class="s-grid-3" style="margin-bottom:1.75rem;">
        <div class="s-box">
          <div class="eyebrow">DEMO 01</div>
          <h3>Message &amp; Screenshot Check</h3>
          <p>Hides sensitive PINs on-edge and scores suspicious EcoCash promos or spoofed senders on a 5-color risk index.</p>
        </div>
        <div class="s-box">
          <div class="eyebrow">DEMO 02</div>
          <h3>Product &amp; Cloned QR Check</h3>
          <p>Extracts barcodes, batch codes, prices, and unit serials from natural chat to flag counterfeits and banned chemicals.</p>
        </div>
        <div class="s-box">
          <div class="eyebrow">DEMO 03</div>
          <h3>16-Language Zero-Burn AI</h3>
          <p>Deterministic math runs first with SQLite caching—delivering instant guidance across all 16 official Zimbabwean languages.</p>
        </div>
      </div>
      <a href="/demo" class="btn btn-primary">Launch Live Demo →</a>
    </section>

    <!-- SLIDE 5 -->
    <section class="slide">
      <div class="eyebrow">05 / IMPACT &amp; TEAM</div>
      <h1 class="slide-h1">Free for citizens. <span>Backed by quality brands.</span></h1>
      <p class="slide-lead">Everyday Zimbabweans always verify for free, while local FMCG brands and telecom partners fund serialized protection and real-time fraud intelligence.</p>
      <div class="team-grid">
        <div class="team-card lead">
          <div class="avatar">MN</div>
          <div class="team-name">Mphathisi Ndlovu</div>
          <span class="team-role">Team Leader</span>
        </div>
        <div class="team-card">
          <div class="avatar">VM</div>
          <div class="team-name">Vongai Mukwakwambi</div>
          <span class="team-role">Team Member</span>
        </div>
        <div class="team-card">
          <div class="avatar">SK</div>
          <div class="team-name">Siyabonga Khumalo</div>
          <span class="team-role">Team Member</span>
        </div>
        <div class="team-card">
          <div class="avatar">DN</div>
          <div class="team-name">Denise Ncube</div>
          <span class="team-role">Team Member</span>
        </div>
      </div>
    </section>
  </main>

  <div class="deck-bar">
    <div class="wrap deck-controls">
      <button type="button" class="btn" onclick="move(-1)">← Prev</button>
      <div style="display:flex;align-items:center;gap:0.85rem;">
        <div class="dots" id="dots"></div>
        <span id="slideNum" style="font-family:var(--font-mono);font-size:0.76rem;color:var(--text-3);">1 / 5</span>
      </div>
      <button type="button" class="btn btn-primary" onclick="move(1)">Next →</button>
    </div>
  </div>

  <script src="/assets/exornet_i18n.js"></script>
  <script src="/assets/exornet.js"></script>
  <script>
    const slides = Array.from(document.querySelectorAll('.slide'));
    let idx = 0, sec = 0, running = true;

    const dots = document.getElementById('dots');
    slides.forEach((_, i) => {
      const d = document.createElement('div');
      d.className = 'dot' + (i === 0 ? ' active' : '');
      d.onclick = () => go(i);
      dots.appendChild(d);
    });

    function go(n) {
      idx = Math.max(0, Math.min(slides.length - 1, n));
      slides.forEach((s, i) => s.classList.toggle('active', i === idx));
      Array.from(dots.children).forEach((d, i) => d.classList.toggle('active', i === idx));
      document.getElementById('slideNum').textContent = `${idx + 1} / ${slides.length}`;
    }

    function move(delta) { go(idx + delta); }

    document.addEventListener('keydown', e => {
      if (['ArrowRight', 'Space'].includes(e.code)) { e.preventDefault(); move(1); }
      else if (e.code === 'ArrowLeft') { e.preventDefault(); move(-1); }
      else if (e.key === 'f' || e.key === 'F') {
        if (!document.fullscreenElement) document.documentElement.requestFullscreen?.();
        else document.exitFullscreen?.();
      }
    });

    function toggleTimer() { running = !running; }
    setInterval(() => {
      if (!running) return;
      sec++;
      const m = String(Math.floor(sec / 60)).padStart(2, '0');
      const s = String(sec % 60).padStart(2, '0');
      document.getElementById('deckTimer').textContent = `${m}:${s} / 04:00`;
    }, 1000);

    // Minimalist Flow Canvas on Slide 3
    const cv = document.getElementById('flowCanvas');
    const ctx = cv.getContext('2d');
    const pts = [
      { x: 70,  y: 120, t: 'CITIZEN', s: 'Web App Chat' },
      { x: 200, y: 120, t: 'GATE 0–1', s: 'Privacy + Math' },
      { x: 335, y: 120, t: 'CAIMEx', s: 'Cached AI' },
      { x: 455, y: 120, t: 'INDEX', s: 'Color Score' }
    ];
    let signals = [];
    function pulse(kind) {
      signals.push({ p: 0, col: kind === 'scam' ? '#f43f5e' : '#10b981' });
    }
    pulse('clean');

    function renderFlow() {
      ctx.clearRect(0, 0, cv.width, cv.height);
      ctx.strokeStyle = 'rgba(148,163,184,0.22)';
      ctx.lineWidth = 1.6;
      ctx.beginPath();
      ctx.moveTo(pts[0].x, pts[0].y);
      ctx.lineTo(pts[3].x, pts[3].y);
      ctx.stroke();

      signals.forEach(sig => {
        sig.p += 0.008;
        const x = pts[0].x + (pts[3].x - pts[0].x) * sig.p;
        ctx.beginPath();
        ctx.fillStyle = sig.col;
        ctx.arc(x, 120, 5, 0, Math.PI * 2);
        ctx.fill();
      });
      signals = signals.filter(s => s.p <= 1);
      if (Math.random() < 0.015 && signals.length < 4) pulse(Math.random() < 0.5 ? 'scam' : 'clean');

      pts.forEach(n => {
        ctx.beginPath();
        ctx.fillStyle = '#0b1120';
        ctx.strokeStyle = '#10b981';
        ctx.lineWidth = 1.8;
        ctx.arc(n.x, n.y, 26, 0, Math.PI * 2);
        ctx.fill(); ctx.stroke();
        ctx.fillStyle = '#f8fafc';
        ctx.font = '600 9.5px "JetBrains Mono", monospace';
        ctx.textAlign = 'center';
        ctx.fillText(n.t, n.x, n.y + 3);
        ctx.fillStyle = '#94a3b8';
        ctx.font = '400 9.5px "Inter", sans-serif';
        ctx.fillText(n.s, n.x, n.y + 44);
      });
      requestAnimationFrame(renderFlow);
    }
    renderFlow();
  </script>
</body>
</html>
