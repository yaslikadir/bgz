@extends('layouts.admin')
@section('title', 'Metot Detayı')

@section('content')
<div class="container-fluid px-4 mt-4">
    
    {{-- BAŞLIK VE AKSİYONLAR --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">{{ $method->name }}</h1>
            <p class="mb-0 text-muted">Kod: <strong>{{ $method->code }}</strong> | Sürüm: <strong>v{{ $method->version }}.0</strong></p>
        </div>
        <div>
            {{-- YAYINDA İSE REVİZYON BUTONU --}}
            @if($method->status == 'Published')
                <form action="{{ route('admin.methods.revise', $method->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yeni bir revizyon taslağı oluşturulacak. Devam edilsin mi?')">
                    @csrf
                    <button class="btn btn-warning text-dark fw-bold shadow-sm">
                        <i class="fas fa-code-branch me-1"></i> Revize Et (Yeni Sürüm)
                    </button>
                </form>
            @endif

            {{-- ONAY BEKLİYORSA VE ADMİNSE --}}
            @if($method->status == 'Pending' && auth()->user()->hasRole('admin'))
                <form action="{{ route('admin.methods.approve', $method->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bu metodu yayınlamak üzeresiniz. Eski versiyon arşivlenecek. Onaylıyor musunuz?')">
                    @csrf
                    <button class="btn btn-success fw-bold shadow-sm ms-2">
                        <i class="fas fa-check-double me-1"></i> ONAYLA VE YAYINLA
                    </button>
                </form>
            @endif

            <a href="{{ route('admin.methods.index') }}" class="btn btn-secondary shadow-sm ms-2">Geri</a>
        </div>
    </div>

    <div class="row">
        {{-- SOL TARAF: PROTOKOL İÇERİĞİ --}}
        <div class="col-lg-9">
            
            {{-- DURUM BİLDİRİMİ --}}
            @if($method->status == 'Draft') 
                <div class="alert alert-warning border-warning shadow-sm"><i class="fas fa-pen-nib me-2"></i> Bu metot şu an <strong>TASLAK</strong> aşamasındadır.</div>
            @elseif($method->status == 'Pending') 
                <div class="alert alert-info border-info shadow-sm"><i class="fas fa-clock me-2"></i> Bu metot <strong>ONAY BEKLİYOR</strong>.</div>
            @elseif($method->status == 'Archived') 
                <div class="alert alert-secondary bg-secondary text-white shadow-sm"><i class="fas fa-archive me-2"></i> Bu metot <strong>ARŞİVLENMİŞTİR</strong>. Lütfen güncel sürümü kullanınız.</div>
            @endif

            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-light border-bottom">
                    <h6 class="m-0 fw-bold text-primary">Amaç ve Kapsam</h6>
                </div>
                <div class="card-body">
                    <div class="fs-6 text-dark">
                        {!! $method->description ?? '<em class="text-muted">Açıklama girilmemiş.</em>' !!}
                    </div>
                </div>
            </div>

            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-white border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="m-0 fw-bold text-dark text-uppercase">
                        <i class="fas fa-flask me-2 text-danger"></i>Uygulama Prosedürü
                    </h5>
                </div>
                <div class="card-body">
                    {{-- DİNAMİK METİN ALANI --}}
                    <div class="procedure-content p-2" style="font-size: 1.05rem; line-height: 1.7;">
                        {!! $method->procedure ?? '<div class="text-muted text-center py-4">Prosedür metni girilmemiş.</div>' !!}
                    </div>

                    {{-- YENİ EKLENEN: PDF ÖNİZLEME ALANI --}}
                    @if($method->procedure_pdf)
                        <hr class="mt-4 mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2 px-2">
                            <h6 class="fw-bold text-secondary m-0">
                                <i class="fas fa-file-pdf text-danger me-1"></i> Ekli PDF Dokümanı
                            </h6>
                            <a href="{{ asset('storage/' . $method->procedure_pdf) }}" target="_blank" class="btn btn-sm btn-outline-danger fw-bold">
                                <i class="fas fa-external-link-alt me-1"></i> Yeni Sekmede Aç / İndir
                            </a>
                        </div>
                        
                        {{-- IFRAME İLE PDF GÖSTERİMİ --}}
                        <div class="border rounded shadow-sm overflow-hidden bg-light p-1">
                            <iframe 
                                src="{{ asset('storage/' . $method->procedure_pdf) }}" 
                                width="100%" 
                                height="800px" 
                                style="border: none;"
                                allowfullscreen>
                                <p class="text-center mt-3 text-muted">
                                    Tarayıcınız PDF önizlemesini desteklemiyor. 
                                    <a href="{{ asset('storage/' . $method->procedure_pdf) }}">Buradan indirebilirsiniz.</a>
                                </p>
                            </iframe>
                        </div>
                    @endif
                </div>
            </div>

            {{-- DİNAMİK CİHAZ VE KİMYASAL LİSTELERİ --}}
            <div class="row">
                <div class="col-md-6">
                    <div class="card shadow mb-4 h-100 border-left-success">
                        <div class="card-header py-2 bg-light fw-bold">
                            <i class="fas fa-microscope text-success me-1"></i> Gerekli Cihaz & Ekipmanlar
                        </div>
                        <div class="card-body p-0">
                            <ul class="list-group list-group-flush small">
                                @forelse($method->devices as $d)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <span class="fw-bold">{{ $d->name }}</span>
                                        <span class="badge bg-light text-dark border font-monospace">{{ $d->inventory_no ?? '-' }}</span>
                                    </li>
                                @empty
                                    <li class="list-group-item text-muted text-center py-3">Bu metot için kayıtlı cihaz bulunamadı.</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card shadow mb-4 h-100 border-left-info">
                        <div class="card-header py-2 bg-light fw-bold">
                            <i class="fas fa-vial text-info me-1"></i> Kimyasallar & Sarf Malzemeler
                        </div>
                        <div class="card-body p-0">
                            <ul class="list-group list-group-flush small">
                                @forelse($method->materials as $m)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <span class="fw-bold">{{ $m->name }}</span>
                                        <span class="badge bg-light text-dark border font-monospace">{{ $m->sku ?? $m->cas_no ?? '-' }}</span>
                                    </li>
                                @empty
                                    <li class="list-group-item text-muted text-center py-3">Bu metot için kayıtlı kimyasal bulunamadı.</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- SAĞ TARAF: BİLGİ VE GEÇMİŞ --}}
        <div class="col-lg-3">
            {{-- KİMLİK KARTI --}}
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-primary text-white">
                    <h6 class="m-0 fw-bold">Metot Künyesi</h6>
                </div>
                <div class="list-group list-group-flush">
                    <div class="list-group-item">
                        <small class="text-muted d-block">Oluşturan</small>
                        <span class="fw-bold">{{ $method->creator->name ?? 'Sistem' }}</span>
                        <br><span class="small text-muted">{{ $method->created_at->format('d.m.Y H:i') }}</span>
                    </div>
                    <div class="list-group-item">
                        <small class="text-muted d-block">Onaylayan</small>
                        @if($method->approver)
                            <span class="fw-bold text-success">{{ $method->approver->name }}</span>
                            <br><span class="small text-muted">{{ $method->approved_at->format('d.m.Y H:i') }}</span>
                        @else
                            <span class="badge bg-warning text-dark">Onaylanmamış</span>
                        @endif
                    </div>
                    <div class="list-group-item">
                        <small class="text-muted d-block">Analiz Tekniği</small>
                        <span class="fw-bold">{{ $method->technique ?? '-' }}</span>
                    </div>
                    <div class="list-group-item">
                        <small class="text-muted d-block">Deney Alanı</small>
                        <span class="fw-bold">{{ $method->experiment_area ?? '-' }}</span>
                    </div>
                </div>
            </div>

            {{-- VERSİYON GEÇMİŞİ --}}
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 fw-bold text-secondary">Versiyon Geçmişi</h6>
                </div>
                <div class="list-group list-group-flush small">
                    {{-- Mevcut Sürüm --}}
                    <div class="list-group-item bg-light border-start border-4 border-primary">
                        <div class="d-flex w-100 justify-content-between">
                            <h6 class="mb-1 fw-bold text-primary">v{{ $method->version }}.0 (Mevcut)</h6>
                            <small>{{ $method->created_at->format('d.m.Y') }}</small>
                        </div>
                        <p class="mb-1">
                            @if($method->status == 'Published') <span class="badge bg-success">Yayında</span>
                            @elseif($method->status == 'Draft') <span class="badge bg-warning text-dark">Taslak</span>
                            @elseif($method->status == 'Pending') <span class="badge bg-info text-dark">Onay Bekliyor</span>
                            @else <span class="badge bg-secondary">Arşiv</span>
                            @endif
                        </p>
                    </div>

                    {{-- Eski Sürümler --}}
                    @forelse($history as $h)
                        <a href="{{ route('admin.methods.show', $h->id) }}" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1 fw-bold">v{{ $h->version }}.0</h6>
                                <small>{{ $h->created_at->format('d.m.Y') }}</small>
                            </div>
                            <p class="mb-1">
                                @if($h->status == 'Published') <span class="badge bg-success">Yayında</span>
                                @elseif($h->status == 'Archived') <span class="badge bg-secondary">Arşiv</span>
                                @else <span class="badge bg-warning text-dark">{{ $h->status }}</span>
                                @endif
                            </p>
                            <small class="text-muted">Hazırlayan: {{ $h->creator->name ?? '-' }}</small>
                        </a>
                    @empty
                        <div class="list-group-item text-muted text-center py-3">
                            Başka bir versiyon bulunmuyor.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection