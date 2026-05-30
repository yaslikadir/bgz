@extends('layouts.admin')

@section('title', 'Bildirim Ayarları')

@section('content')
<header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
    <div class="container-xl px-4">
        <div class="page-header-content">
            <div class="row align-items-center justify-content-between pt-3">
                <div class="col-auto mb-3">
                    <h1 class="page-header-title">
                        <div class="page-header-icon"><i data-feather="bell"></i></div>
                        Hesap Ayarları - Bildirimler
                    </h1>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="container-xl px-4 mt-4">
    <nav class="nav nav-borders">
        <a class="nav-link {{ request()->routeIs('profile.edit') ? 'active' : '' }} ms-0" href="{{ route('profile.edit') }}">Profil</a>
        <a class="nav-link {{ request()->routeIs('profile.security') ? 'active' : '' }}" href="{{ route('profile.security') }}">Güvenlik</a>
        <a class="nav-link {{ request()->routeIs('profile.notifications') ? 'active' : '' }}" href="{{ route('profile.notifications') }}">Bildirimler</a>
    </nav>
    <hr class="mt-0 mb-4" />

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card card-header-actions mb-4">
                <div class="card-header">
                    E-posta Bildirimleri
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="emailNotificationsAll" checked>
                    </div>
                </div>
                <div class="card-body">
                    <form>
                        <div class="mb-3">
                            <label class="small mb-1" for="emailNotificationAddress">Bildirimlerin gönderileceği adres</label>
                            <input class="form-control" id="emailNotificationAddress" type="email" value="{{ Auth::user()->email }}" disabled />
                        </div>
                        
                        <div class="mb-0">
                            <label class="small mb-2">Hangi durumlarda bildirim almak istersiniz?</label>
                            <div class="form-check mb-2">
                                <input class="form-check-input" id="checkAccountChanges" type="checkbox" checked />
                                <label class="form-check-label" for="checkAccountChanges">Hesap değişiklikleri (Şifre yenileme vb.)</label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" id="checkNewReports" type="checkbox" />
                                <label class="form-check-label" for="checkNewReports">Yeni raporlar hazır olduğunda</label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" id="checkSystemAlerts" type="checkbox" checked />
                                <label class="form-check-label" for="checkSystemAlerts">Kritik sistem uyarıları</label>
                            </div>
                        </div>
                        <hr class="my-4" />
                        <button class="btn btn-primary" type="button">Tercihleri Kaydet</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection