<?php

// FarazSMS · IranPayamak (فراز اس ام اس · ایران پیامک) — https://farazsms.com

return [

    /*
    |--------------------------------------------------------------------------
    | API Key
    |--------------------------------------------------------------------------
    |
    | Your FarazSMS · IranPayamak API key. Grab it from your panel at
    | https://farazsms.com or https://iranpayamak.com and place it in your
    | .env file as FARAZSMS_API_KEY.
    |
    */

    'api_key' => env('FARAZSMS_API_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Base URL
    |--------------------------------------------------------------------------
    |
    | The API endpoint the client talks to. You normally never need to change
    | this; it is provided for testing and on-premise deployments.
    |
    */

    'base_url' => env('FARAZSMS_BASE_URL', 'https://api.iranpayamak.com'),

    /*
    |--------------------------------------------------------------------------
    | Default Line Number
    |--------------------------------------------------------------------------
    |
    | The sender line used when one is not explicitly provided to a send call.
    |
    */

    'line_number' => env('FARAZSMS_LINE', '90008361'),

];
