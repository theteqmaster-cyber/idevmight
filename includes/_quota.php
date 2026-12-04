<?php
/**
 * _quota.php — Multi-Layer IP/Subnet/Device Anti-Abuse Quota Shield,
 * User Authentication & Premium Plans (Free 10/day Guest -> Signed-In -> Plus -> Business).
 *
 * Defenses against curious users & token-draining abuse:
 *   1. Server-side SQLite tracking across (IP hash, /24 Subnet hash, HttpOnly Device ID, Browser FP).
 *   2. HMAC-signed HttpOnly quota cookie so Vercel serverless cold-starts cannot reset daily counts.
 *   3. Sliding-window burst throttle & escalating temporary IP blocks (45s -> 5m -> 30m).
 *   4. Per-IP daily cap against throwaway-account farming (max 3 signups/IP/day; free IP hard cap).
 *   5. Hard live-CAIMEx AI Token Fuse so no single IP can ever drain LLM credits.
 */

define('EXR_GUEST_DAILY_LIMIT', 10);
define('EXR_FREE_MEMBER_LIMIT', 25);
define('EXR_PLUS_DAILY_LIMIT', 250);
define('EXR_BIZ_DAILY_LIMIT', 2000);
define('EXR_IP_FREE_HARD_CAP', 35);
define('EXR_IP_DAILY_REG_LIMIT', 3);

define('EXR_DEV_COOKIE', 'exornet_dev_id');
define('EXR_QSTATE_COOKIE', 'exornet_qstate');
define('EXR_USER_COOKIE', 'exornet_user_session');

function exr_quota_secret(): string {
    $env = function_exists('exr_env') ? exr_env('EXORNET_APP_SECRET', '') : (string)(getenv('EXORNET_APP_SECRET') ?: '');
    $pw  = defined('EXORNET_MASTER_PASSWORD') ? EXORNET_MASTER_PASSWORD : 'wish2026';
    return hash('sha256', 'exornet_quota_shield_v2|' . $env . '|' . $pw);
}

function exr_harare_day(): string {
    // Zimbabwe Central Africa Time (UTC+2) daily quota reset boundary
    return gmdate('Y-m-d', time() + 7200);
}

function exr_plans(): array {
    return [
        'guest' => [
            'id' => 'guest',
            'name' => 'Guest',
            'price_usd' => 0,
            'daily_limit' => EXR_GUEST_DAILY_LIMIT,
            'ai_cap' => 8,
            'badge' => 'No sign-in needed',
        ],
        'free' => [
            'id' => 'free',
            'name' => 'Free Account',
            'price_usd' => 0,
            'daily_limit' => EXR_FREE_MEMBER_LIMIT,
            'ai_cap' => 16,
            'badge' => 'Signed-in Citizen',
        ],
        'plus' => [
            'id' => 'plus',
            'name' => 'Exornet Plus',
            'price_usd' => 2,
            'daily_limit' => EXR_PLUS_DAILY_LIMIT,
            'ai_cap' => 60,
            'badge' => 'Most Popular',
        ],
        'business' => [
            'id' => 'business',
            'name' => 'Business & Brand Shield',
            'price_usd' => 19,
            'daily_limit' => EXR_BIZ_DAILY_LIMIT,
            'ai_cap' => 120,
            'badge' => 'Shops, Pharmacies & Brands',
        ],
    ];
}

function exr_ensure_quota_tables(PDO $pdo): void {
    static $ready = false;
    if ($ready) return;
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            identifier TEXT UNIQUE NOT NULL,
            display_name TEXT NOT NULL,
            password_hash TEXT NOT NULL,
            plan TEXT NOT NULL DEFAULT 'free',
            created_ip_hash TEXT NOT NULL,
            created_at TEXT NOT NULL
        );
        CREATE TABLE IF NOT EXISTS quota_daily (
            day_key TEXT NOT NULL,
            scope_type TEXT NOT NULL,
            scope_hash TEXT NOT NULL,
            used_count INTEGER NOT NULL DEFAULT 0,
            updated_at INTEGER NOT NULL,
            PRIMARY KEY (day_key, scope_type, scope_hash)
        );
        CREATE TABLE IF NOT EXISTS rate_events (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            ip_hash TEXT NOT NULL,
            subnet_hash TEXT NOT NULL,
            fp_hash TEXT NOT NULL,
            created_at INTEGER NOT NULL
        );
        CREATE INDEX IF NOT EXISTS idx_rate_events_ip_time ON rate_events (ip_hash, created_at);
        CREATE INDEX IF NOT EXISTS idx_rate_events_sub_time ON rate_events (subnet_hash, created_at);
        CREATE TABLE IF NOT EXISTS ip_blocks (
            ip_hash TEXT PRIMARY KEY,
            strikes INTEGER NOT NULL DEFAULT 1,
            blocked_until INTEGER NOT NULL,
            reason TEXT NOT NULL,
            updated_at INTEGER NOT NULL
        );
    ");
    $ready = true;
}

function exr_is_https(): bool {
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
}

function exr_set_cookie_safe(string $name, string $value, int $expires): void {
    if (headers_sent()) return;
    setcookie($name, $value, [
        'expires'  => $expires,
        'path'     => '/',
        'secure'   => exr_is_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    $_COOKIE[$name] = $value;
}

function exr_extract_client_ip(): string {
    $remote = trim((string)($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1'));

    // Strictly local automated-test override (ONLY when server explicitly enabled by test runner on 127.0.0.1)
    if ($remote === '127.0.0.1' && getenv('EXORNET_ALLOW_LOCAL_TEST_IP') === '1' && !empty($_SERVER['HTTP_X_TEST_IP'])) {
        $cand = trim((string)$_SERVER['HTTP_X_TEST_IP']);
        if (filter_var($cand, FILTER_VALIDATE_IP)) return $cand;
    }

    // Trusted proxy headers ONLY on Vercel or explicitly configured reverse proxy
    $trustedProxy = !empty(getenv('VERCEL')) || getenv('EXORNET_TRUST_PROXY') === '1';
    if ($trustedProxy) {
        foreach (['HTTP_X_VERCEL_FORWARDED_FOR', 'HTTP_CF_CONNECTING_IP', 'HTTP_X_REAL_IP', 'HTTP_X_FORWARDED_FOR'] as $hdr) {
            if (empty($_SERVER[$hdr])) continue;
            $parts = explode(',', (string)$_SERVER[$hdr]);
            $first = trim($parts[0]);
            if (filter_var($first, FILTER_VALIDATE_IP)) return $first;
        }
    }

    return filter_var($remote, FILTER_VALIDATE_IP) ? $remote : '127.0.0.1';
}

function exr_ip_subnet(string $ip): string {
    if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
        $octets = explode('.', $ip);
        return $octets[0] . '.' . $octets[1] . '.' . $octets[2] . '.0/24';
    }
    $packed = @inet_pton($ip);
    if ($packed !== false && strlen($packed) === 16) {
        return bin2hex(substr($packed, 0, 8)) . '::/64';
    }
    return $ip;
}

function exr_sign_payload(string $payload): string {
    return hash_hmac('sha256', $payload, exr_quota_secret());
}

function exr_get_or_create_device_id(): string {
    $raw = (string)($_COOKIE[EXR_DEV_COOKIE] ?? '');
    if ($raw !== '' && strpos($raw, '.') !== false) {
        [$id, $sig] = explode('.', $raw, 2);
        if (preg_match('/^[a-f0-9]{24}$/', $id) && hash_equals(exr_sign_payload('dev|' . $id), $sig)) {
            return $id;
        }
    }
    $id = bin2hex(random_bytes(12));
    $token = $id . '.' . exr_sign_payload('dev|' . $id);
    exr_set_cookie_safe(EXR_DEV_COOKIE, $token, time() + (365 * 86400));
    return $id;
}

function exr_client_identities(string $clientFp = ''): array {
    $ip     = exr_extract_client_ip();
    $subnet = exr_ip_subnet($ip);
    $devId  = exr_get_or_create_device_id();
    $ua     = substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 140);
    $fpRaw  = trim($clientFp !== '' ? $clientFp : (string)($_SERVER['HTTP_X_EXORNET_FP'] ?? ''));
    $fpSrc  = ($fpRaw !== '' ? substr($fpRaw, 0, 64) : 'no-fp') . '|' . $ua;

    $sec = exr_quota_secret();
    return [
        'ip_hash'     => hash_hmac('sha256', 'ip|' . $ip, $sec),
        'subnet_hash' => hash_hmac('sha256', 'sub|' . $subnet, $sec),
        'device_hash' => hash_hmac('sha256', 'dev|' . $devId, $sec),
        'fp_hash'     => hash_hmac('sha256', 'fp|' . $subnet . '|' . $fpSrc, $sec),
        'ip_tag'      => substr(hash_hmac('sha256', 'tag|' . $ip, $sec), 0, 8),
    ];
}

function exr_read_signed_qstate(string $day, string $ipTag): int {
    $raw = (string)($_COOKIE[EXR_QSTATE_COOKIE] ?? '');
    if ($raw === '') return 0;
    $dec = base64_decode($raw, true);
    if ($dec === false) return 0;
    $parts = explode('|', $dec);
    if (count($parts) !== 4) return 0;
    [$cDay, $cIpTag, $cUsed, $cSig] = $parts;
    if ($cDay !== $day || !ctype_digit($cUsed)) return 0;
    $expected = exr_sign_payload("qs|{$cDay}|{$cIpTag}|{$cUsed}");
    if (!hash_equals($expected, $cSig)) return 0;
    // Count still follows the browser even if they change IP/network!
    return (int)$cUsed;
}

function exr_write_signed_qstate(string $day, string $ipTag, int $used): void {
    $sig = exr_sign_payload("qs|{$day}|{$ipTag}|{$used}");
    $val = base64_encode("{$day}|{$ipTag}|{$used}|{$sig}");
    exr_set_cookie_safe(EXR_QSTATE_COOKIE, $val, time() + (2 * 86400));
}

// ── User Session Auth (HMAC-Signed HttpOnly Cookie + SQLite Backing) ──────────────
function exr_set_user_session(array $user): void {
    $exp = time() + (14 * 86400);
    $id  = (int)$user['id'];
    $ident = (string)$user['identifier'];
    $name  = str_replace('|', ' ', (string)$user['display_name']);
    $plan  = (string)($user['plan'] ?? 'free');
    $body  = "{$id}|{$ident}|{$name}|{$plan}|{$exp}";
    $sig   = exr_sign_payload('usr|' . $body);
    exr_set_cookie_safe(EXR_USER_COOKIE, base64_encode($body . '|' . $sig), $exp);
}

function exr_clear_user_session(): void {
    exr_set_cookie_safe(EXR_USER_COOKIE, '', time() - 3600);
}

function exr_current_user(PDO $pdo): ?array {
    exr_ensure_quota_tables($pdo);
    $raw = (string)($_COOKIE[EXR_USER_COOKIE] ?? '');
    if ($raw === '') return null;
    $dec = base64_decode($raw, true);
    if ($dec === false) return null;
    $parts = explode('|', $dec);
    if (count($parts) !== 6) return null;
    [$idStr, $ident, $name, $plan, $expStr, $sig] = $parts;
    if (!ctype_digit($idStr) || !ctype_digit($expStr) || (int)$expStr < time()) return null;
    $body = "{$idStr}|{$ident}|{$name}|{$plan}|{$expStr}";
    if (!hash_equals(exr_sign_payload('usr|' . $body), $sig)) return null;

    $st = $pdo->prepare("SELECT id, identifier, display_name, plan, created_at FROM users WHERE identifier=? LIMIT 1");
    $st->execute([$ident]);
    $row = $st->fetch();
    if ($row) return $row;

    // Graceful recovery on Vercel serverless cold start if signed session is still valid
    $allowedPlans = ['free', 'plus', 'business'];
    $safePlan = in_array($plan, $allowedPlans, true) ? $plan : 'free';
    return [
        'id' => (int)$idStr,
        'identifier' => $ident,
        'display_name' => $name,
        'plan' => $safePlan,
        'created_at' => gmdate('Y-m-d\TH:i:s\Z'),
    ];
}

function exr_normalize_identifier(string $raw): array {
    $s = trim($raw);
    if ($s === '') return ['', 'Please enter an email address or Zimbabwe phone number.'];
    if (strpos($s, '@') !== false) {
        $email = strtolower($s);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['', 'Please enter a valid email address.'];
        }
        return [$email, ''];
    }
    $phone = preg_replace('/[\s\-()]+/', '', $s);
    if (strpos($phone, '07') === 0 && strlen($phone) === 10) $phone = '+263' . substr($phone, 1);
    elseif (strpos($phone, '2637') === 0 && strlen($phone) === 12) $phone = '+' . $phone;
    if (!preg_match('/^\+2637[1378]\d{7}$/', $phone)) {
        return ['', 'Enter a valid email address or Zimbabwe mobile number (e.g. 0771234567).'];
    }
    return [$phone, ''];
}

function exr_register_user(PDO $pdo, string $rawIdent, string $password, string $displayName = ''): array {
    exr_ensure_quota_tables($pdo);
    [$ident, $err] = exr_normalize_identifier($rawIdent);
    if ($err !== '') return ['ok' => false, 'error' => $err, 'status' => 400];
    if (strlen($password) < 6) {
        return ['ok' => false, 'error' => 'Password must be at least 6 characters.', 'status' => 400];
    }

    // Anti-account-farming guard: max 3 signups per IP per day
    $ids = exr_client_identities();
    $day = exr_harare_day();
    $regCount = exr_get_daily_count($pdo, $day, 'ip_reg', $ids['ip_hash']);
    if ($regCount >= EXR_IP_DAILY_REG_LIMIT) {
        return [
            'ok' => false,
            'error' => 'Too many new accounts created from this network today. Please sign in to an existing account.',
            'status' => 429,
        ];
    }

    $st = $pdo->prepare("SELECT id FROM users WHERE identifier=? LIMIT 1");
    $st->execute([$ident]);
    if ($st->fetch()) {
        return ['ok' => false, 'error' => 'An account with that email/phone already exists. Try signing in instead.', 'status' => 409];
    }

    $name = trim(substr($displayName, 0, 28));
    if ($name === '') {
        $name = strpos($ident, '@') !== false ? ucfirst(explode('@', $ident)[0]) : ('User ' . substr($ident, -4));
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $now  = gmdate('Y-m-d\TH:i:s\Z');
    $ins  = $pdo->prepare("INSERT INTO users (identifier, display_name, password_hash, plan, created_ip_hash, created_at) VALUES (?,?,?,?,?,?)");
    $ins->execute([$ident, $name, $hash, 'free', $ids['ip_hash'], $now]);
    exr_inc_daily_count($pdo, $day, 'ip_reg', $ids['ip_hash'], 1);

    $user = [
        'id' => (int)$pdo->lastInsertId(),
        'identifier' => $ident,
        'display_name' => $name,
        'plan' => 'free',
        'created_at' => $now,
    ];
    exr_set_user_session($user);
    return ['ok' => true, 'user' => $user, 'status' => 200];
}

function exr_login_user(PDO $pdo, string $rawIdent, string $password): array {
    exr_ensure_quota_tables($pdo);
    [$ident, $err] = exr_normalize_identifier($rawIdent);
    if ($err !== '') return ['ok' => false, 'error' => $err, 'status' => 400];

    $st = $pdo->prepare("SELECT * FROM users WHERE identifier=? LIMIT 1");
    $st->execute([$ident]);
    $row = $st->fetch();
    if (!$row || !password_verify($password, (string)$row['password_hash'])) {
        return ['ok' => false, 'error' => 'Incorrect email/phone or password.', 'status' => 401];
    }

    $user = [
        'id' => (int)$row['id'],
        'identifier' => $row['identifier'],
        'display_name' => $row['display_name'],
        'plan' => $row['plan'],
        'created_at' => $row['created_at'],
    ];
    exr_set_user_session($user);
    return ['ok' => true, 'user' => $user, 'status' => 200];
}

function exr_upgrade_user_plan(PDO $pdo, array $user, string $targetPlan): array {
    exr_ensure_quota_tables($pdo);
    if (!in_array($targetPlan, ['free', 'plus', 'business'], true)) {
        return ['ok' => false, 'error' => 'Invalid plan selected.'];
    }
    $pdo->prepare("UPDATE users SET plan=? WHERE identifier=?")->execute([$targetPlan, $user['identifier']]);
    $user['plan'] = $targetPlan;
    exr_set_user_session($user);
    return ['ok' => true, 'user' => $user];
}

// ── Daily Counter Helpers ─────────────────────────────────────────────────────────
function exr_get_daily_count(PDO $pdo, string $day, string $scopeType, string $scopeHash): int {
    $st = $pdo->prepare("SELECT used_count FROM quota_daily WHERE day_key=? AND scope_type=? AND scope_hash=? LIMIT 1");
    $st->execute([$day, $scopeType, $scopeHash]);
    $v = $st->fetchColumn();
    return $v === false ? 0 : (int)$v;
}

function exr_inc_daily_count(PDO $pdo, string $day, string $scopeType, string $scopeHash, int $delta = 1): int {
    $now = time();
    $pdo->prepare("
        INSERT INTO quota_daily (day_key, scope_type, scope_hash, used_count, updated_at)
        VALUES (?, ?, ?, ?, ?)
        ON CONFLICT(day_key, scope_type, scope_hash)
        DO UPDATE SET used_count = used_count + ?, updated_at = ?
    ")->execute([$day, $scopeType, $scopeHash, $delta, $now, $delta, $now]);
    return exr_get_daily_count($pdo, $day, $scopeType, $scopeHash);
}

// ── Read-Only Quota Snapshot (Used by UI Header Badge & /api/quota) ───────────────
function exr_quota_snapshot(PDO $pdo, string $clientFp = ''): array {
    exr_ensure_quota_tables($pdo);
    $user  = exr_current_user($pdo);
    $ids   = exr_client_identities($clientFp);
    $day   = exr_harare_day();
    $plans = exr_plans();

    // Check active IP cooldown block
    $now = time();
    $bst = $pdo->prepare("SELECT strikes, blocked_until, reason FROM ip_blocks WHERE ip_hash=? LIMIT 1");
    $bst->execute([$ids['ip_hash']]);
    $blk = $bst->fetch();
    $blockedFor = ($blk && (int)$blk['blocked_until'] > $now) ? ((int)$blk['blocked_until'] - $now) : 0;

    if ($user !== null) {
        $planKey = $user['plan'] ?? 'free';
        $plan = $plans[$planKey] ?? $plans['free'];
        $uKey = hash_hmac('sha256', 'u|' . $user['identifier'], exr_quota_secret());
        $used = exr_get_daily_count($pdo, $day, 'user', $uKey);
        $limit = (int)$plan['daily_limit'];
        return [
            'authenticated' => true,
            'user' => [
                'display_name' => $user['display_name'],
                'identifier' => $user['identifier'],
                'plan' => $plan['id'],
                'plan_name' => $plan['name'],
            ],
            'plan' => $plan['id'],
            'plan_name' => $plan['name'],
            'used' => $used,
            'limit' => $limit,
            'remaining' => max(0, $limit - $used),
            'day' => $day,
            'blocked' => $blockedFor > 0,
            'retry_after' => $blockedFor,
        ];
    }

    $ipUsed  = exr_get_daily_count($pdo, $day, 'ip', $ids['ip_hash']);
    $devUsed = exr_get_daily_count($pdo, $day, 'device', $ids['device_hash']);
    $fpUsed  = exr_get_daily_count($pdo, $day, 'fp', $ids['fp_hash']);
    $ckUsed  = exr_read_signed_qstate($day, $ids['ip_tag']);
    $used    = max($ipUsed, $devUsed, $fpUsed, $ckUsed);
    $limit   = EXR_GUEST_DAILY_LIMIT;

    return [
        'authenticated' => false,
        'user' => null,
        'plan' => 'guest',
        'plan_name' => 'Free Guest',
        'used' => $used,
        'limit' => $limit,
        'remaining' => max(0, $limit - $used),
        'day' => $day,
        'blocked' => $blockedFor > 0,
        'retry_after' => $blockedFor,
    ];
}

// ── Enforce IP-Level Blocking, Burst Throttle & Daily Quota Before Checking ───────
function exr_quota_enforce(PDO $pdo, bool $consumeCredit = true, string $clientFp = '', bool $recordBurstEvent = true): array {
    exr_ensure_quota_tables($pdo);
    $now   = time();
    $day   = exr_harare_day();
    $ids   = exr_client_identities($clientFp);
    $user  = exr_current_user($pdo);
    $plans = exr_plans();

    // 1. Active IP-level block check (Zero-token early reject!)
    $bst = $pdo->prepare("SELECT strikes, blocked_until, reason FROM ip_blocks WHERE ip_hash=? LIMIT 1");
    $bst->execute([$ids['ip_hash']]);
    if ($blk = $bst->fetch()) {
        if ((int)$blk['blocked_until'] > $now) {
            $rem = (int)$blk['blocked_until'] - $now;
            return [
                'allowed' => false,
                'status' => 429,
                'code' => 'IP_TEMP_BLOCKED',
                'retry_after' => $rem,
                'error' => "Too many rapid requests from your network. Temporarily paused for {$rem}s to keep Exornet fast for everyone.",
                'quota' => exr_quota_snapshot($pdo, $clientFp),
            ];
        }
    }

    // 2. Sliding-window burst detection (IP + /24 Subnet anti-exploit guard)
    if ($recordBurstEvent) {
        $pdo->prepare("DELETE FROM rate_events WHERE created_at < ?")->execute([$now - 600]);
        $st15 = $pdo->prepare("SELECT COUNT(*) FROM rate_events WHERE ip_hash=? AND created_at >= ?");
        $st15->execute([$ids['ip_hash'], $now - 15]);
        $hits15 = (int)$st15->fetchColumn();

        $st5m = $pdo->prepare("SELECT COUNT(*) FROM rate_events WHERE subnet_hash=? AND created_at >= ?");
        $st5m->execute([$ids['subnet_hash'], $now - 300]);
        $hits5m = (int)$st5m->fetchColumn();

        if ($hits15 >= 12 || $hits5m >= 120) {
            $prevStrikes = $blk ? (int)$blk['strikes'] : 0;
            $strikes = $prevStrikes + 1;
            $cooldown = $strikes === 1 ? 45 : ($strikes === 2 ? 300 : 1800);
            $reason = $hits15 >= 12 ? 'Rapid burst abuse (>12 requests in 15s)' : 'Subnet flood detected (>120 requests in 5m)';
            $pdo->prepare("
                INSERT INTO ip_blocks (ip_hash, strikes, blocked_until, reason, updated_at)
                VALUES (?, ?, ?, ?, ?)
                ON CONFLICT(ip_hash) DO UPDATE SET strikes=?, blocked_until=?, reason=?, updated_at=?
            ")->execute([$ids['ip_hash'], $strikes, $now + $cooldown, $reason, $now, $strikes, $now + $cooldown, $reason, $now]);

            return [
                'allowed' => false,
                'status' => 429,
                'code' => 'IP_BURST_BLOCKED',
                'retry_after' => $cooldown,
                'error' => "Automated or rapid-fire checking detected. Your IP is temporarily paused for {$cooldown}s to protect AI capacity.",
                'quota' => exr_quota_snapshot($pdo, $clientFp),
            ];
        }

        // Log this request into sliding window
        $pdo->prepare("INSERT INTO rate_events (ip_hash, subnet_hash, fp_hash, created_at) VALUES (?,?,?,?)")
            ->execute([$ids['ip_hash'], $ids['subnet_hash'], $ids['fp_hash'], $now]);
    }

    if (!$consumeCredit) {
        return ['allowed' => true, 'quota' => exr_quota_snapshot($pdo, $clientFp)];
    }

    // 3. Enforce Daily Quota Limit (Guest 10/day -> Signed-In -> Plus -> Business)
    if ($user === null) {
        $ipUsed  = exr_get_daily_count($pdo, $day, 'ip', $ids['ip_hash']);
        $devUsed = exr_get_daily_count($pdo, $day, 'device', $ids['device_hash']);
        $fpUsed  = exr_get_daily_count($pdo, $day, 'fp', $ids['fp_hash']);
        $ckUsed  = exr_read_signed_qstate($day, $ids['ip_tag']);
        $effectiveUsed = max($ipUsed, $devUsed, $fpUsed, $ckUsed);

        if ($effectiveUsed >= EXR_GUEST_DAILY_LIMIT) {
            return [
                'allowed' => false,
                'status' => 429,
                'code' => 'GUEST_LIMIT_REACHED',
                'require_signin' => true,
                'error' => 'You have used all 10 free daily checks. Sign in free for 25 checks/day or upgrade to Exornet Plus.',
                'quota' => exr_quota_snapshot($pdo, $clientFp),
            ];
        }

        // Consume credit across ALL 4 layers (IP, Device, Browser FP, Signed Cookie)
        $nextUsed = $effectiveUsed + 1;
        exr_inc_daily_count($pdo, $day, 'ip', $ids['ip_hash'], 1);
        exr_inc_daily_count($pdo, $day, 'device', $ids['device_hash'], 1);
        exr_inc_daily_count($pdo, $day, 'fp', $ids['fp_hash'], 1);
        exr_inc_daily_count($pdo, $day, 'ip_free', $ids['ip_hash'], 1);
        exr_write_signed_qstate($day, $ids['ip_tag'], $nextUsed);

        return ['allowed' => true, 'quota' => exr_quota_snapshot($pdo, $clientFp)];
    }

    // Signed-in user quota check
    $planKey = $user['plan'] ?? 'free';
    $plan = $plans[$planKey] ?? $plans['free'];
    $uKey = hash_hmac('sha256', 'u|' . $user['identifier'], exr_quota_secret());
    $userUsed = exr_get_daily_count($pdo, $day, 'user', $uKey);
    $limit = (int)$plan['daily_limit'];

    // Anti-account-farming hard cap on free accounts from the same IP
    if ($plan['id'] === 'free') {
        $ipFreeTotal = exr_get_daily_count($pdo, $day, 'ip_free', $ids['ip_hash']);
        if ($ipFreeTotal >= EXR_IP_FREE_HARD_CAP) {
            return [
                'allowed' => false,
                'status' => 429,
                'code' => 'IP_DAILY_CAP',
                'upgrade_required' => true,
                'error' => 'Daily free-tier network limit reached on this IP. Upgrade to Exornet Plus for dedicated high-volume checks.',
                'quota' => exr_quota_snapshot($pdo, $clientFp),
            ];
        }
    }

    if ($userUsed >= $limit) {
        return [
            'allowed' => false,
            'status' => 429,
            'code' => 'PLAN_LIMIT_REACHED',
            'upgrade_required' => true,
            'error' => "You have reached your {$plan['name']} limit of {$limit} checks today. Upgrade your plan to continue.",
            'quota' => exr_quota_snapshot($pdo, $clientFp),
        ];
    }

    exr_inc_daily_count($pdo, $day, 'user', $uKey, 1);
    if ($plan['id'] === 'free') {
        exr_inc_daily_count($pdo, $day, 'ip_free', $ids['ip_hash'], 1);
    }

    return ['allowed' => true, 'quota' => exr_quota_snapshot($pdo, $clientFp)];
}

// ── Hard Live-CAIMEx AI Token Fuse (Protects API Balance From Curious Exploiters) ─
function exr_allow_live_caimex(PDO $pdo): bool {
    exr_ensure_quota_tables($pdo);
    $day   = exr_harare_day();
    $ids   = exr_client_identities();
    $user  = exr_current_user($pdo);
    $plans = exr_plans();

    $planKey = $user ? ($user['plan'] ?? 'free') : 'guest';
    $cap = (int)(($plans[$planKey] ?? $plans['guest'])['ai_cap'] ?? 8);

    $ipAi = exr_get_daily_count($pdo, $day, 'ip_ai', $ids['ip_hash']);
    if ($ipAi >= $cap) return false;

    $globalAi = exr_get_daily_count($pdo, $day, 'global_ai', 'all');
    if ($globalAi >= 400) return false;

    exr_inc_daily_count($pdo, $day, 'ip_ai', $ids['ip_hash'], 1);
    exr_inc_daily_count($pdo, $day, 'global_ai', 'all', 1);
    return true;
}
