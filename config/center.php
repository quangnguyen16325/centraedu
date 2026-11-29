<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Center Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for center-related features
    |
    */

    'upload_max_size' => env('CENTER_UPLOAD_MAX_SIZE', 10240), // KB (10MB default)

    'allowed_upload_mimes' => env('CENTER_ALLOWED_UPLOAD_MIMES', 'pdf,doc,docx,txt,jpg,jpeg,png,zip,rar,pptx'),

    'late_entry_grace_minutes' => max(0, (int)env('CENTER_LATE_ENTRY_GRACE_MINUTES', 5)),
];
