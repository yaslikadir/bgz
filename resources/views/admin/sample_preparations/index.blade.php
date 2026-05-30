@extends('layouts.admin')
@section('title', 'Numune Ön İşlem ve Hazırlık')

@push('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    <style>
        .highlight-row { background-color: #fff3cd !important; transition: background-color 0.3s; }
        .table-responsive { max-height: 500px; overflow-y: auto; }
        thead th { position: sticky; top: 0; z-index: 1; background: #fff; }
        .nav-tabs .nav-link { border: none; border-bottom: 3px solid transparent; color: #555; }
        .nav-tabs .nav-link.active { border-bottom: 3px solid #ffc107 !important; color: #000; background-color: transparent; }
    </style>
@endpush

@section('content')
<div class="container-fluid px-4 mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center gap-2">
            <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-flask me-2 text-warning"></i>Numune Ön İşlem & Hazırlık</h1>
        </div>
    </div>

    {{-- YENİ İŞLEM VE TESLİM ALMA PANELİ --}}
    <div class="card shadow mb-4 border-left-warning">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-dark"><i class="fas fa-tasks me-1 text-warning"></i> Laboratuvar Teslim Alma & Ön İşlem</h6>
        </div>
        <div class="card-body bg-light py-3">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <label class="form-label fw-bold text-primary mb-1">İşlem Yapılacak Teklifi Seçin</label>
                    <select id="offerSelect" class="form-select">
                        <option value="">-- Teklif Arayın veya Seçin --</option>
                        @foreach($activeOffers as $offer)
                            <option value="{{ $offer->id }}">Teklif No: {{ $offer->offer_no }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 text-end mt-4">
                    <button type="button" class="btn btn-danger fw-bold shadow-sm" id="btnFetchToReceive">
                        <i class="fas fa-hand-holding-medical me-1"></i> TESLİM ALINACAKLARI GETİR
                    </button>
                    <button type="button" class="btn btn-primary fw-bold shadow-sm" id="btnFetchSamples">
                        <i class="fas fa-microscope me-1"></i> İŞLEM ATANACAKLARI GETİR
                    </button>
                </div>
            </div>
        </div>

        <div id="assignmentArea" style="display: none;">
            <div class="table-responsive border-top border-bottom">
                <table class="table table-hover table-sm mb-0 align-middle" style="font-size: 0.85rem;">
                    <thead class="table-light">
                        <tr>
                            <th width="40" class="text-center"><input type="checkbox" id="selectAllCheckbox" class="form-check-input" style="cursor:pointer;"></th>
                            <th width="150">Barkod</th>
                            <th>Açıklama / Parametre</th>
                            <th width="150">Mevcut Durum</th>
                            <th width="150" class="dynamic-col">Depo / Teslim Eden</th>
                        </tr>
                    </thead>
                    <tbody id="samplesTbody"></tbody>
                </table>
            </div>

            {{-- DİNAMİK ALT BUTON ALANI --}}
            <div class="card-footer bg-white py-3" id="actionFooter"></div>
        </div>
    </div>

    {{-- TABLOLAR --}}
    <div class="card shadow mb-4">
        <div class="card-header bg-white p-0 border-bottom">
            <ul class="nav nav-tabs" id="prepTabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active fw-bold px-4 py-3" data-bs-toggle="tab" href="#active" role="tab">
                        <i class="fas fa-hourglass-half text-warning me-1"></i> Bekleyen & Süren İşler
                        <span class="badge bg-warning text-dark ms-1">{{ $pendingPreps->count() }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-bold px-4 py-3" data-bs-toggle="tab" href="#history" role="tab">
                        <i class="fas fa-check-circle text-success me-1"></i> Tamamlanan İşlemler
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-bold px-4 py-3" data-bs-toggle="tab" href="#footprint" role="tab">
                        <i class="fas fa-fingerprint text-info me-1"></i> Dijital Ayak İzi (Teslim Logları)
                    </a>
                </li>
            </ul>
        </div>
        <div class="card-body p-0">
            <div class="tab-content">
                
                {{-- AKTİF --}}
                <div class="tab-pane fade show active p-3" id="active" role="tabpanel">
                    <table class="table table-bordered table-hover align-middle dt-table" width="100%">
                        <thead class="table-dark">
                            <tr>
                                <th>Barkod</th><th>Teklif No</th><th>İşlem Adı</th><th>Sorumlu</th><th>Durum</th><th>Aksiyon</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pendingPreps as $p)
                            <tr>
                                <td class="fw-bold text-primary font-monospace">{{ $p->sample?->barcode }}</td>
                                <td class="fw-bold">{{ $p->sample?->offer?->offer_no }}</td>
                                <td>{{ $p->process_name }}</td>
                                <td><span class="badge bg-secondary">{{ $p->technician->name ?? 'Havuz' }}</span></td>
                                <td><span class="badge {{ $p->status == 'Bekliyor' ? 'bg-secondary' : 'bg-warning text-dark' }}">{{ $p->status }}</span></td>
                                <td>
                                    @if($p->status == 'Bekliyor')
                                        <form action="{{ route('admin.sample-preparations.start', $p->id) }}" method="POST">@csrf <button class="btn btn-sm btn-primary w-100">BAŞLAT</button></form>
                                    @else
                                        <button class="btn btn-sm btn-success w-100 text-white" data-bs-toggle="modal" data-bs-target="#completeModal{{ $p->id }}">BİTİR</button>
                                    @endif
                                </td>
                            </tr>
                            <div class="modal fade" id="completeModal{{ $p->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <form action="{{ route('admin.sample-preparations.complete', $p->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-content">
                                            <div class="modal-header bg-success text-white"><h5 class="modal-title">İşlemi Tamamla</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                            <div class="modal-body">
                                                <div class="mb-2"><label>Cihaz</label><select name="device_id" class="form-select"><option value="">Manuel</option>@foreach($devices as $d) <option value="{{ $d->id }}">{{ $d->name }}</option> @endforeach</select></div>
                                                <div class="mb-2"><label>Metot</label><input type="text" name="method_used" class="form-control"></div>
                                                <div class="mb-2"><label>Sarf Malzeme</label><textarea name="consumables_used" class="form-control"></textarea></div>
                                                <div class="mb-2"><label>Notlar</label><textarea name="observations" class="form-control"></textarea></div>
                                            </div>
                                            <div class="modal-footer"><button class="btn btn-success w-100">KAYDET VE TAMAMLA</button></div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- GEÇMİŞ İŞLEMLER --}}
                <div class="tab-pane fade p-3" id="history" role="tabpanel">
                    <table class="table table-bordered table-striped dt-table" width="100%">
                        <thead class="table-dark"><tr><th>Barkod</th><th>Teklif No</th><th>İşlem</th><th>Yapan</th><th>Bitiş</th><th>Notlar</th></tr></thead>
                        <tbody>
                            @foreach($completedPreps as $p)
                            <tr>
                                <td class="fw-bold font-monospace text-primary">{{ $p->sample?->barcode }}</td>
                                <td>{{ $p->sample?->offer?->offer_no }}</td>
                                <td>{{ $p->process_name }}</td>
                                <td><span class="badge bg-secondary">{{ $p->technician->name ?? '-' }}</span></td>
                                <td>{{ $p->completed_at ? $p->completed_at->format('d.m.Y H:i') : '-' }}</td>
                                <td>{{ Str::limit($p->observations, 50) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- DİJİTAL AYAK İZİ (YENİ TAB) --}}
                <div class="tab-pane fade p-3" id="footprint" role="tabpanel">
                    <table class="table table-bordered table-striped dt-table" width="100%">
                        <thead class="table-info">
                            <tr>
                                <th width="120">Teklif No</th>
                                <th>İçerik</th>
                                <th>Teslim Eden (Kabul Personeli)</th>
                                <th>Teslim Alan (Analist)</th>
                                <th>Teslim Alma Notu</th>
                                <th class="text-center" width="100">Çıktı Al</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- Controller'dan gelen veri artık teklif ID'sine göre gruplu --}}
                            @foreach($labReceivedSamples as $offerId => $samplesGroup)
                                @php
                                    // Gruptaki ilk numuneyi temsilci olarak alıyoruz
                                    $first = $samplesGroup->first();
                                    // Gruptaki toplam barkod sayısını buluyoruz
                                    $barcodeCount = $samplesGroup->count();
                                @endphp
                            <tr>
                                <td class="fw-bold text-secondary align-middle">{{ $first->offer?->offer_no }}</td>
                                <td class="align-middle">
                                    <span class="badge bg-primary fs-6">{{ $barcodeCount }} Adet Numune</span>
                                    
                                    {{-- İsteğe bağlı: Barkodları göstermek için ufak bir açılır menü --}}
                                    <button class="btn btn-sm btn-link text-decoration-none ms-2 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapseBarcodes{{ $offerId }}">
                                        Barkodları Gör <i class="fas fa-chevron-down small"></i>
                                    </button>
                                    
                                    <div class="collapse mt-2" id="collapseBarcodes{{ $offerId }}">
                                        <div class="p-2 border rounded bg-light font-monospace small text-muted" style="max-height: 80px; overflow-y: auto;">
                                            {{ $samplesGroup->pluck('barcode')->implode(', ') }}
                                        </div>
                                    </div>
                                </td>
                                <td class="align-middle">
                                    <div class="fw-bold">{{ $first->acceptor->name ?? 'Bilinmiyor' }}</div>
                                    <small class="text-muted"><i class="fas fa-calendar-alt"></i> {{ $first->accepted_at ? $first->accepted_at->format('d.m.Y H:i') : '-' }}</small>
                                </td>
                                <td class="align-middle">
                                    <div class="fw-bold text-success">{{ $first->labAcceptor->name ?? 'Bilinmiyor' }}</div>
                                    <small class="text-muted"><i class="fas fa-check-double"></i> {{ $first->lab_accepted_at ? $first->lab_accepted_at->format('d.m.Y H:i') : '-' }}</small>
                                </td>
                                <td class="small align-middle">{{ $first->lab_acceptance_note ?: '-' }}</td>
                                <td class="text-center align-middle">
                                    <a href="{{ route('admin.sample-management.print-delivery', $first->offer?->offer_no) }}" target="_blank" class="btn btn-sm btn-dark w-100 fw-bold" title="Tamamlanmış Teslim Tutanak Formu">
                                        <i class="fas fa-print"></i> Form
                                    </a>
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

{{-- TESLİM ALMA MODALI --}}
<div class="modal fade" id="receiveModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h6 class="modal-title fw-bold"><i class="fas fa-handshake me-1"></i> Laboratuvara Teslim Al</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body bg-light">
                <div class="mb-3">
                    <label class="form-label fw-bold small">Teslim Alan Analist</label>
                    <input type="text" class="form-control fw-bold text-primary" value="{{ auth()->user()->name }}" readonly>
                </div>
                <div class="mb-2">
                    <label class="form-label fw-bold small">Teslim Alma Notu (Opsiyonel)</label>
                    <textarea id="receiveNote" class="form-control" rows="2" placeholder="Hasar, gecikme vb. varsa belirtiniz..."></textarea>
                </div>
            </div>
            <div class="modal-footer p-2">
                <button type="button" class="btn btn-danger w-100 fw-bold" id="btnConfirmReceive">TESLİM ALIYORUM</button>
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
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    toastr.options = { "closeButton": true, "progressBar": true };
    $('.dt-table').DataTable({ "language": { "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/tr.json" }, "order": false });
    $('#offerSelect').select2({ theme: 'bootstrap-5', placeholder: "Teklif Ara veya Seçin..." });

    let currentMode = ''; 

    function loadTable(url, mode) {
        let offerId = $('#offerSelect').val();
        if(!offerId) return toastr.warning('Lütfen bir teklif seçin.');
        currentMode = mode;

        let tbody = $('#samplesTbody');
        tbody.html('<tr><td colspan="5" class="text-center py-4"><i class="fas fa-spinner fa-spin fa-2x"></i></td></tr>');
        
        $.ajax({
            url: url, type: "GET", data: { offer_id: offerId },
            success: function(res) {
                if(res.status === 'success') {
                    let html = '';
                    res.data.forEach(function(item) {
                        let dynamicCol = mode === 'receive' 
                            ? (item.acceptor ? item.acceptor.name : '-') + '<br><small>'+(item.storage_location ? item.storage_location.name : '')+'</small>'
                            : '-';

                        html += `
                        <tr class="sample-row">
                            <td class="text-center"><input type="checkbox" class="form-check-input sample-checkbox" value="${item.id}" style="width:1.3em; height:1.3em;"></td>
                            <td class="font-monospace fw-bold text-primary">${item.barcode}</td>
                            <td>${item.analysis_summary || '-'}</td>
                            <td><span class="badge ${mode === 'receive' ? 'bg-warning text-dark' : 'bg-success'}">${item.global_status || 'Kabul Edildi'}</span></td>
                            <td class="small">${dynamicCol}</td>
                        </tr>`;
                    });
                    tbody.html(html);
                    renderFooterControls();
                    $('#assignmentArea').slideDown();
                } else {
                    $('#assignmentArea').hide();
                    toastr.info(res.message);
                }
            }
        });
    }

    function renderFooterControls() {
        let footerHtml = '';
        if (currentMode === 'receive') {
            $('.dynamic-col').text('Teslim Eden / Depo');
            footerHtml = `
                <div class="text-end">
                    <button class="btn btn-danger fw-bold px-4 shadow-sm" type="button" data-bs-toggle="modal" data-bs-target="#receiveModal">
                        <i class="fas fa-check-double me-1"></i> SEÇİLİ NUMUNELERİ TESLİM AL
                    </button>
                </div>`;
        } else {
            $('.dynamic-col').text('Durum Notu');
            footerHtml = `
                <div class="row align-items-end g-2">
                    <div class="col-md-4"><label class="form-label small fw-bold">Yapılacak İşlem</label>
                        <select id="massProcessName" class="form-select border-primary shadow-none">
                            <option value="">Seçiniz...</option>
                            <option value="Öğütme / Parçalama">Öğütme / Parçalama</option><option value="Süzme / Filtrasyon">Süzme / Filtrasyon</option>
                            <option value="Mikrodalga Yakma">Mikrodalga Yakma (Digestion)</option><option value="Ekstraksiyon">Ekstraksiyon</option>
                            <option value="Kurutma / Nem Alma">Kurutma / Nem Alma</option><option value="Seyreltme">Seyreltme</option>
                        </select>
                    </div>
                    <div class="col-md-4"><label class="form-label small fw-bold">Atanacak Personel</label>
                        <select id="massTechnician" class="form-select border-primary shadow-none"><option value="">Havuz (Herkes Görebilir)</option>
                            @foreach($users as $user) <option value="{{ $user->id }}">{{ $user->name }}</option> @endforeach
                        </select>
                    </div>
                    <div class="col-md-4"><button type="button" class="btn btn-primary w-100 fw-bold shadow-sm" id="btnAssignMultiple"><i class="fas fa-bolt me-1"></i> İŞ EMRİ OLUŞTUR</button></div>
                </div>`;
        }
        $('#actionFooter').html(footerHtml);
    }

    $('#btnFetchToReceive').click(() => loadTable("{{ route('admin.sample-preparations.get-pending-receipt') }}", 'receive'));
    $('#btnFetchSamples').click(() => loadTable("{{ route('admin.sample-preparations.get-accepted-samples') }}", 'assign'));

    $('#selectAllCheckbox').change(function() { $('.sample-checkbox').prop('checked', $(this).is(':checked')); });

    // TESLİM ALMA İŞLEMİ (MODAL İÇİNDEKİ BUTON)
    $('#btnConfirmReceive').click(function() {
        let selected = [];
        $('.sample-checkbox:checked').each(function() { selected.push($(this).val()); });
        if(selected.length === 0) return toastr.warning('Lütfen numune seçin.');

        let btn = $(this); btn.prop('disabled', true).text('KAYDEDİLİYOR...');
        $.post("{{ route('admin.sample-preparations.receive-samples') }}", {
            _token: "{{ csrf_token() }}", sample_ids: selected, note: $('#receiveNote').val()
        }, function(res) {
            toastr.success(res.message); setTimeout(()=> location.reload(), 1500);
        }).fail(function() { toastr.error('Hata oluştu.'); btn.prop('disabled', false).text('TESLİM ALIYORUM'); });
    });

    // İŞ EMRİ OLUŞTURMA
    $(document).on('click', '#btnAssignMultiple', function(e) {
        e.preventDefault();
        let selected = []; $('.sample-checkbox:checked').each(function() { selected.push($(this).val()); });
        if(selected.length === 0) return toastr.warning('Lütfen numune seçin.');
        if(!$('#massProcessName').val()) return toastr.error('İşlem seçiniz.');

        let btn = $(this); btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>...');
        $.post("{{ route('admin.sample-preparations.store-multiple') }}", {
            _token: "{{ csrf_token() }}", sample_ids: selected, process_name: $('#massProcessName').val(), technician_id: $('#massTechnician').val()
        }, function(res) {
            toastr.success(res.message); setTimeout(()=> location.reload(), 1500);
        }).fail(function() { toastr.error('Hata oluştu.'); btn.prop('disabled', false).text('İŞ EMRİ OLUŞTUR'); });
    });
});
</script>
@endpush