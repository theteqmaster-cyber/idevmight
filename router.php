<?php
/**
 * Local PHP Router (mimics Vercel serverless routing identically).
 * Usage: php -S 0.0.0.0:8090 router.php
 */
$uri = rawurldecode((string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));

if (preg_match('#^/(assets|videos)/#', $uri)) {
    $file = __DIR__ . $uri;
    if (is_file($file)) {
        return false;
    }
}

$_SERVER['SCRIPT_NAME'] = '/api/index.php';
require __DIR__ . '/api/index.php';
