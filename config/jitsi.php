<?php

return [
    'domain' => env('JITSI_DOMAIN', 'meeting.ig-sol.com'),
    'xmpp_domain' => env('JITSI_XMPP_DOMAIN', 'meet.jitsi'),
    'jwt_app_id' => env('JITSI_JWT_APP_ID', 'vku_classroom'),
    'jwt_secret' => env('JITSI_JWT_SECRET', ''),
    'jwt_issuer' => env('JITSI_JWT_ISSUER', 'vku_backend'),
    'jwt_audience' => env('JITSI_JWT_AUDIENCE', 'jitsi'),
    'jwt_ttl' => (int) env('JITSI_JWT_TTL', 7200),
];
