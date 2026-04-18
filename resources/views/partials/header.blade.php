@php
    $isAdmin = auth()->check() && auth()->user()->is_admin;
@endphp
<header class="site-header">
    <div class="container site-header__inner">
        <a href="{{ route('home') }}" class="brand">
            @include('partials.brand-icon')
            <span class="brand__text">ALGÜL KUYUMCULUK</span>
        </a>
        <nav class="site-nav" aria-label="Ana menü">
            <a href="{{ route('about') }}" @class(['is-active' => request()->routeIs('about')])>Hakkımızda</a>
            <a href="{{ route('contact') }}" @class(['is-active' => request()->routeIs('contact')])>İletişim</a>
            <a href="{{ $isAdmin ? route('admin.dashboard') : route('admin.login') }}" @class(['is-active' => request()->routeIs('admin.*')])>Yönetici Paneli</a>
        </nav>
    </div>
</header>
