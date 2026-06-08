<div class="modal fade" id="resultModal{{ $sample->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            
            {{-- MODAL BAŞLIK VE HAM DATA İNDİRME ALANI --}}
            <div class="modal-header bg-dark text-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="modal-title fw-bold m-0">
                    <i class="fas fa-clipboard-check me-2"></i> Analiz Sonuçları - <span class="text-warning">{{ $sample->barcode }}</span>
                </h5>
                <div class="d-flex gap-2">
                    @if($sample->offer && $sample->offer->raw_data_file)
                        <a href="{{ asset('storage/' . $sample->offer->raw_data_file) }}" target="_blank" class="btn btn-sm btn-success fw-bold shadow-sm">
                            <i class="fas fa-file-archive me-1"></i> Kanıt / Ham Data İndir
                        </a>
                    @endif
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
            </div>

            <div class="modal-body bg-light p-4">
                
                {{-- YENİ: GRAFİK ALANI --}}
                <div class="card shadow-sm border-0 mb-4 rounded-3">
                    <div class="card-body">
                        <h6 class="fw-bold text-muted mb-3"><i class="fas fa-chart-bar me-2"></i> Alt Parametre (Element) Değerleri Grafiği</h6>
                        <div style="height: 250px;">
                            <canvas id="chartModal{{ $sample->id }}"></canvas>
                        </div>
                    </div>
                </div>

                {{-- SONUÇLAR TABLOSU --}}
                <div class="table-responsive border rounded bg-white shadow-sm">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.85rem;">
                        <thead class="table-light">
                            <tr>
                                <th>Parametre Adı & Kapsam</th>
                                <th>Metot</th>
                                <th>Analist</th>
                                <th class="text-center">Limit (Min-Max)</th>
                                <th>Sonuç Değeri</th>
                                <th>Belirsizlik</th>
                                <th>Durum</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sample->workOrders as $wo)
                                @php
                                    $res = $wo->result;
                                    $param = $wo->parameter;
                                    $scopeName = $param->scopeType->name ?? 'Tanımsız Kapsam';
                                    
                                    // Sonuç JSON mu (Ağır Metal/Alt Parametre mi) kontrolü
                                    $valStr = $res->result_value ?? '';
                                    $isJson = false;
                                    $decoded = [];
                                    if(is_string($valStr) && is_array(json_decode($valStr, true)) && (json_last_error() == JSON_ERROR_NONE)) {
                                        $isJson = true;
                                        $decoded = json_decode($valStr, true);
                                    }

                                    $conformanceClass = 'bg-secondary';
                                    if(isset($res->conformance)) {
                                        if($res->conformance == 'Uygun') $conformanceClass = 'bg-success';
                                        if($res->conformance == 'Uygun Değil') $conformanceClass = 'bg-danger';
                                    }
                                @endphp
                                <tr>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $param->name ?? '-' }}</div>
                                        <div class="small text-danger fw-bold"><i class="fas fa-layer-group me-1"></i>{{ $scopeName }}</div>
                                    </td>
                                    <td class="text-muted"><small>{{ $wo->method->code ?? ($param->analysis_methods ?? '-') }}</small></td>
                                    <td><small><i class="fas fa-user-circle me-1"></i>{{ $wo->analyst->name ?? '-' }}</small></td>
                                    
                                    <td class="text-center text-muted fw-bold">
                                        {{ $param->limit_min ?? '-' }} / {{ $param->limit_max ?? '-' }}
                                    </td>
                                    
                                    <td>
                                        {{-- JSON VERİSİNİ TABLO İÇİNDE ŞIK GÖSTERME --}}
                                        @if($isJson)
                                            <div class="p-2 bg-light border rounded">
                                                <table class="table table-sm table-borderless mb-0">
                                                    @foreach($decoded as $sub)
                                                        @if(!empty($sub['value']))
                                                            <tr>
                                                                <td class="p-0 text-muted" width="60%"><small>{{ $sub['name'] ?? $sub['code'] }}:</small></td>
                                                                <td class="p-0 fw-bold text-primary"><small>{{ $sub['value'] }} {{ $sub['unit'] ?? '' }}</small></td>
                                                            </tr>
                                                        @endif
                                                    @endforeach
                                                </table>
                                            </div>
                                        @else
                                            <span class="fw-bold text-primary fs-6">{{ $valStr }}</span> <small class="text-muted">{{ $res->result_unit ?? '' }}</small>
                                        @endif
                                    </td>
                                    
                                    <td><small class="text-muted">{{ $res->uncertainty ?? '-' }}</small></td>
                                    <td><span class="badge {{ $conformanceClass }}">{{ $res->conformance ?? 'Bilgi Amaçlı' }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="modal-footer bg-light py-2 d-flex justify-content-between">
                <small class="text-muted fst-italic"><i class="fas fa-info-circle me-1"></i> Grafikte sadece sayısal olarak girilen alt parametre değerleri gösterilmektedir.</small>
                <button type="button" class="btn btn-secondary fw-bold px-4 shadow-sm" data-bs-dismiss="modal">KAPAT</button>
            </div>
        </div>
    </div>
</div>