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
            <form action="{{ route('admin.methods.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Metot Kodu <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Metot Adı <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Analiz Tekniği</label>
                        <input type="text" name="technique" class="form-control">
                    </div>

                    <!-- YENİ ALANLAR -->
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
                        <input type="text" name="experiment_area" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Takip Yöntemi</label>
                        <input type="text" name="tracking_method" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Kontrol Tarihi</label>
                        <input type="date" name="control_date" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Kontrol Eden</label>
                        <input type="text" name="controlled_by" class="form-control">
                    </div>
                    
                    <div class="col-md-12">
                        <label class="form-label fw-bold">Kısa Açıklama / Amaç</label>
                        <textarea name="description" id="editor_description" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-bold text-danger">Uygulama Prosedürü</label>
                        <textarea name="procedure" id="editor_procedure" class="form-control" rows="10"></textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Gerekli Cihaz & Ekipmanlar</label>
                        <textarea name="equipment_needs" class="form-control" rows="4"></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Kimyasal & Sarf Malzemeler</label>
                        <textarea name="chemical_needs" class="form-control" rows="4"></textarea>
                    </div>
                </div>
                
                <hr class="mt-4">
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary px-5 fw-bold">
                        <i class="fas fa-save me-1"></i> TASLAK OLARAK KAYDET
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
{{-- CKEditor CDN --}}
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
    // Açıklama Alanı için Editör
    ClassicEditor
        .create(document.querySelector('#editor_description'), {
            toolbar: [ 'heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote' ],
            height: '150px'
        })
        .catch(error => { console.error(error); });

    // Prosedür Alanı için Editör (Daha detaylı toolbar)
    ClassicEditor
        .create(document.querySelector('#editor_procedure'), {
            toolbar: [ 'heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', '|', 'outdent', 'indent', '|', 'insertTable', 'blockQuote', 'undo', 'redo' ]
        })
        .catch(error => { console.error(error); });
</script>
@endpush