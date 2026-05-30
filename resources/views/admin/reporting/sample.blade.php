@extends('layouts.admin')
@section('title', 'Raporlama ve Onay')

@section('content')
<div class="container-fluid px-4 mt-4">
    <h1 class="h3 mb-4 text-gray-800"><i class="fas fa-file-signature me-2 text-primary"></i>Raporlama Bekleyen Numuneler</h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th>Numune Kodu</th>
                            <th>Müşteri</th>
                            <th>Kabul Tarihi</th>
                            <th>Analiz Durumu</th>
                            <th class="text-center">İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($readySamples as $sample)
                        <tr>
                            <td class="fw-bold">{{ $sample->barcode }}</td>
                            <td>{{ $sample->offer->customer->name ?? '-' }}</td>
                            <td>{{ $sample->accepted_at->format('d.m.Y') }}</td>
                            <td>
                                {{-- Burada numunenin genel bir özetini gösterelim --}}
                                @php
                                    $failCount = 0;
                                    foreach($sample->workOrders as $wo) {
                                        if($wo->result && $wo->result->conformance == 'Uygun Değil') {
                                            $failCount++;
                                        }
                                    }
                                @endphp

                                @if($failCount > 0)
                                    <span class="badge bg-danger p-2"><i class="fas fa-exclamation-triangle me-1"></i> {{ $failCount }} Parametre Uygunsuz</span>
                                @else
                                    <span class="badge bg-success p-2"><i class="fas fa-check-circle me-1"></i> Tüm Sonuçlar Uygun</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#resultModal{{ $sample->id }}">
                                    <i class="fas fa-search me-1"></i> Sonuçları İncele
                                </button>
                                <a href="{{ route('admin.reporting.show', $sample->id) }}" class="btn btn-sm btn-dark">
                                    <i class="fas fa-print me-1"></i> Rapor Oluştur
                                </a>
                            </td>
                        </tr>

                        {{-- MODAL: SONUÇ DETAYLARI --}}
                        <div class="modal fade" id="resultModal{{ $sample->id }}" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header bg-light">
                                        <h5 class="modal-title">Analiz Sonuçları: {{ $sample->barcode }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body p-0">
                                        <table class="table table-striped mb-0">
                                            <thead>
                                                <tr>
                                                    <th>Parametre</th>
                                                    <th>Bulunan Değer</th>
                                                    <th>Limitler (Min-Max)</th>
                                                    <th class="text-center">Değerlendirme</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($sample->workOrders as $wo)
                                                <tr>
                                                    <td>{{ $wo->parameter->name }}</td>
                                                    <td class="fw-bold">{{ $wo->result->result_value ?? '-' }} {{ $wo->result->result_unit ?? '' }}</td>
                                                    <td class="small text-muted">
                                                        {{ $wo->result->applied_limit_min ?? '0' }} - {{ $wo->result->applied_limit_max ?? '∞' }}
                                                    </td>
                                                    <td class="text-center">
                                                        @if($wo->result->conformance == 'Uygun')
                                                            <span class="badge bg-success">UYGUN</span>
                                                        @elseif($wo->result->conformance == 'Uygun Değil')
                                                            <span class="badge bg-danger animate__animated animate__pulse animate__infinite">UYGUN DEĞİL</span>
                                                        @else
                                                            <span class="badge bg-secondary">BİLGİ</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kapat</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                <i class="fas fa-inbox fa-3x mb-3 text-gray-300"></i><br>
                                Raporlanacak numune bulunmamaktadır.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection