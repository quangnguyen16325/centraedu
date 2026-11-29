<?php

return [
    'host'       => env('LIVEKIT_URL', env('LIVEKIT_HOST', '')),
    'api_key'    => env('LIVEKIT_API_KEY', ''),
    'api_secret' => env('LIVEKIT_API_SECRET', ''),

    'webhook_secret' => env('LIVEKIT_WEBHOOK_SECRET', ''),
];
