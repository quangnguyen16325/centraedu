<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Filesystem Disk
    |--------------------------------------------------------------------------
    |
    | Here you may specify the default filesystem disk that should be used
    | by the framework. The "local" disk, as well as a variety of cloud
    | based disks are available to your application. Just store away!
    |
    */

    'default' => env('FILESYSTEM_DRIVER', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Default Cloud Filesystem Disk
    |--------------------------------------------------------------------------
    |
    | Many applications store files both locally and in the cloud. For this
    | reason, you may specify a default "cloud" driver here. This driver
    | will be bound as the Cloud disk implementation in the container.
    |
    */

    'cloud' => env('FILESYSTEM_CLOUD', 's3'),

    /*
    |--------------------------------------------------------------------------
    | Filesystem Disks
    |--------------------------------------------------------------------------
    |
    | Here you may configure as many filesystem "disks" as you wish, and you
    | may even configure multiple disks of the same driver. Defaults have
    | been setup for each driver as an example of the required options.
    |
    | Supported Drivers: "local", "ftp", "s3", "rackspace"
    |
    */

    'disks' => [
        'local' => [
            'driver' => 'local',
            'root' => storage_path('app'),
        ],

        'private_cache' => [
            'driver' => 'local',
            'root' => storage_path('app/private_cache'),
            'visibility' => 'private',
        ],

        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => env('APP_URL') . '/storage',
            'visibility' => 'public',
        ],

        's3' => [
            'driver' => 's3',
            'key' => env('AWS_KEY'),
            'secret' => env('AWS_SECRET'),
            'region' => env('AWS_REGION'),
            'bucket' => env('AWS_BUCKET'),
        ],

        'r2' => [
            'driver' => env('R2_DISK_DRIVER', 's3'),
            'root' => env('R2_DISK_DRIVER', 's3') === 'local' 
                ? storage_path('app/public/r2_local')
                : '',
            'key' => env('CLOUDFLARE_R2_ACCESS_KEY_ID'),
            'secret' => env('CLOUDFLARE_R2_SECRET_ACCESS_KEY'),
            'region' => 'us-east-1',
            'bucket' => env('CLOUDFLARE_R2_BUCKET'),
            'endpoint' => env('CLOUDFLARE_R2_ENDPOINT'),
            'url' => env('R2_DISK_DRIVER', 's3') === 'local' 
                ? env('APP_URL') . '/storage/r2_local'
                : env('CLOUDFLARE_R2_URL'),
            'visibility' => 'public',
            'use_path_style_endpoint' => true,
            'suppress_php_deprecation_warning' => true,
            'http' => [
                'verify' => env('R2_HTTP_VERIFY', env('APP_ENV', 'production') !== 'local'),
            ],
        ],

        'r2_static' => [
            'driver' => 's3',
            'key' => env('CLOUDFLARE_R2_ACCESS_KEY_ID'),
            'secret' => env('CLOUDFLARE_R2_SECRET_ACCESS_KEY'),
            'region' => 'us-east-1',
            'bucket' => env('CLOUDFLARE_R2_STATIC_BUCKET', 'edu-static'),
            'endpoint' => env('CLOUDFLARE_R2_ENDPOINT'),
            'url' => env('STATIC_ASSET_URL', 'https://pub-84bba53a63f448babcec61906cad5d2f.r2.dev'),
            'visibility' => 'public',
            'use_path_style_endpoint' => true,
            'suppress_php_deprecation_warning' => true,
            'http' => [
                'verify' => env('R2_HTTP_VERIFY', env('APP_ENV', 'production') !== 'local'),
            ],
        ],
    ],
];
