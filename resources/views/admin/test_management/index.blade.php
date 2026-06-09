@extends('layouts.admin')
@section('title', 'Analiz ve Sonuç Girişi')

@push('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    
    <style>
        .result-input { border: 1px solid #ced4da; font-weight: bold; color: #495057; transition: all 0.3s ease; }
        .result-input:focus { border-color: #0d6efd; box-shadow: 0 0 0 0.2rem rgba(13,110,253,.25); }
        .bg-success-subtle { background-color: #d1e7dd !important; }
        .bg-danger-subtle { background-color: #f8d7da !important; }
        .metot-link { text-decoration: none; font-weight: bold; color: #0dcaf0; transition: color 0.2s; }
        .metot-link:hover { color: #055160; text-decoration: underline; }
        .select2-container .select2-selection--single { min-height: 38px !important; }
        .select2-container--bootstrap-5 .select2-selection--single .select2-selection__arrow { top: 50%; transform: translateY(-50%); }
        
        /* DASHBOARD VE TABLO TASARIMLARI */
        .modal-table-sm { table-layout: fixed !important; width: 100% !important; }
        .modal-table-sm th, .modal-table-sm td { padding: 0.5rem; font-size: 0.85rem; vertical-align: middle; overflow: hidden; text-overflow: ellipsis; }
        .summary-card { cursor: pointer; transition: transform 0.2s, box-shadow 0.2s; opacity: 0.8; }
        .summary-card:hover { transform: translateY(-3px); box-shadow: 0 6px 12px rgba(0,0,0,0.1) !important; opacity: 1; }
        .summary-card.active-filter { opacity: 1; transform: scale(1.03); box-shadow: 0 4px 15px rgba(0,0,0,0.15) !important; border: 2px solid #333 !important; }
        .dt-search-large label { margin-bottom: 0; font-weight: bold; color: #495057; }
        .dt-search-large input { width: 300px !important; border-radius: 20px; border: 2px solid #0d6efd; padding: 0.3rem 1rem; outline: none; margin-left: 10px; }
        .dt-search-large input:focus { box-shadow: 0 0 5px rgba(13,110,253,0.5); }
        .progress-thin { height: 6px; border-radius: 3px; }

        /* MANUEL ARAMA ALANI STİLİ */
        .manual-search-container {
            background: #f8f9fa;
            padding: 15px;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    </style>
@endpush

@php
    // ANA SAYFA İÇİN İSTATİSTİK HESAPLAMALARI
    $statNotStarted = 0;
    $statInProgress = 0;
    $statCompleted = 0;

    foreach($offersForAnalysis as $offer) {
        $totalParams = 0;
        $enteredParams = 0;

        foreach($offer->samples as $sample) {
            if ($sample->global_status == 'İmha Edildi') continue;
            
            // 1 Barkod = 1 Parametre olduğu için her numunede sayacı 1 artırıyoruz
            $totalParams++; 
            
            // Numuneye ait kaydedilmiş bir sonuç var mı kontrol et
            foreach($sample->workOrders as $wo) {
                if ($wo->result && !empty($wo->result->result_value)) {
                    $enteredParams++;
                    break; // Bu numune için sonuç bulundu, diğer iş emirlerine bakmaya gerek yok
                }
            }
        }

        $offer->total_params = $totalParams;
        $offer->entered_params = $enteredParams;
        $offer->progress_percent = $totalParams > 0 ? round(($enteredParams / $totalParams) * 100) : 0;

        if ($totalParams == 0 || $enteredParams == 0) {
            $offer->calc_status = 'Başlamadı';
            $statNotStarted++;
        } elseif ($enteredParams < $totalParams) {
            $offer->calc_status = 'Devam Ediyor';
            $statInProgress++;
        } else {
            $offer->calc_status = 'Tamamlandı';
            $statCompleted++;
        }
    }
@endphp

@section('content')
<div class="container-fluid px-4 mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-microscope me-2 text-primary"></i>Analiz Sonuç Girişi</h1>
        <button class="btn btn-warning shadow-sm fw-bold" data-bs-toggle="modal" data-bs-target="#subParameterModal">
            <i class="fas fa-sitemap me-1"></i> Alt Parametre Yönetimi
        </button>
    </div>

    {{-- DASHBOARD KARTLARI --}}
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0 border-start border-4 border-primary summary-card active-filter main-filter-card" data-status="all">
                <div class="card-body p-3 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs fw-bold text-primary text-uppercase mb-1">Tüm Teklifler</div>
                        <div class="h4 mb-0 fw-bold text-gray-800">{{ $offersForAnalysis->count() }}</div>
                    </div>
                    <i class="fas fa-list fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 border-start border-4 border-secondary summary-card main-filter-card" data-status="Başlamadı">
                <div class="card-body p-3 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs fw-bold text-secondary text-uppercase mb-1">Hiç Başlamayan</div>
                        <div class="h4 mb-0 fw-bold text-gray-800">{{ $statNotStarted }}</div>
                    </div>
                    <i class="fas fa-stop-circle fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 border-start border-4 border-warning summary-card main-filter-card" data-status="Devam Ediyor">
                <div class="card-body p-3 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs fw-bold text-warning text-uppercase mb-1">Devam Eden</div>
                        <div class="h4 mb-0 fw-bold text-gray-800">{{ $statInProgress }}</div>
                    </div>
                    <i class="fas fa-spinner fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 border-start border-4 border-success summary-card main-filter-card" data-status="Tamamlandı">
                <div class="card-body p-3 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs fw-bold text-success text-uppercase mb-1">Biten (İnceleme Bekliyor)</div>
                        <div class="h4 mb-0 fw-bold text-gray-800">{{ $statCompleted }}</div>
                    </div>
                    <i class="fas fa-check-double fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- AKTİF TEKLİFLER TABLOSU --}}
    <div class="card shadow mb-4 border-top-primary">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="mainOffersTable" width="100%">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Teklif No</th>
                            <th>Müşteri Bilgisi</th>
                            <th class="text-center">Numune Sayısı</th>
                            <th>Analiz İlerlemesi</th>
                            <th style="display:none;">Durum</th> 
                            <th class="text-center pe-3" width="160">Aksiyon</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($offersForAnalysis as $offer)
                        <tr>
                            <td class="fw-bold text-primary fs-5 ps-3">{{ $offer->offer_no }}</td>
                            <td class="fw-bold text-danger"><i class="fas fa-user-secret me-1"></i> Müşteri Gizlidir</td>
                            <td class="text-center">
                                <span class="badge bg-dark fs-6">{{ $offer->samples->count() }} Numune</span>
                            </td>
                            <td>
                                @php
                                    $pColor = 'secondary';
                                    if($offer->calc_status == 'Devam Ediyor') $pColor = 'warning';
                                    if($offer->calc_status == 'Tamamlandı') $pColor = 'success';
                                @endphp
                                <div class="d-flex justify-content-between small fw-bold text-muted mb-1">
                                    <span>%{{ $offer->progress_percent }} Tamamlandı</span>
                                    <span>{{ $offer->entered_params }} / {{ $offer->total_params }} Parametre</span>
                                </div>
                                <div class="progress progress-thin">
                                    <div class="progress-bar bg-{{ $pColor }}" style="width: {{ $offer->progress_percent }}%"></div>
                                </div>
                            </td>
                            <td style="display:none;">{{ $offer->calc_status }}</td>
                            <td class="text-center pe-3">
                                @if($offer->calc_status == 'Başlamadı')
                                    <button class="btn btn-sm btn-outline-primary w-100 fw-bold shadow-sm btn-open-analysis" data-id="{{ $offer->id }}" data-no="{{ $offer->offer_no }}">
                                        <i class="fas fa-play me-1"></i> Sonuç Girmeye Başla
                                    </button>
                                @elseif($offer->calc_status == 'Devam Ediyor')
                                    <button class="btn btn-sm btn-warning text-dark w-100 fw-bold shadow-sm btn-open-analysis" data-id="{{ $offer->id }}" data-no="{{ $offer->offer_no }}">
                                        <i class="fas fa-spinner fa-spin me-1"></i> Devam Et
                                    </button>
                                @else
                                    <button class="btn btn-sm btn-success w-100 fw-bold shadow-sm btn-open-analysis" data-id="{{ $offer->id }}" data-no="{{ $offer->offer_no }}">
                                        <i class="fas fa-check-double me-1"></i> İncele & Bitir
                                    </button>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- DİNAMİK SONUÇ GİRİŞ MODALI --}}
<div class="modal fade" id="analysisModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content bg-light">
            <div class="modal-header bg-primary text-white py-3">
                <h5 class="modal-title fw-bold"><i class="fas fa-vials me-2"></i> Analiz Veri Girişi - Teklif: <span id="modalOfferNo" class="text-warning"></span></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            
            <div class="modal-body p-0" id="modalAnalysisBody">
                <div class="text-center py-5"><i class="fas fa-spinner fa-spin fa-3x text-primary"></i><h5 class="mt-3">Yükleniyor...</h5></div>
            </div>

            <div class="modal-footer bg-white border-top py-3 d-flex justify-content-between align-items-center shadow-lg">
                <div>
                    <button type="button" class="btn btn-primary fw-bold px-5 py-2 shadow-sm" id="btnSaveBulkResults">
                        <i class="fas fa-save me-2"></i> GİRİLEN TÜM SONUÇLARI KAYDET
                    </button>
                    <span class="text-muted small ms-3 fw-bold"><i class="fas fa-magic text-warning me-1"></i> Kaydettikten sonra sistem otomatik referans (Min/Max) kıyaslaması yapıp ekranı günceller.</span>
                </div>
                <div>
                    <button type="button" class="btn btn-secondary fw-bold px-4 me-2" data-bs-dismiss="modal">KAPAT / SONRA DEVAM ET</button>
                    <button type="button" class="btn btn-success fw-bold px-5 shadow" id="btnCompleteOffer">
                        <i class="fas fa-check-double me-2"></i> TÜMÜ BİTTİ (RAPORLAMAYA GÖNDER)
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ALT PARAMETRE SONUÇ GİRİŞ MODALI (DİNAMİK THEAD) --}}
<div class="modal fade" id="subResultModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl"> 
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-info text-white py-3">
                <h5 class="modal-title fw-bold text-dark"><i class="fas fa-list-ol me-2"></i> Alt Parametre (Element) Sonuçları</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body bg-light p-0 table-responsive">
                <input type="hidden" id="currentSubResultSampleId">
                <input type="hidden" id="currentSubResultParamId">
                
                <table class="table table-hover align-middle mb-0">
                    {{-- Dinamik Başlık Alanı (Ağır Metale Göre Değişir) --}}
                    <thead class="table-light" id="subResultThead">
                        <tr>
                            <th>Parametre (Element)</th>
                            <th width="160">Sonuç Değeri</th>
                            <th width="130">Belirsizlik (±)</th>
                            <th width="200">Açıklama / Not</th>
                        </tr>
                    </thead>
                    <tbody id="subResultTbody">
                    </tbody>
                </table>
            </div>
            <div class="modal-footer bg-white py-2">
                <button type="button" class="btn btn-secondary btn-sm fw-bold px-4" data-bs-dismiss="modal">İptal</button>
                <button type="button" class="btn btn-info text-dark btn-sm fw-bold px-4 shadow-sm" id="btnSaveSubResultModal"><i class="fas fa-check me-1"></i> Değerleri Uygula</button>
            </div>
        </div>
    </div>
</div>

{{-- ALT PARAMETRE YÖNETİM MODALI --}}
<div class="modal fade" id="subParameterModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-warning text-dark py-3">
                <h5 class="modal-title fw-bold"><i class="fas fa-sitemap me-2"></i> Dinamik Alt Parametre Yönetimi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body bg-light p-4">
                <div class="mb-4 p-3 bg-white border rounded shadow-sm">
                    <label class="fw-bold mb-2">Ana Parametre Seçin <span class="text-danger">*</span></label>
                    <select class="form-select select2-subparam" id="mainParamSelect" style="width: 100%;">
                        <option value="">-- Arama Yaparak Ana Parametre Seçin --</option>
                    </select>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 fw-bold">Alt Parametre Listesi</h6>
                        <button class="btn btn-primary btn-sm fw-bold" id="btnToggleAddForm" disabled>
                            <i class="fas fa-plus me-1"></i> Yeni Ekle
                        </button>
                    </div>
                    
                    <div class="card-body bg-light border-bottom" id="subParamAddSection" style="display: none;">
                        <form id="addSubParamForm">
                            <input type="hidden" id="edit_sub_param_id" value="">
                            <div class="row g-2 align-items-end">
                                <div class="col-md-2">
                                    <label class="small fw-bold text-muted">Kısa Ad (Örn: Cd)</label>
                                    <input type="text" id="sub_code" class="form-control form-control-sm" placeholder="Opsiyonel">
                                </div>
                                <div class="col-md-5">
                                    <label class="small fw-bold text-muted">Uzun Ad <span class="text-danger">*</span></label>
                                    <input type="text" id="sub_name" class="form-control form-control-sm" required>
                                </div>
                                <div class="col-md-2">
                                    <label class="small fw-bold text-muted">Birim</label>
                                    <input type="text" id="sub_unit" class="form-control form-control-sm" placeholder="mg/L vb.">
                                </div>
                                <div class="col-md-3 text-end d-flex gap-1">
                                    <button type="button" class="btn btn-sm btn-secondary w-100 fw-bold shadow-sm" id="btnCancelEdit" style="display:none;">İPTAL</button>
                                    <button type="submit" class="btn btn-sm btn-success w-100 fw-bold shadow-sm" id="btnSubmitSubParam">
                                        <i class="fas fa-save"></i> KAYDET
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">Uzun Ad / İçerik</th>
                                        <th>Kısa Ad</th>
                                        <th class="text-center">Birim</th>
                                        <th class="text-center pe-3" width="80">İşlem</th>
                                    </tr>
                                </thead>
                                <tbody id="subParamsTbody">
                                    <tr><td colspan="4" class="text-center py-4 text-muted">Lütfen yukarıdan ana parametre seçin.</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light py-2">
                <button type="button" class="btn btn-secondary btn-sm fw-bold px-4" data-bs-dismiss="modal">KAPAT</button>
            </div>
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
$(document).ready(function() {
    toastr.options = { "closeButton": true, "progressBar": true, "timeOut": "5000" };

    // ==========================================
    // ANA SAYFA TABLOSU VE FİLTRELEME
    // ==========================================
    let mainTable = $('#mainOffersTable').DataTable({ 
        "language": { "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/tr.json" }, 
        "order": [],
        "dom": '<"d-flex justify-content-between p-3"<"h6 text-primary fw-bold"><"dt-search-large"f>>rt<"bottom p-3"ip><"clear">'
    });
    $('.dt-search-large input').attr('placeholder', 'Teklif No ile Ara...');

    $('.main-filter-card').on('click', function() {
        $('.main-filter-card').removeClass('active-filter border-dark');
        $(this).addClass('active-filter border-dark');
        
        let status = $(this).data('status');
        if (status === 'all') {
            mainTable.column(4).search('').draw();
        } else {
            mainTable.column(4).search(status).draw();
        }
    });

    // ==========================================
    // MODAL İÇİ İŞLEMLER VE TABLO ÇİZİMİ
    // ==========================================
    let currentOfferId = null;
    let globalResData = null; 

    $('.btn-open-analysis').on('click', function() {
        currentOfferId = $(this).data('id');
        $('#modalOfferNo').text($(this).data('no'));
        
        let modal = new bootstrap.Modal(document.getElementById('analysisModal'));
        modal.show();

        fetchAndRenderData();
    });

    function fetchAndRenderData() {
        $('#modalAnalysisBody').html('<div class="text-center py-5"><i class="fas fa-spinner fa-spin fa-3x text-primary"></i><h5 class="mt-3">Numuneler ve Parametreler Yükleniyor...</h5></div>');
        $.ajax({
            url: "/admin/test-management/get-offer-details/" + currentOfferId,
            type: "GET",
            success: function(res) {
                if (res.status === 'success') {
                    globalResData = res;
                    renderAnalysisForm(res);
                } else {
                    $('#modalAnalysisBody').html(`<div class="alert alert-danger">${res.message}</div>`);
                }
            },
            error: function() { $('#modalAnalysisBody').html('<div class="alert alert-danger">Veriler yüklenirken hata oluştu!</div>'); }
        });
    }

    // KİMYASAL FORMÜL DÜZENLEYİCİ (C_3 veya C_₃ girdilerini HTML <sub> formuna çevirir)
    function formatChem(text) {
        if (!text) return '';
        // Alt tireden sonra gelen sayıları, harfleri (x gibi) veya unicode alt indisleri yakala
        return text.replace(/_([0-9₀-₉]+|[a-zA-Z]+)/g, function(match, p1) {
            // Unicode alt indisleri (₃) normal sayılara (3) çevir ki HTML içinde düzgün dursun
            let normalNum = p1.replace(/[₀-₉]/g, c => "₀₁₂₃₄₅₆₇₈₉".indexOf(c));
            return '<sub>' + normalNum + '</sub>';
        });
    }

    function formatSubResultSummary(val) {
        if(!val) return '';
        try {
            let arr = JSON.parse(val);
            if(Array.isArray(arr)) {
                return arr.filter(x => x.value).map(x => {
                    let uncertHtml = x.uncertainty ? ` <small class="text-muted">(±${x.uncertainty})</small>` : '';
                    return `${formatChem(x.code || x.name)}: <span class="text-primary">${x.value}</span>${uncertHtml}`;
                }).join(' | ');
            }
        } catch(e) { return val; }
        return '';
    }

    // Numuneleri benzersiz id'ye göre tekilleştirir (aynı barkodun tekrar yazılmasını önler)
    function dedupeById(list) {
        if (!Array.isArray(list)) return [];
        let seen = new Set();
        return list.filter(function(s) {
            let key = s.id != null ? s.id : s.barcode;
            if (seen.has(key)) return false;
            seen.add(key);
            return true;
        });
    }

    // Teklif kalemlerini parametre id'sine göre tekilleştirir (aynı analiz parametresinin tekrarını önler)
    function dedupeOfferItems(list) {
        if (!Array.isArray(list)) return [];
        let seen = new Set();
        return list.filter(function(item) {
            if (!item.parameter) return true;
            let key = item.parameter.id;
            if (seen.has(key)) return false;
            seen.add(key);
            return true;
        });
    }

    function renderAnalysisForm(res) {
        // BARKOD ÇOĞALTMA DÜZELTMESİ:
        // Tablo "her numune x her parametre" çarpımı ile üretiliyor. Backend ilişkilerinden (JOIN)
        // kaynaklı olarak res.samples içinde aynı numune veya res.offer.items içinde aynı parametre
        // birden fazla kez gelebiliyor. Bu durumda her barkod, tekrar sayısı kadar katlanarak yazılıyor.
        // Çözüm: render etmeden önce iki diziyi de benzersiz ID'ye göre tekilleştirmek.
        let samples = dedupeById(res.samples);
        let offerItems = dedupeOfferItems(res.offer.items);
        let methods = res.methods;

        // YENİ EKLENEN KISIM: Backend'den gelen ilave parametreleri sanal teklif kalemi olarak havuzda topla
        if (res.extra_parameters) {
            res.extra_parameters.forEach(function(param) {
                // Bu parametre zaten teklif kalemlerinde yoksa ekle
                let exists = offerItems.find(i => i.parameter && i.parameter.id === param.id);
                if (!exists) {
                    offerItems.push({
                        id: 'ext_' + param.id, // Çakışma olmasın diye prefix
                        parameter: param
                    });
                }
            });
        }

        let html = `
        <div class="manual-search-container">
            <div class="d-flex align-items-center">
                <div class="me-4">
                    <span class="badge bg-primary p-2">Toplam: <span id="countTotal">0</span></span>
                    <span class="badge bg-success p-2">Girilen: <span id="countEntered">0</span></span>
                    <span class="badge bg-warning text-dark p-2">Bekleyen: <span id="countPending">0</span></span>
                </div>
                <div class="btn-group btn-group-sm me-2">
                    <button type="button" class="btn btn-outline-primary active manual-filter-btn" data-filter="all">Tümü</button>
                    <button type="button" class="btn btn-outline-success manual-filter-btn" data-filter="entered">Girilenler</button>
                    <button type="button" class="btn btn-outline-warning manual-filter-btn" data-filter="pending">Bekleyenler</button>
                </div>
                <div class="btn-group btn-group-sm">
                    <button type="button" class="btn btn-outline-info manual-filter-btn" data-filter="raporlama"><i class="fas fa-lightbulb me-1"></i> Raporlama</button>
                    <button type="button" class="btn btn-outline-dark manual-filter-btn" data-filter="analiz"><i class="fas fa-flask me-1"></i> Analiz</button>
                </div>
            </div>
            <div class="dt-search-large">
                <input type="text" id="manualTableSearch" placeholder="Barkod veya Parametre Ara...">
            </div>
        </div>
        
        <form id="bulkResultsForm">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <input type="hidden" id="currentFilterMode" value="all">
            
            <div class="p-3">
                <div class="table-responsive bg-white shadow-sm rounded">
                    <table class="table table-hover table-bordered align-middle mb-0 modal-table-sm" id="bulkResultsTableManual">
                        <thead class="table-dark">
                            <tr>
                                <th width="120" class="text-center">Barkod</th>
                                <th width="150" class="text-warning">İstenen Ölçümler</th> 
                                <th width="230">Analiz Parametresi</th>
                                <th width="100" class="text-center">Min-Max</th>
                                <th width="200">Sonuç Değeri</th>
                                <th width="80">Belirsizlik</th>
                                <th>Açıklama / Not</th>
                            </tr>
                        </thead>
                        <tbody>`;
        
        samples.forEach(function(sample) {
            // YENİ EKLENEN KISIM: Hem yeni (analysis_summary) hem de eski (description) numuneler için yedekli okuma
            let contentStr = sample.analysis_summary || sample.description || '';
            let item = offerItems.find(i => i.parameter && i.parameter.name.trim().toLowerCase() === contentStr.trim().toLowerCase());
            
            // Eğer numunenin parametresi teklifte bulunursa satırı çiz
            if(item && item.parameter) {
                // Dinamik olarak kaydedilen bir iş emri/sonuç var mı kontrolü
                let existingOrder = sample.work_orders ? sample.work_orders.find(wo => wo.scope_parameter_id == item.parameter.id) : null;
                let existingResult = existingOrder && existingOrder.result ? existingOrder.result : null;
                
                let rValue = existingResult ? existingResult.result_value : '';
                let rUncert = existingResult ? existingResult.uncertainty : '';
                let rNote = existingResult ? existingResult.raw_data : '';
                
                let pMin = item.parameter.limit_min !== null ? item.parameter.limit_min : '';
                let pMax = item.parameter.limit_max !== null ? item.parameter.limit_max : '';
                let refText = (pMin !== '' || pMax !== '') ? `${pMin} - ${pMax}` : '-';

                let scopeName = item.parameter.scope_type ? item.parameter.scope_type.name : 'Kapsam Tanımsız';
                let isHeavyMetal = item.parameter.name.toLowerCase().includes('ağır metal');

                let colorClass = ''; let bgClass = '';
                let isFilled = false;
                if (existingResult && existingResult.result_value !== '') {
                    isFilled = true;
                    if (existingResult.conformance === 'Uygun') colorClass = 'text-success border-success bg-success-subtle';
                    else if (existingResult.conformance === 'Uygun Değil') { colorClass = 'text-danger border-danger bg-danger-subtle'; bgClass = 'bg-danger-subtle'; }
                    else colorClass = 'text-primary border-primary bg-light';
                }

                let methodText = item.parameter.analysis_methods || '';
                let methodLink = `<span class="text-muted fw-normal">${methodText || 'Metot Yok'}</span>`;
                if (methodText && methods) {
                    let matchedMethod = methods.find(m => methodText.toUpperCase().includes(m.code.toUpperCase()));
                    if (matchedMethod) methodLink = `<a href="/admin/methods/${matchedMethod.id}" target="_blank" class="metot-link"><i class="fas fa-external-link-alt me-1"></i>${methodText}</a>`;
                }

                let rawSampleContent = sample.description || sample.analysis_summary || 'Belirtilmedi';
                // Sadece Numune Kabul'de girilen Açıklama/İçerik alanını göster, parametre adını buraya karıştırma
                // Uzun açıklamaları şık bir Tooltip hotspot'u ile göster
                let fullDesc = sample.description ? sample.description.replace(/"/g, '&quot;') : '';
                let displayContent = '';

                if (fullDesc) {
                    // Metin 35 karakterden uzunsa kırp ve sonuna ... ekle
                    let shortDesc = fullDesc.length > 35 ? fullDesc.substring(0, 35) + '...' : fullDesc;
                    // Altı noktalı çizgili, mouse imleci yardım ikonuna dönen şık bir span
                    displayContent = `<span data-bs-toggle="tooltip" data-bs-placement="right" title="${fullDesc}" style="cursor: help; border-bottom: 1px dotted #888;">${shortDesc}</span>`;
                } else {
                    displayContent = '<span class="text-muted fst-italic">İçerik Girilmemiş</span>';
                }

                let barcodeCell = `
                    <td class="fw-bold font-monospace text-primary align-middle text-center bg-light">
                        ${sample.barcode} <br>
                        <span class="badge ${sample.global_status == 'Analiz Aşamasında' ? 'bg-warning text-dark' : 'bg-secondary'} mt-1 fw-normal" style="font-size:0.7rem;">${sample.global_status}</span>
                    </td>`;

                let contentCell = `<td class="align-middle bg-light text-dark fw-bold" style="font-size:0.75rem;"><i class="fas fa-clipboard-list text-warning me-1"></i> ${displayContent}</td>`;

                let hasSubParams = item.parameter.sub_parameters && item.parameter.sub_parameters.length > 0;
                let valueCell = ''; let uncertaintyCell = ''; let noteCell = '';

                if (hasSubParams) {
                    let isJsonFilled = false;
                    try {
                        let parsed = JSON.parse(rValue);
                        if(Array.isArray(parsed) && parsed.some(x => x.value !== null && x.value !== '')) isJsonFilled = true;
                    } catch(e) {}
                    if(isJsonFilled) isFilled = true;

                    let btnClass = isJsonFilled ? 'btn-success text-white' : 'btn-info text-dark';
                    let btnIcon = isJsonFilled ? 'fa-edit' : 'fa-list-ol';
                    let btnText = isJsonFilled ? 'Değerleri Düzenle' : 'Alt Değerleri Gir';

                    valueCell = `
                        <td>
                            <input type="hidden" name="results[${sample.id}][${item.parameter.id}][value]" class="json-val-input" id="val_${sample.id}_${item.parameter.id}" value="${rValue.replace(/"/g, '&quot;')}">
                            <button type="button" class="btn btn-sm ${btnClass} w-100 fw-bold shadow-sm btn-open-subs" data-sample="${sample.id}" data-param="${item.parameter.id}">
                                <i class="fas ${btnIcon} me-1"></i> <span class="btn-text">${btnText}</span> (${item.parameter.sub_parameters.length})
                            </button>
                            <div class="small mt-1 text-muted fw-bold" id="summary_${sample.id}_${item.parameter.id}">${formatSubResultSummary(rValue)}</div>
                        </td>`;
                    uncertaintyCell = `<td><input type="text" name="results[${sample.id}][${item.parameter.id}][uncertainty]" class="form-control form-control-sm bg-light text-muted text-center" value="" placeholder="-" readonly tabindex="-1"></td>`;
                    noteCell = `<td><input type="text" name="results[${sample.id}][${item.parameter.id}][note]" class="form-control form-control-sm bg-light text-muted" value="" placeholder="Alt detaydan giriniz" readonly tabindex="-1"></td>`;
                } else {
                    if (isHeavyMetal) {
                        valueCell = `
                            <td>
                                <div class="d-flex gap-1 mb-1">
                                    <input type="number" step="any" class="form-control form-control-sm single-dev-val border-warning" placeholder="Cihaz">
                                    <input type="number" step="any" class="form-control form-control-sm single-vol-val border-warning" value="0.05" placeholder="Hacim">
                                </div>
                                <div class="input-group input-group-sm">
                                    <input type="text" name="results[${sample.id}][${item.parameter.id}][value]" class="form-control result-input single-calc-res bg-light fw-bold text-primary ${colorClass}" value="${rValue}" placeholder="Sonuç" readonly tabindex="-1">
                                    <span class="input-group-text bg-light fw-bold text-muted">${item.parameter.unit || ''}</span>
                                </div>
                            </td>`;
                    } else {
                        valueCell = `
                            <td>
                                <div class="input-group input-group-sm">
                                    <input type="text" name="results[${sample.id}][${item.parameter.id}][value]" class="form-control result-input ${colorClass}" value="${rValue}" placeholder="Değer" autocomplete="off">
                                    <span class="input-group-text bg-light fw-bold text-muted">${item.parameter.unit || ''}</span>
                                </div>
                            </td>`;
                    }
                    
                    uncertaintyCell = `<td><input type="text" name="results[${sample.id}][${item.parameter.id}][uncertainty]" class="form-control form-control-sm" value="${rUncert}" placeholder="Örn: 0.2" autocomplete="off"></td>`;
                    noteCell = `<td><input type="text" name="results[${sample.id}][${item.parameter.id}][note]" class="form-control form-control-sm" value="${rNote}" placeholder="Not..." autocomplete="off"></td>`;
                }

                html += `
                    <tr class="${bgClass} analysis-row" data-sampleid="${sample.id}" data-filled="${isFilled ? '1' : '0'}" data-paramname="${item.parameter.name.toLowerCase().replace(/"/g, '')}" data-search="${(sample.barcode + ' ' + item.parameter.name + ' ' + (sample.description || '')).toLowerCase().replace(/"/g, '')}">
                        ${barcodeCell} ${contentCell} 
                        <td class="fw-bold text-dark">
                            ${item.parameter.name} 
                            <br><small class="text-danger fw-bold"><i class="fas fa-layer-group me-1"></i>${scopeName}</small>
                            <br><small>${methodLink}</small>
                        </td>
                        <td class="text-center text-muted fw-bold small bg-light">${refText}</td>
                        ${valueCell} ${uncertaintyCell} ${noteCell}
                    </tr>`;
            }
        });
        
        html += `           </tbody>
                    </table>
                </div>
            </div>
        </form>

        <div class="px-3 mb-5">
            <div class="card shadow-sm border-info">
                <div class="card-header bg-info text-white py-2 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 fw-bold"><i class="fas fa-file-upload me-2"></i> Ham Data & Evrak Yükleme (Tüm Teklif İçin Ortak)</h6>
                </div>
                <div class="card-body bg-light">
                    <form id="globalUploadForm" enctype="multipart/form-data">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <div class="row align-items-center">
                            <div class="col-md-8"><input type="file" name="raw_data_file" class="form-control border-info" accept=".pdf,.xls,.xlsx,.csv,.zip,.rar" required></div>
                            <div class="col-md-4 text-end"><button type="submit" class="btn btn-info text-white fw-bold w-100 shadow-sm" id="btnUploadGlobal"><i class="fas fa-upload me-1"></i> DOSYAYI YÜKLE</button></div>
                        </div>
                        <div id="globalFileLink" class="mt-3"></div>
                    </form>
                </div>
            </div>
        </div>`;

        $('#modalAnalysisBody').html(html);

        if(res.offer && res.offer.raw_data_file) {
            $('#globalFileLink').html(`<a href="/storage/${res.offer.raw_data_file}" target="_blank" class="badge bg-success p-2 fs-6 text-decoration-none shadow-sm"><i class="fas fa-download me-1"></i> Yüklü Ham Data Dosyasını İndir</a>`);
        }

        

        updateDashboardCounts();

        // YENİ EKLENEN: Tablo ekrana çizildikten sonra Tooltip'leri (Hotspot) aktif et
        let tooltipTriggerList = [].slice.call(document.querySelectorAll('#bulkResultsTableManual [data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    } // <-- Bu parantez renderAnalysisForm fonksiyonunun kapanış parantezidir
    

    // ==========================================
    // MANUEL FİLTRELEME VE ARAMA SİSTEMİ
    // ==========================================
    $(document).on('input', '#manualTableSearch', function() { runManualFilter(); });

    $(document).on('click', '.manual-filter-btn', function() {
        $('.manual-filter-btn').removeClass('active');
        $(this).addClass('active');
        $('#currentFilterMode').val($(this).data('filter'));
        runManualFilter();
    });

    function runManualFilter() {
        let searchText = $('#manualTableSearch').val().toLowerCase();
        let filterMode = $('#currentFilterMode').val();

        $('#bulkResultsTableManual tbody tr.analysis-row').each(function() {
            let row = $(this);
            let rowSearchText = row.attr('data-search');
            let isFilled = row.attr('data-filled') === '1';
            let paramName = row.attr('data-paramname') || '';
            let isAydinlatma = paramName.indexOf('aydınlatma') > -1;

            let matchesSearch = rowSearchText.indexOf(searchText) > -1;
            let matchesFilter = true;

            if (filterMode === 'entered') matchesFilter = isFilled;
            else if (filterMode === 'pending') matchesFilter = !isFilled;
            else if (filterMode === 'raporlama') matchesFilter = isAydinlatma;
            else if (filterMode === 'analiz') matchesFilter = !isAydinlatma;

            if (matchesSearch && matchesFilter) row.show();
            else row.hide();
        });
    }

    function updateDashboardCounts() {
        let total = 0; let entered = 0;
        
        $('#bulkResultsTableManual tbody tr.analysis-row').each(function() {
            total++;
            let isFilled = false;
            
            let stdInput = $(this).find('.result-input');
            if (stdInput.length > 0 && stdInput.val().trim() !== '') isFilled = true;
            
            let jsonInput = $(this).find('.json-val-input');
            if (jsonInput.length > 0) {
                try {
                    let val = jsonInput.val();
                    if(val) {
                        let arr = JSON.parse(val);
                        if(Array.isArray(arr) && arr.some(x => x.value !== null && x.value !== '')) isFilled = true;
                    }
                } catch(e) {}
            }
            
            if (isFilled) { entered++; $(this).attr('data-filled', '1'); } 
            else { $(this).attr('data-filled', '0'); }
        });

        $('#countTotal').text(total); $('#countEntered').text(entered); $('#countPending').text(total - entered);

        // "TÜMÜ BİTTİ" butonu: Sadece tablodaki TÜM analizlere değer girildiğinde aktif olur.
        // Eksik (değersiz) satır varsa buton pasif kalır ve raporlamaya gönderilemez.
        let allFilled = (total > 0 && entered === total);
        let $completeBtn = $('#btnCompleteOffer');
        if (allFilled) {
            $completeBtn.prop('disabled', false)
                .removeClass('btn-secondary')
                .addClass('btn-success')
                .attr('title', 'Tüm sonuçlar girildi, raporlamaya gönderebilirsiniz.');
        } else {
            $completeBtn.prop('disabled', true)
                .removeClass('btn-success')
                .addClass('btn-secondary')
                .attr('title', total === 0 ? 'Analiz bulunamadı.' : ((total - entered) + ' adet parametreye henüz değer girilmedi.'));
        }
    }

    $(document).on('keyup change', '.result-input', function() { updateDashboardCounts(); });

    // ==========================================
    // ALT DEĞERLER (JSON) İŞLEMLERİ VE AĞIR METAL HESAPLAMASI
    // ==========================================
    $(document).on('click', '.btn-open-subs', function() {
        let sampleId = $(this).data('sample');
        let paramId = $(this).data('param');
        
        let paramObj = null;
        globalResData.offer.items.forEach(i => { if(i.parameter && i.parameter.id == paramId) paramObj = i.parameter; });
        if(!paramObj || !paramObj.sub_parameters) return;

        $('#currentSubResultSampleId').val(sampleId);
        $('#currentSubResultParamId').val(paramId);

        let isHeavyMetal = paramObj.name.toLowerCase().includes('ağır metal');

        // YENİ: Başlığı parametrenin Ağır Metal olup olmamasına göre dinamik çiziyoruz
        let theadHtml = `
            <tr>
                <th>Parametre (Element)</th>
                ${isHeavyMetal ? '<th width="110" class="text-center bg-warning-subtle text-dark">Cihaz Değeri</th><th width="100" class="text-center bg-warning-subtle text-dark">Hacim</th>' : ''}
                <th width="160">Sonuç Değeri</th>
                <th width="130">Belirsizlik (±)</th>
                <th width="200">Açıklama / Not</th>
            </tr>
        `;
        $('#subResultThead').html(theadHtml);

        let currentValStr = $(`#val_${sampleId}_${paramId}`).val();
        let currentVals = [];
        try { currentVals = JSON.parse(currentValStr) || []; } catch(e) {}

        let tbody = $('#subResultTbody');
        tbody.empty();

        paramObj.sub_parameters.forEach(sub => {
            let ex = currentVals.find(x => x.id == sub.id);
            let val = ex ? (ex.value || '') : '';
            let uncert = ex ? (ex.uncertainty || '') : '';
            let note = ex ? (ex.note || '') : '';
            
            // Eğer ağır metalse ve daha önce girilmiş hacim yoksa 0.05 default atar
            let devVal = ex && ex.device_value !== undefined ? ex.device_value : '';
            let volVal = ex && ex.volume_value !== undefined ? ex.volume_value : (isHeavyMetal ? '0.05' : '');

            let tr = `
            <tr class="sub-result-row" data-id="${sub.id}" data-name="${sub.name}" data-code="${sub.code || ''}">
                <td class="fw-bold">${sub.name} <small class="text-danger">(${formatChem(sub.code) || '-'})</small></td>
                ${isHeavyMetal ? `
                <td><input type="number" step="any" class="form-control form-control-sm sub-device-val text-center border-warning" value="${devVal}" placeholder="Cihaz"></td>
                <td><input type="number" step="any" class="form-control form-control-sm sub-volume-val text-center border-warning" value="${volVal}" placeholder="Hacim"></td>
                ` : ''}
                <td>
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control sub-val ${isHeavyMetal ? 'bg-light fw-bold text-primary' : ''}" value="${val}" placeholder="Sonuç" ${isHeavyMetal ? 'readonly tabindex="-1"' : ''}>
                        <span class="input-group-text bg-light text-muted">${sub.unit || ''}</span>
                    </div>
                </td>
                <td><input type="text" class="form-control form-control-sm sub-uncert text-center" value="${uncert}" placeholder="Örn: 0.2"></td>
                <td><input type="text" class="form-control form-control-sm sub-note" value="${note}" placeholder="Not..."></td>
            </tr>`;
            tbody.append(tr);
        });

        new bootstrap.Modal(document.getElementById('subResultModal')).show();
    });

    // YENİ: AĞIR METAL HACİM HESAPLAMA MOTORU (CANLI HESAPLAMA)
    $(document).on('input', '.sub-device-val, .sub-volume-val', function() {
        let row = $(this).closest('tr');
        let dev = parseFloat(row.find('.sub-device-val').val());
        let vol = parseFloat(row.find('.sub-volume-val').val());

        if (!isNaN(dev) && !isNaN(vol)) {
            let result = dev * vol;
            // Sıfırları atarak en temiz haliyle virgülden sonra maks 4 basamak gösterir
            row.find('.sub-val').val(result.toFixed(4).replace(/\.?0+$/, '')); 
        } else {
            row.find('.sub-val').val('');
        }
    });

    // ANA TABLODAKİ TEKİL PARAMETRELER İÇİN HACİM HESABI (Her ihtimale karşı)
    $(document).on('input', '.single-dev-val, .single-vol-val', function() {
        let td = $(this).closest('td');
        let dev = parseFloat(td.find('.single-dev-val').val());
        let vol = parseFloat(td.find('.single-vol-val').val());

        if (!isNaN(dev) && !isNaN(vol)) {
            let result = dev * vol;
            let resInput = td.find('.single-calc-res');
            resInput.val(result.toFixed(4).replace(/\.?0+$/, ''));
            resInput.trigger('change'); 
        } else {
            td.find('.single-calc-res').val('').trigger('change');
        }
    });

    $(document).on('click', '#btnSaveSubResultModal', function() {
        let sampleId = $('#currentSubResultSampleId').val();
        let paramId = $('#currentSubResultParamId').val();

        let results = [];
        $('.sub-result-row').each(function() {
            let devVal = $(this).find('.sub-device-val').length ? $(this).find('.sub-device-val').val() : null;
            let volVal = $(this).find('.sub-volume-val').length ? $(this).find('.sub-volume-val').val() : null;

            results.push({
                id: $(this).data('id'), name: $(this).data('name'), code: $(this).data('code'),
                value: $(this).find('.sub-val').val(), 
                device_value: devVal, volume_value: volVal, // Veritabanına şeffaf gitsin diye json'a ekledik
                uncertainty: $(this).find('.sub-uncert').val(), note: $(this).find('.sub-note').val()
            });
        });

        let jsonStr = JSON.stringify(results);
        $(`#val_${sampleId}_${paramId}`).val(jsonStr);
        $(`#summary_${sampleId}_${paramId}`).html(formatSubResultSummary(jsonStr));

        let isFilled = results.some(x => x.value !== null && x.value !== '');
        let btn = $(`.btn-open-subs[data-sample="${sampleId}"][data-param="${paramId}"]`);
        
        if (isFilled) {
            btn.removeClass('btn-info text-dark').addClass('btn-success text-white');
            btn.find('i').removeClass('fa-list-ol').addClass('fa-edit');
            btn.find('.btn-text').text('Değerleri Düzenle');
        } else {
            btn.removeClass('btn-success text-white').addClass('btn-info text-dark');
            btn.find('i').removeClass('fa-edit').addClass('fa-list-ol');
            btn.find('.btn-text').text('Alt Değerleri Gir');
        }

        updateDashboardCounts(); 
        runManualFilter(); 
        bootstrap.Modal.getInstance(document.getElementById('subResultModal')).hide();
    });

    // ==========================================
    // TOPLU KAYDET VE BİTİR 
    // ==========================================
    $('#btnSaveBulkResults').on('click', function() {
        let btn = $(this); let origHtml = btn.html();
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i> LÜTFEN BEKLEYİN, KAYDEDİLİYOR...');

        $.ajax({
            url: "/admin/test-management/save-bulk-results/" + currentOfferId,
            type: "POST", data: $('#bulkResultsForm').serialize(),
            success: function(res) {
                if(res.status === 'success') { toastr.success(res.message); fetchAndRenderData(); } 
                else if(res.status === 'info') toastr.info(res.message); 
                else toastr.error(res.message);
            },
            error: function(xhr) { 
                let errMsg = 'Kayıt işlemi başarısız oldu.';
                if(xhr.responseJSON && xhr.responseJSON.message) {
                    errMsg += '<br><small><b>Detay:</b> ' + xhr.responseJSON.message + '</small>';
                }
                toastr.error(errMsg, 'Hata', {timeOut: 10000}); 
            },
            complete: function() { btn.prop('disabled', false).html(origHtml); }
        });
    });

    $(document).on('submit', '#globalUploadForm', function(e) {
        e.preventDefault();
        let formData = new FormData(this);
        let btn = $('#btnUploadGlobal');
        let origHtml = btn.html();
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> YÜKLENİYOR...');

        $.ajax({
            url: "/admin/test-management/upload-offer-raw-data/" + currentOfferId,
            type: "POST", data: formData, processData: false, contentType: false,
            success: function(res) {
                if(res.status === 'success') {
                    toastr.success(res.message);
                    $('#globalFileLink').html(`<a href="${res.file_url}" target="_blank" class="badge bg-success p-2 fs-6 text-decoration-none shadow-sm"><i class="fas fa-download me-1"></i> Yüklü Ham Data Dosyasını İndir</a>`);
                } else { toastr.error(res.message); }
            },
            error: function() { toastr.error('Yükleme başarısız.'); },
            complete: function() { btn.prop('disabled', false).html('<i class="fas fa-upload me-1"></i> DOSYAYI YÜKLE'); }
        });
    });

    $('#btnCompleteOffer').click(function() {
        if(!currentOfferId) return;

        // GÜVENLİK KONTROLÜ: Önce sayıları tazele ve eksik değer varsa engelle
        updateDashboardCounts();
        let total = parseInt($('#countTotal').text()) || 0;
        let entered = parseInt($('#countEntered').text()) || 0;
        if (total === 0 || entered < total) {
            toastr.warning('Raporlamaya göndermeden önce TÜM analizlere (' + entered + '/' + total + ') sonuç değeri girmelisiniz. Eksik: ' + (total - entered) + ' adet.', 'Eksik Sonuç');
            return;
        }

        if(confirm('TÜM numunelerin TÜM parametre sonuçlarını girdiğinizden emin misiniz? Onaylarsanız numuneler Raporlama departmanına aktarılacaktır.')) {
            let btn = $(this); let origHtml = btn.html();
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i> BEKLEYİN...');

            $.ajax({
                url: "/admin/test-management/complete-offer-analysis/" + currentOfferId,
                type: "POST", data: { _token: "{{ csrf_token() }}" },
                success: function(res) {
                    if(res.status === 'success') {
                        toastr.success(res.message); $('#analysisModal').modal('hide');
                        setTimeout(() => location.reload(), 1500);
                    } else { toastr.error(res.message); btn.prop('disabled', false).html(origHtml); }
                },
                error: function() { toastr.error('Hata oluştu.'); btn.prop('disabled', false).html(origHtml); }
            });
        }
    });

    // ==========================================
    // ALT PARAMETRE YÖNETİMİ SCRİPTLERİ
    // ==========================================
    $('.select2-subparam').select2({
        dropdownParent: $('#subParameterModal'), 
        theme: 'bootstrap-5', 
        placeholder: "Parametre Arayın (Örn: Ağır Metal)", 
        allowClear: true, 
        minimumInputLength: 0,
        ajax: {
            url: "{{ route('admin.samples.search-parameters') }}",
            dataType: 'json',
            delay: 250,
            data: function (params) { return { q: params.term }; },
            processResults: function (data) { return { results: data.results }; },
            cache: true
        }
    });

    $('#mainParamSelect').on('change', function() {
        let id = $(this).val();
        if(!id) { 
            $('#btnToggleAddForm').prop('disabled', true);
            $('#subParamAddSection').slideUp(); 
            $('#subParamsTbody').html('<tr><td colspan="4" class="text-center py-4 text-muted">Lütfen bir parametre seçin.</td></tr>'); 
            return; 
        }
        
        $('#btnToggleAddForm').prop('disabled', false);
        loadSubParameters(id);
    });

    $('#btnToggleAddForm').on('click', function() {
        $('#subParamAddSection').slideToggle();
    });

    function loadSubParameters(id) {
        $('#subParamsTbody').html('<tr><td colspan="4" class="text-center py-4"><i class="fas fa-spinner fa-spin"></i> Yükleniyor...</td></tr>');
        
        let url = "{{ route('admin.test-management.sub-parameters.get', ':id') }}".replace(':id', id);
        
        $.get(url, function(res) {
            if(res.status === 'success') {
                let html = '';
                if(res.data.length === 0) { 
                    html = '<tr><td colspan="4" class="text-center py-4 text-muted fst-italic">Bu ana parametreye ait alt parametre bulunamadı.</td></tr>'; 
                } else {
                    res.data.forEach(sub => {
                        html += `
                        <tr>
                            <td class="fw-bold ps-3">${sub.name}</td>
                            <td class="text-danger fw-bold">${formatChem(sub.code) || '-'}</td>
                            <td class="text-center text-muted">${sub.unit || '-'}</td>
                            <td class="text-center pe-3">
                                <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2 btn-edit-sub me-1" data-id="${sub.id}" data-code="${sub.code || ''}" data-name="${sub.name}" data-unit="${sub.unit || ''}" title="Düzenle"><i class="fas fa-edit"></i></button>
                                <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 btn-delete-sub" data-id="${sub.id}" title="Sil"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>`;
                    });
                }
                $('#subParamsTbody').html(html);
            }
        });
    }

    // DÜZENLEME MODUNA GEÇİŞ (Mavi Edit Butonuna Tıklanınca)
    $(document).on('click', '.btn-edit-sub', function() {
        $('#edit_sub_param_id').val($(this).data('id'));
        $('#sub_code').val($(this).data('code'));
        $('#sub_name').val($(this).data('name'));
        $('#sub_unit').val($(this).data('unit'));
        
        // Butonu Güncelle'ye Çevir ve İptal'i Göster
        $('#btnSubmitSubParam').removeClass('btn-success').addClass('btn-warning text-dark').html('<i class="fas fa-edit"></i> GÜNCELLE');
        $('#btnCancelEdit').show();
        $('#subParamAddSection').slideDown(); // Form gizliyse aç
    });

    // İPTAL BUTONU (Düzenleme Modundan Çıkış)
    $('#btnCancelEdit').on('click', function() {
        $('#edit_sub_param_id').val('');
        $('#sub_code, #sub_name, #sub_unit').val('');
        $('#btnSubmitSubParam').removeClass('btn-warning text-dark').addClass('btn-success').html('<i class="fas fa-save"></i> KAYDET');
        $(this).hide();
    });

    // KAYDET VEYA GÜNCELLE MOTORU
    $('#addSubParamForm').on('submit', function(e) {
        e.preventDefault(); 
        let mainId = $('#mainParamSelect').val();
        let editId = $('#edit_sub_param_id').val(); 
        if(!mainId) return;

        let btn = $('#btnSubmitSubParam'); 
        let origHtml = btn.html();
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');

        let isEdit = (editId !== "");
        let url = isEdit ? "/admin/test-management/sub-parameters/" + editId : "{{ route('admin.test-management.sub-parameters.store') }}";

        $.ajax({
            url: url, 
            type: "POST", // DİKKAT: Her zaman POST gönderiyoruz!
            data: { 
                _token: "{{ csrf_token() }}", 
                _method: isEdit ? "PUT" : "POST", // LARAVEL'E SİHİRLİ DOKUNUŞ: Arka planda PUT yap diyoruz.
                scope_parameter_id: mainId, 
                code: $('#sub_code').val(), 
                name: $('#sub_name').val(), 
                unit: $('#sub_unit').val() 
            },
            success: function(res) {
                if(res.status === 'success') { 
                    toastr.success(res.message); 
                    $('#btnCancelEdit').click(); 
                    if(!isEdit) $('#subParamAddSection').slideUp(); 
                    loadSubParameters(mainId); 
                } else {
                    toastr.error(res.message);
                }
            },
            error: function(xhr) { 
                let errMsg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Kayıt başarısız! Form verilerini kontrol edin.';
                toastr.error(errMsg); 
            },
            complete: function() { btn.prop('disabled', false).html(origHtml); }
        });
    });
    

    $(document).on('click', '.btn-delete-sub', function() {
        if(confirm('Bu alt parametreyi silmek istediğinize emin misiniz?')) {
            let id = $(this).data('id');
            let mainId = $('#mainParamSelect').val();
            let url = "{{ route('admin.test-management.sub-parameters.destroy', ':id') }}".replace(':id', id);
            
            $.ajax({ 
                url: url, 
                type: 'DELETE', 
                data: { _token: "{{ csrf_token() }}" }, 
                success: function(res) { 
                    if(res.status === 'success') {
                        toastr.success(res.message); 
                        loadSubParameters(mainId); 
                    }
                } 
            });
        }
    });

    // Kısa Ad (sub_code) alanına girilen TÜM rakamları anında alt indise çevirir
    $('#sub_code').on('input', function() {
        let val = $(this).val();
        const subMap = { 
            '0': '₀', '1': '₁', '2': '₂', '3': '₃', '4': '₄', 
            '5': '₅', '6': '₆', '7': '₇', '8': '₈', '9': '₉' 
        };

        // Tüm rakamları bul ve haritadaki karşılığıyla değiştir
        let newVal = val.replace(/[0-9]/g, function(match) {
            return subMap[match];
        });

        if (val !== newVal) {
            $(this).val(newVal);
        }
    });
});
</script>

@endpush
