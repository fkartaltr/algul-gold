<?php

return [
    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],
    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],
    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    /*
    | Google Search Console: Search Console → Ayarlar → Sahiplik doğrulama → HTML etiketi
    | içeriğindeki "content" değerini GOOGLE_SITE_VERIFICATION olarak girin.
    |
    | Google Analytics 4: Yönetim → Veri akışları → Web → Ölçüm Kimliği (G-...)
    */
    'google' => [
        'site_verification' => env('GOOGLE_SITE_VERIFICATION'),
        'measurement_id' => env('GOOGLE_ANALYTICS_MEASUREMENT_ID'),
        'analytics_enabled' => filter_var(
            env('GOOGLE_ANALYTICS_ENABLED', true),
            FILTER_VALIDATE_BOOLEAN
        ),
    ],
];
