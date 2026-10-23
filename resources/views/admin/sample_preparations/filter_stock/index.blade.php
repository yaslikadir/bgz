@extends('layouts.admin')
@section('title', 'Filtre Stok Deposu')

@push('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intro.js/7.2.0/introjs.min.css">
    <style>
        .group-header { cursor: pointer; transition: background 0.2s; }
        .group-header:hover { background: #f8f9fa !important; }
        .border-left-success { border-left: 4px solid #1cc88a !important; }
        .border-left-info { border-left: 4px solid #36b9cc !important; }
        .card-filter { cursor: pointer; transition: transform 0.2s ease, opacity 0.2s ease; }
        .card-filter:hover { transform: translateY(-4px); }
        .f-lbl-0::after { content: "Filtre 1"; }
        .f-lbl-1::after { content: "Filtre 2"; }
        .f-lbl-2::after { content: "Filtre 3"; }
        .f-lbl-3::after { content: "Filtre 4"; }
    </style>
@endpush

@section('content')
<div class="container-fluid px-4 mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-box-open text-primary me-2"></i> Filtre Stok Deposu
        </h1>
        <div>
            <button class="btn btn-info text-white shadow-sm fw-bold me-2" id="btn-tour">
                <i class="fas fa-info-circle me-1"></i> Sayfa Rehberi
            </button>
            <a href="{{ url('admin/sample-preparations/saha-ekipman-hazirlik') }}"
               id="btnBackToField"
               class="btn btn-secondary shadow-sm fw-bold">
                <i class="fas fa-arrow-left me-1"></i> Saha Hazırlığa Dön
            </a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4 card-filter" data-search="">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Toplam Kullanıma Hazır
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $totalAvailable ?? 0 }} Baca Stokta
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if(isset($methodStatsData))
            @foreach($methodStatsData as $stat)
                <div class="col-xl-3 col-md-6 mb-4 card-filter" data-search="{{ $stat['code'] }}">
                    <div class="card border-left-info shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        {{ $stat['code'] }}
                                    </div>
                                    <div class="h6 mb-0 font-weight-bold text-gray-800">
                                        {{ $stat['baca_count'] }} Baca Stokta
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-filter fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>

    <ul class="nav nav-pills mb-3" id="stockTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-bold shadow-sm border border-primary border-opacity-25"
                    id="baca-tab"
                    data-bs-toggle="pill"
                    data-bs-target="#baca-tab-pane"
                    type="button"
                    role="tab"
                    aria-controls="baca-tab-pane"
                    aria-selected="true">
                <i class="fas fa-layer-group me-1"></i> Baca Takımları (Gruplu)
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-bold shadow-sm ms-2 border border-info border-opacity-25"
                    id="tekil-tab"
                    data-bs-toggle="pill"
                    data-bs-target="#tekil-tab-pane"
                    type="button"
                    role="tab"
                    aria-controls="tekil-tab-pane"
                    aria-selected="false">
                <i class="fas fa-list me-1"></i> Tüm Filtre Kayıtları (Tekil)
            </button>
        </li>
    </ul>

    <div class="tab-content" id="stockTabsContent">
        <div class="tab-pane fade show active"
             id="baca-tab-pane"
             role="tabpanel"
             aria-labelledby="baca-tab"
             tabindex="0">
            <div class="card shadow mb-4 border-top-primary">
                <div class="card-header py-3 bg-light d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h6 class="m-0 fw-bold text-primary align-middle">
                        <i class="fas fa-layer-group me-1"></i> Hazırlanmış Filtre Takımları (Bacalar)
                    </h6>

                    <div class="d-flex align-items-center flex-wrap gap-2">
                        {{-- FİLTRE NUMARASI ARAMA --}}
                        <form method="GET"
                              action="{{ url('admin/sample-preparations/filtre-stok') }}"
                              class="d-flex align-items-center">
                            <div class="input-group input-group-sm shadow-sm">
                                <span class="input-group-text bg-white">
                                    <i class="fas fa-search text-primary"></i>
                                </span>
                                <input type="text"
                                       name="filter_no"
                                       value="{{ request('filter_no') }}"
                                       class="form-control"
                                       placeholder="Filtre No Ara..."
                                       style="width: 150px;"
                                       autocomplete="off">
                                <button type="submit"
                                        class="btn btn-outline-primary"
                                        title="Filtre ara">
                                    Ara
                                </button>
                            </div>

                            @if(request()->filled('filter_no'))
                                <a href="{{ url('admin/sample-preparations/filtre-stok') }}"
                                   class="btn btn-sm btn-outline-secondary ms-1"
                                   title="Aramayı temizle">
                                    <i class="fas fa-times"></i>
                                </a>
                            @endif
                        </form>

                        {{-- DURUM FİLTRELERİ --}}
                        <div class="btn-group btn-group-sm shadow-sm" role="group">
                            <button type="button"
                                    class="btn btn-outline-success text-dark active fw-bold btn-s-filter"
                                    data-status="stokta">
                                <i class="fas fa-box"></i> Stokta
                            </button>
                            <button type="button"
                                    class="btn btn-outline-danger fw-bold text-secondary btn-s-filter"
                                    data-status="kullanildi">
                                <i class="fas fa-lock"></i> Tümü Kullanılanlar
                            </button>
                            <button type="button"
                                    class="btn btn-outline-secondary fw-bold text-secondary btn-s-filter"
                                    data-status="">
                                Tümü
                            </button>
                        </div>

                        <button class="btn btn-sm btn-primary fw-bold shadow-sm"
                                id="btnNewStock"
                                data-bs-toggle="modal"
                                data-bs-target="#stockModal">
                            <i class="fas fa-plus me-1"></i> Yeni Baca Stokla
                        </button>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="stockGroupTable" width="100%">
                            <thead class="table-dark">
                                <tr>
                                    <th width="40" class="text-center">
                                        <i class="fas fa-expand-arrows-alt"></i>
                                    </th>
                                    <th>Baca Grubu Bilgisi</th>
                                    <th>Tartım Değerleri</th>
                                    <th>Tartım Tarihi</th>
                                    <th>Hazırlayan</th>
                                    <th>Genel Durum</th>
                                    <th class="text-center">Grup İşlemi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $groupedStocks = $groupStocks->groupBy(function ($item) {
                                        return $item->stock_group_id
                                            ? 'group:' . $item->stock_group_id
                                            : 'legacy:' . $item->created_at->format('Y-m-d H:i:s');
                                    });
                                @endphp

                                @foreach($groupedStocks as $time => $group)
                                    @php
                                        $totalItems = $group->count();
                                        $firstItem = $group->first();
                                        $groupId = $firstItem->stock_group_id;
                                        $bacaNo = $groupId
                                            ? strtoupper(substr(str_replace('-', '', $groupId), 0, 8))
                                            : 'LEG-' . $firstItem->id;
                                        $legacyGroupTime = $groupId ? '' : \Carbon\Carbon::parse($firstItem->created_at)->format('Y-m-d H:i:s');
                                        $groupFilterNumbers = $group->pluck('filter_no')->implode(' ');
                                        $methodObj = $methods->where('id', $firstItem->method_id)->first();
                                        $methodCode = $methodObj ? $methodObj->code : '';
                                        $modalData = $group->map(function ($stock) {
                                            return [
                                                'id' => $stock->id,
                                                'filter_no' => $stock->filter_no,
                                                'ortalama_ilk' => $stock->ortalama_ilk ?: '-',
                                                'ortalama_kapsul' => $stock->ortalama_kapsul ?: '-',
                                                'is_used' => $stock->is_used,
                                            ];
                                        });
                                        $totalFinished = $group->filter(fn ($stock) => (int) $stock->is_used === 1)->count();
                                        $totalInField = $group->filter(fn ($stock) => (int) $stock->is_used === 2)->count();
                                        $totalActioned = $totalFinished + $totalInField;
                                    @endphp

                                    <tr class="group-header border-bottom border-primary border-opacity-25"
                                        data-baca="{{ $bacaNo }}"
                                        data-group-id="{{ $groupId ?? '' }}"
                                        data-time="{{ $legacyGroupTime }}"
                                        data-items='@json($modalData)'>
                                        <td class="text-center text-primary" title="Detayları Gör">
                                            <i class="fas fa-search-plus fa-lg"></i>
                                        </td>
                                        <td class="fw-bold text-dark">
                                            <i class="fas fa-cubes text-primary me-2"></i>
                                            Baca Takımı #{{ $bacaNo }}
                                            <br>
                                            <small class="text-muted ms-4" style="font-size: 0.75rem;">
                                                <i class="fas fa-clock me-1"></i>
                                                Sisteme Kayıt: {{ \Carbon\Carbon::parse($firstItem->created_at)->format('d.m.Y H:i:s') }}
                                            </small>
                                            <span class="d-none">{{ $groupFilterNumbers }} {{ $methodCode }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-dark">{{ $totalItems }} Filtre</span>
                                        </td>
                                        <td>{{ $firstItem->tartim_tarihi ? date('d.m.Y', strtotime($firstItem->tartim_tarihi)) : '-' }}</td>
                                        <td>{{ $firstItem->tartimi_yapan ?: '-' }}</td>
                                        <td>
                                            @if($totalActioned == 0)
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check-double"></i> Tamamı Stokta
                                                </span>
                                                <span class="d-none">stokta</span>
                                            @elseif($totalFinished == $totalItems)
                                                <span class="badge bg-danger">
                                                    <i class="fas fa-lock"></i> Tamamı Bitti
                                                </span>
                                                <span class="d-none">kullanildi</span>
                                            @else
                                                <span class="badge bg-warning text-dark">
                                                    <i class="fas fa-running"></i> Kullanımda
                                                </span>
                                                <span class="d-none">kullanildi</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($totalActioned === 0)
                                                <button class="btn btn-sm btn-outline-danger fw-bold btn-delete-group shadow-sm"
                                                        data-group-id="{{ $groupId ?? '' }}"
                                                        data-time="{{ $legacyGroupTime }}"
                                                        title="Bu Bacayı Komple Sil">
                                                    <i class="fas fa-trash-alt"></i> Komple Sil
                                                </button>
                                            @else
                                                <button class="btn btn-sm btn-secondary"
                                                        disabled
                                                        title="Kullanılmış grup silinemez">
                                                    <i class="fas fa-lock"></i> Kilitli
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

        <div class="tab-pane fade"
             id="tekil-tab-pane"
             role="tabpanel"
             aria-labelledby="tekil-tab"
             tabindex="0">
            <div class="card shadow mb-4 border-top-info">
                <div class="card-header py-3 bg-light d-flex justify-content-between align-items-center">
                    <h6 class="m-0 fw-bold text-info align-middle">
                        <i class="fas fa-list me-1"></i> Tüm Filtre Kayıtları (Baca Bağımsız)
                    </h6>
                    @if($stocks->total() > 0)
                        <span class="badge bg-info text-dark">
                            {{ $stocks->total() }} kayıt
                        </span>
                    @endif
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="flatStockTable" width="100%">
                            <thead class="table-dark">
                                <tr>
                                    <th>Filtre No</th>
                                    <th>Metot</th>
                                    <th>Tartım (İlk / Kapsül)</th>
                                    <th>Hazırlayan</th>
                                    <th>Durum</th>
                                    <th>Tarih</th>
                                    <th class="text-center">İşlem</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($stocks as $stock)
                                    <tr>
                                        <td class="fw-bold text-dark">{{ $stock->filter_no }}</td>
                                        <td>
                                            {{ optional($methods->where('id', $stock->method_id)->first())->code ?? '-' }}
                                        </td>
                                        <td>
                                            <span class="text-primary fw-bold">
                                                {{ $stock->ortalama_ilk ?: '-' }}g
                                            </span>
                                            /
                                            <span class="text-info fw-bold">
                                                {{ $stock->ortalama_kapsul ?: '-' }}g
                                            </span>
                                        </td>
                                        <td>{{ $stock->tartimi_yapan ?: '-' }}</td>
                                        <td>
                                            @if($stock->is_used == 1)
                                                <span class="badge bg-danger">
                                                    <i class="fas fa-lock"></i> Analizi Bitti
                                                </span>
                                            @elseif($stock->is_used == 2)
                                                <span class="badge bg-warning text-dark">
                                                    <i class="fas fa-running"></i> Sahada (Kullanımda)
                                                </span>
                                            @else
                                                <span class="badge bg-success">
                                                    <i class="fas fa-box"></i> Depoda Boşta
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $stock->created_at ? \Carbon\Carbon::parse($stock->created_at)->format('Y-m-d H:i') : '-' }}
                                        </td>
                                        <td class="text-center">
                                            @if(!$stock->is_used)
                                                <button class="btn btn-sm btn-warning text-dark fw-bold btn-edit-stock shadow-sm py-0"
                                                        data-id="{{ $stock->id }}"
                                                        title="Düzenle">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-sm btn-danger fw-bold btn-delete-stock shadow-sm ms-1 py-0"
                                                        data-id="{{ $stock->id }}"
                                                        title="Sil">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            @else
                                                <button class="btn btn-sm btn-secondary py-0"
                                                        disabled
                                                        title="Kilitli">
                                                    <i class="fas fa-lock"></i>
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5 text-muted">
                                            @if(request()->filled('filter_no'))
                                                <i class="fas fa-search fa-2x mb-2 d-block"></i>
                                                “{{ request('filter_no') }}” ile eşleşen filtre bulunamadı.
                                            @else
                                                <i class="fas fa-box-open fa-2x mb-2 d-block"></i>
                                                Kayıt bulunamadı.
                                            @endif
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- SERVER-SIDE SAYFALAMA --}}
                    @if($stocks->hasPages())
                        <div class="p-3 d-flex justify-content-center border-top mt-3">
                            {{ $stocks->withQueryString()->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@include('admin.sample_preparations.filter_stock._modal')
@endsection

@push('scripts')
    @include('admin.sample_preparations.filter_stock._scripts')
@endpush
