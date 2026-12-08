<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | ESV API
    |--------------------------------------------------------------------------
    |
    | Connection settings for the ESV API (https://api.esv.org). The URL and
    | key come from .env. The key is secret and never lives in the repo.
    |
    */

    'url' => env('ESV_URL', 'https://api.esv.org/v3'),

    'key' => env('ESV_KEY'),

    'timeout' => 10,

    'retries' => 3,

];
