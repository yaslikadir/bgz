@extends('layouts.admin')

@php
    $user = auth()->user();
    $isAdmin = $user->hasRole('admin');
    $perm = null;

    if (!$isAdmin && $user->activeRole) {
        $module = \App\Models\Module::where('module_key', 'customers')->first();
        if ($module) {
            $perm = $user->activeRole->rolePermissions()->where('module_id', $module->id)->first();
        }
    }
@endphp

@push('css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
<style>
    .bg-customer-soft { background-color: #f0fdf4; }
    .table-hover tbody tr:hover { background-color: #f8f9fa; cursor: pointer; }
    .action-icon { cursor: pointer; margin: 0 5px; color: #6c757d; transition: color 0.2s; }
    .action-icon:hover { color: #007bff; }
    .dt-buttons { float: left; margin-right: 10px; }
    .btn-export { font-size: 0.75rem; padding: 4px 12px; font-weight: bold; }
    #customerTable_wrapper .dataTables_filter { float: right; }
    #customerTable_wrapper .dataTables_length { float: left; }
</style>
@endpush

@section('content')
<div class="container-fluid px-4 mt-4">
    {{-- ÜST AKSİYON ÇUBUĞU --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="text-primary fw-bold mb-0 text-uppercase">
            <i class="fas fa-users me-2"></i>MÜŞTERİ LİSTESİ
        </h5>
        <div class="d-flex gap-2">
            @if($isAdmin || ($perm && $perm->can_create))
            <a href="{{ route('admin.customers.create') }}" class="btn btn-sm btn-primary px-4 fw-bold shadow-sm">
                <i class="fas fa-plus me-1"></i> YENİ MÜŞTERİ EKLE
            </a>
            @endif
            <button type="button" class="btn btn-sm btn-light border px-4 fw-bold shadow-sm" onclick="location.reload();">
                <i class="fas fa-sync me-1"></i> YENİLE
            </button>
        </div>
    </div>

    {{-- İSTATİSTİK KARTLARI (Güncellendi: Artık $stats kullanıyor) --}}
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-info-soft">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1 small">Toplam Müşteri</h6>
                            <h3 class="fw-bold mb-0 text-primary">{{ $stats['total'] }}</h3>
                        </div>
                        <div class="fs-1 text-primary opacity-50"><i class="fas fa-users"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-success-soft">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1 small">Aktif Müşteriler</h6>
                            <h3 class="fw-bold mb-0 text-success">{{ $stats['active'] }}</h3>
                        </div>
                        <div class="fs-1 text-success opacity-50"><i class="fas fa-user-check"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-danger-soft">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1 small">Pasif Müşteriler</h6>
                            <h3 class="fw-bold mb-0 text-danger">{{ $stats['passive'] }}</h3>
                        </div>
                        <div class="fs-1 text-danger opacity-50"><i class="fas fa-user-slash"></i></div>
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
                    <select class="form-select form-select-sm" id="statusFilter" style="width: auto;">
                        <option value="all">Tüm Durumlar</option>
                        <option value="Aktif" selected>Aktif</option>
                        <option value="Pasif">Pasif</option>
                    </select>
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
                <table class="table table-sm table-hover table-bordered mb-0 align-middle" id="customerTable" style="font-size: 0.85rem; width:100%;">
                    <thead class="bg-dark text-white">
                        <tr>
                            <th width="40" class="text-center">#</th>
                            <th>Müşteri Ünvanı</th>
                            <th>Müşteri Kodu</th>
                            <th>Tip</th>
                            <th>Vergi Dairesi / No</th>
                            <th width="80" class="text-center">Durum</th>
                            <th>Kayıt Tarihi</th>
                            <th width="100" class="text-center">İşlemler</th>
                        </tr>
                    </thead>
                    {{-- TBODY TAMAMEN BOŞ, VERİLERİ YAJRA DATATABLES DOLDURACAK --}}
                    <tbody></tbody>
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
    const table = $('#customerTable').DataTable({
        processing: true,
        serverSide: true, // Sunucu taraflı işleme aktif!
        ajax: {
            url: "{{ route('admin.customers.index') }}",
            data: function (d) {
                d.status = $('#statusFilter').val(); 
            }
        },
        lengthMenu: [10, 25, 50, 100, 250],
        pageLength: 25,
        language: { "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/tr.json" },
        dom: 'Bfrtip',
        buttons: [
            { extend: 'excelHtml5', className: 'd-none' },
            { extend: 'pdfHtml5', className: 'd-none' }
        ],
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center text-muted' },
            { data: 'name', name: 'name' },
            { data: 'customer_code', name: 'customer_code' },
            { data: 'type', name: 'type' },
            { data: 'tax', name: 'tax', orderable: false, searchable: false },
            { data: 'is_active', name: 'is_active', className: 'text-center' },
            { data: 'created_at', name: 'created_at' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false, className: 'text-center' }
        ]
    });

    // Satır Tıklama
    $('#customerTable tbody').on('click', 'tr', function(e) {
        if (!$(e.target).closest('a, button, form').length) {
            const rowData = table.row(this).data();
            if (rowData && rowData.id) window.location.href = `/admin/customers/${rowData.id}/edit`;
        }
    });

    // Durum Filtresi
    $('#statusFilter').on('change', function() {
        table.draw(); 
    });

    // Dışa Aktar Tetikleyicileri
    $('#btnExportXLS').click(function(){ table.button('.buttons-excel').trigger(); });
    $('#btnExportPDF').click(function(){ table.button('.buttons-pdf').trigger(); });
});
</script>
@endpush