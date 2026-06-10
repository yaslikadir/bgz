@extends('layouts.admin')
@section('title', 'Numune Kabul & Yönetim')

@push('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    <style>
        .highlight-row { background-color: #d1e7dd !important; transition: background-color 0.5s; }
        .table-responsive { max-height: 600px; overflow-y: auto; }
        thead th { position: sticky; top: 0; z-index: 1; background: #fff; }
        .table-input { border: 1px solid #ced4da; border-radius: 0.25rem; padding: 0.25rem 0.5rem; width: 100%; font-size: 0.85rem; }
        .table-input:focus { border-color: #86b7fe; outline: 0; box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25); }
        /* Sekme Tasarımı */
        .nav-tabs .nav-link { font-weight: 600; color: #6c757d; border: none; border-bottom: 3px solid transparent; padding: 12px 20px; }
        .nav-tabs .nav-link.active { color: #0d6efd; border-bottom-color: #0d6efd; background-color: transparent; }
        .nav-tabs .nav-link:hover:not(.active) { border-bottom-color: #dee2e6; color: #495057; }
        /* Daha Fazlası Paneli Stili */
        #advancedOptionsPanel { border-top: 2px dashed #ffc107; background-color: #fffdf5; }
        .adv-label { font-size: 0.75rem; font-weight: 600; color: #555; margin-bottom: 2px; }
        .modal-barcode-search:focus { box-shadow: none; border-color: #ced4da; }
    </style>
@endpush

@section('content')
<div class="container-fluid px-4 mt-4">
    
    {{-- ÜST PANEL: TEKLİF VE BARKOD SEÇİMİ --}}
    <div class="card shadow-sm mb-4 border-start-lg border-primary">
        <div class="card-body py-3">
            <div class="row align-items-end">
                <div class="col-md-6">
                    <div class="d-flex justify-content-between align-items-end mb-1">
                        <label class="form-label fw-bold text-primary mb-0"><i class="fas fa-file-invoice me-1"></i>Bekleyen Teklif Seçimi</label>
                        {{-- YENİ EKLENEN SWITCH --}}
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" id="toggleAllOffersSwitch" style="cursor: pointer;">
                            <label class="form-check-label small fw-bold text-danger" for="toggleAllOffersSwitch" style="cursor: pointer;" title="Planı henüz tamamlanmayan ('Planlandı' statüsündeki) teklifleri de listeler">
                                Planlama Aşamasındakileri de Göster
                            </label>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <div class="flex-grow-1">
                            <select id="offerSelect" class="form-select form-select-lg">
                                <option value="">-- Tüm Numunelerini Getirmek İçin Bir Teklif Seçin --</option>
                            </select>
                        </div>
                        <button type="button" class="btn btn-primary fw-bold px-4 shadow-sm" id="btnFetchOfferSamples">
                            <i class="fas fa-download me-1"></i> GETİR
                        </button>
                    </div>
                </div>
                <div class="col-md-6 border-start">
                    <label class="form-label fw-bold text-success mb-1"><i class="fas fa-barcode me-1"></i>Akıllı Barkod Okutma</label>
                    <div class="input-group">
                        <span class="input-group-text bg-success text-white"><i class="fas fa-qrcode"></i></span>
                        <input type="text" id="barcodeInput" class="form-control form-control-lg" placeholder="Bir barkod okutun veya yazın..." autofocus>
                        <button type="button" class="btn btn-success fw-bold px-4 shadow-sm" id="btnFetchBarcode">
                            <i class="fas fa-search me-1"></i> BUL
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- SEKME (TAB) MENÜSÜ --}}
    <div class="card shadow-sm">
        <div class="card-header bg-white p-0 border-bottom">
            <ul class="nav nav-tabs" id="sampleTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pendingPane" type="button" role="tab">
                        <i class="fas fa-list-check me-1"></i> Aktif Numune Kabul İşlemi
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="history-tab" data-bs-toggle="tab" data-bs-target="#historyPane" type="button" role="tab">
                        <i class="fas fa-history me-1"></i> Geçmiş Kabuller (Log)
                    </button>
                </li>
            </ul>
        </div>
        
        <div class="card-body p-0">
            <div class="tab-content" id="sampleTabsContent">
                
                {{-- 1. SEKME: BEKLEYEN/YENİ KABUL --}}
                <div class="tab-pane fade show active" id="pendingPane" role="tabpanel">
                    
                    <div class="p-3 bg-light d-flex justify-content-between align-items-center border-bottom">
                        <h6 class="m-0 font-weight-bold text-dark">Kabul Edilecek Numuneler Listesi</h6>
                        <span class="badge bg-primary px-3 py-2" id="selectedCountBadge">Seçili: 0</span>
                    </div>

                    {{-- MASTER CONTROLS (HIZLI UYGULA VE DAHA FAZLASI) --}}
                    <div class="bg-white p-3 border-bottom d-flex flex-wrap align-items-center gap-3" id="masterControlsArea" style="display: none;">
                        <span class="badge bg-warning text-dark px-3 py-2 fs-6 shadow-sm"><i class="fas fa-bolt me-1"></i> Hızlı Toplu Uygula:</span>
                        
                        <div class="input-group input-group-sm" style="width: 250px;">
                            <span class="input-group-text bg-light fw-bold">Numuneyi Alan</span>
                            <select class="form-select border-warning shadow-none" id="masterSampler">
                                <option value="">-- Seçiniz --</option>
                                @foreach($personnels as $p)
                                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="input-group input-group-sm" style="width: 230px;">
                            <span class="input-group-text bg-light fw-bold">Kabul Tarihi</span>
                            <input type="datetime-local" class="form-control border-warning shadow-none" id="masterDate">
                        </div>
                        
                        <button class="btn btn-sm btn-outline-dark fw-bold shadow-sm ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#advancedOptionsPanel" aria-expanded="false">
                            <i class="fas fa-cogs me-1"></i> Gelişmiş Seçenekler  <i class="fas fa-chevron-down ms-1"></i>
                        </button>
                    </div>

                    {{-- DAHA FAZLASI (GELİŞMİŞ SEÇENEKLER) AÇILIR PANELİ --}}
                    <div class="collapse p-4 shadow-inner" id="advancedOptionsPanel">
                        <h6 class="fw-bold text-dark mb-3 border-bottom pb-2">
                            <i class="fas fa-info-circle me-1 text-warning"></i> Gelişmiş Numune Saha Detayları 
                        </h6>
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="adv-label text-primary">Alındığı Yer</label>
                                <input type="text" id="adv_location" class="form-control form-control-sm border-primary" placeholder="Örn: X Tesis Çıkışı">
                            </div>
                            <div class="col-md-2">
                                <label class="adv-label text-primary">Taşıma Koşulu</label>
                                <select id="adv_transport" class="form-select form-select-sm border-primary">
                                    <option value="Uygun">Uygun</option>
                                    <option value="Uygun Değil">Uygun Değil</option>
                                </select>
                            </div>
                            
                            <div class="col-md-2"><label class="adv-label">Koordinat (X)</label><input type="text" id="adv_coord_x" class="form-control form-control-sm"></div>
                            <div class="col-md-2"><label class="adv-label">Koordinat (Y)</label><input type="text" id="adv_coord_y" class="form-control form-control-sm"></div>
                            <div class="col-md-3"><label class="adv-label">Alış Başlangıç</label><input type="datetime-local" id="adv_start_date" class="form-control form-control-sm"></div>
                            
                            <div class="col-md-3"><label class="adv-label">Ambalaj Tipi</label><input type="text" id="adv_packaging" class="form-control form-control-sm" placeholder="Örn: 1 Lt Polietilen"></div>
                            <div class="col-md-2"><label class="adv-label">Ortam Sıcaklığı (°C)</label><input type="text" id="adv_temp" class="form-control form-control-sm" placeholder="Örn: 24"></div>
                            <div class="col-md-2"><label class="adv-label">Mühür Numarası</label><input type="text" id="adv_seal" class="form-control form-control-sm"></div>
                            <div class="col-md-2">
                                <label class="adv-label">Korumalı Mı?</label>
                                <select id="adv_protected" class="form-select form-select-sm">
                                    <option value="">Seçiniz</option>
                                    <option value="Evet">Evet</option>
                                    <option value="Hayır">Hayır</option>
                                </select>
                            </div>
                            <div class="col-md-3"><label class="adv-label">Tutanak Numarası</label><input type="text" id="adv_report_no" class="form-control form-control-sm"></div>
                        </div>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-hover table-sm mb-0 align-middle" id="multiSampleTable" style="font-size: 0.85rem;">
                            <thead class="table-light">
                                <tr>
                                    <th width="30" class="text-center">
                                        <input type="checkbox" id="selectAllCheckbox" class="form-check-input" disabled>
                                    </th>
                                    <th width="40" class="text-center">#</th> 
                                    <th width="140">Barkod</th>
                                    <th width="200">Analiz Tipi / Metot</th>
                                    <th>Açıklama / İçerik</th>
                                    <th width="120">Geliş Şekli</th>
                                    <th width="150">Numuneyi Alan</th>
                                    <th width="150">Kabul Tarihi</th> 
                                </tr>
                            </thead>
                            <tbody id="multiSampleTbody">
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-muted">
                                        <i class="fas fa-arrow-up fa-2x mb-3 d-block opacity-50"></i>
                                        Lütfen önce yukarıdan bir <strong>Teklif Seçin</strong>.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    {{-- TOPLU İŞLEM (KAYDET) ALANI --}}
                    <div id="massActionArea" class="bg-light p-3 border-top" style="display: none;">
                        <div class="row align-items-end g-2">
                            <div class="col-md-8">
                                <label class="fw-bold small mb-1">Seçili Numuneler İçin Depo Ataması <span class="text-danger">*</span></label>
                                <select class="form-select border-primary" id="massStorageSelect">
                                    <option value="">-- Depo Lokasyonu Seçiniz --</option>
                                    @foreach($locations as $loc)
                                        <option value="{{ $loc->id }}">{{ $loc->name }} ({{ $loc->code }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <button type="button" class="btn btn-primary w-100 fw-bold shadow-sm" id="btnAcceptMultiple">
                                    <i class="fas fa-check-double me-1"></i> SEÇİLİ OLANLARI TOPLU KABUL ET
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 2. SEKME: GEÇMİŞ LİSTE (TEKLİF BAZLI) --}}
                <div class="tab-pane fade" id="historyPane" role="tabpanel">
                    <div class="p-3 d-flex justify-content-between align-items-center bg-light border-bottom flex-wrap gap-2">
                        <h6 class="m-0 font-weight-bold text-success"><i class="fas fa-check-circle me-1"></i> Son Kabul Edilen Numuneler (Teklif Bazlı)</h6>
                        
                        <div class="d-flex align-items-center gap-2">
                            <div class="input-group input-group-sm" style="width: 280px;">
                                <span class="input-group-text bg-white"><i class="fas fa-filter text-muted"></i></span>
                                <select id="historyFilter" class="form-select shadow-none">
                                    <option value="">-- Tüm Teklifleri Göster --</option>
                                    @php
                                        $uniqueOffers = $recentSamples->map(function($s) {
                                            return $s->offer->offer_no ?? '-';
                                        })->unique()->filter();
                                    @endphp
                                    @foreach($uniqueOffers as $uo)
                                        <option value="{{ $uo }}">{{ $uo }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <button id="btnPrintHistory" class="btn btn-sm btn-dark fw-bold shadow-sm" style="display:none;" title="Numune İletim Formu Yazdır">
                                <i class="fas fa-print me-1"></i> Formu Yazdır
                            </button>
                            
                            <button onclick="location.reload()" class="btn btn-sm btn-outline-success fw-bold shadow-sm"><i class="fas fa-sync"></i> Yenile</button>
                        </div>
                    </div>
                    <div class="p-3">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-striped" id="acceptedSamplesTable" style="font-size: 0.85rem; width: 100%;">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Teklif No</th>
                                        <th>Müşteri Bilgisi</th>
                                        <th class="text-center">Kabul Edilen Numune</th>
                                        <th class="text-center">Son Kabul Tarihi</th>
                                        <th width="150" class="text-center">İşlem</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $groupedRecent = $recentSamples->groupBy('offer_id');
                                    @endphp
                                    @foreach($groupedRecent as $offerId => $samples)
                                        @php
                                            $firstSample = $samples->first();
                                            $offer = $firstSample->offer;
                                            $customerName = $offer->customer->name ?? $offer->customer->company_name ?? 'Bilinmeyen Müşteri';
                                            $lastAccepted = $samples->max('accepted_at');
                                        @endphp
                                    <tr>
                                        <td class="fw-bold text-primary fs-5 align-middle">{{ $offer->offer_no ?? '-' }}</td>
                                        <td class="fw-bold text-danger align-middle"><i class="fas fa-building me-1"></i> {{ $customerName }}</td>
                                        <td class="text-center align-middle">
                                            <span class="badge bg-dark fs-6">{{ $samples->count() }} Numune</span>
                                        </td>
                                        <td class="text-center text-muted align-middle">
                                            {{ $lastAccepted ? \Carbon\Carbon::parse($lastAccepted)->format('d.m.Y H:i') : '-' }}
                                        </td>
                                        <td class="text-center align-middle">
                                            <button type="button" class="btn btn-sm btn-dark w-100 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#offerHistoryModal{{ $offerId }}">
                                                <i class="fas fa-list me-1"></i> DETAY GÖR
                                            </button>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

{{-- GEÇMİŞ KABULLER: TEKLİF BAZLI NUMUNELER MODALLARI (DÖNGÜ İLE OLUŞTURULUYOR) --}}
@foreach($groupedRecent as $offerId => $samples)
<div class="modal fade" id="offerHistoryModal{{ $offerId }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-dark text-white py-3">
                <h5 class="modal-title fw-bold"><i class="fas fa-history me-2"></i> Kabul Detayları - Teklif: <span class="text-warning">{{ $samples->first()->offer->offer_no ?? '-' }}</span></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body bg-light p-4">
                
                {{-- YENİ EKLENEN ARAMA KUTUSU --}}
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="m-0 fw-bold text-muted"><i class="fas fa-vials me-1"></i> Numune Listesi</h6>
                    <div class="input-group input-group-sm shadow-sm" style="width: 250px;">
                        <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" class="form-control border-start-0 modal-barcode-search shadow-none" data-target="historyTable{{ $offerId }}" placeholder="Barkod Ara...">
                    </div>
                </div>

                <div class="table-responsive border rounded bg-white">
                    <table class="table table-hover table-sm align-middle mb-0" id="historyTable{{ $offerId }}">
                        <thead class="table-light">
                            <tr>
                                <th width="150">Barkod</th>
                                <th width="280">Parametre / Metot</th>
                                <th>Açıklama / İçerik</th>
                                <th width="120">Depo Yeri</th>
                                <th width="130">Kabul Tarihi</th>
                                <th width="100" class="text-center">İşlem</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($samples as $s)
                                @php
                                    $matchedMethods = [];
                                    $paramNames = [];
                                    $allOfferMethods = [];

                                    if ($s->offer && $s->offer->items) {
                                        foreach ($s->offer->items as $oItem) {
                                            if ($oItem->parameter) {
                                                $pName = $oItem->parameter->name ?? '';
                                                $pMethod = $oItem->parameter->analysis_methods ?? '';
                                                
                                                if ($pMethod && !in_array($pMethod, $allOfferMethods)) {
                                                    $allOfferMethods[] = $pMethod;
                                                }

                                                if ($s->analysis_summary && (mb_stripos($s->analysis_summary, $pName) !== false || mb_stripos($pName, $s->analysis_summary) !== false)) {
                                                    if ($pMethod && !in_array($pMethod, $matchedMethods)) $matchedMethods[] = $pMethod;
                                                    if ($pName && !in_array($pName, $paramNames)) $paramNames[] = $pName;
                                                }
                                            }
                                        }
                                    }
                                    
                                    if (count($matchedMethods) == 0 && count($allOfferMethods) > 0) {
                                        $matchedMethods = $allOfferMethods;
                                    }

                                    $methodText = count($matchedMethods) > 0 ? implode(', ', $matchedMethods) : 'Metot Yok';
                                    $paramText = count($paramNames) > 0 ? implode(', ', $paramNames) : ($s->analysis_summary ?: 'Parametre Belirtilmedi');
                                @endphp
                                <tr>
                                    <td class="font-monospace fw-bold text-primary">{{ $s->barcode }}</td>
                                    <td>
                                        <div class="fw-bold text-dark" title="{{ $paramText }}">{{ \Illuminate\Support\Str::limit($paramText, 40) }}</div>
                                        <div class="small text-muted mt-1" title="{{ $methodText }}"><i class="fas fa-microscope me-1"></i>{{ \Illuminate\Support\Str::limit($methodText, 50) }}</div>
                                    </td>
                                    <td class="text-muted">{{ Str::limit($s->description, 60) ?: '-' }}</td>
                                    <td>
                                        <span class="badge bg-secondary px-2 py-1">{{ $s->storageLocation->code ?? '' }}</span>
                                        <div class="small ms-1 text-muted">{{ $s->storageLocation->name ?? '-' }}</div>
                                    </td>
                                    <td class="text-muted small">{{ $s->accepted_at ? \Carbon\Carbon::parse($s->accepted_at)->format('d.m.Y H:i') : '-' }}</td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm shadow-sm">
                                            <button type="button" class="btn btn-info text-white btn-view-details" data-id="{{ $s->id }}" title="Görüntüle">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button type="button" class="btn btn-warning btn-edit-details" data-id="{{ $s->id }}" title="Detayları Düzenle">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-danger btn-revert-acceptance" data-id="{{ $s->id }}" title="Kabulü Geri Al (İptal)">
                                                <i class="fas fa-undo-alt"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer bg-light py-2">
                <button type="button" class="btn btn-secondary fw-bold px-4" data-bs-dismiss="modal">KAPAT</button>
            </div>
        </div>
    </div>
</div>
@endforeach

{{-- GEÇMİŞ KABULLER DETAY MODALI (GÖZ İKONU) --}}
<div class="modal fade" id="sampleDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white py-2">
                <h6 class="modal-title fw-bold"><i class="fas fa-microscope me-1"></i> Numune Gelişmiş Detayları - <span id="modalBarcode" class="text-warning"></span></h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body bg-light" id="modalBodyContent">
                <div class="text-center py-4"><i class="fas fa-spinner fa-spin fa-2x text-primary"></i></div>
            </div>
            <div class="modal-footer py-1">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kapat</button>
            </div>
        </div>
    </div>
</div>

{{-- NUMUNE DÜZENLEME MODALI (KALEM İKONU) --}}
<div class="modal fade" id="sampleEditModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <form id="editSampleForm">
                @csrf
                <input type="hidden" id="edit_sample_id" name="sample_id">
                <div class="modal-header bg-warning text-dark py-3">
                    <h6 class="modal-title fw-bold"><i class="fas fa-edit me-1"></i> Numune Detaylarını Düzenle - <span id="editModalBarcode" class="text-primary font-monospace"></span></h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body bg-light">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Depolama Alanı</label>
                            <select class="form-select form-select-sm" name="storage_location_id" id="edit_storage_location_id">
                                @foreach($locations as $loc)
                                    <option value="{{ $loc->id }}">{{ $loc->name }} ({{ $loc->code }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Alındığı Yer</label>
                            <input type="text" class="form-control form-control-sm" name="sampling_location" id="edit_sampling_location">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Ambalaj Tipi</label>
                            <input type="text" class="form-control form-control-sm" name="packaging_type" id="edit_packaging_type">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Mühür No</label>
                            <input type="text" class="form-control form-control-sm" name="seal_number" id="edit_seal_number">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Ortam Sıcaklığı (°C)</label>
                            <input type="text" class="form-control form-control-sm" name="environment_temp" id="edit_environment_temp">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Nasıl Taşındı</label>
                            <select class="form-select form-select-sm" name="transport_method" id="edit_transport_method">
                                <option value="Uygun">Uygun</option>
                                <option value="Uygun Değil">Uygun Değil</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Korumalı Mı?</label>
                            <select class="form-select form-select-sm" name="is_protected" id="edit_is_protected">
                                <option value="">Seçiniz</option>
                                <option value="Evet">Evet</option>
                                <option value="Hayır">Hayır</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Tutanak No</label>
                            <input type="text" class="form-control form-control-sm" name="report_number" id="edit_report_number">
                        </div>
                        <div class="col-md-6">
    <label class="form-label small fw-bold">Açıklama / İçerik</label>
    <textarea class="form-control form-control-sm" name="description" id="edit_description" rows="2"></textarea>
</div>
<div class="col-md-6">
    <label class="form-label small fw-bold">Kabul Tarihi</label>
    <input type="datetime-local" class="form-control form-control-sm" name="accepted_at" id="edit_accepted_at">
</div>
                    </div>
                </div>
                <div class="modal-footer bg-white py-2">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">İptal</button>
                    <button type="submit" class="btn btn-warning btn-sm fw-bold"><i class="fas fa-save me-1"></i> Değişiklikleri Kaydet</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    const personnels = @json($personnels);
    
    // YENİ EKLENEN: Controller'dan gelen verileri JS dizisine çeviriyoruz
    const completedOffers = @json($activeOffers->map(function($o) { 
        return ['id' => $o->id, 'text' => $o->offer_no . ' - ' . ($o->customer->name ?? $o->customer->company_name ?? 'Bilinmeyen Müşteri')]; 
    }));
    
    const allOffers = @json($allPendingOffers->map(function($o) { 
        return ['id' => $o->id, 'text' => $o->offer_no . ' - ' . ($o->customer->name ?? $o->customer->company_name ?? 'Bilinmeyen Müşteri')]; 
    }));
</script>

<script>
$(document).ready(function() {
    toastr.options = { "closeButton": true, "progressBar": true, "positionClass": "toast-top-right" };

    $('#offerSelect').select2({ theme: 'bootstrap-5', placeholder: "Teklif Ara veya Seçin..." });

    // Select2'yi yeniden dolduran dinamik fonksiyon
    function populateOfferDropdown(data) {
        let select = $('#offerSelect');
        select.empty(); 
        select.append('<option value="">-- Tüm Numunelerini Getirmek İçin Bir Teklif Seçin --</option>');
        
        data.forEach(function(item) {
            select.append(new Option(item.text, item.id, false, false));
        });
        
        // Select2'ye verinin değiştiğini haber ver
        select.trigger('change');
    }

    // Sayfa ilk yüklendiğinde sadece planı bitenleri göster
    populateOfferDropdown(completedOffers);

    // Switch butonuna tıklandığında listeyi anında değiştir
    $('#toggleAllOffersSwitch').on('change', function() {
        if($(this).is(':checked')) {
            populateOfferDropdown(allOffers);
            toastr.info('Henüz "Planlandı" aşamasında olan teklifler de listeye eklendi.', 'Genişletilmiş Liste');
        } else {
            populateOfferDropdown(completedOffers);
            toastr.success('Sadece planı "Tamamlandı" olanlar listeleniyor.', 'Filtre Uygulandı');
        }
    });

    let historyTable = $('#acceptedSamplesTable').DataTable({
        "language": { "url": "https://cdn.datatables.net/plug-ins/1.13.6/i18n/tr.json" },
        "order": false,
        "pageLength": 15,
        "info": true,
        "lengthChange": true
    });

    $('#historyFilter').select2({ theme: 'bootstrap-5', dropdownParent: $('#historyPane') });
    
    $('#historyFilter').on('change', function() {
        let val = $(this).val();
        historyTable.column(0).search(val ? '^' + $.fn.dataTable.util.escapeRegex(val) + '$' : '', true, false).draw();
        
        if (val) {
            $('#btnPrintHistory').fadeIn();
        } else {
            $('#btnPrintHistory').fadeOut();
        }
    });

    $('#btnPrintHistory').on('click', function() {
        let offerNo = $('#historyFilter').val();
        if (offerNo) {
            window.open("/admin/sample-management/print-delivery/" + offerNo, "İletimFormuYazdir", "width=1000,height=800,scrollbars=yes");
        }
    });

    function getCurrentDateTimeLocal() {
        let now = new Date();
        now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
        return now.toISOString().slice(0,16);
    }

    $('#masterDate').val(getCurrentDateTimeLocal());

    $('#masterSampler').on('change', function() {
        let val = $(this).val();
        if(val) {
            $('.sampler-select').val(val);
            toastr.info('Personel tüm satırlara uygulandı.');
        }
    });

    $('#masterDate').on('change', function() {
        let val = $(this).val();
        if(val) {
            $('.accepted-date-input').val(val);
            toastr.info('Kabul tarihi tüm satırlara uygulandı.');
        }
    });

    let pendingBarcodeToCheck = null;

    $('#btnFetchOfferSamples').on('click', function() {
        let offerId = $('#offerSelect').val();
        let tbody = $('#multiSampleTbody');
        
        if(!offerId) return toastr.warning('Lütfen bir teklif seçin.');

        try { document.getElementById('pending-tab').click(); } catch(e) {}

        tbody.html('<tr><td colspan="8" class="text-center py-5"><i class="fas fa-spinner fa-spin fa-3x text-primary mb-3"></i><br><h5 class="text-primary">Numuneler Yükleniyor...</h5></td></tr>');

        $.ajax({
            url: "{{ route('admin.sample-management.get-by-offer') }}",
            type: "GET",
            data: { offer_id: offerId },
            success: function(response) {
                if(response.status === 'success') {
                    let html = '';
                    let defaultDateTime = getCurrentDateTimeLocal();
                    let indexCounter = 1;

                    response.data.forEach(function(item) {
                        let paramName = item.analysis_summary || 'Belirtilmedi';
                        let matchedMethods = [];
                        let storageConditions = [];

                        if (item.offer && item.offer.items && item.offer.items.length > 0) {
                            item.offer.items.forEach(oItem => {
                                if (oItem.parameter) {
                                    let pName = oItem.parameter.name || '';
                                    let pMethod = oItem.parameter.analysis_methods || '';
                                    let pStorage = oItem.parameter.storage_conditions || '';

                                    if (paramName.toLowerCase().includes(pName.toLowerCase()) || pName.toLowerCase().includes(paramName.toLowerCase())) {
                                        if (pMethod && !matchedMethods.includes(pMethod)) matchedMethods.push(pMethod);
                                        if (pStorage && !storageConditions.includes(pStorage)) storageConditions.push(pStorage);
                                    }
                                }
                            });
                        }

                        let finalMethodText = matchedMethods.length > 0 ? matchedMethods.join(', ') : 'Metot Belirtilmedi';
                        let finalStorageText = storageConditions.length > 0 ? storageConditions.join(', ') : '';

                        let paramColumnHtml = `<span class="fw-bold text-dark">${paramName}</span><br>
                                               <small class="text-muted"><i class="fas fa-microscope"></i> ${finalMethodText}</small>`;
                        let contentValue = finalStorageText ? 'Saklama Koşulu: ' + finalStorageText + '\n' : '';
                        let samplerOptions = '<option value="">Seçiniz</option>';
                        let offerSamplerId = item.offer ? item.offer.sampler_personnel_id : null;
                        
                        if(typeof personnels !== 'undefined' && personnels.length > 0) {
                            personnels.forEach(p => {
                                let selected = (offerSamplerId == p.id) ? 'selected' : '';
                                samplerOptions += `<option value="${p.id}" ${selected}>${p.name}</option>`;
                            });
                        }

                        html += `
                        <tr class="sample-row" id="row_${item.barcode}">
                            <td class="text-center align-middle">
                                <input type="checkbox" class="form-check-input sample-checkbox" value="${item.id}" style="width:1.3em; height:1.3em;">
                            </td>
                            <td class="text-center align-middle fw-bold text-muted">${indexCounter++}</td>
                            <td class="font-monospace fw-bold text-primary align-middle">${item.barcode}</td>
                            <td class="align-middle lh-sm">${paramColumnHtml}</td>
                            <td class="align-middle">
                                <textarea class="table-input content-input form-control shadow-none" rows="2" placeholder="Numune hakkında ek notlar...">${contentValue}</textarea>
                            </td>
                            <td class="align-middle">
                                <input type="text" class="table-input arrival-input form-control form-control-sm shadow-none" value="${item.arrival_type || ''}" placeholder="Kargo vb.">
                            </td>
                            <td class="align-middle">
                                <select class="table-input sampler-select form-select form-select-sm shadow-none">${samplerOptions}</select>
                            </td>
                            <td class="align-middle">
                                <input type="datetime-local" class="table-input accepted-date-input form-control form-control-sm shadow-none" value="${defaultDateTime}">
                            </td>
                        </tr>`;
                    });
                    
                    tbody.html(html);
                    $('#massActionArea').slideDown();
                    $('#masterControlsArea').slideDown(); 
                    $('#selectAllCheckbox').prop('disabled', false).prop('checked', false);
                    
                    if (pendingBarcodeToCheck) {
                        setTimeout(() => {
                            checkAndScrollToRow(pendingBarcodeToCheck);
                            pendingBarcodeToCheck = null;
                        }, 150);
                    } else {
                        $('#barcodeInput').focus(); 
                    }

                } else if(response.status === 'empty') {
                    tbody.html(`<tr><td colspan="8" class="text-center py-5 text-success"><i class="fas fa-check-circle fa-2x mb-3 d-block"></i>${response.message}</td></tr>`);
                    $('#massActionArea').hide();
                    $('#masterControlsArea').hide();
                    $('#selectAllCheckbox').prop('disabled', true);
                } else {
                    toastr.error(response.message);
                }
                updateBadge();
            },
            error: function() {
                toastr.error("Sunucu ile bağlantı kurulamadı.");
                tbody.html('<tr><td colspan="8" class="text-center py-5 text-danger">Hata oluştu. Lütfen tekrar deneyin.</td></tr>');
            }
        });
    });

    function checkAndScrollToRow(barcode) {
        let row = $('#row_' + barcode);
        if(row.length > 0) {
            let checkbox = row.find('.sample-checkbox');
            if(!checkbox.is(':checked')) {
                checkbox.prop('checked', true).trigger('change');
                toastr.success(barcode + ' eklendi.');
            } else {
                toastr.info('Bu barkod zaten listeye eklenmiş.');
            }
            $('.table-responsive').animate({ scrollTop: row.prop("offsetTop") - 50 }, 500);
        }
    }

    function updateBadge() {
        let count = $('.sample-checkbox:checked').length;
        $('#selectedCountBadge').text('Seçili: ' + count);
    }

    $(document).on('change', '.sample-checkbox', function() {
        let row = $(this).closest('tr');
        if($(this).is(':checked')) {
            row.addClass('highlight-row');
        } else {
            row.removeClass('highlight-row');
            $('#selectAllCheckbox').prop('checked', false);
        }
        updateBadge();
    });

    $('#selectAllCheckbox').on('change', function() {
        let isChecked = $(this).is(':checked');
        $('.sample-checkbox').prop('checked', isChecked).trigger('change');
    });

    $('#btnFetchBarcode').on('click', function() {
        try { document.getElementById('pending-tab').click(); } catch(e) {}

        let barcode = $('#barcodeInput').val().trim();
        if(!barcode) return toastr.warning('Lütfen bir barkod giriniz.');

        let row = $('#row_' + barcode);
        
        if(row.length > 0) {
            checkAndScrollToRow(barcode);
            $('#barcodeInput').val('').focus();
        } else {
            $.ajax({
                url: "{{ route('admin.sample-management.find-offer-by-barcode') }}",
                type: "POST",
                data: { barcode: barcode, _token: "{{ csrf_token() }}" },
                success: function(res) {
                    if(res.status === 'success') {
                        pendingBarcodeToCheck = barcode; 
                        
                        // YENİ EKLENEN: Barkodu okutulan teklif planlanmamış bir teklifse Switch'i otomatik aç
                        let offerExistsInCompleted = completedOffers.some(o => o.id == res.offer_id);
                        if(!offerExistsInCompleted) {
                            $('#toggleAllOffersSwitch').prop('checked', true).trigger('change');
                        }

                        $('#offerSelect').val(res.offer_id).trigger('change');
                        $('#btnFetchOfferSamples').click();
                    } else {
                        toastr.error(res.message);
                        $('#barcodeInput').val('').focus();
                    }
                },
                error: function() {
                    toastr.error('Barkod sorgulanırken hata oluştu.');
                    $('#barcodeInput').val('').focus();
                }
            });
        }
    });

    $('#barcodeInput').on('keypress', function(e) {
        if(e.which === 13) {
            e.preventDefault();
            $('#btnFetchBarcode').click();
        }
    });

    $('#btnAcceptMultiple').on('click', function(e) {
        e.preventDefault();

        let samplesToProcess = [];
        
        $('.sample-checkbox:checked').each(function() {
            let row = $(this).closest('tr');
            samplesToProcess.push({
                id: $(this).val(),
                content_note: row.find('.content-input').val(),
                arrival_type: row.find('.arrival-input').val(),
                sampler_id: row.find('.sampler-select').val(),
                accepted_at: row.find('.accepted-date-input').val()
            });
        });

        let storageId = $('#massStorageSelect').val();

        if(samplesToProcess.length === 0) return toastr.warning('Lütfen kabul edilecek numune seçin.');
        if(!storageId) {
            toastr.error('Lütfen numuneleri yerleştireceğiniz DEPO ALANINI seçin.');
            $('#massStorageSelect').focus();
            return;
        }

        let advancedData = {
            sampling_location: $('#adv_location').val(),
            coordinate_x: $('#adv_coord_x').val(),
            coordinate_y: $('#adv_coord_y').val(),
            sampling_start_date: $('#adv_start_date').val(),
            packaging_type: $('#adv_packaging').val(),
            environment_temp: $('#adv_temp').val(),
            transport_method: $('#adv_transport').val(),
            seal_number: $('#adv_seal').val(),
            is_protected: $('#adv_protected').val(),
            report_number: $('#adv_report_no').val()
        };

        let btn = $(this);
        let originalText = btn.html();
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> KAYDEDİLİYOR...');

        $.ajax({
            url: "{{ route('admin.sample-management.accept-multiple') }}",
            type: "POST",
            method: "POST",
            headers: { 'X-CSRF-TOKEN': "{{ csrf_token() }}" },
            data: {
                samples: samplesToProcess,
                storage_location_id: storageId,
                advanced_options: advancedData 
            },
            success: function(response) {
                if(response.status === 'success') {
                    toastr.success(response.message);
                    setTimeout(function(){ location.reload(); }, 1500);
                } else {
                    toastr.error(response.message);
                    btn.prop('disabled', false).html(originalText);
                }
            },
            error: function(xhr) {
                btn.prop('disabled', false).html(originalText);
                if(xhr.responseJSON && xhr.responseJSON.message) {
                    toastr.error(xhr.responseJSON.message, 'Sistem Hatası', {timeOut: 10000});
                } else {
                    toastr.error('İşlem sırasında sunucu hatası oluştu.');
                }
            }
        });
    });

    $(document).on('keyup', '.modal-barcode-search', function() {
        let targetId = $(this).data('target');
        let value = $(this).val().toLowerCase();
        
        $('#' + targetId + ' tbody tr').filter(function() {
            let barcodeText = $(this).find('td:first').text().toLowerCase();
            $(this).toggle(barcodeText.indexOf(value) > -1);
        });
    });

    $(document).on('click', '.btn-view-details', function() {
        let id = $(this).data('id');
        let modal = new bootstrap.Modal(document.getElementById('sampleDetailsModal'));
        $('#modalBodyContent').html('<div class="text-center py-4"><i class="fas fa-spinner fa-spin fa-2x text-primary"></i><br>Detaylar Çekiliyor...</div>');
        modal.show();

        $.ajax({
            url: "/admin/sample-management/get-details/" + id,
            type: "GET",
            success: function(res) {
                if(res.status === 'success') {
                    let d = res.data;
                    $('#modalBarcode').text(d.barcode);
                    
                    let html = `
                        <div class="row g-3">
                            <div class="col-md-6 border-bottom pb-2"><strong><i class="fas fa-map-marker-alt text-muted me-1"></i> Alındığı Yer:</strong> ${d.sampling_location || '-'}</div>
                            <div class="col-md-6 border-bottom pb-2"><strong><i class="fas fa-box text-muted me-1"></i> Ambalaj Tipi:</strong> ${d.packaging_type || '-'}</div>
                            
                            <div class="col-md-6 border-bottom pb-2"><strong><i class="fas fa-lock text-muted me-1"></i> Mühür No:</strong> ${d.seal_number || '-'}</div>
                            <div class="col-md-6 border-bottom pb-2"><strong><i class="fas fa-temperature-low text-muted me-1"></i> Ortam Sıcaklığı:</strong> ${d.environment_temp ? d.environment_temp + ' °C' : '-'}</div>
                            
                            <div class="col-md-6 border-bottom pb-2"><strong><i class="fas fa-truck text-muted me-1"></i> Nasıl Taşındı:</strong> ${d.transport_method || '-'}</div>
                            <div class="col-md-6 border-bottom pb-2"><strong><i class="fas fa-shield-alt text-muted me-1"></i> Korumalı Mı:</strong> <span class="badge ${d.is_protected === 'Evet' ? 'bg-success' : 'bg-secondary'}">${d.is_protected || '-'}</span></div>
                            
                            <div class="col-md-12 pt-2"><strong><i class="fas fa-file-alt text-muted me-1"></i> Tutanak No:</strong> ${d.report_number || '-'}</div>
                        </div>`;
                    $('#modalBodyContent').html(html);
                } else {
                    $('#modalBodyContent').html(`<div class="alert alert-danger fw-bold"><i class="fas fa-times-circle me-2"></i>${res.message}</div>`);
                }
            },
            error: function(xhr) {
                let errorMsg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Bilinmeyen bir sunucu hatası oluştu.';
                $('#modalBodyContent').html(`<div class="alert alert-danger fw-bold"><i class="fas fa-exclamation-triangle me-2"></i>${errorMsg}</div>`);
            }
        });
    });

    $(document).on('click', '.btn-edit-details', function() {
    let id = $(this).data('id');
    
    $.ajax({
        url: "/admin/sample-management/get-details/" + id,
        type: "GET",
        success: function(res) {
            if(res.status === 'success') {
                let d = res.data;
                $('#edit_sample_id').val(d.id);
                $('#editModalBarcode').text(d.barcode);
                
                $('#edit_storage_location_id').val(d.storage_location_id);
                $('#edit_sampling_location').val(d.sampling_location);
                $('#edit_packaging_type').val(d.packaging_type);
                $('#edit_seal_number').val(d.seal_number);
                $('#edit_environment_temp').val(d.environment_temp);
                $('#edit_transport_method').val(d.transport_method || 'Uygun');
                $('#edit_is_protected').val(d.is_protected);
                $('#edit_report_number').val(d.report_number);

                // --- YENİ EKLENEN KISIM ---
                $('#edit_description').val(d.description);
                $('#edit_accepted_at').val(d.accepted_at_formatted); // Controller'dan gelen özel formatlı tarih
                // --------------------------

                new bootstrap.Modal(document.getElementById('sampleEditModal')).show();
            } else {
                toastr.error(res.message);
            }
        },
        error: function() {
            toastr.error('Veriler çekilirken hata oluştu.');
        }
    });
});

    $('#editSampleForm').on('submit', function(e) {
        e.preventDefault();
        let id = $('#edit_sample_id').val();
        let btn = $(this).find('button[type="submit"]');
        let origText = btn.html();
        
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Kaydediliyor...');

        $.ajax({
            url: "/admin/sample-management/update-accepted-details/" + id,
            type: "POST",
            data: $(this).serialize(),
            success: function(res) {
                if(res.status === 'success') {
                    toastr.success(res.message);
                    $('#sampleEditModal').modal('hide');
                    setTimeout(() => location.reload(), 1000); 
                } else {
                    toastr.error(res.message);
                }
            },
            error: function(xhr) {
                toastr.error('Güncelleme sırasında hata oluştu.');
            },
            complete: function() {
                btn.prop('disabled', false).html(origText);
            }
        });
    });

    $(document).on('click', '.btn-revert-acceptance', function() {
    let btn = $(this);
    let id = btn.data('id');
    let row = btn.closest('tr'); 
    let originalHtml = btn.html(); // Butonun orijinal ikonunu sakla
    
    if(confirm('DİKKAT: Bu numunenin kabul işlemini iptal edip tekrar bekleyenler listesine almak istediğinize emin misiniz?')) {
        
        // İşlem başladığında butonu kilitle ve spinner ekle
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');
        
        $.ajax({
            url: "/admin/sample-management/revert-acceptance/" + id,
            type: "POST",
            data: { _token: "{{ csrf_token() }}" },
            success: function(res) {
                if(res.status === 'success') {
                    toastr.success(res.message);
                    
                    // Satırı yavaşça kaybet
                    row.fadeOut(400, function() {
                        // Modalı kapatıp sayfayı yenile
                        $('.modal').modal('hide'); 
                        setTimeout(() => location.reload(), 300);
                    });
                } else {
                    toastr.error(res.message);
                    // Başarısız olursa butonu eski haline getir
                    btn.prop('disabled', false).html(originalHtml);
                }
            },
            error: function(xhr) {
                // Sunucudan dönen gerçek bir hata mesajı varsa onu göster, yoksa varsayılanı bas
                let errorMsg = xhr.responseJSON && xhr.responseJSON.message 
                               ? xhr.responseJSON.message 
                               : 'Geri alma işlemi sırasında bir sunucu hatası oluştu.';
                               
                toastr.error(errorMsg);
                btn.prop('disabled', false).html(originalHtml);
            }
        });
    }
});

});
</script>
@endpush