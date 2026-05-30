<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teşekkürler</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .card { max-width: 500px; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <div class="card text-center p-5">
        <div class="mb-4">
            <i class="fas fa-check-circle text-success" style="font-size: 5rem;"></i>
        </div>
        <h2 class="fw-bold mb-3">Talebiniz Alındı!</h2>
        <p class="text-muted">
            Geri bildiriminiz ISO 17025 prosedürlerimiz gereği kayıt altına alınmıştır ve en kısa sürede değerlendirilecektir.
        </p>
        
        <div class="alert alert-light border mt-4">
            <small class="d-block text-muted text-uppercase fw-bold">Takip Kodunuz</small>
            <span class="h3 fw-bold text-primary tracking-code">{{ $code }}</span>
        </div>
        
        <p class="small text-muted mt-3">
            Lütfen bu kodu saklayınız. Sürecinizi bu kod ile sorgulayabilirsiniz.
        </p>
        
        <a href="{{ route('public.feedback.tracking') }}" class="btn btn-primary shadow-sm">
                <i class="fas fa-search me-2"></i> Durum Sorgula
            </a>
    </div>
</body>
</html>