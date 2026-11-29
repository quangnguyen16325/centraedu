<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Queue Driver
    |--------------------------------------------------------------------------
    |
    | Laravel's queue API supports an assortment of back-ends via a single
    | API, giving you convenient access to each back-end using the same
    | syntax for each one. Here you may set the default queue driver.
    |
    | Supported: "sync", "database", "beanstalkd", "sqs", "redis", "null"
    |
    */

    'default' => env('QUEUE_DRIVER', 'sync'),

    'exam_mail_connection' => env('EXAM_MAIL_QUEUE_CONNECTION', 'exam_mail'),
    'center_leave_mail_connection' => env(
        'CENTER_LEAVE_MAIL_QUEUE_CONNECTION',
        in_array(env('APP_ENV'), ['local', 'testing'], true) ? 'sync' : 'center_leave_mail'
    ),

    /*
    |--------------------------------------------------------------------------
    | Queue Connections
    |--------------------------------------------------------------------------
    |
    | Here you may configure the connection information for each server that
    | is used by your application. A default configuration has been added
    | for each back-end shipped with Laravel. You are free to add more.
    |
    */

    'connections' => [
        'curriculum_import' => [
            'driver' => 'database',
            'table' => 'jobs',
            'queue' => 'curriculum-import',
            'retry_after' => 2100,
            'after_commit' => true,
        ],
        'zoom_background' => [
            'driver' => 'database',
            'table' => 'jobs',
            'queue' => 'zoom-background',
            'retry_after' => 900,
            'after_commit' => true,
        ],
        'exam_mail' => [
            'driver' => 'database',
            'table' => 'jobs',
            'queue' => 'exam-mail',
            'retry_after' => 300,
            'after_commit' => true,
        ],
        'center_leave_mail' => [
            'driver' => 'database',
            'table' => 'jobs',
            'queue' => 'center-leave-mail',
            'retry_after' => 300,
            'after_commit' => true,
        ],
        'sync' => [
            'driver' => 'sync',
        ],

        'database' => [
            'driver' => 'database',
            'table' => 'jobs',
            'queue' => 'default',
            'retry_after' => 90,
        ],

        'beanstalkd' => [
            'driver' => 'beanstalkd',
            'host' => 'localhost',
            'queue' => 'default',
            'retry_after' => 90,
        ],

        'sqs' => [
            'driver' => 'sqs',
            'key' => 'your-public-key',
            'secret' => 'your-secret-key',
            'prefix' => 'https://sqs.us-east-1.amazonaws.com/your-account-id',
            'queue' => 'your-queue-name',
            'region' => 'us-east-1',
        ],

        'redis' => [
            'driver' => 'redis',
            'connection' => 'default',
            'queue' => 'default',
            'retry_after' => 90,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Failed Queue Jobs
    |--------------------------------------------------------------------------
    |
    | These options configure the behavior of failed queue job logging so you
    | can control which database and table are used to store the jobs that
    | have failed. You may change them to any database / table you wish.
    |
    */

    'failed' => [
        'database' => env('DB_CONNECTION', 'mysql'),
        'table' => 'failed_jobs',
    ],
];
