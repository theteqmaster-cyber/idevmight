<?php
/**
 * api/index.php — Unified Router for EXORNET Public Showcase, Live Demo & Private Team Vault.
 *
 * Public Showcase & Demo (Zero-Friction for Judges & Citizens):
 *   /            → 1.2s EXORNET Decoy Reveal → Clean Hub Dashboard (Demo, Deck, GitHub, Team)
 *   /demo        → Clean, Breathable Live Exornet Demo (Scam Shield, Product Shield, *151*9# USSD)
 *   /deck        → Clean 5-Slide Public Finals Pitch Deck
 *   /api/verify/*, /api/ussd, /api/whatsapp, /api/overview (public-safe summary only)
 *
 * Private Team-Only Routes (Strictly Server-Side Locked behind wish2026):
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

// ── Public-Safe Demo JSON APIs ────────────────────────────────────────────────────
if ($uri === '/api/overview') {
    $products = $pdo->query("SELECT barcode, name, brand, manufacturer, category, batch_example, min_genuine_usd FROM products ORDER BY brand ASC")->fetchAll();
    $apiKey = exr_env('CAIMEX_API_KEY', '');
    exr_json_out([
        'ok' => true,
        'caimex_mode' => ($apiKey !== '' && $apiKey !== 'your_caimex_api_key_here') ? 'CAIMEx Live' : 'Hybrid Edge',
        'registered_products' => $products,
    ]);
}

if ($uri === '/api/verify/scam' && $meth === 'POST') {
    $in  = exr_json_in();
    $msg = (string)($in['message'] ?? '');
    $snd = (string)($in['sender'] ?? '');
    $loc = trim((string)($in['location'] ?? 'Harare')) ?: 'Harare';

    $pii   = exr_scrub_pii($msg);
    $gate1 = exr_analyze_scam($pdo, $pii['scrubbed_text'], $snd);
    $ai    = exr_caimex_call($pdo, 'scam', $pii['scrubbed_text'], $gate1);

    $pdo->prepare("INSERT INTO verification_logs (check_kind,channel,subject,verdict,risk_score,location,created_at) VALUES ('scam','web',?,?,?,?,?)")
        ->execute([substr($snd ?: $pii['scrubbed_text'], 0, 90), $gate1['verdict'], $gate1['risk_score'], $loc, gmdate('Y-m-d\TH:i:s\Z')]);

    exr_json_out(['ok' => true, 'privacy' => $pii, 'gate1' => $gate1, 'caimex' => $ai]);
}

if ($uri === '/api/verify/product' && $meth === 'POST') {
    $in    = exr_json_in();
    $gate1 = exr_analyze_product($pdo, $in);
    $label = $gate1['matched_product']['name'] ?? (trim((string)($in['product_name'] ?? '')) ?: (trim((string)($in['batch_code'] ?? '')) ?: (trim((string)($in['serial_code'] ?? '')) ?: 'Consumer Item')));
    $ai    = exr_caimex_call($pdo, 'product', $label, $gate1);
    $loc   = trim((string)($in['location'] ?? 'Harare')) ?: 'Harare';

    $pdo->prepare("INSERT INTO verification_logs (check_kind,channel,subject,verdict,risk_score,location,created_at) VALUES ('product','web',?,?,?,?,?)")
        ->execute([substr($label, 0, 90), $gate1['verdict'], $gate1['risk_score'], $loc, gmdate('Y-m-d\TH:i:s\Z')]);

    exr_json_out(['ok' => true, 'product_label' => $label, 'gate1' => $gate1, 'caimex' => $ai]);
}

if ($uri === '/api/ussd' && $meth === 'POST') {
    $in  = exr_json_in();
    $sid = substr(trim((string)($in['session_id'] ?? 'demo_phone')), 0, 64);
    $inp = trim((string)($in['input'] ?? '*151*9#'));

    if (in_array($inp, ['', '*151*9#', '*789#', '0', '00'], true)) {
        $pdo->prepare("INSERT INTO ussd_sessions VALUES (?,'MAIN','',?) ON CONFLICT(session_id) DO UPDATE SET stage='MAIN',extra='',updated_at=excluded.updated_at")
            ->execute([$sid, time()]);
        exr_json_out([
            'type' => 'CON',
            'screen' => "CON Welcome to EXORNET Zimbabwe\n(Zero-Data Consumer Shield)\n1. Check Scam Number / Link\n2. Verify Barcode or Batch\n3. Check Hologram Serial",
        ]);
    }

    $st = $pdo->prepare("SELECT stage, extra FROM ussd_sessions WHERE session_id=? LIMIT 1");
    $st->execute([$sid]);
    $sess  = $st->fetch() ?: ['stage' => 'MAIN', 'extra' => ''];
    $stage = $sess['stage'];

    $setStage = function (string $nextStage, string $extra = '') use ($pdo, $sid) {
        $pdo->prepare("INSERT INTO ussd_sessions VALUES (?,?,?,?) ON CONFLICT(session_id) DO UPDATE SET stage=excluded.stage,extra=excluded.extra,updated_at=excluded.updated_at")
            ->execute([$sid, $nextStage, $extra, time()]);
    };
    $clearStage = fn() => $pdo->prepare("DELETE FROM ussd_sessions WHERE session_id=?")->execute([$sid]);

    if ($stage === 'MAIN') {
        if ($inp === '1') { $setStage('ASK_SCAM'); exr_json_out(['type' => 'CON', 'screen' => "CON Enter suspicious +263 number, domain, or SMS:\n(0 for Main Menu)"]); }
        if ($inp === '2') { $setStage('ASK_PROD'); exr_json_out(['type' => 'CON', 'screen' => "CON Enter 13-digit Barcode OR Batch Code (e.g. MZ26-1104A or MZ-FAKE-882):"]); }
        if ($inp === '3') { $setStage('ASK_SERIAL'); exr_json_out(['type' => 'CON', 'screen' => "CON Enter Hologram Serial (e.g. EXR-MZ-100201 or EXR-MZ-998877):"]); }
        exr_json_out(['type' => 'CON', 'screen' => 'CON Invalid choice. Reply 1, 2, or 3 (0 to reset).']);
    }

    if ($stage === 'ASK_SCAM') {
        $clearStage();
        $isNum = (bool)preg_match('/^(?:\+?263|07)\d+$/', preg_replace('/\s+/', '', $inp));
        $g1 = exr_analyze_scam($pdo, $isNum ? '' : $inp, $isNum ? $inp : '');
        $r0 = substr($g1['reasons'][0] ?? '', 0, 140);
        exr_json_out(['type' => 'END', 'screen' => "END EXORNET VERDICT: {$g1['verdict']}\nRisk: {$g1['risk_score']}/99\n{$r0}\nNever share your EcoCash PIN."]);
    }

    if ($stage === 'ASK_PROD') {
        $clearStage();
        $isBc = ctype_digit($inp) && strlen($inp) >= 8;
        $g1 = exr_analyze_product($pdo, $isBc ? ['barcode' => $inp] : ['batch_code' => $inp]);
        $r0 = substr($g1['reasons'][0] ?? '', 0, 145);
        exr_json_out(['type' => 'END', 'screen' => "END EXORNET QUALITY CHECK:\n{$g1['verdict']} (Risk {$g1['risk_score']}/99)\n{$r0}"]);
    }

    $clearStage();
    $g1 = exr_analyze_product($pdo, ['serial_code' => $inp, 'location' => 'USSD Check']);
    $r0 = substr($g1['reasons'][0] ?? '', 0, 150);
    exr_json_out(['type' => 'END', 'screen' => "END EXORNET SERIAL CHECK:\n{$g1['verdict']}\n{$r0}"]);
}

if ($uri === '/api/whatsapp' && $meth === 'POST') {
    $in   = exr_json_in();
    $txt  = trim((string)($in['message'] ?? ''));
    $lang = in_array($in['lang'] ?? 'en', ['en','sn','nd'], true) ? $in['lang'] : 'en';
    $digits = preg_replace('/\D/', '', $txt);
    $isProd = (in_array(strlen($digits), [8,12,13], true) && strlen($txt) <= 18)
           || preg_match('/^(?:MZ|DLT-|NV-|PFK-|THZ-|MCP-|CC-|GLOW-|EXR-)/i', $txt)
           || preg_match('/\b(mazoe|nivea|lotion|cream|batch|barcode|coca-cola|mcaz)\b/i', $txt);

    if ($isProd) {
        $isSer = stripos($txt, 'EXR-') === 0;
        $isBc  = in_array(strlen($digits), [8,12,13], true) && strlen($txt) <= 18;
        $g1 = exr_analyze_product($pdo, [
            'barcode' => $isBc ? $digits : '',
            'batch_code' => (!$isBc && !$isSer && strlen($txt) <= 20) ? $txt : '',
            'serial_code' => $isSer ? $txt : '',
            'product_name' => strlen($txt) > 20 ? $txt : '',
            'notes' => $txt,
            'location' => 'WhatsApp +263',
        ]);
        $ai = exr_caimex_call($pdo, 'product', substr($txt, 0, 50), $g1);
        $gTxt = $ai['guidance_' . $lang] ?? $ai['guidance_en'];
        $reply = "EXORNET QUALITY SHIELD\nVerdict: {$g1['badge']}\nRisk: {$g1['risk_score']}/99\n\n{$gTxt}";
        exr_json_out(['ok' => true, 'mode' => 'product', 'risk_score' => $g1['risk_score'], 'reply' => $reply]);
    }

    $pii = exr_scrub_pii($txt);
    $g1  = exr_analyze_scam($pdo, $pii['scrubbed_text'], '');
    $ai  = exr_caimex_call($pdo, 'scam', $pii['scrubbed_text'], $g1);
    $gTxt = $ai['guidance_' . $lang] ?? $ai['guidance_en'];
    $reply = "EXORNET SCAM SHIELD\nVerdict: {$g1['badge']}\nRisk: {$g1['risk_score']}/99\n\n{$gTxt}";
    exr_json_out(['ok' => true, 'mode' => 'scam', 'risk_score' => $g1['risk_score'], 'reply' => $reply]);
}

// ── Private Server-Side Protected Routes (wish2026) ───────────────────────────────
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

// ── Clean Public Showcase Views ───────────────────────────────────────────────────
header('Cache-Control: no-store, no-cache, must-revalidate');

if ($uri === '/demo' || $uri === '/app') {
    require dirname(__DIR__) . '/includes/_view_demo.php';
    exit;
}

if ($uri === '/deck' || $uri === '/deck.php' || $uri === '/deck.html') {
    require dirname(__DIR__) . '/includes/_view_deck.php';
    exit;
}

require dirname(__DIR__) . '/includes/_view_home.php';
