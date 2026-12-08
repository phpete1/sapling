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

    /*
    |--------------------------------------------------------------------------
    | Copyright Notice
    |--------------------------------------------------------------------------
    |
    | Crossway's required notice, shown on every page and in every command
    | that displays ESV text. It lives here, not in a lang file, because
    | Crossway's terms require it exactly as worded and don't allow the ESV
    | to be translated.
    |
    */

    'copyright' => 'Scripture quotations are from the ESV® Bible (The Holy Bible, English Standard Version®), © 2001 by Crossway, a publishing ministry of Good News Publishers. Used by permission. All rights reserved. The ESV text may not be quoted in any publication made available to the public by a Creative Commons license. The ESV may not be translated into any other language. Users may not copy or download more than 500 verses of the ESV Bible or more than one half of any book of the ESV Bible.',

];
