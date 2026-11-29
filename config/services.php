<?php

return [
    'sentry_frontend' => [
        'dsn' => env('SENTRY_FRONTEND_DSN'),
        'environment' => env('SENTRY_FRONTEND_ENVIRONMENT', env('APP_ENV', 'production')),
        'release' => env('SENTRY_FRONTEND_RELEASE', env('SENTRY_RELEASE')),
        'sdk_url' => 'https://browser.sentry-cdn.com/11.10.0/bundle.min.js',
        'sdk_integrity' => 'sha384-O/8YQaGGVy/n9jIUzcOiaiJVm4t5+JMNiK/zOa0fWvlSld+FquXemEcwJxQ3x/Lr',
    ],
    'gemini' => [
        'key' => env('GEMINI_API_KEY', ''),
    ],
    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Stripe, Mailgun, SparkPost and others. This file provides a sane
    | default location for this type of information, allowing packages
    | to have a conventional place to find your various credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
    ],

    'ses' => [
        'key' => env('SES_KEY'),
        'secret' => env('SES_SECRET'),
        'region' => 'us-east-1',
    ],

    'sparkpost' => [
        'secret' => env('SPARKPOST_SECRET'),
    ],

    'stripe' => [
        'model' => App\Entity\User::class,
        'key' => env('STRIPE_KEY'),
        'secret' => env('STRIPE_SECRET'),
    ],
    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI', env('APP_URL') . '/callback/google'),
    ],
    'apple' => [
        'client_ids' => array_values(array_filter(array_map(
            static fn (string $id): string => trim($id),
            explode(',', (string)env('APPLE_CLIENT_IDS', env('APPLE_CLIENT_ID', env('KOTORA_APP_IOS_BUNDLE_ID', 'com.igsol.kotora'))))
        ))),
        'jwks_url' => env('APPLE_JWKS_URL', 'https://appleid.apple.com/auth/keys'),
        'jwks_cache_ttl' => (int)env('APPLE_JWKS_CACHE_TTL', 3600),
    ],
    'zoom' => [
        'account_id' => env('ZOOM_ACCOUNT_ID'),
        'client_id' => env('ZOOM_CLIENT_ID'),
        'client_secret' => env('ZOOM_CLIENT_SECRET'),
        'webhook_secret' => env('ZOOM_WEBHOOK_SECRET'),
    ],
    'youtube' => [
        'client_id' => env('YOUTUBE_CLIENT_ID'),
        'client_secret' => env('YOUTUBE_CLIENT_SECRET'),
        'refresh_token' => env('YOUTUBE_REFRESH_TOKEN'),
        'auto_livestream_enabled' => env('YOUTUBE_AUTO_LIVESTREAM_ENABLED', false),
        'livestream_privacy' => env('YOUTUBE_LIVESTREAM_PRIVACY', 'unlisted'),
        'livestream_prepare_minutes' => env('YOUTUBE_LIVESTREAM_PREPARE_MINUTES', 120),
        'queue_connection' => env('ZOOM_YOUTUBE_QUEUE_CONNECTION', 'database'),
    ],
    'google_drive' => [
        'client_id' => env('GOOGLE_DRIVE_CLIENT_ID', env('GOOGLE_CLIENT_ID')),
        'client_secret' => env('GOOGLE_DRIVE_CLIENT_SECRET', env('GOOGLE_CLIENT_SECRET')),
        'folder_id' => env('GOOGLE_DRIVE_FOLDER_ID'),
        'redirect' => env('GOOGLE_DRIVE_REDIRECT_URI'),
        'service_account_credentials' => [
            'project_id' => env('GOOGLE_SERVICE_ACCOUNT_PROJECT_ID'),
            'client_id' => env('GOOGLE_SERVICE_ACCOUNT_CLIENT_ID'),
            'client_email' => env('GOOGLE_SERVICE_ACCOUNT_CLIENT_EMAIL'),
            'private_key' => env('GOOGLE_SERVICE_ACCOUNT_PRIVATE_KEY'),
        ],
        'scope' => env('GOOGLE_DRIVE_SCOPE', 'drive'),
    ],
    'classroom' => [
        'storage' => env('CLASSROOM_STORAGE', 'local'),
        'local_path' => env('CLASSROOM_LOCAL_PATH', 'storage/app/recordings'),
    ],
    'fcm' => [
        'project_id' => env('FCM_PROJECT_ID', ''),
        'credentials' => env('FCM_CREDENTIALS_PATH', storage_path('app/firebase-service-account.json')),
    ],
    'payos' => [
        'client_id' => env('PAYOS_CLIENT_ID', ''),
        'api_key' => env('PAYOS_API_KEY', ''),
        'checksum_key' => env('PAYOS_CHECKSUM_KEY', ''),
    ],

    'kotora_app' => [
        'ios_url' => env('KOTORA_APP_IOS_URL', ''),
        'android_url' => env('KOTORA_APP_ANDROID_URL', ''),
        'android_package' => env('KOTORA_APP_ANDROID_PACKAGE', 'com.igsol.kotora_njes'),
        'android_sha256_fingerprints' => array_values(array_filter(array_map(
            static fn (string $fingerprint): string => trim($fingerprint),
            explode(',', (string)env('KOTORA_APP_ANDROID_SHA256_FINGERPRINTS', ''))
        ))),
        'ios_team_id' => env('KOTORA_APP_IOS_TEAM_ID', ''),
        'ios_bundle_id' => env('KOTORA_APP_IOS_BUNDLE_ID', 'com.igsol.kotora'),
    ],
];
