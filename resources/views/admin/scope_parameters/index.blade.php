@extends('layouts.admin')

@section('title', 'Kapsam ve Analiz Parametreleri')

@push('css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<style>
    :root {
        --primary: #0061f2;
        --primary-light: #e8f0fe;
        --success: #00ac69;
        --danger: #e81500;
        --warning: #f4a100;
        --border-color: #e0e5ec;
        --bg-soft: #f8fafc;
        --text-muted: #6b7280;
    }

    /* GENEL TABLO STİLLERİ */
    .param-table {
        font-size: 0.8rem;
        border-collapse: separate;
        border-spacing: 0;
    }
    
    .param-table thead th {
        background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 2px solid var(--primary);
        padding: 0.75rem 0.5rem;
        font-weight: 600;
        color: #374151;
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 0.3px;
        white-space: nowrap;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    
    .param-table tbody tr {
        transition: all 0.15s ease;
    }
    
    .param-table tbody tr:hover {
        background-color: var(--primary-light) !important;
    }
    
    .param-table tbody tr:nth-child(even) {
        background-color: #fafbfc;
    }
    
    .param-table td {
        padding: 0;
        vertical-align: middle;
        border-bottom: 1px solid var(--border-color);
    }

    /* INPUT STİLLERİ */
    .grid-input {
        font-size: 0.8rem !important;
        border: none !important;
        border-radius: 0 !important;
        padding: 0.6rem 0.75rem !important;
        background: transparent !important;
        transition: all 0.15s ease;
        height: auto !important;
    }
    
    .grid-input:focus {
        background-color: #fff !important;
        box-shadow: inset 0 0 0 2px var(--primary) !important;
        outline: none !important;
    }
    
    .grid-input::placeholder {
        color: #9ca3af;
        font-style: italic;
    }

    /* KOLON GRUPLARI */
    .col-group-info { background-color: #f0f9ff !important; }
    .col-group-limits { background-color: #fefce8 !important; }
    .col-group-method { background-color: #f0fdf4 !important; }
    .col-group-price { background-color: #fef2f2 !important; }
    .col-group-status { background-color: #f5f3ff !important; }

    /* BAŞLIK GRUPLARI */
    .th-group-info { border-top: 3px solid #0ea5e9 !important; }
    .th-group-limits { border-top: 3px solid #eab308 !important; }
    .th-group-method { border-top: 3px solid #22c55e !important; }
    .th-group-price { border-top: 3px solid #ef4444 !important; }
    .th-group-status { border-top: 3px solid #8b5cf6 !important; }

    /* CHECKBOX STİLLERİ */
    .center-check {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100%;
        min-height: 40px;
    }
    
    .form-check-input {
        width: 1.1em;
        height: 1.1em;
        cursor: pointer;
    }
    
    .form-check-input:checked {
        background-color: var(--primary);
        border-color: var(--primary);
    }

    /* SÜRE INPUT GRUBU */
    .duration-group {
        display: flex;
        align-items: center;
        gap: 2px;
        padding: 0.25rem;
    }
    
    .duration-group input {
        width: 50px !important;
        text-align: center;
        padding: 0.4rem !important;
        border: 1px solid var(--border-color) !important;
        border-radius: 4px 0 0 4px !important;
        font-size: 0.75rem !important;
    }
    
    .duration-group select {
        width: 65px !important;
        padding: 0.4rem 0.25rem !important;
        border: 1px solid var(--border-color) !important;
        border-left: none !important;
        border-radius: 0 4px 4px 0 !important;
        font-size: 0.7rem !important;
        background-color: #f8fafc;
    }

    /* TAB STİLLERİ */
    .nav-tabs {
        border-bottom: none;
        gap: 0.25rem;
    }
    
    .nav-tabs .nav-link {
        border: 1px solid var(--border-color);
        border-bottom: none;
        border-radius: 8px 8px 0 0;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        color: var(--text-muted);
        background: #f8fafc;
        transition: all 0.2s ease;
    }
    
    .nav-tabs .nav-link:hover {
        background: #fff;
        color: var(--primary);
    }
    
    .nav-tabs .nav-link.active {
        background: #fff;
        border-top: 3px solid var(--primary);
        color: var(--primary) !important;
        border-bottom: 1px solid #fff;
        margin-bottom: -1px;
    }

    /* KART STİLLERİ */
    .scope-selector-card {
        background: linear-gradient(135deg, #fff 0%, #f8fafc 100%);
        border: 1px solid var(--border-color);
        border-left: 4px solid var(--primary);
        border-radius: 8px;
    }

    /* SAĞ PANEL */
    .table-management-panel {
        background: linear-gradient(180deg, #f8fafc 0%, #fff 100%);
    }
    
    .table-management-panel .panel-header {
        background: linear-gradient(135deg, var(--primary) 0%, #0052cc 100%);
        color: #fff;
        padding: 1rem;
        border-radius: 8px 8px 0 0;
    }

    /* BUTONLAR */
    .btn-save-main {
        background: linear-gradient(135deg, var(--success) 0%, #059669 100%);
        border: none;
        padding: 0.75rem 2rem;
        font-weight: 600;
        letter-spacing: 0.5px;
        box-shadow: 0 4px 12px rgba(0, 172, 105, 0.3);
        transition: all 0.2s ease;
    }
    
    .btn-save-main:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0, 172, 105, 0.4);
    }

    .btn-new-param {
        border: 2px dashed var(--primary);
        color: var(--primary);
        background: transparent;
        font-weight: 600;
    }
    
    .btn-new-param:hover {
        background: var(--primary-light);
        border-style: solid;
    }

    .btn-orange {
        background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
        border: none;
        color: #fff;
    }

    /* YENİ SATIR STİLİ */
    .new-row {
        background: linear-gradient(90deg, #fef3c7 0%, #fefce8 100%) !important;
        animation: highlight 0.5s ease;
    }
    
    @keyframes highlight {
        0% { background-color: #fde047; }
        100% { background-color: #fef3c7; }
    }

    /* DİSABLED INPUT */
    input[readonly], input[disabled] {
        background-color: #f3f4f6 !important;
        cursor: not-allowed;
        color: #9ca3af;
    }

    /* SCROLLBAR */
    .table-responsive::-webkit-scrollbar {
        height: 8px;
        width: 8px;
    }
    
    .table-responsive::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 4px;
    }
    
    .table-responsive::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 4px;
    }
    
    .table-responsive::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    /* SİLME BUTONU */
    .delete-param-btn {
        opacity: 0.5;
        transition: all 0.2s ease;
    }
    
    .delete-param-btn:hover {
        opacity: 1;
        transform: scale(1.2);
    }

    /* MİNİMUM GENİŞLİKLER */
    .col-name { min-width: 220px; }
    .col-category { min-width: 130px; }
    .col-unit { min-width: 70px; }
    .col-ref { min-width: 80px; }
    .col-limit { min-width: 60px; }
    .col-duration { min-width: 120px; }
    .col-check { width: 40px; }
    .col-method { min-width: 180px; }
    .col-technique { min-width: 120px; }
    .col-storage { min-width: 100px; }
    .col-price { min-width: 90px; }

    /* RESPONSIVE İYİLEŞTİRMELER */
    @media (max-width: 1400px) {
        .param-table {
            font-size: 0.75rem;
        }
        .grid-input {
            font-size: 0.75rem !important;
            padding: 0.5rem !important;
        }
    }
</style>
@endpush

@section('content')
@php
    $isAdmin = auth()->user()->hasRole('admin'); 
@endphp

<div class="container-fluid px-4 mt-4">
    
    {{-- METOT DATALIST --}}
    <datalist id="approvedMethodsList">
        @foreach($methods as $m)
            <option value="{{ $m->code }} - {{ $m->name }}">
        @endforeach
    </datalist>

    {{-- ÜST SEÇİM ALANI --}}
    <div class="scope-selector-card mb-4 p-4 shadow-sm">
        <div class="row align-items-center">
            <div class="col-lg-5 col-md-5">
                <label class="form-label fw-bold text-primary mb-2">
                    <i class="fas fa-layer-group me-2"></i>Kapsam Tipi Seçiniz
                </label>
                <select id="scopeSelector" class="form-select form-select-lg border-primary shadow-none">
                    <option value="">-- Kapsam Seçin --</option>
                    @foreach($scopeTypes as $type)
                        <option value="{{ $type->id }}">{{ $type->name }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="col-lg-7 col-md-7 text-md-end mt-3 mt-md-0 d-flex justify-content-md-end align-items-end gap-2 flex-wrap">
                
                {{-- YENİ EKLENEN ARAMA KUTUSU (Başlangıçta Gizli) --}}
                <div id="searchContainer" style="display: none; min-width: 250px;" class="me-auto me-md-2">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-primary text-primary">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" id="paramSearch" class="form-control border-primary shadow-none" placeholder="Tabloda parametre ara...">
                    </div>
                </div>

                <a href="{{ route('admin.scope-parameters.report.all') }}" class="btn btn-danger shadow-sm" target="_blank">
                    <i class="fas fa-file-pdf me-1"></i> Tüm Kapsam Rapor
                </a>
                <button class="btn btn-outline-secondary" onclick="location.reload()">
                    <i class="fas fa-sync me-1"></i> Yenile
                </button>
            </div>
        </div>
    </div>

    {{-- ANA İÇERİK --}}
    <div id="mainContent" style="display: none;">
        
        {{-- TAB MENÜSÜ --}}
        <ul class="nav nav-tabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" data-bs-toggle="tab" href="#tabParams">
                    <i class="fas fa-list-ul me-2"></i>Kapsam Parametreleri
                </a>
            </li>
            @if($isAdmin) 
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#tabTables">
                    <i class="fas fa-table me-2"></i>Kapsam Tabloları
                </a>
            </li>
            @endif
        </ul>

        {{-- TAB İÇERİĞİ --}}
        <div class="tab-content border bg-white rounded-bottom shadow-sm">
            
            {{-- TAB 1: PARAMETRELER --}}
            <div class="tab-pane fade show active" id="tabParams">
                <div class="row g-0">
                    
                    {{-- SOL: PARAMETRE TABLOSU --}}
                    <div class="{{ $isAdmin ? 'col-xl-9' : 'col-xl-12' }}">
                        <form id="paramForm">
                            @csrf
                            <input type="hidden" name="scope_type_id" id="hiddenTypeId">
                            
                            <div class="table-responsive" style="max-height: 70vh; overflow: auto;">
                                <table class="table param-table mb-0" id="paramsTable">
                                    <thead>
                                        <tr>
                                            {{-- GENEL --}}
                                            <th class="text-center col-check" style="min-width: 40px;">
                                                @if($isAdmin)
                                                <input type="checkbox" id="checkAll" class="form-check-input" title="Tümünü Seç">
                                                @else
                                                #
                                                @endif
                                            </th>
                                            @if($isAdmin)
                                            <th class="text-center col-check th-group-info" style="min-width: 40px;">
                                                <i class="fas fa-trash text-danger"></i>
                                            </th>
                                            @endif
                                            
                                            {{-- BİLGİ GRUBU --}}
                                            <th class="col-name th-group-info">Parametre Adı</th>
                                            <th class="col-category th-group-info">Kapsam Türü</th>
                                            <th class="col-unit th-group-info">Birim</th>
                                            <th class="col-ref th-group-info">Std. Ref.</th>
                                            
                                            {{-- LİMİT GRUBU --}}
                                            <th class="col-limit text-center th-group-limits">Min</th>
                                            <th class="col-limit text-center th-group-limits">Max</th>
                                            <th class="col-duration text-center th-group-limits">Süre</th>
                                            <th class="col-check text-center th-group-limits" title="Acil Analiz">
                                                <i class="fas fa-bolt text-warning"></i>
                                            </th>
                                            <th class="col-check text-center th-group-limits" title="Akredite">Akr.</th>
                                            
                                            {{-- METOT GRUBU --}}
                                            <th class="col-method th-group-method">Metot (Seçiniz)</th>
                                            <th class="col-technique th-group-method">Teknikler</th>
                                            <th class="col-storage th-group-method">Saklama</th>
                                            
                                            {{-- FİYAT GRUBU --}}
                                            <th class="col-price text-end th-group-price">Bak. Fyt.</th>
                                            <th class="col-price text-end th-group-price">Dış Fyt.</th>
                                            
                                            {{-- DURUM GRUBU --}}
                                            <th class="col-check text-center th-group-status" title="Numune Gerekli">N?</th>
                                            <th class="col-check text-center th-group-status">Aktif</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </form>
                        
                        {{-- ALT BUTONLAR --}}
                        <div class="p-3 bg-light border-top d-flex justify-content-between align-items-center">
                            <button type="button" class="btn btn-new-param px-4" id="newParamRow">
                                <i class="fas fa-plus me-2"></i> Yeni Parametre Ekle
                            </button>
                            <button type="button" class="btn btn-success btn-save-main text-white" id="saveParams">
                                <i class="fas fa-save me-2"></i> DEĞİŞİKLİKLERİ KAYDET
                            </button>
                        </div>
                    </div>

                    {{-- SAĞ: TABLO YÖNETİMİ --}}
                    @if($isAdmin)
                    <div class="col-xl-3 table-management-panel border-start">
                        <div class="sticky-top" style="top: 0;">
                            
                            {{-- PANEL BAŞLIĞI --}}
                            <div class="panel-header d-flex align-items-center justify-content-between">
                                <h6 class="mb-0 fw-bold">
                                    <i class="fas fa-cog me-2"></i>Tablo Yönetimi
                                </h6>
                                <button type="button" class="btn btn-sm btn-orange shadow-sm" id="removeFromTableBtn">
                                    <i class="fas fa-minus-circle me-1"></i> Çıkart
                                </button>
                            </div>
                            
                            {{-- TABLO SEÇİMİ --}}
                            <div class="p-3">
                                <label class="form-label small fw-bold text-muted mb-2">Tablo Seçiniz</label>
                                <div class="input-group">
                                    <select id="targetTableSelector" class="form-select border-primary">
                                        <option value="">Tablo Seçiniz...</option>
                                    </select>
                                    <button class="btn btn-primary fw-bold px-4" type="button" id="addToTableBtn">
                                        <i class="fas fa-plus me-1"></i> EKLE
                                    </button>
                                </div>
                            </div>
                            
                            {{-- ATANMIŞ PARAMETRELER --}}
                            <div class="px-3 pb-3">
                                <div class="card shadow-sm border-0">
                                    <div class="card-header bg-white py-2 px-3 border-bottom d-flex justify-content-between align-items-center">
                                        <span class="small fw-bold text-muted" id="selectedTableName">
                                            <i class="fas fa-folder-open me-1"></i> İçerik
                                        </span>
                                        <span class="badge bg-primary rounded-pill" id="assignedCount">0</span>
                                    </div>
                                    <div class="table-responsive" style="max-height: 50vh; overflow-y: auto;">
                                        <table class="table table-sm table-hover mb-0" id="assignedParamsTable">
                                            <tbody class="small">
                                                <tr>
                                                    <td class="text-center py-4 text-muted small">
                                                        <i class="fas fa-hand-pointer me-2"></i>Seçim yapınız...
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            {{-- TAB 2: TABLO BAŞLIKLARI --}}
            @if($isAdmin)
            <div class="tab-pane fade" id="tabTables">
                <div class="p-4">
                    <form id="tableHeaderForm">
                        @csrf
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered mb-0 align-middle" id="tablesMainList">
                                <thead class="bg-light small text-uppercase fw-bold">
                                    <tr>
                                        <th width="60" class="text-center">Sil</th>
                                        <th>Tablo Adı</th>
                                        <th width="100" class="text-center">Aktif</th>
                                    </tr>
                                </thead>
                                <tbody class="small"></tbody>
                            </table>
                        </div>
                    </form>
                    <div class="p-3 bg-light border-top d-flex justify-content-between mt-2 rounded">
                        <button type="button" class="btn btn-sm btn-outline-dark fw-bold" id="newTableBtn">
                            <i class="fas fa-plus me-1"></i> Yeni Tablo Başlığı
                        </button>
                        <button type="button" class="btn btn-sm btn-primary px-5 fw-bold" id="saveTableHeaders">
                            <i class="fas fa-save me-1"></i> KAYDET
                        </button>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
    $(document).ready(function() {
        const isAdmin = {{ $isAdmin ? 'true' : 'false' }};
        let globalTables = [];
        let newParamIdx = 0;
        let newTableIdx = 0;

        // Metot Map
        const methodMap = {
            @foreach($methods as $m)
                "{{ $m->code }} - {{ $m->name }}": "{{ $m->technique ?? '' }}",
            @endforeach
        };

        toastr.options = { 
            "closeButton": true, 
            "progressBar": true, 
            "positionClass": "toast-bottom-right",
            "timeOut": "3000"
        };
        
        function showNotification(msg, success = true) { 
            if(success) toastr.success(msg); 
            else toastr.error(msg); 
        }

        // KAPSAM SEÇİMİ
        $('#scopeSelector').on('change', function() {
            const id = $(this).val();
            if (!id) { 
                $('#mainContent').hide(); 
                $('#searchContainer').fadeOut(); // YENİ EKLENEN
                return; 
            }
            $('#searchContainer').fadeIn();
            $('#paramSearch').val('');
            $('#btnScopeReport').hide();
            $('#btnScopeReport').attr('href', '/admin/scope-parameters/report/' + id).show();
            $('#hiddenTypeId').val(id);
            $('#paramsTable tbody').html(`
                <tr>
                    <td colspan="20" class="text-center py-5">
                        <div class="spinner-border text-primary spinner-border-sm me-2"></div>
                        <span class="text-muted">Yükleniyor...</span>
                    </td>
                </tr>
            `);
            $('#mainContent').fadeIn();

            axios.get('/admin/scope-parameters/get-data/' + id).then(res => {
                globalTables = res.data.tables || [];
                renderRows(res.data.parameters || []);
                if(isAdmin) {
                    renderTableList(globalTables);
                    renderTablesTab(globalTables);
                    $('#targetTableSelector').val('').trigger('change');
                }
            }).catch(err => { 
                $('#paramsTable tbody').html(`
                    <tr>
                        <td colspan="20" class="text-center py-5 text-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>Veri yüklenemedi.
                        </td>
                    </tr>
                `); 
            });
        });

        // SATIR RENDER
        function renderRows(parameters) {
            let rows = '';
            if(!parameters || parameters.length === 0) {
                $('#paramsTable tbody').html(`
                    <tr>
                        <td colspan="20" class="text-center py-5 text-muted">
                            <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                            Kayıt bulunamadı.
                        </td>
                    </tr>
                `);
                return;
            }

            parameters.forEach((p, index) => {
                let priceAttr = isAdmin ? '' : 'readonly disabled';
                
                // YENİ EKLENEN: Arama için satırdaki tüm önemli verileri tek bir metinde topluyoruz
                let searchableText = `${p.name || ''} ${p.scope_category || ''} ${p.analysis_methods || ''} ${p.analysis_techniques || ''} ${p.standard_ref || ''}`.toLowerCase();

                // YENİ EKLENEN: data-search="${searchableText}" kısmı tr etiketine eklendi
                rows += `<tr data-id="${p.id}" data-search="${searchableText}">
                    <td class="text-center">
                        ${isAdmin ? `<input type="checkbox" class="param-check form-check-input" value="${p.id}">` : `<span class="text-muted small">${index + 1}</span>`}
                    </td>
                    ${isAdmin ? `<td class="text-center">
                        <button type="button" class="btn btn-link text-danger p-0 delete-param-btn" data-id="${p.id}">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </td>` : ''}
                    
                    {{-- BİLGİ GRUBU --}}
                    <td class="col-group-info">
                        <input type="text" name="items[${p.id}][name]" class="form-control grid-input fw-semibold" value="${p.name || ''}" placeholder="Parametre adı...">
                    </td>
                    <td class="col-group-info">
                        <input type="text" name="items[${p.id}][scope_category]" class="form-control grid-input" value="${p.scope_category || ''}" placeholder="Bakanlık, TürkAK...">
                    </td>
                    <td class="col-group-info">
                        <input type="text" name="items[${p.id}][unit]" class="form-control grid-input text-center" value="${p.unit || ''}" placeholder="-">
                    </td>
                    <td class="col-group-info">
                        <input type="text" name="items[${p.id}][standard_ref]" class="form-control grid-input text-center" value="${p.standard_ref || ''}" placeholder="-">
                    </td>
                    
                    {{-- LİMİT GRUBU --}}
                    <td class="col-group-limits">
                        <input type="text" name="items[${p.id}][limit_min]" class="form-control grid-input text-center" value="${p.limit_min || ''}" placeholder="-">
                    </td>
                    <td class="col-group-limits">
                        <input type="text" name="items[${p.id}][limit_max]" class="form-control grid-input text-center" value="${p.limit_max || ''}" placeholder="-">
                    </td>
                    <td class="col-group-limits">
                        <div class="duration-group">
                            <input type="number" name="items[${p.id}][analysis_duration]" value="${p.analysis_duration || 1}" min="1">
                            <select name="items[${p.id}][duration_unit]">
                                <option value="Saat" ${p.duration_unit === 'Saat' ? 'selected' : ''}>Saat</option>
                                <option value="Gün" ${p.duration_unit === 'Gün' || !p.duration_unit ? 'selected' : ''}>Gün</option>
                                <option value="Hafta" ${p.duration_unit === 'Hafta' ? 'selected' : ''}>Hafta</option>
                            </select>
                        </div>
                    </td>
                    <td class="col-group-limits">
                        <div class="center-check">
                            <input type="checkbox" name="items[${p.id}][can_be_urgent]" value="1" class="form-check-input" ${p.can_be_urgent == 1 ? 'checked' : ''} title="Acil Analiz">
                        </div>
                    </td>
                    <td class="col-group-limits">
                        <div class="center-check">
                            <input type="checkbox" name="items[${p.id}][is_accredited]" value="1" class="form-check-input" ${p.is_accredited == 1 ? 'checked' : ''} title="Akredite">
                        </div>
                    </td>
                    
                    {{-- METOT GRUBU --}}
                    <td class="col-group-method">
                        <input type="text" list="approvedMethodsList" name="items[${p.id}][analysis_methods]" class="form-control grid-input text-primary fw-semibold" value="${p.analysis_methods || ''}" placeholder="Metot ara...">
                    </td>
                    <td class="col-group-method">
                        <input type="text" name="items[${p.id}][analysis_techniques]" class="form-control grid-input" value="${p.analysis_techniques || ''}" placeholder="Teknik...">
                    </td>
                    <td class="col-group-method">
                        <input type="text" name="items[${p.id}][storage_conditions]" class="form-control grid-input" value="${p.storage_conditions || ''}" placeholder="Saklama...">
                    </td>
                    
                    {{-- FİYAT GRUBU --}}
                    <td class="col-group-price">
                        <input type="number" step="0.01" name="items[${p.id}][gov_price]" class="form-control grid-input text-end" value="${p.gov_price || '0.00'}" ${priceAttr}>
                    </td>
                    <td class="col-group-price">
                        <input type="number" step="0.01" name="items[${p.id}][external_price]" class="form-control grid-input text-end" value="${p.external_price || '0.00'}" ${priceAttr}>
                    </td>
                    
                    {{-- DURUM GRUBU --}}
                    <td class="col-group-status">
                        <div class="center-check">
                            <input type="checkbox" name="items[${p.id}][needs_sample]" value="1" class="form-check-input" ${p.needs_sample == 1 ? 'checked' : ''} title="Numune Gerekli">
                        </div>
                    </td>
                    <td class="col-group-status">
                        <div class="center-check">
                            <input type="checkbox" name="items[${p.id}][is_active]" value="1" class="form-check-input" ${p.is_active == 1 ? 'checked' : ''} title="Aktif">
                        </div>
                    </td>
                </tr>`;
            });
            $('#paramsTable tbody').html(rows);
        }

        // YENİ PARAMETRE
        $('#newParamRow').on('click', function() {
            let priceAttr = isAdmin ? '' : 'readonly disabled';
            
            newParamIdx++;
            let row = `<tr class="new-row">
                <td class="text-center">
                    <span class="badge bg-success">Yeni</span>
                </td>
                ${isAdmin ? '<td class="text-center"><span class="text-success"><i class="fas fa-plus-circle"></i></span></td>' : ''}
                
                <td class="col-group-info">
                    <input type="text" name="items[new_${newParamIdx}][name]" class="form-control grid-input fw-semibold" placeholder="Parametre adı...">
                </td>
                <td class="col-group-info">
                    <input type="text" name="items[new_${newParamIdx}][scope_category]" class="form-control grid-input" placeholder="Bakanlık, TürkAK...">
                </td>
                <td class="col-group-info">
                    <input type="text" name="items[new_${newParamIdx}][unit]" class="form-control grid-input text-center" placeholder="-">
                </td>
                <td class="col-group-info">
                    <input type="text" name="items[new_${newParamIdx}][standard_ref]" class="form-control grid-input text-center" placeholder="-">
                </td>
                
                <td class="col-group-limits">
                    <input type="text" name="items[new_${newParamIdx}][limit_min]" class="form-control grid-input text-center" placeholder="-">
                </td>
                <td class="col-group-limits">
                    <input type="text" name="items[new_${newParamIdx}][limit_max]" class="form-control grid-input text-center" placeholder="-">
                </td>
                <td class="col-group-limits">
                    <div class="duration-group">
                        <input type="number" name="items[new_${newParamIdx}][analysis_duration]" value="3" min="1">
                        <select name="items[new_${newParamIdx}][duration_unit]">
                            <option value="Saat">Saat</option>
                            <option value="Gün" selected>Gün</option>
                            <option value="Hafta">Hafta</option>
                        </select>
                    </div>
                </td>
                <td class="col-group-limits">
                    <div class="center-check">
                        <input type="checkbox" name="items[new_${newParamIdx}][can_be_urgent]" value="1" class="form-check-input">
                    </div>
                </td>
                <td class="col-group-limits">
                    <div class="center-check">
                        <input type="checkbox" name="items[new_${newParamIdx}][is_accredited]" value="1" class="form-check-input">
                    </div>
                </td>
                
                <td class="col-group-method">
                    <input type="text" list="approvedMethodsList" name="items[new_${newParamIdx}][analysis_methods]" class="form-control grid-input text-primary fw-semibold" placeholder="Metot ara...">
                </td>
                <td class="col-group-method">
                    <input type="text" name="items[new_${newParamIdx}][analysis_techniques]" class="form-control grid-input" placeholder="Teknik...">
                </td>
                <td class="col-group-method">
                    <input type="text" name="items[new_${newParamIdx}][storage_conditions]" class="form-control grid-input" placeholder="Saklama...">
                </td>
                
                <td class="col-group-price">
                    <input type="number" step="0.01" name="items[new_${newParamIdx}][gov_price]" class="form-control grid-input text-end" value="0.00" ${priceAttr}>
                </td>
                <td class="col-group-price">
                    <input type="number" step="0.01" name="items[new_${newParamIdx}][external_price]" class="form-control grid-input text-end" value="0.00" ${priceAttr}>
                </td>
                
                <td class="col-group-status">
                    <div class="center-check">
                        <input type="checkbox" name="items[new_${newParamIdx}][needs_sample]" value="1" class="form-check-input" checked>
                    </div>
                </td>
                <td class="col-group-status">
                    <div class="center-check">
                        <input type="checkbox" name="items[new_${newParamIdx}][is_active]" value="1" class="form-check-input" checked>
                    </div>
                </td>
            </tr>`;
            $('#paramsTable tbody').append(row);
            
            // Yeni satıra scroll
            $('#paramsTable tbody tr:last')[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
        });

        // OTOMATİK METOT DOLDURMA
        $(document).on('input change', 'input[name*="[analysis_methods]"]', function() {
            const selectedValue = $(this).val(); 
            const row = $(this).closest('tr'); 
            
            if (methodMap[selectedValue]) {
                const techniqueInput = row.find('input[name*="[analysis_techniques]"]');
                techniqueInput.val(methodMap[selectedValue]);
                
                techniqueInput.addClass('bg-success text-white');
                setTimeout(() => {
                    techniqueInput.removeClass('bg-success text-white');
                }, 500);
            }
        });

        // KAYDET
        $('#saveParams').on('click', function() {
            const btn = $(this);
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i> Kaydediliyor...');
            
            const data = $('#paramForm').serialize();
            axios.post('{{ route("admin.scope-parameters.bulkUpdate") }}', data)
                .then(res => { 
                    showNotification(res.data.message); 
                    $('#scopeSelector').trigger('change'); 
                })
                .catch(err => { 
                    showNotification(err.response.data.message, false); 
                })
                .finally(() => {
                    btn.prop('disabled', false).html('<i class="fas fa-save me-2"></i> DEĞİŞİKLİKLERİ KAYDET');
                });
        });

        // ADMIN FONKSİYONLARI
        if(isAdmin) {
            $('#addToTableBtn').on('click', function() {
                const tableId = $('#targetTableSelector').val();
                const selectedIds = $('.param-check:checked').map(function() { return $(this).val(); }).get();
                if(!tableId || selectedIds.length === 0) { 
                    toastr.warning("Lütfen tablo ve parametre seçin"); 
                    return; 
                }
                axios.post('{{ route("admin.scope-parameters.tables.sync-parameters") }}', { 
                    scope_table_id: tableId, 
                    parameter_ids: selectedIds 
                }).then(res => { 
                    showNotification(res.data.message); 
                    $('#scopeSelector').trigger('change'); 
                });
            });

            $('#removeFromTableBtn').on('click', function() {
                const tableId = $('#targetTableSelector').val();
                const selectedIds = $('.assigned-check:checked').map(function() { return $(this).val(); }).get();
                if(!tableId || selectedIds.length === 0) return;
                axios.post('{{ route("admin.scope-parameters.tables.detach-parameters") }}', { 
                    scope_table_id: tableId, 
                    parameter_ids: selectedIds 
                }).then(res => { 
                    showNotification(res.data.message); 
                    $('#scopeSelector').trigger('change'); 
                });
            });

            $(document).on('click', '.delete-param-btn', function() {
                const id = $(this).data('id');
                const row = $(this).closest('tr');

                if (!confirm('Bu parametreyi kalıcı olarak silmek istediğinize emin misiniz?')) return;

                $(this).prop('disabled', true);

                axios.delete('/admin/scope-parameters/destroy-parameter/' + id)
                    .then(res => {
                        if (res.data.success) {
                            showNotification('Parametre başarıyla silindi.');
                            row.fadeOut(300, function() { $(this).remove(); });
                        } else {
                            showNotification('Bir sorun oluştu.', false);
                        }
                    })
                    .catch(err => {
                        let message = "Silme işlemi başarısız!";
                        
                        if (err.response && err.response.data && err.response.data.message) {
                            message = err.response.data.message;
                        }

                        if (message.includes('Integrity constraint violation')) {
                            message = "Bu parametre bir Teklif veya Tablo içinde kullanıldığı için silinemez!";
                        }

                        showNotification(message, false);
                        $(this).prop('disabled', false);
                    });
            });

            $('#newTableBtn').on('click', function() {
                newTableIdx++;
                $('#tablesMainList tbody').append(`
                    <tr class="table-info">
                        <td class="text-center small">
                            <span class="badge bg-success">Yeni</span>
                        </td>
                        <td class="p-0">
                            <input type="text" name="items[new_${newTableIdx}][name]" class="form-control form-control-sm border-0" placeholder="Tablo Başlığı...">
                        </td>
                        <td class="text-center">
                            <input type="checkbox" name="items[new_${newTableIdx}][is_active]" value="1" class="form-check-input" checked>
                        </td>
                    </tr>
                `);
            });

            $('#saveTableHeaders').on('click', function() {
                const data = $('#tableHeaderForm').serialize() + '&scope_type_id=' + $('#hiddenTypeId').val();
                axios.post('{{ route("admin.scope-parameters.tables.bulkUpdate") }}', data)
                    .then(res => { 
                        showNotification(res.data.message); 
                        $('#scopeSelector').trigger('change'); 
                    });
            });
        }

        // TABLO YÖNETİMİ GÖRSELLEŞTİRME
        function renderTableList(tables) {
            let opts = '<option value="">Tablo Seçiniz...</option>';
            tables.forEach(t => opts += `<option value="${t.id}">${t.name}</option>`);
            $('#targetTableSelector').html(opts);
        }
        
        function renderTablesTab(tables) {
            let html = '';
            tables.forEach(t => { 
                html += `<tr>
                    <td class="text-center">
                        <button type="button" class="btn btn-link text-danger p-0 delete-table-btn" data-id="${t.id}">
                            <i class="fas fa-trash-alt" style="font-size:12px"></i>
                        </button>
                    </td>
                    <td class="p-0">
                        <input type="text" name="items[${t.id}][name]" class="form-control form-control-sm border-0" value="${t.name}">
                    </td>
                    <td class="text-center">
                        <input type="checkbox" name="items[${t.id}][is_active]" value="1" class="form-check-input" ${t.is_active ? 'checked' : ''}>
                    </td>
                </tr>`; 
            });
            $('#tablesMainList tbody').html(html);
        }
        
        $('#targetTableSelector').on('change', function() {
            if(!isAdmin) return;
            const tableId = $(this).val();
            const selectedTable = globalTables.find(t => t.id == tableId);
            let html = '<tr><td class="text-center py-4 text-muted small"><i class="fas fa-hand-pointer me-2"></i>Seçim yapınız...</td></tr>';
            
            if(selectedTable && selectedTable.parameters.length > 0) {
                html = '';
                selectedTable.parameters.forEach(p => { 
                    html += `<tr>
                        <td width="30" class="text-center">
                            <input type="checkbox" class="assigned-check form-check-input" value="${p.id}">
                        </td>
                        <td class="small ps-2">${p.name}</td>
                    </tr>`; 
                });
                $('#assignedCount').text(selectedTable.parameters.length);
            } else {
                $('#assignedCount').text(0);
            }
            
            $('#assignedParamsTable tbody').html(html);
            $('#selectedTableName').html(`<i class="fas fa-folder-open me-1"></i> ${selectedTable ? selectedTable.name : 'İçerik'}`);
        });

        $(document).on('change', '#checkAll', function() { 
            $('.param-check').prop('checked', $(this).prop('checked')); 
        });

        // YENİ VE OPTİMİZE ARAMA MOTORU
        let searchTimeout = null;

        $('#paramSearch').on('keyup', function() {
            clearTimeout(searchTimeout); // Kullanıcı yazmaya devam ediyorsa eski aramayı iptal et
            
            let searchTerm = $(this).val().toLowerCase();
            
            // Kullanıcı tuşa basmayı bıraktıktan 300ms sonra aramayı başlat
            searchTimeout = setTimeout(function() {
                
                $('#paramsTable tbody tr').each(function() {
                    let row = $(this);
                    
                    // Inputların içine girmek yerine, satıra gizlediğimiz veriyi (data-search) okuyacağız
                    let rowData = row.attr('data-search'); 
                    
                    if(rowData && rowData.indexOf(searchTerm) > -1) {
                        row.show();
                    } else {
                        row.hide();
                    }
                });
                
            }, 300); // 300 milisaniye sihirli rakamdır, kasılmayı bitirir.
        });
        
    });
</script>
@endpush