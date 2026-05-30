@extends('layouts.admin')

@section('title', 'TÜRKAK Asist Dokümanları')

@section('content')
<header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
    <div class="container-fluid px-4">
        <div class="page-header-content">
            <div class="row align-items-center justify-content-between pt-3">
                <div class="col-auto mb-3">
                    <h1 class="page-header-title text-primary">
                        <div class="page-header-icon"><i data-feather="folder"></i></div>
                        Asist Dokümanlarım
                    </h1>
                </div>
                <div class="col-12 col-xl-auto mb-3">
                    <form action="{{ route('admin.turkak-documents.sync') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-sm shadow-sm">
                            <i class="fas fa-sync me-1"></i> Senkronize Et
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="container-fluid px-4">
    
    {{-- ========================================================= --}}
    {{-- 1. BÖLÜM: ASİST API AYARLARI (Mevcut Yapı Korundu) --}}
    {{-- ========================================================= --}}
    <div class="card mb-4 border-top-lg border-top-warning">
        <div class="card-header bg-warning bg-opacity-10">
            <i class="fas fa-key me-2"></i> ASİST API Ayarları
        </div>
        <div class="card-body">
            <form action="{{ route('admin.turkak-settings.update') }}" method="POST" id="apiSettingsForm">
                @csrf
                <div class="row g-3">
                    {{-- Manuel Token Girisi --}}
                    <div class="col-12">
                        <div class="alert alert-info small mb-3">
                            <i class="fas fa-info-circle me-1"></i>
                            <strong>Yöntem 1:</strong> Asist'e tarayıcınızdan giriş yapın, F12 > Network > Header > Authorization'dan Bearer token'ı kopyalayın.
                        </div>
                    </div>
                    
                    <div class="col-12">
                        <label class="form-label fw-bold">Bearer Token (Manuel)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-key"></i></span>
                            <input type="text" 
                                   name="bearer_token" 
                                   class="form-control font-monospace" 
                                   placeholder="eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
                                   value="{{ old('bearer_token', $settings->bearer_token ?? '') }}">
                            <button type="submit" name="action" value="save_token" class="btn btn-success">
                                <i class="fas fa-save me-1"></i> Token Kaydet
                            </button>
                        </div>
                        <div class="form-text">Token'ı buraya yapıştırın ve "Token Kaydet" butonuna basın.</div>
                    </div>

                    <div class="col-12">
                        <hr class="my-3">
                        <div class="alert alert-secondary small mb-3">
                            <i class="fas fa-info-circle me-1"></i>
                            <strong>Yöntem 2:</strong> Kullanıcı adı ve şifre ile otomatik token al (API destekliyorsa)
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Kullanıcı Adı / E-posta</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                            <input type="text" 
                                   name="asist_username" 
                                   class="form-control" 
                                   placeholder="ornek@sirket.com"
                                   value="{{ old('asist_username', $settings->asist_username ?? '') }}">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Şifre</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" 
                                   name="asist_password" 
                                   class="form-control" 
                                   placeholder="********"
                                   value="{{ old('asist_password', $settings->asist_password ?? '') }}">
                        </div>
                    </div>

                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" name="action" value="login_and_get_token" class="btn btn-warning w-100">
                            <i class="fas fa-sign-in-alt me-1"></i> Giriş Yap & Token Al
                        </button>
                    </div>

                    {{-- Token Durumu --}}
                    @if(isset($settings->bearer_token) && $settings->bearer_token)
                    <div class="col-12 mt-3">
                        <div class="alert alert-success d-flex align-items-center">
                            <i class="fas fa-check-circle fa-2x me-3"></i>
                            <div>
                                <strong>Token Aktif</strong><br>
                                <small class="text-muted">
                                    Son güncelleme: {{ isset($settings->token_updated_at) ? $settings->token_updated_at->format('d.m.Y H:i') : 'Bilinmiyor' }}
                                </small>
                            </div>
                            <button type="submit" name="action" value="test_token" class="btn btn-outline-success btn-sm ms-auto">
                                <i class="fas fa-vial me-1"></i> Token Test Et
                            </button>
                        </div>
                    </div>
                    @else
                    <div class="col-12 mt-3">
                        <div class="alert alert-warning d-flex align-items-center">
                            <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                            <div>
                                <strong>Token Tanımlı Değil</strong><br>
                                <small>Dokümanları çekebilmek için yukarıdaki yöntemlerden birini kullanın.</small>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- ========================================================= --}}
    {{-- 2. BÖLÜM: DOKÜMAN LİSTESİ (AKORDİYON YAPISI - YENİ) --}}
    {{-- ========================================================= --}}
    
    {{-- PHP Tarafında Gruplama ve İsimlendirme --}}
    @php
        // Kodların Gerçek Karşılıkları
        $catNames = [
            'T1'  => 'Yasal Statü (Ticaret Sicil Gazetesi vb.)',
            'T2'  => 'İmza Sirküleri',
            'T3'  => 'Vergi Levhası',
            'T4'  => 'Organizasyon Şeması',
            'T17' => 'Genel Dokümanlar (El Kitabı, Prosedürler)',
            'T18' => 'UDK Dokümanları (Talimatlar, Formlar)',
            'T19' => 'Yeterlilik Deneyleri / Karşılaştırma',
            'ManualPersonnelList' => 'Personel Listesi',
            'ManualDeviceList'    => 'Cihaz Listesi',
            'ManualSEAR'          => 'Öz Değerlendirme Raporu',
            'AppForm'             => 'Başvuru Formları',
            'AgreementForm'       => 'Sözleşmeler',
            'GNL'                 => 'Diğer Belgeler'
        ];
        
        // Veriyi 'category_code' alanına göre grupla
        $groupedDocs = $documents->groupBy('category_code');
    @endphp

    <div class="accordion mb-5" id="turkakAccordion">
        @forelse($groupedDocs as $catCode => $docs)
            @php 
                // Kategori ismini bul, yoksa kodu yaz
                $catTitle = $catNames[$catCode] ?? $catCode . ' Nolu Kategori'; 
                $collapseId = 'collapse' . preg_replace('/[^A-Za-z0-9]/', '', $catCode); // ID güvenliği
                $isOpen = $loop->first ? 'show' : ''; // İlk kutu açık gelsin
            @endphp

            <div class="card mb-2 border shadow-sm">
                {{-- KART BAŞLIĞI (TIKLANINCA AÇILAN KISIM) --}}
                <div class="card-header bg-white border-bottom-0 p-0" id="heading{{ $collapseId }}">
                    <h2 class="mb-0">
                        <button class="btn btn-link btn-block text-start text-decoration-none w-100 d-flex justify-content-between align-items-center p-3 text-dark" 
                                type="button" 
                                data-bs-toggle="collapse" 
                                data-bs-target="#{{ $collapseId }}">
                            
                            <span class="fw-bold fs-6">
                                <i class="fas fa-folder text-warning me-2 fa-lg"></i> {{ $catTitle }}
                            </span>
                            <span class="badge bg-primary rounded-pill">{{ $docs->count() }} Dosya</span>
                        </button>
                    </h2>
                </div>

                {{-- KART İÇERİĞİ (TABLO) --}}
                <div id="{{ $collapseId }}" class="collapse {{ $isOpen }}" data-bs-parent="#turkakAccordion">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped mb-0 center-aligned-table">
                                <thead class="thead-bg small text-muted">
                                    <tr>
                                        <th class="ps-4">Dosya Adı</th>
                                        <th>Açıklama</th>
                                        <th>Yükleyen</th>
                                        <th>Tarih</th>
                                        <th class="text-end pe-4">İşlem</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($docs as $doc)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                {{-- Dosya İkonu --}}
                                                @php
                                                    $ext = strtolower($doc->file_type);
                                                    $icon = 'fa-file';
                                                    $color = 'text-secondary';
                                                    if($ext == 'pdf') { $icon = 'fa-file-pdf'; $color = 'text-danger'; }
                                                    elseif(in_array($ext, ['xls','xlsx','csv'])) { $icon = 'fa-file-excel'; $color = 'text-success'; }
                                                    elseif(in_array($ext, ['doc','docx'])) { $icon = 'fa-file-word'; $color = 'text-primary'; }
                                                    elseif(in_array($ext, ['jpg','png','jpeg'])) { $icon = 'fa-file-image'; $color = 'text-info'; }
                                                @endphp
                                                
                                                <i class="fas {{ $icon }} {{ $color }} fa-lg me-3"></i>
                                                
                                                <div>
                                                    <div class="fw-bold text-dark">{{ $doc->title ?? $doc->file_name }}</div>
                                                    @if($doc->title && $doc->title != $doc->file_name)
                                                        <div class="small text-muted">{{ $doc->file_name }}</div>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $doc->description ?? '-' }}</td>
                                        <td><span class="badge bg-light text-dark border">{{ $doc->raw_data['UploaderName'] ?? '-' }}</span></td>
                                        <td>
                                            <span class="small text-muted">
                                                <i class="far fa-calendar-alt me-1"></i>
                                                {{ $doc->uploaded_at ? $doc->uploaded_at->format('d.m.Y H:i') : '-' }}
                                            </span>
                                        </td>
                                        <td class="text-end pe-4">
                                            @if($doc->download_url)
                                                <a href="{{ route('admin.turkak-documents.download', $doc->id) }}" 
                                                   class="btn btn-sm btn-outline-primary"
                                                   target="_blank">
                                                    <i class="fas fa-download me-1"></i> İndir
                                                </a>
                                            @else
                                                <span class="badge bg-secondary">Link Yok</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="alert alert-light border shadow-sm text-center py-5">
                <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                <h4 class="text-muted">Henüz veri bulunamadı</h4>
                <p class="text-muted mb-0">Yukarıdaki "Senkronize Et" butonuna basarak TÜRKAK'tan verileri çekebilirsiniz.</p>
            </div>
        @endforelse
    </div>

</div>

@push('styles')
<style>
    /* Akordiyon Buton Özelleştirme */
    .accordion-button:not(.collapsed) {
        background-color: #f8f9fa;
        color: #0d6efd;
    }
    .accordion-button:focus {
        box-shadow: none;
        border-color: rgba(0,0,0,.125);
    }
    .table td {
        vertical-align: middle;
    }
    .thead-bg {
        background-color: #f8f9fa;
    }
</style>
@endpush
@endsection