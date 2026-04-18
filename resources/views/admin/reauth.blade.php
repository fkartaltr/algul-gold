@extends('layouts.blank')

@section('title', 'Şifre doğrulama — ALGÜL KUYUMCULUK')

@section('content')
    <div class="auth-screen">
        <div class="auth-card">
            <div class="auth-card__brand">
                <img src="{{ asset('assets/admin-gul-emblem.png') }}" alt="" class="auth-card__emblem" width="56" height="56">
                <div>
                    <div class="auth-card__title">Şifre doğrulama</div>
                    <div class="auth-card__subtitle">Paneli görüntülemek için hesap şifrenizi girin.</div>
                </div>
            </div>
            @if (session('status'))
                <div class="alert alert--success">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert--error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif
            <p class="auth-card__hint">Hesap: <strong>{{ $user->email }}</strong></p>
            <form method="post" action="{{ route('admin.reauth.attempt') }}" class="stack-form">
                @csrf
                <label class="field">
                    <span class="field__label">Şifre</span>
                    <input type="password" name="password" required autocomplete="current-password" autofocus>
                </label>
                <button type="submit" class="btn-admin-primary btn-admin-block">Devam et</button>
            </form>
        </div>
    </div>
@endsection
