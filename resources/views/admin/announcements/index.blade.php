@extends('layouts.admin')

@section('title', $dbSource . ' Duyuruları')

@push('css')
<style>
    /* ORTAK CSS */
    .announcement-card {
        height: 100%;
        display: flex;
        flex-direction: column;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        text-decoration: none !important;
        background: #fff;
        border-radius: 8px;
        overflow: hidden;
    }
    .announcement-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }

    /* ----------------------------------------------------
       1. ÇŞB TASARIMI (Bakanlık)
       ---------------------------------------------------- */
    .csb-card {
        border: 1px solid #eee;
    }
    .csb-body {
        padding: 25px;
        flex-grow: 1;
    }
    .csb-date {
        font-size: 13px;
        color: #999;
        font-weight: 600;
        margin-bottom: 15px;
        display: block;
        text-transform: uppercase;
    }
    .csb-title {
        font-size: 16px;
        font-weight: 700;
        color: #333;
        line-height: 1.4;
    }
    .csb-footer {
        padding: 15px 25px;
        border-top: 1px solid #f5f5f5;
        text-align: right;
    }
    .csb-icon {
        width: 30px; height: 30px;
        border: 2px solid #e11d48;
        border-radius: 50%;
        display: inline-flex; align-items: center; justify-content: center;
        color: #e11d48;
    }

    /* ----------------------------------------------------
       2. TÜRKAK TASARIMI (Orijinal HTML'den Uyarlandı)
       ---------------------------------------------------- */
    .turkak-card .img-holder {
        position: relative;
        display: block;
        overflow: hidden;
        border-bottom: 3px solid #0099cc; /* Türkak Mavisi */
    }
    .turkak-card .img-holder img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        transition: all 0.5s ease;
    }
    .turkak-card:hover .img-holder img {
        transform: scale(1.1);
    }
    .turkak-card .date-u {
        position: absolute;
        left: 20px;
        top: 20px;
        background: #0099cc;
        color: #fff;
        padding: 5px 12px;
        font-size: 13px;
        font-weight: bold;
        border-radius: 3px;
        z-index: 2;
    }
    .turkak-card .lower-content {
        padding: 20px;
        background: #f9f9f9;
        flex-grow: 1;
        display: flex;
        align-items: center;
    }
    .turkak-card .title-text {
        font-size: 15px;
        font-weight: 600;
        color: #222;
        line-height: 1.5;
        transition: color 0.3s ease;
    }
    .turkak-card:hover .title-text {
        color: #0099cc;
    }
    .badge-new {
        position: absolute;
        top: 10px; right: 10px;
        background: #ff3e3e; color: #fff;
        font-size: 10px; padding: 2px 6px;
        border-radius: 4px; z-index: 10;
        animation: pulse 2s infinite;
    }
</style>
@endpush

@section('content')
<header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
    <div class="container-fluid px-4">
        <div class="page-header-content">
            <div class="row align-items-center justify-content-between pt-3">
                <div class="col-auto mb-3">
                    <h1 class="page-header-title text-primary">
                        <div class="page-header-icon"><i data-feather="bell"></i></div>
                        {{ $dbSource }} Duyuruları
                    </h1>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="container-fluid px-4">
    
    <div class="alert alert-light border-start border-start-5 border-{{ $sourceKey == 'TURKAK' ? 'info' : 'danger' }} shadow-sm mb-4">
        <div class="d-flex align-items-center">
            <i class="fas fa-info-circle text-{{ $sourceKey == 'TURKAK' ? 'info' : 'danger' }} fa-2x me-3"></i>
            <div>
                <h5 class="alert-heading small fw-bold text-uppercase mb-1">{{ $dbSource }} Haber Kaynağı</h5>
                <p class="small mb-0 text-muted">
                    Bu veriler <strong>{{ $dbSource }}</strong> resmi web sitesinden otomatik robotlar aracılığıyla çekilmektedir.
                </p>
            </div>
        </div>
    </div>

    <div class="row">
        @forelse($announcements as $item)
            <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-12 col-12 mb-4">
                
                @if($sourceKey == 'TURKAK')
                    {{-- TÜRKAK TASARIMI --}}
                    <a href="{{ $item->link }}" target="_blank" class="announcement-card turkak-card">
                        @if($item->created_at->isToday()) <div class="badge-new">YENİ</div> @endif
                        
                        <div class="img-holder">
                            {{-- Tarih sol üstte --}}
                            <div class="date-u">{{ $item->date_text }}</div>
                            {{-- Standart bir resim kullanıyoruz çünkü her duyuruda resim olmayabilir --}}
                            <img src="https://www.turkak.org.tr/resimler/DuyuruFoto.png" alt="Duyuru">
                        </div>
                        <div class="lower-content">
                            <div class="title-text">{{ $item->title }}</div>
                        </div>
                    </a>

                @else
                    {{-- ÇŞB (BAKANLIK) TASARIMI --}}
                    <a href="{{ $item->link }}" target="_blank" class="announcement-card csb-card">
                        @if($item->created_at->isToday()) <div class="badge-new" style="top:20px; right:20px;">YENİ</div> @endif
                        
                        <div class="csb-body">
                            <span class="csb-date">{{ $item->date_text }}</span>
                            <p class="csb-title">{{ $item->title }}</p>
                        </div>
                        <div class="csb-footer">
                            <div class="csb-icon"><i class="fas fa-chevron-right"></i></div>
                        </div>
                    </a>
                @endif

            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="text-muted mb-3"><i class="fas fa-search fa-3x opacity-25"></i></div>
                <h4 class="text-gray-500">Henüz veri bulunamadı.</h4>
                <p class="text-muted">Yönetici panelinden robotu çalıştırarak verileri çekebilirsiniz.</p>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-4 mb-5">
       {{ $announcements->appends(['source' => $sourceKey])->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection