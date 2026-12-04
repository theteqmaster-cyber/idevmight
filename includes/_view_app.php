<?php
/**
 * _view_app.php — Unlocked Server-Side Exornet Command & Verification Platform.
 * Strictly guarded by _guard.php (wish2026 server-side cookie check).
 */
require_once __DIR__ . '/_guard.php';
$qrShareUrl = '/?qpass=' . exr_qr_token_today();
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EXORNET — National Consumer Trust &amp; Quality Shield</title>
  <meta name="robots" content="noindex, nofollow">
  <link rel="icon" type="image/svg+xml" href="/assets/logo.svg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/teqmaster.css">
  <style>
    .vault-shell { padding: 1.5rem 0 3.5rem; flex: 1; }
    .vault-banner {
      display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;
      padding: 1.35rem 1.6rem; margin-bottom: 1.35rem;
      background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--card-radius);
      backdrop-filter: blur(var(--card-blur));
    }
    .vault-banner-left h1 {
      font-size: clamp(1.35rem, 2.6vw, 1.85rem); font-weight: 700; letter-spacing: 0.03em;
      display: flex; align-items: center; gap: 0.65rem; flex-wrap: wrap;
    }
    .vault-pill {
      font-family: var(--font-mono); font-size: 0.7rem; font-weight: 700; letter-spacing: 0.1em;
      padding: 0.25rem 0.65rem; border-radius: 999px;
      background: rgba(16, 185, 129, 0.12); border: 1px solid rgba(16, 185, 129, 0.35); color: var(--accent-emerald);
    }
    .vault-sub { color: var(--text-secondary); font-size: 0.9rem; margin-top: 0.25rem; }
    .vault-actions { display: flex; align-items: center; gap: 0.6rem; flex-wrap: wrap; }

    .btn-cyber {
      font-family: var(--font-mono); font-size: 0.76rem; font-weight: 600; letter-spacing: 0.06em;
      padding: 0.55rem 0.95rem; border-radius: 9px; cursor: pointer; text-decoration: none;
      border: 1px solid var(--card-border); background: rgba(255,255,255,0.04); color: var(--text-primary);
      transition: var(--transition-smooth); display: inline-flex; align-items: center; gap: 0.4rem;
    }
    .btn-cyber:hover { border-color: var(--accent-emerald); color: var(--accent-emerald); transform: translateY(-1px); }
    .btn-cyber.primary {
      background: linear-gradient(135deg, var(--accent-emerald), var(--accent-cyan));
      color: #030611; border: none; font-weight: 700;
    }
    .btn-cyber.primary:hover { color: #030611; box-shadow: 0 8px 22px rgba(16,185,129,0.32); }
    .btn-cyber.danger:hover { border-color: var(--accent-rose); color: var(--accent-rose); }

    .kpi-grid {
      display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-bottom: 1.4rem;
    }
    .kpi-card {
      background: var(--card-bg); border: 1px solid var(--card-border); border-radius: 12px;
      padding: 1.05rem 1.2rem; backdrop-filter: blur(12px);
    }
    .kpi-label { font-family: var(--font-mono); font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--text-muted); }
    .kpi-val { font-size: 1.65rem; font-weight: 700; color: var(--accent-emerald); margin: 0.2rem 0 0.1rem; font-family: var(--font-mono); }
    .kpi-meta { font-size: 0.76rem; color: var(--text-secondary); }

    .tab-bar {
      display: flex; gap: 0.55rem; flex-wrap: wrap; margin-bottom: 1.35rem;
      padding: 0.45rem; background: var(--card-bg); border: 1px solid var(--card-border); border-radius: 12px;
    }
    .tab-btn {
      flex: 1; min-width: 175px; padding: 0.72rem 1rem; border-radius: 9px; border: 1px solid transparent;
      background: transparent; color: var(--text-secondary); font-family: var(--font-main);
      font-size: 0.88rem; font-weight: 600; cursor: pointer; transition: var(--transition-smooth);
      display: flex; align-items: center; justify-content: center; gap: 0.45rem;
    }
    .tab-btn:hover { color: var(--text-primary); background: rgba(255,255,255,0.03); }
    .tab-btn.active {
      background: rgba(16, 185, 129, 0.13); border-color: rgba(16, 185, 129, 0.42);
      color: var(--accent-emerald); box-shadow: 0 0 18px rgba(16,185,129,0.12);
    }

    .tab-pane { display: none; animation: pageFadeIn 0.22s ease forwards; }
    .tab-pane.active { display: block; }

    .split-grid { display: grid; grid-template-columns: 1.08fr 0.92fr; gap: 1.25rem; align-items: start; }
    .panel {
      background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--card-radius);
      padding: 1.45rem; backdrop-filter: blur(var(--card-blur));
    }
    .panel-tag { font-family: var(--font-mono); font-size: 0.68rem; letter-spacing: 0.1em; color: var(--accent-cyan); text-transform: uppercase; margin-bottom: 0.3rem; }
    .panel h2 { font-size: 1.18rem; font-weight: 700; margin-bottom: 0.35rem; }
    .panel-desc { font-size: 0.85rem; color: var(--text-secondary); margin-bottom: 1rem; }

    .preset-strip { display: flex; flex-wrap: wrap; gap: 0.45rem; margin-bottom: 1rem; }
    .chip {
      font-family: var(--font-mono); font-size: 0.71rem; padding: 0.38rem 0.68rem; border-radius: 8px;
      border: 1px solid var(--card-border); background: rgba(255,255,255,0.03); color: var(--text-secondary);
      cursor: pointer; transition: all 0.2s ease;
    }
    .chip:hover { border-color: var(--accent-cyan); color: var(--accent-cyan); background: rgba(6,182,212,0.08); }

    .field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 0.8rem; margin-bottom: 0.85rem; }
    .field { margin-bottom: 0.85rem; }
    .field label { display: block; font-family: var(--font-mono); font-size: 0.72rem; color: var(--text-secondary); margin-bottom: 0.35rem; letter-spacing: 0.04em; }
    .input, .select, .textarea {
      width: 100%; padding: 0.7rem 0.85rem; border-radius: 9px;
      background: rgba(2, 6, 18, 0.55); border: 1px solid var(--card-border);
      color: var(--text-primary); font-family: var(--font-main); font-size: 0.9rem; outline: none;
      transition: border-color 0.2s ease;
    }
    [data-theme="light"] .input, [data-theme="light"] .select, [data-theme="light"] .textarea {
      background: rgba(255, 255, 255, 0.9);
    }
    .input:focus, .select:focus, .textarea:focus { border-color: var(--accent-emerald); }
    .textarea { min-height: 102px; resize: vertical; font-family: var(--font-mono); font-size: 0.82rem; }

    .verdict-box {
      border-radius: 12px; padding: 1.25rem; border: 1px solid var(--card-border);
      background: rgba(3, 8, 20, 0.5);
    }
    [data-theme="light"] .verdict-box { background: rgba(241, 245, 249, 0.85); }
    .verdict-box.high { border-color: rgba(244, 63, 94, 0.55); box-shadow: inset 0 0 28px rgba(244, 63, 94, 0.08); }
    .verdict-box.mid  { border-color: rgba(245, 158, 11, 0.55); box-shadow: inset 0 0 28px rgba(245, 158, 11, 0.08); }
    .verdict-box.low  { border-color: rgba(16, 185, 129, 0.55); box-shadow: inset 0 0 28px rgba(16, 185, 129, 0.08); }

    .verdict-head { display: flex; justify-content: space-between; align-items: center; gap: 0.8rem; margin-bottom: 0.85rem; flex-wrap: wrap; }
    .verdict-badge { font-family: var(--font-mono); font-size: 0.78rem; font-weight: 700; padding: 0.35rem 0.7rem; border-radius: 7px; letter-spacing: 0.05em; }
    .verdict-box.high .verdict-badge { background: rgba(244,63,94,0.18); color: #fda4af; border: 1px solid rgba(244,63,94,0.4); }
    .verdict-box.mid  .verdict-badge { background: rgba(245,158,11,0.18); color: #fcd34d; border: 1px solid rgba(245,158,11,0.4); }
    .verdict-box.low  .verdict-badge { background: rgba(16,185,129,0.18); color: #6ee7b7; border: 1px solid rgba(16,185,129,0.4); }

    .score-ring { font-family: var(--font-mono); font-size: 1.35rem; font-weight: 700; }
    .reason-list { list-style: none; margin: 0.75rem 0; display: grid; gap: 0.45rem; }
    .reason-list li { font-size: 0.85rem; color: var(--text-primary); padding-left: 1.15rem; position: relative; }
    .reason-list li::before { content: '▸'; position: absolute; left: 0; color: var(--accent-cyan); font-weight: 700; }

    .flag-wrap { display: flex; flex-wrap: wrap; gap: 0.35rem; margin: 0.6rem 0; }
    .flag-pill { font-family: var(--font-mono); font-size: 0.66rem; padding: 0.2rem 0.5rem; border-radius: 5px; background: rgba(255,255,255,0.06); color: var(--text-secondary); }

    .caimex-card {
      margin-top: 0.95rem; padding: 0.9rem 1rem; border-radius: 10px;
      background: rgba(6, 182, 212, 0.07); border: 1px solid rgba(6, 182, 212, 0.26);
    }
    .caimex-head { display: flex; justify-content: space-between; align-items: center; font-family: var(--font-mono); font-size: 0.68rem; color: var(--accent-cyan); margin-bottom: 0.4rem; flex-wrap: wrap; gap: 0.4rem; }
    .caimex-body { font-size: 0.86rem; color: var(--text-primary); line-height: 1.55; }

    /* USSD Feature Phone & WhatsApp Simulators */
    .phone-frame {
      max-width: 340px; margin: 0 auto; background: #070b14; border: 2px solid rgba(148,163,184,0.24);
      border-radius: 24px; padding: 1.1rem; box-shadow: 0 18px 40px rgba(0,0,0,0.45);
    }
    .ussd-lcd {
      background: #0a1f17; border: 1px solid rgba(16,185,129,0.4); border-radius: 10px;
      padding: 0.95rem; min-height: 185px; font-family: var(--font-mono); font-size: 0.78rem;
      color: #a7f3d0; white-space: pre-wrap; line-height: 1.5; margin-bottom: 0.8rem;
    }
    .wa-log {
      background: rgba(2, 8, 20, 0.65); border: 1px solid var(--card-border); border-radius: 12px;
      padding: 0.95rem; height: 270px; overflow-y: auto; display: flex; flex-direction: column; gap: 0.65rem; margin-bottom: 0.8rem;
    }
    .wa-msg { max-width: 86%; padding: 0.65rem 0.85rem; border-radius: 11px; font-size: 0.82rem; white-space: pre-wrap; line-height: 1.45; }
    .wa-msg.user { align-self: flex-end; background: rgba(16,185,129,0.2); border: 1px solid rgba(16,185,129,0.35); }
    .wa-msg.bot  { align-self: flex-start; background: rgba(15,23,42,0.9); border: 1px solid var(--card-border); color: #e2e8f0; }

    .data-table { width: 100%; border-collapse: collapse; font-size: 0.8rem; }
    .data-table th, .data-table td { padding: 0.62rem 0.65rem; text-align: left; border-bottom: 1px solid var(--card-border); }
    .data-table th { font-family: var(--font-mono); font-size: 0.68rem; text-transform: uppercase; color: var(--text-muted); }
    .data-table tr:hover td { background: rgba(16,185,129,0.04); cursor: pointer; }

    .qr-drawer {
      display: none; margin-bottom: 1.2rem; padding: 1rem 1.25rem; border-radius: 12px;
      background: rgba(16,185,129,0.08); border: 1px solid rgba(16,185,129,0.35);
      align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.8rem;
    }
    .qr-drawer.open { display: flex; }

    @media (max-width: 920px) {
      .kpi-grid { grid-template-columns: repeat(2, 1fr); }
      .split-grid, .field-row { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
  <canvas id="particleCanvas" aria-hidden="true"></canvas>
  <div class="cyber-glow-aura" aria-hidden="true"></div>

  <div class="site-container">
    <header class="portal-header">
      <nav class="portal-nav" aria-label="Exornet Vault Navigation">
        <a href="/" class="portal-brand">
          <img src="/assets/logo.svg" alt="Exornet Logo" class="brand-logo-img">
          <span class="brand-title">EXORNET</span>
        </a>

        <div class="portal-nav-links">
          <a href="/" class="nav-link active">Shield Console</a>
          <a href="/deck" class="nav-link">Finals Pitch Deck</a>
          <a href="/warroom" class="nav-link">War-Room Dossier</a>
        </div>

        <div class="portal-nav-actions">
          <button type="button" class="btn-cyber" onclick="document.getElementById('qrDrawer').classList.toggle('open')" title="Instant Team & Judge Pass">⚡ Pass Link</button>
          <button type="button" class="btn-cyber" id="resetDemoBtn" title="Reset Seeded Zimbabwe Demo Data">↺ Reset</button>
          <button id="themeToggleBtn" class="theme-toggle-btn" aria-label="Toggle Theme" title="Toggle Light/Dark">
            <svg class="theme-icon sun-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
            <svg class="theme-icon moon-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
          </button>
          <a href="/?logout=1" class="btn-cyber danger" title="Lock back to public EXORNET decoy">🔒 Lock</a>
        </div>
      </nav>
    </header>

    <main class="vault-shell">
      <div id="qrDrawer" class="qr-drawer">
        <div>
          <div style="font-family:var(--font-mono);font-size:0.74rem;color:var(--accent-emerald);font-weight:700;">INSTANT TEAM &amp; JUDGE CLEARANCE URL (ROTATES DAILY AT UTC MIDNIGHT)</div>
          <div style="font-size:0.84rem;color:var(--text-secondary);">Share or encode as a QR code on stage so judges unlock without typing the password: <code id="qrUrlText" style="color:var(--text-primary);font-family:var(--font-mono);"><?= htmlspecialchars($qrShareUrl, ENT_QUOTES, 'UTF-8') ?></code></div>
        </div>
        <button type="button" class="btn-cyber primary" onclick="copyPassLink()">Copy Full Link</button>
      </div>

      <section class="vault-banner">
        <div class="vault-banner-left">
          <h1>
            <span>Bringing Quality &amp; Trust Back to Zimbabwe</span>
            <span class="vault-pill">4-GATE SOVEREIGN ENGINE</span>
          </h1>
          <p class="vault-sub">Verify suspicious EcoCash/Econet messages, inspect drinks, cosmetics &amp; medicines against counterfeits, and crowd-map national threats in real time.</p>
        </div>
        <div class="vault-actions">
          <a href="/deck" class="btn-cyber primary">▶ Launch 4-Min Stage Deck</a>
          <a href="/warroom" class="btn-cyber">📋 E-Novate War-Room</a>
        </div>
      </section>

      <section class="kpi-grid" aria-label="National Telemetry">
        <div class="kpi-card">
          <div class="kpi-label">Scam Attempts Intercepted</div>
          <div class="kpi-val" id="kpiScams">—</div>
          <div class="kpi-meta">EcoCash, SIM-swap &amp; phishing links</div>
        </div>
        <div class="kpi-card">
          <div class="kpi-label">Counterfeits &amp; Recalls Flagged</div>
          <div class="kpi-val" id="kpiFakes">—</div>
          <div class="kpi-meta">Beverages, cosmetics &amp; medicines</div>
        </div>
        <div class="kpi-card">
          <div class="kpi-label">Enrolled Supply SKUs</div>
          <div class="kpi-val" id="kpiSkus">—</div>
          <div class="kpi-meta">GS1 Modulo-10 + Batch Regex</div>
        </div>
        <div class="kpi-card">
          <div class="kpi-label">Cassava AI CAIMEx Router</div>
          <div class="kpi-val" id="kpiCaimex" style="font-size:1.1rem;padding-top:0.35rem;color:var(--accent-cyan);">READY</div>
          <div class="kpi-meta" id="kpiTokens">Gate 0 CDPA PII Scrubbing Active</div>
        </div>
      </section>

      <div class="tab-bar" role="tablist">
        <button type="button" class="tab-btn active" data-tab="scam">🛡️ 1. Scam &amp; EcoCash Shield</button>
        <button type="button" class="tab-btn" data-tab="product">🧪 2. Drink &amp; Cosmetic Shield</button>
        <button type="button" class="tab-btn" data-tab="ussd">📟 3. *151*9# USSD &amp; WhatsApp</button>
        <button type="button" class="tab-btn" data-tab="radar">📡 4. National Radar &amp; B2B</button>
      </div>

      <!-- TAB 1: SCAM & ECOCASH SHIELD -->
      <section class="tab-pane active" id="pane-scam">
        <div class="split-grid">
          <div class="panel">
            <div class="panel-tag">GATE 0 PRIVACY SCRUBBER + GATE 1A TELECOM FORENSICS</div>
            <h2>Verify SMS, WhatsApp Broadcast, or Caller</h2>
            <p class="panel-desc">Detects personal `+263` SIMs spoofing `151`/`114`, disguised `*151*` USSD debit strings, lookalike domains, and PIN harvesting before routing scrubbed text to CAIMEx.</p>

            <div class="preset-strip">
              <button type="button" class="chip" onclick="loadScamPreset(0)">🚨 Fake Starlink 100GB</button>
              <button type="button" class="chip" onclick="loadScamPreset(1)">💸 Spoofed $85 Cash-In</button>
              <button type="button" class="chip" onclick="loadScamPreset(2)">📲 Shona OTP + *151* Trap</button>
              <button type="button" class="chip" onclick="loadScamPreset(3)">✅ Genuine 151 Receipt</button>
            </div>

            <form id="scamForm" onsubmit="runScamCheck(event)">
              <div class="field-row">
                <div class="field" style="margin-bottom:0">
                  <label for="scamSender">Sender Number / Shortcode</label>
                  <input id="scamSender" class="input" placeholder="e.g. +263779401882 or 151" value="+263779401882">
                </div>
                <div class="field" style="margin-bottom:0">
                  <label for="scamLang">Citizen Guidance Language</label>
                  <select id="scamLang" class="select" onchange="renderLastScamLang()">
                    <option value="en">English (Zimbabwe)</option>
                    <option value="sn">ChiShona</option>
                    <option value="nd">IsiNdebele</option>
                  </select>
                </div>
              </div>
              <div class="field" style="margin-top:0.85rem">
                <label for="scamMsg">Suspicious Message / Call Claim</label>
                <textarea id="scamMsg" class="textarea" required>MAKOROKOTO! Econet Starlink 100GB Promo for USD $2! Claim before midnight at https://econet-starlink-zw.xyz and confirm your EcoCash PIN: 4829 to activate.</textarea>
              </div>
              <div style="display:flex;gap:0.65rem;flex-wrap:wrap;">
                <button type="submit" class="btn-cyber primary" id="scamBtn">Verify Message Now</button>
                <button type="button" class="btn-cyber" onclick="quickReportFromScam()">🚩 Report Sender to National Radar</button>
              </div>
            </form>
          </div>

          <div class="panel">
            <div class="panel-tag">VERIFICATION VERDICT &amp; CDPA AUDIT</div>
            <h2>Forensic Breakdown</h2>
            <div id="scamResult" class="verdict-box">
              <p style="color:var(--text-secondary);font-size:0.88rem;">Select a preset or click <strong>Verify Message Now</strong> to execute Gate 0 PII redaction, Gate 1A sender/domain forensics, and Gate 2 CAIMEx trilingual synthesis.</p>
            </div>
          </div>
        </div>
      </section>

      <!-- TAB 2: PRODUCT & COSMETIC SHIELD -->
      <section class="tab-pane" id="pane-product">
        <div class="split-grid">
          <div class="panel">
            <div class="panel-tag">GATE 1B GS1 MODULO-10 + BATCH REGEX + HOLOGRAM VELOCITY</div>
            <h2>Verify Drink, Cosmetic, Grocery, or Medicine</h2>
            <p class="panel-desc">Catches counterfeit cordials, refilled sodas, photocopied hologram rolls scanned across multiple cities, and toxic hydroquinone/mercury creams with fake `"MCAZ Approved"` stamps.</p>

            <div class="preset-strip">
              <button type="button" class="chip" onclick="loadProdPreset(0)">✅ Genuine Mazoe 2L</button>
              <button type="button" class="chip" onclick="loadProdPreset(1)">🚨 Fake Mbare Lot</button>
              <button type="button" class="chip" onclick="loadProdPreset(2)">🧬 Cloned Hologram Roll</button>
              <button type="button" class="chip" onclick="loadProdPreset(3)">☠️ Toxic MCAZ Bleach Cream</button>
              <button type="button" class="chip" onclick="loadProdPreset(4)">❌ Bad EAN-13 Checksum</button>
            </div>

            <form id="prodForm" onsubmit="runProdCheck(event)">
              <div class="field-row">
                <div class="field" style="margin-bottom:0">
                  <label for="prodBarcode">13-Digit Retail Barcode (EAN-13)</label>
                  <input id="prodBarcode" class="input" placeholder="e.g. 6001106110116" value="6001106110116">
                </div>
                <div class="field" style="margin-bottom:0">
                  <label for="prodBatch">Factory Batch / Lot Code</label>
                  <input id="prodBatch" class="input" placeholder="e.g. MZ26-1104A" value="MZ-FAKE-882">
                </div>
              </div>
              <div class="field-row">
                <div class="field" style="margin-bottom:0">
                  <label for="prodSerial">Unit Hologram / QR Serial (Optional)</label>
                  <input id="prodSerial" class="input" placeholder="e.g. EXR-MZ-100201 or EXR-MZ-998877">
                </div>
                <div class="field" style="margin-bottom:0">
                  <label for="prodPrice">Price Paid (USD) &amp; Category</label>
                  <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.45rem;">
                    <input id="prodPrice" type="number" step="0.05" class="input" placeholder="1.40" value="1.40">
                    <select id="prodCat" class="select">
                      <option value="beverage">Beverage</option>
                      <option value="cosmetic">Cosmetic</option>
                      <option value="medicine">Medicine</option>
                      <option value="grocery">Grocery</option>
                    </select>
                  </div>
                </div>
              </div>
              <div class="field-row">
                <div class="field" style="margin-bottom:0">
                  <label for="prodLoc">Purchase Town / Market</label>
                  <input id="prodLoc" class="input" value="Mbare Musika, Harare">
                </div>
                <div class="field" style="margin-bottom:0">
                  <label for="prodLang">Guidance Language</label>
                  <select id="prodLang" class="select" onchange="renderLastProdLang()">
                    <option value="en">English</option>
                    <option value="sn">ChiShona</option>
                    <option value="nd">IsiNdebele</option>
                  </select>
                </div>
              </div>
              <div class="field" style="margin-top:0.85rem">
                <label for="prodNotes">Packaging / Label / Seal Notes</label>
                <input id="prodNotes" class="input" value="Loose cap glue, bitter saccharin chemical taste" placeholder="e.g. MCAZ Approved sticker, hydroquinone, blurry label">
              </div>
              <button type="submit" class="btn-cyber primary" id="prodBtn">Verify Product Quality</button>
            </form>
          </div>

          <div class="panel">
            <div class="panel-tag">SUPPLY AUTHENTICITY &amp; SCAN-VELOCITY VERDICT</div>
            <h2>Quality &amp; Safety Audit</h2>
            <div id="prodResult" class="verdict-box" style="margin-bottom:1.15rem;">
              <p style="color:var(--text-secondary);font-size:0.88rem;">Click any preset or <strong>Verify Product Quality</strong> to run GS1 Modulo-10 math, batch grammar, MCAZ chemical rules, and multi-city QR clone velocity.</p>
            </div>

            <div class="panel-tag">ENROLLED ZIMBABWE MANUFACTURER REGISTRY (CLICK ROW TO LOAD)</div>
            <div style="overflow-x:auto;">
              <table class="data-table" id="skuTable">
                <thead>
                  <tr><th>Brand / SKU</th><th>EAN-13</th><th>Valid Lot</th><th>Floor</th></tr>
                </thead>
                <tbody></tbody>
              </table>
            </div>
          </div>
        </div>
      </section>

      <!-- TAB 3: ZERO-DATA USSD & WHATSAPP -->
      <section class="tab-pane" id="pane-ussd">
        <div class="split-grid">
          <div class="panel">
            <div class="panel-tag">ZERO-RATED *151*9# FEATURE-PHONE INCLUSION</div>
            <h2>Live USSD Dialer Simulator</h2>
            <p class="panel-desc">Works on a \$10 Kambudzi phone in rural Gokwe or Beitbridge with zero mobile data. Stateful session backed by SQLite.</p>

            <div class="preset-strip" style="justify-content:center;">
              <button type="button" class="chip" onclick="sendUssd('*151*9#')">Dial *151*9#</button>
              <button type="button" class="chip" onclick="ussdQuickFlow(['*151*9#','1','+263779401882'])">Demo: Check Scam #</button>
              <button type="button" class="chip" onclick="ussdQuickFlow(['*151*9#','2','MZ-FAKE-882'])">Demo: Fake Mazoe</button>
              <button type="button" class="chip" onclick="ussdQuickFlow(['*151*9#','3','EXR-MZ-998877'])">Demo: Cloned QR</button>
            </div>

            <div class="phone-frame">
              <div style="display:flex;justify-content:space-between;font-family:var(--font-mono);font-size:0.66rem;color:var(--text-muted);margin-bottom:0.45rem;">
                <span>ECONET ZW • ZERO-RATED</span><span>*151*9#</span>
              </div>
              <div id="ussdScreen" class="ussd-lcd">Press "Dial *151*9#" to start a live zero-rated USSD session...</div>
              <form onsubmit="submitUssdForm(event)" style="display:flex;gap:0.45rem;">
                <input id="ussdInput" class="input" placeholder="Reply 1, 2, 3, 4 or code..." style="font-family:var(--font-mono);font-size:0.82rem;">
                <button type="submit" class="btn-cyber primary">Send</button>
              </form>
            </div>
          </div>

          <div class="panel">
            <div class="panel-tag">+263 WHATSAPP BUNDLE GATEWAY</div>
            <h2>WhatsApp Forward-to-Verify Bot</h2>
            <p class="panel-desc">90%+ of Zimbabweans live on WhatsApp bundles. Citizens forward any shady message, batch number, or barcode and get an instant Shona/Ndebele/English verdict.</p>

            <div class="preset-strip">
              <button type="button" class="chip" onclick="sendWa('MZ-FAKE-882')">Send MZ-FAKE-882</button>
              <button type="button" class="chip" onclick="sendWa('EXR-MZ-998877')">Send EXR-MZ-998877</button>
              <button type="button" class="chip" onclick="sendWa('6001106110116')">Send 6001106110116</button>
              <button type="button" class="chip" onclick="sendWa('Win 100GB Starlink at econet-starlink-zw.xyz send EcoCash PIN')">Send Scam Forward</button>
            </div>

            <div id="waLog" class="wa-log">
              <div class="wa-msg bot">👋 *Mauya ku EXORNET (+263 Shield)*
Forward any suspicious EcoCash/Econet message, 13-digit barcode, factory batch code, or `EXR-...` hologram serial to verify instantly.</div>
            </div>

            <form onsubmit="submitWaForm(event)" style="display:flex;gap:0.5rem;flex-wrap:wrap;">
              <select id="waLang" class="select" style="width:130px;">
                <option value="en">English</option>
                <option value="sn">ChiShona</option>
                <option value="nd">IsiNdebele</option>
              </select>
              <input id="waInput" class="input" style="flex:1;min-width:180px;" placeholder="Forward message or type batch code...">
              <button type="submit" class="btn-cyber primary">Send</button>
            </form>
          </div>
        </div>
      </section>

      <!-- TAB 4: NATIONAL RADAR, REPORTING & B2B -->
      <section class="tab-pane" id="pane-radar">
        <div class="split-grid">
          <div class="panel">
            <div class="panel-tag">GATE 3 ANTI-SABOTAGE CROWD CLUSTERING</div>
            <h2>National Early-Warning Radar</h2>
            <p class="panel-desc">Single unverified accusations cannot defame a rival tuck-shop (`SINGLE_SOURCE_LOGGED`). Alerts auto-escalate to `CPC`, `MCAZ`, `SAZ` &amp; `Econet Fraud Ops` only when multi-reporter logarithmic credibility crosses `≥75`.</p>

            <div id="hotspotList" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(165px,1fr));gap:0.65rem;margin-bottom:1.1rem;"></div>

            <div class="panel-tag">RECENT PSEUDONYMOUS CITIZEN REPORTS (CDPA SHA-256 HASHED)</div>
            <div style="overflow-x:auto;">
              <table class="data-table" id="reportsTable">
                <thead>
                  <tr><th>Kind</th><th>Indicator / Subject</th><th>Hotspot</th><th>Credibility</th><th>Routed To</th></tr>
                </thead>
                <tbody></tbody>
              </table>
            </div>
          </div>

          <div style="display:grid;gap:1.2rem;">
            <div class="panel">
              <div class="panel-tag">CITIZEN WHISTLEBLOWER PORTAL</div>
              <h2>Report Scam or Counterfeit Item</h2>
              <form id="reportForm" onsubmit="submitCitizenReport(event)">
                <div class="field-row">
                  <div class="field" style="margin-bottom:0">
                    <label for="repKind">Threat Category</label>
                    <select id="repKind" class="select">
                      <option value="scam">Scam SMS / EcoCash Fraud</option>
                      <option value="product">Counterfeit Drink / Cosmetic / Medicine</option>
                    </select>
                  </div>
                  <div class="field" style="margin-bottom:0">
                    <label for="repLoc">Town / Suburb</label>
                    <input id="repLoc" class="input" value="Mbare Musika, Harare" required>
                  </div>
                </div>
                <div class="field-row" style="margin-top:0.75rem">
                  <div class="field" style="margin-bottom:0">
                    <label for="repInd">Phone #, Domain, or Batch Code</label>
                    <input id="repInd" class="input" placeholder="+26377... or MZ-FAKE-882" required>
                  </div>
                  <div class="field" style="margin-bottom:0">
                    <label for="repSubj">Short Headline</label>
                    <input id="repSubj" class="input" placeholder="e.g. Fake Mazoe 2L at tuck-shop" required>
                  </div>
                </div>
                <div class="field" style="margin-top:0.75rem">
                  <label for="repDet">Evidence Details (PINs/IDs auto-redacted)</label>
                  <input id="repDet" class="input" placeholder="Describe what happened or physical seal issue..." required>
                </div>
                <button type="submit" class="btn-cyber primary">Submit Protected Report</button>
                <div id="repToast" style="margin-top:0.65rem;font-family:var(--font-mono);font-size:0.76rem;color:var(--accent-emerald);"></div>
              </form>
            </div>

            <div class="panel">
              <div class="panel-tag">COMMERCIAL SUSTAINABILITY (100% FREE FOR CITIZENS)</div>
              <h2>B2B Brand &amp; Telecom Revenue Calculator</h2>
              <p class="panel-desc">Citizens never pay to verify safety. Manufacturers &amp; enterprises fund the network via serialized unit QR ledgers and real-time fraud-shield APIs.</p>
              <div class="field-row">
                <div class="field" style="margin-bottom:0">
                  <label for="b2bBrands">Enrolled FMCG Brands: <strong id="b2bBrandsLbl">18</strong></label>
                  <input id="b2bBrands" type="range" min="5" max="80" value="18" style="width:100%" oninput="calcB2B()">
                </div>
                <div class="field" style="margin-bottom:0">
                  <label for="b2bUnits">Protected Units / Mo (M): <strong id="b2bUnitsLbl">4.5M</strong></label>
                  <input id="b2bUnits" type="range" min="1" max="25" step="0.5" value="4.5" style="width:100%" oninput="calcB2B()">
                </div>
              </div>
              <div style="display:flex;justify-content:space-between;align-items:center;padding:0.85rem 1rem;border-radius:10px;background:rgba(16,185,129,0.09);border:1px solid rgba(16,185,129,0.3);">
                <div>
                  <div style="font-family:var(--font-mono);font-size:0.68rem;color:var(--text-muted);">PROJECTED ANNUAL ARR (USD)</div>
                  <div id="b2bArr" style="font-family:var(--font-mono);font-size:1.45rem;font-weight:700;color:var(--accent-emerald);">$237,600 / yr</div>
                </div>
                <div style="text-align:right;font-size:0.76rem;color:var(--text-secondary);">
                  <div>$450/mo Brand SaaS + $0.0025/QR</div>
                  <div style="color:var(--accent-cyan);">Zero-Rated Citizen Access</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </main>

    <footer class="portal-footer">
      EXORNET ZIMBABWE • SOVEREIGN CONSUMER QUALITY &amp; SCAM IMMUNE SYSTEM • POWERED BY CASSAVA AI CAIMEx
    </footer>
  </div>

  <script src="/assets/teqmaster.js"></script>
  <script>
    const SCAM_PRESETS = [
      { sender: '+263779401882', msg: 'MAKOROKOTO! Econet Starlink 100GB Promo for USD $2! Claim before midnight at https://econet-starlink-zw.xyz and confirm your EcoCash PIN: 4829 to activate.' },
      { sender: '+263784119023', msg: 'EcoCash Transfer Confirmation: Cash-In from TAWANDA MOYO of USD 85.00. Approval Code MP261204.1102. Sent by mistake wrong number please reverse $80 urgently.' },
      { sender: '+263772990144', msg: 'Econet Customer Care: Line rako riri kuvharwa nhasi (SIM swap verification urgent). Tumira OTP code 739201 kana dzvanya *151*1*1*0772990144*50# izvozvi.' },
      { sender: '151', msg: 'EcoCash: You have paid USD 6.40 to OK ZIMBABWE FIRST STREET. Txn ID CO261204.1420. Official portal: https://www.ecocash.co.zw' }
    ];

    const PROD_PRESETS = [
      { bc: '6001106110116', batch: 'MZ26-1104A', serial: 'EXR-MZ-100201', price: '3.20', cat: 'beverage', loc: 'OK Fife Ave, Harare', notes: 'Clean factory cap seal and laser batch print' },
      { bc: '6001106110116', batch: 'MZ-FAKE-882', serial: '', price: '1.40', cat: 'beverage', loc: 'Mbare Musika, Harare', notes: 'Loose cap glue, bitter saccharin chemical taste' },
      { bc: '6001106110116', batch: 'MZ26-1104A', serial: 'EXR-MZ-998877', price: '2.90', cat: 'beverage', loc: 'Gweru Kudzanayi', notes: 'QR hologram sticker looks slightly photocopied' },
      { bc: '', batch: 'GLOW-MCAZ-77', serial: '', price: '1.00', cat: 'cosmetic', loc: 'Makoni, Chitungwiza', notes: 'Miracle cream with MCAZ Approved sticker containing 4% hydroquinone' },
      { bc: '6001106110119', batch: 'MZ26-1104A', serial: '', price: '2.50', cat: 'beverage', loc: 'Harare Downtown Tuck-Shop', notes: 'Printed barcode ends in wrong digit' }
    ];

    let lastScamData = null;
    let lastProdData = null;
    const ussdSessionId = 'web_' + Math.random().toString(36).slice(2, 9);

    function esc(s) {
      return String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    }

    document.querySelectorAll('.tab-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById('pane-' + btn.dataset.tab).classList.add('active');
      });
    });

    async function refreshOverview() {
      const res = await fetch('/api/overview');
      const d = await res.json();
      if (!d.ok) return;
      document.getElementById('kpiScams').textContent = d.kpis.scam_attempts_intercepted;
      document.getElementById('kpiFakes').textContent = d.kpis.counterfeit_units_flagged;
      document.getElementById('kpiSkus').textContent  = d.kpis.registered_skus;
      document.getElementById('kpiCaimex').textContent = d.caimex.mode === 'LIVE_SOVEREIGN_API' ? 'CAIMEx LIVE' : 'HYBRID SOVEREIGN';
      document.getElementById('kpiTokens').textContent = `${d.caimex.calls_processed} AI checks • ~${d.caimex.tokens_optimized_est} tokens saved`;

      const skuBody = document.querySelector('#skuTable tbody');
      skuBody.innerHTML = d.registered_products.map(p => `
        <tr onclick="fillSku('${esc(p.barcode)}','${esc(p.batch_example)}','${esc(p.category)}','${esc(p.min_genuine_usd)}')">
          <td><strong>${esc(p.brand)}</strong><div style="font-size:0.72rem;color:var(--text-secondary)">${esc(p.name)}</div></td>
          <td style="font-family:var(--font-mono)">${esc(p.barcode)}</td>
          <td style="font-family:var(--font-mono);color:var(--accent-emerald)">${esc(p.batch_example)}</td>
          <td style="font-family:var(--font-mono)">$${Number(p.min_genuine_usd).toFixed(2)}</td>
        </tr>
      `).join('');

      document.getElementById('hotspotList').innerHTML = d.hotspots.map(h => `
        <div style="padding:0.8rem 0.95rem;border-radius:10px;background:rgba(255,255,255,0.03);border:1px solid var(--card-border);">
          <div style="font-weight:700;font-size:0.88rem;">📍 ${esc(h.location)}</div>
          <div style="font-family:var(--font-mono);font-size:0.72rem;color:var(--text-secondary);margin-top:0.2rem;">
            Scams: <span style="color:#fda4af">${h.scams}</span> • Fakes: <span style="color:#fcd34d">${h.counterfeits}</span>
          </div>
          <div style="font-family:var(--font-mono);font-size:0.68rem;color:var(--accent-emerald);margin-top:0.2rem;">Peak Credibility: ${h.max_credibility}/99</div>
        </div>
      `).join('');

      document.querySelector('#reportsTable tbody').innerHTML = d.recent_reports.map(r => `
        <tr>
          <td><span class="flag-pill">${esc(r.report_kind.toUpperCase())}</span></td>
          <td><strong>${esc(r.indicator || 'Alert')}</strong><div style="font-size:0.73rem;color:var(--text-secondary)">${esc(r.subject)}</div></td>
          <td>${esc(r.location)}</td>
          <td style="font-family:var(--font-mono);color:${r.credibility_score>=75?'var(--accent-emerald)':'#fcd34d'}">${r.credibility_score}/99<div style="font-size:0.64rem">${esc(r.cluster_status)}</div></td>
          <td style="font-size:0.75rem;color:var(--accent-cyan)">${esc(r.routed_to)}</td>
        </tr>
      `).join('');
    }

    function fillSku(bc, batch, cat, floor) {
      document.getElementById('prodBarcode').value = bc;
      document.getElementById('prodBatch').value = batch;
      document.getElementById('prodSerial').value = '';
      document.getElementById('prodCat').value = cat;
      document.getElementById('prodPrice').value = (Number(floor) * 1.15).toFixed(2);
      document.getElementById('prodNotes').value = 'Factory sealed retail unit';
      document.getElementById('prodForm').requestSubmit();
    }

    function loadScamPreset(idx) {
      const p = SCAM_PRESETS[idx];
      document.getElementById('scamSender').value = p.sender;
      document.getElementById('scamMsg').value = p.msg;
      document.getElementById('scamForm').requestSubmit();
    }

    async function runScamCheck(e) {
      if (e) e.preventDefault();
      const sender = document.getElementById('scamSender').value;
      const message = document.getElementById('scamMsg').value;
      const res = await fetch('/api/verify/scam', {
        method: 'POST', headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ sender, message, location: 'Harare' })
      });
      lastScamData = await res.json();
      renderLastScamLang();
      refreshOverview();
    }

    function renderLastScamLang() {
      if (!lastScamData || !lastScamData.ok) return;
      const g = lastScamData.gate1, ai = lastScamData.caimex, pv = lastScamData.privacy;
      const lang = document.getElementById('scamLang').value;
      const cls = g.risk_score >= 65 ? 'high' : (g.risk_score >= 30 ? 'mid' : 'low');
      const box = document.getElementById('scamResult');
      box.className = 'verdict-box ' + cls;
      const guidance = ai['guidance_' + lang] || ai.guidance_en;
      box.innerHTML = `
        <div class="verdict-head">
          <span class="verdict-badge">${esc(g.badge)}</span>
          <span class="score-ring">Risk ${g.risk_score}/99</span>
        </div>
        <div style="font-family:var(--font-mono);font-size:0.72rem;color:var(--accent-emerald);margin-bottom:0.45rem;">
          🔒 CDPA Gate 0: ${pv.redactions_applied} secret(s) scrubbed on-edge before AI (${esc(pv.scrubbed_text.slice(0, 88))}...)
        </div>
        <div class="flag-wrap">${(g.flags.length ? g.flags : ['CLEAN_SIGNAL']).map(f => `<span class="flag-pill">${esc(f)}</span>`).join('')}</div>
        <ul class="reason-list">${g.reasons.map(r => `<li>${esc(r)}</li>`).join('')}</ul>
        <div class="caimex-card">
          <div class="caimex-head">
            <span>⚡ ${esc(ai.engine_mode)} • ${esc(ai.model_used)}</span>
            <span>${ai.latency_ms} ms</span>
          </div>
          <div class="caimex-body">${esc(guidance)}</div>
          <div style="margin-top:0.45rem;font-size:0.78rem;color:var(--text-secondary);"><strong>Action:</strong> ${esc(ai.safe_action)}</div>
        </div>
      `;
    }

    function loadProdPreset(idx) {
      const p = PROD_PRESETS[idx];
      document.getElementById('prodBarcode').value = p.bc;
      document.getElementById('prodBatch').value = p.batch;
      document.getElementById('prodSerial').value = p.serial;
      document.getElementById('prodPrice').value = p.price;
      document.getElementById('prodCat').value = p.cat;
      document.getElementById('prodLoc').value = p.loc;
      document.getElementById('prodNotes').value = p.notes;
      document.getElementById('prodForm').requestSubmit();
    }

    async function runProdCheck(e) {
      if (e) e.preventDefault();
      const payload = {
        barcode: document.getElementById('prodBarcode').value,
        batch_code: document.getElementById('prodBatch').value,
        serial_code: document.getElementById('prodSerial').value,
        price_usd: document.getElementById('prodPrice').value,
        category: document.getElementById('prodCat').value,
        location: document.getElementById('prodLoc').value,
        notes: document.getElementById('prodNotes').value
      };
      const res = await fetch('/api/verify/product', {
        method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify(payload)
      });
      lastProdData = await res.json();
      renderLastProdLang();
      refreshOverview();
    }

    function renderLastProdLang() {
      if (!lastProdData || !lastProdData.ok) return;
      const g = lastProdData.gate1, ai = lastProdData.caimex;
      const lang = document.getElementById('prodLang').value;
      const cls = g.risk_score >= 60 ? 'high' : (g.risk_score >= 25 ? 'mid' : 'low');
      const box = document.getElementById('prodResult');
      box.className = 'verdict-box ' + cls;
      const guidance = ai['guidance_' + lang] || ai.guidance_en;
      const velHtml = g.scan_velocity ? `<div style="font-family:var(--font-mono);font-size:0.72rem;color:#fcd34d;margin-bottom:0.4rem;">📡 Hologram Velocity: ${g.scan_velocity.total_scans} scan(s) across ${g.scan_velocity.distinct_locations} city/cities</div>` : '';
      box.innerHTML = `
        <div class="verdict-head">
          <span class="verdict-badge">${esc(g.badge)}</span>
          <span class="score-ring">Risk ${g.risk_score}/99</span>
        </div>
        ${velHtml}
        <div class="flag-wrap">${(g.flags.length ? g.flags : ['GS1_AND_BATCH_VERIFIED']).map(f => `<span class="flag-pill">${esc(f)}</span>`).join('')}</div>
        <ul class="reason-list">${g.reasons.map(r => `<li>${esc(r)}</li>`).join('')}</ul>
        <div class="caimex-card">
          <div class="caimex-head">
            <span>⚡ ${esc(ai.engine_mode)} • ${esc(ai.model_used)}</span>
            <span>${ai.latency_ms} ms</span>
          </div>
          <div class="caimex-body">${esc(guidance)}</div>
        </div>
      `;
    }

    async function sendUssd(inp) {
      const res = await fetch('/api/ussd', {
        method: 'POST', headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ session_id: ussdSessionId, input: inp })
      });
      const d = await res.json();
      document.getElementById('ussdScreen').textContent = d.screen || 'Session ended.';
      refreshOverview();
    }

    async function ussdQuickFlow(steps) {
      for (const s of steps) {
        await sendUssd(s);
        await new Promise(r => setTimeout(r, 260));
      }
    }

    function submitUssdForm(e) {
      e.preventDefault();
      const el = document.getElementById('ussdInput');
      if (!el.value.trim()) return;
      sendUssd(el.value.trim());
      el.value = '';
    }

    async function sendWa(msg) {
      const log = document.getElementById('waLog');
      const lang = document.getElementById('waLang').value;
      log.insertAdjacentHTML('beforeend', `<div class="wa-msg user">${esc(msg)}</div>`);
      log.scrollTop = log.scrollHeight;
      const res = await fetch('/api/whatsapp', {
        method: 'POST', headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ message: msg, lang })
      });
      const d = await res.json();
      log.insertAdjacentHTML('beforeend', `<div class="wa-msg bot">${esc(d.reply)}</div>`);
      log.scrollTop = log.scrollHeight;
      refreshOverview();
    }

    function submitWaForm(e) {
      e.preventDefault();
      const el = document.getElementById('waInput');
      if (!el.value.trim()) return;
      sendWa(el.value.trim());
      el.value = '';
    }

    async function submitCitizenReport(e) {
      e.preventDefault();
      const payload = {
        report_kind: document.getElementById('repKind').value,
        location: document.getElementById('repLoc').value,
        indicator: document.getElementById('repInd').value,
        subject: document.getElementById('repSubj').value,
        details: document.getElementById('repDet').value
      };
      const res = await fetch('/api/report', {
        method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify(payload)
      });
      const d = await res.json();
      if (d.ok) {
        document.getElementById('repToast').textContent = `✓ Logged as ${d.reporter_pseudonym} • Score ${d.credibility_score}/99 (${d.cluster_status}) → ${d.routed_to}`;
        refreshOverview();
      }
    }

    function quickReportFromScam() {
      document.querySelector('[data-tab="radar"]').click();
      document.getElementById('repKind').value = 'scam';
      document.getElementById('repInd').value = document.getElementById('scamSender').value || 'econet-starlink-zw.xyz';
      document.getElementById('repSubj').value = 'Suspicious SMS / Wallet Trap';
      document.getElementById('repDet').value = document.getElementById('scamMsg').value.slice(0, 180);
    }

    function calcB2B() {
      const b = Number(document.getElementById('b2bBrands').value);
      const u = Number(document.getElementById('b2bUnits').value);
      document.getElementById('b2bBrandsLbl').textContent = b;
      document.getElementById('b2bUnitsLbl').textContent = u.toFixed(1) + 'M';
      const monthly = (b * 450) + (u * 1000000 * 0.0025);
      document.getElementById('b2bArr').textContent = '$' + Math.round(monthly * 12).toLocaleString() + ' / yr';
    }

    function copyPassLink() {
      const full = window.location.origin + document.getElementById('qrUrlText').textContent;
      navigator.clipboard.writeText(full);
      document.getElementById('qrUrlText').textContent = full + ' (COPIED!)';
    }

    document.getElementById('resetDemoBtn').addEventListener('click', async () => {
      await fetch('/api/reset', { method: 'POST' });
      await refreshOverview();
      runScamCheck();
    });

    calcB2B();
    refreshOverview().then(() => runScamCheck());
  </script>
</body>
</html>
