@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intro.js/7.2.0/intro.min.js"></script>

<script>
const SINGLE_BARCODE_BUILD = '2026-11-03-ap-filter-detail-modal-02';
console.info('[Tartım] Aktif JavaScript sürümü:', SINGLE_BARCODE_BUILD);

// GLOBAL SANAL VERİ DEPOSU (Sayfayı dondurmamak için tüm veriler HTML'de değil burada yaşar)
window.tartimData = [];

$(document).ready(function() {
    function showMsg(type, msg) {
        if (typeof toastr !== 'undefined') {
            if (type === 'success') toastr.success(msg);
            else if (type === 'warning' && typeof toastr.warning === 'function') toastr.warning(msg);
            else toastr.error(msg);
        } else {
            alert(msg);
        }
    }

    // Ana Tablo Ayarları
    let eqTable = null;
    if ($('#equipmentTable').length) {
        eqTable = $('#equipmentTable').DataTable({
            "language": { "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/tr.json" },
            "order": [[ 1, "desc" ]]
        });

        eqTable.column(2).search('Devam Eden').draw();

        $('.btn-filter').click(function() {$('.btn-filter').removeClass('active text-dark').addClass('text-secondary');
            if($(this).data('status') === 'Devam Eden')$(this).removeClass('text-secondary').addClass('active text-dark');
            if($(this).data('status') === 'Tamamlanan')$(this).removeClass('text-secondary').addClass('active');
            if($(this).data('status') === '')$(this).removeClass('text-secondary').addClass('active text-dark');

            let status = $(this).data('status');
            eqTable.column(2).search(status).draw();
        });
    }

    // =========================================================================
    // MODAL İÇİ SÜPER HIZLI SANAL (V-DOM) SAYFALAMA VE FİLTRELEME
    // =========================================================================
    let activeModalStatusFilter = localStorage.getItem('tartimModalStatus') || 'all';
    let currentBarcodePage = 1;
    let currentBarcodePerPage = parseInt(localStorage.getItem('tartimModalPageLength') || '10', 10);
    const equipmentBarcodeUrl = "/admin/sample-preparations/saha-ekipman-hazirlik/barkod";
    let currentEquipmentOfferId = null;
    let currentEquipmentBarcode = '';
    let barcodeRequest = null;
    let manualFilterEntryEnabled = false;

    function normalizeSearchValue(value) {
        return String(value || '').toLocaleLowerCase('tr-TR').trim();
    }

    function extractApTagsFromText(text) {
        const str = String(text || '');
        const found = new Set();
        const regex = /(EPA\s*(?:Metot\s*)?\d+[A-Za-z]*|TS\s*(?:EN\s*)?(?:ISO\s*)?[\d\-]+|CEN\/TS\s*\d+|SM\s*\d+[A-Z]*|Metot\s*\d+|PM\s*10|PM\s*2[.,]5|VOC|TOC|PAH|PCDD[\/\-]?PCDF|DİOKSİN|DIOKSIN|FURAN|AĞIR\s*METAL|AGIR\s*METAL|TOZ|PARTİKÜL|PARTIKUL|FLORÜR|FLORUR|KLORÜR|KLORUR|HF|HCL|NH3|AMONYAK|FORMALDEHİT|FORMALDEHIT|İZOKİNETİK|IZOKINETIK|SÜLFÜRİK\s*ASİT|SULFURIK\s*ASIT|H2SO4|HNO3|SİYANÜR|SIYANUR|HCN)/giu;
        let match;
        while ((match = regex.exec(str)) !== null) {
            let clean = match[0].replace(/\s+/g, ' ').trim().toLocaleUpperCase('tr-TR');
            if (['PARTİKÜL', 'PARTIKUL', 'TOZ'].includes(clean)) clean = 'TOZ / PARTİKÜL';
            else if (['AĞIR METAL', 'AGIR METAL'].includes(clean)) clean = 'AĞIR METAL';
            else if (['PM 10', 'PM10'].includes(clean)) clean = 'PM10';
            else if (['PM 2.5', 'PM 2,5', 'PM2.5', 'PM2,5'].includes(clean)) clean = 'PM2.5';
            found.add(clean);
        }
        return Array.from(found);
    }

    // SANAL VERİLERİ EKRANA ÇİZEN ANA MOTOR
    function renderVirtualTable() {
        const selectedParameter = $('#modalParameterSearch').val();
        const selectedAp = $('#modalApSearch').val();
        const barcodeQuery = normalizeSearchValue($('#modalBarcodeSearch').val());
        
        // 1. Adım: Sadece filtreye uyan verileri bul
        let filteredData = window.tartimData.filter(item => {
            const statusMatches = activeModalStatusFilter === 'all'
                || (activeModalStatusFilter === 'waiting' && item.statusClass === 'status-waiting')
                || (activeModalStatusFilter === 'filled' && item.statusClass === 'status-filled');
                
            const parameterMatches = !selectedParameter || (item.paramName === selectedParameter);
            const apMatches = !selectedAp || (Array.isArray(item.apTags) && item.apTags.includes(selectedAp)) || normalizeSearchValue(item.paramName + ' ' + item.methodName).includes(normalizeSearchValue(selectedAp));
            const barcodeMatches = !barcodeQuery || normalizeSearchValue(item.barcode).includes(barcodeQuery);
            
            return statusMatches && parameterMatches && apMatches && barcodeMatches;
        });

        // 2. Adım: Sayfalama matematiği yap
        let total = filteredData.length;
        let totalPages = Math.ceil(total / currentBarcodePerPage) || 1;
        if (currentBarcodePage > totalPages) currentBarcodePage = totalPages;
        if (currentBarcodePage < 1) currentBarcodePage = 1;

        let startIdx = (currentBarcodePage - 1) * currentBarcodePerPage;
        let endIdx = startIdx + currentBarcodePerPage;
        let pagedData = filteredData.slice(startIdx, endIdx);

        // 3. Adım: SADECE ekranda görünecek 10 satırın HTML'ini oluştur
        let html = '';
        pagedData.forEach(item => {
            html += buildGroupHtml(item);
        });

        if (html === '') {
            html = `<tr><td colspan="11" class="text-center py-5 text-danger fw-bold">Kriterlere uygun kayıt bulunamadı.</td></tr>`;
        }

        // 4. Adım: DOM'u güncelle
        $('#equipmentTbody').html(html);

        // Arayüz metinlerini güncelle
        let from = total === 0 ? 0 : startIdx + 1;
        let to = endIdx > total ? total : endIdx;
        $('#modalPageInfo').text(`${from}-${to} / ${total}`);
        $('#modalFilterResultInfo').text(total > 0 ? `${total} parametre listeleniyor` : 'Kayıt bulunamadı');
        $('#modalPrevPage').prop('disabled', currentBarcodePage <= 1);
        $('#modalNextPage').prop('disabled', currentBarcodePage >= totalPages);
    }

    // HTML Şablon Oluşturucu
    function buildGroupHtml(item) {
        let isEpa40 = item.isEpa40;
        let sClass = item.statusClass; 
        let p = item.parsed;
        let idx = item._idx;

        const inp = (key, extraClass = '', type='text', extraAttr='') =>
            `<input type="${type}" data-idx="${idx}" data-key="${key}" class="form-control form-control-sm state-input ${extraClass}" value="${p[key] !== undefined ? p[key] : ''}" ${extraAttr}>`;

        const calcInp = (key, prefix) =>
            `<input type="text" inputmode="decimal" data-idx="${idx}" data-key="${key}" data-prefix="${prefix}" class="form-control form-control-sm border-dark state-input calc-input text-center px-1" value="${p[key] !== undefined ? p[key] : ''}">`;

        let html = `
        <tr class="eq-row-group border-top ${sClass} ${isEpa40 ? 'is-epa40' : ''}" style="border-top-width: 3px !important; border-top-color: #343a40 !important;">
            <td rowspan="${isEpa40 ? 2 : 4}" class="fw-bold text-primary text-center">${item.barcode}</td>
            <td rowspan="${isEpa40 ? 2 : 4}" class="fw-bold text-dark text-center">${item.paramName}</td>
            <td rowspan="${isEpa40 ? 2 : 4}" class="text-center align-middle">
                <div class="input-group input-group-sm" style="min-width: 120px;">
                    ${inp('filtre_no', 'border-warning f-no text-center fw-bold', 'text', 'placeholder="Filtre No"')}
                    <button class="btn btn-warning text-dark btn-search-filter" type="button" data-idx="${idx}" title="Stoktan Seç"><i class="fas fa-ellipsis-v"></i></button>
                </div>
                <input type="text" data-idx="${idx}" class="form-control form-control-sm manual-filter-no text-center fw-bold mt-1" value="${p.manual_filter_entry ? (p.filtre_no || '') : ''}" autocomplete="off" style="${manualFilterEntryEnabled ? '' : 'display:none;'}">
            </td>
            <td class="fw-bold text-start text-dark ps-2 bg-light">İlk Tartım</td>
            <td>${inp('nem_ilk', 'border-info text-center px-1')}</td>
            <td>${inp('sicaklik_ilk', 'border-danger text-center px-1')}</td>
            <td>${calcInp('t1_ilk', 'ilk')}</td>
            <td>${calcInp('t2_ilk', 'ilk')}</td>
            <td>${calcInp('t3_ilk', 'ilk')}</td>
            <td><input type="text" data-idx="${idx}" data-key="filtre_ilk" class="form-control form-control-sm avg-input text-center bg-secondary bg-opacity-10 text-primary fw-bold" value="${p.filtre_ilk !== undefined ? p.filtre_ilk : ''}" readonly tabindex="-1"></td>
            <td>${inp('tarih_ilk', 'border-secondary text-center p-1', 'date')}</td>
        </tr>
        <tr class="${sClass}">
            <td class="fw-bold text-start text-dark ps-2">Son Tartım</td>
            <td>${inp('nem_son', 'border-info text-center px-1')}</td>
            <td>${inp('sicaklik_son', 'border-danger text-center px-1')}</td>
            <td>${calcInp('t1_son', 'son')}</td>
            <td>${calcInp('t2_son', 'son')}</td>
            <td>${calcInp('t3_son', 'son')}</td>
            <td><input type="text" data-idx="${idx}" data-key="filtre_son" class="form-control form-control-sm avg-input text-center bg-secondary bg-opacity-10 text-success fw-bold" value="${p.filtre_son !== undefined ? p.filtre_son : ''}" readonly tabindex="-1"></td>
            <td>${inp('tarih_son', 'border-secondary text-center p-1', 'date')}</td>
        </tr>`;

        if (!isEpa40) {
            html += `
            <tr class="${sClass}">
                <td class="fw-bold text-start text-dark ps-2 bg-light">Kapsül İlk Tartım</td>
                <td>${inp('nem_kapsul', 'border-info text-center px-1')}</td>
                <td>${inp('sicaklik_kapsul', 'border-danger text-center px-1')}</td>
                <td>${calcInp('t1_kapsul', 'kapsul')}</td>
                <td>${calcInp('t2_kapsul', 'kapsul')}</td>
                <td>${calcInp('t3_kapsul', 'kapsul')}</td>
                <td><input type="text" data-idx="${idx}" data-key="yikama_ilk" class="form-control form-control-sm avg-input text-center bg-secondary bg-opacity-10 text-primary fw-bold" value="${p.yikama_ilk !== undefined ? p.yikama_ilk : ''}" readonly tabindex="-1"></td>
                <td>${inp('tarih_kapsul', 'border-secondary text-center p-1', 'date')}</td>
            </tr>
            <tr class="${sClass}">
                <td class="fw-bold text-start text-dark ps-2">Kapsül Son Tartım</td>
                <td>${inp('nem_kapsul_son', 'border-info text-center px-1')}</td>
                <td>${inp('sicaklik_kapsul_son', 'border-danger text-center px-1')}</td>
                <td>${calcInp('t1_kapsul_son', 'kapsul_son')}</td>
                <td>${calcInp('t2_kapsul_son', 'kapsul_son')}</td>
                <td>${calcInp('t3_kapsul_son', 'kapsul_son')}</td>
                <td><input type="text" data-idx="${idx}" data-key="yikama_son" class="form-control form-control-sm avg-input text-center bg-secondary bg-opacity-10 text-success fw-bold" value="${p.yikama_son !== undefined ? p.yikama_son : ''}" readonly tabindex="-1"></td>
                <td>${inp('tarih_kapsul_son', 'border-secondary text-center p-1', 'date')}</td>
            </tr>`;
        }
        return html;
    }

    // Durum Filtresi Değişimi
    $(document).on('click', '.btn-m-filter', function() {
        $('.btn-m-filter').removeClass('active text-dark').addClass('text-secondary');$(this).removeClass('text-secondary').addClass('active text-dark');
        activeModalStatusFilter = $(this).data('show') || 'all';
        localStorage.setItem('tartimModalStatus', activeModalStatusFilter);
        currentBarcodePage = 1; 
        renderVirtualTable();
    });

    $(document).on('input', '#modalBarcodeSearch', function() {
        currentBarcodePage = 1;
        renderVirtualTable();
    });

    $(document).on('keydown', '#modalBarcodeSearch', function(event) {
        if (event.key === 'Enter') event.preventDefault();
    });

    $(document).on('keydown', function(event) {
        const isManualFilterShortcut = event.ctrlKey
            && event.shiftKey
            && (event.code === 'KeyK' || String(event.key).toLowerCase() === 'k');

        if (!isManualFilterShortcut || !$('#equipmentModal').hasClass('show')) return;

        event.preventDefault();
        event.stopPropagation();
        manualFilterEntryEnabled = !manualFilterEntryEnabled;
        renderVirtualTable();
    });

    $(document).on('change', '#modalParameterSearch, #modalApSearch', function() {
        currentBarcodePage = 1;
        renderVirtualTable();
    });

    $(document).on('click', '#btnClearModalFilters', function() {
        $('#modalParameterSearch').val('');
        $('#modalApSearch').val('');
        $('#modalBarcodeSearch').val('');
        activeModalStatusFilter = 'all';
        localStorage.setItem('tartimModalStatus', 'all');
        $('.btn-m-filter').removeClass('active text-dark').addClass('text-secondary');$('.btn-m-filter[data-show="all"]').removeClass('text-secondary').addClass('active text-dark');
        currentBarcodePage = 1;
        renderVirtualTable(); 
    });

    $(document).on('change', '#modalPageLength', function() {
        currentBarcodePerPage = parseInt($(this).val(), 10) || 10;
        localStorage.setItem('tartimModalPageLength', String(currentBarcodePerPage));
        currentBarcodePage = 1;
        renderVirtualTable();
    });

    $(document).on('click', '#modalPrevPage', function() {
        if (currentBarcodePage > 1) { currentBarcodePage--; renderVirtualTable(); }
    });

    $(document).on('click', '#modalNextPage', function() {
        currentBarcodePage++; renderVirtualTable();
    });

    // Sunucudan Toptan Veri Çekme Motoru
    function loadBarcodePage() {
        if (!currentEquipmentOfferId) return;
        if (barcodeRequest && barcodeRequest.readyState !== 4) barcodeRequest.abort();
        
        $('#equipmentTbody').html(`<tr><td colspan="11" class="text-center py-5 text-muted"><i class="fas fa-spinner fa-spin fa-2x mb-3 d-block"></i>Numuneler ve Parametreler Hazırlanıyor... Lütfen Bekleyiniz.</td></tr>`);
        $('#modalFilterResultInfo').text('');

        barcodeRequest = $.get(equipmentBarcodeUrl + '/' + currentEquipmentOfferId, {
            barcode: currentEquipmentBarcode, page: 1, per_page: 1000, status: 'all'
        }).done(parseServerResponse).fail(function(xhr, status) {
            if (status === 'abort') return;
            $('#equipmentTbody').html(`<tr><td colspan="11" class="text-center py-5 text-danger fw-bold">Kayıtlar yüklenirken sunucu hatası oluştu.</td></tr>`);
        });
    }

    function parseServerResponse(res) {
        window.tartimData = []; // Hafızayı sıfırla
        let defaultDate = "{{ date('Y-m-d') }}";

        if (!res || res.status !== 'success') {
            renderVirtualTable(); return;
        }

        $('#modalOfferNo').text(res.offer_no || '');
        let samplesArray = res.samples || [];
        let uniqueParams = new Set();
        let uniqueApTags = new Set();
        let globalIndex = 0;

        samplesArray.forEach(sample => {
            let workOrdersArray = sample.work_orders || sample.workOrders || [];
            if (workOrdersArray.length === 0 && sample.analysis_summary) {
                workOrdersArray = [{ param_name: sample.analysis_summary || 'Parametre', param_id: 0, method_id: '', method_name: '', result_value: '{}' }];
            }
            
            workOrdersArray.forEach(wo => {
                let paramName = wo.param_name || (wo.parameter ? wo.parameter.name : '') || sample.analysis_summary || '';
                if (!paramName || paramName === 'Parametre #') return; 
                uniqueParams.add(paramName.trim());

                let methodName = wo.method_name || (wo.method ? ((wo.method.code || '') + ' - ' + (wo.method.name || '')).replace(/^\s*-\s*|\s*-\s*$/g, '').trim() : '') || '';
                let apTags = extractApTagsFromText(paramName + ' ' + methodName);
                apTags.forEach(t => uniqueApTags.add(t));

                let pNameLower = paramName.toLowerCase();
                let isEpa40 = pNameLower.includes('epa 40') || pNameLower.includes('epa-40');
                
                let origVal = wo.result_value || (wo.result ? wo.result.result_value : null) || '{}';
                let parsedOrig = {}; let isArray = false;
                try { 
                    parsedOrig = JSON.parse(origVal); 
                    isArray = Array.isArray(parsedOrig) && parsedOrig.length > 0;
                } catch(e) {}
                let parsed = isArray ? (parsedOrig[0].data || {}) : (parsedOrig || {});
                recalculateStoredAverages(parsed, !isEpa40);
                
                // Eksik tarihleri otomatik tamamla
                parsed.tarih_ilk = parsed.tarih_ilk || parsed.tartim_tarihi || defaultDate;
                parsed.tarih_son = parsed.tarih_son || parsed.tartim_tarihi || defaultDate;
                if (!isEpa40) {
                    parsed.tarih_kapsul = parsed.tarih_kapsul || parsed.tartim_tarihi || defaultDate;
                    parsed.tarih_kapsul_son = parsed.tarih_kapsul_son || parsed.tartim_tarihi || defaultDate;
                }

                let isFilled = hasFieldEquipmentMeasurements(parsed);
                
                window.tartimData.push({
                    _idx: globalIndex++,
                    sampleId: sample.sample_id || sample.id,
                    paramId: wo.param_id || wo.parameter_id || wo.scope_parameter_id || (wo.parameter ? wo.parameter.id : '') || '',
                    workOrderId: wo.wo_id || wo.id || '',
                    methodId: wo.method_id || wo.analysis_method_id || wo.method_used || (wo.method ? wo.method.id : '') || '',
                    methodName: methodName,
                    apTags: apTags,
                    barcode: sample.barcode,
                    paramName: paramName.trim(),
                    isEpa40: isEpa40,
                    origParsed: parsedOrig,
                    isArray: isArray,
                    parsed: parsed,
                    statusClass: isFilled ? 'status-filled' : 'status-waiting'
                });
            });
        });

        // Parametre Dropdown'ı Güncelle
        const $parameterSelect = $('#modalParameterSearch');
        const currentSelectedParam = $parameterSelect.val();
        $parameterSelect.empty().append('<option value="">Tüm parametreler</option>');
        Array.from(uniqueParams).sort().forEach(pName => {
            $parameterSelect.append($('<option>', { value: pName, text: pName }));
        });
        if (currentSelectedParam && uniqueParams.has(currentSelectedParam)) {
            $parameterSelect.val(currentSelectedParam);
        }

        // AP Filtresi Dropdown'ı Güncelle
        const $apSelect = $('#modalApSearch');
        const currentSelectedAp = $apSelect.val();
        $apSelect.empty().append('<option value="">Tüm AP (Emisyon) parametreleri</option>');
        Array.from(uniqueApTags).sort().forEach(tag => {
            $apSelect.append($('<option>', { value: tag, text: tag }));
        });
        if (currentSelectedAp && uniqueApTags.has(currentSelectedAp)) {
            $apSelect.val(currentSelectedAp);
        }

        currentBarcodePage = 1;
        renderVirtualTable();
    }

    function resetEquipmentModal() {
        window.tartimData = [];
        $('#modalParameterSearch').empty().append('<option value="">Tüm parametreler</option>');
        $('#modalApSearch').empty().append('<option value="">Tüm AP (Emisyon) parametreleri</option>');
        $('#modalBarcodeSearch').val('');
        $('#modalPageLength').val(String(currentBarcodePerPage));
        $('#modalPageInfo').text('0 / 0');
        $('#modalPrevPage, #modalNextPage').prop('disabled', true);
        currentBarcodePage = 1;
        $('#modalOfferNo').text('');
        manualFilterEntryEnabled = false;
        activeModalStatusFilter = 'all';
        localStorage.setItem('tartimModalStatus', 'all');
        $('.btn-m-filter').removeClass('active text-dark').addClass('text-secondary');$('.btn-m-filter[data-show="all"]').removeClass('text-secondary').addClass('active text-dark');
        $('#equipmentTbody').html('');
        $('#modalFilterResultInfo').text('');
    }

    function openEquipmentModal(offerId, barcode = '') {
        currentEquipmentOfferId = offerId;
        currentEquipmentBarcode = barcode || '';
        $('#currentOfferId').val(currentEquipmentOfferId);
        resetEquipmentModal();
        if (currentEquipmentBarcode) $('#modalBarcodeSearch').val(currentEquipmentBarcode);
        $('#equipmentModal').modal('show');
        setTimeout(() => { loadBarcodePage(); }, 250);
    }

    $(document).on('click', '.btn-prepare', function() {
        openEquipmentModal($(this).data('id'));
    });

    $(document).on('click', '.btn-quick-entry', function() {
        openEquipmentModal($(this).data('offer-id'), $(this).data('barcode'));
    });

    // =========================================================================
    // REAKTİF VERİ GÜNCELLEME (DOM'a YAZMA, JS NESNESİNE YAZ)
    // =========================================================================
    // Tarih/personel/filtre numarası tek başına tartım sonucu değildir.
    function hasFieldEquipmentMeasurements(value) {
        const data = value && Array.isArray(value) && value[0] && value[0].data
            ? value[0].data
            : (value && value.data && typeof value.data === 'object' ? value.data : value);
        if (!data || typeof data !== 'object') return false;

        const measurementKeys = [
            't1_ilk', 't2_ilk', 't3_ilk', 'ortalama_ilk', 'filtre_ilk',
            't1_son', 't2_son', 't3_son', 'ortalama_son', 'filtre_son',
            't1_kapsul', 't2_kapsul', 't3_kapsul', 'ortalama_kapsul', 'yikama_ilk',
            't1_kapsul_son', 't2_kapsul_son', 't3_kapsul_son', 'ortalama_kapsul_son', 'yikama_son'
        ];
        return measurementKeys.some(key => data[key] !== undefined && data[key] !== null && String(data[key]).trim() !== '');
    }

    function normalizeDecimalInput(value) {
        const raw = String(value ?? '').trim();
        if (raw === '') return { valid: true, value: '' };
        if ((raw.includes('.') && raw.includes(',')) || (raw.match(/[.,]/g) || []).length > 1) {
            return { valid: false, value: raw };
        }

        const normalized = raw.replace(',', '.');
        if (!/^(?:\d+(?:\.\d*)?|\.\d+|\.)$/.test(normalized)) {
            return { valid: false, value: raw };
        }
        return { valid: true, value: normalized };
    }

    function parseSafeFloat(value) {
        const normalized = normalizeDecimalInput(value);
        if (!normalized.valid || normalized.value === '' || normalized.value === '.') return null;
        const parsed = Number(normalized.value);
        return Number.isFinite(parsed) ? parsed : null;
    }

    function recalculateStoredAverages(data, includeCapsule) {
        const averageKeys = {
            ilk: 'filtre_ilk',
            son: 'filtre_son',
            kapsul: 'yikama_ilk',
            kapsul_son: 'yikama_son'
        };
        const prefixes = includeCapsule ? ['ilk', 'son', 'kapsul', 'kapsul_son'] : ['ilk', 'son'];

        prefixes.forEach(prefix => {
            const values = [`t1_${prefix}`, `t2_${prefix}`, `t3_${prefix}`]
                .map(key => data[key])
                .filter(value => value !== undefined && value !== null && String(value).trim() !== '');
            if (values.length === 0) return;

            const parsedValues = values.map(parseSafeFloat);
            if (parsedValues.some(value => value === null)) return;
            data[averageKeys[prefix]] = (parsedValues.reduce((sum, value) => sum + value, 0) / parsedValues.length).toFixed(5);
        });
    }

    $(document).on('input change', '.state-input', function() {
        let idx = $(this).data('idx');
        let key = $(this).data('key');
        let val = String($(this).val() ?? '');
        let item = window.tartimData[idx];
        if (!item || !item.parsed) return;

        if ($(this).hasClass('calc-input')) {
            const normalized = normalizeDecimalInput(val);
            if (!normalized.valid) {
                $(this).addClass('is-invalid').attr('aria-invalid', 'true')
                    .attr('title', 'Tartım değerinde yalnızca bir ondalık ayırıcı kullanın.');
                item.parsed[key] = val;

                const avgKeyByPrefix = {
                    ilk: 'filtre_ilk',
                    son: 'filtre_son',
                    kapsul: 'yikama_ilk',
                    kapsul_son: 'yikama_son'
                };
                const avgKey = avgKeyByPrefix[$(this).data('prefix')];
                if (avgKey) {
                    item.parsed[avgKey] = '';
                    $(`.avg-input[data-idx="${idx}"][data-key="${avgKey}"]`).val('');
                }
                item.statusClass = hasFieldEquipmentMeasurements(item.parsed) ? 'status-filled' : 'status-waiting';
                return;
            }

            val = normalized.value;
            $(this).val(val).removeClass('is-invalid').removeAttr('aria-invalid title');
        } else if (val.includes(',')) {
            val = val.replace(',', '.');
            $(this).val(val);
        }

        if (
            key === 'filtre_no'
            && String(item.parsed.filtre_no || '').trim() !== String(val || '').trim()
        ) {
            // Filtre no elle değiştiyse daha önce seçilen stok ID'si artık güvenilir değil.
            item.parsed.filter_stock_id = '';
            item.parsed.manual_filter_entry = false;
        }
        item.parsed[key] = val; // Hafızayı anında güncelle (Sayfa değişse de silinmez)

        // Eğer ortalama gerektiren bir değerse hemen hesapla
        if ($(this).hasClass('calc-input')) {
            const prefix = $(this).data('prefix');
            const avgKeyByPrefix = {
                ilk: 'filtre_ilk',
                son: 'filtre_son',
                kapsul: 'yikama_ilk',
                kapsul_son: 'yikama_son'
            };
            const avgKey = avgKeyByPrefix[prefix];
            const measurementKeys = [`t1_${prefix}`, `t2_${prefix}`, `t3_${prefix}`];
            let count = 0;
            let sum = 0;
            let invalidKey = null;

            measurementKeys.forEach(measurementKey => {
                const rawValue = item.parsed[measurementKey];
                if (rawValue === undefined || rawValue === null || String(rawValue).trim() === '') return;

                const parsedValue = parseSafeFloat(rawValue);
                if (parsedValue === null) {
                    invalidKey = measurementKey;
                    return;
                }
                sum += parsedValue;
                count++;
            });

            if (invalidKey) {
                $(`.calc-input[data-idx="${idx}"][data-key="${invalidKey}"]`)
                    .addClass('is-invalid').attr('aria-invalid', 'true')
                    .attr('title', 'Geçerli bir tartım değeri girin; birden fazla ondalık ayırıcı kullanılamaz.');
                item.parsed[avgKey] = '';
                $(`.avg-input[data-idx="${idx}"][data-key="${avgKey}"]`).val('');
            } else {
                const avgStr = count > 0 ? (sum / count).toFixed(5) : '';
                item.parsed[avgKey] = avgStr;
                $(`.avg-input[data-idx="${idx}"][data-key="${avgKey}"]`).val(avgStr);
            }
        }

        // Durumu yeniden değerlendir
        let isFilled = hasFieldEquipmentMeasurements(item.parsed);
        item.statusClass = isFilled ? 'status-filled' : 'status-waiting';
    });

    $(document).on('input change', '.manual-filter-no', function() {
        const idx = $(this).data('idx');
        const item = window.tartimData[idx];
        if (!item) return;

        const value = String($(this).val() || '').trim();
        item.parsed.filtre_no = value;
        item.parsed.filter_stock_id = '';
        item.parsed.manual_filter_entry = value !== '';
        $(`.state-input[data-idx="${idx}"][data-key="filtre_no"]`).val(value);
    });

    // =========================================================================
    // POP-UP STOK SEÇİMİ VE KAYIT
    // =========================================================================
    let activeTargetIdx = null;
    let filterSearchWindow = null;

    $(document).on('click', '.btn-search-filter', function() {
        activeTargetIdx = $(this).data('idx');
        let item = window.tartimData[activeTargetIdx];
        
        let url = "{{ url('admin/sample-preparations/filtre-stok/arama-penceresi') }}"
            + '?method_id=' + encodeURIComponent(item.methodId)
            + '&method_name=' + encodeURIComponent(item.methodName);
            
        let features = 'popup=yes,width=980,height=720,resizable=yes,scrollbars=yes,menubar=no,toolbar=no,location=no';
        
        if (filterSearchWindow && !filterSearchWindow.closed) {
            filterSearchWindow.location.href = url; filterSearchWindow.focus();
        } else {
            filterSearchWindow = window.open(url, 'filterSearchWindow', features);
            if (!filterSearchWindow) { showMsg('error', 'Açılır pencere engellendi.'); return; }
            filterSearchWindow.focus();
        }
    });

    window.receiveSelectedStock = function(f) {
        if (activeTargetIdx === null || !f) return;
        let item = window.tartimData[activeTargetIdx];
        let p = item.parsed;

        p.filter_stock_id = f.id || '';
        p.manual_filter_entry = false;
        
        p.filtre_no = f.filter_no || '';
        p.nem_ilk = f.nem_ilk || '';
        p.sicaklik_ilk = f.sicaklik_ilk || '';
        p.t1_ilk = f.t1_ilk || '';
        p.t2_ilk = f.t2_ilk || '';
        p.t3_ilk = f.t3_ilk || '';
        p.filtre_ilk = f.ortalama_ilk || '';
        p.tarih_ilk = f.tartim_tarihi || '';
        
        if (!item.isEpa40) {
            p.nem_kapsul = f.nem_kapsul || '';
            p.sicaklik_kapsul = f.sicaklik_kapsul || '';
            p.t1_kapsul = f.t1_kapsul || '';
            p.t2_kapsul = f.t2_kapsul || '';
            p.t3_kapsul = f.t3_kapsul || '';
            p.yikama_ilk = f.ortalama_kapsul || '';
            p.tarih_kapsul = f.tartim_tarihi || '';
        }

        recalculateStoredAverages(p, !item.isEpa40);
        
        item.statusClass = 'status-filled';
        renderVirtualTable(); // Tabloyu anında tazele
        
        if (filterSearchWindow && !filterSearchWindow.closed) filterSearchWindow.close();
        showMsg('success', `<b>${f.filter_no || ''}</b> stok değerleri satıra aktarıldı!`);
    };

    $('#btnSaveEquipment').click(function() {
        const decimalMeasurementKeys = [
            't1_ilk', 't2_ilk', 't3_ilk',
            't1_son', 't2_son', 't3_son',
            't1_kapsul', 't2_kapsul', 't3_kapsul',
            't1_kapsul_son', 't2_kapsul_son', 't3_kapsul_son'
        ];
        const invalidMeasurements = [];

        (window.tartimData || []).forEach((item, idx) => {
            const p = item && item.parsed ? item.parsed : {};
            let pId = item.paramId || '';
            if (pId === '0' || !pId) pId = item.workOrderId ? 'wo:' + item.workOrderId : '';
            if (!pId || !hasFieldEquipmentMeasurements(p)) return;

            decimalMeasurementKeys.forEach(key => {
                const raw = p[key];
                if (raw === undefined || raw === null || String(raw).trim() === '') return;
                if (parseSafeFloat(raw) === null) invalidMeasurements.push({ idx, key });
            });
        });

        if (invalidMeasurements.length > 0) {
            invalidMeasurements.forEach(({ idx, key }) => {
                $(`.calc-input[data-idx="${idx}"][data-key="${key}"]`)
                    .addClass('is-invalid').attr('aria-invalid', 'true')
                    .attr('title', 'Birden fazla ondalık ayırıcı var; tartım değerini düzeltin.');
            });
            const first = invalidMeasurements[0];
            const $firstInvalid = $(`.calc-input[data-idx="${first.idx}"][data-key="${first.key}"]`);
            if ($firstInvalid.length) $firstInvalid.trigger('focus');
            showMsg('error', 'Bazı tartım alanlarında birden fazla nokta/virgül veya geçersiz karakter var. Kırmızı alanları düzeltmeden kayıt yapılamaz.');
            return;
        }

        let btn = $(this); let origHtml = btn.html();
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Kaydediliyor...');

        let globalYapan = $('#globalTartimiYapan').val();
        let results = {};

        // DOM'da dolaşmaya gerek yok, hafızadaki Array'i sunucuya gönderiyoruz.
        window.tartimData.forEach(item => {
            let pId = item.paramId || '';
            if (pId === '0' || !pId) pId = item.workOrderId ? 'wo:' + item.workOrderId : '';
            if (!pId) return;

            let sId = item.sampleId;
            let p = item.parsed;

            // Otomatik tarih/personel veya yalnızca filtre ataması ölçüm sayılmaz.
            if (!hasFieldEquipmentMeasurements(p)) return;

            p.tartimi_yapan = globalYapan;

            let f_ilk = parseFloat(p.filtre_ilk) || 0;
            let f_son = parseFloat(p.filtre_son) || 0;
            let f_fark = (f_son - f_ilk) * 1000;
            p.filtre_fark = (f_fark > 0 && f_son > 0) ? f_fark.toFixed(4) : '';

            let y_ilk = parseFloat(p.yikama_ilk) || 0;
            let y_son = parseFloat(p.yikama_son) || 0;
            let y_fark = (y_son - y_ilk) * 1000;
            p.yikama_fark = (y_fark > 0 && y_son > 0) ? y_fark.toFixed(4) : '';

            let total = parseFloat(p.filtre_fark || 0) + parseFloat(p.yikama_fark || 0);
            p.konsantrasyon = (total > 0) ? total.toFixed(4) : '';

            let finalJsonStr = item.isArray ? (item.origParsed[0].data = p, JSON.stringify(item.origParsed)) : JSON.stringify(p);
            if(!results[sId]) results[sId] = {};
            results[sId][pId] = finalJsonStr;
        });

        const entries = [];
        Object.keys(results).forEach(sampleId => {
            Object.keys(results[sampleId] || {}).forEach(paramId => {
                entries.push({ sampleId, paramId, value: results[sampleId][paramId] });
            });
        });
        if (entries.length === 0) {
            btn.prop('disabled', false).html(origHtml); showMsg('warning', 'Kaydedilecek gerçek tartım değeri bulunamadı. Ölçüm alanlarını doldurun.'); return;
        }

        // Büyük tekliflerde POST gövdesinin PHP/web sunucusu sınırlarına takılmasını önle.
        const chunkSize = 25;
        let savedCount = 0;
        let stockWarnings = [];
        (async function saveInChunks() {
            for (let start = 0; start < entries.length; start += chunkSize) {
                const chunk = entries.slice(start, start + chunkSize);
                const chunkResults = {};
                chunk.forEach(entry => {
                    if (!chunkResults[entry.sampleId]) chunkResults[entry.sampleId] = {};
                    chunkResults[entry.sampleId][entry.paramId] = entry.value;
                });

                btn.html(`<i class="fas fa-spinner fa-spin"></i> Kaydediliyor ${Math.min(start + chunk.length, entries.length)}/${entries.length}...`);
                try {
                    const res = await $.ajax({
                        url: "/admin/sample-preparations/saha-ekipman-hazirlik/kaydet",
                        type: "POST",
                        data: { _token: "{{ csrf_token() }}", results: chunkResults }
                    });
                    if (!res || res.status !== 'success') throw new Error(res?.message || 'Sunucu kayıt onayı vermedi.');
                    const chunkSaved = Number(res.saved_count) || 0;
                    savedCount += chunkSaved;
                    if (Array.isArray(res.stock_warnings)) {
                        stockWarnings.push(...res.stock_warnings);
                    }
                    if (chunkSaved !== chunk.length) {
                        throw new Error(`${chunkSaved}/${chunk.length} kayıt sunucu tarafından eşleştirildi.`);
                    }
                } catch (xhr) {
                    const detail = xhr?.responseJSON?.message || xhr?.message || 'Sunucu isteği başarısız oldu.';
                    showMsg('error', `${savedCount}/${entries.length} parametre kaydedildi. Kalan kayıtlar için tekrar Kaydet’e basın. Hata: ${detail}`);
                    $('#modalFilterResultInfo').text(`${savedCount}/${entries.length} kayıt tamamlandı; kalanlar bekliyor.`);
                    btn.prop('disabled', false).html(origHtml);
                    return;
                }
            }

            stockWarnings = [...new Set(stockWarnings)];
            if (stockWarnings.length > 0) {
                showMsg(
                    'warning',
                    `${savedCount} tartım kaydedildi; stok durumu eşleşmeyen kayıtlar: ${stockWarnings.join(', ')}`
                );
                $('#modalFilterResultInfo').text('Tartımlar kaydedildi; stok eşleşme uyarıları var.');
            } else {
                showMsg('success', `${savedCount} tartım parametresi kaydedildi.`);
                $('#modalFilterResultInfo').text('Kayıt tamamlandı. Listeniz güncelleniyor...');
            }
            btn.prop('disabled', false).html(origHtml);
            if ($('#equipmentTable').length) {
                loadBarcodePage();
            } else {
                setTimeout(() => window.location.reload(), 1200);
            }
        })();
    });

    $(document).on('click', '.btn-print', function() {
        let offerId = $(this).data('id'); let printBtn =$(this); let origHtml = printBtn.html();
        printBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');

        function formatD(dateStr) {
            if(!dateStr) return ''; let p = dateStr.split('-');
            if(p.length === 3) return `${p[2]}.${p[1]}.${p[0]}`; return dateStr;
        }

        $.get("{{ url('admin/sample-preparations/saha-ekipman-hazirlik/detay') }}/" + offerId, function(res) {
            if(res.status === 'success') {
                let rowsHtml02 = ''; let rowsHtml37 = ''; let samplesArray = res.samples || [];
                
                samplesArray.forEach(sample => {
                    let workOrdersArray = sample.work_orders || sample.workOrders || [];
                    workOrdersArray.forEach(wo => {
                        let paramName = wo.param_name || (wo.parameter ? wo.parameter.name : '');
                        if(!paramName) return;

                        let p = {}; let origVal = wo.result_value || '{}';
                        try { 
                            let temp = JSON.parse(origVal); p = (Array.isArray(temp) && temp.length > 0) ? (temp[0].data || {}) : (temp || {});
                        } catch(e) {}
                        
                        let t_ilk = formatD(p.tarih_ilk || p.tartim_tarihi);
                        let t_son = formatD(p.tarih_son || p.tartim_tarihi);
                        let t_ki  = formatD(p.tarih_kapsul || p.tartim_tarihi);
                        let t_ks  = formatD(p.tarih_kapsul_son || p.tartim_tarihi);
                        let ypn = p.tartimi_yapan || '';
                        let isEpa40 = paramName.toUpperCase().includes('EPA 40') || paramName.toUpperCase().includes('EPA-40');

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

    $('#btn-tour').click(function() {
        introJs().setOptions({
            nextLabel: 'İleri &rarr;',
            prevLabel: '&larr; Geri',
            doneLabel: 'Anladım',
            showStepNumbers: true,
            steps: [
                { title: "Saha Ekipman Hazırlık", intro: "Bu ekranda, sahadan gelen numunelere ait filtre tartım işlemlerini yönetebilirsiniz." },
                { element: document.querySelector('.btn-prepare') || document.querySelector('#equipmentTable'), title: "Filtre Ata & Tartım", intro: "Bu butona tıklayarak ilgili teklife ait numunelerin tartımlarını girebilirsiniz." }
            ]
        }).start();
    });
});
</script>
@endpush
