<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Aktivasyonu Gerekli</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f2f6fc; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .lock-card { max-width: 500px; width: 100%; border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .icon-circle { width: 80px; height: 80px; background: #e7f1ff; color: #0d6efd; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 35px; margin: -40px auto 20px; border: 5px solid white; }
    </style>
</head>
<body>

<div class="card lock-card">
    <div class="card-body p-5 text-center">
        <div class="icon-circle">
            <i class="fas fa-lock"></i>
        </div>
        <h4 class="fw-bold mb-3">Sistem Lisansı Gerekli</h4>
        
        @if(session('error'))
            <div class="alert alert-danger small py-2">{{ session('error') }}</div>
        @else
            <p class="text-muted small mb-4">Bu yazılımı kullanmaya devam etmek için lütfen Kadir Yaşlı tarafından size sağlanan geçerli lisans anahtarını giriniz.</p>
        @endif

        <form action="{{ route('license.verify') }}" method="POST">
            @csrf
            <div class="mb-3 text-start">
                <label class="small fw-bold mb-1">Lisans Anahtarı</label>
                <input type="text" name="license_key" class="form-control form-control-lg text-uppercase font-monospace text-center" placeholder="XXXX-XXXX-XXXX-XXXX" required>
            </div>
            <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold">
                <i class="fas fa-key me-2"></i> LİSANSI DOĞRULA VE BAŞLAT
            </button>
        </form>
    </div>
</div>

</body>
</html>