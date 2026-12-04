<?php
/**
 * _view_home.php — 1.2s EXORNET Decoy Splash → Clean, Ordered Public Showcase Dashboard.
 */
$skipSplash = isset($_GET['nosplash']);
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EXORNET — Consumer Trust &amp; Quality Shield for Zimbabwe</title>
  <meta name="description" content="Verify suspicious EcoCash/Econet messages and authenticate drinks, cosmetics, and medicines in seconds across Web, WhatsApp, and *151*9# USSD.">
  <link rel="icon" type="image/svg+xml" href="/assets/logo.svg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500;600&family=Outfit:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/exornet.css">
</head>
<body>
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
        <a href="/demo" class="nav-item">Live Demo</a>
        <a href="/deck" class="nav-item">Slide Deck</a>
        <a href="#team" class="nav-item">Team</a>
        <a href="https://github.com/theteqmaster-cyber/exornet" target="_blank" rel="noopener noreferrer" class="nav-item">GitHub ↗</a>
      </nav>

      <div class="nav-right">
        <button id="themeToggleBtn" class="icon-btn" aria-label="Toggle theme" title="Toggle light or dark mode">
          <svg class="sun-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
          <svg class="moon-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
        </button>
      </div>
    </div>
  </header>

  <main class="wrap">
    <!-- Hero -->
    <section class="hero-block">
      <div class="eyebrow">EXORNET • ZIMBABWE</div>
      <h1 class="hero-h1">Verify before you trust.</h1>
      <p class="hero-lead">
        Got a suspicious EcoCash or Econet message? Not sure if the drink, lotion, or medicine you bought is genuine? Exornet verifies both in seconds—on Web, WhatsApp, and zero-data <code>*151*9#</code> USSD.
      </p>
      <div class="cta-row">
        <a href="/demo" class="btn btn-primary">Open Live Demo →</a>
        <a href="/deck" class="btn">View Slide Deck</a>
      </div>
    </section>

    <!-- Ordered 01–04 Hub -->
    <section class="section" aria-labelledby="hubHeading">
      <div class="section-head">
        <div class="eyebrow">OVERVIEW</div>
        <h2 id="hubHeading" class="section-title">Explore Exornet</h2>
      </div>

      <div class="hub-grid">
        <a href="/demo" class="hub-card">
          <div class="hub-top">
            <span class="hub-num">01</span>
            <span class="hub-arrow">↗</span>
          </div>
          <h3 class="hub-title">Live Demo</h3>
          <p class="hub-desc">Test EcoCash scam detection, barcode &amp; cloned hologram verification, trilingual CAIMEx guidance, and the zero-data <code>*151*9#</code> USSD dialer.</p>
        </a>

        <a href="/deck" class="hub-card">
          <div class="hub-top">
            <span class="hub-num">02</span>
            <span class="hub-arrow">↗</span>
          </div>
          <h3 class="hub-title">Slide Deck</h3>
          <p class="hub-desc">Walk through our 5-slide interactive presentation featuring the live verification architecture animation and impact summary.</p>
        </a>

        <a href="https://github.com/theteqmaster-cyber/exornet" target="_blank" rel="noopener noreferrer" class="hub-card">
          <div class="hub-top">
            <span class="hub-num">03</span>
            <span class="hub-arrow">↗</span>
          </div>
          <h3 class="hub-title">GitHub Repository</h3>
          <p class="hub-desc">Inspect the clean PHP, SQLite, and Cassava AI CAIMEx source code along with our automated end-to-end verification tests.</p>
        </a>

        <a href="#team" class="hub-card">
          <div class="hub-top">
            <span class="hub-num">04</span>
            <span class="hub-arrow">↓</span>
          </div>
          <h3 class="hub-title">About the Team</h3>
          <p class="hub-desc">Meet the four builders behind Exornet, bringing digital trust and product quality back to everyday Zimbabweans.</p>
        </a>
      </div>
    </section>

    <!-- Ordered Team Section -->
    <section class="section" id="team" aria-labelledby="teamHeading">
      <div class="section-head">
        <div class="eyebrow">ABOUT THE TEAM</div>
        <h2 id="teamHeading" class="section-title">Built by four builders</h2>
      </div>

      <div class="team-grid">
        <article class="team-card lead">
          <div class="avatar">MN</div>
          <div>
            <h3 class="team-name">Mphathisi Ndlovu</h3>
          </div>
          <span class="team-role">Team Leader</span>
        </article>

        <article class="team-card">
          <div class="avatar">VM</div>
          <div>
            <h3 class="team-name">Vongai Mukwakwambi</h3>
          </div>
          <span class="team-role">Team Member</span>
        </article>

        <article class="team-card">
          <div class="avatar">SK</div>
          <div>
            <h3 class="team-name">Siyabonga Khumalo</h3>
          </div>
          <span class="team-role">Team Member</span>
        </article>

        <article class="team-card">
          <div class="avatar">DN</div>
          <div>
            <h3 class="team-name">Denise Ncube</h3>
          </div>
          <span class="team-role">Team Member</span>
        </article>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="wrap footer-row">
      <span>EXORNET • Zimbabwe • 2026<a href="/?teqmaster" class="secret-dot" aria-label="Team Access">.</a></span>
      <span>Built for Econet E-Novate 2026</span>
    </div>
  </footer>

  <script src="/assets/exornet.js"></script>
</body>
</html>
