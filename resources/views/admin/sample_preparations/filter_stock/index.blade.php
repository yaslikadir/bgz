@extends('layouts.admin')
@section('title', 'Filtre Stok Deposu')

@push('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')
<div class="container-fluid px-4 mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-box-open text-primary me-2"></i> Filtre Stok Deposu</h1>
        <a href="{{ url('admin/sample-preparations/saha-ekipman-hazirlik') }}" class="btn btn-secondary shadow-sm fw-bold">
            <i class="fas fa-arrow-left me-1"></i> Saha Hazırlığa Dön
        </a>
    </div>

    <div class="card shadow mb-4 border-top-primary">
        <div class="card-header py-3 bg-light d-flex justify-content-between align-items-center">
            <h6 class="m-0 fw-bold text-primary"><i class="fas fa-layer-group me-1"></i> Hazırlanmış Filtreler</h6>
            <button class="btn btn-sm btn-primary fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#stockModal">
                <i class="fas fa-plus me-1"></i> Yeni Filtre Stokla
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="stockTable" width="100%">
                    <thead class="table-dark">
                        <tr>
                            <th>Filtre No</th>
                            <th>İlk Ort. (g)</th>
                            <th>Kapsül Ort. (g)</th>
                            <th>Tarih</th>
                            <th>Hazırlayan</th>
                            <th>Durum</th>
                            <th class="text-center">İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stocks as $stock)
                        <tr>
                            <td class="fw-bold text-dark">{{ $stock->filter_no }}</td>
                            <td class="fw-bold text-primary">{{ $stock->ortalama_ilk ?: '-' }}</td>
                            <td class="fw-bold text-info">{{ $stock->ortalama_kapsul ?: '-' }}</td>
                            <td>{{ date('d.m.Y', strtotime($stock->tartim_tarihi)) }}</td>
                            <td>{{ $stock->tartimi_yapan }}</td>
                            <td>
                                @if($stock->is_used)
                                    <span class="badge bg-danger"><i class="fas fa-lock"></i> Kullanıldı</span>
                                @else
                                    <span class="badge bg-success"><i class="fas fa-check"></i> Stokta Hazır</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if(!$stock->is_used)
                                    <button class="btn btn-sm btn-warning text-dark fw-bold btn-edit-stock shadow-sm" data-id="{{ $stock->id }}"><i class="fas fa-edit"></i></button>
                                @else
                                    <button class="btn btn-sm btn-secondary" disabled title="Kullanılmış filtre düzenlenemez"><i class="fas fa-lock"></i></button>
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

@include('admin.sample_preparations.filter_stock._modal')
@endsection
@include('admin.sample_preparations.filter_stock._scripts')