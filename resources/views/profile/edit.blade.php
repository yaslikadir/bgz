@extends('layouts.admin')

@section('title', 'Profil Ayarları')

@section('content')
<header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
    <div class="container-xl px-4">
        <div class="page-header-content">
            <div class="row align-items-center justify-content-between pt-3">
                <div class="col-auto mb-3">
                    <h1 class="page-header-title">
                        <div class="page-header-icon"><i data-feather="user"></i></div>
                        Hesap Ayarları - Profil Bilgileri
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
        {{-- Şifre değiştirme işlemleri için Güvenlik sekmesine yönlendirme --}}
        <a class="nav-link {{ request()->routeIs('profile.security') ? 'active' : '' }}" href="{{ route('profile.security') }}">Güvenlik (Şifre)</a>
        <a class="nav-link {{ request()->routeIs('profile.notifications') ? 'active' : '' }}" href="{{ route('profile.notifications') }}">Bildirimler</a>
    </nav>
    <hr class="mt-0 mb-4" />

    {{-- FORM BAŞLANGICI --}}
    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <div class="row">
            {{-- SOL KOLON: Görsel Yüklemeler --}}
            <div class="col-xl-4">
                {{-- Profil Resmi Kartı --}}
                <div class="card mb-4 mb-xl-0">
                    <div class="card-header">Profil Resmi</div>
                    <div class="card-body text-center">
                        {{-- Resim Önizleme --}}
                        <img class="img-account-profile rounded-circle mb-2 shadow-sm border" 
                             src="{{ $user->profile_photo_url }}" 
                             alt="{{ $user->name }}" 
                             style="width: 150px; height: 150px; object-fit: cover;" />
                        
                        <div class="small font-italic text-muted mb-4">JPG veya PNG (Max 5 MB)</div>
                        
                        {{-- Yükleme Butonu --}}
                        <label class="btn btn-primary btn-sm shadow-sm" for="profile_photo_input">
                            <i class="me-1" data-feather="upload"></i> Yeni Resim Seç
                        </label>
                        <input id="profile_photo_input" type="file" name="profile_photo" class="d-none" onchange="previewImage(this, '.img-account-profile')">
                    </div>
                </div>

                {{-- İmza / Kaşe Kartı --}}
                <div class="card mb-4 mt-4">
                    <div class="card-header">İmza & Kaşe Dosyası</div>
                    <div class="card-body text-center">
                        <div class="mb-3 border rounded bg-light d-flex align-items-center justify-content-center overflow-hidden" style="height: 100px;">
                            @if($user->signature_stamp)
                                <img src="{{ asset($user->signature_stamp) }}" class="img-fluid signature-preview" style="max-height: 90px;">
                            @else
                                <span class="text-muted small signature-text">İmza Yok</span>
                                <img src="" class="img-fluid signature-preview d-none" style="max-height: 90px;">
                            @endif
                        </div>
                        
                        <label class="btn btn-outline-primary btn-sm w-100" for="signature_input">
                            <i class="me-1" data-feather="file-plus"></i> İmza Yükle / Değiştir
                        </label>
                        <input id="signature_input" type="file" name="signature_stamp" class="d-none" onchange="previewImage(this, '.signature-preview', '.signature-text')">
                        <div class="small text-muted mt-2">Raporlarda kullanılacak imza.</div>
                    </div>
                </div>
            </div>

            {{-- SAĞ KOLON: Hesap Bilgileri --}}
            <div class="col-xl-8">
                <div class="card mb-4">
                    <div class="card-header">Hesap Detayları</div>
                    <div class="card-body">
                        
                        {{-- Kullanıcı Adı (Değiştirilemez) --}}
                        <div class="mb-3">
                            <label class="small mb-1" for="username">Kullanıcı Adı</label>
                            <input class="form-control bg-light" id="username" type="text" value="{{ $user->username }}" readonly disabled />
                            <small class="text-muted">Kullanıcı adı değiştirilemez.</small>
                        </div>

                        {{-- Ad Soyad ve Ünvan --}}
                        <div class="row gx-3 mb-3">
                            <div class="col-md-6">
                                <label class="small mb-1" for="name">Ad Soyad</label>
                                <input class="form-control" id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required />
                            </div>
                            <div class="col-md-6">
                                <label class="small mb-1" for="title">Ünvan</label>
                                {{-- ÜNVAN SADECE OKUNUR YAPILDI --}}
                                <input class="form-control bg-light" id="title" type="text" value="{{ $user->title }}" readonly />
                                <small class="text-muted" style="font-size: 0.7rem;">Ünvan değişikliği için yönetici ile görüşünüz.</small>
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="mb-3">
                            <label class="small mb-1" for="email">E-posta Adresi</label>
                            <input class="form-control" id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required />
                        </div>

                        {{-- Telefon ve Doğum Tarihi --}}
                        <div class="row gx-3 mb-3">
                            <div class="col-md-6">
                                <label class="small mb-1" for="phone">Cep Telefonu</label>
                                <input class="form-control" id="phone" name="mobile_phone" type="tel" value="{{ old('mobile_phone', $user->mobile_phone) }}" placeholder="05XX XXX XX XX" />
                            </div>
                            <div class="col-md-6">
                                <label class="small mb-1" for="birthday">Doğum Tarihi</label>
                                <input class="form-control" id="birthday" type="date" name="birth_date" value="{{ $user->birth_date ? \Carbon\Carbon::parse($user->birth_date)->format('Y-m-d') : '' }}" />
                            </div>
                        </div>

                        <button class="btn btn-primary shadow-sm" type="submit">
                            <i class="me-1" data-feather="save"></i> Değişiklikleri Kaydet
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

{{-- Anlık Önizleme Scripti --}}
<script>
    function previewImage(input, imgSelector, textSelector = null) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                // Resmi bul ve kaynağını değiştir
                const img = document.querySelector(imgSelector);
                if(img) {
                    img.src = e.target.result;
                    img.classList.remove('d-none');
                }
                
                // Eğer "Resim Yok" yazısı varsa onu gizle
                if(textSelector) {
                    const text = document.querySelector(textSelector);
                    if(text) text.classList.add('d-none');
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection