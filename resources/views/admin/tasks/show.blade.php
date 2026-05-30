@extends('layouts.admin')

@section('title', 'Görev Detayı')

@push('css')
<style>
/* ==========================================================================
   1. EKRAN GÖRÜNÜMÜ
   ========================================================================== */
.card-header-custom {
    background: linear-gradient(45deg, #4e73df, #224abe);
    color: white;
}
.info-label {
    font-size: 0.75rem;
    font-weight: 700;
    color: #858796;
    text-transform: uppercase;
}
.info-value {
    font-size: 1rem;
    font-weight: 600;
    color: #3a3b45;
}

/* Ekranda yazdırma alanı gizli */
#print-section {
    display: none;
}

/* ==========================================================================
   2. PRINT MODU
   ========================================================================== */
@media print {

    /* Sayfa ayarı */
    @page {
        size: A4 portrait;
        margin: 12mm;
    }

    * {
        box-sizing: border-box !important;
    }

    html, body {
        width: 100%;
        margin: 0;
        padding: 0;
        background: #fff;
        font-family: "Times New Roman", Times, serif;
        font-size: 11px;
        color: #000;
    }

    /* Yönetim paneli öğelerini gizle */
    nav,
    header,
    footer,
    .sidebar,
    .navbar,
    .btn,
    .breadcrumb,
    .no-print,
    .card,
    .container-fluid > div:not(#print-section) {
        display: none !important;
    }

    /* SADECE PRINT ALANI */
    #print-section {
        display: block !important;
        width: 100%;
        padding: 0;
        margin: 0 auto;
        background: #fff;
    }

    /* TABLOLAR */
    .print-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
        margin-bottom: 10px;
    }

    .print-table th,
    .print-table td {
        border: 1px solid #000;
        padding: 5px 6px;
        vertical-align: middle;
        word-wrap: break-word;
        overflow-wrap: break-word;
    }

    /* BAŞLIKLAR */
    .header-title {
        font-size: 16px;
        font-weight: bold;
        text-align: center;
    }

    .section-header {
        background-color: #dbead5 !important;
        font-weight: bold;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    /* DOKÜMAN BİLGİ TABLOSU */
    .doc-info-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 9px;
    }

    .doc-info-table td {
        border: 1px solid #000;
        padding: 2px 4px;
    }

    /* LABEL */
    .label-cell {
        font-weight: bold;
        background-color: #f8f9fa !important;
        -webkit-print-color-adjust: exact;
        width: 20%;
    }

    /* TAAHHÜT */
    .taahhut-header {
        color: #d4a017 !important;
        font-weight: bold;
        margin-bottom: 5px;
        -webkit-print-color-adjust: exact;
    }

    .taahhut-box {
        border: 1px solid #000;
        padding: 10px;
        margin-bottom: 10px;
    }

    /* LOGO */
    img {
        max-width: 100%;
        height: auto;
    }
}
</style>
@endpush


@section('content')
<div class="container-fluid px-4 mt-4">

    {{-- ==========================================================================
         EKRAN GÖRÜNÜMÜ (YÖNETİM PANELİ)
         ========================================================================== --}}
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <span class="text-primary">#{{ $task->code }}</span> Görev Detayı
            </h1>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.tasks.index') }}" class="btn btn-secondary shadow-sm">
                <i class="fas fa-arrow-left me-1"></i> Listeye Dön
            </a>
            <button onclick="window.print()" class="btn btn-primary shadow-sm">
                <i class="fas fa-print me-1"></i> Görev Emri Yazdır
            </button>
            <a href="{{ route('admin.tasks.edit', $task->id) }}" class="btn btn-warning shadow-sm">
                <i class="fas fa-edit me-1"></i> Düzenle
            </a>
            <button type="button" class="btn btn-danger shadow-sm" data-bs-toggle="modal" data-bs-target="#deleteModal">
                <i class="fas fa-trash me-1"></i> Sil
            </button>
        </div>
    </div>

    {{-- DASHBOARD ÖZET KARTLARI --}}
    <div class="row no-print">
        {{-- Kart 1: Görev Bilgisi --}}
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Görev Başlığı</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{Str::limit($task->title, 20) }}</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-heading fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kart 2: Durum ve Öncelik --}}
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Durum / Öncelik</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $task->status }} / {{ $task->priority }}
                            </div>
                        </div>
                        <div class="col-auto"><i class="fas fa-thermometer-half fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kart 3: Sorumlular --}}
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Sorumlular</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                @if($task->responsibles->count() > 0)
                                    {{ $task->responsibles->count() }} Kişi
                                @else
                                    Atanmamış
                                @endif
                            </div>
                        </div>
                        <div class="col-auto"><i class="fas fa-users fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kart 4: İlerleme --}}
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">İlerleme</div>
                            <div class="row no-gutters align-items-center">
                                <div class="col-auto">
                                    <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">%{{ $task->progress }}</div>
                                </div>
                                <div class="col">
                                    <div class="progress progress-sm mr-2">
                                        <div class="progress-bar bg-info" role="progressbar" style="width: {{ $task->progress }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-auto"><i class="fas fa-percent fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- DETAYLI BİLGİLER --}}
    <div class="row no-print">
        {{-- Sol Kolon: Detaylar --}}
        <div class="col-lg-8 mb-4">
            <div class="card shadow">
                <div class="card-header py-3 bg-light">
                    <h6 class="m-0 font-weight-bold text-primary">Görev Açıklaması</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <span class="text-muted small d-block mb-1">Başlangıç - Bitiş Tarihleri:</span>
                        <strong>{{ $task->start_date->format('d.m.Y H:i') }}</strong>
                        <i class="fas fa-arrow-right mx-2 text-muted"></i>
                        <strong>{{ $task->due_date ? $task->due_date->format('d.m.Y H:i') : 'Belirsiz' }}</strong>
                    </div>
                    <hr>
                    <div class="bg-light p-3 rounded border">
                        {!! nl2br(e($task->description)) !!}
                    </div>
                </div>
            </div>
        </div>

        {{-- Sağ Kolon: Bağlantılar --}}
        <div class="col-lg-4 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-light">
                    <h6 class="m-0 font-weight-bold text-info">Bağlantılar</h6>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Müşteri
                            <span class="fw-bold">{{ $task->customer->name ?? '-' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Teklif
                            <span class="fw-bold">{{ $task->offer->offer_no ?? '-' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Ölçüm Planı
                            <span class="fw-bold">{{ $task->plan->plan_code ?? '-' }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="card shadow">
                <div class="card-header py-3 bg-light">
                    <h6 class="m-0 font-weight-bold text-warning">Sorumlu Personeller</h6>
                </div>
                <div class="card-body">
                    @forelse($task->responsibles as $user)
                        <div class="d-flex align-items-center mb-2">
                            <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px; font-size: 12px;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <span>{{ $user->name }}</span>
                        </div>
                    @empty
                        <span class="text-muted">Atanmamış</span>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

</div>

{{-- ==========================================================================
     YAZDIRILACAK ALAN (Sadece Print Modunda Görünür)
     "GÖREV EMRİ FORMU" (FR-TSK-01)
     ========================================================================== --}}
<div id="print-section">
    
    {{-- 1. HEADER --}}
    <table class="print-table header-table">
        <tr>
            <td width="20%" class="text-center" style="border-right: 1px solid #000;">
                <img src="{{ asset(config('settings.company_logo', 'images/logo.png')) }}" alt="Logo" style="max-width: 130px; max-height: 60px;">
            </td>
            <td width="55%" class="header-title" style="border-left: none; border-right: none;">
                GÖREV EMRİ FORMU
            </td>
            <td width="25%" style="padding: 0; border-left: 1px solid #000;">
                <table class="doc-info-table" style="margin: 0;">
                    <tr><td width="40%" style="font-weight: bold;">Doküman No</td><td>FR-TSK-01</td></tr>
                    <tr><td style="font-weight: bold;">Yayın Tarihi</td><td>{{ date('d.m.Y') }}</td></tr>
                    <tr><td style="font-weight: bold;">Rev.No</td><td>00</td></tr>
                    <tr><td style="font-weight: bold; border-bottom:none;">Sayfa No</td><td style="border-bottom:none;">1/1</td></tr>
                </table>
            </td>
        </tr>
    </table>

    {{-- 2. GÖREV BİLGİLERİ --}}
    <table class="print-table">
        <tr class="section-header">
            <td colspan="4">Görev Bilgileri</td>
        </tr>
        <tr>
            <td class="label-cell">Görev Kodu</td>
            <td width="35%">{{ $task->code }}</td>
            <td class="label-cell">Görev Tipi</td>
            <td width="30%">{{ $task->type ?? 'Genel' }}</td>
        </tr>
        <tr>
            <td class="label-cell">Görev Tanımı</td>
            <td colspan="3">{{ $task->title }}</td>
        </tr>
        <tr>
            <td class="label-cell">Öncelik</td>
            <td>{{ $task->priority }}</td>
            <td class="label-cell">Durum</td>
            <td>{{ $task->status }}</td>
        </tr>
        <tr>
            <td class="label-cell">Başlangıç Tarihi</td>
            <td>{{ $task->start_date->format('d.m.Y H:i') }}</td>
            <td class="label-cell">Planlanan Bitiş</td>
            <td>{{ $task->due_date ? $task->due_date->format('d.m.Y H:i') : '-' }}</td>
        </tr>
    </table>

    {{-- 3. BAĞLANTI BİLGİLERİ --}}
    <table class="print-table">
        <tr class="section-header">
            <td colspan="4">İlgili Müşteri ve Proje Bilgileri</td>
        </tr>
        <tr>
            <td class="label-cell">Müşteri</td>
            <td colspan="3">{{ $task->customer->name ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label-cell">İlgili Teklif No</td>
            <td>{{ $task->offer->offer_no ?? '-' }}</td>
            <td class="label-cell">İlgili Plan Kodu</td>
            <td>{{ $task->plan->plan_code ?? '-' }}</td>
        </tr>
    </table>

    {{-- 4. AÇIKLAMA --}}
    <table class="print-table">
        <tr class="section-header">
            <td>Görev Açıklaması ve Detaylar</td>
        </tr>
        <tr>
            <td style="height: 150px; vertical-align: top; padding: 10px;">
                {!! nl2br(e($task->description)) !!}
            </td>
        </tr>
    </table>

    <br>

    {{-- 5. SORUMLULAR VE ONAY --}}
    <div class="taahhut-header">Görev Atama ve Onay</div>
    <div class="taahhut-box">
        <table class="print-table" style="border: none; margin: 0;">
            <tr>
                <td style="width: 50%; vertical-align: top; border: none;">
                    <strong>Sorumlu Personeller:</strong>
                    <ul style="margin-top: 5px; padding-left: 20px;">
                        @forelse($task->responsibles as $user)
                            <li>{{ $user->name }}</li>
                        @empty
                            <li>Atanmamış</li>
                        @endforelse
                    </ul>
                </td>
                <td style="width: 50%; vertical-align: top; border: none;">
                    <strong>Bilgilendirilecekler (CC):</strong>
                    <ul style="margin-top: 5px; padding-left: 20px;">
                        @forelse($task->observers as $user)
                            <li>{{ $user->name }}</li>
                        @empty
                            <li>-</li>
                        @endforelse
                    </ul>
                </td>
            </tr>
        </table>
    </div>

    {{-- İMZA ALANI --}}
    <table class="print-table" style="margin-top: 20px;">
        <tr class="section-header">
            <td width="50%">Görevi Atayan (Onay)</td>
            <td width="50%">Görevi Alan (Teslim)</td>
        </tr>
        <tr>
            <td style="height: 80px; vertical-align: top;">
                <strong>Adı Soyadı:</strong> {{ $task->creator->name ?? 'Sistem' }}<br>
                <strong>Tarih:</strong> {{ $task->created_at->format('d.m.Y') }}<br><br>
                <div style="text-align: center;">Imza</div>
            </td>
            <td style="height: 80px; vertical-align: top;">
                <strong>Adı Soyadı:</strong> ........................................<br>
                <strong>Tarih:</strong> ...... / ...... / 20......<br><br>
                <div style="text-align: center;">Imza</div>
            </td>
        </tr>
    </table>

    <div class="text-center" style="margin-top: 20px; font-size: 10px; color: #555;">
        Bu belge sistem tarafından otomatik oluşturulmuştur. Çıktı Tarihi: {{ date('d.m.Y H:i') }}
    </div>

</div>

{{-- SİLME MODALI --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Görevi Sil</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <p>Bu görevi silmek istediğinize emin misiniz?</p>
                <small class="text-danger">Bu işlem geri alınamaz (Statü 'Silindi' yapılacak).</small>
            </div>
            <div class="modal-footer justify-content-center">
                <form id="deleteForm" action="{{ route('admin.tasks.destroy', $task->id) }}" method="POST">
                    @csrf 
                    @method('DELETE')
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                    <button type="submit" class="btn btn-danger">Sil</button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Silme işlemi için ekstra JS gerekmiyor, form submit yeterli.
</script>
@endpush