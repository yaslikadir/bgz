@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    // Toastr Çökerse Alert İle Uyarı Veren Kurtarıcı Fonksiyon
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

    $(document).on('click', '.btn-m-filter', function() {
        $('.btn-m-filter').removeClass('active text-dark').addClass('text-secondary');
        $(this).removeClass('text-secondary').addClass('active');
        if($(this).data('show') === 'waiting' || $(this).data('show') === 'all') {
            $(this).addClass('text-dark');
        }

        let show = $(this).data('show');
        if(show === 'all') {
            $('#equipmentTbody tr').show();
        } else if(show === 'waiting') {
            $('#equipmentTbody tr.status-filled').hide();
            $('#equipmentTbody tr.status-waiting').show();
        } else if(show === 'filled') {
            $('#equipmentTbody tr.status-waiting').hide();
            $('#equipmentTbody tr.status-filled').show();
        }
    });

    function parseSafeFloat(val) {
        if (!val) return 0;
        let str = String(val).replace(',', '.'); 
        let parsed = parseFloat(str);
        return isNaN(parsed) ? 0 : parsed;
    }

    $(document).on('input', '.tartim-input', function() {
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
        row.find('.readonly-avg').val(avg > 0 ? parseFloat(avg.toFixed(10)) : '');
    });

    $(document).on('click', '.btn-prepare', function() {
        let offerId = $(this).data('id');
        $('#currentOfferId').val(offerId);
        $('#equipmentTbody').html('<tr><td colspan="11" class="text-center py-4"><i class="fas fa-spinner fa-spin fa-2x"></i></td></tr>');
        
        $('.btn-m-filter').removeClass('active text-dark').addClass('text-secondary');
        $('.btn-m-filter[data-show="all"]').removeClass('text-secondary').addClass('active text-dark');

        $('#equipmentModal').modal('show');

        $.get("{{ url('admin/sample-preparations/saha-ekipman-hazirlik/detay') }}/" + offerId, function(res) {
            if(res.status === 'success') {
                $('#modalOfferNo').text(res.offer_no);
                let html = '';
                let defaultDate = "{{ date('Y-m-d') }}"; 
                
                res.samples.forEach(sample => {
                    sample.work_orders.forEach(wo => {
                        let parsed = {};
                        let origVal = wo.result_value || '{}';
                        
                        try { 
                            let temp = JSON.parse(origVal); 
                            if (Array.isArray(temp) && temp.length > 0) {
                                parsed = temp[0].data || {};
                            } else {
                                parsed = temp || {};
                            }
                        } catch(e) {}
                        
                        let isEpa40 = wo.param_name.toUpperCase().includes('EPA 40') || wo.param_name.toUpperCase().includes('EPA-40');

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

                        html += `
                        <tr class="eq-row-group border-top ${sClass} ${isEpa40 ? 'is-epa40' : ''}" data-sample="${sample.sample_id}" data-param="${wo.param_id}" style="border-top-width: 3px !important; border-top-color: #343a40 !important;">
                            <td rowspan="${isEpa40 ? 2 : 4}" class="fw-bold text-primary text-center">${sample.barcode}</td>
                            <td rowspan="${isEpa40 ? 2 : 4}" class="fw-bold text-dark text-center">${wo.param_name}</td>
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
                            <td><input type="number" step="any" class="form-control form-control-sm border-dark tartim-input i-t1 text-center px-1" value="${parsed.t1_ilk || ''}"></td>
                            <td><input type="number" step="any" class="form-control form-control-sm border-dark tartim-input i-t2 text-center px-1" value="${parsed.t2_ilk || ''}"></td>
                            <td><input type="number" step="any" class="form-control form-control-sm border-dark tartim-input i-t3 text-center px-1" value="${parsed.t3_ilk || ''}"></td>
                            <td><input type="text" class="form-control form-control-sm readonly-avg i-avg text-center bg-secondary bg-opacity-10 text-primary fw-bold" value="${t_ilk}" readonly tabindex="-1"></td>
                            <td><input type="date" class="form-control form-control-sm border-secondary i-tarih text-center p-1" value="${trh_ilk}"></td>
                        </tr>
                        <tr class="${sClass}">
                            <td class="fw-bold text-start text-dark ps-2">Son Tartım</td>
                            <td><input type="text" class="form-control form-control-sm border-info s-nem text-center px-1" value="${parsed.nem_son || ''}"></td>
                            <td><input type="text" class="form-control form-control-sm border-danger s-sic text-center px-1" value="${parsed.sicaklik_son || ''}"></td>
                            <td><input type="number" step="any" class="form-control form-control-sm border-dark tartim-input s-t1 text-center px-1" value="${parsed.t1_son || ''}"></td>
                            <td><input type="number" step="any" class="form-control form-control-sm border-dark tartim-input s-t2 text-center px-1" value="${parsed.t2_son || ''}"></td>
                            <td><input type="number" step="any" class="form-control form-control-sm border-dark tartim-input s-t3 text-center px-1" value="${parsed.t3_son || ''}"></td>
                            <td><input type="text" class="form-control form-control-sm readonly-avg s-avg text-center bg-secondary bg-opacity-10 text-success fw-bold" value="${t_son}" readonly tabindex="-1"></td>
                            <td><input type="date" class="form-control form-control-sm border-secondary s-tarih text-center p-1" value="${trh_son}"></td>
                        </tr>`;

                        if(!isEpa40) {
                            html += `
                            <tr class="kapsul-row ${sClass}">
                                <td class="fw-bold text-start text-dark ps-2 bg-light">Kapsül İlk Tartım</td>
                                <td><input type="text" class="form-control form-control-sm border-info ki-nem text-center px-1" value="${parsed.nem_kapsul || ''}"></td>
                                <td><input type="text" class="form-control form-control-sm border-danger ki-sic text-center px-1" value="${parsed.sicaklik_kapsul || ''}"></td>
                                <td><input type="number" step="any" class="form-control form-control-sm border-dark tartim-input ki-t1 text-center px-1" value="${parsed.t1_kapsul || ''}"></td>
                                <td><input type="number" step="any" class="form-control form-control-sm border-dark tartim-input ki-t2 text-center px-1" value="${parsed.t2_kapsul || ''}"></td>
                                <td><input type="number" step="any" class="form-control form-control-sm border-dark tartim-input ki-t3 text-center px-1" value="${parsed.t3_kapsul || ''}"></td>
                                <td><input type="text" class="form-control form-control-sm readonly-avg ki-avg text-center bg-secondary bg-opacity-10 text-primary fw-bold" value="${k_ilk}" readonly tabindex="-1"></td>
                                <td><input type="date" class="form-control form-control-sm border-secondary ki-tarih text-center p-1" value="${trh_ki}"></td>
                            </tr>
                            <tr class="${sClass}">
                                <td class="fw-bold text-start text-dark ps-2">Kapsül Son Tartım</td>
                                <td><input type="text" class="form-control form-control-sm border-info ks-nem text-center px-1" value="${parsed.nem_kapsul_son || ''}"></td>
                                <td><input type="text" class="form-control form-control-sm border-danger ks-sic text-center px-1" value="${parsed.sicaklik_kapsul_son || ''}"></td>
                                <td><input type="number" step="any" class="form-control form-control-sm border-dark tartim-input ks-t1 text-center px-1" value="${parsed.t1_kapsul_son || ''}"></td>
                                <td><input type="number" step="any" class="form-control form-control-sm border-dark tartim-input ks-t2 text-center px-1" value="${parsed.t2_kapsul_son || ''}"></td>
                                <td><input type="number" step="any" class="form-control form-control-sm border-dark tartim-input ks-t3 text-center px-1" value="${parsed.t3_kapsul_son || ''}"></td>
                                <td><input type="text" class="form-control form-control-sm readonly-avg ks-avg text-center bg-secondary bg-opacity-10 text-success fw-bold" value="${k_son}" readonly tabindex="-1"></td>
                                <td><input type="date" class="form-control form-control-sm border-secondary ks-tarih text-center p-1" value="${trh_ks}"></td>
                            </tr>`;
                        }
                    });
                });
                
                $('#equipmentTbody').html(html);
            }
        });
    });

    // JSON KAYIT MOTORU (Array Bozmayan, Ölümsüz Yapı)
    $('#btnSaveEquipment').click(function() {
        let btn = $(this);
        let origHtml = btn.html();
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Kaydediliyor...');

        let globalYapan = $('#globalTartimiYapan').val();
        let results = {};

        $('.eq-row-group').each(function() {
            let sId = $(this).data('sample');
            let pId = $(this).data('param');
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

            // ORİJİNAL ARRAY (DİZİ) YAPISINI GERİ TOPLUYORUZ Kİ SİSTEM BOZULMASIN!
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

        $.ajax({
            url: "{{ url('admin/sample-preparations/saha-ekipman-hazirlik/kaydet') }}",
            type: "POST",
            data: { _token: "{{ csrf_token() }}", results: results },
            success: function(res) {
                if(res.status === 'success') {
                    showMsg('success', res.message);
                    $('#equipmentModal').modal('hide');
                    setTimeout(() => location.reload(), 1000);
                } else { 
                    showMsg('error', res.message); 
                }
            },
            error: function(err) {
                showMsg('error', 'Kayıt sırasında hata oluştu. Lütfen bağlantınızı kontrol edin.');
            },
            complete: function() { btn.prop('disabled', false).html(origHtml); }
        });
    });

    // =========================================================================
    // İKİLİ PDF YAZDIRMA MOTORU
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
                let rowsHtml02 = ''; 
                let rowsHtml37 = ''; 
                
                res.samples.forEach(sample => {
                    sample.work_orders.forEach(wo => {
                        let p = {};
                        try { 
                            let temp = JSON.parse(wo.result_value);
                            if(Array.isArray(temp) && temp.length > 0) { p = temp[0].data || {}; } 
                            else { p = temp || {}; }
                        } catch(e) {}
                        
                        let t_ilk = formatD(p.tarih_ilk || p.tartim_tarihi);
                        let t_son = formatD(p.tarih_son || p.tartim_tarihi);
                        let t_ki  = formatD(p.tarih_kapsul || p.tartim_tarihi);
                        let t_ks  = formatD(p.tarih_kapsul_son || p.tartim_tarihi);
                        
                        let ypn = p.tartimi_yapan || '';
                        let isEpa40 = wo.param_name.toUpperCase().includes('EPA 40') || wo.param_name.toUpperCase().includes('EPA-40');

                        if (isEpa40) {
                            rowsHtml37 += `
                            <tr>
                                <td rowspan="2">${res.offer_no}</td>
                                <td rowspan="2"><b>${sample.barcode}</b></td>
                                <td rowspan="2">${p.filtre_no || ''}</td>
                                <td class="cins-cell">İlk Tartım</td>
                                <td>${p.nem_ilk || ''}</td><td>${p.sicaklik_ilk || ''}</td><td></td>
                                <td rowspan="2" class="check">${wo.param_name}</td>
                                <td>${p.t1_ilk || ''}</td><td>${p.t2_ilk || ''}</td><td>${p.t3_ilk || ''}</td>
                                <td><b>${p.filtre_ilk || ''}</b></td>
                                <td>${p.filtre_ilk ? t_ilk : ''}</td><td>${p.filtre_ilk ? ypn : ''}</td>
                            </tr>
                            <tr>
                                <td class="cins-cell">Son Tartım</td>
                                <td>${p.nem_son || ''}</td><td>${p.sicaklik_son || ''}</td><td></td>
                                <td>${p.t1_son || ''}</td><td>${p.t2_son || ''}</td><td>${p.t3_son || ''}</td>
                                <td><b>${p.filtre_son || ''}</b></td>
                                <td>${p.filtre_son ? t_son : ''}</td><td>${p.filtre_son ? ypn : ''}</td>
                            </tr>`;
                        } else {
                            rowsHtml02 += `
                            <tr>
                                <td rowspan="4">${res.offer_no}</td>
                                <td rowspan="4"><b>${sample.barcode}</b></td>
                                <td rowspan="4">${p.filtre_no || ''}</td>
                                <td class="cins-cell">İlk Tartım</td>
                                <td>${p.nem_ilk || ''}</td><td>${p.sicaklik_ilk || ''}</td>
                                <td rowspan="4">${wo.param_name}</td>
                                <td>${p.t1_ilk || ''}</td><td>${p.t2_ilk || ''}</td><td>${p.t3_ilk || ''}</td>
                                <td><b>${p.filtre_ilk || ''}</b></td>
                                <td>${p.filtre_ilk ? t_ilk : ''}</td><td>${p.filtre_ilk ? ypn : ''}</td>
                            </tr>
                            <tr>
                                <td class="cins-cell">Son Tartım</td>
                                <td>${p.nem_son || ''}</td><td>${p.sicaklik_son || ''}</td>
                                <td>${p.t1_son || ''}</td><td>${p.t2_son || ''}</td><td>${p.t3_son || ''}</td>
                                <td><b>${p.filtre_son || ''}</b></td>
                                <td>${p.filtre_son ? t_son : ''}</td><td>${p.filtre_son ? ypn : ''}</td>
                            </tr>
                            <tr>
                                <td class="cins-cell">Kapsül İlk Tartım</td>
                                <td>${p.nem_kapsul || ''}</td><td>${p.sicaklik_kapsul || ''}</td>
                                <td>${p.t1_kapsul || ''}</td><td>${p.t2_kapsul || ''}</td><td>${p.t3_kapsul || ''}</td>
                                <td><b>${p.yikama_ilk || ''}</b></td>
                                <td>${p.yikama_ilk ? t_ki : ''}</td><td>${p.yikama_ilk ? ypn : ''}</td>
                            </tr>
                            <tr>
                                <td class="cins-cell">Kapsül Son Tartım</td>
                                <td>${p.nem_kapsul_son || ''}</td><td>${p.sicaklik_kapsul_son || ''}</td>
                                <td>${p.t1_kapsul_son || ''}</td><td>${p.t2_kapsul_son || ''}</td><td>${p.t3_kapsul_son || ''}</td>
                                <td><b>${p.yikama_son || ''}</b></td>
                                <td>${p.yikama_son ? t_ks : ''}</td><td>${p.yikama_son ? ypn : ''}</td>
                            </tr>`;
                        }
                    });
                });

                let printHtml = `
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8" />
  <title>Emisyon Tartım Formları</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: Arial, Helvetica, sans-serif; background: #ffffff; color: #000000; padding: 16px; font-size: 11px; }
    .form-wrapper { max-width: 1100px; margin: 0 auto; border: 1px solid #000; margin-bottom: 30px; }
    .form-header { display: flex; align-items: stretch; border-bottom: 1px solid #000; }
    .form-header .logo-cell { width: 200px; display: flex; align-items: center; justify-content: center; padding: 8px; border-right: 1px solid #000; }
    .form-header .logo-cell img { max-width: 100%; max-height: 60px; object-fit: contain; }
    .form-header .title-cell { flex: 1; display: flex; align-items: center; justify-content: center; padding: 8px; }
    .form-header .title-cell h1 { font-size: 20px; font-weight: bold; letter-spacing: 4px; text-align: center; }
    .doc-info { display: flex; border-bottom: 1px solid #000; }
    .doc-info .item { flex: 1; padding: 4px 8px; border-right: 1px solid #000; font-size: 10px; text-align: center; }
    .doc-info .item:last-child { border-right: none; }
    table { width: 100%; border-collapse: collapse; table-layout: fixed; }
    th, td { border: 1px solid #000; padding: 4px 3px; text-align: center; vertical-align: middle; font-size: 10px; height: 26px; }
    thead th { font-weight: bold; background: #f2f2f2; }
    .cins-cell { text-align: left; padding-left: 6px; white-space: nowrap; font-weight: bold; }
    .sub-note { display: block; font-weight: normal; font-size: 9px; }
    
    @media print {
        @page { size: landscape; margin: 10mm; }
        body { margin: 0; -webkit-print-color-adjust: exact; padding: 0; }
        .form-wrapper { border: none; max-width: 100%; }
        th { background-color: #f2f2f2 !important; }
        .page-break { page-break-before: always; }
    }
  </style>
</head>
<body>`;

                if(rowsHtml02 !== '') {
                    printHtml += `
  <div class="form-wrapper">
    <div class="form-header">
      <div class="logo-cell"><img src="https://bogazici.kyslab.com.tr/set/logo_1779345872.png" /></div>
      <div class="title-cell"><h1>EMİSYON TARTIM FORMU</h1></div>
    </div>
    <div class="doc-info">
      <div class="item">Doküman No: F-13/02</div>
      <div class="item">Yayın Tarihi: 12.01.2017</div>
      <div class="item">Rev. No/Tarihi: 03/08.01.2026</div>
      <div class="item">Sayfa No: 1/1</div>
    </div>
    <table>
      <thead>
        <tr>
          <th rowspan="2" style="width:6%">Teklif No</th><th rowspan="2" style="width:10%">Barkod No</th><th rowspan="2" style="width:8%">Filtre Numarası</th><th rowspan="2" style="width:11%">Tartım Cinsi</th><th colspan="2" style="width:10%">Ortam Koşulları</th><th rowspan="2" style="width:10%">Metot</th><th rowspan="2" style="width:6%">1.Tartım (g)</th><th rowspan="2" style="width:6%">2.Tartım (g)</th><th rowspan="2" style="width:6%">3.Tartım (g)</th><th rowspan="2" style="width:6%">Ortalama (g)</th><th rowspan="2" style="width:8%">Tartım Tarihi</th><th rowspan="2" style="width:9%">Tartımı Yapan</th>
        </tr>
        <tr><th style="width:5%">Nem (RH)</th><th style="width:5%">Sıcaklık (&deg;C)</th></tr>
      </thead>
      <tbody>${rowsHtml02}</tbody>
    </table>
  </div>`;
                }

                if(rowsHtml02 !== '' && rowsHtml37 !== '') {
                    printHtml += `<div class="page-break"></div>`;
                }

                if(rowsHtml37 !== '') {
                    printHtml += `
  <div class="form-wrapper">
    <div class="form-header">
      <div class="logo-cell"><img src="https://bogazici.kyslab.com.tr/set/logo_1779345872.png" /></div>
      <div class="title-cell"><h1>İŞ HİJYENİ TARTIM FORMU</h1></div>
    </div>
    <div class="doc-info">
      <div class="item">Doküman No: F-13/37</div>
      <div class="item">Yayın Tarihi: 02.01.2019</div>
      <div class="item">Rev. No/Tarihi: 02/08.01.2026</div>
      <div class="item">Sayfa No: 1/1</div>
    </div>
    <table>
      <thead>
        <tr>
          <th rowspan="2" style="width:6%">Teklif No</th><th rowspan="2" style="width:6%">Barkod No</th><th rowspan="2" style="width:6%">Filtre Numarası</th><th rowspan="2" style="width:10%">Tartım Cinsi</th><th colspan="3" style="width:15%">Ortam Koşulları</th><th rowspan="2" style="width:6%">Metot</th><th rowspan="2" style="width:7%">1.Tartım (g)</th><th rowspan="2" style="width:7%">2.Tartım (g)</th><th rowspan="2" style="width:7%">3.Tartım (g)</th><th rowspan="2" style="width:7%">Ortalama (g)</th><th rowspan="2" style="width:8%">Tartım Tarihi</th><th rowspan="2" style="width:8%">Tartımı Yapan</th>
        </tr>
        <tr>
          <th style="width:5%">Nem (RH)<span class="sub-note">(50RH&plusmn;5)</span></th><th style="width:5%">Sıcaklık (&deg;C)<span class="sub-note">(20&deg;C&plusmn;2)</span></th><th style="width:5%">Uygunluk Değerlendirmesi</th>
        </tr>
      </thead>
      <tbody>${rowsHtml37}</tbody>
    </table>
  </div>`;
                }

                printHtml += `</body></html>`;

                let printWindow = window.open('', '_blank', 'width=1200,height=800');
                printWindow.document.write(printHtml);
                printWindow.document.close();
                printWindow.focus();
                
                setTimeout(() => { 
                    printWindow.print(); 
                    printBtn.prop('disabled', false).html(origHtml);
                }, 500);

            } else {
                showMsg('error', 'Yazdırma verisi çekilemedi.');
                printBtn.prop('disabled', false).html(origHtml);
            }
        });
    });

    // =========================================================================
    // STOKTAN FİLTRE ARAMA VE SEÇME MOTORU
    // =========================================================================
    let activeTargetBlock = null;

    $(document).on('click', '.btn-search-filter', function() {
        activeTargetBlock = $(this).closest('.eq-row-group');
        $('#filterSearchInput').val('');
        $('#filterSearchResults').html('<tr><td colspan="4" class="text-center text-muted py-3">Aramaya başlamak için yazın veya listeleyin...</td></tr>');
        $('#filterSearchModal').modal('show');
        loadAvailableFilters(''); 
    });

    function loadAvailableFilters(query) {
        $.get("{{ url('admin/sample-preparations/filtre-stok/get-available') }}?q=" + query, function(res) {
            let html = '';
            if(res.length === 0) {
                html = '<tr><td colspan="4" class="text-center text-danger fw-bold py-3">Stokta uygun filtre bulunamadı!</td></tr>';
            } else {
                res.forEach(f => {
                    html += `
                    <tr>
                        <td class="fw-bold text-dark">${f.filter_no}</td>
                        <td class="text-primary fw-bold">${f.ortalama_ilk || '-'}</td>
                        <td class="text-info fw-bold">${f.ortalama_kapsul || '-'}</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-dark fw-bold btn-select-stock" data-stock='${JSON.stringify(f)}'>Seç</button>
                        </td>
                    </tr>`;
                });
            }
            $('#filterSearchResults').html(html);
        });
    }

    $(document).on('keyup', '#filterSearchInput', function() {
        let q = $(this).val();
        loadAvailableFilters(q);
    });

    $(document).on('click', '.btn-select-stock', function() {
        let f = $(this).data('stock');
        if(!activeTargetBlock) return;

        // ARIA Uyarısını Temizleyen Güvenli Kapatma Metodu
        if(document.activeElement) document.activeElement.blur();

        activeTargetBlock.find('.f-no').val(f.filter_no);

        activeTargetBlock.find('.i-nem').val(f.nem_ilk || '');
        activeTargetBlock.find('.i-sic').val(f.sicaklik_ilk || '');
        activeTargetBlock.find('.i-t1').val(f.t1_ilk || '');
        activeTargetBlock.find('.i-t2').val(f.t2_ilk || '');
        activeTargetBlock.find('.i-t3').val(f.t3_ilk || '');
        activeTargetBlock.find('.i-avg').val(f.ortalama_ilk || '');
        activeTargetBlock.find('.i-tarih').val(f.tartim_tarihi || ''); 

        let isEpa40 = activeTargetBlock.hasClass('is-epa40');
        if(!isEpa40) {
            let row3 = activeTargetBlock.next().next(); 
            row3.find('.ki-nem').val(f.nem_kapsul || '');
            row3.find('.ki-sic').val(f.sicaklik_kapsul || '');
            row3.find('.ki-t1').val(f.t1_kapsul || '');
            row3.find('.ki-t2').val(f.t2_kapsul || '');
            row3.find('.ki-t3').val(f.t3_kapsul || '');
            row3.find('.ki-avg').val(f.ortalama_kapsul || '');
            row3.find('.ki-tarih').val(f.tartim_tarihi || ''); 
        }

        $('#filterSearchModal').modal('hide');
        showMsg('success', `<b>${f.filter_no}</b> değerleri başarıyla satırlara aktarıldı!`);
    });
});
</script>
@endpush