<?php

use App\Constants\BbbConstants;

return [
    'enabled' => env('BBB_ENABLED', false),
    'url' => env('BBB_URL', ''),
    'secret' => env('BBB_SECRET', ''),
    'checksum_algorithm' => env('BBB_CHECKSUM_ALGORITHM', BbbConstants::DEFAULT_CHECKSUM_ALGORITHM),
    'ssl_verify' => env('BBB_SSL_VERIFY', true),
    'connect_timeout' => (int)env('BBB_CONNECT_TIMEOUT', 2),
    'timeout' => (int)env('BBB_TIMEOUT', 4),
    'recording_callback_secret' => env('BBB_RECORDING_CALLBACK_SECRET', ''),
    'webhook_secret' => env('BBB_WEBHOOK_SECRET', ''),
    'webhook_domain' => env('BBB_WEBHOOK_DOMAIN', ''),
    'server_hosts' => array_values(array_filter(array_map(
        static fn (string $host): string => strtolower(trim($host)),
        explode(',', (string)env('BBB_SERVER_HOSTS', ''))
    ))),
    'prejoin_base_url' => env('BBB_PREJOIN_BASE_URL', ''),
    'scalelite_admin_url' => env('BBB_SCALELITE_ADMIN_URL', ''),
];
