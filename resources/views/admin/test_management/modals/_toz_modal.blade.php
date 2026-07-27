{{-- ÇOKLU TOZ (PARTİKÜL MADDE) TARTIM MODALI --}}
<div class="modal fade" id="tozResultModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-scrollable" style="max-width: 1300px;"> 
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-warning text-dark py-3">
                <h5 class="modal-title fw-bold"><i class="fas fa-balance-scale me-2"></i> Toz (Partikül Madde) Tartım ve Hesaplama İstasyonu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body bg-light p-3">
                <input type="hidden" id="currentTozSampleId" value="">
                <input type="hidden" id="currentTozParamId" value="">

                <div class="alert alert-info py-2 px-3 small border-info shadow-sm mb-3">
                    <i class="fas fa-info-circle me-1"></i> Tartım verilerini <strong>Gram (g)</strong> cinsinden giriniz. Sistem otomatik olarak miligrama (mg) çevirecek, Şahit numunesinin farkını diğer ölçümlerden düşecek ve standart hacim (Nm³) hesabını yapacaktır.
                </div>

                <div class="table-responsive bg-white shadow-sm rounded border">
                    <table class="table table-bordered table-sm align-middle mb-0 text-center" id="tozCalculationTable">
                        <thead class="table-dark text-white" style="font-size: 0.8rem;">
                            <tr>
                                <th rowspan="2" class="align-middle bg-dark text-white" width="130">Ölçüm / Barkod</th>
                                <th colspan="3" class="bg-primary bg-opacity-75 border-primary">Filtre Tartımı (g)</th>
                                <th colspan="3" class="bg-info bg-opacity-75 text-dark border-info">Geri Yıkama Tartımı (g)</th>
                                <th colspan="3" class="bg-secondary bg-opacity-75 border-secondary">Gazometre & Şartlar</th>
                                <th rowspan="2" class="align-middle bg-success bg-opacity-75 border-success" width="110">Net Kons.<br><small>(mg/Nm³)</small></th>
                            </tr>
                            <tr>
                                <th class="bg-primary bg-opacity-75 border-primary" width="85">İlk</th>
                                <th class="bg-primary bg-opacity-75 border-primary" width="85">Son</th>
                                <th class="bg-primary bg-opacity-75 border-primary" width="80">Fark(mg)</th>
                                <th class="bg-info bg-opacity-75 text-dark border-info" width="85">İlk</th>
                                <th class="bg-info bg-opacity-75 text-dark border-info" width="85">Son</th>
                                <th class="bg-info bg-opacity-75 text-dark border-info" width="80">Fark(mg)</th>
                                <th class="bg-secondary bg-opacity-75 border-secondary" width="90">Vm (L)</th>
                                <th class="bg-secondary bg-opacity-75 border-secondary" width="80">Tm (°C)</th>
                                <th class="bg-secondary bg-opacity-75 border-secondary" width="80">Pm (hPa)</th>
                            </tr>
                        </thead>
                        <tbody id="tozTbody" style="font-size: 0.85rem;">
                            <!-- Dinamik Satırlar JS ile Gelecek -->
                        </tbody>
                    </table>
                </div>

                <!-- Ortalama Sonuç Alanı -->
                <div id="tozAverageResultArea" class="mt-3 text-end" style="display:none;">
                    <h5 class="fw-bold text-dark mb-0 bg-white p-3 border rounded shadow-sm d-inline-block">
                        Ortalama Konsantrasyon: <span id="tozAverageValue" class="text-success ms-2">0.0000</span> <small class="text-muted">mg/Nm³</small>
                    </h5>
                </div>

            </div>
            <div class="modal-footer bg-white py-2 border-top">
                <button type="button" class="btn btn-secondary btn-sm fw-bold px-4" data-bs-dismiss="modal">İPTAL</button>
                <button type="button" class="btn btn-success btn-sm fw-bold px-4 shadow-sm" id="btnSaveTozResultModal">
                    <i class="fas fa-save me-1"></i> KAYDET VE BİRLEŞTİR
                </button>
            </div>
        </div>
    </div>
</div>