@extends('layouts.admin')
@section('title', 'Rapor Takip ve Onay')

@push('css')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
    
    <style>
        /* Referans Resimdeki Gibi Header Tasarımı */
        #reportTable thead tr:first-child th {
            background-color: #dcfce7 !important; /* Açık Yeşil Arka Plan */
            color: #166534; /* Koyu Yeşil Yazı */
            border-bottom: 2px solid #22c55e;
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            vertical-align: middle;
            padding: 10px;
        }

        /* Arama Inputlarının Olduğu Satır */
        #reportTable thead tr:nth-child(2) th {
            background-color: #f0fdf4;
            padding: 5px;
            border-bottom: 1px solid #ddd;
        }

        /* Input Stili */
        .column-search {
            width: 100%;
            padding: 4px;
            font-size: 0.75rem;
            border: 1px solid #bbb;
            border-radius: 4px;
            background-color: #fff;
        }
        .column-search:focus {
            outline: none;
            border-color: #22c55e;
            box-shadow: 0 0 0 2px rgba(34, 197, 94, 0.2);
        }

        /* Tablo Gövdesi */
        #reportTable tbody td {
            font-size: 0.8rem;
            vertical-align: middle;
            padding: 6px 8px;
            color: #374151;
        }

        /* Uzun Metinleri Kesme (Ölçüm Kapsamı İçin) */
        .truncate-cell {
            max-width: 250px; /* Maksimum genişlik */
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Statü Renkleri */
        .status-badge { font-size: 0.7rem; padding: 4px 8px; border-radius: 12px; font-weight: 600; }
        .st-waiting { background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .st-pending { background-color: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        .st-completed { background-color: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
    </style>
@endpush

@section('content')
<div class="container-fluid px-3 mt-3">
    
    {{-- ÜST PANEL --}}
    <div class="d-flex justify-content-between align-items-center mb-3 bg-white p-3 border rounded shadow-sm">
        <h1 class="h5 mb-0 text-gray-800 font-weight-bold">
            <i class="fas fa-file-invoice me-2 text-success"></i>Rapor Takip Listesi
        </h1>
        <div class="small">
            <span class="me-3"><span class="badge st-waiting">Rapor Bekliyor</span></span>
            <span class="me-3"><span class="badge st-pending">Onay Bekliyor</span></span>
            <span><span class="badge st-completed">Tamamlandı</span></span>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body p-0"> 
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0" id="reportTable" width="100%" cellspacing="0">
                    <thead>
                        {{-- 1. SATIR: BAŞLIKLAR --}}
                        <tr>
                            <th>Teklif No</th>
                            <th>Müşteri Adı</th>
                            <th>Kabul Tarihi</th>
                            <th>Ölçüm Kapsamı</th>
                            <th>Personel</th>
                            <th>Rapor Kodu</th>
                            <th>Sorumlu</th>
                            <th>Durum</th>
                            <th class="text-center" width="80">Sonuçlar</th>
                            <th class="text-center" width="110">İşlem</th>
                        </tr>
                        {{-- 2. SATIR: INPUTLAR --}}
                        <tr>
                            <th><input type="text" class="column-search" placeholder="Ara..."></th>
                            <th><input type="text" class="column-search" placeholder="Ara..."></th>
                            <th><input type="text" class="column-search" placeholder="Ara..."></th>
                            <th><input type="text" class="column-search" placeholder="Ara..."></th>
                            <th><input type="text" class="column-search" placeholder="Ara..."></th>
                            <th><input type="text" class="column-search" placeholder="Ara..."></th>
                            <th><input type="text" class="column-search" placeholder="Ara..."></th>
                            <th><input type="text" class="column-search" placeholder="Ara..."></th>
                            <th></th> <th></th> 
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($samples as $s)
                        @php
                            $statusClass = 'st-waiting';
                            if($s->status == 'Onay Bekliyor') $statusClass = 'st-pending';
                            elseif($s->status == 'Tamamlandı') $statusClass = 'st-completed';
                            
                            $scopeText = $s->offer->offerItems->pluck('parameter.name')->implode(', ');
                        @endphp
                        <tr>
                            <td class="fw-bold text-primary">{{ $s->offer->offer_no ?? '-' }}</td>
                            <td>{{ $s->offer->customer->name ?? '-' }}</td>
                            <td>{{ $s->accepted_at ? $s->accepted_at->format('d.m.Y') : '-' }}</td>
                            
                            <td class="truncate-cell" title="{{ $scopeText }}">
                                {{ $scopeText }}
                            </td>
                            
                            <td>
                                @foreach($s->workOrders->pluck('analyst.name')->unique() as $analyst)
                                    <div class="small"><i class="fas fa-user-circle text-muted me-1"></i>{{ $analyst }}</div>
                                @endforeach
                            </td>
                            <td class="fw-bold">{{ $s->barcode }}</td>
                            <td>{{ auth()->user()->name }}</td>
                            <td class="text-center">
                                <span class="badge {{ $statusClass }}">{{ $s->status }}</span>
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-outline-primary fw-bold" style="font-size: 0.7rem;" data-bs-toggle="modal" data-bs-target="#resultModal{{ $s->id }}">
                                    SONUÇLAR
                                </button>
                                
                                {{-- SONUÇLAR MODALI --}}
                                @include('admin.reporting.partials.result_modal', ['sample' => $s])
                            </td>
                            
                            {{-- İŞLEM SÜTUNU (GÜNCELLENEN KISIM) --}}
                            <td class="text-center">
                                @if($s->status == 'Tamamlandı' && $s->report_file)
                                    {{-- RAPOR TAMAMLANDIYSA İNDİRME BUTONU --}}
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.reporting.download', $s->id) }}" class="btn btn-sm btn-dark fw-bold text-white shadow-sm" target="_blank" style="font-size: 0.7rem;">
                                            <i class="fas fa-file-pdf me-1"></i> İNDİR
                                        </a>
                                        <a href="{{ route('admin.reporting.show', $s->id) }}" class="btn btn-sm btn-outline-secondary" title="Detay/Düzenle" style="font-size: 0.7rem;">
                                            <i class="fas fa-cog"></i>
                                        </a>
                                    </div>
                                @else
                                    {{-- TAMAMLANMADIYSA GİRİŞ BUTONU --}}
                                    <a href="{{ route('admin.reporting.show', $s->id) }}" class="btn btn-sm btn-success fw-bold text-white shadow-sm" style="font-size: 0.7rem;">
                                        RAPOR GİRİŞİ
                                    </a>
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
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    
    {{-- Export Butonları --}}
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

    <script>
        $(document).ready(function() {
            var table = $('#reportTable').DataTable({
                orderCellsTop: true, // Üst satırdaki inputları sıralamadan koru
                dom: '<"d-flex justify-content-between align-items-center m-2"Bf>rt<"d-flex justify-content-between align-items-center m-2"ip>',
                pageLength: 25,
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/tr.json'
                },
                buttons: [
                    { extend: 'excel', text: '<i class="fas fa-file-excel me-1"></i> Excel', className: 'btn btn-sm btn-success' },
                    { extend: 'pdf', text: '<i class="fas fa-file-pdf me-1"></i> PDF', className: 'btn btn-sm btn-danger' },
                    { extend: 'print', text: '<i class="fas fa-print me-1"></i> Yazdır', className: 'btn btn-sm btn-secondary' }
                ],
                initComplete: function () {
                    var api = this.api();
                    
                    // Inputlara yazılınca arama yapması için tetikleyici
                    $('.column-search').on('keyup change', function () {
                        var i = $(this).closest('th').index();
                        if (api.column(i).search() !== this.value) {
                            api.column(i).search(this.value).draw();
                        }
                    });
                }
            });
        });
    </script>
@endpush