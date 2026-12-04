<?php
/**
 * _guard.php — Server-Side Authentication Guard for Private Team Routes (/warroom, /api/reset).
 * Public showcase (/, /demo, /deck) stays accessible while private strategy stays strictly server-side locked.
 */

define('EXORNET_MASTER_PASSWORD', getenv('EXORNET_PASSWORD') ?: 'wish2026');
define('EXORNET_COOKIE_NAME', 'exornet_vault_auth');
define('EXORNET_HMAC_SECRET', 'exornet_sovereign_vault_2026_' . EXORNET_MASTER_PASSWORD);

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

function exr_handle_auth_actions(): string {
    if (isset($_GET['logout']) || isset($_GET['lock'])) {
        exr_set_auth_cookie('', time() - 3600);
        header('Location: /');
        exit;
    }

    $unlockError = '';
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && isset($_POST['gateway_password'])) {
        $given = (string)$_POST['gateway_password'];
        if (hash_equals(EXORNET_MASTER_PASSWORD, $given)) {
            $exp = time() + (7 * 86400);
            exr_set_auth_cookie(exr_make_auth_token($exp), $exp);
            header('Location: /warroom');
            exit;
        }
        $unlockError = 'Access denied.';
    }
    return $unlockError;
}

function exr_require_private_auth(string $unlockError = '', bool $isApi = false): void {
    if (exr_is_authenticated()) return;

    if ($isApi) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'error' => 'Private route requires team authorization.']);
        exit;
    }

    header('Cache-Control: no-store, no-cache, must-revalidate');
    ?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EXORNET — Team Clearance</title>
  <meta name="robots" content="noindex, nofollow">
  <link rel="icon" type="image/svg+xml" href="/assets/logo.svg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500;600&family=Outfit:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/exornet.css">
</head>
<body>
  <div class="auth-page">
    <div class="auth-card">
      <a href="/" class="brand-lockup" style="justify-content:center;margin-bottom:1.5rem;">
        <img src="/assets/logo.svg" alt="EXORNET" width="32" height="32">
        <span>EXORNET</span>
      </a>
      <h1 class="auth-title">Team Vault</h1>
      <p class="auth-sub">Enter clearance key to access private team materials.</p>
      <?php if ($unlockError !== ''): ?>
        <div class="auth-err"><?= htmlspecialchars($unlockError, ENT_QUOTES, 'UTF-8') ?></div>
      <?php endif; ?>
      <form method="POST" action="/warroom">
        <input type="password" name="gateway_password" class="field-input auth-input" placeholder="••••••••" autofocus required>
        <button type="submit" class="btn btn-primary" style="width:100%;margin-top:0.75rem;">Unlock</button>
      </form>
      <a href="/" class="auth-back">← Back to EXORNET</a>
    </div>
  </div>
  <script src="/assets/exornet.js"></script>
</body>
</html>
    <?php
    exit;
}
