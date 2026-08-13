{{-- YENİ EKLEME MODALI --}}
<div class="modal fade" id="stockModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-primary py-3">
                <h5 class="modal-title fw-bold text-white"><i class="fas fa-plus-circle me-2"></i> Yeni Filtre Stokla</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formAddStock">
                @csrf
                <div class="modal-body bg-light p-4">
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="fw-bold text-dark small">Filtre No</label>
                            <input type="text" name="filter_no" class="form-control border-primary fw-bold" required>
                        </div>
                        <div class="col-md-4">
                            <label class="fw-bold text-dark small">Tartım Tarihi</label>
                            <input type="date" name="tartim_tarihi" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="fw-bold text-dark small">Tartımı Yapan</label>
                            <input type="text" name="tartimi_yapan" class="form-control" value="{{ auth()->user()->name }} {{ auth()->user()->surname ?? '' }}" readonly>
                        </div>
                        
                        <div class="col-md-12">
                            <label class="fw-bold text-dark small">Uygulanan Metot <span class="text-danger">*</span></label>
                            <select name="method_id" class="form-select border-primary fw-bold method-select" style="width: 100%;" required>
                                <option value="">Metot Seçiniz...</option>
                                @foreach($methods as $method)
                                    <option value="{{ $method->id }}">{{ $method->code }} - {{ $method->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3"><i class="fas fa-balance-scale text-primary me-2"></i> Tartım Değerleri</h6>
                    <div class="table-responsive bg-white p-2 shadow-sm rounded">
                        <table class="table table-bordered text-center align-middle mb-0" style="font-size: 0.85rem;">
                            <thead class="table-light">
                                <tr>
                                    <th width="15%">Cinsi</th>
                                    <th width="10%">Nem(RH)</th>
                                    <th width="10%">Sıcaklık(°C)</th>
                                    <th width="12%">1. Tartım</th>
                                    <th width="12%">2. Tartım</th>
                                    <th width="12%">3. Tartım</th>
                                    <th width="14%">Ortalama (g)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-bold text-start bg-light ps-2">İlk Tartım</td>
                                    <td><input type="text" name="nem_ilk" class="form-control form-control-sm"></td>
                                    <td><input type="text" name="sicaklik_ilk" class="form-control form-control-sm"></td>
                                    <td><input type="text" inputmode="decimal" name="t1_ilk" class="form-control form-control-sm t-ilk"></td>
                                    <td><input type="text" inputmode="decimal" name="t2_ilk" class="form-control form-control-sm t-ilk"></td>
                                    <td><input type="text" inputmode="decimal" name="t3_ilk" class="form-control form-control-sm t-ilk"></td>
                                    <td><input type="text" name="ortalama_ilk" id="avg_ilk" class="form-control form-control-sm bg-primary bg-opacity-10 text-primary fw-bold" readonly></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-start bg-light ps-2">Kapsül İlk Tartım</td>
                                    <td><input type="text" name="nem_kapsul" class="form-control form-control-sm"></td>
                                    <td><input type="text" name="sicaklik_kapsul" class="form-control form-control-sm"></td>
                                    <td><input type="text" inputmode="decimal" name="t1_kapsul" class="form-control form-control-sm t-kapsul"></td>
                                    <td><input type="text" inputmode="decimal" name="t2_kapsul" class="form-control form-control-sm t-kapsul"></td>
                                    <td><input type="text" inputmode="decimal" name="t3_kapsul" class="form-control form-control-sm t-kapsul"></td>
                                    <td><input type="text" name="ortalama_kapsul" id="avg_kapsul" class="form-control form-control-sm bg-info bg-opacity-10 text-info fw-bold" readonly></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer bg-white border-top shadow-sm">
                    <button type="button" class="btn btn-secondary fw-bold" data-bs-dismiss="modal">İptal</button>
                    <button type="submit" class="btn btn-primary fw-bold shadow-sm" id="btnSaveStock"><i class="fas fa-save me-1"></i> Stoğa Ekle</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- DÜZENLEME MODALI --}}
<div class="modal fade" id="editStockModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-warning py-3">
                <h5 class="modal-title fw-bold text-dark"><i class="fas fa-edit me-2"></i> Filtre Stok Düzenle</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditStock">
                @csrf
                <input type="hidden" id="edit_stock_id">
                <div class="modal-body bg-light p-4">
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="fw-bold text-dark small">Filtre No</label>
                            <input type="text" name="filter_no" id="edit_filter_no" class="form-control border-warning fw-bold" required>
                        </div>
                        <div class="col-md-4">
                            <label class="fw-bold text-dark small">Tartım Tarihi</label>
                            <input type="date" name="tartim_tarihi" id="edit_tartim_tarihi" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="fw-bold text-dark small">Tartımı Yapan</label>
                            <input type="text" name="tartimi_yapan" id="edit_tartimi_yapan" class="form-control" readonly>
                        </div>
                        
                        <div class="col-md-12">
                            <label class="fw-bold text-dark small">Uygulanan Metot <span class="text-danger">*</span></label>
                            <select name="method_id" id="edit_method_id" class="form-select border-warning fw-bold method-select" style="width: 100%;" required>
                                <option value="">Metot Seçiniz...</option>
                                @foreach($methods as $method)
                                    <option value="{{ $method->id }}">{{ $method->code }} - {{ $method->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="table-responsive bg-white p-2 shadow-sm rounded">
                        <table class="table table-bordered text-center align-middle mb-0" style="font-size: 0.85rem;">
                            <thead class="table-light">
                                <tr>
                                    <th width="15%">Cinsi</th><th width="10%">Nem(RH)</th><th width="10%">Sıcaklık(°C)</th><th width="12%">1. Tartım</th><th width="12%">2. Tartım</th><th width="12%">3. Tartım</th><th width="14%">Ortalama (g)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-bold text-start bg-light ps-2">İlk Tartım</td>
                                    <td><input type="text" name="nem_ilk" id="edit_nem_ilk" class="form-control form-control-sm"></td>
                                    <td><input type="text" name="sicaklik_ilk" id="edit_sicaklik_ilk" class="form-control form-control-sm"></td>
                                    <td><input type="text" inputmode="decimal" name="t1_ilk" id="edit_t1_ilk" class="form-control form-control-sm t-ilk"></td>
                                    <td><input type="text" inputmode="decimal" name="t2_ilk" id="edit_t2_ilk" class="form-control form-control-sm t-ilk"></td>
                                    <td><input type="text" inputmode="decimal" name="t3_ilk" id="edit_t3_ilk" class="form-control form-control-sm t-ilk"></td>
                                    <td><input type="text" name="ortalama_ilk" id="edit_avg_ilk" class="form-control form-control-sm bg-warning bg-opacity-10 text-dark fw-bold" readonly></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-start bg-light ps-2">Kapsül İlk Tartım</td>
                                    <td><input type="text" name="nem_kapsul" id="edit_nem_kapsul" class="form-control form-control-sm"></td>
                                    <td><input type="text" name="sicaklik_kapsul" id="edit_sicaklik_kapsul" class="form-control form-control-sm"></td>
                                    <td><input type="text" inputmode="decimal" name="t1_kapsul" id="edit_t1_kapsul" class="form-control form-control-sm t-kapsul"></td>
                                    <td><input type="text" inputmode="decimal" name="t2_kapsul" id="edit_t2_kapsul" class="form-control form-control-sm t-kapsul"></td>
                                    <td><input type="text" inputmode="decimal" name="t3_kapsul" id="edit_t3_kapsul" class="form-control form-control-sm t-kapsul"></td>
                                    <td><input type="text" name="ortalama_kapsul" id="edit_avg_kapsul" class="form-control form-control-sm bg-warning bg-opacity-10 text-dark fw-bold" readonly></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer bg-white border-top shadow-sm">
                    <button type="button" class="btn btn-secondary fw-bold" data-bs-dismiss="modal">İptal</button>
                    <button type="submit" class="btn btn-warning text-dark fw-bold shadow-sm" id="btnUpdateStock"><i class="fas fa-save me-1"></i> Güncelle</button>
                </div>
            </form>
        </div>
    </div>
</div>