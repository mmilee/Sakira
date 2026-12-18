<?php

return [
    'base_url' => env('SAKIRA_RECOVERY_URL', env('APP_URL', 'http://127.0.0.1:8000')),
    // Hanya untuk pengujian pada localhost/laptop pengelola.
    'allow_local_http' => env('SAKIRA_RECOVERY_ALLOW_LOCAL_HTTP', false),
];
