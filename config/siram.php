<?php

return [
    'api_url'     => rtrim((string) env('SIRAM_API_URL', 'http://localhost:8080/api'), '/'),
    'backend_url' => rtrim((string) env('SIRAM_BACKEND_URL', 'http://localhost:8080'), '/'),
    'api_key'     => (string) env('SIRAM_API_KEY', 'MitraRizkiSecureApiKey2026'),
    'timeout'     => (int) env('SIRAM_API_TIMEOUT', 10),
    'midtrans'    => [
        'client_key'    => env('MIDTRANS_CLIENT_KEY', ''),
        'is_production' => (bool) env('MIDTRANS_IS_PRODUCTION', false),
    ],
];
