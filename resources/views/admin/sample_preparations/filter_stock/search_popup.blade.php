@extends('layouts.admin')
@section('title', 'Stoktan Filtre Seç')
@push('css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<style>
    body { background: #f8f9fa; }
    .popup-shell { max-width: 980px; margin: 0 auto; }
    .table thead th { position: sticky; top: 0; z-index: 2; }
</style>
@endpush

@section('content')
<div class="container-fluid py-3 popup-shell">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-search me-2"></i>Stoktan Filtre Seç</h5>
        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="window.close()">Pencereyi Kapat</button>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="alert alert-info py-2 small fw-bold">
                <i class="fas fa-flask me-1"></i> Metot:
                <span id="selectedMethodName">Yükleniyor...</span>
            </div>

            <div class="row g-2 mb-3">
                <div class="col-md-6">
                    <label for="methodGroupSelect" class="form-label small fw-bold text-secondary mb-1">
                        <i class="fas fa-filter me-1"></i>Metot Grubu
                    </label>
                    <select id="methodGroupSelect" class="form-select fw-bold">
                        <option value="">Tümü</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="filterSearchInput" class="form-label small fw-bold text-secondary mb-1">
                        <i class="fas fa-barcode me-1"></i>Hızlı Arama
                    </label>
                    <input type="text" id="filterSearchInput" class="form-control fw-bold" placeholder="Filtre numarası veya metot yazın..." autofocus>
                </div>
            </div>

            <div class="table-responsive" style="max-height:560px; overflow-y:auto">
                <table class="table table-hover table-bordered align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Filtre No / Metot</th>
                            <th>İlk Ort. (g)</th>
                            <th>Kapsül Ort. (g)</th>
                            <th class="text-center">İşlem</th>
                        </tr>
                    </thead>
                    <tbody id="filterSearchResults">
                        <tr><td colspan="4" class="text-center py-5">Filtreler yükleniyor...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(function () {
    const params = new URLSearchParams(window.location.search);
    const methodId = params.get('method_id') || '';
    const methodName = params.get('method_name') || '';
    let allStocks = [];

    $('#selectedMethodName').text(methodName || (methodId ? 'Metot #' + methodId : 'Tüm metotlar'));

    function escapeHtml(value) {
        return $('<div>').text(value == null ? '' : value).html();
    }

    function methodKey(stock) {
        return String(stock.method_id || stock.method_name || methodName || 'tanimsiz')
            .toLocaleLowerCase('tr-TR').trim();
    }

    function methodLabel(stock) {
        return String(stock.method_name || methodName || 'Metot Tanımsız').trim();
    }

    function populateDropdown(rows) {
        const select = $('#methodGroupSelect');
        const currentValue = select.val() || '';
        const groups = new Map();

        rows.forEach(function (stock) {
            const key = methodKey(stock);
            if (!groups.has(key)) groups.set(key, methodLabel(stock));
        });

        select.empty().append('<option value="">Tüm Metotlar</option>');
        groups.forEach(function (label, key) {
            select.append($('<option>', { value: key, text: label }));
        });

        if (currentValue && select.find('option[value="' + currentValue + '"]').length) {
            select.val(currentValue);
        }
    }

    function renderRows(rows) {
        if (!rows || rows.length === 0) {
            $('#filterSearchResults').html(
                '<tr><td colspan="4" class="text-center text-danger fw-bold py-4">' +
                'Filtre bulunamadı.</td></tr>'
            );
            return;
        }

        let html = '';
        rows.forEach(function (stock) {
            const encodedStock = encodeURIComponent(JSON.stringify(stock));
            html += '<tr>'
                + '<td><span class="fw-bold">' + escapeHtml(stock.filter_no) + '</span><br>'
                + '<small class="text-muted">' + escapeHtml(stock.method_name || methodName || 'Metot Tanımsız') + '</small></td>'
                + '<td class="text-primary fw-bold">' + escapeHtml(stock.ortalama_ilk || '-') + '</td>'
                + '<td class="text-info fw-bold">' + escapeHtml(stock.ortalama_kapsul || '-') + '</td>'
                + '<td class="text-center"><button type="button" class="btn btn-sm btn-dark fw-bold btn-select-stock" data-stock="' + encodedStock + '">SEÇ</button></td>'
                + '</tr>';
        });
        $('#filterSearchResults').html(html);
    }

    function applyFilters() {
        const selectedMethod = String($('#methodGroupSelect').val() || '');
        const search = String($('#filterSearchInput').val() || '').toLocaleLowerCase('tr-TR').trim();

        const filtered = allStocks.filter(function (stock) {
            const filterNo = String(stock.filter_no || '').toLocaleLowerCase('tr-TR').trim();
            const stockMethod = String(stock.method_name || methodName || '').toLocaleLowerCase('tr-TR');

            const matchesMethod = !selectedMethod || methodKey(stock) === selectedMethod;

            let matchesSearch = true;
            if (search) {
                // YENİ: Sadece Filtre Nosu Birebir Aynıysa (Exact Match) veya Metot adında geçiyorsa getir!
                if (filterNo === search) {
                    matchesSearch = true;
                } else if (stockMethod.includes(search)) {
                    matchesSearch = true;
                } else {
                    matchesSearch = false;
                }
            }

            return matchesMethod && matchesSearch;
        });

        renderRows(filtered);
    }

    function loadStocks() {
        const url = "{{ url('admin/sample-preparations/filtre-stok/get-available') }}"
            + '?q=&method_id=' + encodeURIComponent(methodId)
            + '&method_name=' + encodeURIComponent(methodName);

        $('#filterSearchResults').html(
            '<tr><td colspan="4" class="text-center py-4">' +
            '<i class="fas fa-spinner fa-spin"></i> Yükleniyor...</td></tr>'
        );

        $.getJSON(url)
            .done(function (rows) {
                allStocks = Array.isArray(rows) ? rows : [];
                populateDropdown(allStocks);
                renderRows(allStocks);
            })
            .fail(function () {
                $('#filterSearchResults').html(
                    '<tr><td colspan="4" class="text-center text-danger fw-bold py-4">' +
                    'Sunucu hatası oluştu.</td></tr>'
                );
            });
    }

    $('#methodGroupSelect').on('change', applyFilters);
    $('#filterSearchInput').on('input', applyFilters);

    $(document).on('click', '.btn-select-stock', function () {
        const stock = JSON.parse(decodeURIComponent($(this).attr('data-stock')));
        if (!window.opener || window.opener.closed || typeof window.opener.receiveSelectedStock !== 'function') {
            alert('Ana saha hazırlık penceresi bulunamadı.');
            return;
        }
        window.opener.receiveSelectedStock(stock);
    });

    loadStocks();
});
</script>
@endpush