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
        
        .pre-wrap-text { white-space: pre-wrap; word-break: break-word; line-height: 1.5; }
        
        /* DataTables Arama Kutusu Optimizasyonu */
        .dataTables_filter { margin-bottom: 0 !important; }
        .dataTables_filter label { display: flex; align-items: center; margin-bottom: 0; font-weight: bold; color: #475569; }
        .dataTables_filter input { margin-left: 0.5rem; border-radius: 20px; border: 1px solid #cbd5e1; padding: 0.25rem 1rem; outline: none; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); }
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

    {{-- KAPSAM RENK HARİTASI (Sunucu Taraflı Tanımlama) --}}
    @php
        $scopeColors = [
            'Emisyon' => 'bg-danger text-white',
            'İSG' => 'bg-primary text-white',
            'İş Hijyeni' => 'bg-primary text-white',
            'Çevre Havası' => 'bg-success text-white',
            'Su' => 'bg-info text-dark',
            'Atıksu' => 'bg-info text-dark',
            'Toprak' => 'bg-warning text-dark',
            'Gürültü' => 'bg-dark text-white',
            'Atık' => 'bg-secondary text-white'
        ];
    @endphp

    <div class="card shadow border-0">
        <div class="card-body p-0"> 
            <div class="table-responsive p-3">
                <table class="table table-hover mb-0" id="reportTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th class="ps-3">Teklif No</th>
                            <th>Müşteri Adı</th>
                            <th class="text-center">Numune Sayısı</th>
                            <th>Kapsam Tipi</th>
                            <th class="text-center">Analiz Durumu</th>
                            <th>Raporlama İlerlemesi</th>
                            <th class="text-center pe-3" width="120">İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($offers as $offer)
                            @php
                                $totalSamples = 0;
                                $completed = 0;
                                $mergedCount = 0;
                                $scopeTypes = [];

                                foreach($offer->samples as $s) {
                                    if ($s->global_status === 'İptal Edildi' || $s->status === 'İptal') continue;

                                    $isMerged = false;
                                    foreach($s->workOrders as $wo) {
                                        if ($wo->result && $wo->result->result_value === '[BİRLEŞTİRİLDİ]') {
                                            $isMerged = true;
                                        }
                                        if (isset($wo->parameter->scopeType->name)) {
                                            $scopeTypes[] = trim($wo->parameter->scopeType->name);
                                        }
                                    }

                                    if ($isMerged) {
                                        $mergedCount++;
                                        continue;
                                    }

                                    $totalSamples++;
                                    if ($s->status === 'Tamamlandı') {
                                        $completed++;
                                    }
                                }
                                
                                $uniqueScopes = array_unique($scopeTypes);

                                $progress = $totalSamples > 0 ? round(($completed / $totalSamples) * 100) : 0;
                                
                                $pColor = 'danger';
                                if($progress > 0 && $progress < 100) $pColor = 'warning';
                                if($progress == 100) $pColor = 'success';

                                $analizBitenCount = 0;
                                foreach($offer->samples as $s) {
                                    if (in_array($s->status, ['Raporlama Bekliyor', 'Onay Bekliyor', 'Tamamlandı']) || $s->global_status == 'Analiz Tamamlandı') {
                                        $analizBitenCount++;
                                    }
                                }
                                $realTotalForAnalysis = $offer->samples->count();

                                $analysisBadge = '';
                                if($realTotalForAnalysis == 0) $analysisBadge = '<span class="badge bg-secondary">-</span>';
                                elseif ($analizBitenCount == $realTotalForAnalysis) $analysisBadge = '<span class="badge bg-success shadow-sm"><i class="fas fa-check-double me-1"></i>Analiz Bitti</span>';
                                elseif ($analizBitenCount > 0) $analysisBadge = '<span class="badge bg-warning text-dark shadow-sm"><i class="fas fa-spinner fa-spin me-1"></i>Kısmi (' . $analizBitenCount . '/' . $realTotalForAnalysis . ')</span>';
                                else $analysisBadge = '<span class="badge bg-info text-dark shadow-sm"><i class="fas fa-flask me-1"></i>Devam Ediyor</span>';
                            @endphp
                            <tr>
                                <td class="fw-bold text-primary fs-6 ps-3">{{ $offer->offer_no }}</td>
                                <td class="fw-bold">{{ $offer->customer->name ?? $offer->customer->company_name ?? '-' }}</td>
                                <td class="text-center">
                                    <span class="badge bg-dark fs-6">{{ $totalSamples }} Numune</span>
                                    @if($mergedCount > 0)
                                        <div class="mt-1" title="Bu numuneler ana barkodlara bağlanmıştır, ayrıca raporlanmaz.">
                                            <span class="badge bg-secondary bg-opacity-75" style="font-size:0.65rem;">
                                                <i class="fas fa-link me-1"></i>{{ $mergedCount }} Alt Numune
                                            </span>
                                        </div>
                                    @endif
                                </td>
                                
                                {{-- KAPSAM TİPİ YAZDIRMA (RENK HARİTASI İLE) --}}
                                <td>
                                    @if(empty($uniqueScopes))
                                        <span class="text-muted fst-italic small">Belirtilmemiş</span>
                                    @else
                                        @foreach($uniqueScopes as $scope)
                                            @php
                                                $assignedClass = 'bg-secondary text-white'; // Varsayılan renk
                                                foreach($scopeColors as $key => $colorClass) {
                                                    if (stripos($scope, $key) !== false) {
                                                        $assignedClass = $colorClass;
                                                        break;
                                                    }
                                                }
                                            @endphp
                                            <span class="badge {{ $assignedClass }} shadow-sm mb-1 d-inline-block">
                                                <i class="fas fa-layer-group me-1"></i>{{ $scope }}
                                            </span><br>
                                        @endforeach
                                    @endif
                                </td>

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
                        <button type="button" class="btn btn-danger fw-bold shadow-sm btn-return-analysis" data-id="{{ $offer->id }}">
                            <i class="fas fa-undo-alt me-1"></i> Analize Geri Gönder
                        </button>

                        <a href="{{ route('admin.reporting.show', $offer->id) }}" class="btn btn-warning text-dark fw-bold shadow-sm">
                            <i class="fas fa-pen me-1"></i> Rapor İşlemleri ve Detay
                        </a>
                        
                        <button type="button" class="btn-close btn-close-white ms-2" data-bs-dismiss="modal"></button>
                    </div>
                </div>

                <div class="modal-body p-4">
                    {{-- ÜST KARTLAR (Müşteri & Analist Özetleri) --}}
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card shadow-sm border-0 h-100">
                                <div class="card-header bg-white py-2"><h6 class="m-0 fw-bold text-primary">Müşteri Bilgileri</h6></div>
                                <div class="card-body">
                                    <h6 class="fw-bold">{{ $offer->customer->name ?? $offer->customer->company_name ?? 'Bilinmiyor' }}</h6>
                                    <p class="text-muted small mb-1"><i class="fas fa-envelope me-1"></i>{{ $offer->customer->email ?? '-' }}</p>
                                    <p class="text-muted small mb-0"><i class="fas fa-phone me-1"></i>{{ $offer->customer->phone ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card shadow-sm border-0 h-100">
                                <div class="card-header bg-white py-2"><h6 class="m-0 fw-bold text-success">Durum Özeti</h6></div>
                                <div class="card-body d-flex justify-content-around text-center">
                                    <div>
                                        <div class="fs-4 fw-bold text-dark">{{ $offer->samples->count() }}</div>
                                        <div class="small text-muted">Toplam Numune</div>
                                    </div>
                                    <div>
                                        <div class="fs-4 fw-bold text-success">{{ $offer->samples->where('status', 'Tamamlandı')->count() }}</div>
                                        <div class="small text-muted">Biten Rapor</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 1. KISIM: DETAYLI ZENGİN TABLO --}}
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-dark text-white py-2">
                            <h6 class="m-0 fw-bold"><i class="fas fa-flask me-1"></i> Parametre ve Analiz Sonuç Dökümü</h6>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table res-table mb-0">
                                    <thead>
                                        <tr>
                                            <th width="200" class="text-center">Barkod & Durum</th>
                                            <th width="250">Parametre & Kapsam</th>
                                            <th width="200">Metot & Analist</th>
                                            <th width="150" class="text-center">Min/Max</th>
                                            <th width="300">Ölçüm Sonucu & Belirsizlik</th>
                                            <th>Açıklama / Not</th>
                                            <th width="120" class="text-center">Uygunluk</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($offer->samples as $sample)
                                            @php 
                                                $woCount = $sample->workOrders->count(); 
                                                if($woCount == 0) continue;
                                            @endphp

                                            @if($sample->workOrders->isNotEmpty())
                                                @foreach($sample->workOrders as $index => $wo)
                                                    @php
                                                        $res = $wo->result; 
                                                        $param = $wo->parameter;
                                                        $scopeName = $param->scopeType->name ?? 'Tanımsız';
                                                        
                                                        $valStr = $res->result_value ?? '';
                                                        $isJson = is_string($valStr) && is_array(json_decode($valStr, true)) && (json_last_error() == JSON_ERROR_NONE);
                                                        if($isJson) { $decoded = json_decode($valStr, true); }
                                                        
                                                        $cClass = 'badge bg-secondary';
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
                                                                                    <td class="p-0 fw-bold text-primary text-end pre-wrap-text"><small>{{ $sub['value'] }} {{ $sub['unit'] ?? '' }}</small></td>
                                                                                </tr>
                                                                            @endif
                                                                        @endforeach
                                                                    </table>
                                                                </div>
                                                            @else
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
                        $colors = ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#858796', '#5a5c69'];
                        $colorIndex = 0;

                        foreach($subParams as $paramName) {
                            $dataArray = [];
                            foreach($chartLabels as $barcode) {
                                $dataArray[] = $sampleDataMap[$barcode][$paramName] ?? 0;
                            }
                            $datasets[] = [
                                'label' => $paramName,
                                'data' => $dataArray,
                                'backgroundColor' => $colors[$colorIndex % count($colors)],
                                'borderWidth' => 1
                            ];
                            $colorIndex++;
                        }
                    @endphp

                    @if(!empty($chartLabels) && !empty($datasets))
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                                <h6 class="m-0 fw-bold text-dark"><i class="fas fa-chart-bar text-primary me-2"></i> Numuneler Arası Analiz Karşılaştırma Grafiği</h6>
                                <span class="badge bg-light text-muted border"><i class="fas fa-info-circle me-1"></i> Sayısal JSON verileri baz alınmıştır</span>
                            </div>
                            <div class="card-body">
                                <div style="height: 350px;">
                                    <canvas id="chartOffer_{{ $offer->id }}"></canvas>
                                </div>
                            </div>
                        </div>

                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                var modalEl = document.getElementById('offerModal{{ $offer->id }}');
                                var chartRendered = false;

                                modalEl.addEventListener('shown.bs.modal', function () {
                                    if(!chartRendered) {
                                        var ctx = document.getElementById('chartOffer_{{ $offer->id }}').getContext('2d');
                                        new Chart(ctx, {
                                            type: 'bar',
                                            data: {
                                                labels: {!! json_encode($chartLabels) !!},
                                                datasets: {!! json_encode($datasets) !!}
                                            },
                                            options: {
                                                responsive: true,
                                                maintainAspectRatio: false,
                                                plugins: {
                                                    legend: { position: 'bottom' }
                                                },
                                                scales: {
                                                    y: { beginAtZero: true, title: { display: true, text: 'Değer' } }
                                                }
                                            }
                                        });
                                        chartRendered = true;
                                    }
                                });
                            });
                        </script>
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
            toastr.options = { "closeButton": true, "progressBar": true, "timeOut": "5000" };

            $('#reportTable').DataTable({ 
                "language": { 
                    "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/tr.json",
                    "search": "" // Arama kelimesini gizledik ki yanına dropdown ekleyince sırıtmasın
                }, 
                "order": [],
                "pageLength": 25,
                // YENİ: Arama kutusu ve Kapsam Filtresi için tertemiz bir flex satırı oluşturduk
                "dom": '<"row align-items-center mb-3"<"col-md-7 d-flex align-items-center gap-2"f<"custom-filter-area">><"col-md-5 text-end text-muted small"i>>rt<"d-flex justify-content-end mt-3"p><"clear">',
                
                initComplete: function () {
                    this.api().columns(3).every(function () { 
                        var column = this;
                        
                        // Dropdown'u yeni açtığımız 'custom-filter-area' div'inin içine koyuyoruz
                        var select = $('<select class="form-select form-select-sm shadow-sm border-info" style="width: 200px; border-radius: 20px;"><option value="">Tüm Kapsamlar (Filtrele)</option></select>')
                            .appendTo('.custom-filter-area')
                            .on('change', function () {
                                var val = $.fn.dataTable.util.escapeRegex($(this).val());
                                column.search(val ? val : '', true, false).draw();
                            });
                        
                        var uniqueVals = [];
                        column.nodes().to$().each(function() {
                            $(this).find('.badge').each(function() {
                                var text = $(this).text().trim();
                                if(text && uniqueVals.indexOf(text) === -1) uniqueVals.push(text);
                            });
                        });
                        
                        uniqueVals.sort().forEach(function (d) {
                            select.append('<option value="' + d + '">' + d + '</option>');
                        });
                    });
                }
            });
            
            // Arama kutusuna hafif bir estetik dokunuş
            $('.dataTables_filter input').attr('placeholder', 'Teklif, Müşteri Ara...').addClass('form-control form-control-sm shadow-sm').css('border-radius', '20px');

            $('.btn-return-analysis').on('click', function() {
                let offerId = $(this).data('id');
                let btn = $(this);
                
                if(confirm('DİKKAT: Bu teklifi tekrar "Analiz Aşamasında" durumuna geri göndermek istediğinize emin misiniz? Analistler sonuçları tekrar düzenleyebilecek.')) {
                    btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> İŞLENİYOR...');
                    
                    $.ajax({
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