<style>
/* ═══════════════════════════════════════════════════════════════
   PROFESYONEL SIDENAV STILLERI - SBAdmin Pro (Revize Edildi)
═══════════════════════════════════════════════════════════════ */
.sidenav { position: fixed !important; top: 0; left: 0; height: 100vh; width: 225px; z-index: 1038; display: flex; flex-direction: column; overflow-y: auto; }
#layoutSidenav_content { margin-left: 225px; width: calc(100% - 225px); padding-top: 58px; min-height: 100vh; display: flex; flex-direction: column; transition: margin-left 0.3s ease-in-out; }
.sb-topnav { padding-left: 225px; height: 58px; z-index: 1039; position: fixed; top: 0; right: 0; left: 0; transition: padding-left 0.3s ease-in-out; }
.sb-sidenav-toggled .sidenav { transform: translateX(-225px); }
.sb-sidenav-toggled #layoutSidenav_content { margin-left: 0; width: 100%; }
.sb-sidenav-toggled .sb-topnav { padding-left: 0; }
@media (max-width: 991.98px) {
    .sidenav { transform: translateX(-225px); transition: transform 0.3s ease-in-out; }
    #layoutSidenav_content { margin-left: 0; width: 100%; }
    .sb-topnav { padding-left: 0; }
    .sb-sidenav-toggled .sidenav { transform: translateX(0); }
}
.sidenav-menu-heading { font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: #a3a8ac; padding: 1.25rem 1rem 0.5rem 1rem; margin-top: 0.5rem; }
.sidenav-menu-heading:first-child { margin-top: 0; }
.sidenav .nav-link { padding: 0.75rem 1rem; font-size: 0.875rem; font-weight: 500; color: #495057; display: flex; align-items: center; position: relative; }
.sidenav .nav-link:hover { color: #0d6efd; background-color: rgba(13, 110, 253, 0.05); }
.sidenav .nav-link.active { color: #0d6efd; background-color: rgba(13, 110, 253, 0.1); font-weight: 600; }
.sidenav .nav-link.active::before { content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 3px; background-color: #0d6efd; }
.sidenav .nav-link-icon { width: 1.25rem; height: 1.25rem; margin-right: 0.75rem; color: inherit; opacity: 0.75; display: flex; align-items: center; justify-content: center; }
.sidenav-collapse-arrow { margin-left: auto; transition: transform 0.2s; }
.sidenav .nav-link[aria-expanded="true"] .sidenav-collapse-arrow { transform: rotate(90deg); }
.sidenav-menu-nested { margin-left: 1.5rem; border-left: 1px solid #e3e6ec; padding-left: 0.5rem; }
.sidenav-menu-nested .nav-link { padding: 0.5rem 1rem; font-size: 0.85rem; }
.sidenav-footer { background-color: #f8f9fa; padding: 1rem; border-top: 1px solid #e3e6ec; margin-top: auto; }
</style>

@php
    // Artık o karmaşık sorguya gerek yok. User modeline öğrettiğimiz isAdmin() 
    // fonksiyonu aktif role göre otomatik 'true' veya 'false' dönecek!
    $user = auth()->user();
    $isAdmin = $user->isAdmin();
@endphp

<nav class="sidenav shadow-right sidenav-light">
    <div class="sidenav-menu">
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
               href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseUsers" aria-expanded="false">
                <div class="nav-link-icon"><i data-feather="users"></i></div>
                Kullanıcılar
                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-right"></i></div>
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
               href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapsePermissions" aria-expanded="false">
                <div class="nav-link-icon"><i data-feather="shield"></i></div>
                Yetkiler
                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-right"></i></div>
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
               href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseScope" aria-expanded="false">
                <div class="nav-link-icon"><i data-feather="layers"></i></div>
                Kapsam Yönetimi
                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-right"></i></div>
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
               href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseTemplates" aria-expanded="false">
                <div class="nav-link-icon"><i data-feather="file-text"></i></div>
                Şablonlar
                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-right"></i></div>
            </a>
            <div class="collapse {{ request()->is('admin/offer-templates*') ? 'show' : '' }}" id="collapseTemplates" data-bs-parent="#accordionSidenav">
                <nav class="sidenav-menu-nested nav">
                    <a class="nav-link {{ request()->routeIs('admin.offer-templates.index') ? 'active' : '' }}" href="{{ route('admin.offer-templates.index') }}">Teklif Şablonları</a>
                </nav>
            </div>
            @endif

            @if($isAdmin || $user->hasMenuAccess('turkak_documents'))
            <a class="nav-link" href="{{ route('admin.turkak-documents.index') }}">
                <div class="nav-link-icon"><i data-feather="folder"></i></div>
                Asist Dokümanları
            </a>
            @endif

            <div class="sidenav-menu-heading small text-muted">Haberleşme</div>

            @if($isAdmin || $user->hasMenuAccess('announcements_csb') || $user->hasMenuAccess('announcements_turkak'))
            <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseAnnouncements">
                <div class="nav-link-icon text-primary"><i data-feather="bell"></i></div>
                Duyurular
                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
            </a>
            @endif

            @if($isAdmin || $user->hasMenuAccess('bots'))
            <a class="nav-link" href="{{ route('admin.bots.index') }}">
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
            
            {{-- YENİ EKLENEN GERİ DÖNÜŞÜM MODÜLÜ --}}
            <a class="nav-link {{ request()->routeIs('admin.recycle-bin.*') ? 'active' : '' }}" href="{{ route('admin.recycle-bin.index') }}">
                <div class="nav-link-icon text-danger"><i data-feather="trash-2"></i></div>
                Geri Dönüşüm Kutusu
            </a>
            @endif

            @if($isAdmin || $user->hasMenuAccess('definitions'))
            <a class="nav-link {{ request()->is('admin/definitions*') ? 'active' : 'collapsed' }}" 
               href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseSettings" aria-expanded="false">
                <div class="nav-link-icon"><i data-feather="sliders"></i></div>
                Genel Tanımlar
                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-right"></i></div>
            </a>
            <div class="collapse {{ request()->is('admin/definitions*') ? 'show' : '' }}" id="collapseSettings" data-bs-parent="#accordionSidenav">
                <nav class="sidenav-menu-nested nav">
                    <a class="nav-link {{ request()->routeIs('admin.definitions.index') ? 'active' : '' }}" href="{{ route('admin.definitions.index') }}">Ekran Kontrolleri</a>
                </nav>
                <nav class="sidenav-menu-nested nav">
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