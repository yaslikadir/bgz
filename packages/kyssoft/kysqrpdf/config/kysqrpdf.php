<?php

return [

    /*
    |--------------------------------------------------------------------------
    | KysQrPdf - %100 Saf PHP PDF Kutuphanesi
    |--------------------------------------------------------------------------
    |
    | HICBIR HARICI BAGIMLILIK GEREKTIRMEZ!
    | - FPDI/FPDF YOK
    | - Ghostscript YOK
    | - pdftk YOK
    | - ImageMagick YOK
    |
    */

    /*
    |--------------------------------------------------------------------------
    | Varsayilan Watermark Ayarlari
    |--------------------------------------------------------------------------
    */

    'watermark' => [
        // Pozisyon secenekleri:
        // top-left, top-center, top-right
        // center-left, center, center-right
        // bottom-left, bottom-center, bottom-right
        'position' => 'bottom-right',

        // Genislik (PDF point cinsinden, 1 inch = 72 point)
        'width' => 80,

        // Yukseklik (PDF point cinsinden)
        'height' => 80,

        // Seffaflik (0-1 arasi, 1 = tam gorunur)
        'opacity' => 0.8,

        // Kenar boslugu (PDF point cinsinden)
        'margin' => 15,

        // Hangi sayfalara eklenecek:
        // 'all' = tum sayfalar
        // 'first' = sadece ilk sayfa
        // 'last' = sadece son sayfa
        // [1, 3, 5] = belirli sayfalar
        'pages' => 'all',
    ],

    /*
    |--------------------------------------------------------------------------
    | Gecici Dosya Dizini
    |--------------------------------------------------------------------------
    |
    | PDF birlestirme ve watermark islemleri icin gecici dizin.
    | null birakilirsa sistem temp dizini kullanilir (sys_get_temp_dir())
    |
    */

    'temp_dir' => null,

];
