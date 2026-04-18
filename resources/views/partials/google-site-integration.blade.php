@php
    $siteVerification = trim((string) config('services.google.site_verification'));
    $measurementId = trim((string) config('services.google.measurement_id'));
    $analyticsEnabled = (bool) config('services.google.analytics_enabled');
@endphp
@if ($siteVerification !== '')
    <meta name="google-site-verification" content="{{ $siteVerification }}">
@endif
@if ($analyticsEnabled && $measurementId !== '')
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $measurementId }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '{{ $measurementId }}');
    </script>
@endif
