<?php

namespace KysSoft\KysQrPdf\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * KysQrPdf Facade - %100 Saf PHP, Hiçbir Bağımlılık Yok!
 * * @method static bool mergePdfs(array $pdfPaths, string $outputPath)
 * @method static bool addSvgWatermark(string $pdfPath, string $svgContent, string $outputPath, array $options = [])
 * @method static bool addSvgWatermarkFromFile(string $pdfPath, string $svgPath, string $outputPath, array $options = [])
 * @method static bool mergeAndWatermark(array $pdfPaths, string $svgContent, string $outputPath, array $options = [])
 * @method static bool merge(array $pdfPaths, string $outputPath)
 * @method static bool watermark(string $pdfPath, string $svgContent, string $outputPath, array $options = [])
 *
 * @see \KysSoft\KysQrPdf\KysQrPdf
 */
class KysQrPdf extends Facade
{
    /**
     * Facade'ın bağlı olduğu servis anahtarı.
     *
     * @return string
     */
    protected static function getFacadeAccessor(): string
    {
        return 'kysqrpdf'; // ServiceProvider'daki bind ismiyle aynı olmalı
    }
}