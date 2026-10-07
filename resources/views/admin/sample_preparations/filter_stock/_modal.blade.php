{{-- YENİ EKLEME MODALI (4'LÜ BACA MANTIĞI) --}}
<div class="modal fade" id="stockModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-primary py-3">
                <h5 class="modal-title fw-bold text-white"><i class="fas fa-layer-group me-2"></i> Yeni Baca Stokla (4'lü Takım)</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formAddStock">
                @csrf
                <div class="modal-body bg-light p-4" style="max-height: 75vh; overflow-y: auto;">
                    
                    {{-- GLOBAL BİLGİLER (TÜM BACA İÇİN ORTAK) --}}
                    <div class="card shadow-sm border-0 mb-4 bg-white">
                        <div class="card-body row g-3">
                            <div class="col-md-6">
                                <label class="fw-bold text-dark small">Uygulanan Metot <span class="text-danger">*</span></label>
                                <select name="method_id" class="form-select border-primary fw-bold method-select-add" style="width: 100%;" required>
                                    <option value="">Metot Seçiniz...</option>
                                    @foreach($methods as $method)
                                        <option value="{{ $method->id }}">{{ $method->code }} - {{ $method->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="fw-bold text-dark small">Tartım Tarihi</label>
                                <input type="date" name="tartim_tarihi" class="form-control bg-light" value="{{ date('Y-m-d') }}">
                            </div>
                            <div class="col-md-3">
                                <label class="fw-bold text-dark small">Tartımı Yapan</label>
                                <input type="text" name="tartimi_yapan" class="form-control bg-light" value="{{ auth()->user()->name }} {{ auth()->user()->surname ?? '' }}" readonly>
                            </div>
                        </div>
                    </div>

                    {{-- 4 ADET FİLTRE GİRİŞ ALANI (DÖNGÜ) --}}
                    @for($i = 0; $i < 4; $i++)
                    <div class="card shadow-sm border-primary border-opacity-25 mb-3 filter-block">
                        <div class="card-header bg-primary bg-opacity-10 py-2 d-flex align-items-center">
                            <span class="badge bg-primary me-2 fs-6">{{ $i + 1 }}</span>
                            <h6 class="m-0 fw-bold text-primary">Kaset / Filtre Tartımları</h6>
                        </div>
                        <div class="card-body p-2">
                            <div class="row align-items-center mb-2 px-2">
                                <div class="col-md-5">
                                    <!-- YENİ: AYRILMIŞ YAZMA VE SEÇME ALANI -->
                                    <div class="input-group input-group-sm shadow-sm">
                                        <span class="input-group-text bg-light fw-bold">Filtre No</span>
                                        <input type="text" name="filters[{{$i}}][filter_no]" id="f_input_{{$i}}" class="form-control border-primary fw-bold text-dark" placeholder="No Yaz...">
                                        <button class="btn btn-outline-primary dropdown-toggle fw-bold" type="button" data-bs-toggle="dropdown" tabindex="-1">Eskilerden Seç</button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow-sm rf-dropdown-menu" style="max-height: 260px; overflow-y: auto; min-width: 230px;">
                                            <li class="px-2 pb-2 rf-search-wrapper">
                                                <input type="search"
                                                       class="form-control form-control-sm rf-search"
                                                       placeholder="Filtre no ara..."
                                                       autocomplete="off"
                                                       data-target="#f_input_{{$i}}">
                                            </li>
                                            <li class="rf-empty-search d-none">
                                                <span class="dropdown-item text-muted small">Eşleşen filtre bulunamadı.</span>
                                            </li>
                                            @if(isset($reusableFilters) && count($reusableFilters) > 0)
                                                @foreach($reusableFilters as $rf)
                                                    <li class="rf-option">
                                                        <a class="dropdown-item rf-picker"
                                                           href="#"
                                                           data-target="#f_input_{{$i}}"
                                                           data-val="{{ $rf }}">
                                                            <i class="fas fa-history text-muted me-2"></i>{{ $rf }}
                                                        </a>
                                                    </li>
                                                @endforeach
                                            @else
                                                <li class="rf-no-data">
                                                    <span class="dropdown-item text-muted small">Kayıtlı eski filtre yok</span>
                                                </li>
                                            @endif
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="table-responsive">
                                <table class="table table-bordered text-center align-middle mb-0" style="font-size: 0.8rem;">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="15%">Cinsi</th><th width="10%">Nem(RH)</th><th width="10%">Sıcaklık(°C)</th><th width="12%">1. Tartım</th><th width="12%">2. Tartım</th><th width="12%">3. Tartım</th><th width="14%">Ortalama (g)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="fw-bold text-start bg-light ps-2">İlk Tartım</td>
                                            <td><input type="text" name="filters[{{$i}}][nem_ilk]" class="form-control form-control-sm"></td>
                                            <td><input type="text" name="filters[{{$i}}][sicaklik_ilk]" class="form-control form-control-sm"></td>
                                            <td><input type="text" inputmode="decimal" name="filters[{{$i}}][t1_ilk]" class="form-control form-control-sm t-ilk i-t1"></td>
                                            <td><input type="text" inputmode="decimal" name="filters[{{$i}}][t2_ilk]" class="form-control form-control-sm t-ilk i-t2"></td>
                                            <td><input type="text" inputmode="decimal" name="filters[{{$i}}][t3_ilk]" class="form-control form-control-sm t-ilk i-t3"></td>
                                            <td><input type="text" name="filters[{{$i}}][ortalama_ilk]" class="form-control form-control-sm bg-primary bg-opacity-10 text-primary fw-bold i-avg" readonly tabindex="-1"></td>
                                        </tr>
                                        <tr class="kapsul-row">
                                            <td class="fw-bold text-start bg-light ps-2">Kapsül İlk Tartım</td>
                                            <td><input type="text" name="filters[{{$i}}][nem_kapsul]" class="form-control form-control-sm"></td>
                                            <td><input type="text" name="filters[{{$i}}][sicaklik_kapsul]" class="form-control form-control-sm"></td>
                                            <td><input type="text" inputmode="decimal" name="filters[{{$i}}][t1_kapsul]" class="form-control form-control-sm t-kapsul k-t1"></td>
                                            <td><input type="text" inputmode="decimal" name="filters[{{$i}}][t2_kapsul]" class="form-control form-control-sm t-kapsul k-t2"></td>
                                            <td><input type="text" inputmode="decimal" name="filters[{{$i}}][t3_kapsul]" class="form-control form-control-sm t-kapsul k-t3"></td>
                                            <td><input type="text" name="filters[{{$i}}][ortalama_kapsul]" class="form-control form-control-sm bg-info bg-opacity-10 text-info fw-bold k-avg" readonly tabindex="-1"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endfor
                </div>
                <div class="modal-footer bg-white border-top shadow-sm">
                    <button type="button" class="btn btn-secondary fw-bold" data-bs-dismiss="modal">İptal</button>
                    <button type="submit" class="btn btn-primary fw-bold shadow-sm" id="btnSaveStock"><i class="fas fa-save me-1"></i> Bacayı Stoğa Ekle</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- DÜZENLEME MODALI (TEKİL) --}}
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
                            <select name="method_id" id="edit_method_id" class="form-select border-warning fw-bold method-select-edit" style="width: 100%;" required>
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
                            <tbody id="editTbody">
                                <tr>
                                    <td class="fw-bold text-start bg-light ps-2">İlk Tartım</td>
                                    <td><input type="text" name="nem_ilk" id="edit_nem_ilk" class="form-control form-control-sm"></td>
                                    <td><input type="text" name="sicaklik_ilk" id="edit_sicaklik_ilk" class="form-control form-control-sm"></td>
                                    <td><input type="text" inputmode="decimal" name="t1_ilk" id="edit_t1_ilk" class="form-control form-control-sm t-ilk i-t1"></td>
                                    <td><input type="text" inputmode="decimal" name="t2_ilk" id="edit_t2_ilk" class="form-control form-control-sm t-ilk i-t2"></td>
                                    <td><input type="text" inputmode="decimal" name="t3_ilk" id="edit_t3_ilk" class="form-control form-control-sm t-ilk i-t3"></td>
                                    <td><input type="text" name="ortalama_ilk" id="edit_avg_ilk" class="form-control form-control-sm bg-warning bg-opacity-10 text-dark fw-bold i-avg" readonly tabindex="-1"></td>
                                </tr>
                                <tr class="kapsul-row">
                                    <td class="fw-bold text-start bg-light ps-2">Kapsül İlk Tartım</td>
                                    <td><input type="text" name="nem_kapsul" id="edit_nem_kapsul" class="form-control form-control-sm"></td>
                                    <td><input type="text" name="sicaklik_kapsul" id="edit_sicaklik_kapsul" class="form-control form-control-sm"></td>
                                    <td><input type="text" inputmode="decimal" name="t1_kapsul" id="edit_t1_kapsul" class="form-control form-control-sm t-kapsul k-t1"></td>
                                    <td><input type="text" inputmode="decimal" name="t2_kapsul" id="edit_t2_kapsul" class="form-control form-control-sm t-kapsul k-t2"></td>
                                    <td><input type="text" inputmode="decimal" name="t3_kapsul" id="edit_t3_kapsul" class="form-control form-control-sm t-kapsul k-t3"></td>
                                    <td><input type="text" name="ortalama_kapsul" id="edit_avg_kapsul" class="form-control form-control-sm bg-warning bg-opacity-10 text-dark fw-bold k-avg" readonly tabindex="-1"></td>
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

{{-- BACA TAKIMI DETAY MODALI --}}
<div class="modal fade" id="groupDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-cubes me-2"></i>Baca Takımı Detayları</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="modalDetailsTable">
                        <thead class="table-light">
                            <tr>
                                <th width="80">Sıra</th>
                                <th>Filtre No</th>
                                <th>İlk Tartım</th>
                                <th>Kapsül Tartım</th>
                                <th>Durum</th>
                                <th class="text-center">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- İçerik jQuery ile dinamik doldurulacak -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>