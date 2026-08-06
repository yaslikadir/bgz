<div class="modal fade" id="equipmentModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 98%;">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-warning py-3">
                <h5 class="modal-title fw-bold text-dark"><i class="fas fa-balance-scale me-2"></i> Tartım / Filtre Hazırlık - <span id="modalOfferNo"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body bg-light p-3">
                <div class="alert alert-info border-info py-2 small fw-bold mb-3">
                    <i class="fas fa-info-circle me-1"></i> Tüm değerleri ve o işleme ait <b>Tarihleri</b> satır bazlı girebilirsiniz. Değeri girilmeyen satırların tarihi PDF'e yansımaz.
                </div>

                <div class="row mb-2 px-1">
                    <div class="col-md-5">
                        <label class="fw-bold text-dark mb-1" style="font-size: 0.8rem;">Tartımı Yapan Personel</label>
                        <div class="input-group input-group-sm shadow-sm">
                            <span class="input-group-text bg-light text-muted border-secondary"><i class="fas fa-user-edit"></i></span>
                            <input type="text" id="globalTartimiYapan" class="form-control bg-white fw-bold text-dark border-secondary" value="{{ auth()->user()->name }} {{ auth()->user()->surname ?? '' }}" readonly>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-end mb-2 px-1 mt-4 border-bottom pb-2">
                    <h6 class="fw-bold text-dark mb-0"><i class="fas fa-vials me-1 text-primary"></i> Parametre Listesi</h6>
                    <div class="btn-group btn-group-sm shadow-sm" role="group">
                        <button type="button" class="btn btn-outline-secondary fw-bold active text-dark btn-m-filter" data-show="all">Tümü</button>
                        <button type="button" class="btn btn-outline-warning fw-bold text-secondary btn-m-filter" data-show="waiting"><i class="fas fa-hourglass-half"></i> Bekleyenler</button>
                        <button type="button" class="btn btn-outline-success fw-bold text-secondary btn-m-filter" data-show="filled"><i class="fas fa-check-double"></i> Girilenler</button>
                    </div>
                </div>
                
                <div class="table-responsive bg-white shadow-sm rounded p-2" style="max-height: 55vh; overflow-y: auto;">
                    <table class="table table-bordered align-middle mb-0" style="font-size: 0.75rem;">
                        <thead class="table-dark text-center sticky-top" style="z-index: 1;">
                            <tr>
                                <th width="8%">Barkod</th>
                                <th width="12%">Parametre</th>
                                <th width="7%">Filtre No</th>
                                <th width="10%">Cinsi</th>
                                <th width="5%">Nem</th>
                                <th width="5%">Sıc.</th>
                                <th width="7%">1. Tartım</th>
                                <th width="7%">2. Tartım</th>
                                <th width="7%">3. Tartım</th>
                                <th width="8%">Ort.(g)</th>
                                <th width="12%">İşlem Tarihi</th>
                            </tr>
                        </thead>
                        <tbody id="equipmentTbody">
                            <!-- JS DOLDURACAK -->
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer bg-white border-top shadow-sm">
                <input type="hidden" id="currentOfferId">
                <button type="button" class="btn btn-secondary px-4 fw-bold" data-bs-dismiss="modal">Kapat</button>
                <button type="button" class="btn btn-success px-4 fw-bold shadow-sm" id="btnSaveEquipment"><i class="fas fa-save me-1"></i> Değerleri Kaydet</button>
            </div>
        </div>
    </div>
</div>

{{-- STOKTAN FİLTRE ARAMA MODALI (İKİNCİ MODAL) --}}
<div class="modal fade" id="filterSearchModal" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-dark py-3">
                <h5 class="modal-title fw-bold text-white"><i class="fas fa-search me-2"></i> Stoktan Filtre Seç</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body bg-light p-3">
                <div class="input-group mb-3 shadow-sm">
                    <span class="input-group-text bg-white border-primary text-primary"><i class="fas fa-search"></i></span>
                    <input type="text" id="filterSearchInput" class="form-control border-primary fw-bold" placeholder="Filtre No yazarak arayın...">
                </div>
                <div class="table-responsive bg-white shadow-sm rounded" style="max-height: 300px; overflow-y: auto;">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.8rem;">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th>Filtre No</th>
                                <th>İlk Ort.(g)</th>
                                <th>Kapsül Ort.(g)</th>
                                <th class="text-center">İşlem</th>
                            </tr>
                        </thead>
                        <tbody id="filterSearchResults">
                            <!-- JS DOLDURACAK -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>