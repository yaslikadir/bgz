<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    @php
        $siteFavicon = \App\Models\Setting::get('site_favicon');
        $siteTitle = \App\Models\Setting::get('site_title', config('app.name', 'Laravel'));
    @endphp
    
    <title>@yield('title') - {{ $siteTitle }}</title>
    
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet" />
    <link rel="icon" type="image/x-icon" href="{{ $siteFavicon ? asset('storage/'.$siteFavicon) : asset('assets/img/favicon.png') }}" />
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

    <script data-search-pseudo-elements defer src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/js/all.min.js" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/feather-icons/4.29.0/feather.min.js" crossorigin="anonymous"></script>

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

    @stack('css')

    <style>
        .bg-primary-soft { background-color: #e0eaff !important; }
        .bg-success-soft { background-color: #dcfce7 !important; }
        .bg-danger-soft { background-color: #fee2e2 !important; }
        .form-select-sm { font-size: 0.75rem !important; }
        .table-bordered td, .table-bordered th { border: 1px solid #e3e6ec !important; }
        
        .dropdown-notifications .dropdown-menu { width: 350px; max-width: 100vw; }
        .dropdown-notifications-item-content-details { font-size: 0.7rem; color: #a3a8ac; }
        .dropdown-notifications-item-title { font-size: 0.8rem; font-weight: 600; }
        .notification-unread { background-color: #f0f8ff; }

        body.dark-mode { background-color: #1a1c23 !important; color: #d1d5db; }
        body.dark-mode .topnav, body.dark-mode #layoutSidenav_nav .sidenav { background-color: #242632 !important; border-bottom: 1px solid #374151 !important; }
        body.dark-mode .topnav .navbar-brand, body.dark-mode .nav-link, body.dark-mode .text-dark { color: #e5e7eb !important; }
        body.dark-mode .card { background-color: #242632 !important; border-color: #374151 !important; color: #f3f4f6; }
        body.dark-mode .table { color: #d1d5db !important; }
        body { transition: background-color 0.3s ease, color 0.3s ease; }

        /* ==========================================================
           MOBİL UYUMLULUK VE HAMBURGER MENÜ DÜZELTMESİ
        ========================================================== */
        @media (max-width: 991.98px) {
            .topnav { padding-left: 0.25rem; padding-right: 0.25rem; z-index: 1039; }
            
            /* Menü Kapalıyken (Ekranın Dışında) */
            #layoutSidenav_nav { position: fixed; top: 0; left: 0; height: 100vh; z-index: 1038; }
            #layoutSidenav_nav .sidenav { transform: translateX(-250px); transition: transform 0.3s ease-in-out; width: 225px; }
            
            /* Hamburger Butonuna Basılınca (Ekranın İçine Kayar) */
            body.sidenav-toggled #layoutSidenav_nav .sidenav { transform: translateX(0) !important; box-shadow: 0 0.15rem 1.75rem 0 rgba(33, 40, 50, 0.15); }
            
            .navbar-brand { font-size: 0.9rem; padding-left: 0.25rem !important; }
            .navbar-brand img { height: 26px !important; margin-right: 0 !important; }
            .topnav .btn-icon:not(.profile-btn) { width: 2.2rem; height: 2.2rem; }
        }
        
        @media (max-width: 575.98px) {
            .navbar-nav .nav-item { margin-right: 0 !important; }
            .topnav .btn-icon:not(.profile-btn) { width: 1.8rem; height: 1.8rem; padding: 0.25rem; }
            .navbar-brand img { height: 22px !important; }
        }

        /* Profil Fotoğrafının Kaybolmasını Engelleyen Kod */
        .profile-btn { width: 36px !important; height: 36px !important; padding: 0 !important; border: none !important; }
        .profile-btn img { width: 100% !important; height: 100% !important; border-radius: 50% !important; object-fit: cover !important; }
    </style>
</head>
<body class="nav-fixed">
    
    <nav class="topnav navbar navbar-expand shadow justify-content-between navbar-light bg-white" id="sidenavAccordion">
        <div class="d-flex align-items-center">
            <button class="btn btn-icon btn-transparent-dark order-1 order-lg-0 me-1 ms-2" id="sidebarToggle">
                <i data-feather="menu"></i>
            </button>
            
            {{-- LOGO ALANI (Sadece Logo Var, Kalabalık Yazılar Gitti) --}}
            <a class="navbar-brand d-flex align-items-center ms-2" href="{{ route('dashboard') }}">
                @php $logo = \App\Models\Setting::get('site_logo'); @endphp
                @if($logo)
                    <img src="{{ asset($logo) }}" alt="Logo" style="height: 32px; margin: auto;">
                @else
                    <span class="fw-bold">PANEL</span>
                @endif
            </a>
        </div>
        
        <ul class="navbar-nav align-items-center">
            {{-- Masaüstünde Tarih --}}
            <li class="nav-item d-none d-xl-block me-2">
                <div class="text-muted small fw-bold">{{ now()->locale('tr')->translatedFormat('j M Y') }}</div>
            </li>

            {{-- Döviz & Destek (Mobilde Gizli) --}}
            <li class="nav-item d-none d-md-block">
                <a class="btn btn-icon btn-transparent-dark" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#modalDoviz" title="Döviz Kurları">
                    <i data-feather="refresh-cw"></i>
                </a>
            </li>
            <li class="nav-item d-none d-md-block">
                <a class="btn btn-icon btn-transparent-dark" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#modalDestek" title="Destek Hattı">
                    <i data-feather="globe"></i>
                </a>
            </li>

            {{-- Notlar (Her Cihazda Görünür) --}}
            <li class="nav-item">
                <a class="btn btn-icon btn-transparent-dark" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#modalNotlar" title="Kişisel Notlarım">
                    <i data-feather="grid"></i>
                </a>
            </li>

            {{-- ADMIN KALKANI --}}
            @if(auth()->user() && (auth()->user()->role === 'admin' || auth()->user()->hasRole('admin')))
                <li class="nav-item">
                    <a class="btn btn-icon {{ session('view_as_user') ? 'btn-warning shadow-sm' : 'btn-transparent-dark' }}" 
                       href="{{ route('admin.toggle-view') }}" 
                       title="{{ session('view_as_user') ? 'Admin Görünümüne Geri Dön' : 'Kullanıcı Görünümüne Geç' }}">
                        <i data-feather="{{ session('view_as_user') ? 'shield' : 'eye' }}"></i>
                    </a>
                </li>
            @endif

            {{-- Gece Modu --}}
            <li class="nav-item">
                <a class="btn btn-icon btn-transparent-dark" href="javascript:void(0);" id="darkModeToggle">
                    <i id="darkModeIcon" data-feather="moon"></i>
                </a>
            </li>

            {{-- Bildirimler --}}
            <li class="nav-item dropdown no-caret dropdown-notifications">
                <a class="btn btn-icon btn-transparent-dark dropdown-toggle" id="navbarDropdownAlerts" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <i data-feather="bell"></i>
                    @php $unreadCount = auth()->user()->unreadNotifications->count(); @endphp
                    @if($unreadCount > 0)
                        <span class="badge bg-danger rounded-pill position-absolute top-0 end-0" style="font-size: 0.5rem; transform: translate(-2px, 2px);">
                            {{ $unreadCount }}
                        </span>
                    @endif
                </a>
                <div class="dropdown-menu dropdown-menu-end border-0 shadow animated--fade-in-up" aria-labelledby="navbarDropdownAlerts">
                    <h6 class="dropdown-header dropdown-notifications-header bg-primary text-white py-2">
                        <i class="me-2" data-feather="bell"></i> Bildirim Merkezi
                    </h6>
                    <div style="max-height: 350px; overflow-y: auto;">
                        @forelse(auth()->user()->notifications as $notification)
                            <a class="dropdown-item dropdown-notifications-item d-flex align-items-start py-3 border-bottom notification-item {{ $notification->read_at ? '' : 'notification-unread' }}" 
                               href="javascript:void(0);" data-url="{{ $notification->data['url'] ?? '#' }}" data-id="{{ $notification->id }}">
                                <div class="dropdown-notifications-item-icon bg-light text-{{ $notification->data['color'] ?? 'primary' }} me-3 rounded p-2">
                                    <i class="{{ $notification->data['icon'] ?? 'fas fa-info' }}"></i>
                                </div>
                                <div class="dropdown-notifications-item-content flex-grow-1">
                                    <div class="dropdown-notifications-item-title text-dark">{{ $notification->data['title'] ?? 'Bildirim' }}</div>
                                    <div class="dropdown-notifications-item-content-text small text-muted text-wrap" style="line-height: 1.2;">
                                        {{ Str::limit($notification->data['message'] ?? '', 80) }}
                                    </div>
                                    <div class="dropdown-notifications-item-content-details mt-1">{{ $notification->created_at->diffForHumans() }}</div>
                                </div>
                            </a>
                        @empty
                            <div class="text-center py-4 text-muted small">Henüz bildiriminiz yok.</div>
                        @endforelse
                    </div>
                    @if($unreadCount > 0)
                        <a class="dropdown-item dropdown-notifications-footer text-center small py-2 bg-light fw-bold text-primary" href="{{ route('admin.notifications.mark-all-read') }}">Tümünü Okundu İşaretle</a>
                    @endif
                </div>
            </li>

            {{-- ROL SEÇİMİ (Mobilde sadece ikon ve 'Rol' yazar) --}}
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle btn-transparent-dark p-2 rounded" href="#" data-bs-toggle="dropdown" style="font-size: 0.85rem;">
                    <i data-feather="briefcase" class="me-sm-1"></i> 
                    <span class="d-none d-sm-inline fw-bold text-primary">{{ auth()->user()->activeRole->name ?? 'Rol Seç' }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow">
                    <li><h6 class="dropdown-header">Çalışma Modunu Seç</h6></li>
                    @foreach(auth()->user()->roles as $role)
                    <li>
                        <a class="dropdown-item d-flex justify-content-between align-items-center" href="{{ route('user.switch-role', $role->id) }}">
                            {{ $role->name }}
                            @if(auth()->user()->active_role_id == $role->id)
                                <i data-feather="check" class="text-success" style="width:14px;"></i>
                            @endif
                        </a>
                    </li>
                    @endforeach
                </ul>
            </li>

            {{-- KULLANICI PROFİLİ (Kaybolmayan Sabit Stil) --}}
            <li class="nav-item dropdown no-caret dropdown-user me-2 ms-1">
                <a class="btn btn-icon btn-transparent-dark dropdown-toggle profile-btn" id="navbarDropdownUserImage" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <img class="img-fluid rounded-circle shadow-sm" src="{{ Auth::user()->profile_photo ? asset(Auth::user()->profile_photo) : asset('assets/img/illustrations/profiles/profile-1.png') }}" />
                </a>
                <div class="dropdown-menu dropdown-menu-end border-0 shadow animated--fade-in-up">
                    <h6 class="dropdown-header d-flex align-items-center">
                        <img class="dropdown-user-img rounded-circle" src="{{ Auth::user()->profile_photo ? asset(Auth::user()->profile_photo) : asset('assets/img/illustrations/profiles/profile-1.png') }}" style="object-fit: cover; width: 40px; height: 40px;" />
                        <div class="dropdown-user-details ms-3">
                            <div class="dropdown-user-details-name">{{ Auth::user()->name }}</div>
                            <div class="dropdown-user-details-email" style="font-size: 0.7rem;">{{ Auth::user()->email }}</div>
                        </div>
                    </h6>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="{{ route('profile.edit') }}"><div class="dropdown-item-icon"><i data-feather="settings"></i></div> Profil</a>
                    <form action="/logout" method="POST">
    @csrf
    <button type="submit" style="background:none; border:none; cursor:pointer; color:blue; text-decoration:underline;">
        Çıkış Yap
    </button>
</form>
                </div>
            </li>
        </ul>
    </nav>

    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            @if(auth()->user()->isAdmin() && !session('view_as_user'))
                @include('layouts.partials.sidebar_admin')
            @else
                @include('layouts.partials.sidebar_user')
            @endif
        </div>

        <div id="layoutSidenav_content">
            <main>
                @yield('content')
            </main>

            <footer class="footer-admin mt-auto footer-light">
                <div class="container-xl px-4">
                    <div class="row">
                        <div class="col-md-6 small">{{ \App\Models\Setting::get('footer_text', 'Copyright © ' . config('app.name') . ' ' . date('Y')) }}</div>
                        <div class="col-md-6 text-md-end small"><a href="#!">Gizlilik</a> · <a href="#!">Şartlar</a></div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    {{-- Modallar --}}
    <div class="modal fade" id="modalDoviz" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-sm modal-dialog-centered"><div class="modal-content"><div class="modal-header bg-primary text-white py-2"><h6 class="modal-title small">Güncel Döviz Kurları</h6><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div><div class="modal-body p-0"><table class="table table-sm mb-0 small text-center"><tbody id="exchange-rates-body"><tr><td class="py-3">Yükleniyor...</td></tr></tbody></table></div></div></div></div>
    <div class="modal fade" id="modalNotlar" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content border-0 shadow"><div class="modal-header bg-warning py-2"><h6 class="modal-title small fw-bold text-dark">Kişisel Notlarım</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><div id="notes-list" class="mb-3" style="max-height: 300px; overflow-y: auto;"></div><div class="input-group"><input type="text" id="new-note-input" class="form-control form-control-sm" placeholder="Notunuzu yazın..."><button class="btn btn-sm btn-success" id="add-note-btn">Ekle</button></div></div></div></div></div>
    <div class="modal fade" id="modalDestek" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-sm modal-dialog-centered"><div class="modal-content"><div class="modal-header bg-info text-white py-2"><h6 class="modal-title small">Destek Hattı</h6><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div><div class="modal-body text-center small"><p class="mb-1 fw-bold">QDYS Qbilgi Yazılım Destek</p><p class="mb-1 text-primary fw-bold"><i class="fas fa-phone me-1"></i> 08508888888</p><p class="text-muted mb-0" style="font-size: 11px;">Hafta içi: 10:00 - 18:00</p></div></div></div></div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="{{ asset('js/scripts.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            feather.replace();

            // HAMBURGER MENÜ MOBİL & MASAÜSTÜ KONTROLÜ
            $('#sidebarToggle').on('click', function(e) {
                e.preventDefault();
                $('body').toggleClass('sidenav-toggled');
            });

            $(document).on('click', '.notification-item', function(e) {
                e.preventDefault();
                let nId = $(this).data('id'), tUrl = $(this).data('url'), item = $(this);
                $.post(`/admin/notifications/read/${nId}`, { _token: $('meta[name="csrf-token"]').attr('content') }, function() {
                    item.removeClass('notification-unread');
                    if(tUrl && tUrl !== '#') window.location.href = tUrl;
                }).fail(function() { if(tUrl && tUrl !== '#') window.location.href = tUrl; });
            });

            $('#modalDoviz').on('show.bs.modal', function () {
                $('#exchange-rates-body').html('<tr><td class="py-3">Yükleniyor...</td></tr>');
                $.get('/admin/get-exchange-rates', function(d) {
                    $('#exchange-rates-body').html(`<tr class="border-bottom"><td><b>DOLAR (USD)</b></td><td>${d.USD} ₺</td></tr><tr><td><b>EURO (EUR)</b></td><td>${d.EUR} ₺</td></tr>`);
                }).fail(function() { $('#exchange-rates-body').html('<tr><td class="py-3 text-danger">Kur alınamadı.</td></tr>'); });
            });

            function refreshNotes() {
                $.get('/admin/get-notes', function(data) {
                    let html = data.length === 0 ? '<div class="text-center text-muted small">Henüz not eklenmemiş.</div>' : data.map(n => `
                        <div class="p-2 border-bottom d-flex justify-content-between align-items-center small">
                            <div class="d-flex flex-column"><span>${n.content}</span><small class="text-muted" style="font-size: 9px;">${new Date(n.created_at).toLocaleDateString('tr-TR')}</small></div>
                            <button class="btn btn-sm btn-icon btn-transparent-dark text-danger delete-note-btn" data-id="${n.id}"><i data-feather="trash-2" style="width: 14px; height: 14px;"></i></button>
                        </div>`).join('');
                    $('#notes-list').html(html);
                    feather.replace();
                });
            }

            $('#modalNotlar').on('show.bs.modal', refreshNotes);

            $('#add-note-btn').click(function() {
                let content = $('#new-note-input').val();
                if(!content) return;
                $.post('/admin/add-note', { content: content, _token: $('meta[name="csrf-token"]').attr('content') }, function() {
                    $('#new-note-input').val(''); refreshNotes();
                });
            });

            $(document).on('click', '.delete-note-btn', function() {
                if(confirm('Silmek istediğinize emin misiniz?')) {
                    $.ajax({ url: `/admin/delete-note/${$(this).data('id')}`, type: 'DELETE', data: { _token: $('meta[name="csrf-token"]').attr('content') }, success: refreshNotes });
                }
            });

            @if(session('success')) Swal.fire({ position: 'center', icon: 'success', title: 'İşlem Başarılı!', text: "{{ session('success') }}", showConfirmButton: false, timer: 2000 }); @endif
            @if(session('error')) Swal.fire({ position: 'center', icon: 'warning', title: 'Dikkat!', text: "{{ session('error') }}", confirmButtonColor: "#d33" }); @endif
            @if(session('info')) Swal.fire({ icon: 'info', title: 'Bilgi', text: "{{ session('info') }}", confirmButtonColor: "#3085d6" }); @endif

            const body = $('body'), darkModeToggle = $('#darkModeToggle'), darkModeIcon = $('#darkModeIcon');
            if (localStorage.getItem('theme') === 'dark') { enableDarkMode(); }

            darkModeToggle.on('click', function() { body.hasClass('dark-mode') ? disableDarkMode() : enableDarkMode(); });

            function enableDarkMode() { body.addClass('dark-mode'); localStorage.setItem('theme', 'dark'); darkModeIcon.attr('data-feather', 'sun'); feather.replace(); }
            function disableDarkMode() { body.removeClass('dark-mode'); localStorage.setItem('theme', 'light'); darkModeIcon.attr('data-feather', 'moon'); feather.replace(); }
        });
    </script>
    @stack('scripts')
</body>
</html>