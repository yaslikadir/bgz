<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cihaz Doğrulama | {{ $device->inventory_no }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .verification-badge { width: 80px; height: 80px; background: #198754; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; font-size: 2rem; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .card-header-custom { background: linear-gradient(45deg, #0d6efd, #0dcaf0); color: white; }
    </style>
</head>
<body>

<div class="container py-4" style="max-width: 600px;">
    
    {{-- DOĞRULAMA ROZETİ --}}
    <div class="text-center mb-4">
        <div class="verification-badge mb-2">
            <i class="fas fa-check"></i>
        </div>
        <h5 class="fw-bold text-success">DOĞRULANMIŞ CİHAZ</h5>
        <p class="text-muted small">Bu cihaz ISO 17025 Standartlarına uygun olarak izlenmektedir.</p>
    </div>

    {{-- ANA KART --}}
    <div class="card shadow-sm border-0 mb-3">
        <div class="card-header card-header-custom text-center py-3">
            <h4 class="mb-0 fw-bold">{{ $device->name }}</h4>
            <div class="small opacity-75">{{ $device->inventory_no }}</div>
        </div>
        <div class="card-body">
            <div class="row text-center mb-3">
                <div class="col-6 border-end">
                    <small class="text-muted text-uppercase fw-bold">Marka</small>
                    <div class="fw-bold">{{ $device->brand }}</div>
                </div>
                <div class="col-6">
                    <small class="text-muted text-uppercase fw-bold">Model</small>
                    <div class="fw-bold">{{ $device->model }}</div>
                </div>
            </div>
            <hr class="my-2">
            <div class="d-flex justify-content-between py-2 border-bottom">
                <span class="text-muted">Seri Numarası:</span>
                <span class="fw-bold">{{ $device->serial_no ?? '-' }}</span>
            </div>
            
            {{-- YENİ EKLENDİ: ÖLÇÜM KAPSAMI --}}
            <div class="d-flex justify-content-between py-2 border-bottom">
                <span class="text-muted">Kapasite / Kapsam:</span>
                <span class="fw-bold">{{ $device->measurement_scope ?? '-' }}</span>
            </div>

            <div class="d-flex justify-content-between py-2 border-bottom">
                <span class="text-muted">Lokasyon:</span>
                <span class="fw-bold">{{ $device->location->label ?? '-' }}</span>
            </div>
            <div class="d-flex justify-content-between py-2">
                <span class="text-muted">Sorumlu:</span>
                <span class="fw-bold">{{ $device->responsible->name ?? '-' }}</span>
            </div>
        </div>
    </div>

    {{-- DURUM KARTI --}}
    <div class="card shadow-sm border-0 mb-3">
        <div class="card-body">
            <h6 class="fw-bold border-bottom pb-2 mb-3">Güncel Durum Özeti</h6>
            
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="small text-muted">Operasyonel Durum</span>
                <span class="badge bg-{{ $device->status == 'Aktif' ? 'success' : 'warning' }} rounded-pill px-3">{{ $device->status }}</span>
            </div>

            {{-- 1. KALİBRASYON DURUMU --}}
            <div class="alert {{ $device->next_calibration_date && \Carbon\Carbon::parse($device->next_calibration_date)->isPast() ? 'alert-danger' : 'alert-success' }} d-flex align-items-center mb-2 p-2">
                <i class="fas fa-balance-scale me-2 fs-4"></i>
                <div class="w-100">
                    <div class="d-flex justify-content-between">
                        <span class="small fw-bold">Kalibrasyon Geçerlilik</span>
                        <span class="small fw-bold">{{ $device->next_calibration_date ? $device->next_calibration_date->format('d.m.Y') : '-' }}</span>
                    </div>
                </div>
            </div>

            {{-- 2. YENİ EKLENDİ: DOĞRULAMA DURUMU --}}
            <div class="alert {{ $device->next_verification_date && \Carbon\Carbon::parse($device->next_verification_date)->isPast() ? 'alert-danger' : 'alert-primary' }} d-flex align-items-center mb-2 p-2">
                <i class="fas fa-check-double me-2 fs-4"></i>
                <div class="w-100">
                    <div class="d-flex justify-content-between">
                        <span class="small fw-bold">Doğrulama Geçerlilik</span>
                        <span class="small fw-bold">{{ $device->next_verification_date ? $device->next_verification_date->format('d.m.Y') : '-' }}</span>
                    </div>
                </div>
            </div>

            {{-- 3. BAKIM DURUMU --}}
            <div class="alert {{ $device->next_maintenance_date && \Carbon\Carbon::parse($device->next_maintenance_date)->isPast() ? 'alert-warning' : 'alert-info' }} d-flex align-items-center mb-0 p-2">
                <i class="fas fa-tools me-2 fs-4"></i>
                <div class="w-100">
                    <div class="d-flex justify-content-between">
                        <span class="small fw-bold">Sonraki Bakım</span>
                        <span class="small fw-bold">{{ $device->next_maintenance_date ? $device->next_maintenance_date->format('d.m.Y') : '-' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-4">
    {{-- 1. Veritabanından logo yolunu çekiyoruz --}}
    @php
        $siteLogoPath = \App\Models\Setting::where('key', 'site_logo')->value('value');
    @endphp

    {{-- 2. Eğer logo yolu varsa onu göster, yoksa placeholder'ı göster --}}
    @if($siteLogoPath)
        <img src="{{ asset($siteLogoPath) }}" alt="Company Logo" class="opacity-50" style="max-height: 40px; width: auto;">
    @else
        <img src="https://via.placeholder.com/100x30?text=LOGO" alt="Company Logo" class="opacity-50" style="height: 30px;">
    @endif
    
    <div class="small text-muted mt-1">Sistem tarafından oluşturulmuştur. {{ date('Y') }}</div>
</div>

</div>

</body>
</html>