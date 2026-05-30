<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Takip Sonucu - {{ $feedback->tracking_code }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; font-family: 'Segoe UI', sans-serif; padding: 40px 0; }
        .result-container { max-width: 800px; margin: 0 auto; }
        
        /* Step Wizard (İlerleme Çubuğu) */
        .step-wizard { display: flex; justify-content: space-between; position: relative; margin-bottom: 40px; margin-top: 20px; }
        .step-wizard::before { content: ''; position: absolute; top: 15px; left: 0; width: 100%; height: 3px; background: #e9ecef; z-index: 0; }
        .step-item { position: relative; z-index: 1; text-align: center; width: 25%; }
        .step-circle { width: 35px; height: 35px; background: #e9ecef; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 10px; color: #6c757d; font-weight: bold; border: 3px solid #fff; box-shadow: 0 0 0 2px #e9ecef; transition: 0.3s; }
        .step-text { font-size: 0.85rem; color: #6c757d; font-weight: 600; }
        
        /* Aktif ve Tamamlanmış Adımlar */
        .step-item.active .step-circle { background: #3b82f6; color: #fff; box-shadow: 0 0 0 2px #3b82f6; }
        .step-item.active .step-text { color: #3b82f6; }
        .step-item.completed .step-circle { background: #10b981; color: #fff; box-shadow: 0 0 0 2px #10b981; }
        .step-item.completed .step-text { color: #10b981; }

        /* İptal Durumu */
        .step-item.cancelled .step-circle { background: #ef4444; color: #fff; box-shadow: 0 0 0 2px #ef4444; }
    </style>
</head>
<body>

<div class="container result-container">
    
    {{-- BAŞLIK KARTI --}}
    <div class="card shadow-sm border-0 mb-4 overflow-hidden">
        <div class="card-header bg-white p-4 border-bottom">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold text-dark mb-1">Takip Sonucu</h5>
                    <div class="text-muted small">Kod: <span class="fw-bold text-primary">{{ $feedback->tracking_code }}</span></div>
                </div>
                <a href="{{ route('public.feedback.tracking') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-search me-1"></i> Yeni Sorgu
                </a>
            </div>
        </div>
        
        {{-- DURUM BELİRLEME MANTIĞI --}}
        @php
            $steps = ['Pending' => 1, 'Reviewing' => 2, 'Investigating' => 3, 'Resolved' => 4];
            $currentStep = $steps[$feedback->status] ?? 0;
            $isCancelled = $feedback->status == 'Cancelled';
        @endphp

        <div class="card-body p-5">
            
            @if($isCancelled)
                <div class="alert alert-danger text-center shadow-sm">
                    <i class="fas fa-times-circle fa-2x mb-2 d-block"></i>
                    <h5 class="fw-bold">Bu talep iptal edilmiştir.</h5>
                    <p class="mb-0">Detaylı bilgi için lütfen bizimle iletişime geçiniz.</p>
                </div>
            @else
                {{-- İLERLEME ÇUBUĞU --}}
                <div class="step-wizard">
                    {{-- Adım 1: İletildi --}}
                    <div class="step-item {{ $currentStep >= 1 ? ($currentStep > 1 ? 'completed' : 'active') : '' }}">
                        <div class="step-circle"><i class="fas fa-paper-plane"></i></div>
                        <div class="step-text">İletildi</div>
                    </div>
                    
                    {{-- Adım 2: İnceleniyor --}}
                    <div class="step-item {{ $currentStep >= 2 ? ($currentStep > 2 ? 'completed' : 'active') : '' }}">
                        <div class="step-circle"><i class="fas fa-search"></i></div>
                        <div class="step-text">Ön İnceleme</div>
                    </div>

                    {{-- Adım 3: İşlemde --}}
                    <div class="step-item {{ $currentStep >= 3 ? ($currentStep > 3 ? 'completed' : 'active') : '' }}">
                        <div class="step-circle"><i class="fas fa-cogs"></i></div>
                        <div class="step-text">İşlemde/Analiz</div>
                    </div>

                    {{-- Adım 4: Sonuçlandı --}}
                    <div class="step-item {{ $currentStep >= 4 ? 'completed' : '' }}">
                        <div class="step-circle"><i class="fas fa-check"></i></div>
                        <div class="step-text">Sonuçlandı</div>
                    </div>
                </div>
            @endif

            {{-- DETAYLAR --}}
            <div class="row mt-5">
                <div class="col-md-6 border-end">
                    <h6 class="fw-bold text-uppercase text-muted small mb-3">Kayıt Bilgileri</h6>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2"><strong class="d-inline-block w-25 text-secondary">Konu:</strong> {{ $feedback->form->title }}</li>
                        <li class="mb-2"><strong class="d-inline-block w-25 text-secondary">Tarih:</strong> {{ $feedback->created_at->format('d.m.Y H:i') }}</li>
                        <li class="mb-2"><strong class="d-inline-block w-25 text-secondary">İsim:</strong> {{ $feedback->guest_name ?? 'Gizli' }}</li>
                    </ul>
                </div>
                <div class="col-md-6 ps-md-4">
                    <h6 class="fw-bold text-uppercase text-muted small mb-3">Son Durum Mesajı</h6>
                    <div class="alert alert-light border shadow-sm">
                        @if($feedback->status == 'Resolved')
                            <span class="text-success fw-bold"><i class="fas fa-check-circle me-2"></i>Talebiniz başarıyla sonuçlanmıştır.</span>
                            <br><small class="text-muted">E-posta adresinize detaylı bilgilendirme gönderilmiştir.</small>
                        @elseif($feedback->status == 'Investigating')
                            <span class="text-primary fw-bold"><i class="fas fa-spinner fa-spin me-2"></i>Konu ilgili departman tarafından detaylı inceleniyor.</span>
                        @elseif($feedback->status == 'Reviewing')
                             <span class="text-info fw-bold"><i class="fas fa-clipboard-check me-2"></i>Kaydınız alındı, yetkili personel ataması yapıldı.</span>
                        @else
                             <span class="text-warning fw-bold text-dark"><i class="fas fa-clock me-2"></i>Sıraya alındı, inceleme bekliyor.</span>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>
    
    <div class="text-center text-muted small">
        &copy; {{ date('Y') }} Laboratuvar Bilgi Yönetim Sistemi (LIMS)
    </div>
</div>

</body>
</html>