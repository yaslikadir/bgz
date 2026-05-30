<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sertifika Doğrulama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f3f4f6; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .card { border-top: 5px solid #10b981; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .icon-box { width: 80px; height: 80px; background: #d1fae5; color: #10b981; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card p-4 text-center">
                    <div class="icon-box">
                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" class="bi bi-patch-check-fill" viewBox="0 0 16 16">
                            <path d="M10.067.87a2.89 2.89 0 0 0-4.134 0l-.622.638-.896-.011a2.89 2.89 0 0 0-2.924 2.924l.01.896-.636.622a2.89 2.89 0 0 0 0 4.134l.638.622-.011.896a2.89 2.89 0 0 0 2.924 2.924l.896-.01.622.636a2.89 2.89 0 0 0 4.134 0l.622-.638.896.011a2.89 2.89 0 0 0 2.924-2.924l-.01-.896.636-.622a2.89 2.89 0 0 0 0-4.134l-.638-.622.011-.896a2.89 2.89 0 0 0-2.924-2.924l-.896.01-.622-.636zm.93 5.39a.5.5 0 0 1 .81.68l-4.5 5.25a.5.5 0 0 1-.82 0L3.895 9.17a.5.5 0 1 1 .738-.64l1.983 2.274 3.382-4.134z"/>
                        </svg>
                    </div>
                    <h3 class="fw-bold text-success mb-1">SERTİFİKA GEÇERLİ</h3>
                    <p class="text-muted small mb-4">Bu sertifikanın orijinalliği sistem tarafından doğrulanmıştır.</p>
                    
                    <ul class="list-group list-group-flush text-start small mb-3">
                        <li class="list-group-item d-flex justify-content-between">
                            <span class="fw-bold">Sertifika Sahibi:</span>
                            <span>{{ $record->user->name }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span class="fw-bold">Eğitim:</span>
                            <span class="text-end">{{ $record->plan->training->title }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span class="fw-bold">Tamamlanma Tarihi:</span>
                            <span>{{ $record->exam_date->format('d.m.Y') }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span class="fw-bold">Başarı Puanı:</span>
                            <span class="badge bg-success">{{ $record->exam_score }}</span>
                        </li>
                         <li class="list-group-item d-flex justify-content-between">
                            <span class="fw-bold">Doğrulama Kodu:</span>
                            <span class="font-monospace">{{ $record->verification_code }}</span>
                        </li>
                    </ul>
                    
                    <div class="alert alert-light border small">
    Bu belge, <strong>{{ $siteTitle }}</strong> Kalite Yönetim Sistemi kapsamında dijital olarak üretilmiştir.
</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>