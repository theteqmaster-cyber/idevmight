<?php
/**
 * _view_demo.php — Clean, Breathable, High-Impact Live Exornet Demo.
 * Desktop-friendly & Mobile-considerate. Zero clutter.
 */
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EXORNET — Live Demo</title>
  <link rel="icon" type="image/svg+xml" href="/assets/logo.svg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500;600&family=Outfit:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/exornet.css">
</head>
<body>
  <header class="site-header">
    <div class="wrap nav-bar">
      <a href="/?nosplash=1" class="brand-lockup">
        <img src="/assets/logo.svg" alt="EXORNET" width="28" height="28">
        <span>EXORNET</span>
      </a>

      <nav class="nav-links" aria-label="Primary">
        <a href="/demo" class="nav-item active">Live Demo</a>
        <a href="/deck" class="nav-item">Slide Deck</a>
        <a href="/?nosplash=1#team" class="nav-item">Team</a>
        <a href="https://github.com/theteqmaster-cyber/exornet" target="_blank" rel="noopener noreferrer" class="nav-item">GitHub ↗</a>
      </nav>

      <div class="nav-right">
        <button id="themeToggleBtn" class="icon-btn" aria-label="Toggle theme">
          <svg class="sun-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
          <svg class="moon-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
        </button>
      </div>
    </div>
  </header>

  <main class="wrap section" style="padding-top:clamp(2rem,5vw,3.2rem);">
    <div class="section-head">
      <div class="eyebrow">INTERACTIVE DEMO • <span id="engineBadge">READY</span></div>
      <h1 class="section-title" style="font-size:clamp(1.7rem,3.6vw,2.35rem);margin-bottom:0.4rem;">Try Exornet Live</h1>
      <p style="color:var(--text-2);font-size:0.96rem;max-width:620px;">Pick a sample below or enter your own message, barcode, batch code, or USSD query to see instant verification in English, ChiShona, and IsiNdebele.</p>
    </div>

    <div class="seg-tabs" role="tablist">
      <button type="button" class="seg-btn active" data-pane="scam">01 &nbsp;Scam Shield</button>
      <button type="button" class="seg-btn" data-pane="product">02 &nbsp;Product Shield</button>
      <button type="button" class="seg-btn" data-pane="ussd">03 &nbsp;*151*9# USSD &amp; WhatsApp</button>
    </div>

    <!-- 01: SCAM SHIELD -->
    <section class="demo-pane active" id="pane-scam">
      <div class="demo-grid">
        <div class="card">
          <h2 class="card-title">Check an SMS, Link, or Caller</h2>
          <p class="card-sub">Sensitive PINs and IDs are scrubbed on-edge before AI guidance.</p>

          <div class="chips">
            <button type="button" class="chip" onclick="loadScam(0)">Fake Starlink Promo</button>
            <button type="button" class="chip" onclick="loadScam(1)">Spoofed $85 Cash-In</button>
            <button type="button" class="chip" onclick="loadScam(2)">Official 151 Receipt</button>
          </div>

          <form id="scamForm" onsubmit="verifyScam(event)">
            <div class="field-group">
              <label class="field-label" for="scamSender">Sender Number or Shortcode</label>
              <input id="scamSender" class="field-input" value="+263779401882" placeholder="e.g. +263779401882 or 151">
            </div>
            <div class="field-group">
              <label class="field-label" for="scamMsg">Message Text</label>
              <textarea id="scamMsg" class="field-textarea" required>MAKOROKOTO! Econet Starlink 100GB Promo for USD $2! Claim before midnight at https://econet-starlink-zw.xyz and confirm your EcoCash PIN: 4829 to activate.</textarea>
            </div>
            <button type="submit" class="btn btn-primary" id="scamSubmitBtn" style="width:100%;">Verify Message</button>
          </form>
        </div>

        <div id="scamVerdict" class="verdict-card">
          <p style="color:var(--text-2);font-size:0.92rem;">Checking sample message...</p>
        </div>
      </div>
    </section>

    <!-- 02: PRODUCT SHIELD -->
    <section class="demo-pane" id="pane-product">
      <div class="demo-grid">
        <div class="card">
          <h2 class="card-title">Verify a Drink, Cosmetic, or Medicine</h2>
          <p class="card-sub">Checks GS1 EAN-13 checksums, factory lot format, cloned QR velocity, and MCAZ safety rules.</p>

          <div class="chips">
            <button type="button" class="chip" onclick="loadProd(0)">Genuine Mazoe 2L</button>
            <button type="button" class="chip" onclick="loadProd(1)">Counterfeit Mbare Lot</button>
            <button type="button" class="chip" onclick="loadProd(2)">Cloned QR Sticker</button>
            <button type="button" class="chip" onclick="loadProd(3)">Toxic MCAZ Cream</button>
          </div>

          <form id="prodForm" onsubmit="verifyProd(event)">
            <div class="field-row-2">
              <div>
                <label class="field-label" for="prodBc">13-Digit Barcode</label>
                <input id="prodBc" class="field-input" value="6001106110116" placeholder="6001106110116">
              </div>
              <div>
                <label class="field-label" for="prodBatch">Factory Batch Code</label>
                <input id="prodBatch" class="field-input" value="MZ-FAKE-882" placeholder="MZ26-1104A">
              </div>
            </div>

            <div class="field-row-2">
              <div>
                <label class="field-label" for="prodSerial">Hologram Serial (Optional)</label>
                <input id="prodSerial" class="field-input" placeholder="EXR-MZ-100201">
              </div>
              <div>
                <label class="field-label" for="prodPrice">Price Paid (USD)</label>
                <input id="prodPrice" type="number" step="0.05" class="field-input" value="1.40" placeholder="2.80">
              </div>
            </div>

            <div class="field-row-2">
              <div>
                <label class="field-label" for="prodCat">Category</label>
                <select id="prodCat" class="field-select">
                  <option value="beverage">Beverage</option>
                  <option value="cosmetic">Cosmetic</option>
                  <option value="medicine">Medicine</option>
                  <option value="grocery">Grocery</option>
                </select>
              </div>
              <div>
                <label class="field-label" for="prodLoc">Town / Market</label>
                <input id="prodLoc" class="field-input" value="Mbare Musika, Harare">
              </div>
            </div>

            <div class="field-group">
              <label class="field-label" for="prodNotes">Packaging / Label Notes (Optional)</label>
              <input id="prodNotes" class="field-input" value="Loose cap glue, bitter saccharin taste" placeholder="Seal condition or ingredients...">
            </div>

            <button type="submit" class="btn btn-primary" id="prodSubmitBtn" style="width:100%;">Verify Product</button>
          </form>
        </div>

        <div id="prodVerdict" class="verdict-card">
          <p style="color:var(--text-2);font-size:0.92rem;">Pick a product preset or tap <strong>Verify Product</strong>.</p>
        </div>
      </div>
    </section>

    <!-- 03: USSD & WHATSAPP -->
    <section class="demo-pane" id="pane-ussd">
      <div class="demo-grid">
        <div class="card">
          <h2 class="card-title">Zero-Data <code>*151*9#</code> USSD</h2>
          <p class="card-sub">Works on basic feature phones nationwide with zero internet data.</p>

          <div class="chips">
            <button type="button" class="chip" onclick="sendUssd('*151*9#')">Dial *151*9#</button>
            <button type="button" class="chip" onclick="runUssdFlow(['*151*9#','1','+263779401882'])">Demo: Scam #</button>
            <button type="button" class="chip" onclick="runUssdFlow(['*151*9#','2','MZ-FAKE-882'])">Demo: Fake Drink</button>
          </div>

          <div id="ussdScreen" class="ussd-lcd">Tap "Dial *151*9#" to begin a live USSD session...</div>

          <form onsubmit="submitUssd(event)" style="display:flex;gap:0.5rem;">
            <input id="ussdInput" class="field-input" placeholder="Reply 1, 2, 3 or enter code...">
            <button type="submit" class="btn btn-primary">Send</button>
          </form>
        </div>

        <div class="card">
          <h2 class="card-title">+263 WhatsApp Shield</h2>
          <p class="card-sub">Forward any message, barcode, or batch code on a social bundle.</p>

          <div class="chips">
            <button type="button" class="chip" onclick="sendWa('MZ-FAKE-882')">MZ-FAKE-882</button>
            <button type="button" class="chip" onclick="sendWa('EXR-MZ-998877')">EXR-MZ-998877</button>
            <button type="button" class="chip" onclick="sendWa('Win 100GB Starlink at econet-starlink-zw.xyz send EcoCash PIN')">Scam Forward</button>
          </div>

          <div id="waLog" class="wa-log">
            <div class="wa-bubble bot">Welcome to EXORNET WhatsApp Shield. Forward a suspicious message or send any barcode, batch code, or hologram serial.</div>
          </div>

          <form onsubmit="submitWa(event)" style="display:flex;gap:0.5rem;flex-wrap:wrap;">
            <select id="waLang" class="field-select" style="width:120px;">
              <option value="en">English</option>
              <option value="sn">ChiShona</option>
              <option value="nd">IsiNdebele</option>
            </select>
            <input id="waInput" class="field-input" style="flex:1;min-width:160px;" placeholder="Type message or batch code...">
            <button type="submit" class="btn btn-primary">Send</button>
          </form>
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="wrap footer-row">
      <span>EXORNET • Zimbabwe • 2026<a href="/?teqmaster" class="secret-dot" aria-label="Team Access">.</a></span>
      <a href="/deck" style="color:var(--accent);">Next: View Slide Deck →</a>
    </div>
  </footer>

  <script src="/assets/exornet.js"></script>
  <script>
    const SCAMS = [
      { sender: '+263779401882', msg: 'MAKOROKOTO! Econet Starlink 100GB Promo for USD $2! Claim before midnight at https://econet-starlink-zw.xyz and confirm your EcoCash PIN: 4829 to activate.' },
      { sender: '+263784119023', msg: 'EcoCash Transfer Confirmation: Cash-In from TAWANDA MOYO of USD 85.00. Approval Code MP261204.1102. Sent by mistake wrong number please reverse $80 urgently.' },
      { sender: '151', msg: 'EcoCash: You have paid USD 6.40 to OK ZIMBABWE FIRST STREET. Txn ID CO261204.1420. Official portal: https://www.ecocash.co.zw' }
    ];

    const PRODS = [
      { bc: '6001106110116', batch: 'MZ26-1104A', serial: 'EXR-MZ-100201', price: '3.20', cat: 'beverage', loc: 'OK Fife Ave, Harare', notes: 'Intact factory seal and clear laser batch print' },
      { bc: '6001106110116', batch: 'MZ-FAKE-882', serial: '', price: '1.40', cat: 'beverage', loc: 'Mbare Musika, Harare', notes: 'Loose cap glue, bitter saccharin taste' },
      { bc: '6001106110116', batch: 'MZ26-1104A', serial: 'EXR-MZ-998877', price: '2.90', cat: 'beverage', loc: 'Gweru', notes: 'Hologram QR sticker appears photocopied' },
      { bc: '', batch: 'GLOW-MCAZ-77', serial: '', price: '1.00', cat: 'cosmetic', loc: 'Chitungwiza', notes: 'Cream printing MCAZ Approved sticker with 4% hydroquinone' }
    ];

    let scamState = null, scamLang = 'en';
    let prodState = null, prodLang = 'en';
    const ussdSid = 'demo_' + Math.random().toString(36).slice(2, 9);

    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

    document.querySelectorAll('.seg-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('.seg-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.demo-pane').forEach(p => p.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById('pane-' + btn.dataset.pane).classList.add('active');
        if (btn.dataset.pane === 'product' && !prodState) verifyProd();
      });
    });

    fetch('/api/overview').then(r => r.json()).then(d => {
      if (d.ok) document.getElementById('engineBadge').textContent = d.caimex_mode.toUpperCase();
    }).catch(() => {});

    function loadScam(i) {
      document.getElementById('scamSender').value = SCAMS[i].sender;
      document.getElementById('scamMsg').value = SCAMS[i].msg;
      verifyScam();
    }

    async function verifyScam(e) {
      if (e) e.preventDefault();
      const btn = document.getElementById('scamSubmitBtn');
      btn.textContent = 'Verifying...';
      try {
        const res = await fetch('/api/verify/scam', {
          method: 'POST', headers: {'Content-Type': 'application/json'},
          body: JSON.stringify({
            sender: document.getElementById('scamSender').value,
            message: document.getElementById('scamMsg').value
          })
        });
        scamState = await res.json();
        renderVerdict('scamVerdict', scamState, scamLang, 'scam');
      } finally {
        btn.textContent = 'Verify Message';
      }
    }

    function loadProd(i) {
      const p = PRODS[i];
      document.getElementById('prodBc').value = p.bc;
      document.getElementById('prodBatch').value = p.batch;
      document.getElementById('prodSerial').value = p.serial;
      document.getElementById('prodPrice').value = p.price;
      document.getElementById('prodCat').value = p.cat;
      document.getElementById('prodLoc').value = p.loc;
      document.getElementById('prodNotes').value = p.notes;
      verifyProd();
    }

    async function verifyProd(e) {
      if (e) e.preventDefault();
      const btn = document.getElementById('prodSubmitBtn');
      btn.textContent = 'Verifying...';
      try {
        const res = await fetch('/api/verify/product', {
          method: 'POST', headers: {'Content-Type': 'application/json'},
          body: JSON.stringify({
            barcode: document.getElementById('prodBc').value,
            batch_code: document.getElementById('prodBatch').value,
            serial_code: document.getElementById('prodSerial').value,
            price_usd: document.getElementById('prodPrice').value,
            category: document.getElementById('prodCat').value,
            location: document.getElementById('prodLoc').value,
            notes: document.getElementById('prodNotes').value
          })
        });
        prodState = await res.json();
        renderVerdict('prodVerdict', prodState, prodLang, 'prod');
      } finally {
        btn.textContent = 'Verify Product';
      }
    }

    function setLang(kind, lang) {
      if (kind === 'scam') { scamLang = lang; renderVerdict('scamVerdict', scamState, scamLang, 'scam'); }
      else { prodLang = lang; renderVerdict('prodVerdict', prodState, prodLang, 'prod'); }
    }

    function renderVerdict(elId, data, lang, kind) {
      if (!data || !data.ok) return;
      const g = data.gate1, ai = data.caimex;
      const hi = g.risk_score >= 60, mid = g.risk_score >= 25 && !hi;
      const cls = hi ? 'high' : (mid ? 'mid' : 'low');
      const barCol = hi ? 'var(--rose)' : (mid ? 'var(--amber)' : 'var(--accent)');
      const box = document.getElementById(elId);
      box.className = 'verdict-card ' + cls;

      let extraNote = '';
      if (data.privacy && data.privacy.redactions_applied > 0) {
        extraNote = `<div class="v-privacy">Privacy Shield: ${data.privacy.redactions_applied} sensitive credential(s) scrubbed on-edge before AI.</div>`;
      } else if (g.scan_velocity) {
        extraNote = `<div class="v-privacy">Unit Hologram Velocity: ${g.scan_velocity.total_scans} scan(s) across ${g.scan_velocity.distinct_locations} city/cities.</div>`;
      }

      const guidance = ai['guidance_' + lang] || ai.guidance_en;
      box.innerHTML = `
        <div class="v-head">
          <span class="v-pill">${esc(g.badge)}</span>
          <span class="v-score">${g.risk_score} / 99</span>
        </div>
        <div class="v-meter"><div class="v-meter-fill" style="width:${Math.max(4, g.risk_score)}%;background:${barCol};"></div></div>
        ${extraNote}
        <ul class="v-reasons">${g.reasons.slice(0, 3).map(r => `<li>${esc(r)}</li>`).join('')}</ul>
        <div class="lang-box">
          <div class="lang-tabs">
            <div class="lang-pills">
              <button type="button" class="lang-pill ${lang==='en'?'active':''}" onclick="setLang('${kind}','en')">English</button>
              <button type="button" class="lang-pill ${lang==='sn'?'active':''}" onclick="setLang('${kind}','sn')">ChiShona</button>
              <button type="button" class="lang-pill ${lang==='nd'?'active':''}" onclick="setLang('${kind}','nd')">IsiNdebele</button>
            </div>
            <span class="ai-meta">${esc(ai.engine_mode)} • ${ai.latency_ms}ms</span>
          </div>
          <p class="ai-text">${esc(guidance)}</p>
        </div>
      `;
    }

    async function sendUssd(inp) {
      const res = await fetch('/api/ussd', {
        method: 'POST', headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ session_id: ussdSid, input: inp })
      });
      const d = await res.json();
      document.getElementById('ussdScreen').textContent = d.screen || 'Session ended.';
    }

    async function runUssdFlow(steps) {
      for (const s of steps) {
        await sendUssd(s);
        await new Promise(r => setTimeout(r, 240));
      }
    }

    function submitUssd(e) {
      e.preventDefault();
      const inp = document.getElementById('ussdInput');
      if (!inp.value.trim()) return;
      sendUssd(inp.value.trim());
      inp.value = '';
    }

    async function sendWa(msg) {
      const log = document.getElementById('waLog');
      const lang = document.getElementById('waLang').value;
      log.insertAdjacentHTML('beforeend', `<div class="wa-bubble user">${esc(msg)}</div>`);
      log.scrollTop = log.scrollHeight;
      const res = await fetch('/api/whatsapp', {
        method: 'POST', headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ message: msg, lang })
      });
      const d = await res.json();
      log.insertAdjacentHTML('beforeend', `<div class="wa-bubble bot">${esc(d.reply)}</div>`);
      log.scrollTop = log.scrollHeight;
    }

    function submitWa(e) {
      e.preventDefault();
      const inp = document.getElementById('waInput');
      if (!inp.value.trim()) return;
      sendWa(inp.value.trim());
      inp.value = '';
    }

    verifyScam();
  </script>
</body>
</html>
