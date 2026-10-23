<style>
/* ═══════════════════════════════════════════════════════════════
   ADMIN SIDENAV - PROFESYONEL & CREATIVE TASARIM
═══════════════════════════════════════════════════════════════ */
/* Karanlık Modda Üst Bar Düzeltmeleri */
body.dark-mode .topnav {
    background-color: #1e293b !important;
    border-bottom: 1px solid #334155 !important;
}

body.dark-mode .topnav .btn-transparent-dark, 
body.dark-mode .topnav .nav-link, 
body.dark-mode .topnav .navbar-brand,
body.dark-mode .topnav .text-muted {
    color: #f1f5f9 !important;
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

body.dark-mode .sidenav-menu-heading {
    color: rgba(255,255,255,0.4) !important;
}

body.dark-mode .sidenav-menu-heading::before {
    background: linear-gradient(90deg, rgba(255,255,255,0.1) 0%, transparent 100%);
}

body.dark-mode .sidenav .nav-link {
    color: #cbd5e1 !important;
}

body.dark-mode .sidenav .nav-link:hover {
    color: #fff !important;
    background: rgba(102, 126, 234, 0.15) !important;
}

body.dark-mode .sidenav .nav-link.active {
    color: #818cf8 !important;
    background: linear-gradient(90deg, rgba(102, 126, 234, 0.2) 0%, transparent 100%) !important;
}

body.dark-mode .sidenav-menu-nested {
    background: rgba(0,0,0,0.2);
    border-left: 2px solid rgba(102, 126, 234, 0.3);
}

body.dark-mode .sidenav-menu-nested .nav-link {
    color: #94a3b8 !important;
}

body.dark-mode .sidenav .profile-card {
    background: linear-gradient(135deg, #1e3a8a 0%, #312e81 100%);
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

.profile-photo-overlay[hidden] {
    display: none !important;
}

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

.profile-photo-overlay.is-open {
    opacity: 1;
}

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

body.profile-photo-open {
    overflow: hidden;
}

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

/* Profil Kartı - Admin Özel Gradient (Kırmızı/Turuncu Tonları) */
.sidenav .profile-card {
    background: linear-gradient(135deg, #e11d48 0%, #9f1239 100%);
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

/* Menü Başlıkları */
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
    background: rgba(225, 29, 72, 0.05) !important;
    border-left-color: rgba(225, 29, 72, 0.3);
}

.sidenav .nav-link.active {
    color: #e11d48 !important;
    background: linear-gradient(90deg, rgba(225, 29, 72, 0.08) 0%, transparent 100%) !important;
    border-left-color: #e11d48 !important;
}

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
    background: rgba(0,0,0,0.05);
}

.sidenav .nav-link.active .nav-link-icon {
    background: rgba(225, 29, 72, 0.15);
    color: #e11d48 !important;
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
    background: rgba(0, 0, 0, 0.02);
    border-left: 2px solid rgba(0, 0, 0, 0.1);
    margin-left: 1.5rem;
    padding: 0.5rem 0;
}

.sidenav-menu-nested .nav-link {
    padding: 0.5rem 1rem !important;
    font-size: 0.75rem !important;
    color: #64748b !important;
    border-left: none !important;
}

/* Mobil Responsive Düzeltmeleri */
@media (max-width: 991.98px) {
    .sidenav { transform: translateX(-225px); z-index: 1041; }
    body.sb-sidenav-toggled .sidenav { transform: translateX(0); }
    #layoutSidenav_content { margin-left: 0; width: 100%; }
    .sb-topnav { padding-left: 0; }
    body.sb-sidenav-toggled::after {
        content: ""; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh;
        background: rgba(0,0,0,0.5); z-index: 1030; display: block;
    }
}
</style>

@php
    $user = auth()->user();
    $isAdmin = $user->isAdmin();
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
                <span class="user-role">{{ $user->activeRole?->name ?? 'Admin' }}</span>
            </div>
        </div>

        <div class="nav accordion" id="accordionSidenav">
            
            <div class="sidenav-menu-heading">Genel Bakış</div>
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <div class="nav-link-icon"><i data-feather="home"></i></div>
                Ana Sayfa
            </a>

            <div class="sidenav-menu-heading">İşlemler</div>
            
            {{-- Kullanıcı Yönetimi --}}
            @if($isAdmin || $user->hasModuleAccess('users') || $user->hasMenuAccess('departments') || $user->hasMenuAccess('logs'))
            <a class="nav-link {{ request()->is('admin/users*') || request()->is('admin/departments*') || request()->is('admin/logs*') ? 'active' : 'collapsed' }}" 
               href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseUsers">
                <div class="nav-link-icon"><i data-feather="users"></i></div>
                Kullanıcılar
                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
            </a>
            <div class="collapse {{ request()->is('admin/users*') || request()->is('admin/departments*') || request()->is('admin/logs*') ? 'show' : '' }}" id="collapseUsers" data-bs-parent="#accordionSidenav">
                <nav class="sidenav-menu-nested nav">
                    @if($isAdmin || $user->hasModuleAccess('users'))
                    <a class="nav-link {{ request()->routeIs('admin.users.index') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">Kullanıcı Listesi</a>
                    @endif
                    @if($isAdmin || $user->hasMenuAccess('departments'))
                    <a class="nav-link {{ request()->routeIs('admin.departments.index') ? 'active' : '' }}" href="{{ route('admin.departments.index') }}">Departmanlar</a>
                    @endif
                    @if($isAdmin || $user->hasMenuAccess('logs'))
                    <a class="nav-link {{ request()->routeIs('admin.logs.index') ? 'active' : '' }}" href="{{ route('admin.logs.index') }}">İşlem Kayıtları</a>
                    @endif
                </nav>
            </div>
            @endif

            {{-- Yetki Yönetimi --}}
            @if($isAdmin || $user->hasMenuAccess('permissions'))
            <a class="nav-link {{ request()->is('admin/permissions*') ? 'active' : 'collapsed' }}" 
               href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapsePermissions">
                <div class="nav-link-icon"><i data-feather="shield"></i></div>
                Yetkiler
                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
            </a>
            <div class="collapse {{ request()->is('admin/permissions*') ? 'show' : '' }}" id="collapsePermissions" data-bs-parent="#accordionSidenav">
                <nav class="sidenav-menu-nested nav">
                    <a class="nav-link {{ request()->routeIs('admin.permissions.index') ? 'active' : '' }}" href="{{ route('admin.permissions.index') }}">Rol Yetkileri</a>
                </nav>
            </div>
            @endif

            <div class="sidenav-menu-heading">Sistem Tanımları</div>
            
            {{-- Kapsam ve Parametreler --}}
            @if($isAdmin || $user->hasMenuAccess('definitions'))
            <a class="nav-link {{ request()->is('admin/scope-types*') || request()->is('admin/scope-parameters*') ? 'active' : 'collapsed' }}" 
               href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseScope">
                <div class="nav-link-icon"><i data-feather="layers"></i></div>
                Kapsam Yönetimi
                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
            </a>
            <div class="collapse {{ request()->is('admin/scope-types*') || request()->is('admin/scope-parameters*') ? 'show' : '' }}" id="collapseScope" data-bs-parent="#accordionSidenav">
                <nav class="sidenav-menu-nested nav">
                    <a class="nav-link {{ request()->routeIs('admin.scope-types.index') ? 'active' : '' }}" href="{{ route('admin.scope-types.index') }}">Kapsam Tipleri</a>
                    <a class="nav-link {{ request()->routeIs('admin.scope-parameters.index') ? 'active' : '' }}" href="{{ route('admin.scope-parameters.index') }}">Parametreler</a>
                </nav>
            </div>
            @endif

            {{-- Şablonlar --}}
            @if($isAdmin || $user->hasModuleAccess('settings'))
            <a class="nav-link {{ request()->is('admin/offer-templates*') ? 'active' : 'collapsed' }}" 
               href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseTemplates">
                <div class="nav-link-icon"><i data-feather="file-text"></i></div>
                Şablonlar
                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
            </a>
            <div class="collapse {{ request()->is('admin/offer-templates*') ? 'show' : '' }}" id="collapseTemplates" data-bs-parent="#accordionSidenav">
                <nav class="sidenav-menu-nested nav">
                    <a class="nav-link {{ request()->routeIs('admin.offer-templates.index') ? 'active' : '' }}" href="{{ route('admin.offer-templates.index') }}">Teklif Şablonları</a>
                </nav>
            </div>
            @endif

            @if($isAdmin || $user->hasMenuAccess('turkak_documents'))
            <a class="nav-link {{ request()->is('admin/turkak-documents*') ? 'active' : '' }}" href="{{ route('admin.turkak-documents.index') }}">
                <div class="nav-link-icon"><i data-feather="folder"></i></div>
                Asist Dokümanları
            </a>
            @endif

            <div class="sidenav-menu-heading">Haberleşme</div>

            @if($isAdmin || $user->hasMenuAccess('announcements_csb') || $user->hasMenuAccess('announcements_turkak'))
            <a class="nav-link {{ request()->is('admin/announcements*') ? 'active' : 'collapsed' }}" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseAnnouncements">
                <div class="nav-link-icon text-primary"><i data-feather="bell"></i></div>
                Duyurular
                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
            </a>
            <div class="collapse {{ request()->is('admin/announcements*') ? 'show' : '' }}" id="collapseAnnouncements" data-bs-parent="#accordionSidenav">
                <nav class="sidenav-menu-nested nav">
                    <a class="nav-link" href="{{ route('admin.announcements.index', ['source' => 'CSB']) }}">ÇŞB Duyuruları</a>
                    <a class="nav-link" href="{{ route('admin.announcements.index', ['source' => 'TURKAK']) }}">TÜRKAK Duyuruları</a>
                </nav>
            </div>
            @endif

            @if($isAdmin || $user->hasMenuAccess('bots'))
            <a class="nav-link {{ request()->is('admin/bots*') ? 'active' : '' }}" href="{{ route('admin.bots.index') }}">
                <div class="nav-link-icon text-warning"><i data-feather="cpu"></i></div>
                Veri Robotları (Bot)
            </a>
            @endif

            <div class="sidenav-menu-heading">Konfigürasyon</div>
            
            @if($isAdmin || $user->hasModuleAccess('settings'))
            <a class="nav-link {{ request()->routeIs('admin.settings.index') ? 'active' : '' }}" href="{{ route('admin.settings.index') }}">
                <div class="nav-link-icon"><i data-feather="settings"></i></div>
                Sistem Ayarları
            </a>
            
            <a class="nav-link {{ request()->routeIs('admin.settings.import.*') ? 'active' : '' }}" href="{{ route('admin.settings.import.index') }}">
                <div class="nav-link-icon"><i data-feather="upload"></i></div>
                İmport Yönetimi
            </a>
            @endif

            @if($isAdmin)
            <a class="nav-link {{ request()->routeIs('admin.backups.*') ? 'active' : '' }}" href="{{ route('admin.backups.index') }}">
                <div class="nav-link-icon"><i data-feather="database"></i></div>
                Yedekleme Yönetimi
            </a>
            
            <a class="nav-link {{ request()->routeIs('admin.recycle-bin.*') ? 'active' : '' }}" href="{{ route('admin.recycle-bin.index') }}">
                <div class="nav-link-icon text-danger"><i data-feather="trash-2"></i></div>
                Geri Dönüşüm Kutusu
            </a>
            @endif

            @if($isAdmin || $user->hasMenuAccess('definitions'))
            <a class="nav-link {{ request()->is('admin/definitions*') || request()->is('admin/supplier-classes*') ? 'active' : 'collapsed' }}" 
               href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseSettings">
                <div class="nav-link-icon"><i data-feather="sliders"></i></div>
                Genel Tanımlar
                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
            </a>
            <div class="collapse {{ request()->is('admin/definitions*') || request()->is('admin/supplier-classes*') ? 'show' : '' }}" id="collapseSettings" data-bs-parent="#accordionSidenav">
                <nav class="sidenav-menu-nested nav">
                    <a class="nav-link {{ request()->routeIs('admin.definitions.index') ? 'active' : '' }}" href="{{ route('admin.definitions.index') }}">Ekran Kontrolleri</a>
                    <a class="nav-link {{ request()->routeIs('admin.supplier-classes.index') ? 'active' : '' }}" href="{{ route('admin.supplier-classes.index') }}">Tedarikçi Soru Yönetimi</a>
                </nav>
            </div>
            @endif

            <a class="nav-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
                <div class="nav-link-icon"><i data-feather="user"></i></div>
                Profilim
            </a>

        </div>
    </div>

    <div class="sidenav-footer">
        <div class="sidenav-footer-content">
            <div class="sidenav-footer-subtitle">Oturum Açık</div>
            <div class="sidenav-footer-title text-primary">
                <i class="fas fa-circle text-success me-1" style="font-size: 0.5rem; vertical-align: middle;"></i>
                {{ Auth::user()->name }}
            </div>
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
        // Sidebar/ancestors may have transforms; placing the overlay under body
        // keeps fixed positioning centered in the viewport.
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
