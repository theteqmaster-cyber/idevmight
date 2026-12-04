<?php
/**
 * index.php — Unified Server-Side Router & Protected API Gateway for EXORNET.
 * Enforces wish2026 server-side authentication BEFORE any route or view executes.
 */

require_once dirname(__DIR__) . '/includes/_guard.php';
require_once dirname(__DIR__) . '/includes/_engine.php';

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

// ── Protected JSON API Endpoints ──────────────────────────────────────────────────
if ($uri === '/api/overview') {
    $products = $pdo->query("SELECT * FROM products ORDER BY brand ASC")->fetchAll();
    $recalled = $pdo->query("SELECT * FROM recalled_batches ORDER BY flagged_at DESC")->fetchAll();
    $threats  = $pdo->query("SELECT * FROM threat_indicators ORDER BY reports_count DESC LIMIT 10")->fetchAll();
    $reports  = $pdo->query("SELECT * FROM citizen_reports ORDER BY id DESC LIMIT 12")->fetchAll();
    $checks   = (int)$pdo->query("SELECT COUNT(*) FROM verification_logs")->fetchColumn();

    $scamsBlocked = 0;
    foreach ($threats as $t) $scamsBlocked += (int)$t['reports_count'];
    $scamsBlocked += (int)$pdo->query("SELECT COUNT(*) FROM verification_logs WHERE check_kind='scam' AND risk_score>=60")->fetchColumn();
    $fakesFlagged = count($recalled) + (int)$pdo->query("SELECT COUNT(*) FROM verification_logs WHERE check_kind='product' AND risk_score>=60")->fetchColumn();

    $hotMap = [];
    foreach ($reports as $r) {
        $loc = $r['location'];
        if (!isset($hotMap[$loc])) $hotMap[$loc] = ['location' => $loc, 'scams' => 0, 'counterfeits' => 0, 'max_credibility' => 0];
        if ($r['report_kind'] === 'scam') $hotMap[$loc]['scams']++;
        else $hotMap[$loc]['counterfeits']++;
        $hotMap[$loc]['max_credibility'] = max($hotMap[$loc]['max_credibility'], (int)$r['credibility_score']);
    }
    $hotspots = array_values($hotMap);
    usort($hotspots, fn($a, $b) => ($b['scams'] + $b['counterfeits']) <=> ($a['scams'] + $a['counterfeits']));

    $calls = (int)$pdo->query("SELECT COALESCE((SELECT v FROM meta_counters WHERE k='caimex_calls'), 0)")->fetchColumn();
    $toks  = (int)$pdo->query("SELECT COALESCE((SELECT v FROM meta_counters WHERE k='tokens_saved'), 0)")->fetchColumn();
    $apiKey = exr_env('CAIMEX_API_KEY', '');

    exr_json_out([
        'ok' => true,
        'kpis' => [
            'registered_skus' => count($products),
            'scam_attempts_intercepted' => $scamsBlocked,
            'counterfeit_units_flagged' => $fakesFlagged,
            'live_checks_run' => $checks,
        ],
        'caimex' => [
            'mode' => ($apiKey !== '' && $apiKey !== 'your_caimex_api_key_here') ? 'LIVE_SOVEREIGN_API' : 'SOVEREIGN_HYBRID_FAILSAFE',
            'calls_processed' => $calls,
            'tokens_optimized_est' => $toks,
        ],
        'registered_products' => $products,
        'hotspots' => $hotspots,
        'recent_reports' => $reports,
        'team_qr_link' => '/?qpass=' . exr_qr_token_today(),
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

if ($uri === '/api/report' && $meth === 'POST') {
    $in   = exr_json_in();
    $kind = ($in['report_kind'] ?? 'scam') === 'product' ? 'product' : 'scam';
    $subj = substr(trim((string)($in['subject'] ?? 'Citizen Alert')), 0, 130);
    $ind  = trim((string)($in['indicator'] ?? ''));
    if ($kind === 'scam' && preg_match('/^(?:\+?263|07)/', $ind)) {
        $ind = exr_normalize_phone($ind);
    }
    $loc  = trim((string)($in['location'] ?? 'Harare')) ?: 'Harare';
    $det  = exr_scrub_pii((string)($in['details'] ?? ''))['scrubbed_text'];
    $hash = exr_hash_reporter((string)($in['reporter_contact'] ?? uniqid('anon_', true)));

    $st = $pdo->prepare("SELECT reporter_hash, location FROM citizen_reports WHERE LOWER(indicator)=LOWER(?) AND indicator!=''");
    $st->execute([$ind]);
    $rows = $st->fetchAll();
    $reps = [$hash => true];
    $locs = [$loc => true];
    foreach ($rows as $r) {
        $reps[$r['reporter_hash']] = true;
        $locs[$r['location']] = true;
    }

    $cred   = exr_cluster_credibility(count($reps), count($locs), ($ind !== '' && strlen($det) >= 12), 62);
    $routed = ($kind === 'scam') ? 'Econet Fraud Ops & ZRP Cyber' : 'CPC, MCAZ, SAZ & Brand QA';
    $now    = gmdate('Y-m-d\TH:i:s\Z');

    $pdo->prepare("INSERT INTO citizen_reports (report_kind,subject,indicator,location,details,reporter_hash,credibility_score,cluster_status,routed_to,created_at) VALUES (?,?,?,?,?,?,?,?,?,?)")
        ->execute([$kind, $subj, substr($ind, 0, 110), $loc, substr($det, 0, 480), $hash, $cred['credibility_score'], $cred['cluster_status'], $routed, $now]);

    exr_json_out([
        'ok' => true,
        'reporter_pseudonym' => $hash,
        'credibility_score' => $cred['credibility_score'],
        'cluster_status' => $cred['cluster_status'],
        'routed_to' => $routed,
    ]);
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
            'screen' => "CON Welcome to EXORNET Zimbabwe\n(Zero-Rated Consumer Shield)\n1. Check Scam Number / Link\n2. Verify Product Barcode/Batch\n3. Check Hologram Serial\n4. Report Scam or Fake Item",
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
        if ($inp === '1') { $setStage('ASK_SCAM'); exr_json_out(['type' => 'CON', 'screen' => "CON Enter suspicious +263 number, domain, or SMS snippet:\n(0 to Main Menu)"]); }
        if ($inp === '2') { $setStage('ASK_PROD'); exr_json_out(['type' => 'CON', 'screen' => "CON Enter 13-digit Barcode OR Batch Code (e.g. MZ26-1104A or MZ-FAKE-882):"]); }
        if ($inp === '3') { $setStage('ASK_SERIAL'); exr_json_out(['type' => 'CON', 'screen' => "CON Enter Hologram Serial Code (e.g. EXR-MZ-100201 or EXR-MZ-998877):"]); }
        if ($inp === '4') { $setStage('ASK_LOC'); exr_json_out(['type' => 'CON', 'screen' => "CON Enter Town/Suburb of incident (e.g. Mbare, Chitungwiza, Bulawayo):"]); }
        exr_json_out(['type' => 'CON', 'screen' => 'CON Invalid choice. Reply 1, 2, 3, or 4 (or 0 to reset).']);
    }

    if ($stage === 'ASK_SCAM') {
        $clearStage();
        $isNum = (bool)preg_match('/^(?:\+?263|07)\d+$/', preg_replace('/\s+/', '', $inp));
        $g1 = exr_analyze_scam($pdo, $isNum ? '' : $inp, $isNum ? $inp : '');
        $pdo->prepare("INSERT INTO verification_logs (check_kind,channel,subject,verdict,risk_score,location,created_at) VALUES ('scam','ussd',?,?,?,'USSD *151*9#',?)")
            ->execute([substr($inp, 0, 80), $g1['verdict'], $g1['risk_score'], gmdate('Y-m-d\TH:i:s\Z')]);
        $r0 = substr($g1['reasons'][0] ?? '', 0, 135);
        exr_json_out(['type' => 'END', 'screen' => "END EXORNET VERDICT: {$g1['verdict']}\nRisk: {$g1['risk_score']}/99\n{$r0}\nNever share your EcoCash PIN!"]);
    }

    if ($stage === 'ASK_PROD') {
        $clearStage();
        $isBc = ctype_digit($inp) && strlen($inp) >= 8;
        $g1 = exr_analyze_product($pdo, $isBc ? ['barcode' => $inp] : ['batch_code' => $inp]);
        $pdo->prepare("INSERT INTO verification_logs (check_kind,channel,subject,verdict,risk_score,location,created_at) VALUES ('product','ussd',?,?,?,'USSD *151*9#',?)")
            ->execute([substr($inp, 0, 80), $g1['verdict'], $g1['risk_score'], gmdate('Y-m-d\TH:i:s\Z')]);
        $r0 = substr($g1['reasons'][0] ?? '', 0, 145);
        exr_json_out(['type' => 'END', 'screen' => "END EXORNET QUALITY CHECK:\n{$g1['verdict']} (Risk {$g1['risk_score']}/99)\n{$r0}"]);
    }

    if ($stage === 'ASK_SERIAL') {
        $clearStage();
        $g1 = exr_analyze_product($pdo, ['serial_code' => $inp, 'location' => 'USSD Check']);
        $r0 = substr($g1['reasons'][0] ?? '', 0, 150);
        exr_json_out(['type' => 'END', 'screen' => "END EXORNET SERIAL CHECK:\n{$g1['verdict']}\n{$r0}"]);
    }

    if ($stage === 'ASK_LOC') {
        $setStage('ASK_REP_BODY', $inp);
        exr_json_out(['type' => 'CON', 'screen' => 'CON Enter scammer number OR fake product batch/shop detail:']);
    }

    $clearStage();
    $loc  = $sess['extra'] ?: 'Harare';
    $hash = exr_hash_reporter($sid);
    $pdo->prepare("INSERT INTO citizen_reports (report_kind,subject,indicator,location,details,reporter_hash,credibility_score,cluster_status,routed_to,created_at) VALUES ('product',?,?,?,?,?,64,'CORROBORATED_WATCHLIST','CPC & Econet Desk',?)")
        ->execute(["USSD Alert ({$loc})", substr($inp, 0, 40), $loc, $inp, $hash, gmdate('Y-m-d\TH:i:s\Z')]);
    exr_json_out(['type' => 'END', 'screen' => "END Logged anonymously ({$hash})!\nRouted to CPC & Econet Desk."]);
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
        $reply = "🛡️ *EXORNET QUALITY SHIELD*\n*Verdict:* {$g1['badge']}\n*Risk:* {$g1['risk_score']}/99\n\n• " . implode("\n• ", array_slice($g1['reasons'], 0, 3)) . "\n\n💬 {$gTxt}";
        exr_json_out(['ok' => true, 'mode' => 'product', 'risk_score' => $g1['risk_score'], 'reply' => $reply]);
    }

    $pii = exr_scrub_pii($txt);
    $g1  = exr_analyze_scam($pdo, $pii['scrubbed_text'], '');
    $ai  = exr_caimex_call($pdo, 'scam', $pii['scrubbed_text'], $g1);
    $gTxt = $ai['guidance_' . $lang] ?? $ai['guidance_en'];
    $reply = "🚨 *EXORNET SCAM SHIELD*\n*Verdict:* {$g1['badge']}\n*Risk:* {$g1['risk_score']}/99\n\n• " . implode("\n• ", array_slice($g1['reasons'], 0, 3)) . "\n\n💬 {$gTxt}";
    exr_json_out(['ok' => true, 'mode' => 'scam', 'risk_score' => $g1['risk_score'], 'reply' => $reply]);
}

if ($uri === '/api/reset' && $meth === 'POST') {
    exr_json_out(exr_reset_and_seed($pdo));
}

// ── Protected Server-Side Rendered Views ──────────────────────────────────────────
header('Cache-Control: no-store, no-cache, must-revalidate');

if ($uri === '/deck' || $uri === '/deck.php' || $uri === '/deck.html') {
    require dirname(__DIR__) . '/includes/_view_deck.php';
    exit;
}

if ($uri === '/warroom' || $uri === '/warroom.php' || $uri === '/research') {
    require dirname(__DIR__) . '/includes/_view_warroom.php';
    exit;
}

require dirname(__DIR__) . '/includes/_view_app.php';
