# KysQrPdf v3.0 - %100 Saf PHP PDF Kutuphanesi

**HICBIR HARICI BAGIMLILIK GEREKTIRMEZ!**

- FPDI/FPDF YOK
- Ghostscript YOK
- pdftk YOK
- qpdf YOK
- ImageMagick YOK
- Composer paketi bile opsiyonel!

Sadece PHP >= 7.4 ve simplexml extension (varsayilan yuklu).

## Ozellikler

- PDF 1.5+ sikistirilmis dosyalari destekler (banka dekontlari, e-faturalar vb.)
- Sinirsiz sayida PDF birlestirme
- SVG formatinda QR code watermark ekleme
- 9 farkli pozisyon secenegi
- Belirli sayfalara watermark ekleme
- Shared hosting uyumlu

## Kurulum

### 1. Composer ile (Laravel)

```bash
composer require kyssoft/kysqrpdf
```

Laravel otomatik olarak ServiceProvider'i yukleyecektir.

Config dosyasini yayinlamak icin:

```bash
php artisan vendor:publish --tag=kysqrpdf-config
```

### 2. Manuel Kurulum (Composer olmadan)

`src/KysQrPdf.php` dosyasini projenize kopyalayin ve require edin:

```php
require_once 'path/to/KysQrPdf.php';

use KysSoft\KysQrPdf\KysQrPdf;
```

## Kullanim

### PDF Birlestirme

```php
use KysSoft\KysQrPdf\KysQrPdf;

// Yontem 1: Instance ile
$pdf = new KysQrPdf();
$pdf->mergePdfs([
    '/path/to/file1.pdf',
    '/path/to/file2.pdf',
    '/path/to/file3.pdf',
], '/path/to/output.pdf');

// Yontem 2: Statik metod ile
KysQrPdf::merge([
    '/path/to/file1.pdf',
    '/path/to/file2.pdf',
], '/path/to/merged.pdf');
```

### SVG Watermark Ekleme

```php
use KysSoft\KysQrPdf\KysQrPdf;

// SVG icerigi (QR code)
$svgContent = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100">
    <rect x="0" y="0" width="10" height="10" fill="black"/>
    <!-- ... QR code path'leri ... -->
</svg>';

$pdf = new KysQrPdf();

// Temel kullanim
$pdf->addSvgWatermark(
    '/path/to/input.pdf',
    $svgContent,
    '/path/to/output.pdf'
);

// Detayli ayarlarla
$pdf->addSvgWatermark(
    '/path/to/input.pdf',
    $svgContent,
    '/path/to/output.pdf',
    [
        'position' => KysQrPdf::POSITION_BOTTOM_RIGHT,
        'width' => 100,      // PDF point (72 point = 1 inch)
        'height' => 100,
        'opacity' => 0.7,
        'margin' => 20,
        'pages' => 'all',    // 'all', 'first', 'last', veya [1, 3, 5]
    ]
);

// SVG dosyasindan
$pdf->addSvgWatermarkFromFile(
    '/path/to/input.pdf',
    '/path/to/qrcode.svg',
    '/path/to/output.pdf'
);
```

### Birlestir ve Watermark Ekle (Tek Seferde)

```php
$pdf = new KysQrPdf();

$pdf->mergeAndWatermark(
    ['/path/to/file1.pdf', '/path/to/file2.pdf'],
    $svgContent,
    '/path/to/final.pdf',
    [
        'position' => KysQrPdf::POSITION_TOP_RIGHT,
        'width' => 80,
        'height' => 80,
    ]
);
```

### Laravel Facade Kullanimi

```php
use KysSoft\KysQrPdf\Facades\KysQrPdf;

// Birlestirme
KysQrPdf::mergePdfs($pdfPaths, $outputPath);

// Watermark
KysQrPdf::addSvgWatermark($pdfPath, $svgContent, $outputPath, $options);

// Birlestir + Watermark
KysQrPdf::mergeAndWatermark($pdfPaths, $svgContent, $outputPath, $options);
```

## Laravel Controller Ornegi

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use KysSoft\KysQrPdf\KysQrPdf;

class DocumentController extends Controller
{
    public function mergeDocuments(Request $request)
    {
        $request->validate([
            'files' => 'required|array|min:2',
            'files.*' => 'file|mimes:pdf',
        ]);

        $paths = [];
        foreach ($request->file('files') as $file) {
            $paths[] = $file->getPathname();
        }

        $outputPath = storage_path('app/merged/' . uniqid() . '.pdf');

        $pdf = new KysQrPdf();
        $pdf->mergePdfs($paths, $outputPath);

        return response()->download($outputPath)->deleteFileAfterSend();
    }

    public function addQrWatermark(Request $request)
    {
        $request->validate([
            'pdf' => 'required|file|mimes:pdf',
            'qr_svg' => 'required|string', // SVG icerigi
        ]);

        $pdfPath = $request->file('pdf')->getPathname();
        $outputPath = storage_path('app/watermarked/' . uniqid() . '.pdf');

        $pdf = new KysQrPdf();
        $pdf->addSvgWatermark($pdfPath, $request->qr_svg, $outputPath, [
            'position' => KysQrPdf::POSITION_BOTTOM_RIGHT,
            'width' => 80,
            'height' => 80,
            'margin' => 15,
        ]);

        return response()->download($outputPath)->deleteFileAfterSend();
    }
}
```

## Pozisyon Sabitleri

```php
KysQrPdf::POSITION_TOP_LEFT
KysQrPdf::POSITION_TOP_CENTER
KysQrPdf::POSITION_TOP_RIGHT
KysQrPdf::POSITION_CENTER_LEFT
KysQrPdf::POSITION_CENTER
KysQrPdf::POSITION_CENTER_RIGHT
KysQrPdf::POSITION_BOTTOM_LEFT
KysQrPdf::POSITION_BOTTOM_CENTER
KysQrPdf::POSITION_BOTTOM_RIGHT
```

## Desteklenen SVG Elementleri

QR code'lar icin yeterli SVG element destegi:

- `<rect>` - Dikdortgen (QR modulleri icin)
- `<circle>` - Daire
- `<path>` - Path (M, m, L, l, H, h, V, v, C, c, Z, z komutlari)
- `<polygon>` - Cokgen
- `<line>` - Cizgi
- `<g>` - Gruplama

## Config Dosyasi (Laravel)

```php
// config/kysqrpdf.php

return [
    'watermark' => [
        'position' => 'bottom-right',
        'width' => 80,
        'height' => 80,
        'opacity' => 0.8,
        'margin' => 15,
        'pages' => 'all',
    ],
    'temp_dir' => null, // null = sys_get_temp_dir()
];
```

## Hata Ayiklama

```php
try {
    $pdf = new KysQrPdf();
    $pdf->mergePdfs($files, $output);
} catch (\Exception $e) {
    echo "Hata: " . $e->getMessage();
}
```

## Notlar

- PDF point birimi: 72 point = 1 inch = 2.54 cm
- A4 sayfa: 595.28 x 841.89 point
- Letter sayfa: 612 x 792 point
- QR code SVG'leri genellikle `<rect>` veya `<path>` elementleri icerir

## Lisans

MIT License

## Yazar

KysSoft - info@kyssoft.com
