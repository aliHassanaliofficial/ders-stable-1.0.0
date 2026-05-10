<?php

return [
    /*
    |--------------------------------------------------------------------------
    | ClinicOS Integration
    |--------------------------------------------------------------------------
    | Optional: Base URL of the ClinicOS instance to pull patient identity data.
    | Leave null to disable the import feature.
    */
    'clinicos_url' => env('CLINICOS_URL', null),

    /*
    |--------------------------------------------------------------------------
    | Attachment Storage
    |--------------------------------------------------------------------------
    */
    'max_upload_mb' => env('DERS_MAX_UPLOAD_MB', 20),

    /*
    |--------------------------------------------------------------------------
    | AI Features (future)
    |--------------------------------------------------------------------------
    */
    'ai_enabled'        => env('DERS_AI_ENABLED', false),
    'ai_model'          => env('DERS_AI_MODEL', 'claude-sonnet-4-20250514'),
];
