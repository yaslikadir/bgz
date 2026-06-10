@extends('layouts.admin')
@section('title', 'Metot Düzenle')

@section('content')
<div class="container-fluid px-4 mt-4">
    <div class="card shadow mb-4 border-left-warning">
        <div class="card-header py-3 bg-warning d-flex justify-content-between align-items-center">
            <h6 class="m-0 fw-bold text-dark">
                <i class="fas fa-edit me-2"></i>Metot Düzenle (v{{ $method->version }})
            </h6>
            <span class="badge bg-dark text-white">{{ $method->status }}</span>
        </div>
        <div class="card-body">
            
            {{-- Hata Bildirimleri --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if($method->status == 'Published')
                <div class="alert alert-danger">
                    <i class="fas fa-lock me-2"></i> Bu metot yayında olduğu için düzenlenemez. Lütfen "Yeni Revizyon" oluşturun.
                </div>
            @else

            <form action="{{ route('admin.methods.update', $method->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Metot Kodu</label>
                        <input type="text" class="form-control bg-light" value="{{ $method->code }}" readonly>
                        <div class="form-text">Kod değiştirilemez.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Metot Adı <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ $method->name }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Analiz Tekniği</label>
                        <input type="text" name="technique" class="form-control" placeholder="Örn: Gravimetrik" value="{{ $method->technique }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold">Doküman Tarihi</label>
                        <input type="date" name="document_date" class="form-control" value="{{ $method->document_date }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Son Revizyon Tarihi</label>
                        <input type="date" name="last_revision_date" class="form-control" value="{{ $method->last_revision_date }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Deney Alanı</label>
                        <input type="text" name="experiment_area" class="form-control" value="{{ $method->experiment_area }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Takip Yöntemi</label>
                        <input type="text" name="tracking_method" class="form-control" value="{{ $method->tracking_method }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Kontrol Tarihi</label>
                        <input type="date" name="control_date" class="form-control" value="{{ $method->control_date }}">
                    </div>
                    <div class="col-md-3">
    <label class="form-label fw-bold">Kontrol Eden</label>
    <select name="controlled_by" class="form-select">
        <option value="">Personel Seçiniz...</option>
        @foreach($users as $user)
            <option value="{{ $user->name }}" {{ (old('controlled_by', $method->controlled_by) == $user->name) ? 'selected' : '' }}>
                {{ $user->name }}
            </option>
        @endforeach
    </select>
</div>
                    
                    <div class="col-md-12">
                        <label class="form-label fw-bold">Kısa Açıklama / Amaç</label>
                        <textarea name="description" id="editor_description" class="form-control" rows="3">{!! $method->description !!}</textarea>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-bold text-danger">Uygulama Prosedürü</label>
                        <textarea name="procedure" id="editor_procedure" class="form-control" rows="10">{!! $method->procedure !!}</textarea>
                    </div>

                    {{-- DİJİTAL DOSYA ALANI (PDF) --}}
                    <div class="col-md-12 mt-3">
                        <label class="form-label fw-bold text-primary">
                            <i class="fas fa-file-pdf me-1"></i> Uygulama Prosedürü PDF Dosyası
                        </label>
                        @if($method->procedure_pdf)
                            <div class="mb-2">
                                <a href="{{ asset('storage/' . $method->procedure_pdf) }}" target="_blank" class="btn btn-sm btn-danger shadow-sm">
                                    <i class="fas fa-file-pdf me-1"></i> Mevcut Dosyayı Görüntüle
                                </a>
                            </div>
                        @endif
                        <input type="file" name="procedure_pdf" class="form-control" accept=".pdf">
                        <div class="form-text">Yeni bir dosya yüklerseniz eski dosya değiştirilecektir (Maksimum 5MB).</div>
                    </div>

                    <div class="col-12"><hr></div>

                    {{-- DİNAMİK CİHAZ VE KİMYASAL SEÇİM ALANLARI --}}
                    <!-- DİNAMİK CİHAZ SEÇİMİ -->
                    <div class="col-md-6">
                        <div class="card shadow-sm border-left-success h-100">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center py-2">
                                <h6 class="m-0 fw-bold text-success small"><i class="fas fa-microscope me-1"></i> Gerekli Cihaz & Ekipmanlar</h6>
                                <button type="button" class="btn btn-sm btn-success py-0" data-bs-toggle="modal" data-bs-target="#deviceModal">
                                    <i class="fas fa-plus"></i> Ekle
                                </button>
                            </div>
                            <div class="card-body p-0" style="max-height: 250px; overflow-y: auto;">
                                <table class="table table-sm table-bordered mb-0 text-xs">
                                    <thead class="bg-light position-sticky top-0">
                                        <tr>
                                            <th>Cihaz Adı</th>
                                            <th>Envanter No</th>
                                            <th width="40" class="text-center">Sil</th>
                                        </tr>
                                    </thead>
                                    <tbody id="selectedDevicesTable">
                                        @foreach($method->devices as $dev)
                                        <tr id="device-row-{{ $dev->id }}">
                                            <input type="hidden" name="devices[]" value="{{ $dev->id }}">
                                            <td><small class="fw-bold">{{ $dev->name }}</small></td>
                                            <td><span class="badge bg-light text-dark border">{{ $dev->inventory_no ?? '-' }}</span></td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-sm btn-link text-danger py-0" onclick="removeDevice({{ $dev->id }})">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <div class="text-center p-3 text-muted small" id="noDeviceMsg" style="{{ $method->devices->count() > 0 ? 'display: none;' : '' }}">Henüz cihaz seçilmedi.</div>
                            </div>
                        </div>
                    </div>

                    <!-- DİNAMİK KİMYASAL SEÇİMİ -->
                    <div class="col-md-6">
                        <div class="card shadow-sm border-left-info h-100">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center py-2">
                                <h6 class="m-0 fw-bold text-info small"><i class="fas fa-vial me-1"></i> Kimyasal & Sarf Malzemeler</h6>
                                <button type="button" class="btn btn-sm btn-info text-white py-0" data-bs-toggle="modal" data-bs-target="#chemicalModal">
                                    <i class="fas fa-plus"></i> Ekle
                                </button>
                            </div>
                            <div class="card-body p-0" style="max-height: 250px; overflow-y: auto;">
                                <table class="table table-sm table-bordered mb-0 text-xs">
                                    <thead class="bg-light position-sticky top-0">
                                        <tr>
                                            <th>Malzeme Adı</th>
                                            <th>Stok/CAS No</th>
                                            <th width="40" class="text-center">Sil</th>
                                        </tr>
                                    </thead>
                                    <tbody id="selectedChemicalsTable">
                                        @foreach($method->materials as $mat)
                                        <tr id="chemical-row-{{ $mat->id }}">
                                            <input type="hidden" name="chemicals[]" value="{{ $mat->id }}">
                                            <td><small class="fw-bold">{{ $mat->name }}</small></td>
                                            <td><span class="badge bg-light text-dark border">{{ $mat->sku ?? $mat->cas_no ?? '-' }}</span></td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-sm btn-link text-danger py-0" onclick="removeChemical({{ $mat->id }})">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <div class="text-center p-3 text-muted small" id="noChemicalMsg" style="{{ $method->materials->count() > 0 ? 'display: none;' : '' }}">Henüz kimyasal seçilmedi.</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <hr class="mt-4">
                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.methods.index') }}" class="btn btn-secondary fw-bold shadow-sm">İPTAL</a>
                    
                    <div>
                        <button type="submit" name="submit_action" value="save" class="btn btn-primary fw-bold me-2 shadow-sm">
                            <i class="fas fa-save me-1"></i> TASLAK KAYDET
                        </button>
                        <button type="submit" name="submit_for_approval" value="1" class="btn btn-success fw-bold text-white shadow-sm">
                            <i class="fas fa-check-circle me-1"></i> KAYDET VE ONAYA GÖNDER
                        </button>
                    </div>
                </div>
            </form>
            @endif
        </div>
    </div>
</div>

{{-- MODALLAR (Formun dışında olmalı) --}}
<!-- CİHAZ EKLEME MODALI -->
<div class="modal fade" id="deviceModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white py-2">
                <h5 class="modal-title small fw-bold"><i class="fas fa-microscope me-1"></i> Cihaz Ekle</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2 text-muted small">Aramak için cihaz adı, marka, model veya envanter no yazın.</div>
                <select id="deviceSelect" class="form-select" multiple="multiple" style="width:100%"></select>
            </div>
            <div class="modal-footer py-1">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kapat</button>
                <button type="button" class="btn btn-success btn-sm" id="btnAddDevice">Seçilenleri Tabloya Ekle</button>
            </div>
        </div>
    </div>
</div>

<!-- KİMYASAL EKLEME MODALI -->
<div class="modal fade" id="chemicalModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-info text-white py-2">
                <h5 class="modal-title small fw-bold"><i class="fas fa-vial me-1"></i> Kimyasal / Sarf Malzeme Ekle</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2 text-muted small">Aramak için malzeme adı veya stok/CAS no yazın.</div>
                <select id="chemicalSelect" class="form-select" multiple="multiple" style="width:100%"></select>
            </div>
            <div class="modal-footer py-1">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kapat</button>
                <button type="button" class="btn btn-info text-white btn-sm" id="btnAddChemical">Seçilenleri Tabloya Ekle</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

<script>
    $(document).ready(function() {
        // --- 1. CKEDITOR BAŞLATMA ---
        ClassicEditor
            .create(document.querySelector('#editor_description'), {
                toolbar: [ 'heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote' ],
                height: '150px'
            })
            .catch(error => { console.error(error); });

        ClassicEditor
            .create(document.querySelector('#editor_procedure'), {
                toolbar: [ 'heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', '|', 'outdent', 'indent', '|', 'insertTable', 'blockQuote', 'undo', 'redo' ]
            })
            .catch(error => { console.error(error); });

        // --- 2. CİHAZ SEÇİMİ (SELECT2 & AJAX) ---
        $('#deviceSelect').select2({
            theme: 'bootstrap-5',
            dropdownParent: $('#deviceModal'),
            closeOnSelect: false,
            placeholder: "Cihaz Arayın...",
            ajax: {
                url: '{{ route("admin.devices.search") }}',
                dataType: 'json',
                delay: 250,
                data: function (params) { 
                    return { term: params.term, page: params.page || 1 }; 
                },
                processResults: function (data) { 
                    return { results: data.results, pagination: { more: data.pagination.more } }; 
                },
                cache: true
            },
            templateResult: function(d) { 
                return d.id ? $(`<div><strong>${d.name}</strong> <br><small class="text-muted">Env No: ${d.inventory || '-'}</small></div>`) : d.text; 
            },
            templateSelection: function(d) { 
                return d.name || d.text; 
            },
            escapeMarkup: function(m) { return m; }
        });

        // Tabloya Cihaz Ekleme Butonu Tetikleyicisi
        $('#btnAddDevice').on('click', function() {
            var selectedData = $('#deviceSelect').select2('data');
            if(!selectedData.length) return;

            selectedData.forEach(function(item) {
                if(!item.id || $('#device-row-' + item.id).length) return;
                
                $('#selectedDevicesTable').append(`
                    <tr id="device-row-${item.id}">
                        <input type="hidden" name="devices[]" value="${item.id}">
                        <td><small class="fw-bold">${item.name}</small></td>
                        <td><span class="badge bg-light text-dark border">${item.inventory || '-'}</span></td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-link text-danger py-0" onclick="removeDevice(${item.id})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `);
            });
            
            $('#noDeviceMsg').hide();
            bootstrap.Modal.getInstance(document.getElementById('deviceModal')).hide();
            $('#deviceSelect').val(null).trigger('change');
        });

        // --- 3. KİMYASAL SEÇİMİ (SELECT2 & AJAX) ---
        $('#chemicalSelect').select2({
            theme: 'bootstrap-5',
            dropdownParent: $('#chemicalModal'),
            closeOnSelect: false,
            placeholder: "Kimyasal Arayın...",
            ajax: {
                url: '{{ route("admin.materials.search") }}',
                dataType: 'json',
                delay: 250,
                data: function (params) { 
                    return { term: params.term, page: params.page || 1 }; 
                },
                processResults: function (data) { 
                    return { results: data.results, pagination: { more: data.pagination.more } }; 
                },
                cache: true
            },
            templateResult: function(d) { 
                return d.id ? $(`<div><strong>${d.name}</strong> <br><small class="text-muted">Stok/CAS: ${d.sku || d.cas_no || '-'}</small></div>`) : d.text; 
            },
            templateSelection: function(d) { 
                return d.name || d.text; 
            },
            escapeMarkup: function(m) { return m; }
        });

        // Tabloya Kimyasal Ekleme Butonu Tetikleyicisi
        $('#btnAddChemical').on('click', function() {
            var selectedData = $('#chemicalSelect').select2('data');
            if(!selectedData.length) return;

            selectedData.forEach(function(item) {
                if(!item.id || $('#chemical-row-' + item.id).length) return;
                
                $('#selectedChemicalsTable').append(`
                    <tr id="chemical-row-${item.id}">
                        <input type="hidden" name="chemicals[]" value="${item.id}">
                        <td><small class="fw-bold">${item.name}</small></td>
                        <td><span class="badge bg-light text-dark border">${item.sku || d.cas_no || '-'}</span></td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-link text-danger py-0" onclick="removeChemical(${item.id})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `);
            });
            
            $('#noChemicalMsg').hide();
            bootstrap.Modal.getInstance(document.getElementById('chemicalModal')).hide();
            $('#chemicalSelect').val(null).trigger('change');
        });

        // Tablodan Cihaz Silme Fonksiyonu
        window.removeDevice = function(id) {
            $('#device-row-' + id).remove();
            if(!$('#selectedDevicesTable tr').length) $('#noDeviceMsg').show();
        };

        // Tablodan Kimyasal Silme Fonksiyonu
        window.removeChemical = function(id) {
            $('#chemical-row-' + id).remove();
            if(!$('#selectedChemicalsTable tr').length) $('#noChemicalMsg').show();
        };
    });
</script>
@endpush