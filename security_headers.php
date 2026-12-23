<?php

// Security response headers are set centrally in .htaccess for Apache deployments.
// This file is kept for CORS/OPTIONS handling so the policies are not sent twice.

$allowedOrigins = [
    'http://localhost',
    'http://localhost:8080',
    'https://coding-matt-webcast-unfortunately.trycloudflare.com',
    'https://sipinjam.sedulang.web.id',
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

