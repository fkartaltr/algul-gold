<?php

return [

    /*
    |--------------------------------------------------------------------------
    | IP allow list (yönetici ön eki)
    |--------------------------------------------------------------------------
    |
    | Virgülle ayrılmış IP veya CIDR (örn. 203.0.113.10,10.0.0.0/8).
    | Boş bırakılırsa tüm adreslerden giriş denemesine izin verilir (yalnızca
    | kimlik doğrulama + hız sınırı + kilit). Üretimde ofis / VPN IP’lerinizi
    | yazmanız şiddetle önerilir.
    |
    */
    'allowed_ips' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('ADMIN_ALLOWED_IPS', ''))
    ))),

    /*
    |--------------------------------------------------------------------------
    | HSTS (HTTPS)
    |--------------------------------------------------------------------------
    |
    | Sıfırdan büyük bir değer verildiğinde ve istek TLS ise yanıta
    | Strict-Transport-Security eklenir. Örnek: 31536000 (1 yıl).
    |
    */
    'hsts_seconds' => (int) env('ADMIN_HSTS_SECONDS', 0),

    /*
    |--------------------------------------------------------------------------
    | Content-Security-Policy (yönetici yanıtları)
    |--------------------------------------------------------------------------
    |
    | ADMIN_ENABLE_CSP=false ile kapatılabilir. Özel politika için ADMIN_CSP
    | tam başlık değerini verin (tek satır). Varsayılan, Blade + Google Fonts
    | ile uyumludur; satır içi betik için script-src 'unsafe-inline' içerir.
    |
    */
    'enable_csp' => filter_var(env('ADMIN_ENABLE_CSP', true), FILTER_VALIDATE_BOOL),

    'content_security_policy' => env('ADMIN_CSP') ?: implode('; ', [
        "default-src 'self'",
        "base-uri 'self'",
        "form-action 'self'",
        "frame-ancestors 'self'",
        "img-src 'self' data:",
        "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com",
        "font-src 'self' https://fonts.gstatic.com data:",
        "script-src 'self' 'unsafe-inline'",
        'upgrade-insecure-requests',
    ]),

];
