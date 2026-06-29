{{-- TOZ (PARTİKÜL MADDE) EMİSYONU HESAPLAMA VE VERİ GİRİŞ MODALI --}}
<div class="modal fade" id="tozResultModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-lg"> 
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-dark text-white py-3">
                <h5 class="modal-title fw-bold"><i class="fas fa-industry text-warning me-2"></i> Toz (Partikül Madde) Analiz Girişi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body bg-light p-4">
                <input type="hidden" id="currentTozSampleId">
                <input type="hidden" id="currentTozParamId">
                
                <div class="alert alert-warning text-dark border-warning shadow-sm small fw-bold">
                    <i class="fas fa-info-circle me-1"></i> Tartım verilerini <b>Gram (g)</b> cinsinden giriniz. Sistem otomatik olarak miligrama (mg) çevirip standart hacim (Nm³) hesabını yapacaktır.
                </div>

                <div class="row g-3">
                    {{-- 1. TARTIM BÖLÜMÜ --}}
                    <div class="col-md-6">
                        <div class="card shadow-sm border-0 border-start border-4 border-info h-100">
                            <div class="card-header bg-white py-2 fw-bold text-info"><i class="fas fa-filter me-1"></i> Filtre Tartımı</div>
                            <div class="card-body py-2">
                                <div class="input-group input-group-sm mb-2">
                                    <span class="input-group-text bg-light" style="width: 110px;">İlk Tartım</span>
                                    <input type="number" step="any" id="toz_filtre_ilk" class="form-control toz-calc-input" placeholder="0.0000">
                                    <span class="input-group-text bg-light text-muted">g</span>
                                </div>
                                <div class="input-group input-group-sm mb-2">
                                    <span class="input-group-text bg-light" style="width: 110px;">Son Tartım</span>
                                    <input type="number" step="any" id="toz_filtre_son" class="form-control toz-calc-input" placeholder="0.0000">
                                    <span class="input-group-text bg-light text-muted">g</span>
                                </div>
                                <div class="input-group input-group-sm mt-3 border border-info rounded">
                                    <span class="input-group-text bg-info-subtle fw-bold" style="width: 110px;">Filtre Net</span>
                                    <input type="text" id="toz_filtre_fark" class="form-control bg-white fw-bold text-info" readonly tabindex="-1">
                                    <span class="input-group-text bg-info-subtle fw-bold">mg</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 2. GERİ YIKAMA BÖLÜMÜ --}}
                    <div class="col-md-6">
                        <div class="card shadow-sm border-0 border-start border-4 border-secondary h-100">
                            <div class="card-header bg-white py-2 fw-bold text-secondary"><i class="fas fa-tint me-1"></i> Geri Yıkama Tartımı</div>
                            <div class="card-body py-2">
                                <div class="input-group input-group-sm mb-2">
                                    <span class="input-group-text bg-light" style="width: 110px;">İlk Tartım</span>
                                    <input type="number" step="any" id="toz_yikama_ilk" class="form-control toz-calc-input" placeholder="0.0000">
                                    <span class="input-group-text bg-light text-muted">g</span>
                                </div>
                                <div class="input-group input-group-sm mb-2">
                                    <span class="input-group-text bg-light" style="width: 110px;">Son Tartım</span>
                                    <input type="number" step="any" id="toz_yikama_son" class="form-control toz-calc-input" placeholder="0.0000">
                                    <span class="input-group-text bg-light text-muted">g</span>
                                </div>
                                <div class="input-group input-group-sm mt-3 border border-secondary rounded">
                                    <span class="input-group-text bg-secondary text-white fw-bold bg-opacity-75" style="width: 110px;">Yıkama Net</span>
                                    <input type="text" id="toz_yikama_fark" class="form-control bg-white fw-bold text-secondary" readonly tabindex="-1">
                                    <span class="input-group-text bg-secondary text-white fw-bold bg-opacity-75">mg</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 3. GAZOMETRE / CİHAZ ÖLÇÜM ŞARTLARI --}}
                    <div class="col-12">
                        <div class="card shadow-sm border-0 border-start border-4 border-primary">
                            <div class="card-header bg-white py-2 fw-bold text-primary"><i class="fas fa-tachometer-alt me-1"></i> Gazometre & Ölçüm Şartları</div>
                            <div class="card-body py-2">
                                <div class="row g-2">
                                    <div class="col-md-4">
                                        <label class="small text-muted fw-bold">Çekilen Hacim (Vm)</label>
                                        <div class="input-group input-group-sm">
                                            <input type="number" step="any" id="toz_vm" class="form-control toz-calc-input border-primary" placeholder="Litre">
                                            <span class="input-group-text bg-light text-muted">L</span>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="small text-muted fw-bold">Sıcaklık (Tm)</label>
                                        <div class="input-group input-group-sm">
                                            <input type="number" step="any" id="toz_tm" class="form-control toz-calc-input border-primary" placeholder="Ortalama">
                                            <span class="input-group-text bg-light text-muted">°C</span>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="small text-muted fw-bold">Basınç (Pm)</label>
                                        <div class="input-group input-group-sm">
                                            <input type="number" step="any" id="toz_pm" class="form-control toz-calc-input border-primary" placeholder="Ortalama">
                                            <span class="input-group-text bg-light text-muted">hPa</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 4. OTOMATİK HESAPLANAN SONUÇLAR --}}
                    <div class="col-12 mt-4">
                        <div class="p-3 bg-success-subtle border border-success rounded shadow-sm">
                            <h6 class="fw-bold text-success border-bottom border-success pb-2 mb-3"><i class="fas fa-calculator me-1"></i> Formülasyon ve Sonuç</h6>
                            <div class="row g-2">
                                <div class="col-md-4">
                                    <label class="small text-success fw-bold">Toplam Toz Kütlesi</label>
                                    <div class="input-group input-group-sm">
                                        <input type="text" id="toz_toplam_mg" class="form-control fw-bold bg-white text-dark" readonly tabindex="-1">
                                        <span class="input-group-text bg-success text-white fw-bold">mg</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="small text-success fw-bold">Standart Hacim (Vm<sub>std</sub>)</label>
                                    <div class="input-group input-group-sm">
                                        <input type="text" id="toz_vm_std" class="form-control fw-bold bg-white text-dark" readonly tabindex="-1">
                                        <span class="input-group-text bg-success text-white fw-bold">Nm³</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="small text-danger fw-bold">Toz Konsantrasyonu</label>
                                    <div class="input-group input-group-sm">
                                        <input type="text" id="toz_konsantrasyon" class="form-control fw-bold text-danger border-danger fs-6" readonly tabindex="-1">
                                        <span class="input-group-text bg-danger text-white fw-bold">mg/Nm³</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <div class="modal-footer bg-light py-3 border-top shadow-sm">
                <button type="button" class="btn btn-secondary fw-bold px-4" data-bs-dismiss="modal">Kapat</button>
                <button type="button" class="btn btn-success fw-bold px-5 shadow-sm" id="btnSaveTozResultModal">
                    <i class="fas fa-check-circle me-1"></i> Tartım Verilerini ve Sonucu Kaydet
                </button>
            </div>
        </div>
    </div>
</div>