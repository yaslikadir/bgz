{{-- ÇEVRE HAVASI PM 10 (SADECE FİLTRE) VERİ GİRİŞ MODALI --}}
<div class="modal fade" id="pm10ResultModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered"> 
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-dark text-white py-3">
                <h5 class="modal-title fw-bold"><i class="fas fa-wind text-info me-2"></i> Çevre Havası PM 10 Tartım Girişi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body bg-light p-4">
                <input type="hidden" id="currentPm10SampleId">
                <input type="hidden" id="currentPm10ParamId">
                
                <div class="alert alert-info text-dark border-info shadow-sm small fw-bold">
                    <i class="fas fa-info-circle me-1"></i> Tartım verilerini <b>Gram (g)</b> cinsinden giriniz. Sistem otomatik olarak miligrama (mg) çevirecektir.
                </div>
                <div id="pm10FieldDataWarning" class="alert alert-warning border-warning shadow-sm small fw-bold py-2" style="display:none;">
                    <i class="fas fa-exclamation-triangle me-1"></i> Saha verisi eksik: Son tartım bekleniyor.
                </div>

                <div class="card shadow-sm border-0 border-start border-4 border-info">
                    <div class="card-header bg-white py-2 fw-bold text-info"><i class="fas fa-filter me-1"></i> Filtre Tartımı</div>
                    <div class="card-body py-3">
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered align-middle text-center mb-3 bg-white">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-start">Tartım</th>
                                        <th>1. Tartım (g)</th>
                                        <th>2. Tartım (g)</th>
                                        <th>3. Tartım (g)</th>
                                        <th>Ort. (g)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <th class="text-start">İlk Tartım (Dara)</th>
                                        <td><input type="number" step="any" id="pm10_t1_ilk" class="form-control form-control-sm pm10-calc-input text-center" placeholder="0.00000"></td>
                                        <td><input type="number" step="any" id="pm10_t2_ilk" class="form-control form-control-sm pm10-calc-input text-center" placeholder="0.00000"></td>
                                        <td><input type="number" step="any" id="pm10_t3_ilk" class="form-control form-control-sm pm10-calc-input text-center" placeholder="0.00000"></td>
                                        <td><input type="text" id="pm10_filtre_ilk" class="form-control form-control-sm bg-light fw-bold text-primary text-center" readonly tabindex="-1"></td>
                                    </tr>
                                    <tr>
                                        <th class="text-start">Son Tartım (Brüt)</th>
                                        <td><input type="number" step="any" id="pm10_t1_son" class="form-control form-control-sm pm10-calc-input text-center" placeholder="0.00000"></td>
                                        <td><input type="number" step="any" id="pm10_t2_son" class="form-control form-control-sm pm10-calc-input text-center" placeholder="0.00000"></td>
                                        <td><input type="number" step="any" id="pm10_t3_son" class="form-control form-control-sm pm10-calc-input text-center" placeholder="0.00000"></td>
                                        <td><input type="text" id="pm10_filtre_son" class="form-control form-control-sm bg-light fw-bold text-primary text-center" readonly tabindex="-1"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        
                        <hr class="text-muted">

                        <div class="input-group input-group-sm border border-success rounded shadow-sm">
                            <span class="input-group-text bg-success text-white fw-bold" style="width: 120px;">Net Toz (Fark)</span>
                            <input type="text" id="pm10_filtre_fark" class="form-control bg-white fw-bold text-success fs-6" readonly tabindex="-1">
                            <span class="input-group-text bg-success text-white fw-bold">mg</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light py-3 border-top shadow-sm">
                <button type="button" class="btn btn-secondary fw-bold px-4" data-bs-dismiss="modal">Kapat</button>
                <button type="button" class="btn btn-info text-dark fw-bold px-5 shadow-sm" id="btnSavePm10ResultModal">
                    <i class="fas fa-save me-1"></i> Tartımı Kaydet
                </button>
            </div>
        </div>
    </div>
</div>
