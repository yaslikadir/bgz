@extends('layouts.admin')

@php
    $perm = auth()->user()->userPermissions()
                ->whereHas('module', fn($q) => $q->where('module_key', 'activities'))
                ->first();
@endphp

@push('css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
<style>
    /* Aktivite Özel Stilleri */
    .bg-planned-soft { background-color: #e3f2fd; }
    .bg-completed-soft { background-color: #e3f9ed; }
    .bg-overdue-soft { background-color: #fff5f5; }
    
    .table-hover tbody tr:hover { background-color: #f8f9fa; cursor: pointer; }
    .dt-buttons { float: left; margin-right: 10px; }
    .btn-export { font-size: 0.75rem; padding: 4px 12px; font-weight: bold; }
    #activitiesTable_wrapper .dataTables_filter { float: right; }
    #activitiesTable_wrapper .dataTables_length { float: left; }
</style>
@endpush

@section('content')
<div class="container-fluid px-4 mt-4">
    {{-- ÜST AKSİYON ÇUBUĞU --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="text-primary fw-bold mb-0 text-uppercase">
            <i class="fas fa-comments me-2"></i>GÖRÜŞME VE AKTİVİTE YÖNETİMİ
        </h5>
        <div class="d-flex gap-2">
            
            {{-- Yetki kısıtlaması kaldırıldı, tüm kullanıcılar butonu görebilir --}}
            <a href="{{ route('admin.activities.create') }}" class="btn btn-sm btn-primary px-4 fw-bold shadow-sm">
                <i class="fas fa-plus me-1"></i> YENİ AKTİVİTE EKLE
            </a>
            
            <button type="button" class="btn btn-sm btn-light border px-4 fw-bold shadow-sm" onclick="location.reload();">
                <i class="fas fa-sync me-1"></i> YENİLE
            </button>
        </div>
    </div>

    {{-- İSTATİSTİK KARTLARI --}}
    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-info-soft">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1 small">Toplam Aktivite</h6>
                            <h3 class="fw-bold mb-0 text-primary">{{ $activities->count() }}</h3>
                        </div>
                        <div class="fs-1 text-primary opacity-50"><i class="fas fa-calendar-alt"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-warning-soft">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1 small">Bekleyen/Planlanan</h6>
                            <h3 class="fw-bold mb-0 text-warning">{{ $activities->whereIn('status', ['planned', 'Planlandı'])->count() }}</h3>
                        </div>
                        <div class="fs-1 text-warning opacity-50"><i class="fas fa-clock"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-success-soft">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1 small">Tamamlanan</h6>
                            <h3 class="fw-bold mb-0 text-success">{{ $activities->whereIn('status', ['completed', 'Tamamlandı'])->count() }}</h3>
                        </div>
                        <div class="fs-1 text-success opacity-50"><i class="fas fa-check-double"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-danger-soft">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1 small">Gecikenler</h6>
                            <h3 class="fw-bold mb-0 text-danger">
                                {{ $activities->filter(fn($a) => $a->date->isPast() && !in_array($a->status, ['completed', 'Tamamlandı', 'cancelled', 'İptal']))->count() }}
                            </h3>
                        </div>
                        <div class="fs-1 text-danger opacity-50"><i class="fas fa-exclamation-triangle"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- FİLTRE VE TABLO --}}
    <div class="card shadow-none border">
        <div class="card-header bg-light py-2 border-bottom">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="d-flex gap-2">
                        <select class="form-select form-select-sm" id="statusFilter" style="width: auto;">
                            <option value="all">Tüm Durumlar</option>
                            <option value="Tamamlandı">Tamamlanan</option>
                            <option value="Planlandı">Planlanan</option>
                            <option value="İptal">İptal</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6 text-end">
                    <button type="button" class="btn btn-sm btn-success btn-export" id="btnExportXLS">
                        <i class="fas fa-file-excel me-1"></i> EXCEL
                    </button>
                    <button type="button" class="btn btn-sm btn-danger btn-export" id="btnExportPDF">
                        <i class="fas fa-file-pdf me-1"></i> PDF
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body p-2">
            <div class="table-responsive">
                <table class="table table-sm table-hover table-bordered mb-0 align-middle" id="activitiesTable" style="font-size: 0.85rem;">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th width="120">Tarih</th>
                            <th width="110">Kalan Süre</th>
                            <th>Müşteri / Yetkili</th>
                            <th>Konu ve Detay</th>
                            <th width="100">Tür</th>
                            <th width="100">Görüşen</th>
                            <th width="100" class="text-center">Durum</th>
                            <th width="90" class="text-center">İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($activities as $activity)
                        @php
                            $diff = now()->startOfDay()->diffInDays($activity->date->startOfDay(), false);
                        @endphp
                        <tr data-id="{{ $activity->id }}">
                            <td>
                                <div class="fw-bold text-dark">{{ $activity->date->format('d.m.Y') }}</div>
                                <div class="text-muted small">{{ $activity->date->format('H:i') }}</div>
                            </td>
                            <td>
                                @if($diff > 0)
                                    <span class="badge bg-info-soft text-info border border-info">{{ $diff }} gün kaldı</span>
                                @elseif($diff == 0)
                                    <span class="badge bg-warning-soft text-warning fw-bold border border-warning">Bugün</span>
                                @else
                                    <span class="badge bg-danger-soft text-danger border border-danger">{{ abs($diff) }} gün geçti</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold text-primary">{{ $activity->customer->name ?? 'Müşteri Yok' }}</div>
                                <div class="small text-muted"><i class="fas fa-user-tie me-1"></i>{{ $activity->contact->full_name ?? 'Genel Yetkili' }}</div>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $activity->subject }}</div>
                                <div class="text-muted small text-truncate" style="max-width: 250px;">{{ $activity->description }}</div>
                            </td>
                            <td><span class="badge bg-light text-dark border">{{ $activity->type }}</span></td>
                            <td><small class="text-muted"><i class="fas fa-user me-1"></i>{{ $activity->creator->name ?? 'Sistem' }}</small></td>
                            <td class="text-center">
                                @php
                                    $statusVal = is_string($activity->status) ? $activity->status : '';
                                    $badgeClass = match(strtolower($statusVal)) {
                                        'completed', 'tamamlandı' => 'bg-success',
                                        'planned', 'planlandı'   => 'bg-info',
                                        'cancelled', 'iptal'     => 'bg-danger',
                                        default                  => 'bg-secondary'
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }}">{{ $activity->status }}</span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    @if($perm && $perm->update_level > 0)
                                    <a href="{{ route('admin.activities.edit', $activity->id) }}" class="btn btn-xs btn-outline-primary" title="Düzenle">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @endif
                                    @if($perm && $perm->delete_level > 0)
                                    <form action="{{ route('admin.activities.destroy', $activity->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Silmek istediğinize emin misiniz?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-xs btn-outline-danger">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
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
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>

<script>
$(document).ready(function() {
    const table = $('#activitiesTable').DataTable({
        language: { 
            url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/tr.json" 
        },
        pageLength: 25,
        order: [[0, 'desc']], // En yeni aktiviteler üstte
        dom: 'Bfrtip',
        buttons: [
            { extend: 'excelHtml5', className: 'd-none' },
            { extend: 'pdfHtml5', className: 'd-none' }
        ],
        columnDefs: [{ orderable: false, targets: [7] }]
    });

    // Satır Tıklama
    $('#activitiesTable tbody').on('click', 'tr', function(e) {
        if (!$(e.target).closest('a, button, form').length) {
            const id = $(this).data('id');
            if (id) window.location.href = `/admin/activities/${id}/edit`;
        }
    });

    // Durum Filtresi
    $('#statusFilter').on('change', function() {
        const val = $(this).val();
        table.column(6).search(val === 'all' ? '' : val).draw();
    });

    // Export Tuşları
    $('#btnExportXLS').click(function(){ table.button('.buttons-excel').trigger(); });
    $('#btnExportPDF').click(function(){ table.button('.buttons-pdf').trigger(); });
});
</script>
@endpush