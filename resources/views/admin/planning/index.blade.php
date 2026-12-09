@extends('layouts.admin')

@push('css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
<style>
    /* Tablo ve Kart Stilleri */
    .bg-info-soft { background-color: #e3f2fd; }
    .bg-success-soft { background-color: #e3f9ed; }
    .bg-warning-soft { background-color: #fff9e6; }
    .bg-danger-soft { background-color: #ffe6e6; }
    
    .badge-planlandi { background-color: #0dcaf0; color: #000; font-weight: bold; padding: 4px 12px; }
    .badge-devam { background-color: #ffc107; color: #000; font-weight: bold; padding: 4px 12px; }
    .badge-tamamlandi { background-color: #198754; color: white; font-weight: bold; padding: 4px 12px; }
    .badge-iptal { background-color: #dc3545; color: white; font-weight: bold; padding: 4px 12px; }

    /* Satır Tıklanabilir Efekti */
    .table-hover tbody tr:hover { background-color: #f1f8ff; cursor: pointer; transition: background-color 0.2s; }
    
    #plansTable_wrapper .dataTables_filter { float: right; }
    #plansTable_wrapper .dataTables_length { float: left; }
    
    .btn-export { font-size: 0.75rem; padding: 4px 12px; font-weight: bold; }
    .action-icon { cursor: pointer; margin: 0 5px; color: #6c757d; transition: color 0.2s; font-size: 1.1rem;}
    .action-icon:hover { color: #007bff; transform: scale(1.1); }
    .dt-buttons { float: left; margin-right: 10px; }

    /* Tarih sütunu başlık filtreleri */
    .date-column-header {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }

    .column-date-filter-button {
        border: 0;
        background: transparent;
        color: rgba(255, 255, 255, 0.85);
        padding: 0 2px;
        line-height: 1;
        cursor: pointer;
    }

    .column-date-filter-button:hover,
    .column-date-filter-button.active {
        color: #ffc107;
        transform: scale(1.1);
    }

    .column-date-filter-input {
        position: absolute;
        width: 1px;
        height: 1px;
        opacity: 0;
        pointer-events: none;
    }
</style>
@endpush

@section('content')

{{-- ANALİST KONTROLÜ --}}
@php
    $isAnalyst = auth()->check() && (
        (method_exists(auth()->user(), 'hasRole') && auth()->user()->hasRole('analyst')) || 
        auth()->user()->role === 'analyst'
    );
@endphp

<div class="container-fluid px-4 mt-4">
    {{-- ÜST AKSİYON ÇUBUĞU --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="text-primary fw-bold mb-0 text-uppercase">
            <i class="fas fa-tasks me-2"></i>ÖLÇÜM PLANLAMA LİSTESİ
        </h5>
        <div class="d-flex gap-2">
            @if(canDo('planning', 'create'))
                <a href="{{ route('admin.planning.create') }}" class="btn btn-sm btn-success px-4 fw-bold shadow-sm">
                    <i class="fas fa-plus me-1"></i> YENİ PLAN OLUŞTUR
                </a>
            @endif

            <button type="button" class="btn btn-sm btn-info px-4 fw-bold shadow-sm text-white" onclick="openDeviceStatusWindow();">
                <i class="fas fa-microscope me-1"></i> CİHAZ DURUM KONTROL
            </button>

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
                            <h6 class="text-muted mb-1 small">Toplam Plan</h6>
                            <h3 class="fw-bold mb-0 text-info">{{ $plans->count() }}</h3>
                        </div>
                        <div class="fs-1 text-info opacity-50"><i class="fas fa-clipboard-list"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-warning-soft">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1 small">Devam Eden</h6>
                            <h3 class="fw-bold mb-0 text-warning">{{ $plans->where('status', 'Devam Ediyor')->count() }}</h3> 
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
                            <h3 class="fw-bold mb-0 text-success">{{ $plans->where('status', 'Tamamlandı')->count() }}</h3>
                        </div>
                        <div class="fs-1 text-success opacity-50"><i class="fas fa-check-circle"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-danger-soft">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1 small">İptal Edilen</h6>
                            <h3 class="fw-bold mb-0 text-danger">{{ $plans->where('status', 'İptal')->count() }}</h3>
                        </div>
                        <div class="fs-1 text-danger opacity-50"><i class="fas fa-ban"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- FİLTRE VE EXPORT BÖLÜMÜ --}}
    <div class="card shadow-none border mb-3">
        <div class="card-header bg-light py-2 border-bottom">
            <div class="row align-items-center g-2">
                <div class="col-md-8">
                    <div class="d-flex gap-2 align-items-center">
                        {{-- YENİ: KAPSAM FİLTRESİ --}}
                        <select class="form-select form-select-sm" id="scopeFilter" style="width: auto; min-width: 150px;">
                            <option value="">Tüm Kapsamlar</option>
                            </select>

                        {{-- DURUM FİLTRESİ (Aktif Planlar Varsayılan) --}}
                        <select class="form-select form-select-sm border-primary fw-bold text-primary" id="statusFilter" style="width: auto;">
                            <option value="active_only" selected>Sadece Aktif Planlar</option>
                            <option value="">Tüm Durumlar (Geçmiş Dahil)</option>
                            <option value="Planlandı">Planlandı</option>
                            <option value="Devam Ediyor">Devam Ediyor</option>
                            <option value="Tamamlandı">Tamamlandı</option>
                            <option value="Dış Lab">Dış Lab</option>
                            <option value="İptal">İptal</option>
                        </select>

                    </div>
                </div>
                <div class="col-md-4">
                    <div class="d-flex justify-content-end gap-2">
                        @if(canDo('planning', 'export'))
                            <button type="button" class="btn btn-sm btn-success btn-export" id="btnExportXLS">
                                <i class="fas fa-file-excel me-1"></i> XLS
                            </button>
                            <button type="button" class="btn btn-sm btn-danger btn-export" id="btnExportPDF">
                                <i class="fas fa-file-pdf me-1"></i> PDF
                            </button>
                        @endif
                        <button type="button" class="btn btn-sm btn-warning btn-export" id="btnColumnToggle">
                            <i class="fas fa-columns me-1"></i> SÜTUNLAR
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body p-2">
            <div class="table-responsive">
                <table class="table table-sm table-hover table-bordered mb-0 align-middle" id="plansTable" style="font-size: 0.85rem;">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th width="40">#</th>
                            <th>Plan Kodu</th>
                            <th>Teklif No</th>
                            <th>Teklif Kapsamı</th>
                            <th class="customer-col">Müşteri Adı</th>
                            <th>Ölçüm Personelleri</th>
                            <th>
                                <span class="date-column-header">
                                    Başlangıç Tarihi
                                    <button type="button" class="column-date-filter-button" data-filter-input="startColumnDateFilter" title="Başlangıç tarihine göre filtrele" aria-label="Başlangıç tarihine göre filtrele">
                                        <i class="fas fa-calendar-alt"></i>
                                    </button>
                                    <input type="date" id="startColumnDateFilter" class="column-date-filter-input" aria-label="Başlangıç tarihi seçin">
                                </span>
                            </th>
                            <th>
                                <span class="date-column-header">
                                    Bitiş Tarihi
                                    <button type="button" class="column-date-filter-button" data-filter-input="endColumnDateFilter" title="Bitiş tarihine göre filtrele" aria-label="Bitiş tarihine göre filtrele">
                                        <i class="fas fa-calendar-check"></i>
                                    </button>
                                    <input type="date" id="endColumnDateFilter" class="column-date-filter-input" aria-label="Bitiş tarihi seçin">
                                </span>
                            </th>
                            <th class="status-col">Durum</th>
                            <th width="120" class="text-center">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($plans as $index => $plan)
                        
                        {{-- DIŞ LAB MASKELEME MANTIĞI --}}
                        @php
                            $isDisLab = mb_stripos($plan->description ?? '', 'dış laboratuvar') !== false;
                            $displayStatus = $isDisLab ? 'Dış Lab' : $plan->status;
                            
                            if ($isDisLab) {
                                $badgeClass = 'bg-danger text-white px-3'; // Kırmızı Renk
                            } else {
                                $badgeClass = match($plan->status) {
                                    'Planlandı' => 'badge-planlandi',
                                    'Devam Ediyor' => 'badge-devam',
                                    'Tamamlandı' => 'badge-tamamlandi',
                                    'İptal' => 'badge-iptal',
                                    default => 'bg-secondary'
                                };
                            }
                        @endphp

                        <tr data-id="{{ $plan->id }}">
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="fw-bold text-primary">{{ $plan->plan_code }}</td>
                            <td>{{ $plan->offer->offer_no ?? '-' }}</td>
                            
                            <td class="fw-bold text-info">
                                {{ optional(optional($plan->offer)->scopeType)->name ?? 'Belirtilmemiş' }}
                            </td>

                            {{-- MÜŞTERİ ADI GİZLEME (ANALİST İÇİN) --}}
                            <td>
                                {{ $isAnalyst ? '*** Gizli Müşteri ***' : (optional(optional($plan->offer)->customer)->name ?? '-') }}
                            </td>
                            
                            {{-- ALT ALTA PERSONEL LİSTESİ --}}
                            <td>
                                @if($plan->users && $plan->users->count() > 0)
                                    @foreach($plan->users as $u)
                                        <span class="badge bg-secondary rounded-pill fw-normal d-block mb-1 text-start" style="width: max-content;">
                                            <i class="fas fa-user me-1"></i> {{ $u->name }}
                                        </span>
                                    @endforeach
                                @else
                                    <span class="text-muted small">Atanmamış</span>
                                @endif
                            </td>
                            
                            <td>{{ $plan->start_date ? $plan->start_date->format('d.m.Y H:i') : '-' }}</td>
                            <td>{{ $plan->end_date ? $plan->end_date->format('d.m.Y H:i') : '-' }}</td>
                            
                            <td class="text-center">
                                <span class="badge {{ $badgeClass }}">{{ $displayStatus }}</span>
                            </td>
                            
                            <td class="text-center">
                                {{-- GÖRÜNTÜLEME (DETAY) --}}
                                @if(canDo('planning', 'view', $plan))
                                    <a href="{{ route('admin.planning.show', $plan->id) }}" class="action-icon text-primary" title="Detay">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    
                                    <a href="javascript:void(0);" onclick="silentPrint({{ $plan->id }}, 'olcum-plani')" class="action-icon text-info" title="Hızlı Yazdır">
                                        <i class="fas fa-print"></i>
                                    </a>
                                @endif

                                {{-- DÜZENLE --}}
                                @if(canDo('planning', 'update', $plan))
                                    <a href="{{ route('admin.planning.edit', $plan->id) }}" class="action-icon text-warning" title="Düzenle">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                @endif

                                {{-- SİL --}}
                                @if(canDo('planning', 'delete', $plan))
                                    <a href="#" class="action-icon text-danger" onclick="deletePlan({{ $plan->id }}); return false;" title="Sil">
                                        <i class="fas fa-trash"></i>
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

{{-- SİLME ONAY MODAL --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-danger text-white">
                <h6 class="modal-title fw-bold mb-0"><i class="fas fa-exclamation-triangle me-2"></i>Silme Onayı</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <p class="mb-0">Bu planı silmek istediğinize emin misiniz?</p>
                <small class="text-muted d-block mt-2">Kayıt veritabanından tamamen silinmeyecek, durumu "Silindi" olarak güncellenecektir.</small>
            </div>
            <div class="modal-footer justify-content-center border-0">
                <button type="button" class="btn btn-sm btn-secondary px-4" data-bs-dismiss="modal">İptal</button>
                <button type="button" class="btn btn-sm btn-danger px-4" id="confirmDelete"><i class="fas fa-trash me-1"></i> Sil</button>
            </div>
        </div>
    </div>
</div>

{{-- SÜTUN AYARLARI MODAL --}}
<div class="modal fade" id="columnModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h6 class="modal-title fw-bold mb-0"><i class="fas fa-columns me-2"></i>Sütun Ayarları</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-2">
                    <div class="col-6"><div class="form-check"><input class="form-check-input column-toggle" type="checkbox" data-column="1" checked id="c1"><label class="form-check-label" for="c1">Plan Kodu</label></div></div>
                    <div class="col-6"><div class="form-check"><input class="form-check-input column-toggle" type="checkbox" data-column="2" checked id="c2"><label class="form-check-label" for="c2">Teklif No</label></div></div>
                    <div class="col-6"><div class="form-check"><input class="form-check-input column-toggle" type="checkbox" data-column="3" checked id="c3"><label class="form-check-label" for="c3">Teklif Kapsamı</label></div></div>
                    <div class="col-6"><div class="form-check"><input class="form-check-input column-toggle" type="checkbox" data-column="4" checked id="c4"><label class="form-check-label" for="c4">Müşteri Adı</label></div></div>
                    <div class="col-6"><div class="form-check"><input class="form-check-input column-toggle" type="checkbox" data-column="5" checked id="c5"><label class="form-check-label" for="c5">Personel</label></div></div>
                    <div class="col-6"><div class="form-check"><input class="form-check-input column-toggle" type="checkbox" data-column="6" checked id="c6"><label class="form-check-label" for="c6">Başlangıç</label></div></div>
                    <div class="col-6"><div class="form-check"><input class="form-check-input column-toggle" type="checkbox" data-column="8" checked id="c8"><label class="form-check-label" for="c8">Durum</label></div></div>
                </div>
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
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
$(document).ready(function() {
    toastr.options = { "closeButton": true, "progressBar": true, "positionClass": "toast-bottom-right" };
    
    const isAnalyst = {{ $isAnalyst ? 'true' : 'false' }};

    // Cihaz durum ekranını yeni sekmede açar.
    window.openDeviceStatusWindow = function() {
        const url = "{{ route('admin.planning.device-status') }}";
        window.open(
            url,
            '_blank',
            'width=1600,height=900,scrollbars=yes,resizable=yes,noopener,noreferrer'
        );
    };

    // DataTables AKILLI FİLTRELEME
    $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
        // Bu filtre yalnızca Ölçüm Planlama tablosunda çalışsın.
        if (settings.nTable.id !== 'plansTable') {
            return true;
        }

        // Durum filtresi
        const selectedStatus = $('#statusFilter').val();
        const statusCol = data[8] || '';

        if (selectedStatus !== '') {
            if (selectedStatus === 'active_only') {
                if (
                    statusCol.includes('Tamamlandı') ||
                    statusCol.includes('Dış Lab') ||
                    statusCol.includes('İptal')
                ) {
                    return false;
                }
            } else if (!statusCol.includes(selectedStatus)) {
                return false;
            }
        }

        // Başlangıç ve bitiş sütunları birbirinden bağımsız filtrelenir.
        // Seçim yapılmamışsa ilgili sütun açısından tüm kayıtlar gösterilir.
        const selectedStartDate = $('#startColumnDateFilter').val();
        const selectedEndDate = $('#endColumnDateFilter').val();

        function formatDateForTable(inputValue) {
            if (!inputValue) {
                return '';
            }

            const [year, month, day] = inputValue.split('-');
            return `${day}.${month}.${year}`;
        }

        const startDateText = formatDateForTable(selectedStartDate);
        const endDateText = formatDateForTable(selectedEndDate);

        if (startDateText && (data[6] || '').trim() !== startDateText) {
            return false;
        }

        if (endDateText && (data[7] || '').trim() !== endDateText) {
            return false;
        }

        return true;
    });

    const table = $('#plansTable').DataTable({
        language: {
            "emptyTable": "<i class='fas fa-calendar-times fa-3x mb-3 d-block opacity-50'></i><br>Filtreye uygun kayıt bulunamadı.",
            "info": "_TOTAL_ kayıttan _START_ - _END_ arası",
            "infoEmpty": "Kayıt yok",
            "infoFiltered": "(_MAX_ kayıt içinden)",
            "lengthMenu": "_MENU_ kayıt",
            "search": "Ara:",
            "paginate": { "first": "«", "last": "»", "next": "›", "previous": "‹" }
        },
        paging: true,
        info: true,
        dom: 'Bfrtip',
        columnDefs: [
            { targets: 'customer-col', visible: !isAnalyst }
        ],
        buttons: [
            { extend: 'excel', className: 'd-none', exportOptions: { columns: ':visible:not(:last-child)' } },
            { extend: 'pdf', className: 'd-none', exportOptions: { columns: ':visible:not(:last-child)' } }
        ]
    });

    // Kapsam Filtresini Tablodan Dinamik Çekip Doldurma
    let scopes = new Set();
    table.column(3).data().each(function(value) {
        if(value && value.trim() !== '') scopes.add(value.trim());
    });
    scopes.forEach(function(scope) {
        $('#scopeFilter').append(`<option value="${scope}">${scope}</option>`);
    });

    // Kapsam Filtresi Değişince
    $('#scopeFilter').change(function() {
        table.column(3).search($(this).val()).draw();
    });

    // Durum Filtresi Değişince
    $('#statusFilter').change(function() {
        // Dropdown rengini güncelle
        if($(this).val() === 'active_only') {
            $(this).addClass('border-primary text-primary fw-bold');
        } else {
            $(this).removeClass('border-primary text-primary fw-bold');
        }
        table.draw();
    });

    // Sütun başlığındaki takvim ikonuna basınca ilgili tarih seçiciyi aç.
    $('.column-date-filter-button').on('click', function(event) {
        event.preventDefault();
        event.stopPropagation();

        const inputId = $(this).data('filter-input');
        const input = document.getElementById(inputId);

        if (input.showPicker) {
            input.showPicker();
        } else {
            input.click();
        }
    });

    // Başlangıç tarihi ve bitiş tarihi sütunları bağımsız filtrelenir.
    $('#startColumnDateFilter, #endColumnDateFilter').on('change', function() {
        const inputId = $(this).attr('id');
        const button = $(`.column-date-filter-button[data-filter-input="${inputId}"]`);
        button.toggleClass('active', Boolean($(this).val()));
        table.draw();
    });
    
    // Sayfa yüklendiğinde varsayılan filtreyi çalıştır
    table.draw();

    $('#btnExportXLS').click(() => table.button('.buttons-excel').trigger());
    $('#btnExportPDF').click(() => table.button('.buttons-pdf').trigger());
    $('#btnColumnToggle').click(() => $('#columnModal').modal('show'));

    $('.column-toggle').change(function() {
        const column = table.column($(this).data('column'));
        column.visible(!column.visible());
    });

    // SATIRA TIKLAYINCA DETAYA GİTME
    $('#plansTable tbody').on('click', 'tr', function(e) {
        // Eğer tıklanan yer buton, link, ikon veya checkbox DEĞİLSE çalışır
        if (!$(e.target).closest('a, button, .btn, input, .action-icon').length) {
            const planId = $(this).data('id');
            @if(canDo('planning', 'view'))
                if (planId) window.location.href = `/admin/planning/${planId}`;
            @else
                toastr.warning('Bu kaydın detaylarını görme yetkiniz yok.');
            @endif
        }
    });

    let deleteId = null;
    window.deletePlan = function(id) {
        deleteId = id;
        $('#deleteModal').modal('show');
    };

    $('#confirmDelete').click(function() {
        if(deleteId) {
            $.ajax({
                url: `/admin/planning/${deleteId}`,
                type: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function(response) {
                    $('#deleteModal').modal('hide');
                    toastr.success('Plan başarıyla silindi.');
                    setTimeout(() => location.reload(), 1000);
                },
                error: function(xhr) {
                    toastr.error('Silme işlemi başarısız. Yetkiniz olmayabilir.');
                    $('#deleteModal').modal('hide');
                }
            });
        }
    });

    window.silentPrint = function(planId, docType) {
        let printFrame = document.getElementById('printFrame');
        if (!printFrame) {
            printFrame = document.createElement('iframe');
            printFrame.id = 'printFrame';
            printFrame.style.position = 'absolute';
            printFrame.style.width = '0';
            printFrame.style.height = '0';
            printFrame.style.border = 'none';
            document.body.appendChild(printFrame);
        }
        toastr.info('Yazdırma belgesi hazırlanıyor, lütfen bekleyin...');
        printFrame.src = `/admin/planning/${planId}?print=${docType}`;
    };
});
</script>
@endpush
