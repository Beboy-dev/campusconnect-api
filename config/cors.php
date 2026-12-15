<?php

return [
    // Which URLs the Flutter web app is allowed to call
    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    // Your Vercel site (set CORS_ALLOWED_ORIGINS on Render, comma-separated)
    'allowed_origins' => array_filter(array_map('trim', explode(',',
        env('CORS_ALLOWED_ORIGINS', '')
    ))),

    // Any campusconnect*.vercel.app address (including Vercel preview links)
    // and local testing with `flutter run -d chrome`
    'allowed_origins_patterns' => [
        '#^https://campusconnect[a-z0-9-]*\.vercel\.app$#',
        '#^http://(localhost|127\.0\.0\.1)(:\d+)?$#',
    ],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,
];
