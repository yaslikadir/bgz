@push('scripts')
{{-- GEREKLİ KÜTÜPHANELER (Eksiksiz) --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intro.js/7.2.0/intro.min.js"></script>

<script>
const SINGLE_BARCODE_BUILD = '2026-08-17-payload-fix-03';
console.info('[Tartım] Aktif JavaScript sürümü:', SINGLE_BARCODE_BUILD);

$(document).ready(function() {
    function showMsg(type, msg) {
        if (typeof toastr !== 'undefined') {
            type === 'success' ? toastr.success(msg) : toastr.error(msg);
        } else {
            alert(msg);
        }
    }

    let eqTable = $('#equipmentTable').DataTable({
        "language": { "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/tr.json" },
        "order": [[ 1, "desc" ]]
    });

    eqTable.column(2).search('Devam Eden').draw();

    $('.btn-filter').click(function() {
        $('.btn-filter').removeClass('active text-dark').addClass('text-secondary');
        if($(this).data('status') === 'Devam Eden') $(this).removeClass('text-secondary').addClass('active text-dark');
        if($(this).data('status') === 'Tamamlanan') $(this).removeClass('text-secondary').addClass('active');
        if($(this).data('status') === '') $(this).removeClass('text-secondary').addClass('active text-dark');

        let status = $(this).data('status');
        eqTable.column(2).search(status).draw();
    });

    // =========================================================================
    // MODAL PARAMETRE + BARKOD FİLTRE MOTORU
    // =========================================================================
    let activeModalStatusFilter = localStorage.getItem('tartimModalStatus') || 'all';
    let currentBarcodeSearch = '';
    let currentBarcodePage = 1;
    let currentBarcodePerPage = parseInt(localStorage.getItem('tartimModalPageLength') || '10', 10);
    let currentColumnBarcode = '';
    let currentColumnParameter = '';
    let currentSortBy = 'barcode';
    let currentSortDir = 'asc';

    function normalizeSearchValue(value) {
        return String(value || '').toLocaleLowerCase('tr-TR').trim();
    }

    function getModalRowGroup($group) {
        return $group.add($group.nextUntil('.eq-row-group'));
    }

    function applyModalFilters() {
        const selectedParameterId = String($('#modalParameterSearch').val() || '').trim();
        const barcodeQuery = normalizeSearchValue($('#modalBarcodeSearch').val());
        const $groups = $('#equipmentTbody').find('tr.eq-row-group');
        let visibleGroupCount = 0;
        const totalGroupCount = $groups.length;

        $groups.each(function() {
            const $group = $(this);
            const groupRows = getModalRowGroup($group);
            const parameterText = normalizeSearchValue($group.attr('data-param-name'));
            const barcodeText = normalizeSearchValue($group.attr('data-barcode'));
            const statusMatches = activeModalStatusFilter === 'all'
                || (activeModalStatusFilter === 'waiting' && $group.hasClass('status-waiting'))
                || (activeModalStatusFilter === 'filled' && $group.hasClass('status-filled'));
            const parameterMatches = !selectedParameterId
                || String($group.attr('data-param') || '') === selectedParameterId
                || parameterText === selectedParameterId;
            const barcodeMatches = !barcodeQuery || barcodeText.includes(barcodeQuery);
            const isVisible = statusMatches && parameterMatches && barcodeMatches;

            groupRows.toggleClass('modal-filter-hidden', !isVisible);
            if (isVisible) visibleGroupCount++;
        });

        const hasSearch = selectedParameterId || barcodeQuery || activeModalStatusFilter !== 'all';
        $('#modalFilterResultInfo').text(
            hasSearch
                ? `${visibleGroupCount} / ${totalGroupCount} parametre gösteriliyor`
                : `${totalGroupCount} parametre gösteriliyor`
        );
    }

    $(document).on('click', '.btn-m-filter', function() {
        $('.btn-m-filter').removeClass('active text-dark').addClass('text-secondary');
        $(this).removeClass('text-secondary').addClass('active text-dark');
        activeModalStatusFilter = $(this).data('show') || 'all';
        localStorage.setItem('tartimModalStatus', activeModalStatusFilter);
        if (currentBarcodeSearch && currentEquipmentOfferId) {
            loadBarcodePage(1);
        } else {
            applyModalFilters();
        }
    });

    $(document).on('keydown', '#modalBarcodeSearch', function(event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            $(this).select();
            applyModalFilters();
        }
    });

    $(document).on('click', '#btnClearModalFilters', function() {
        $('#modalParameterSearch, #modalBarcodeSearch').val('');
        activeModalStatusFilter = 'all';
        localStorage.setItem('tartimModalStatus', 'all');
        $('.btn-m-filter').removeClass('active text-dark').addClass('text-secondary');
        $('.btn-m-filter[data-show="all"]').removeClass('text-secondary').addClass('active text-dark');
        applyModalFilters();
    });

    function parseSafeFloat(val) {
        if (!val) return 0;
        let str = String(val).replace(',', '.'); 
        let parsed = parseFloat(str);
        return isNaN(parsed) ? 0 : parsed;
    }

    $(document).on('input', '.tartim-input', function() {
        let val = $(this).val();
        if(val.includes(',')) { $(this).val(val.replace(',', '.')); }

        let row = $(this).closest('tr');
        let inputs = row.find('.tartim-input');
        
        let t1 = parseSafeFloat(inputs.eq(0).val());
        let t2 = parseSafeFloat(inputs.eq(1).val());
        let t3 = parseSafeFloat(inputs.eq(2).val());
        
        let count = 0; let sum = 0;
        if(inputs.eq(0).val() !== '') { sum += t1; count++; }
        if(inputs.eq(1).val() !== '') { sum += t2; count++; }
        if(inputs.eq(2).val() !== '') { sum += t3; count++; }

        let avg = count > 0 ? (sum / count) : 0;
        row.find('.readonly-avg').val(avg > 0 ? parseFloat(avg.toFixed(5)) : '');
    });

    // =========================================================================
    // ASENKRON YÜKLEME MOTORU (PARAMETRE & METOT AYRIMI YAPILMIŞTIR)
    // =========================================================================
    // =========================================================================
    // TEK BARKOD YÜKLEME MOTORU
    // Modal açılışında tüm kayıtları yüklemez. Barkod yalnızca Enter ile aranır.
    // =========================================================================
    const equipmentBarcodeUrl = "/admin/sample-preparations/saha-ekipman-hazirlik/barkod";
    let currentEquipmentOfferId = null;
    let barcodeRequest = null;
    let activeBarcodeContext = {
        sampleId: null,
        workOrders: []
    };

    function updateModalPagination(pagination) {
        pagination = pagination || {};
        const current = Number(pagination.current_page || 1);
        const last = Number(pagination.last_page || 1);
        const from = Number(pagination.from || 0);
        const to = Number(pagination.to || 0);
        const total = Number(pagination.total || 0);
        $('#modalPageInfo').text(total ? `${from}-${to} / ${total}` : '0 / 0');
        $('#modalPrevPage').prop('disabled', current <= 1);
        $('#modalNextPage').prop('disabled', current >= last);
        $('#modalPageLength').val(String(pagination.per_page || currentBarcodePerPage));
    }

    function loadBarcodePage(page = 1) {
        if (!currentEquipmentOfferId) return;
        currentBarcodePage = page;
        if (barcodeRequest && barcodeRequest.readyState !== 4) barcodeRequest.abort();
        showEquipmentMessage('<i class="fas fa-spinner fa-spin fa-2x"></i><br>Kayıtlar yükleniyor...');
        barcodeRequest = $.get(equipmentBarcodeUrl + '/' + currentEquipmentOfferId, {
            barcode: currentBarcodeSearch,
            page: currentBarcodePage,
            per_page: currentBarcodePerPage,
            parameter_id: $('#modalParameterSearch').val() || '',
            column_barcode: currentColumnBarcode,
            column_parameter: currentColumnParameter,
            sort_by: currentSortBy,
            sort_dir: currentSortDir,
            status: activeModalStatusFilter
        }).done(renderBarcodeResult).fail(function(xhr, status) {
            if (status === 'abort') return;
            const msg = xhr.responseJSON && xhr.responseJSON.message
                ? xhr.responseJSON.message
                : 'Kayıtlar yüklenirken sunucu hatası oluştu.';
            showEquipmentMessage(msg, 'error');
        });
    }

    function showEquipmentMessage(message, type = 'info') {
        const colorClass = type === 'error' ? 'text-danger' : 'text-muted';
        $('#equipmentTbody').html(`<tr><td colspan="11" class="text-center py-5 ${colorClass} fw-bold">${message}</td></tr>`);
        $('#modalFilterResultInfo').text('');
    }

    function renderBarcodeResult(res) {
        if (!res || res.status !== 'success') {
            showEquipmentMessage(res && res.message ? res.message : 'Barkod bulunamadı.', 'error');
            return;
        }

        $('#modalOfferNo').text(res.offer_no || '');

        const $parameterSelect = $('#modalParameterSearch');
        
        // YENİ: AJAX ile select optionları yenilendiğinde seçili filtre kaybolmasın diye hafızaya alıyoruz.
        const currentSelectedParam = $parameterSelect.val();

        $parameterSelect.empty().append($('<option>', {
            value: '',
            text: 'Tüm teklif parametreleri'
        }));
        (res.parameters || []).forEach(function(parameter) {
            $parameterSelect.append($('<option>', {
                value: String(parameter.id),
                text: parameter.name + (parameter.methods ? ' — ' + parameter.methods : '')
            }));
        });

        // YENİ: Hafızaya alınan seçimi tablo çizilmeden hemen önce tekrar dropdown'a koyuyoruz.
        if (currentSelectedParam) {
            $parameterSelect.val(currentSelectedParam);
        }

        let html = '';
        let defaultDate = "{{ date('Y-m-d') }}";
        let samplesArray = res.samples || [];

        // Kayıt kimliklerini DOM attribute'larına bağlı bırakmıyoruz.
        // Barkod endpointinden gelen gerçek sample/work order bilgisi state'te tutulur.
        const firstSample = samplesArray[0] || {};
        activeBarcodeContext = {
            sampleId: firstSample.sample_id || firstSample.id || null,
            workOrders: (firstSample.work_orders || firstSample.workOrders || []).filter(function(order) {
                return Boolean(order.wo_id || order.id || order.param_id || order.parameter_id || order.scope_parameter_id);
            })
        };
        console.info('[Tartım] Aktif kayıt kimlikleri:', activeBarcodeContext);

                samplesArray.forEach(sample => {
                    let workOrdersArray = sample.work_orders || sample.workOrders || [];
                    
                    // İŞTE SENİ BİTİREN HATAYI ÇÖZEN KOD (GÜVENLİK AĞI): 
                    // İş emri yoksa ama barkod özeti varsa, onu sahte bir iş emri gibi yutturuyoruz!
                    if (workOrdersArray.length === 0 && sample.analysis_summary) {
                        workOrdersArray = [{
                            param_name: sample.analysis_summary || sample.description || 'Parametre',
                            param_id: 0,
                            method_id: '',
                            method_name: '',
                            result_value: '{}'
                        }];
                    }
                    
                    workOrdersArray.forEach(wo => {
                        let paramName = wo.param_name || (wo.parameter ? wo.parameter.name : '') || sample.analysis_summary || '';
                        if (!paramName) paramName = 'Parametre #' + (wo.param_id || wo.parameter_id || '');
                        if (!paramName || paramName === 'Parametre #') return; 
                        
                        let pNameLower = paramName.toLowerCase();
                        // Backend zaten saha iş emirlerini döndürüyor; parametre adını burada daraltmıyoruz.

                        let parsed = {};
                        let origVal = wo.result_value || (wo.result ? wo.result.result_value : null) || '{}';
                        
                        try { 
                            let temp = JSON.parse(origVal); 
                            if (Array.isArray(temp) && temp.length > 0) {
                                parsed = temp[0].data || {};
                            } else {
                                parsed = temp || {};
                            }
                        } catch(e) {}
                        
                        let isEpa40 = pNameLower.includes('epa 40') || pNameLower.includes('epa-40');

                        let t_ilk = parsed.filtre_ilk !== undefined ? parsed.filtre_ilk : '';
                        let t_son = parsed.filtre_son !== undefined ? parsed.filtre_son : '';
                        let k_ilk = parsed.yikama_ilk !== undefined ? parsed.yikama_ilk : '';
                        let k_son = parsed.yikama_son !== undefined ? parsed.yikama_son : '';

                        let trh_ilk = parsed.tarih_ilk || (parsed.tartim_tarihi || defaultDate);
                        let trh_son = parsed.tarih_son || (parsed.tartim_tarihi || defaultDate);
                        let trh_ki  = parsed.tarih_kapsul || (parsed.tartim_tarihi || defaultDate);
                        let trh_ks  = parsed.tarih_kapsul_son || (parsed.tartim_tarihi || defaultDate);

                        let isFilled = (t_ilk !== '' || t_son !== '' || k_ilk !== '' || k_son !== '');
                        let sClass = isFilled ? 'status-filled' : 'status-waiting';
                        
                        let sampleDataId = sample.sample_id || sample.id;
                        
                        // ELMA VE ARMUT KESİN OLARAK AYRILDI!
                        // paramDataId -> Backend'e Kaydetmek (Save) için kullanılır.
                        // methodId / methodName -> Popup'a Arama yapmak için gönderilir.
                        let paramDataId = wo.param_id || wo.parameter_id || wo.scope_parameter_id || (wo.parameter ? wo.parameter.id : '') || '';
                        let workOrderId = wo.wo_id || wo.id || '';
                        let methodId = wo.method_id || wo.analysis_method_id || wo.method_used || (wo.method ? wo.method.id : '') || '';
                        let methodName = wo.method_name || (wo.method ? ((wo.method.code || '') + ' - ' + (wo.method.name || '')).replace(/^\s*-\s*|\s*-\s*$/g, '').trim() : '') || '';

                        html += `
                        <tr class="eq-row-group border-top ${sClass} ${isEpa40 ? 'is-epa40' : ''}" 
                            data-sample="${sampleDataId}" 
                            data-param="${paramDataId}"
                            data-work-order="${workOrderId}"
                            data-method-id="${methodId}"
                            data-method-name="${String(methodName).replace(/"/g, '&quot;')}"
                            data-barcode="${String(sample.barcode || '').replace(/"/g, '&quot;')}"
                            data-param-name="${String(paramName || '').replace(/"/g, '&quot;')}"
                            style="border-top-width: 3px !important; border-top-color: #343a40 !important;">
                            
                            <td rowspan="${isEpa40 ? 2 : 4}" class="fw-bold text-primary text-center">${sample.barcode}</td>
                            <td rowspan="${isEpa40 ? 2 : 4}" class="fw-bold text-dark text-center">${paramName}</td>
                            <td rowspan="${isEpa40 ? 2 : 4}" class="text-center align-middle">
                                <input type="hidden" class="original-json" value='${origVal.replace(/'/g, "&#39;")}'>
                                <div class="input-group input-group-sm" style="min-width: 120px;">
                                    <input type="text" class="form-control border-warning f-no text-center fw-bold" value="${parsed.filtre_no || ''}" placeholder="Filtre No">
                                    <button class="btn btn-warning text-dark btn-search-filter" type="button" title="Stoktan Seç">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                </div>
                            </td>
                            
                            <td class="fw-bold text-start text-dark ps-2 bg-light">İlk Tartım</td>
                            <td><input type="text" class="form-control form-control-sm border-info i-nem text-center px-1" value="${parsed.nem_ilk || ''}"></td>
                            <td><input type="text" class="form-control form-control-sm border-danger i-sic text-center px-1" value="${parsed.sicaklik_ilk || ''}"></td>
                            <td><input type="text" inputmode="decimal" class="form-control form-control-sm border-dark tartim-input i-t1 text-center px-1" value="${parsed.t1_ilk || ''}"></td>
                            <td><input type="text" inputmode="decimal" class="form-control form-control-sm border-dark tartim-input i-t2 text-center px-1" value="${parsed.t2_ilk || ''}"></td>
                            <td><input type="text" inputmode="decimal" class="form-control form-control-sm border-dark tartim-input i-t3 text-center px-1" value="${parsed.t3_ilk || ''}"></td>
                            <td><input type="text" class="form-control form-control-sm readonly-avg i-avg text-center bg-secondary bg-opacity-10 text-primary fw-bold" value="${t_ilk}" readonly tabindex="-1"></td>
                            <td><input type="date" class="form-control form-control-sm border-secondary i-tarih text-center p-1" value="${trh_ilk}"></td>
                        </tr>
                        <tr class="${sClass}">
                            <td class="fw-bold text-start text-dark ps-2">Son Tartım</td>
                            <td><input type="text" class="form-control form-control-sm border-info s-nem text-center px-1" value="${parsed.nem_son || ''}"></td>
                            <td><input type="text" class="form-control form-control-sm border-danger s-sic text-center px-1" value="${parsed.sicaklik_son || ''}"></td>
                            <td><input type="text" inputmode="decimal" class="form-control form-control-sm border-dark tartim-input s-t1 text-center px-1" value="${parsed.t1_son || ''}"></td>
                            <td><input type="text" inputmode="decimal" class="form-control form-control-sm border-dark tartim-input s-t2 text-center px-1" value="${parsed.t2_son || ''}"></td>
                            <td><input type="text" inputmode="decimal" class="form-control form-control-sm border-dark tartim-input s-t3 text-center px-1" value="${parsed.t3_son || ''}"></td>
                            <td><input type="text" class="form-control form-control-sm readonly-avg s-avg text-center bg-secondary bg-opacity-10 text-success fw-bold" value="${t_son}" readonly tabindex="-1"></td>
                            <td><input type="date" class="form-control form-control-sm border-secondary s-tarih text-center p-1" value="${trh_son}"></td>
                        </tr>`;

                        if(!isEpa40) {
                            html += `
                            <tr class="kapsul-row ${sClass}">
                                <td class="fw-bold text-start text-dark ps-2 bg-light">Kapsül İlk Tartım</td>
                                <td><input type="text" class="form-control form-control-sm border-info ki-nem text-center px-1" value="${parsed.nem_kapsul || ''}"></td>
                                <td><input type="text" class="form-control form-control-sm border-danger ki-sic text-center px-1" value="${parsed.sicaklik_kapsul || ''}"></td>
                                <td><input type="text" inputmode="decimal" class="form-control form-control-sm border-dark tartim-input ki-t1 text-center px-1" value="${parsed.t1_kapsul || ''}"></td>
                                <td><input type="text" inputmode="decimal" class="form-control form-control-sm border-dark tartim-input ki-t2 text-center px-1" value="${parsed.t2_kapsul || ''}"></td>
                                <td><input type="text" inputmode="decimal" class="form-control form-control-sm border-dark tartim-input ki-t3 text-center px-1" value="${parsed.t3_kapsul || ''}"></td>
                                <td><input type="text" class="form-control form-control-sm readonly-avg ki-avg text-center bg-secondary bg-opacity-10 text-primary fw-bold" value="${k_ilk}" readonly tabindex="-1"></td>
                                <td><input type="date" class="form-control form-control-sm border-secondary ki-tarih text-center p-1" value="${trh_ki}"></td>
                            </tr>
                            <tr class="${sClass}">
                                <td class="fw-bold text-start text-dark ps-2">Kapsül Son Tartım</td>
                                <td><input type="text" class="form-control form-control-sm border-info ks-nem text-center px-1" value="${parsed.nem_kapsul_son || ''}"></td>
                                <td><input type="text" class="form-control form-control-sm border-danger ks-sic text-center px-1" value="${parsed.sicaklik_kapsul_son || ''}"></td>
                                <td><input type="text" inputmode="decimal" class="form-control form-control-sm border-dark tartim-input ks-t1 text-center px-1" value="${parsed.t1_kapsul_son || ''}"></td>
                                <td><input type="text" inputmode="decimal" class="form-control form-control-sm border-dark tartim-input ks-t2 text-center px-1" value="${parsed.t2_kapsul_son || ''}"></td>
                                <td><input type="text" inputmode="decimal" class="form-control form-control-sm border-dark tartim-input ks-t3 text-center px-1" value="${parsed.t3_kapsul_son || ''}"></td>
                                <td><input type="text" class="form-control form-control-sm readonly-avg ks-avg text-center bg-secondary bg-opacity-10 text-success fw-bold" value="${k_son}" readonly tabindex="-1"></td>
                                <td><input type="date" class="form-control form-control-sm border-secondary ks-tarih text-center p-1" value="${trh_ks}"></td>
                            </tr>`;
                        }
                    });
                });
                


        if (html === '') {
            showEquipmentMessage('Bu barkoda ait parametre bulunamadı.', 'error');
            return;
        }

        $('#equipmentTbody').html(html);
        applyModalFilters();
        updateModalPagination(res.pagination);
        const pagination = res.pagination || {};
        $('#modalFilterResultInfo').text(`${pagination.from || 0}-${pagination.to || 0} / ${pagination.total || samplesArray.length} kayıt gösteriliyor`);
    }

    function resetEquipmentModal() {
        $('#modalParameterSearch, #modalBarcodeSearch, #modalColumnBarcodeFilter, #modalColumnParameterFilter').val('');
        currentColumnBarcode = '';
        currentColumnParameter = '';
        currentSortBy = 'barcode';
        currentSortDir = 'asc';
        $('#modalPageLength').val(String(currentBarcodePerPage));
        $('#modalPageInfo').text('0 / 0');
        $('#modalPrevPage, #modalNextPage').prop('disabled', true);
        currentBarcodeSearch = '';
        currentBarcodePage = 1;
        $('#modalOfferNo').text('');
        activeModalStatusFilter = 'all';
        localStorage.setItem('tartimModalStatus', 'all');
        $('.btn-m-filter').removeClass('active text-dark').addClass('text-secondary');
        $('.btn-m-filter[data-show="all"]').removeClass('text-secondary').addClass('active text-dark');
        $('#equipmentTbody').html(`
            <tr>
                <td colspan="11" class="text-center py-5 text-muted">
                    <i class="fas fa-barcode fa-2x mb-2 d-block"></i>
                    Barkod yazıp Enter tuşuna basınız.
                </td>
            </tr>
        `);
        $('#modalFilterResultInfo').text('');
    }

    $(document).on('click', '.btn-prepare', function() {
        currentEquipmentOfferId = $(this).data('id');
        $('#currentOfferId').val(currentEquipmentOfferId);
        resetEquipmentModal();
        $('.btn-m-filter').removeClass('active text-dark').addClass('text-secondary');
        $(`.btn-m-filter[data-show="${activeModalStatusFilter}"]`).removeClass('text-secondary').addClass('active text-dark');
        $('#equipmentModal').modal('show');
        // Modal açılışında barkodsuz ilk sayfa: varsayılan Tümü, 10 kayıt.
        setTimeout(() => {
            loadBarcodePage(1);
            $('#modalBarcodeSearch').trigger('focus');
        }, 250);
    });

    // Yazarken hiçbir DOM taraması ve AJAX isteği yapılmaz.
    $(document).on('keydown', '#modalBarcodeSearch', function(event) {
        if (event.key !== 'Enter') return;
        event.preventDefault();

        const barcode = String($(this).val() || '').trim();
        if (!barcode || !currentEquipmentOfferId) return;
        currentBarcodeSearch = barcode;
        loadBarcodePage(1);
    });

    // Parametre dropdown seçildiğinde filtre sunucuya gönderilir.
    $(document).on('change', '#modalParameterSearch', function() {
        // Barkod boş olsa da seçilen parametreyle ilk sayfayı yeniden sorgula.
        if (currentEquipmentOfferId) loadBarcodePage(1);
    });

    $(document).on('change', '#modalPageLength', function() {
        currentBarcodePerPage = parseInt($(this).val(), 10) || 10;
        localStorage.setItem('tartimModalPageLength', String(currentBarcodePerPage));
        if (currentBarcodeSearch) loadBarcodePage(1);
    });

    $(document).on('click', '#modalPrevPage', function() {
        if (currentBarcodePage > 1) loadBarcodePage(currentBarcodePage - 1);
    });

        $(document).on('click', '#modalNextPage', function() {
        loadBarcodePage(currentBarcodePage + 1);
    });

    $(document).on('keydown', '#modalColumnBarcodeFilter, #modalColumnParameterFilter', function(event) {
        if (event.key !== 'Enter') return;
        event.preventDefault();
        currentColumnBarcode = String($('#modalColumnBarcodeFilter').val() || '').trim();
        currentColumnParameter = String($('#modalColumnParameterFilter').val() || '').trim();
        loadBarcodePage(1);
    });

    $(document).on('change', '#modalColumnBarcodeFilter, #modalColumnParameterFilter', function() {
        currentColumnBarcode = String($('#modalColumnBarcodeFilter').val() || '').trim();
        currentColumnParameter = String($('#modalColumnParameterFilter').val() || '').trim();
        loadBarcodePage(1);
    });

    $(document).on('click', '.modal-sort', function() {
        const sortBy = $(this).data('sort');
        if (currentSortBy === sortBy) {
            currentSortDir = currentSortDir === 'asc' ? 'desc' : 'asc';
        } else {
            currentSortBy = sortBy;
            currentSortDir = 'asc';
        }
        $('.modal-sort i').removeClass('fa-sort-up fa-sort-down').addClass('fa-sort');
        $(this).find('i').removeClass('fa-sort').addClass(currentSortDir === 'asc' ? 'fa-sort-up' : 'fa-sort-down');
        loadBarcodePage(1);
    });

    $(document).on('click', '#btnClearModalFilters', function() {
        $('#modalParameterSearch, #modalBarcodeSearch, #modalColumnBarcodeFilter, #modalColumnParameterFilter').val('');
        currentBarcodeSearch = '';
        currentBarcodePage = 1;
        currentColumnBarcode = '';
        currentColumnParameter = '';
        currentSortBy = 'barcode';
        currentSortDir = 'asc';
        activeModalStatusFilter = 'all';
        $('.btn-m-filter').removeClass('active text-dark').addClass('text-secondary');
        $('.btn-m-filter[data-show="all"]').removeClass('text-secondary').addClass('active text-dark');
        $('.modal-sort i').removeClass('fa-sort-up fa-sort-down').addClass('fa-sort');
        if (barcodeRequest && barcodeRequest.readyState !== 4) barcodeRequest.abort();
        if (currentEquipmentOfferId) {
            loadBarcodePage(1);
        } else {
            showEquipmentMessage('Barkod yazıp Enter tuşuna basınız.');
        }
    });

    // =========================================================================
    // POPUP MİMARİSİ (AÇILIR PENCERE İLE FİLTRE SEÇİMİ)
    // =========================================================================
    let activeTargetBlock = null;
    let filterSearchWindow = null;

    $(document).on('click', '.btn-search-filter', function() {
        activeTargetBlock = $(this).closest('.eq-row-group');
        
        // Sadece ve sadece METOT ID'sini Popup'a yolluyoruz! (Elmalarla armutlar birbirine girmeyecek)
        let methodId = activeTargetBlock.data('method-id') || '';
        let methodName = activeTargetBlock.data('method-name') || '';
        
        let url = "{{ url('admin/sample-preparations/filtre-stok/arama-penceresi') }}"
            + '?method_id=' + encodeURIComponent(methodId)
            + '&method_name=' + encodeURIComponent(methodName);
            
        let features = 'popup=yes,width=980,height=720,resizable=yes,scrollbars=yes,menubar=no,toolbar=no,location=no';
        
        if (filterSearchWindow && !filterSearchWindow.closed) {
            filterSearchWindow.location.href = url;
            filterSearchWindow.focus();
        } else {
            filterSearchWindow = window.open(url, 'filterSearchWindow', features);
            if (!filterSearchWindow) {
                showMsg('error', 'Açılır pencere engellendi. Tarayıcıda bu site için pop-up izni verin.');
                return;
            }
            filterSearchWindow.focus();
        }
    });

    // AÇILAN POPUP'TAN DÖNEN STOK VERİSİNİ SATIRA İŞLEYEN FONKSİYON
    window.receiveSelectedStock = function(f) {
        if (!activeTargetBlock || !f) return;
        
        activeTargetBlock.find('.f-no').val(f.filter_no || '');
        activeTargetBlock.find('.i-nem').val(f.nem_ilk || '');
        activeTargetBlock.find('.i-sic').val(f.sicaklik_ilk || '');
        activeTargetBlock.find('.i-t1').val(f.t1_ilk || '');
        activeTargetBlock.find('.i-t2').val(f.t2_ilk || '');
        activeTargetBlock.find('.i-t3').val(f.t3_ilk || '');
        activeTargetBlock.find('.i-avg').val(f.ortalama_ilk || '');
        activeTargetBlock.find('.i-tarih').val(f.tartim_tarihi || '');
        
        if (!activeTargetBlock.hasClass('is-epa40')) {
            let row3 = activeTargetBlock.next().next();
            row3.find('.ki-nem').val(f.nem_kapsul || '');
            row3.find('.ki-sic').val(f.sicaklik_kapsul || '');
            row3.find('.ki-t1').val(f.t1_kapsul || '');
            row3.find('.ki-t2').val(f.t2_kapsul || '');
            row3.find('.ki-t3').val(f.t3_kapsul || '');
            row3.find('.ki-avg').val(f.ortalama_kapsul || '');
            row3.find('.ki-tarih').val(f.tartim_tarihi || '');
        }
        
        if (filterSearchWindow && !filterSearchWindow.closed) filterSearchWindow.close();
        showMsg('success', `<b>${f.filter_no || ''}</b> stok değerleri başarıyla satıra aktarıldı!`);
    };

    // =========================================================================
    // DEĞERLERİ KAYDETME (PARAMETRE ID İLE ÇALIŞIR)
    // =========================================================================
    $('#btnSaveEquipment').click(function() {
        let btn = $(this);
        let origHtml = btn.html();
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Kaydediliyor...');

        let globalYapan = $('#globalTartimiYapan').val();
        let results = {};

        $('.eq-row-group').each(function() {
            let sId = $(this).attr('data-sample') || activeBarcodeContext.sampleId;
            // Önce state'teki gerçek iş emrini kullan; DOM metadata eksik olsa bile kayıt devam eder.
            let pId = $(this).attr('data-param') || '';
            let workOrderId = $(this).attr('data-work-order') || '';

            if ((!sId || !pId || String(pId) === '0') && activeBarcodeContext.workOrders.length === 1) {
                const activeOrder = activeBarcodeContext.workOrders[0];
                sId = sId || activeBarcodeContext.sampleId;
                pId = (!pId || String(pId) === '0')
                    ? (activeOrder.param_id || activeOrder.parameter_id || activeOrder.scope_parameter_id || '')
                    : pId;
                workOrderId = workOrderId || activeOrder.wo_id || activeOrder.id || '';
            }

            // Parametre ID'si 0/boş ise gerçek iş emri ID'siyle kaydet.
            // Sahte fallback satırlarında iki ID de boş olduğundan kayda dahil edilmez.
            if (!pId || String(pId) === '0') {
                pId = workOrderId ? 'wo:' + workOrderId : '';
            }
            if (!pId) return;

            let isEpa40 = $(this).hasClass('is-epa40');
            
            let row2 = $(this).next(); 
            let origStr = $(this).find('.original-json').val();
            let parsedOrig = {};
            let isArray = false;
            
            try { 
                parsedOrig = JSON.parse(origStr); 
                isArray = Array.isArray(parsedOrig) && parsedOrig.length > 0;
            } catch(e) {}
            
            let dataObj = isArray ? (parsedOrig[0].data || {}) : (parsedOrig || {});
            
            dataObj.filtre_no = $(this).find('.f-no').val();
            dataObj.tartimi_yapan = globalYapan;
            dataObj.nem_ilk = $(this).find('.i-nem').val();
            dataObj.sicaklik_ilk = $(this).find('.i-sic').val();
            dataObj.t1_ilk = $(this).find('.i-t1').val();
            dataObj.t2_ilk = $(this).find('.i-t2').val();
            dataObj.t3_ilk = $(this).find('.i-t3').val();
            dataObj.filtre_ilk = $(this).find('.i-avg').val();
            dataObj.tarih_ilk = $(this).find('.i-tarih').val(); 

            dataObj.nem_son = row2.find('.s-nem').val();
            dataObj.sicaklik_son = row2.find('.s-sic').val();
            dataObj.t1_son = row2.find('.s-t1').val();
            dataObj.t2_son = row2.find('.s-t2').val();
            dataObj.t3_son = row2.find('.s-t3').val();
            dataObj.filtre_son = row2.find('.s-avg').val();
            dataObj.tarih_son = row2.find('.s-tarih').val(); 

            if(!isEpa40) {
                let row3 = row2.next();
                let row4 = row3.next();
                dataObj.nem_kapsul = row3.find('.ki-nem').val();
                dataObj.sicaklik_kapsul = row3.find('.ki-sic').val();
                dataObj.t1_kapsul = row3.find('.ki-t1').val();
                dataObj.t2_kapsul = row3.find('.ki-t2').val();
                dataObj.t3_kapsul = row3.find('.ki-t3').val();
                dataObj.yikama_ilk = row3.find('.ki-avg').val();
                dataObj.tarih_kapsul = row3.find('.ki-tarih').val(); 

                dataObj.nem_kapsul_son = row4.find('.ks-nem').val();
                dataObj.sicaklik_kapsul_son = row4.find('.ks-sic').val();
                dataObj.t1_kapsul_son = row4.find('.ks-t1').val();
                dataObj.t2_kapsul_son = row4.find('.ks-t2').val();
                dataObj.t3_kapsul_son = row4.find('.ks-t3').val();
                dataObj.yikama_son = row4.find('.ks-avg').val();
                dataObj.tarih_kapsul_son = row4.find('.ks-tarih').val(); 
            }

            let f_ilk = parseFloat(dataObj.filtre_ilk) || 0;
            let f_son = parseFloat(dataObj.filtre_son) || 0;
            let f_fark = (f_son - f_ilk) * 1000;
            dataObj.filtre_fark = (f_fark > 0 && f_son > 0) ? f_fark.toFixed(4) : '';

            let y_ilk = parseFloat(dataObj.yikama_ilk) || 0;
            let y_son = parseFloat(dataObj.yikama_son) || 0;
            let y_fark = (y_son - y_ilk) * 1000;
            dataObj.yikama_fark = (y_fark > 0 && y_son > 0) ? y_fark.toFixed(4) : '';

            let total = parseFloat(dataObj.filtre_fark || 0) + parseFloat(dataObj.yikama_fark || 0);
            dataObj.konsantrasyon = (total > 0) ? total.toFixed(4) : '';

            let finalJsonStr = '';
            if (isArray) {
                parsedOrig[0].data = dataObj;
                finalJsonStr = JSON.stringify(parsedOrig);
            } else {
                finalJsonStr = JSON.stringify(dataObj);
            }

            if(!results[sId]) results[sId] = {};
            results[sId][pId] = finalJsonStr;
        });

        const resultSampleCount = Object.keys(results).length;
        const resultParamCount = Object.values(results).reduce((total, params) => total + Object.keys(params || {}).length, 0);

        if (resultParamCount === 0) {
            btn.prop('disabled', false).html(origHtml);
            showMsg('error', 'Kaydedilecek gerçek iş emri bulunamadı. Lütfen güncel JavaScript dosyasının canlıya yüklendiğini kontrol edin.');
            console.error('Boş kayıt payloadı. Satır metadata kontrolü:', $('.eq-row-group').map(function() {
                return {
                    sample: $(this).attr('data-sample'),
                    param: $(this).attr('data-param'),
                    workOrder: $(this).attr('data-work-order'),
                    barcode: $(this).attr('data-barcode')
                };
            }).get());
            return;
        }

        $.ajax({
            url: "/admin/sample-preparations/saha-ekipman-hazirlik/kaydet",
            type: "POST",
            data: { _token: "{{ csrf_token() }}", results: results },
            success: function(res) {
                if(res.status === 'success') {
                    showMsg('success', res.message || 'Tartım verileri başarıyla kaydedildi.');

                    // Modal açık kalır. Kaydedilen değerler ekranda kalır.
                    // Barkod alanı yeni barkod girişi için temizlenip odaklanır.
                    $('#modalBarcodeSearch').val('').trigger('focus');
                    $('#modalParameterSearch').val('');
                    activeModalStatusFilter = 'all';
                    $('.btn-m-filter').removeClass('active text-dark').addClass('text-secondary');
                    $('.btn-m-filter[data-show="all"]').removeClass('text-secondary').addClass('active text-dark');
                    $('#modalFilterResultInfo').text('Kayıt tamamlandı. Yeni barkod yazıp Enter tuşuna basabilirsiniz.');
                } else {
                    showMsg('error', res.message || 'Kayıt yapılamadı.');
                }
            },
            error: function(xhr) {
                const response = xhr.responseJSON || {};
                const message = response.message || ('HTTP ' + xhr.status + ' - Kayıt sırasında hata oluştu.');
                showMsg('error', message);
                console.error('Tartım kayıt hatası:', response);
            },
            complete: function() { btn.prop('disabled', false).html(origHtml); }
        });
    });

    // =========================================================================
    // YAZDIRMA İŞLEMİ
    // =========================================================================
    $(document).on('click', '.btn-print', function() {
        let offerId = $(this).data('id');
        let printBtn = $(this);
        let origHtml = printBtn.html();
        printBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');

        function formatD(dateStr) {
            if(!dateStr) return '';
            let p = dateStr.split('-');
            if(p.length === 3) return `${p[2]}.${p[1]}.${p[0]}`;
            return dateStr;
        }

        $.get("{{ url('admin/sample-preparations/saha-ekipman-hazirlik/detay') }}/" + offerId, function(res) {
            if(res.status === 'success') {
                let rowsHtml02 = ''; let rowsHtml37 = ''; 
                let samplesArray = res.samples || [];
                
                samplesArray.forEach(sample => {
                    let workOrdersArray = sample.work_orders || sample.workOrders || [];
                    workOrdersArray.forEach(wo => {
                        let paramName = wo.param_name || (wo.parameter ? wo.parameter.name : '');
                        if(!paramName) return;

                        let p = {};
                        let origVal = wo.result_value || '{}';
                        try { 
                            let temp = JSON.parse(origVal);
                            p = (Array.isArray(temp) && temp.length > 0) ? (temp[0].data || {}) : (temp || {});
                        } catch(e) {}
                        
                        let t_ilk = formatD(p.tarih_ilk || p.tartim_tarihi);
                        let t_son = formatD(p.tarih_son || p.tartim_tarihi);
                        let t_ki  = formatD(p.tarih_kapsul || p.tartim_tarihi);
                        let t_ks  = formatD(p.tarih_kapsul_son || p.tartim_tarihi);
                        let ypn = p.tartimi_yapan || '';
                        let isEpa40 = paramName.toUpperCase().includes('EPA 40') || paramName.toUpperCase().includes('EPA-40');

                        // Yazdırma ekranında da backend'den gelen iş emirlerini aynen kullan.

                        if (isEpa40) {
                            rowsHtml37 += `<tr><td rowspan="2">${res.offer_no}</td><td rowspan="2"><b>${sample.barcode}</b></td><td rowspan="2">${p.filtre_no || ''}</td><td class="cins-cell">İlk Tartım</td><td>${p.nem_ilk || ''}</td><td>${p.sicaklik_ilk || ''}</td><td></td><td rowspan="2" class="check">${paramName}</td><td>${p.t1_ilk || ''}</td><td>${p.t2_ilk || ''}</td><td>${p.t3_ilk || ''}</td><td><b>${p.filtre_ilk || ''}</b></td><td>${p.filtre_ilk ? t_ilk : ''}</td><td>${p.filtre_ilk ? ypn : ''}</td></tr><tr><td class="cins-cell">Son Tartım</td><td>${p.nem_son || ''}</td><td>${p.sicaklik_son || ''}</td><td></td><td>${p.t1_son || ''}</td><td>${p.t2_son || ''}</td><td>${p.t3_son || ''}</td><td><b>${p.filtre_son || ''}</b></td><td>${p.filtre_son ? t_son : ''}</td><td>${p.filtre_son ? ypn : ''}</td></tr>`;
                        } else {
                            rowsHtml02 += `<tr><td rowspan="4">${res.offer_no}</td><td rowspan="4"><b>${sample.barcode}</b></td><td rowspan="4">${p.filtre_no || ''}</td><td class="cins-cell">İlk Tartım</td><td>${p.nem_ilk || ''}</td><td>${p.sicaklik_ilk || ''}</td><td rowspan="4">${paramName}</td><td>${p.t1_ilk || ''}</td><td>${p.t2_ilk || ''}</td><td>${p.t3_ilk || ''}</td><td><b>${p.filtre_ilk || ''}</b></td><td>${p.filtre_ilk ? t_ilk : ''}</td><td>${p.filtre_ilk ? ypn : ''}</td></tr><tr><td class="cins-cell">Son Tartım</td><td>${p.nem_son || ''}</td><td>${p.sicaklik_son || ''}</td><td>${p.t1_son || ''}</td><td>${p.t2_son || ''}</td><td>${p.t3_son || ''}</td><td><b>${p.filtre_son || ''}</b></td><td>${p.filtre_son ? t_son : ''}</td><td>${p.filtre_son ? ypn : ''}</td></tr><tr><td class="cins-cell">Kapsül İlk Tartım</td><td>${p.nem_kapsul || ''}</td><td>${p.sicaklik_kapsul || ''}</td><td>${p.t1_kapsul || ''}</td><td>${p.t2_kapsul || ''}</td><td>${p.t3_kapsul || ''}</td><td><b>${p.yikama_ilk || ''}</b></td><td>${p.yikama_ilk ? t_ki : ''}</td><td>${p.yikama_ilk ? ypn : ''}</td></tr><tr><td class="cins-cell">Kapsül Son Tartım</td><td>${p.nem_kapsul_son || ''}</td><td>${p.sicaklik_kapsul_son || ''}</td><td>${p.t1_kapsul_son || ''}</td><td>${p.t2_kapsul_son || ''}</td><td>${p.t3_kapsul_son || ''}</td><td><b>${p.yikama_son || ''}</b></td><td>${p.yikama_son ? t_ks : ''}</td><td>${p.yikama_son ? ypn : ''}</td></tr>`;
                        }
                    });
                });

                let printHtml = `<!DOCTYPE html><html lang="tr"><head><meta charset="UTF-8"><title>Emisyon Tartım Formları</title><style>* { box-sizing: border-box; margin: 0; padding: 0; } body { font-family: Arial, sans-serif; padding: 16px; font-size: 11px; } .form-wrapper { max-width: 1100px; margin: 0 auto; border: 1px solid #000; margin-bottom: 30px; } .form-header { display: flex; border-bottom: 1px solid #000; } .logo-cell { width: 200px; display: flex; align-items: center; justify-content: center; padding: 8px; border-right: 1px solid #000; } .logo-cell img { max-height: 60px; } .title-cell { flex: 1; display: flex; align-items: center; justify-content: center; } .title-cell h1 { font-size: 20px; letter-spacing: 4px; } .doc-info { display: flex; border-bottom: 1px solid #000; } .doc-info .item { flex: 1; padding: 4px; border-right: 1px solid #000; text-align: center; } .doc-info .item:last-child { border-right: none; } table { width: 100%; border-collapse: collapse; } th, td { border: 1px solid #000; padding: 4px; text-align: center; height: 26px; } thead th { background: #f2f2f2; } .cins-cell { text-align: left; padding-left: 6px; } @media print { @page { size: landscape; margin: 10mm; } body { margin: 0; padding: 0; } .form-wrapper { border: none; max-width: 100%; } .page-break { page-break-before: always; } }</style></head><body>`;

                if(rowsHtml02 !== '') printHtml += `<div class="form-wrapper"><div class="form-header"><div class="logo-cell"><img src="https://bogazici.kyslab.com.tr/set/logo_1779345872.png"/></div><div class="title-cell"><h1>EMİSYON TARTIM FORMU</h1></div></div><div class="doc-info"><div class="item">Doküman No: F-13/02</div><div class="item">Yayın Tarihi: 12.01.2017</div><div class="item">Rev. No/Tarihi: 03/08.01.2026</div><div class="item">Sayfa No: 1/1</div></div><table><thead><tr><th rowspan="2">Teklif No</th><th rowspan="2">Barkod No</th><th rowspan="2">Filtre Numarası</th><th rowspan="2">Tartım Cinsi</th><th colspan="2">Ortam Koşulları</th><th rowspan="2">Metot</th><th rowspan="2">1.Tartım(g)</th><th rowspan="2">2.Tartım(g)</th><th rowspan="2">3.Tartım(g)</th><th rowspan="2">Ortalama(g)</th><th rowspan="2">Tartım Tarihi</th><th rowspan="2">Tartımı Yapan</th></tr><tr><th>Nem(RH)</th><th>Sıcaklık(°C)</th></tr></thead><tbody>${rowsHtml02}</tbody></table></div>`;
                if(rowsHtml02 !== '' && rowsHtml37 !== '') printHtml += `<div class="page-break"></div>`;
                if(rowsHtml37 !== '') printHtml += `<div class="form-wrapper"><div class="form-header"><div class="logo-cell"><img src="https://bogazici.kyslab.com.tr/set/logo_1779345872.png"/></div><div class="title-cell"><h1>İŞ HİJYENİ TARTIM FORMU</h1></div></div><div class="doc-info"><div class="item">Doküman No: F-13/37</div><div class="item">Yayın Tarihi: 02.01.2019</div><div class="item">Rev. No/Tarihi: 02/08.01.2026</div><div class="item">Sayfa No: 1/1</div></div><table><thead><tr><th rowspan="2">Teklif No</th><th rowspan="2">Barkod No</th><th rowspan="2">Filtre Numarası</th><th rowspan="2">Tartım Cinsi</th><th colspan="3">Ortam Koşulları</th><th rowspan="2">Metot</th><th rowspan="2">1.Tartım(g)</th><th rowspan="2">2.Tartım(g)</th><th rowspan="2">3.Tartım(g)</th><th rowspan="2">Ortalama(g)</th><th rowspan="2">Tartım Tarihi</th><th rowspan="2">Tartımı Yapan</th></tr><tr><th>Nem(RH)</th><th>Sıcaklık(°C)</th><th>Uygunluk</th></tr></thead><tbody>${rowsHtml37}</tbody></table></div>`;
                
                printHtml += `</body></html>`;
                let printWindow = window.open('', '_blank', 'width=1200,height=800');
                printWindow.document.write(printHtml); printWindow.document.close(); printWindow.focus();
                setTimeout(() => { printWindow.print(); printBtn.prop('disabled', false).html(origHtml); }, 500);
            } else {
                showMsg('error', 'Yazdırma verisi çekilemedi.');
                printBtn.prop('disabled', false).html(origHtml);
            }
        });
    });

    // =========================================================================
    // SAYFA REHBERİ (INTRO.JS) MOTORU
    // =========================================================================
    $('#btn-tour').click(function() {
        introJs().setOptions({
            nextLabel: 'İleri &rarr;',
            prevLabel: '&larr; Geri',
            doneLabel: 'Anladım',
            showStepNumbers: true,
            steps: [
                {
                    title: "Saha Ekipman Hazırlık",
                    intro: "Bu ekranda, sahadan gelen veya sahaya gidecek olan numunelere ait filtre tartım işlemlerini yönetebilirsiniz."
                },
                {
                    element: document.querySelector('.btn-prepare') || document.querySelector('#equipmentTable'),
                    title: "Filtre Ata & Tartım",
                    intro: "Bu butona tıklayarak ilgili teklife ait numunelerin 1., 2. ve 3. tartımlarını girebilir veya stoktan hazır filtre çekebilirsiniz."
                },
                {
                    element: document.querySelector('.btn-print'),
                    title: "Form Yazdır",
                    intro: "Tüm tartım işlemlerini tamamladıktan sonra, bu buton ile form dökümlerini saniyeler içinde alabilirsiniz."
                },
                {
                    element: document.querySelector('.btn-filter'),
                    title: "Durum Filtreleri",
                    intro: "İşlemi devam eden veya tamamlanan tartımları buradan kolayca filtreleyebilirsiniz."
                },
                {
                    element: document.querySelector('#btnGoToStock'),
                    title: "Filtre Stok Deposu",
                    intro: "Bu butona tıklayarak, henüz sahaya çıkmamış hazır filtrelerinizi stoklayıp organize edebilirsiniz."
                }
            ]
        }).start();
    });
});
</script>
@endpush