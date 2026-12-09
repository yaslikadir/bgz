@extends('layouts.admin')

@section('title', 'Plan Detayı')

@push('css')
<style>
    /* Ekran Görüntüsü İçin Stiller */
    .card-header-custom { background: linear-gradient(45deg, #4e73df, #224abe); color: white; }
    .info-label { font-size: 0.75rem; font-weight: 700; color: #858796; text-transform: uppercase; letter-spacing: 0.5px; }
    .info-value { font-size: 1rem; font-weight: 600; color: #3a3b45; }
    
    /* GEÇİCİ GÖREVLENDİRME FORMU STİLLERİ - Orijinal tasarıma uygun */
    .gecici-form {
        font-family: 'Times New Roman', Times, serif;
        font-size: 13px;
        color: #000;
        background: #fff;
        padding: 30px 40px;
        width: 100%;
        max-width: 800px;
        margin: 0 auto;
        box-sizing: border-box;
        line-height: 1.4;
    }
    .gecici-form table {
        width: 100%;
        border-collapse: collapse;
    }
    .gecici-form td, .gecici-form th {
        border: 1px solid #000;
        padding: 8px 10px;
        text-align: left;
        vertical-align: middle;
    }
    
    /* Üst Başlık Tablosu */
    .gecici-form .header-table {
        margin-bottom: 20px;
    }
    .gecici-form .header-table .logo-cell {
        width: 140px;
        text-align: center;
        vertical-align: middle;
        padding: 10px;
    }
    .gecici-form .header-table .logo-cell img {
        max-width: 120px;
        max-height: 70px;
        object-fit: contain;
    }
    .gecici-form .header-table .title-cell {
        text-align: center;
        vertical-align: middle;
        font-size: 18px;
        font-weight: bold;
        letter-spacing: 1px;
    }
    .gecici-form .header-table .doc-label {
        width: 90px;
        font-size: 12px;
        font-weight: bold;
        padding: 6px 8px;
    }
    .gecici-form .header-table .doc-value {
        width: 90px;
        font-size: 12px;
        padding: 6px 8px;
    }
    
    /* Bölüm Başlıkları - HEPSİ YEŞİL */
    .gecici-form .section-header {
        background-color: #d4edda !important;
        font-weight: bold;
        color: #155724 !important;
        font-size: 13px;
        padding: 8px 10px;
    }
    
    /* Firma/Personel Tabloları */
    .gecici-form .data-table {
        margin-bottom: 20px;
    }
    .gecici-form .data-table .label-cell {
        width: 100px;
        font-size: 12px;
        background-color: #fff;
        font-weight: bold;
    }
    .gecici-form .data-table .value-cell {
        font-size: 12px;
        padding: 8px 10px;
        text-align: left;
    }
    .gecici-form .data-table .label-orange {
        color: #d4a017 !important;
        font-weight: normal;
    }
    
    /* İSG Taahhütname Başlık - YEŞİL (diğerleriyle aynı) */
    .gecici-form .taahhut-header {
        background-color: #d4edda !important;
        color: #155724 !important;
        font-weight: bold;
        font-size: 13px;
        margin: 25px 0 15px 0;
        padding: 8px 10px;
        border: 1px solid #000;
    }
    
    /* Taahhütname Metni */
    .gecici-form .taahhut-text {
        text-align: justify;
        line-height: 1.7;
        font-size: 12px;
        margin-bottom: 20px;
        padding: 0 5px;
    }
    
    /* Tarih Satırı */
    .gecici-form .date-line {
        color: #0066cc !important;
        font-size: 13px;
        margin: 25px 0;
    }
    
    /* İmza Tablosu */
    .gecici-form .signature-table {
        margin-top: 25px;
        margin-bottom: 20px;
    }
    
    /* Alt Açıklama Metni */
    .gecici-form .bottom-text {
        text-align: justify;
        line-height: 1.6;
        font-size: 12px;
        margin: 25px 0;
    }
    
    /* İmza Kutusu */
    .gecici-form .signature-box {
        text-align: right;
        margin-top: 40px;
        padding-right: 20px;
    }
    .gecici-form .signature-line {
        display: inline-block;
        width: 180px;
        text-align: center;
        border-top: 1px solid #000;
        padding-top: 8px;
        font-size: 12px;
    }

    /* YENİ: ÖLÇÜM PLANI (PDF) STİLLERİ */
    #printableOlcumPlani {
        display: none;
        font-family: Arial, Helvetica, sans-serif;
        color: #000;
        background: #fff;
        width: 100%;
        max-width: 800px;
        margin: 0 auto;
    }
    .pdf-form {
        width: 100%;
        font-size: 11px;
    }
    .pdf-title {
        font-size: 16px;
        font-weight: bold;
        text-align: center;
        text-decoration: underline;
    }
    .pdf-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 15px;
        page-break-inside: avoid;
    }
    .pdf-table th, .pdf-table td {
        border: 1px solid #000;
        padding: 4px 6px;
        vertical-align: middle;
    }
    .pdf-label {
        background-color: #f0f0f0 !important;
        font-weight: bold;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    /* YENİ RENK: ANA BAŞLIKLAR İÇİN MAVİ (#1D5C88) */
    .pdf-section-title {
        background-color: #1D5C88 !important;
        color: #ffffff !important;
        font-weight: bold;
        text-align: left;
        font-size: 12px;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    /* YENİ RENK: İÇ TABLO BAŞLIKLARI İÇİN MAVİ (#1D5C88) */
    .pdf-table-header {
        background-color: #1D5C88 !important;
        color: #ffffff !important;
        font-weight: bold;
        text-align: center;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    /* Ekranda printableArea gizle */
    #printableArea {
        display: none;
    }

    /* ERİŞİLEBİLİRLİK WIDGET - TAMAMEN GİZLE (Çok Agresif) */
    #accessibilityWidget,
    .accessibility-widget,
    .userway,
    #userway-s,
    .ada-widget,
    [class*="accessibility"],
    [id*="accessibility"],
    [class*="userway"],
    [id*="userway"],
    [class*="Accessibility"],
    [id*="Accessibility"],
    iframe[title*="accessibility" i],
    .wc-accessibility-btn,
    #wc-accessibility-widget,
    .accessibilityButton,
    #accessibilityButton,
    div[data-acsb-widget],
    .acsb-trigger,
    #acsb-trigger,
    .acsb-widget,
    #acsb-widget,
    [data-acsb],
    .EqualWeb,
    #EqualWeb,
    .equalweb,
    #equalweb,
    [class*="equalweb"],
    [id*="equalweb"],
    [class*="EqualWeb"],
    [id*="EqualWeb"],
    .access-widget,
    #access-widget,
    [aria-label*="Accessibility"],
    [aria-label*="accessibility"],
    button[aria-label*="Accessibility"],
    div[role="button"][aria-label*="Accessibility"] {
        display: none !important;
        visibility: hidden !important;
        opacity: 0 !important;
        pointer-events: none !important;
        width: 0 !important;
        height: 0 !important;
        overflow: hidden !important;
        position: absolute !important;
        left: -9999px !important;
    }
    
    /* YAZDIRMA MODU (A4 ORTALANMIŞ) */
    @media print {
        @page {
            size: A4 portrait;
            margin: 10mm;
        }
        
        html, body {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            background: #fff !important;
            font-size: 11px !important;
        }

        /* Renklerin çıkması için zorunlu */
        * {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        
        /* Admin panel elemanlarını sıfırla ve gizle */
        .wrapper, .main-sidebar, .content-wrapper, .main-header,
        .main-footer, #sidebar, .sidebar, .navbar, nav, header, footer, aside, .screen-content, .no-print, .btn {
            display: none !important;
        }

        /* ERİŞİLEBİLİRLİK İKONLARINI PRINT MODUNDA DA GİZLE */
        #accessibilityWidget, .accessibility-widget, .userway, #userway-s, .ada-widget, [class*="accessibility"], [id*="accessibility"], [class*="userway"], [id*="userway"], [class*="Accessibility"], [id*="Accessibility"], iframe[title*="accessibility" i], .wc-accessibility-btn, #wc-accessibility-widget, .accessibilityButton, #accessibilityButton, div[data-acsb-widget], .acsb-trigger, #acsb-trigger, .acsb-widget, #acsb-widget, [data-acsb], .EqualWeb, #EqualWeb, .equalweb, #equalweb, [class*="equalweb"], [id*="equalweb"], [class*="EqualWeb"], [id*="EqualWeb"], .access-widget, #access-widget, [aria-label*="Accessibility"], [aria-label*="accessibility"], button[aria-label*="Accessibility"], div[role="button"][aria-label*="Accessibility"] {
            display: none !important; visibility: hidden !important; opacity: 0 !important; width: 0 !important; height: 0 !important; position: absolute !important; left: -9999px !important;
        }
        
        /* ESKİ VE YENİ YAZDIRMA ALANLARI YÖNETİMİ */
        body.printing-is-emri #printableArea { display: block !important; position: static !important; width: 100% !important; margin: 0 auto !important; padding: 0 !important; visibility: visible !important; }
        body.printing-is-emri #printableArea * { visibility: visible !important; }
        body.printing-is-emri #printableOlcumPlani { display: none !important; }
        
        body.printing-olcum-plani #printableOlcumPlani { display: block !important; position: static !important; width: 100% !important; margin: 0 auto !important; padding: 0 !important; visibility: visible !important; }
        body.printing-olcum-plani #printableOlcumPlani * { visibility: visible !important; }
        body.printing-olcum-plani #printableArea { display: none !important; }

        /* Eğer direk Ctrl+P yapılırsa varsayılan olarak İş Emri'ni göster (eski alışkanlıklar bozulmasın) */
        body:not(.printing-olcum-plani) #printableArea { display: block !important; position: static !important; width: 100% !important; margin: 0 auto !important; padding: 0 !important; visibility: visible !important; }
        body:not(.printing-olcum-plani) #printableArea * { visibility: visible !important; }

        /* ESKİ FORMA ÖZEL (İŞ EMRİ) STİLLER */
        .gecici-form {
            width: 100% !important; max-width: 100% !important; padding: 5mm !important; margin: 0 auto !important; line-height: 1.2 !important;
        }
        .gecici-form td, .gecici-form th { padding: 4px 6px !important; text-align: left !important; }
        .gecici-form th.text-center, .gecici-form td.text-center { text-align: center !important; }
        .gecici-form .value-cell { text-align: left !important; }
        .gecici-form .header-table, .gecici-form .data-table { margin-bottom: 10px !important; }
        .gecici-form .section-header, .gecici-form .taahhut-header { background-color: #d4edda !important; color: #155724 !important; }
        .gecici-form .taahhut-header { margin: 15px 0 5px 0 !important; }
        .gecici-form .taahhut-text { margin-bottom: 10px !important; font-size: 10.5px !important; }
        .gecici-form .date-line, .gecici-form .bottom-text, .gecici-form .signature-table { margin: 10px 0 !important; }
        .gecici-form .signature-box { margin-top: 15px !important; }
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-4 mt-4">

    {{-- ÜST BUTONLAR --}}
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <span class="text-primary">#{{ $plan->plan_code }}</span> Plan Detayı
            </h1>
            <p class="mb-0 text-muted small">Bu ekranı yazdırmak için sağdaki butonu kullanabilirsiniz.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.planning.index') }}" class="btn btn-secondary shadow-sm">
                <i class="fas fa-arrow-left me-1"></i> Geri
            </a>
            
            {{-- YAZDIRMA DROPDOWN MENÜSÜ --}}
            <div class="dropdown d-inline-block">
                <button class="btn btn-info shadow-sm text-white dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-print me-1"></i> Şablon Yazdır
                </button>
                <ul class="dropdown-menu shadow border-0">
                    <li><button class="dropdown-item fw-bold text-dark py-2" onclick="printDocument('is-emri')"><i class="fas fa-file-contract text-info me-2"></i>İş Emri (Geçici Görev.)</button></li>
                    <li><button class="dropdown-item fw-bold text-dark py-2" onclick="printDocument('olcum-plani')"><i class="fas fa-clipboard-list text-success me-2"></i>Ölçüm Planı Formu</button></li>
                </ul>
            </div>

            <a href="{{ route('admin.planning.edit', $plan->id) }}" class="btn btn-warning shadow-sm">
                <i class="fas fa-edit me-1"></i> Düzenle
            </a>
            <button type="button" class="btn btn-danger shadow-sm" data-bs-toggle="modal" data-bs-target="#deleteModal">
                <i class="fas fa-trash me-1"></i> Sil
            </button>
        </div>
    </div>

    {{-- EKRANDA GÖRÜNEN İÇERİK --}}
    <div class="screen-content">
        <div class="row">
            {{-- SOL KOLON: PLAN VE PERSONEL --}}
            <div class="col-lg-4 mb-4">
                <div class="card shadow h-100 border-left-primary">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-light">
                        <h6 class="m-0 font-weight-bold text-primary">PLANLAMA BİLGİLERİ</h6>
                        <i class="fas fa-calendar-alt text-gray-300"></i>
                    </div>
                    <div class="card-body">
                        <div class="mb-3 border-bottom pb-2">
                            <div class="info-label">Plan Kodu</div>
                            <div class="info-value text-primary">{{ $plan->plan_code }}</div>
                        </div>
                        <div class="mb-3 border-bottom pb-2">
                            <div class="info-label">Durum</div>
                            <div class="info-value">
                                @php
                                    $badgeClass = match($plan->status) {
                                        'Planlandı' => 'bg-info',
                                        'Devam Ediyor' => 'bg-warning text-dark',
                                        'Tamamlandı' => 'bg-success',
                                        'İptal' => 'bg-danger',
                                        default => 'bg-secondary'
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }}">{{ $plan->status }}</span>
                            </div>
                        </div>
                        <div class="row mb-3 border-bottom pb-2">
                            <div class="col-6">
                                <div class="info-label">Başlangıç</div>
                                <div class="info-value">{{ $plan->start_date->format('d.m.Y H:i') }}</div>
                            </div>
                            <div class="col-6">
                                <div class="info-label">Bitiş</div>
                                <div class="info-value">{{ $plan->end_date->format('d.m.Y H:i') }}</div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="info-label">Görevli Personel</div>
                            <div class="d-flex align-items-center mt-1">
                                <div class="h5 mb-0 font-weight-bold text-gray-800" style="font-size: 0.9rem;">
                                    @if($plan->users->count() > 0)
                                        {{ $plan->users->pluck('name')->join(', ') }}
                                    @else
                                        -
                                    @endif
                                </div>
                                <div class="fw-bold">{{ $plan->user->name ?? '' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ORTA KOLON: MÜŞTERİ VE TEKLİF --}}
            <div class="col-lg-4 mb-4">
                <div class="card shadow h-100 border-left-warning">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-light">
                        <h6 class="m-0 font-weight-bold text-warning">MÜŞTERİ & LOKASYON</h6>
                        <i class="fas fa-building text-gray-300"></i>
                    </div>
                    <div class="card-body">
                        <div class="mb-3 border-bottom pb-2">
                            <div class="info-label">Firma Adı</div>
                            <div class="info-value">{{ $plan->offer->customer->name ?? '-' }}</div>
                        </div>
                        <div class="mb-3 border-bottom pb-2">
                            <div class="info-label">İlgili Teklif No</div>
                            <div class="info-value">
                                <a href="{{ route('admin.offers.show', $plan->offer_id) }}" class="text-decoration-none">
                                    {{ $plan->offer->offer_no }} <i class="fas fa-external-link-alt small ms-1"></i>
                                </a>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-6">
                                <div class="info-label">Yetkili / Telefon</div>
                                <div class="info-value small">
                                    {{ $plan->offer->contact->mobile_phone ?? $plan->offer->contact->phone ?? '' }}
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="info-label">Şehir / Bölge</div>
                                <div class="info-value small">
                                    {{ $plan->offer->customer->city ?? '-' }}
                                </div>
                            </div>
                        </div>
                        <div class="alert alert-light border small text-muted mb-0">
                            <i class="fas fa-map-marker-alt me-1"></i>
                            {{ $plan->offer->customer->address ?? 'Adres girilmemiş.' }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- SAĞ KOLON: ÖZET NOTLAR --}}
            <div class="col-lg-4 mb-4">
                <div class="card shadow h-100 border-left-info">
                    <div class="card-header py-3 bg-light">
                        <h6 class="m-0 font-weight-bold text-info">AÇIKLAMA / NOTLAR</h6>
                    </div>
                    <div class="card-body">
                        <div class="bg-light p-3 rounded h-100 border">
                            <p class="mb-0 text-dark" style="font-size: 0.9rem; white-space: pre-wrap;">{{ $plan->description ?? 'Herhangi bir açıklama girilmemiş.' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ORTA BLOK: PARAMETRELER VE NUMUNELER --}}
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card shadow">
                    <div class="card-header bg-light py-2">
                        <h6 class="m-0 font-weight-bold text-secondary">ÖLÇÜLECEK PARAMETRELER</h6>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-striped table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Kaynak Adı</th>
                                    <th>Parametre Adı</th>
                                    <th>Metot</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($plan->offer->offerItems as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td class="fw-bold text-danger">{{ $item->source_name ?? '-' }}</td>
                                    <td class="fw-bold">{{ $item->parameter->name ?? 'Tanımsız' }}</td>
                                    <td class="small">{{ $item->parameter->analysis_methods ?? '-' }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center text-muted">Parametre yok.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card shadow">
                    <div class="card-header bg-light py-2">
                        <h6 class="m-0 font-weight-bold text-success">NUMUNE BARKODLARI</h6>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-striped table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>Barkod</th>
                                    <th>Numune Tipi</th>
                                    <th class="no-print">İşlem</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($plan->offer->samples as $sample)
                                <tr>
                                    <td class="fw-bold font-monospace">{{ $sample->barcode }}</td>
                                    <td>{{ $sample->analysis_summary }}</td>
                                    <td class="no-print">
                                        <a href="{{ route('admin.samples.print', $sample->id) }}" target="_blank" class="btn btn-xs btn-outline-dark">
                                            <i class="fas fa-print"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="3" class="text-center text-muted">Numune yok.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- ALT BLOK: CİHAZLAR --}}
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-light border-bottom">
                <h6 class="m-0 font-weight-bold text-dark">KULLANILACAK CİHAZ VE EKİPMANLAR</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                        <thead class="bg-secondary text-white">
                            <tr>
                                <th>Envanter No</th>
                                <th>Cihaz Adı</th>
                                <th>Marka / Model</th>
                                <th>Seri No</th>
                                <th>Kalibrasyon Durumu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($plan->devices as $device)
                            <tr>
                                <td class="fw-bold">{{ $device->inventory_no }}</td>
                                <td>{{ $device->name }}</td>
                                <td>{{ $device->brand }} / {{ $device->model }}</td>
                                <td>{{ $device->serial_no }}</td>
                                <td>
                                    @if($device->next_calibration_date && \Carbon\Carbon::parse($device->next_calibration_date)->isPast())
                                        <span class="text-danger fw-bold"><i class="fas fa-exclamation-triangle"></i> Süresi Dolmuş!</span>
                                    @else
                                        <span class="text-success"><i class="fas fa-check"></i> Geçerli</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-3 text-muted">Bu plana atanmış cihaz bulunmamaktadır.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- ========================================================= --}}
{{-- 1. YAZDIRILABİLİR ALAN - GEÇİCİ GÖREVLENDİRME FORMU       --}}
{{-- ========================================================= --}}
<div id="printableArea">
    <div class="gecici-form">
        
        {{-- ÜST BAŞLIK TABLOSU --}}
        <table class="header-table">
            <tr>
                <td width="20%" class="logo-cell" rowspan="4">
                    @php 
                        $logo = \App\Models\Setting::get('site_logo'); 
                    @endphp
                    @if($logo)
                        <img src="{{ asset($logo) }}" alt="Logo" onerror="this.onerror=null; this.src='{{ asset('storage/' . $logo) }}';">
                    @else
                        <h2 style="margin:0;">LİMS<br>SİSTEMİ</h2>
                    @endif
                </td>
                <td class="title-cell" rowspan="4">
                    GEÇİCİ GÖREVLENDİRME FORMU
                </td>
                <td class="doc-label">Doküman No</td>
                <td class="doc-value">FR-03-22</td>
            </tr>
            <tr>
                <td class="doc-label">Yayın Tarihi</td>
                <td class="doc-value">18.02.2026</td>
            </tr>
            <tr>
                <td class="doc-label">Rev.No/Tarihi</td>
                <td class="doc-value">-</td>
            </tr>
            <tr>
                <td class="doc-label">Sayfa No</td>
                <td class="doc-value">1/1</td>
            </tr>
        </table>

        {{-- FİRMA BİLGİLERİ --}}
        <table class="data-table">
            <tr>
                <td colspan="4" class="section-header">Firma Bilgileri</td>
            </tr>
            <tr>
                <td width="15%" class="label-cell">Teklif No</td>
                <td width="35%" class="value-cell">{{ $plan->offer->offer_no }}</td>
                <td width="15%" class="label-orange label-cell">Danışman</td>
                <td width="35%" class="value-cell">{{ $plan->offer->contact->full_name ?? '' }}</td>
            </tr>
            <tr>
                <td class="label-cell">Firma Adı</td>
                <td class="value-cell">{{ $plan->offer->customer->name }}</td>
                <td class="label-orange label-cell">Danışman Yet.</td>
                <td class="value-cell">{{ $plan->offer->contact->title ?? '' }}</td>
            </tr>
            <tr>
                <td class="label-cell">Firma Tel.</td>
                <td class="value-cell">{{ $plan->offer->customer->phone1 ?? '' }}</td>
                <td class="label-orange label-cell">Danışman Yet. Tel.</td>
                <td class="value-cell">{{ $plan->offer->contact->mobile_phone ?? $plan->offer->contact->phone ?? '' }}</td>
            </tr>
            <tr>
                <td class="label-cell">Firma Maili</td>
                <td class="value-cell">{{ $plan->offer->customer->email ?? '' }}</td>
                <td colspan="2" style="background-color: #fff;"></td>
            </tr>
            <tr>
                <td class="label-cell">Firma Adresi</td>
                <td class="value-cell" colspan="3">{{ $plan->offer->customer->address1 ?? '-' }} {{ $plan->offer->customer->address2 ?? '-' }} {{ $plan->offer->customer->district ?? '' }} {{ $plan->offer->customer->city ?? '' }}</td>
            </tr>
        </table>

        {{-- GEÇİCİ GÖREVLENDİRİLEN PERSONELİN --}}
        <table class="data-table">
            <tr>
                <td colspan="4" class="section-header">Geçici Görevi Veren Personelin</td>
            </tr>
            <tr>
                <td class="label-cell">Tarih</td>
                <td class="value-cell">{{ $plan->start_date->format('d.m.Y H:i') }} - {{ $plan->end_date->format('d.m.Y H:i') }}</td>
                <td width="15%" class="label-cell">Ölçüm Kapsamı</td>
                <td width="15%" class="value-cell">{{ $plan->offer->scopeType->name ?? 'Genel' }}</td>
            </tr>
            <tr>
                <td class="label-cell">Sorumlular</td>
                <td colspan="3" class="value-cell">
                    @if($plan->users && $plan->users->count() > 0)
                        {{ $plan->users->pluck('name')->join(', ') }}
                    @else
                        -
                    @endif
                </td>
            </tr>
            <tr>
                <td class="label-cell">Açıklama</td>
                <td class="value-cell" colspan="3" style="min-height: 40px; height: 40px;">{{ $plan->description ?? '' }}</td>
            </tr>
        </table>

        {{-- KULLANILACAK CİHAZ VE EKİPMANLAR - YEŞİL BAŞLIK --}}
        <table class="data-table">
            <tr>
                <td colspan="4" class="section-header">Kullanılacak Cihaz ve Ekipmanlar</td>
            </tr>
            @if($plan->devices && $plan->devices->count() > 0)
                <tr style="background-color: #f8f9fa; font-weight: bold;">
                    <td width="20%" class="text-center">Envanter No</td>
                    <td width="35%">Cihaz Adı</td>
                    <td width="25%">Marka / Model</td>
                    <td width="20%" class="text-center">Seri No</td>
                </tr>
                @foreach($plan->devices as $device)
                <tr>
                    <td class="text-center value-cell fw-bold">{{ $device->inventory_no }}</td>
                    <td class="value-cell">{{ $device->name }}</td>
                    <td class="value-cell">{{ $device->brand }} / {{ $device->model }}</td>
                    <td class="text-center value-cell">{{ $device->serial_no }}</td>
                </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="4" class="text-center value-cell text-muted">Bu plana atanmış cihaz bulunmamaktadır.</td>
                </tr>
            @endif
        </table>

        {{-- İSG VE KKD ZİMMETLERİ TAAHHÜTNAME - YEŞİL BAŞLIK --}}
        <div class="taahhut-header">İSG ve KKD Zimmetleri Taahhütname</div>
        
        <div class="taahhut-text">
            Yukarıda belirtilen tarihler arasında yapılan geçici görevlendirmeyi bilgim dahilinde kabul ediyorum.
            Geçici görevlendirildiğim çalışma alanı ve/veya trafikte ,yerel mevzuat hükümleri, kendi firmamın ve alanına
            gittiğim firmanın tarafıma sözlü veya yazılı olarak tebliğ ettiği İş Sağlığı ve Güvenliği kurallarına uyacağımı
            kabul ve taahhüt ediyorum.Yapacağım iş ile ilgili tehlikelere bağlı olan risklerden korunmam için tarafıma
            KKD(Kişisel Koruyucu Donanım ) Zimmet tutanağıyla verilen kişisel koruyucu donanımları yanıma
            aldığımı,6331 sayılı İş Sağlığı ve Güvenliği Kanunun 19.maddesinde belirtildiği üzere bana verilen KKD'leri işim
            süresince doğru kullanacağımı, bakımını yapıp koruyacağımı ve İş Sağlığı ve Güvenliği mevzuatının kural ve
            talimatlarına uyacağımı taahhüt ederim.
        </div>

        <div class="date-line">....../....../202...</div>

        {{-- GEÇİCİ GÖREVİ VEREN YETKİLİNİN - YEŞİL BAŞLIK --}}
        <table class="signature-table data-table">
            <tr>
                <td colspan="2" class="section-header">Geçici Görevi Veren Yetkilinin</td>
            </tr>
            <tr>
                <td width="30%" class="label-cell">Adı Soyadı</td>
                <td class="value-cell">{{ auth()->user()->name }}</td>
            </tr>
            <tr>
                <td class="label-cell">Görevi</td>
                <td class="value-cell">{{ auth()->user()->title ?? 'Yönetici' }}</td>
            </tr>
        </table>

        {{-- ALT AÇIKLAMA --}}
        <p class="bottom-text">
            Yukarıda kimlik bilgileri verilen personelimiz belirtilen tarihler arasında belirtilen yerde geçici olarak
            görevlendirilmiştir. Sigorta girişi şirketimiz bünyesindedir.
        </p>

        {{-- İMZA VE KAŞE ALANI --}}
        <div class="signature-box">
            <div class="signature-line">İmza / Kaşe</div>
        </div>

    </div>
</div>

{{-- ========================================================= --}}
{{-- 2. YAZDIRILABİLİR ALAN - YENİ ÖLÇÜM PLANI ŞABLONU (PDF)   --}}
{{-- ========================================================= --}}
<div id="printableOlcumPlani">
    <div class="pdf-form">
        
        {{-- YENİ DÜZENLEME: LOGO VE BAŞLIK YAN YANA --}}
        <table style="width: 100%; margin-bottom: 20px; border-collapse: collapse; border: none;">
            <tr>
                <td width="25%" style="vertical-align: middle; text-align: left; border: none;">
                    @php 
                        $logo = \App\Models\Setting::get('site_logo'); 
                    @endphp
                    @if($logo)
                        <img src="{{ asset($logo) }}" alt="Logo" style="max-width: 140px; max-height: 80px; object-fit: contain;" onerror="this.onerror=null; this.src='{{ asset('storage/' . $logo) }}';">
                    @else
                        <h2 style="margin:0; font-size: 18px;">LİMS</h2>
                    @endif
                </td>
                <td width="50%" style="vertical-align: middle; text-align: center; border: none;">
                    <div class="pdf-title" style="margin-bottom: 0;">Numune Alma ve Ölçüm Planlama Formu</div>
                </td>
                <td width="25%" style="border: none;">
                    {{-- Ortalamanın düzgün olması için boş sağ kolon --}}
                </td>
            </tr>
        </table>

        {{-- 1. Firma Bilgileri --}}
        <table class="pdf-table">
            <tr>
                <td colspan="4" class="pdf-section-title">Firma Bilgileri</td>
            </tr>
            <tr>
                <td class="pdf-label" width="15%">Teklif No</td>
                <td width="35%">{{ $plan->offer->offer_no }}</td>
                <td class="pdf-label" width="15%">Danışman</td>
                <td width="35%">{{ $plan->offer->consultant_name ?? '-' }}</td>
            </tr>
            <tr>
                <td class="pdf-label">Firma Adı</td>
                <td>{{ $plan->offer->customer->name ?? '-' }}</td>
                <td class="pdf-label">Danışman Yet.</td>
                <td>{{ $plan->offer->contact->title ?? '-' }}</td>
            </tr>
            <tr>
                <td class="pdf-label">Firma Tel.</td>
                <td>{{ $plan->offer->customer->phone1 ?? '-' }}</td>
                <td class="pdf-label">Danışman Yet. Tel.</td>
                <td>{{ $plan->offer->consultant_1_contact ?? '-' }}</td>
            </tr>
            <tr>
                <td class="pdf-label">Firma Yetkili</td>
                <td>{{ $plan->offer->contact->full_name ?? '-' }}</td>
                <td colspan="2" style="border:none;"></td>
            </tr>
            <tr>
                <td class="pdf-label">Firma Adresi</td>
                <td colspan="3">{{ $plan->offer->customer->address1 ?? '-' }} {{ $plan->offer->customer->city ?? '' }}</td>
            </tr>
        </table>

        {{-- 2. Numune Alma ve Ölçüm Bilgileri --}}
        <table class="pdf-table">
            <tr>
                <td colspan="4" class="pdf-section-title">Numune Alma ve Ölçüm Bilgileri</td>
            </tr>
            <tr>
                <td class="pdf-label" width="15%">Tarih</td>
                <td width="35%">{{ $plan->start_date->format('d.m.Y H:i') }} - {{ $plan->end_date->format('d.m.Y H:i') }}</td>
                <td class="pdf-label" width="15%">Ölçüm Kapsamı</td>
                <td width="35%">{{ $plan->offer->scopeType->name ?? 'Genel' }}</td>
            </tr>
            <tr>
                <td class="pdf-label">Sorumlular</td>
                <td colspan="3">{{ $plan->users->pluck('name')->join(', ') ?: '-' }}</td>
            </tr>
        </table>

        {{-- 3. Numune Alma ve Ölçüm Parametreleri --}}
        <div style="font-weight: bold; margin-bottom: 5px;">Numune Alma ve Ölçüm Parametreleri</div>
        <table class="pdf-table">
            <tr>
                <td class="pdf-table-header">Kaynak Adı</td>
                <td class="pdf-table-header">Parametre</td>
                <td class="pdf-table-header">Metot</td>
                <td class="pdf-table-header">Adet</td>
            </tr>
            @forelse($plan->offer->offerItems as $item)
            <tr>
                <td class="text-center fw-bold">{{ $item->source_name ?? '-' }}</td>
                <td>{{ $item->parameter->name ?? 'Tanımsız' }}</td>
                <td>{{ $item->parameter->analysis_methods ?? '-' }}</td>
                <td class="text-center">{{ $item->quantity ?? 1 }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">Kayıtlı parametre bulunamadı.</td>
            </tr>
            @endforelse
        </table>

        {{-- 4. Kullanılacak Ekipman Bilgileri --}}
        <div style="font-weight: bold; margin-bottom: 5px;">Kullanılacak Ekipman Bilgileri</div>
        <table class="pdf-table">
            <tr>
                <td class="pdf-table-header">Cihaz Adı</td>
                <td class="pdf-table-header">Marka</td>
                <td class="pdf-table-header">Model</td>
                <td class="pdf-table-header">Seri No</td>
            </tr>
            @forelse($plan->devices as $device)
            <tr>
                <td>{{ $device->name }} ({{ $device->inventory_no }})</td>
                <td class="text-center">{{ $device->brand ?? '-' }}</td>
                <td class="text-center">{{ $device->model ?? '-' }}</td>
                <td class="text-center">{{ $device->serial_no ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">Kayıtlı ekipman bulunamadı.</td>
            </tr>
            @endforelse
        </table>

        {{-- 5. Kullanılacak Numune Bilgileri --}}
        <div style="font-weight: bold; margin-bottom: 5px;">Kullanılacak Numune Bilgileri</div>
        <table class="pdf-table">
            <tr>
                <td class="pdf-table-header" width="30%">Numune Tipi</td>
                <td class="pdf-table-header" width="20%">Barkod</td>
                <td class="pdf-table-header" width="30%">Numune Tipi</td>
                <td class="pdf-table-header" width="20%">Barkod</td>
            </tr>
            @php 
                $samples = $plan->offer->samples; 
                $sampleChunks = $samples->chunk(2);
            @endphp
            @forelse($sampleChunks as $chunk)
                <tr>
                    @foreach($chunk as $sample)
                        <td>{{ Str::limit($sample->analysis_summary, 45) }}</td>
                        <td class="text-center fw-bold">{{ $sample->barcode }}</td>
                    @endforeach
                    @if($chunk->count() == 1)
                        <td></td><td></td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Kayıtlı numune barkodu bulunamadı.</td>
                </tr>
            @endforelse
        </table>

        <div style="page-break-after: always;"></div>
        
        {{-- Sayfa 2 Başlığı --}}
        <div class="pdf-title" style="margin-top: 20px;">Numune Alma ve Ölçüm Planlama Formu</div>

        {{-- 6. Ortam Şartları --}}
        <div style="font-weight: bold; margin-bottom: 5px;">Ortam Şartları</div>
        <table class="pdf-table">
            <tr>
                <td class="pdf-table-header">Tarih</td>
                <td class="pdf-table-header">Hava Durumu</td>
                <td class="pdf-table-header">Sıcaklık</td>
                <td class="pdf-table-header">Nem</td>
                <td class="pdf-table-header">Basınç</td>
                <td class="pdf-table-header">Rüzgâr Hızı</td>
                <td class="pdf-table-header">Değerlendirme</td>
            </tr>
            <tr><td style="height: 25px;"></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
            <tr><td style="height: 25px;"></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
            <tr><td style="height: 25px;"></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
        </table>

        {{-- 7. Sözleşmeden Sapma --}}
        <div style="font-weight: bold; margin-bottom: 5px;">Sözleşmeden Sapma / Uygunluk Değerlendirmesi</div>
        <table class="pdf-table">
            <tr><td style="height: 50px;"></td></tr>
        </table>

        {{-- 8. Planlama Notları --}}
        <div style="font-weight: bold; margin-bottom: 5px;">Planlama Notları</div>
        <table class="pdf-table">
            <tr><td style="height: 50px; vertical-align: top;">{{ $plan->description ?? '' }}</td></tr>
        </table>

        {{-- 9. İmzalar --}}
        <div style="font-weight: bold; margin-bottom: 5px;">İmzalar</div>
        <table class="pdf-table text-center" style="margin-bottom: 25px;">
            <tr>
                <td colspan="4" class="text-start" style="border-bottom:none; padding:10px;">
                    Cihazları Teslim Alan Laboratuvar Müdürü, Yukarıda Belirtilen cihazları eksiksiz ve çalışır olarak teslim almıştır.
                </td>
            </tr>
            <tr>
                <td width="25%" class="pdf-label" style="border-top:none; border-bottom:none;">Cihazları Teslim Alan</td>
                <td width="25%" style="border-top:none; border-bottom:none; font-weight:bold;">{{ $plan->users->first()->name ?? '-' }}</td>
                <td width="25%" class="pdf-label" style="border-top:none; border-bottom:none;">Cihazları Teslim Eden</td>
                <td width="25%" style="border-top:none; border-bottom:none; font-weight:bold;">{{ auth()->user()->name }}</td>
            </tr>
            <tr>
                <td style="border-top:none; height: 50px;">İmza</td>
                <td style="border-top:none;"></td>
                <td style="border-top:none;">İmza</td>
                <td style="border-top:none;"></td>
            </tr>
        </table>

        <table class="pdf-table text-center">
            <tr>
                <td colspan="4" class="text-start" style="border-bottom:none; padding:10px;">
                    Planı Teslim Alan Deney Sorumlusu, Yukarıda belirtilen cihazları eksiksiz ve çalışır olarak teslim almıştır.
                </td>
            </tr>
            <tr>
                <td width="25%" class="pdf-label" style="border-top:none; border-bottom:none;">Planı Hazırlayan</td>
                <td width="25%" style="border-top:none; border-bottom:none; font-weight:bold;">{{ auth()->user()->name }}</td>
                <td width="25%" class="pdf-label" style="border-top:none; border-bottom:none;">Planı Teslim Alan</td>
                <td width="25%" style="border-top:none; border-bottom:none; font-weight:bold;">{{ $plan->users->first()->name ?? '-' }}</td>
            </tr>
            <tr>
                <td style="border-top:none; height: 50px;">İmza</td>
                <td style="border-top:none;"></td>
                <td style="border-top:none;">İmza</td>
                <td style="border-top:none;"></td>
            </tr>
        </table>

    </div>
</div>

{{-- SİLME MODALI --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Planı Sil</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <p>Bu planı silmek istediğinize emin misiniz?</p>
                <small class="text-danger">Bu işlem geri alınamaz.</small>
            </div>
            <div class="modal-footer justify-content-center">
                <form action="{{ route('admin.planning.destroy', $plan->id) }}" method="POST">
                    @csrf 
                    @method('DELETE')
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                    <button type="submit" class="btn btn-danger">Sil</button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function printDocument(docType) {
        document.body.classList.remove('printing-is-emri', 'printing-olcum-plani');
        document.body.classList.add('printing-' + docType);
        
        // Iframe içindeysek odağı iframe'e alıp yazdırıyoruz
        window.focus();
        window.print();
        
        setTimeout(function() {
            document.body.classList.remove('printing-is-emri', 'printing-olcum-plani');
        }, 1000);
    }

    document.addEventListener("DOMContentLoaded", function() {
        const urlParams = new URLSearchParams(window.location.search);
        const printParam = urlParams.get('print');
        
        if (printParam) {
            // Eğer iframe içinde açıldıysa DOM'un hazır olması için ufak bir bekleme
            setTimeout(function() {
                printDocument(printParam);
            }, 500); 
        }
    });
</script>
@endpush
