@extends('layouts.admin')
@section('title', 'Rapor İnceleme')

@section('content')
<div class="container-fluid px-4 mt-4">
    
    {{-- Üst Bar --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 text-gray-800"><i class="fas fa-search me-2 text-primary"></i>Rapor İnceleme</h1>
            <p class="text-muted mb-0">Rapor No: <b>{{ $sample->barcode }}</b></p>
        </div>
        <div>
            <a href="{{ route('admin.reporting.index') }}" class="btn btn-secondary me-2">
                <i class="fas fa-arrow-left me-1"></i> Listeye Dön
            </a>
            
            {{-- SİHİRBAZA GİDEN BUTON --}}
            <a href="{{ route('admin.reporting.create', $sample->id) }}" class="btn btn-success fw-bold shadow-sm">
                <i class="fas fa-file-pdf me-1"></i> RAPOR OLUŞTURMA SİHİRBAZI
            </a>
        </div>
    </div>

    <div class="row">
        {{-- SOL TARAFI: NUMUNE BİLGİLERİ --}}
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header bg-light py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Numune Bilgileri</h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless table-sm">
                        <tr>
                            <td class="text-muted fw-bold" width="120">Müşteri:</td>
                            <td>{{ $sample->offer->customer->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-bold">Teklif No:</td>
                            <td>{{ $sample->offer->offer_no ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-bold">Kabul Tarihi:</td>
                            <td>{{ $sample->accepted_at ? $sample->accepted_at->format('d.m.Y H:i') : '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-bold">Bitiş Tarihi:</td>
                            <td>{{ $sample->updated_at->format('d.m.Y') }}</td>
                        </tr>
                    </table>
                    
                    <hr>
                    
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <i class="fas fa-flask fa-2x text-gray-300"></i>
                        </div>
                        <div>
                            <div class="small text-gray-500">Analiz Durumu</div>
                            <span class="badge bg-success">Tüm Analizler Tamamlandı</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- SAĞ TARAF: SONUÇ TABLOSU --}}
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-primary text-white d-flex justify-content-between align-items-center">
                    <h6 class="m-0 fw-bold">Analiz Sonuçları</h6>
                    <span class="badge bg-white text-primary">{{ $sample->workOrders->count() }} Parametre</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0 align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th>Parametre</th>
                                    <th>Metot</th>
                                    <th>Sonuç</th>
                                    <th>Birim</th>
                                    <th>Limitler</th>
                                    <th class="text-center">Değerlendirme</th>
                                    <th>Analist</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($sample->workOrders as $wo)
                                <tr>
                                    <td class="fw-bold">{{ $wo->parameter->name }}</td>
                                    <td class="small text-muted">{{ $wo->method->code ?? '-' }}</td>
                                    
                                    {{-- Sonuç Değeri --}}
                                    <td class="fw-bold font-monospace text-primary">
                                        {{ $wo->result->result_value ?? '-' }}
                                    </td>
                                    
                                    <td><small>{{ $wo->result->result_unit ?? '' }}</small></td>
                                    
                                    <td class="small text-muted">
                                        {{ $wo->result->applied_limit_min }} - {{ $wo->result->applied_limit_max }}
                                    </td>
                                    
                                    <td class="text-center">
                                        @if(optional($wo->result)->conformance == 'Uygun') 
                                            <span class="badge bg-success rounded-pill px-3">UYGUN</span>
                                        @elseif(optional($wo->result)->conformance == 'Uygun Değil') 
                                            <span class="badge bg-danger rounded-pill px-3">UYGUN DEĞİL</span>
                                        @else 
                                            <span class="badge bg-secondary rounded-pill px-3">-</span> 
                                        @endif
                                    </td>
                                    
                                    <td class="small text-muted fst-italic">
                                        {{ $wo->analyst->name ?? '' }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Uyarı Notu --}}
            <div class="alert alert-warning border-left-warning shadow-sm">
                <div class="d-flex">
                    <div class="me-3"><i class="fas fa-exclamation-triangle fa-2x"></i></div>
                    <div>
                        <h6 class="fw-bold">Dikkat Edilmesi Gereken Hususlar:</h6>
                        <ul class="mb-0 small ps-3">
                            <li>Bu sayfadaki veriler, oluşturulacak PDF raporunun <b>ana gövdesini</b> oluşturacaktır.</li>
                            <li>Eğer sonuçlarda hata görüyorsanız, ilgili analiste revize talebi açmanız gerekebilir (Bu özellik v2.0'da eklenecektir).</li>
                            <li>"Rapor Oluşturma Sihirbazı" butonuna tıklayarak ek dosyaları yükleyebilir ve raporu birleştirebilirsiniz.</li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection