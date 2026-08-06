@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script> <!-- HATA BURADAYDI, DÜZELTİLDİ! -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    $('#stockTable').DataTable({
        "language": { "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/tr.json" },
        "order": [[ 3, "desc" ], [0, "desc"]]
    });

    // Otomatik Ortalama Hesaplama (İki Satır İçin Ayrı Ayrı)
    function parseSafeFloat(val) {
        if (!val) return 0;
        let str = String(val).replace(',', '.'); 
        let parsed = parseFloat(str);
        return isNaN(parsed) ? 0 : parsed;
    }

    $(document).on('input', '.t-ilk', function() {
        let form = $(this).closest('form');
        let t1 = parseSafeFloat(form.find('input[name="t1_ilk"]').val());
        let t2 = parseSafeFloat(form.find('input[name="t2_ilk"]').val());
        let t3 = parseSafeFloat(form.find('input[name="t3_ilk"]').val());
        
        let count = 0; let sum = 0;
        if(form.find('input[name="t1_ilk"]').val() !== '') { sum += t1; count++; }
        if(form.find('input[name="t2_ilk"]').val() !== '') { sum += t2; count++; }
        if(form.find('input[name="t3_ilk"]').val() !== '') { sum += t3; count++; }

        let avg = count > 0 ? (sum / count) : 0;
        form.find('input[name="ortalama_ilk"]').val(avg > 0 ? parseFloat(avg.toFixed(10)) : '');
    });

    $(document).on('input', '.t-kapsul', function() {
        let form = $(this).closest('form');
        let t1 = parseSafeFloat(form.find('input[name="t1_kapsul"]').val());
        let t2 = parseSafeFloat(form.find('input[name="t2_kapsul"]').val());
        let t3 = parseSafeFloat(form.find('input[name="t3_kapsul"]').val());
        
        let count = 0; let sum = 0;
        if(form.find('input[name="t1_kapsul"]').val() !== '') { sum += t1; count++; }
        if(form.find('input[name="t2_kapsul"]').val() !== '') { sum += t2; count++; }
        if(form.find('input[name="t3_kapsul"]').val() !== '') { sum += t3; count++; }

        let avg = count > 0 ? (sum / count) : 0;
        form.find('input[name="ortalama_kapsul"]').val(avg > 0 ? parseFloat(avg.toFixed(10)) : '');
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
                else { toastr.error('Tüm alanları doğru doldurduğunuzdan emin olun!'); }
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
                else { toastr.error('Güncelleme sırasında bir hata oluştu!'); }
                btn.prop('disabled', false).html(origHtml);
            }
        });
    });
});
</script>
@endpush