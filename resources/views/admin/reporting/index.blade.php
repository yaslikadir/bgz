@extends('layouts.admin')
@section('title', 'Rapor Takip ve Onay')

@push('css')
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
    
    <style>
        #reportTable thead th {
            background-color: #dcfce7 !important; 
            color: #166534 !important; 
            border-bottom: 2px solid #22c55e;
            font-size: 0.85rem;
            font-weight: 800;
            text-transform: uppercase;
            vertical-align: middle;
            padding: 12px;
        }

        #reportTable tbody td { font-size: 0.85rem; vertical-align: middle; padding: 10px; color: #374151; }
        .truncate-cell { max-width: 250px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .status-badge { font-size: 0.7rem; padding: 4px 8px; border-radius: 12px; font-weight: 600; }
        .st-waiting { background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .st-pending { background-color: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        .st-completed { background-color: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .progress-thin { height: 6px; border-radius: 3px; }
        
        /* ZENGİNLEŞTİRİLMİŞ SONUÇ TABLOSU */
        .res-table thead th { 
            background-color: #1e293b !important; 
            color: #ffffff !important;            
            font-size: 0.8rem; 
            font-weight: bold;
            padding: 12px 10px;
            border: 1px solid #334155 !important;
            vertical-align: middle;
        }
        .res-table tbody td { font-size: 0.8rem; padding: 8px 10px; vertical-align: middle; border-bottom: 1px solid #e2e8f0; }
        .barcode-cell { background-color: #f8fafc !important; border-right: 2px solid #cbd5e1 !important; }
        .info-item { display: flex; align-items: center; margin-bottom: 4px; font-size: 0.75rem; }
        .info-item i { width: 16px; text-align: center; margin-right: 6px; }
        
        /* JSON ve Çok Satırlı Verilerin Ezilmesini Engeller (<loq hatası çözümü) */
        .pre-wrap-text { white-space: pre-wrap; word-break: break-word; line-height: 1.5; }
    </style>
@endpush

@section('content')
<div class="container-fluid px-3 mt-4 mb-5">
    
    <div class="d-flex justify-content-between align-items-center mb-4 bg-white p-3 border rounded shadow-sm">
        <h1 class="h5 mb-0 text-gray-800 font-weight-bold">
            <i class="fas fa-file-invoice me-2 text-success"></i>Rapor Takip Listesi (Teklif Bazlı)
        </h1>
        <div class="small">
            <span class="me-3"><span class="badge st-waiting">Rapor Bekliyor</span></span>
            <span class="me-3"><span class="badge st-pending">Onay Bekliyor</span></span>
            <span><span class="badge st-completed">Tamamlandı</span></span>
        </div>
    </div>

    <div class="card shadow border-0">
        <div class="card-body p-0"> 
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="reportTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th class="ps-3">Teklif No</th>
                            <th>Müşteri Adı</th>
                            <th class="text-center">Numune Sayısı</th>
                            <th class="text-center">Analiz Durumu</th>
                            <th>Raporlama İlerlemesi</th>
                            <th class="text-center pe-3" width="120">İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($offers as $offer)
                            @php
                                $totalSamples = $offer->samples->count();
                                $completed = $offer->samples->where('status', 'Tamamlandı')->count();
                                $progress = $totalSamples > 0 ? round(($completed / $totalSamples) * 100) : 0;
                                
                                $pColor = 'danger';
                                if($progress > 0 && $progress < 100) $pColor = 'warning';
                                if($progress == 100) $pColor = 'success';

                                $analizBitenCount = $offer->samples->filter(function($s) {
                                    return in_array($s->status, ['Raporlama Bekliyor', 'Onay Bekliyor', 'Tamamlandı']) || $s->global_status == 'Analiz Tamamlandı';
                                })->count();

                                $analysisBadge = '';
                                if($totalSamples == 0) $analysisBadge = '<span class="badge bg-secondary">-</span>';
                                elseif ($analizBitenCount == $totalSamples) $analysisBadge = '<span class="badge bg-success shadow-sm"><i class="fas fa-check-double me-1"></i>Analiz Bitti</span>';
                                elseif ($analizBitenCount > 0) $analysisBadge = '<span class="badge bg-warning text-dark shadow-sm"><i class="fas fa-spinner fa-spin me-1"></i>Kısmi (' . $analizBitenCount . '/' . $totalSamples . ')</span>';
                                else $analysisBadge = '<span class="badge bg-info text-dark shadow-sm"><i class="fas fa-flask me-1"></i>Devam Ediyor</span>';
                            @endphp
                            <tr>
                                <td class="fw-bold text-primary fs-6 ps-3">{{ $offer->offer_no }}</td>
                                <td class="fw-bold">{{ $offer->customer->name ?? $offer->customer->company_name ?? '-' }}</td>
                                <td class="text-center"><span class="badge bg-dark fs-6">{{ $totalSamples }} Numune</span></td>
                                <td class="text-center">{!! $analysisBadge !!}</td>
                                <td>
                                    <div class="d-flex justify-content-between small fw-bold text-muted mb-1">
                                        <span>%{{ $progress }} Raporlandı</span>
                                        <span>{{ $completed }} / {{ $totalSamples }} Rapor</span>
                                    </div>
                                    <div class="progress progress-thin">
                                        <div class="progress-bar bg-{{ $pColor }}" style="width: {{ $progress }}%"></div>
                                    </div>
                                </td>
                                <td class="text-center pe-3">
                                    <button class="btn btn-sm btn-dark w-100 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#offerModal{{ $offer->id }}">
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

{{-- TEKİL VE KAPSAMLI DETAY MODALLARI --}}
@foreach($offers as $offer)
    <div class="modal fade offer-detail-modal" id="offerModal{{ $offer->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen modal-dialog-scrollable">
            <div class="modal-content bg-light">
                
                {{-- MODAL BAŞLIK VE ÜST İŞLEM BUTONLARI --}}
                <div class="modal-header bg-success text-white py-3 d-flex justify-content-between align-items-center shadow-sm">
                    <h5 class="modal-title fw-bold m-0"><i class="fas fa-chart-line me-2"></i> Raporlama ve Analiz Detayları - <span class="text-warning">{{ $offer->offer_no }}</span></h5>
                    
                    <div class="d-flex gap-2 align-items-center">
                        {{-- YENİ: ANALİZE GERİ GÖNDER BUTONU --}}
                        <button type="button" class="btn btn-danger fw-bold shadow-sm btn-return-analysis" data-id="{{ $offer->id }}">
                            <i class="fas fa-undo-alt me-1"></i> Analize Geri Gönder
                        </button>

                        {{-- TEKİL RAPOR İŞLEMLERİ BUTONU --}}
                        <a href="{{ route('admin.reporting.show', $offer->id) }}" class="btn btn-warning text-dark fw-bold shadow-sm">
                            <i class="fas fa-pen me-1"></i> Rapor İşlemleri ve Detay
                        </a>
                        
                        <button type="button" class="btn-close btn-close-white ms-2" data-bs-dismiss="modal"></button>
                    </div>
                </div>

                <div class="modal-body p-4">
                    
                    {{-- 1. KISIM: ZENGİNLEŞTİRİLMİŞ SONUÇ TABLOSU --}}
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-white py-3">
                            <h6 class="m-0 fw-bold text-dark"><i class="fas fa-microscope text-primary me-2"></i> Numune Analiz Bilgileri ve Sonuçları</h6>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table res-table mb-0 align-middle">
                                    <thead>
                                        <tr>
                                            <th width="140" class="text-center">Numune & Barkod</th>
                                            <th width="220">Parametre & Kapsam</th>
                                            <th width="180">Analiz Künyesi</th>
                                            <th width="110" class="text-center">Limitler</th>
                                            <th width="300">Sonuç Değerleri</th>
                                            <th>Analist Notu / Gözlem</th>
                                            <th width="100" class="text-center">Durum</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($offer->samples as $sample)
                                            @php $woCount = $sample->workOrders->count(); @endphp
                                            
                                            @if($woCount == 0)
                                                <tr>
                                                    <td class="fw-bold text-center barcode-cell">
                                                        <div class="font-monospace text-primary mb-1">{{ $sample->barcode }}</div>
                                                        <div class="small text-muted">{{ $sample->description ?? $sample->analysis_summary ?? 'Belirtilmemiş' }}</div>
                                                    </td>
                                                    <td colspan="6" class="text-muted fst-italic text-center py-4">Bu numune için analiz verisi bulunamadı.</td>
                                                </tr>
                                            @else
                                                @foreach($sample->workOrders as $index => $wo)
                                                    @php
                                                        $res = $wo->result;
                                                        $param = $wo->parameter;
                                                        $scopeName = $param->scopeType->name ?? 'Tanımsız Kapsam';
                                                        
                                                        // JSON Kontrolü (Ağır Metal vb.)
                                                        $valStr = $res->result_value ?? '';
                                                        $isJson = false; $decoded = [];
                                                        if(is_string($valStr) && is_array(json_decode($valStr, true)) && (json_last_error() == JSON_ERROR_NONE)) {
                                                            $isJson = true; $decoded = json_decode($valStr, true);
                                                        }

                                                        $cClass = 'bg-secondary';
                                                        if(isset($res->conformance)) {
                                                            if($res->conformance == 'Uygun') $cClass = 'bg-success';
                                                            if($res->conformance == 'Uygun Değil') $cClass = 'bg-danger';
                                                        }
                                                    @endphp
                                                    <tr>
                                                        @if($index == 0)
                                                            <td rowspan="{{ $woCount }}" class="text-center barcode-cell">
                                                                <div class="font-monospace fw-bold text-primary mb-1" style="font-size: 0.9rem;">{{ $sample->barcode }}</div>
                                                                <div class="small text-muted mb-2 fst-italic">{{ $sample->description ?? $sample->analysis_summary ?? 'Detay Belirtilmemiş' }}</div>
                                                                <span class="badge bg-dark fw-normal">{{ $sample->status }}</span>
                                                            </td>
                                                        @endif
                                                        
                                                        <td>
                                                            <div class="fw-bold text-dark">{{ $param->name ?? '-' }}</div>
                                                            <div class="small text-danger fw-bold mt-1"><i class="fas fa-layer-group me-1"></i>{{ $scopeName }}</div>
                                                        </td>
                                                        
                                                        <td>
                                                            <div class="info-item text-dark" title="Analiz Metodu">
                                                                <i class="fas fa-flask text-secondary"></i> <b>{{ $wo->method->code ?? ($param->analysis_methods ?? 'Metot Yok') }}</b>
                                                            </div>
                                                            <div class="info-item text-muted" title="Sorumlu Analist">
                                                                <i class="fas fa-user-check text-success"></i> {{ $wo->analyst->name ?? 'Atanmamış' }}
                                                            </div>
                                                            <div class="info-item text-muted" title="Bitiş Tarihi">
                                                                <i class="fas fa-clock text-info"></i> {{ $wo->completed_at ? \Carbon\Carbon::parse($wo->completed_at)->format('d.m.Y H:i') : 'Devam Ediyor' }}
                                                            </div>
                                                        </td>

                                                        <td class="text-center text-muted fw-bold">{{ $param->limit_min ?? '-' }} / {{ $param->limit_max ?? '-' }}</td>
                                                        
                                                        <td>
                                                            @if($isJson)
                                                                <div class="p-1 bg-white border rounded shadow-sm">
                                                                    <table class="table table-sm table-borderless mb-0">
                                                                        @foreach($decoded as $sub)
                                                                            @if(!empty($sub['value']))
                                                                                <tr>
                                                                                    <td class="p-0 text-muted" width="75%"><small>{{ $sub['name'] ?? $sub['code'] }}:</small></td>
                                                                                    {{-- PRE-WRAP DÜZELTMESİ EKLENDİ --}}
                                                                                    <td class="p-0 fw-bold text-primary text-end pre-wrap-text"><small>{{ $sub['value'] }} {{ $sub['unit'] ?? '' }}</small></td>
                                                                                </tr>
                                                                            @endif
                                                                        @endforeach
                                                                    </table>
                                                                </div>
                                                            @else
                                                                {{-- PRE-WRAP DÜZELTMESİ EKLENDİ (<loq hatasını çözer) --}}
                                                                <div class="fw-bold text-primary fs-6 pre-wrap-text">{{ $valStr }} <small class="text-muted fw-bold">{{ $res->result_unit ?? '' }}</small></div>
                                                            @endif
                                                            
                                                            @if(!empty($res->uncertainty)) 
                                                                <div class="small text-danger fw-bold mt-1"><i class="fas fa-balance-scale-right me-1"></i>Belirsizlik: ±{{ $res->uncertainty }}</div> 
                                                            @endif
                                                        </td>

                                                        <td>
                                                            @if(!empty($res->raw_data))
                                                                <span class="small text-dark fst-italic pre-wrap-text"><i class="fas fa-comment-dots text-warning me-1"></i>{{ $res->raw_data }}</span>
                                                            @else
                                                                <span class="small text-muted">-</span>
                                                            @endif
                                                        </td>

                                                        <td class="text-center"><span class="badge {{ $cClass }} px-2 py-1">{{ $res->conformance ?? 'Bilgi Amaçlı' }}</span></td>
                                                    </tr>
                                                @endforeach
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- 2. KISIM: BİRLEŞTİRİLMİŞ KARŞILAŞTIRMALI TEK GRAFİK --}}
                    @php
                        $chartLabels = []; 
                        $subParams = [];   
                        $sampleDataMap = []; 

                        foreach($offer->samples as $sample) {
                            $hasData = false;
                            $map = [];
                            foreach($sample->workOrders as $wo) {
                                $valStr = $wo->result->result_value ?? '';
                                if(is_string($valStr) && is_array(json_decode($valStr, true)) && (json_last_error() == JSON_ERROR_NONE)) {
                                    $decoded = json_decode($valStr, true);
                                    foreach($decoded as $sub) {
                                        if(isset($sub['value']) && is_numeric($sub['value'])) {
                                            $name = $sub['name'] ?? $sub['code'];
                                            $map[$name] = (float)$sub['value'];
                                            if(!in_array($name, $subParams)) $subParams[] = $name;
                                            $hasData = true;
                                        }
                                    }
                                }
                            }
                            if($hasData) {
                                $chartLabels[] = $sample->barcode;
                                $sampleDataMap[$sample->barcode] = $map;
                            }
                        }

                        $datasets = [];
                        $colors = ['#0d6efd', '#198754', '#dc3545', '#ffc107', '#6f42c1', '#fd7e14', '#20c997', '#0dcaf0'];
                        foreach($subParams as $index => $pName) {
                            $data = [];
                            foreach($chartLabels as $barcode) {
                                $data[] = $sampleDataMap[$barcode][$pName] ?? 0; 
                            }
                            $datasets[] = [
                                'label' => $pName,
                                'data' => $data,
                                'backgroundColor' => $colors[$index % count($colors)],
                                'borderRadius' => 4
                            ];
                        }
                    @endphp

                    @if(count($chartLabels) > 0)
                    <div class="card shadow-sm border-0 mb-4 rounded-3">
                        <div class="card-body p-4">
                            <h6 class="fw-bold text-center text-dark mb-4">
                                <i class="fas fa-chart-column text-primary me-2"></i> Numuneler Arası Analiz Karşılaştırma Grafiği
                            </h6>
                            <div style="height: 350px;">
                                <canvas class="offer-unified-chart" id="chart_offer_{{ $offer->id }}" data-labels="{{ json_encode($chartLabels) }}" data-datasets="{{ json_encode($datasets) }}"></canvas>
                            </div>
                        </div>
                    </div>
                    @endif

                    {{-- 3. KISIM: ANALİZ HAM DATA DÖKÜMANLARI --}}
                    @if($offer->raw_data_file)
                        <div class="alert alert-info shadow-sm border-info d-flex justify-content-between align-items-center mb-0">
                            <div>
                                <h6 class="fw-bold mb-1 text-info-dark"><i class="fas fa-file-archive me-2"></i>Analiz Kanıt / Ham Data Dokümanı</h6>
                                <small class="text-muted">Laboratuvar analistleri tarafından sisteme yüklenen hesaplama, cihaz çıktısı ve veri dosyaları.</small>
                            </div>
                            <a href="{{ asset('storage/' . $offer->raw_data_file) }}" target="_blank" class="btn btn-info text-white fw-bold shadow-sm px-4">
                                <i class="fas fa-download me-1"></i> DOSYAYI İNDİR
                            </a>
                        </div>
                    @else
                        <div class="alert alert-secondary border-0 text-center mb-0 text-muted shadow-sm">
                            <i class="fas fa-folder-open fa-2x mb-2 opacity-50 d-block"></i>
                            Bu teklife ait laboratuvar tarafından yüklenmiş bir ham data / analiz belgesi bulunmamaktadır.
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
@endforeach

@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        $(document).ready(function() {
            toastr.options = { "closeButton": true, "progressBar": true };

            $('#reportTable').DataTable({
                dom: '<"d-flex justify-content-between align-items-center m-3"f>rt<"d-flex justify-content-between align-items-center m-3"ip>',
                pageLength: 25,
                language: { url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/tr.json' }
            });

            // MODAL AÇILINCA GRAFİKLERİ ÇİZ
            $('.offer-detail-modal').on('shown.bs.modal', function () {
                $(this).find('.offer-unified-chart').each(function() {
                    let canvasId = $(this).attr('id');
                    let canvas = document.getElementById(canvasId);
                    
                    if(Chart.getChart(canvasId)) return;

                    let labels = JSON.parse($(this).attr('data-labels'));
                    let datasets = JSON.parse($(this).attr('data-datasets'));

                    new Chart(canvas, {
                        type: 'bar',
                        data: { labels: labels, datasets: datasets },
                        options: {
                            responsive: true, maintainAspectRatio: false,
                            plugins: { 
                                legend: { display: true, position: 'bottom', labels: { boxWidth: 15, padding: 20, font: { size: 12, weight: 'bold' } } },
                                tooltip: { mode: 'index', intersect: false }
                            },
                            scales: { y: { beginAtZero: true, grid: { color: '#e9ecef' } }, x: { grid: { display: false } } }
                        }
                    });
                });
            });

            // YENİ: ANALİZE GERİ GÖNDERME AJAX MOTORU
            $(document).on('click', '.btn-return-analysis', function() {
                let offerId = $(this).data('id');
                let btn = $(this);
                
                if(confirm('DİKKAT: Bu teklifi tekrar "Analiz Aşamasında" durumuna geri göndermek istediğinize emin misiniz? Analistler sonuçları tekrar düzenleyebilecek.')) {
                    btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> İŞLENİYOR...');
                    
                    $.ajax({
                        // URL dinamik hale getirildi
                        url: "{{ url('admin/reporting/return-to-analysis') }}/" + offerId,
                        type: "POST",
                        data: { _token: "{{ csrf_token() }}" },
                        success: function(res) {
                            if(res.status === 'success') {
                                toastr.success(res.message);
                                setTimeout(() => location.reload(), 1500);
                            } else {
                                toastr.info(res.message);
                                btn.prop('disabled', false).html('<i class="fas fa-undo-alt me-1"></i> Analize Geri Gönder');
                            }
                        },
                        error: function() {
                            toastr.error('Sistem Hatası oluştu!');
                            btn.prop('disabled', false).html('<i class="fas fa-undo-alt me-1"></i> Analize Geri Gönder');
                        }
                    });
                }
            });

        });
    </script>
@endpush