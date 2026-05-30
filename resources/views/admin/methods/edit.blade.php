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
            
            @if($method->status == 'Published')
                <div class="alert alert-danger">
                    <i class="fas fa-lock me-2"></i> Bu metot yayında olduğu için düzenlenemez. Lütfen "Yeni Revizyon" oluşturun.
                </div>
            @else

            <form action="{{ route('admin.methods.update', $method->id) }}" method="POST">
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
                    {{-- Metot Adı Yanına Eklenebilir --}}
<div class="col-md-3">
    <label class="form-label fw-bold">Analiz Tekniği</label>
    <input type="text" name="technique" class="form-control" placeholder="Örn: Gravimetrik, Volumetrik, ICP-MS..." value="{{ $method->technique ?? '' }}">
</div>
                    
                    <div class="col-md-12">
                        <label class="form-label fw-bold">Kısa Açıklama / Amaç</label>
                        <textarea name="description" id="editor_description" class="form-control" rows="3">{!! $method->description !!}</textarea>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-bold text-danger">Uygulama Prosedürü</label>
                        <textarea name="procedure" id="editor_procedure" class="form-control" rows="10">{!! $method->procedure !!}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Gerekli Cihaz & Ekipmanlar</label>
                        <textarea name="equipment_needs" class="form-control" rows="4">{{ $method->equipment_needs }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Kimyasal & Sarf Malzemeler</label>
                        <textarea name="chemical_needs" class="form-control" rows="4">{{ $method->chemical_needs }}</textarea>
                    </div>
                </div>
                
                <hr class="mt-4">
                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.methods.index') }}" class="btn btn-secondary fw-bold">İPTAL</a>
                    
                    <div>
                        <button type="submit" name="submit_action" value="save" class="btn btn-primary fw-bold me-2">
                            <i class="fas fa-save me-1"></i> TASLAK KAYDET
                        </button>
                        <button type="submit" name="submit_for_approval" value="1" class="btn btn-success fw-bold text-white">
                            <i class="fas fa-check-circle me-1"></i> KAYDET VE ONAYA GÖNDER
                        </button>
                    </div>
                </div>
            </form>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
    ClassicEditor.create(document.querySelector('#editor_description'), { toolbar: [ 'heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList' ] }).catch(error => { console.error(error); });
    ClassicEditor.create(document.querySelector('#editor_procedure'), { toolbar: [ 'heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', '|', 'outdent', 'indent', '|', 'insertTable', 'blockQuote', 'undo', 'redo' ] }).catch(error => { console.error(error); });
</script>
@endpush