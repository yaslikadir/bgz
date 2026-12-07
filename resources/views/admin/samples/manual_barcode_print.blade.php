<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eski Barkodları Yazdır - GoDEX 4'lü</title>
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #2b3035;
            color: #212529;
        }

        .no-print {
            width: min(760px, calc(100% - 32px));
            margin: 24px auto;
            padding: 22px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, .28);
        }

        h1 { margin: 0 0 8px; font-size: 24px; color: #103744; }
        .help { margin: 0 0 16px; color: #5c6770; line-height: 1.5; }

        label { display: block; margin-bottom: 7px; font-weight: 700; color: #343a40; }

        textarea {
            display: block;
            width: 100%;
            min-height: 230px;
            resize: vertical;
            padding: 12px 14px;
            border: 1px solid #adb5bd;
            border-radius: 7px;
            font: 700 16px/1.55 Consolas, 'Courier New', monospace;
            letter-spacing: .3px;
            color: #111;
        }

        textarea:focus {
            outline: 0;
            border-color: #0d6efd;
            box-shadow: 0 0 0 3px rgba(13, 110, 253, .18);
        }

        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 14px;
        }

        .count { color: #5c6770; font-size: 14px; }

        button {
            border: 0;
            border-radius: 6px;
            padding: 11px 18px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-clear { background: #e9ecef; color: #212529; }
        .btn-print { background: #0d6efd; color: #fff; font-size: 16px; }
        button:hover { filter: brightness(.94); }

        .preview-title {
            width: min(760px, calc(100% - 32px));
            margin: 0 auto 10px;
            color: #fff;
            font-size: 15px;
            font-weight: 700;
        }

        #printArea { padding-bottom: 30px; }

        /* GoDEX 4'lü yazdırma düzeni: mevcut print_bulk_v2 ile aynı ölçüler. */
        @media print {
            @page {
                size: 100mm 11.8mm;
                margin: 0 !important;
            }

            html, body {
                width: 100mm !important;
                height: auto !important;
                margin: 0 !important;
                padding: 0 !important;
                background: #fff !important;
            }

            .no-print, .preview-title { display: none !important; }

            .page-row {
                width: 100mm !important;
                height: 11.8mm !important;
                page-break-inside: avoid !important;
                page-break-after: auto !important;
                display: flex;
                align-items: flex-start !important;
                justify-content: flex-start !important;
                padding-top: 1.5mm !important;
                padding-left: 7mm !important;
                gap: 3mm !important;
                box-sizing: border-box;
            }
        }

        @media screen {
            .page-row {
                width: 100mm;
                min-height: 11.8mm;
                margin: 0 auto 15px;
                padding-top: 1.5mm;
                padding-left: 6.5mm;
                gap: 2mm;
                display: flex;
                align-items: flex-start;
                justify-content: flex-start;
                background: #e0e0e0;
                border-radius: 2px;
                box-shadow: 0 2px 8px rgba(0, 0, 0, .5);
            }
        }

        .mini-label {
            width: 20mm !important;
            height: 10mm !important;
            flex-shrink: 0 !important;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            overflow: hidden;
            background: #fff;
            padding: 2mm;
        }

        .mini-label:nth-child(1) { position: relative; left: -1.5mm; }
        .mini-label:nth-child(2) { position: relative; left: -.5mm; }
        .mini-label:nth-child(3) { position: relative; left: 1.1mm; }
        .mini-label:nth-child(4) { position: relative; left: 1.1mm; }

        .barcode-num {
            margin: 0;
            padding: 0;
            color: #000;
            font: 700 5.5px/1 monospace;
            letter-spacing: 0;
            white-space: nowrap;
        }

        .empty-preview {
            width: min(760px, calc(100% - 32px));
            margin: 0 auto;
            padding: 30px;
            color: #d6dbe0;
            text-align: center;
        }
    </style>
</head>
<body>
    <section class="no-print">
        <h1>Eski Barkodları Yazdır</h1>
        <p class="help">
           
        </p>

        <label for="barcodeInput">Barkodlar</label>
        <textarea id="barcodeInput" spellcheck="false" autocomplete="off" placeholder="3957872671
9832328327
4307675778
3699823925"></textarea>

        <div class="toolbar">
            <span class="count" id="barcodeCount">0 barkod</span>
            <div>
                <button type="button" class="btn-clear" id="clearButton">Temizle</button>
                <button type="button" class="btn-print" id="printButton">Yazdır</button>
            </div>
        </div>
    </section>

    <div class="preview-title no-print">Önizleme — her satırda 4 barkod</div>
    <main id="printArea">
        <div class="empty-preview" id="emptyPreview">Barkodları girince önizleme burada görünecek.</div>
    </main>

    <script>
        const input = document.getElementById('barcodeInput');
        const printArea = document.getElementById('printArea');
        const count = document.getElementById('barcodeCount');
        const emptyPreview = document.getElementById('emptyPreview');

        function readBarcodes() {
            return input.value
                .replace(/\r/g, '')
                .split('\n')
                .map(line => {
                    // Excel'den satır içinde birden fazla kolon yapıştırılırsa
                    // ilk kolon barkod olarak alınır; baştaki sıfırlar korunur.
                    return line.split('\t')[0].trim();
                })
                .filter(value => !['barkod', 'barcode'].includes(value.toLocaleLowerCase('tr-TR')))
                .filter(Boolean);
        }

        function escapeHtml(value) {
            return String(value).replace(/[&<>'\"]/g, char => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#039;', '"': '&quot;'
            }[char]));
        }

        function renderPreview() {
            const barcodes = readBarcodes();
            count.textContent = `${barcodes.length} barkod`;
            printArea.innerHTML = '';

            if (!barcodes.length) {
                printArea.appendChild(emptyPreview);
                return;
            }

            for (let index = 0; index < barcodes.length; index += 4) {
                const row = document.createElement('div');
                row.className = 'page-row';

                barcodes.slice(index, index + 4).forEach(barcode => {
                    row.insertAdjacentHTML('beforeend', `
                        <div class="mini-label">
                            <div class="barcode-num">${escapeHtml(barcode)}</div>
                        </div>
                    `);
                });

                printArea.appendChild(row);
            }
        }

        input.addEventListener('input', renderPreview);
        document.getElementById('clearButton').addEventListener('click', () => {
            input.value = '';
            renderPreview();
            input.focus();
        });
        document.getElementById('printButton').addEventListener('click', () => {
            if (!readBarcodes().length) {
                alert('Lütfen yazdırmak için en az bir barkod girin.');
                input.focus();
                return;
            }
            window.print();
        });

        renderPreview();
    </script>
</body>
</html>
