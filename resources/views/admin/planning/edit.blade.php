@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4 mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-edit me-2 text-warning"></i>Ölçüm Planını Düzenle
        </h1>
        <a href="{{ route('admin.planning.index') }}" class="btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left me-1"></i> Listeye Dön
        </a>
    </div>

    {{-- FORM BAŞLANGICI --}}
    <form action="{{ route('admin.planning.update', $plan->id) }}" method="POST">
        @csrf
        @method('PUT')
        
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
                            <input type="text" class="form-control bg-light" value="{{ $plan->plan_code }}" readonly disabled>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Plan Başlangıç: <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="start_date" class="form-control" value="{{ old('start_date', $plan->start_date->format('Y-m-d\\TH:i')) }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Plan Bitiş: <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="end_date" class="form-control" value="{{ old('end_date', $plan->end_date->format('Y-m-d\\TH:i')) }}" required>
                            </div>
                        </div>
                        
                        {{-- ÇOKLU PERSONEL SEÇİMİ --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Görevli Personeller: <span class="text-danger">*</span></label>
                            <select name="user_ids[]" class="form-select select2" multiple required>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" 
                                        {{-- Mevcut plandaki personelleri seçili getir --}}
                                        {{ $plan->users->contains($user->id) ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text text-muted">Birden fazla personel seçebilirsiniz.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small">Durum:</label>
                            <select name="status" class="form-select">
                                <option value="Planlandı" {{ old('status', $plan->status) == 'Planlandı' ? 'selected' : '' }}>Planlandı</option>
                                <option value="Devam Ediyor" {{ old('status', $plan->status) == 'Devam Ediyor' ? 'selected' : '' }}>Devam Ediyor</option>
                                <option value="Tamamlandı" {{ old('status', $plan->status) == 'Tamamlandı' ? 'selected' : '' }}>Tamamlandı</option>
                                <option value="İptal" {{ old('status', $plan->status) == 'İptal' ? 'selected' : '' }}>İptal</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Açıklama / Notlar:</label>
                            <textarea name="description" class="form-control" rows="4">{{ old('description', $plan->description) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ORTA KOLON: TEKLİF BİLGİLERİ --}}
            <div class="col-lg-4">
                <div class="card shadow mb-4 border-left-warning">
                    <div class="card-header py-3 bg-light">
                        <h6 class="m-0 font-weight-bold text-warning">TEKLİF BİLGİLERİ</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Teklif No Seç: <span class="text-danger">*</span></label>
                            <select name="offer_id" id="offerSelect" class="form-select select2" required>
                                <option value="">Teklif Seçiniz...</option>
                                @foreach($offers as $offer)
                                    <option value="{{ $offer->id }}" {{ old('offer_id', $plan->offer_id) == $offer->id ? 'selected' : '' }}>
                                        {{ $offer->offer_no }} - {{ $offer->customer->name ?? '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        {{-- Bu alanlar sayfa yüklenince JS ile dolacak --}}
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
                    </div>
                </div>
            </div>

            {{-- SAĞ KOLON: DİNAMİK LİSTELER (JS ile Dolacak) --}}
            <div class="col-lg-4">
                {{-- PARAMETRELER --}}
                <div class="card shadow mb-3">
                    <div class="card-header py-2 bg-light">
                        <h6 class="m-0 font-weight-bold text-secondary small">ÖLÇÜM PARAMETRELERİ</h6>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-sm table-striped mb-0 text-xs">
                            <thead><tr><th>Parametre</th><th>Metot</th></tr></thead>
                            <tbody id="parametersTableBody">
                                <tr><td colspan="2" class="text-center text-muted"><i class="fas fa-spinner fa-spin"></i> Yükleniyor...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- NUMUNELER --}}
                <div class="card shadow mb-3">
                    <div class="card-header py-2 bg-light">
                        <h6 class="m-0 font-weight-bold text-success small">NUMUNE & BARKOD LİSTESİ</h6>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-sm table-striped mb-0 text-xs">
                            <thead><tr><th>Barkod</th><th>Numune Tipi</th></tr></thead>
                            <tbody id="samplesTableBody">
                                <tr><td colspan="2" class="text-center text-muted"><i class="fas fa-spinner fa-spin"></i> Yükleniyor...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- ALT KISIM: CİHAZ SEÇİMİ --}}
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
            <th>Envanter No</th>
            <th width="50" class="text-center">Sil</th>
        </tr>
    </thead>
    <tbody id="selectedDevicesTable">
        {{-- MEVCUT CİHAZLARI LİSTELE --}}
        @foreach($plan->devices as $device)
        <tr id="device-row-{{ $device->id }}">
            <input type="hidden" name="devices[]" value="{{ $device->id }}">
            <td class="small fw-bold">{{ $device->name }}</td>
            <td>{{ $device->brand }} / {{ $device->model }}</td>
            <td>{{ $device->serial_no ?? '-' }}</td>
            <td><span class="badge bg-info text-dark">{{ $device->inventory_no ?? '-' }}</span></td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-danger py-0 px-2" onclick="removeDevice({{ $device->id }})">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
                        <div class="text-center p-3 text-muted" id="noDeviceMsg" style="{{ $plan->devices->count() > 0 ? 'display:none;' : '' }}">
                            Henüz cihaz seçilmedi.
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="d-grid gap-2 d-md-flex justify-content-md-end mb-5">
            <button type="submit" class="btn btn-warning btn-lg shadow text-white">
                <i class="fas fa-save me-2"></i> GÜNCELLE
            </button>
        </div>
    </form>
</div>

{{-- CİHAZ SEÇİM MODALI (Gelişmiş Versiyon) --}}
<div class="modal fade" id="deviceModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-success text-white py-3">
                <h5 class="modal-title fw-bold"><i class="fas fa-microscope me-2"></i>Cihaz Ekle</h5>
                <div class="form-check form-switch ms-auto me-3 mt-1">
                    <input class="form-check-input" type="checkbox" id="allowInUseDevices" style="cursor: pointer;">
                    <label class="form-check-label text-white small" for="allowInUseDevices" style="cursor: pointer;">Plandaki Cihazları Seçilebilir Yap</label>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body bg-light">
                
                {{-- ÖLÇÜM KAPSAMI FİLTRESİ --}}
                <div class="mb-3 p-2 bg-white border rounded shadow-sm">
                    <label class="form-label small fw-bold text-secondary mb-1"><i class="fas fa-filter me-1"></i> Ölçüm Kapsamı / Kapasite Filtresi (Opsiyonel)</label>
                    <select id="scopeFilter" class="form-select select2-modal-filter">
                        <option value="">Tümü (Filtresiz)</option>
                        @php
                            $scopes = \App\Models\Device::whereNotNull('measurement_scope')
                                        ->where('measurement_scope', '!=', '')
                                        ->distinct()
                                        ->pluck('measurement_scope');
                        @endphp
                        @foreach($scopes as $scope)
                            <option value="{{ $scope }}">{{ $scope }}</option>
                        @endforeach
                    </select>
                </div>

                <select id="deviceSelect" class="form-select" multiple="multiple" data-placeholder="Cihaz adı, marka, model, seri no veya envanter no arayın..." style="width:100%">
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
@push('scripts')
<style>
    /* Select2 dropdown yüksekliğini zorunlu olarak artırır */
    .select2-container--bootstrap-5 .select2-results > .select2-results__options {
        max-height: 400px !important;
    }
</style>
<script>
$(document).ready(function() {
    
    // --- 1. CİHAZ LİSTESİ TASARIMI (GELİŞMİŞ FORMAT) ---
    function formatDevice(data) {
        if (!data.id) return data.text;
        
        let calBadge = (data.cal === 'Geçerli') 
            ? '<span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Geçerli</span>' 
            : '<span class="badge bg-danger"><i class="fas fa-exclamation-triangle me-1"></i>Süresi Dolmuş</span>';

        // Planda Kullanım Durumu Kontrolü
        let allowInUse = $('#allowInUseDevices').is(':checked');
        let isBusy = data.in_use_count > 0;
        
        // Switch kapalıysa ve cihaz meşgulse kırmızı, soluk ve uyarıcı yap
        let opacity = (isBusy && !allowInUse) ? '0.5' : '1'; 
        let titleColor = (isBusy && !allowInUse) ? 'text-danger fw-bold' : 'text-dark'; 
        
        // Cihaz meşgulse kırmızı rozet ekle
        let busyBadge = isBusy 
            ? `<span class="badge bg-danger ms-2"><i class="fas fa-lock me-1"></i>${data.in_use_count} Planda Kullanımda</span>`
            : '';

        return `
            <div class="d-flex flex-column py-1 border-bottom" style="opacity: ${opacity}; transition: opacity 0.2s;">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <div>
                        <strong class="${titleColor}" style="font-size: 0.95rem;">${data.name}</strong> 
                        ${busyBadge}
                    </div>
                    ${calBadge}
                </div>
                <div class="d-flex justify-content-between text-muted mb-1" style="font-size: 0.85rem;">
                    <span><i class="fas fa-tag me-1"></i>Marka: <span class="fw-bold text-secondary">${data.brand}</span></span>
                    <span><i class="fas fa-barcode me-1"></i>Seri: <span class="fw-bold text-secondary">${data.serial || '-'}</span></span>
                </div>
                <div class="text-muted" style="font-size: 0.80rem;">
                    <span><i class="fas fa-box me-1"></i>Env No: <span class="fw-bold text-primary">${data.inventory || '-'}</span></span>
                </div>
            </div>
        `;
    }

    function formatDeviceSelection(data) {
        if (!data.id) return data.text;
        return data.name;
    }

    // --- 2. SELECT2 BAŞLATMA (AJAX) ---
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
                    page: params.page || 1,
                    start_date: $('input[name="start_date"]').val(),
                    end_date: $('input[name="end_date"]').val(),
                    scope: $('#scopeFilter').val()
                };
            },
            processResults: function (data, params) {
                params.page = params.page || 1;
                return {
                    results: data.results,
                    pagination: { more: data.pagination.more }
                };
            },
            cache: true
        },
        templateResult: formatDevice, 
        templateSelection: formatDeviceSelection, 
        escapeMarkup: function(m) { return m; } 
    });

    // Filtre Select2 Tasarımı
    $('.select2-modal-filter').select2({
        dropdownParent: $('#deviceModal'),
        theme: 'bootstrap-5',
        width: '100%'
    });

    // Kapsam Filtresi değiştiğinde seçili olanları SİLMEDEN aramayı yenile
    $('#scopeFilter').on('change', function() {
        if ($('#deviceSelect').data('select2') && $('#deviceSelect').data('select2').isOpen()) {
            $('#deviceSelect').select2('close').select2('open');
        }
    });

    // --- SEÇİMİ ENGELLEME VE UYARI ---
    $('#deviceSelect').on('select2:selecting', function(e) {
        var data = e.params.args.data;
        var allowInUse = $('#allowInUseDevices').is(':checked');
        
        if (data.in_use_count > 0 && !allowInUse) {
            e.preventDefault(); 
        }
    });

    $('#allowInUseDevices').on('change', function() {
        if ($('#deviceSelect').data('select2') && $('#deviceSelect').data('select2').isOpen()) {
            $('#deviceSelect').select2('close').select2('open');
        }
    });

    // Normal selectler için
    $('select:not(#deviceSelect)').select2({ theme: 'bootstrap-5', width: '100%' });

    // --- 3. SEÇİLEN CİHAZLARI TABLOYA EKLEME ---
    $('#btnAddDevice').on('click', function() {
        var selectedData = $('#deviceSelect').select2('data');
        if(!selectedData.length) { alert('Cihaz seçin!'); return; }

        selectedData.forEach(function(item) {
            if(!item.id || $('#device-row-' + item.id).length) return; 
            
            $('#selectedDevicesTable').append(`
                <tr id="device-row-${item.id}">
                    <input type="hidden" name="devices[]" value="${item.id}">
                    <td class="small fw-bold">${item.name}</td>
                    <td>${item.brand}</td>
                    <td>${item.serial || '-'}</td>
                    <td><span class="badge bg-info text-dark">${item.inventory || '-'}</span></td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-danger py-0 px-2" onclick="removeDevice(${item.id})"><i class="fas fa-trash"></i></button>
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

    // --- 4. TEKLİF DETAYLARINI GETİRME (AJAX) ---
    function fetchOfferDetails(offerId) {
        $('#parametersTableBody').html('<tr><td colspan="2" class="text-center text-muted"><i class="fas fa-spinner fa-spin"></i> Yükleniyor...</td></tr>');
        $('#samplesTableBody').html('<tr><td colspan="2" class="text-center text-muted"><i class="fas fa-spinner fa-spin"></i> Yükleniyor...</td></tr>');
        
        if(offerId) {
            var url = "{{ route('admin.planning.get-offer-details', ':id') }}".replace(':id', offerId);

            $.ajax({
                url: url, type: 'GET', dataType: 'json',
                success: function(res) {
                    $('#customerName').val(res.customer_name);
                    $('#customerPhone').val(res.customer_phone);
                    $('#customerCity').val(res.customer_city);

                    let sampleRows = '';
                    if(res.samples && res.samples.length > 0) {
                        res.samples.forEach(s => {
                            sampleRows += `<tr><td><span class="badge bg-dark">${s.barcode}</span></td><td>${s.name}</td></tr>`;
                        });
                    } else { sampleRows = '<tr><td colspan="2" class="text-center text-warning">Numune bulunamadı.</td></tr>'; }
                    $('#samplesTableBody').html(sampleRows);

                    let paramRows = '';
                    if(res.parameters && res.parameters.length > 0) {
                        res.parameters.forEach(p => {
                            paramRows += `<tr><td>${p.name}</td><td>${p.method}</td></tr>`;
                        });
                    } else { paramRows = '<tr><td colspan="2" class="text-center text-danger">Parametre bulunamadı.</td></tr>'; }
                    $('#parametersTableBody').html(paramRows);
                },
                error: function(e) {
                    alert("Veriler çekilemedi!");
                    $('#parametersTableBody, #samplesTableBody').html('<tr><td colspan="2" class="text-center text-danger">Hata!</td></tr>');
                }
            });
        }
    }

    // Select değişince çalıştır
    $('#offerSelect').on('change', function() {
        fetchOfferDetails($(this).val());
    });

    // Sayfa Yüklendiğinde Mevcut Teklifi Çek
    if ($('#offerSelect').val()) {
        fetchOfferDetails($('#offerSelect').val());
    }

});
</script>
@endpush
