@extends('layouts.admin')
@section('title', 'Saha Ekipman Hazırlık (İlk Tartım)')

@push('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <style>
        .form-control-sm { font-size: 0.8rem; padding: 0.25rem 0.4rem; font-weight: bold; }
        .eq-row-group td { vertical-align: middle; }
    </style>
@endpush

@section('content')
<div class="container-fluid px-4 mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-balance-scale-left text-warning me-2"></i> Saha Ekipman Hazırlık (Toz / EPA İlk Tartım)</h1>
    </div>

    <div class="card shadow mb-4 border-top-warning">
        <div class="card-header py-3 bg-light">
            <h6 class="m-0 fw-bold text-primary"><i class="fas fa-list me-1"></i> Bekleyen Emisyon Numuneleri</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="equipmentTable" width="100%">
                    <thead class="table-dark">
                        <tr>
                            <th>Teklif No</th>
                            <th>Kayıt Tarihi</th>
                            <th class="text-center">İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($offers as $offer)
                        <tr>
                            <td class="fw-bold text-primary">{{ $offer->offer_no }}</td>
                            <td>{{ $offer->created_at->format('d.m.Y') }}</td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-warning text-dark fw-bold shadow-sm btn-prepare" data-id="{{ $offer->id }}">
                                    <i class="fas fa-edit me-1"></i> Filtre Ata & Tartım Gir
                                </button>
                                <button class="btn btn-sm btn-secondary fw-bold shadow-sm btn-print" data-id="{{ $offer->id }}" data-no="{{ $offer->offer_no }}">
                                    <i class="fas fa-print me-1"></i> F-13/02 Yazdır
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- SADELEŞTİRİLMİŞ EFSANE MODAL (TARİH VE KULLANICI EKLENTİLİ) --}}
<div class="modal fade" id="equipmentModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 90%;">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-warning py-3">
                <h5 class="modal-title fw-bold text-dark"><i class="fas fa-balance-scale me-2"></i> Tartım / Filtre Hazırlık - <span id="modalOfferNo"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body bg-light p-3">
                <div class="alert alert-info border-info py-2 small fw-bold mb-3">
                    <i class="fas fa-info-circle me-1"></i> Nem ve Sıcaklık verileri sahada F-13/02 formuna kalemle yazılacağı için buradan kaldırılmıştır.
                </div>

                {{-- TARİH VE PERSONEL ALANI --}}
                <div class="row mb-3 align-items-end px-1">
                    <div class="col-md-4">
                        <label class="fw-bold text-dark mb-1" style="font-size: 0.8rem;">Tartım Tarihi</label>
                        <div class="input-group input-group-sm shadow-sm">
                            <span class="input-group-text bg-warning text-dark border-warning"><i class="fas fa-calendar-alt"></i></span>
                            <input type="date" id="globalTartimTarihi" class="form-control border-warning fw-bold text-primary" value="{{ date('Y-m-d') }}">
                        </div>
                    </div>
                    <div class="col-md-8">
                        <label class="fw-bold text-dark mb-1" style="font-size: 0.8rem;">Tartımı Yapan</label>
                        <div class="input-group input-group-sm shadow-sm">
                            <span class="input-group-text bg-light text-muted border-secondary"><i class="fas fa-user-edit"></i></span>
                            <input type="text" id="globalTartimiYapan" class="form-control bg-white fw-bold text-dark border-secondary" value="{{ auth()->user()->name }} {{ auth()->user()->surname ?? '' }}" readonly>
                        </div>
                    </div>
                </div>
                
                <div class="table-responsive bg-white shadow-sm rounded p-2">
                    <table class="table table-bordered align-middle mb-0" style="font-size: 0.85rem;">
                        <thead class="table-dark text-center">
                            <tr>
                                <th width="15%">Barkod</th>
                                <th width="25%">Parametre</th>
                                <th width="15%">Filtre No</th>
                                <th width="20%">Cinsi</th>
                                <th width="25%">Net Tartım (g)</th>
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

@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    $('#equipmentTable').DataTable({
        "language": { "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/tr.json" },
        "order": [[ 1, "desc" ]] // Müşteri kolonu silindiği için index 1'e kaydırıldı
    });

    $(document).on('click', '.btn-prepare', function() {
        let offerId = $(this).data('id');
        $('#currentOfferId').val(offerId);
        $('#equipmentTbody').html('<tr><td colspan="5" class="text-center py-4"><i class="fas fa-spinner fa-spin fa-2x"></i></td></tr>');
        $('#equipmentModal').modal('show');

        $.get("{{ url('admin/sample-preparations/saha-ekipman-hazirlik/detay') }}/" + offerId, function(res) {
            if(res.status === 'success') {
                $('#modalOfferNo').text(res.offer_no);
                let html = '';
                let dbDate = "{{ date('Y-m-d') }}"; 
                
                res.samples.forEach(sample => {
                    sample.work_orders.forEach(wo => {
                        let parsed = {};
                        let origVal = wo.result_value || '{}';
                        try { parsed = JSON.parse(origVal); } catch(e) {}
                        
                        if(parsed.tartim_tarihi) dbDate = parsed.tartim_tarihi;

                        let t_ilk = parsed.filtre_ilk !== undefined ? parsed.filtre_ilk : '';
                        let t_son = parsed.filtre_son !== undefined ? parsed.filtre_son : '';
                        let k_ilk = parsed.yikama_ilk !== undefined ? parsed.yikama_ilk : '';
                        let k_son = parsed.yikama_son !== undefined ? parsed.yikama_son : '';

                        html += `
                        <tr class="eq-row-group border-top" data-sample="${sample.sample_id}" data-param="${wo.param_id}" style="border-top-width: 3px !important; border-top-color: #343a40 !important;">
                            <td rowspan="4" class="fw-bold text-primary text-center">${sample.barcode}</td>
                            <td rowspan="4" class="fw-bold text-dark text-center">${wo.param_name}</td>
                            <td rowspan="4" class="text-center">
                                <input type="hidden" class="original-json" value='${origVal.replace(/'/g, "&#39;")}'>
                                <input type="text" class="form-control form-control-sm border-warning f-no text-center" value="${parsed.filtre_no || ''}" placeholder="Filtre No">
                            </td>
                            
                            <td class="fw-bold text-start text-dark ps-2 bg-light">İlk Tartım</td>
                            <td><input type="number" step="any" class="form-control form-control-sm border-dark i-tartim text-center text-primary" value="${t_ilk}" placeholder="Değer (g)"></td>
                        </tr>
                        <tr>
                            <td class="fw-bold text-start text-dark ps-2">Son Tartım</td>
                            <td><input type="number" step="any" class="form-control form-control-sm border-dark s-tartim text-center text-success" value="${t_son}" placeholder="Değer (g)"></td>
                        </tr>
                        <tr>
                            <td class="fw-bold text-start text-dark ps-2 bg-light">Kapsül İlk Tartım</td>
                            <td><input type="number" step="any" class="form-control form-control-sm border-dark ki-tartim text-center text-primary" value="${k_ilk}" placeholder="Değer (g)"></td>
                        </tr>
                        <tr>
                            <td class="fw-bold text-start text-dark ps-2">Kapsül Son Tartım</td>
                            <td><input type="number" step="any" class="form-control form-control-sm border-dark ks-tartim text-center text-success" value="${k_son}" placeholder="Değer (g)"></td>
                        </tr>
                        `;
                    });
                });
                
                $('#globalTartimTarihi').val(dbDate);
                $('#equipmentTbody').html(html);
            }
        });
    });

    $('#btnSaveEquipment').click(function() {
        let btn = $(this);
        let origHtml = btn.html();
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Kaydediliyor...');

        let globalTarih = $('#globalTartimTarihi').val();
        let globalYapan = $('#globalTartimiYapan').val();
        let results = {};

        $('.eq-row-group').each(function() {
            let sId = $(this).data('sample');
            let pId = $(this).data('param');
            
            let row2 = $(this).next(); 
            let row3 = row2.next();
            let row4 = row3.next();
            
            let origStr = $(this).find('.original-json').val();
            let dataObj = {};
            try { dataObj = JSON.parse(origStr); } catch(e) {}
            
            // Genel Değerler
            dataObj.filtre_no = $(this).find('.f-no').val();
            dataObj.tartim_tarihi = globalTarih;
            dataObj.tartimi_yapan = globalYapan;
            
            // Net Tartımlar
            dataObj.filtre_ilk = $(this).find('.i-tartim').val();
            dataObj.filtre_son = row2.find('.s-tartim').val();
            dataObj.yikama_ilk = row3.find('.ki-tartim').val();
            dataObj.yikama_son = row4.find('.ks-tartim').val();

            // Otomatik Konsantrasyon (Analizci Formülü İçin)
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

            if(!results[sId]) results[sId] = {};
            results[sId][pId] = JSON.stringify(dataObj);
        });

        $.ajax({
            url: "{{ route('admin.sample-preparations.field-equipment.save') }}",
            type: "POST",
            data: { _token: "{{ csrf_token() }}", results: results },
            success: function(res) {
                if(res.status === 'success') {
                    toastr.success(res.message);
                    $('#equipmentModal').modal('hide');
                } else { toastr.error(res.message); }
            },
            complete: function() { btn.prop('disabled', false).html(origHtml); }
        });
    });

    // =========================================================================
    // F-13/02 YAZDIRMA (NEM/SICAKLIK BOŞ - KULLANICI/TARİH DOLU PDF HTML ŞABLONU)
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
                let rowsHtml = '';
                
                res.samples.forEach(sample => {
                    sample.work_orders.forEach(wo => {
                        let p = {};
                        try { if(wo.result_value) p = JSON.parse(wo.result_value); } catch(e) {}
                        
                        let trh = formatD(p.tartim_tarihi);
                        let ypn = p.tartimi_yapan || '';

                        rowsHtml += `
                        <tr>
                            <td rowspan="4" style="width:6%">${res.offer_no}</td>
                            <td rowspan="4" style="width:10%"><b>${sample.barcode}</b></td>
                            <td rowspan="4" style="width:8%">${p.filtre_no || ''}</td>
                            
                            <td class="cins-cell">İlk Tartım</td>
                            <td></td> <!-- Nem Boş (Kalemle) -->
                            <td></td> <!-- Sıcaklık Boş (Kalemle) -->
                            
                            <td rowspan="4" style="width:10%">${wo.param_name}</td>
                            
                            <td>${p.filtre_ilk || ''}</td>
                            <td></td>
                            <td></td>
                            <td><b>${p.filtre_ilk || ''}</b></td>
                            <td>${p.filtre_ilk ? trh : ''}</td>
                            <td>${p.filtre_ilk ? ypn : ''}</td>
                        </tr>
                        <tr>
                            <td class="cins-cell">Son Tartım</td>
                            <td></td><td></td>
                            <td>${p.filtre_son || ''}</td>
                            <td></td><td></td>
                            <td><b>${p.filtre_son || ''}</b></td>
                            <td>${p.filtre_son ? trh : ''}</td>
                            <td>${p.filtre_son ? ypn : ''}</td>
                        </tr>
                        <tr>
                            <td class="cins-cell">Kapsül İlk Tartım</td>
                            <td></td><td></td>
                            <td>${p.yikama_ilk || ''}</td>
                            <td></td><td></td>
                            <td><b>${p.yikama_ilk || ''}</b></td>
                            <td>${p.yikama_ilk ? trh : ''}</td>
                            <td>${p.yikama_ilk ? ypn : ''}</td>
                        </tr>
                        <tr>
                            <td class="cins-cell">Kapsül Son Tartım</td>
                            <td></td><td></td>
                            <td>${p.yikama_son || ''}</td>
                            <td></td><td></td>
                            <td><b>${p.yikama_son || ''}</b></td>
                            <td>${p.yikama_son ? trh : ''}</td>
                            <td>${p.yikama_son ? ypn : ''}</td>
                        </tr>
                        `;
                    });
                });

                let printWindow = window.open('', '_blank', 'width=1200,height=800');
                printWindow.document.write(`
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8" />
  <title>Emisyon Tartım Formu - F-13/02</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: Arial, Helvetica, sans-serif; background: #ffffff; color: #000000; padding: 16px; font-size: 11px; }
    .form-wrapper { max-width: 1100px; margin: 0 auto; border: 1px solid #000; }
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
    
    @media print {
        @page { size: landscape; margin: 10mm; }
        body { margin: 0; -webkit-print-color-adjust: exact; padding: 0; }
        .form-wrapper { border: none; max-width: 100%; }
        th { background-color: #f2f2f2 !important; }
    }
  </style>
</head>
<body>
  <div class="form-wrapper">
    <div class="form-header">
      <div class="logo-cell">
        <img src="https://bogazici.kyslab.com.tr/set/logo_1779345872.png" alt="Logo" crossorigin="anonymous" />
      </div>
      <div class="title-cell">
        <h1>EMİSYON TARTIM FORMU</h1>
      </div>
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
          <th rowspan="2" style="width:6%">Teklif No</th>
          <th rowspan="2" style="width:10%">Barkod No</th>
          <th rowspan="2" style="width:8%">Filtre Numarası</th>
          <th rowspan="2" style="width:11%">Tartım Cinsi</th>
          <th colspan="2" style="width:10%">Ortam Koşulları</th>
          <th rowspan="2" style="width:10%">Metod</th>
          <th rowspan="2" style="width:6%">1.Tartım (g)</th>
          <th rowspan="2" style="width:6%">2.Tartım (g)</th>
          <th rowspan="2" style="width:6%">3.Tartım (g)</th>
          <th rowspan="2" style="width:6%">Ortalama (g)</th>
          <th rowspan="2" style="width:8%">Tartım Tarihi</th>
          <th rowspan="2" style="width:9%">Tartımı Yapan</th>
        </tr>
        <tr>
          <th style="width:5%">Nem (RH)</th>
          <th style="width:5%">Sıcaklık (&deg;C)</th>
        </tr>
      </thead>
      <tbody>
        ${rowsHtml}
      </tbody>
    </table>
  </div>
</body>
</html>
                `);
                
                printWindow.document.close();
                printWindow.focus();
                
                setTimeout(() => { 
                    printWindow.print(); 
                    printBtn.prop('disabled', false).html(origHtml);
                }, 500);

            } else {
                toastr.error('Yazdırma verisi çekilemedi.');
                printBtn.prop('disabled', false).html(origHtml);
            }
        });
    });
});
</script>
@endpush