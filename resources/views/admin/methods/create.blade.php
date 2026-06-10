@extends('layouts.admin')
@section('title', 'Yeni Metot Ekle')

@section('content')
<div class="container-fluid px-4 mt-4">
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-primary text-white d-flex justify-content-between align-items-center">
            <h6 class="m-0 fw-bold">Yeni Metot & Protokol Tanımla</h6>
            <a href="{{ route('admin.methods.index') }}" class="btn btn-sm btn-light text-primary fw-bold">
                <i class="fas fa-arrow-left me-1"></i> Listeye Dön
            </a>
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

            <form action="{{ route('admin.methods.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Metot Kodu <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control" required placeholder="Örn: M-001">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Metot Adı <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="Örn: Su Analizi Metodu">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Analiz Tekniği</label>
                        <input type="text" name="technique" class="form-control" placeholder="Örn: Titrimetrik">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold">Doküman Tarihi</label>
                        <input type="date" name="document_date" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Son Revizyon Tarihi</label>
                        <input type="date" name="last_revision_date" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Deney Alanı</label>
                        <input type="text" name="experiment_area" class="form-control" placeholder="Örn: Kimya Laboratuvarı">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Takip Yöntemi</label>
                        <input type="text" name="tracking_method" class="form-control" placeholder="Örn: Aylık Kontrol">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Kontrol Tarihi</label>
                        <input type="date" name="control_date" class="form-control">
                    </div>
                    <div class="col-md-3">
    <label class="form-label fw-bold">Kontrol Eden</label>
    <select name="controlled_by" class="form-select">
        <option value="">Personel Seçiniz...</option>
        @foreach($users as $user)
            <option value="{{ $user->name }}" {{ old('controlled_by') == $user->name ? 'selected' : '' }}>
                {{ $user->name }}
            </option>
        @endforeach
    </select>
</div>
                    
                    <div class="col-md-12">
                        <label class="form-label fw-bold">Kısa Açıklama / Amaç</label>
                        <textarea name="description" id="editor_description" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-bold text-danger">Uygulama Prosedürü</label>
                        <textarea name="procedure" id="editor_procedure" class="form-control" rows="10"></textarea>
                    </div>

                    {{-- YENİ: PDF DOSYA YÜKLEME ALANI --}}
                    <div class="col-md-12 mt-3">
                        <label class="form-label fw-bold text-primary">
                            <i class="fas fa-file-pdf me-1"></i> Uygulama Prosedürü PDF Dosyası (Opsiyonel)
                        </label>
                        <input type="file" name="procedure_pdf" class="form-control" accept=".pdf">
                        <div class="form-text">Mevcut prosedürü dijital doküman olarak doğrudan PDF formatında yükleyebilirsiniz (Maksimum 5MB).</div>
                    </div>

                    <div class="col-12"><hr></div>

                    {{-- YENİ: DİNAMİK CİHAZ VE KİMYASAL SEÇİM ALANLARI --}}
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
                                        {{-- Seçilen cihazlar buraya ajax/js ile eklenecek --}}
                                    </tbody>
                                </table>
                                <div class="text-center p-3 text-muted small" id="noDeviceMsg">Henüz cihaz seçilmedi.</div>
                            </div>
                        </div>
                    </div>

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
                                        {{-- Seçilen kimyasallar buraya ajax/js ile eklenecek --}}
                                    </tbody>
                                </table>
                                <div class="text-center p-3 text-muted small" id="noChemicalMsg">Henüz kimyasal seçilmedi.</div>
                            </div>
                        </div>
                    </div>

                </div>
                
                <hr class="mt-4">
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary px-5 fw-bold shadow-sm">
                        <i class="fas fa-save me-1"></i> TASLAK OLARAK KAYDET
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODALLAR (Formun dışında olmalı ki submit işlemlerini karıştırmasın) --}}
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
{{-- CKEditor CDN --}}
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
                // Eğer daha önce eklendiyse tekrar ekleme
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
                // Material arama route'unun adını projenize göre (örn: admin.materials.search) düzeltebilirsiniz.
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

        // Eski Hali: <td><span class="badge bg-light text-dark border">${item.sku || d.cas_no || '-'}</span></td>
// Yeni Hali:
$('#btnAddChemical').on('click', function() {
    var selectedData = $('#chemicalSelect').select2('data');
    if(!selectedData.length) return;

    selectedData.forEach(function(item) {
        if(!item.id || $('#chemical-row-' + item.id).length) return;
        
        $('#selectedChemicalsTable').append(`
            <tr id="chemical-row-${item.id}">
                <input type="hidden" name="chemicals[]" value="${item.id}">
                <td><small class="fw-bold">${item.name}</small></td>
                <td><span class="badge bg-light text-dark border">${item.sku || item.cas_no || '-'}</span></td> <td class="text-center">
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