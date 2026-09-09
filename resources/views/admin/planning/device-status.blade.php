@extends('layouts.admin')

@section('title', 'Cihaz Durum Kontrol')

@push('css')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<style>
    body { background-color: #f5f7fb; }
    .device-status-header {
        background: linear-gradient(135deg, #0d6efd, #0b3d91);
        color: #fff;
        border-radius: 10px;
    }
    .summary-card { border: 0; border-left: 4px solid; }
    .summary-card.primary { border-left-color: #0d6efd; }
    .summary-card.warning { border-left-color: #ffc107; }
    .summary-card.success { border-left-color: #198754; }
    .summary-card.danger { border-left-color: #dc3545; }
    #deviceStatusTable thead th { white-space: nowrap; vertical-align: middle; }
    #deviceStatusTable tbody td { vertical-align: middle; }
    .device-name { min-width: 180px; }
    .task-cell { min-width: 220px; }
    .person-cell { min-width: 180px; }
    .days-badge { font-size: .85rem; padding: 7px 10px; }
    .filter-label { font-size: .75rem; font-weight: 700; color: #6c757d; }
</style>
@endpush

@section('content')
<div class="container-fluid px-4 mt-4">
    <div class="device-status-header shadow-sm p-3 mb-3 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-1 fw-bold"><i class="fas fa-microscope me-2"></i>CİHAZ DURUM KONTROL</h5>
            <div class="small opacity-75">Aktif ölçüm planlarında görevde bulunan cihazların anlık durumu</div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.planning.index') }}" class="btn btn-light btn-sm fw-bold">
                <i class="fas fa-arrow-left me-1"></i> Plan Listesine Dön
            </a>
            <button type="button" class="btn btn-warning btn-sm fw-bold" onclick="window.location.reload();">
                <i class="fas fa-sync me-1"></i> Yenile
            </button>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="card summary-card primary shadow-sm h-100">
                <div class="card-body py-3">
                    <div class="text-muted small">Görevdeki Cihaz</div>
                    <div class="fs-3 fw-bold text-primary">{{ $deviceRows->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card summary-card warning shadow-sm h-100">
                <div class="card-body py-3">
                    <div class="text-muted small">Aktif Ölçüm Planı</div>
                    <div class="fs-3 fw-bold text-warning">{{ $deviceRows->pluck('plan_id')->unique()->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card summary-card success shadow-sm h-100">
                <div class="card-body py-3">
                    <div class="text-muted small">Geçerli Kalibrasyon</div>
                    <div class="fs-3 fw-bold text-success">{{ $deviceRows->where('calibration_status', 'Geçerli')->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card summary-card danger shadow-sm h-100">
                <div class="card-body py-3">
                    <div class="text-muted small">Kalibrasyonu Geçen</div>
                    <div class="fs-3 fw-bold text-danger">{{ $deviceRows->where('calibration_status', 'Süresi Dolmuş')->count() }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <div class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="filter-label">Personel</label>
                    <select id="personFilter" class="form-select form-select-sm">
                        <option value="">Tüm Personeller</option>
                        @foreach($deviceRows->pluck('personnel')->flatten()->unique()->filter()->sort() as $person)
                            <option value="{{ $person }}">{{ $person }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="filter-label">Kalibrasyon</label>
                    <select id="calibrationFilter" class="form-select form-select-sm">
                        <option value="">Tüm Durumlar</option>
                        <option value="Geçerli">Geçerli</option>
                        <option value="Süresi Dolmuş">Süresi Dolmuş</option>
                    </select>
                </div>
                <div class="col-md-5 text-md-end">
                    <button type="button" id="clearFilters" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-times me-1"></i> Filtreleri Temizle
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body p-2">
            <div class="table-responsive">
                <table id="deviceStatusTable" class="table table-sm table-hover table-bordered mb-0" style="font-size: .82rem; width:100%;">
                    <thead class="table-primary">
                        <tr>
                            <th>#</th>
                            <th>Cihaz</th>
                            <th>Envanter No</th>
                            <th>Seri No</th>
                            <th>Görevli Personel</th>
                            <th>Ölçüm Görevi</th>
                            <th>Müşteri</th>
                            <th>Plan Başlangıç</th>
                            <th>Plan Bitiş</th>
                                <th>Kaç Gündür Görevde</th>
                            <th>Kalibrasyon</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($deviceRows as $index => $row)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="device-name">
                                    <div class="fw-bold text-primary">{{ $row['device_name'] }}</div>
                                    <div class="small text-muted">{{ $row['brand'] }} / {{ $row['model'] }}</div>
                                </td>
                                <td class="fw-bold">{{ $row['inventory_no'] ?: '-' }}</td>
                                <td>{{ $row['serial_no'] ?: '-' }}</td>
                                <td class="person-cell">{{ implode(', ', $row['personnel']) ?: '-' }}</td>
                                <td class="task-cell">
                                    <a href="{{ route('admin.planning.show', $row['plan_id']) }}" class="fw-bold text-decoration-none">
                                        {{ $row['plan_code'] }}
                                    </a>
                                    <div class="small text-muted">{{ $row['offer_no'] }} · {{ $row['scope_name'] }}</div>
                                </td>
                                <td>{{ $row['customer_name'] }}</td>
                                <td>{{ $row['plan_start'] }}</td>
                                <td>{{ $row['plan_end'] }}</td>
                                <td data-order="{{ $row['days_in_task'] }}">
                                    <span class="badge bg-info text-dark days-badge">
                                        <i class="fas fa-clock me-1"></i>{{ $row['days_in_task'] }} gün
                                    </span>
                                </td>
                                <td>
                                    @if($row['calibration_status'] === 'Geçerli')
                                        <span class="badge bg-success">Geçerli</span>
                                    @else
                                        <span class="badge bg-danger">Süresi Dolmuş</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center text-muted py-5">
                                    <i class="fas fa-microscope fa-3x opacity-25 mb-3"></i>
                                    <div>Aktif ölçüm planlarında görevde cihaz bulunmuyor.</div>
                                </td>
                            </tr>
                        @endforelse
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
<script>
$(document).ready(function() {
    const table = $('#deviceStatusTable').DataTable({
        language: {
            emptyTable: 'Aktif cihaz kaydı bulunamadı.',
            info: '_TOTAL_ cihazdan _START_ - _END_ arası',
            infoEmpty: 'Kayıt yok',
            infoFiltered: '(_MAX_ kayıt içinden)',
            search: 'Ara:',
            lengthMenu: '_MENU_ kayıt',
            paginate: { first: '«', last: '»', next: '›', previous: '‹' }
        },
        pageLength: 25,
        order: [[9, 'desc']],
        columnDefs: [{ targets: [0], orderable: false }]
    });

    $('#personFilter').on('change', function() {
        table.column(4).search($(this).val()).draw();
    });

    $('#calibrationFilter').on('change', function() {
        table.column(10).search($(this).val()).draw();
    });

    $('#clearFilters').on('click', function() {
        $('#personFilter, #calibrationFilter').val('');
        table.columns([4, 10]).search('').draw();
    });
});
</script>
@endpush
