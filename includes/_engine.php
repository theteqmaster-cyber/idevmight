<?php
/**
 * _engine.php — Pure-PHP 4-Gate Verification Engine, SQLite WAL Store & Live CAIMEx Client.
 */

function exr_env(string $key, string $default = ''): string {
    static $dotenv = null;
    if ($dotenv === null) {
        $dotenv = [];
        $envFile = dirname(__DIR__) . '/.env';
        if (is_file($envFile) && is_readable($envFile)) {
            foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
                $s = trim($line);
                if ($s === '' || $s[0] === '#' || strpos($s, '=') === false) continue;
                [$k, $v] = explode('=', $s, 2);
                $dotenv[trim($k)] = trim(trim($v), "\"'");
            }
        }
    }
    $val = getenv($key);
    if ($val !== false && $val !== '') return (string)$val;
    return $dotenv[$key] ?? $default;
}

// ── Gate 0: CDPA On-Edge PII Scrubber & Salted SHA-256 Phone Hashing ──────────────
function exr_normalize_phone(string $raw): string {
    $s = preg_replace('/[\s\-()]+/', '', trim($raw));
    if ($s === '') return '';
    if (strpos($s, '+263') === 0) return $s;
    if (strpos($s, '263') === 0 && strlen($s) === 12) return '+' . $s;
    if (strpos($s, '07') === 0 && strlen($s) === 10) return '+263' . substr($s, 1);
    return $s;
}

function exr_hash_reporter(string $id): string {
    $norm = exr_normalize_phone($id) ?: strtolower(trim($id ?: 'anon'));
    return 'zw_usr_' . substr(hash('sha256', 'exornet_zw_sovereign_v1:' . $norm), 0, 12);
}

function exr_scrub_pii(string $text): array {
    $count = 0;
    $cleaned = preg_replace_callback(
        '/\b(pin|otp|code|password)\s*([:=-]?)\s*(\d{4,6})\b/i',
        function ($m) use (&$count) {
            $count++;
            return $m[1] . $m[2] . ' [REDACTED-PIN]';
        },
        $text
    );
    $cleaned = preg_replace('/\b\d{2}[-\s]?\d{6,7}[-\s]?[A-Z][-\s]?\d{2}\b/i', '[REDACTED-ZIM-ID]', $cleaned, -1, $c2);
    $count += $c2;
    $cleaned = preg_replace('/(?:new\s+balance|available\s+balance)\s*[:=-]?\s*(?:usd|zig|zwg|\$)\s*[0-9,.]+/i', '[REDACTED-BALANCE]', $cleaned, -1, $c3);
    $count += $c3;
    return ['scrubbed_text' => $cleaned, 'redactions_applied' => $count, 'cdpa_compliant' => true];
}

// ── GS1 EAN-13 Checksum Helper ────────────────────────────────────────────────────
function exr_make_ean13(string $prefix12): string {
    $d = substr(preg_replace('/\D/', '', $prefix12), 0, 12);
    $sum = 0;
    for ($i = 11, $pos = 0; $i >= 0; $i--, $pos++) {
        $sum += ((int)$d[$i]) * (($pos % 2 === 0) ? 3 : 1);
    }
    $chk = (10 - ($sum % 10)) % 10;
    return $d . $chk;
}

function exr_verify_ean13(string $barcode): array {
    $d = preg_replace('/\D/', '', $barcode);
    $len = strlen($d);
    if (!in_array($len, [8, 12, 13], true)) {
        return [false, "Invalid barcode length ({$len} digits; standard retail EAN-13 requires 13 digits)."];
    }
    $given = (int)$d[$len - 1];
    $sum = 0;
    for ($i = $len - 2, $pos = 0; $i >= 0; $i--, $pos++) {
        $sum += ((int)$d[$i]) * (($pos % 2 === 0) ? 3 : 1);
    }
    $expected = (10 - ($sum % 10)) % 10;
    if ($given !== $expected) {
        return [false, "Failed GS1 Modulo-10 Checksum (ends in {$given}, mathematically must be {$expected}) — fabricated barcode indicator."];
    }
    $p3 = (int)substr($d, 0, 3);
    $origin = 'International GS1 Supply';
    if ($p3 >= 600 && $p3 <= 601) $origin = 'GS1 South Africa (Authorised Regional Supply)';
    elseif ($p3 >= 400 && $p3 <= 440) $origin = 'GS1 Germany (e.g. Beiersdorf / Nivea)';
    elseif ($p3 >= 500 && $p3 <= 509) $origin = 'GS1 UK';
    elseif ($p3 === 890) $origin = 'GS1 India (Pharma / FMCG)';
    return [true, "Valid GS1 Modulo-10 check digit ({$origin})."];
}

// ── SQLite WAL Database (Local data/ + Automatic Vercel /tmp Compatibility) ───────
function exr_get_db(): PDO {
    static $pdo = null;
    if ($pdo !== null) return $pdo;

    $localDataDir = dirname(__DIR__) . '/data';
    $isVercel = !empty(getenv('VERCEL')) || !is_writable(dirname(__DIR__));
    $dbPath = $isVercel ? '/tmp/exornet_zw.sqlite' : ($localDataDir . '/exornet.sqlite');
    if (!$isVercel && !is_dir($localDataDir)) {
        @mkdir($localDataDir, 0775, true);
    }

    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA journal_mode = WAL');
    $pdo->exec('PRAGMA busy_timeout = 5000');

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS products (
            barcode TEXT PRIMARY KEY,
            name TEXT NOT NULL,
            brand TEXT NOT NULL,
            manufacturer TEXT NOT NULL,
            category TEXT NOT NULL,
            batch_regex TEXT NOT NULL,
            batch_example TEXT NOT NULL,
            min_genuine_usd REAL NOT NULL,
            mcaz_reg TEXT DEFAULT ''
        );
        CREATE TABLE IF NOT EXISTS recalled_batches (
            batch_code TEXT PRIMARY KEY,
            product_name TEXT NOT NULL,
            category TEXT NOT NULL,
            reason TEXT NOT NULL,
            hotspot TEXT NOT NULL,
            agency TEXT NOT NULL,
            flagged_at TEXT NOT NULL
        );
        CREATE TABLE IF NOT EXISTS unit_serials (
            serial_code TEXT PRIMARY KEY,
            barcode TEXT NOT NULL,
            product_name TEXT NOT NULL,
            issued_at TEXT NOT NULL
        );
        CREATE TABLE IF NOT EXISTS serial_scans (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            serial_code TEXT NOT NULL,
            location TEXT NOT NULL,
            scanned_at TEXT NOT NULL
        );
        CREATE TABLE IF NOT EXISTS threat_indicators (
            indicator_type TEXT NOT NULL,
            indicator_value TEXT NOT NULL,
            tag TEXT NOT NULL,
            reports_count INTEGER DEFAULT 1,
            hotspot TEXT DEFAULT 'Harare',
            last_seen_at TEXT NOT NULL,
            PRIMARY KEY (indicator_type, indicator_value)
        );
        CREATE TABLE IF NOT EXISTS citizen_reports (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            report_kind TEXT NOT NULL,
            subject TEXT NOT NULL,
            indicator TEXT NOT NULL,
            location TEXT NOT NULL,
            details TEXT NOT NULL,
            reporter_hash TEXT NOT NULL,
            credibility_score INTEGER NOT NULL,
            cluster_status TEXT NOT NULL,
            routed_to TEXT NOT NULL,
            created_at TEXT NOT NULL
        );
        CREATE TABLE IF NOT EXISTS verification_logs (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            check_kind TEXT NOT NULL,
            channel TEXT NOT NULL,
            subject TEXT NOT NULL,
            verdict TEXT NOT NULL,
            risk_score INTEGER NOT NULL,
            location TEXT NOT NULL,
            created_at TEXT NOT NULL
        );
        CREATE TABLE IF NOT EXISTS ussd_sessions (
            session_id TEXT PRIMARY KEY,
            stage TEXT NOT NULL,
            extra TEXT DEFAULT '',
            updated_at INTEGER NOT NULL
        );
        CREATE TABLE IF NOT EXISTS meta_counters (
            k TEXT PRIMARY KEY,
            v INTEGER NOT NULL DEFAULT 0
        );
        CREATE TABLE IF NOT EXISTS ai_cache (
            cache_key TEXT PRIMARY KEY,
            payload_json TEXT NOT NULL,
            created_at INTEGER NOT NULL
        );
    ");

    $cnt = (int)$pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    if ($cnt < 14) {
        exr_reset_and_seed($pdo);
    }
    return $pdo;
}

function exr_reset_and_seed(PDO $pdo): array {
    $now = gmdate('Y-m-d\TH:i:s\Z');
    $bcMazoe   = exr_make_ean13('600110611011');
    $bcMazoeBb = exr_make_ean13('600110611012');
    $bcCoke    = exr_make_ean13('544900000099');
    $bcNivea   = exr_make_ean13('400590088123');
    $bcVasel   = exr_make_ean13('600108735401');
    $bcPfuko   = exr_make_ean13('600961234001');
    $bcHulett  = exr_make_ean13('600123456002');
    $bcZimGold = exr_make_ean13('600980144201');
    $bcDlite   = exr_make_ean13('600980155302');
    $bcGloria  = exr_make_ean13('600960441102');
    $bcCasc    = exr_make_ean13('600110622014');
    $bcCerev   = exr_make_ean13('600918800211');
    $bcPara    = exr_make_ean13('890112233445');
    $bcAmox    = exr_make_ean13('890112233499');

    foreach (['products','recalled_batches','unit_serials','serial_scans','threat_indicators','citizen_reports','verification_logs','ussd_sessions'] as $t) {
        $pdo->exec("DELETE FROM {$t}");
    }

    $pStmt = $pdo->prepare("INSERT INTO products VALUES (?,?,?,?,?,?,?,?,?)");
    foreach ([
        [$bcMazoe,   'Mazoe Orange Crush 2L', 'Mazoe', 'Schweppes Zimbabwe Ltd', 'beverage', '/^MZ26-\d{4}[A-Z]$/', 'MZ26-1104A', 2.80, ''],
        [$bcMazoeBb, 'Mazoe Blackberry / Raspberry 2L', 'Mazoe Blackberry', 'Schweppes Zimbabwe Ltd', 'beverage', '/^MZ26-\d{4}[A-Z]$/', 'MZ26-1188B', 2.80, ''],
        [$bcCoke,    'Coca-Cola Original Taste 500ml PET', 'Coca-Cola', 'Delta Beverages Zimbabwe', 'beverage', '/^DLT-\d{4}-[A-Z]{3}$/', 'DLT-2611-HRE', 0.50, ''],
        [$bcCasc,    'Cascade Dairy Fruit Blend 1L', 'Cascade', 'Schweppes Zimbabwe Ltd', 'beverage', '/^CSC-\d{4}[A-Z]$/', 'CSC-2611A', 1.10, ''],
        [$bcNivea,   'Nivea Radiant & Beauty Even Glow 400ml', 'Nivea', 'Beiersdorf Authorised Zim Supply', 'cosmetic', '/^NV-\d{7}$/', 'NV-4418290', 3.80, 'MCAZ-COS-2025-114'],
        [$bcVasel,   'Vaseline Blue Seal Petroleum Jelly 250ml', 'Vaseline', 'Unilever Zimbabwe Supply', 'cosmetic', '/^VSL-\d{5}[A-Z]$/', 'VSL-26411B', 2.00, ''],
        [$bcPfuko,   'Pfuko Udiwo Traditional Maheu 500ml', 'Pfuko', 'Dairibord Zimbabwe', 'beverage', '/^PFK-2026-\d{3}$/', 'PFK-2026-118', 0.55, ''],
        [$bcHulett,  'Huletts SunSweet Brown Sugar 2kg', 'Huletts', 'Tongaat Hulett Zimbabwe', 'grocery', '/^THZ-26\d{2}-[A-Z]{3}$/', 'THZ-2610-CHR', 2.20, ''],
        [$bcZimGold, 'ZimGold Pure Cooking Oil 2L', 'ZimGold', 'Pure Oil Industries Zimbabwe', 'grocery', '/^ZMG-\d{4}[A-Z]$/', 'ZMG-2611A', 3.10, ''],
        [$bcDlite,   'D\'Lite Pure Vegetable Oil 2L', 'D\'Lite', 'Surface Wilmar Zimbabwe', 'grocery', '/^DLV-\d{4}[A-Z]$/', 'DLV-2611C', 3.00, ''],
        [$bcGloria,  'Gloria Self-Raising Flour 2kg', 'Gloria', 'National Foods Zimbabwe', 'grocery', '/^NFZ-\d{4}[A-Z]$/', 'NFZ-2610H', 1.90, ''],
        [$bcCerev,   'Cerevita Instant Cereal 500g', 'Cerevita', 'Nestlé Zimbabwe', 'grocery', '/^CRV-\d{5}$/', 'CRV-26114', 2.60, ''],
        [$bcPara,    'Paracetamol 500mg Blister Pack (20s)', 'NatPharm Essential', 'CAPS / NatPharm Verified', 'medicine', '/^MCP-26-\d{4}$/', 'MCP-26-0912', 0.80, 'MCAZ-MED-8821'],
        [$bcAmox,    'Amoxicillin 500mg Capsules (15s)', 'Varichem / NatPharm', 'Varichem Pharmaceuticals Zim', 'medicine', '/^VRC-26-\d{4}$/', 'VRC-26-0418', 1.80, 'MCAZ-MED-4410'],
    ] as $row) { $pStmt->execute($row); }

    $rbStmt = $pdo->prepare("INSERT INTO recalled_batches VALUES (?,?,?,?,?,?,?)");
    foreach ([
        ['MZ-FAKE-882',  'Counterfeit Orange Cordial 2L', 'beverage', 'Adulterated saccharin refill & unsealed caps', 'Mbare Musika, Harare', 'CPC & SAZ', '2026-11-28'],
        ['NV-9900-FAKE', 'Fake Nivea Even Glow Lotion', 'cosmetic', 'Illicit repackaging with undeclared hydroquinone', 'Harare Downtown Tuck-Shops', 'MCAZ & CPC', '2026-11-30'],
        ['CC-0012-BYO',  'Refilled Carbonated Cola 500ml', 'beverage', 'Backyard carbonation & expired syrup', 'Lobengula St, Bulawayo', 'CPC & ZRP', '2026-12-01'],
        ['GLOW-MCAZ-77', 'Miracle Quick-Bleach Cream', 'cosmetic', 'Fraudulent "MCAZ Approved" logo + toxic mercury salts', 'Makoni Shopping Centre, Chitungwiza', 'MCAZ Enforcement', '2026-12-02'],
    ] as $row) { $rbStmt->execute($row); }

    $usStmt = $pdo->prepare("INSERT INTO unit_serials VALUES (?,?,?,?)");
    foreach ([
        ['EXR-MZ-100201', $bcMazoe, 'Mazoe Orange Crush 2L', '2026-11-15'],
        ['EXR-NV-550192', $bcNivea, 'Nivea Radiant & Beauty Even Glow 400ml', '2026-11-10'],
        ['EXR-MZ-998877', $bcMazoe, 'Mazoe Orange Crush 2L', '2026-11-01'],
    ] as $row) { $usStmt->execute($row); }

    $scStmt = $pdo->prepare("INSERT INTO serial_scans (serial_code, location, scanned_at) VALUES (?,?,?)");
    foreach ([
        ['EXR-MZ-998877', 'Mbare Musika, Harare', '2026-12-04T08:12:00Z'],
        ['EXR-MZ-998877', 'Chitungwiza Unit L', '2026-12-04T09:05:00Z'],
        ['EXR-MZ-998877', 'Renkini, Bulawayo', '2026-12-04T09:44:00Z'],
        ['EXR-MZ-998877', 'Sakubva, Mutare', '2026-12-04T10:18:00Z'],
        ['EXR-MZ-998877', 'Harare CBD Tuck-Shop', '2026-12-04T11:02:00Z'],
    ] as $row) { $scStmt->execute($row); }

    $thStmt = $pdo->prepare("INSERT INTO threat_indicators VALUES (?,?,?,?,?,?)");
    foreach ([
        ['phone',  '+263779401882', 'Fake Starlink / Econet 50GB Data Promo Syndicate', 19, 'Chitungwiza', $now],
        ['phone',  '+263784119023', 'Spoofed EcoCash Cash-In SMS Targeting Vendors', 14, 'Harare CBD', $now],
        ['phone',  '+263772990144', 'Bogus Econet Customer Care OTP Heist Caller', 11, 'Bulawayo', $now],
        ['phone',  '+263718550319', 'Fake Instant EcoCash Loan Upfront-Fee Scam', 8, 'Gweru', $now],
        ['domain', 'econet-starlink-zw.xyz', 'Credential & EcoCash PIN Harvesting Portal', 27, 'Chitungwiza', $now],
        ['domain', 'ecocash-instantloans.top', 'Advance-Fee Bogus Loan Phishing Site', 16, 'Harare CBD', $now],
    ] as $row) { $thStmt->execute($row); }

    $rpStmt = $pdo->prepare("INSERT INTO citizen_reports (report_kind, subject, indicator, location, details, reporter_hash, credibility_score, cluster_status, routed_to, created_at) VALUES (?,?,?,?,?,?,?,?,?,?)");
    foreach ([
        ['scam', 'Fake Econet Starlink 100GB Promo Link', 'econet-starlink-zw.xyz', 'Chitungwiza', 'SMS offering $2 unlimited Starlink bundle asking for EcoCash PIN + OTP.', 'zw_usr_91a0f22c8b11', 92, 'ESCALATED_NATIONAL_ALERT', 'Econet Fraud Ops & ZRP Cyber', $now],
        ['product', 'Counterfeit Mazoe 2L (Saccharin Refill)', 'MZ-FAKE-882', 'Mbare Musika, Harare', 'Bought at $1.40 from tuck-shop; loose cap glue, bitter chemical aftertaste.', 'zw_usr_44b8d19e02fa', 89, 'ESCALATED_NATIONAL_ALERT', 'CPC, SAZ & Schweppes QA', $now],
        ['scam', 'Spoofed EcoCash USD 85 Cash-In SMS', '+263784119023', 'Harare CBD', 'Customer showed SMS from personal +263784119023 claiming Cash-In and demanded cash change.', 'zw_usr_77c12a8830d4', 86, 'ESCALATED_NATIONAL_ALERT', 'EcoCash Risk Desk', $now],
        ['product', 'Bleaching Cream With Fake MCAZ Stamp', 'GLOW-MCAZ-77', 'Chitungwiza', 'Sold at $1.00 claiming "MCAZ Approved" on front sticker; caused severe skin burn.', 'zw_usr_33e90b411c72', 88, 'ESCALATED_NATIONAL_ALERT', 'MCAZ Cosmetics Enforcement', $now],
        ['scam', 'Fake Econet Support SIM-Swap OTP Call', '+263772990144', 'Bulawayo', 'Caller claimed line was being upgraded to 5G and asked for 6-digit OTP.', 'zw_usr_52f01c789a03', 81, 'ESCALATED_NATIONAL_ALERT', 'Econet Security & POTRAZ CERT', $now],
        ['product', 'Cloned Hologram Sticker Roll on Cordial', 'EXR-MZ-998877', 'Sakubva, Mutare', 'Same QR unit serial scanned across 4 cities today — photocopied sticker roll.', 'zw_usr_19d44e610b88', 94, 'ESCALATED_NATIONAL_ALERT', 'CPC & Brand Protection', $now],
    ] as $row) { $rpStmt->execute($row); }

    return ['ok' => true, 'seeded_at' => $now];
}

// ── Gate 1A: Deterministic Scam, Sender Spoof, USSD Debit & Domain Forensics ──────
function exr_analyze_scam(PDO $pdo, string $message, string $sender = ''): array {
    $officialSenders = [
        'econet' => 'Econet Wireless Official Shortcode',
        'ecocash' => 'EcoCash Official Gateway',
        '111' => 'Econet Customer Care (111)',
        '114' => 'EcoCash Support (114)',
        '151' => 'EcoCash Core USSD (151)',
        '143' => 'Econet Data Services (143)',
        '0771222114' => 'EcoCash Fraud Helpline',
        '+263771222114' => 'EcoCash Fraud Helpline',
    ];
    $officialDomains = ['econet.co.zw','www.econet.co.zw','ecocash.co.zw','www.ecocash.co.zw','akello.co','cassava.ai','potraz.gov.zw','mcaz.co.zw','ccz.org.zw'];
    $badTlds = ['.xyz','.top','.buzz','.click','.loan','.win','.vip','.icu','.shop','.site','.live','.online','.club','.info','.pro','.cfd','.sbs'];

    $sndNorm = exr_normalize_phone($sender);
    $sndLow  = strtolower(trim($sender));
    $isOfficial = isset($officialSenders[$sndLow]) || isset($officialSenders[$sndNorm]);
    $isPersonalMobile = (bool)preg_match('/^\+2637[1378]\d{7}$/', $sndNorm);

    $risk = 0;
    $flags = [];
    $reasons = [];

    if ($sndNorm !== '') {
        $st = $pdo->prepare("SELECT * FROM threat_indicators WHERE indicator_type='phone' AND indicator_value=? LIMIT 1");
        $st->execute([$sndNorm]);
        if ($rep = $st->fetch()) {
            $cnt = (int)$rep['reports_count'];
            $risk += min(55, 28 + $cnt * 6);
            $flags[] = 'KNOWN_SYNDICATE_NUMBER';
            $reasons[] = "Sender {$sndNorm} matches {$cnt} citizen scam reports ({$rep['tag']}).";
        }
    }

    $claimsOfficial = (bool)preg_match('/\b(transfer\s+confirmation|cash[-\s]?in\s+from|you\s+have\s+received\s+usd|approval\s+code|mp\d{6}\.\d{4}|econet\s+customer\s+care)\b/i', $message);
    if ($claimsOfficial && $isPersonalMobile && !$isOfficial) {
        $risk += 58;
        $flags[] = 'SPOOFED_SENDER_SIM';
        $reasons[] = "Fake official EcoCash/Econet alert sent from personal mobile SIM ({$sndNorm}) instead of shortcodes 151 / 114 / 111.";
    }

    if (preg_match('/\b(send|share|reply\s+with|confirm|verify|enter|give|tell|ask(?:ed|ing)?|want(?:s|ed)?|read\s+out|tumira|nyora|udza|thumela|tshela)\b.{0,45}\b(pin|otp|one[-\s]?time|secret\s+code|verification\s+code|ikhodi)\b/i', $message)) {
        $risk += 62;
        $flags[] = 'PIN_OTP_HARVEST';
        $reasons[] = 'Asks for your secret PIN or OTP — Econet and EcoCash never request these.';
    }

    if (preg_match('/\b(called|calling|texted|messaged|claiming|pretending|said\s+they\s+are)\b.{0,45}\b(econet|ecocash|customer\s+care|support|bank|zrp|police)\b/i', $message)) {
        $risk += 34;
        $flags[] = 'IMPERSONATION_CLAIM';
        $reasons[] = 'Caller or sender claims to be official support — always verify via 111 or 114.';
    }

    if (preg_match('/\*\s*15[01]\s*\*[0-9*]{5,}#/', $message, $um)) {
        $risk += 55;
        $flags[] = 'DISGUISED_USSD_TRANSFER';
        $reasons[] = "Contains a pre-filled USSD transfer string ({$um[0]}) that can debit your wallet.";
    }

    if (preg_match('/\b(makorokoto|congratulations|lucky\s+(?:one|winner)|you\s+have\s+won|won\s+(?:a|usd|\$)|free\s+(?:data|iphone|money|loan)|giving\s+\d+\s*gb|offering\s+\d+\s*gb|\b(?:5|8|10|20|50|100)\s*gb\b.{0,30}\b(?:free|voucher|airtime|reward|data|month|birthday|supporters)\b|airtime\s+voucher|old\s+sim\s+card\s+reward|private\s+wi-?fi|unlimited\s+starlink|instant\s+ecocash\s+loan|registration\s+fee|processing\s+fee|upfront\s+fee|activation\s+fee|send\s+\$?\d+\s+to\s+(?:claim|receive|unlock))\b/i', $message)) {
        $risk += 52;
        $flags[] = 'PROMO_OR_FEE_BAIT';
        $reasons[] = 'Uses free-data giveaway, prize, airtime voucher, or upfront-fee bait common in local scams.';
    }

    if (preg_match('/\b(invest(?:ed|ment)?\s+platform|secured\s+investment|received\s+my\s+profits|profits?\s+after\s+i\s+invested|(?:within|for)\s+24\s*hours?|double\s+your\s+money|guaranteed\s+(?:profit|returns)|no\s+extra\s+charges|dm\s+for\s+more\s+details|inbox\s+me\s+to\s+invest)\b/i', $message)) {
        $risk += 68;
        $flags[] = 'INVESTMENT_SCAM_TRAP';
        $reasons[] = 'Matches fast-profit / 24-hour "investment platform" social-media scam wording targeting EcoCash users.';
    }

    if (preg_match('/\b(econet|ecocash)\b/i', $message) && preg_match('/\b(facebook|dm\s+for|inbox|whatsapp|forwarded|birthday|supporters|get-data|unboxoffer|invest)\b/i', $message) && !$isOfficial) {
        $risk += 36;
        $flags[] = 'UNOFFICIAL_BRAND_PROMO';
        $reasons[] = 'Uses the Econet/EcoCash name in an unofficial social-media broadcast or giveaway claim.';
    }

    if (preg_match('/\b(sent\s+(?:money\s+)?by\s+mistake|wrong\s+number|please\s+reverse|refund\s+me|account\s+will\s+be\s+blocked|line\s+will\s+be\s+blocked|sim\s+swap|urgent(?:ly)?|before\s+midnight|within\s+\d+\s+(?:min|hour)|isavharwe)\b/i', $message)) {
        $risk += 34;
        $flags[] = 'URGENCY_COERCION';
        $reasons[] = 'Creates urgency or reversal pressure — check your real balance via *151# first.';
    }

    // Extract & inspect URLs
    $urls = [];
    if (preg_match_all('#https?://[^\s<>"\']+|(?:www\.|[a-z0-9-]+\.(?:xyz|top|click|site|shop|vip|live|online|cfd|sbs|co\.zw|com|org|net))(?:/[^\s<>"\']*)?#i', $message, $urlMatches)) {
        foreach ($urlMatches[0] as $rawU) {
            $u = rtrim($rawU, '.,;:!?)');
            if (!preg_match('#^https?://#i', $u)) $u = 'http://' . $u;
            $urls[] = $u;
            $host = strtolower(trim((string)parse_url($u, PHP_URL_HOST), '.'));
            if ($host === '') continue;

            $dst = $pdo->prepare("SELECT * FROM threat_indicators WHERE indicator_type='domain' AND indicator_value=? LIMIT 1");
            $dst->execute([$host]);
            if ($dst->fetch()) {
                $risk += 55;
                $flags[] = 'BLACKLISTED_PHISHING_DOMAIN';
                $reasons[] = "Domain '{$host}' is confirmed in Exornet's active Zimbabwean phishing blocklist.";
                continue;
            }
            if (in_array($host, $officialDomains, true)) {
                if ($risk === 0) $reasons[] = "Link points to verified official domain '{$host}'.";
                continue;
            }
            foreach ($badTlds as $tld) {
                if (substr($host, -strlen($tld)) === $tld) {
                    $risk += 38;
                    $flags[] = 'HIGH_RISK_TLD';
                    $reasons[] = "Suspicious disposable domain '{$host}' commonly used in fake data/loan portals.";
                    break;
                }
            }
            $normHost = strtr($host, ['0' => 'o', '1' => 'l']);
            foreach (['econet','ecocash','starlink','mukuru','innbucks','zimra'] as $brand) {
                if (strpos($normHost, $brand) !== false && !in_array($host, $officialDomains, true)) {
                    $risk += 52;
                    $flags[] = 'LOOKALIKE_IMPOSTOR_DOMAIN';
                    $reasons[] = "Impostor lookalike domain '{$host}' mimics '" . strtoupper($brand) . "' outside official Zimbabwean domains.";
                    break;
                }
            }
        }
    }

    if ($isOfficial && $risk === 0) {
        $lbl = $officialSenders[$sndLow] ?? $officialSenders[$sndNorm];
        $reasons[] = "Sender matches verified channel: {$lbl}.";
    }

    $risk = max(0, min(99, $risk));
    if ($risk >= 65) {
        $verdict = 'HIGH_RISK_SCAM';
        $badge = 'CONFIRMED SCAM TRAP — DO NOT ENGAGE';
    } elseif ($risk >= 30) {
        $verdict = 'SUSPICIOUS';
        $badge = 'SUSPICIOUS — VERIFY INDEPENDENTLY';
    } else {
        $verdict = 'LOW_RISK';
        $badge = 'NO KNOWN SCAM SIGNATURES DETECTED';
        if (empty($reasons)) {
            $reasons[] = 'Sender and wording match normal patterns with no known red flags.';
        }
    }

    return [
        'risk_score' => $risk,
        'verdict' => $verdict,
        'badge' => $badge,
        'sender_normalized' => $sndNorm ?: $sender,
        'is_official_sender' => $isOfficial,
        'urls_inspected' => $urls,
        'flags' => array_values(array_unique($flags)),
        'reasons' => array_slice($reasons, 0, 4),
    ];
}

// ── OCR Noise Filter (Prevents curved-bottle symbol soup from fooling scoring) ────
function exr_filter_ocr_text(string $raw): array {
    $norm = trim((string)preg_replace('/\s+/', ' ', $raw));
    if ($norm === '') {
        return ['quality' => 'empty', 'clean_text' => '', 'snippet' => '', 'keywords' => []];
    }

    // Preserve structured tokens (URLs, barcodes, batch/serial codes, prices)
    $importantMatches = [];
    if (preg_match_all('#https?://[^\s<>"\']+|(?:[a-z0-9-]+\.(?:xyz|top|click|site|shop|vip|live|online|co\.zw|com|org|net))|\bEXR-[A-Z0-9\-]{4,}\b|\b(?:MZ|DLT|NV|PFK|THZ|MCP|CC|GLOW|ZMG|VSL|NFZ|CSC)[A-Z0-9]*-[A-Z0-9\-]+\b|\b\d{8,13}\b|\+263\d{9}\b|\b07[1378]\d{7}\b#i', $norm, $im)) {
        $importantMatches = $im[0];
    }

    // Evaluate word readability (filter out Tesseract curved-label noise like "| fs ig \ or y fiasli LL | |B 4 bh")
    $tokens = preg_split('/\s+/', $norm, -1, PREG_SPLIT_NO_EMPTY);
    $cleanWords = [];
    $junkCount = 0;
    $knownWords = [
        'mazoe','orange','blackberry','raspberry','cream','soda','crush','original','schweppes',
        'coca','cola','delta','nivea','vaseline','zimgold','dlite','gloria','pfuko','maheu',
        'huletts','cerevita','cascade','paracetamol','amoxicillin','mcaz','approved','hydroquinone',
        'mercury','econet','ecocash','fake','free','data','airtime','voucher','invest','investment',
        'profit','profits','hours','supporters','birthday','register','network','wifi','zig','usd',
        'zwl','zwd','claim','winner','congratulations','makorokoto','starlink','pin','otp','batch',
        'exp','expiry','best','before','ingredients','litre','2l','500ml','400ml','2kg'
    ];

    foreach ($tokens as $tok) {
        $stripped = trim($tok, "|\\/_~`^[]{}()<>\"'.,:;!?");
        if ($stripped === '') { $junkCount++; continue; }
        // Heavy symbol corruption inside token -> noise
        if (preg_match('/[|\\\[\]{}~`^]/', $tok) && strlen($stripped) <= 4) { $junkCount++; continue; }
        $low = strtolower($stripped);
        if (in_array($low, $knownWords, true)) {
            $cleanWords[] = $stripped;
            continue;
        }
        // Keep structured codes / digits >= 4 / normal English/local words with vowels
        if (preg_match('/^\d{4,}$/', $stripped) || preg_match('/^[a-z0-9\-]{5,}$/i', $stripped) && preg_match('/\d/', $stripped) && preg_match('/[a-z]/i', $stripped)) {
            $cleanWords[] = $stripped;
        } elseif (preg_match('/^[a-z]{3,}$/i', $stripped) && preg_match('/[aeiou]/i', $stripped) && !preg_match('/([a-z])\1\1/i', $stripped)) {
            $cleanWords[] = $stripped;
        } else {
            $junkCount++;
        }
    }

    $total = max(1, count($tokens));
    $cleanRatio = count($cleanWords) / $total;
    $hasImportant = !empty($importantMatches);
    $knownHits = array_values(array_unique(array_filter(array_map('strtolower', $cleanWords), fn($w) => in_array($w, $knownWords, true))));

    if ($hasImportant || ($cleanRatio >= 0.48 && count($cleanWords) >= 4) || count($knownHits) >= 3) {
        $quality = 'high';
        $cleanText = implode(' ', array_unique(array_merge($importantMatches, $cleanWords)));
        $snippet = substr($norm, 0, 78);
    } elseif (!empty($knownHits)) {
        $quality = 'low';
        $cleanText = implode(' ', $knownHits);
        $snippet = 'Detected label words: ' . implode(', ', array_slice($knownHits, 0, 5));
    } else {
        $quality = 'noise';
        $cleanText = '';
        $snippet = '';
    }

    return [
        'quality' => $quality,
        'clean_text' => $cleanText,
        'snippet' => $snippet,
        'keywords' => $knownHits,
    ];
}

// ── Brand-Specific Zimbabwe Visual Authenticity Checkpoints ───────────────────────
function exr_product_visual_guide(string $brand, bool $isComparison = false): array {
    $b = strtolower(trim($brand));
    if (strpos($b, 'mazoe') !== false) {
        return [
            'checkpoint' => $isComparison
                ? 'Compare the top band of both labels: genuine Schweppes Mazoe 2L carries a crisp green "Original" top banner, sharp red Mazoe emblem, unbroken neck tamper-ring, and a laser-etched shoulder batch code (e.g. MZ26-1104A). Missing or dull "Original" headers are a major fake red flag.'
                : 'Check 4 genuine Mazoe marks: 1) Crisp green "Original" top label band, 2) unbroken factory tamper-ring cap, 3) laser-etched neck/shoulder batch code (e.g. MZ26-1104A), and 4) realistic retail price ($2.80–$3.50).',
            'quick_actions' => $isComparison
                ? ['One label missing "Original" / looks different', 'Paid under $2.20 each', 'Loose cap or odd smell/taste', 'Upload back barcode / batch photo']
                : ['Paid under $2.20 (tuck-shop)', 'Loose cap or blurry label', 'Sealed cap & paid ~$3.20 at supermarket', 'Upload back barcode / batch photo'],
        ];
    }
    if (strpos($b, 'coca') !== false || strpos($b, 'coke') !== false) {
        return [
            'checkpoint' => 'Check Delta Beverages laser-etched neck batch (e.g. DLT-2611-HRE), tight factory break-ring cap, crisp print alignment, and firm carbonation.',
            'quick_actions' => ['Flat fizz or loose cap', 'Blurry label / no batch stamp', 'Sealed & normal retail price', 'Upload back barcode / batch photo'],
        ];
    }
    if (strpos($b, 'nivea') !== false || strpos($b, 'vaseline') !== false) {
        return [
            'checkpoint' => 'Check embossed logo molding, sharp back-label lot code (e.g. NV-4418290), and avoid jars with fake "MCAZ Approved" stickers or harsh chemical/bleaching odor.',
            'quick_actions' => ['Says "MCAZ Approved" or smells harsh', 'Paid well below normal price', 'Embossed & normal retail store', 'Upload back barcode / batch photo'],
        ];
    }
    if (strpos($b, 'zimgold') !== false || strpos($b, 'lite') !== false) {
        return [
            'checkpoint' => 'Genuine cooking oil is clear golden (never cloudy or separating), carries a crisp factory lot stamp (e.g. ZMG-2611A), intact inner foil/cap seal, and retails near $3.10–$3.80 for 2L.',
            'quick_actions' => ['Cloudy oil or loose cap', 'Paid under $2.20 for 2L', 'Clear oil & sealed factory cap', 'Upload back barcode / batch photo'],
        ];
    }
    if (strpos($b, 'paracetamol') !== false || strpos($b, 'amoxicillin') !== false || strpos($b, 'natpharm') !== false || strpos($b, 'varichem') !== false) {
        return [
            'checkpoint' => 'Verify the MCAZ registration code, crisp blister-foil printing, expiry date, and confirm it came from a licensed Zimbabwean pharmacy (never street vendors).',
            'quick_actions' => ['Bought from street vendor / no expiry', 'Blurry blister print', 'Licensed pharmacy with MCAZ code', 'Upload back barcode / batch photo'],
        ];
    }
    return [
        'checkpoint' => 'Flip the item to photograph the 13-digit barcode and factory batch/expiry code—or tell me the brand, price paid, and whether the cap seal and label look intact.',
        'quick_actions' => ['Loose cap or faded label', 'Very cheap tuck-shop price', 'Upload back barcode / batch photo'],
    ];
}

// ── Gate 1B: Deterministic Counterfeit Product, Batch & Clone-Velocity Engine ─────
function exr_analyze_product(PDO $pdo, array $in): array {
    $bc     = preg_replace('/\D/', '', (string)($in['barcode'] ?? ''));
    $batch  = strtoupper(trim((string)($in['batch_code'] ?? '')));
    $serial = strtoupper(trim((string)($in['serial_code'] ?? '')));
    $name   = trim((string)($in['product_name'] ?? ''));
    $cat    = trim((string)($in['category'] ?? 'beverage'));
    $loc    = trim((string)($in['location'] ?? 'Harare CBD')) ?: 'Harare CBD';
    $notes  = trim((string)($in['notes'] ?? ''));
    $price  = ($in['price_usd'] ?? '') !== '' ? (float)$in['price_usd'] : null;

    $risk = 0;
    $flags = [];
    $reasons = [];
    $matched = null;
    $velocity = null;
    $verifiedProofs = [];

    if ($bc !== '') {
        [$okChk, $chkMsg] = exr_verify_ean13($bc);
        if (!$okChk) {
            $risk += 68;
            $flags[] = 'INVALID_BARCODE_CHECKSUM';
            $reasons[] = $chkMsg;
        } else {
            $verifiedProofs[] = 'barcode_valid';
            $reasons[] = $chkMsg;
        }
        $st = $pdo->prepare("SELECT * FROM products WHERE barcode=? LIMIT 1");
        $st->execute([$bc]);
        $matched = $st->fetch() ?: null;
        if ($matched) {
            $verifiedProofs[] = 'sku_registered';
            $reasons[] = "Matched registered SKU: {$matched['brand']} — {$matched['name']} ({$matched['manufacturer']}).";
        } elseif ($okChk) {
            $risk += 22;
            $flags[] = 'UNREGISTERED_LOCAL_SKU';
            $reasons[] = 'Valid GS1 check digit, but SKU is not yet enrolled in Exornet verified supply registry.';
        }
    } elseif ($name !== '') {
        $st = $pdo->prepare("SELECT * FROM products WHERE name LIKE ? OR brand LIKE ? LIMIT 1");
        $q = '%' . $name . '%';
        $st->execute([$q, $q]);
        $matched = $st->fetch() ?: null;
    }

    if ($batch !== '') {
        $rb = $pdo->prepare("SELECT * FROM recalled_batches WHERE UPPER(batch_code)=? LIMIT 1");
        $rb->execute([$batch]);
        if ($bad = $rb->fetch()) {
            $risk += 82;
            $flags[] = 'CONFIRMED_COUNTERFEIT_BATCH';
            array_unshift($reasons, "ALERT: Batch '{$batch}' matches seized/counterfeit lot ({$bad['reason']} — {$bad['hotspot']}).");
        }
        if ($matched && !empty($matched['batch_regex'])) {
            if (!preg_match($matched['batch_regex'], $batch)) {
                $risk += 45;
                $flags[] = 'BATCH_FORMAT_MISMATCH';
                $reasons[] = "Batch '{$batch}' violates {$matched['brand']} factory lot grammar (expected e.g. {$matched['batch_example']}).";
            } elseif (!in_array('CONFIRMED_COUNTERFEIT_BATCH', $flags, true)) {
                $verifiedProofs[] = 'batch_valid';
                $reasons[] = "Batch '{$batch}' conforms to {$matched['brand']} factory lot structure.";
            }
        }
    }

    if ($serial !== '') {
        $ust = $pdo->prepare("SELECT * FROM unit_serials WHERE UPPER(serial_code)=? LIMIT 1");
        $ust->execute([$serial]);
        $unit = $ust->fetch();
        if (!$unit) {
            $risk += 56;
            $flags[] = 'UNKNOWN_AUTH_SERIAL';
            array_unshift($reasons, "Serial/QR token '{$serial}' does not exist in any issued manufacturer hologram ledger.");
        } else {
            $pdo->prepare("INSERT INTO serial_scans (serial_code, location, scanned_at) VALUES (?,?,?)")
                ->execute([$unit['serial_code'], $loc, gmdate('Y-m-d\TH:i:s\Z')]);
            $scRows = $pdo->prepare("SELECT location FROM serial_scans WHERE serial_code=?");
            $scRows->execute([$unit['serial_code']]);
            $locs = $scRows->fetchAll(PDO::FETCH_COLUMN);
            $uniqLocs = array_values(array_unique($locs));
            $velocity = ['total_scans' => count($locs), 'distinct_locations' => count($uniqLocs), 'locations' => $uniqLocs];
            if (count($uniqLocs) >= 3 || count($locs) >= 5) {
                $risk += 78;
                $flags[] = 'CLONED_SERIAL_VELOCITY_ALERT';
                array_unshift($reasons, "CLONED STICKER DETECTED: Unit serial '{$serial}' scanned " . count($locs) . " times across " . count($uniqLocs) . " cities (" . implode(', ', $uniqLocs) . "). Genuine unit codes belong to 1 item!");
            } else {
                $verifiedProofs[] = 'serial_valid';
                $reasons[] = "Cryptographic unit serial '{$serial}' verified authentic (Scan #" . count($locs) . " in {$loc}).";
            }
        }
    }

    $blob = strtolower($name . ' ' . $notes);

    if ($price !== null && $price > 0 && $matched && (float)$matched['min_genuine_usd'] > 0) {
        $floor = (float)$matched['min_genuine_usd'];
        if ($price < $floor * 0.72) {
            $pct = (int)round((1 - ($price / $floor)) * 100);
            $risk += ($price < $floor * 0.60) ? 44 : 34;
            $flags[] = 'BELOW_WHOLESALE_FLOOR_PRICE';
            $reasons[] = sprintf('Paid $%.2f USD — %d%% below %s wholesale floor ($%.2f USD). Strong counterfeit pricing signal.', $price, $pct, $matched['brand'], $floor);
        } elseif ($price >= $floor * 0.88) {
            $verifiedProofs[] = 'price_normal';
            $reasons[] = sprintf('Price ($%.2f USD) aligns with normal Zimbabwean retail range for %s ($%.2f+ USD).', $price, $matched['brand'], $floor);
        }
    } elseif (preg_match('/\b(very\s+cheap|suspiciously\s+cheap|under\s+\$?2|less\s+than\s+\$?2)\b/i', $blob)) {
        $risk += 34;
        $flags[] = 'SUSPICIOUS_LOW_PRICE_REPORTED';
        $reasons[] = 'Reported price is well below normal Zimbabwean wholesale retail floors.';
    }

    foreach (['hydroquinone','mercury','clobetasol','betamethasone','steroid'] as $chem) {
        if (strpos($blob, $chem) !== false) {
            $risk += 75;
            $flags[] = 'MCAZ_BANNED_TOXIC_INGREDIENT';
            array_unshift($reasons, "Contains '" . strtoupper($chem) . "', prohibited in over-the-counter cosmetics under MCAZ Cosmetics Regulations.");
            break;
        }
    }
    if (strpos($blob, 'mcaz approved') !== false && in_array($cat, ['cosmetic','beverage','grocery'], true)) {
        $risk += 44;
        $flags[] = 'DECEPTIVE_MCAZ_LOGO_CLAIM';
        $reasons[] = 'Prints "MCAZ Approved" marketing claim on general cosmetic/drink — flagged under MCAZ unauthorized logo warnings.';
    }
    if (preg_match('/\b(missing\s+"?original"?|no\s+"?original"?|without\s+"?original"?|different\s+label|labels?\s+(?:look|are)\s+different|blurry\s+label|blurry\s+print|faded\s+label|dull\s+label|spelling\s+mistake|misspelled|peeling\s+label|crooked\s+label|no\s+expiry|no\s+batch|scratched\s+off|photocopied)\b/i', $blob)) {
        $risk += 44;
        $flags[] = 'LABEL_ANOMALY_SIGNAL';
        $reasons[] = 'Packaging or label mismatch reported (missing authenticity banner, faded/blurry print, or missing lot/expiry).';
    }
    if (preg_match('/\b(loose\s+cap|cap\s+(?:is|was|feels?)\s+loose|broken\s+seal|seal\s+(?:is|was)\s+broken|no\s+seal|glued\s+cap|leaking|taped\s+bag|stapled)\b/i', $blob)) {
        $risk += 44;
        $flags[] = 'SEAL_TAMPER_SIGNAL';
        $reasons[] = 'Physical cap or tamper-evident seal defect reported — major indicator of backyard refilling.';
    }
    if (preg_match('/\b(saccharin|chemical\s+taste|weird\s+taste|bitter\s+taste|odd\s+smell|strange\s+smell|harsh\s+smell|kerosene|cloudy|watery|sediment|flat\s+fizz|skin\s+burn|burns?\s+my\s+skin|rash)\b/i', $blob)) {
        $risk += 44;
        $flags[] = 'SENSORY_OR_ADULTERATION_SIGNAL';
        $reasons[] = 'Abnormal taste, liquid appearance, odor, or adverse skin reaction reported.';
    }
    if (preg_match('/\b(tuck[-\s]?shop|street\s+vendor|roadside|car\s+boot|mushikashika|mbare)\b/i', $blob) && empty($verifiedProofs)) {
        $risk += 18;
        $flags[] = 'INFORMAL_CHANNEL_CAUTION';
        $reasons[] = 'Purchased through an informal/unverified channel — always verify batch code and cap seal before use.';
    }

    // Positive physical confirmations when user completes guided inspection
    if ($risk === 0 && preg_match('/\b(sealed\s+cap|intact\s+seal|crisp\s+seal|cap\s+sealed|sealed\s+&|embossed|supermarket|licensed\s+pharmacy|ok\s+zimbabwe|pick\s+n\s+pay|spar|tm\s+supermarket)\b/i', $blob)) {
        $verifiedProofs[] = 'physical_ok';
        $reasons[] = 'Intact tamper-evident seal and trusted retail provenance reported.';
    }

    $isComparison = (bool)preg_match('/\b(these\s+2|two\s+bottles?|both\s+bottles?|compare|which\s+one|left\s+(?:one|bottle)|right\s+(?:one|bottle)|side\s+by\s+side)\b/i', $blob);

    // ZERO FALSE-GENUINE INTEGRITY RULE:
    // Never return "Likely Genuine 0/100" when no barcode, batch, serial, or physical/price proof was checked!
    $unverifiedVisualOnly = ($risk === 0 && empty($verifiedProofs));
    if ($unverifiedVisualOnly) {
        $risk = $isComparison ? 50 : 45;
        $flags[] = 'UNVERIFIED_VISUAL_ONLY';
        $brandName = $matched ? $matched['brand'] : ($name ?: 'this product');
        $mfr = $matched ? " ({$matched['manufacturer']})" : '';
        $guide = exr_product_visual_guide($brandName, $isComparison);
        $reasons = [
            $isComparison
                ? "Detected a side-by-side comparison for {$brandName}{$mfr} — a front photo alone cannot verify both bottles without inspecting the label banner, back barcode, or neck batch code."
                : "Recognized {$brandName}{$mfr}, but a front photo or name alone cannot prove authenticity without the barcode, batch code, or seal & price details.",
            $guide['checkpoint'],
        ];
    }

    $risk = max(0, min(99, $risk));
    if ($risk >= 60) {
        $verdict = 'COUNTERFEIT_OR_UNSAFE';
        $badge   = 'HIGH COUNTERFEIT / SAFETY ALERT — DO NOT CONSUME';
    } elseif ($risk >= 25) {
        $verdict = 'UNVERIFIED_CAUTION';
        $badge   = $unverifiedVisualOnly ? 'UNVERIFIED — NEED BACK LABEL OR DETAILS' : 'ANOMALY / UNVERIFIED BATCH — EXERCISE CAUTION';
    } else {
        $verdict = 'VERIFIED_AUTHENTIC';
        $badge   = 'VERIFIED AUTHENTIC PRODUCT PARAMETERS';
        if (empty($reasons)) {
            $reasons[] = 'Verified product proof parameters align with registered Zimbabwean supply standards.';
        }
    }

    $brandForGuide = $matched['brand'] ?? ($name ?: '');
    $guide = exr_product_visual_guide($brandForGuide, $isComparison);

    return [
        'risk_score' => $risk,
        'verdict' => $verdict,
        'badge' => $badge,
        'matched_product' => $matched,
        'detected_brand' => $brandForGuide,
        'verified_proofs' => $verifiedProofs,
        'unverified_visual_only' => $unverifiedVisualOnly,
        'is_comparison' => $isComparison,
        'quick_actions' => ($unverifiedVisualOnly || ($risk >= 25 && $risk < 65)) ? $guide['quick_actions'] : [],
        'scan_velocity' => $velocity,
        'flags' => array_values(array_unique($flags)),
        'reasons' => array_slice($reasons, 0, 4),
    ];
}

// ── 5-Band Color-Coded Likelihood / Risk Index (Never blunt "Scam / Not Scam") ────
function exr_index_band(string $kind, int $score): array {
    $s = max(0, min(99, $score));
    if ($kind === 'scam') {
        if ($s >= 80) return ['score' => $s, 'level' => 5, 'color' => 'rose',   'label' => 'Highly Likely Scam',      'short' => 'Strong warning signs detected.'];
        if ($s >= 60) return ['score' => $s, 'level' => 4, 'color' => 'orange', 'label' => 'Might Be a Scam',         'short' => 'Several suspicious indicators found.'];
        if ($s >= 40) return ['score' => $s, 'level' => 3, 'color' => 'amber',  'label' => 'Uncertain — Double Check','short' => 'Verify independently before acting.'];
        if ($s >= 20) return ['score' => $s, 'level' => 2, 'color' => 'teal',   'label' => 'Low Likelihood',          'short' => 'Minor signals only; stay alert.'];
        return              ['score' => $s, 'level' => 1, 'color' => 'emerald','label' => 'Not Likely a Scam',       'short' => 'Looks consistent with normal messages.'];
    }
    if ($s >= 80) return ['score' => $s, 'level' => 5, 'color' => 'rose',   'label' => 'High Counterfeit Risk',   'short' => 'Strong counterfeit or safety alerts.'];
    if ($s >= 60) return ['score' => $s, 'level' => 4, 'color' => 'orange', 'label' => 'Might Be Counterfeit',    'short' => 'Multiple authenticity red flags.'];
    if ($s >= 40) return ['score' => $s, 'level' => 3, 'color' => 'amber',  'label' => 'Uncertain — Check Seal',  'short' => 'Some details could not be confirmed.'];
    if ($s >= 20) return ['score' => $s, 'level' => 2, 'color' => 'teal',   'label' => 'Mostly Consistent',       'short' => 'Looks mostly fine; check packaging.'];
    return              ['score' => $s, 'level' => 1, 'color' => 'emerald','label' => 'Likely Genuine',          'short' => 'Matches registered product checks.'];
}

// ── Natural Chat Text Parser (Extracts Sender, Barcode, Batch, Serial & Price) ────
function exr_parse_scam_chat(string $text, string $explicitSender = ''): array {
    $sender = trim($explicitSender);
    if ($sender === '') {
        if (preg_match('/(?:from|sender)\s*[:\-]?\s*(\+?263\d{9}|07\d{8}|151|114|111|econet|ecocash)\b/i', $text, $m)) {
            $sender = $m[1];
        } elseif (preg_match('/(\+263\s?7\d[\s\-]?\d{3}[\s\-]?\d{4}|\b07[1378]\d{7}\b)/', $text, $m)) {
            $sender = preg_replace('/[\s\-]+/', '', $m[1]);
        } elseif (preg_match('/\b(151|114|111)\b/', $text, $m) && preg_match('/\b(ecocash|econet|paid|txn\s*id)\b/i', $text)) {
            $sender = $m[1];
        }
    }
    return ['sender' => $sender, 'message' => $text];
}

function exr_parse_product_chat(string $text, string $fallbackBrand = ''): array {
    $bc = '';
    if (preg_match('/\b(\d{13}|\d{12}|\d{8})\b/', $text, $m)) {
        $bc = $m[1];
    }
    $serial = '';
    if (preg_match('/\b(EXR-[A-Z0-9\-]{4,})\b/i', $text, $m)) {
        $serial = strtoupper($m[1]);
    }
    $batch = '';
    if (preg_match('/\b((?:MZ|DLT|NV|PFK|THZ|MCP|CC|GLOW|ZMG|DLV|VSL|NFZ|CSC|CRV|VRC)[A-Z0-9]*-[A-Z0-9\-]+)\b/i', $text, $m)) {
        $batch = strtoupper($m[1]);
    }
    $price = '';
    // Support multi-pack pricing like "2 for $3" -> unit price $1.50
    if (preg_match('/\b(\d)\s*(?:bottles?|drinks?|packs?|items?)?\s*for\s*(?:\$|USD\s*)(\d+(?:\.\d{1,2})?)/i', $text, $mm) && (int)$mm[1] >= 2) {
        $price = number_format(((float)$mm[2]) / ((int)$mm[1]), 2, '.', '');
    } elseif (preg_match('/(?:~?\$|USD\s*|paid\s+(?:under\s+)?\$?|for\s+\$?)(\d+(?:\.\d{1,2})?)/i', $text, $m)) {
        $price = $m[1];
    }
    $cat = 'beverage';
    if (preg_match('/\b(cream|lotion|nivea|vaseline|bleach|hydroquinone|mercury|cosmetic|skin)\b/i', $text)) $cat = 'cosmetic';
    elseif (preg_match('/\b(paracetamol|amoxicillin|tablet|medicine|pill|syrup|pharmacy|natpharm|varichem)\b/i', $text)) $cat = 'medicine';
    elseif (preg_match('/\b(sugar|huletts|zimgold|d\'?lite|oil|flour|gloria|rice|cerevita|cereal)\b/i', $text)) $cat = 'grocery';

    $loc = 'Harare';
    foreach (['Mbare', 'Chitungwiza', 'Bulawayo', 'Mutare', 'Gweru', 'Masvingo', 'Harare CBD'] as $city) {
        if (stripos($text, $city) !== false) { $loc = $city; break; }
    }

    $prodName = '';
    $brandAliases = [
        'Mazoe Blackberry' => 'Mazoe Blackberry',
        'Blackberry'       => 'Mazoe Blackberry',
        'Mazoe'            => 'Mazoe',
        'Schweppes'        => 'Mazoe',
        'Coca-Cola'        => 'Coca-Cola',
        'Coke'             => 'Coca-Cola',
        'Cascade'          => 'Cascade',
        'Nivea'            => 'Nivea',
        'Vaseline'         => 'Vaseline',
        'Pfuko'            => 'Pfuko',
        'Maheu'            => 'Pfuko',
        'Huletts'          => 'Huletts',
        'ZimGold'          => 'ZimGold',
        'Zim Gold'         => 'ZimGold',
        'D\'Lite'          => 'D\'Lite',
        'Dlite'            => 'D\'Lite',
        'Gloria'           => 'Gloria',
        'Cerevita'         => 'Cerevita',
        'Paracetamol'      => 'Paracetamol',
        'Amoxicillin'      => 'Amoxicillin',
    ];
    foreach ($brandAliases as $needle => $canonical) {
        if (stripos($text, $needle) !== false) { $prodName = $canonical; break; }
    }
    if ($prodName === '' && $fallbackBrand !== '') {
        $prodName = $fallbackBrand;
    }

    return [
        'barcode'      => $bc,
        'batch_code'   => $batch,
        'serial_code'  => $serial,
        'product_name' => $prodName,
        'price_usd'    => $price,
        'category'     => $cat,
        'location'     => $loc,
        'notes'        => $text,
    ];
}

// ── Conversational Intent Brain (Separates Chat/Questions From Real Checks) ───────
function exr_caimex_chat_reply(PDO $pdo, string $prompt, string $mode, array $history = []): ?string {
    $apiKey = exr_env('CAIMEX_API_KEY', '');
    if ($apiKey === '' || $apiKey === 'your_caimex_api_key_here') return null;

    $baseUrl = rtrim(exr_env('CAIMEX_BASE_URL', 'https://api.caimex.ai/v1'), '/');
    $model   = exr_env('CAIMEX_FAST_MODEL', 'deepseek-v4-flash');
    $ckey    = hash('sha256', 'chat_v1|' . $mode . '|' . strtolower(trim($prompt)));

    $cst = $pdo->prepare("SELECT payload_json FROM ai_cache WHERE cache_key=? LIMIT 1");
    $cst->execute([$ckey]);
    if ($row = $cst->fetch()) {
        $c = json_decode($row['payload_json'], true);
        if (!empty($c['text'])) return (string)$c['text'];
    }

    if (function_exists('exr_allow_live_caimex') && !exr_allow_live_caimex($pdo)) {
        return null;
    }

    $msgs = [[
        'role' => 'system',
        'content' => 'You are Exornet, a warm, concise consumer-safety assistant for Zimbabwe helping people spot mobile-wallet scams and counterfeit drinks, cosmetics, or medicines. Reply in 1 to 2 short friendly sentences (under 35 words). Never write long paragraphs.'
    ]];
    foreach (array_slice($history, -3) as $h) {
        if (!empty($h['role']) && !empty($h['text'])) {
            $msgs[] = ['role' => ($h['role'] === 'user' ? 'user' : 'assistant'), 'content' => substr((string)$h['text'], 0, 220)];
        }
    }
    $msgs[] = ['role' => 'user', 'content' => substr($prompt, 0, 260)];

    $payload = json_encode(['model' => $model, 'temperature' => 0.35, 'messages' => $msgs]);
    $endpoint = $baseUrl . '/chat/completions';
    $resp = false;
    $code = 0;

    if (function_exists('curl_init')) {
        $ch = curl_init($endpoint);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Authorization: Bearer ' . $apiKey],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 4,
        ]);
        $resp = curl_exec($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
    } elseif (ini_get('allow_url_fopen')) {
        $ctx = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => "Content-Type: application/json\r\nAuthorization: Bearer {$apiKey}\r\n",
                'content' => $payload,
                'timeout' => 4,
                'ignore_errors' => true,
            ],
        ]);
        $fp = @fopen($endpoint, 'rb', false, $ctx);
        if ($fp) {
            $resp = stream_get_contents($fp);
            $meta = stream_get_meta_data($fp);
            fclose($fp);
            $hdrs = $meta['wrapper_data'] ?? [];
            if (!empty($hdrs[0]) && preg_match('/\s(\d{3})\s/', (string)$hdrs[0], $hm)) $code = (int)$hm[1];
        }
    }

    if ($code === 200 && $resp) {
        $d = json_decode($resp, true);
        $txt = trim((string)($d['choices'][0]['message']['content'] ?? ''));
        if ($txt !== '') {
            $pdo->prepare("INSERT OR REPLACE INTO ai_cache VALUES (?,?,?)")
                ->execute([$ckey, json_encode(['text' => $txt], JSON_UNESCAPED_UNICODE), time()]);
            return $txt;
        }
    }
    return null;
}

function exr_try_conversational_reply(PDO $pdo, string $text, string $mode, string $userName, array $history = [], string $lang = 'en'): ?array {
    $t = trim($text);
    $low = strtolower(preg_replace('/[!?.]+$/', '', $t));
    $namePrefix = $userName !== '' ? " {$userName}" : '';
    $words = preg_split('/\s+/', $low, -1, PREG_SPLIT_NO_EMPTY);
    $wc = count($words);

    // 1. Greetings across all 16 official Zimbabwean languages
    if (preg_match('/^(hi|hey|hello|heyy+|hie|yo|sup|hola|good\s+(morning|afternoon|evening)|how\s+are\s+you|howzit|whats\s*up|what\'?s\s*up)$/i', $low)) {
        $reply = function_exists('exr_localized_greeting')
            ? exr_localized_greeting($lang, $mode, $userName)
            : "Hey{$namePrefix}! Paste any suspicious SMS, link, or +263 number and I'll check it.";
        return ['reply_type' => 'chat', 'text' => $reply, 'suggestions' => $mode === 'scam'
            ? ['Check a Starlink promo SMS', 'How do EcoCash scams work?', 'Switch to Product Check']
            : ['Check Mazoe 2L (Genuine)', 'How to spot fake drinks?', 'Switch to Scam Check']];
    }
    if (preg_match('/^(mhoro|mhoroi|makadii|wakadii|ndeipi|maswera\s+sei|mangwanani)$/i', $low)) {
        return ['reply_type' => 'chat', 'text' => exr_localized_greeting('sn', $mode, $userName), 'suggestions' => ['Try a sample check']];
    }
    if (preg_match('/^(sawubona|salibonani|kunjani|linjani|unjani|livuke\s+njani)$/i', $low)) {
        return ['reply_type' => 'chat', 'text' => exr_localized_greeting('nd', $mode, $userName), 'suggestions' => ['Try a sample check']];
    }
    if (preg_match('/^(moni|muli\s+bwanji)$/i', $low)) {
        return ['reply_type' => 'chat', 'text' => exr_localized_greeting('ny', $mode, $userName), 'suggestions' => ['Try a sample check']];
    }
    if (preg_match('/^(dumilani|kuwana|avuxeni|dumela|mwabuka\s+buti|ndaa|aa|molo)$/i', $low)) {
        $gMap = ['dumilani' => 'kck', 'kuwana' => 'nmq', 'avuxeni' => 'ts', 'dumela' => 'st', 'mwabuka buti' => 'toi', 'ndaa' => 've', 'aa' => 've', 'molo' => 'xh'];
        $gCode = $gMap[$low] ?? $lang;
        return ['reply_type' => 'chat', 'text' => exr_localized_greeting($gCode, $mode, $userName), 'suggestions' => ['Try a sample check']];
    }

    // 2. Polite acknowledgements / thanks / goodbye
    if (preg_match('/^(thanks|thank\s+you|thx|ty|tatenda|waita\s+basa|ngiyabonga|siyabonga|cool|ok|okay|nice|great|awesome|got\s+it|alright|bye|goodbye)$/i', $low)) {
        return [
            'reply_type' => 'chat',
            'text' => "You're welcome{$namePrefix}! Drop another message, product code, or question whenever you need a quick check.",
            'suggestions' => [],
        ];
    }

    // 3. Identity, team & capabilities questions
    if (preg_match('/\b(who\s+are\s+you|what\s+are\s+you|what\s+is\s+exornet|what\s+can\s+you\s+do|how\s+does\s+this\s+work|help\s+me|^help$)\b/i', $low)) {
        return [
            'reply_type' => 'chat',
            'text' => "I'm Exornet—your quick safety checker for Zimbabwe. Paste any suspicious EcoCash/Econet SMS, link, or caller story, or share a product's barcode, batch code, or price to get a color-coded likelihood index.",
            'suggestions' => ['How do EcoCash scams work?', 'How to spot fake drinks?'],
        ];
    }
    if (preg_match('/\b(who\s+(?:built|made|created)\s+(?:you|this|exornet)|your\s+team|team\s+members)\b/i', $low)) {
        return [
            'reply_type' => 'chat',
            'text' => 'Exornet was built by Mphathisi Ndlovu (Team Leader), Vongai Mukwakwambi, Siyabonga Khumalo, and Denise Ncube to bring digital trust and product quality back to Zimbabwe.',
            'suggestions' => [],
        ];
    }

    // 4. Mode switch requests inside chat
    if ($mode === 'scam' && preg_match('/\b(switch\s+to\s+product|verify\s+a?\s*product|check\s+a?\s*(?:drink|product|lotion|cream|medicine))\b/i', $low)) {
        return ['reply_type' => 'chat', 'switch_mode' => 'product', 'text' => 'Switching you to Product Check! Send a barcode, batch code, hologram serial, or tell me what you bought.', 'suggestions' => []];
    }
    if ($mode === 'product' && preg_match('/\b(switch\s+to\s+scam|verify\s+a?\s*scam|check\s+a?\s*(?:message|sms|scam|link))\b/i', $low)) {
        return ['reply_type' => 'chat', 'switch_mode' => 'scam', 'text' => 'Switching you to Scam Check! Paste the message, number, or link you want me to look at.', 'suggestions' => []];
    }

    // 5. Educational safety tips
    if (preg_match('/\b(how\s+(?:do|to)\s+(?:spot|avoid|know|check).*?(?:scam|ecocash|econet|phishing)|ecocash\s+scams?\s+work)\b/i', $low)) {
        return [
            'reply_type' => 'chat',
            'text' => 'Three fast checks: 1) Official EcoCash/Econet alerts come from 151, 114, or 111—not personal +263 numbers. 2) Never share your PIN or OTP. 3) Always confirm your real balance via *151# before reversing any "mistake" transfer.',
            'suggestions' => ['Try a sample check'],
        ];
    }
    if (preg_match('/\b(how\s+(?:do|to)\s+(?:spot|avoid|know|check).*?(?:fake|counterfeit|mazoe|drink|cosmetic|cream|product))\b/i', $low)) {
        return [
            'reply_type' => 'chat',
            'text' => 'Look for four clues: a loose or glued cap seal, blurry printing, a price far below normal retail, or a cosmetic claiming "MCAZ Approved" while listing hydroquinone or mercury. You can paste its barcode or batch code here anytime.',
            'suggestions' => ['Try a sample check'],
        ];
    }

    // 6. Contextual follow-ups referencing the previous bot check ("why?", "what should i do?", "in shona", "in ndebele")
    $lastVerdict = null;
    for ($i = count($history) - 1; $i >= 0; $i--) {
        if (($history[$i]['role'] ?? '') === 'bot' && !empty($history[$i]['verdict'])) {
            $lastVerdict = $history[$i]['verdict'];
            break;
        }
    }
    if ($lastVerdict !== null) {
        if (preg_match('/^(why|explain|tell\s+me\s+more|how\s+come|really)\??$/i', $low)) {
            $reasons = implode(' ', array_slice($lastVerdict['signals'] ?? [], 0, 2));
            return [
                'reply_type' => 'chat',
                'text' => "Here's why that scored {$lastVerdict['score']}/100 ({$lastVerdict['label']}): {$reasons}",
                'suggestions' => ['What should I do?', 'Explain in Shona'],
            ];
        }
        if (preg_match('/\b(what\s+should\s+i\s+do|next\s+step|is\s+it\s+safe)\b/i', $low)) {
            $act = $lastVerdict['safe_action'] ?: ($lastVerdict['guidance']['en'] ?? 'Verify independently before taking action.');
            return ['reply_type' => 'chat', 'text' => $act, 'suggestions' => []];
        }
        if (preg_match('/\b(shona|chishona)\b/i', $low) && !empty($lastVerdict['guidance']['sn'])) {
            return ['reply_type' => 'chat', 'text' => $lastVerdict['guidance']['sn'], 'suggestions' => []];
        }
        if (preg_match('/\b(ndebele|isindebele)\b/i', $low) && !empty($lastVerdict['guidance']['nd'])) {
            return ['reply_type' => 'chat', 'text' => $lastVerdict['guidance']['nd'], 'suggestions' => []];
        }
    }

    // 7. Detect whether input actually contains ANYTHING verifiable for this mode
    $hasPhone   = (bool)preg_match('/(\+?263\s?7\d|\b07[1378]\d{7}\b|\b151\b|\b114\b|\b111\b)/', $t);
    $hasUrl     = (bool)preg_match('#(https?://|www\.|[a-z0-9-]+\.(?:xyz|top|click|site|shop|vip|co\.zw|com|org|net))#i', $t);
    $hasUssd    = (bool)preg_match('/\*\s*15[01]\s*\*/', $t);
    $hasScamCue = (bool)preg_match('/\b(econet|ecocash|starlink|pin|otp|cash[-\s]?in|transfer|reverse|won|winner|promo|loan|fee|approval\s+code|sim\s+swap|sms|message|link|caller|called|scam|blocked|receipt|mukuru|innbucks)\b/i', $t);
    $hasProdCue = (bool)preg_match('/(\b\d{8,13}\b|\bEXR-|\b(?:MZ|DLT|NV|PFK|THZ|MCP|CC|GLOW|ZMG|DLV|VSL|NFZ|CSC|CRV|VRC)[A-Z0-9]*-|mazoe|schweppes|coca|coke|cascade|nivea|vaseline|pfuko|maheu|huletts|zimgold|dlite|gloria|cerevita|paracetamol|amoxicillin|drink|juice|bottle|soda|cream|lotion|cosmetic|medicine|tablet|sugar|oil|flour|batch|barcode|serial|hologram|seal|cap|label|original|paid\s+(?:under\s+)?\$?|mcaz|hydroquinone|mercury|tuck[-\s]?shop|mbare|supermarket|pharmacy|cloudy|watery|smell|taste)/i', $t);

    if ($mode === 'scam' && !$hasPhone && !$hasUrl && !$hasUssd && !$hasScamCue) {
        if ($hasProdCue) {
            return ['auto_route' => 'product'];
        }
        // Short gibberish / casual chat -> try live CAIMEx briefly if key set, else smart clarifying prompt
        if ($wc >= 3 && ($liveTxt = exr_caimex_chat_reply($pdo, $t, $mode, $history))) {
            return ['reply_type' => 'chat', 'text' => $liveTxt, 'suggestions' => []];
        }
        return [
            'reply_type' => 'chat',
            'text' => "I didn't spot a message, link, or phone number to check yet. Paste the SMS you received—or describe what the sender asked you to do—and I'll give you a color risk index.",
            'suggestions' => ['Try a sample check', 'How do EcoCash scams work?'],
        ];
    }

    if ($mode === 'product' && !$hasProdCue) {
        if ($hasPhone || $hasUrl || $hasUssd || $hasScamCue) {
            return ['auto_route' => 'scam'];
        }
        if ($wc >= 3 && ($liveTxt = exr_caimex_chat_reply($pdo, $t, $mode, $history))) {
            return ['reply_type' => 'chat', 'text' => $liveTxt, 'suggestions' => []];
        }
        return [
            'reply_type' => 'chat',
            'text' => "Tell me a bit more about the item—like the brand (e.g. Mazoe, Nivea), barcode, batch code, hologram serial, or price paid—and I'll score its authenticity risk.",
            'suggestions' => ['Try a sample check', 'How to spot fake drinks?'],
        ];
    }

    return null;
}

// ── Gate 2: Token-Frugal Sovereign CAIMEx Router (Cached + Instant Failsafe) ──────
function exr_caimex_call(PDO $pdo, string $kind, string $subject, array $gate1): array {
    $t0 = microtime(true);
    $pdo->exec("INSERT INTO meta_counters (k, v) VALUES ('caimex_calls', 1) ON CONFLICT(k) DO UPDATE SET v = v + 1");
    $pdo->exec("INSERT INTO meta_counters (k, v) VALUES ('tokens_saved', 210) ON CONFLICT(k) DO UPDATE SET v = v + 210");

    $baseUrl   = rtrim(exr_env('CAIMEX_BASE_URL', 'https://api.caimex.ai/v1'), '/');
    $apiKey    = exr_env('CAIMEX_API_KEY', '');
    $fastModel = exr_env('CAIMEX_FAST_MODEL', 'deepseek-v4-flash');
    $deepModel = exr_env('CAIMEX_DEEP_MODEL', 'qwen-qwen3.5-122b-a10b-gptq-int4');

    $risk  = (int)$gate1['risk_score'];
    $model = ($risk >= 50) ? $deepModel : $fastModel;
    $cacheKey = hash('sha256', $kind . '|' . $gate1['verdict'] . '|' . implode(',', $gate1['flags']) . '|' . strtolower(substr(trim($subject), 0, 120)));

    // Check SQLite cache first so repeated checks burn 0 tokens
    $cst = $pdo->prepare("SELECT payload_json FROM ai_cache WHERE cache_key=? LIMIT 1");
    $cst->execute([$cacheKey]);
    if ($cachedRow = $cst->fetch()) {
        $cached = json_decode($cachedRow['payload_json'], true);
        if (is_array($cached) && !empty($cached['guidance_en'])) {
            $cached['latency_ms'] = max(2, (int)round((microtime(true) - $t0) * 1000));
            $cached['cached'] = true;
            return $cached;
        }
    }

    if ($apiKey !== '' && $apiKey !== 'your_caimex_api_key_here' && (!function_exists('exr_allow_live_caimex') || exr_allow_live_caimex($pdo))) {
        $payload = json_encode([
            'model' => $model,
            'temperature' => 0.15,
            'messages' => [
                ['role' => 'system', 'content' => 'You are Exornet for Zimbabwe. Output minified JSON ONLY with keys: safe_action, guidance_en, guidance_sn (short ChiShona), guidance_nd (short IsiNdebele). Max 18 words per value. Never say absolute scam/real; use likelihood tone.'],
                ['role' => 'user', 'content' => "Kind={$kind}; Risk={$risk}/99; Flags=" . implode(',', $gate1['flags']) . "; Input=" . substr($subject, 0, 220)],
            ],
        ]);
        $endpoint = $baseUrl . '/chat/completions';
        $resp = false;
        $code = 0;

        if (function_exists('curl_init')) {
            $ch = curl_init($endpoint);
            curl_setopt_array($ch, [
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $payload,
                CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Authorization: Bearer ' . $apiKey],
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 5,
            ]);
            $resp = curl_exec($ch);
            $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
        } elseif (ini_get('allow_url_fopen')) {
            $ctx = stream_context_create([
                'http' => [
                    'method' => 'POST',
                    'header' => "Content-Type: application/json\r\nAuthorization: Bearer {$apiKey}\r\n",
                    'content' => $payload,
                    'timeout' => 5,
                    'ignore_errors' => true,
                ],
            ]);
            $fp = @fopen($endpoint, 'rb', false, $ctx);
            if ($fp) {
                $resp = stream_get_contents($fp);
                $meta = stream_get_meta_data($fp);
                fclose($fp);
                $hdrs = $meta['wrapper_data'] ?? [];
                if (!empty($hdrs[0]) && preg_match('/\s(\d{3})\s/', (string)$hdrs[0], $hm)) {
                    $code = (int)$hm[1];
                }
            }
        }

        if ($code === 200 && $resp) {
            $decoded = json_decode($resp, true);
            $rawMsg = trim((string)($decoded['choices'][0]['message']['content'] ?? ''));
            $rawMsg = preg_replace('/^```(?:json)?\s*|\s*```$/i', '', $rawMsg);
            $content = json_decode($rawMsg, true);
            if (!is_array($content) && preg_match('/\{.*\}/s', $rawMsg, $jm)) {
                $content = json_decode($jm[0], true);
            }
            if (is_array($content) && !empty($content['guidance_en'])) {
                $content['engine_mode'] = 'CAIMEx Live';
                $content['model_used']  = $decoded['model'] ?? $model;
                $content['latency_ms']  = max(5, (int)round((microtime(true) - $t0) * 1000));
                $pdo->prepare("INSERT OR REPLACE INTO ai_cache VALUES (?,?,?)")
                    ->execute([$cacheKey, json_encode($content, JSON_UNESCAPED_UNICODE), time()]);
                return $content;
            }
        }
    }

    $ms = max(4, (int)round((microtime(true) - $t0) * 1000));
    if ($kind === 'scam') {
        if ($risk >= 60) {
            return [
                'safe_action' => 'Avoid replying or clicking links. Check your real balance directly via *151#.',
                'guidance_en' => 'Strong signs of a wallet or phishing trap. Keep your EcoCash PIN and OTP private.',
                'guidance_sn' => 'Zviratidzo zvine simba zvekuti iyi inogona kuva nzira yembavha. Chengetedza PIN yako.',
                'guidance_nd' => 'Kulezimpawu eziqinileyo zomkhonyovu. Gcina i-PIN le-OTP yakho kuyimfihlo.',
                'engine_mode' => 'Exornet Fast Check',
                'model_used'  => $model,
                'latency_ms'  => $ms,
            ];
        }
        if ($risk >= 25) {
            return [
                'safe_action' => 'Double-check directly via official Econet (111) or EcoCash (114) before acting.',
                'guidance_en' => 'A few signals look unusual. Confirm with the official channel before sending money.',
                'guidance_sn' => 'Pane zvimwe zvisina kujeka. Bvunza Econet (111) kana EcoCash (114) usati waita chinhu.',
                'guidance_nd' => 'Kulokuthile okungacacanga. Qinisekisa ku-Econet (111) kumbe EcoCash (114) kuqala.',
                'engine_mode' => 'Exornet Fast Check',
                'model_used'  => $model,
                'latency_ms'  => $ms,
            ];
        }
        return [
            'safe_action' => 'Looks normal—still never share your EcoCash PIN with anyone.',
            'guidance_en' => 'Looks safe to read—just remember never to share your EcoCash PIN or OTP.',
            'guidance_sn' => 'Meseji iyi inoratidza yakachengeteka—asi usambofa wakapa munhu PIN kana OTP yako.',
            'guidance_nd' => 'Umlayezo lo ukhanya uphephile—kodwa ungaze unike muntu i-PIN kumbe i-OTP yakho.',
            'engine_mode' => 'Exornet Fast Check',
            'model_used'  => $fastModel,
            'latency_ms'  => $ms,
        ];
    }

    if ($risk >= 60) {
        return [
            'safe_action' => 'Hold off on consuming or applying this item and keep the receipt or packaging.',
            'guidance_en' => 'Multiple counterfeit or safety warning signs flagged on this item. Avoid using it.',
            'guidance_sn' => 'Pane zviratidzo zvinoratidza kuti chigadzirwa ichi chinogona kuva chemanyepo kana chine njodzi. Usachishandise.',
            'guidance_nd' => 'Kulezimpawu ezinengi zokuthi impahla le ingaba ngeyokuzenzisa kumbe iyingozi. Ungayisebenzisi.',
            'engine_mode' => 'Exornet Fast Check',
            'model_used'  => $model,
            'latency_ms'  => $ms,
        ];
    }
    if ($risk >= 25) {
        return [
            'safe_action' => 'Inspect the cap seal, print quality, and expiry stamp before using.',
            'guidance_en' => 'Some details could not be fully matched. Inspect packaging closely and buy from trusted shops.',
            'guidance_sn' => 'Zvimwe zviratidzo hazvina kunyatsoenderana. Nyatsotarisa chisimbiso usati washandisa.',
            'guidance_nd' => 'Okunye akuzange kufane ngokugcweleyo. Hlola isivalo kuhle ungakasebenzisi.',
            'engine_mode' => 'Exornet Fast Check',
            'model_used'  => $model,
            'latency_ms'  => $ms,
        ];
    }
    return [
        'safe_action' => 'Looks consistent—enjoy, and still check that the physical seal is unbroken.',
        'guidance_en' => 'Barcode math, lot format, and unit checks look consistent with genuine supply.',
        'guidance_sn' => 'Barcode nebatch code zvinoenderana nemitemo yechigadzirwa chaicho.',
        'guidance_nd' => 'I-barcode le-batch code kuhambelana lempahla eqondileyo.',
        'engine_mode' => 'Exornet Fast Check',
        'model_used'  => $fastModel,
        'latency_ms'  => $ms,
    ];
}

// ── Gate 3: Anti-Sabotage Crowd Credibility Math ──────────────────────────────────
function exr_cluster_credibility(int $distinctReporters, int $distinctLocs, bool $hasEvidence, int $gate1Risk = 55): array {
    $nRep = max(1, $distinctReporters);
    $nLoc = max(1, $distinctLocs);
    $ev   = $hasEvidence ? 22.0 : 8.0;
    $raw  = min(34.0, 11.0 * log($nRep + 1, 2)) + min(22.0, 9.5 * $nLoc) + $ev + ($gate1Risk * 0.32);
    $score = (int)round(max(5, min(99, $raw)));

    if ($score >= 75 && $nRep >= 3) {
        $status = 'ESCALATED_NATIONAL_ALERT';
    } elseif ($score >= 45) {
        $status = 'CORROBORATED_WATCHLIST';
    } else {
        $status = 'SINGLE_SOURCE_LOGGED';
    }
    return ['credibility_score' => $score, 'cluster_status' => $status];
}
