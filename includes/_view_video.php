<?php
/**
 * _view_video.php — Dedicated EXORNET Demo & Submission Video Showcase Page.
 * Automatically plays /videos/exornet_demo.(mp4|webm|mov) when dropped into videos/,
 * or embeds EXORNET_VIDEO_URL (YouTube/Loom/MP4), with a clean local preview picker before upload.
 */
$rootDir = dirname(__DIR__);
$localVideoUrl = '';
$localVideoMime = 'video/mp4';

$manifestPath = __DIR__ . '/_video_manifest.php';
if (is_file($manifestPath)) {
    $vm = require $manifestPath;
    if (is_array($vm) && !empty($vm['url'])) {
        $localVideoUrl = (string)$vm['url'];
        $localVideoMime = (string)($vm['mime'] ?? 'video/mp4');
    }
}
if ($localVideoUrl === '') {
    $candidates = [
        ['videos/exornet_demo.mp4',  'video/mp4'],
        ['videos/exornet_demo.webm', 'video/webm'],
        ['videos/demo.mp4',          'video/mp4'],
        ['videos/submission.mp4',    'video/mp4'],
    ];
    foreach ($candidates as [$rel, $mime]) {
        if (is_file($rootDir . '/' . $rel)) {
            $localVideoUrl = '/' . $rel;
            $localVideoMime = $mime;
            break;
        }
    }
}
if ($localVideoUrl === '' && is_dir($rootDir . '/videos')) {
    foreach (scandir($rootDir . '/videos') as $f) {
        if (preg_match('/\.(mp4|webm|mov)$/i', $f, $m)) {
            $localVideoUrl = '/videos/' . rawurlencode($f);
            $ext = strtolower($m[1]);
            $localVideoMime = $ext === 'webm' ? 'video/webm' : 'video/mp4';
            break;
        }
    }
}

$envVideoUrl = trim((string)exr_env('EXORNET_VIDEO_URL', ''));
$embedIframe = '';
if ($localVideoUrl === '' && $envVideoUrl !== '') {
    if (preg_match('#(?:youtube\.com/watch\?v=|youtu\.be/)([A-Za-z0-9_-]{6,})#', $envVideoUrl, $ym)) {
        $embedIframe = 'https://www.youtube.com/embed/' . $ym[1] . '?rel=0';
    } elseif (preg_match('#loom\.com/share/([A-Za-z0-9]+)#', $envVideoUrl, $lm)) {
        $embedIframe = 'https://www.loom.com/embed/' . $lm[1];
    } else {
        $localVideoUrl = $envVideoUrl;
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EXORNET — Demo Video</title>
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
        <a href="/pricing" class="nav-item" data-i18n="nav_plans">Plans</a>
        <a href="/video" class="nav-item active" data-i18n="nav_video">Video</a>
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

  <main class="wrap section" style="padding-top:clamp(2.2rem,5vw,3.4rem);">
    <div class="section-head reveal">
      <div class="eyebrow"><span class="live-dot"></span>SUBMISSION VIDEO</div>
      <h1 class="section-title" style="font-size:clamp(1.75rem,4vw,2.5rem);margin-bottom:0.5rem;" data-i18n="video_title">Watch Exornet in Action</h1>
      <p style="color:var(--text-2);font-size:0.96rem;max-width:640px;" data-i18n="video_sub">A quick walkthrough of how everyday Zimbabweans check suspicious EcoCash messages and verify drinks, cosmetics, or medicines in seconds.</p>
    </div>

    <div class="video-shell reveal">
      <?php if ($localVideoUrl !== ''): ?>
        <video id="submissionPlayer" class="video-player" controls playsinline preload="metadata" poster="/assets/exornet_cover.jpg">
          <source src="<?= htmlspecialchars($localVideoUrl, ENT_QUOTES, 'UTF-8') ?>" type="<?= htmlspecialchars($localVideoMime, ENT_QUOTES, 'UTF-8') ?>">
          Your browser does not support HTML5 video playback.
        </video>
        <div class="video-toolbar">
          <div style="display:flex;align-items:center;gap:0.45rem;flex-wrap:wrap;">
            <span style="font-family:var(--font-mono);font-size:0.74rem;color:var(--text-3);">SPEED</span>
            <button type="button" class="chip" onclick="setSpeed(1)">1.0×</button>
            <button type="button" class="chip" onclick="setSpeed(1.25)">1.25×</button>
            <button type="button" class="chip" onclick="setSpeed(1.5)">1.5×</button>
          </div>
          <a href="<?= htmlspecialchars($localVideoUrl, ENT_QUOTES, 'UTF-8') ?>" download class="chip">Download Video ↓</a>
        </div>
      <?php elseif ($embedIframe !== ''): ?>
        <div class="video-iframe-wrap">
          <iframe src="<?= htmlspecialchars($embedIframe, ENT_QUOTES, 'UTF-8') ?>" title="EXORNET Submission Video" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; fullscreen" allowfullscreen></iframe>
        </div>
      <?php else: ?>
        <div id="videoPlaceholder" class="video-empty">
          <img src="/assets/exornet_cover.jpg" alt="EXORNET Video Cover" class="video-poster-bg">
          <div class="video-empty-overlay">
            <div class="play-ring">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
            </div>
            <h2 style="font-family:var(--font-display);font-size:1.35rem;margin-bottom:0.35rem;">Submission Video Ready to Upload</h2>
            <p style="font-size:0.9rem;color:var(--text-2);max-width:440px;margin-bottom:1.25rem;">
              Our walkthrough video is being finalized. Meanwhile, you can test the interactive app directly or load a local video file to preview playback.
            </p>
            <div class="cta-row" style="justify-content:center;">
              <a href="/demo" class="btn btn-primary">Try Live Demo →</a>
              <label class="btn" style="cursor:pointer;">
                Preview Local Video
                <input type="file" accept="video/*" hidden onchange="previewLocalVideo(event)">
              </label>
            </div>
          </div>
        </div>
        <video id="localPreviewPlayer" class="video-player" controls playsinline style="display:none;"></video>
      <?php endif; ?>
    </div>

    <div class="video-highlights reveal" style="margin-top:2rem;">
      <div class="info-tile">
        <div class="hub-num">01</div>
        <h3>The Problem</h3>
        <p>Why mobile-wallet scams and counterfeit drinks &amp; cosmetics hurt everyday Zimbabweans.</p>
      </div>
      <div class="info-tile">
        <div class="hub-num">02</div>
        <h3>Guided Chat Verification</h3>
        <p>Checking suspicious messages, screenshots, barcodes, batch codes, and cloned QR serials.</p>
      </div>
      <div class="info-tile">
        <div class="hub-num">03</div>
        <h3>Color Risk Index &amp; 16 Languages</h3>
        <p>Clear 5-color scoring across all 16 official languages of Zimbabwe today—WhatsApp &amp; USSD next.</p>
      </div>
    </div>
  </main>

  <nav class="mobile-dock" aria-label="Mobile Navigation">
    <a href="/?nosplash=1" class="dock-link">
      <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
      <span>Home</span>
    </a>
    <a href="/demo" class="dock-link">
      <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
      <span data-i18n="nav_demo">Demo</span>
    </a>
    <a href="/video" class="dock-link active">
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
      <a href="/demo" style="color:var(--accent);">Open Live Demo →</a>
    </div>
  </footer>

  <script src="/assets/exornet_i18n.js"></script>
  <script src="/assets/exornet.js"></script>
  <script>
    function setSpeed(rate) {
      const v = document.getElementById('submissionPlayer');
      if (v) v.playbackRate = rate;
    }
    function previewLocalVideo(e) {
      const f = e.target.files?.[0];
      if (!f) return;
      const p = document.getElementById('localPreviewPlayer');
      const ph = document.getElementById('videoPlaceholder');
      p.src = URL.createObjectURL(f);
      p.style.display = 'block';
      if (ph) ph.style.display = 'none';
      p.play().catch(() => {});
    }
  </script>
</body>
</html>

