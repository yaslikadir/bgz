@extends('layouts.admin')
@section('title', 'Dosya Birleştirme ve QR Ayarları')

@section('content')
<div class="container-fluid px-4 mt-4">

    {{-- Hata Mesajları --}}
    @if(session('error'))
        <div class="alert alert-danger shadow-sm border-left-danger">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
        </div>
    @endif

    <form action="{{ route('admin.reporting.store', $sample->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="row">
            {{-- SOL TARAF: TEK ALANLI DOSYA YÜKLEME --}}
            <div class="col-lg-5">
                <div class="card shadow mb-4" style="min-height: 400px;">
                    <div class="card-header bg-primary text-white">
                        <h6 class="m-0 fw-bold"><i class="fas fa-file-upload me-2"></i>1. Dosyaları Seçin</h6>
                    </div>
                    <div class="card-body d-flex flex-column justify-content-center">
                        
                        <div class="alert alert-info small mb-4">
                            <i class="fas fa-info-circle me-1"></i> 
                            Seçtiğiniz dosyalar (PDF veya Resim) otomatik olarak birleştirilip tek bir Rapor haline getirilecektir.
                        </div>

                        <div class="mb-3 p-4 border-2 border-dashed rounded bg-light text-center" style="border-style: dashed; border-color: #ccc;">
                            <i class="fas fa-cloud-upload-alt text-primary mb-3" style="font-size: 3rem;"></i>
                            
                            <label class="form-label fw-bold text-dark d-block mb-2">Rapor ve Eklerini Buraya Yükleyin</label>
                            
                            <input type="file" name="attachments[]" class="form-control form-control-lg mt-2" multiple accept=".pdf, .jpg, .jpeg, .png" required>
                            
                            <div class="form-text mt-3 text-muted small">
                                CTRL tuşuna basılı tutarak birden fazla dosya seçebilirsiniz.<br>
                                (PDF, JPG, PNG formatları desteklenir)
                            </div>
                        </div>

                        <div class="text-center mt-3">
                            <span class="badge bg-warning text-dark"><i class="fas fa-exclamation-triangle me-1"></i> Dikkat</span>
                            <small class="text-muted d-block mt-1">Dosyalar seçtiğiniz sıraya göre birleştirilir. Genellikle ismi alfabetik olarak ilk sırada olan dosya en başa gelir.</small>
                        </div>

                    </div>
                </div>
            </div>

            {{-- SAĞ TARAF: QR KOD KONUMLANDIRMA SİHİRBAZI (AYNI KALDI) --}}
            <div class="col-lg-7">
                <div class="card shadow mb-4" style="min-height: 400px;">
                    <div class="card-header bg-success text-white">
                        <h6 class="m-0 fw-bold"><i class="fas fa-qrcode me-2"></i>2. QR Kod Konumu ve Önizleme</h6>
                    </div>
                    <div class="card-body">
                        
                        {{-- PHP'den Varsayılan Ayarları Çekiyoruz --}}
                        @php
                            $settings = auth()->user()->settings['qr_defaults'] ?? [];
                            $defPage = $settings['page'] ?? 1;
                            $defX = $settings['x'] ?? 10;
                            $defY = $settings['y'] ?? 260;
                        @endphp

                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label class="form-label fw-bold small">Hangi Sayfa?</label>
                                <input type="number" id="input-page" name="qr_page" class="form-control text-center fw-bold" value="{{ $defPage }}" min="1" required>
                                <div class="form-text small" style="font-size: 10px;">Sayfa numarası</div>
                            </div>

                            <div class="col-md-8">
                                <label class="form-label fw-bold small">Hızlı Konum Seç</label>
                                <div class="btn-group w-100" role="group">
                                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="setPos(10, 10)">Sol-Üst</button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="setPos(175, 10)">Sağ-Üst</button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="setPos(10, 260)">Sol-Alt</button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="setPos(175, 260)">Sağ-Alt</button>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-7 d-flex justify-content-center bg-secondary bg-opacity-10 border py-3 rounded">
                                <div id="a4-preview" style="position: relative; width: 210px; height: 297px; background: white; border: 1px solid #999; box-shadow: 2px 2px 10px rgba(0,0,0,0.1);">
                                    {{-- Temsili Çizgiler --}}
                                    <div style="position: absolute; top: 30px; left: 20px; width: 100px; height: 4px; background: #ddd;"></div>
                                    <div style="position: absolute; top: 40px; left: 20px; right: 20px; height: 1px; background: #eee;"></div>
                                    <div style="position: absolute; top: 50px; left: 20px; right: 20px; height: 1px; background: #eee;"></div>
                                    <div style="position: absolute; bottom: 20px; width: 100%; text-align: center; font-size: 9px; color: #ccc;">A4 Sayfa Önizlemesi</div>

                                    {{-- QR KOD KUTUSU --}}
                                    <div id="qr-box" style="position: absolute; width: 25px; height: 25px; background-color: rgba(25, 135, 84, 0.2); border: 2px solid #198754; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s ease-out;">
                                        <i class="fas fa-qrcode text-success" style="font-size: 16px;"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-5">
                                <label class="form-label fw-bold small mt-3 mt-md-0">Koordinatlar (mm)</label>
                                
                                <div class="input-group input-group-sm mb-2">
                                    <span class="input-group-text bg-white fw-bold" style="width: 35px;">X</span>
                                    <input type="number" id="input-x" name="qr_x" class="form-control" value="{{ $defX }}" min="0" max="210">
                                </div>
                                
                                <div class="input-group input-group-sm mb-3">
                                    <span class="input-group-text bg-white fw-bold" style="width: 35px;">Y</span>
                                    <input type="number" id="input-y" name="qr_y" class="form-control" value="{{ $defY }}" min="0" max="297">
                                </div>

                                <div class="alert alert-success small p-2 mb-0" style="font-size: 11px;">
                                    <i class="fas fa-save me-1"></i> Ayarlarınız otomatik kaydedilir.
                                </div>
                            </div>
                        </div>

                        <hr>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg fw-bold shadow-sm hover-scale">
                                <i class="fas fa-layer-group me-2"></i> BİRLEŞTİR VE KAYDET
                            </button>
                            <a href="{{ route('admin.reporting.index') }}" class="btn btn-outline-secondary">İptal</a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

{{-- JAVASCRIPT: AYARLAR VE KONUMLANDIRMA --}}
<script>
    const qrBox = document.getElementById('qr-box');
    const inputX = document.getElementById('input-x');
    const inputY = document.getElementById('input-y');
    const inputPage = document.getElementById('input-page');
    const container = document.getElementById('a4-preview');

    const startX = {{ $defX }};
    const startY = {{ $defY }};
    
    qrBox.style.left = startX + 'px';
    qrBox.style.top = startY + 'px';

    let saveTimeout;

    function updateBoxPosition(x, y) {
        if (x < 0) x = 0; if (x > 185) x = 185; 
        if (y < 0) y = 0; if (y > 272) y = 272; 

        inputX.value = x;
        inputY.value = y;

        qrBox.style.left = x + 'px';
        qrBox.style.top = y + 'px';

        clearTimeout(saveTimeout);
        saveTimeout = setTimeout(saveSettingsToDB, 1000); 
    }

    inputX.addEventListener('input', () => updateBoxPosition(inputX.value, inputY.value));
    inputY.addEventListener('input', () => updateBoxPosition(inputX.value, inputY.value));
    inputPage.addEventListener('input', () => {
        clearTimeout(saveTimeout);
        saveTimeout = setTimeout(saveSettingsToDB, 1000);
    });

    function setPos(x, y) {
        updateBoxPosition(x, y);
    }

    container.addEventListener('click', function(e) {
        const rect = container.getBoundingClientRect();
        let clickX = e.clientX - rect.left;
        let clickY = e.clientY - rect.top;
        updateBoxPosition(Math.round(clickX - 12.5), Math.round(clickY - 12.5));
    });

    function saveSettingsToDB() {
        const data = {
            page: inputPage.value,
            x: inputX.value,
            y: inputY.value,
            _token: '{{ csrf_token() }}'
        };

        fetch("{{ route('admin.user.update-settings') }}", {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify(data)
        }).then(r => r.json()).then(d => console.log('Kayıt Başarılı')).catch(e => console.error(e));
    }
</script>
@endsection