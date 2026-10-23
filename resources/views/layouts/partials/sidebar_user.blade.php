<style>
/* ═══════════════════════════════════════════════════════════════
   KULLANICI SIDENAV - PROFESYONEL & CREATIVE TASARIM
═══════════════════════════════════════════════════════════════ */
/* Karanlık Modda Üst Bar Düzeltmeleri */
body.dark-mode .topnav {
    background-color: #1e293b !important; /* Lacivert-Siyah tonu */
    border-bottom: 1px solid #334155 !important;
}

body.dark-mode .topnav .btn-transparent-dark, 
body.dark-mode .topnav .nav-link, 
body.dark-mode .topnav .navbar-brand,
body.dark-mode .topnav .text-muted {
    color: #f1f5f9 !important; /* Yazıları ve ikonları beyaza yakın yap */
}

body.dark-mode .topnav #sidebarToggle {
    color: #f1f5f9 !important;
}

/* ═══════════════════════════════════════════════════════════════
   DARK MODE - SIDENAV ADAPTASYONU
═══════════════════════════════════════════════════════════════ */

body.dark-mode .sidenav {
    background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%) !important;
    border-right: 1px solid rgba(255,255,255,0.05);
}

/* Sidebar Başlıkları */
body.dark-mode .sidenav-menu-heading {
    color: rgba(255,255,255,0.4) !important;
}

body.dark-mode .sidenav-menu-heading::before {
    background: linear-gradient(90deg, rgba(255,255,255,0.1) 0%, transparent 100%);
}

/* Menü Linkleri */
body.dark-mode .sidenav .nav-link {
    color: #cbd5e1 !important; /* Açık gri yazı */
}

body.dark-mode .sidenav .nav-link:hover {
    color: #fff !important;
    background: rgba(102, 126, 234, 0.15) !important;
}

body.dark-mode .sidenav .nav-link.active {
    color: #818cf8 !important; /* İndigo tonu */
    background: linear-gradient(90deg, rgba(102, 126, 234, 0.2) 0%, transparent 100%) !important;
}

/* Alt Menü (Nested) Alanı */
body.dark-mode .sidenav-menu-nested {
    background: rgba(0,0,0,0.2);
    border-left: 2px solid rgba(102, 126, 234, 0.3);
}

body.dark-mode .sidenav-menu-nested .nav-link {
    color: #94a3b8 !important;
}

/* Profil Kartı Karanlık Modda Çok Parlarsa Hafifletelim */
body.dark-mode .sidenav .profile-card {
    background: linear-gradient(135deg, #312e81 0%, #4c1d95 100%);
}

/* Profil Resmi Stilleri */
.sidenav .profile-image-wrapper {
    width: 50px;
    height: 50px;
    flex-shrink: 0;
}

.sidenav .profile-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border: 2px solid rgba(255,255,255,0.3);
    box-shadow: 0 0 10px rgba(0,0,0,0.2);
}

.profile-image-trigger {
    display: block;
    width: 100%;
    height: 100%;
    border-radius: 50%;
    cursor: zoom-in;
}

.profile-photo-overlay[hidden] { display: none !important; }

.profile-photo-overlay {
    position: fixed;
    inset: 0;
    z-index: 20000;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 64px 24px 76px;
    background: rgba(8, 12, 20, 0.88);
    opacity: 0;
    transition: opacity 180ms ease;
}

.profile-photo-overlay.is-open { opacity: 1; }

.profile-photo-dialog {
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    max-width: min(92vw, 1100px);
    max-height: 100%;
}

.profile-photo-large {
    display: block;
    width: auto;
    height: auto;
    max-width: min(88vw, 1000px);
    max-height: 78vh;
    object-fit: contain;
    border: 4px solid rgba(255,255,255,0.95);
    border-radius: 12px;
    background: #fff;
    box-shadow: 0 24px 80px rgba(0,0,0,0.55);
}

.profile-photo-close {
    position: fixed;
    top: 20px;
    right: 24px;
    z-index: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 44px;
    min-height: 44px;
    padding: 8px 14px;
    color: #fff;
    font-size: 1.5rem;
    line-height: 1;
    background: rgba(255,255,255,0.16);
    border: 1px solid rgba(255,255,255,0.45);
    border-radius: 999px;
    cursor: pointer;
}

.profile-photo-close:hover,
.profile-photo-close:focus-visible {
    color: #111827;
    background: #fff;
}

.profile-photo-close-bottom {
    position: static;
    min-height: 40px;
    margin-top: 16px;
    font-size: 0.95rem;
}

body.profile-photo-open { overflow: hidden; }

@media (max-width: 575.98px) {
    .profile-photo-overlay { padding: 64px 12px 72px; }
    .profile-photo-large { max-width: 94vw; max-height: 76vh; }
    .profile-photo-close { top: 12px; right: 12px; }
}

/* Sabit Sidebar */
.sidenav {
    position: fixed !important;
    top: 0;
    left: 0;
    height: 100vh;
    width: 225px;
    z-index: 1038;
    display: flex;
    flex-direction: column;
    background: linear-gradient(180deg, #f8f9fc 0%, #eef1f6 100%);
    border-right: 1px solid rgba(0,0,0,0.08);
    transition: transform 0.3s ease-in-out;
}

#layoutSidenav_content {
    margin-left: 225px;
    width: calc(100% - 225px);
    transition: margin 0.3s ease-in-out, width 0.3s ease-in-out;
}

.sb-topnav {
    padding-left: 225px;
    transition: padding-left 0.3s ease-in-out;
}

/* Sidebar kapalıyken */
body.sb-sidenav-toggled #layoutSidenav_nav {
    transform: translateX(-225px);
}

body.sb-sidenav-toggled #layoutSidenav_content {
    margin-left: 0;
    width: 100%;
}

body.sb-sidenav-toggled .sb-topnav {
    padding-left: 0;
}

/* Profil Kartı - Modern Gradient */
.sidenav .profile-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 0;
    padding: 1.25rem;
    margin: 0;
    position: relative;
    overflow: hidden;
}

.sidenav .profile-card::before {
    content: "";
    position: absolute;
    top: -50%;
    right: -50%;
    width: 100%;
    height: 100%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
    pointer-events: none;
}

.sidenav .profile-card .user-name {
    font-weight: 600;
    font-size: 0.95rem;
    color: #fff;
    text-shadow: 0 1px 2px rgba(0,0,0,0.2);
}

.sidenav .profile-card .user-role {
    font-size: 0.65rem;
    color: rgba(255,255,255,0.75);
    text-transform: uppercase;
    letter-spacing: 1px;
    background: rgba(0,0,0,0.2);
    padding: 2px 8px;
    border-radius: 10px;
    display: inline-block;
    margin-top: 4px;
}

.sidenav .profile-card .welcome-text {
    font-size: 0.7rem;
    color: rgba(255,255,255,0.9);
    font-weight: 500;
}

/* Menü Scroll Alanı */
.sidenav-menu {
    flex: 1;
    overflow-y: auto;
    overflow-x: hidden;
    padding-bottom: 1rem;
}

.sidenav-menu::-webkit-scrollbar {
    width: 4px;
}

.sidenav-menu::-webkit-scrollbar-track {
    background: transparent;
}

.sidenav-menu::-webkit-scrollbar-thumb {
    background: rgba(0,0,0,0.12);
    border-radius: 4px;
}

.sidenav-menu::-webkit-scrollbar-thumb:hover {
    background: rgba(0,0,0,0.2);
}

/* Menü Başlıkları (Bölüm Ayırıcılar) */
.sidenav-menu-heading {
    font-size: 0.65rem !important;
    font-weight: 700 !important;
    letter-spacing: 1.5px !important;
    text-transform: uppercase !important;
    color: rgba(0,0,0,0.4) !important;
    padding: 1.25rem 1rem 0.5rem 1rem !important;
    margin-top: 0.5rem;
    position: relative;
}

.sidenav-menu-heading::before {
    content: "";
    position: absolute;
    left: 1rem;
    right: 1rem;
    top: 0.5rem;
    height: 1px;
    background: linear-gradient(90deg, rgba(0,0,0,0.08) 0%, transparent 100%);
}

/* Ana Menü Linkleri */
.sidenav .nav-link {
    color: #4a5568 !important;
    padding: 0.75rem 1rem !important;
    font-size: 0.8rem !important;
    font-weight: 500 !important;
    letter-spacing: 0.3px;
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
    border-left: 3px solid transparent;
    margin: 2px 0;
    position: relative;
}

.sidenav .nav-link:hover {
    color: #1a202c !important;
    background: rgba(102, 126, 234, 0.08) !important;
    border-left-color: rgba(102, 126, 234, 0.5);
}

.sidenav .nav-link.active {
    color: #667eea !important;
    background: linear-gradient(90deg, rgba(102, 126, 234, 0.12) 0%, transparent 100%) !important;
    border-left-color: #667eea !important;
}

.sidenav .nav-link-icon.icon-inventory { background: rgba(245, 158, 11, 0.15); color: #f59e0b !important; }

/* İkon Stilleri */
.sidenav .nav-link-icon {
    width: 32px;
    height: 32px;
    min-width: 32px;
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    margin-right: 0.75rem !important;
    transition: all 0.25s ease;
    font-size: 0.9rem;
    flex-shrink: 0;
}

.sidenav .nav-link-icon svg,
.sidenav .nav-link-icon i {
    width: 16px !important;
    height: 16px !important;
    display: block;
}

/* Renk Kodlu İkonlar - Her Modül İçin */
.sidenav .nav-link-icon.icon-home { background: rgba(99, 102, 241, 0.15); color: #818cf8 !important; }
.sidenav .nav-link-icon.icon-customer { background: rgba(16, 185, 129, 0.15); color: #34d399 !important; }
.sidenav .nav-link-icon.icon-activity { background: rgba(14, 165, 233, 0.15); color: #38bdf8 !important; }
.sidenav .nav-link-icon.icon-request { background: rgba(245, 158, 11, 0.15); color: #fbbf24 !important; }
.sidenav .nav-link-icon.icon-offer { background: rgba(99, 102, 241, 0.15); color: #818cf8 !important; }
.sidenav .nav-link-icon.icon-sample { background: rgba(239, 68, 68, 0.15); color: #f87171 !important; }
.sidenav .nav-link-icon.icon-planning { background: rgba(168, 85, 247, 0.15); color: #c084fc !important; }
.sidenav .nav-link-icon.icon-analysis { background: rgba(34, 197, 94, 0.15); color: #4ade80 !important; }
.sidenav .nav-link-icon.icon-device { background: rgba(107, 114, 128, 0.15); color: #9ca3af !important; }
.sidenav .nav-link-icon.icon-report { background: rgba(59, 130, 246, 0.15); color: #60a5fa !important; }

.sidenav .nav-link:hover .nav-link-icon {
    transform: scale(1.05);
}

/* Collapse Ok İkonu */
.sidenav-collapse-arrow {
    margin-left: auto;
    transition: transform 0.3s ease;
}

.sidenav .nav-link:not(.collapsed) .sidenav-collapse-arrow {
    transform: rotate(180deg);
}

/* Alt Menü (Nested) Stilleri */
.sidenav-menu-nested {
    background: rgba(102, 126, 234, 0.04);
    border-left: 2px solid rgba(102, 126, 234, 0.15);
    margin-left: 1.5rem;
    padding: 0.5rem 0;
    border-radius: 0 0 0 8px;
}

.sidenav-menu-nested .nav-link {
    padding: 0.5rem 1rem 0.5rem 0.75rem !important;
    font-size: 0.75rem !important;
    font-weight: 400 !important;
    color: #64748b !important;
    border-left: none !important;
}

.sidenav-menu-nested .nav-link:hover {
    color: #1a202c !important;
    background: rgba(102, 126, 234, 0.06) !important;
    padding-left: 1rem !important;
}

.sidenav-menu-nested .nav-link.active {
    color: #667eea !important;
    background: transparent !important;
}

/* Alt Menü Nokta İkonları */
.sidenav-menu-nested .nav-link .dot-icon {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    display: inline-block;
    margin-right: 0.75rem;
    transition: all 0.2s ease;
}

.sidenav-menu-nested .nav-link:hover .dot-icon {
    transform: scale(1.3);
    box-shadow: 0 0 8px currentColor;
}

/* Rozet (Badge) Stili */
.badge-notification {
    background-color: #ef4444;
    color: white;
    font-size: 0.65rem;
    font-weight: 700;
    padding: 2px 6px;
    border-radius: 10px;
    margin-left: auto;
    box-shadow: 0 0 5px rgba(239, 68, 68, 0.4);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 18px;
}

/* Mobil Responsive Düzeltmeleri (SB Admin Pro ile uyumlu) */
@media (max-width: 991.98px) {
    .sidenav {
        transform: translateX(-225px); /* Varsayılan olarak gizli */
        z-index: 1041; /* Overlay'den daha üstte olması için */
    }

    body.sb-sidenav-toggled .sidenav {
        transform: translateX(0); /* Açıldığında görünür */
    }

    #layoutSidenav_content {
        margin-left: 0;
        width: 100%;
    }

    .sb-topnav {
        padding-left: 0;
    }

    /* Overlay (arka plan karartması) */
    body.sb-sidenav-toggled::after {
        content: "";
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background: rgba(0,0,0,0.5);
        z-index: 1030; /* Sidebar'ın altında kalması için */
        display: block;
    }
}
</style>

@php
    $user = auth()->user();
    $isAdmin = $user->isAdmin();

    /**
     * BEKLEYEN TEKLİF (İŞ DOSYASI) SAYISINI HESAPLA
     * Görseldeki tabloda kaç farklı Teklif No varsa o sayıyı sidebar'a yansıtır.
     */
    $pendingOfferCount = \App\Models\Offer::whereHas('samples', function($q) {
        $q->whereIn('global_status', ['Laboratuvara Alındı', 'Ön İşlem Bekliyor', 'Ön İşlemde'])
          ->orWhere(function($subQ) {
              $subQ->where('status', 'Kabul Edildi')->whereNull('lab_accepted_at');
          });
    })->count();
@endphp

<nav class="sidenav shadow-right sidenav-light" id="sidenavAccordion">
    <div class="sidenav-menu">
        
        {{-- PROFIL KARTI --}}
        <div class="profile-card d-flex align-items-center">
            <div class="profile-image-wrapper me-3">
                <button type="button" class="profile-image-trigger border-0 bg-transparent p-0" id="openProfilePhoto" aria-label="Profil fotoğrafını büyüt">
                    <img class="profile-image rounded-circle" src="{{ Auth::user()->profile_photo ? asset(Auth::user()->profile_photo) : asset('assets/img/illustrations/profiles/profile-1.png') }}" alt="Profil Resmi" />
                </button>
            </div>
            <div class="d-flex flex-column">
                <span class="welcome-text">Hoşgeldin</span>
                <span class="user-name">{{ $user->name }}</span>
                <span class="user-role">{{ $user->activeRole?->name ?? 'Kullanıcı' }}</span>
            </div>
        </div>

        <div class="nav accordion" id="accordionUserSidenav">
            
            {{-- ANA SAYFA (Herkes Görür) --}}
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <div class="nav-link-icon icon-home"><i data-feather="home"></i></div>
                Ana Sayfa
            </a>

            {{-- =================================================== --}}
            {{-- 1. BÖLÜM: CRM & SATIŞ YÖNETİMİ                      --}}
            {{-- =================================================== --}}
            @if($isAdmin || $user->hasModuleAccess('customers') || $user->hasModuleAccess('requests') || $user->hasModuleAccess('offers') || $user->hasModuleAccess('contacts') || $user->hasModuleAccess('activities'))
            <div class="sidenav-menu-heading small text-muted">Müşteri İlişkileri</div>

                {{-- MÜŞTERİLER --}}
                @if($isAdmin || $user->hasModuleAccess('customers') || $user->hasModuleAccess('contacts') || $user->hasModuleAccess('activities'))
                <a class="nav-link {{ request()->is('admin/customers*') || request()->is('admin/contacts*') ? 'active' : '' }} {{ request()->is('admin/customers*') || request()->is('admin/contacts*') ? '' : 'collapsed' }}" 
                   href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseMusteri">
                    <div class="nav-link-icon icon-customer"><i data-feather="users"></i></div>
                    Müşteri Yönetimi
                    <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse {{ request()->is('admin/customers*') || request()->is('admin/contacts*') ? 'show' : '' }}" id="collapseMusteri" data-bs-parent="#accordionUserSidenav">
                    <nav class="sidenav-menu-nested nav">
                        @if($isAdmin || $user->hasModuleAccess('customers'))
                        <a class="nav-link" href="{{ route('admin.customers.index') }}"><span class="dot-icon" style="background: #34d399;"></span>Müşteriler</a>
                        @endif
                        @if($isAdmin || $user->hasModuleAccess('contacts'))
                        <a class="nav-link" href="{{ route('admin.contacts.index') }}"><span class="dot-icon" style="background: #34d399;"></span>Kontaklar</a>
                        @endif
                        @if($isAdmin || $user->hasModuleAccess('activities'))
                        <a class="nav-link" href="{{ route('admin.activities.index') }}"><span class="dot-icon" style="background: #38bdf8;"></span>Görüşme Kayıtları</a>
                        @endif
                    </nav>
                </div>
                @endif

                {{-- SATIŞ SÜRECİ --}}
                @if($isAdmin || $user->hasModuleAccess('requests') || $user->hasModuleAccess('offers') || $user->hasModuleAccess('offer_templates'))
                <a class="nav-link {{ request()->is('admin/requests*') || request()->is('admin/offers*') ? 'active' : '' }} {{ request()->is('admin/requests*') || request()->is('admin/offers*') ? '' : 'collapsed' }}" 
                   href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseSatis">
                    <div class="nav-link-icon icon-offer"><i data-feather="briefcase"></i></div>
                    Satış Yönetimi
                    <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse {{ request()->is('admin/requests*') || request()->is('admin/offers*') ? 'show' : '' }}" id="collapseSatis" data-bs-parent="#accordionUserSidenav">
                    <nav class="sidenav-menu-nested nav">
                        @if($isAdmin || $user->hasModuleAccess('requests'))
                        <a class="nav-link" href="{{ route('admin.requests.index') }}"><span class="dot-icon" style="background: #fbbf24;"></span>Müşteri Talepleri</a>
                        @endif
                        @if($isAdmin || $user->hasModuleAccess('offers'))
                        <a class="nav-link" href="{{ route('admin.offers.index') }}"><span class="dot-icon" style="background: #818cf8;"></span>Teklifler</a>
                        @endif
                        @if($isAdmin || $user->hasModuleAccess('offer_templates'))
                        <a class="nav-link" href="{{ route('admin.offer-templates.index') }}"><span class="dot-icon" style="background: #64748b;"></span>Teklif Şablonları</a>
                        @endif
                    </nav>
                </div>
                @endif
            @endif


             {{-- =================================================== --}}
            {{-- 2. BÖLÜM: LABORATUVAR & NUMUNE (LIMS)               --}}
            {{-- =================================================== --}}
            @if($isAdmin || $user->hasModuleAccess('lims') || $user->hasModuleAccess('sample_management') || $user->hasModuleAccess('test_management') || $user->hasModuleAccess('reporting'))
            <div class="sidenav-menu-heading small text-muted">Laboratuvar (LIMS)</div>

                {{-- NUMUNE YÖNETİMİ --}}
                @if($isAdmin || $user->hasModuleAccess('sample_management') || $user->hasModuleAccess('sample_transfers') || $user->hasModuleAccess('storage_locations') || $user->hasModuleAccess('sample_disposals'))
                <a class="nav-link {{ request()->is('admin/samples*') || request()->is('admin/sample-management*') || request()->is('admin/sample-transfers*') || request()->is('admin/sample-disposals*') || request()->is('admin/barcode-tracker*') ? 'active' : '' }} {{ request()->is('admin/samples*') || request()->is('admin/sample-management*') || request()->is('admin/sample-transfers*') || request()->is('admin/sample-disposals*') || request()->is('admin/barcode-tracker*') ? '' : 'collapsed' }}" 
                   href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseNumune">
                    <div class="nav-link-icon icon-sample"><i data-feather="package"></i></div>
                    Numune Yönetimi
                    <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse {{ request()->is('admin/samples*') || request()->is('admin/sample-management*') || request()->is('admin/sample-transfers*') || request()->is('admin/sample-disposals*') || request()->is('admin/barcode-tracker*') ? 'show' : '' }}" id="collapseNumune" data-bs-parent="#accordionUserSidenav">
                    <nav class="sidenav-menu-nested nav">
                        @if($isAdmin || $user->hasModuleAccess('sample_management'))
                        <a class="nav-link {{ request()->is('admin/samples/create') ? 'active' : '' }}" href="{{ route('admin.samples.create') }}"><span class="dot-icon" style="background: #f87171;"></span>Barkod Oluştur</a>
                        <a class="nav-link {{ request()->is('admin/sample-management*') ? 'active' : '' }}" href="{{ route('admin.sample-management.index') }}"><span class="dot-icon" style="background: #f87171;"></span>Kabul & Takip</a>
                        
                        {{-- YENİ EKLENEN: BARKOD KONTROL MASASI --}}
                        <a class="nav-link {{ request()->is('admin/barcode-tracker*') ? 'active' : '' }}" href="{{ route('admin.barcode-tracker.index') }}">
                            <span class="dot-icon" style="background: #3b82f6;"></span>BKM
                        </a>
                        @endif

                        @if($isAdmin || $user->hasModuleAccess('sample_transfers'))
                        <a class="nav-link {{ request()->is('admin/sample-transfers*') ? 'active' : '' }}" href="{{ route('admin.sample-transfers.index') }}"><span class="dot-icon" style="background: #f87171;"></span>Transfer & Lojistik</a>
                        @endif
                        @if($isAdmin || $user->hasModuleAccess('sample_disposals'))
                        <a class="nav-link {{ request()->is('admin/sample-disposals*') ? 'active' : '' }}" href="{{ route('admin.sample-disposals.index') }}"><span class="dot-icon" style="background: #dc2626;"></span>Numune İmha</a>
                        @endif
                        @if($isAdmin || $user->hasModuleAccess('storage_locations'))
                        <a class="nav-link {{ request()->is('admin/storage-locations*') ? 'active' : '' }}" href="{{ route('admin.storage-locations.index') }}"><span class="dot-icon" style="background: #9ca3af;"></span>Depo Tanımları</a>
                        @endif
                    </nav>
                </div>
                @endif

                {{-- ANALİZ & RAPORLAMA --}}
                @if($isAdmin || $user->hasModuleAccess('test_management') || $user->hasModuleAccess('reporting') || $user->hasModuleAccess('methods') || $user->hasModuleAccess('sample_preparations') || $user->hasModuleAccess('parameters'))
                <a class="nav-link {{ request()->is('admin/test-management*') || request()->is('admin/methods*') || request()->is('admin/reporting*') || request()->is('admin/sample-preparations*') ? 'active' : '' }} {{ request()->is('admin/test-management*') || request()->is('admin/methods*') || request()->is('admin/reporting*') || request()->is('admin/sample-preparations*') ? '' : 'collapsed' }}" 
                   href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseAnaliz">
                    <div class="nav-link-icon icon-analysis"><i class="fas fa-flask"></i></div>
                    Analiz & Rapor
                    <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse {{ request()->is('admin/test-management*') || request()->is('admin/methods*') || request()->is('admin/reporting*') || request()->is('admin/sample-preparations*') ? 'show' : '' }}" id="collapseAnaliz" data-bs-parent="#accordionUserSidenav">
                    <nav class="sidenav-menu-nested nav">
                        @if($isAdmin || $user->hasModuleAccess('sample_preparations'))
    <a class="nav-link d-flex align-items-center {{ request()->is('admin/sample-preparations/saha-ekipman-hazirlik') ? 'active' : '' }}" href="{{ url('admin/sample-preparations/saha-ekipman-hazirlik') }}">
        <span class="dot-icon" style="background: #f59e0b;"></span>
        Saha Ekipman Hazırlık
    </a>
@endif

                        @if($isAdmin || $user->hasModuleAccess('sample_preparations'))
                        <a class="nav-link d-flex align-items-center {{ request()->is('admin/sample-preparations*') ? 'active' : '' }}" href="{{ route('admin.sample-preparations.index') }}">
                            <span class="dot-icon" style="background: #4ade80;"></span>
                            Ön İşlem & Hazırlık
                            @if($pendingOfferCount > 0)
                                <span class="badge-notification">{{ $pendingOfferCount }}</span>
                            @endif
                        </a>
                        @endif
                        
                        {{-- ANALİZ MODÜLÜ ERİŞİMİ --}}
                        @if($isAdmin || $user->hasModuleAccess('test_management'))
                            @if($user->hasRole('analyst'))
                                {{-- Giriş yapan kullanıcı Analist (Örn: ID 4) ise bu başlığı görsün --}}
                                <a class="nav-link {{ request()->is('admin/test-management*') ? 'active' : '' }}" href="{{ route('admin.test-management.index') }}">
                                    <span class="dot-icon" style="background: #3b82f6;"></span>Analiz Görevlerim
                                </a>
                            @else
                                {{-- Yönetici veya Admin ise klasik başlığı görsün --}}
                                <a class="nav-link {{ request()->is('admin/test-management*') ? 'active' : '' }}" href="{{ route('admin.test-management.index') }}">
                                    <span class="dot-icon" style="background: #4ade80;"></span>Analiz İş Emirleri
                                </a>
                            @endif
                        @endif

                        @if($isAdmin || $user->hasModuleAccess('reporting'))
                        <a class="nav-link {{ request()->is('admin/reporting*') ? 'active' : '' }}" href="{{ route('admin.reporting.index') }}"><span class="dot-icon" style="background: #16a34a;"></span>Raporlama & Onay</a>
                        @endif
                        @if($isAdmin || $user->hasModuleAccess('methods'))
                        <a class="nav-link {{ request()->is('admin/methods*') ? 'active' : '' }}" href="{{ route('admin.methods.index') }}"><span class="dot-icon" style="background: #86efac;"></span>Metot Yönetimi</a>
                        @endif
                        @if($isAdmin || $user->hasModuleAccess('parameters'))
                        <a class="nav-link {{ request()->is('admin/scope-parameters*') ? 'active' : '' }}" href="{{ route('admin.scope-parameters.index') }}"><span class="dot-icon" style="background: #86efac;"></span>Parametreler</a>
                        @endif
                    </nav>
                </div>
                @endif
            @endif

            

            {{-- =================================================== --}}
            {{-- 3. BÖLÜM: PLANLAMA & SAHA OPERASYON                 --}}
            {{-- =================================================== --}}
            @if($isAdmin || $user->hasModuleAccess('planning') || $user->hasModuleAccess('tasks'))
            <div class="sidenav-menu-heading small text-muted">Planlama & Saha Operasyon</div>

            <a class="nav-link {{ request()->is('admin/planning*') || request()->is('admin/tasks*') ? 'active' : '' }} {{ request()->is('admin/planning*') || request()->is('admin/tasks*') ? '' : 'collapsed' }}" 
               href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapsePlanlama">
                <div class="nav-link-icon icon-planning"><i data-feather="trello"></i></div>
                İş Planlama
                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
            </a>
            <div class="collapse {{ request()->is('admin/planning*') || request()->is('admin/tasks*') ? 'show' : '' }}" id="collapsePlanlama" data-bs-parent="#accordionUserSidenav">
                <nav class="sidenav-menu-nested nav">
                    @if($isAdmin || $user->hasModuleAccess('planning'))
                    <a class="nav-link" href="{{ route('admin.planning.index') }}"><span class="dot-icon" style="background: #c084fc;"></span>Ölçüm Planlama</a>
                    @endif
                    @if($isAdmin || $user->hasModuleAccess('tasks'))
                    <a class="nav-link" href="{{ route('admin.tasks.index') }}"><span class="dot-icon" style="background: #c084fc;"></span>Görev Yönetimi</a>
                    @endif
                </nav>
            </div>
            @endif


            {{-- =================================================== --}}
            {{-- 4. BÖLÜM: ENVANTER & KAYNAKLAR                      --}}
            {{-- =================================================== --}}
            @if($isAdmin || $user->hasModuleAccess('materials') || $user->hasModuleAccess('devices'))
            <div class="sidenav-menu-heading small text-muted">Kaynak Yönetimi</div>
            <a class="nav-link {{ request()->is('admin/materials*') || request()->is('admin/devices*') ? 'active' : '' }} {{ request()->is('admin/materials*') || request()->is('admin/devices*') ? '' : 'collapsed' }}" 
               href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseStok">
                <div class="nav-link-icon icon-inventory"><i data-feather="box"></i></div>
                Stok & Cihaz
                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
            </a>
            <div class="collapse {{ request()->is('admin/materials*') || request()->is('admin/devices*') ? 'show' : '' }}" id="collapseStok" data-bs-parent="#accordionUserSidenav">
                <nav class="sidenav-menu-nested nav">
                    @if($isAdmin || $user->hasModuleAccess('materials'))
                    <a class="nav-link" href="{{ route('admin.materials.index') }}"><span class="dot-icon" style="background: #f59e0b;"></span>RM / CRM / Kimyasal</a>
                    <a class="nav-link" href="{{ route('admin.materials.movements') }}"><span class="dot-icon" style="background: #f59e0b;"></span>Stok Hareketleri</a>
                    @endif
                    @if($isAdmin || $user->hasModuleAccess('devices'))
                    <a class="nav-link" href="{{ route('admin.devices.index') }}"><span class="dot-icon" style="background: #f59e0b;"></span>Cihazlar & Kalibrasyon</a>
                    @endif
                </nav>
            </div>
            @endif

            
            {{-- =================================================== --}}
            {{-- 5. BÖLÜM: SATIN ALMA & TEDARİK                      --}}
            {{-- =================================================== --}}
            @php
                // Satın Alma (purchase) yetki seviyesini çekiyoruz
                $purPerm = \App\Models\RolePermission::where('role_id', $user->active_role_id)
                    ->whereHas('module', fn($q) => $q->where('module_key', 'purchase'))
                    ->first();
                $purLevel = $purPerm ? (int)$purPerm->view_level : 0;

                // Tedarikçi (suppliers) yetki seviyesini çekiyoruz
                $supPerm = \App\Models\RolePermission::where('role_id', $user->active_role_id)
                    ->whereHas('module', fn($q) => $q->where('module_key', 'suppliers'))
                    ->first();
                $supLevel = $supPerm ? (int)$supPerm->view_level : 0;
            @endphp

            @if($isAdmin || $purLevel > 0 || $supLevel > 0)
            <div class="sidenav-menu-heading small text-muted">Satın Alma & Lojistik</div>

            <a class="nav-link {{ request()->is('admin/purchase*') || request()->is('admin/suppliers*') ? 'active' : '' }} {{ request()->is('admin/purchase*') || request()->is('admin/suppliers*') ? '' : 'collapsed' }}" 
               href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseSatinAlma">
                <div class="nav-link-icon" style="background: rgba(236, 72, 153, 0.15); color: #ec4899;"><i data-feather="shopping-cart"></i></div>
                Satın Alma
                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
            </a>
            <div class="collapse {{ request()->is('admin/purchase*') || request()->is('admin/suppliers*') ? 'show' : '' }}" id="collapseSatinAlma" data-bs-parent="#accordionUserSidenav">
                <nav class="sidenav-menu-nested nav">
                    
                    {{-- TEDARİKÇİLER: Sadece suppliers yetkisi olanlar --}}
                    @if($isAdmin || $supLevel > 0)
                    <a class="nav-link" href="{{ route('admin.suppliers.index') }}"><span class="dot-icon" style="background: #ec4899;"></span>Tedarikçiler</a>
                    @endif

                    {{-- SATIN ALMA TALEPLERİ: Kendi (Level 1) dahil herkes görebilsin --}}
                    @if($isAdmin || $purLevel >= 1)
                    <a class="nav-link" href="{{ route('admin.purchase.requests.index') }}"><span class="dot-icon" style="background: #ec4899;"></span>Satın Alma Talepleri</a>
                    @endif
                    
                    {{-- TEKLİFLER VE SİPARİŞLER: Sadece Departman/Tümü (Level 2 ve 3) görebilsin --}}
                    {{-- Not: Personelin sadece talep oluşturabilmesi için bu linkleri yöneticilere kilitledik --}}
                    @if($isAdmin || $purLevel >= 2)
                    <a class="nav-link" href="{{ route('admin.purchase.offers.index') }}"><span class="dot-icon" style="background: #ec4899;"></span>Alınan Teklifler</a>
                    <a class="nav-link" href="{{ route('admin.purchase.orders.index') }}"><span class="dot-icon" style="background: #ec4899;"></span>Siparişler</a>
                    @endif

                </nav>
            </div>
            @endif
            
            {{-- =================================================== --}}
            {{-- 6. BÖLÜM: KALİTE YÖNETİMİ (QMS)                     --}}
            {{-- =================================================== --}}
            @if($isAdmin || $user->hasModuleAccess('qms') || $user->hasModuleAccess('qms_documents') || $user->hasModuleAccess('qms_changes') || $user->hasModuleAccess('qms_trainings') || $user->hasModuleAccess('qms_plans') || $user->hasModuleAccess('qms_requests') || $user->hasModuleAccess('qms_my_trainings') || $user->hasModuleAccess('qms_audits') || $user->hasModuleAccess('qms_capas') || $user->hasModuleAccess('qms_feedbacks') || $user->hasModuleAccess('qms_risks') || $user->hasModuleAccess('qms_emergency'))
            <div class="sidenav-menu-heading small text-muted">Kalite & Uyumluluk</div>

            <a class="nav-link {{ (request()->is('admin/qms*') || request()->routeIs('admin.knowledge-base.*')) ? 'active' : '' }} {{ (request()->is('admin/qms*') || request()->routeIs('admin.knowledge-base.*')) ? '' : 'collapsed' }}" 
               href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseQMS">
                <div class="nav-link-icon text-info"><i class="fas fa-certificate"></i></div>
                Kalite Yönetimi (QMS)
                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
            </a>

            <div class="collapse {{ (request()->is('admin/qms*') || request()->routeIs('admin.knowledge-base.*')) ? 'show' : '' }}" id="collapseQMS" data-bs-parent="#accordionUserSidenav">
                <nav class="sidenav-menu-nested nav accordion" id="accordionQMSPages">
                    @if($isAdmin || $user->hasModuleAccess('qms_documents'))
                    <a class="nav-link" href="{{ route('admin.qms.documents.index') }}">
                        <span class="dot-icon" style="background: #0ea5e9;"></span>Doküman Yönetimi
                    </a>
                    @endif
                    @if($isAdmin || $user->hasModuleAccess('qms_changes'))
                    <a class="nav-link" href="{{ route('admin.qms.changes.index') }}">
                        <span class="dot-icon" style="background: #6366f1;"></span>Değişiklik Yönetimi
                    </a>
                    @endif
                    {{-- EĞİTİM YÖNETİMİ BLOK --}}
@php
    // qms_trainings yetki seviyesini çekiyoruz (0: Yok, 1: Kendi, 2: Dept, 3: Tümü)
    $trPerm = \App\Models\RolePermission::where('role_id', $user->active_role_id)
        ->whereHas('module', fn($q) => $q->where('module_key', 'qms_trainings'))
        ->first();
    $trLevel = $trPerm ? (int)$trPerm->view_level : 0;
@endphp

@if($isAdmin || $trLevel > 0)
<a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseEgitim">
    <span class="dot-icon" style="background: #8b5cf6;"></span>Eğitim Yönetimi
    <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
</a>
<div class="collapse" id="collapseEgitim" data-bs-parent="#accordionQMSPages">
    <nav class="sidenav-menu-nested nav">
        
        {{-- SEVİYE 2 VEYA 3 İSE (Departman / Tümü) YÖNETİCİ MENÜLERİNİ GÖR --}}
        @if($isAdmin || $trLevel >= 2)
        <a class="nav-link" href="{{ route('admin.qms.trainings.index') }}">Eğitim Tanımları</a>
        <a class="nav-link" href="{{ route('admin.qms.plans.index') }}">Yıllık Planlar</a>
        <a class="nav-link" href="{{ route('admin.qms.requests.index') }}">Eğitim Talepleri</a>
        @endif

        {{-- SEVİYE 1 (Kendi) DAHİL HERKES KENDİ EĞİTİMLERİNİ GÖREBİLSİN --}}
        @if($isAdmin || $trLevel >= 1)
        <a class="nav-link" href="{{ route('admin.qms.my-trainings.index') }}">Eğitimlerim (Personel)</a>
        @endif
        
    </nav>
</div>
@endif
                    @if($isAdmin || $user->hasModuleAccess('qms_audits'))
                    <a class="nav-link" href="{{ route('admin.qms.audits.plans.index') }}">
                        <span class="dot-icon" style="background: #f59e0b;"></span>Denetimler (Audit)
                    </a>
                    @endif
                    @if($isAdmin || $user->hasModuleAccess('qms_capas'))
                    <a class="nav-link" href="{{ route('admin.qms.capas.index') }}">
                        <span class="dot-icon" style="background: #e11d48;"></span>DÖF / CAPA
                    </a>
                    @endif
                    @if($isAdmin || $user->hasModuleAccess('qms_feedbacks'))
                    <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapsefedSub">
                        <span class="dot-icon" style="background: #14b8a6;"></span>Geri Bildirimler
                        <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>
                    <div class="collapse" id="collapsefedSub" data-bs-parent="#accordionQMSPages">
                        <nav class="sidenav-menu-nested nav">
                            <a class="nav-link" href="{{ route('admin.qms.feedbacks.index') }}">Geri Bildirimler</a>
                            <a class="nav-link" href="{{ route('admin.qms.feedbacks.forms') }}">Linkler</a>
                        </nav>
                    </div>
                    @endif
                    @if($isAdmin || $user->hasModuleAccess('qms_risks'))
                    <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseRiskSub">
                        <span class="dot-icon" style="background: #dc2626;"></span>Risk & Acil Durum
                        <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>
                    <div class="collapse" id="collapseRiskSub" data-bs-parent="#accordionQMSPages">
                        <nav class="sidenav-menu-nested nav">
                            <a class="nav-link" href="{{ route('admin.qms.risks.dashboard') }}">Risk Paneli</a>
                            <a class="nav-link" href="{{ route('admin.qms.risks.index') }}">Risk Kayıtları</a>
                            <a class="nav-link" href="{{ route('admin.qms.emergency-plans.index') }}">Acil Durum Planları</a>
                        </nav>
                    </div>
                    @endif
                    {{-- KULLANIM KILAVUZU / WIKI --}}
                    @php
                        $canAccessKnowledgeBase = $isAdmin || (
                            auth()->check() && auth()->user()->roles()->whereKey(2)->exists()
                        );
                    @endphp
                    @if($canAccessKnowledgeBase)
                    <a class="nav-link d-flex align-items-center {{ request()->routeIs('admin.knowledge-base.*') ? 'active' : '' }}"
                       href="{{ route('admin.knowledge-base.index') }}">
                        <span class="dot-icon" style="background: #0f766e;"></span>
                        Kullanım Kılavuzu / Wiki
                    </a>
                    @endif

                </nav>
            </div>
            @endif

            {{-- =================================================== --}}
            {{-- 7. BÖLÜM: HABERLEŞME & DUYURU (HİBRİT MENÜ)         --}}
            {{-- =================================================== --}}
            @if($isAdmin || $user->hasMenuAccess('announcements_csb') || $user->hasMenuAccess('announcements_turkak') || $user->hasMenuAccess('turkak_documents') || $user->hasMenuAccess('bots'))
            <div class="sidenav-menu-heading small text-muted">Haberleşme</div>

            <a class="nav-link {{ request()->is('admin/announcements*') || request()->is('admin/turkak-documents*') ? 'active' : '' }} {{ request()->is('admin/announcements*') || request()->is('admin/turkak-documents*') ? '' : 'collapsed' }}" 
               href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseHaber">
                <div class="nav-link-icon text-primary"><i data-feather="rss"></i></div>
                Duyuru & Entegrasyon
                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
            </a>
            <div class="collapse {{ request()->is('admin/announcements*') || request()->is('admin/turkak-documents*') ? 'show' : '' }}" id="collapseHaber" data-bs-parent="#accordionUserSidenav">
                <nav class="sidenav-menu-nested nav">
                    @if($isAdmin || $user->hasMenuAccess('announcements_csb'))
                    <a class="nav-link" href="{{ route('admin.announcements.index', ['source' => 'CSB']) }}">
                        <span class="dot-icon" style="background: #e11d48;"></span>ÇŞB Duyuruları
                    </a>
                    @endif
                    
                    @if($isAdmin || $user->hasMenuAccess('announcements_turkak'))
                    <a class="nav-link" href="{{ route('admin.announcements.index', ['source' => 'TURKAK']) }}">
                        <span class="dot-icon" style="background: #0284c7;"></span>TÜRKAK Duyuruları
                    </a>
                    @endif
                    
                    @if($isAdmin || $user->hasMenuAccess('turkak_documents'))
                    <a class="nav-link" href="{{ route('admin.turkak-documents.index') }}">
                        <span class="dot-icon" style="background: #0284c7;"></span>Asist Dokümanlarım
                    </a>
                    @endif
                    
                    @if($isAdmin || $user->hasMenuAccess('bots'))
                    <a class="nav-link" href="{{ route('admin.bots.index') }}">
                        <span class="dot-icon" style="background: #64748b;"></span>Robot Yönetimi
                    </a>
                    @endif
                </nav>
            </div>
            @endif

            {{-- =================================================== --}}
            {{-- 8. BÖLÜM: SİSTEM YÖNETİMİ (HİBRİT MENÜ)             --}}
            {{-- =================================================== --}}
            @if($isAdmin || $user->hasModuleAccess('users') || $user->hasModuleAccess('settings') || $user->hasMenuAccess('personnel') || $user->hasMenuAccess('departments') || $user->hasMenuAccess('permissions') || $user->hasMenuAccess('logs') || $user->hasMenuAccess('definitions'))
            <div class="sidenav-menu-heading small text-muted">Sistem</div>
            
            <a class="nav-link {{ request()->is('admin/users*') || request()->is('admin/settings*') || request()->is('admin/permissions*') ? 'active' : '' }} {{ request()->is('admin/users*') || request()->is('admin/settings*') || request()->is('admin/permissions*') ? '' : 'collapsed' }}" 
               href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseSystem">
                <div class="nav-link-icon text-secondary"><i data-feather="settings"></i></div>
                Yönetim Paneli
                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
            </a>
            <div class="collapse {{ request()->is('admin/users*') || request()->is('admin/settings*') || request()->is('admin/permissions*') ? 'show' : '' }}" id="collapseSystem" data-bs-parent="#accordionUserSidenav">
                <nav class="sidenav-menu-nested nav">
                    @if($isAdmin || $user->hasModuleAccess('users'))
                    <a class="nav-link" href="{{ route('admin.users.index') }}">Kullanıcılar</a>
                    @endif
                    
                    @if($isAdmin || $user->hasMenuAccess('personnel'))
                    <a class="nav-link" href="{{ route('admin.personnel.index') }}">Personel Listesi</a>
                    @endif
                    
                    @if($isAdmin || $user->hasMenuAccess('departments'))
                    <a class="nav-link" href="{{ route('admin.departments.index') }}">Departmanlar</a>
                    @endif
                    
                    @if($isAdmin || $user->hasMenuAccess('permissions'))
                    <a class="nav-link" href="{{ route('admin.permissions.index') }}">Yetki & Roller</a>
                    @endif
                    
                    @if($isAdmin || $user->hasModuleAccess('settings'))
                    <a class="nav-link" href="{{ route('admin.settings.index') }}">Genel Ayarlar</a>
                    @endif
                    
                    @if($isAdmin || $user->hasMenuAccess('logs'))
                    <a class="nav-link" href="{{ route('admin.logs.index') }}">İşlem Kayıtları (Log)</a>
                    @endif
                    
                    @if($isAdmin || $user->hasMenuAccess('definitions'))
                    <a class="nav-link" href="{{ route('admin.definitions.index') }}">Sistem Tanımları</a>
                    @endif
                </nav>
            </div>
            @endif

        </div>
    </div>
</nav>

<div class="profile-photo-overlay" id="profilePhotoModal" hidden aria-hidden="true">
    <button type="button" class="profile-photo-close" id="closeProfilePhoto" aria-label="Fotoğraf penceresini kapat">&times;</button>
    <div class="profile-photo-dialog" role="dialog" aria-modal="true" aria-labelledby="profilePhotoModalLabel">
        <h2 class="visually-hidden" id="profilePhotoModalLabel">Profil fotoğrafı</h2>
        <img class="profile-photo-large" id="profilePhotoLarge" src="{{ Auth::user()->profile_photo ? asset(Auth::user()->profile_photo) : asset('assets/img/illustrations/profiles/profile-1.png') }}" alt="Büyütülmüş profil fotoğrafı">
        <button type="button" class="profile-photo-close profile-photo-close-bottom" data-close-profile-photo>Kapat</button>
    </div>
</div>

<script>
(() => {
    const trigger = document.getElementById('openProfilePhoto');
    const overlay = document.getElementById('profilePhotoModal');
    const closeButton = document.getElementById('closeProfilePhoto');
    if (!trigger || !overlay || !closeButton || overlay.dataset.bound === 'true') return;
    overlay.dataset.bound = 'true';
    let closeTimer = null;

    const close = () => {
        if (overlay.hidden) return;
        overlay.classList.remove('is-open');
        overlay.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('profile-photo-open');
        closeTimer = window.setTimeout(() => { overlay.hidden = true; }, 180);
        trigger.focus();
    };

    trigger.addEventListener('click', () => {
        if (overlay.parentElement !== document.body) document.body.appendChild(overlay);
        if (closeTimer) window.clearTimeout(closeTimer);
        closeTimer = null;
        overlay.hidden = false;
        overlay.setAttribute('aria-hidden', 'false');
        document.body.classList.add('profile-photo-open');
        requestAnimationFrame(() => overlay.classList.add('is-open'));
        closeButton.focus();
    });

    closeButton.addEventListener('click', close);
    overlay.querySelectorAll('[data-close-profile-photo]').forEach(button => button.addEventListener('click', close));
    overlay.addEventListener('click', event => {
        if (event.target === overlay) close();
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !overlay.hidden) close();
    });
})();
</script>
