@extends('layouts.admin')
@section('title', 'Rapor İnceleme ve Detay')

{{-- VERİ ÖN İŞLEME, GRUPLAMA VE SUNUCU TARAFLI SAYFALAMA (RAM DOSTU & ZIRHLI MOTOR) --}}
@php
    $hasVoc = false;
    $vocSamples = collect();
    
    $hasToz = false;
    $tozSamples = collect();
    
    $uniqueParamsList = [];
    
    $mergedSamplesMap = [];
    $mainSamples = collect();
    $childIds = [];

    // 1. AŞAMA: JSON İçinden Ebeveyn-Çocuk (Ana-Alt) İlişkisini Çözme (YENİ TOZ Matrisi için)
    foreach($offer->samples as $samp) {
        foreach($samp->workOrders as $wo) {
            $valStr = $wo->result->result_value ?? '';
            if(is_string($valStr) && (str_starts_with($valStr, '[') || str_starts_with($valStr, '{'))) {
                $decoded = json_decode($valStr, true);
                // Yeni Toz Matrisi Kontrolü (içinde type: m1, m2 vs. barındırır)
                if(is_array($decoded) && isset($decoded[0]) && is_array($decoded[0]) && isset($decoded[0]['type'])) { 
                    foreach($decoded as $row) {
                        if(isset($row['barcode']) && $row['barcode'] !== $samp->barcode) {
                            $child = $offer->samples->firstWhere('barcode', $row['barcode']);
                            if($child && !in_array($child->id, $childIds)) {
                                $mergedSamplesMap[$samp->barcode][] = $child;
                                $childIds[] = $child->id;
                            }
                        }
                    }
                }
            }
        }
    }

    // 2. AŞAMA: Standart Numune Tarama (VOC ve diğer parametreler için)
    foreach($offer->samples as $samp) {
        if(in_array($samp->id, $childIds)) continue; // Zaten alt numune olarak eklendiyse atla

        $isLegacyChild = false;
        $legacyMainBarcode = null;

        foreach($samp->workOrders as $wo) {
            $sName = $wo->parameter->scopeType->name ?? '';
            $pName = $wo->parameter->name ?? '';
            $valStr = $wo->result->result_value ?? '';
            $noteStr = $wo->result->raw_data ?? '';

            if(!empty($pName) && !in_array($pName, $uniqueParamsList)) {
                $uniqueParamsList[] = $pName;
            }

            // VOC KONTROLÜ
            if($sName === 'Emisyon' && str_contains(strtolower($pName), 'voc')) {
                $hasVoc = true;
                if (!$vocSamples->contains('id', $samp->id)) $vocSamples->push($samp);
            }

            // TOZ KONTROLÜ
            $cleanParamName = str_replace([' ', '-'], '', strtolower($pName));
            $isToz = str_contains($cleanParamName, 'toz') || str_contains($cleanParamName, '9096') || str_contains($cleanParamName, 'partikül') || str_contains($cleanParamName, 'epa17') || str_contains($cleanParamName, '13284') || str_contains($cleanParamName, 'epa5');
            if($sName === 'Emisyon' && $isToz) {
                $hasToz = true;
                if (!$tozSamples->contains('id', $samp->id)) $tozSamples->push($samp);
            }

            // Eski Usül [BİRLEŞTİRİLDİ] Kontrolü (VOC vb. için)
            if ($valStr === '[BİRLEŞTİRİLDİ]') {
                $isLegacyChild = true;
                if (preg_match('/Bu analiz, (.*?) numaralı/', $noteStr, $matches)) {
                    $legacyMainBarcode = trim($matches[1]);
                } else {
                    // Otomatik ana barkod tahmincisi (Örn: -2 ise ana barkod -1'dir)
                    $parts = explode('-', $samp->barcode);
                    if(count($parts) > 1) {
                        array_pop($parts);
                        $legacyMainBarcode = implode('-', $parts) . '-1';
                    }
                }
            }
        }

        // Eski birleştirme varsa ve ana barkodu bulduysa
        if ($isLegacyChild && $legacyMainBarcode) {
            if(!in_array($samp->id, $childIds)) {
                $mergedSamplesMap[$legacyMainBarcode][] = $samp;
                $childIds[] = $samp->id;
            }
        } else {
            // Hiçbir yere bağlı değilse Ana Numunedir
            $mainSamples->push($samp);
        }
    }

    // 3. Alt (Birleşmiş) numuneleri Ana numunelere Koleksiyon olarak bağla
    foreach($mainSamples as $samp) {
        $samp->merged_children = isset($mergedSamplesMap[$samp->barcode]) ? collect($mergedSamplesMap[$samp->barcode]) : collect();
    }

    sort($uniqueParamsList); 

    // Arama ve Filtreleme (Sadece Ana Kartlar Üzerinde Çalışır)
    $search = request('search', '');
    $paramF = request('param', 'all');
    $page = max((int)request('page', 1), 1);
    $perPage = 10; 

    $filteredSamples = $mainSamples->filter(function($samp) use ($search, $paramF) {
        $s = strtolower($search);
        
        $matchSearch = empty($search) || str_contains(strtolower($samp->barcode), $s);
        if (!$matchSearch) {
            foreach($samp->merged_children as $child) {
                if (str_contains(strtolower($child->barcode), $s)) {
                    $matchSearch = true; break;
                }
            }
        }
        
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
                    if ($checkParam($child)) { $matchParam = true; break; }
                }
            }
        }
        return $matchSearch && $matchParam;
    })->values(); 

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

            @if($hasToz)
                <button class="btn btn-info fw-bold shadow-sm text-white" data-bs-toggle="modal" data-bs-target="#bulkTozModal">
                    <i class="fas fa-industry me-1"></i> Sayfadaki Toz'lar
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
                            <td class="text-muted fw-bold" width="125">Müşteri:</td>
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
                        
                        {{-- DİNAMİK NUMUNE KABUL BİLGİLERİ (ÇOKLU TARİH/PERSONEL DESTEKLİ) --}}
                        @php
                            // 1. Tüm numunelerin kabul tarihlerini topla ve benzersiz olanları al
                            $uniqueDates = $offer->samples->map(function($s) {
                                return !empty($s->accepted_at) ? \Carbon\Carbon::parse($s->accepted_at)->format('d.m.Y') : null;
                            })->filter()->unique()->values()->toArray();

                            // 2. Tüm numunelerin kabul eden personellerini topla ve benzersiz olanları al
                            $uniqueUsers = $offer->samples->map(function($s) {
                                return $s->acceptingUser->name ?? ($s->accepted_by ?? null); 
                            })->filter()->unique()->values()->toArray();
                            
                            // Eğer numunelerde hiç veri yoksa (eski teklifse) teklif tablosundaki genel bilgiye bak (Fallback)
                            if(empty($uniqueDates) && !empty($offer->sample_acceptance_date)) {
                                $uniqueDates[] = \Carbon\Carbon::parse($offer->sample_acceptance_date)->format('d.m.Y');
                            }
                            if(empty($uniqueUsers) && !empty($offer->acceptingUser->name)) {
                                $uniqueUsers[] = $offer->acceptingUser->name;
                            }
                        @endphp
                        <tr>
                            <td colspan="2"><hr class="my-1 border-secondary opacity-25"></td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-bold align-middle"><i class="fas fa-calendar-check me-1"></i> Kabul Tarihi:</td>
                            <td class="fw-bold text-dark">
                                @if(count($uniqueDates) > 0)
                                    {!! implode('<br>', $uniqueDates) !!}
                                @else
                                    <span class="text-muted fst-italic small">Belirtilmemiş</span>
                                @endif
                            </td>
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

                            {{-- YENİ EKLENEN SAHA VERİSİ (SV) BUTONU --}}
<button type="button" class="btn btn-sm btn-warning fw-bold shadow-sm text-dark btn-open-field-data" data-id="{{ $sample->id }}" data-barcode="{{ $sample->barcode }}" data-field="{{ $sample->field_data }}">
    <i class="fas fa-clipboard-check me-1"></i> SV Gir
</button>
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

                                                $cleanParamName = str_replace([' ', '-'], '', strtolower($paramName));
                                                $isVoc = str_contains($cleanParamName, 'voc');
                                                $isToz = str_contains($cleanParamName, 'toz') || str_contains($cleanParamName, '9096') || str_contains($cleanParamName, 'partikül') || str_contains($cleanParamName, 'epa17') || str_contains($cleanParamName, '13284') || str_contains($cleanParamName, 'epa5');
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
                            if (str_contains($mParamName, 'voc')) {
                                $mVal = $mWo->result->result_value ?? '';
                                $mDecoded = is_string($mVal) ? json_decode($mVal, true) : $mVal;
                                if(is_array($mDecoded) && isset($mDecoded[0]['blank_barcode'])) {
                                    $blankBarcode = trim($mDecoded[0]['blank_barcode']);
                                }
                            }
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
                                    if ($blankBarcode && $child->barcode === $blankBarcode) {
                                        $isChildBlank = true;
                                    }
                                    if ($isTozType && !$isChildBlank) {
                                        $cNameCheck = strtolower($child->barcode . ' ' . ($child->description ?? ''));
                                        if (str_contains($cNameCheck, 'şahit') || str_contains($cNameCheck, 'blank') || str_contains($cNameCheck, '-ş')) {
                                            $isChildBlank = true;
                                        } elseif ($sample->merged_children->count() === 3 && $loop->last) {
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

   {{-- ============================================================================== --}}
    {{-- TOPLU TOZ EMİSYON ÇIKTISI MODALI (YENİ MATRİS JSON VE ESKİ JSON UYUMLU) --}}
    {{-- ============================================================================== --}}
    @if($hasToz)
    <div class="modal fade" id="bulkTozModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-xl" style="max-width: 1200px;">
            <div class="modal-content border-0 shadow-lg" style="height: 90vh;">
                <div class="modal-header bg-info text-white py-3">
                    <h5 class="modal-title fw-bold"><i class="fas fa-file-excel me-2"></i> Toplu Toz Emisyon Çıktısı (Ekranda Görünenler)</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 bg-light" id="bulk_toz_export_area">
                    
                    <style>
                      .mevzuat-table-toz { border-collapse: collapse; width: 100%; max-width: 100%; font-size: 9pt; color:#000; font-family: Arial, sans-serif; background: #fff; table-layout: fixed; word-wrap: break-word; }
                      .mevzuat-table-toz th, .mevzuat-table-toz td { border: 1px solid #000; padding: 4px; text-align: center; vertical-align: middle; }
                      .mevzuat-table-toz thead th { font-weight: bold; background-color: #f0f0f0; }
                      .mevzuat-table-toz .section-title { background-color: #d9d9d9; font-weight: bold; text-align: left; padding-left: 8px; }
                      .mevzuat-table-toz .text-start { text-align: left; padding-left: 8px; }
                    </style>

                    @php
                        $visibleIds = collect();
                        foreach($pagedSamples as $ps) {
                            $visibleIds->push($ps->id);
                            foreach($ps->merged_children as $child) $visibleIds->push($child->id);
                        }
                        $visibleTozSamples = $tozSamples->whereIn('id', $visibleIds);
                    @endphp

                    @if($visibleTozSamples->isEmpty())
                        <div class="alert alert-info text-center fw-bold"><i class="fas fa-info-circle me-1"></i> Bu sayfada Toz analizi içeren numune yok.</div>
                    @else
                        @foreach($visibleTozSamples as $tSamp)
                            @php
                                $meas = [1 => ['c_nm3'=>0, 'c_m3'=>0], 2 => ['c_nm3'=>0, 'c_m3'=>0], 3 => ['c_nm3'=>0, 'c_m3'=>0]];
                                $samplesToProcess = [1 => $tSamp];
                                $childCount = isset($tSamp->merged_children) ? $tSamp->merged_children->count() : 0;
                                
                                // OKSİJEN DÜZELTMESİ DEĞİŞKENLERİ BURAYA EKLENDİ!
                                $o2_meas = 0; $ref_o2 = 0; $hasO2Correction = false;
                                foreach($tSamp->workOrders as $wo) {
                                    $pName = strtolower(trim($wo->parameter->name ?? ''));
                                    if(str_contains($pName, 'yanma') || str_contains($pName, 'gaz') || str_contains($pName, 'o2')) {
                                        $val = $wo->result->result_value ?? '';
                                        $decoded = is_string($val) ? json_decode($val, true) : $val;
                                        if (is_array($decoded)) {
                                            $o2_meas = (float)str_replace(',', '.', $decoded['o2'] ?? 0);
                                            $ref_o2 = (float)str_replace(',', '.', $decoded['ref_o2'] ?? 0);
                                            if ($o2_meas > 0 && $ref_o2 > 0) $hasO2Correction = true;
                                        }
                                    }
                                }

                                $idx = 2; $loopIndex = 0;
                                if($childCount > 0) {
                                    foreach($tSamp->merged_children as $child) {
                                        $loopIndex++;
                                        $cNameCheck = strtolower($child->barcode . ' ' . ($child->description ?? ''));
                                        $isBlank = str_contains($cNameCheck, 'şahit') || str_contains($cNameCheck, '-ş') || str_contains($cNameCheck, 'blank');
                                        if (!$isBlank && $childCount == 3 && $loopIndex == 3) $isBlank = true;
                                        if (!$isBlank && $idx <= 3) { $samplesToProcess[$idx] = $child; $idx++; }
                                    }
                                }

                                foreach($samplesToProcess as $mIdx => $s) {
                                    if(!$s) continue;
                                    foreach($s->workOrders as $wo) {
                                        $pName = strtolower(trim($wo->parameter->name ?? ''));
                                        $cleanParamName = str_replace([' ', '-'], '', $pName);
                                        $isTozCheck = str_contains($cleanParamName, 'toz') || str_contains($cleanParamName, '9096') || str_contains($cleanParamName, 'partikül') || str_contains($cleanParamName, 'epa17');

                                        if($isTozCheck) {
                                            $val = $wo->result->result_value ?? '';
                                            if ($val === '[BİRLEŞTİRİLDİ]') continue; 

                                            $decoded = is_string($val) ? json_decode($val, true) : $val;
                                            if (is_string($decoded)) $decoded = json_decode($decoded, true); 

                                            if (is_array($decoded) && isset($decoded[0]) && is_array($decoded[0]) && isset($decoded[0]['type'])) { 
                                                
                                                $blankMass = 0;
                                                foreach($decoded as $matrisRow) {
                                                    if ($matrisRow['type'] === 'blank') {
                                                        $fi = (float)str_replace(',', '.', $matrisRow['data']['filtre_ilk'] ?? 0);
                                                        $fs = (float)str_replace(',', '.', $matrisRow['data']['filtre_son'] ?? 0);
                                                        $yi = (float)str_replace(',', '.', $matrisRow['data']['yikama_ilk'] ?? 0);
                                                        $ys = (float)str_replace(',', '.', $matrisRow['data']['yikama_son'] ?? 0);
                                                        $blankMass = ($fs - $fi) + ($ys - $yi);
                                                    }
                                                }

                                                foreach($decoded as $matrisRow) {
                                                    if ($matrisRow['type'] === 'm1') $rowIdx = 1;
                                                    elseif ($matrisRow['type'] === 'm2') $rowIdx = 2;
                                                    elseif ($matrisRow['type'] === 'm3') $rowIdx = 3;
                                                    else continue;

                                                    $c_nm3 = 0; $c_m3 = 0;
                                                    
                                                    $fi = (float)str_replace(',', '.', $matrisRow['data']['filtre_ilk'] ?? 0);
                                                    $fs = (float)str_replace(',', '.', $matrisRow['data']['filtre_son'] ?? 0);
                                                    $yi = (float)str_replace(',', '.', $matrisRow['data']['yikama_ilk'] ?? 0);
                                                    $ys = (float)str_replace(',', '.', $matrisRow['data']['yikama_son'] ?? 0);
                                                    
                                                    // Şahit Numuneyi Kasten Düşmüyoruz! (Excel ile birebir uyum için)
                                                    $netMassGrams = ($fs - $fi) + ($ys - $yi);
                                                    if ($netMassGrams < 0) $netMassGrams = 0;
                                                    $netMassMg = $netMassGrams * 1000;

                                                    if ($netMassMg > 0) {
                                                        $konsan = (float)str_replace(',', '.', $matrisRow['data']['konsantrasyon'] ?? 0);
                                                        
                                                        if ($konsan > 0) { 
                                                            $c_nm3 = $konsan; 
                                                        } else {
                                                            $vmStr = $matrisRow['data']['vm'] ?? '';
                                                            $tmStr = $matrisRow['data']['tm'] ?? '';
                                                            $pmStr = $matrisRow['data']['pm'] ?? '';
                                                            
                                                            $vm = (float)str_replace(',', '.', $vmStr);
                                                            $tm = (float)str_replace(',', '.', $tmStr);
                                                            $pm = (float)str_replace(',', '.', $pmStr);
                                                            
                                                            // Boşsa Standart Değerler
                                                            if ($vmStr === '' || $vm <= 0) $vm = 1000;
                                                            if ($tmStr === '') $tm = 0; 
                                                            if ($pmStr === '' || $pm <= 0) $pm = 1013.25;

                                                            $vm_std = ($vm / 1000) * (273.15 / (273.15 + $tm)) * ($pm / 1013.25);
                                                            if ($vm_std > 0) {
                                                                $c_nm3 = $netMassMg / $vm_std;
                                                            }
                                                        }
                                                    }

                                                    if ($hasO2Correction && $o2_meas < 21 && $c_nm3 > 0) {
                                                        $correctionFactor = (21 - $ref_o2) / (21 - $o2_meas);
                                                        $c_nm3 = $c_nm3 * $correctionFactor;
                                                    }
                                                    
                                                    $c_m3 = $c_nm3 * 0.8103; 
                                                    $meas[$rowIdx]['c_nm3'] = $c_nm3; $meas[$rowIdx]['c_m3'] = $c_m3;
                                                }
                                                break; 
                                            } else {
                                                $c_nm3 = 0; $c_m3 = 0; 
                                                if (is_array($decoded)) {
                                                    $toz_mg = (float)str_replace(',', '.', $decoded['toplam_toz'] ?? 0);
                                                    $vm_std = (float)str_replace(',', '.', $decoded['vm_std'] ?? 0);
                                                    $vm     = (float)str_replace(',', '.', $decoded['vm'] ?? 0);
                                                    $konsan = (float)str_replace(',', '.', $decoded['konsantrasyon'] ?? 0);

                                                    if ($konsan > 0) { $c_nm3 = $konsan; } 
                                                    elseif ($toz_mg > 0) {
                                                        $hacim_nm3 = ($vm_std > 0) ? $vm_std : (($vm > 0) ? ($vm / 1000) : 1);
                                                        if ($hacim_nm3 > 0) {
                                                            $c_nm3 = $toz_mg / $hacim_nm3;
                                                        }
                                                    }

                                                    if ($hasO2Correction && $o2_meas < 21 && $c_nm3 > 0) {
                                                        $correctionFactor = (21 - $ref_o2) / (21 - $o2_meas);
                                                        $c_nm3 = $c_nm3 * $correctionFactor;
                                                    }
                                                    $c_m3 = $c_nm3 * 0.8103; 
                                                } elseif(is_numeric(str_replace(',', '.', $val))) {
                                                    $c_nm3 = (float)str_replace(',', '.', $val); 
                                                    if ($hasO2Correction && $o2_meas < 21 && $c_nm3 > 0) {
                                                        $c_nm3 = $c_nm3 * ((21 - $ref_o2) / (21 - $o2_meas));
                                                    }
                                                    $c_m3 = $c_nm3 * 0.8103;
                                                }
                                                $meas[$mIdx]['c_nm3'] = $c_nm3; $meas[$mIdx]['c_m3'] = $c_m3;
                                                break; 
                                            }
                                        }
                                    }
                                }

                                $validCount = 0; $sum_nm3 = 0; $sum_m3 = 0;
                                for($i=1; $i<=3; $i++) {
                                    if($meas[$i]['c_nm3'] > 0) { $sum_nm3 += $meas[$i]['c_nm3']; $sum_m3 += $meas[$i]['c_m3']; $validCount++; }
                                }
                                $avg_nm3 = $validCount > 0 ? ($sum_nm3 / $validCount) : 0;
                                $avg_m3 = $validCount > 0 ? ($sum_m3 / $validCount) : 0;

                                $realDebi = 18620.45; 
                                $mf1 = ($meas[1]['c_nm3'] * $realDebi) / 1000000;
                                $mf2 = ($meas[2]['c_nm3'] * $realDebi) / 1000000;
                                $mf3 = ($meas[3]['c_nm3'] * $realDebi) / 1000000;
                                $mfAvg = ($avg_nm3 * $realDebi) / 1000000;

                                $fmt2 = function($val) { return $val > 0 ? number_format((float)$val, 2, ',', '') : 'N/A'; };
                                $fmt6 = function($val) { return $val > 0 ? number_format((float)$val, 6, ',', '') : 'N/A'; };
                            @endphp

                            <div class="bg-dark text-white p-2 fw-bold mb-0 mt-3 d-flex justify-content-between align-items-center" style="border: 2px solid #dee2e6; border-bottom: none;">
                                <span class="fs-6"><i class="fas fa-industry me-2"></i> Kaynak: {{ $tSamp->barcode }}</span>
                                <small class="fw-normal fst-italic">{{ Str::limit($tSamp->description, 60) }}</small>
                            </div>
                            <table class="mevzuat-table-toz mb-4" style="border: 2px solid #dee2e6;">
                              <tbody>
                                <tr><td class="section-title" colspan="8">Konsantrasyonlar</td></tr>
                                <tr style="background-color: #f0f0f0; font-weight: bold;">
                                  <td class="text-start" style="width: 20%;">Parametre</td>
                                  <td style="width: 12%;"></td>
                                  <td style="width: 10%;">1. Ölçüm</td><td style="width: 10%;">2. Ölçüm</td><td style="width: 10%;">3. Ölçüm</td>
                                  <td style="width: 10%;">Ortalama</td><td style="width: 13%;">Sınır Değer</td><td style="width: 15%;">Madde</td>
                                </tr>
                                <tr>
                                  <td class="text-start fw-bold" rowspan="2" style="vertical-align: middle;">Toz</td>
                                  <td><u>mg/m³</u></td>
                                  <td>{{ $fmt2($meas[1]['c_m3']) }}</td><td>{{ $fmt2($meas[2]['c_m3']) }}</td><td>{{ $fmt2($meas[3]['c_m3']) }}</td>
                                  <td class="fw-bold">{{ $fmt2($avg_m3) }}</td><td></td><td></td>
                                </tr>
                                <tr>
                                  <td><u>mg/Nm³</u></td>
                                  <td>{{ $fmt2($meas[1]['c_nm3']) }}</td><td>{{ $fmt2($meas[2]['c_nm3']) }}</td><td>{{ $fmt2($meas[3]['c_nm3']) }}</td>
                                  <td class="fw-bold text-danger">{{ $fmt2($avg_nm3) }}</td><td>162,7</td><td>Ek-1.b.1</td>
                                </tr>
                                <tr><td class="section-title" colspan="8" style="border-top: 2px solid #000;">Kütlesel Debi kg/saat</td></tr>
                                <tr style="background-color: #f0f0f0; font-weight: bold;">
                                  <td class="text-start">Parametre</td>
                                  <td></td>
                                  <td>1. Ölçüm</td><td>2. Ölçüm</td><td>3. Ölçüm</td>
                                  <td>Ortalama</td><td>Sınır Değer</td><td>Madde</td>
                                </tr>
                                <tr>
                                  <td class="text-start fw-bold">Toz</td>
                                  <td></td>
                                  <td>{{ $fmt6($mf1) }}</td><td>{{ $fmt6($mf2) }}</td><td>{{ $fmt6($mf3) }}</td>
                                  <td class="fw-bold text-primary">{{ $fmt6($mfAvg) }}</td><td>10</td><td>Ek-3.d.2</td>
                                </tr>
                              </tbody>
                            </table>
                        @endforeach
                    @endif
                </div>
                <div class="modal-footer bg-light py-2 border-top">
                    <button type="button" class="btn btn-secondary fw-bold" data-bs-dismiss="modal">Kapat</button>
                    <button type="button" class="btn btn-info text-white fw-bold btn-copy-voc" data-target="#bulk_toz_export_area">
                        <i class="fas fa-copy me-1"></i> Excel/Word'e Kopyala
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- SAHA VERİLERİ (SV) GİRİŞ MODALI --}}
<div class="modal fade" id="fieldDataModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-warning text-dark py-3">
                <h5 class="modal-title fw-bold"><i class="fas fa-clipboard-check me-2"></i> Saha Kaynak Verileri (SV) - <span id="svModalBarcode" class="text-primary font-monospace"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 bg-light">
                <form id="fieldDataForm">
                    <input type="hidden" id="svSampleId" name="sample_id">
                    
                    {{-- 1. BÖLÜM: BACA FİZİKSEL ÖZELLİKLERİ --}}
                    <h6 class="fw-bold text-primary border-bottom border-primary pb-2 mb-3"><i class="fas fa-building me-1"></i> 1. Baca Fiziksel Özellikleri (Ortak Veriler)</h6>
                    <div class="row mb-4 g-2 bg-white p-2 rounded border border-primary shadow-sm">
                        <div class="col-md-2">
                            <label class="form-label fw-bold small text-muted mb-1">Şekli</label>
                            <select class="form-select form-select-sm border-primary" id="sv_sekil">
                                <option value="">Seçiniz</option>
                                <option value="Dairesel">Dairesel</option>
                                <option value="Dikdörtgen">Dikdörtgen</option>
                            </select>
                        </div>
                        <div class="col-md-1">
                            <label class="form-label fw-bold small text-muted mb-1">a (cm)</label>
                            <input type="number" step="any" class="form-control form-control-sm border-primary calc-alan" id="sv_boyut_a">
                        </div>
                        <div class="col-md-1">
                            <label class="form-label fw-bold small text-muted mb-1">b (cm)</label>
                            <input type="number" step="any" class="form-control form-control-sm border-primary calc-alan" id="sv_boyut_b">
                        </div>
                        <div class="col-md-1">
                            <label class="form-label fw-bold small text-muted mb-1">Çap/R (cm)</label>
                            <input type="number" step="any" class="form-control form-control-sm border-primary calc-alan" id="sv_boyut_r">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold small text-primary mb-1">Kesit Alanı (m²)</label>
                            <input type="number" step="any" class="form-control form-control-sm border-primary fw-bold" id="sv_alan" placeholder="Oto/Manuel">
                        </div>
                        <div class="col-md-1">
                            <label class="form-label fw-bold small text-muted mb-1">Yerden (m)</label>
                            <input type="number" step="any" class="form-control form-control-sm border-primary" id="sv_yuk_yer">
                        </div>
                        <div class="col-md-1">
                            <label class="form-label fw-bold small text-muted mb-1">Çatıdan (m)</label>
                            <input type="number" step="any" class="form-control form-control-sm border-primary" id="sv_yuk_cati">
                        </div>
                        <div class="col-md-1">
                            <label class="form-label fw-bold small text-muted mb-1">Çatı Tipi</label>
                            <input type="text" class="form-control form-control-sm border-primary" id="sv_cati_tipi" placeholder="Örn: Eğik">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold small text-danger mb-1">Atmosferik Bas. hPa</label>
                            <input type="number" step="any" class="form-control form-control-sm border-danger fw-bold" id="sv_p_atm" placeholder="Örn: 905.8">
                        </div>
                    </div>

                    {{-- 2. BÖLÜM: YÖNETMELİK SINIR DEĞERLERİ --}}
                    <h6 class="fw-bold text-danger border-bottom border-danger pb-2 mb-3"><i class="fas fa-balance-scale me-1"></i> 2. Yönetmelik Sınır Değerleri</h6>
                    <div class="row mb-4 g-3 p-3 bg-white rounded border border-danger shadow-sm">
                        <div class="col-md-6 border-end">
                            <h6 class="fw-bold small text-dark mb-3"><u>Konsantrasyon İçin</u></h6>
                            <div class="row">
                                <div class="col-6">
                                    <label class="form-label fw-bold small text-danger mb-1">Sınır Değer</label>
                                    <input type="text" class="form-control form-control-sm border-danger" id="sv_sinir_kons" placeholder="Örn: 162,7">
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-bold small text-danger mb-1">Madde</label>
                                    <select class="form-select form-select-sm border-danger fw-bold" id="sv_madde_kons">
                                        <option value="">Seçiniz</option>
                                        <option value="Ek-1.b.1">Ek-1.b.1</option>
                                        <option value="Ek-3.d.2">Ek-3.d.2</option>
                                        <option value="Ek-5">Ek-5</option>
                                        <option value="Ek-6">Ek-6</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-bold small text-dark mb-3"><u>Kütlesel Debi İçin</u></h6>
                            <div class="row">
                                <div class="col-6">
                                    <label class="form-label fw-bold small text-danger mb-1">Sınır Değer</label>
                                    <input type="text" class="form-control form-control-sm border-danger" id="sv_sinir_debi" placeholder="Örn: 10">
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-bold small text-danger mb-1">Madde</label>
                                    <select class="form-select form-select-sm border-danger fw-bold" id="sv_madde_debi">
                                        <option value="">Seçiniz</option>
                                        <option value="Ek-1.b.1">Ek-1.b.1</option>
                                        <option value="Ek-3.d.2">Ek-3.d.2</option>
                                        <option value="Ek-5">Ek-5</option>
                                        <option value="Ek-6">Ek-6</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 3. BÖLÜM: ÖLÇÜM BAZLI VERİLER (1-2-3) --}}
                    <h6 class="fw-bold text-info border-bottom border-info pb-2 mb-3"><i class="fas fa-list-ol me-1"></i> 3. Analiz & Ölçüm Bazlı Değerler</h6>
                    <div class="table-responsive shadow-sm">
                        <table class="table table-bordered table-hover table-sm bg-white align-middle text-center mb-0" style="font-size: 0.85rem;">
                            <thead class="table-dark">
                                <tr>
                                    <th width="25%" class="text-start ps-2">Saha Parametresi</th>
                                    <th width="25%">1. Ölçüm</th>
                                    <th width="25%">2. Ölçüm</th>
                                    <th width="25%">3. Ölçüm</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-bold text-dark text-start ps-2">Hız (Vb) (m/s)</td>
                                    <td><input type="number" step="any" id="sv_hiz_1" class="form-control form-control-sm text-center"></td>
                                    <td><input type="number" step="any" id="sv_hiz_2" class="form-control form-control-sm text-center"></td>
                                    <td><input type="number" step="any" id="sv_hiz_3" class="form-control form-control-sm text-center"></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-dark text-start ps-2">Nem (Rh) (%)</td>
                                    <td><input type="number" step="any" id="sv_nem_1" class="form-control form-control-sm text-center"></td>
                                    <td><input type="number" step="any" id="sv_nem_2" class="form-control form-control-sm text-center"></td>
                                    <td><input type="number" step="any" id="sv_nem_3" class="form-control form-control-sm text-center"></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-dark text-start ps-2">Baca Sıcaklığı (Tb) (°C)</td>
                                    <td><input type="number" step="any" id="sv_tb_1" class="form-control form-control-sm text-center"></td>
                                    <td><input type="number" step="any" id="sv_tb_2" class="form-control form-control-sm text-center"></td>
                                    <td><input type="number" step="any" id="sv_tb_3" class="form-control form-control-sm text-center"></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-danger text-start ps-2 bg-danger-subtle bg-opacity-10">Yanma Gazları Sıcaklığı (°C)</td>
                                    <td class="bg-danger-subtle bg-opacity-10"><input type="number" step="any" id="sv_tyg_1" class="form-control form-control-sm text-center border-danger"></td>
                                    <td class="bg-danger-subtle bg-opacity-10"><input type="number" step="any" id="sv_tyg_2" class="form-control form-control-sm text-center border-danger"></td>
                                    <td class="bg-danger-subtle bg-opacity-10"><input type="number" step="any" id="sv_tyg_3" class="form-control form-control-sm text-center border-danger"></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-primary text-start ps-2 bg-primary bg-opacity-10">Gazometre Sıcaklığı (Tgt) (°C)</td>
                                    <td class="bg-primary bg-opacity-10"><input type="number" step="any" id="sv_tgt_1" class="form-control form-control-sm text-center border-primary fw-bold"></td>
                                    <td class="bg-primary bg-opacity-10"><input type="number" step="any" id="sv_tgt_2" class="form-control form-control-sm text-center border-primary fw-bold"></td>
                                    <td class="bg-primary bg-opacity-10"><input type="number" step="any" id="sv_tgt_3" class="form-control form-control-sm text-center border-primary fw-bold"></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-primary text-start ps-2 bg-primary bg-opacity-10">Gazometre Basıncı (Pst) hPa</td>
                                    <td class="bg-primary bg-opacity-10"><input type="number" step="any" id="sv_pst_1" class="form-control form-control-sm text-center border-primary fw-bold"></td>
                                    <td class="bg-primary bg-opacity-10"><input type="number" step="any" id="sv_pst_2" class="form-control form-control-sm text-center border-primary fw-bold"></td>
                                    <td class="bg-primary bg-opacity-10"><input type="number" step="any" id="sv_pst_3" class="form-control form-control-sm text-center border-primary fw-bold"></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-success text-start ps-2 bg-success-subtle bg-opacity-10">Çekilen Hacim (Vt) Litre</td>
                                    <td class="bg-success-subtle bg-opacity-10"><input type="number" step="any" id="sv_vt_1" class="form-control form-control-sm text-center border-success fw-bold"></td>
                                    <td class="bg-success-subtle bg-opacity-10"><input type="number" step="any" id="sv_vt_2" class="form-control form-control-sm text-center border-success fw-bold"></td>
                                    <td class="bg-success-subtle bg-opacity-10"><input type="number" step="any" id="sv_vt_3" class="form-control form-control-sm text-center border-success fw-bold"></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-dark text-start ps-2">Oksijen (O2) %</td>
                                    <td><input type="number" step="any" id="sv_o2_1" class="form-control form-control-sm text-center"></td>
                                    <td><input type="number" step="any" id="sv_o2_2" class="form-control form-control-sm text-center"></td>
                                    <td><input type="number" step="any" id="sv_o2_3" class="form-control form-control-sm text-center"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </form>
            </div>
            <div class="modal-footer bg-white">
                <button type="button" class="btn btn-secondary fw-bold px-4" data-bs-dismiss="modal">İptal</button>
                <button type="button" class="btn btn-warning text-dark fw-bold px-4 shadow-sm" id="btnSaveFieldData"><i class="fas fa-save me-1"></i> Saha Verilerini Kaydet</button>
            </div>
        </div>
    </div>
</div>

</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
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

   
  // =========================================================================
// SAHA VERİLERİ (SV) JAVASCRIPT KODLARI
// =========================================================================
$(document).ready(function() {
    
    // Kesit Alanı Otomatik Hesaplama (Dairesel/Dikdörtgen Formülü)
    $(document).on('input', '.calc-alan, #sv_sekil', function() {
        let sekil = $('#sv_sekil').val();
        let a = parseFloat($('#sv_boyut_a').val()) || 0;
        let b = parseFloat($('#sv_boyut_b').val()) || 0;
        let r = parseFloat($('#sv_boyut_r').val()) || 0; 
        let alan = 0;

        if(sekil === 'Dairesel' && r > 0) {
            // Tam matematiksel Pi kullanıyoruz
            alan = Math.PI * Math.pow(r / 100, 2) / 4; 
        } else if(sekil === 'Dikdörtgen' && a > 0 && b > 0) {
            alan = (a / 100) * (b / 100);
        }
        
        // EXCEL GİZLİ SIRRI: Alanı her zaman tam 3 haneye yuvarlayarak (Örn: 0.636) hesaba katar!
        if(alan > 0) $('#sv_alan').val(alan.toFixed(3));
    });

    // Modalı Aç ve Verileri Doldur
    $('.btn-open-field-data').on('click', function() {
        let sampleId = $(this).data('id');
        let barcode = $(this).data('barcode');
        let fieldData = $(this).attr('data-field');

        $('#svSampleId').val(sampleId);
        $('#svModalBarcode').text(barcode);
        $('#fieldDataForm')[0].reset();

        if (fieldData && fieldData !== 'null' && fieldData !== '') {
            try {
                let parsed = typeof fieldData === 'string' ? JSON.parse(fieldData) : fieldData;
                
                $('#sv_sekil').val(parsed.sekil || '');
                $('#sv_boyut_a').val(parsed.boyut_a || '');
                $('#sv_boyut_b').val(parsed.boyut_b || '');
                $('#sv_boyut_r').val(parsed.boyut_r || '');
                $('#sv_yuk_yer').val(parsed.yuk_yer || '');
                $('#sv_yuk_cati').val(parsed.yuk_cati || '');
                $('#sv_cati_tipi').val(parsed.cati_tipi || '');
                $('#sv_p_atm').val(parsed.p_atm || '');
                $('#sv_alan').val(parsed.alan || '');
                
                $('#sv_sinir_kons').val(parsed.sinir_kons || ''); $('#sv_madde_kons').val(parsed.madde_kons || '');
                $('#sv_sinir_debi').val(parsed.sinir_debi || ''); $('#sv_madde_debi').val(parsed.madde_debi || '');
                
                $('#sv_hiz_1').val(parsed.hiz_1 || ''); $('#sv_hiz_2').val(parsed.hiz_2 || ''); $('#sv_hiz_3').val(parsed.hiz_3 || '');
                $('#sv_nem_1').val(parsed.nem_1 || ''); $('#sv_nem_2').val(parsed.nem_2 || ''); $('#sv_nem_3').val(parsed.nem_3 || '');
                $('#sv_tb_1').val(parsed.tb_1 || '');   $('#sv_tb_2').val(parsed.tb_2 || '');   $('#sv_tb_3').val(parsed.tb_3 || '');
                $('#sv_tyg_1').val(parsed.tyg_1 || ''); $('#sv_tyg_2').val(parsed.tyg_2 || ''); $('#sv_tyg_3').val(parsed.tyg_3 || '');
                $('#sv_tgt_1').val(parsed.tgt_1 || ''); $('#sv_tgt_2').val(parsed.tgt_2 || ''); $('#sv_tgt_3').val(parsed.tgt_3 || '');
                $('#sv_pst_1').val(parsed.pst_1 || ''); $('#sv_pst_2').val(parsed.pst_2 || ''); $('#sv_pst_3').val(parsed.pst_3 || '');
                $('#sv_vt_1').val(parsed.vt_1 || '');   $('#sv_vt_2').val(parsed.vt_2 || '');   $('#sv_vt_3').val(parsed.vt_3 || '');
                $('#sv_o2_1').val(parsed.o2_1 || '');   $('#sv_o2_2').val(parsed.o2_2 || '');   $('#sv_o2_3').val(parsed.o2_3 || '');
            } catch (e) { console.log("JSON Parse Error", e); }
        }
        
        let modalEl = document.getElementById('fieldDataModal');
        let modalInst = bootstrap.Modal.getInstance(modalEl);
        if (!modalInst) { modalInst = new bootstrap.Modal(modalEl); }
        modalInst.show();
    });

    // Kaydet Butonu Tıklanması (Çift tıklama/tetikleme hatalarını önlemek için .off('click') kullanıyoruz)
    $('#btnSaveFieldData').off('click').on('click', function() {
        let btn = $(this);
        let origHtml = btn.html();
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Kaydediliyor...');

        let sampleId = $('#svSampleId').val();
        
        let dataObj = {
            sekil: $('#sv_sekil').val(), boyut_a: $('#sv_boyut_a').val(), boyut_b: $('#sv_boyut_b').val(), boyut_r: $('#sv_boyut_r').val(),
            yuk_yer: $('#sv_yuk_yer').val(), yuk_cati: $('#sv_yuk_cati').val(), cati_tipi: $('#sv_cati_tipi').val(),
            p_atm: $('#sv_p_atm').val(), alan: $('#sv_alan').val(),
            sinir_kons: $('#sv_sinir_kons').val(), madde_kons: $('#sv_madde_kons').val(),
            sinir_debi: $('#sv_sinir_debi').val(), madde_debi: $('#sv_madde_debi').val(),
            
            hiz_1: $('#sv_hiz_1').val(), hiz_2: $('#sv_hiz_2').val(), hiz_3: $('#sv_hiz_3').val(),
            nem_1: $('#sv_nem_1').val(), nem_2: $('#sv_nem_2').val(), nem_3: $('#sv_nem_3').val(),
            tb_1: $('#sv_tb_1').val(),   tb_2: $('#sv_tb_2').val(),   tb_3: $('#sv_tb_3').val(),
            tyg_1: $('#sv_tyg_1').val(), tyg_2: $('#sv_tyg_2').val(), tyg_3: $('#sv_tyg_3').val(),
            tgt_1: $('#sv_tgt_1').val(), tgt_2: $('#sv_tgt_2').val(), tgt_3: $('#sv_tgt_3').val(),
            pst_1: $('#sv_pst_1').val(), pst_2: $('#sv_pst_2').val(), pst_3: $('#sv_pst_3').val(),
            vt_1: $('#sv_vt_1').val(),   vt_2: $('#sv_vt_2').val(),   vt_3: $('#sv_vt_3').val(),
            o2_1: $('#sv_o2_1').val(),   o2_2: $('#sv_o2_2').val(),   o2_3: $('#sv_o2_3').val()
        };

        $.ajax({
            url: "/admin/reporting/save-field-data/" + sampleId, 
            type: "POST",
            data: { _token: $('meta[name="csrf-token"]').attr('content') || "{{ csrf_token() }}", field_data: JSON.stringify(dataObj) },
            success: function(res) {
                if (typeof toastr !== 'undefined') { toastr.success('Saha verileri başarıyla kaydedildi!'); } 
                else { alert('Saha verileri başarıyla kaydedildi!'); }
                
                // Kayıt başarılıysa HTML'deki data-field özelliğini hemen güncelliyoruz ki tekrar açınca veriler silinmesin!
                $(`.btn-open-field-data[data-id="${sampleId}"]`).attr('data-field', JSON.stringify(dataObj));
                
                let modalEl = document.getElementById('fieldDataModal');
                let modalInst = bootstrap.Modal.getInstance(modalEl);
                if(modalInst) { modalInst.hide(); } else { $('#fieldDataModal').modal('hide'); }
            },
            error: function() {
                if (typeof toastr !== 'undefined') toastr.error('Kayıt sırasında hata oluştu.');
                else alert('Kayıt sırasında hata oluştu.');
            },
            complete: function() { btn.prop('disabled', false).html(origHtml); }
        });
    });
});
});
</script>
@endpush