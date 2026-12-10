<?php

return [
    'install-button' => false,
    'manifest' => [
        'name' => 'بوابة الموظفين - High Peaks',
        'short_name' => 'High Peaks',
        'background_color' => '#1a1a2e',
        'display' => 'standalone',
        'description' => 'بوابة الموظفين: الحضور، الرواتب، الطلبات، والملف الشخصي',
        'theme_color' => '#6366f1',
        'icons' => [
            [
                'src' => 'pwa/icon-192.png',
                'sizes' => '192x192',
                'type' => 'image/png',
            ],
            [
                'src' => 'pwa/icon-512.png',
                'sizes' => '512x512',
                'type' => 'image/png',
            ],
        ],
    ],
    'debug' => env('APP_DEBUG', false),
    'livewire-app' => false,
];
