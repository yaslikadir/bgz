@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4 mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-tasks me-2 text-primary"></i>Yeni Ölçüm Planı Oluştur</h1>
    </div>

    <form action="{{ route('admin.planning.store') }}" method="POST">
        @csrf
        <div class="row">
            
            {{-- SOL KOLON: PLANLAMA BİLGİLERİ --}}
            <div class="col-lg-4">
                <div class="card shadow mb-4 border-left-primary">
                    <div class="card-header py-3 bg-light">
                        <h6 class="m-0 font-weight-bold text-primary">PLANLAMA BİLGİLERİ</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Plan Kodu:</label>
                            <input type="text" name="plan_code" class="form-control bg-light" value="{{ $planCode }}" readonly>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Plan Başlangıç: <span class="text-danger">*</span></label>
                                <input type="date" name="start_date" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Plan Bitiş: <span class="text-danger">*</span></label>
                                <input type="date" name="end_date" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Görevli Personeller: <span class="text-danger">*</span></label>
                            <select name="user_ids[]" class="form-select select2" multiple required data-placeholder="Personel Seçiniz...">
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ (collect(old('user_ids'))->contains($user->id)) ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text text-muted">Birden fazla personel seçebilirsiniz.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Durum:</label>
                            <select name="status" class="form-select">
                                <option value="Planlandı">Planlandı</option>
                                <option value="Devam Ediyor">Devam Ediyor</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Açıklama / Notlar:</label>
                            <textarea name="description" class="form-control" rows="4"></textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ORTA KOLON: TEKLİF BİLGİLERİ (READ ONLY) --}}
            <div class="col-lg-4">
                <div class="card shadow mb-4 border-left-warning">
                    <div class="card-header py-3 bg-light">
                        <h6 class="m-0 font-weight-bold text-warning">TEKLİF BİLGİLERİ</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-end mb-2">
                                <label class="form-label fw-bold small mb-0">Teklif No Seç: <span class="text-danger">*</span></label>
                                
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="toggleAllOffers" {{ request('show_all') ? 'checked' : '' }}>
                                    <label class="form-check-label small fw-bold text-primary" for="toggleAllOffers">
                                        Numune Kaydı Olmayanları da Göster
                                    </label>
                                </div>
                            </div>

                            <select name="offer_id" id="offerSelect" class="form-select select2" required>
                                <option value="">Teklif Seçiniz...</option>
                                @foreach($offers as $offer)
                                    <option value="{{ $offer->id }}" data-has-samples="{{ $offer->has_samples }}">
                                        {{ $offer->offer_no }} - {{ $offer->customer->name ?? '' }} 
                                        {{ !$offer->has_samples ? '(Numune Kaydı Yok)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="mb-2">
                            <label class="small text-muted">Müşteri Adı:</label>
                            <input type="text" id="customerName" class="form-control form-control-sm bg-light" readonly>
                        </div>
                        <div class="mb-2">
                            <label class="small text-muted">Telefon:</label>
                            <input type="text" id="customerPhone" class="form-control form-control-sm bg-light" readonly>
                        </div>
                        <div class="mb-2">
                            <label class="small text-muted">Şehir:</label>
                            <input type="text" id="customerCity" class="form-control form-control-sm bg-light" readonly>
                        </div>
                        <div class="alert alert-info small mt-3">
                            <i class="fas fa-info-circle"></i> Teklif seçildiğinde müşteri, numune ve parametre bilgileri otomatik yüklenecektir.
                        </div>
                    </div>
                </div>
            </div>

            {{-- SAĞ KOLON: DİNAMİK LİSTELER --}}
            <div class="col-lg-4">
                <div class="card shadow mb-3">
                    <div class="card-header py-2 bg-light">
                        <h6 class="m-0 font-weight-bold text-secondary small">ÖLÇÜM PARAMETRELERİ</h6>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-sm table-striped mb-0 text-xs">
                            <thead><tr><th>Parametre</th><th>Metot</th></tr></thead>
                            <tbody id="parametersTableBody">
                                <tr><td colspan="2" class="text-center text-muted">Teklif seçilmedi.</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card shadow mb-3">
                    <div class="card-header py-2 bg-light">
                        <h6 class="m-0 font-weight-bold text-success small">NUMUNE & BARKOD LİSTESİ</h6>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-sm table-striped mb-0 text-xs">
                            <thead><tr><th>Barkod</th><th>Numune Tipi</th></tr></thead>
                            <tbody id="samplesTableBody">
                                <tr><td colspan="2" class="text-center text-muted">Veri yok.</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- ALT KISIM: CİHAZ SEÇİMİ (GENİŞ) --}}
            <div class="col-12">
                <div class="card shadow mb-4 border-left-success">
                    <div class="card-header py-3 bg-light d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-success">ÖLÇÜM CİHAZLARI</h6>
                        <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#deviceModal">
                            <i class="fas fa-plus"></i> Cihaz Ekle
                        </button>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-bordered mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>Cihaz Adı</th>
                                    <th>Marka / Model</th>
                                    <th>Seri No</th>
                                    <th width="50">Sil</th>
                                </tr>
                            </thead>
                            <tbody id="selectedDevicesTable">
                            </tbody>
                        </table>
                        <div class="text-center p-3 text-muted" id="noDeviceMsg">Henüz cihaz seçilmedi.</div>
                    </div>
                </div>
            </div>

        </div>

        <div class="d-grid gap-2 d-md-flex justify-content-md-end mb-5">
            <button type="submit" class="btn btn-primary btn-lg shadow"><i class="fas fa-save me-2"></i> PLANI KAYDET</button>
        </div>
    </form>
</div>

{{-- CİHAZ SEÇİM MODALI --}}
<div class="modal fade" id="deviceModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Cihaz Ekle</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <select id="deviceSelect" class="form-select" multiple="multiple" data-placeholder="Cihaz adı, marka veya seri no arayın..." style="width:100%">
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                <button type="button" class="btn btn-success" id="btnAddDevice">Seçilenleri Ekle</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    
    // --- 1. TASARIM FONKSİYONLARI ---
    function formatDevice(data) {
        if (!data.id) return data.text;
        
        let calBadge = (data.cal === 'Geçerli') 
            ? '<span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Geçerli</span>' 
            : '<span class="badge bg-danger"><i class="fas fa-exclamation-triangle me-1"></i>Süresi Dolmuş</span>';

        return `
            <div class="d-flex flex-column py-1 border-bottom">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <strong class="text-dark" style="font-size: 0.95rem;">${data.name}</strong> 
                    ${calBadge}
                </div>
                <div class="d-flex justify-content-between text-muted" style="font-size: 0.85rem;">
                    <span><i class="fas fa-tag me-1"></i>Marka: <span class="fw-bold text-secondary">${data.brand}</span></span>
                    <span><i class="fas fa-barcode me-1"></i>Seri: <span class="fw-bold text-secondary">${data.serial}</span></span>
                </div>
            </div>
        `;
    }

    function formatDeviceSelection(data) {
        if (!data.id) return data.text;
        return data.name;
    }

    // --- 2. SELECT2 BAŞLATMA ---
    $('#deviceSelect').select2({
        theme: 'bootstrap-5',
        width: '100%',
        dropdownParent: $('#deviceModal'),
        closeOnSelect: false,
        ajax: {
            url: '{{ route('admin.devices.search') }}',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    term: params.term,
                    page: params.page || 1
                };
            },
            processResults: function (data, params) {
                params.page = params.page || 1;
                return {
                    results: data.results,
                    pagination: {
                        more: data.pagination.more
                    }
                };
            },
            cache: true
        },
        templateResult: formatDevice, 
        templateSelection: formatDeviceSelection, 
        escapeMarkup: function(m) { return m; } 
    });

    $('select:not(#deviceSelect)').select2({ theme: 'bootstrap-5', width: '100%' });

    // --- 3. TEKLİF DETAY AJAX ---
    $('#offerSelect').on('change', function() {
        var offerId = $(this).val();
        if(!offerId) return;

        $('#parametersTableBody').html('<tr><td colspan="2" class="text-center text-muted"><i class="fas fa-spinner fa-spin"></i> Yükleniyor...</td></tr>');
        $('#samplesTableBody').html('<tr><td colspan="2" class="text-center text-muted"><i class="fas fa-spinner fa-spin"></i> Yükleniyor...</td></tr>');
        
        var url = "{{ route('admin.planning.get-offer-details', ':id') }}".replace(':id', offerId);

        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            success: function(res) {
                $('#customerName').val(res.customer_name);
                $('#customerPhone').val(res.customer_phone);
                $('#customerCity').val(res.customer_city);

                let sampleRows = res.samples.length ? res.samples.map(s => `<tr><td><span class="badge bg-dark">${s.barcode}</span></td><td>${s.name}</td></tr>`).join('') : '<tr><td colspan="2" class="text-center text-warning">Numune yok.</td></tr>';
                $('#samplesTableBody').html(sampleRows);

                let paramRows = res.parameters.length ? res.parameters.map(p => `<tr><td>${p.name}</td><td>${p.method}</td></tr>`).join('') : '<tr><td colspan="2" class="text-center text-danger">Parametre yok.</td></tr>';
                $('#parametersTableBody').html(paramRows);
            }
        });
    });

    // --- 4. CİHAZ EKLEME ---
    $('#btnAddDevice').on('click', function() {
        var selectedData = $('#deviceSelect').select2('data');
        if(!selectedData.length) { alert('Cihaz seçin!'); return; }

        selectedData.forEach(function(item) {
            if(!item.id || $('#device-row-' + item.id).length) return;
            $('#selectedDevicesTable').append(`
                <tr id="device-row-${item.id}">
                    <input type="hidden" name="devices[]" value="${item.id}">
                    <td>${item.name}</td>
                    <td>${item.brand}</td>
                    <td>${item.serial}</td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-danger" onclick="removeDevice(${item.id})"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
            `);
        });

        $('#noDeviceMsg').hide();
        bootstrap.Modal.getInstance(document.getElementById('deviceModal')).hide();
        $('#deviceSelect').val(null).trigger('change');
    });

    window.removeDevice = function(id) {
        $('#device-row-' + id).remove();
        if(!$('#selectedDevicesTable tr').length) $('#noDeviceMsg').show();
    }
});

$('#toggleAllOffers').on('change', function() {
    let url = new URL(window.location.href);
    this.checked ? url.searchParams.set('show_all', '1') : url.searchParams.delete('show_all');
    window.location.href = url.href;
});
</script>
@endpush
