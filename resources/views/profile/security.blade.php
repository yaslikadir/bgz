@extends('layouts.admin')

@section('title', 'Güvenlik Ayarları')

@section('content')
<header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
    <div class="container-xl px-4">
        <div class="page-header-content">
            <div class="row align-items-center justify-content-between pt-3">
                <div class="col-auto mb-3">
                    <h1 class="page-header-title">
                        <div class="page-header-icon"><i data-feather="lock"></i></div>
                        Hesap Ayarları - Güvenlik
                    </h1>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="container-xl px-4 mt-4">
    {{-- ÜST SEKME MENÜSÜ --}}
    <nav class="nav nav-borders">
        <a class="nav-link {{ request()->routeIs('profile.edit') ? 'active' : '' }} ms-0" href="{{ route('profile.edit') }}">Profil</a>
        <a class="nav-link {{ request()->routeIs('profile.security') ? 'active' : '' }}" href="{{ route('profile.security') }}">Güvenlik (Şifre)</a>
        <a class="nav-link {{ request()->routeIs('profile.notifications') ? 'active' : '' }}" href="{{ route('profile.notifications') }}">Bildirimler</a>
    </nav>
    <hr class="mt-0 mb-4" />

    <div class="row">
        <div class="col-lg-8">
            {{-- Şifre Değiştirme Kartı --}}
            <div class="card mb-4">
                <div class="card-header">Şifre Değiştir</div>
                <div class="card-body">
                    <form method="post" action="{{ route('password.update') }}">
                        @csrf
                        @method('put')

                        <div class="mb-3">
                            <label class="small mb-1" for="current_password">Mevcut Şifre</label>
                            <input class="form-control" id="current_password" name="current_password" type="password" placeholder="Mevcut şifrenizi girin" required>
                            @if($errors->updatePassword->has('current_password'))
                                <div class="text-danger small mt-1">{{ $errors->updatePassword->first('current_password') }}</div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label class="small mb-1" for="password">Yeni Şifre</label>
                            <input class="form-control" id="password" name="password" type="password" placeholder="Yeni şifre oluşturun" required>
                            @if($errors->updatePassword->has('password'))
                                <div class="text-danger small mt-1">{{ $errors->updatePassword->first('password') }}</div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label class="small mb-1" for="password_confirmation">Yeni Şifre Tekrar</label>
                            <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" placeholder="Yeni şifreyi onaylayın" required>
                            @if($errors->updatePassword->has('password_confirmation'))
                                <div class="text-danger small mt-1">{{ $errors->updatePassword->first('password_confirmation') }}</div>
                            @endif
                        </div>

                        <button class="btn btn-primary" type="submit">Şifreyi Güncelle</button>
                    </form>
                </div>
            </div>
        </div>
        
        {{-- Sağ Kolon: Bilgilendirme --}}
        <div class="col-lg-4">
             <div class="card mb-4 bg-light border-0 shadow-none">
                <div class="card-body">
                    <h5 class="card-title text-primary h6"><i data-feather="shield" class="me-2"></i>Güvenlik İpuçları</h5>
                    <p class="card-text small text-muted mb-0">
                        Şifrenizi belirlerken en az 8 karakter, büyük/küçük harf ve rakam kullanmaya özen gösteriniz. Güvenliğiniz için şifrenizi kimseyle paylaşmayınız.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection