@extends('layouts.blank')

@section('title', 'Giriş engellendi — ALGÜL KUYUMCULUK')

@section('content')
    <div class="auth-screen">
        <div class="auth-card">
            <div class="auth-card__brand">
                <img src="{{ asset('assets/admin-gul-emblem.png') }}" alt="" class="auth-card__emblem" width="56" height="56">
                <div>
                    <div class="auth-card__title">Giriş geçici olarak engellendi</div>
                    <div class="auth-card__subtitle">Bu IP adresinden art arda çok fazla hatalı deneme yapıldı.</div>
                </div>
            </div>
            <div class="alert alert--error">
                Güvenlik nedeniyle bu ağ adresinden <strong>1 saat</strong> boyunca yönetici paneli girişi kabul edilmiyor.
                Süre dolduktan sonra tekrar deneyebilirsiniz.
            </div>
            <p class="auth-card__fineprint">Yöneticiler: gerekirse sunucuda önbelleği temizleyerek (ör. <code>php artisan cache:clear</code>) test ortamında kilidi sıfırlayabilirsiniz.</p>
            @auth
                @if (auth()->user()->is_admin)
                    <form method="post" action="{{ route('admin.logout') }}" class="stack-form" style="margin-top: 14px;">
                        @csrf
                        <button type="submit" class="btn-admin-secondary btn-admin-block">Oturumu kapat</button>
                    </form>
                @endif
            @endauth
        </div>
    </div>
@endsection
