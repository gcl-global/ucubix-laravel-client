<?php

return [

    /*
    |--------------------------------------------------------------------------
    | UCubix API Key
    |--------------------------------------------------------------------------
    |
    | Your UCubix API key used for authenticating requests.
    |
    */
    'api_key' => env('UCUBIX_API_KEY', ''),

    /*
    |--------------------------------------------------------------------------
    | UCubix API Base URL
    |--------------------------------------------------------------------------
    |
    | The base URL of the UCubix API.
    |
    */
    'base_url' => env('UCUBIX_BASE_URL', 'https://ucubix.com/api/v1/'),

    /*
    |--------------------------------------------------------------------------
    | Max Retry on Rate Limit
    |--------------------------------------------------------------------------
    |
    | Maximum number of retries when a 429 rate limit response is received.
    |
    */
    'max_retry_on_rate_limit' => env('UCUBIX_MAX_RETRY', 3),

    /*
    |--------------------------------------------------------------------------
    | Requests Per Minute
    |--------------------------------------------------------------------------
    |
    | Client-side sliding window throttle. Set to 0 to disable.
    |
    */
    'requests_per_minute' => env('UCUBIX_REQUESTS_PER_MINUTE'),

    /*
    |--------------------------------------------------------------------------
    | Max Rate Limit Wait
    |--------------------------------------------------------------------------
    |
    | Max total seconds a request may wait (client-side throttle + 429
    | Retry-After sleeps). If the next wait would exceed it, a
    | RateLimitException is thrown immediately. Set to null for no cap.
    |
    */
    'max_rate_limit_wait' => env('UCUBIX_MAX_RATE_LIMIT_WAIT', 20),

];
