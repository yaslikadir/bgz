@extends('layouts.admin')
@section('title', 'Saha Ekipman Hazırlık')

@push('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <style>
        .form-control-sm { font-size: 0.8rem; padding: 0.25rem 0.4rem; font-weight: bold; }
        .eq-row-group td { vertical-align: middle; }
    </style>
@endpush

@section('content')
<div class="container-fluid px-4 mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-balance-scale-left text-warning me-2"></i> Saha Ekipman Hazırlık (İlk Tartım)</h1>
    </div>

    <div class="card shadow mb-4 border-top-warning">
        <div class="card-header py-3 bg-light d-flex justify-content-between align-items-center">
            <h6 class="m-0 fw-bold text-primary"><i class="fas fa-list me-1"></i> Emisyon Numuneleri</h6>
            
            {{-- DURUM FİLTRELEME BUTONLARI --}}
            <div class="btn-group btn-group-sm shadow-sm" role="group">
                <a href="{{ url('admin/sample-preparations/filtre-stok') }}" class="btn btn-sm btn-primary fw-bold shadow-sm ms-2">
    <i class="fas fa-box-open me-1"></i> Filtre Stok Deposu
</a>
                <button type="button" class="btn btn-outline-warning text-dark active fw-bold btn-filter" data-status="Devam Eden">
                    <i class="fas fa-clock"></i> Devam Eden
                </button>
                <button type="button" class="btn btn-outline-success fw-bold btn-filter" data-status="Tamamlanan">
                    <i class="fas fa-check-double"></i> Tamamlanan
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
                            <td class="fw-bold text-primary">{{ $offer->offer_no }}</td>
                            <td>{{ $offer->created_at->format('d.m.Y') }}</td>
                            <td>
                                @if($offer->weighing_status == 'Tamamlanan')
                                    <span class="badge bg-success"><i class="fas fa-check"></i> Sonuçlar Girildi</span>
                                @else
                                    <span class="badge bg-warning text-dark"><i class="fas fa-hourglass-half"></i> Bekliyor</span>
                                @endif
                                <!-- JS filtresi için gizli değer -->
                                <span class="d-none status-text">{{ $offer->weighing_status }}</span>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-warning text-dark fw-bold shadow-sm btn-prepare" data-id="{{ $offer->id }}">
                                    <i class="fas fa-edit me-1"></i> Filtre Ata & Tartım
                                </button>
                                <button class="btn btn-sm btn-secondary fw-bold shadow-sm btn-print" data-id="{{ $offer->id }}" data-no="{{ $offer->offer_no }}">
                                    <i class="fas fa-print me-1"></i> Form Yazdır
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

@include('admin.sample_preparations.field_equipment._modal')
@endsection

@include('admin.sample_preparations.field_equipment._scripts')