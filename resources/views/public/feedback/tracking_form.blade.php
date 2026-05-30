<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Durum Sorgulama - Laboratuvar QMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #eef2f6; display: flex; align-items: center; justify-content: center; height: 100vh; font-family: 'Segoe UI', sans-serif; }
        .tracking-card { width: 100%; max-width: 500px; border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); background: white; overflow: hidden; }
        .card-header { background: #3b82f6; color: white; padding: 2rem; text-align: center; border: none; }
        .btn-track { background: #3b82f6; border: none; padding: 12px; font-weight: 600; transition: 0.3s; }
        .btn-track:hover { background: #2563eb; }
    </style>
</head>
<body>

    <div class="tracking-card">
        <div class="card-header">
            <i class="fas fa-search-location fa-3x mb-3 text-white-50"></i>
            <h4 class="fw-bold mb-1">Durum Sorgulama</h4>
            <p class="mb-0 text-white-50 small">Talep veya şikayetinizin son durumunu öğrenin.</p>
        </div>
        <div class="card-body p-4">
            
            @if($errors->any())
                <div class="alert alert-danger shadow-sm border-0">
                    <i class="fas fa-exclamation-circle me-2"></i> {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('public.feedback.track') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="form-label text-muted fw-bold small text-uppercase">Takip Kodu</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-barcode text-muted"></i></span>
                        <input type="text" name="tracking_code" class="form-control bg-light border-start-0" 
                               placeholder="Örn: FB-2026-FNWGGF" required autofocus value="{{ old('tracking_code') }}">
                    </div>
                    <div class="form-text mt-2">Size verilen <b>FB-YYYY-XXXXXX</b> formatındaki kodu giriniz.</div>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-track btn-lg text-white shadow-sm">
                        SORGULA <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                </div>
            </form>
        </div>
        <div class="card-footer bg-light text-center py-3 small text-muted border-top-0">
            &copy; {{ date('Y') }} Kalite Yönetim Sistemi
        </div>
    </div>

</body>
</html>