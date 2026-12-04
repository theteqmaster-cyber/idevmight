<?php
/**
 * _view_demo.php — Friendly Welcome → Username → Choose Mode → ChatGPT-Style Exornet App.
 * Features:
 *   - 10 free daily guest checks (IP/device protected) -> Sign-in Free (25/day) -> Plus/Business
 *   - Clean single-color verdict bar & single active language pill per card
 *   - Real in-browser OCR (contrast-enhanced) + BarcodeDetector / ZXing Firefox fallback
 *   - Interactive product follow-up quick checks & multi-turn product brand memory
 */
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EXORNET — Live App Demo</title>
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
        <a href="/demo" class="nav-item active" data-i18n="nav_demo">Live Demo</a>
        <a href="/pricing" class="nav-item" data-i18n="nav_plans">Plans</a>
        <a href="/video" class="nav-item" data-i18n="nav_video">Video</a>
        <a href="/deck" class="nav-item" data-i18n="nav_deck">Slide Deck</a>
        <a href="/?nosplash=1#team" class="nav-item" data-i18n="nav_team">Team</a>
      </nav>

      <div class="nav-right">
        <button type="button" id="navAuthBtn" class="chip nav-auth-chip" onclick="openAuthModal('login')">Sign in</button>
        <div id="langPickerMount"></div>
        <button id="themeToggleBtn" class="icon-btn" aria-label="Toggle theme">
          <svg class="sun-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
          <svg class="moon-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
        </button>
      </div>
    </div>
  </header>

  <main class="wrap">
    <!-- STAGE 1: WELCOME & OPTIONAL USERNAME -->
    <section id="stageWelcome" class="demo-stage active">
      <div class="welcome-wrap">
        <div class="welcome-card">
          <img src="/assets/logo.svg" alt="EXORNET" width="52" height="52">
          <h1 data-i18n="welcome_title">Welcome to EXORNET</h1>
          <p data-i18n="welcome_sub">Check suspicious messages or verify everyday products in seconds—up to 10 free checks per day without signing in.</p>

          <form id="welcomeForm" onsubmit="completeWelcome(event)">
            <label class="field-label" for="nameInput" style="text-align:left;" data-i18n="welcome_name_lbl">Your name (optional)</label>
            <input id="nameInput" class="field-input" maxlength="28" placeholder="e.g. Mphathisi" autocomplete="given-name">
            <button type="submit" class="btn btn-primary" style="width:100%;margin-top:0.85rem;" data-i18n="welcome_continue">Continue →</button>
          </form>

          <button type="button" class="auth-back" style="background:none;border:none;cursor:pointer;" onclick="skipWelcome()" data-i18n="welcome_guest">Continue as Guest</button>
        </div>
      </div>
    </section>

    <!-- STAGE 2: WHAT WOULD YOU LIKE TO DO TODAY? -->
    <section id="stageChooser" class="demo-stage">
      <div class="chooser-wrap">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:0.5rem;">
          <div class="eyebrow">EXORNET ASSISTANT</div>
          <div style="display:flex;align-items:center;gap:0.45rem;flex-wrap:wrap;">
            <button type="button" id="chooserQuotaPill" class="quota-pill" onclick="openAuthOrPlans()">10 / 10 free left</button>
            <button type="button" class="chip" style="min-height:32px;font-size:0.74rem;" onclick="showStage('Welcome')">Change name</button>
          </div>
        </div>
        <h1 class="section-title" style="font-size:clamp(1.65rem,4vw,2.35rem);margin-bottom:0.45rem;" id="chooserGreeting" data-i18n="chooser_title">What would you like to do today?</h1>
        <p style="color:var(--text-2);font-size:0.96rem;" data-i18n="chooser_sub">Pick one below to start a quick, guided check.</p>

        <div class="chooser-grid">
          <button type="button" class="choice-card" onclick="openChat('scam')">
            <div class="choice-icon">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></svg>
            </div>
            <div class="choice-title" data-i18n="choice_scam">Verify a Scam / Message</div>
            <p class="choice-desc" data-i18n="choice_scam_desc">Paste a suspicious EcoCash/Econet SMS, link, or attach a screenshot for an instant risk index.</p>
          </button>

          <button type="button" class="choice-card" onclick="openChat('product')">
            <div class="choice-icon">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
            </div>
            <div class="choice-title" data-i18n="choice_prod">Verify a Product</div>
            <p class="choice-desc" data-i18n="choice_prod_desc">Snap the back barcode or neck batch code, or describe the drink, cream, or medicine you bought.</p>
          </button>
        </div>

        <p style="margin-top:1.8rem;font-family:var(--font-mono);font-size:0.72rem;color:var(--text-3);text-align:center;">
          Built now: Web &amp; Mobile Web App &nbsp;•&nbsp; Future roadmap: WhatsApp Bot &amp; Zero-Data USSD
        </p>

        <div class="chooser-brand-footer" aria-hidden="true">
          <img src="/assets/exornet_cover.jpg" alt="EXORNET Shield" loading="lazy" decoding="async">
        </div>
      </div>
    </section>

    <!-- STAGE 3: CHATGPT-LIKE CONVERSATIONAL CHECKER -->
    <section id="stageChat" class="demo-stage">
      <div class="chat-shell">
        <div class="chat-topbar">
          <div class="chat-mode-tag">
            <span class="mode-dot"></span>
            <span id="chatModeLabel">Scam Check</span>
          </div>
          <div class="chat-actions">
            <button type="button" id="chatQuotaPill" class="quota-pill" onclick="openAuthOrPlans()" title="Daily check allowance">10 / 10 left</button>
            <button type="button" class="chip" id="switchModeBtn" onclick="toggleMode()">Switch to Product</button>
            <button type="button" class="chip" onclick="showStage('Chooser')">← Menu</button>
          </div>
        </div>

        <div id="chatStream" class="chat-stream" aria-live="polite"></div>

        <div class="composer-dock">
          <div id="quickPrompts" class="quick-prompts"></div>

          <form class="composer-box" onsubmit="sendMessage(event)">
            <div id="attachPreview" class="attach-preview">
              <img id="attachThumb" class="attach-thumb" alt="Attached preview">
              <div style="flex:1;min-width:0;">
                <div id="attachName" style="font-size:0.82rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"></div>
                <div id="attachTip" style="font-size:0.72rem;color:var(--text-3);">Image attached — add a short note or send</div>
              </div>
              <button type="button" class="chip" style="min-height:30px;padding:0.2rem 0.55rem;" onclick="clearAttachment()">Remove</button>
            </div>

            <div class="composer-row">
              <input type="file" id="imagePicker" accept="image/*" hidden onchange="onImagePicked(event)">
              <button type="button" class="attach-btn" onclick="document.getElementById('imagePicker').click()" title="Attach screenshot or product photo" aria-label="Attach image">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
              </button>

              <textarea id="chatInput" class="composer-input" rows="1" placeholder="Paste a message or attach a screenshot..." onkeydown="handleKey(event)" oninput="autoGrow(this)"></textarea>

              <button type="submit" id="sendBtn" class="send-btn" aria-label="Send">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/></svg>
              </button>
            </div>
          </form>

          <div class="composer-hint" id="composerHint">10 free daily checks as Guest • IP &amp; fair-use protected • Never share your EcoCash PIN.</div>
        </div>
      </div>
    </section>
  </main>

  <!-- Sign In / Free Account / Upgrade Modal -->
  <div id="demoAuthModal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="demoModalTitle">
    <div class="modal-card">
      <div class="modal-head">
        <div>
          <div class="eyebrow" style="margin-bottom:0.2rem;">EXORNET ACCOUNT &amp; PLANS</div>
          <h2 id="demoModalTitle" style="font-family:var(--font-display);font-size:1.3rem;">Continue checking with a free account</h2>
        </div>
        <button type="button" class="icon-btn" onclick="closeAuthModal()" aria-label="Close">✕</button>
      </div>
      <p id="demoModalSub" style="font-size:0.86rem;color:var(--text-2);margin-bottom:1rem;">
        Guests get 10 free daily checks. Sign in free for <strong>25 checks/day</strong>, or upgrade to <strong>Exornet Plus ($2/mo)</strong> for 250/day.
      </p>

      <div id="modalSignedInView" style="display:none;">
        <div class="quota-status-card" style="margin-bottom:1rem;">
          <div class="quota-status-label">SIGNED IN AS</div>
          <div id="modalUserLine" class="quota-status-val"></div>
          <div id="modalPlanLine" class="quota-status-sub"></div>
        </div>
        <div style="display:grid;gap:0.55rem;">
          <button type="button" class="btn btn-primary" onclick="activatePlusDemo()">Upgrade to Exornet Plus ($2/mo • Demo)</button>
          <a href="/pricing" class="btn">Compare All Plans →</a>
          <button type="button" class="chip" style="justify-content:center;" onclick="demoSignOut()">Sign out</button>
        </div>
      </div>

      <div id="modalAuthView">
        <div class="auth-tabs">
          <button type="button" id="dTabReg" class="auth-tab active" onclick="setDemoAuthMode('register')">Create Free Account</button>
          <button type="button" id="dTabLog" class="auth-tab" onclick="setDemoAuthMode('login')">Sign In</button>
        </div>
        <form onsubmit="submitDemoAuth(event)">
          <div id="dNameWrap" style="margin-bottom:0.7rem;">
            <label class="field-label" for="dAuthName">Your Name</label>
            <input id="dAuthName" class="field-input" maxlength="28" placeholder="e.g. Mphathisi">
          </div>
          <div style="margin-bottom:0.7rem;">
            <label class="field-label" for="dAuthIdent">Email or Zimbabwe Phone</label>
            <input id="dAuthIdent" class="field-input" required placeholder="0771234567 or you@example.com">
          </div>
          <div style="margin-bottom:0.8rem;">
            <label class="field-label" for="dAuthPass">Password (min 6 chars)</label>
            <input id="dAuthPass" type="password" class="field-input" required minlength="6" placeholder="••••••••">
          </div>
          <div id="dAuthErr" class="auth-err" style="display:none;"></div>
          <button type="submit" id="dAuthSubmit" class="btn btn-primary" style="width:100%;">Create Free Account (25/day)</button>
        </form>
        <div style="margin-top:0.85rem;text-align:center;">
          <a href="/pricing" style="font-size:0.8rem;color:var(--accent);">View Exornet Plus ($2/mo) &amp; Business Plans →</a>
        </div>
      </div>
    </div>
  </div>

  <nav id="demoMobileDock" class="mobile-dock" aria-label="Mobile Navigation">
    <a href="/?nosplash=1" class="dock-link">
      <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
      <span>Home</span>
    </a>
    <a href="/demo" class="dock-link active">
      <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
      <span data-i18n="nav_demo">Demo</span>
    </a>
    <a href="/pricing" class="dock-link">
      <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
      <span data-i18n="nav_plans">Plans</span>
    </a>
    <a href="/deck" class="dock-link">
      <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
      <span data-i18n="nav_deck">Deck</span>
    </a>
  </nav>

  <script src="/assets/exornet_i18n.js"></script>
  <script src="/assets/exornet.js"></script>
  <script>
    const SCAM_SAMPLES = [
      { label: 'Try: Starlink promo SMS', text: 'From +263779401882: MAKOROKOTO! Econet Starlink 100GB for $2 at https://econet-starlink-zw.xyz confirm EcoCash PIN: 4829' },
      { label: 'Try: Fake $85 Cash-In', text: 'From +263784119023: EcoCash Cash-In of USD 85.00 Approval Code MP261204.1102. Sent by mistake please reverse $80 urgently.' },
      { label: 'Try: Genuine 151 SMS', text: 'From 151: EcoCash Paid USD 6.40 to OK ZIMBABWE. Official portal https://www.ecocash.co.zw' }
    ];

    const PROD_SAMPLES = [
      { label: 'Try: Genuine Mazoe 2L', text: 'Mazoe 2L barcode 6001106110116 batch MZ26-1104A serial EXR-MZ-100201 paid $3.20' },
      { label: 'Try: Fake Mbare lot', text: 'Mazoe 2L 6001106110116 batch MZ-FAKE-882 paid $1.40 at Mbare loose cap missing original banner' },
      { label: 'Try: Cloned QR code', text: 'Mazoe bottle hologram serial EXR-MZ-998877 bought in Gweru' },
      { label: 'Try: MCAZ skin cream', text: 'Skin cream batch GLOW-MCAZ-77 paid $1.00 says MCAZ Approved contains hydroquinone' }
    ];

    let userName = localStorage.getItem('exornet-username') || '';
    let activeMode = 'scam';
    let attachedFile = null;
    let attachedDataUrl = '';
    let msgCounter = 0;
    const msgStore = {};
    let chatHistory = [];
    let quotaState = null;
    let demoAuthMode = 'register';

    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

    function getClientFp() {
      const raw = [
        navigator.userAgent, screen.width, screen.height, screen.colorDepth,
        Intl.DateTimeFormat().resolvedOptions().timeZone || '',
        navigator.language, navigator.hardwareConcurrency || 0
      ].join('|');
      let h = 2166136261;
      for (let i = 0; i < raw.length; i++) { h ^= raw.charCodeAt(i); h = Math.imul(h, 16777619); }
      return 'fp_' + (h >>> 0).toString(16);
    }

    function updateQuotaUI(q) {
      if (!q) return;
      quotaState = q;
      const pillText = q.authenticated
        ? `${q.plan === 'free' ? 'Free' : q.plan_name.replace('Exornet ', '')} • ${q.remaining}/${q.limit} left`
        : `${q.remaining} / ${q.limit} free left`;
      const warn = q.remaining <= 2;

      ['chooserQuotaPill', 'chatQuotaPill'].forEach(id => {
        const el = document.getElementById(id);
        if (!el) return;
        el.textContent = pillText;
        el.classList.toggle('low', warn);
      });

      const navBtn = document.getElementById('navAuthBtn');
      if (navBtn) {
        navBtn.textContent = q.authenticated ? (q.user?.display_name || 'Account') : 'Sign in';
        navBtn.onclick = () => openAuthOrPlans();
      }

      const hint = document.getElementById('composerHint');
      if (hint) {
        hint.textContent = q.authenticated
          ? `${q.plan_name}: ${q.remaining} of ${q.limit} checks left today • Never share your EcoCash PIN.`
          : `${q.remaining} of ${q.limit} free daily guest checks left • Sign in free for 25/day.`;
      }

      if (q.authenticated && q.user?.display_name && !userName) {
        userName = q.user.display_name;
        localStorage.setItem('exornet-username', userName);
      }
    }

    async function refreshQuota() {
      try {
        const res = await fetch('/api/quota?fp=' + encodeURIComponent(getClientFp()));
        const data = await res.json();
        if (data.ok && data.quota) updateQuotaUI(data.quota);
      } catch (_) {}
    }

    function openAuthModal(mode = 'register', customMsg = '') {
      setDemoAuthMode(mode);
      document.getElementById('dAuthErr').style.display = 'none';
      document.getElementById('modalSignedInView').style.display = 'none';
      document.getElementById('modalAuthView').style.display = '';
      if (customMsg) document.getElementById('demoModalSub').textContent = customMsg;
      else document.getElementById('demoModalSub').innerHTML = 'Guests get 10 free daily checks. Sign in free for <strong>25 checks/day</strong>, or upgrade to <strong>Exornet Plus ($2/mo)</strong> for 250/day.';
      if (userName && !document.getElementById('dAuthName').value) {
        document.getElementById('dAuthName').value = userName;
      }
      document.getElementById('demoAuthModal').classList.add('open');
    }

    function openAuthOrPlans(customMsg = '') {
      if (quotaState && quotaState.authenticated) {
        document.getElementById('modalAuthView').style.display = 'none';
        document.getElementById('modalSignedInView').style.display = '';
        document.getElementById('modalUserLine').textContent = `${quotaState.user.display_name} (${quotaState.user.identifier})`;
        document.getElementById('modalPlanLine').textContent = `${quotaState.plan_name} • ${quotaState.remaining} of ${quotaState.limit} daily checks remaining`;
        document.getElementById('demoModalTitle').textContent = 'Your Exornet Account';
        document.getElementById('demoAuthModal').classList.add('open');
      } else {
        openAuthModal('register', customMsg);
      }
    }

    function closeAuthModal() {
      document.getElementById('demoAuthModal').classList.remove('open');
    }

    function setDemoAuthMode(mode) {
      demoAuthMode = mode;
      document.getElementById('dTabReg').classList.toggle('active', mode === 'register');
      document.getElementById('dTabLog').classList.toggle('active', mode === 'login');
      document.getElementById('dNameWrap').style.display = mode === 'register' ? '' : 'none';
      document.getElementById('dAuthSubmit').textContent = mode === 'register' ? 'Create Free Account (25/day)' : 'Sign In';
    }

    async function submitDemoAuth(e) {
      e.preventDefault();
      const errEl = document.getElementById('dAuthErr');
      errEl.style.display = 'none';
      const url = demoAuthMode === 'register' ? '/api/auth/register' : '/api/auth/login';
      const res = await fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-Exornet-FP': getClientFp() },
        body: JSON.stringify({
          display_name: document.getElementById('dAuthName').value.trim(),
          identifier: document.getElementById('dAuthIdent').value.trim(),
          password: document.getElementById('dAuthPass').value,
          fp: getClientFp()
        })
      });
      const data = await res.json();
      if (!data.ok) {
        errEl.textContent = data.error || 'Could not sign in.';
        errEl.style.display = 'block';
        return;
      }
      if (data.user?.display_name) {
        userName = data.user.display_name;
        localStorage.setItem('exornet-username', userName);
      }
      updateQuotaUI(data.quota);
      closeAuthModal();
    }

    async function activatePlusDemo() {
      const res = await fetch('/api/plan/select', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-Exornet-FP': getClientFp() },
        body: JSON.stringify({ plan: 'plus', fp: getClientFp() })
      });
      const data = await res.json();
      if (data.ok) {
        updateQuotaUI(data.quota);
        closeAuthModal();
      }
    }

    async function demoSignOut() {
      const res = await fetch('/api/auth/logout', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ fp: getClientFp() })
      });
      const data = await res.json();
      if (data.quota) updateQuotaUI(data.quota);
      closeAuthModal();
    }

    function applyModeChrome(mode) {
      activeMode = mode;
      document.getElementById('chatModeLabel').textContent = mode === 'scam' ? 'Verify a Scam / Message' : 'Verify a Product';
      document.getElementById('switchModeBtn').textContent = mode === 'scam' ? 'Switch to Product' : 'Switch to Scam';
      document.getElementById('chatInput').placeholder = mode === 'scam'
        ? 'Paste a suspicious message, ask a question, or attach a screenshot...'
        : 'Type barcode, batch code, price/seal note, or snap the back label...';
    }

    function showStage(name) {
      ['Welcome', 'Chooser', 'Chat'].forEach(s => {
        document.getElementById('stage' + s).classList.toggle('active', s === name);
      });
      const dock = document.getElementById('demoMobileDock');
      if (dock) dock.style.display = (name === 'Chat') ? 'none' : '';
      document.body.style.paddingBottom = (name === 'Chat') ? '0' : '';
      if (name === 'Chooser') {
        const baseQ = window.EXORNET_I18N ? window.EXORNET_I18N.t('chooser_title') : 'What would you like to do today?';
        document.getElementById('chooserGreeting').textContent = userName ? `${userName} — ${baseQ}` : baseQ;
      }
      if (name === 'Welcome') {
        document.getElementById('nameInput').value = userName;
      }
    }

    function completeWelcome(e) {
      e.preventDefault();
      userName = document.getElementById('nameInput').value.trim();
      if (userName) localStorage.setItem('exornet-username', userName);
      else localStorage.removeItem('exornet-username');
      showStage('Chooser');
    }

    function skipWelcome() {
      userName = '';
      localStorage.removeItem('exornet-username');
      showStage('Chooser');
    }

    function openChat(mode) {
      applyModeChrome(mode);
      clearAttachment();
      chatHistory = [];

      const stream = document.getElementById('chatStream');
      stream.innerHTML = '';
      const who = userName ? `Hi ${esc(userName)}! ` : 'Hi there! ';
      const intro = mode === 'scam'
        ? `${who}Paste any suspicious message, attach a screenshot, or ask me about EcoCash & Econet scams.`
        : `${who}Snap a photo of the barcode or neck batch code—or tell me the brand, price paid, and cap/label condition so I can score its authenticity honestly.`;

      stream.insertAdjacentHTML('beforeend', `
        <div class="msg-row bot">
          <div class="bot-bubble">${intro}</div>
        </div>
      `);

      const samples = mode === 'scam' ? SCAM_SAMPLES : PROD_SAMPLES;
      document.getElementById('quickPrompts').innerHTML = samples.map((s, idx) =>
        `<button type="button" class="chip" onclick="useSample(${idx})">${esc(s.label)}</button>`
      ).join('');

      showStage('Chat');
      document.getElementById('chatInput').focus();
    }

    function toggleMode() {
      openChat(activeMode === 'scam' ? 'product' : 'scam');
    }

    function useSample(idx) {
      const list = activeMode === 'scam' ? SCAM_SAMPLES : PROD_SAMPLES;
      document.getElementById('chatInput').value = list[idx].text;
      sendMessage();
    }

    function handleSuggestion(label) {
      const low = label.toLowerCase();
      if (low.includes('upload back barcode') || low.includes('snap back')) {
        document.getElementById('imagePicker').click();
        return;
      }
      if (low.includes('try a sample')) { useSample(0); return; }
      if (low.includes('starlink promo')) { applyModeChrome('scam'); useSample(0); return; }
      if (low.includes('mazoe 2l')) { applyModeChrome('product'); useSample(0); return; }
      if (low.includes('switch to product')) { openChat('product'); return; }
      if (low.includes('switch to scam')) { openChat('scam'); return; }
      document.getElementById('chatInput').value = label;
      sendMessage();
    }

    function onImagePicked(e) {
      const file = e.target.files?.[0];
      if (!file) return;
      attachedFile = file;
      const reader = new FileReader();
      reader.onload = () => {
        attachedDataUrl = reader.result;
        document.getElementById('attachThumb').src = attachedDataUrl;
        document.getElementById('attachName').textContent = file.name;
        document.getElementById('attachTip').textContent = activeMode === 'product'
          ? 'Tip: Back barcode or neck batch code gives the sharpest result'
          : 'Screenshot attached — add a note or press send';
        document.getElementById('attachPreview').classList.add('show');
      };
      reader.readAsDataURL(file);
    }

    function clearAttachment() {
      attachedFile = null;
      attachedDataUrl = '';
      document.getElementById('imagePicker').value = '';
      document.getElementById('attachPreview').classList.remove('show');
    }

    function autoGrow(el) {
      el.style.height = 'auto';
      el.style.height = Math.min(130, el.scrollHeight) + 'px';
    }

    function handleKey(e) {
      if (e.key === 'Enter' && !e.shiftKey) {
        e.preventDefault();
        sendMessage();
      }
    }

    function buildBotCardHtml(id, data, lang) {
      const idx = data.index;
      const fillWidth = Math.max(8, Math.min(100, Number(idx.score) || 0));
      const priv = data.privacy_redactions > 0
        ? `<div class="v-privacy" style="margin-bottom:0.65rem;">Privacy: ${data.privacy_redactions} sensitive code hidden before checking.</div>`
        : '';
      const advice = (data.guidance && data.guidance[lang]) ? data.guidance[lang] : (data.guidance?.en || idx.short);
      const langMeta = window.EXORNET_I18N?.LANGUAGES?.find(l => l.code === lang);
      const langName = langMeta ? langMeta.name : (data.lang_label || 'English');
      const actions = (data.quick_actions && data.quick_actions.length)
        ? `<div class="prod-quick-actions">${data.quick_actions.map(a => `<button type="button" class="chip prod-act-chip" onclick="handleSuggestion(${JSON.stringify(a).replace(/"/g, '&quot;')})">${esc(a)}</button>`).join('')}</div>`
        : '';

      return `
        <div class="idx-head">
          <span class="idx-pill ${esc(idx.color)}">${esc(idx.label)}</span>
          <span class="idx-num">Index ${idx.score} / 100</span>
        </div>
        <div class="spectrum-bar" aria-label="Risk index ${idx.score} of 100">
          <div class="spectrum-fill ${esc(idx.color)}" style="width:${fillWidth}%;"></div>
        </div>
        ${priv}
        <ul class="bot-signals">${(data.signals || []).slice(0, 3).map(s => `<li>${esc(s)}</li>`).join('')}</ul>
        <div class="bot-advice">${esc(advice)}</div>
        ${actions}
        <div class="bot-foot">
          <button type="button" class="lang-pill active" onclick="document.getElementById('langTriggerBtn')?.click()" title="Change language">${esc(langName)}</button>
          <span class="ai-meta">${esc(data.meta || '')}</span>
        </div>
      `;
    }

    function buildQuotaLimitCardHtml(data) {
      const isBurst = data.code === 'IP_BURST_BLOCKED' || data.code === 'IP_TEMP_BLOCKED';
      const pill = isBurst ? 'IP Fair-Use Cooldown' : (data.require_signin ? '10 Free Daily Checks Used' : 'Daily Plan Limit Reached');
      const color = isBurst ? 'amber' : 'orange';
      const btns = isBurst
        ? `<a href="/pricing" class="chip" style="min-height:34px;">Why am I paused?</a>`
        : `<button type="button" class="btn btn-primary" style="min-height:38px;padding:0.45rem 0.9rem;font-size:0.82rem;" onclick="openAuthOrPlans(${JSON.stringify(data.error || '').replace(/"/g, '&quot;')})">${data.require_signin ? 'Sign In Free (25/day)' : 'Upgrade Plan'}</button>
           <a href="/pricing" class="btn" style="min-height:38px;padding:0.45rem 0.9rem;font-size:0.82rem;">View Plans</a>`;
      return `
        <div class="idx-head">
          <span class="idx-pill ${color}">${esc(pill)}</span>
          <span class="idx-num">Anti-Abuse Shield</span>
        </div>
        <p style="font-size:0.9rem;color:var(--text-2);margin-bottom:0.85rem;">${esc(data.error || 'Daily check allowance reached.')}</p>
        <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">${btns}</div>
      `;
    }

    let tesseractPromise = null;
    function loadTesseract() {
      if (window.Tesseract) return Promise.resolve(window.Tesseract);
      if (tesseractPromise) return tesseractPromise;
      tesseractPromise = new Promise((resolve) => {
        const sc = document.createElement('script');
        sc.src = 'https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js';
        sc.async = true;
        sc.onload = () => resolve(window.Tesseract || null);
        sc.onerror = () => resolve(null);
        document.head.appendChild(sc);
      });
      return tesseractPromise;
    }

    let zxingPromise = null;
    function loadZXing() {
      if (window.ZXing) return Promise.resolve(window.ZXing);
      if (zxingPromise) return zxingPromise;
      zxingPromise = new Promise((resolve) => {
        const sc = document.createElement('script');
        sc.src = 'https://cdn.jsdelivr.net/npm/@zxing/library@0.21.3/umd/index.min.js';
        sc.async = true;
        const timer = setTimeout(() => resolve(null), 4000);
        sc.onload = () => { clearTimeout(timer); resolve(window.ZXing || null); };
        sc.onerror = () => { clearTimeout(timer); resolve(null); };
        document.head.appendChild(sc);
      });
      return zxingPromise;
    }

    // Contrast-enhanced grayscale prep helps Tesseract read batch stamps & printed text
    async function preprocessImageForOcr(dataUrl) {
      try {
        const img = new Image();
        img.src = dataUrl;
        await new Promise((r) => { img.onload = r; img.onerror = r; });
        if (!img.naturalWidth) return dataUrl;
        const maxW = 1100;
        const scale = Math.min(1.5, maxW / Math.max(img.naturalWidth, 1));
        const w = Math.max(1, Math.round(img.naturalWidth * scale));
        const h = Math.max(1, Math.round(img.naturalHeight * scale));
        const cv = document.createElement('canvas');
        cv.width = w; cv.height = h;
        const ctx = cv.getContext('2d');
        ctx.drawImage(img, 0, 0, w, h);
        const imData = ctx.getImageData(0, 0, w, h);
        const d = imData.data;
        for (let i = 0; i < d.length; i += 4) {
          const gray = 0.299 * d[i] + 0.587 * d[i + 1] + 0.114 * d[i + 2];
          const boosted = Math.max(0, Math.min(255, (gray - 128) * 1.35 + 128));
          d[i] = d[i + 1] = d[i + 2] = boosted;
        }
        ctx.putImageData(imData, 0, 0);
        return cv.toDataURL('image/png');
      } catch (_) {
        return dataUrl;
      }
    }

    async function extractImageSignals(dataUrl, mode, onStatus) {
      let detectedBarcode = '';
      let ocrText = '';

      // 1. Native BarcodeDetector (Chrome/Edge/Android) OR ZXing JS fallback (Firefox/Safari)
      if ('BarcodeDetector' in window) {
        try {
          onStatus('Scanning barcode & QR patterns...');
          const img = new Image();
          img.src = dataUrl;
          await new Promise(r => { img.onload = r; img.onerror = r; });
          const detector = new window.BarcodeDetector({ formats: ['ean_13', 'ean_8', 'upc_a', 'qr_code', 'code_128'] });
          const codes = await detector.detect(img);
          if (codes && codes.length) detectedBarcode = codes[0].rawValue || '';
        } catch (_) {}
      } else if (mode === 'product') {
        try {
          onStatus('Scanning barcode & QR patterns...');
          const ZX = await loadZXing();
          if (ZX && ZX.BrowserMultiFormatReader) {
            const reader = new ZX.BrowserMultiFormatReader();
            const img = new Image();
            img.src = dataUrl;
            await new Promise(r => { img.onload = r; img.onerror = r; });
            const res = await Promise.race([
              reader.decodeFromImageElement(img),
              new Promise((_, rej) => setTimeout(() => rej(new Error('timeout')), 2500))
            ]);
            if (res && res.getText) detectedBarcode = res.getText();
          }
        } catch (_) {}
      }

      // 2. Contrast-enhanced in-browser OCR via Tesseract.js (0 server tokens)
      try {
        onStatus(mode === 'product' ? 'Inspecting label text & batch stamps...' : 'Reading text inside your screenshot...');
        const [T, prepped] = await Promise.all([loadTesseract(), preprocessImageForOcr(dataUrl)]);
        if (T && T.recognize) {
          const res = await T.recognize(prepped, 'eng');
          ocrText = (res?.data?.text || '').replace(/\s+/g, ' ').trim();
        }
      } catch (_) {}

      return { ocrText, detectedBarcode };
    }

    function renderThinking(cardEl, label) {
      cardEl.innerHTML = `<div class="thinking-row"><span class="think-dots"><span></span><span></span><span></span></span><span>${esc(label)}</span></div>`;
    }

    async function sendMessage(e) {
      if (e) e.preventDefault();
      const input = document.getElementById('chatInput');
      const text = input.value.trim();
      const fileSnap = attachedFile;
      const imgSnap = attachedDataUrl;
      if (!text && !fileSnap) return;

      const stream = document.getElementById('chatStream');
      const imgHtml = imgSnap ? `<img src="${imgSnap}" class="user-img-preview" alt="Uploaded attachment">` : '';
      const txtHtml = text ? esc(text) : `<span style="color:var(--text-2);font-size:0.84rem;">Attached: ${esc(fileSnap.name)}</span>`;
      stream.insertAdjacentHTML('beforeend', `<div class="msg-row user"><div class="user-bubble">${imgHtml}${txtHtml}</div></div>`);

      const curLang = window.EXORNET_I18N ? window.EXORNET_I18N.getLang() : 'en';
      chatHistory.push({ role: 'user', text: text || `[Image: ${fileSnap ? fileSnap.name : 'upload'}]` });

      input.value = '';
      input.style.height = '40px';
      clearAttachment();
      document.getElementById('quickPrompts').innerHTML = '';

      const id = ++msgCounter;
      stream.insertAdjacentHTML('beforeend', `<div class="msg-row bot"><div class="bot-bubble" id="bot-${id}"></div></div>`);
      const card = document.getElementById('bot-' + id);
      renderThinking(card, fileSnap ? 'Inspecting uploaded image...' : (activeMode === 'scam' ? 'Analyzing message & checking scam patterns...' : 'Checking barcode, batch & product rules...'));
      stream.scrollTop = stream.scrollHeight;

      const btn = document.getElementById('sendBtn');
      btn.disabled = true;
      const startedAt = performance.now();

      try {
        let ocrText = '';
        let detectedBarcode = '';
        if (imgSnap) {
          const extracted = await extractImageSignals(imgSnap, activeMode, (msg) => renderThinking(card, msg));
          ocrText = extracted.ocrText;
          detectedBarcode = extracted.detectedBarcode;
          renderThinking(card, activeMode === 'scam' ? 'Scoring risk index from extracted text...' : 'Verifying label, barcode & Zimbabwe registry...');
        }

        const fp = getClientFp();
        const payload = {
          mode: activeMode,
          lang: curLang,
          message: text,
          ocr_text: ocrText,
          detected_barcode: detectedBarcode,
          username: userName,
          has_image: !!fileSnap,
          image_name: fileSnap ? fileSnap.name : '',
          fp,
          history: chatHistory.slice(-6)
        };

        const res = await fetch('/api/chat', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-Exornet-FP': fp },
          body: JSON.stringify(payload)
        });
        const data = await res.json();
        if (data.quota) updateQuotaUI(data.quota);

        const minWait = (data.reply_type === 'chat' || res.status === 429) ? 380 : 860;
        const elapsed = performance.now() - startedAt;
        if (elapsed < minWait) {
          await new Promise(r => setTimeout(r, minWait - elapsed));
        }

        if (res.status === 429) {
          card.innerHTML = buildQuotaLimitCardHtml(data);
          if (data.require_signin) openAuthModal('register', data.error);
        } else if (data.ok) {
          card.style.color = '';
          if (data.switch_mode) {
            applyModeChrome(data.switch_mode);
          } else if (data.mode && data.mode !== activeMode) {
            applyModeChrome(data.mode);
          }

          if (data.reply_type === 'chat') {
            const sugHtml = (data.suggestions && data.suggestions.length)
              ? `<div class="chips" style="margin:0.75rem 0 0;">${data.suggestions.map(s => `<button type="button" class="chip" style="min-height:32px;font-size:0.76rem;" onclick="handleSuggestion(${JSON.stringify(s).replace(/"/g, '&quot;')})">${esc(s)}</button>`).join('')}</div>`
              : '';
            card.innerHTML = `<div>${esc(data.text)}</div>${sugHtml}`;
            chatHistory.push({ role: 'bot', text: data.text });
          } else {
            const replyLang = data.lang || curLang || 'en';
            msgStore[id] = { data, lang: replyLang };
            card.innerHTML = buildBotCardHtml(id, data, replyLang);
            chatHistory.push({
              role: 'bot',
              brand: data.detected_brand || '',
              text: `${data.product_label || ''} ${data.index.label} (${data.index.score}/100)`.trim(),
              verdict: {
                score: data.index.score,
                label: data.index.label,
                signals: data.signals,
                guidance: data.guidance,
                safe_action: data.safe_action
              }
            });
          }
        } else {
          card.textContent = data.error || 'Could not complete check. Please try again.';
        }
      } catch (err) {
        card.textContent = 'Connection issue. Please try again.';
      } finally {
        btn.disabled = false;
        stream.scrollTop = stream.scrollHeight;
      }
    }

    document.getElementById('demoAuthModal').addEventListener('click', (e) => {
      if (e.target.id === 'demoAuthModal') closeAuthModal();
    });

    window.addEventListener('exornet:langchange', () => {
      if (document.getElementById('stageChooser').classList.contains('active')) showStage('Chooser');
    });

    refreshQuota();
    if (userName) showStage('Chooser');
  </script>
</body>
</html>
