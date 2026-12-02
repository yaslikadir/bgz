<div class="modal fade" id="settlingDustModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-info text-dark">
                <h5 class="modal-title fw-bold"><i class="fas fa-weight me-2"></i>Çöken Toz Tartım Girişi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="settlingDustSampleId"><input type="hidden" id="settlingDustParamId">
                <div class="alert alert-info">Her tartım türü için üç ölçüm değerini gram (g) cinsinden girin. Ortalama ve gram cinsinden sonuçlar Excel dosyasında otomatik hesaplanır.</div>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle text-center">
                        <thead class="table-light"><tr><th class="text-start">Tartım Türü</th><th>1. Ölçüm (g)</th><th>2. Ölçüm (g)</th><th>3. Ölçüm (g)</th><th>Ortalama (g)</th></tr></thead>
                        <tbody id="settlingDustTbody"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal">İptal</button><button class="btn btn-success fw-bold" id="btnSaveSettlingDust"><i class="fas fa-save me-1"></i> Ölçümleri Kaydet</button></div>
        </div>
    </div>
</div>
<div class="modal fade" id="settlingDustExcelModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
        <div class="modal-header bg-success text-white"><h5 class="modal-title fw-bold">Excel’e Aktar</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
        <div class="modal-body"><p class="text-muted">Teklifteki kaydedilmiş Çöken Toz ölçümleri Excel şablonuna aktarılacak.</p>
            <label class="form-label fw-bold" for="settlingDustHumidity">Nem (RH) (%)</label><input id="settlingDustHumidity" class="form-control mb-3" type="number" min="0" max="100" step="any" value="52.4" required>
            <label class="form-label fw-bold" for="settlingDustTemperature">Sıcaklık (°C)</label><input id="settlingDustTemperature" class="form-control" type="number" step="any" value="21.7" required>
        </div>
        <div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal">İptal</button><button id="btnDownloadSettlingDustExcel" class="btn btn-success fw-bold"><i class="fas fa-file-excel me-1"></i> Excel’i İndir</button></div>
    </div></div>
</div>
