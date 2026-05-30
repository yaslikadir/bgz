@extends('layouts.admin')

@section('title', 'Görev Listesi')

@push('css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
<style>
    /* Renkli Kartlar */
    .bg-info-soft { background-color: #e3f2fd; color: #0d6efd; }
    .bg-warning-soft { background-color: #fff9e6; color: #ffc107; }
    .bg-success-soft { background-color: #e3f9ed; color: #198754; }
    .bg-danger-soft { background-color: #ffe6e6; color: #dc3545; }
    
    /* Tablo Hover Efekti */
    .table-hover tbody tr:hover { background-color: #f8f9fa; cursor: pointer; }
    
    /* Aksiyon İkonları */
    .action-icon { cursor: pointer; margin: 0 5px; color: #6c757d; transition: color 0.2s; }
    .action-icon:hover { color: #007bff; }

    /* Dinamik Badge Temel Yapısı */
    .badge-dynamic {
        color: #fff; /* Yazı her zaman beyaz olsun */
        text-shadow: 0px 0px 2px rgba(0,0,0,0.3); /* Açık renk arka plan gelirse yazı okunsun */
        font-weight: 500;
        padding: 5px 10px;
        border-radius: 4px;
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-4 mt-4">
    
    {{-- ÜST BAŞLIK VE BUTONLAR --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="text-primary fw-bold mb-0 text-uppercase">
            <i class="fas fa-check-square me-2"></i>GÖREV YÖNETİMİ LİSTESİ
        </h5>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.tasks.create') }}" class="btn btn-sm btn-success px-4 fw-bold shadow-sm">
                <i class="fas fa-plus me-1"></i> YENİ GÖREV EKLE
            </a>
            <button type="button" class="btn btn-sm btn-primary px-4 fw-bold shadow-sm" onclick="location.reload();">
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
                            <h6 class="mb-1 small fw-bold">Toplam Görev</h6>
                            <h3 class="fw-bold mb-0">{{ $tasks->total() }}</h3>
                        </div>
                        <div class="fs-1 opacity-25"><i class="fas fa-list"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-warning-soft">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1 small fw-bold text-dark">Bekleyen / İşlemde</h6>
                            <h3 class="fw-bold mb-0 text-dark">
                                {{ \App\Models\Task::whereIn('status', ['Bekliyor', 'İşlemde'])->count() }}
                            </h3>
                        </div>
                        <div class="fs-1 opacity-25 text-dark"><i class="fas fa-clock"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-success-soft">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1 small fw-bold">Tamamlanan</h6>
                            <h3 class="fw-bold mb-0">
                                {{ \App\Models\Task::where('status', 'Tamamlandı')->count() }}
                            </h3>
                        </div>
                        <div class="fs-1 opacity-25"><i class="fas fa-check-circle"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-danger-soft">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1 small fw-bold">Acil Öncelikli</h6>
                            <h3 class="fw-bold mb-0">
                                {{ \App\Models\Task::where('priority', 'Acil')->where('status', '!=', 'Tamamlandı')->count() }}
                            </h3>
                        </div>
                        <div class="fs-1 opacity-25"><i class="fas fa-exclamation-triangle"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- FİLTRE VE TABLO --}}
    <div class="card shadow-none border mb-3">
        <div class="card-header bg-light py-2 border-bottom">
            <div class="row align-items-center g-2">
                <div class="col-md-8">
                    <div class="d-flex gap-2 align-items-center">
                        
                        {{-- DİNAMİK DURUM FİLTRESİ --}}
                        <select class="form-select form-select-sm" id="statusFilter" style="width: auto; min-width: 150px;">
                            <option value="">Tüm Durumlar</option>
                            @foreach($taskStatuses as $status)
                                <option value="{{ $status->label }}">{{ $status->label }}</option>
                            @endforeach
                        </select>

                        {{-- DİNAMİK ÖNCELİK FİLTRESİ --}}
                        <select class="form-select form-select-sm" id="priorityFilter" style="width: auto; min-width: 150px;">
                            <option value="">Tüm Öncelikler</option>
                            @foreach($taskPriorities as $priority)
                                <option value="{{ $priority->label }}">{{ $priority->label }}</option>
                            @endforeach
                        </select>

                    </div>
                </div>
                <div class="col-md-4">
                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-sm btn-success btn-export" id="btnExportXLS">
                            <i class="fas fa-file-excel me-1"></i> XLS
                        </button>
                        <button type="button" class="btn btn-sm btn-danger btn-export" id="btnExportPDF">
                            <i class="fas fa-file-pdf me-1"></i> PDF
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card-body p-2">
            <div class="table-responsive">
                <table class="table table-sm table-hover table-bordered mb-0 align-middle" id="tasksTable" style="font-size: 0.85rem;">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th width="40" class="text-center">#</th>
                            <th width="100">Kod</th>
                            <th>Görev Başlığı</th>
                            <th>Müşteri / Bağlantı</th>
                            <th>Öncelik</th>
                            <th>Sorumlular</th>
                            <th>Bitiş Tarihi</th>
                            <th width="100" class="text-center">Durum</th>
                            <th width="100" class="text-center">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tasks as $index => $task)
                        
                        {{-- RENK KODLARINI BULMA --}}
                        @php
                            // Controller'dan gelen $taskStatuses koleksiyonundan bu görevin durumuna ait kaydı bul
                            $statusDef = $taskStatuses->firstWhere('label', $task->status);
                            $statusColor = $statusDef->color_code ?? '#6c757d'; // Bulamazsa gri

                            // Controller'dan gelen $taskPriorities koleksiyonundan bu görevin önceliğine ait kaydı bul
                            $priorityDef = $taskPriorities->firstWhere('label', $task->priority);
                            $priorityColor = $priorityDef->color_code ?? '#000000'; // Bulamazsa siyah
                        @endphp

                        <tr data-id="{{ $task->id }}">
                            <td class="text-center">{{ $tasks->firstItem() + $index }}</td>
                            <td class="fw-bold text-primary">{{ $task->code }}</td>
                            <td>
                                <span class="fw-bold d-block">{{ $task->title }}</span>
                                <small class="text-muted">{{ $task->type ?? 'Genel' }}</small>
                            </td>
                            <td>
                                @if($task->customer)
                                    <i class="fas fa-building text-muted me-1"></i> {{ $task->customer->name }}
                                @elseif($task->offer)
                                    <i class="fas fa-file-contract text-muted me-1"></i> {{ $task->offer->offer_no }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                {{-- ÖNCELİK: Sadece metin rengini değiştiriyoruz --}}
                                <span style="color: {{ $priorityColor }}; font-weight: bold;">
                                    {{ $task->priority }}
                                </span>
                            </td>
                            <td>
                                @if($task->responsibles->count() > 0)
                                    @foreach($task->responsibles->take(2) as $resp)
                                        <span class="badge bg-secondary fw-normal mb-1">{{ $resp->name }}</span>
                                    @endforeach
                                    @if($task->responsibles->count() > 2)
                                        <span class="badge bg-light text-dark border">+{{ $task->responsibles->count() - 2 }}</span>
                                    @endif
                                @else
                                    <span class="text-muted small">Atanmamış</span>
                                @endif
                            </td>
                            <td>
                                @if($task->due_date)
                                    <span class="{{ $task->due_date->isPast() && $task->status != 'Tamamlandı' ? 'text-danger fw-bold' : '' }}">
                                        {{ $task->due_date->format('d.m.Y H:i') }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="text-center">
                                {{-- DURUM: Arka plan rengini (Badge) değiştiriyoruz --}}
                                <span class="badge badge-dynamic" style="background-color: {{ $statusColor }};">
                                    {{ $task->status }}
                                </span>
                                <div class="progress mt-1" style="height: 4px;">
                                    {{-- Progress bar rengi de duruma uysun --}}
                                    <div class="progress-bar" role="progressbar" style="width: {{ $task->progress }}%; background-color: {{ $statusColor }};"></div>
                                </div>
                            </td>
                            <td class="text-center">
                                {{-- BUTONLAR --}}
                                <a href="{{ route('admin.tasks.show', $task->id) }}" class="action-icon text-primary" title="Detay">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.tasks.edit', $task->id) }}" class="action-icon text-warning" title="Düzenle">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="#" class="action-icon text-danger" onclick="deleteTask({{ $task->id }}); return false;" title="Sil">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            {{-- SAYFALAMA --}}
            <div class="d-flex justify-content-end mt-3">
                {{ $tasks->withQueryString()->links() }}
            </div>
        </div>
    </div>
</div>

{{-- SİLME MODALI --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-danger text-white">
                <h6 class="modal-title fw-bold mb-0">Silme Onayı</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <p class="mb-0">Bu görevi silmek istediğinize emin misiniz?</p>
                <small class="text-muted d-block mt-2">Statü 'Silindi' olarak güncellenecektir.</small>
            </div>
            <div class="modal-footer justify-content-center border-0">
                <button type="button" class="btn btn-sm btn-secondary px-4" data-bs-dismiss="modal">İptal</button>
                <button type="button" class="btn btn-sm btn-danger px-4" id="confirmDelete"><i class="fas fa-trash me-1"></i> Sil</button>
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
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
$(document).ready(function() {
    toastr.options = { "closeButton": true, "progressBar": true, "positionClass": "toast-bottom-right" };

    const table = $('#tasksTable').DataTable({
        language: {
            "emptyTable": "<div class='text-center py-4 text-muted'><i class='fas fa-clipboard-check fa-3x mb-3 d-block opacity-25'></i>Kayıtlı görev bulunamadı.</div>",
            "info": "_TOTAL_ kayıttan _START_ - _END_ arası",
            "infoEmpty": "Kayıt yok",
            "infoFiltered": "(_MAX_ kayıt içinden)",
            "lengthMenu": "_MENU_ kayıt",
            "search": "Ara:",
            "paginate": { "first": "«", "last": "»", "next": "›", "previous": "‹" }
        },
        paging: false, 
        info: false,
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'excel',
                className: 'buttons-excel d-none'
            },
            {
                extend: 'pdf',
                className: 'buttons-pdf d-none'
            }
        ]
    });

    $('#btnExportXLS').click(() => table.button('.buttons-excel').trigger());
    $('#btnExportPDF').click(() => table.button('.buttons-pdf').trigger());

    // Dinamik Filtreler (DataTable Entegrasyonu)
    $('#statusFilter').change(function() { table.column(7).search($(this).val()).draw(); });
    $('#priorityFilter').change(function() { table.column(4).search($(this).val()).draw(); });

    // Satır Tıklama
    $('#tasksTable tbody').on('click', 'tr', function(e) {
        if (!$(e.target).closest('a, button, .btn').length) {
            const id = $(this).data('id');
            if(id) window.location.href = `/admin/tasks/${id}`;
        }
    });

    // Silme İşlemi
    let deleteId = null;
    window.deleteTask = function(id) {
        deleteId = id;
        $('#deleteModal').modal('show');
    };

    $('#confirmDelete').click(function() {
        if(deleteId) {
            $.ajax({
                url: `/admin/tasks/${deleteId}`,
                type: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function(response) {
                    $('#deleteModal').modal('hide');
                    toastr.success('Görev başarıyla silindi.');
                    setTimeout(() => location.reload(), 1000);
                },
                error: function() {
                    toastr.error('Silme başarısız.');
                    $('#deleteModal').modal('hide');
                }
            });
        }
    });
});
</script>
@endpush
