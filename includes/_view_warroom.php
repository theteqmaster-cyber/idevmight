<?php
/**
 * _view_warroom.php — Protected Team War-Room Dossier, Rubric Simulator & 12-Trap Playbook.
 * Strictly guarded server-side by _guard.php (wish2026).
 */
require_once __DIR__ . '/_guard.php';
exr_require_private_auth();
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>EXORNET WAR-ROOM — Econet E-Novate 2026 Master Research &amp; Strategy</title>
  <meta name="robots" content="noindex, nofollow" />
  <link rel="icon" type="image/svg+xml" href="/assets/logo.svg" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;600;700&family=Outfit:wght@500;600;700;800;900&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="/assets/exornet.css" />
  <style>
    :root {
      --card-bg: var(--surface);
      --card-border: var(--border);
      --text-primary: var(--text);
      --text-secondary: var(--text-2);
      --text-muted: var(--text-3);
      --accent-emerald: var(--accent);
      --accent-cyan: #06b6d4;
      --accent-amber: var(--amber);
    }
    .war-top {
      position: sticky; top: 0; z-index: 60; padding: 0.85rem 1.75rem;
      background: rgba(3, 6, 17, 0.86); border-bottom: 1px solid var(--card-border);
      backdrop-filter: blur(14px); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;
    }
    .war-shell {
      position: relative; z-index: 2; display: grid; grid-template-columns: 270px minmax(0, 1fr); min-height: calc(100vh - 66px);
    }
    .sidebar {
      position: sticky; top: 66px; height: calc(100vh - 66px); overflow-y: auto;
      padding: 20px 16px; background: rgba(5, 9, 20, 0.88); border-right: 1px solid var(--card-border);
      display: flex; flex-direction: column; gap: 16px;
    }
    .countdown-box {
      padding: 12px 14px; border-radius: 12px; background: rgba(16, 185, 129, 0.09); border: 1px solid rgba(16, 185, 129, 0.34);
    }
    .cd-label { font-family: var(--font-mono); font-size: 0.66rem; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; color: var(--accent-emerald); }
    .cd-clock { font-family: var(--font-mono); font-size: 1.02rem; font-weight: 700; color: var(--text-primary); margin-top: 4px; }
    .cd-sub { font-size: 0.72rem; color: var(--text-secondary); margin-top: 2px; }

    .sec-nav { display: flex; flex-direction: column; gap: 4px; }
    .sec-link {
      display: flex; align-items: center; gap: 9px; padding: 8px 10px; border-radius: 9px;
      color: var(--text-secondary); text-decoration: none; font-size: 0.8rem; font-weight: 600; border: 1px solid transparent;
    }
    .sec-link:hover, .sec-link.active {
      background: rgba(16, 185, 129, 0.11); color: var(--text-primary); border-color: rgba(16, 185, 129, 0.32);
    }
    .sec-num { font-family: var(--font-mono); font-size: 0.68rem; color: var(--accent-cyan); background: rgba(6,182,212,0.12); padding: 2px 6px; border-radius: 5px; }

    .main-content { padding: 28px clamp(18px, 3.5vw, 46px) 80px; max-width: 1180px; }
    .hero-banner {
      padding: 28px 30px; border-radius: 18px; background: var(--card-bg);
      border: 1px solid rgba(16, 185, 129, 0.32); backdrop-filter: blur(16px); margin-bottom: 26px;
    }
    .badge-row { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 12px; }
    .pill {
      display: inline-flex; align-items: center; padding: 4px 10px; border-radius: 999px;
      font-family: var(--font-mono); font-size: 0.68rem; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase;
    }
    .pill.cyan { background: rgba(6, 182, 212, 0.14); color: #67e8f9; border: 1px solid rgba(6, 182, 212, 0.35); }
    .pill.emerald { background: rgba(16, 185, 129, 0.14); color: #6ee7b7; border: 1px solid rgba(16, 185, 129, 0.35); }
    .pill.amber { background: rgba(245, 158, 11, 0.14); color: #fcd34d; border: 1px solid rgba(245, 158, 11, 0.35); }
    .pill.rose { background: rgba(244, 63, 94, 0.14); color: #fda4af; border: 1px solid rgba(244, 63, 94, 0.35); }
    .pill.violet { background: rgba(167, 139, 250, 0.14); color: #c4b5fd; border: 1px solid rgba(167, 139, 250, 0.35); }

    .hero-banner h1 { font-size: clamp(1.75rem, 3.2vw, 2.55rem); font-weight: 800; line-height: 1.12; margin-bottom: 10px; }
    .grad { background: linear-gradient(95deg, #ffffff 0%, #10b981 52%, #06b6d4 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    .hero-lead { font-size: 0.96rem; color: var(--text-secondary); max-width: 880px; }
    .kpi-strip { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 12px; margin-top: 20px; }
    .kpi-card { padding: 13px 15px; border-radius: 12px; background: rgba(255,255,255,0.035); border: 1px solid var(--card-border); }
    .kpi-val { font-family: var(--font-mono); font-size: 1.4rem; font-weight: 700; }
    .kpi-lbl { font-size: 0.72rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase; margin-top: 3px; }

    .doc-section {
      margin-bottom: 26px; padding: 24px 26px; border-radius: 16px;
      background: var(--card-bg); border: 1px solid var(--card-border); backdrop-filter: blur(14px);
    }
    .sec-eyebrow { font-family: var(--font-mono); font-size: 0.72rem; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; color: var(--accent-cyan); margin-bottom: 4px; }
    .sec-title { font-size: 1.38rem; font-weight: 800; margin-bottom: 8px; }
    .sec-desc { color: var(--text-secondary); font-size: 0.9rem; margin-bottom: 16px; }

    .grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
    .grid-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; }
    .arch-flow { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; margin: 14px 0; }
    .info-card, .arch-step { padding: 16px 18px; border-radius: 13px; background: rgba(255,255,255,0.03); border: 1px solid var(--card-border); }
    .info-card h3 { font-size: 0.98rem; font-weight: 700; margin-bottom: 8px; display: flex; align-items: center; justify-content: space-between; gap: 8px; }
    .info-card p, .info-card li, .arch-step p { font-size: 0.85rem; color: var(--text-secondary); }
    .info-card ul { padding-left: 17px; display: flex; flex-direction: column; gap: 6px; margin-top: 8px; }
    .arch-gate { font-family: var(--font-mono); font-size: 0.68rem; font-weight: 700; color: var(--accent-emerald); text-transform: uppercase; margin-bottom: 5px; }
    .arch-step h4 { font-size: 0.92rem; font-weight: 700; margin-bottom: 5px; }

    .callout { margin-top: 14px; padding: 14px 16px; border-radius: 12px; border-left: 4px solid var(--accent-cyan); background: rgba(6, 182, 212, 0.08); font-size: 0.86rem; color: var(--text-secondary); }
    .callout.warn { border-left-color: var(--accent-amber); background: rgba(245, 158, 11, 0.09); }
    .callout.success { border-left-color: var(--accent-emerald); background: rgba(16, 185, 129, 0.09); }

    .table-wrap { overflow-x: auto; border-radius: 12px; border: 1px solid var(--card-border); margin-top: 10px; }
    table { width: 100%; border-collapse: collapse; font-size: 0.83rem; }
    th, td { padding: 11px 13px; text-align: left; border-bottom: 1px solid var(--card-border); vertical-align: top; }
    th { background: rgba(255,255,255,0.04); font-family: var(--font-mono); font-size: 0.7rem; text-transform: uppercase; color: var(--accent-cyan); }

    .rubric-row { display: grid; grid-template-columns: 240px 1fr 68px; align-items: center; gap: 14px; padding: 11px 14px; border-radius: 10px; background: rgba(255,255,255,0.03); border: 1px solid var(--card-border); margin-bottom: 8px; }
    .rubric-row input[type="range"] { width: 100%; accent-color: var(--accent-emerald); cursor: pointer; }
    .rubric-score-badge { font-family: var(--font-mono); font-weight: 700; text-align: right; color: var(--accent-emerald); }

    .checklist { display: flex; flex-direction: column; gap: 8px; }
    .check-item { display: flex; align-items: flex-start; gap: 11px; padding: 11px 14px; border-radius: 11px; background: rgba(255,255,255,0.03); border: 1px solid var(--card-border); cursor: pointer; }
    .check-item.done { background: rgba(16, 185, 129, 0.09); border-color: rgba(16, 185, 129, 0.35); }
    .check-item input { margin-top: 4px; width: 16px; height: 16px; accent-color: var(--accent-emerald); }
    .check-item span { font-size: 0.85rem; color: var(--text-secondary); }
    .check-item.done span { color: var(--text-primary); }
    code.inline { font-family: var(--font-mono); font-size: 0.78rem; padding: 2px 6px; border-radius: 5px; background: rgba(255,255,255,0.08); color: #67e8f9; }

    @media (max-width: 960px) {
      .war-shell { grid-template-columns: 1fr; }
      .sidebar { position: relative; top: 0; height: auto; border-right: none; border-bottom: 1px solid var(--card-border); }
      .grid-2, .grid-3, .arch-flow, .rubric-row { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
  <canvas id="particleCanvas" aria-hidden="true"></canvas>
  <div class="cyber-glow-aura" aria-hidden="true"></div>

  <header class="war-top">
    <a href="/" class="portal-brand">
      <img src="/assets/logo.svg" alt="Exornet Logo" class="brand-logo-img" />
      <span class="brand-title">EXORNET</span>
    </a>
    <div class="nav-links">
      <a href="/?nosplash=1" class="nav-item">Hub</a>
      <a href="/demo" class="nav-item">Live Demo</a>
      <a href="/deck" class="nav-item">Slide Deck</a>
      <a href="/warroom" class="nav-item active">War-Room</a>
    </div>
    <div class="nav-right">
      <button id="themeToggleBtn" class="icon-btn" aria-label="Toggle Theme">
        <svg class="sun-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
        <svg class="moon-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
      </button>
      <a href="/?logout=1" class="nav-item" style="color:#fda4af;font-family:var(--font-mono);font-size:0.78rem;">Lock</a>
    </div>
  </header>

  <div class="war-shell">
    <aside class="sidebar">
      <div class="countdown-box">
        <div class="cd-label">HICC Rainbow Towers Finals</div>
        <div class="cd-clock" id="hiccCountdown">Calculating...</div>
        <div class="cd-sub">8–9 Dec 2026 • Harare HICC</div>
      </div>

      <nav class="sec-nav">
        <a href="#sec-mission" class="sec-link active"><span class="sec-num">01</span>Mission &amp; Vision</a>
        <a href="#sec-drive" class="sec-link"><span class="sec-num">02</span>Drive Audit &amp; Past Wins</a>
        <a href="#sec-enovate" class="sec-link"><span class="sec-num">03</span>E-Novate Big Picture</a>
        <a href="#sec-tools" class="sec-link"><span class="sec-num">04</span>CAIMEx, Discord &amp; Devpost</a>
        <a href="#sec-zimtruth" class="sec-link"><span class="sec-num">05</span>Zim Scam &amp; Fake Crisis</a>
        <a href="#sec-rubric" class="sec-link"><span class="sec-num">06</span>Judging Rubric Matrix</a>
        <a href="#sec-traps" class="sec-link"><span class="sec-num">07</span>12 Traps &amp; Defenses</a>
        <a href="#sec-arch" class="sec-link"><span class="sec-num">08</span>Pure-PHP Gateway &amp; Arch</a>
        <a href="#sec-pitch" class="sec-link"><span class="sec-num">09</span>ZimKnows Pitch Playbook</a>
        <a href="#sec-checklist" class="sec-link"><span class="sec-num">10</span>Submission Checklist</a>
      </nav>
    </aside>

    <main class="main-content">
      <header class="hero-banner" id="sec-mission">
        <div class="badge-row">
          <span class="pill cyan">Econet E-Novate Hackathon 2026</span>
          <span class="pill emerald">$45,000 Prize Pool ($5k × 3/Track)</span>
          <span class="pill violet">Powered by CAIMEx Sovereign AI</span>
          <span class="pill rose">idevmight.mphathisi.com Server-Side Vault</span>
        </div>
        <h1><span class="grad">EXORNET</span> — Master Hackathon Intelligence &amp; Team Playbook</h1>
        <p class="hero-lead">
          <strong>Want to check if an EcoCash/Econet message, link, or caller is a scam? Use Exornet. Want to check if the drink, cosmetic, or medicine you bought is genuine or fake? Use Exornet.</strong>
          Protected outside by a pure server-side PHP Gateway decoy so rival teams cannot scrape our pitch before stage time.
        </p>

        <div class="kpi-strip">
          <div class="kpi-card"><div class="kpi-val" style="color:#fda4af">$1.2B / yr</div><div class="kpi-lbl">Zim Lost to Counterfeit Goods</div></div>
          <div class="kpi-card"><div class="kpi-val" style="color:#fcd34d">1,800+</div><div class="kpi-lbl">CPC Prosecutions (2025–26)</div></div>
          <div class="kpi-card"><div class="kpi-val" style="color:var(--accent-cyan)">$45,000</div><div class="kpi-lbl">E-Novate Cash Pool (9 Winners)</div></div>
          <div class="kpi-card"><div class="kpi-val" style="color:var(--accent-emerald)">&lt; 1.0s</div><div class="kpi-lbl">4-Gate Scam &amp; Product Verdict</div></div>
        </div>
      </header>

      <section class="doc-section" id="sec-drive">
        <div class="sec-eyebrow">02 • Forensic Local Drive Audit</div>
        <h2 class="sec-title">Battle-Tested Patterns Inherited From Our Past National Finalist Codebases</h2>
        <div class="table-wrap">
          <table>
            <thead>
              <tr><th>Prior Project</th><th>Verified Achievement</th><th>Winning Pattern Applied in Exornet</th><th>Trap Neutralized</th></tr>
            </thead>
            <tbody>
              <tr>
                <td><strong>eyeC</strong> (BancABC 2026)</td>
                <td>National Final Top 10 (`9/9` automated checks).</td>
                <td>Deterministic Gate 1 math + Top-3 explainable forensic reasons before AI synthesis + automated `verify_exornet.py`.</td>
                <td>Black-box LLM scores that judges distrust in financial/safety workflows.</td>
              </tr>
              <tr>
                <td><strong>ZimKnows &amp; slidedeckzimknows</strong> (ZMC–NUST)</td>
                <td>4:00 HUD Canvas deck + trilingual EN/SN/ND triage.</td>
                <td>Gate 0 CDPA PII redaction, Gate 3 logarithmic anti-sabotage credibility math, and 5-slide `/deck` with live Canvas simulation.</td>
                <td>Death-by-PowerPoint slides, venue Wi-Fi outages, and rival tuck-shop false reporting.</td>
              </tr>
              <tr>
                <td><strong>TracePunch Sentinel v4</strong></td>
                <td>Supply-chain batch provenance &amp; QR tracking.</td>
                <td>GS1 Modulo-10 barcode verification + factory batch regex + multi-city QR Scan-Velocity clone detection.</td>
                <td>Photocopied hologram stickers and offline rural markets.</td>
              </tr>
              <tr>
                <td><strong>Teqmaster &amp; Gateway (`ci_guard.php`)</strong></td>
                <td>Production `mphathisi.com` Cyber-Abyss ecosystem.</td>
                <td>Pure server-side PHP `wish2026` HMAC cookie firewall + Teqmaster emerald/cyan particle aesthetics on `idevmight.mphathisi.com`.</td>
                <td>Client-side CSS hiding where rivals inspect HTML source and copy the pitch.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>

      <section class="doc-section" id="sec-enovate">
        <div class="sec-eyebrow">03 • Challenge Intelligence</div>
        <h2 class="sec-title">Econet E-Novate Expo &amp; Hackathon 2026 — Big Picture</h2>
        <div class="grid-3">
          <div class="info-card">
            <h3>2025 → 2026 Evolution <span class="pill cyan">Shift</span></h3>
            <ul>
              <li><strong>2025:</strong> Focused on EcoCash wallet &amp; Akello integrations.</li>
              <li><strong>2026:</strong> Elevates to <strong>Sovereign Applied AI via CAIMEx</strong> while solving Econet's frontline subscriber trust &amp; national digital transformation challenges.</li>
            </ul>
          </div>
          <div class="info-card">
            <h3>$45,000 Cash Pool <span class="pill emerald">Stakes</span></h3>
            <ul>
              <li><strong>3 Tracks:</strong> High School, Tertiary, and SMEs/Startups.</li>
              <li><strong>9 Winners:</strong> 3 winners per track × <strong>$5,000 USD cash each</strong>.</li>
              <li><strong>Finals Venue:</strong> HICC Rainbow Towers, Harare (8–9 Dec 2026).</li>
            </ul>
          </div>
          <div class="info-card">
            <h3>Clean-Room IP Protection <span class="pill amber">Legal</span></h3>
            <ul>
              <li>Devpost IP rules grant Econet rights over hackathon submissions.</li>
              <li>Isolating Exornet strictly inside `exornet` &amp; `idevmight` keeps 100% of `Zwanane`, `Okum`, and `eyeC` completely untouched.</li>
            </ul>
          </div>
        </div>
      </section>

      <section class="doc-section" id="sec-tools">
        <div class="sec-eyebrow">04 • Official Toolchain Decoded ("Use The Tools")</div>
        <h2 class="sec-title">CAIMEx ("Camex"), Discord &amp; Devpost</h2>
        <div class="grid-3">
          <div class="info-card">
            <h3>1. CAIMEx (`cassava.ai`) <span class="pill violet">Core KPI</span></h3>
            <p><strong>Cassava AI Multi-Model Exchange</strong> — Econet/Cassava's OpenAI-compatible sovereign AI gateway.</p>
            <ul>
              <li>Exornet routes fast checks to `cassava/llama-3.1-8b-instruct` and high-risk forensics (`risk ≥ 50`) to `cassava/nemotron-70b-instruct`.</li>
              <li>Automatic offline-resilient hybrid failsafe guarantees `<15ms` responses even if HICC Wi-Fi drops mid-pitch.</li>
            </ul>
          </div>
          <div class="info-card">
            <h3>2. Discord <span class="pill cyan">Mentor Ops</span></h3>
            <ul>
              <li>Grab pinned `CAIMEX_BASE_URL` &amp; `CAIMEX_API_KEY` tokens and pitch-slot updates.</li>
              <li>Ask 1 sharp technical question to Cassava AI mentors about Shona/Ndebele model routing so they remember Exornet before judging.</li>
              <li>Never post `.env` keys or unlock passwords in public channels.</li>
            </ul>
          </div>
          <div class="info-card">
            <h3>3. Devpost <span class="pill emerald">Audit Gate</span></h3>
            <ul>
              <li>Save the draft submission at least 6 hours before deadline with all 2–5 teammates attached.</li>
              <li>Upload a crisp 2.5-minute video showing Scam Shield, Cloned QR Velocity, and `*151*9#` USSD live.</li>
              <li>Tag `CAIMEx`, `PHP`, `SQLite`, `EcoCash Shield`, and `USSD` in <em>Built With</em>.</li>
            </ul>
          </div>
        </div>
      </section>

      <section class="doc-section" id="sec-zimtruth">
        <div class="sec-eyebrow">05 • Verified Zimbabwe Ground Truth</div>
        <h2 class="sec-title">Local Facts Judges Immediately Recognize</h2>
        <div class="grid-2">
          <div class="info-card">
            <h3>EcoCash &amp; Econet Social-Engineering Wave <span class="pill rose">Scam Shield</span></h3>
            <ul>
              <li>ZRP Comm. Paul Nyathi &amp; Econet confirmed wallets aren't "hacked" — syndicates (like the Chitungwiza cyber-fraud ring) use fake `$2 Starlink` links, personal `+263` Cash-In SMS spoofing, and disguised `*151*` USSD debit strings.</li>
              <li>Exornet catches shortcode vs personal SIM spoofing (`151`/`114` vs `+26377...`) and Shona/Ndebele PIN harvesting instantly.</li>
            </ul>
          </div>
          <div class="info-card">
            <h3>$1.2B Counterfeit Drinks &amp; Cosmetics Crisis <span class="pill amber">Quality Shield</span></h3>
            <ul>
              <li>1,800+ CPC prosecutions across Harare, Mbare, Chitungwiza &amp; Bulawayo; MCAZ warnings over illicit hydroquinone/mercury creams printing fake `"MCAZ Approved"` stickers.</li>
              <li>Exornet verifies <strong>both</strong> existing retail EAN-13 barcodes/lot codes AND serialized unit QR stickers (catching cloned rolls via geo-velocity).</li>
            </ul>
          </div>
        </div>
      </section>

      <section class="doc-section" id="sec-rubric">
        <div class="sec-eyebrow">06 • Judging Rubric Simulator</div>
        <h2 class="sec-title">E-Novate Championship Readiness Scorer</h2>
        <div id="rubricContainer">
          <div class="rubric-row"><div><strong>1. Problem Understanding (20%)</strong></div><input type="range" min="0" max="20" value="19" data-rubric /><div class="rubric-score-badge"><span>19</span> / 20</div></div>
          <div class="rubric-row"><div><strong>2. Technical Execution &amp; CAIMEx (25%)</strong></div><input type="range" min="0" max="25" value="24" data-rubric /><div class="rubric-score-badge"><span>24</span> / 25</div></div>
          <div class="rubric-row"><div><strong>3. Innovation &amp; Originality (15%)</strong></div><input type="range" min="0" max="15" value="14" data-rubric /><div class="rubric-score-badge"><span>14</span> / 15</div></div>
          <div class="rubric-row"><div><strong>4. Feasibility &amp; B2B Sustainability (15%)</strong></div><input type="range" min="0" max="15" value="14" data-rubric /><div class="rubric-score-badge"><span>14</span> / 15</div></div>
          <div class="rubric-row"><div><strong>5. Inclusive UX — USSD &amp; Trilingual (10%)</strong></div><input type="range" min="0" max="10" value="10" data-rubric /><div class="rubric-score-badge"><span>10</span> / 10</div></div>
          <div class="rubric-row"><div><strong>6. National Impact &amp; Stage Pitch (15%)</strong></div><input type="range" min="0" max="15" value="15" data-rubric /><div class="rubric-score-badge"><span>15</span> / 15</div></div>
        </div>
        <div class="callout success" style="display:flex;justify-content:space-between;align-items:center;">
          <strong>Projected E-Novate Scorecard Readiness:</strong>
          <span style="font-family:var(--font-mono);font-size:1.3rem;font-weight:700;color:var(--accent-emerald)" id="rubricTotal">96 / 100</span>
        </div>
      </section>

      <section class="doc-section" id="sec-traps">
        <div class="sec-eyebrow">07 • 12 Fatal Traps Neutralized</div>
        <h2 class="sec-title">How Exornet Survives Every Judge Q&amp;A Grill</h2>
        <div class="table-wrap">
          <table>
            <thead><tr><th>#</th><th>Trap</th><th>Exornet Counter-Measure</th></tr></thead>
            <tbody>
              <tr><td>01</td><td>Ignoring CAIMEx</td><td>Native OpenAI-compatible `CAIMEx` PHP curl router + token optimization counter.</td></tr>
              <tr><td>02</td><td>HICC Wi-Fi Failure</td><td>SQLite WAL + deterministic Gate 1 + instant trilingual offline failsafe.</td></tr>
              <tr><td>03</td><td>Smartphone-Only Exclusion</td><td>Live stateful `*151*9#` USSD dialer + `+263` WhatsApp forward-to-verify bot.</td></tr>
              <tr><td>04</td><td>No Revenue Model</td><td>Free for citizens; B2B Brand Shield SaaS (`$450/mo + $0.0025/QR`) + Telecom Fraud API.</td></tr>
              <tr><td>05</td><td>Rival Tuck-Shop Sabotage</td><td>Gate 3 logarithmic multi-reporter &amp; multi-location credibility threshold (`≥75`).</td></tr>
              <tr><td>06</td><td>Defamation Risk</td><td>RegTech risk tiers (`VERIFIED_AUTHENTIC`, `UNVERIFIED_CAUTION`, `COUNTERFEIT_OR_UNSAFE`).</td></tr>
              <tr><td>07</td><td>Photocopied QR Stickers</td><td>Multi-city `serial_scans` velocity tracker flags `EXR-MZ-998877` as cloned.</td></tr>
              <tr><td>08</td><td>Pitch Theft Before Finals</td><td>Pure server-side PHP `_guard.php` decoy on `idevmight.mphathisi.com` (`wish2026`).</td></tr>
              <tr><td>09</td><td>CDPA Privacy Breach</td><td>Gate 0 scrubs EcoCash PINs/IDs/balances on-edge &amp; salts SHA-256 reporter hashes.</td></tr>
              <tr><td>10</td><td>Empty Cold-Start DB</td><td>Auto-seeded with 6 real Zim SKUs, 4 recalled lots, 6 threat indicators &amp; 1-click Reset.</td></tr>
              <tr><td>11</td><td>Overrunning 4:00 Pitch</td><td>Built-in `/deck` `04:00` countdown HUD + keyboard step choreography.</td></tr>
              <tr><td>12</td><td>Judge Typing Friction</td><td>1-click daily HMAC `?qpass=` QR link lets judges unlock without typing passwords.</td></tr>
            </tbody>
          </table>
        </div>
      </section>

      <section class="doc-section" id="sec-arch">
        <div class="sec-eyebrow">08 • Pure Server-Side PHP Architecture</div>
        <h2 class="sec-title">Unified `exornet` &amp; `idevmight.mphathisi.com` Stack</h2>
        <div class="arch-flow">
          <div class="arch-step"><div class="arch-gate">Firewall • _guard.php</div><h4>Server-Side Decoy</h4><p>Unauthenticated requests receive ONLY the clean Teqmaster EXORNET decoy HTML. HMAC-SHA256 `HttpOnly` cookie works seamlessly on stateless Vercel PHP &amp; local CLI.</p></div>
          <div class="arch-step"><div class="arch-gate">Gate 0+1 • _engine.php</div><h4>Deterministic Forensics</h4><p>CDPA PII redaction, `+263` shortcode spoof rules, GS1 EAN-13 checksums, batch regexes, MCAZ chemical bans &amp; QR velocity math.</p></div>
          <div class="arch-step"><div class="arch-gate">Gate 2 • CAIMEx</div><h4>Sovereign AI Router</h4><p>Routes scrubbed context to Cassava AI `CAIMEx` models and returns English, ChiShona, and IsiNdebele citizen guidance.</p></div>
          <div class="arch-step"><div class="arch-gate">Gate 3 • SQLite WAL</div><h4>National Radar</h4><p>Persists checks, USSD sessions &amp; anti-sabotage citizen clusters locally (`data/exornet.sqlite`) or `/tmp` on Vercel serverless.</p></div>
        </div>
      </section>

      <section class="doc-section" id="sec-pitch">
        <div class="sec-eyebrow">09 • 4-Minute Rainbow Towers Stage Choreography</div>
        <h2 class="sec-title">Who Says What &amp; When</h2>
        <div class="callout">
          <strong>0:00–0:45 (Hook):</strong> Open `/deck` Slide 1–2 — EcoCash SMS heists + Mbare counterfeit Mazoe/MCAZ creams.<br />
          <strong>0:45–1:40 (Architecture):</strong> `/deck` Slide 3 — Trigger the live Canvas Immune System burst (`Gate 0 → CAIMEx → CPC/Econet`).<br />
          <strong>1:40–3:15 (Live Proof):</strong> Click <em>Switch to Live Shield Console</em> (`/`) — run Preset 1 (Starlink PIN scrubbed + blocked), Product Preset 3 (`EXR-MZ-998877` cloned across 5 cities), and USSD `*151*9#` Fake Mazoe check.<br />
          <strong>3:15–4:00 (Close):</strong> Return to `/deck` Slide 5 — 100% free for citizens, B2B Brand Shield ARR, day-1 Econet + CAIMEx synergy.
        </div>
      </section>

      <section class="doc-section" id="sec-checklist">
        <div class="sec-eyebrow">10 • Execution Tracker</div>
        <h2 class="sec-title">Pre-Stage Checklist</h2>
        <div class="checklist" id="warChecklist">
          <label class="check-item"><input type="checkbox" data-chk="c1" checked /><span><strong>1. Master Research &amp; War-Room Dossier Complete</strong></span></label>
          <label class="check-item"><input type="checkbox" data-chk="c2" checked /><span><strong>2. Pure Server-Side PHP Gateway Decoy (`wish2026`) + Teqmaster Cyber-Abyss UI Live</strong></span></label>
          <label class="check-item"><input type="checkbox" data-chk="c3" checked /><span><strong>3. 4-Gate Scam + Product + Cloned QR Velocity Engine + SQLite Seeded</strong></span></label>
          <label class="check-item"><input type="checkbox" data-chk="c4" checked /><span><strong>4. Zero-Data `*151*9#` USSD &amp; `+263` WhatsApp Trilingual Simulators Ready</strong></span></label>
          <label class="check-item"><input type="checkbox" data-chk="c5" checked /><span><strong>5. 5-Slide Interactive Finals Deck (`/deck`) With `04:00` Timer &amp; Canvas Simulation</strong></span></label>
          <label class="check-item"><input type="checkbox" data-chk="c6" checked /><span><strong>6. Synced Across `/Desktop/exornet` &amp; `/Desktop/idevmight` + Automated Security/API Tests Passing</strong></span></label>
          <label class="check-item"><input type="checkbox" data-chk="c7" /><span><strong>7. Add Live Discord `CAIMEX_API_KEY` Env Var, Push to Deploy &amp; Submit 2.5-Min Video on Devpost</strong></span></label>
        </div>
      </section>
    </main>
  </div>

  <script src="/assets/exornet.js"></script>
  <script>
    (function () {
      const target = new Date("2026-12-08T08:00:00+02:00").getTime();
      const cdEl = document.getElementById("hiccCountdown");
      function tick() {
        const diff = target - Date.now();
        if (diff <= 0) { cdEl.textContent = "FINALS LIVE @ HICC"; return; }
        const d = Math.floor(diff / 86400000), h = Math.floor((diff % 86400000) / 3600000),
              m = Math.floor((diff % 3600000) / 60000), s = Math.floor((diff % 60000) / 1000);
        cdEl.textContent = `${d}d ${String(h).padStart(2,"0")}h ${String(m).padStart(2,"0")}m ${String(s).padStart(2,"0")}s`;
      }
      tick(); setInterval(tick, 1000);

      const sliders = document.querySelectorAll("[data-rubric]");
      const totalEl = document.getElementById("rubricTotal");
      function calc() {
        let sum = 0;
        sliders.forEach(sl => {
          const v = Number(sl.value); sum += v;
          sl.parentElement.querySelector(".rubric-score-badge span").textContent = v;
        });
        totalEl.textContent = `${sum} / 100`;
      }
      sliders.forEach(sl => sl.addEventListener("input", calc));
      calc();

      const KEY = "exornet_vault_warroom_v2";
      let saved = {};
      try { saved = JSON.parse(localStorage.getItem(KEY) || "{}"); } catch (e) {}
      document.querySelectorAll("[data-chk]").forEach(box => {
        const k = box.dataset.chk;
        if (k in saved) box.checked = !!saved[k];
        box.closest(".check-item").classList.toggle("done", box.checked);
        box.addEventListener("change", () => {
          saved[k] = box.checked;
          box.closest(".check-item").classList.toggle("done", box.checked);
          try { localStorage.setItem(KEY, JSON.stringify(saved)); } catch (e) {}
        });
      });
    })();
  </script>
</body>
</html>
