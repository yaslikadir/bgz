<div class="modal fade" id="resultModal{{ $sample->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title small fw-bold">Analiz Sonuçları: {{ $sample->barcode }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <table class="table table-sm table-striped mb-0 small">
                    <thead>
                        <tr>
                            <th>Parametre</th>
                            <th>Sonuç</th>
                            <th>Limitler</th>
                            <th class="text-center">Durum</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sample->workOrders as $wo)
                        <tr>
                            <td>{{ $wo->parameter->name }}</td>
                            <td class="fw-bold">{{ $wo->result->result_value ?? '-' }} {{ $wo->result->result_unit ?? '' }}</td>
                            <td class="text-muted">
                                {{ $wo->result->applied_limit_min ?? '0' }} - {{ $wo->result->applied_limit_max ?? '∞' }}
                            </td>
                            <td class="text-center">
                                @if(optional($wo->result)->conformance == 'Uygun')
                                    <span class="badge bg-success">UYGUN</span>
                                @elseif(optional($wo->result)->conformance == 'Uygun Değil')
                                    <span class="badge bg-danger">UYGUN DEĞİL</span>
                                @else
                                    <span class="badge bg-secondary">-</span>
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