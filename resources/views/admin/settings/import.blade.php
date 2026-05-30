@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    {{-- Genel Hata ve Başarı Mesajları (En Üste Koymak Daha İyi) --}}
    @if(session('success'))
        <div class="alert alert-success fw-bold"><i class="fas fa-check-circle me-1"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger fw-bold"><i class="fas fa-exclamation-circle me-1"></i> {{ session('error') }}</div>
    @endif

    <div class="row">
        {{-- ================= 1. MÜŞTERİ IMPORT KARTI ================= --}}
        <div class="col-md-6 mb-4">
            <div class="card h-100 border-primary shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0"><i class="fas fa-users me-2"></i> Müşteri Listesi İçe Aktar</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.settings.import.customers') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group mb-3">
                            <label class="fw-bold mb-1" for="customer_excel">Excel Dosyası (.xlsx, .csv)</label>
                            <input type="file" name="file" class="form-control" id="customer_excel" accept=".xlsx, .xls, .csv" required>
                            <small class="text-muted d-block mt-1">Lütfen Müşteri import formatına uygun dosyayı seçin.</small>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 fw-bold">
                            <i class="fas fa-upload me-1"></i> Müşterileri Aktar
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- ================= 2. KİMYASAL IMPORT KARTI ================= --}}
        <div class="col-md-6 mb-4">
            <div class="card h-100 border-info shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="card-title mb-0"><i class="fas fa-flask me-2"></i> Kimyasal & Malzeme İçe Aktar</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info py-2 mb-3 small">
                        <strong>Gerekli Başlıklar:</strong> tam_adi, cas_no, uretici_firma, lot_no, saklama_kosulu, raf_no, son_kullanma_tarihi
                    </div>
                    <form action="{{ route('admin.settings.import.chemicals') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group mb-3">
                            <label class="fw-bold mb-1" for="chemical_excel">Excel Dosyası (.xlsx, .csv)</label>
                            <input type="file" name="file" class="form-control" id="chemical_excel" accept=".xlsx, .xls, .csv" required>
                            <small class="text-muted d-block mt-1">Stok Kodları (SKU) sistem tarafından otomatik üretilecektir.</small>
                        </div>
                        <button type="submit" class="btn btn-info text-white w-100 fw-bold">
                            <i class="fas fa-upload me-1"></i> Kimyasalları Aktar
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
    </div>
</div>
@endsection