<?php

return [
    /*
    |--------------------------------------------------------------------------
    | IssueBadge API Key
    |--------------------------------------------------------------------------
    |
    | This is your IssueBadge API key which you can obtain from your
    | IssueBadge dashboard at https://app.issuebadge.com
    |
    */
    'api_key' => env('ISSUEBADGE_API_KEY', ''),

    /*
    |--------------------------------------------------------------------------
    | IssueBadge API Base URL
    |--------------------------------------------------------------------------
    |
    | The base URL for the IssueBadge API. You generally don't need to change
    | this unless you're using a custom or development environment.
    |
    */
    'base_url' => env('ISSUEBADGE_BASE_URL', 'https://app.issuebadge.com/api/v1'),

    /*
    |--------------------------------------------------------------------------
    | HTTP Request Timeout
    |--------------------------------------------------------------------------
    |
    | The timeout for HTTP requests to the IssueBadge API in seconds.
    |
    */
    'timeout' => env('ISSUEBADGE_TIMEOUT', 30),
];