@extends('layouts.admin')

@section('content')
<header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
    <div class="container-fluid px-4">
        <div class="page-header-content">
            <div class="row align-items-center justify-content-between pt-3">
                <div class="col-auto mb-3">
                    <h1 class="page-header-title text-primary">
                        <div class="page-header-icon"><i data-feather="shield"></i></div>
                        Rol Bazlı Yetki ve Menü Yönetimi (RBAC)
                    </h1>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="container-fluid px-4">
    <form action="{{ route('admin.permissions.store') }}" method="POST">
        @csrf
        
        {{-- ROL SEÇİM ALANI --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body bg-light d-flex justify-content-between align-items-center py-3">
                <div class="d-flex align-items-center">
                    <span class="fw-bold small me-2 text-dark">Sistem Rolü:</span>
                    <select name="role_id" class="form-select form-select-sm shadow-sm border-primary fw-bold text-primary" style="width: 300px;" onchange="window.location.href='?role_id=' + this.value">
                        <option value="">-- Yönetilecek Rolü Seçin --</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ $selectedRoleId == $role->id ? 'selected' : '' }}>
                                {{ mb_strtoupper($role->name) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                @if($selectedRoleId)
                <div class="btn-group">
                    <button type="submit" class="btn btn-success btn-sm px-4 shadow fw-bold">
                        <i data-feather="save" class="me-1"></i> ROL YETKİLERİNİ KAYDET
                    </button>
                    <a href="{{ route('admin.permissions.index') }}" class="btn btn-danger text-white btn-sm px-4 ms-2 shadow">VAZGEÇ</a>
                </div>
                @endif
            </div>
        </div>

        @if($selectedRoleId)
            @php
                // Seçilen rolün JSON içindeki saf menü yetkilerini alıyoruz
                $targetRole = \App\Models\Role::find($selectedRoleId);
                $rawMenuPerms = $targetRole ? ($targetRole->menu_permissions ?? []) : [];
            @endphp

            <div class="row">
                
                {{-- SOL TARAF: MODÜL YETKİLERİ (VERİTABANINDAN) --}}
                <div class="col-lg-8 mb-4">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-dark text-white py-3">
                            <h6 class="m-0 fw-bold"><i class="fas fa-database me-2 text-warning"></i>Sistem Modülleri (Detaylı Yetki)</h6>
                        </div>
                        <div class="card-body p-0">
                            @php
                                // Sadece Modüller (Veritabanındaki isimler)
                                $moduleGroups = [
                                    'Müşteri & Satış' => ['customers', 'contacts', 'activities', 'requests', 'offers', 'offer_templates'],
                                    'Laboratuvar (LIMS)' => ['lims', 'sample_management', 'sample_transfers', 'sample_disposals', 'storage_locations', 'sample_preparations', 'test_management', 'reporting', 'methods', 'parameters'],
                                    'Planlama & Saha Operasyon' => ['planning', 'tasks'],
                                    'Kaynak Yönetimi' => ['materials', 'devices'],
                                    'Satın Alma & Lojistik' => ['purchase', 'suppliers', 'purchase_requests', 'purchase_offers', 'purchase_orders'],
                                    'Kalite (QMS)' => ['qms', 'qms_documents', 'qms_changes', 'qms_trainings', 'qms_plans', 'qms_requests', 'qms_my_trainings', 'qms_audits', 'qms_capas', 'qms_feedbacks', 'qms_risks', 'qms_emergency'],
                                    'Sistem Tanımları' => ['users', 'settings']
                                ];
                                $allModKeys = collect($moduleGroups)->flatten()->toArray();
                            @endphp

                            <div class="accordion accordion-flush" id="accordionModules">
                                @foreach($moduleGroups as $groupName => $keys)
                                    @php $gModules = $modules->whereIn('module_key', $keys); @endphp
                                    @if($gModules->count() > 0)
                                        <div class="accordion-item border-bottom">
                                            <h2 class="accordion-header">
                                                <button class="accordion-button collapsed fw-bold bg-light text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#colMod{{ Str::slug($groupName) }}">
                                                    <i class="fas fa-layer-group me-2 text-primary"></i> {{ $groupName }}
                                                </button>
                                            </h2>
                                            <div id="colMod{{ Str::slug($groupName) }}" class="accordion-collapse collapse" data-bs-parent="#accordionModules">
                                                <div class="accordion-body p-0">
                                                    <table class="table table-sm table-hover mb-0 align-middle text-center small">
                                                        <thead class="text-secondary" style="font-size: 0.7rem; background: #f8fafc;">
                                                            <tr>
                                                                <th class="text-start ps-4" width="30%">MODÜL ADI</th>
                                                                <th width="15%">GÖRÜNÜRLÜK</th>
                                                                <th width="10%">EKLE</th>
                                                                <th width="15%">GÜNCELLE</th>
                                                                <th width="15%">SİL</th>
                                                                <th width="15%">EXPORT</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($gModules as $module)
                                                                @php $perm = $permissions[$module->id] ?? null; @endphp
                                                                <tr>
                                                                    <td class="text-start ps-4">
                                                                        <div class="fw-bold">{{ $module->name }}</div>
                                                                        <code class="text-xs text-muted">{{ $module->module_key }}</code>
                                                                    </td>
                                                                    <td class="p-1"><select name="perms[{{ $module->id }}][view_level]" class="form-select form-select-sm {{ ($perm && $perm->view_level > 0) ? 'border-primary text-primary fw-bold' : '' }}"><option value="0">⛔ Yok</option><option value="1" {{ ($perm && $perm->view_level == 1) ? 'selected' : '' }}>👤 Kendi</option><option value="2" {{ ($perm && $perm->view_level == 2) ? 'selected' : '' }}>🏢 Dept.</option><option value="3" {{ ($perm && $perm->view_level == 3) ? 'selected' : '' }}>🌍 Tümü</option></select></td>
                                                                    <td class="p-1"><input type="checkbox" name="perms[{{ $module->id }}][can_create]" class="form-check-input" value="1" {{ ($perm && $perm->can_create) ? 'checked' : '' }}></td>
                                                                    <td class="p-1"><select name="perms[{{ $module->id }}][update_level]" class="form-select form-select-sm"><option value="0">⛔ Yok</option><option value="1" {{ ($perm && $perm->update_level == 1) ? 'selected' : '' }}>👤 Kendi</option><option value="2" {{ ($perm && $perm->update_level == 2) ? 'selected' : '' }}>🏢 Dept.</option><option value="3" {{ ($perm && $perm->update_level == 3) ? 'selected' : '' }}>🌍 Tümü</option></select></td>
                                                                    <td class="p-1"><select name="perms[{{ $module->id }}][delete_level]" class="form-select form-select-sm"><option value="0">⛔ Yok</option><option value="1" {{ ($perm && $perm->delete_level == 1) ? 'selected' : '' }}>👤 Kendi</option><option value="2" {{ ($perm && $perm->delete_level == 2) ? 'selected' : '' }}>🏢 Dept.</option><option value="3" {{ ($perm && $perm->delete_level == 3) ? 'selected' : '' }}>🌍 Tümü</option></select></td>
                                                                    <td class="p-1"><input type="checkbox" name="perms[{{ $module->id }}][can_export]" class="form-check-input" value="1" {{ ($perm && $perm->can_export) ? 'checked' : '' }}></td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach

                                {{-- Diğer Modüller (HATA DÜZELTİLDİ: Sütunlar tam olarak eklendi) --}}
                                @php $orphanModules = $modules->whereNotIn('module_key', $allModKeys); @endphp
                                @if($orphanModules->count() > 0)
                                    <div class="accordion-item border-0">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button collapsed fw-bold text-muted bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#colModOther">
                                                <i class="fas fa-archive me-2"></i> Diğer Modüller
                                            </button>
                                        </h2>
                                        <div id="colModOther" class="accordion-collapse collapse" data-bs-parent="#accordionModules">
                                            <div class="accordion-body p-0">
                                                <table class="table table-sm table-striped mb-0 align-middle text-center small">
                                                    <thead class="text-secondary" style="font-size: 0.7rem; background: #f8fafc;">
                                                        <tr>
                                                            <th class="text-start ps-4" width="30%">MODÜL ADI</th>
                                                            <th width="15%">GÖRÜNÜRLÜK</th>
                                                            <th width="10%">EKLE</th>
                                                            <th width="15%">GÜNCELLE</th>
                                                            <th width="15%">SİL</th>
                                                            <th width="15%">EXPORT</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($orphanModules as $module)
                                                            @php $perm = $permissions[$module->id] ?? null; @endphp
                                                            <tr>
                                                                <td class="text-start ps-4 fw-bold" width="30%">{{ $module->name }} <br><code class="text-muted fw-normal">{{ $module->module_key }}</code></td>
                                                                <td class="p-1"><select name="perms[{{ $module->id }}][view_level]" class="form-select form-select-sm {{ ($perm && $perm->view_level > 0) ? 'border-primary text-primary fw-bold' : '' }}"><option value="0">⛔ Yok</option><option value="1" {{ ($perm && $perm->view_level == 1) ? 'selected' : '' }}>👤 Kendi</option><option value="2" {{ ($perm && $perm->view_level == 2) ? 'selected' : '' }}>🏢 Dept.</option><option value="3" {{ ($perm && $perm->view_level == 3) ? 'selected' : '' }}>🌍 Tümü</option></select></td>
                                                                <td class="p-1"><input type="checkbox" name="perms[{{ $module->id }}][can_create]" class="form-check-input" value="1" {{ ($perm && $perm->can_create) ? 'checked' : '' }}></td>
                                                                <td class="p-1"><select name="perms[{{ $module->id }}][update_level]" class="form-select form-select-sm"><option value="0">⛔ Yok</option><option value="1" {{ ($perm && $perm->update_level == 1) ? 'selected' : '' }}>👤 Kendi</option><option value="2" {{ ($perm && $perm->update_level == 2) ? 'selected' : '' }}>🏢 Dept.</option><option value="3" {{ ($perm && $perm->update_level == 3) ? 'selected' : '' }}>🌍 Tümü</option></select></td>
                                                                <td class="p-1"><select name="perms[{{ $module->id }}][delete_level]" class="form-select form-select-sm"><option value="0">⛔ Yok</option><option value="1" {{ ($perm && $perm->delete_level == 1) ? 'selected' : '' }}>👤 Kendi</option><option value="2" {{ ($perm && $perm->delete_level == 2) ? 'selected' : '' }}>🏢 Dept.</option><option value="3" {{ ($perm && $perm->delete_level == 3) ? 'selected' : '' }}>🌍 Tümü</option></select></td>
                                                                <td class="p-1"><input type="checkbox" name="perms[{{ $module->id }}][can_export]" class="form-check-input" value="1" {{ ($perm && $perm->can_export) ? 'checked' : '' }}></td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SAĞ TARAF: SABİT MENÜ ERİŞİMLERİ (SADECE AÇ/KAPAT) --}}
                <div class="col-lg-4 mb-4">
                    <div class="card shadow-sm border-0 h-100 bg-white">
                        <div class="card-header bg-primary text-white py-3">
                            <h6 class="m-0 fw-bold"><i class="fas fa-bars me-2 text-warning"></i>Sabit Menü Erişimleri</h6>
                        </div>
                        <div class="card-body p-0">
                            <div class="alert alert-light border-bottom m-0 small text-muted rounded-0">
                                <i class="fas fa-info-circle me-1"></i> Bu menüler veritabanı modülü değildir. Sadece <strong>görünürlük</strong> izni gerektirir.
                            </div>

                            @php
                                $staticMenus = [
                                    'Haberleşme & Duyuru' => [
                                        'announcements_csb' => 'ÇŞB Duyuruları',
                                        'announcements_turkak' => 'TÜRKAK Duyuruları',
                                        'turkak_documents' => 'Asist Dokümanları',
                                        'bots' => 'Robot Yönetimi'
                                    ],
                                    'Sistem & Loglar' => [
                                        'personnel' => 'Personel Listesi',
                                        'departments' => 'Departmanlar',
                                        'permissions' => 'Yetki & Roller',
                                        'logs' => 'İşlem Kayıtları (Log)',
                                        'definitions' => 'Sistem Tanımları'
                                    ]
                                ];
                            @endphp

                            @foreach($staticMenus as $group => $items)
                                <div class="bg-light px-3 py-2 border-bottom fw-bold text-dark" style="font-size: 0.8rem;">
                                    {{ $group }}
                                </div>
                                <ul class="list-group list-group-flush mb-0">
                                    @foreach($items as $key => $name)
                                        <li class="list-group-item d-flex justify-content-between align-items-center py-2 px-3 hover-bg-light">
                                            <div>
                                                <div class="fw-bold text-secondary" style="font-size: 0.85rem;">{{ $name }}</div>
                                                <div class="text-xs text-muted" style="font-size: 0.65rem;">{{ $key }}</div>
                                            </div>
                                            <div class="form-check form-switch m-0">
                                                <input class="form-check-input" type="checkbox" role="switch" name="menu_perms[{{ $key }}]" value="1" id="menu_{{ $key }}" {{ isset($rawMenuPerms[$key]) && $rawMenuPerms[$key] == 1 ? 'checked' : '' }}>
                                                <label class="form-check-label visually-hidden" for="menu_{{ $key }}"></label>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            @endforeach

                        </div>
                    </div>
                </div>

            </div>
        @else
            <div class="alert alert-info shadow-sm d-flex align-items-center p-4 mt-3">
                <i data-feather="users" class="me-3 text-primary" style="width: 32px; height: 32px;"></i>
                <div>
                    <h5 class="mb-1 fw-bold">Rol Seçimi Gerekli</h5>
                    <p class="mb-0 small">Modül yetkilerini ve menü görünürlüklerini düzenlemek için lütfen yukarıdaki listeden bir sistem rolü (örn: Satış Uzmanı, Laboratuvar) seçiniz.</p>
                </div>
            </div>
        @endif

    </form>
</div>

@push('css')
<style>
    .accordion-button:not(.collapsed) { color: #000; box-shadow: none; background-color: #e2e8f0; }
    .form-select-sm { font-size: 0.7rem; height: 30px; border-radius: 4px; }
    .table td { vertical-align: middle; padding: 0.5rem; border-color: #f1f5f9; }
    .form-check-input[type="checkbox"]:not(.form-switch .form-check-input) { width: 1.15rem; height: 1.15rem; cursor: pointer; margin: 0 auto; display: block; }
    .form-switch .form-check-input { cursor: pointer; width: 2.5em; height: 1.2em; }
    .hover-bg-light:hover { background-color: #f8fafc !important; }
</style>
@endpush
@endsection