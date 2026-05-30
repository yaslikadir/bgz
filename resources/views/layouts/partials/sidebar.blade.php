<nav class="sidenav shadow-right sidenav-light">
    <div class="sidenav-menu">
        <div class="nav accordion" id="accordionSidenav">
            
            <div class="sidenav-menu-heading">Sistem</div>
            
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <div class="nav-link-icon"><i data-feather="activity"></i></div>
                Panel (Özet)
            </a>

            <div class="sidenav-menu-heading">Yönetim</div>

            <a class="nav-link collapsed {{ request()->is('users*') ? 'active' : '' }}" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseUsers" aria-expanded="false" aria-controls="collapseUsers">
                <div class="nav-link-icon"><i data-feather="users"></i></div>
                Kullanıcı Yönetimi
                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
            </a>
            <div class="collapse {{ request()->is('users*') ? 'show' : '' }}" id="collapseUsers" data-bs-parent="#accordionSidenav">
                <nav class="sidenav-menu-nested nav">
                    <a class="nav-link" href="#">Kullanıcı Listesi</a>
                    <a class="nav-link" href="#">Rol ve Yetkiler</a>
                </nav>
            </div>

            <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseProjects" aria-expanded="false" aria-controls="collapseProjects">
                <div class="nav-link-icon"><i data-feather="grid"></i></div>
                Operasyonel İşler
                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
            </a>
            <div class="collapse" id="collapseProjects" data-bs-parent="#accordionSidenav">
                <nav class="sidenav-menu-nested nav">
                    <a class="nav-link" href="#">İmha Süreçleri</a>
                    <a class="nav-link" href="#">Envanter Takibi</a>
                </nav>
            </div>

            <div class="sidenav-menu-heading">Ayarlar</div>
            
            <a class="nav-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
                <div class="nav-link-icon"><i data-feather="settings"></i></div>
                Profil Ayarları
            </a>

        </div>
    </div>

    <div class="sidenav-footer">
        <div class="sidenav-footer-content">
            <div class="sidenav-footer-subtitle">Giriş Yapan:</div>
            <div class="sidenav-footer-title">{{ Auth::user()->name }}</div>
        </div>
    </div>
</nav>