@extends('layouts.admin')
@section('title', 'Emisyon Tartım Eksik Kayıt Raporu')

@push('css')
<style>
    .report-table th { white-space: nowrap; font-size: .80rem; }
    .report-table td { vertical-align: middle; font-size: .80rem; }
    .report-table .barcode-cell { min-width: 160px; font-weight: 700; white-space: nowrap; }
    .report-table .parameter-cell { min-width: 190px; max-width: 260px; }
    .report-table .ap-cell { max-width: 170px; }
    /* Eksik alanlar sütununu sınırla: geniş ekranda en fazla 2'şerli, dar ekranda alt alta dizilsin */
    .report-table .missing-list { width: 250px; max-width: 260px; min-width: 150px; }
    .missing-badges-wrap { display: flex; flex-wrap: wrap; gap: 4px; max-width: 250px; }
    .missing-badges-wrap .badge { font-size: .72rem; font-weight: 600; white-space: normal; text-align: left; }
    @media (max-width: 1400px) {
        .report-table .missing-list { width: 175px; max-width: 185px; }
        .missing-badges-wrap { max-width: 175px; flex-direction: column; align-items: flex-start; }
    }
    #weighingDetailModal .form-control-sm { font-size: 0.8rem; padding: 0.25rem 0.4rem; font-weight: bold; }
    #weighingDetailModal .eq-row-group td { vertical-align: middle; }
</style>
@endpush

@section('content')
<div class="container-fluid px-4 mt-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800"><i class="fas fa-clipboard-list text-danger me-2"></i> Emisyon Tartım Sonuç Raporu</h1>
            <div class="text-muted small">Girilmeyen, kısmi ve tamamlanmış tartım kayıtlarını inceleyin.</div>
        </div>
        <a href="{{ url('admin/sample-preparations/saha-ekipman-hazirlik') }}" class="btn btn-outline-secondary fw-bold">
            <i class="fas fa-arrow-left me-1"></i> Tartım Hazırlığa Dön
        </a>
    </div>

    <div class="card shadow-sm mb-3 border-top-primary">
        <div class="card-body">
            <form id="report-search-form" method="GET" action="{{ url('admin/sample-preparations/saha-ekipman-hazirlik/rapor') }}" class="row g-3 align-items-end">
                <div class="col-xl-2 col-md-6">
                    <label for="offer_no" class="form-label fw-bold">Teklif numarası (isteğe bağlı)</label>
                    <div id="offer-search-wrap" class="position-relative">
                        <input id="offer_no" name="offer_no" type="search" class="form-control" value="{{ $offerSearch }}" placeholder="Örn. 995 veya TK-2026-0105" autocomplete="off" aria-autocomplete="list" aria-controls="offer-suggestions">
                        <div id="offer-suggestions" class="list-group position-absolute start-0 w-100 shadow" role="listbox" style="display:none; z-index:1100; max-height:260px; overflow-y:auto;"></div>
                    </div>
                </div>
                <div class="col-xl-2 col-md-6">
                    <label for="barcode" class="form-label fw-bold">Barkod (isteğe bağlı)</label>
                    <input id="barcode" name="barcode" type="search" class="form-control" value="{{ $barcodeSearch }}" placeholder="Örn. TK-2026-0105-9576-5">
                </div>
                <div class="col-xl-3 col-md-6">
                    <label for="parameter" class="form-label fw-bold">Parametre filtresi (Teklifteki tümü)</label>
                    <select id="parameter" name="parameter" class="form-select" onchange="this.form.submit()" @disabled($parameterOptions->isEmpty())>
                        @if($parameterOptions->isEmpty())
                            <option value="">Önce teklif veya barkod arayın</option>
                        @else
                            <option value="">Tüm parametreler</option>
                            @foreach($parameterOptions as $parameterOption)
                                <option value="{{ $parameterOption }}" @selected($parameterSearch === $parameterOption)>{{ $parameterOption }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
                <div class="col-xl-2 col-md-6">
                    <label for="ap_filter" class="form-label fw-bold text-danger"><i class="fas fa-smog me-1"></i> AP Filtresi</label>
                    <select id="ap_filter" name="ap_filter" class="form-select border-danger" onchange="this.form.submit()" @disabled(($apOptions ?? collect())->isEmpty())>
                        @if(($apOptions ?? collect())->isEmpty())
                            <option value="">Önce arama yapın</option>
                        @else
                            <option value="">Tüm Emisyon AP'ler</option>
                            @foreach($apOptions as $apOption)
                                <option value="{{ $apOption }}" @selected(($apSearch ?? '') === $apOption)>{{ $apOption }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
                <div class="col-xl-2 col-md-6">
                    <label for="status" class="form-label fw-bold">Tartım durumu</label>
                    <select id="status" name="status" class="form-select" onchange="this.form.submit()">
                        <option value="all" @selected($statusFilter === 'all')>Tüm kayıtlar</option>
                        <option value="incomplete" @selected($statusFilter === 'incomplete')>Eksik olanların tümü</option>
                        <option value="missing" @selected($statusFilter === 'missing')>Hiç tartım girilmemiş</option>
                        <option value="partial" @selected($statusFilter === 'partial')>Kısmi / eksik</option>
                        <option value="complete" @selected($statusFilter === 'complete')>Tamamlanan</option>
                    </select>
                </div>
                <div class="col-xl-1 col-md-6 d-grid">
                    <button type="submit" class="btn btn-primary fw-bold"><i class="fas fa-search me-1"></i> Raporla</button>
                </div>
            </form>
        </div>
    </div>

    @if($shortSearchProvided)
        <div class="alert alert-warning"><i class="fas fa-exclamation-circle me-1"></i> Teklif numarası aramasında en az 3, barkod aramasında en az 4 karakter girin.</div>
    @elseif(!$searched)
        <div class="alert alert-info"><i class="fas fa-info-circle me-1"></i> Arama için teklif numarası veya barkoddan en az birini girin. Arama alanlarından biri tek başına kullanılabilir.</div>
    @elseif($tooBroad)
        <div class="alert alert-warning"><i class="fas fa-filter me-1"></i> Arama 10’dan fazla teklifle eşleşiyor. Lütfen teklif numarasını daha fazla daraltın.</div>
    @elseif($reportRows->total() === 0)
        <div class="alert alert-secondary">Bu arama ölçütlerinde gösterilecek kayıt bulunamadı. Teklif numarasını, AP filtresini ve durum filtresini kontrol edin.</div>
    @endif

    @if($searched && !$tooBroad)
        <div class="row g-3 mb-3">
            <div class="col-sm-4">
                <div class="card shadow-sm border-start border-danger border-4"><div class="card-body py-3"><div class="text-muted small">Tartım girilmemiş</div><div class="h4 mb-0 text-danger">{{ number_format($statusCounts['missing']) }}</div></div></div>
            </div>
            <div class="col-sm-4">
                <div class="card shadow-sm border-start border-warning border-4"><div class="card-body py-3"><div class="text-muted small">Kısmi / eksik</div><div class="h4 mb-0 text-warning">{{ number_format($statusCounts['partial']) }}</div></div></div>
            </div>
            <div class="col-sm-4">
                <div class="card shadow-sm border-start border-success border-4"><div class="card-body py-3"><div class="text-muted small">Tamamlanan</div><div class="h4 mb-0 text-success">{{ number_format($statusCounts['complete']) }}</div></div></div>
            </div>
        </div>

        @if($reportRows->total() > 0)
            <div class="card shadow-sm">
                <div class="card-header bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <strong><i class="fas fa-table me-1 text-primary"></i> Tartım kayıtları</strong>
                    <span class="small text-muted">{{ number_format($reportRows->total()) }} satır · sayfa {{ $reportRows->currentPage() }} / {{ max(1, $reportRows->lastPage()) }}</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-striped table-hover mb-0 report-table">
                        <thead class="table-dark">
                            <tr>
                                <th>Teklif No</th>
                                <th>Barkod</th>
                                <th>Parametre</th>
                                <th>AP (Emisyon)</th>
                                <th>Kayıt durumu</th>
                                <th>Filtre No</th>
                                <th>Eksik alanlar</th>
                                <th>İş emri</th>
                                <th class="text-center">İşlem / Detay</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reportRows as $row)
                                @php
                                    $badge = $row['state'] === 'complete' ? 'success' : ($row['state'] === 'partial' ? 'warning text-dark' : 'danger');
                                    $stateLabel = $row['state'] === 'complete' ? 'Tamamlandı' : ($row['state'] === 'partial' ? 'Kısmi / eksik' : 'Tartım girilmemiş');
                                    $rowPayload = [
                                        'offer_no' => $row['offer_no'] ?: '—',
                                        'offer_id' => $row['offer_id'] ?? null,
                                        'barcode' => $row['barcode'] ?: '—',
                                        'parameter' => $row['parameter'] ?: '—',
                                        'ap_tags' => $row['ap_tags'] ?? [],
                                        'is_epa40' => $row['is_epa40'] ?? false,
                                        'state' => $row['state'],
                                        'state_label' => $stateLabel,
                                        'badge' => $badge,
                                        'filter_no' => $row['filter_no'] !== '' ? $row['filter_no'] : '',
                                        'work_order_status' => $row['work_order_status'] ?: '—',
                                        'operator' => $row['operator'] ?: 'Personel belirtilmemiş',
                                        'dates' => $row['dates'] ?? [],
                                        'date_map' => $row['date_map'] ?? [],
                                        'first' => $row['first'] ?? [],
                                        'last' => $row['last'] ?? [],
                                        'capsule_first' => $row['capsule_first'] ?? [],
                                        'capsule_last' => $row['capsule_last'] ?? [],
                                        'differences' => $row['differences'] ?? [],
                                        'missing' => $row['missing'] ?? [],
                                    ];
                                @endphp
                                <tr>
                                    <td class="fw-bold">{{ $row['offer_no'] ?: '—' }}</td>
                                    <td class="barcode-cell text-primary">{{ $row['barcode'] ?: '—' }}</td>
                                    <td class="parameter-cell fw-semibold">{{ $row['parameter'] }}</td>
                                    <td class="ap-cell">
                                        @if(!empty($row['ap_tags']))
                                            <div class="d-flex flex-wrap gap-1">
                                                @foreach($row['ap_tags'] as $tag)
                                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25">{{ $tag }}</span>
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="text-muted small">—</span>
                                        @endif
                                    </td>
                                    <td><span class="badge bg-{{ $badge }}">{{ $stateLabel }}</span></td>
                                    <td class="fw-bold">{{ $row['filter_no'] !== '' ? $row['filter_no'] : '—' }}</td>
                                    <td class="missing-list">
                                        @if($row['missing'])
                                            <div class="missing-badges-wrap">
                                                @foreach($row['missing'] as $missing)
                                                    <span class="badge bg-light text-danger border border-danger border-opacity-25">{{ $missing }}</span>
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25"><i class="fas fa-check-circle me-1"></i>Eksik yok</span>
                                        @endif
                                    </td>
                                    <td>{{ $row['work_order_status'] ?: '—' }}</td>
                                    <td class="text-nowrap text-center">
                                        <div class="d-inline-flex align-items-center gap-1">
                                            <button type="button"
                                                class="btn btn-sm btn-outline-primary fw-bold btn-view-weighing-detail shadow-sm"
                                                data-row="{{ json_encode($rowPayload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) }}"
                                                title="Tartım Detaylarını Görüntüle">
                                                <i class="fas fa-eye me-1"></i> Detay
                                            </button>
                                            @if($row['state'] !== 'complete' && $row['offer_id'] && $row['barcode'] !== '')
                                                <button type="button" class="btn btn-sm btn-success fw-bold btn-quick-entry shadow-sm" data-offer-id="{{ $row['offer_id'] }}" data-barcode="{{ $row['barcode'] }}">
                                                    <i class="fas fa-edit me-1"></i> Hızlı Veri Gir
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white">{{ $reportRows->withQueryString()->links('pagination::bootstrap-5') }}</div>
            </div>
        @endif
    @endif
</div>

{{-- VERİ GİRİŞ MODALI GÖRÜNÜMÜNDE TARTIM DETAY MODALI --}}
<div class="modal fade" id="weighingDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 96%;">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-warning py-3">
                <h5 class="modal-title fw-bold text-dark">
                    <i class="fas fa-balance-scale me-2"></i> Tartım Detay Görüntüle - <span id="wdHeaderOfferNo"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Kapat"></button>
            </div>
            <div class="modal-body bg-light p-3">
                <div class="row g-2 mb-3 px-1 align-items-end">
                    <div class="col-md-4">
                        <label class="fw-bold text-dark mb-1" style="font-size: 0.8rem;">Tartımı Yapan Personel</label>
                        <div class="input-group input-group-sm shadow-sm">
                            <span class="input-group-text bg-light text-muted border-secondary"><i class="fas fa-user-edit"></i></span>
                            <input type="text" id="wdOperatorInput" class="form-control bg-white fw-bold text-dark border-secondary" readonly>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="fw-bold text-dark mb-1" style="font-size: 0.8rem;">Kayıt Durumu & İş Emri</label>
                        <div class="p-1 px-2 bg-white border rounded shadow-sm d-flex align-items-center justify-content-between" style="min-height: 31px;">
                            <span id="wdStateBadge"></span>
                            <span class="small text-muted fw-bold" id="wdWorkOrderText"></span>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <label class="fw-bold text-dark mb-1" style="font-size: 0.8rem;">Eksik Alanlar Özeti</label>
                        <div class="p-1 px-2 bg-white border rounded shadow-sm d-flex flex-wrap align-items-center gap-1" id="wdMissingList" style="min-height: 31px;"></div>
                    </div>
                </div>

                <div class="table-responsive bg-white shadow-sm rounded p-2">
                    <table class="table table-bordered table-hover align-middle mb-0" style="font-size: 0.75rem;">
                        <thead class="table-dark text-center align-middle">
                            <tr>
                                <th width="10%">Barkod</th>
                                <th width="16%">Parametre</th>
                                <th width="8%">Filtre No</th>
                                <th width="11%">Cinsi</th>
                                <th width="6%">Nem</th>
                                <th width="6%">Sıc.</th>
                                <th width="8%">1. Tartım</th>
                                <th width="8%">2. Tartım</th>
                                <th width="8%">3. Tartım</th>
                                <th width="9%">Ort.(g)</th>
                                <th width="10%">İşlem Tarihi</th>
                            </tr>
                        </thead>
                        <tbody id="wdTableBody">
                            {{-- JS İLE VERİ GİRİŞ MODALI GİBİ DOLDURULACAK --}}
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer bg-white border-top shadow-sm d-flex justify-content-between">
                <button type="button" class="btn btn-secondary px-4 fw-bold" data-bs-dismiss="modal">Kapat</button>
                <button type="button" class="btn btn-success px-4 fw-bold shadow-sm" id="wdBtnQuickEntry" style="display:none;">
                    <i class="fas fa-edit me-1"></i> Hızlı Veri Gir / Düzenle
                </button>
            </div>
        </div>
    </div>
</div>

@include('admin.sample_preparations.field_equipment._modal')
@endsection

@include('admin.sample_preparations.field_equipment._scripts')

@push('scripts')
<script>
$(document).ready(function () {
    // Bootstrap 5 konsol aria-hidden odak uyarısını önlemek için kapanırken odağı kaldır
    $(document).on('hide.bs.modal', '.modal', function () {
        if (document.activeElement && this.contains(document.activeElement)) {
            document.activeElement.blur();
        }
    });

    const cleanVal = (v) => (v !== undefined && v !== null && String(v).trim() !== '') ? String(v) : '';
    const escAttr = (v) => $('<div>').text(cleanVal(v)).html();

    const offerSuggestionsUrl = @json(url('admin/sample-preparations/saha-ekipman-hazirlik/rapor/teklif-ara'));
    const $offerSearchInput = $('#offer_no');
    const $offerSuggestions = $('#offer-suggestions');
    let offerSuggestTimer = null;
    let offerSuggestRequest = null;
    const hideOfferSuggestions = () => {
        $offerSuggestions.hide().empty();
        $offerSearchInput.attr('aria-expanded', 'false');
    };

    $offerSearchInput.on('input', function () {
        const query = cleanVal(this.value).trim();
        window.clearTimeout(offerSuggestTimer);
        if (offerSuggestRequest) offerSuggestRequest.abort();
        if (query.length < 2) {
            hideOfferSuggestions();
            return;
        }

        offerSuggestTimer = window.setTimeout(function () {
            offerSuggestRequest = $.getJSON(offerSuggestionsUrl, { q: query });
            offerSuggestRequest.done(function (offers) {
                if (cleanVal($offerSearchInput.val()).trim() !== query) return;
                $offerSuggestions.empty();
                if (!Array.isArray(offers) || offers.length === 0) {
                    hideOfferSuggestions();
                    return;
                }

                offers.forEach(function (offer) {
                    const offerNo = cleanVal(offer.offer_no);
                    if (!offerNo) return;
                    const $option = $('<button type="button" class="list-group-item list-group-item-action py-2"></button>');
                    $option.text(offerNo);
                    $option.on('click', function () {
                        $offerSearchInput.val(offerNo);
                        hideOfferSuggestions();
                        $('#report-search-form').trigger('submit');
                    });
                    $offerSuggestions.append($option);
                });

                const hasOptions = $offerSuggestions.children().length > 0;
                $offerSuggestions.toggle(hasOptions);
                $offerSearchInput.attr('aria-expanded', hasOptions ? 'true' : 'false');
            }).fail(function (_, status) {
                if (status !== 'abort') hideOfferSuggestions();
            });
        }, 250);
    });

    $offerSearchInput.on('keydown', function (event) {
        if (event.key === 'Escape') hideOfferSuggestions();
    });
    $(document).on('click.offerSuggestions', function (event) {
        if (!$(event.target).closest('#offer-search-wrap').length) hideOfferSuggestions();
    });

    $(document).on('click', '.btn-view-weighing-detail', function () {
        let raw = $(this).attr('data-row');
        if (!raw) return;
        let data = {};
        try {
            data = JSON.parse(raw);
        } catch (e) {
            console.error('Tartım detay verisi çözümlenemedi:', e);
            return;
        }

        const isEpa40 = Boolean(data.is_epa40);
        const rowspan = isEpa40 ? 2 : 4;
        const first = data.first || {};
        const last = data.last || {};
        const capFirst = data.capsule_first || {};
        const capLast = data.capsule_last || {};
        const dateMap = data.date_map || {};

        $('#wdHeaderOfferNo').text(`${data.offer_no || '—'} (${data.barcode || '—'})`);
        $('#wdOperatorInput').val(data.operator || 'Personel belirtilmemiş');
        $('#wdStateBadge').html(`<span class="badge bg-${data.badge || 'secondary'}">${data.state_label || '—'}</span>`);
        $('#wdWorkOrderText').text(data.work_order_status || '—');

        if (Array.isArray(data.missing) && data.missing.length > 0) {
            let mHtml = '';
            data.missing.forEach(m => {
                mHtml += `<span class="badge bg-light text-danger border border-danger border-opacity-25">${escAttr(m)}</span>`;
            });
            $('#wdMissingList').html(mHtml);
        } else {
            $('#wdMissingList').html('<span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25"><i class="fas fa-check-circle me-1"></i>Eksik yok</span>');
        }

        const roInp = (val, extraClass = '', type = 'text') =>
            `<input type="${type}" class="form-control form-control-sm ${extraClass}" value="${escAttr(val)}" readonly tabindex="-1">`;

        let apBadgesHtml = '';
        if (Array.isArray(data.ap_tags) && data.ap_tags.length > 0) {
            apBadgesHtml = '<div class="mt-1 d-flex flex-wrap justify-content-center gap-1">'
                + data.ap_tags.map(t => `<span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25">${escAttr(t)}</span>`).join('')
                + '</div>';
        }

        let html = `
        <tr class="eq-row-group border-top" style="border-top-width: 3px !important; border-top-color: #343a40 !important;">
            <td rowspan="${rowspan}" class="fw-bold text-primary text-center">${escAttr(data.barcode)}</td>
            <td rowspan="${rowspan}" class="fw-bold text-dark text-center">${escAttr(data.parameter)}${apBadgesHtml}</td>
            <td rowspan="${rowspan}" class="text-center align-middle">
                ${roInp(data.filter_no, 'border-warning text-center fw-bold')}
            </td>
            <td class="fw-bold text-start text-dark ps-2 bg-light">İlk Tartım</td>
            <td>${roInp(first.nem_ilk, 'border-info text-center px-1')}</td>
            <td>${roInp(first.sicaklik_ilk, 'border-danger text-center px-1')}</td>
            <td>${roInp(first.t1_ilk, 'border-dark text-center px-1')}</td>
            <td>${roInp(first.t2_ilk, 'border-dark text-center px-1')}</td>
            <td>${roInp(first.t3_ilk, 'border-dark text-center px-1')}</td>
            <td>${roInp(first.filtre_ilk, 'text-center bg-secondary bg-opacity-10 text-primary fw-bold')}</td>
            <td>${roInp(first.tarih_ilk || dateMap.ilk, 'border-secondary text-center p-1', 'date')}</td>
        </tr>
        <tr class="eq-row-group">
            <td class="fw-bold text-start text-dark ps-2">Son Tartım</td>
            <td>${roInp(last.nem_son, 'border-info text-center px-1')}</td>
            <td>${roInp(last.sicaklik_son, 'border-danger text-center px-1')}</td>
            <td>${roInp(last.t1_son, 'border-dark text-center px-1')}</td>
            <td>${roInp(last.t2_son, 'border-dark text-center px-1')}</td>
            <td>${roInp(last.t3_son, 'border-dark text-center px-1')}</td>
            <td>${roInp(last.filtre_son, 'text-center bg-secondary bg-opacity-10 text-success fw-bold')}</td>
            <td>${roInp(last.tarih_son || dateMap.son, 'border-secondary text-center p-1', 'date')}</td>
        </tr>`;

        if (!isEpa40) {
            html += `
            <tr class="eq-row-group">
                <td class="fw-bold text-start text-dark ps-2 bg-light">Kapsül İlk Tartım</td>
                <td>${roInp(capFirst.nem_kapsul, 'border-info text-center px-1')}</td>
                <td>${roInp(capFirst.sicaklik_kapsul, 'border-danger text-center px-1')}</td>
                <td>${roInp(capFirst.t1_kapsul, 'border-dark text-center px-1')}</td>
                <td>${roInp(capFirst.t2_kapsul, 'border-dark text-center px-1')}</td>
                <td>${roInp(capFirst.t3_kapsul, 'border-dark text-center px-1')}</td>
                <td>${roInp(capFirst.yikama_ilk, 'text-center bg-secondary bg-opacity-10 text-primary fw-bold')}</td>
                <td>${roInp(capFirst.tarih_kapsul || dateMap.kapsul_ilk, 'border-secondary text-center p-1', 'date')}</td>
            </tr>
            <tr class="eq-row-group">
                <td class="fw-bold text-start text-dark ps-2">Kapsül Son Tartım</td>
                <td>${roInp(capLast.nem_kapsul_son, 'border-info text-center px-1')}</td>
                <td>${roInp(capLast.sicaklik_kapsul_son, 'border-danger text-center px-1')}</td>
                <td>${roInp(capLast.t1_kapsul_son, 'border-dark text-center px-1')}</td>
                <td>${roInp(capLast.t2_kapsul_son, 'border-dark text-center px-1')}</td>
                <td>${roInp(capLast.t3_kapsul_son, 'border-dark text-center px-1')}</td>
                <td>${roInp(capLast.yikama_son, 'text-center bg-secondary bg-opacity-10 text-success fw-bold')}</td>
                <td>${roInp(capLast.tarih_kapsul_son || dateMap.kapsul_son, 'border-secondary text-center p-1', 'date')}</td>
            </tr>`;
        }

        $('#wdTableBody').html(html);

        if (data.offer_id && data.barcode && data.barcode !== '—') {
            $('#wdBtnQuickEntry')
                .show()
                .data('offer-id', data.offer_id)
                .data('barcode', data.barcode);
        } else {
            $('#wdBtnQuickEntry').hide();
        }

        const detailModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('weighingDetailModal'));
        detailModal.show();
    });

    $(document).on('click', '#wdBtnQuickEntry', function () {
        const offerId = $(this).data('offer-id');
        const barcode = $(this).data('barcode');
        if (document.activeElement) document.activeElement.blur();
        const detailEl = document.getElementById('weighingDetailModal');
        const detailModal = bootstrap.Modal.getInstance(detailEl);
        if (detailModal) detailModal.hide();

        setTimeout(() => {
            $(`.btn-quick-entry[data-offer-id="${offerId}"][data-barcode="${barcode}"]`).first().trigger('click');
        }, 250);
    });
});
</script>
@endpush
