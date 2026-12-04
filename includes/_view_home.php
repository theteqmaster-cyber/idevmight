<?php
/**
 * _view_home.php — 1.2s EXORNET Decoy Splash → Clean, Ordered Public Dashboard.
 */
$skipSplash = isset($_GET['nosplash']);
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EXORNET — Consumer Trust &amp; Quality Shield for Zimbabwe</title>
  <meta name="description" content="Verify suspicious EcoCash/Econet messages and authenticate drinks, cosmetics, and medicines in seconds right from our web app.">
  <link rel="icon" type="image/svg+xml" href="/assets/logo.svg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500;600&family=Outfit:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/exornet.css">
</head>
<body>
  <div id="scrollProgress" class="scroll-progress" aria-hidden="true"></div>
  <img id="ambientEmblem" src="/assets/logo.svg" alt="" class="ambient-emblem" aria-hidden="true">
  <?php if (!$skipSplash): ?>
  <!-- 1.2-Second EXORNET Decoy Opening Reveal -->
  <div id="decoySplash" class="decoy-splash" role="presentation" title="Click to continue">
    <div class="decoy-inner">
      <img src="/assets/logo.svg" alt="EXORNET Shield" class="decoy-shield">
      <div class="decoy-wordmark">EXORNET</div>
      <div class="decoy-tagline">Nothing for us without us</div>
      <div class="decoy-bar"><div class="decoy-bar-fill"></div></div>
    </div>
  </div>
  <?php endif; ?>

  <header class="site-header">
    <div class="wrap nav-bar">
      <a href="/?nosplash=1" class="brand-lockup">
        <img src="/assets/logo.svg" alt="EXORNET" width="28" height="28">
        <span>EXORNET</span>
      </a>

      <nav class="nav-links" aria-label="Primary">
        <a href="/demo" class="nav-item" data-i18n="nav_demo">Live Demo</a>
        <a href="/pricing" class="nav-item" data-i18n="nav_plans">Plans</a>
        <a href="/video" class="nav-item" data-i18n="nav_video">Video</a>
        <a href="/deck" class="nav-item" data-i18n="nav_deck">Slide Deck</a>
        <a href="#team" class="nav-item" data-i18n="nav_team">Team</a>
      </nav>

      <div class="nav-right">
        <div id="langPickerMount"></div>
        <button id="themeToggleBtn" class="icon-btn" aria-label="Toggle theme" title="Toggle light or dark mode">
          <svg class="sun-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
          <svg class="moon-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
        </button>
      </div>
    </div>
  </header>

  <main>
    <!-- Full-Spread Borderless Hero Banner (Crisp Unblurred 2.5s Crossfade + Shimmer Preload) -->
    <section class="hero-stage">
      <div class="hero-bg-layer" aria-hidden="true">
        <div class="hero-rotator" id="heroRotator">
          <div class="hero-skeleton skeleton-shimmer">
            <div class="hero-skeleton-line" style="width:45%;"></div>
            <div class="hero-skeleton-line" style="width:72%;"></div>
          </div>
          <div class="hero-slide active" data-caption="01 / Fake Econet SIM &amp; Data Phishing Trap">
            <img src="/assets/media/hero_scam_sim.jpg" alt="Real Econet Wireless warning against fake SIM reward phishing site" decoding="async" fetchpriority="high">
          </div>
          <div class="hero-slide" data-caption="02 / Seized Counterfeit Drinks &amp; Groceries in Zimbabwe">
            <img src="/assets/media/hero_counterfeit_raid.jpg" alt="Zimbabwe enforcement seizure of counterfeit cooking oil, drinks, and groceries" decoding="async">
          </div>
          <div class="hero-slide" data-caption="03 / Forwarded WhatsApp Free-Data Scam Alert">
            <img src="/assets/media/hero_whatsapp_scam.jpg" alt="Real Econet Wireless alert against forwarded WhatsApp ZiG data scam" decoding="async">
          </div>
          <div class="hero-slide" data-caption="04 / CPC Zimbabwe Repackaged Counterfeit Crackdown">
            <img src="/assets/media/hero_cpc_seizure.jpg" alt="Consumer Protection Commission Zimbabwe counterfeit sugar crackdown" decoding="async">
          </div>
        </div>
        <div class="hero-scrim"></div>
      </div>

      <div class="wrap hero-content">
        <div class="hero-copy">
          <div class="eyebrow"><span class="live-dot"></span>EXORNET • ZIMBABWE</div>
          <h1 class="hero-h1" data-i18n="hero_h1">Stop scams &amp; fake goods before they cost you.</h1>
          <p class="hero-lead" data-i18n="hero_lead">
            Exornet is Zimbabwe's consumer safety shield—check suspicious messages and verify drinks, cosmetics, or medicines in seconds across all 16 official languages.
          </p>
          <div class="cta-row">
            <a href="/demo" class="btn btn-primary" data-i18n="cta_demo">Check a Message or Product →</a>
            <a href="/video" class="btn" data-i18n="cta_video">Watch Demo Video</a>
            <a href="/deck" class="btn" data-i18n="cta_deck">Slide Deck</a>
          </div>

          <div id="heroCaptionBar" class="hero-caption-bar">
            <span id="heroCaption" class="hero-caption-text">01 / Fake Econet SIM &amp; Data Phishing Trap</span>
            <div class="hero-dots" role="tablist" aria-label="Showcase slides">
              <button type="button" class="hero-dot active" aria-label="Slide 1"></button>
              <button type="button" class="hero-dot" aria-label="Slide 2"></button>
              <button type="button" class="hero-dot" aria-label="Slide 3"></button>
              <button type="button" class="hero-dot" aria-label="Slide 4"></button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <div class="wrap">

    <!-- Ordered Quick Hub -->
    <section class="section" aria-labelledby="hubHeading">
      <div class="section-head reveal">
        <div class="eyebrow">QUICK ACCESS</div>
        <h2 id="hubHeading" class="section-title" data-i18n="hub_title">Explore Exornet</h2>
      </div>

      <div class="hub-grid">
        <a href="/demo" class="hub-card reveal">
          <div class="hub-top">
            <span class="hub-num">01</span>
            <span class="hub-arrow">↗</span>
          </div>
          <h3 class="hub-title">Live Demo</h3>
          <p class="hub-desc">Chat with Exornet to check suspicious messages, screenshots, or products with a clear color-coded risk index across all 16 official languages of Zimbabwe.</p>
        </a>

        <a href="/video" class="hub-card reveal reveal-d1">
          <div class="hub-top">
            <span class="hub-num">02</span>
            <span class="hub-arrow">↗</span>
          </div>
          <h3 class="hub-title">Submission Video</h3>
          <p class="hub-desc">Watch our guided walkthrough showcasing live scam protection, counterfeit product checks, and how Exornet works end-to-end.</p>
        </a>

        <a href="/deck" class="hub-card reveal reveal-d2">
          <div class="hub-top">
            <span class="hub-num">03</span>
            <span class="hub-arrow">↗</span>
          </div>
          <h3 class="hub-title">Slide Deck</h3>
          <p class="hub-desc">Step through our clean 5-slide overview featuring the verification architecture animation and real-world Zimbabwean impact.</p>
        </a>

        <a href="https://github.com/theteqmaster-cyber/exornet" target="_blank" rel="noopener noreferrer" class="hub-card reveal reveal-d3">
          <div class="hub-top">
            <span class="hub-num">04</span>
            <span class="hub-arrow">↗</span>
          </div>
          <h3 class="hub-title">GitHub Repository</h3>
          <p class="hub-desc">Browse the clean PHP, SQLite, and Cassava AI CAIMEx source code along with our automated verification suite.</p>
        </a>
      </div>
    </section>

    <!-- About the Project -->
    <section class="section" id="about" aria-labelledby="aboutHeading">
      <div class="section-head reveal">
        <div class="eyebrow">ABOUT THE PROJECT</div>
        <h2 id="aboutHeading" class="section-title" data-i18n="about_title">Why Exornet exists</h2>
        <p style="color:var(--text-2);font-size:0.96rem;max-width:680px;margin-top:0.5rem;">
          Across Zimbabwe, mobile-wallet phishing drains hard-earned money while counterfeit drinks, cosmetics, and medicines quietly harm families. Exornet turns verification into one simple habit anyone can use in seconds.
        </p>
      </div>

      <div class="info-grid-3">
        <div class="info-tile reveal">
          <div class="hub-num">PILLAR 01</div>
          <h3>Message &amp; Scam Shield</h3>
          <p>Detects spoofed personal numbers pretending to be official EcoCash/Econet shortcodes, phishing links, and PIN traps—hiding sensitive PINs before checking.</p>
        </div>

        <div class="info-tile reveal reveal-d1">
          <div class="hub-num">PILLAR 02</div>
          <h3>Product Quality Shield</h3>
          <p>Checks retail EAN-13 barcode math, factory lot patterns, cloned hologram QR velocity across cities, wholesale floor prices, and banned cosmetic ingredients.</p>
        </div>

        <div class="info-tile reveal reveal-d2">
          <div class="hub-num">PILLAR 03</div>
          <h3>Clear Color Risk Index</h3>
          <p>Instead of confusing jargon or long essays, every check returns a calm 5-color likelihood score with 2–3 crisp reasons across all 16 official languages of Zimbabwe.</p>
        </div>
      </div>

      <div class="evidence-band reveal">
        <div class="stat-row">
          <div class="stat-card reveal reveal-scale">
            <div class="stat-num" data-count-to="21" data-suffix="%" data-decimals="0">21%</div>
            <div class="stat-lbl">Consumers unknowingly used counterfeit goods</div>
          </div>
          <div class="stat-card reveal reveal-scale reveal-d1">
            <div class="stat-num" data-count-to="1.2" data-prefix="$" data-suffix="B" data-decimals="1">$1.2B</div>
            <div class="stat-lbl">Estimated annual revenue lost to counterfeits</div>
          </div>
          <div class="stat-card reveal reveal-scale reveal-d2">
            <div class="stat-num" data-count-to="8.12" data-suffix="%" data-decimals="2">8.12%</div>
            <div class="stat-lbl">Of Zimbabwe GDP impacted by fake goods</div>
          </div>
        </div>

        <div class="evidence-pair">
          <div class="evidence-shot skeleton-shimmer">
            <img src="/assets/media/evidence_invest_scam.jpg" alt="Real Econet Wireless alert against bogus investment scam" loading="lazy" decoding="async">
          </div>
          <div class="evidence-shot skeleton-shimmer">
            <img src="/assets/media/evidence_zim_stats.png" alt="Zimbabwe fight against counterfeits verified statistics" loading="lazy" decoding="async">
          </div>
        </div>
      </div>

      <div class="roadmap-note reveal">
        <span><strong style="color:var(--text);">Built today:</strong> Conversational Web &amp; Mobile Web App — <strong>10 free daily checks</strong> without sign-in, protected by IP &amp; AI fair-use shields.</span>
        <a href="/pricing" style="font-family:var(--font-mono);font-size:0.74rem;color:var(--accent);font-weight:600;">VIEW PLANS &amp; PLUS ($2/MO) →</a>
      </div>
      <div class="roadmap-note reveal" style="margin-top:0.65rem;">
        <span><strong style="color:var(--text);">Next channels:</strong> Expanding beyond web to reach zero-data feature phones and chat apps.</span>
        <span style="font-family:var(--font-mono);font-size:0.74rem;color:var(--text-3);">FUTURE ROADMAP: WHATSAPP BOT &amp; ZERO-DATA USSD</span>
      </div>
    </section>

    <!-- Who Exornet Seeks to Help -->
    <section class="section" id="impact" aria-labelledby="whoHeading">
      <div class="section-head reveal">
        <div class="eyebrow">WHO IT HELPS</div>
        <h2 id="whoHeading" class="section-title" data-i18n="who_title">Designed for everyday Zimbabwe</h2>
      </div>

      <div class="who-grid">
        <div class="info-tile reveal reveal-left">
          <div class="hub-num">01 • CITIZENS &amp; FAMILIES</div>
          <h3>Everyday Consumers</h3>
          <p>Protects parents, students, and grandparents from losing mobile money to fake promos—and helps households avoid unsafe drinks, creams, and medicines.</p>
        </div>

        <div class="info-tile reveal reveal-right reveal-d1">
          <div class="hub-num">02 • SMALL BUSINESSES</div>
          <h3>Vendors &amp; Tuck-Shop Owners</h3>
          <p>Gives informal traders a fast way to verify suspicious Cash-In messages before handing over goods or cash, and spot questionable wholesale stock early.</p>
        </div>

        <div class="info-tile reveal reveal-left reveal-d1">
          <div class="hub-num">03 • LOCAL INDUSTRY</div>
          <h3>Zimbabwean Brands &amp; Makers</h3>
          <p>Helps genuine local food, beverage, and cosmetic producers catch counterfeit batches and photocopied stickers hurting their reputation and revenue.</p>
        </div>

        <div class="info-tile reveal reveal-right reveal-d2">
          <div class="hub-num">04 • NATIONAL STANDARDS</div>
          <h3>Telecom &amp; Quality Ecosystems</h3>
          <p>Creates structured early-warning signals that complement consumer protection work alongside Econet, CPC, MCAZ, and SAZ.</p>
        </div>
      </div>
    </section>

    <!-- Seamless Negative-Space EXORNET Shield Interlude (Text-Free Brand Moment) -->
    <section class="brand-interlude reveal reveal-scale" aria-label="EXORNET Brand Emblem">
      <div class="brand-art-stage">
        <img id="brandParallaxImg" src="/assets/exornet_cover.jpg" alt="EXORNET Minimalist Shield Mark" class="brand-cover-dark" loading="lazy" decoding="async">
        <div class="brand-cover-light">
          <img src="/assets/logo.svg" alt="EXORNET Shield" width="64" height="64" style="filter:invert(0.85) hue-rotate(150deg);">
          <span style="font-family:var(--font-display);font-size:1.7rem;font-weight:700;letter-spacing:0.32em;padding-left:0.32em;color:var(--text);">EXORNET</span>
        </div>
      </div>
    </section>

    <!-- Ordered Team Section -->
    <section class="section" id="team" aria-labelledby="teamHeading">
      <div class="section-head reveal">
        <div class="eyebrow">ABOUT THE TEAM</div>
        <h2 id="teamHeading" class="section-title" data-i18n="team_title">Built by four builders</h2>
      </div>

      <div class="team-grid">
        <article class="team-card lead reveal">
          <div class="avatar">MN</div>
          <div><h3 class="team-name">Mphathisi Ndlovu</h3></div>
          <span class="team-role">Team Leader</span>
        </article>

        <article class="team-card reveal reveal-d1">
          <div class="avatar">VM</div>
          <div><h3 class="team-name">Vongai Mukwakwambi</h3></div>
          <span class="team-role">Team Member</span>
        </article>

        <article class="team-card reveal reveal-d2">
          <div class="avatar">SK</div>
          <div><h3 class="team-name">Siyabonga Khumalo</h3></div>
          <span class="team-role">Team Member</span>
        </article>

        <article class="team-card reveal reveal-d3">
          <div class="avatar">DN</div>
          <div><h3 class="team-name">Denise Ncube</h3></div>
          <span class="team-role">Team Member</span>
        </article>
      </div>
    </section>
    </div>
  </main>

  <nav class="mobile-dock" aria-label="Mobile Navigation">
    <a href="/?nosplash=1" class="dock-link active">
      <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
      <span>Home</span>
    </a>
    <a href="/demo" class="dock-link">
      <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
      <span data-i18n="nav_demo">Demo</span>
    </a>
    <a href="/video" class="dock-link">
      <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="5 3 19 12 5 21 5 3"/></svg>
      <span data-i18n="nav_video">Video</span>
    </a>
    <a href="/deck" class="dock-link">
      <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
      <span data-i18n="nav_deck">Deck</span>
    </a>
  </nav>

  <footer class="site-footer">
    <div class="wrap footer-row">
      <span>EXORNET • Zimbabwe • 2026<a href="/?teqmaster" class="secret-dot" aria-label="Team Access">.</a></span>
      <span>Built for Econet E-Novate 2026</span>
    </div>
  </footer>

  <script src="/assets/exornet_i18n.js"></script>
  <script src="/assets/exornet.js"></script>
</body>
</html>
