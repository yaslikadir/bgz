{{-- resources/views/admin/knowledge_base/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Kullanım Kılavuzu / Wiki')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-2">QMS • Kontrollü Bilgi Merkezi</span>
            </div>
            <h1 class="h3 mb-1 fw-bold">Kullanım Kılavuzu / Wiki</h1>
            <p class="text-muted mb-0">Modül kılavuzları, kalite belgeleri, sözleşmeler ve politikalar tek merkezde.</p>
        </div>
        <div class="text-end">
            <div class="display-6 fw-bold text-primary">{{ $totalDocuments }}</div>
            <div class="small text-muted">erişilebilir belge</div>
        </div>
    </div>

        <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.knowledge-base.index') }}" class="row g-3 align-items-end">
                <div class="col-lg-6">Denetim görünümü:
                    <label for="wiki-search" class="form-label fw-semibold">Belge ara</label>
                    <input id="wiki-search" type="search" name="q" value="{{ $search }}" class="form-control" placeholder="Modül, sözleşme veya politika adı...">
                </div>
                <div class="col-lg-4">
                    <label for="wiki-category" class="form-label fw-semibold">Belge grubu</label>
                    <select id="wiki-category" name="category" class="form-select">
                        <option value="">Tüm gruplar</option>
                        @foreach($categories as $key => $label)
                            <option value="{{ $key }}" @selected($selectedCategory === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">Filtrele</button>
                    <a href="{{ route('admin.knowledge-base.index') }}" class="btn btn-light" title="Filtreleri temizle">Temizle</a>
                </div>
            </form>
        </div>
    </div>

    @if($documents->isEmpty())
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <h2 class="h5">Belge bulunamadı</h2>
                <p class="text-muted mb-0">Arama veya kategori filtresini değiştirerek tekrar deneyin.</p>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach($documents as $document)
                <div class="col-xl-4 col-md-6">
                    <article class="card h-100 border-0 shadow-sm wiki-document-card">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                                <span class="badge rounded-pill bg-light text-primary border">{{ $document['category_label'] }}</span>
                                <span class="text-danger fs-4" aria-hidden="true">PDF</span>
                            </div>
                            <h2 class="h5 fw-bold mb-2">{{ $document['title'] }}</h2>
                            <dl class="row small text-muted mb-4">
                                <dt class="col-5">Dosya boyutu</dt>
                                <dd class="col-7">{{ $document['size'] }}</dd>
                                
                            </dl>
                            <div class="mt-auto d-flex gap-2">
                                <a href="{{ $document['view_url'] }}" target="_blank" rel="noopener" class="btn btn-primary flex-grow-1">Görüntüle</a>
                                <a href="{{ $document['download_url'] }}" class="btn btn-outline-secondary">İndir</a>
                            </div>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    @endif
</div>

@push('styles')
<style>
    .wiki-document-card { transition: transform .18s ease, box-shadow .18s ease; }
    .wiki-document-card:hover { transform: translateY(-3px); box-shadow: 0 .75rem 1.5rem rgba(31, 93, 125, .12) !important; }
</style>
@endpush
@endsection
