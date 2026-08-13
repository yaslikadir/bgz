@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script> 
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    
    $('#stockModal .method-select').select2({
        theme: 'bootstrap-5',
        dropdownParent: $('#stockModal'),
        placeholder: "Listeden Metot Arayın veya Seçiniz...",
        allowClear: true
    });

    $('#editStockModal .method-select').select2({
        theme: 'bootstrap-5',
        dropdownParent: $('#editStockModal'),
        placeholder: "Listeden Metot Arayın veya Seçiniz...",
        allowClear: true
    });

    $('#stockTable').DataTable({
        "language": { "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/tr.json" },
        "order": [[ 3, "desc" ], [0, "desc"]]
    });

    // Otomatik Ortalama Hesaplama
    function parseSafeFloat(val) {
        if (!val) return 0;
        let str = String(val).replace(',', '.'); 
        let parsed = parseFloat(str);
        return isNaN(parsed) ? 0 : parsed;
    }

    $(document).on('input', '.t-ilk', function() {
        // Zeka 1: NumLock'tan basılan virgülü anında noktaya çevir ki math bozulmasın
        let val = $(this).val();
        if(val.includes(',')) { $(this).val(val.replace(',', '.')); }

        let form = $(this).closest('form');
        let t1 = parseSafeFloat(form.find('input[name="t1_ilk"]').val());
        let t2 = parseSafeFloat(form.find('input[name="t2_ilk"]').val());
        let t3 = parseSafeFloat(form.find('input[name="t3_ilk"]').val());
        
        let count = 0; let sum = 0;
        if(form.find('input[name="t1_ilk"]').val() !== '') { sum += t1; count++; }
        if(form.find('input[name="t2_ilk"]').val() !== '') { sum += t2; count++; }
        if(form.find('input[name="t3_ilk"]').val() !== '') { sum += t3; count++; }

        let avg = count > 0 ? (sum / count) : 0;
        // Zeka 2: Ortalamayı tam 5 haneye (0.00000) sabitle
        form.find('input[name="ortalama_ilk"]').val(avg > 0 ? parseFloat(avg.toFixed(5)) : '');
    });

    $(document).on('input', '.t-kapsul', function() {
        // NumLock Virgül Koruması
        let val = $(this).val();
        if(val.includes(',')) { $(this).val(val.replace(',', '.')); }

        let form = $(this).closest('form');
        let t1 = parseSafeFloat(form.find('input[name="t1_kapsul"]').val());
        let t2 = parseSafeFloat(form.find('input[name="t2_kapsul"]').val());
        let t3 = parseSafeFloat(form.find('input[name="t3_kapsul"]').val());
        
        let count = 0; let sum = 0;
        if(form.find('input[name="t1_kapsul"]').val() !== '') { sum += t1; count++; }
        if(form.find('input[name="t2_kapsul"]').val() !== '') { sum += t2; count++; }
        if(form.find('input[name="t3_kapsul"]').val() !== '') { sum += t3; count++; }

        let avg = count > 0 ? (sum / count) : 0;
        // 5 Hane Sabitlemesi
        form.find('input[name="ortalama_kapsul"]').val(avg > 0 ? parseFloat(avg.toFixed(5)) : '');
    });

    // AJAX - YENİ KAYIT
    $('#formAddStock').submit(function(e) {
        e.preventDefault();
        let btn = $('#btnSaveStock');
        let origHtml = btn.html();
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Ekleniyor...');

        $.ajax({
            url: "{{ url('admin/sample-preparations/filtre-stok/kaydet') }}",
            type: "POST",
            data: $(this).serialize(),
            success: function(res) {
                if(res.status === 'success') {
                    toastr.success(res.message);
                    setTimeout(() => location.reload(), 1000);
                }
            },
            error: function(err) {
                let errors = err.responseJSON?.errors;
                if(errors && errors.filter_no) { toastr.error('Bu Filtre No zaten stokta mevcut!'); } 
                else { toastr.error('Tüm zorunlu alanları (Metot dahil) doldurduğunuzdan emin olun!'); }
                btn.prop('disabled', false).html(origHtml);
            }
        });
    });

    // AJAX - DÜZENLEME MODALINI DOLDUR
    $(document).on('click', '.btn-edit-stock', function() {
        let id = $(this).data('id');
        $.get("{{ url('admin/sample-preparations/filtre-stok/detay') }}/" + id, function(res) {
            if(res.status === 'success') {
                let d = res.data;
                $('#edit_stock_id').val(d.id);
                $('#edit_filter_no').val(d.filter_no);
                $('#edit_tartim_tarihi').val(d.tartim_tarihi);
                $('#edit_tartimi_yapan').val(d.tartimi_yapan);
                
                $('#edit_method_id').val(d.method_id).trigger('change');

                $('#edit_nem_ilk').val(d.nem_ilk);
                $('#edit_sicaklik_ilk').val(d.sicaklik_ilk);
                $('#edit_t1_ilk').val(d.t1_ilk);
                $('#edit_t2_ilk').val(d.t2_ilk);
                $('#edit_t3_ilk').val(d.t3_ilk);
                $('#edit_avg_ilk').val(d.ortalama_ilk);

                $('#edit_nem_kapsul').val(d.nem_kapsul);
                $('#edit_sicaklik_kapsul').val(d.sicaklik_kapsul);
                $('#edit_t1_kapsul').val(d.t1_kapsul);
                $('#edit_t2_kapsul').val(d.t2_kapsul);
                $('#edit_t3_kapsul').val(d.t3_kapsul);
                $('#edit_avg_kapsul').val(d.ortalama_kapsul);
                
                $('#editStockModal').modal('show');
            }
        });
    });

    // AJAX - GÜNCELLEME İŞLEMİ
    $('#formEditStock').submit(function(e) {
        e.preventDefault();
        let id = $('#edit_stock_id').val();
        let btn = $('#btnUpdateStock');
        let origHtml = btn.html();
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Güncelleniyor...');

        $.ajax({
            url: "{{ url('admin/sample-preparations/filtre-stok/guncelle') }}/" + id,
            type: "POST",
            data: $(this).serialize(),
            success: function(res) {
                if(res.status === 'success') {
                    toastr.success(res.message);
                    setTimeout(() => location.reload(), 1000);
                }
            },
            error: function(err) {
                let errors = err.responseJSON?.errors;
                if(errors && errors.filter_no) { toastr.error('Bu Filtre No başka bir kayıtta kullanılıyor!'); } 
                else { toastr.error('Tüm zorunlu alanları (Metot dahil) doldurduğunuzdan emin olun!'); }
                btn.prop('disabled', false).html(origHtml);
            }
        });
    });
});
</script>
@endpush