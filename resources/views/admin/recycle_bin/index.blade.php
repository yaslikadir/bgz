@extends('layouts.admin')
@section('title', 'Geri Dönüşüm Kutusu')

@push('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <style>
        .module-pane { display: none; }
        .module-pane.active-pane { display: block; }
    </style>
@endpush

@section('content')
<div class="container-fluid px-4 mt-4">
    
    {{-- ÜST BAŞLIK KARTI VE DROPDOWN --}}
    <div class="card shadow-sm border-start-lg border-danger mb-4">
        <div class="card-body py-3 d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h5 class="m-0 font-weight-bold text-danger">
                    <i class="fas fa-trash-restore me-2"></i>Sistem Geri Dönüşüm Kutusu
                </h5>
                <p class="text-muted small mb-0 mt-1">Silinmiş verileri listeleyin, güvenle geri yükleyin veya kalıcı olarak temizleyin.</p>
            </div>
            
            <div class="d-flex align-items-center gap-2" style="min-width: 300px;">
                <span class="fw-bold text-secondary text-nowrap small"><i class="fas fa-filter me-1"></i> Veri Türü:</span>
                <select id="recycleModuleSelect" class="form-select border-danger shadow-sm fw-bold text-dark">
                    <option value="samplesPane" selected> Silinen Numuneler</option>
                    <option value="offersPane"> Silinen Teklifler</option>
                    <option value="requestsPane"> Silinen Talepler</option>
                    <option value="customersPane"> Silinen Müşteriler</option>
                </select>
            </div>
        </div>
    </div>

    {{-- ANA LİSTELEME ALANI --}}
    <div class="card shadow-sm">
        <div class="card-body p-3">
            
            {{-- PANEL 1: SİLİNEN NUMUNELER --}}
            <div class="module-pane active-pane" id="samplesPane">
                <h6 class="fw-bold text-secondary mb-3"><i class="fas fa-barcode me-1"></i> Silinmiş Numune Kayıtları</h6>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle recycle-datatable" style="font-size: 0.85rem; width: 100%;">
                        <thead class="table-light">
                            <tr>
                                <th>Barkod</th>
                                <th>Teklif No / Müşteri</th>
                                <th>Açıklama / İçerik</th>
                                <th>Silinme Tarihi</th>
                                <th width="120" class="text-center">İşlem</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($deletedSamples as $sample)
                            <tr>
                                <td class="font-monospace fw-bold text-primary">{{ $sample->barcode }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $sample->offer->offer_no ?? 'Teklif Yok' }}</div>
                                    <div class="small text-muted">{{ $sample->offer->customer->name ?? $sample->offer->customer->company_name ?? '-' }}</div>
                                </td>
                                <td class="text-muted">{{ Str::limit($sample->analysis_summary ?: $sample->description, 60) ?: '-' }}</td>
                                <td class="text-danger fw-bold">{{ $sample->deleted_at ? $sample->deleted_at->format('d.m.Y H:i') : '-' }}</td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-success btn-action-trigger" data-id="{{ $sample->id }}" data-type="sample" data-action="restore" title="Geri Yükle"><i class="fas fa-undo-alt"></i></button>
                                    <button class="btn btn-sm btn-outline-danger btn-action-trigger ms-1" data-id="{{ $sample->id }}" data-type="sample" data-action="force-delete" title="Kalıcı Sil"><i class="fas fa-trash"></i></button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- PANEL 2: SİLİNEN TEKLİFLER --}}
            <div class="module-pane" id="offersPane">
                <h6 class="fw-bold text-secondary mb-3"><i class="fas fa-file-invoice me-1"></i> Silinmiş Teklif Kayıtları</h6>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle recycle-datatable" style="font-size: 0.85rem; width: 100%;">
                        <thead class="table-light">
                            <tr>
                                <th>Teklif No</th>
                                <th>Müşteri Adı</th>
                                <th>Teklif Konusu</th>
                                <th>Silinme Tarihi</th>
                                <th width="120" class="text-center">İşlem</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($deletedOffers as $offer)
                            <tr>
                                <td class="fw-bold text-primary font-monospace">{{ $offer->offer_no }}</td>
                                <td><div class="fw-bold text-dark">{{ $offer->customer->name ?? $offer->customer->company_name ?? '-' }}</div></td>
                                <td class="text-dark">{{ Str::limit($offer->subject, 50) ?: '-' }}</td>
                                <td class="text-danger fw-bold">{{ $offer->deleted_at ? $offer->deleted_at->format('d.m.Y H:i') : '-' }}</td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-success btn-action-trigger" data-id="{{ $offer->id }}" data-type="offer" data-action="restore" title="Geri Yükle"><i class="fas fa-undo-alt"></i></button>
                                    <button class="btn btn-sm btn-outline-danger btn-action-trigger ms-1" data-id="{{ $offer->id }}" data-type="offer" data-action="force-delete" title="Kalıcı Sil"><i class="fas fa-trash"></i></button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- PANEL 3: SİLİNEN TALEPLER --}}
            <div class="module-pane" id="requestsPane">
                <h6 class="fw-bold text-secondary mb-3"><i class="fas fa-hand-paper me-1"></i> Silinmiş Talep Kayıtları</h6>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle recycle-datatable" style="font-size: 0.85rem; width: 100%;">
                        <thead class="table-light">
                            <tr>
                                <th>Talep No</th>
                                <th>Müşteri Adı</th>
                                <th>Talep Türü</th>
                                <th>Silinme Tarihi</th>
                                <th width="120" class="text-center">İşlem</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($deletedRequests as $request)
                            <tr>
                                <td class="fw-bold text-primary font-monospace">{{ $request->request_no }}</td>
                                <td><div class="fw-bold text-dark">{{ $request->customer->name ?? $request->customer->company_name ?? '-' }}</div></td>
                                <td class="text-dark">{{ $request->request_type ?: '-' }}</td>
                                <td class="text-danger fw-bold">{{ $request->deleted_at ? $request->deleted_at->format('d.m.Y H:i') : '-' }}</td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-success btn-action-trigger" data-id="{{ $request->id }}" data-type="request" data-action="restore" title="Geri Yükle"><i class="fas fa-undo-alt"></i></button>
                                    <button class="btn btn-sm btn-outline-danger btn-action-trigger ms-1" data-id="{{ $request->id }}" data-type="request" data-action="force-delete" title="Kalıcı Sil"><i class="fas fa-trash"></i></button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- PANEL 4: SİLİNEN MÜŞTERİLER --}}
            <div class="module-pane" id="customersPane">
                <h6 class="fw-bold text-secondary mb-3"><i class="fas fa-building me-1"></i> Silinmiş Müşteri Kayıtları</h6>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle recycle-datatable" style="font-size: 0.85rem; width: 100%;">
                        <thead class="table-light">
                            <tr>
                                <th>Müşteri Kodu</th>
                                <th>Adı / Ünvanı</th>
                                <th>Kategori</th>
                                <th>Silinme Tarihi</th>
                                <th width="120" class="text-center">İşlem</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($deletedCustomers as $customer)
                            <tr>
                                <td class="fw-bold text-primary font-monospace">{{ $customer->customer_code ?: '-' }}</td>
                                <td><div class="fw-bold text-dark">{{ $customer->name ?: $customer->official_title }}</div></td>
                                <td class="text-dark">{{ $customer->category ?: '-' }}</td>
                                <td class="text-danger fw-bold">{{ $customer->deleted_at ? $customer->deleted_at->format('d.m.Y H:i') : '-' }}</td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-success btn-action-trigger" data-id="{{ $customer->id }}" data-type="customer" data-action="restore" title="Geri Yükle"><i class="fas fa-undo-alt"></i></button>
                                    <button class="btn btn-sm btn-outline-danger btn-action-trigger ms-1" data-id="{{ $customer->id }}" data-type="customer" data-action="force-delete" title="Kalıcı Sil"><i class="fas fa-trash"></i></button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    toastr.options = { "closeButton": true, "progressBar": true, "positionClass": "toast-top-right" };

    // DATA TABLES ORTAK BAŞLATICI (Tek tek yazmak yerine class üzerinden başlattık)
    $('.recycle-datatable').DataTable({
        "language": { "url": "https://cdn.datatables.net/plug-ins/1.13.6/i18n/tr.json" },
        "order": [[3, "desc"]] // 4. sütun (Silinme Tarihi) bazlı sıralama
    });

    // DROPDOWN İLE PANEL DEĞİŞTİRME TETİKLEYİCİSİ
    $('#recycleModuleSelect').on('change', function() {
        let targetPane = $(this).val();
        $('.module-pane').removeClass('active-pane').hide();
        $('#' + targetPane).fadeIn(300).addClass('active-pane');
    });

    // UNIFIED ACTION HANDLER (Tüm modüller için çalışır)
    $('.btn-action-trigger').on('click', function() {
        let btn = $(this);
        let id = btn.data('id');
        let type = btn.data('type'); // sample | offer | request | customer
        let action = btn.data('action'); // restore | force-delete
        let row = btn.closest('tr');

        let config = {
            title: action === 'restore' ? 'Geri yüklemek istiyor musunuz?' : 'Kalıcı olarak silinecek!',
            text: action === 'restore' ? 'Bu kayıt sistemde tekrar aktif duruma getirilecektir.' : 'Bu işlem geri alınamaz, veritabanından tamamen temizlenir!',
            icon: action === 'restore' ? 'question' : 'warning',
            confirmText: action === 'restore' ? 'Evet, Geri Yükle' : 'Evet, Kalıcı Sil',
            confirmColor: action === 'restore' ? '#198754' : '#dc3545',
            ajaxUrl: `/admin/recycle-bin/${action}-${type}/${id}`,
            ajaxMethod: action === 'restore' ? 'POST' : 'DELETE'
        };

        Swal.fire({
            title: config.title,
            text: config.text,
            icon: config.icon,
            showCancelButton: true,
            confirmButtonColor: config.confirmColor,
            cancelButtonColor: '#6c757d',
            confirmButtonText: config.confirmText,
            cancelButtonText: 'İptal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: config.ajaxUrl,
                    type: config.ajaxMethod,
                    data: { _token: "{{ csrf_token() }}" },
                    success: function(response) {
                        if(response.status === 'success') {
                            toastr.success(response.message);
                            row.fadeOut(400, function(){ $(this).remove(); });
                        } else {
                            toastr.error(response.message);
                        }
                    },
                    error: function() {
                        toastr.error('İşlem yürütülürken sunucu tabanlı bir hata meydana geldi.');
                    }
                });
            }
        });
    });
});
</script>
@endpush