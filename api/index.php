<?php
ini_set('display_errors', '0');
/**
 * api/index.php — Clean Router for EXORNET Web & Mobile Web App.
 *
 * Public Routes:
 *   /         → 1.2s EXORNET Reveal → Clean Hub (Demo, Video, Deck, Plans, Team)
 *   /demo     → Welcome → Username → Choose Mode → Friendly ChatGPT-Style Checker
 *   /pricing  → Transparent Plans (10 Free Daily Checks -> Free Account -> Plus -> Business)
 *   /video    → Dedicated Submission Video Showcase
 *   /deck     → Clean 5-Slide Public Pitch Deck
 *   /api/chat → Unified IP-Protected, Token-Frugal Scam & Product Verifier
 *   /api/auth/* & /api/quota → User Accounts, Plans & Multi-Layer Quota Shield
 *
 * Private Team Route (Server-Side Locked behind wish2026):
 *   /?teqmaster, /warroom, /api/reset
 */

require_once dirname(__DIR__) . '/includes/_guard.php';
require_once dirname(__DIR__) . '/includes/_i18n.php';
require_once dirname(__DIR__) . '/includes/_engine.php';
require_once dirname(__DIR__) . '/includes/_quota.php';

$unlockError = exr_handle_auth_actions();
$uri  = rawurldecode((string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));
$meth = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$pdo  = exr_get_db();
exr_ensure_quota_tables($pdo);

function exr_json_out(array $payload, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store, no-cache, must-revalidate');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function exr_json_in(): array {
    $raw = file_get_contents('php://input');
    if ($raw !== false && strlen($raw) > 24576) {
        exr_json_out(['ok' => false, 'error' => 'Request payload too large.'], 413);
    }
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

// ── Quota Status & User Authentication Endpoints ──────────────────────────────────
if ($uri === '/api/quota' && $meth === 'GET') {
    $fp = (string)($_GET['fp'] ?? '');
    exr_json_out([
        'ok' => true,
        'quota' => exr_quota_snapshot($pdo, $fp),
        'plans' => exr_plans(),
    ]);
}

if ($uri === '/api/auth/register' && $meth === 'POST') {
    $in  = exr_json_in();
    $res = exr_register_user($pdo, (string)($in['identifier'] ?? ''), (string)($in['password'] ?? ''), (string)($in['display_name'] ?? ''));
    if (!$res['ok']) {
        exr_json_out(['ok' => false, 'error' => $res['error']], (int)($res['status'] ?? 400));
    }
    exr_json_out([
        'ok' => true,
        'user' => $res['user'],
        'quota' => exr_quota_snapshot($pdo, (string)($in['fp'] ?? '')),
    ]);
}

if ($uri === '/api/auth/login' && $meth === 'POST') {
    $in  = exr_json_in();
    $res = exr_login_user($pdo, (string)($in['identifier'] ?? ''), (string)($in['password'] ?? ''));
    if (!$res['ok']) {
        exr_json_out(['ok' => false, 'error' => $res['error']], (int)($res['status'] ?? 401));
    }
    exr_json_out([
        'ok' => true,
        'user' => $res['user'],
        'quota' => exr_quota_snapshot($pdo, (string)($in['fp'] ?? '')),
    ]);
}

if ($uri === '/api/auth/logout' && $meth === 'POST') {
    $in = exr_json_in();
    exr_clear_user_session();
    exr_json_out([
        'ok' => true,
        'quota' => exr_quota_snapshot($pdo, (string)($in['fp'] ?? '')),
    ]);
}

if ($uri === '/api/plan/select' && $meth === 'POST') {
    $in   = exr_json_in();
    $user = exr_current_user($pdo);
    if ($user === null) {
        exr_json_out(['ok' => false, 'code' => 'AUTH_REQUIRED', 'error' => 'Please sign in first to select or upgrade a plan.'], 401);
    }
    $target = strtolower(trim((string)($in['plan'] ?? 'plus')));
    $res = exr_upgrade_user_plan($pdo, $user, $target);
    if (!$res['ok']) {
        exr_json_out(['ok' => false, 'error' => $res['error']], 400);
    }
    exr_json_out([
        'ok' => true,
        'user' => $res['user'],
        'quota' => exr_quota_snapshot($pdo, (string)($in['fp'] ?? '')),
        'note' => 'Hackathon demo billing mode active — live EcoCash / ZiG checkout enables at commercial launch.',
    ]);
}

// ── Unified Conversational Endpoint (IP-Protected, Zero-Burn + Smart Product OCR) ─
if ($uri === '/api/chat' && $meth === 'POST') {
    $in       = exr_json_in();
    $mode     = (($in['mode'] ?? 'scam') === 'product') ? 'product' : 'scam';
    $lang     = exr_normalize_lang((string)($in['lang'] ?? 'en'));
    $rawText  = trim((string)($in['message'] ?? ''));
    $ocrRaw   = trim((string)($in['ocr_text'] ?? ''));
    $detBc    = preg_replace('/\D/', '', (string)($in['detected_barcode'] ?? ''));
    $hasImage = !empty($in['has_image']);
    $userName = substr(trim((string)($in['username'] ?? '')), 0, 28);
    $history  = is_array($in['history'] ?? null) ? $in['history'] : [];
    $clientFp = (string)($in['fp'] ?? '');

    // 1. Burst & IP block check BEFORE any processing (protects against spam floods)
    $burstGuard = exr_quota_enforce($pdo, false, $clientFp);
    if (!$burstGuard['allowed']) {
        if (!empty($burstGuard['retry_after'])) header('Retry-After: ' . (int)$burstGuard['retry_after']);
        exr_json_out(array_merge(['ok' => false], $burstGuard), (int)$burstGuard['status']);
    }

    // 2. Filter OCR text so curved-bottle symbol soup never misleads scoring or clutters cards
    $ocrInfo  = exr_filter_ocr_text($ocrRaw);
    $cleanOcr = $ocrInfo['clean_text'];

    // Extract recent product context from chat history so follow-ups ("paid $1.50", "missing Original") work smoothly
    $recentBrand = '';
    if ($mode === 'product') {
        for ($i = count($history) - 1; $i >= max(0, count($history) - 4); $i--) {
            $h = $history[$i];
            if (!empty($h['brand'])) {
                $recentBrand = (string)$h['brand'];
                break;
            }
            if (!empty($h['text'])) {
                $hp = exr_parse_product_chat((string)$h['text']);
                if ($hp['product_name'] !== '') {
                    $recentBrand = $hp['product_name'];
                    break;
                }
            }
        }
    }

    $combinedText = trim($rawText . ($cleanOcr !== '' ? "\n" . $cleanOcr : '') . ($detBc !== '' ? "\n" . $detBc : ''));

    // Conversational Intent Brain: greetings, questions, follow-ups (does NOT burn check quota!)
    if (!$hasImage && $rawText !== '') {
        $brain = exr_try_conversational_reply($pdo, $rawText, $mode, $userName, $history, $lang);
        if (is_array($brain)) {
            if (!empty($brain['auto_route'])) {
                $mode = $brain['auto_route'];
            } else {
                exr_json_out(array_merge([
                    'ok' => true,
                    'mode' => $mode,
                    'lang' => $lang,
                    'quota' => exr_quota_snapshot($pdo, $clientFp),
                ], $brain));
            }
        }
    }

    if ($combinedText === '' && !$hasImage) {
        exr_json_out(['ok' => false, 'error' => 'Please enter a message or attach an image.'], 400);
    }

    // 3. Real verification check -> enforce & consume 1 daily quota credit (IP + Device + FP + Signed Cookie)
    $gateQuota = exr_quota_enforce($pdo, true, $clientFp, false);
    if (!$gateQuota['allowed']) {
        if (!empty($gateQuota['retry_after'])) header('Retry-After: ' . (int)$gateQuota['retry_after']);
        exr_json_out(array_merge(['ok' => false], $gateQuota), (int)$gateQuota['status']);
    }
    $quotaSnap = $gateQuota['quota'];

    // Handle Scam screenshot uploaded with unreadable/empty OCR & generic question
    $genericQuestion = ($rawText === '' || (bool)preg_match('/^(?:i\s+(?:got|saw|received|found)\s+this.*?)?(?:is\s+(?:it|this)\s+)?(?:real\s+or\s+fake|legit\s+or\s+fake|a\s+scam|fake|genuine|real|check\s+this|please\s+check)\??$/i', trim(preg_replace('/\b(in\s+facebook|on\s+facebook|on\s+whatsapp|message|pic|image|photo|bottle|drink|cream|product)\b/i', '', $rawText))));
    if ($mode === 'scam' && $hasImage && $cleanOcr === '' && $detBc === '' && $genericQuestion) {
        $who = $userName !== '' ? " {$userName}" : '';
        $msg = "Got your screenshot{$who}, but I couldn't clearly read the text inside the image. Paste the link, sender number, or a key line from the message so I can score it accurately.";
        exr_json_out([
            'ok' => true,
            'reply_type' => 'verdict',
            'mode' => 'scam',
            'lang' => $lang,
            'lang_label' => exr_supported_languages()[$lang] ?? 'English',
            'index' => ['score' => 48, 'level' => 3, 'color' => 'amber', 'label' => 'Uncertain — Need Clearer Text', 'short' => 'Could not extract readable text from the image.'],
            'signals' => [
                'Screenshot received, but text inside the image was too small or blurred to verify automatically.',
                'Paste the URL, +263 number, or 1 sentence from the screenshot for an instant score.',
            ],
            'privacy_redactions' => 0,
            'guidance' => [
                'en' => $msg,
                'sn' => exr_localized_guidance('sn', 'scam', 48),
                'nd' => exr_localized_guidance('nd', 'scam', 48),
                $lang => ($lang === 'en' ? $msg : exr_localized_guidance($lang, 'scam', 48)),
            ],
            'safe_action' => $msg,
            'meta' => 'Exornet Image Check • 0 tokens',
            'quota' => $quotaSnap,
        ]);
    }

    if ($mode === 'scam') {
        $pii    = exr_scrub_pii($combinedText);
        $parsed = exr_parse_scam_chat($pii['scrubbed_text']);
        $gate1  = exr_analyze_scam($pdo, $parsed['message'], $parsed['sender']);

        if ($hasImage && $ocrRaw !== '' && preg_match('/\bFAKE\b/', $ocrRaw)) {
            $gate1['risk_score'] = max((int)$gate1['risk_score'], 88);
            array_unshift($gate1['reasons'], 'Image contains an explicit "FAKE" scam-warning stamp.');
        }
        if ($hasImage && $cleanOcr !== '' && (int)$gate1['risk_score'] === 0 && preg_match('/\b(free|offer|giveaway|voucher|win|profit|invest|click|claim|reward|gb|usd|zwl|zig)\b/i', $cleanOcr)) {
            $gate1['risk_score'] = 58;
            $gate1['reasons'] = ['Promotional or financial claim read from screenshot—verify via official channels before trusting.'];
        }

        $index = exr_index_band('scam', (int)$gate1['risk_score']);
        $ai    = exr_caimex_call($pdo, 'scam', $pii['scrubbed_text'], $gate1);

        $signals = array_slice($gate1['reasons'], 0, 3);
        if ($hasImage && $ocrInfo['snippet'] !== '') {
            array_unshift($signals, 'Read from image: "' . $ocrInfo['snippet'] . '..."');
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
            'meta' => ($hasImage && $cleanOcr !== '' ? 'Exornet OCR + Check' : ($ai['engine_mode'] ?? 'Exornet Fast Check')) . ' • ' . ($ai['latency_ms'] ?? 5) . 'ms',
            'quota' => $quotaSnap,
        ]);
    }

    // ── Product Verification Mode (OCR-Cleaned, Zero False-Genuine, Guided Follow-Ups) ──
    $parsed = exr_parse_product_chat($combinedText, $recentBrand);
    if ($detBc !== '' && $parsed['barcode'] === '') {
        $parsed['barcode'] = $detBc;
    }
    $gate1 = exr_analyze_product($pdo, $parsed);
    $index = exr_index_band('product', (int)$gate1['risk_score']);

    if (!empty($gate1['unverified_visual_only'])) {
        $index['label'] = !empty($gate1['is_comparison']) ? 'Needs Side-by-Side Check' : 'Need Back Label / Proof';
        $index['short'] = 'Front photo alone cannot prove authenticity—verify barcode, batch, seal, or price.';
    }

    $label = $gate1['matched_product']['name'] ?? ($parsed['product_name'] ?: substr($rawText ?: 'Product Photo', 0, 48));
    $ai    = exr_caimex_call($pdo, 'product', $label, $gate1);

    $signals = array_slice($gate1['reasons'], 0, 3);
    if ($hasImage) {
        if ($detBc !== '') {
            array_unshift($signals, "Scanned barcode from photo: {$detBc}");
        } elseif ($ocrInfo['quality'] === 'high' && $ocrInfo['snippet'] !== '') {
            array_unshift($signals, 'Read from label: "' . $ocrInfo['snippet'] . '"');
        } elseif ($ocrInfo['quality'] === 'low' && $ocrInfo['snippet'] !== '') {
            array_unshift($signals, $ocrInfo['snippet'] . ' (no barcode/batch visible on this side)');
        } else {
            array_unshift($signals, 'Product photo scanned — curved/front label has no readable barcode or batch code visible.');
        }
        $signals = array_slice($signals, 0, 3);
    }

    $pdo->prepare("INSERT INTO verification_logs (check_kind,channel,subject,verdict,risk_score,location,created_at) VALUES ('product','web',?,?,?,'Web Chat',?)")
        ->execute([substr($label, 0, 80), $index['label'], $index['score'], gmdate('Y-m-d\TH:i:s\Z')]);

    $defaultProdEn = !empty($gate1['unverified_visual_only'])
        ? 'Tap one quick check below, or flip the item to snap the back barcode / neck batch code for a definitive score.'
        : ($ai['guidance_en'] ?? exr_localized_guidance('en', 'product', $index['score']));

    $guidance = [
        'en' => $defaultProdEn,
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
        'detected_brand' => $gate1['detected_brand'] ?? '',
        'quick_actions' => $gate1['quick_actions'] ?? [],
        'index' => $index,
        'signals' => $signals,
        'privacy_redactions' => 0,
        'scan_velocity' => $gate1['scan_velocity'],
        'guidance' => $guidance,
        'safe_action' => $ai['safe_action'] ?? '',
        'meta' => ($hasImage ? 'Exornet Vision + Check' : ($ai['engine_mode'] ?? 'Exornet Fast Check')) . ' • ' . ($ai['latency_ms'] ?? 5) . 'ms',
        'quota' => $quotaSnap,
    ]);
}

// ── Direct REST Endpoints (Also Protected by IP Quota Shield) ─────────────────────
if ($uri === '/api/verify/scam' && $meth === 'POST') {
    $in = exr_json_in();
    $q  = exr_quota_enforce($pdo, true, (string)($in['fp'] ?? ''));
    if (!$q['allowed']) exr_json_out(array_merge(['ok' => false], $q), (int)$q['status']);
    $pii   = exr_scrub_pii((string)($in['message'] ?? ''));
    $gate1 = exr_analyze_scam($pdo, $pii['scrubbed_text'], (string)($in['sender'] ?? ''));
    $index = exr_index_band('scam', (int)$gate1['risk_score']);
    $ai    = exr_caimex_call($pdo, 'scam', $pii['scrubbed_text'], $gate1);
    exr_json_out(['ok' => true, 'privacy' => $pii, 'index' => $index, 'gate1' => $gate1, 'caimex' => $ai, 'quota' => $q['quota']]);
}

if ($uri === '/api/verify/product' && $meth === 'POST') {
    $in = exr_json_in();
    $q  = exr_quota_enforce($pdo, true, (string)($in['fp'] ?? ''));
    if (!$q['allowed']) exr_json_out(array_merge(['ok' => false], $q), (int)$q['status']);
    $gate1 = exr_analyze_product($pdo, $in);
    $index = exr_index_band('product', (int)$gate1['risk_score']);
    $label = $gate1['matched_product']['name'] ?? 'Consumer Item';
    $ai    = exr_caimex_call($pdo, 'product', $label, $gate1);
    exr_json_out(['ok' => true, 'product_label' => $label, 'index' => $index, 'gate1' => $gate1, 'caimex' => $ai, 'quota' => $q['quota']]);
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

if ($uri === '/pricing' || $uri === '/plans' || $uri === '/premium') {
    require dirname(__DIR__) . '/includes/_view_pricing.php';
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
