<?php

header("Content-Security-Policy: default-src 'none'; base-uri 'none'; frame-ancestors 'none'; form-action 'none'");
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: DENY");
header("Referrer-Policy: no-referrer");
header("Permissions-Policy: geolocation=(), microphone=(), camera=(), payment=()");
header("Cache-Control: no-store, no-cache, must-revalidate, private");
header("Pragma: no-cache");
header("Expires: 0");

$allowedOrigins = [
    'http://localhost',
    'http://localhost:8080',
    'https://keeps-put-pipeline-compact.trycloudflare.com',
];

$configuredOrigins = getenv('APP_ALLOWED_ORIGINS');
if (is_string($configuredOrigins) && trim($configuredOrigins) !== '') {
    $allowedOrigins = array_merge($allowedOrigins, array_map('trim', explode(',', $configuredOrigins)));
}

$requestOrigin = $_SERVER['HTTP_ORIGIN'] ?? '';
if (is_string($requestOrigin) && in_array($requestOrigin, $allowedOrigins, true)) {
    header('Access-Control-Allow-Origin: ' . $requestOrigin);
    header('Vary: Origin');
    header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'OPTIONS') {
    http_response_code(204);
    exit;
}

