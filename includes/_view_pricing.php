<?php
/**
 * _view_pricing.php — Transparent Zimbabwean Plans & AI Cost-Protection Architecture.
 * 10 Free Daily Guest Checks -> Free Account (25/day) -> Exornet Plus ($2/mo) -> Business Shield ($19/mo).
 */
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EXORNET — Plans &amp; Fair-Use Protection</title>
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
        <a href="/demo" class="nav-item" data-i18n="nav_demo">Live Demo</a>
        <a href="/pricing" class="nav-item active" data-i18n="nav_plans">Plans</a>
        <a href="/video" class="nav-item" data-i18n="nav_video">Video</a>
        <a href="/deck" class="nav-item" data-i18n="nav_deck">Slide Deck</a>
        <a href="/?nosplash=1#team" class="nav-item" data-i18n="nav_team">Team</a>
      </nav>

      <div class="nav-right">
        <div id="langPickerMount"></div>
        <button id="themeToggleBtn" class="icon-btn" aria-label="Toggle theme">
          <svg class="sun-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
          <svg class="moon-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
        </button>
      </div>
    </div>
  </header>

  <main class="wrap">
    <section class="section" style="padding-top:clamp(2.4rem,5vw,3.6rem);">
      <div class="pricing-head">
        <div>
          <div class="eyebrow"><span class="live-dot"></span>SUSTAINABLE AI ACCESS</div>
          <h1 class="hero-h1" style="font-size:clamp(2rem,4.5vw,2.9rem);margin-bottom:0.65rem;">Free for everyday checks. Built to scale responsibly.</h1>
          <p style="color:var(--text-2);font-size:0.98rem;max-width:650px;">
            Start immediately with <strong>10 free checks per day</strong>—no sign-in needed. Create a free account for more daily checks, or upgrade for high-volume personal and retail protection via EcoCash or USD.
          </p>
        </div>
        <div id="pricingStatusBar" class="quota-status-card">
          <div class="quota-status-label">YOUR CURRENT PLAN</div>
          <div id="pricingPlanName" class="quota-status-val">Loading...</div>
          <div id="pricingQuotaLine" class="quota-status-sub">Checking daily balance...</div>
          <div id="pricingAuthActions" style="margin-top:0.75rem;display:flex;gap:0.45rem;flex-wrap:wrap;"></div>
        </div>
      </div>

      <div class="pricing-grid">
        <article class="plan-card">
          <div class="plan-tier">STARTER • NO ACCOUNT</div>
          <h2 class="plan-name">Guest &amp; Free Account</h2>
          <div class="plan-price">$0 <span>/ month</span></div>
          <p class="plan-desc">Essential scam &amp; product safety for everyday Zimbabwean citizens.</p>
          <ul class="plan-list">
            <li><strong>10 free checks / day</strong> as Guest (no sign-in)</li>
            <li><strong>25 free checks / day</strong> once you sign in free</li>
            <li>All 16 official languages of Zimbabwe</li>
            <li>On-device OCR &amp; barcode scanning</li>
            <li>IP &amp; device fair-use protection</li>
          </ul>
          <div class="plan-foot">
            <a href="/demo" class="btn" style="width:100%;">Start Checking Free →</a>
          </div>
        </article>

        <article class="plan-card featured">
          <div class="plan-badge">MOST POPULAR</div>
          <div class="plan-tier">PERSONAL &amp; FAMILY</div>
          <h2 class="plan-name">Exornet Plus</h2>
          <div class="plan-price">$2 <span>/ month • EcoCash / ZiG</span></div>
          <p class="plan-desc">For active shoppers, families, and frequent mobile-money users.</p>
          <ul class="plan-list">
            <li><strong>250 checks / day</strong> across messages &amp; products</li>
            <li>Priority <strong>CAIMEx</strong> deep reasoning on tricky scams</li>
            <li>Guided multi-angle bottle &amp; label inspections</li>
            <li>Higher AI token ceiling with instant cache hits</li>
            <li>Priority access to upcoming WhatsApp &amp; USSD</li>
          </ul>
          <div class="plan-foot">
            <button type="button" class="btn btn-primary" style="width:100%;" onclick="selectPlan('plus')">Activate Plus (Demo Preview)</button>
          </div>
        </article>

        <article class="plan-card">
          <div class="plan-tier">SHOPS, PHARMACIES &amp; BRANDS</div>
          <h2 class="plan-name">Business Shield</h2>
          <div class="plan-price">$19 <span>/ month • EcoCash / Invoice</span></div>
          <p class="plan-desc">Built for tuck-shops, wholesalers, pharmacies, and local Zimbabwean brands.</p>
          <ul class="plan-list">
            <li><strong>2,000 daily fair-use checks</strong> for staff &amp; stock intake</li>
            <li>Wholesale lot, barcode &amp; cloned-hologram velocity alerts</li>
            <li>Counterfeit hotspot alerts (CPC / MCAZ / SAZ ready)</li>
            <li>Protected API access for POS &amp; supply checks</li>
            <li>Dedicated anti-abuse rate tier &amp; brand onboarding</li>
          </ul>
          <div class="plan-foot">
            <button type="button" class="btn" style="width:100%;" onclick="selectPlan('business')">Activate Business (Demo Preview)</button>
          </div>
        </article>
      </div>

      <div id="planToast" class="plan-toast" role="status" aria-live="polite"></div>

      <!-- Transparent Anti-Abuse & Token-Cost Protection Architecture -->
      <div class="section" style="padding-bottom:1.5rem;">
        <div class="section-head">
          <div class="eyebrow">SMART AI COST &amp; ABUSE SHIELD</div>
          <h2 class="section-title">How we stop token drain &amp; quota bypass</h2>
        </div>
        <div class="info-grid-3">
          <div class="info-tile">
            <div class="hub-num">LAYER 01</div>
            <h3>IP, Subnet &amp; Device Binding</h3>
            <p>Guest limits combine salted IP hashes, /24 subnet tracking, HttpOnly signed cookies, and browser fingerprints—clearing cookies or opening Incognito cannot reset your 10 free daily checks.</p>
          </div>
          <div class="info-tile">
            <div class="hub-num">LAYER 02</div>
            <h3>Burst Throttle &amp; IP Cooldown</h3>
            <p>Sliding-window rate limits catch rapid-fire scripts (&gt;12 checks in 15s) and escalate temporary IP pauses (45s → 5m → 30m) plus max 3 free sign-ups per IP per day.</p>
          </div>
          <div class="info-tile">
            <div class="hub-num">LAYER 03</div>
            <h3>Zero-Token Edge &amp; AI Fuse</h3>
            <p>Deterministic rules and SQLite response caching answer common checks at 0 tokens, while a per-IP live CAIMEx token fuse ensures no single user can ever drain AI credits.</p>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- Clean Auth Modal -->
  <div id="authModal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="authModalTitle">
    <div class="modal-card">
      <div class="modal-head">
        <div>
          <div class="eyebrow" style="margin-bottom:0.2rem;">EXORNET ACCOUNT</div>
          <h2 id="authModalTitle" style="font-family:var(--font-display);font-size:1.35rem;">Sign in or create free account</h2>
        </div>
        <button type="button" class="icon-btn" onclick="closeAuthModal()" aria-label="Close">✕</button>
      </div>
      <div class="auth-tabs">
        <button type="button" id="tabRegister" class="auth-tab active" onclick="setAuthMode('register')">Create Free Account</button>
        <button type="button" id="tabLogin" class="auth-tab" onclick="setAuthMode('login')">Sign In</button>
      </div>
      <form id="pricingAuthForm" onsubmit="submitAuth(event)">
        <div id="authNameWrap" style="margin-bottom:0.75rem;">
          <label class="field-label" for="authName">Display Name</label>
          <input id="authName" class="field-input" maxlength="28" placeholder="e.g. Mphathisi">
        </div>
        <div style="margin-bottom:0.75rem;">
          <label class="field-label" for="authIdent">Email or Zimbabwe Phone</label>
          <input id="authIdent" class="field-input" required placeholder="e.g. 0771234567 or you@example.com">
        </div>
        <div style="margin-bottom:0.85rem;">
          <label class="field-label" for="authPass">Password (min 6 characters)</label>
          <input id="authPass" type="password" class="field-input" required minlength="6" placeholder="••••••••">
        </div>
        <div id="authError" class="auth-err" style="display:none;"></div>
        <button type="submit" id="authSubmitBtn" class="btn btn-primary" style="width:100%;">Create Free Account (25/day)</button>
      </form>
    </div>
  </div>

  <nav class="mobile-dock" aria-label="Mobile Navigation">
    <a href="/?nosplash=1" class="dock-link">
      <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
      <span>Home</span>
    </a>
    <a href="/demo" class="dock-link">
      <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
      <span data-i18n="nav_demo">Demo</span>
    </a>
    <a href="/pricing" class="dock-link active">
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
    let authMode = 'register';
    let currentQuota = null;
    let pendingPlan = '';

    function getClientFp() {
      const raw = [navigator.userAgent, screen.width, screen.height, screen.colorDepth, Intl.DateTimeFormat().resolvedOptions().timeZone || '', navigator.language, navigator.hardwareConcurrency || 0].join('|');
      let h = 2166136261;
      for (let i = 0; i < raw.length; i++) { h ^= raw.charCodeAt(i); h = Math.imul(h, 16777619); }
      return 'fp_' + (h >>> 0).toString(16);
    }

    function showToast(msg, isErr = false) {
      const el = document.getElementById('planToast');
      el.textContent = msg;
      el.className = 'plan-toast show' + (isErr ? ' err' : '');
      setTimeout(() => el.classList.remove('show'), 4500);
    }

    function openAuthModal(mode = 'register') {
      setAuthMode(mode);
      document.getElementById('authError').style.display = 'none';
      document.getElementById('authModal').classList.add('open');
      setTimeout(() => document.getElementById(mode === 'register' ? 'authName' : 'authIdent').focus(), 60);
    }

    function closeAuthModal() {
      document.getElementById('authModal').classList.remove('open');
    }

    function setAuthMode(mode) {
      authMode = mode;
      document.getElementById('tabRegister').classList.toggle('active', mode === 'register');
      document.getElementById('tabLogin').classList.toggle('active', mode === 'login');
      document.getElementById('authNameWrap').style.display = mode === 'register' ? '' : 'none';
      document.getElementById('authSubmitBtn').textContent = mode === 'register' ? 'Create Free Account (25/day)' : 'Sign In';
    }

    async function loadQuota() {
      try {
        const res = await fetch('/api/quota?fp=' + encodeURIComponent(getClientFp()));
        const data = await res.json();
        if (!data.ok) return;
        currentQuota = data.quota;
        document.getElementById('pricingPlanName').textContent = currentQuota.authenticated
          ? `${currentQuota.user.display_name} • ${currentQuota.plan_name}`
          : 'Free Guest (No Sign-In)';
        document.getElementById('pricingQuotaLine').textContent = `${currentQuota.remaining} of ${currentQuota.limit} daily checks remaining (${currentQuota.day})`;
        const box = document.getElementById('pricingAuthActions');
        if (currentQuota.authenticated) {
          box.innerHTML = `<a href="/demo" class="chip" style="min-height:32px;font-size:0.76rem;">Open Demo →</a><button type="button" class="chip" style="min-height:32px;font-size:0.76rem;" onclick="signOut()">Sign out</button>`;
        } else {
          box.innerHTML = `<button type="button" class="btn btn-primary" style="min-height:34px;padding:0.35rem 0.8rem;font-size:0.78rem;" onclick="openAuthModal('register')">Create Free Account</button><button type="button" class="chip" style="min-height:34px;font-size:0.78rem;" onclick="openAuthModal('login')">Sign In</button>`;
        }
      } catch (_) {}
    }

    async function submitAuth(e) {
      e.preventDefault();
      const errEl = document.getElementById('authError');
      errEl.style.display = 'none';
      const url = authMode === 'register' ? '/api/auth/register' : '/api/auth/login';
      const body = {
        display_name: document.getElementById('authName').value.trim(),
        identifier: document.getElementById('authIdent').value.trim(),
        password: document.getElementById('authPass').value,
        fp: getClientFp()
      };
      const res = await fetch(url, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-Exornet-FP': getClientFp() }, body: JSON.stringify(body) });
      const data = await res.json();
      if (!data.ok) {
        errEl.textContent = data.error || 'Unable to continue.';
        errEl.style.display = 'block';
        return;
      }
      if (data.user?.display_name) localStorage.setItem('exornet-username', data.user.display_name);
      closeAuthModal();
      await loadQuota();
      if (pendingPlan) {
        const p = pendingPlan; pendingPlan = '';
        await selectPlan(p);
      } else {
        showToast(`Signed in as ${data.user.display_name} — ${data.quota.limit} daily checks active.`);
      }
    }

    async function signOut() {
      await fetch('/api/auth/logout', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ fp: getClientFp() }) });
      await loadQuota();
      showToast('Signed out. Back to Guest (10 free checks/day).');
    }

    async function selectPlan(plan) {
      if (!currentQuota || !currentQuota.authenticated) {
        pendingPlan = plan;
        openAuthModal('register');
        return;
      }
      const res = await fetch('/api/plan/select', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-Exornet-FP': getClientFp() },
        body: JSON.stringify({ plan, fp: getClientFp() })
      });
      const data = await res.json();
      if (!data.ok) { showToast(data.error || 'Could not switch plan.', true); return; }
      await loadQuota();
      showToast(`${data.quota.plan_name} active (${data.quota.limit} checks/day). ${data.note || ''}`);
    }

    document.getElementById('authModal').addEventListener('click', (e) => { if (e.target.id === 'authModal') closeAuthModal(); });
    loadQuota();
  </script>
</body>
</html>
