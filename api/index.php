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
require_once dirname(__DIR__) . '/includes/_i18n.php';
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
    $lang     = exr_normalize_lang((string)($in['lang'] ?? 'en'));
    $rawText  = trim((string)($in['message'] ?? ''));
    $hasImage = !empty($in['has_image']);
    $imgName  = trim((string)($in['image_name'] ?? ''));
    $userName = substr(trim((string)($in['username'] ?? '')), 0, 28);
    $history  = is_array($in['history'] ?? null) ? $in['history'] : [];

    // Handle image-only upload gracefully as conversational prompt (no bogus score card)
    if ($rawText === '' && $hasImage) {
        $who = $userName !== '' ? " {$userName}" : '';
        if ($mode === 'scam') {
            $msg = "Got your screenshot{$who}! Paste the sender number (e.g. +263... or 151) or a short line from the message so I can calculate its risk index.";
        } else {
            $msg = "Got your product photo{$who}! Type the barcode, batch code (e.g. MZ26-1104A), brand, or price you paid so I can check it.";
        }
        exr_json_out([
            'ok' => true,
            'reply_type' => 'chat',
            'mode' => $mode,
            'text' => $msg,
            'suggestions' => ['Try a sample check'],
            'meta' => 'Exornet Assistant • 0 tokens',
        ]);
    }

    if ($rawText === '') {
        exr_json_out(['ok' => false, 'error' => 'Please enter a message or attach an image.'], 400);
    }

    // Conversational Intent Brain: handle greetings, questions, follow-ups, and cross-mode detection
    if (!$hasImage) {
        $brain = exr_try_conversational_reply($pdo, $rawText, $mode, $userName, $history, $lang);
        if (is_array($brain)) {
            if (!empty($brain['auto_route'])) {
                $mode = $brain['auto_route'];
            } else {
                exr_json_out(array_merge(['ok' => true, 'mode' => $mode, 'lang' => $lang], $brain));
            }
        }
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

        $guidance = [
            'en' => $ai['guidance_en'] ?? exr_localized_guidance('en', 'scam', $index['score']),
            'sn' => $ai['guidance_sn'] ?? exr_localized_guidance('sn', 'scam', $index['score']),
            'nd' => $ai['guidance_nd'] ?? exr_localized_guidance('nd', 'scam', $index['score']),
        ];
        $guidance[$lang] = ($lang === 'en' || $lang === 'sn' || $lang === 'nd')
            ? $guidance[$lang]
            : exr_localized_guidance($lang, 'scam', $index['score']);

        exr_json_out([
            'ok' => true,
            'reply_type' => 'verdict',
            'mode' => 'scam',
            'lang' => $lang,
            'lang_label' => exr_supported_languages()[$lang] ?? 'English',
            'index' => $index,
            'signals' => $signals,
            'privacy_redactions' => (int)$pii['redactions_applied'],
            'guidance' => $guidance,
            'safe_action' => $ai['safe_action'] ?? '',
            'meta' => ($ai['engine_mode'] ?? 'Exornet Fast Check') . ' • ' . ($ai['latency_ms'] ?? 5) . 'ms',
        ]);
    }

    // Product conversational check
    $parsed = exr_parse_product_chat($rawText);
    $gate1  = exr_analyze_product($pdo, $parsed);

    if ($gate1['risk_score'] === 0 && empty($gate1['matched_product']) && $parsed['barcode'] === '' && $parsed['batch_code'] === '' && $parsed['serial_code'] === '') {
        $gate1['risk_score'] = 44;
        $gate1['reasons'] = [
            'No registered barcode or batch code matched yet.',
            'Add the 13-digit barcode, lot code (e.g. MZ26-1104A), or price paid for a sharper check.',
        ];
    }

    $index = exr_index_band('product', (int)$gate1['risk_score']);
    $label = $gate1['matched_product']['name'] ?? substr($rawText, 0, 48);
    $ai    = exr_caimex_call($pdo, 'product', $label, $gate1);

    $signals = array_slice($gate1['reasons'], 0, 3);
    if ($hasImage) {
        array_unshift($signals, 'Product photo received alongside your details.');
        $signals = array_slice($signals, 0, 3);
    }

    $pdo->prepare("INSERT INTO verification_logs (check_kind,channel,subject,verdict,risk_score,location,created_at) VALUES ('product','web',?,?,?,'Web Chat',?)")
        ->execute([substr($label, 0, 80), $index['label'], $index['score'], gmdate('Y-m-d\TH:i:s\Z')]);

    $guidance = [
        'en' => $ai['guidance_en'] ?? exr_localized_guidance('en', 'product', $index['score']),
        'sn' => $ai['guidance_sn'] ?? exr_localized_guidance('sn', 'product', $index['score']),
        'nd' => $ai['guidance_nd'] ?? exr_localized_guidance('nd', 'product', $index['score']),
    ];
    $guidance[$lang] = ($lang === 'en' || $lang === 'sn' || $lang === 'nd')
        ? $guidance[$lang]
        : exr_localized_guidance($lang, 'product', $index['score']);

    exr_json_out([
        'ok' => true,
        'reply_type' => 'verdict',
        'mode' => 'product',
        'lang' => $lang,
        'lang_label' => exr_supported_languages()[$lang] ?? 'English',
        'product_label' => $label,
        'index' => $index,
        'signals' => $signals,
        'privacy_redactions' => 0,
        'scan_velocity' => $gate1['scan_velocity'],
        'guidance' => $guidance,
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
