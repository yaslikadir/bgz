<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>GoDEX 4'lü Barkod Önizleme (20x10mm Orijinal Ölçü)</title>
    <style>
        /* =========================================
           1. YAZDIRMA (PRINT) ESNASINDAKİ KURALLAR
           ========================================= */
        @media print {
            @page { 
                size: 100mm 11.8mm; 
                margin: 0 !important; 
            }
            body, html { 
                margin: 0 !important; 
                padding: 0 !important; 
                width: 100mm !important; 
                /* height tanımlarını auto yaparak tarayıcının sayfayı kesmesini önlüyoruz */
                height: auto !important; 
                background: white !important;
            }
            .no-print { 
                display: none !important; 
            }
            .page-row { 
                width: 100mm !important; 
                height: 11.8mm !important; 
                /* KRİTİK GÜNCELLEME: Satırların bölünmesini engeller ve yazıcıya sayfa sonunu bildirir */
                page-break-inside: avoid !important;
                page-break-after: auto !important; 
                
                display: flex;
                align-items: flex-start !important; 
                justify-content: flex-start !important; 
                box-sizing: border-box;
                
                /* DİKEY HİZALAMA: Yukarıdan 1.5mm boşluk bırakıp ortalar */
                padding-top: 1.5mm !important; 
                
                /* YATAY HİZALAMA: Aşırı sola kaymayı önlemek için ana boşluk tekrar 7mm yapıldı */
                padding-left: 7mm !important; 
                
                /* KRİTİK DÜZELTME: Etiketler arası fiziksel 2mm boşluk */
                gap: 3mm !important; 
            }
        }

        /* =========================================
           2. EKRANDA ÖNİZLEME (SCREEN) KURALLARI
           ========================================= */
        @media screen {
            body { 
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
                background: #2b3035; 
                margin: 0; 
                padding: 30px; 
                display: flex;
                flex-direction: column;
                align-items: center;
            }
            .no-print {
                background: white;
                padding: 15px 30px;
                border-radius: 8px;
                box-shadow: 0 4px 15px rgba(0,0,0,0.3);
                margin-bottom: 30px;
                text-align: center;
                width: 100%;
                max-width: 500px;
            }
            .btn-print {
                background-color: #0d6efd;
                color: white;
                border: none;
                padding: 12px 24px;
                font-size: 18px;
                font-weight: bold;
                border-radius: 6px;
                cursor: pointer;
                transition: background 0.3s;
                width: 100%;
            }
            .btn-print:hover { background-color: #0b5ed7; }
            
            .page-row {
                width: 100mm; 
                height: 11.8mm;
                background: #e0e0e0; 
                margin-bottom: 15px; 
                display: flex; 
                align-items: flex-start;
                justify-content: flex-start; 
                box-sizing: border-box;
                padding-top: 1.5mm; 
                padding-left: 6.5mm; 
                gap: 2mm; 
                border-radius: 2px;
                box-shadow: 0 2px 8px rgba(0,0,0,0.5);
            }
        }

        /* =========================================
           3. ORTAK BARKOD İÇERİK TASARIMI (TAM 20x10 mm)
           ========================================= */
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
            box-sizing: border-box;
            background: white;       
            padding: 2mm;          
        }

        /* =========================================
           4. BAĞIMSIZ ETİKET HİZALAMA AYARLARI
           Eksi (-) değerler sola, Artı (+) değerler sağa kaydırır.
           ========================================= */
        
        .mini-label:nth-child(1) {
            position: relative;
            left: -1.5mm; 
        }

        .mini-label:nth-child(2) {
            position: relative;
            left: -0.5mm; 
        }

        .mini-label:nth-child(3) {
            position: relative;
            left: 1.1mm; 
        }

        .mini-label:nth-child(4) {
            position: relative;
            left: 1.1mm; 
        }

        /* ========================================= */

        .param-name { 
            font-size: 6px; 
            font-weight: bold; 
            line-height: 1;          
            margin: 0;               
            padding: 0;
            width: 100%; 
            display: -webkit-box;
            -webkit-line-clamp: 2; 
            -webkit-box-orient: vertical;
            overflow: hidden;
            color: #000;
        }
        
        .divider { 
            border-top: 1px solid #000; 
            width: 90%; 
            margin: 1px 0; 
        }
        
        .barcode-num { 
            font-size: 5.5px; 
            font-weight: bold; 
            letter-spacing: 0px;     
            line-height: 1;          
            margin: 0;               
            padding: 0;
            color: #000; 
            font-family: monospace;
            white-space: nowrap;
        }
    </style>
</head>
<body>

    <div class="no-print">
        <h3 style="margin-top: 0; color: #333;">GoDEX EZ1105 - 4'lü Etiket </h3>
        <p style="color: #666; font-size: 14px; margin-bottom: 15px;"></p>
        <button class="btn-print" onclick="window.print()">🖨️ ŞİMDİ YAZDIR</button>
    </div>

    <!-- Laravel Blade döngüsü başlangıcı -->
    @foreach($chunks as $chunk)
    <div class="page-row">
        @foreach($chunk as $sample)
        <div class="mini-label">
            <div class="param-name">{{ $sample->analysis_summary ?? 'NUMUNE' }}</div>
            <div class="divider"></div>
            <div class="barcode-num">{{ $sample->barcode }}</div>
        </div>
        @endforeach
    </div>
    @endforeach
    <!-- Laravel Blade döngüsü bitişi -->

</body>
</html>