@extends('layouts.admin')
@section('title', 'Rapor İnceleme ve Detay')

{{-- VERİ ÖN İŞLEME, GRUPLAMA VE SUNUCU TARAFLI SAYFALAMA (RAM DOSTU) --}}
@php
    $hasVoc = false;
    $vocSamples = collect();
    $uniqueParamsList = [];
    
    // 1. Numuneleri Gruplamak için Hazırlık
    $mergedSamplesMap = [];
    $mainSamples = collect();
    
    foreach($offer->samples as $samp) {
        $isMerged = false;
        $mainBarcode = null;
        
        foreach($samp->workOrders as $wo) {
            $sName = $wo->parameter->scopeType->name ?? '';
            $pName = $wo->parameter->name ?? '';
            $valStr = $wo->result->result_value ?? '';
            $noteStr = $wo->result->raw_data ?? '';
            
            if(!empty($pName) && !in_array($pName, $uniqueParamsList)) {
                $uniqueParamsList[] = $pName;
            }
            
            if($sName === 'Emisyon' && str_contains(strtolower($pName), 'voc')) {
                $hasVoc = true;
                if (!$vocSamples->contains('id', $samp->id)) {
                    $vocSamples->push($samp);
                }
            }
            
            // BİRLEŞMİŞ NUMUNE TESPİTİ (Ana Barkodu Bul)
            if ($valStr === '[BİRLEŞTİRİLDİ]') {
                $isMerged = true;
                if (preg_match('/Bu analiz, (.*?) numaralı/', $noteStr, $matches)) {
                    $mainBarcode = trim($matches[1]);
                }
            }
        }
        
        if ($isMerged && $mainBarcode) {
            if (!isset($mergedSamplesMap[$mainBarcode])) {
                $mergedSamplesMap[$mainBarcode] = collect();
            }
            $mergedSamplesMap[$mainBarcode]->push($samp);
        } else {
            $mainSamples->push($samp);
        }
    }
    
    // 2. Alt (Birleşmiş) numuneleri Ana numunelere bağla
    foreach($mainSamples as $samp) {
        $samp->merged_children = $mergedSamplesMap[$samp->barcode] ?? collect();
    }

    sort($uniqueParamsList); 

    // 3. Arama ve Filtreleme (Sadece Ana Kartlar Üzerinde Çalışır)
    $search = request('search', '');
    $paramF = request('param', 'all');
    $page = max((int)request('page', 1), 1);
    $perPage = 10; // Ekranda aynı anda sadece 10 ANA numune olacak!

    $filteredSamples = $mainSamples->filter(function($samp) use ($search, $paramF) {
        $s = strtolower($search);
        
        // Barkod kontrolü
        $matchSearch = empty($search) || str_contains(strtolower($samp->barcode), $s);
        if (!$matchSearch) {
            foreach($samp->merged_children as $child) {
                if (str_contains(strtolower($child->barcode), $s)) {
                    $matchSearch = true; break;
                }
            }
        }
        
        // Parametre kontrolü
        $matchParam = ($paramF === 'all');
        if (!$matchParam) {
            $checkParam = function($sample) use ($paramF) {
                foreach($sample->workOrders as $wo) {
                    if (strtolower(trim($wo->parameter->name ?? '')) === $paramF) return true;
                }
                return false;
            };
            
            $matchParam = $checkParam($samp);
            if (!$matchParam) {
                foreach($samp->merged_children as $child) {
                    if ($checkParam($child)) {
                        $matchParam = true; break;
                    }
                }
            }
        }
        return $matchSearch && $matchParam;
    })->values(); 

    // 4. Sayfalama Matematiği
    $totalItems = $filteredSamples->count();
    $totalPages = ceil($totalItems / $perPage);
    if ($page > $totalPages && $totalPages > 0) $page = $totalPages;

    $pagedSamples = $filteredSamples->slice(($page - 1) * $perPage, $perPage);
@endphp

@section('content')
<div class="container-fluid px-4 mt-4 mb-5">
    
    {{-- ÜST BAR VE BUTONLAR --}}
    <div class="d-flex justify-content-between align-items-center mb-4 bg-white p-3 border rounded shadow-sm">
        <div>
            <h1 class="h4 text-gray-800 fw-bold mb-1"><i class="fas fa-file-signature me-2 text-primary"></i>Rapor İnceleme Paneli</h1>
            <p class="text-muted mb-0">Teklif No: <span class="badge bg-dark fs-6">{{ $offer->offer_no }}</span></p>
        </div>
        
        <div class="d-flex gap-2 align-items-center">
            
            <form method="GET" action="{{ route('admin.reporting.show', $offer->id) }}" class="input-group shadow-sm m-0" style="width: 480px;">
                <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-primary"></i></span>
                <input type="text" name="search" value="{{ $search }}" class="form-control border-start-0 border-end-0" placeholder="Barkod Ara...">
                <select name="param" class="form-select bg-light fw-bold text-secondary" style="max-width: 220px; border-left: 1px solid #dee2e6;" onchange="this.form.submit()">
                    <option value="all">Tüm Parametreler</option>
                    @foreach($uniqueParamsList as $up)
                        <option value="{{ strtolower(trim($up)) }}" {{ $paramF == strtolower(trim($up)) ? 'selected' : '' }}>{{ $up }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary fw-bold px-3">Bul</button>
            </form>
            
            @if($hasVoc)
                <button class="btn btn-warning fw-bold shadow-sm text-dark" data-bs-toggle="modal" data-bs-target="#bulkVocModal">
                    <i class="fas fa-layer-group me-1"></i> Sayfadaki VOC'ler
                </button>
            @endif

            <a href="{{ route('admin.reporting.create', $offer->id) }}" class="btn btn-dark fw-bold shadow-sm">
                <i class="fas fa-magic text-warning me-1"></i> Sihirbaz
            </a>

            <a href="{{ route('admin.reporting.index') }}" class="btn btn-secondary fw-bold shadow-sm">
                <i class="fas fa-arrow-left me-1"></i> Geri Dön
            </a>
            <button class="btn btn-success fw-bold shadow-sm" id="btnCompleteReporting" data-id="{{ $offer->id }}">
                <i class="fas fa-check-circle me-1"></i> Bitir
            </button>
        </div>
    </div>
    
    {{-- TOPLU İŞLEMLER VE SEÇİM ÇUBUĞU --}}
    <div class="card shadow-sm mb-4 border-0 bg-light border-start border-4 border-success">
        <div class="card-body py-2 d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <div class="form-check ms-2">
                    <input class="form-check-input" type="checkbox" id="selectAllSamples" style="transform: scale(1.2); cursor:pointer;">
                    <label class="form-check-input-label fw-bold text-dark small ms-1" for="selectAllSamples" style="cursor:pointer;">Tümünü Seç (Görünen)</label>
                </div>
                <span class="text-muted small">| Seçilen Ana Numune Sayısı: <span id="selectedCountBadge" class="badge bg-primary">0</span></span>
            </div>
            <div>
                <form action="{{ route('admin.reporting.bulk-preview-draft') }}" method="POST" target="_blank" id="bulkReportForm" class="d-flex gap-2">
                    @csrf
                    <div id="bulkHiddenInputsContainer"></div>
                    <button type="submit" class="btn btn-success btn-sm fw-bold shadow-sm px-3" id="btnBulkDraftReport" disabled>
                        <i class="fas fa-file-pdf me-1"></i> SEÇİLENLERİ RAPORLA
                    </button>
                    
                    @if($totalItems > 0)
                        <button type="button" class="btn btn-danger btn-sm fw-bold shadow-sm px-3" id="btnBulkAllDraftReport">
                            <i class="fas fa-print me-1"></i> FİLTRELENEN TÜMÜNÜ RAPORLA ({{ $totalItems }})
                        </button>
                        @foreach($filteredSamples as $fs)
                            <input type="hidden" class="all-sample-id-input" value="{{ $fs->id }}" disabled>
                        @endforeach
                    @endif
                </form>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- SOL TARAF: TEKLİF & DÖKÜMAN BİLGİLERİ --}}
        <div class="col-lg-4">
            <div class="card shadow-sm mb-4 border-start border-4 border-primary">
                <div class="card-header bg-light py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-building me-1"></i> Teklif Bilgileri</h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless table-sm mb-0">
                        <tr>
                            <td class="text-muted fw-bold" width="120">Müşteri:</td>
                            <td class="fw-bold">{{ $offer->customer->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-bold">Teklif No:</td>
                            <td>{{ $offer->offer_no ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-bold">Toplam Numune:</td>
                            <td><span class="badge bg-dark">{{ $offer->samples->count() }} Adet</span></td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="card shadow-sm mb-4 border-start border-4 border-info">
                <div class="card-header bg-light py-3">
                    <h6 class="m-0 font-weight-bold text-info-dark"><i class="fas fa-folder-open me-1"></i> Analiz Dökümanları</h6>
                </div>
                <div class="card-body text-center">
                    @if(!empty($offer->raw_data_file))
                        @php
                            $files = is_array($offer->raw_data_file) ? $offer->raw_data_file : json_decode($offer->raw_data_file, true);
                            if (!is_array($files)) { $files = [$offer->raw_data_file]; }
                        @endphp
                        @if(count($files) > 0)
                            <p class="small text-muted mb-3 text-start">Analistler tarafından sisteme yüklenen ham data dosyaları:</p>
                            <div class="d-grid gap-2 text-start">
                                @foreach($files as $file)
                                    @php 
                                        $cleanPath = trim($file, "\"'[]"); 
                                        $fileName = basename($cleanPath);
                                        if (preg_match('/^\d+_[a-zA-Z0-9]+_(.*)$/', $fileName, $matches)) { $displayName = $matches[1]; } 
                                        else { $displayName = $fileName; }
                                    @endphp
                                    <a href="{{ asset('storage/' . $cleanPath) }}" target="_blank" class="btn btn-outline-info text-dark btn-sm fw-bold shadow-sm py-2 px-3 d-flex align-items-center justify-content-between" title="{{ $displayName }}">
                                        <span class="text-truncate" style="max-width: 85%;"><i class="fas fa-file-download text-primary me-2"></i>{{ $displayName }}</span>
                                        <i class="fas fa-external-link-alt text-muted small"></i>
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <p class="text-muted small mb-0">Belge bulunamadı.</p>
                        @endif
                    @else
                        <i class="fas fa-file-excel fa-3x mb-2 opacity-25 text-muted"></i>
                        <p class="text-muted small mb-0 mt-2">Yüklenmiş analiz belgesi bulunmamaktadır.</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- SAĞ TARAF: NUMUNELERE GÖRE GRUPLANMIŞ SONUÇ TABLOLARI --}}
        <div class="col-lg-8">
            
            @if($pagedSamples->isEmpty())
                <div class="alert alert-warning shadow-sm fw-bold text-center p-4 border-warning">
                    <i class="fas fa-search me-2"></i> Arama veya filtre kriterlerinize uyan numune bulunamadı.
                </div>
            @else
                @foreach($pagedSamples as $sample)
                <div class="card shadow-sm mb-4 border-0 sample-card-item">
                    
                    {{-- KART BAŞLIĞI VE ANA BARKOD --}}
                    <div class="card-header py-3 bg-white d-flex justify-content-between align-items-center border-bottom border-success border-2">
                        <div class="d-flex align-items-center gap-3">
                            <input type="checkbox" class="form-check-input sample-select-checkbox" value="{{ $sample->id }}" style="transform: scale(1.3); cursor:pointer;">
                            
                            <h6 class="m-0 fw-bold text-dark">
                                <i class="fas fa-vial text-success me-2"></i> Barkod: <span class="text-primary font-monospace fs-5">{{ $sample->barcode }}</span>
                            </h6>
                            
                            @if($sample->merged_children->count() > 0)
                                <button class="btn btn-sm btn-outline-danger fw-bold ms-2 rounded-pill shadow-sm px-3" type="button" data-bs-toggle="collapse" data-bs-target="#merged_area_{{ $sample->id }}">
                                    <i class="fas fa-sitemap me-1"></i> Alt Numuneler ({{ $sample->merged_children->count() }}) <i class="fas fa-caret-down ms-1"></i>
                                </button>
                            @endif
                        </div>
                        
                        <div class="d-flex align-items-center gap-2">
                            @php
                                $sampleStatusText = $sample->status;
                                $sampleBadgeClass = $sample->status == 'Tamamlandı' ? 'bg-success' : 'bg-warning text-dark';
                                
                                $hasAnyResult = false;
                                foreach($sample->workOrders as $woCheck) {
                                    if(!empty($woCheck->result->result_value)) {
                                        $hasAnyResult = true; break;
                                    }
                                }
                                
                                if ($sample->status == 'Analiz Aşamasında' && $hasAnyResult) {
                                    $sampleStatusText = 'Sonuçlar Girildi';
                                    $sampleBadgeClass = 'bg-info text-dark border border-info';
                                }
                            @endphp
                            <span class="badge {{ $sampleBadgeClass }} px-3 py-2 fs-6 shadow-sm" id="badge_status_{{ $sample->id }}">
                                <i class="fas {{ $hasAnyResult ? 'fa-check-circle' : 'fa-spinner fa-spin' }} me-1"></i> <span class="status-text">{{ $sampleStatusText }}</span>
                            </span>
                            
                            <a href="{{ route('admin.reporting.preview-draft', $sample->id) }}" target="_blank" class="btn btn-sm btn-outline-primary fw-bold shadow-sm">
                                <i class="fas fa-print me-1"></i> Taslak Rapor
                            </a>
                            
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle fw-bold shadow-sm" type="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-cog"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="font-size: 0.85rem;">
                                    <li><h6 class="dropdown-header text-dark fw-bold">Numune Durumunu Değiştir</h6></li>
                                    <li><a class="dropdown-item fw-bold text-primary status-change-btn" href="#" data-id="{{ $sample->id }}" data-status="Raporlandı"><i class="fas fa-file-pdf me-2"></i>Raporlandı Olarak İşaretle</a></li>
                                    <li><a class="dropdown-item fw-bold text-success status-change-btn" href="#" data-id="{{ $sample->id }}" data-status="Tamamlandı"><i class="fas fa-check-double me-2"></i>Tamamlandı İşaretle</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item fw-bold text-warning status-change-btn" href="#" data-id="{{ $sample->id }}" data-status="Raporlama Bekliyor"><i class="fas fa-undo me-2"></i>Bekliyor'a Geri Çek</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    {{-- ANA NUMUNE PARAMETRE TABLOSU --}}
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 align-middle" style="font-size: 0.85rem;">
                                <thead class="table-light text-muted">
                                    <tr>
                                        <th width="220" class="ps-3">Parametre & Kapsam</th>
                                        <th width="120">Metot</th>
                                        <th width="110" class="text-center">Limitler</th>
                                        <th>Sonuç Değeri</th>
                                        <th class="text-center pe-3" width="100">Durum</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($sample->workOrders->isEmpty())
                                        <tr><td colspan="5" class="text-center text-muted py-4 fst-italic">Bu numunede analiz verisi bulunamadı.</td></tr>
                                    @else
                                        @foreach($sample->workOrders as $wo)
                                            @php
                                                $res = $wo->result; 
                                                $param = $wo->parameter;
                                                $scopeName = $param->scopeType->name ?? 'Tanımsız';
                                                $paramName = $param->name ?? 'Tanımsız Parametre';
                                                
                                                if($paramF !== 'all' && strtolower(trim($paramName)) !== $paramF) continue;

                                                $valStr = $res->result_value ?? '';
                                                $isJson = is_string($valStr) && is_array(json_decode($valStr, true)) && (json_last_error() == JSON_ERROR_NONE);
                                                if($isJson) { $decoded = json_decode($valStr, true); }
                                                
                                                $cClass = 'bg-secondary';
                                                if(isset($res->conformance)) {
                                                    if($res->conformance == 'Uygun') $cClass = 'bg-success';
                                                    if($res->conformance == 'Uygun Değil') $cClass = 'bg-danger';
                                                }

                                                // =========================================================
                                                // YENİ: KELİME YAKALAYICI (9096 ve Diğerleri İçin)
                                                // =========================================================
                                                $cleanParamName = str_replace([' ', '-'], '', strtolower($paramName));
                                                
                                                $isVoc = str_contains($cleanParamName, 'voc');
                                                $isToz = str_contains($cleanParamName, 'toz') || 
                                                         str_contains($cleanParamName, '9096') || 
                                                         str_contains($cleanParamName, 'partikül') || 
                                                         str_contains($cleanParamName, 'epa17') || 
                                                         str_contains($cleanParamName, '13284') || 
                                                         str_contains($cleanParamName, 'epa5');
                                                $isYanma = str_contains($cleanParamName, 'yanma') || str_contains($cleanParamName, 'gaz');
                                                $isMetal = str_contains($cleanParamName, 'metal');
                                            @endphp
                                            
                                            <tr>
                                                <td class="ps-3">
                                                    <div class="fw-bold text-dark">{{ $paramName }}</div>
                                                    <div class="small text-danger fw-bold"><i class="fas fa-layer-group me-1"></i>{{ $scopeName }}</div>
                                                </td>
                                                <td class="text-muted fw-bold"><small>{{ $wo->method->code ?? ($param->analysis_methods ?? 'Metot Belirtilmemiş') }}</small></td>
                                                <td class="text-center text-muted fw-bold">{{ $param->limit_min ?? '-' }} / {{ $param->limit_max ?? '-' }}</td>
                                                
                                                <td>
                                                    @if($scopeName === 'Emisyon')
                                                        @if($isVoc)
                                                            @if($valStr === '[BİRLEŞTİRİLDİ]')
                                                                <div class="text-danger fw-bold small bg-danger-subtle p-2 rounded text-center border border-danger shadow-sm">
                                                                    <i class="fas fa-link me-1"></i> Ana Barkoda Birleştirildi
                                                                </div>
                                                            @else
                                                                <div class="d-flex flex-column gap-2">
                                                                    <div class="fw-bold text-primary"><i class="fas fa-database me-1"></i> Tablo Verisi Kayıtlı</div>
                                                                    <div>
                                                                        <button class="btn btn-sm btn-success fw-bold text-white px-3 shadow-sm" type="button" data-bs-toggle="collapse" data-bs-target="#collapse_emisyon_{{ $wo->id }}" aria-expanded="false">
                                                                            <i class="fas fa-file-excel me-1"></i> Emisyon VOC Şablonunu Aç
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        @elseif($isToz)
                                                            <div class="d-flex flex-column gap-2">
                                                                <div class="fw-bold text-primary">
                                                                    @if($isJson) <i class="fas fa-database me-1"></i> Tablo Verisi Kayıtlı @else {{ $valStr }} @endif
                                                                </div>
                                                                <div>
                                                                    <button class="btn btn-xs btn-info fw-bold text-white px-3 shadow-sm" type="button" data-bs-toggle="collapse" data-bs-target="#collapse_emisyon_{{ $wo->id }}" aria-expanded="false">
                                                                        <i class="fas fa-industry me-1"></i> Toz Emisyon Şablonunu Aç
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        @elseif($isYanma)
                                                            <div class="d-flex flex-column gap-2">
                                                                <div class="fw-bold text-primary">Gaz Verileri Kayıtlı</div>
                                                                <div>
                                                                    <button class="btn btn-xs btn-warning fw-bold text-dark px-3 shadow-sm" type="button" data-bs-toggle="collapse" data-bs-target="#collapse_emisyon_{{ $wo->id }}" aria-expanded="false">
                                                                        <i class="fas fa-fire me-1"></i> Yanma Gazları Şablonunu Aç
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        @elseif($isMetal)
                                                            <div class="d-flex flex-column gap-2">
                                                                <div class="fw-bold text-primary">Metal Verileri Kayıtlı</div>
                                                                <div>
                                                                    <button class="btn btn-xs btn-danger fw-bold text-white px-3 shadow-sm" type="button" data-bs-toggle="collapse" data-bs-target="#collapse_emisyon_{{ $wo->id }}" aria-expanded="false">
                                                                        <i class="fas fa-vial me-1"></i> Ağır Metal Şablonunu Aç
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        @else
                                                            @if($isJson)
                                                                <span class="text-muted fst-italic small">Veri JSON formatında kaydedilmiş.</span>
                                                            @else
                                                                <span class="fw-bold text-primary">{{ $valStr }}</span> <small class="text-muted fw-bold">{{ $res->result_unit ?? '' }}</small>
                                                            @endif
                                                        @endif
                                                    @else
                                                        @if($isJson)
                                                            <div class="p-1 bg-light border rounded">
                                                                <table class="table table-sm table-borderless mb-0">
                                                                    @foreach($decoded as $sub)
                                                                        @if(!empty($sub['value']))
                                                                            <tr>
                                                                                <td class="p-0 text-muted" width="75%"><small>{{ $sub['name'] ?? $sub['code'] }}:</small></td>
                                                                                <td class="p-0 fw-bold text-primary text-end"><small>{{ $sub['value'] }} {{ $sub['unit'] ?? '' }}</small></td>
                                                                            </tr>
                                                                        @endif
                                                                    @endforeach
                                                                </table>
                                                            </div>
                                                            
                                                            @if(str_contains(strtolower($param->name), 'voc'))
                                                                <button type="button" class="btn btn-sm btn-info mt-2 w-100 fw-bold text-white btn-open-voc-modal"
                                                                    data-sample-id="{{ $sample->id }}"
                                                                    data-barcode="{{ $sample->barcode }}"
                                                                    data-date="{{ $sample->created_at ? $sample->created_at->format('d.m.Y') : date('d.m.Y') }}"
                                                                    data-saved="{{ $sample->voc_table_data }}"
                                                                    data-results="{{ json_encode($decoded) }}">
                                                                    <i class="fas fa-table me-1"></i> İş Hijyeni VOC Tablosu Üret
                                                                </button>
                                                            @endif
                                                        @else
                                                            <span class="fw-bold text-primary">{{ $valStr }}</span> <small class="text-muted fw-bold">{{ $res->result_unit ?? '' }}</small>
                                                        @endif
                                                    @endif
                                                </td>
                                                <td class="text-center pe-3"><span class="badge {{ $cClass }} w-100">{{ $res->conformance ?? 'Bilgi' }}</span></td>
                                            </tr>

                                            @if($scopeName === 'Emisyon' && $valStr !== '[BİRLEŞTİRİLDİ]')
                                                <tr class="collapse bg-light" id="collapse_emisyon_{{ $wo->id }}">
                                                    <td colspan="5" class="p-3 border-start border-end border-bottom shadow-inner">
                                                        @if($isVoc)
                                                            @include('admin.reporting.templates.emisyon._voc', ['sample' => $sample, 'vocData' => $sample->emission_voc_data ?? null])
                                                        @elseif($isToz)
                                                            @include('admin.reporting.templates.emisyon._toz', ['sample' => $sample])
                                                        @elseif($isYanma)
                                                            @include('admin.reporting.templates.emisyon._yanma_gazlari', ['sample' => $sample])
                                                        @elseif($isMetal)
                                                            @include('admin.reporting.templates.emisyon._agir_metaller', ['sample' => $sample])
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    {{-- BİRLEŞTİRİLMİŞ ALT NUMUNELER (AKORDEON İÇİNDE) --}}
                    @if($sample->merged_children->count() > 0)
                    @php
                        $blankBarcode = null;
                        $isTozType = false;
                        foreach($sample->workOrders as $mWo) {
                            $mParamName = strtolower(trim($mWo->parameter->name ?? ''));
                            
                            // VOC Kontrolü
                            if (str_contains($mParamName, 'voc')) {
                                $mVal = $mWo->result->result_value ?? '';
                                $mDecoded = is_string($mVal) ? json_decode($mVal, true) : $mVal;
                                if(is_array($mDecoded) && isset($mDecoded[0]['blank_barcode'])) {
                                    $blankBarcode = trim($mDecoded[0]['blank_barcode']);
                                }
                            }
                            
                            // Toz Kontrolü
                            $cParam = str_replace([' ', '-'], '', $mParamName);
                            if(str_contains($cParam, 'toz') || str_contains($cParam, '9096') || str_contains($cParam, 'partikül') || str_contains($cParam, 'epa17') || str_contains($cParam, '13284') || str_contains($cParam, 'epa5')) {
                                $isTozType = true;
                            }
                        }
                        $measIndex = 2; 
                    @endphp
                    <div class="collapse bg-danger bg-opacity-10 border-top" id="merged_area_{{ $sample->id }}">
                        <div class="p-3">
                            <h6 class="fw-bold text-danger mb-3"><i class="fas fa-level-down-alt me-1"></i> Bu Ana Barkoda Bağlı (Şahit ve Alt) Numuneler</h6>
                            <div class="row">
                                @foreach($sample->merged_children as $child)
                                @php
                                    $isChildBlank = false;
                                    
                                    // 1. VOC için Şahit Kontrolü
                                    if ($blankBarcode && $child->barcode === $blankBarcode) {
                                        $isChildBlank = true;
                                    }
                                    
                                    // 2. TOZ için Şahit Kontrolü (Saha Gerçekleri)
                                    if ($isTozType && !$isChildBlank) {
                                        $cNameCheck = strtolower($child->barcode . ' ' . ($child->description ?? ''));
                                        
                                        if (str_contains($cNameCheck, 'şahit') || str_contains($cNameCheck, 'blank') || str_contains($cNameCheck, '-ş')) {
                                            $isChildBlank = true;
                                        } 
                                        // Eğer 3 alt numune varsa ve bu en sonuncusuysa şahit yap!
                                        elseif ($sample->merged_children->count() === 3 && $loop->last) {
                                            $isChildBlank = true;
                                        }
                                    }

                                    if ($isChildBlank) {
                                        $childLabel = "Şahit (Tanık) Numune";
                                        $childColor = "danger";
                                        $childIcon = "fa-vial";
                                    } else {
                                        $childLabel = $measIndex . ". Ölçüm";
                                        $measIndex++;
                                        $childColor = "primary";
                                        $childIcon = "fa-flask";
                                    }
                                @endphp
                                <div class="col-md-6 mb-3">
                                    <div class="card shadow-sm border-0 border-start border-4 border-{{ $childColor }}">
                                        <div class="card-header py-2 bg-white d-flex justify-content-between align-items-center">
                                            <div>
                                                <span class="badge bg-{{ $childColor }} shadow-sm me-2"><i class="fas {{ $childIcon }} me-1"></i> {{ $childLabel }}</span>
                                                <span class="fw-bold text-dark"><i class="fas fa-link text-muted me-1"></i> {{ $child->barcode }}</span>
                                            </div>
                                            <span class="badge bg-secondary bg-opacity-75"><i class="fas fa-lock me-1"></i>Kilitli</span>
                                        </div>
                                        <div class="card-body p-0">
                                            <table class="table table-sm table-hover mb-0 align-middle" style="font-size: 0.75rem;">
                                                <thead class="table-light text-muted">
                                                    <tr>
                                                        <th class="ps-2">Parametre</th>
                                                        <th>Metot</th>
                                                        <th>Sonuç Değeri</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($child->workOrders as $cwo)
                                                        @php
                                                            $cParam = $cwo->parameter;
                                                            $cValStr = $cwo->result->result_value ?? '';
                                                        @endphp
                                                        <tr>
                                                            <td class="ps-2 fw-bold">{{ $cParam->name ?? '-' }}</td>
                                                            <td class="text-muted">{{ $cwo->method->code ?? '-' }}</td>
                                                            <td>
                                                                @if($cValStr === '[BİRLEŞTİRİLDİ]')
                                                                    <span class="text-danger fw-bold"><i class="fas fa-level-up-alt me-1"></i> Ana Karta İşlendi</span>
                                                                @else
                                                                    <span class="text-dark fw-bold">{{ $cValStr }}</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif

                </div>
                @endforeach
            @endif
            
            <div class="d-flex justify-content-between align-items-center mt-2 mb-4 bg-white p-3 rounded shadow-sm border border-light">
                <span class="text-muted small fw-bold">Toplam <b>{{ $totalItems }}</b> ANA numuneden <b>{{ $pagedSamples->count() > 0 ? (($page-1)*$perPage + 1) : 0 }}-{{ (($page-1)*$perPage) + $pagedSamples->count() }}</b> arası gösteriliyor.</span>
                
                @if($totalPages > 1)
                <ul class="pagination pagination-sm mb-0 shadow-sm">
                    <li class="page-item {{ $page == 1 ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ request()->fullUrlWithQuery(['page' => $page - 1]) }}">&laquo; Önceki</a>
                    </li>
                    @for($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++)
                        <li class="page-item {{ $i == $page ? 'active' : '' }}">
                            <a class="page-link" href="{{ request()->fullUrlWithQuery(['page' => $i]) }}">{{ $i }}</a>
                        </li>
                    @endfor
                    <li class="page-item {{ $page == $totalPages ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ request()->fullUrlWithQuery(['page' => $page + 1]) }}">Sonraki &raquo;</a>
                    </li>
                </ul>
                @endif
            </div>

        </div>
    </div>
    
    @if($hasVoc)
    <div class="modal fade" id="bulkVocModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-xl" style="max-width: 1200px;">
            <div class="modal-content border-0 shadow-lg" style="height: 90vh;">
                <div class="modal-header bg-warning text-dark py-3">
                    <h5 class="modal-title fw-bold"><i class="fas fa-file-excel me-2"></i> Toplu VOC Emisyon Çıktısı (Ekranda Görünenler)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 bg-light" id="bulk_voc_export_area">
                    
                    @php
                        $visibleIds = collect();
                        foreach($pagedSamples as $ps) {
                            $visibleIds->push($ps->id);
                            foreach($ps->merged_children as $child) {
                                $visibleIds->push($child->id);
                            }
                        }
                        $visibleVocSamples = $vocSamples->whereIn('id', $visibleIds);
                    @endphp

                    @if($visibleVocSamples->isEmpty())
                        <div class="alert alert-info text-center fw-bold"><i class="fas fa-info-circle me-1"></i> Bu sayfada VOC analizi içeren numune yok.</div>
                    @else
                        @foreach($visibleVocSamples as $vSamp)
                            @php
                                $vData = $vSamp->emission_voc_data ?? null;
                                if(!$vData || empty($vData['items'])) continue; 
                                
                                $items = collect($vData['items']);
                                $groupedItems = $items->groupBy('class');
                                $summary = $vData['summary'];

                                $classes = [
                                    '1. Sınıf' => ['title' => '1. Sınıf Organik Bileşikler', 'limit' => '20 mg/Nm³ (> 0.1 kg/sa)'],
                                    '2. Sınıf' => ['title' => '2. Sınıf Organik Bileşikler', 'limit' => '100 mg/Nm³ (> 2 kg/sa)'],
                                    '3. Sınıf' => ['title' => '3. Sınıf Organik Bileşikler', 'limit' => '150 mg/Nm³ (> 3 kg/sa)']
                                ];
                            @endphp
                            
                            <div class="bg-dark text-white p-2 fw-bold mb-0 mt-3 d-flex justify-content-between align-items-center" style="border: 2px solid #dee2e6; border-bottom: none;">
                                <span class="fs-6"><i class="fas fa-industry me-2"></i> Kaynak: {{ $vSamp->barcode }}</span>
                                <small class="fw-normal fst-italic">{{ Str::limit($vSamp->description, 60) }}</small>
                            </div>
                            
                            <table class="table table-bordered border-dark text-center align-middle mb-4 bg-white" style="font-size: 0.85rem; border: 2px solid #dee2e6;">
                                @foreach($classes as $className => $classInfo)
                                    <thead class="table-light">
                                        <tr class="fw-bold border-dark">
                                            <td class="text-start text-dark bg-secondary bg-opacity-10" width="22%">{{ $classInfo['title'] }}</td>
                                            <td width="13%">1. Ölçüm</td>
                                            <td width="13%">2. Ölçüm</td>
                                            <td width="13%">3. Ölçüm</td>
                                            <td width="13%">Ortalama</td>
                                            <td width="13%">Sınır Değer</td>
                                            <td width="13%">Madde</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php 
                                            $classItems = $groupedItems->get($className, collect([])); 
                                        @endphp

                                        @if($classItems->count() > 0)
                                            @foreach($classItems as $item)
                                                <tr>
                                                    <td class="text-start text-muted">
                                                        <span class="fw-bold text-dark">{{ $vSamp->barcode }}</span> <br>
                                                        <small>mg/Nm³</small>
                                                    </td>
                                                    <td>{{ str_replace('.', ',', rtrim(rtrim($item['measurements']['m1'], '0'), '.')) }}</td>
                                                    <td>{{ str_replace('.', ',', rtrim(rtrim($item['measurements']['m2'], '0'), '.')) }}</td>
                                                    <td>{{ str_replace('.', ',', rtrim(rtrim($item['measurements']['m3'], '0'), '.')) }}</td>
                                                    <td class="fw-bold text-primary">{{ number_format($item['concentration'], 2, ',', '.') }}</td>
                                                    <td>-</td>
                                                    <td class="fw-bold text-dark">{{ $item['name'] }}</td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td class="text-start text-muted">
                                                    <span class="fw-bold text-dark">{{ $vSamp->barcode }}</span> <br>
                                                    <small>mg/Nm³</small>
                                                </td>
                                                <td>-</td><td>-</td><td>-</td><td>-</td><td>-</td><td class="text-muted fst-italic">Madde Yok</td>
                                            </tr>
                                        @endif

                                        <tr class="table-warning fw-bold text-dark border-dark">
                                            <td class="text-start">{{ $vSamp->barcode }} Toplam</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td class="text-danger fs-6">{{ number_format($summary[$className]['concentration'], 2, ',', '.') }}</td>
                                            <td class="small">{{ $classInfo['limit'] }}</td>
                                            <td>{{ number_format($summary[$className]['mass_flow'], 4, ',', '.') }} kg/sa</td>
                                        </tr>
                                    </tbody>
                                @endforeach
                                <tbody>
                                    <tr class="bg-success text-white fw-bold border-dark" style="font-size: 0.9rem;">
                                        <td colspan="2" class="text-start"><i class="fas fa-leaf me-1"></i> BACA GENEL TOPLAMI (TOC)</td>
                                        <td colspan="4" class="text-end fw-normal">Karbon Cinsinden Eşdeğer Kütlesel Debi:</td>
                                        <td class="text-center">{{ number_format($summary['Toplam']['carbon_flow'], 4, ',', '.') }} kg/sa</td>
                                    </tr>
                                </tbody>
                            </table>
                        @endforeach
                    @endif
                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-secondary fw-bold" data-bs-dismiss="modal">Kapat</button>
                    <button type="button" class="btn btn-dark fw-bold btn-copy-voc" data-target="#bulk_voc_export_area">
                        <i class="fas fa-copy me-1"></i> Excel'e Kopyala
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
$(document).ready(function() {

    function updateBulkActionState() {
        let checkedCheckboxes = $('.sample-select-checkbox:checked');
        let checkedCount = checkedCheckboxes.length;
        
        $('#selectedCountBadge').text(checkedCount);
        
        let hiddenInputsHtml = '';
        checkedCheckboxes.each(function() {
            hiddenInputsHtml += `<input type="hidden" name="sample_ids[]" value="${$(this).val()}">`;
        });
        $('#bulkHiddenInputsContainer').html(hiddenInputsHtml);

        if (checkedCount > 0) {
            $('#btnBulkDraftReport').prop('disabled', false);
        } else {
            $('#btnBulkDraftReport').prop('disabled', true);
        }
    }

    $(document).on('change', '.sample-select-checkbox', function() {
        updateBulkActionState();
        let totalVisibleCheckboxes = $('.sample-select-checkbox').length;
        let totalCheckedVisible = $('.sample-select-checkbox:checked').length;
        $('#selectAllSamples').prop('checked', totalVisibleCheckboxes > 0 && totalVisibleCheckboxes === totalCheckedVisible);
    });

    $('#selectAllSamples').on('change', function() {
        let isChecked = $(this).is(':checked');
        $('.sample-select-checkbox').prop('checked', isChecked);
        updateBulkActionState();
    });
    
    $('#btnBulkAllDraftReport').on('click', function(e) {
        e.preventDefault();
        $('.all-sample-id-input').prop('disabled', false).attr('name', 'sample_ids[]');
        $('#bulkHiddenInputsContainer').empty();
        $('#bulkReportForm').submit();
        
        setTimeout(() => {
            $('.all-sample-id-input').prop('disabled', true).removeAttr('name');
            updateBulkActionState();
        }, 1000);
    });

    $('#btnCompleteOfferReporting').on('click', function() {
        if (confirm('Bu teklife ait tüm numune raporlama işlemlerinin bittiğini onaylıyor musunuz? Onaylarsanız tüm statüler kapatılacaktır.')) {
            let btn = $(this);
            let origHtml = btn.html();
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i> İŞLEM YAPILIYOR...');

            $.ajax({
                url: "{{ route('admin.reporting.complete-offer', $offer->id) }}",
                type: "POST",
                data: { _token: "{{ csrf_token() }}" },
                success: function(res) {
                    if (res.status === 'success') {
                        alert(res.message);
                        location.reload();
                    } else {
                        alert(res.message);
                        btn.prop('disabled', false).html(origHtml);
                    }
                },
                error: function() {
                    alert('Sistem hatası oluştu.');
                    btn.prop('disabled', false).html(origHtml);
                }
            });
        }
    });

    $('.status-change-btn').on('click', function(e) {
        e.preventDefault();
        let sampleId = $(this).data('id');
        let newStatus = $(this).data('status');
        
        $.ajax({
            url: "/admin/samples/" + sampleId + "/update-status", 
            type: "POST",
            data: { _token: "{{ csrf_token() }}", status: newStatus },
            success: function(res) {
                if(res.status === 'success') {
                    alert('Durum ' + newStatus + ' olarak güncellendi.');
                    location.reload(); 
                } else {
                    alert('Güncelleme başarısız!');
                }
            },
            error: function() { alert('Hata oluştu.'); }
        });
    });

    $(document).on('click', '.btn-copy-voc', function() {
        let btn = $(this);
        let targetId = btn.data('target');
        let el = document.querySelector(targetId + ' table'); 
        
        if(!el) {
            alert('Kopyalanacak tablo bulunamadı!'); return;
        }
        
        let range, sel;
        if (document.createRange && window.getSelection) {
            range = document.createRange();
            sel = window.getSelection();
            sel.removeAllRanges();
            try {
                range.selectNodeContents(el);
                sel.addRange(range);
            } catch (e) {
                range.selectNode(el);
                sel.addRange(range);
            }
            document.execCommand("copy");
            sel.removeAllRanges();
            
            let origText = btn.html();
            btn.removeClass('btn-info btn-light text-success').addClass('btn-dark text-white').html('<i class="fas fa-check"></i> Kopyalandı!');
            setTimeout(() => { btn.removeClass('btn-dark text-white').addClass('btn-info text-white').html(origText); }, 2000);
        }
    });

});
</script>
@endpush