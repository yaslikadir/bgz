<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>4'lü Etiket Yazdırma (V-Final)</title>
    <style>
        * { box-sizing: border-box; }

        html, body {
            margin: 0 !important;
            padding: 0 !important;
            background: #fff;
        }

        @page {
            size: 100mm 11.8mm;
            margin: 0 !important;
        }

        .print-toolbar {
            margin: 20px auto;
            max-width: 520px;
            padding: 16px;
            font: 14px Arial, sans-serif;
            text-align: center;
            background: #f3f4f6;
            border-radius: 8px;
        }

        .print-button {
            border: 0;
            border-radius: 6px;
            padding: 11px 22px;
            color: #fff;
            background: #1264d8;
            font-weight: 700;
            cursor: pointer;
        }

        .print-button:hover { background: #0f54b5; }

        /* =========================================
           ETİKET SATIRI VE ÇİVİLEME MANTIĞI
           ========================================= */
        .label-row {
            width: 100mm !important;
            height: 11.7mm !important; /* Boş sayfa atlamasını engeller */
            margin: 0 !important;
            padding: 0 !important;
            position: relative !important; /* Etiketleri içine çivilemek için */
            overflow: hidden !important;
            
            page-break-inside: avoid !important;
            page-break-after: avoid !important; 
            break-inside: avoid !important;
            break-after: avoid !important;
        }

        .label {
            width: 20mm !important;
            height: 10mm !important;
            padding: 0 !important;
            position: absolute !important; /* Etiketi bulunduğu satıra çiviler */
            /* Üstten 0.5mm boşluk bırakarak dikeyde ortalar */
            top: 0.5mm !important; 
            
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            text-align: center;
            color: #000;
            font-family: Arial, Helvetica, sans-serif;
        }

        /* 
         * HESAPLAMA (Soldan sağa):
         * 1. Etiket sağa kayıyordu, onu sola çektik -> Soldan 2.5mm
         * 2. Etiket -> Soldan 26mm
         * 3. Etiket (Kusursuzdu) -> Soldan 51mm
         * 4. Etiket (Kusursuzdu) -> Soldan 76mm
         */
        .label:nth-child(1) { left: 0.01mm !important; }
        .label:nth-child(2) { left: 15mm !important; }
        .label:nth-child(3) { left: 55mm !important; }
        .label:nth-child(4) { left: 86mm !important; }


        .label-name {
            width: 100%;
            max-height: 3.8mm;
            margin: 0 0 1px 0 !important;
            overflow: hidden;
            font-size: 5.2pt;
            font-weight: 700;
            line-height: 1.05;
            white-space: normal;
            overflow-wrap: anywhere;
        }

        .label-line {
            width: 90%;
            margin: 0.5mm 0 !important;
            border-top: 0.25mm solid #000;
        }

        .label-barcode {
            width: 100%;
            margin: 0 !important;
            overflow: hidden;
            font-family: "Courier New", Courier, monospace;
            font-size: 5.2pt;
            font-weight: 700;
            line-height: 1;
            letter-spacing: -0.15px;
            white-space: nowrap;
        }

        @media screen {
            body { background: #30343b; padding-bottom: 20px; }
            .print-toolbar { margin-top: 20px; }
            .label-row {
                margin: 0 auto 12px !important;
                background: #fff;
                box-shadow: 0 2px 8px rgba(0,0,0,.35);
                border-radius: 2px;
            }
        }

        @media print {
            .print-toolbar { display: none !important; }
            html, body { height: auto !important; }
        }
    </style>
</head>
<body>
    <div class="print-toolbar">
        <strong>4'lü Etiket Önizleme </strong><br><br>
        <div style="font-size: 12px; color: #555; margin-bottom: 12px;">
            
        </div>
        <button class="print-button" type="button" onclick="window.print()">ŞİMDİ YAZDIR</button>
    </div>

    @foreach ($chunks as $chunk)
        <div class="label-row">
            @foreach ($chunk as $sample)
                <div class="label">
                    <div class="label-name">{{ $sample->analysis_summary ?? 'NUMUNE' }}</div>
                    <div class="label-line"></div>
                    <div class="label-barcode">{{ $sample->barcode ?? '' }}</div>
                </div>
            @endforeach
        </div>
    @endforeach

    <script>
        window.addEventListener('load', function () {
            setTimeout(function () { window.print(); }, 300);
        });
    </script>
</body>
</html>