@extends('layouts.admin')

@push('css')
{{-- Select2 CSS --}}
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<style>
    .select2-container .select2-selection--single, .select2-container .select2-selection--multiple { min-height: 38px !important; }
    .select2-container--default .select2-selection--single .select2-selection__arrow { height: 36px !important; }
    
    /* YENİ EKLENEN ANA SEKME STİLLERİ */
    .main-nav-tabs { border-bottom: 2px solid #dee2e6; margin-bottom: 20px; }
    .main-nav-tabs .nav-link { border: none; color: #6c757d; font-weight: 600; padding: 12px 25px; border-bottom: 3px solid transparent; font-size: 1.05rem; transition: all 0.3s; }
    .main-nav-tabs .nav-link.active { color: #0d6efd; border-bottom: 3px solid #0d6efd; background: transparent; }
    .main-nav-tabs .nav-link:hover:not(.active) { color: #0d6efd; border-bottom: 3px solid #e9ecef; }
</style>
@endpush

@section('content')
<div class="container-fluid px-4 mt-3">
    <h5 class="mb-3 text-primary fw-bold"><i class="fas fa-vial me-2"></i>NUMUNE BARKOD VE TESLİM İŞLEMLERİ</h5>

    {{-- ANA SEKMELER (TABS) --}}
    <ul class="nav nav-tabs main-nav-tabs" id="mainTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="barcode-tab" data-bs-toggle="tab" data-bs-target="#barcodePane" type="button" role="tab">
                <i class="fas fa-qrcode me-2"></i> 1. Barkod Oluşturma
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="delivery-tab" data-bs-toggle="tab" data-bs-target="#deliveryPane" type="button" role="tab">
                <i class="fas fa-file-signature me-2"></i> 2. Yeni Teslim Tutanağı
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="history-tab" data-bs-toggle="tab" data-bs-target="#historyPane" type="button" role="tab">
                <i class="fas fa-history me-2"></i> 3. Geçmiş Tutanaklar & Planlar
            </button>
        </li>
    </ul>

    <div class="tab-content" id="mainTabsContent">
        
        {{-- ========================================================================= --}}
        {{-- TAB 1: BARKOD OLUŞTURMA SAYFASI                                           --}}
        {{-- ========================================================================= --}}
        <div class="tab-pane fade show active" id="barcodePane" role="tabpanel">
            
            {{-- TEKLİF SEÇİMİ --}}
            <div class="card mb-3 shadow-sm border-top-primary">
                <div class="card-body py-4">
                    <div class="row align-items-center justify-content-center">
                        <label class="col-md-2 fw-bold text-end">Teklif Seç:</label>
                        <div class="col-md-8">
                            <select id="offer_select" class="form-select select2-offer">
                                <option value="">-- Onaylı Teklif Seçiniz --</option>
                                @foreach($offers as $offer)
                                    <option value="{{ $offer->id }}">{{ $offer->offer_no }} - {{ $offer->customer->name ?? '' }}</option>
                                @endforeach
                            </select>
                            <small class="text-muted ms-1"><i class="fas fa-info-circle me-1"></i>Teklif seçildiğinde parametreler otomatik yüklenecektir. Serbest numune için boş bırakabilirsiniz.</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                {{-- SOL: PARAMETRELER --}}
                <div class="col-md-6">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-light fw-bold d-flex flex-column gap-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-list me-1"></i> Analiz Parametreleri</span>
                                <button class="btn btn-sm btn-success shadow-sm" id="btnCreateBarcode">
                                    <i class="fas fa-qrcode me-1"></i> Seçilenlerden Barkod Oluştur
                                </button>
                            </div>
                            
                            {{-- ŞİŞE/ADET SAYISI BELİRLEME PANELİ --}}
                            <div class="d-flex justify-content-between align-items-center bg-white p-2 border rounded shadow-sm mt-1 gap-2">
                                {{-- YENİ EKLENEN SIRA: TEKLİF DIŞI LİSTEYE PARAMETRE EKLEME PANELİ --}}
                                <div class="flex-grow-1 d-flex gap-1">
                                    <select id="extra_parameter_select" class="form-select form-select-sm select2-parameters"></select>
                                    <button class="btn btn-sm btn-primary text-nowrap" id="btnAddExtraParam" type="button">
                                        <i class="fas fa-plus"></i> Ekle
                                    </button>
                                </div>

                                <div class="input-group input-group-sm" style="width: 170px;" title="Seçilen her parametre için kaç adet şişe (kopya barkod) oluşturulacağını belirler.">
                                    <span class="input-group-text bg-light fw-bold" style="font-size:0.75rem;">Şişe/Adet</span>
                                    <input type="number" id="copyCountInput" class="form-control text-center fw-bold text-primary" value="1" min="1">
                                </div>
                            </div>

                        </div>
                        <div class="card-body p-0 table-responsive" style="max-height: 600px;">
                            <table class="table table-hover mb-0 align-middle" id="itemsTable">
                                <thead class="bg-light sticky-top">
                                    <tr>
                                        <th width="40" class="text-center"><input type="checkbox" id="checkAllItems" class="form-check-input" style="cursor: pointer;"></th>
                                        <th>Parametre Adı</th>
                                        <th width="80" class="text-center">Adet</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr><td colspan="3" class="text-center py-5 text-muted">Verileri görüntülemek için yukarıdan teklif seçiniz veya ilave parametre ekleyiniz.</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- SAĞ: NUMUNELER --}}
                <div class="col-md-6">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-light fw-bold d-flex justify-content-between align-items-center" style="height: 104px;">
                            <span class="text-success"><i class="fas fa-barcode me-1"></i> Oluşturulan Numuneler</span>
                            <button class="btn btn-sm btn-dark shadow-sm" id="btnPrintSelected">
                                <i class="fas fa-print me-1"></i> Seçilileri Yazdır
                            </button>
                        </div>
                        <div class="card-body p-0 table-responsive" style="max-height: 600px;">
                            <table class="table table-hover mb-0 align-middle" id="samplesTable">
                                <thead class="bg-light sticky-top">
                                    <tr>
                                        <th width="40" class="text-center">
                                            <input type="checkbox" id="checkAllSamples" class="form-check-input" style="cursor: pointer;">
                                        </th>
                                        <th>Barkod</th>
                                        <th>İçerik</th>
                                        <th class="text-center">İşlemler</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr><td colspan="4" class="text-center py-5 text-muted">Henüz kayıt yok.</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ALT BÖLÜM: TAB SİSTEMİ İLE BARKODLAR --}}
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card shadow-sm border-top-warning">
                        <div class="card-header bg-light fw-bold py-3">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="text-warning-emphasis">
                                    <i class="fas fa-layer-group me-1"></i> Tüm Barkodlar
                                </span>
                            </div>

                            <div class="d-flex justify-content-end align-items-center mb-3 bg-white p-2 border rounded shadow-sm" style="width: fit-content; margin-left: auto;">
                                <span class="fw-bold text-muted me-3"><i class="fas fa-print me-1"></i> Yazıcı Tipi:</span>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="printer_type" id="printerV1" value="v1" checked style="cursor:pointer;">
                                    <label class="form-check-label fw-bold" for="printerV1" style="cursor:pointer;">Standart (50x30mm)</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="printer_type" id="printerV2" value="v2" style="cursor:pointer;">
                                    <label class="form-check-label fw-bold text-primary" for="printerV2" style="cursor:pointer;">GoDEX 4'lü (100x12mm)</label>
                                </div>
                            </div>
                            
                            {{-- SEKMELERİ --}}
                            <ul class="nav nav-tabs" role="tablist" id="samplesTabs">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active fw-bold" id="tab-all-btn" data-bs-toggle="tab" data-bs-target="#tab-all" type="button" role="tab">
                                        <i class="fas fa-layer-group me-1"></i> Tümü
                                        <span class="badge bg-secondary ms-2">{{ count($allSamples ?? []) }}</span>
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link fw-bold" id="tab-pending-btn" data-bs-toggle="tab" data-bs-target="#tab-pending" type="button" role="tab">
                                        <i class="fas fa-clock me-1"></i> Beklemede
                                        <span class="badge bg-warning text-dark ms-2">{{ count($pendingSamples ?? []) }}</span>
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link fw-bold" id="tab-accepted-btn" data-bs-toggle="tab" data-bs-target="#tab-accepted" type="button" role="tab">
                                        <i class="fas fa-check-circle me-1"></i> Kabul Edildi
                                        <span class="badge bg-success ms-2">{{ count($acceptedSamples ?? []) }}</span>
                                    </button>
                                </li>
                            </ul>
                        </div>

                        {{-- SEKMELERİN İÇERİĞİ --}}
                        <div class="tab-content">
                            {{-- TÜMÜ SEKMESİ --}}
                            <div class="tab-pane fade show active" id="tab-all" role="tabpanel">
                                <div class="card-body p-0 table-responsive" style="max-height: 500px;">
                                    <div class="d-flex justify-content-end p-3 border-bottom">
                                        <button class="btn btn-sm btn-dark" onclick="printSelectedFromTab('all')">
                                            <i class="fas fa-print me-1"></i> Seçilileri Toplu Yazdır
                                        </button>
                                    </div>
                                    <table class="table table-hover table-striped mb-0 align-middle" id="samplesTableAll">
                                        <thead class="bg-white sticky-top shadow-sm">
                                            <tr>
                                                <th width="40" class="text-center">
                                                    <input type="checkbox" class="checkAllTab form-check-input" data-tab="all" style="cursor: pointer;">
                                                </th>
                                                <th>Barkod</th>
                                                <th>Müşteri / Teklif</th>
                                                <th>İçerik (Parametre)</th>
                                                <th>Oluşturulma</th>
                                                <th class="text-center">Durum</th>
                                                <th class="text-center" width="100">İşlemler</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($allSamples ?? [] as $sample)
                                                <tr>
                                                    <td class="text-center">
                                                        <input type="checkbox" class="sample-check-all form-check-input" value="{{ $sample->id }}" style="transform: scale(1.2); cursor: pointer;">
                                                    </td>
                                                    <td class="fw-bold text-primary font-monospace">{{ $sample->barcode }}</td>
                                                    <td>
                                                        <div class="small fw-bold">{{ $sample->offer->customer->name ?? 'Bilinmiyor' }}</div>
                                                        <div class="text-muted" style="font-size: 0.8rem;">Teklif: {{ $sample->offer->offer_no ?? '-' }}</div>
                                                    </td>
                                                    <td class="small">{{ $sample->analysis_summary }}</td>
                                                    <td class="small text-muted">{{ $sample->created_at->format('d.m.Y H:i') }}</td>
                                                    <td class="text-center">
                                                        @if($sample->status == 'Pending')
                                                            <span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i> Bekliyor</span>
                                                        @else
                                                            <span class="badge bg-success"><i class="fas fa-check me-1"></i> Kabul Edildi</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="btn-group btn-group-sm">
                                                            <button onclick="viewBarcode({{ $sample->id }}, '{{ $sample->barcode }}', '{{ addslashes($sample->analysis_summary) }}')" class="btn btn-outline-info" title="Görüntüle"><i class="fas fa-eye"></i></button>
                                                            <button onclick="printLabel({{ $sample->id }})" class="btn btn-outline-dark" title="Tek Yazdır"><i class="fas fa-print"></i></button>
                                                            @if($sample->status == 'Pending')
                                                            <button onclick="acceptSample({{ $sample->id }})" class="btn btn-outline-success" title="Kabul Et"><i class="fas fa-check"></i></button>
                                                            @endif
                                                            <button onclick="deleteBarcode({{ $sample->id }})" class="btn btn-outline-danger" title="Sil"><i class="fas fa-trash"></i></button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="7" class="text-center py-5 text-muted">
                                                        <i class="fas fa-inbox fs-4 mb-2"></i><br>
                                                        Kayıt bulunmamaktadır.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            {{-- BEKLEMEDE SEKMESİ --}}
                            <div class="tab-pane fade" id="tab-pending" role="tabpanel">
                                <div class="card-body p-0 table-responsive" style="max-height: 500px;">
                                    <div class="d-flex justify-content-end p-3 border-bottom">
                                        <button class="btn btn-sm btn-dark" onclick="printSelectedFromTab('pending')">
                                            <i class="fas fa-print me-1"></i> Seçilileri Toplu Yazdır
                                        </button>
                                    </div>
                                    <table class="table table-hover table-striped mb-0 align-middle" id="samplesTablePending">
                                        <thead class="bg-white sticky-top shadow-sm">
                                            <tr>
                                                <th width="40" class="text-center">
                                                    <input type="checkbox" class="checkAllTab form-check-input" data-tab="pending" style="cursor: pointer;">
                                                </th>
                                                <th>Barkod</th>
                                                <th>Müşteri / Teklif</th>
                                                <th>İçerik (Parametre)</th>
                                                <th>Oluşturulma</th>
                                                <th class="text-center" width="100">İşlemler</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($pendingSamples ?? [] as $sample)
                                                <tr>
                                                    <td class="text-center">
                                                        <input type="checkbox" class="sample-check-pending form-check-input" value="{{ $sample->id }}" style="transform: scale(1.2); cursor: pointer;">
                                                    </td>
                                                    <td class="fw-bold text-primary font-monospace">{{ $sample->barcode }}</td>
                                                    <td>
                                                        <div class="small fw-bold">{{ $sample->offer->customer->name ?? 'Bilinmiyor' }}</div>
                                                        <div class="text-muted" style="font-size: 0.8rem;">Teklif: {{ $sample->offer->offer_no ?? '-' }}</div>
                                                    </td>
                                                    <td class="small">{{ $sample->analysis_summary }}</td>
                                                    <td class="small text-muted">{{ $sample->created_at->format('d.m.Y H:i') }}</td>
                                                    <td class="text-center">
                                                        <div class="btn-group btn-group-sm">
                                                            <button onclick="viewBarcode({{ $sample->id }}, '{{ $sample->barcode }}', '{{ addslashes($sample->analysis_summary) }}')" class="btn btn-outline-info" title="Görüntüle"><i class="fas fa-eye"></i></button>
                                                            <button onclick="printLabel({{ $sample->id }})" class="btn btn-outline-dark" title="Tek Yazdır"><i class="fas fa-print"></i></button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="text-center py-5 text-muted">
                                                        <i class="fas fa-check-circle fs-4 mb-2 text-success"></i><br>
                                                        Harika! Bekleyen barkod yok.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            {{-- KABUL EDİLDİ SEKMESİ --}}
                            <div class="tab-pane fade" id="tab-accepted" role="tabpanel">
                                <div class="card-body p-0 table-responsive" style="max-height: 500px;">
                                    <div class="d-flex justify-content-end p-3 border-bottom">
                                        <button class="btn btn-sm btn-dark" onclick="printSelectedFromTab('accepted')">
                                            <i class="fas fa-print me-1"></i> Seçilileri Toplu Yazdır
                                        </button>
                                    </div>
                                    <table class="table table-hover table-striped mb-0 align-middle" id="samplesTableAccepted">
                                        <thead class="bg-white sticky-top shadow-sm">
                                            <tr>
                                                <th width="40" class="text-center">
                                                    <input type="checkbox" class="checkAllTab form-check-input" data-tab="accepted" style="cursor: pointer;">
                                                </th>
                                                <th>Barkod</th>
                                                <th>Müşteri / Teklif</th>
                                                <th>İçerik (Parametre)</th>
                                                <th>Oluşturulma</th>
                                                <th>Kabul Tarihi</th>
                                                <th class="text-center" width="100">İşlemler</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($acceptedSamples ?? [] as $sample)
                                                <tr>
                                                    <td class="text-center">
                                                        <input type="checkbox" class="sample-check-accepted form-check-input" value="{{ $sample->id }}" style="transform: scale(1.2); cursor: pointer;">
                                                    </td>
                                                    <td class="fw-bold text-primary font-monospace">{{ $sample->barcode }}</td>
                                                    <td>
                                                        <div class="small fw-bold">{{ $sample->offer->customer->name ?? 'Bilinmiyor' }}</div>
                                                        <div class="text-muted" style="font-size: 0.8rem;">Teklif: {{ $sample->offer->offer_no ?? '-' }}</div>
                                                    </td>
                                                    <td class="small">{{ $sample->analysis_summary }}</td>
                                                    <td class="small text-muted">{{ $sample->created_at->format('d.m.Y H:i') }}</td>
                                                    <td class="small text-muted">{{ $sample->accepted_at ? $sample->accepted_at->format('d.m.Y H:i') : '-' }}</td>
                                                    <td class="text-center">
                                                        <div class="btn-group btn-group-sm">
                                                            <button onclick="viewBarcode({{ $sample->id }}, '{{ $sample->barcode }}', '{{ addslashes($sample->analysis_summary) }}')" class="btn btn-outline-info" title="Görüntüle"><i class="fas fa-eye"></i></button>
                                                            <button onclick="printLabel({{ $sample->id }})" class="btn btn-outline-dark" title="Tekrar Yazdır"><i class="fas fa-print"></i></button>
                                                            <button onclick="deleteBarcode({{ $sample->id }})" class="btn btn-outline-danger" title="Sil"><i class="fas fa-trash"></i></button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="7" class="text-center py-5 text-muted">
                                                        <i class="fas fa-inbox fs-4 mb-2"></i><br>
                                                        Kabul edilen barkod bulunmamaktadır.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> {{-- TAB 1 SONU --}}

        {{-- ========================================================================= --}}
        {{-- TAB 2: YENİ TESLİM TUTANAĞI VE ÖLÇÜM PLANI                                --}}
        {{-- ========================================================================= --}}
        <div class="tab-pane fade" id="deliveryPane" role="tabpanel">
            <div class="card shadow border-left-success">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-success"><i class="fas fa-file-signature me-1"></i> Yeni Numune Teslim Tutanağı</h6>
                </div>
                <div class="card-body bg-light">
                    <form id="deliveryForm">
        @csrf
        <div class="row bg-white p-3 border rounded shadow-sm mb-4">
            <div class="col-12 mb-3">
                <label class="fw-bold small text-primary mb-1">Barkodu Basılmış Teklifi Seçin <span class="text-danger">*</span></label>
                <select name="offer_id" class="form-select select2-general" required>
                    <option value="">Seçiniz...</option>
                    @php
                        $offerWithSamples = \App\Models\Offer::where('has_samples', true)->where('status', 'Onaylandı')->get();
                    @endphp
                    @foreach($offerWithSamples as $off)
                        <option value="{{ $off->id }}">{{ $off->offer_no }} - {{ $off->customer->name ?? '' }}</option>
                    @endforeach
                </select>
            </div>
            
            {{-- YENİ EKLENEN DIŞ LAB / MÜŞTERİ SWITCH'İ --}}
            <div class="col-12 mt-2">
                <div class="form-check form-switch fs-6 p-3 border rounded bg-light shadow-sm">
                    <input class="form-check-input ms-0 me-3" type="checkbox" id="isExternalLab" name="is_external_lab" value="1" style="transform: scale(1.3); cursor:pointer;">
                    <label class="form-check-label fw-bold text-danger" for="isExternalLab" style="cursor:pointer; margin-top:2px;">
                        <i class="fas fa-truck-loading me-1"></i> Dış Laboratuvar / Müşteri Numunesi (Saha Planlamasını Devre Dışı Bırak)
                    </label>
                    <div class="small text-muted ms-5 mt-1">Bu seçenek aktif edildiğinde saha planlaması zorunluluğu kalkar ve tutanak direkt oluşturulur.</div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <div class="card h-100 shadow-none border" id="planDetailsCard">
                    <div class="card-header bg-light fw-bold small text-secondary">Planlama Detayları</div>
                    <div class="card-body row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Plan Başlangıç <span class="text-danger">*</span></label>
                            <input type="date" name="start_date" id="start_date_input" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Plan Bitiş <span class="text-danger">*</span></label>
                            <input type="date" name="end_date" id="end_date_input" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Numune Alma Personeli (Ekip) <span class="text-danger">*</span></label>
                            <select name="user_ids[]" id="user_ids_select" class="form-select select2-general" multiple required>
                                @foreach($users ?? [] as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Kullanılacak Cihazlar (Opsiyonel)</label>
                            <select name="devices[]" class="form-select select2-general" multiple>
                                @foreach($devices ?? [] as $dev)
                                    <option value="{{ $dev->id }}">{{ $dev->name }} ({{ $dev->inventory_no }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card h-100 shadow-none border">
                    <div class="card-header bg-light fw-bold small text-secondary">Tutanak (Form) Bilgileri</div>
                    <div class="card-body row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Teslim Eden (Siz) <span class="text-danger">*</span></label>
                            <input type="text" name="teslim_eden" id="teslim_eden_input" class="form-control bg-light fw-bold text-primary" value="{{ auth()->user()->name ?? '' }}" readonly required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Teslim Alan (Saha Personeli) <span class="text-danger">*</span></label>
                            <select name="teslim_alan" id="teslim_alan_select" class="form-select select2-general" required>
                                <option value="">-- Personel Seçiniz --</option>
                                @foreach($users ?? [] as $user)
                                    <option value="{{ $user->name }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Numune Taşıma Koşulları Uygun Mu?</label>
                            <select name="tasima_kosulu" class="form-select">
                                <option value="Uygun">Uygun</option>
                                <option value="Uygun Değil">Uygun Değil</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Açıklama / Not</label>
                            <textarea name="description" class="form-control" rows="2" placeholder="Formda görünecek ek notlar..."></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end mt-4">
            <button type="submit" class="btn btn-success btn-lg fw-bold shadow px-5" id="btnSaveDelivery">
                <i class="fas fa-save me-2"></i> KAYDET VE TUTANAĞI YAZDIR
            </button>
        </div>
    </form>
                </div>
            </div>
        </div>

        {{-- ========================================================================= --}}
        {{-- TAB 3: GEÇMİŞ TUTANAKLAR                                                 --}}
        {{-- ========================================================================= --}}
        <div class="tab-pane fade" id="historyPane" role="tabpanel">
            <div class="card shadow border-left-info">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-info"><i class="fas fa-history me-1"></i> Geçmiş Teslim Tutanakları & Planlar</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle dt-table mb-0" width="100%">
                            <thead class="table-dark">
                                <tr>
                                    <th>Plan Kodu</th>
                                    <th>Teklif No</th>
                                    <th>Müşteri Adı</th>
                                    <th>Başlangıç - Bitiş</th>
                                    <th class="text-center" width="120">İşlem</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($deliveryPlans ?? [] as $dPlan)
                                    <tr>
                                        <td class="fw-bold text-primary">{{ $dPlan->plan_code }}</td>
                                        <td>{{ $dPlan->offer->offer_no ?? '-' }}</td>
                                        <td class="small fw-bold">{{ $dPlan->offer->customer->name ?? $dPlan->offer->customer->company_name ?? '-' }}</td>
                                        <td class="small text-muted">
                                            {{ \Carbon\Carbon::parse($dPlan->start_date)->format('d.m.Y') }} - {{ \Carbon\Carbon::parse($dPlan->end_date)->format('d.m.Y') }}
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('admin.samples.print-delivery', $dPlan->id) }}" target="_blank" class="btn btn-sm btn-dark w-100 fw-bold">
                                                <i class="fas fa-print me-1"></i> GÖRÜNTÜLE
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div> {{-- TAB CONTENT SONU --}}
</div>

{{-- MODAL (SAYFA DIŞINDA, ORTAK) --}}
<div class="modal fade" id="barcodeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header bg-light py-2">
                <h6 class="modal-title fw-bold" id="modalBarcodeTitle">Barkod Detayı</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <iframe id="barcodeFrame" style="width: 100%; height: 150px; border: none;"></iframe>
                <h5 class="mt-2 fw-bold text-primary" id="modalBarcodeText"></h5>
                <p class="small text-muted mb-0" id="modalParamText"></p>
            </div>
            <div class="modal-footer justify-content-center py-1">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Kapat</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
{{-- Select2 JS --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    toastr.options = { "closeButton": true, "progressBar": true, "positionClass": "toast-top-right" };

    $('.select2-offer').select2({ theme: 'bootstrap-5', width: '100%', placeholder: "Teklif Arayın..." });
    $('.select2-general').select2({ theme: 'bootstrap-5', width: '100%' });
    $('.select2-parameters').select2({
    theme: 'bootstrap-5',
    width: '100%',
    placeholder: "İlave Parametre Ara...",
    allowClear: true,
    minimumInputLength: 2, // Arama yapmak için en az 2 harf girilmesini ister
    language: {
        inputTooShort: function() { return "Aramak için en az 2 harf girin..."; },
        noResults: function() { return "Parametre bulunamadı."; },
        searching: function() { return "Aranıyor..."; }
    },
    ajax: {
        url: "{{ route('admin.samples.search-parameters') }}",
        dataType: 'json',
        delay: 250, // Kullanıcı yazmayı bitirene kadar bekle (Sunucuyu yormaz)
        data: function (params) {
            return {
                q: params.term // Arama kutusuna girilen kelime
            };
        },
        processResults: function (data) {
            return {
                results: data.results // Controller'dan dönen formatlı JSON
            };
        },
        cache: true
    }
});
    // Geçmiş tablosu için DataTables
    if ($('.dt-table').length) {
        $('.dt-table').DataTable({ 
            "language": { "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/tr.json" }, 
            "order": [[ 0, "desc" ]] 
        });
    }

    // YENİ EKLENEN JS: LİSTEYE TEKLİF DIŞI SERBEST PARAMETRE EKLEME
    $('#btnAddExtraParam').click(function() {
        let select = $('#extra_parameter_select');
        let paramId = select.val();
        let paramName = select.find('option:selected').text();

        if (!paramId) {
            if(typeof toastr !== 'undefined') toastr.warning('Lütfen eklenecek bir parametre seçin.');
            return;
        }

        let tbody = $('#itemsTable tbody');
        
        // Tabloda varsayılan boş uyarısı satırı varsa temizle
        if (tbody.find('td.text-muted').length > 0 || tbody.text().includes('Verileri görüntülemek için')) {
            tbody.empty();
        }

        // Aynı parametre mükerrer eklenmesin kontrolü
        if (tbody.find(`input[value="ext_${paramId}"]`).length > 0) {
            if(typeof toastr !== 'undefined') toastr.info('Bu parametre zaten listeye eklenmiş.');
            return;
        }

        // Satırı dinamik olarak en alta ekle ve otomatik seçili (checked) yap
        let newRow = `
        <tr>
            <td class="text-center">
                <input type="checkbox" class="item-check form-check-input" value="ext_${paramId}" data-name="${paramName}" checked style="transform: scale(1.2); cursor: pointer;">
            </td>
            <td><span class="badge bg-info text-dark me-2"><i class="fas fa-plus-circle"></i> İlave</span> ${paramName}</td>
            <td class="text-center"><span class="badge bg-secondary rounded-pill">1</span></td>
        </tr>`;

        tbody.append(newRow);
        select.val(null).trigger('change'); // Seçim kutusunu sıfırla
    });

    // ==============================================================================
    // 1. ORİJİNAL JS KODLARI (TAB 1 BARKOD İŞLEMLERİ)
    // ==============================================================================
    window.acceptSample = function(sampleId) {
        if(!confirm('Bu numuneyi kabul etmek istediğinize emin misiniz?')) return;
        
        $.ajax({
            url: '/admin/samples/' + sampleId + '/accept',
            type: 'POST',
            data: { _token: "{{ csrf_token() }}" },
            success: function(res) {
                if(typeof toastr !== 'undefined') toastr.success(res.message || 'Numune kabul edildi');
                location.reload();
            },
            error: function(err) {
                alert('Hata: ' + (err.responseJSON?.message || 'İşlem başarısız'));
            }
        });
    }

    $(document).on('change', '.checkAllTab', function() {
        let tabName = $(this).data('tab');
        $('.sample-check-' + tabName).prop('checked', $(this).prop('checked'));
    });

    window.printSelectedFromTab = function(tabName) {
        let selectedIds = [];
        $('.sample-check-' + tabName + ':checked').each(function() {
            selectedIds.push($(this).val());
        });

        if(selectedIds.length === 0) {
            if(typeof toastr !== 'undefined') toastr.warning('Lütfen yazdırmak için en az bir barkod seçiniz.');
            else alert('Seçim yapınız.');
            return;
        }

        let printerType = $('input[name="printer_type"]:checked').val();
        let ids = selectedIds.join(',');
        
        let url = "";
        if(printerType === 'v2') {
            url = "/admin/samples/print-bulk-v2?ids=" + ids;
        } else {
            url = "/admin/samples/print-bulk?ids=" + ids;
        }
        
        window.open(url, 'TopluYazdir', 'width=1000,height=600,scrollbars=yes');
    };

    $('#samplesTabs').on('click', 'button', function() {
        setTimeout(() => {
            $('.checkAllTab').prop('checked', false);
        }, 100);
    });

    window.loadData = function(offerId) {
        if(!offerId) return;
        $('#samplesTable tbody').html('<tr><td colspan="4" class="text-center py-5"><div class="spinner-border text-success" role="status"></div><br>Güncelleniyor...</td></tr>');
        
        $.ajax({
            url: '/admin/samples/get-items/' + offerId,
            type: 'GET',
            dataType: 'json',
            success: function(res) {
                let itemsHtml = '';
                if(!res.items || res.items.length === 0) {
                    itemsHtml = '<tr><td colspan="3" class="text-center text-danger py-4">Parametre bulunamadı!</td></tr>';
                } else {
                    res.items.forEach(item => {
                        itemsHtml += `
                        <tr>
                            <td class="text-center"><input type="checkbox" class="item-check form-check-input" value="${item.id}" data-name="${item.name}" style="transform: scale(1.2); cursor: pointer;"></td>
                            <td>${item.name}</td>
                            <td class="text-center"><span class="badge bg-secondary rounded-pill">${item.quantity}</span></td>
                        </tr>`;
                    });
                }
                $('#itemsTable tbody').html(itemsHtml);

                let rows = '';
                if(!res.samples || res.samples.length === 0) {
                    rows = '<tr><td colspan="4" class="text-center text-muted py-4">Numune yok.</td></tr>';
                } else {
                    res.samples.forEach(s => {
                        rows += `
                        <tr>
                            <td class="text-center">
                                <input type="checkbox" class="sample-check form-check-input" value="${s.id}" style="transform: scale(1.2); cursor: pointer;">
                            </td>
                            <td class="fw-bold text-primary" style="font-family: monospace;">${s.barcode}</td>
                            <td class="small text-muted" style="max-width: 150px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">${s.analysis_summary}</td>
                            <td class="text-center" style="width: 140px;">
                                <div class="btn-group btn-group-sm">
                                    <button onclick="viewBarcode(${s.id}, '${s.barcode}', '${s.analysis_summary}')" class="btn btn-outline-info" title="Görüntüle"><i class="fas fa-eye"></i></button>
                                    <button onclick="printLabel(${s.id})" class="btn btn-outline-dark" title="Tek Yazdır"><i class="fas fa-print"></i></button>
                                    @if(isset($sample) && $sample->status == 'Pending')
                                    <button onclick="acceptSample(${s.id})" class="btn btn-outline-success" title="Kabul Et"><i class="fas fa-check"></i></button>
                                    @endif
                                    <button onclick="deleteBarcode(${s.id})" class="btn btn-outline-danger" title="Sil"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>`;
                    });
                }
                $('#samplesTable tbody').html(rows);
            },
            error: function(err) {
                console.error(err);
                alert("Veriler alınamadı.");
            }
        });
    }

    window.resetTables = function() {
        $('#itemsTable tbody').html('<tr><td colspan="3" class="text-center py-5 text-muted">Teklif seçiniz veya ilave parametre ekleyiniz.</td></tr>');
        $('#samplesTable tbody').html('<tr><td colspan="4" class="text-center py-5 text-muted">Kayıt yok.</td></tr>');
    }

    window.viewBarcode = function(id, code, text) {
        $('#barcodeFrame').attr('src', '/admin/samples/print/' + id);
        $('#modalBarcodeTitle').text(code);
        $('#modalBarcodeText').text(code);
        $('#modalParamText').text(text);
        var myModal = new bootstrap.Modal(document.getElementById('barcodeModal'));
        myModal.show();
    }

    window.printLabel = function(id) {
        window.open("/admin/samples/print/" + id, 'BarkodYazdir', 'width=600,height=400');
    }

    window.deleteBarcode = function(id) {
        if(!confirm('Bu barkodu silmek istediğinize emin misiniz?')) return;
        $.ajax({
            url: '/admin/samples/' + id,
            type: 'DELETE',
            data: { _token: "{{ csrf_token() }}" },
            success: function(res) {
                if(typeof toastr !== 'undefined') toastr.success('Barkod silindi.');
                let offerId = $('#offer_select').val();
                if(offerId) loadData(offerId);
            },
            error: function() { alert('Silme işlemi başarısız.'); }
        });
    }

    $('#offer_select').on('select2:select', function(e) {
        let selectedId = e.params.data.id;
        if(selectedId) loadData(selectedId);
    });

    $('#offer_select').on('select2:clear', function(e) { resetTables(); });

    $('#btnCreateBarcode').click(function() {
        let selectedItems = [];
        $('.item-check:checked').each(function() {
            selectedItems.push({ id: $(this).val(), name: $(this).data('name') });
        });

        if(selectedItems.length === 0) {
            alert('Lütfen parametre seçiniz.');
            return;
        }

        let offerId = $('#offer_select').val();
        let copyCount = $('#copyCountInput').val();

        let btn = $(this);
        let originalText = btn.html();
        btn.prop('disabled', true).text('Oluşturuluyor...');

        $.post("{{ route('admin.samples.store') }}", {
            _token: "{{ csrf_token() }}",
            offer_id: offerId,
            items: selectedItems,
            copy_count: copyCount
        }, function(res) {
            if(typeof toastr !== 'undefined') toastr.success(res.message);
            if(offerId) {
                loadData(offerId);
            } else {
                // Serbest ekleme yapıldıysa listeyi koru veya sayfayı yenile/sıfırla
                setTimeout(() => location.reload(), 1000);
            }
            $('.item-check').prop('checked', false);
            $('#checkAllItems').prop('checked', false);
        }).fail(function(xhr) {
            let errorMsg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Bilinmeyen Hata';
            alert('Hata oluştu: ' + errorMsg);
        }).always(function() {
            btn.prop('disabled', false).html(originalText);
        });
    });

    $('#btnPrintSelected').click(function() {
        let selectedSamples = [];
        $('.sample-check:checked').each(function() {
            selectedSamples.push($(this).val());
        });

        if(selectedSamples.length === 0) {
            if(typeof toastr !== 'undefined') toastr.warning('Lütfen yazdırmak için en az bir barkod seçiniz.');
            else alert('Seçim yapınız.');
            return;
        }

        let ids = selectedSamples.join(',');
        let printerType = $('input[name="printer_type"]:checked').val();
        let url = printerType === 'v2' ? "/admin/samples/print-bulk-v2?ids=" + ids : "/admin/samples/print-bulk?ids=" + ids;
        
        window.open(url, 'TopluYazdir', 'width=1000,height=600,scrollbars=yes');
    });

    $('#checkAllItems').change(function() {
        $('.item-check').prop('checked', $(this).prop('checked'));
    });

    $(document).on('change', '#checkAllSamples', function() {
        $('.sample-check').prop('checked', $(this).prop('checked'));
    });

    $('#checkAllPending').change(function() {
        $('.pending-check').prop('checked', $(this).prop('checked'));
    });

    $('#btnBulkPrintPending').click(function() {
        let selectedPending = [];
        $('.pending-check:checked').each(function() {
            selectedPending.push($(this).val());
        });

        if(selectedPending.length === 0) {
            if(typeof toastr !== 'undefined') toastr.warning('Yazdırmak için alt tablodan barkod seçiniz.');
            else alert('Lütfen seçim yapınız.');
            return;
        }

        let ids = selectedPending.join(',');
        let printerType = $('input[name="printer_type"]:checked').val();
        let url = printerType === 'v2' ? "/admin/samples/print-bulk-v2?ids=" + ids : "/admin/samples/print-bulk?ids=" + ids;

        window.open(url, 'TopluYazdirBekleyen', 'width=1000,height=600,scrollbars=yes');
        
        setTimeout(() => {
            $('.pending-check').prop('checked', false);
            $('#checkAllPending').prop('checked', false);
        }, 500);
    });

    // ==============================================================================
    // 2. TESLİM TUTANAĞI KAYDETME
    // ==============================================================================
    $('#deliveryForm').on('submit', function(e) {
        e.preventDefault();
        let btn = $('#btnSaveDelivery');
        let origHtml = btn.html();
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i> KAYDEDİLİYOR...');

        $.ajax({
            url: "{{ route('admin.samples.store-delivery-plan') }}",
            type: "POST",
            data: $(this).serialize(),
            success: function(res) {
                if(res.success) {
                    if(typeof toastr !== 'undefined') toastr.success(res.message);
                    
                    window.open(`/admin/samples/print-delivery/${res.plan_id}`, 'TutanakYazdir', 'width=900,height=800,scrollbars=yes');
                    
                    $('#deliveryForm')[0].reset();
                    $('.select2-general').val(null).trigger('change');

                    setTimeout(() => location.reload(), 1500); 
                }
            },
           // ... (success bloğundan sonrası)
            error: function(xhr) {
                // Arka plandaki asıl SQL/PHP hatasını yakalayıp ekrana basar
                let errorMsg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Kayıt sırasında bilinmeyen bir hata oluştu.';
                if(typeof toastr !== 'undefined') {
                    toastr.error(errorMsg, 'Kayıt Hatası', {timeOut: 10000});
                } else {
                    alert(errorMsg);
                }
            },
            complete: function() {
                btn.prop('disabled', false).html(origHtml);
            }
        });
    });

    // Dış Lab Switch Değişim Olayı
// Dış Lab Switch Bypass Mantığı
    $('#isExternalLab').change(function() {
        let isExternal = $(this).is(':checked');
        let planCard = $('#planDetailsCard');
        
        if(isExternal) {
            // Görsel olarak kilitliyoruz (tıklanamaz, seçilemez)
            planCard.css({'opacity': '0.4', 'pointer-events': 'none'});
            
            // EN KRİTİK NOKTA: 'disabled' özelliğini KULLANMIYORUZ!
            // Tarayıcı formu gönderirken 'disabled' olan verileri göndermez, bu da veritabanında hataya yol açar.
            
            // HTML5 uyarılarını susturmak için 'required' etiketlerini kaldırıyoruz.
            $('#start_date_input, #end_date_input, #user_ids_select, #teslim_alan_select').removeAttr('required');
            
            // Arka planda veritabanı hata vermesin diye tarihleri otomatik "Bugün" yapıyoruz.
            let today = new Date().toISOString().split('T')[0];
            $('#start_date_input').val(today);
            $('#end_date_input').val(today);
            
            // Formu mantığa uygun dolduruyoruz.
            $('#teslim_eden_input').val('Dış Laboratuvar / Müşteri').prop('readonly', false);
            
            // Select2'lerin HTML5 hata vermesini engellemek için ufak bir tetikleme
            $('#user_ids_select, #teslim_alan_select').trigger('change');
            
        } else {
            // Normale Dönüş
            planCard.css({'opacity': '1', 'pointer-events': 'auto'});
            $('#start_date_input, #end_date_input, #user_ids_select, #teslim_alan_select').prop('required', true);
            $('#start_date_input, #end_date_input').val('');
            
            $('#teslim_eden_input').val('{{ auth()->user()->name ?? '' }}').prop('readonly', true);
        }
    });
});
</script>
@endpush