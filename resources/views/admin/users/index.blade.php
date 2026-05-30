@extends('layouts.admin')

@section('title', 'Kullanıcı Yönetimi')

@push('css')
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <style>
        .action-icon { cursor: pointer; }
        /* Role Modal Styles */
        #rolesTableBody .btn-xs { padding: 0.1rem 0.3rem; font-size: 0.75rem; }
    </style>
@endpush

@section('content')
<header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
    <div class="container-fluid px-4">
        <div class="page-header-content">
            <div class="row align-items-center justify-content-between pt-3">
                <div class="col-auto mb-3">
                    <h1 class="page-header-title text-primary">
                        <div class="page-header-icon"><i data-feather="users"></i></div>
                        Kullanıcı Yönetimi
                    </h1>
                </div>
                <div class="col-12 col-xl-auto mb-3">
                    {{-- ROLLER BUTONU EKLENDİ --}}
                    <button type="button" class="btn btn-sm btn-info shadow-sm text-white me-2" data-bs-toggle="modal" data-bs-target="#rolesModal" onclick="loadRoles()">
                        <i class="me-1" data-feather="shield"></i>
                        Rolleri Yönet
                    </button>
                    
                    <a class="btn btn-sm btn-primary shadow-sm" href="{{ route('admin.users.create') }}">
                        <i class="me-1" data-feather="user-plus"></i>
                        Yeni Kullanıcı Ekle
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="container-fluid px-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-start-lg shadow-sm" role="alert">
            <i class="me-2" data-feather="check-circle"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-none border text-nowrap">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="datatablesSimple" class="table table-hover mb-0">
                    <thead class="bg-light text-uppercase">
                        <tr>
                            <th class="ps-3 py-3">Ad Soyad / Ünvan</th>
                            <th>E-posta</th>
                            <th width="100">Durum</th>
                            <th>Rol</th>
                            <th>Kayıt Tarihi</th>
                            <th class="text-center" width="120">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td class="ps-3">
                                <div class="d-flex align-items-center">
                                    <div class="avatar me-2">
                                        <img class="avatar-img img-fluid shadow-sm border rounded-circle" 
                                             src="{{ $user->profile_photo ? asset($user->profile_photo) : asset('assets/img/illustrations/profiles/profile-1.png') }}" 
                                             style="object-fit: cover; width: 40px; height: 40px;" />
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">{{ $user->name }}</div>
                                        <div class="text-muted small">{{ $user->title ?? '@'.$user->username }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="small">{{ $user->email }}</div>
                                <div class="text-muted small" style="font-size: 0.7rem;">{{ $user->mobile_phone }}</div>
                            </td>
                            <td>
                                @if($user->is_active)
                                    <span class="badge bg-success-soft text-success border border-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary-soft text-secondary border">Pasif</span>
                                @endif
                            </td>
                            <td>
                                @foreach($user->getRoleNames() as $role)
                                    <span class="badge {{ $role == 'admin' ? 'bg-danger-soft text-danger' : 'bg-primary-soft text-primary' }}">
                                        {{ $role }}
                                    </span>
                                @endforeach
                            </td>
                            <td>
                                <div class="small text-muted">{{ $user->created_at->format('d.m.Y') }}</div>
                                <div class="text-muted" style="font-size: 0.65rem;">{{ $user->created_at->format('H:i') }}</div>
                            </td>
                            <td class="text-center">

                                <button class="btn btn-sm btn-outline-primary" 
            onclick="editUserRoles({{ $user->id }})" 
            data-bs-toggle="modal" data-bs-target="#userRolesModal">
        <i class="fas fa-user-tag"></i> Roller
    </button>
                                <a class="btn btn-datatable btn-icon btn-transparent-dark me-2 shadow-none" href="{{ route('admin.users.edit', $user->id) }}" title="Düzenle">
                                    <i data-feather="edit"></i>
                                </a>

                                <form action="{{ route('admin.users.toggle', $user->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-datatable btn-icon btn-transparent-dark shadow-none" type="submit" 
                                            title="{{ $user->is_active ? 'Pasife Al' : 'Aktife Al' }}">
                                        @if($user->is_active)
                                            <i data-feather="toggle-right" class="text-success"></i>
                                        @else
                                            <i data-feather="toggle-left" class="text-muted"></i>
                                        @endif
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- ROLLER MODAL --}}
<div class="modal fade" id="rolesModal" tabindex="-1" aria-labelledby="rolesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="rolesModalLabel"><i class="me-2" data-feather="shield"></i> Sistem Rolleri Yönetimi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="text-muted mb-0">Tanımlı Roller</h6>
                    <button class="btn btn-sm btn-success shadow-sm" onclick="showAddRoleForm()">
                        <i class="me-1" data-feather="plus"></i> Yeni Rol Ekle
                    </button>
                </div>

                {{-- Yeni/Düzenleme Form Alanı --}}
                <div id="roleFormArea" class="card bg-light border-0 mb-4 d-none">
                    <div class="card-body p-3">
                        <h6 id="roleFormTitle" class="small fw-bold text-uppercase mb-2">Yeni Rol Ekle</h6>
                        <form id="roleForm">
                            <input type="hidden" id="role_id">
                            <div class="row g-2">
                                <div class="col-sm-8">
                                    <input type="text" id="role_name" class="form-control form-control-sm" placeholder="Rol Adı (örn: supervisor)" required>
                                </div>
                                <div class="col-sm-4 d-flex gap-1">
                                    <button class="btn btn-sm btn-primary w-100" type="submit">Kaydet</button>
                                    <button class="btn btn-sm btn-secondary w-100" type="button" onclick="hideRoleForm()">Vazgeç</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-sm table-hover border">
                        <thead class="bg-light fw-bold">
                            <tr>
                                <th width="50">ID</th>
                                <th>Rol Adı</th>
                                <th>Guard</th>
                                <th width="100" class="text-center">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody id="rolesTableBody">
                            {{-- JS İLE DOLACAK --}}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="userRolesModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Rolleri Yönet</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="rolesForm">
                    @csrf
                    <input type="hidden" id="editUserId" name="user_id">
                    <div class="form-group">
                        <label>Rolleri Seçin:</label>
                        @foreach(\Spatie\Permission\Models\Role::all() as $role)
                            <div class="form-check">
                                <input class="form-check-input role-checkbox" type="checkbox" name="roles[]" value="{{ $role->name }}" id="role_{{ $role->id }}">
                                <label class="form-check-label" for="role_{{ $role->id }}">
                                    {{ $role->name }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="saveRoles()">Kaydet</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
    <script>
        window.addEventListener('DOMContentLoaded', event => {
            const datatablesSimple = document.getElementById('datatablesSimple');
            if (datatablesSimple) {
                new simpleDatatables.DataTable(datatablesSimple, {
                    labels: {
                        placeholder: "Ara...",
                        perPage: "kayıt göster",
                        noRows: "Kayıt bulunamadı",
                        info: "{rows} kayıttan {start} - {end} arası",
                    }
                });
            }
        });

        // ROLE FUNCTIONS
        function loadRoles() {
            $.get("{{ route('admin.roles.index') }}", function(data) {
                let html = '';
                data.forEach(role => {
                    html += `
                        <tr>
                            <td class="small">${role.id}</td>
                            <td><span class="badge bg-primary-soft text-primary border border-primary">${role.name}</span></td>
                            <td class="small text-muted">${role.guard_name}</td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <button class="btn btn-datatable btn-icon btn-transparent-dark shadow-none" onclick="editRole(${role.id}, '${role.name}')" title="Düzenle">
                                        <i class="text-primary" data-feather="edit-2" style="width:14px; height:14px;"></i>
                                    </button>
                                    ${role.name !== 'admin' ? `
                                    <button class="btn btn-datatable btn-icon btn-transparent-dark shadow-none" onclick="deleteRole(${role.id})" title="Sil">
                                        <i class="text-danger" data-feather="trash-2" style="width:14px; height:14px;"></i>
                                    </button>` : ''}
                                </div>
                            </td>
                        </tr>`;
                });
                $('#rolesTableBody').html(html);
                // Feather ikonlarını yeniden işle
                feather.replace();
            });
        }

        function showAddRoleForm() {
            $('#roleFormTitle').text('Yeni Rol Ekle');
            $('#role_id').val('');
            $('#role_name').val('');
            $('#roleFormArea').removeClass('d-none').hide().fadeIn();
            $('#role_name').focus();
        }

        function hideRoleForm() {
            $('#roleFormArea').fadeOut(function() { $(this).addClass('d-none'); });
        }

        function editRole(id, name) {
            $('#roleFormTitle').text('Rol Düzenle');
            $('#role_id').val(id);
            $('#role_name').val(name);
            $('#roleFormArea').removeClass('d-none').hide().fadeIn();
            $('#role_name').focus();
        }

        $('#roleForm').on('submit', function(e) {
            e.preventDefault();
            let id = $('#role_id').val();
            let name = $('#role_name').val();
            let url = id ? `/admin/roles/${id}` : "{{ route('admin.roles.store') }}";
            let type = id ? "PUT" : "POST";

            $.ajax({
                url: url,
                type: type,
                data: {
                    name: name,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    hideRoleForm();
                    loadRoles();
                    if(typeof toastr !== 'undefined') toastr.success(response.success);
                    else alert(response.success);
                },
                error: function(xhr) {
                    let msg = xhr.responseJSON.message || "Hata oluştu";
                    if(typeof toastr !== 'undefined') toastr.error(msg);
                    else alert(msg);
                }
            });
        });

        function deleteRole(id) {
            if(confirm('Bu rolü silmek istediğinize emin misiniz?')) {
                $.ajax({
                    url: `/admin/roles/${id}`,
                    type: 'DELETE',
                    data: { _token: "{{ csrf_token() }}" },
                    success: function(response) {
                        loadRoles();
                        if(typeof toastr !== 'undefined') toastr.success(response.success);
                    }
                });
            }
        }

        function editUserRoles(userId) {
    $('#editUserId').val(userId);
    // Rolleri JSON olarak çek
    $.get(`/admin/users/${userId}/roles`, function(data) {
        $('.role-checkbox').prop('checked', false); // Önce temizle
        data.forEach(roleName => {
            $(`input[value="${roleName}"]`).prop('checked', true); // Eşleşenleri işaretle
        });
    });
}

function saveRoles() {
    let userId = $('#editUserId').val();
    $.ajax({
        url: `/admin/users/${userId}/roles`,
        type: 'POST',
        data: $('#rolesForm').serialize(),
        success: function(response) {
            $('#userRolesModal').modal('hide');
            toastr.success(response.success);
            location.reload(); // Değişikliklerin yansıması için sayfayı yenile
        }
    });
}
    </script>
@endpush