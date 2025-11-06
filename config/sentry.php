<?php

return [
    'dsn' => env('SENTRY_LARAVEL_DSN'),

    'traces_sample_rate' => 0.0,

    'profiles_sample_rate' => 0.0,

    'breadcrumbs' => [
        'sql_queries' => true,
        'sql_bindings' => true,
    ],

    'send_default_pii' => false,
];
