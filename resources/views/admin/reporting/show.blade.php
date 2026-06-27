@extends('layouts.admin')
@section('title', 'Rapor İnceleme ve Detay')

{{-- VOC TOPLU RAPOR KONTROLÜ --}}
    @php
        $hasVoc = false;
        $vocSamples = [];
        foreach($offer->samples as $samp) {
            foreach($samp->workOrders as $wo) {
                $sName = $wo->parameter->scopeType->name ?? '';
                $pName = $wo->parameter->name ?? '';
                if($sName === 'Emisyon' && str_contains(strtolower($pName), 'voc')) {
                    $hasVoc = true;
                    $vocSamples[] = $samp;
                    break;
                }
            }
        }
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
            <div class="input-group" style="width: 250px;">
                <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                <input type="text" id="barcodeSearchInput" class="form-control border-start-0" placeholder="Barkod Ara...">
            </div>
            
            @if($hasVoc)
                <button class="btn btn-warning fw-bold shadow-sm text-dark" data-bs-toggle="modal" data-bs-target="#bulkVocModal">
                    <i class="fas fa-layer-group me-1"></i> Toplu VOC Raporu
                </button>
            @endif

            {{-- YENİ: SİHİRBAZ BUTONU EN ÜSTE TAŞINDI (Teklif ID'si ile gider) --}}
            <a href="{{ route('admin.reporting.create', $offer->id) }}" class="btn btn-dark fw-bold shadow-sm">
                <i class="fas fa-magic text-warning me-1"></i> Teklif Sihirbazı
            </a>

            <a href="{{ route('admin.reporting.index') }}" class="btn btn-secondary fw-bold shadow-sm">
                <i class="fas fa-arrow-left me-1"></i> Listeye Dön
            </a>
            <button class="btn btn-success fw-bold shadow-sm" id="btnCompleteReporting" data-id="{{ $offer->id }}">
                <i class="fas fa-check-circle me-1"></i> Raporlamayı Tamamla
            </button>
        </div>
    </div>
    
    {{-- TOPLU İŞLEMLER VE SEÇİM ÇUBUĞU --}}
    <div class="card shadow-sm mb-4 border-0 bg-light border-start border-4 border-success">
        <div class="card-body py-2 d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <div class="form-check ms-2">
                    <input class="form-check-input" type="checkbox" id="selectAllSamples" style="transform: scale(1.2); cursor:pointer;">
                    <label class="form-check-input-label fw-bold text-dark small ms-1" for="selectAllSamples" style="cursor:pointer;">Tümünü Seç</label>
                </div>
                <span class="text-muted small">| Seçilen Numune Sayısı: <span id="selectedCountBadge" class="badge bg-primary">0</span></span>
            </div>
            <div>
                <form action="{{ route('admin.reporting.bulk-preview-draft') }}" method="POST" target="_blank" id="bulkReportForm">
                    @csrf
                    <div id="bulkHiddenInputsContainer"></div>
                    <button type="submit" class="btn btn-success btn-sm fw-bold shadow-sm px-3" id="btnBulkDraftReport" disabled>
                        <i class="fas fa-file-pdf me-1"></i> SEÇİLENLERİ TASLAK RAPOR YAP
                    </button>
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
            @foreach($offer->samples as $sample)
            <div class="card shadow-sm mb-4 border-0 sample-card-item" data-barcode="{{ $sample->barcode }}">
                <div class="card-header py-3 bg-white d-flex justify-content-between align-items-center border-bottom border-success border-2">
                    <div class="d-flex align-items-center gap-3">
                        <input type="checkbox" class="form-check-input sample-select-checkbox" value="{{ $sample->id }}" style="transform: scale(1.3); cursor:pointer;">
                        
                        <h6 class="m-0 fw-bold text-dark">
                            <i class="fas fa-vial text-success me-2"></i> Barkod: <span class="text-primary font-monospace fs-5">{{ $sample->barcode }}</span>
                        </h6>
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
                        
                        {{-- YENİ: MANUEL DURUM GÜNCELLEME MENÜSÜ (Sihirbazın Yerine) --}}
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
                
                {{-- PARAMETRE TABLO GÖVDESİ --}}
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
                                            
                                            $valStr = $res->result_value ?? '';
                                            $isJson = is_string($valStr) && is_array(json_decode($valStr, true)) && (json_last_error() == JSON_ERROR_NONE);
                                            if($isJson) { $decoded = json_decode($valStr, true); }
                                            
                                            $cClass = 'bg-secondary';
                                            if(isset($res->conformance)) {
                                                if($res->conformance == 'Uygun') $cClass = 'bg-success';
                                                if($res->conformance == 'Uygun Değil') $cClass = 'bg-danger';
                                            }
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
                                                    @if(str_contains(strtolower($paramName), 'voc'))
                                                    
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
                                                        
                                                    @elseif(str_contains(strtolower($paramName), 'toz'))
                                                        <div class="d-flex flex-column gap-2">
                                                            <div class="fw-bold text-primary">{{ $valStr }}</div>
                                                            <div>
                                                                <button class="btn btn-xs btn-info fw-bold text-white px-3 shadow-sm" type="button" data-bs-toggle="collapse" data-bs-target="#collapse_emisyon_{{ $wo->id }}" aria-expanded="false">
                                                                    <i class="fas fa-industry me-1"></i> Toz Emisyon Şablonunu Aç
                                                                </button>
                                                            </div>
                                                        </div>
                                                    @elseif(str_contains(strtolower($paramName), 'yanma'))
                                                        <div class="d-flex flex-column gap-2">
                                                            <div class="fw-bold text-primary">Gaz Verileri Kayıtlı</div>
                                                            <div>
                                                                <button class="btn btn-xs btn-warning fw-bold text-dark px-3 shadow-sm" type="button" data-bs-toggle="collapse" data-bs-target="#collapse_emisyon_{{ $wo->id }}" aria-expanded="false">
                                                                    <i class="fas fa-fire me-1"></i> Yanma Gazları Şablonunu Aç
                                                                </button>
                                                            </div>
                                                        </div>
                                                    @elseif(str_contains(strtolower($paramName), 'metal'))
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
                                                    @if(str_contains(strtolower($paramName), 'voc'))
                                                        @include('admin.reporting.templates.emisyon._voc', ['sample' => $sample, 'vocData' => $sample->emission_voc_data ?? null])
                                                    @elseif(str_contains(strtolower($paramName), 'toz'))
                                                        @include('admin.reporting.templates.emisyon._toz', ['sample' => $sample])
                                                    @elseif(str_contains(strtolower($paramName), 'yanma'))
                                                        @include('admin.reporting.templates.emisyon._yanma_gazlari', ['sample' => $sample])
                                                    @elseif(str_contains(strtolower($paramName), 'metal'))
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
            </div>
            @endforeach
            
            <div class="card shadow-sm border-0 bg-white p-3 text-end rounded shadow-sm">
                <button type="button" class="btn btn-primary btn-lg fw-bold px-5" id="btnCompleteOfferReporting">
                    <i class="fas fa-check-double me-2"></i> TÜM BARKODLAR BİTTİ (RAPORLAMAYI TAMAMLA)
                </button>
            </div>
        </div>
    </div>

    {{-- VOC ÇIKTI MODALI --}}
    <div class="modal fade" id="vocReportModal" data-current-id="" data-current-barcode="" tabindex="-1" aria-labelledby="vocReportModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="vocReportModalLabel"><i class="fas fa-file-invoice me-2"></i>VOC Kişisel Maruziyet Ölçüm Tablosu</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    
                    <div id="vocAlertMessage" class="alert alert-success py-2 small d-none shadow-sm mb-3">
                        <i class="fas fa-cloud-download-alt me-1"></i> Bu numuneye ait **sunucuda kayıtlı veriler başarıyla yüklendi**. Sıfırlamak için aşağıdaki butona basabilirsiniz.
                    </div>

                    <div class="row mb-4 bg-light p-3 rounded border">
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-muted small">Çalışan Adı Soyadı / TC</label>
                            <input type="text" id="vocInputName" class="form-control" placeholder="Örn: AD Soyad 12345678910">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-muted small">Çalışılan Bölüm / Yapılan İş</label>
                            <input type="text" id="vocInputDepartment" class="form-control" placeholder="Örn: Heat Pump Yıkama Üst Kat">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-muted small">Maruziyet Süresi (dk)</label>
                            <input type="number" id="vocInputDuration" class="form-control" placeholder="Örn: 420">
                        </div>
                        <div class="col-12 mt-2 text-muted small">
                            <i class="fas fa-info-circle me-1"></i> <strong>İpucu:</strong> Tablodaki gri/beyaz tüm boş hücrelere (Sıcaklık, Basınç, CAS No vb.) tıklayarak doğrudan klavyeden değişiklik yapabilirsiniz.
                        </div>
                    </div>

                    <div class="table-responsive" id="vocTableExportArea">
                        <h6 class="fw-bold mb-3">Tablo 17. Havada UOB Tayini Kişisel Maruziyet Ölçüm Sonuçları</h6>
                        <table class="table table-bordered border-dark text-center align-middle" id="vocExportTable" style="font-size: 9pt; font-family: Arial, Helvetica, sans-serif;">
                            <thead class="table-light align-middle" style="font-size: 9pt;">
                                <tr>
                                    <th rowspan="2">Cas No.</th>
                                    <th rowspan="2">Numune<br>Alma Tarihi</th>
                                    <th rowspan="2">Çalışanın Adı-Soyadı/<br>Unvanı/ T.C Kimlik No</th>
                                    <th rowspan="2">Çalışılan Bölüm/<br>Yapılan İş</th>
                                    <th rowspan="2">Maruziyet<br>Süresi (dk)</th>
                                    <th rowspan="2">Parametre Adı</th>
                                    <th rowspan="2">Tespit Edilen<br>Konsantrasyon<br>TWA</th>
                                    <th rowspan="2" style="white-space: nowrap;">Ölçüm<br>belirsizliği</th>
                                    <th colspan="2">Sınır Değer</th>
                                    <th colspan="3">Çevre Koşulları</th>
                                </tr>
                                <tr>
                                    <th>TWA/<br>mg/m³</th>
                                    <th>Notasyon<br>Açıklama</th>
                                    <th>Sıcaklık<br>(°C)</th>
                                    <th>Basınç<br>(mmbar)</th>
                                    <th>Nem<br>(% RH)</th>
                                </tr>
                            </thead>
                            <tbody id="vocTableBody">
                            </tbody>
                        </table>
                    </div>

                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary shadow-sm fw-bold" data-bs-dismiss="modal">Kapat</button>
                    <button type="button" class="btn btn-warning text-dark shadow-sm fw-bold" id="btnResetVocData"><i class="fas fa-undo me-1"></i> Sıfırla (Sunucudan Sil)</button>
                    <button type="button" class="btn btn-success shadow-sm fw-bold" id="btnSaveVocData"><i class="fas fa-cloud-upload-alt me-1"></i> Değişiklikleri Kaydet</button>
                    <button type="button" class="btn btn-dark shadow-sm fw-bold" id="btnCopyVocTable"><i class="fas fa-copy me-1"></i> Kopyala (Excel/Word)</button>
                    <button type="button" class="btn btn-danger shadow-sm fw-bold" id="btnDownloadVocPdf"><i class="fas fa-file-pdf me-1"></i> PDF İndir</button>
                </div>
            </div>
        </div>
    </div>
    
    @if($hasVoc)
    <div class="modal fade" id="bulkVocModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-xl" style="max-width: 1200px;">
            <div class="modal-content border-0 shadow-lg" style="height: 90vh;">
                <div class="modal-header bg-warning text-dark py-3">
                    <h5 class="modal-title fw-bold"><i class="fas fa-file-excel me-2"></i> Toplu VOC Emisyon Çıktısı (Excel Rapor Formatı)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 bg-light" id="bulk_voc_export_area">
                    
                    @foreach($vocSamples as $vSamp)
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

                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-secondary fw-bold" data-bs-dismiss="modal">Kapat</button>
                    <button type="button" class="btn btn-dark fw-bold btn-copy-voc" data-target="#bulk_voc_export_area">
                        <i class="fas fa-copy me-1"></i> Tüm Tabloyu Rapor İçin Kopyala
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

    $('#barcodeSearchInput').on('input', function() {
        let value = $(this).val().trim().toLowerCase();
        
        $('.sample-card-item').each(function() {
            let cardBarcode = $(this).data('barcode').toString().toLowerCase();
            if (cardBarcode.indexOf(value) > -1) {
                $(this).fadeIn('fast');
            } else {
                $(this).fadeOut('fast');
            }
        });
    });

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
        let totalCheckboxes = $('.sample-select-checkbox').length;
        let totalChecked = $('.sample-select-checkbox:checked').length;
        $('#selectAllSamples').prop('checked', totalCheckboxes === totalChecked);
    });

    $('#selectAllSamples').on('change', function() {
        let isChecked = $(this).is(':checked');
        $('.sample-select-checkbox').each(function() {
            if ($(this).closest('.sample-card-item').is(':visible')) {
                $(this).prop('checked', isChecked);
            }
        });
        updateBulkActionState();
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

    // YENİ: MANUEL DURUM GÜNCELLEME İŞLEMİ (AJAX)
    $('.status-change-btn').on('click', function(e) {
        e.preventDefault();
        let sampleId = $(this).data('id');
        let newStatus = $(this).data('status');
        
        $.ajax({
            // Not: Senin sistemde bu route'un adının "admin.samples.update-status" olduğunu varsayıyorum.
            // Eğer farklıysa, aşağıdaki url'i kendine göre uyarla.
            url: "/admin/samples/" + sampleId + "/update-status", 
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                status: newStatus
            },
            success: function(res) {
                if(res.status === 'success') {
                    toastr.success('Durum ' + newStatus + ' olarak güncellendi.');
                    let badge = $('#badge_status_' + sampleId);
                    badge.find('.status-text').text(newStatus);
                    
                    if(newStatus === 'Tamamlandı') {
                        badge.removeClass('bg-warning bg-info text-dark border-info').addClass('bg-success text-white');
                        badge.find('i').removeClass('fa-spinner fa-spin').addClass('fa-check-double');
                    } else if(newStatus === 'Raporlandı') {
                        badge.removeClass('bg-warning bg-info text-dark border-info').addClass('bg-primary text-white');
                        badge.find('i').removeClass('fa-spinner fa-spin').addClass('fa-file-pdf');
                    } else {
                        badge.removeClass('bg-success bg-primary text-white').addClass('bg-warning text-dark');
                        badge.find('i').removeClass('fa-check-double fa-file-pdf').addClass('fa-clock');
                    }
                } else {
                    toastr.error('Güncelleme başarısız!');
                }
            },
            error: function() {
                toastr.error('Manuel durum güncellemesi için uygun rota bulunamadı. Lütfen Controller tarafını kontrol edin.');
            }
        });
    });

    function generateDefaultVocTable(results, date) {
        $('#vocInputName').val('');
        $('#vocInputDepartment').val('');
        $('#vocInputDuration').val('');

        let tbodyHtml = '';
        let validResults = results.filter(r => r.value !== null && r.value !== '');
        let rowCount = validResults.length;

        validResults.forEach((item, index) => {
            tbodyHtml += `<tr style="font-size: 9pt;">`;
            
            if(index === 0) {
                tbodyHtml += `<td rowspan="${rowCount}" contenteditable="true" class="bg-white">-</td>`; 
                tbodyHtml += `<td rowspan="${rowCount}">${date}</td>`; 
                tbodyHtml += `<td rowspan="${rowCount}" id="td-voc-name" contenteditable="true" class="bg-white fw-bold"></td>`; 
                tbodyHtml += `<td rowspan="${rowCount}" id="td-voc-dept" contenteditable="true" class="bg-white"></td>`; 
                tbodyHtml += `<td rowspan="${rowCount}" id="td-voc-duration" contenteditable="true" class="bg-white"></td>`; 
            }
            
            tbodyHtml += `<td class="fw-bold">${item.name || item.code}</td>`;
            tbodyHtml += `<td>${item.value}</td>`;
            tbodyHtml += `<td contenteditable="true" class="bg-white">± -</td>`; 
            tbodyHtml += `<td contenteditable="true" class="bg-white">-</td>`; 
            tbodyHtml += `<td contenteditable="true" class="bg-white">-</td>`; 
            
            if(index === 0) {
                tbodyHtml += `<td rowspan="${rowCount}" contenteditable="true" class="bg-white">17,1</td>`; 
                tbodyHtml += `<td rowspan="${rowCount}" contenteditable="true" class="bg-white">1017,8</td>`; 
                tbodyHtml += `<td rowspan="${rowCount}" contenteditable="true" class="bg-white">42,6</td>`; 
            }
            tbodyHtml += `</tr>`;
        });

        $('#vocTableBody').html(tbodyHtml);
    }

    $('.btn-open-voc-modal').on('click', function() {
        let btn = $(this);
        let sampleId = btn.attr('data-sample-id');
        let barcode = btn.attr('data-barcode');
        let results = JSON.parse(btn.attr('data-results'));
        let date = btn.attr('data-date');
        let dbSavedData = btn.attr('data-saved'); 
        
        $('#vocReportModal').attr('data-current-id', sampleId);
        $('#vocReportModal').attr('data-current-barcode', barcode);
        $('#vocReportModal').data('raw-results', results);
        $('#vocReportModal').data('raw-date', date);
        $('#vocReportModal').data('trigger-btn', btn); 

        if (dbSavedData && dbSavedData.trim() !== "") {
            let data = JSON.parse(dbSavedData);
            $('#vocInputName').val(data.name || '');
            $('#vocInputDepartment').val(data.department || '');
            $('#vocInputDuration').val(data.duration || '');
            $('#vocTableBody').html(data.tableHtml);
            $('#vocAlertMessage').removeClass('d-none');
        } else {
            generateDefaultVocTable(results, date);
            $('#vocAlertMessage').addClass('d-none');
        }
        
        var vocModal = new bootstrap.Modal(document.getElementById('vocReportModal'));
        vocModal.show();
    });

    $('#vocInputName').on('input', function() { $('#td-voc-name').text($(this).val()); });
    $('#vocInputDepartment').on('input', function() { $('#td-voc-dept').text($(this).val()); });
    $('#vocInputDuration').on('input', function() { $('#td-voc-duration').text($(this).val()); });

    $('#btnSaveVocData').on('click', function() {
        let sampleId = $('#vocReportModal').attr('data-current-id');
        if(!sampleId) return;

        let btn = $(this);
        let origText = btn.html();
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Kaydediliyor...');

        let dataToSave = {
            name: $('#vocInputName').val(),
            department: $('#vocInputDepartment').val(),
            duration: $('#vocInputDuration').val(),
            tableHtml: $('#vocTableBody').html() 
        };

        let jsonString = JSON.stringify(dataToSave);

        $.ajax({
            url: "/admin/reporting/save-voc-data/" + sampleId,
            type: "POST",
            data: { 
                _token: "{{ csrf_token() }}",
                voc_data: jsonString
            },
            success: function(res) {
                if (res.status === 'success') {
                    let triggerBtn = $('#vocReportModal').data('trigger-btn');
                    triggerBtn.attr('data-saved', jsonString);

                    $('#vocAlertMessage').removeClass('d-none');
                    btn.removeClass('btn-success').addClass('btn-primary').html('<i class="fas fa-check-double me-1"></i> Başarıyla Kaydedildi!');
                    setTimeout(() => { btn.prop('disabled', false).removeClass('btn-primary').addClass('btn-success').html(origText); }, 2000);
                } else {
                    alert(res.message);
                    btn.prop('disabled', false).html(origText);
                }
            },
            error: function() {
                alert('Sistemsel bir hata oluştu, veritabanına ulaşılamadı.');
                btn.prop('disabled', false).html(origText);
            }
        });
    });

    $('#btnResetVocData').on('click', function() {
        if (confirm('Veritabanındaki bu tabloya ait tüm veriler silinecek ve fabrika ayarlarına dönülecektir. Emin misiniz?')) {
            let sampleId = $('#vocReportModal').attr('data-current-id');
            let btn = $(this);
            let origText = btn.html();
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Siliniyor...');

            $.ajax({
                url: "/admin/reporting/save-voc-data/" + sampleId,
                type: "POST",
                data: { 
                    _token: "{{ csrf_token() }}",
                    voc_data: "" 
                },
                success: function(res) {
                    if (res.status === 'success') {
                        let triggerBtn = $('#vocReportModal').data('trigger-btn');
                        triggerBtn.attr('data-saved', ''); 

                        let results = $('#vocReportModal').data('raw-results');
                        let date = $('#vocReportModal').data('raw-date');
                        generateDefaultVocTable(results, date);
                        
                        $('#vocAlertMessage').addClass('d-none');
                        btn.prop('disabled', false).html(origText);
                    }
                }
            });
        }
    });

    $('#btnCopyVocTable').on('click', function() {
        var el = document.getElementById('vocExportTable');
        var range, sel;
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
            
            let btn = $(this);
            let origText = btn.html();
            btn.removeClass('btn-dark').addClass('btn-success').html('<i class="fas fa-check me-1"></i> Kopyalandı!');
            setTimeout(() => { btn.removeClass('btn-success').addClass('btn-dark').html(origText); }, 2000);
        }
    });

    $('#btnDownloadVocPdf').on('click', function() {
        var element = document.getElementById('vocTableExportArea');
        var opt = {
            margin:       0.5,
            filename:     'VOC_Kisisel_Maruziyet_Tablosu.pdf',
            image:        { type: 'jpeg', quality: 0.98 },
            html2canvas:  { scale: 2 },
            jsPDF:        { unit: 'in', format: 'a4', orientation: 'landscape' }
        };
        html2pdf().set(opt).from(element).save();
    });

    $(document).on('click', '.btn-copy-voc', function() {
        let btn = $(this);
        let targetId = btn.data('target');
        let el = document.querySelector(targetId + ' table'); 
        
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
            btn.removeClass('btn-light text-success').addClass('btn-dark text-white').html('<i class="fas fa-check"></i> Kopyalandı!');
            setTimeout(() => { btn.removeClass('btn-dark text-white').addClass('btn-light text-success').html(origText); }, 2000);
        }
    });

});
</script>
@endpush