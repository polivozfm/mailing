<?php

return [
    'project_id' => env('FIREBASE_PROJECT_ID'),
    'credentials' => env('FIREBASE_CREDENTIALS'),
    'verify_revoked' => (bool) env('FIREBASE_VERIFY_REVOKED', false),
    'auth_cache_ttl_seconds' => (int) env('FIREBASE_AUTH_CACHE_TTL_SECONDS', 300),
];

