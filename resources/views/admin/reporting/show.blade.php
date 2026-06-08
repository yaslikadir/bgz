@extends('layouts.admin')
@section('title', 'Rapor İnceleme ve Detay')

@section('content')
<div class="container-fluid px-4 mt-4 mb-5">
    
    {{-- ÜST BAR VE BUTONLAR --}}
    <div class="d-flex justify-content-between align-items-center mb-4 bg-white p-3 border rounded shadow-sm">
        <div>
            <h1 class="h4 text-gray-800 fw-bold mb-1"><i class="fas fa-file-signature me-2 text-primary"></i>Rapor İnceleme Paneli</h1>
            <p class="text-muted mb-0">Teklif No: <span class="badge bg-dark fs-6">{{ $offer->offer_no }}</span></p>
        </div>
        <div>
            <a href="{{ route('admin.reporting.index') }}" class="btn btn-secondary me-2 shadow-sm fw-bold">
                <i class="fas fa-arrow-left me-1"></i> LİSTEYE DÖN
            </a>
            
            {{-- SİHİRBAZA GİDEN TEK BUTON (TEKLİF BAZLI) --}}
            <a href="{{ route('admin.reporting.create', $offer->id) }}" class="btn btn-success fw-bold shadow-sm px-4">
                <i class="fas fa-magic me-2"></i> RAPOR OLUŞTURMA SİHİRBAZI
            </a>
        </div>
    </div>

    <div class="row">
        {{-- SOL TARAFI: TEKLİF & DÖKÜMAN BİLGİLERİ --}}
        <div class="col-lg-4">
            
            {{-- NUMUNE VE MÜŞTERİ BİLGİLERİ --}}
            <div class="card shadow-sm mb-4 border-start border-4 border-primary">
                <div class="card-header bg-light py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-building me-1"></i> Teklif ve Müşteri Bilgileri</h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless table-sm mb-0">
                        <tr>
                            <td class="text-muted fw-bold" width="120">Müşteri:</td>
                            <td class="fw-bold">{{ $offer->customer->name ?? $offer->customer->company_name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-bold">Teklif No:</td>
                            <td>{{ $offer->offer_no ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-bold">Kayıt Tarihi:</td>
                            <td>{{ $offer->created_at ? $offer->created_at->format('d.m.Y H:i') : '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-bold">Toplam Numune:</td>
                            <td><span class="badge bg-dark">{{ $offer->samples->count() }} Adet</span></td>
                        </tr>
                    </table>
                </div>
            </div>

            {{-- YENİ: ANALİZ HAM DATA DÖKÜMANLARI BÖLÜMÜ --}}
            <div class="card shadow-sm mb-4 border-start border-4 border-info">
                <div class="card-header bg-light py-3">
                    <h6 class="m-0 font-weight-bold text-info-dark"><i class="fas fa-folder-open me-1"></i> Analiz Dökümanları</h6>
                </div>
                <div class="card-body text-center">
                    @if($offer->raw_data_file)
                        <p class="small text-muted mb-3 text-start">Laboratuvar analistleri tarafından sisteme yüklenen ham data ve cihaz çıktıları dosyasıdır. İnceleme için indirebilirsiniz.</p>
                        <a href="{{ asset('storage/' . $offer->raw_data_file) }}" target="_blank" class="btn btn-info text-white btn-sm w-100 fw-bold shadow-sm py-2">
                            <i class="fas fa-download me-1"></i> HAM DATA DOSYASINI İNDİR
                        </a>
                    @else
                        <i class="fas fa-file-excel fa-3x mb-2 opacity-25 text-muted"></i>
                        <p class="text-muted small mb-0 mt-2">Bu teklife ait laboratuvar tarafından yüklenmiş bir analiz belgesi bulunmamaktadır.</p>
                    @endif
                </div>
            </div>

            {{-- UYARI NOTU --}}
            <div class="alert alert-warning border-start border-4 border-warning shadow-sm">
                <div class="d-flex">
                    <div class="me-3"><i class="fas fa-exclamation-triangle fa-2x opacity-50"></i></div>
                    <div>
                        <h6 class="fw-bold mb-1">Dikkat Edilmesi Gerekenler:</h6>
                        <ul class="mb-0 small ps-3">
                            <li>Sağdaki veriler, oluşturulacak PDF raporunun <b>ana gövdesini</b> temsil eder.</li>
                            <li>"Rapor Oluşturma Sihirbazı" butonuna tıklayarak kapak, resimler ve e-imza ayarlarını yapılandırabilirsiniz.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        {{-- SAĞ TARAF: NUMUNELERE GÖRE GRUPLANMIŞ SONUÇ TABLOLARI --}}
        <div class="col-lg-8">
            @foreach($offer->samples as $sample)
            <div class="card shadow-sm mb-4 border-0">
                <div class="card-header py-3 bg-white d-flex justify-content-between align-items-center border-bottom border-success border-2">
                    <h6 class="m-0 fw-bold text-dark">
                        <i class="fas fa-vial text-success me-2"></i> Barkod: <span class="text-primary font-monospace">{{ $sample->barcode }}</span>
                    </h6>
                    <div>
                        <span class="badge {{ $sample->status == 'Tamamlandı' ? 'bg-success' : 'bg-warning text-dark' }}">
                            {{ $sample->status }}
                        </span>
                        <span class="badge bg-light text-secondary border ms-1">{{ $sample->workOrders->count() }} Parametre</span>
                    </div>
                </div>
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
                                            
                                            // JSON Çözücü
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
                                            <td class="ps-3">
                                                <div class="fw-bold text-dark">{{ $param->name ?? '-' }}</div>
                                                <div class="small text-danger fw-bold"><i class="fas fa-layer-group me-1"></i>{{ $scopeName }}</div>
                                            </td>
                                            {{-- Öncelikli olarak iş emri metoduna bakar, yoksa parametrenin kendi metodunu çeker --}}
                                            <td class="text-muted fw-bold"><small>{{ $wo->method->code ?? ($param->analysis_methods ?? 'Metot Belirtilmemiş') }}</small></td>
                                            <td class="text-center text-muted fw-bold">{{ $param->limit_min ?? '-' }} / {{ $param->limit_max ?? '-' }}</td>
                                            <td>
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
                                                @else
                                                    <span class="fw-bold text-primary">{{ $valStr }}</span> <small class="text-muted fw-bold">{{ $res->result_unit ?? '' }}</small>
                                                @endif
                                                
                                                @if(!empty($res->uncertainty)) <div class="small text-danger fw-bold mt-1">±{{ $res->uncertainty }}</div> @endif
                                            </td>
                                            <td class="text-center pe-3">
                                                <span class="badge {{ $cClass }} w-100">{{ $res->conformance ?? 'Bilgi' }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection