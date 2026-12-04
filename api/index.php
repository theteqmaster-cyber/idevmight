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
    $ocrText  = trim((string)($in['ocr_text'] ?? ''));
    $detBc    = preg_replace('/\D/', '', (string)($in['detected_barcode'] ?? ''));
    $hasImage = !empty($in['has_image']);
    $imgName  = trim((string)($in['image_name'] ?? ''));
    $userName = substr(trim((string)($in['username'] ?? '')), 0, 28);
    $history  = is_array($in['history'] ?? null) ? $in['history'] : [];

    // Combine typed message + OCR text extracted from uploaded screenshot/photo + detected barcode
    $combinedText = trim($rawText . ($ocrText !== '' ? "\n" . $ocrText : '') . ($detBc !== '' ? "\n" . $detBc : ''));

    // Handle image uploaded with no readable OCR text and no specific details (NEVER give a false 0/100 Safe!)
    $genericQuestion = ($rawText === '' || (bool)preg_match('/^(?:i\s+(?:got|saw|received|found)\s+this.*?)?(?:is\s+(?:it|this)\s+)?(?:real\s+or\s+fake|legit\s+or\s+fake|a\s+scam|fake|genuine|real|check\s+this|please\s+check)\??$/i', trim(preg_replace('/\b(in\s+facebook|on\s+facebook|on\s+whatsapp|message|pic|image|photo|bottle|drink|cream)\b/i', '', $rawText))));
    if ($hasImage && $ocrText === '' && $detBc === '' && $genericQuestion) {
        $who = $userName !== '' ? " {$userName}" : '';
        if ($mode === 'scam') {
            $msg = "Got your screenshot{$who}, but I couldn't clearly read the text inside the image. Paste the link, sender number, or a key line from the message so I can score it accurately.";
        } else {
            $msg = "Got your product photo{$who}, but I couldn't read a clear barcode or batch code from it. Type the barcode digits, batch code (e.g. MZ26-1104A), brand, or price paid so I can check it.";
        }
        exr_json_out([
            'ok' => true,
            'reply_type' => 'verdict',
            'mode' => $mode,
            'lang' => $lang,
            'index' => ['score' => 48, 'level' => 3, 'color' => 'amber', 'label' => 'Uncertain — Need Clearer Text', 'short' => 'Could not extract readable text from the image.'],
            'signals' => [
                'Image received, but text/barcode was not clear enough to verify automatically.',
                $mode === 'scam' ? 'Paste the URL, +263 number, or 1 sentence from the screenshot.' : 'Type the barcode, batch code, or price paid alongside your photo.',
            ],
            'privacy_redactions' => 0,
            'guidance' => [
                'en' => $msg,
                'sn' => exr_localized_guidance('sn', $mode, 48),
                'nd' => exr_localized_guidance('nd', $mode, 48),
                $lang => ($lang === 'en' ? $msg : exr_localized_guidance($lang, $mode, 48)),
            ],
            'safe_action' => $msg,
            'meta' => 'Exornet Image Check • 0 tokens',
        ]);
    }

    if ($combinedText === '') {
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
        $pii    = exr_scrub_pii($combinedText);
        $parsed = exr_parse_scam_chat($pii['scrubbed_text']);
        $gate1  = exr_analyze_scam($pdo, $parsed['message'], $parsed['sender']);

        // Also detect if an image literally carries a large "FAKE" warning stamp or suspicious Facebook/WhatsApp giveaway cues
        if ($hasImage && $ocrText !== '' && preg_match('/\bFAKE\b/', $ocrText)) {
            $gate1['risk_score'] = max((int)$gate1['risk_score'], 88);
            array_unshift($gate1['reasons'], 'Image contains an explicit "FAKE" scam-warning stamp.');
        }
        // Never score 0/100 Safe when a user explicitly asks "is this real or fake" about a screenshot with OCR text that looks promotional
        if ($hasImage && $ocrText !== '' && (int)$gate1['risk_score'] === 0 && preg_match('/\b(free|offer|giveaway|voucher|win|profit|invest|click|claim|reward|gb|usd|zwl|zig)\b/i', $ocrText)) {
            $gate1['risk_score'] = 58;
            $gate1['reasons'] = ['Promotional or financial claim read from screenshot—verify via official channels before trusting.'];
        }

        $index  = exr_index_band('scam', (int)$gate1['risk_score']);
        $ai     = exr_caimex_call($pdo, 'scam', $pii['scrubbed_text'], $gate1);

        $signals = array_slice($gate1['reasons'], 0, 3);
        if ($hasImage && $ocrText !== '') {
            $snippet = substr(preg_replace('/\s+/', ' ', $ocrText), 0, 78);
            array_unshift($signals, "Read from image: \"{$snippet}...\"");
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
            'meta' => ($hasImage && $ocrText !== '' ? 'Exornet OCR + Check' : ($ai['engine_mode'] ?? 'Exornet Fast Check')) . ' • ' . ($ai['latency_ms'] ?? 5) . 'ms',
        ]);
    }

    // Product conversational check (uses typed text + OCR text + scanned barcode)
    $parsed = exr_parse_product_chat($combinedText);
    if ($detBc !== '' && $parsed['barcode'] === '') {
        $parsed['barcode'] = $detBc;
    }
    $gate1  = exr_analyze_product($pdo, $parsed);

    if ($gate1['risk_score'] === 0 && empty($gate1['matched_product']) && $parsed['barcode'] === '' && $parsed['batch_code'] === '' && $parsed['serial_code'] === '') {
        $gate1['risk_score'] = 44;
        $gate1['reasons'] = [
            'No registered barcode or batch code matched yet.',
            'Add the 13-digit barcode, lot code (e.g. MZ26-1104A), or price paid for a sharper check.',
        ];
    }

    $index = exr_index_band('product', (int)$gate1['risk_score']);
    $label = $gate1['matched_product']['name'] ?? substr($combinedText, 0, 48);
    $ai    = exr_caimex_call($pdo, 'product', $label, $gate1);

    $signals = array_slice($gate1['reasons'], 0, 3);
    if ($hasImage && ($ocrText !== '' || $detBc !== '')) {
        $extra = $detBc !== '' ? "Scanned barcode from photo: {$detBc}" : ('Read from photo: "' . substr(preg_replace('/\s+/', ' ', $ocrText), 0, 68) . '..."');
        array_unshift($signals, $extra);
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
        'meta' => ($hasImage && ($ocrText !== '' || $detBc !== '') ? 'Exornet Vision + Check' : ($ai['engine_mode'] ?? 'Exornet Fast Check')) . ' • ' . ($ai['latency_ms'] ?? 5) . 'ms',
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
