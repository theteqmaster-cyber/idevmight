<?php
/**
 * _guard.php — Pure Server-Side Gateway Decoy & wish2026 Authentication Firewall.
 * Zero protected HTML, JS, API responses, Pitch Deck, or War-Room bytes ever leave
 * the server unless a valid HMAC-signed wish2026 session cookie is verified.
 */

define('EXORNET_MASTER_PASSWORD', getenv('EXORNET_PASSWORD') ?: 'wish2026');
define('EXORNET_COOKIE_NAME', 'exornet_vault_auth');
define('EXORNET_HMAC_SECRET', 'exornet_teqmaster_sovereign_2026_' . EXORNET_MASTER_PASSWORD);

function exr_make_auth_token(int $expiry): string {
    $payload = 'cleared|' . $expiry;
    $sig = hash_hmac('sha256', $payload, EXORNET_HMAC_SECRET);
    return base64_encode($payload . '|' . $sig);
}

function exr_is_authenticated(): bool {
    $raw = $_COOKIE[EXORNET_COOKIE_NAME] ?? '';
    if ($raw === '') return false;
    $decoded = base64_decode($raw, true);
    if ($decoded === false) return false;
    $parts = explode('|', $decoded);
    if (count($parts) !== 3) return false;
    [$state, $expStr, $sig] = $parts;
    if ($state !== 'cleared' || !ctype_digit($expStr)) return false;
    if ((int)$expStr < time()) return false;
    $expected = hash_hmac('sha256', $state . '|' . $expStr, EXORNET_HMAC_SECRET);
    return hash_equals($expected, $sig);
}

function exr_set_auth_cookie(string $value, int $expires): void {
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
           || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    setcookie(EXORNET_COOKIE_NAME, $value, [
        'expires'  => $expires,
        'path'     => '/',
        'secure'   => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function exr_qr_token_today(): string {
    return substr(hash_hmac('sha256', 'exornet_qr_' . gmdate('Y-m-d'), EXORNET_MASTER_PASSWORD), 0, 16);
}

// 1. Handle Logout / Re-Lock
if (isset($_GET['logout']) || isset($_GET['lock'])) {
    exr_set_auth_cookie('', time() - 3600);
    header('Location: /');
    exit;
}

// 2. Handle Password Unlock POST
$unlockError = '';
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && isset($_POST['gateway_password'])) {
    $given = (string)$_POST['gateway_password'];
    if (hash_equals(EXORNET_MASTER_PASSWORD, $given)) {
        $exp = time() + (7 * 86400);
        exr_set_auth_cookie(exr_make_auth_token($exp), $exp);
        header('Location: /');
        exit;
    } else {
        $unlockError = 'ACCESS DENIED.';
    }
}

// 3. Handle 1-Scan Team/Judge QR Instant Pass (?qpass=...)
if (!empty($_GET['qpass'])) {
    $qp = (string)$_GET['qpass'];
    $validToday = exr_qr_token_today();
    $validPrev  = substr(hash_hmac('sha256', 'exornet_qr_' . gmdate('Y-m-d', time() - 3600), EXORNET_MASTER_PASSWORD), 0, 16);
    if (hash_equals($validToday, $qp) || hash_equals($validPrev, $qp)) {
        $exp = time() + (7 * 86400);
        exr_set_auth_cookie(exr_make_auth_token($exp), $exp);
        header('Location: /');
        exit;
    }
}

// 4. Server-Side Firewall Check
if (!exr_is_authenticated()) {
    $reqPath = (string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $isApi = (strpos($reqPath, '/api/') === 0 && $reqPath !== '/api/index.php')
          || (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false);

    if ($isApi) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'error' => 'Locked behind Exornet Gateway.']);
        exit;
    }

    // Pure server-side decoy vs password prompt (zero client-side HTML hiding)
    $showLogin = isset($_GET['teqmaster']) || isset($_GET['unlock']) || $unlockError !== '';
    header('Cache-Control: no-store, no-cache, must-revalidate');
    ?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EXORNET</title>
  <meta name="robots" content="noindex, nofollow">
  <link rel="icon" type="image/svg+xml" href="/assets/logo.svg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500;700&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/teqmaster.css">
</head>
<body class="portal-body">
  <canvas id="particleCanvas" aria-hidden="true"></canvas>
  <div class="cyber-glow-aura" aria-hidden="true"></div>

  <div class="site-container portal-container">
    <header class="portal-header">
      <nav class="portal-nav" aria-label="Exornet Header">
        <a href="/" class="portal-brand">
          <img src="/assets/logo.svg" alt="Exornet Logo" class="brand-logo-img">
          <span class="brand-title">EXORNET</span>
        </a>
        <div class="portal-nav-actions">
          <button id="themeToggleBtn" class="theme-toggle-btn" aria-label="Toggle Theme" title="Toggle Theme">
            <svg class="theme-icon sun-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
            <svg class="theme-icon moon-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
          </button>
        </div>
      </nav>
    </header>

    <main class="portal-main">
      <section class="portal-hero">
        <div class="hero-inner">
          <?php if ($showLogin): ?>
            <div class="unlock-card">
              <h2>EXORNET GATEWAY</h2>
              <p>Authorized Team &amp; Panel Clearance</p>
              <?php if ($unlockError !== ''): ?>
                <div class="unlock-error"><?= htmlspecialchars($unlockError, ENT_QUOTES, 'UTF-8') ?></div>
              <?php endif; ?>
              <form method="POST" action="/">
                <input type="password" name="gateway_password" class="unlock-input" placeholder="••••••••" autofocus required>
                <button type="submit" class="unlock-btn">Unlock Vault</button>
              </form>
            </div>
          <?php else: ?>
            <div class="project-spotlight-tag">
              <span class="spotlight-pulse"></span>
              <span class="spotlight-title">EXORNET</span>
              <span style="color:var(--text-muted)">•</span>
              <span style="color:var(--text-secondary)">Nothing for us without us</span>
            </div>

            <h1 class="portal-title" id="kineticHeroTitle" aria-label="EXORNET">
              <span class="kinetic-letter">E</span><span class="kinetic-letter">X</span><span class="kinetic-letter">O</span><span class="kinetic-letter">R</span><span class="kinetic-letter">N</span><span class="kinetic-letter">E</span><span class="kinetic-letter">T</span>
            </h1>

            <p class="portal-subtitle">
              Sovereign verification and consumer quality infrastructure engineered for Zimbabwe<a href="?teqmaster" class="secret-link">.</a>
            </p>

            <div class="gateway-cards">
              <div class="gateway-card" onclick="void(0)">
                <div class="card-tag">PILLAR I</div>
                <h2 class="card-title">Trust Layer</h2>
                <p class="card-desc">Digital communication integrity and real-time citizen verification primitives.</p>
              </div>
              <div class="gateway-card" onclick="void(0)">
                <div class="card-tag">PILLAR II</div>
                <h2 class="card-title">Quality Standard</h2>
                <p class="card-desc">Supply authenticity assurance built for everyday consumer protection.</p>
              </div>
              <div class="gateway-card" onclick="void(0)">
                <div class="card-tag">PILLAR III</div>
                <h2 class="card-title">Sovereign Node</h2>
                <p class="card-desc">Resilient, ultra-lightweight architecture designed for local scale.</p>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </section>
    </main>

    <footer class="portal-footer">
      <a href="?teqmaster" class="secret-link">exornet • mphathisi ecosystem • 2026</a>
    </footer>
  </div>

  <script src="/assets/teqmaster.js"></script>
</body>
</html>
    <?php
    exit;
}
