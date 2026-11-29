<?php

$defaultOrigins = [
    env('APP_URL', 'http://localhost'),
    'https://daotao.vku.udn.vn',
    'https://edura.vku.udn.vn',
    'https://edura.edu.vn',
    'https://thithu.edura.edu.vn',
    'https://kotora.edu.vn',
    'https://thithu.kotora.edu.vn',
    'https://online.kotora.edu.vn',
    'https://online2.kotora.edu.vn',
    'https://center.ig-sol.com',
    'https://ptit.ig-sol.com',
];

$envOrigins = array_values(array_filter(array_map(
    static fn (string $origin): string => rtrim(trim($origin), '/'),
    explode(',', (string)env('CORS_ALLOWED_ORIGINS', ''))
)));

$allowedOrigins = !empty($envOrigins)
    ? $envOrigins
    : array_values(array_unique(array_filter(array_map(
        static fn ($origin): string => rtrim(trim((string)$origin), '/'),
        $defaultOrigins
    ))));

return [
    'allowed_origins' => $allowedOrigins,
    'allowed_origin_patterns' => array_values(array_filter(array_map(
        static fn (string $pattern): string => trim($pattern),
        explode(',', (string)env('CORS_ALLOWED_ORIGIN_PATTERNS', ''))
    ))),
    'allowed_methods' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS', 'HEAD'],
    'allowed_headers' => [
        'Content-Type',
        'X-Auth-Token',
        'Authorization',
        'Origin',
        'X-CSRF-TOKEN',
        'X-Requested-With',
        'Range',
        'Accept',
    ],
    'exposed_headers' => ['Content-Length', 'Content-Range', 'Accept-Ranges'],
    'supports_credentials' => true,
    'max_age' => 600,
];
