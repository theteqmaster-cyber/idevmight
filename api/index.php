<?php
ini_set('display_errors', '0');
/**
 * api/index.php — Clean Router for EXORNET Web & Mobile Web App.
 *
 * Public Routes:
 *   /         → 1.2s EXORNET Reveal → Clean Hub (Demo, Deck, GitHub, Team)
 *   /demo     → Welcome → Username → Choose Mode → Friendly ChatGPT-Style Checker
 *   /deck     → Clean 5-Slide Public Pitch Deck
 *   /api/chat → Unified Token-Frugal Conversational Scam & Product Verifier
 *
 * Private Team Route (Server-Side Locked behind wish2026):
 *   /?teqmaster, /warroom, /api/reset
 */

require_once dirname(__DIR__) . '/includes/_guard.php';
require_once dirname(__DIR__) . '/includes/_engine.php';

$unlockError = exr_handle_auth_actions();
$uri  = rawurldecode((string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));
$meth = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$pdo  = exr_get_db();

function exr_json_out(array $payload, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store, no-cache, must-revalidate');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function exr_json_in(): array {
    $raw = file_get_contents('php://input');
    $arr = $raw ? json_decode($raw, true) : null;
    return is_array($arr) ? $arr : $_POST;
}

// ── Public-Safe Overview ──────────────────────────────────────────────────────────
if ($uri === '/api/overview') {
    $products = $pdo->query("SELECT barcode, name, brand, category, batch_example, min_genuine_usd FROM products ORDER BY brand ASC")->fetchAll();
    $apiKey = exr_env('CAIMEX_API_KEY', '');
    exr_json_out([
        'ok' => true,
        'caimex_mode' => ($apiKey !== '' && $apiKey !== 'your_caimex_api_key_here') ? 'CAIMEx Ready' : 'Fast Edge Check',
        'registered_products' => $products,
    ]);
}

// ── Unified Conversational Endpoint (Zero-Burn Deterministic + Cached CAIMEx) ─────
if ($uri === '/api/chat' && $meth === 'POST') {
    $in       = exr_json_in();
    $mode     = (($in['mode'] ?? 'scam') === 'product') ? 'product' : 'scam';
    $rawText  = trim((string)($in['message'] ?? ''));
    $hasImage = !empty($in['has_image']);
    $imgName  = trim((string)($in['image_name'] ?? ''));
    $userName = substr(trim((string)($in['username'] ?? '')), 0, 28);

    // Handle image-only upload gracefully without burning tokens
    if ($rawText === '' && $hasImage) {
        if ($mode === 'scam') {
            $hint = $imgName !== '' ? "Got your screenshot ({$imgName})." : 'Got your screenshot.';
            exr_json_out([
                'ok' => true,
                'mode' => 'scam',
                'needs_detail' => true,
                'index' => ['score' => 45, 'level' => 3, 'color' => 'amber', 'label' => 'Uncertain — Need Text', 'short' => 'Add the sender number or message text for a full score.'],
                'signals' => [
                    $hint,
                    'Paste the sender number (e.g. +263... or 151) or any link shown in the image.',
                ],
                'privacy_redactions' => 0,
                'guidance' => [
                    'en' => 'Share the sender or a line from the screenshot and I will score it immediately.',
                    'sn' => 'Nyora nhamba yakatumira kana mutsetse kubva pascreenshot ndikubatsire nekukasika.',
                    'nd' => 'Faka inombolo ethumeleyo kumbe umzila osesithombeni ukuze ngihlole masinya.',
                ],
                'meta' => 'Exornet Fast Check • 0 tokens',
            ]);
        }
        $hint = $imgName !== '' ? "Got your product photo ({$imgName})." : 'Got your product photo.';
        exr_json_out([
            'ok' => true,
            'mode' => 'product',
            'needs_detail' => true,
            'index' => ['score' => 42, 'level' => 3, 'color' => 'amber', 'label' => 'Uncertain — Need Code', 'short' => 'Add the barcode, batch code, or price for an exact check.'],
            'signals' => [
                $hint,
                'Type the barcode digits, batch code (e.g. MZ26-1104A), or price you paid.',
            ],
            'privacy_redactions' => 0,
            'guidance' => [
                'en' => 'Send the barcode, batch code, or product name shown on the label to complete the check.',
                'sn' => 'Tumira barcode, batch code, kana zita rechigadzirwa riri pabhodhoro tizviongorore.',
                'nd' => 'Thumela i-barcode, i-batch code, kumbe igama lempahla ukuze siqinisekise.',
            ],
            'meta' => 'Exornet Fast Check • 0 tokens',
        ]);
    }

    if ($rawText === '') {
        exr_json_out(['ok' => false, 'error' => 'Please enter a message or attach an image.'], 400);
    }

    if ($mode === 'scam') {
        $pii    = exr_scrub_pii($rawText);
        $parsed = exr_parse_scam_chat($pii['scrubbed_text']);
        $gate1  = exr_analyze_scam($pdo, $parsed['message'], $parsed['sender']);
        $index  = exr_index_band('scam', (int)$gate1['risk_score']);
        $ai     = exr_caimex_call($pdo, 'scam', $pii['scrubbed_text'], $gate1);

        $signals = array_slice($gate1['reasons'], 0, 3);
        if ($hasImage) {
            array_unshift($signals, 'Screenshot received alongside your message text.');
            $signals = array_slice($signals, 0, 3);
        }

        $pdo->prepare("INSERT INTO verification_logs (check_kind,channel,subject,verdict,risk_score,location,created_at) VALUES ('scam','web',?,?,?,'Web Chat',?)")
            ->execute([substr($parsed['sender'] ?: $pii['scrubbed_text'], 0, 80), $index['label'], $index['score'], gmdate('Y-m-d\TH:i:s\Z')]);

        exr_json_out([
            'ok' => true,
            'mode' => 'scam',
            'index' => $index,
            'signals' => $signals,
            'privacy_redactions' => (int)$pii['redactions_applied'],
            'guidance' => [
                'en' => $ai['guidance_en'] ?? $index['short'],
                'sn' => $ai['guidance_sn'] ?? $index['short'],
                'nd' => $ai['guidance_nd'] ?? $index['short'],
            ],
            'safe_action' => $ai['safe_action'] ?? '',
            'meta' => ($ai['engine_mode'] ?? 'Exornet Fast Check') . ' • ' . ($ai['latency_ms'] ?? 5) . 'ms',
        ]);
    }

    // Product conversational check
    $parsed = exr_parse_product_chat($rawText);
    $gate1  = exr_analyze_product($pdo, $parsed);

    // If user typed something completely unrecognized with no barcode/batch/serial/brand/red-flag
    if ($gate1['risk_score'] === 0 && empty($gate1['matched_product']) && $parsed['barcode'] === '' && $parsed['batch_code'] === '' && $parsed['serial_code'] === '') {
        $gate1['risk_score'] = 44;
        $gate1['reasons'] = [
            'No barcode, batch code, or registered product matched yet.',
            'Try adding the 13-digit barcode, lot code (e.g. MZ26-1104A), or price paid.',
        ];
    }

    $index = exr_index_band('product', (int)$gate1['risk_score']);
    $label = $gate1['matched_product']['name'] ?? substr($rawText, 0, 48);
    $ai    = exr_caimex_call($pdo, 'product', $label, $gate1);

    $signals = array_slice($gate1['reasons'], 0, 3);
    if ($hasImage) {
        array_unshift($signals, 'Product image attached and logged with your details.');
        $signals = array_slice($signals, 0, 3);
    }

    $pdo->prepare("INSERT INTO verification_logs (check_kind,channel,subject,verdict,risk_score,location,created_at) VALUES ('product','web',?,?,?,'Web Chat',?)")
        ->execute([substr($label, 0, 80), $index['label'], $index['score'], gmdate('Y-m-d\TH:i:s\Z')]);

    exr_json_out([
        'ok' => true,
        'mode' => 'product',
        'product_label' => $label,
        'index' => $index,
        'signals' => $signals,
        'privacy_redactions' => 0,
        'scan_velocity' => $gate1['scan_velocity'],
        'guidance' => [
            'en' => $ai['guidance_en'] ?? $index['short'],
            'sn' => $ai['guidance_sn'] ?? $index['short'],
            'nd' => $ai['guidance_nd'] ?? $index['short'],
        ],
        'safe_action' => $ai['safe_action'] ?? '',
        'meta' => ($ai['engine_mode'] ?? 'Exornet Fast Check') . ' • ' . ($ai['latency_ms'] ?? 5) . 'ms',
    ]);
}

// ── Direct REST Endpoints (Kept clean for API inspection) ─────────────────────────
if ($uri === '/api/verify/scam' && $meth === 'POST') {
    $in    = exr_json_in();
    $pii   = exr_scrub_pii((string)($in['message'] ?? ''));
    $gate1 = exr_analyze_scam($pdo, $pii['scrubbed_text'], (string)($in['sender'] ?? ''));
    $index = exr_index_band('scam', (int)$gate1['risk_score']);
    $ai    = exr_caimex_call($pdo, 'scam', $pii['scrubbed_text'], $gate1);
    exr_json_out(['ok' => true, 'privacy' => $pii, 'index' => $index, 'gate1' => $gate1, 'caimex' => $ai]);
}

if ($uri === '/api/verify/product' && $meth === 'POST') {
    $in    = exr_json_in();
    $gate1 = exr_analyze_product($pdo, $in);
    $index = exr_index_band('product', (int)$gate1['risk_score']);
    $label = $gate1['matched_product']['name'] ?? 'Consumer Item';
    $ai    = exr_caimex_call($pdo, 'product', $label, $gate1);
    exr_json_out(['ok' => true, 'product_label' => $label, 'index' => $index, 'gate1' => $gate1, 'caimex' => $ai]);
}

// ── Private Server-Side Team Vault (wish2026) ─────────────────────────────────────
if ($uri === '/api/reset' && $meth === 'POST') {
    exr_require_private_auth($unlockError, true);
    exr_json_out(exr_reset_and_seed($pdo));
}

if (isset($_GET['teqmaster']) || $uri === '/warroom' || $uri === '/warroom.php' || $uri === '/research') {
    exr_require_private_auth($unlockError, false);
    header('Cache-Control: no-store, no-cache, must-revalidate');
    require dirname(__DIR__) . '/includes/_view_warroom.php';
    exit;
}

// ── Clean Public Views ────────────────────────────────────────────────────────────
header('Cache-Control: no-store, no-cache, must-revalidate');

if ($uri === '/demo' || $uri === '/app') {
    require dirname(__DIR__) . '/includes/_view_demo.php';
    exit;
}

if ($uri === '/video' || $uri === '/video.php' || $uri === '/submission') {
    require dirname(__DIR__) . '/includes/_view_video.php';
    exit;
}

if ($uri === '/deck' || $uri === '/deck.php' || $uri === '/deck.html') {
    require dirname(__DIR__) . '/includes/_view_deck.php';
    exit;
}

require dirname(__DIR__) . '/includes/_view_home.php';
