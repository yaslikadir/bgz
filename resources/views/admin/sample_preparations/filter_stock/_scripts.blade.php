<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script> 
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intro.js/7.2.0/intro.min.js"></script>

<script>
$(document).ready(function() {
    
    // =========================================================================
    // ÇOKLU MODAL (ÜST ÜSTE AÇMA) Z-INDEX VE ARKA PLAN YÖNETİMİ
    // =========================================================================
    $(document).on('show.bs.modal', '.modal', function () {
        var zIndex = 1050 + (10 * $('.modal:visible').length);
        $(this).css('z-index', zIndex);
        setTimeout(function() {
            $('.modal-backdrop').not('.modal-stack').css('z-index', zIndex - 1).addClass('modal-stack');
        }, 0);
    });

    $(document).on('hidden.bs.modal', '.modal', function () {
        if ($('.modal:visible').length > 0) {
            $('body').addClass('modal-open'); // Alttaki modal kapanana kadar kaydırma çubuğunu aktif tut
        }
    });
    // =========================================================================
    // MODAL & FORM (SELECT2 VE ORTALAMA HESAPLARI)
    // =========================================================================
    $('.method-select-add').select2({
        theme: 'bootstrap-5',
        dropdownParent: $('#stockModal'),
        placeholder: "Listeden Metot Arayın veya Seçiniz...",
        allowClear: true
    }).on('change', function() {
        let text = $(this).find('option:selected').text().toUpperCase();
        if (text.includes('EPA 40') || text.includes('EPA-40')) {
            $('#stockModal .kapsul-row').hide();
            $('#stockModal .kapsul-row input').val(''); 
        } else {
            $('#stockModal .kapsul-row').show();
        }
    });

    $('.method-select-edit').select2({
        theme: 'bootstrap-5',
        dropdownParent: $('#editStockModal'),
        placeholder: "Listeden Metot Arayın veya Seçiniz...",
        allowClear: true
    }).on('change', function() {
        let text = $(this).find('option:selected').text().toUpperCase();
        if (text.includes('EPA 40') || text.includes('EPA-40')) {
            $('#editStockModal .kapsul-row').hide();
            $('#editStockModal .kapsul-row input').val('');
        } else {
            $('#editStockModal .kapsul-row').show();
        }
    });

    function parseSafeFloat(val) {
        if (!val) return 0;
        let str = String(val).replace(',', '.'); 
        let parsed = parseFloat(str);
        return isNaN(parsed) ? 0 : parsed;
    }

    $(document).on('input', '.t-ilk', function() {
        let val = $(this).val();
        if(val.includes(',')) { $(this).val(val.replace(',', '.')); }

        let block = $(this).closest('tbody');
        let t1 = parseSafeFloat(block.find('.i-t1').val());
        let t2 = parseSafeFloat(block.find('.i-t2').val());
        let t3 = parseSafeFloat(block.find('.i-t3').val());
        
        let count = 0; let sum = 0;
        if(block.find('.i-t1').val() !== '') { sum += t1; count++; }
        if(block.find('.i-t2').val() !== '') { sum += t2; count++; }
        if(block.find('.i-t3').val() !== '') { sum += t3; count++; }

        let avg = count > 0 ? (sum / count) : 0;
        block.find('.i-avg').val(count > 0 ? avg.toFixed(5) : '');
    });

    $(document).on('input', '.t-kapsul', function() {
        let val = $(this).val();
        if(val.includes(',')) { $(this).val(val.replace(',', '.')); }

        let block = $(this).closest('tbody');
        let t1 = parseSafeFloat(block.find('.k-t1').val());
        let t2 = parseSafeFloat(block.find('.k-t2').val());
        let t3 = parseSafeFloat(block.find('.k-t3').val());
        
        let count = 0; let sum = 0;
        if(block.find('.k-t1').val() !== '') { sum += t1; count++; }
        if(block.find('.k-t2').val() !== '') { sum += t2; count++; }
        if(block.find('.k-t3').val() !== '') { sum += t3; count++; }

        let avg = count > 0 ? (sum / count) : 0;
        block.find('.k-avg').val(count > 0 ? avg.toFixed(5) : '');
    });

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
                } else {
                    toastr.error(res.message);
                    btn.prop('disabled', false).html(origHtml);
                }
            },
            error: function(err) {
                let errorMessage = 'Sunucu tarafında bir hata oluştu (500). Lütfen Laravel loglarını kontrol edin.';
                
                // Laravel form request validation hataları (422) yakalanırsa
                if (err.responseJSON && err.responseJSON.errors) {
                    errorMessage = Object.values(err.responseJSON.errors)[0][0];
                } 
                // Laravel Exception (500) hata detayı yakalanırsa
                else if (err.responseJSON && err.responseJSON.message) {
                    errorMessage = err.responseJSON.message;
                }

                toastr.error(errorMessage);
                btn.prop('disabled', false).html(origHtml);
            }
        });
    });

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
                } else {
                    toastr.error(res.message);
                    btn.prop('disabled', false).html(origHtml);
                }
            },
            error: function(err) {
                let errors = err.responseJSON?.errors;
                if(errors && errors.filter_no) { toastr.error('Bu Filtre No başka bir kayıtta kullanılıyor!'); } 
                else { toastr.error('Tüm zorunlu alanları doldurduğunuzdan emin olun!'); }
                btn.prop('disabled', false).html(origHtml);
            }
        });
    });

    // =========================================================================
    // SİLME İŞLEMLERİ (TEKLİ & GRUP)
    // =========================================================================
    $(document).on('click', '.btn-delete-stock', function() {
        let id = $(this).data('id');
        if (confirm('Bu filtre stok kaydını kalıcı olarak silmek istediğinize emin misiniz?')) {
            let btn = $(this);
            let origHtml = btn.html();
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');

            $.ajax({
                url: "{{ url('admin/sample-preparations/filtre-stok/sil') }}/" + id,
                type: "DELETE",
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(res) {
                    if (res.status === 'success') {
                        toastr.success(res.message);
                        setTimeout(() => location.reload(), 1000);
                    } else {
                        toastr.error(res.message);
                        btn.prop('disabled', false).html(origHtml);
                    }
                },
                error: function() {
                    toastr.error('Silme işlemi sırasında bir hata oluştu!');
                    btn.prop('disabled', false).html(origHtml);
                }
            });
        }
    });

    $(document).on('click', '.btn-delete-group', function(e) {
        e.stopPropagation(); 
        let groupId = $(this).data('group-id');
        let time = $(this).data('time');
        if (confirm('Bu baca takımındaki TÜM FİLTRELERİ kalıcı olarak silmek istediğinize emin misiniz?')) {
            let btn = $(this);
            let origHtml = btn.html();
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');

            $.ajax({
                url: "{{ url('admin/sample-preparations/filtre-stok/sil-grup') }}",
                type: "DELETE",
                data: groupId
                    ? { _token: "{{ csrf_token() }}", group_id: groupId }
                    : { _token: "{{ csrf_token() }}", time: time },
                success: function(res) {
                    if (res.status === 'success') {
                        toastr.success(res.message);
                        setTimeout(() => location.reload(), 1000);
                    } else {
                        toastr.error(res.message);
                        btn.prop('disabled', false).html(origHtml);
                    }
                }
            });
        }
    });

    // =========================================================================
    // INDEX DATATABLE VE MODAL (DETAY AÇMA) İŞLEMLERİ
    // =========================================================================
    
    // Grup Tablosu DataTables Ayarları
    var tableGroup = $('#stockGroupTable').DataTable({
        "language": { "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/tr.json" },
        "order": [], 
        "bSort": false 
    });

    // =========================================================================
    // YENİ: STOK DURUM FİLTRELEME BUTONLARI
    // =========================================================================
    $('.btn-s-filter').click(function() {
        $('.btn-s-filter').removeClass('active text-dark').addClass('text-secondary');
        $(this).removeClass('text-secondary').addClass('active text-dark');
        
        let status = $(this).data('status');
        // 5. indeks "Genel Durum" sütunudur. Sadece o sütunda arama yapar.
        tableGroup.column(5).search(status).draw(); 
    });

    // Sayfa ilk yüklendiğinde varsayılan olarak karmaşayı gizle ve sadece "stokta" olanları göster
    tableGroup.column(5).search('stokta').draw();

    // Üst Kartlardaki Butonlarla Filtreleme
    $('.card-filter').on('click', function() {
        let searchValue = $(this).data('search');
        $('.card-filter').css('opacity', '0.6');
        $(this).css('opacity', '1');
        
        if (searchValue === '') {
            toastr.info('Tüm filtreler listeleniyor.');
        } else {
            toastr.success(searchValue + ' metoduna göre filtrelendi.');
        }
        tableGroup.search(searchValue).draw();
    });

    // YENİ: Satıra Tıklayınca Modalı Aç ve İçeriği Doldur
    $('#stockGroupTable tbody').on('click', 'tr.group-header', function(e) {
        // Silme butonuna basıldıysa modalın açılmasını engelle
        if ($(e.target).closest('.btn-delete-group').length) { return; }

        let bacaNo = $(this).data('baca');
        let items = $(this).data('items');

        $('#groupDetailsModal .modal-title').html(`<i class="fas fa-cubes me-2"></i>Baca Takımı #${bacaNo} Detayları`);
        
        let tbody = $('#modalDetailsTable tbody');
        tbody.empty();

        // JSON'dan gelen alt filtreleri döngüyle modal tablosuna ekle
        items.forEach((item, index) => {
            const status = Number(item.is_used) || 0;
            const badgeClass = status === 0 ? 'bg-success' : (status === 2 ? 'bg-warning text-dark' : 'bg-danger');
            const iconClass = status === 0 ? 'fa-box' : (status === 2 ? 'fa-running' : 'fa-lock');
            const statusText = status === 0 ? 'Stokta' : (status === 2 ? 'Sahada (Kullanımda)' : 'Analizi Bitti');
            
            let actionBtns = '';
            if (status === 0) {
                actionBtns = `
                    <button class="btn btn-sm btn-warning text-dark fw-bold btn-edit-stock shadow-sm py-0" data-id="${item.id}" title="Düzenle"><i class="fas fa-edit"></i></button>
                    <button class="btn btn-sm btn-danger fw-bold btn-delete-stock shadow-sm ms-1 py-0" data-id="${item.id}" title="Sil"><i class="fas fa-trash"></i></button>
                `;
            } else {
                actionBtns = `<button class="btn btn-sm btn-secondary py-0" disabled title="Kilitli"><i class="fas fa-lock"></i></button>`;
            }

            let tr = `
                <tr>
                    <td><span class="badge bg-secondary f-lbl-${index}"></span></td>
                    <td class="fw-bold text-dark">NO: ${item.filter_no}</td>
                    <td><span class="text-primary fw-bold">${item.ortalama_ilk}g</span></td>
                    <td><span class="text-info fw-bold">${item.ortalama_kapsul}g</span></td>
                    <td><span class="badge ${badgeClass}"><i class="fas ${iconClass} me-1"></i> ${statusText}</span></td>
                    <td class="text-center">${actionBtns}</td>
                </tr>
            `;
            tbody.append(tr);
        });

        $('#groupDetailsModal').modal('show');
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
                    title: "Hoş Geldiniz! 🎯",
                    intro: "Bu ekran, sahaya çıkmadan önce hazırladığınız filtre ve kaset takımlarını depoladığınız laboratuvar deposudur."
                },
                {
                    element: document.querySelector('#btnNewStock'),
                    title: "Yeni Baca Takımı",
                    intro: "Buraya tıklayarak tek seferde 4'lü bir kaset (Baca) takımı stoklayabilirsiniz. EPA-40 seçerseniz kapsül alanları zekice gizlenir!"
                },
                {
                    element: document.querySelector('#stockGroupTable_filter') || document.querySelector('#stockTable_filter'),
                    title: "Hızlı Filtreleme",
                    intro: "Stokta yüzlerce filtre birikirse; filtre numarası, tarihi veya personele göre buradan anında arama yapabilirsiniz."
                },
                {
                    element: document.querySelector('.btn-edit-stock') || document.querySelector('#stockGroupTable'),
                    title: "Düzenleme ve Güvenlik",
                    intro: "Stoktaki filtreleri incelemek için satıra tıklayın. Açılan pencerede düzenleyebilir veya silebilirsiniz. Ancak sahada kullanılan filtreler kırmızı asma kilit ile mühürlenir ve düzenlenemez/silinemez."
                },
                {
                    element: document.querySelector('#btnBackToField'),
                    title: "Numunelere Atama",
                    intro: "Stoklama işleminiz bittiğinde, bu butona tıklayarak 'Saha Hazırlık' ekranına dönüp stoktaki filtreleri numunelere saniyeler içinde atayabilirsiniz. Başarılar! 🚀"
                }
            ]
        }).start();
    });

    // =========================================================================
    // ESKİ FİLTRE DROPDOWN: ARAMA VE SEÇİM
    // =========================================================================
    const reusableFilterSearchUrl = "{{ url('admin/sample-preparations/filtre-stok/eski-filtre-ara') }}";
    const reusableFilterTimers = new WeakMap();
    const reusableFilterRequests = new WeakMap();

    function resetReusableFilterSearch(input) {
        const timer = reusableFilterTimers.get(input);
        if (timer) window.clearTimeout(timer);
        reusableFilterTimers.delete(input);

        const request = reusableFilterRequests.get(input);
        if (request) request.abort();
        reusableFilterRequests.delete(input);
    }

    // Dropdown içindeki arama kutusuna tıklayınca menünün kapanmasını engelle.
    $(document).on('click', '.rf-search-wrapper, .rf-search', function(e) {
        e.stopPropagation();
    });

    // Eski filtreleri sadece arama sırasında getir; her dropdown için en fazla 30 sonuç çiz.
    $(document).on('input', '.rf-search', function() {
        const input = this;
        const $input = $(input);
        const searchText = String($input.val() || '').trim();
        const menu = $input.closest('.rf-dropdown-menu');
        const options = menu.find('.rf-options');

        resetReusableFilterSearch(input);
        options.empty();
        menu.find('.rf-options-container, .rf-loading, .rf-empty-search').addClass('d-none');
        menu.find('.rf-search-hint').toggleClass('d-none', searchText.length >= 2);
        if (searchText.length < 2) return;

        const timer = window.setTimeout(function() {
            menu.find('.rf-search-hint').addClass('d-none');
            menu.find('.rf-loading').removeClass('d-none');

            const request = $.getJSON(reusableFilterSearchUrl, { q: searchText });
            reusableFilterRequests.set(input, request);
            request.done(function(filterNumbers) {
                if (String($input.val() || '').trim() !== searchText) return;

                options.empty();
                if (Array.isArray(filterNumbers)) {
                    filterNumbers.forEach(function(value) {
                        const filterNo = String(value || '').trim();
                        if (!filterNo) return;

                        const $link = $('<a href="#" class="dropdown-item rf-picker"></a>')
                            .attr('data-target', $input.data('target'))
                            .attr('data-val', filterNo);
                        $link.append($('<i class="fas fa-history text-muted me-2"></i>'));
                        $link.append(document.createTextNode(filterNo));
                        options.append($('<li class="rf-option"></li>').append($link));
                    });
                }

                menu.find('.rf-loading').addClass('d-none');
                const hasResults = options.children().length > 0;
                menu.find('.rf-options-container').toggleClass('d-none', !hasResults);
                menu.find('.rf-empty-search').toggleClass('d-none', hasResults);
            }).fail(function(_, status) {
                if (status === 'abort') return;
                menu.find('.rf-loading').addClass('d-none');
                menu.find('.rf-empty-search').removeClass('d-none');
            });
        }, 250);

        reusableFilterTimers.set(input, timer);
    });

    // Filtre seçilince ilgili input alanına yaz ve aramayı temizle.
    $(document).on('click', '.rf-picker', function(e) {
        e.preventDefault();

        const target = $(this).data('target');
        const val = $(this).data('val');
        const menu = $(this).closest('.rf-dropdown-menu');

        $(target).val(val).trigger('change');
        const searchInput = menu.find('.rf-search').get(0);
        if (searchInput) resetReusableFilterSearch(searchInput);
        menu.find('.rf-search').val('');
        menu.find('.rf-options').empty();
        menu.find('.rf-options-container, .rf-loading, .rf-empty-search').addClass('d-none');
        menu.find('.rf-search-hint').removeClass('d-none');

        const toggle = menu.prev('.dropdown-toggle').get(0);
        if (toggle && window.bootstrap && window.bootstrap.Dropdown) {
            window.bootstrap.Dropdown.getOrCreateInstance(toggle).hide();
        }
    });

    // Her dropdown açıldığında arama alanını temizle ve imleci oraya getir.
    $(document).on('shown.bs.dropdown', '.filter-block .dropdown-toggle', function() {
        const menu = $(this).next('.rf-dropdown-menu');
        const search = menu.find('.rf-search');

        const searchInput = search.get(0);
        if (searchInput) resetReusableFilterSearch(searchInput);
        search.val('');
        menu.find('.rf-options').empty();
        menu.find('.rf-options-container, .rf-loading, .rf-empty-search').addClass('d-none');
        menu.find('.rf-search-hint').removeClass('d-none');
        setTimeout(() => search.trigger('focus'), 50);
    });
    
    // Tekil Liste Görünümü için Yeni DataTables
    var flatTable = $('#flatStockTable').DataTable({
        "language": { "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/tr.json" },
        "order": [[ 5, "desc" ]] // Tarihe göre sırala
    });
});
</script>
