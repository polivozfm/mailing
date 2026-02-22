<?php

return [
    'firestore_collection' => env('FIRESTORE_USERS_COLLECTION', 'users'),
    'per_page' => (int) env('CLIENTS_PER_PAGE', 25),
    'export_chunk' => (int) env('CLIENTS_EXPORT_CHUNK', 500),
    'export_max' => (int) env('CLIENTS_EXPORT_MAX', 50000), // evita timeouts/memoria
];
