<?php

require_once __DIR__ . '/../app/env.php';

return [
    'name' => 'MotorCare',

    'base_url' => rtrim((string) env('APP_URL', 'http://motorcare.local'), '/'),

    'timezone' => 'Asia/Jakarta',

    'environment' => (string) env('APP_ENV', 'development'),

    'debug' => in_array(strtolower((string) env('APP_DEBUG', env('APP_ENV', 'development') === 'production' ? 'false' : 'true')), ['1', 'true', 'yes'], true),

    // Ambang status "mendekati jadwal"
    'reminder' => [
        'warning_km'   => 500, // sisa km <= nilai ini => mendekati
        'warning_days' => 14,  // sisa hari <= nilai ini => mendekati
        'estimate_min_days' => 14, // rentang data odometer minimal untuk estimasi
    ],
];
