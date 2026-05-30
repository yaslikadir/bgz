@extends('layouts.admin')
@section('title', 'Eğitim Detayı')

@section('content')
<div class="container-fluid px-4 mt-4">
    {{-- BAŞLIK --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-gray-800">{{ $record->plan->training->title }}</h4>
        <a href="{{ route('admin.qms.my-trainings.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i> Geri Dön
        </a>
    </div>

    <div class="row">
        {{-- SOL: MATERYALLER --}}
        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white fw-bold">
                    <i class="fas fa-book-reader me-2 text-primary"></i>Eğitim İçeriği
                </div>
                <div class="card-body">
                    <p class="text-muted">{{ $record->plan->training->description ?? 'Eğitim açıklaması bulunmuyor.' }}</p>
                    
                    <h6 class="fw-bold mt-4 mb-3">Dokümanlar ve Videolar</h6>
                    <div class="list-group">
                        @forelse($record->plan->training->materials as $material)
                            <a href="{{ asset('storage/'.$material->file_path) }}" target="_blank" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas {{ $material->file_type == 'mp4' ? 'fa-video text-danger' : 'fa-file-pdf text-danger' }} me-2"></i>
                                    {{ $material->title }}
                                </div>
                                <span class="badge bg-light text-dark">Görüntüle</span>
                            </a>
                        @empty
                            <div class="alert alert-warning mb-0">Bu eğitim için materyal yüklenmemiştir.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- SAĞ: SINAV VE DURUM --}}
        <div class="col-lg-4">
            {{-- 1. KART: SINAV DURUMU --}}
            <div class="card shadow-sm border-0 border-top-lg border-warning mb-4">
                <div class="card-body text-center">
                    <h5 class="fw-bold">Sınav Durumu</h5>
                    <hr>
                    
                    @if($record->result == 'Pending')
                        {{-- DURUM: BEKLİYOR --}}
                        <div class="mb-4">
                            <i class="fas fa-hourglass-half fa-3x text-warning mb-3"></i>
                            <p>Henüz sınava girmediniz.</p>
                            <p class="small text-muted">Eğitim materyallerini incelediyseniz sınava başlayabilirsiniz.</p>
                        </div>
                        
                        @if($record->plan->training->has_exam)
                            <a href="{{ route('admin.qms.my-trainings.exam.start', $record->id) }}" class="btn btn-lg btn-warning w-100 fw-bold shadow-sm" onclick="return confirm('Sınavı başlatmak istediğinize emin misiniz? Geri dönüşü olmayabilir.');">
                                <i class="fas fa-pencil-alt me-2"></i> SINAVI BAŞLAT
                            </a>
                        @else
                            <div class="alert alert-info">Bu eğitim için sınav zorunluluğu yoktur. Katılımınız yeterlidir.</div>
                        @endif

                    @elseif($record->result == 'Passed')
                        {{-- DURUM: BAŞARILI --}}
                        <div class="mb-3">
                            <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                            <h4 class="text-success fw-bold">BAŞARILI</h4>
                            <p class="display-6 fw-bold">{{ $record->exam_score }}</p>
                            <p class="text-muted">Puan ile geçtiniz.</p>
                        </div>
                        
                        {{-- SERTİFİKA BUTONU --}}
                        @if($record->certificate_path)
                            <a href="{{ asset('storage/'.$record->certificate_path) }}" target="_blank" class="btn btn-success w-100 fw-bold shadow-sm">
                                <i class="fas fa-file-download me-2"></i> SERTİFİKAYI İNDİR
                            </a>
                        @else
                            {{-- Eğer veritabanında yol yoksa --}}
                            <button class="btn btn-secondary w-100" disabled>Sertifika Oluşturuluyor...</button>
                        @endif

                    @elseif($record->result == 'Failed')
                        {{-- DURUM: BAŞARISIZ --}}
                        <div class="mb-3">
                            <i class="fas fa-times-circle fa-4x text-danger mb-3"></i>
                            <h4 class="text-danger fw-bold">BAŞARISIZ</h4>
                            <p class="display-6 fw-bold">{{ $record->exam_score }}</p>
                            <p class="text-muted">Geçme Notu: {{ $record->plan->training->passing_score }}</p>
                        </div>
                        <a href="{{ route('admin.qms.my-trainings.exam.start', $record->id) }}" class="btn btn-outline-danger w-100">
                            <i class="fas fa-redo me-1"></i> Tekrar Dene
                        </a>
                    @endif
                </div>
            </div>

            {{-- 2. KART: EĞİTİM DEĞERLENDİRME (YENİ EKLENEN KISIM) --}}
            @if($record->result == 'Passed')
                <div class="card shadow-sm border-0 border-top-lg border-primary">
                    <div class="card-header bg-white fw-bold">
                        <i class="fas fa-star me-2 text-warning"></i>Eğitim Değerlendirmesi
                    </div>
                    <div class="card-body">
                        
                        @if($record->evaluation)
                            {{-- DAHA ÖNCE DEĞERLENDİRMİŞSE --}}
                            <div class="text-center py-2">
                                <h6 class="text-muted mb-2">Verdiğiniz Puan</h6>
                                <div class="mb-2">
                                    @for($i=1; $i<=5; $i++)
                                        <i class="fas fa-star fa-lg {{ $i <= $record->evaluation->rating ? 'text-warning' : 'text-gray-300' }}"></i>
                                    @endfor
                                </div>
                                @if($record->evaluation->comment)
                                    <div class="p-2 bg-light rounded border text-muted small fst-italic">
                                        "{{ $record->evaluation->comment }}"
                                    </div>
                                @endif
                                <div class="alert alert-success mt-3 py-2 small mb-0">
                                    <i class="fas fa-check-circle me-1"></i> Teşekkürler, geri bildiriminiz alındı.
                                </div>
                            </div>
                        @else
                            {{-- HENÜZ DEĞERLENDİRMEMİŞSE --}}
                            <p class="small text-muted mb-3">Hizmet kalitemizi artırmak için lütfen bu eğitimi değerlendirin.</p>
                            
                            <form action="{{ route('admin.qms.my-trainings.evaluate.store', $record->id) }}" method="POST">
                                @csrf
                                
                                <div class="mb-3 text-center">
                                    <label class="form-label fw-bold d-block small">Puanınız</label>
                                    <div class="btn-group w-100" role="group">
                                        @for($i=1; $i<=5; $i++)
                                            <input type="radio" class="btn-check" name="rating" id="rating{{$i}}" value="{{$i}}" required>
                                            <label class="btn btn-outline-warning btn-sm" for="rating{{$i}}">{{$i}} <i class="fas fa-star"></i></label>
                                        @endfor
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Yorumunuz (Opsiyonel)</label>
                                    <textarea name="comment" class="form-control form-control-sm" rows="3" placeholder="Görüşleriniz..."></textarea>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 btn-sm">
                                    <i class="fas fa-paper-plane me-1"></i> Değerlendirmeyi Gönder
                                </button>
                            </form>
                        @endif

                    </div>
                </div>
            @endif

        </div>
    </div>
</div>
@endsection