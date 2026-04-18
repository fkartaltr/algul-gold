@extends('layouts.blank')

@section('title', 'Yönetici girişi — ALGÜL KUYUMCULUK')

@section('content')
    <div class="auth-screen">
        <div class="auth-card">
            <div class="auth-card__brand">
                <img src="{{ asset('assets/admin-gul-emblem.png') }}" alt="" class="auth-card__emblem" width="56" height="56">
                <div>
                    <div class="auth-card__title">Yönetici girişi</div>
                    <div class="auth-card__subtitle">ALGÜL KUYUMCULUK — güvenli oturum</div>
                </div>
            </div>
            @if ($errors->any())
                <div class="alert alert--error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif
            <form method="post" action="{{ route('admin.login.attempt') }}" class="stack-form">
                @csrf
                <label class="field">
                    <span class="field__label">Kullanıcı adı</span>
                    <input type="text" name="username" value="{{ old('username') }}" required autocomplete="username" autocapitalize="none" spellcheck="false">
                </label>
                <label class="field">
                    <span class="field__label">Şifre</span>
                    <input type="password" name="password" required autocomplete="current-password">
                </label>
                <button type="submit" class="btn-admin-primary btn-admin-block">Giriş yap</button>
            </form>
        </div>
    </div>
@endsection
