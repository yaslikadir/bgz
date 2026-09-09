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

                <div class="row g-2 mb-3 px-1" id="modalFilterPanel">
                    <div class="col-lg-5 col-md-6">
                        <label for="modalParameterSearch" class="form-label fw-bold text-dark mb-1 small">
                            <i class="fas fa-filter text-primary me-1"></i> Parametre filtreleme
                        </label>
                        <div class="input-group input-group-sm shadow-sm">
                            <span class="input-group-text bg-white border-primary text-primary"><i class="fas fa-vials"></i></span>
                            <select id="modalParameterSearch" class="form-select border-primary">
                                <option value="">Tüm teklif parametreleri</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-5 col-md-6">
                        <label for="modalBarcodeSearch" class="form-label fw-bold text-dark mb-1 small">
                            <i class="fas fa-barcode text-success me-1"></i> Barkod arama
                        </label>
                        <div class="input-group input-group-sm shadow-sm">
                            <span class="input-group-text bg-white border-success text-success"><i class="fas fa-barcode"></i></span>
                            <input type="search" id="modalBarcodeSearch" class="form-control border-success" placeholder="Barkod okutun veya yazın..." autocomplete="off" inputmode="search">
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-12 d-flex align-items-end">
                        <button type="button" id="btnClearModalFilters" class="btn btn-outline-secondary btn-sm w-100">
                            <i class="fas fa-eraser me-1"></i> Temizle
                        </button>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center px-1 mb-2">
                    <div id="modalFilterResultInfo" class="small text-muted fw-bold" aria-live="polite"></div>
                    <div class="d-flex align-items-center gap-2 small">
                        <label for="modalPageLength" class="text-muted mb-0">Sayfada:</label>
                        <select id="modalPageLength" class="form-select form-select-sm" style="width: 80px;">
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                        <span id="modalPageInfo" class="text-muted">0 / 0</span>
                        <button type="button" id="modalPrevPage" class="btn btn-outline-secondary btn-sm" disabled>
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button type="button" id="modalNextPage" class="btn btn-outline-secondary btn-sm" disabled>
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-end mb-2 px-1 mt-2 border-bottom pb-2">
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
                                <th width="8%" class="p-1">
                                    <button type="button" class="btn btn-link btn-sm text-white text-decoration-none p-0 modal-sort" data-sort="barcode">Barkod <i class="fas fa-sort ms-1"></i></button>
                                </th>
                                <th width="12%" class="p-1">
                                    <button type="button" class="btn btn-link btn-sm text-white text-decoration-none p-0 modal-sort" data-sort="parameter">Parametre <i class="fas fa-sort ms-1"></i></button>
                                </th>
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
                            <tr class="bg-white column-filter-row">
                                <th class="p-1"><input type="search" id="modalColumnBarcodeFilter" class="form-control form-control-sm" placeholder="Barkod filtrele..." autocomplete="off"></th>
                                <th class="p-1"><input type="search" id="modalColumnParameterFilter" class="form-control form-control-sm" placeholder="Parametre filtrele..." autocomplete="off"></th>
                                <th colspan="9" class="p-1"></th>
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

