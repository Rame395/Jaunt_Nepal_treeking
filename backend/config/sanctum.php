<?php

return [
    // The React app sends a Bearer token, so no stateful (cookie) domains are needed.
    'stateful' => [],

    'guard' => ['web'],

    // Tokens expire after 30 days (in minutes). Set to null for no expiry.
    'expiration' => 60 * 24 * 30,

    'token_prefix' => env('SANCTUM_TOKEN_PREFIX', ''),

    'middleware' => [
        'authenticate_session' => Laravel\Sanctum\Http\Middleware\AuthenticateSession::class,
        'encrypt_cookies' => Illuminate\Cookie\Middleware\EncryptCookies::class,
        'validate_csrf_token' => Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
    ],
];
