@extends('layouts.admin')

@push('css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
@endpush

@section('content')
<header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
    <div class="container-fluid px-4">
        <div class="page-header-content">
            <div class="row align-items-center justify-content-between pt-3">
                <div class="col-auto mb-3">
                    <h1 class="page-header-title text-primary">
                        <div class="page-header-icon"><i data-feather="briefcase"></i></div>
                        Departman Yönetimi
                    </h1>
                </div>
                <div class="col-12 col-xl-auto mb-3">
                    <button class="btn btn-sm btn-primary shadow-sm" type="button" data-bs-toggle="modal" data-bs-target="#createDepartmentModal">
                        <i class="me-1" data-feather="plus"></i> Yeni Departman Ekle
                    </button>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="container-fluid px-4">
    {{-- Departman Tablosu --}}
    <div class="card shadow-none border mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 small">
                    <thead class="bg-light text-uppercase">
                        <tr>
                            <th class="ps-3 py-3" width="50">#</th>
                            <th>Departman Adı (Personel Listesi İçin Tıklayın)</th>
                            <th>Kodu</th>
                            <th width="120">Durum</th>
                            <th class="text-center" width="100">İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($departments as $dept)
                        <tr>
                            <td class="ps-3">{{ $loop->iteration }}</td>
                            <td>
                                {{-- ONCLICK YERİNE DATA ATTRIBUTES KULLANDIK --}}
                                <a href="javascript:void(0)" 
                                   class="btn-load-users fw-bold text-primary text-decoration-none"
                                   data-id="{{ $dept->id }}"
                                   data-name="{{ $dept->name }}">
                                    <i class="me-1" data-feather="users" style="width: 14px;"></i>
                                    {{ $dept->name }}
                                </a>
                            </td>
                            <td><span class="badge bg-light text-dark border">{{ $dept->code }}</span></td>
                            <td>
                                <span class="badge {{ $dept->is_active ? 'bg-success-soft text-success' : 'bg-danger-soft text-danger' }}">
                                    {{ $dept->is_active ? 'Aktif' : 'Pasif' }}
                                </span>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-datatable btn-icon btn-transparent-dark me-1" data-bs-toggle="modal" data-bs-target="#editModal{{ $dept->id }}">
                                    <i data-feather="edit"></i>
                                </button>
                                <form action="{{ route('admin.departments.destroy', $dept->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-datatable btn-icon btn-transparent-dark text-danger shadow-none" onclick="return confirm('Silmek istediğinize emin misiniz?')">
                                        <i data-feather="trash-2"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        {{-- DÜZENLEME MODALI --}}
                        <div class="modal fade" id="editModal{{ $dept->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content text-dark">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Departman Düzenle: {{ $dept->name }}</h5>
                                        <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('admin.departments.update', $dept->id) }}" method="POST">
                                        @csrf @method('PUT')
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="small mb-1">Departman Adı</label>
                                                <input class="form-control" name="name" type="text" value="{{ $dept->name }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="small mb-1">Departman Kodu</label>
                                                <input class="form-control" name="code" type="text" value="{{ $dept->code }}">
                                            </div>
                                            <div class="form-check form-switch mt-2">
                                                <input type="hidden" name="is_active" value="0">
                                                <input class="form-check-input" type="checkbox" name="is_active" id="activeSwitch{{ $dept->id }}" value="1" {{ $dept->is_active ? 'checked' : '' }}>
                                                <label class="form-check-label fw-bold" for="activeSwitch{{ $dept->id }}">Departman Aktif</label>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-top-0">
                                            <button class="btn btn-light btn-sm" type="button" data-bs-dismiss="modal">İptal</button>
                                            <button class="btn btn-primary btn-sm" type="submit">Güncelle</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ALT BÖLÜM --}}
    <div id="department-details-section" style="display: none;">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="mb-0 text-dark fw-700" id="selected-dept-title">Departman Personelleri</h5>
            <button class="btn btn-sm btn-light border text-danger shadow-none" onclick="$('#department-details-section').slideUp()">Kapat</button>
        </div>
        <div class="row">
            <div class="col-xl-4 col-lg-5">
                <div class="card shadow-none border mb-4">
                    <div class="card-header bg-light py-2 fw-bold small text-uppercase">Personel Listesi</div>
                    <div class="list-group list-group-flush small" id="user-list-container" style="max-height: 500px; overflow-y: auto;"></div>
                </div>
            </div>
            <div class="col-xl-8 col-lg-7">
                <div class="card shadow-none border mb-4" id="user-detail-card" style="min-height: 400px;">
                    <div class="card-body d-flex align-items-center justify-content-center text-muted text-center">
                        <div>
                            <i class="mb-3 text-light-blue" data-feather="mouse-pointer" style="width: 48px; height: 48px;"></i>
                            <p>Detayları görmek için soldan bir personel seçiniz.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- YENİ DEPARTMAN EKLEME MODALI --}}
<div class="modal fade" id="createDepartmentModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content text-dark">
            <div class="modal-header">
                <h5 class="modal-title">Yeni Departman Ekle</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.departments.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="small mb-1">Departman Adı</label>
                        <input class="form-control" name="name" type="text" placeholder="Örn: Muhasebe" required>
                    </div>
                    <div class="mb-3">
                        <label class="small mb-1">Departman Kodu</label>
                        <input class="form-control" name="code" type="text" placeholder="Örn: MHSB">
                    </div>
                </div>
                <div class="modal-footer border-top-0">
                    <button class="btn btn-light btn-sm" type="button" data-bs-dismiss="modal">İptal</button>
                    <button class="btn btn-primary btn-sm" type="submit">Kaydet</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
    /** Toastr Yapılandırması **/
    toastr.options = {
        "closeButton": true,
        "progressBar": true,
        "positionClass": "toast-bottom-right",
    };

    /** Session Bildirimleri (Editörü kızdırmayan yöntem) **/
    const successMsg = "{{ session('success') }}";
    const errorMsg = "{{ session('error') }}";

    if (successMsg) toastr.success(successMsg);
    if (errorMsg) toastr.error(errorMsg);

    /** Departman Tıklama Olayı **/
    $(document).on('click', '.btn-load-users', function() {
        const id = $(this).data('id');
        const name = $(this).data('name');
        loadDepartmentUsers(id, name);
    });

    function loadDepartmentUsers(deptId, deptName) {
        $('#selected-dept-title').text(deptName + ' - Personel Listesi');
        $('#department-details-section').fadeIn();
        $('#user-list-container').html('<div class="p-4 text-center"><div class="spinner-border spinner-border-sm text-primary"></div></div>');
        
        $.get('/admin/departments/' + deptId + '/users', function(data) {
            let html = '';
            if(data.length > 0) {
                data.forEach(user => {
                    let photo = '';
                    if (user.profile_photo) {
                        photo = user.profile_photo.indexOf('http') === 0 ? user.profile_photo : '/' + user.profile_photo;
                    } else {
                        photo = '/assets/img/illustrations/profiles/profile-1.png';
                    }

                    html += `
                        <a href="javascript:void(0)" onclick="loadUserDetail(${user.id})" class="list-group-item list-group-item-action py-3 border-start-0 border-end-0">
                            <div class="d-flex align-items-center">
                                <img src="${photo}" class="avatar me-3 border shadow-sm" style="width:35px; height:35px; border-radius:50%; object-fit:cover;" onerror="this.src='/assets/img/illustrations/profiles/profile-1.png';">
                                <div class="flex-grow-1">
                                    <div class="fw-bold text-dark">${user.name}</div>
                                    <div class="text-muted small">${user.title || 'Ünvan Belirtilmedi'}</div>
                                </div>
                                <i data-feather="chevron-right" style="width: 14px;"></i>
                            </div>
                        </a>`;
                });
            } else {
                html = '<div class="p-4 text-center text-muted">Bu departmana kayıtlı personel bulunamadı.</div>';
            }
            $('#user-list-container').html(html);
            feather.replace();
        });
    }

    function loadUserDetail(userId) {
        $('#user-detail-card').html('<div class="card-body d-flex align-items-center justify-content-center"><div class="spinner-border text-primary"></div></div>');
        $.get('/admin/users/' + userId + '/quick-view', function(data) {
            $('#user-detail-card').html(data);
            feather.replace();
        });
    }
</script>
@endpush