@extends('layouts.admin')
@section('title', 'Saha Ekipman Hazırlık')

@push('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intro.js/7.2.0/introjs.min.css">
    <style>
        .form-control-sm { font-size: 0.8rem; padding: 0.25rem 0.4rem; font-weight: bold; }
        .eq-row-group td { vertical-align: middle; }
        
        /* YENİ: ANTI-LAG (HIZLI) CSS FİLTRELEME MOTORU */
        #equipmentTbody.fast-filter-waiting tr.status-filled { display: none !important; }
        #equipmentTbody.fast-filter-filled tr.status-waiting { display: none !important; }
    </style>
@endpush

@section('content')
<div class="container-fluid px-4 mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-balance-scale-left text-warning me-2"></i> Saha Ekipman Hazırlık (İlk Tartım)</h1>
        <div>
            <button class="btn btn-info text-white shadow-sm fw-bold me-2" id="btn-tour">
                <i class="fas fa-info-circle me-1"></i> Sayfa Rehberi
            </button>
            <a href="{{ url('admin/sample-preparations/saha-ekipman-hazirlik/rapor') }}" class="btn btn-danger text-white shadow-sm fw-bold me-2">
                <i class="fas fa-clipboard-list me-1"></i> Tartım Eksik Kayıt Raporu
            </a>
            <a href="{{ url('admin/sample-preparations/filtre-stok') }}" id="btnGoToStock" class="btn btn-primary shadow-sm fw-bold">
                <i class="fas fa-box-open me-1"></i> Filtre Stok Deposu
            </a>
        </div>
    </div>

    <div class="card shadow mb-4 border-top-warning">
        <div class="card-header py-3 bg-light d-flex justify-content-between align-items-center">
            <h6 class="m-0 fw-bold text-primary"><i class="fas fa-list me-1"></i> Emisyon Numuneleri</h6>
            
            <div class="btn-group btn-group-sm shadow-sm" role="group">
                <button type="button" class="btn btn-outline-warning text-dark active fw-bold btn-filter" data-status="Devam Eden">
                    <i class="fas fa-clock"></i> Devam Eden
                </button>
                <button type="button" class="btn btn-outline-success fw-bold btn-filter" data-status="Tamamlanan">
                    <i class="fas fa-check-double"></i> Tamamlanan
                </button>
                <button type="button" class="btn btn-outline-danger fw-bold btn-filter" data-status="Numune Yok">
                    <i class="fas fa-exclamation-triangle"></i> Numune Oluşturulmamış
                </button>
                <button type="button" class="btn btn-outline-secondary fw-bold btn-filter" data-status="">
                    Tümü
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="equipmentTable" width="100%">
                    <thead class="table-dark">
                        <tr>
                            <th>Teklif No</th>
                            <th>Kayıt Tarihi</th>
                            <th>Durum</th>
                            <th class="text-center">İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($offers as $offer)
                        <tr>
                            <td>
    {{ $offer->offer_no }}
    
    {{-- Arama motorunun göreceği ama kullanıcının görmeyeceği Filtre Numaraları --}}
    <span class="d-none">{{ $offer->searchable_filters }}</span>
</td>
                            <td>{{ $offer->created_at->format('d.m.Y') }}</td>
                            <td>
                                @if($offer->weighing_status == 'Tamamlanan')
                                    <span class="badge bg-success"><i class="fas fa-check"></i> Sonuçlar Girildi</span>
                                    <span class="d-none status-text">Tamamlanan</span>
                                @elseif($offer->weighing_status == 'Numune Yok')
                                    <span class="badge bg-danger"><i class="fas fa-exclamation-triangle"></i> Numune Oluşturulmamış</span>
                                    <span class="d-none status-text">Numune Yok</span>
                                @else
                                    <span class="badge bg-warning text-dark"><i class="fas fa-hourglass-half"></i> Bekliyor</span>
                                    <span class="d-none status-text">Devam Eden</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($offer->weighing_status == 'Numune Yok')
                                    <button class="btn btn-sm btn-secondary fw-bold shadow-sm" disabled title="Önce CRM/LIMS üzerinden Numuneleri (Barkodları) Oluşturmalısınız!">
                                        <i class="fas fa-ban me-1"></i> Filtre Atanamaz
                                    </button>
                                @else
                                    <button class="btn btn-sm btn-warning text-dark fw-bold shadow-sm btn-prepare" data-id="{{ $offer->id }}">
                                        <i class="fas fa-edit me-1"></i> Filtre Ata & Tartım
                                    </button>
                                    <button class="btn btn-sm btn-secondary fw-bold shadow-sm btn-print" data-id="{{ $offer->id }}" data-no="{{ $offer->offer_no }}">
                                        <i class="fas fa-print me-1"></i> Form Yazdır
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

@include('admin.sample_preparations.field_equipment._modal')
@endsection

@include('admin.sample_preparations.field_equipment._scripts')
