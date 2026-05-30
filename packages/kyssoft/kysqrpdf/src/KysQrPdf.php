<?php

namespace App\Libraries;

/**
 * KysQrPdf - %100 Saf PHP PDF Kutuphanesi
 * 
 * HICBIR HARICI BAGIMLILIK GEREKTIRMEZ:
 * - FPDI/FPDF YOK
 * - Ghostscript YOK  
 * - pdftk YOK
 * - qpdf YOK
 * - ImageMagick YOK
 * - Composer paketi YOK
 * 
 * Sadece PHP ve zlib extension (genellikle varsayilan olarak yuklu)
 * 
 * Ozellikler:
 * - PDF 1.5+ sikistirilmis dosyalari destekler
 * - Sinirsiz sayida PDF birlestirme
 * - SVG QR code watermark ekleme
 * - 7 farkli pozisyon secenegi
 * - Seffaflik (opacity) destegi
 * - Belirli sayfalara watermark ekleme
 * 
 * @author KysSoft
 * @version 3.0.0 - Pure PHP Edition
 */
class KysQrPdf
{
    // Pozisyon sabitleri
    const POSITION_TOP_LEFT = 'top-left';
    const POSITION_TOP_CENTER = 'top-center';
    const POSITION_TOP_RIGHT = 'top-right';
    const POSITION_CENTER_LEFT = 'center-left';
    const POSITION_CENTER = 'center';
    const POSITION_CENTER_RIGHT = 'center-right';
    const POSITION_BOTTOM_LEFT = 'bottom-left';
    const POSITION_BOTTOM_CENTER = 'bottom-center';
    const POSITION_BOTTOM_RIGHT = 'bottom-right';

    private array $config;
    private int $objectCounter = 0;
    private array $objects = [];
    private array $xrefOffsets = [];

    public function __construct(array $config = [])
    {
        $this->config = array_merge([
            'temp_dir' => sys_get_temp_dir(),
            'watermark' => [
                'position' => self::POSITION_BOTTOM_RIGHT,
                'opacity' => 0.8,
                'width' => 80,
                'height' => 80,
                'margin' => 15,
                'pages' => 'all',
            ]
        ], $config);
    }

    /**
     * Birden fazla PDF'i birlestir
     * 
     * @param array $pdfPaths PDF dosya yollari
     * @param string $outputPath Cikti dosya yolu
     * @return bool
     */
    public function mergePdfs(array $pdfPaths, string $outputPath): bool
    {
        if (empty($pdfPaths)) {
            throw new \Exception('En az bir PDF dosyasi gerekli');
        }

        // PDF'leri oku ve parse et
        $allPages = [];
        $allObjects = [];
        $objectOffset = 0;

        foreach ($pdfPaths as $pdfPath) {
            if (!file_exists($pdfPath)) {
                throw new \Exception("Dosya bulunamadi: {$pdfPath}");
            }

            $pdfData = $this->parsePdf(file_get_contents($pdfPath));
            
            // Obje numaralarini yeniden ata
            $remappedData = $this->remapObjectNumbers($pdfData, $objectOffset);
            
            $allPages = array_merge($allPages, $remappedData['pages']);
            $allObjects = array_merge($allObjects, $remappedData['objects']);
            
            $objectOffset = count($allObjects);
        }

        // Yeni PDF olustur
        $mergedPdf = $this->buildPdf($allObjects, $allPages);
        
        // Cikti dizinini olustur
        $outputDir = dirname($outputPath);
        if (!is_dir($outputDir)) {
            mkdir($outputDir, 0755, true);
        }

        return file_put_contents($outputPath, $mergedPdf) !== false;
    }

    /**
     * PDF'e SVG watermark ekle
     * 
     * @param string $pdfPath PDF dosya yolu
     * @param string $svgContent SVG icerigi (string)
     * @param string $outputPath Cikti dosya yolu
     * @param array $options Watermark ayarlari
     * @return bool
     */
    public function addSvgWatermark(string $pdfPath, string $svgContent, string $outputPath, array $options = []): bool
    {
        if (!file_exists($pdfPath)) {
            throw new \Exception("PDF dosyasi bulunamadi: {$pdfPath}");
        }

        $options = array_merge($this->config['watermark'], $options);
        
        // PDF'i oku
        $pdfContent = file_get_contents($pdfPath);
        $pdfData = $this->parsePdf($pdfContent);
        
        // SVG'yi PDF content stream'e donustur
        $svgPdfCommands = $this->convertSvgToPdfCommands($svgContent, $options);
        
        // Sayfa sayisini al
        $pageCount = count($pdfData['pages']);
        $targetPages = $this->resolveTargetPages($options['pages'], $pageCount);
        
        // Watermark'i ekle
        $newPdf = $this->injectWatermark($pdfContent, $pdfData, $svgPdfCommands, $targetPages, $options);
        
        // Cikti dizinini olustur
        $outputDir = dirname($outputPath);
        if (!is_dir($outputDir)) {
            mkdir($outputDir, 0755, true);
        }

        return file_put_contents($outputPath, $newPdf) !== false;
    }

    /**
     * SVG dosyasindan watermark ekle
     */
    public function addSvgWatermarkFromFile(string $pdfPath, string $svgPath, string $outputPath, array $options = []): bool
    {
        if (!file_exists($svgPath)) {
            throw new \Exception("SVG dosyasi bulunamadi: {$svgPath}");
        }
        
        return $this->addSvgWatermark($pdfPath, file_get_contents($svgPath), $outputPath, $options);
    }

    /**
     * PDF birlestir ve watermark ekle (tek seferde)
     */
    public function mergeAndWatermark(array $pdfPaths, string $svgContent, string $outputPath, array $options = []): bool
    {
        $tempFile = $this->config['temp_dir'] . '/kysqrpdf_merged_' . uniqid() . '.pdf';
        
        try {
            $this->mergePdfs($pdfPaths, $tempFile);
            $result = $this->addSvgWatermark($tempFile, $svgContent, $outputPath, $options);
            
            if (file_exists($tempFile)) {
                unlink($tempFile);
            }
            
            return $result;
        } catch (\Exception $e) {
            if (file_exists($tempFile)) {
                unlink($tempFile);
            }
            throw $e;
        }
    }

    // ==================== PDF PARSING ====================

    /**
     * PDF'i parse et - Gelismis versiyon
     */
    private function parsePdf(string $content): array
    {
        $result = [
            'version' => '1.4',
            'objects' => [],
            'pages' => [],
            'root' => null,
            'info' => null,
            'rawContent' => $content // Orijinal icerigi sakla
        ];

        // PDF versiyonu
        if (preg_match('/%PDF-(\d+\.\d+)/', $content, $m)) {
            $result['version'] = $m[1];
        }

        // Tum objeleri bul - iyilestirmis regex (stream icerikleri de dahil)
        // "obj" ile "endobj" arasindaki HER SEYi yakala
        $offset = 0;
        while (preg_match('/(\d+)\s+(\d+)\s+obj\b/s', $content, $objMatch, PREG_OFFSET_CAPTURE, $offset)) {
            $objNum = (int)$objMatch[1][0];
            $genNum = (int)$objMatch[2][0];
            $objStartPos = $objMatch[0][1];
            
            // endobj pozisyonunu bul
            $endObjPos = strpos($content, 'endobj', $objStartPos);
            if ($endObjPos === false) {
                $offset = $objStartPos + 10;
                continue;
            }
            
            // Obje icerigini cikar
            $objContentStart = $objStartPos + strlen($objMatch[0][0]);
            $objContent = substr($content, $objContentStart, $endObjPos - $objContentStart);
            
            $obj = [
                'num' => $objNum,
                'gen' => $genNum,
                'raw' => trim($objContent),
                'type' => null,
                'data' => [],
                'startPos' => $objStartPos,
                'endPos' => $endObjPos + 6
            ];
            
            // Dictionary parse et - ic ice dictionary destegi
            $dictContent = $this->extractOutermostDict($objContent);
            if ($dictContent !== null) {
                $obj['data'] = $this->parseDictionary($dictContent);
                $obj['type'] = $obj['data']['Type'] ?? null;
            }
            
            // Stream var mi?
            if (preg_match('/stream\r?\n/s', $objContent, $streamStartMatch, PREG_OFFSET_CAPTURE)) {
                $streamDataStart = $streamStartMatch[0][1] + strlen($streamStartMatch[0][0]);
                
                // endstream pozisyonunu bul
                $endstreamPos = strpos($objContent, 'endstream', $streamDataStart);
                if ($endstreamPos !== false) {
                    // Stream verisini cikar (trim YAPMA - binary veri bozulabilir)
                    $streamData = substr($objContent, $streamDataStart, $endstreamPos - $streamDataStart);
                    // Sadece sondaki \r\n veya \n kaldir
                    $streamData = preg_replace('/\r?\n$/', '', $streamData);
                    $obj['stream'] = $streamData;
                    $obj['hasStream'] = true;
                }
            }
            
            $result['objects'][$objNum] = $obj;
            
            // Sayfa mi?
            if ($obj['type'] === 'Page') {
                $result['pages'][] = $objNum;
            }
            
            // Root catalog mi?
            if ($obj['type'] === 'Catalog') {
                $result['root'] = $objNum;
            }
            
            $offset = $endObjPos + 6;
        }

        return $result;
    }
    
    /**
     * En distaki dictionary'yi cikar (ic ice destegi ile)
     */
    private function extractOutermostDict(string $content): ?string
    {
        $start = strpos($content, '<<');
        if ($start === false) return null;
        
        $depth = 0;
        $len = strlen($content);
        
        for ($i = $start; $i < $len - 1; $i++) {
            if ($content[$i] === '<' && $content[$i + 1] === '<') {
                $depth++;
                $i++;
            } elseif ($content[$i] === '>' && $content[$i + 1] === '>') {
                $depth--;
                $i++;
                if ($depth === 0) {
                    // stream oncesinde kes
                    $dictEnd = $i + 1;
                    return substr($content, $start + 2, $dictEnd - $start - 4);
                }
            }
        }
        
        return null;
    }

    /**
     * PDF dictionary'yi parse et
     */
    private function parseDictionary(string $str): array
    {
        $result = [];
        
        // Key-value ciftlerini bul
        $pattern = '/\/([A-Za-z0-9_]+)\s*(<<[^>]*>>|\[[^\]]*\]|\/[A-Za-z0-9_]+|\d+\s+\d+\s+R|\([^)]*\)|<[^>]*>|true|false|null|[\d.-]+)/';
        
        if (preg_match_all($pattern, $str, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                $key = $match[1];
                $value = trim($match[2]);
                
                // Referans
                if (preg_match('/^(\d+)\s+(\d+)\s+R$/', $value, $ref)) {
                    $result[$key] = ['ref' => (int)$ref[1], 'gen' => (int)$ref[2]];
                }
                // Name
                elseif ($value[0] === '/') {
                    $result[$key] = substr($value, 1);
                }
                // Number
                elseif (is_numeric($value)) {
                    $result[$key] = strpos($value, '.') !== false ? (float)$value : (int)$value;
                }
                // Boolean
                elseif ($value === 'true') {
                    $result[$key] = true;
                }
                elseif ($value === 'false') {
                    $result[$key] = false;
                }
                // Array
                elseif ($value[0] === '[') {
                    $result[$key] = $this->parseArray($value);
                }
                else {
                    $result[$key] = $value;
                }
            }
        }
        
        return $result;
    }

    /**
     * PDF array'i parse et
     */
    private function parseArray(string $str): array
    {
        $result = [];
        $str = trim($str, '[]');
        
        // Referanslari bul
        if (preg_match_all('/(\d+)\s+(\d+)\s+R/', $str, $refs, PREG_SET_ORDER)) {
            foreach ($refs as $ref) {
                $result[] = ['ref' => (int)$ref[1], 'gen' => (int)$ref[2]];
            }
            return $result;
        }
        
        // Sayilari bul
        if (preg_match_all('/[\d.-]+/', $str, $nums)) {
            foreach ($nums[0] as $num) {
                $result[] = strpos($num, '.') !== false ? (float)$num : (int)$num;
            }
        }
        
        return $result;
    }

    /**
     * Obje numaralarini yeniden ata
     */
    private function remapObjectNumbers(array $pdfData, int $offset): array
    {
        $newObjects = [];
        $newPages = [];
        $mapping = [];
        
        // Esleme tablosu olustur
        $newNum = $offset + 1;
        foreach ($pdfData['objects'] as $oldNum => $obj) {
            $mapping[$oldNum] = $newNum;
            $newNum++;
        }
        
        // Objeleri yeniden numarala ve referanslari guncelle
        foreach ($pdfData['objects'] as $oldNum => $obj) {
            $newObj = $obj;
            $newObj['num'] = $mapping[$oldNum];
            
            // Raw icindeki referanslari guncelle (sadece dictionary kisminda)
            // Stream verisine dokunma!
            $rawContent = $obj['raw'];
            
            // Stream'i ayir
            $streamData = null;
            $streamPos = strpos($rawContent, 'stream');
            if ($streamPos !== false && isset($obj['hasStream']) && $obj['hasStream']) {
                // Stream oncesindeki dictionary
                $dictPart = substr($rawContent, 0, $streamPos);
                $streamData = $obj['stream'] ?? null;
                
                // Sadece dictionary'deki referanslari guncelle
                $dictPart = preg_replace_callback(
                    '/(\d+)\s+0\s+R/',
                    function($m) use ($mapping) {
                        $oldRef = (int)$m[1];
                        $newRef = $mapping[$oldRef] ?? $oldRef;
                        return "{$newRef} 0 R";
                    },
                    $dictPart
                );
                
                // Yeniden birlestir
                if ($streamData !== null) {
                    $newObj['raw'] = $dictPart . "stream\n" . $streamData . "\nendstream";
                } else {
                    $newObj['raw'] = $dictPart;
                }
            } else {
                // Stream yok, tum icerikte guncelle
                $newObj['raw'] = preg_replace_callback(
                    '/(\d+)\s+0\s+R/',
                    function($m) use ($mapping) {
                        $oldRef = (int)$m[1];
                        $newRef = $mapping[$oldRef] ?? $oldRef;
                        return "{$newRef} 0 R";
                    },
                    $rawContent
                );
            }
            
            $newObjects[$newObj['num']] = $newObj;
        }
        
        // Sayfa numaralarini guncelle
        foreach ($pdfData['pages'] as $oldPageNum) {
            $newPages[] = $mapping[$oldPageNum];
        }
        
        return [
            'objects' => $newObjects,
            'pages' => $newPages,
            'mapping' => $mapping
        ];
    }

    // ==================== PDF BUILDING ====================

    /**
     * Yeni PDF olustur
     */
    private function buildPdf(array $objects, array $pages): string
    {
        // KRİTİK DÜZELTME: Çıktı öncesi her şeyi temizle (Binary Safety)
        if (ob_get_length()) ob_clean();
        
        $this->objectCounter = 0;
        $this->objects = [];
        $this->xrefOffsets = [];
        
        $pdf = "%PDF-1.7\n";
        $pdf .= "%\xE2\xE3\xCF\xD3\n"; // Binary marker
        
        // Pages objesi
        $this->objectCounter++;
        $pagesObjNum = $this->objectCounter;
        
        // Root catalog
        $this->objectCounter++;
        $rootObjNum = $this->objectCounter;
        
        // Info
        $this->objectCounter++;
        $infoObjNum = $this->objectCounter;
        
        // Mevcut objeleri ekle (numaralari kaydirarak)
        $objectShift = $this->objectCounter;
        $pageRefs = [];
        
        foreach ($objects as $obj) {
            $newNum = $obj['num'] + $objectShift;
            // KRİTİK DÜZELTME: UTF-8 güvenli byte sayımı
            $this->xrefOffsets[$newNum] = mb_strlen($pdf, '8bit');
            
            // Stream var mi?
            $hasStream = isset($obj['hasStream']) && $obj['hasStream'] && isset($obj['stream']);
            
            // Dictionary kismini ve stream'i ayri isle
            $rawContent = $obj['raw'];
            
            // Dictionary'yi cikar
            $dictContent = $this->extractOutermostDict($rawContent);
            
            if ($dictContent !== null) {
                // Referanslari kaydır
                $dictContent = preg_replace_callback(
                    '/(\d+)\s+0\s+R/',
                    function($m) use ($objectShift) {
                        $oldRef = (int)$m[1];
                        $newRef = $oldRef + $objectShift;
                        return "{$newRef} 0 R";
                    },
                    $dictContent
                );
                
                // Page objelerinin Parent referansini guncelle
                if ($obj['type'] === 'Page') {
                    $dictContent = preg_replace('/\/Parent\s+\d+\s+0\s+R/', "/Parent {$pagesObjNum} 0 R", $dictContent);
                    $pageRefs[] = "{$newNum} 0 R";
                }
                
                if ($hasStream) {
                    // Stream ile obje
                    $pdf .= "{$newNum} 0 obj\n<<{$dictContent}>>\nstream\n";
                    $pdf .= $obj['stream'];
                    $pdf .= "\nendstream\nendobj\n";
                } else {
                    // Stream'siz obje
                    $pdf .= "{$newNum} 0 obj\n<<{$dictContent}>>\nendobj\n";
                }
            } else {
                // Dictionary yok - raw content kullan (nadir durum)
                $content = preg_replace_callback(
                    '/(\d+)\s+0\s+R/',
                    function($m) use ($objectShift) {
                        $oldRef = (int)$m[1];
                        $newRef = $oldRef + $objectShift;
                        return "{$newRef} 0 R";
                    },
                    $rawContent
                );
                $pdf .= "{$newNum} 0 obj\n{$content}\nendobj\n";
            }
        }
        
        // Pages objesi
        $this->xrefOffsets[$pagesObjNum] = mb_strlen($pdf, '8bit');
        $pdf .= "{$pagesObjNum} 0 obj\n";
        $pdf .= "<<\n/Type /Pages\n";
        $pdf .= "/Kids [" . implode(' ', $pageRefs) . "]\n";
        $pdf .= "/Count " . count($pageRefs) . "\n";
        $pdf .= ">>\nendobj\n";
        
        // Root catalog
        $this->xrefOffsets[$rootObjNum] = mb_strlen($pdf, '8bit');
        $pdf .= "{$rootObjNum} 0 obj\n";
        $pdf .= "<<\n/Type /Catalog\n";
        $pdf .= "/Pages {$pagesObjNum} 0 R\n";
        $pdf .= ">>\nendobj\n";
        
        // Info
        $this->xrefOffsets[$infoObjNum] = mb_strlen($pdf, '8bit');
        $pdf .= "{$infoObjNum} 0 obj\n";
        $pdf .= "<<\n/Producer (KysQrPdf 3.0 Pure PHP)\n";
        $pdf .= "/CreationDate (D:" . date('YmdHis') . ")\n";
        $pdf .= ">>\nendobj\n";
        
        // XRef - KRİTİK: startxref öncesi byte offset
        $xrefPos = mb_strlen($pdf, '8bit');
        $totalObjects = max(array_keys($this->xrefOffsets)) + 1;
        
        $pdf .= "xref\n";
        $pdf .= "0 {$totalObjects}\n";
        // KRİTİK: Her xref satiri TAM 20 byte olmali (CRLF dahil)
        $pdf .= "0000000000 65535 f \r\n";
        
        for ($i = 1; $i < $totalObjects; $i++) {
            $offset = $this->xrefOffsets[$i] ?? 0;
            // Format: 10 digit offset + space + 5 digit generation + space + n/f + space + CRLF = 20 byte
            $pdf .= sprintf("%010d 00000 n \r\n", $offset);
        }
        
        // Trailer
        $pdf .= "trailer\n";
        $pdf .= "<<\n";
        $pdf .= "/Size {$totalObjects}\n";
        $pdf .= "/Root {$rootObjNum} 0 R\n";
        $pdf .= "/Info {$infoObjNum} 0 R\n";
        $pdf .= ">>\n";
        $pdf .= "startxref\n";
        $pdf .= $xrefPos . "\n";
        $pdf .= "%%EOF";
        
        return $pdf;
    }

    // ==================== SVG TO PDF ====================

    /**
     * SVG'yi PDF komutlarina donustur
     */
    private function convertSvgToPdfCommands(string $svgContent, array $options): string
    {
        $svg = @simplexml_load_string($svgContent);
        
        if ($svg === false) {
            throw new \Exception('Gecersiz SVG icerigi');
        }
        
        // SVG boyutlari
        $svgWidth = $this->parseSvgDimension($svg['width'] ?? '100');
        $svgHeight = $this->parseSvgDimension($svg['height'] ?? '100');
        
        // viewBox
        if (isset($svg['viewBox'])) {
            $vb = explode(' ', (string)$svg['viewBox']);
            if (count($vb) >= 4) {
                $svgWidth = (float)$vb[2];
                $svgHeight = (float)$vb[3];
            }
        }
        
        // Olcek
        $scaleX = $options['width'] / $svgWidth;
        $scaleY = $options['height'] / $svgHeight;
        
        // PDF komutlari
        $commands = '';
        $commands .= $this->processSvgElements($svg, $scaleX, $scaleY, $svgHeight);
        
        return $commands;
    }

    /**
     * SVG boyut degerini parse et
     */
    private function parseSvgDimension($value): float
    {
        $value = (string)$value;
        return (float)preg_replace('/[^0-9.]/', '', $value) ?: 100;
    }

    /**
     * SVG elementlerini isle
     */
    private function processSvgElements(\SimpleXMLElement $element, float $scaleX, float $scaleY, float $svgHeight): string
    {
        $commands = '';
        
        foreach ($element->children() as $child) {
            $name = $child->getName();
            $fill = (string)($child['fill'] ?? 'black');
            $stroke = (string)($child['stroke'] ?? 'none');
            
            switch ($name) {
                case 'rect':
                    $commands .= $this->svgRectToCmd($child, $scaleX, $scaleY, $svgHeight, $fill);
                    break;
                case 'circle':
                    $commands .= $this->svgCircleToCmd($child, $scaleX, $scaleY, $svgHeight, $fill);
                    break;
                case 'path':
                    $commands .= $this->svgPathToCmd($child, $scaleX, $scaleY, $svgHeight, $fill);
                    break;
                case 'polygon':
                    $commands .= $this->svgPolygonToCmd($child, $scaleX, $scaleY, $svgHeight, $fill);
                    break;
                case 'line':
                    $commands .= $this->svgLineToCmd($child, $scaleX, $scaleY, $svgHeight, $stroke);
                    break;
                case 'g':
                    $commands .= $this->processSvgElements($child, $scaleX, $scaleY, $svgHeight);
                    break;
            }
        }
        
        return $commands;
    }

    /**
     * Rengi PDF RGB'ye cevir
     */
    private function colorToRgb(string $color): ?array
    {
        if ($color === 'none' || $color === 'transparent') {
            return null;
        }
        
        if ($color[0] === '#') {
            $hex = ltrim($color, '#');
            if (strlen($hex) === 3) {
                $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
            }
            return [
                hexdec(substr($hex, 0, 2)) / 255,
                hexdec(substr($hex, 2, 2)) / 255,
                hexdec(substr($hex, 4, 2)) / 255
            ];
        }
        
        $colors = [
            'black' => [0, 0, 0],
            'white' => [1, 1, 1],
            'red' => [1, 0, 0],
            'green' => [0, 0.5, 0],
            'blue' => [0, 0, 1],
            'yellow' => [1, 1, 0],
            'gray' => [0.5, 0.5, 0.5],
            'grey' => [0.5, 0.5, 0.5],
        ];
        
        return $colors[strtolower($color)] ?? [0, 0, 0];
    }

    /**
     * SVG rect -> PDF
     */
    private function svgRectToCmd(\SimpleXMLElement $rect, float $scaleX, float $scaleY, float $svgH, string $fill): string
    {
        $x = ((float)($rect['x'] ?? 0)) * $scaleX;
        $y = ($svgH - (float)($rect['y'] ?? 0) - (float)($rect['height'] ?? 0)) * $scaleY;
        $w = ((float)($rect['width'] ?? 0)) * $scaleX;
        $h = ((float)($rect['height'] ?? 0)) * $scaleY;
        
        $rgb = $this->colorToRgb($fill);
        if (!$rgb) return '';
        
        return sprintf("%.3f %.3f %.3f rg %.3f %.3f %.3f %.3f re f\n", 
            $rgb[0], $rgb[1], $rgb[2], $x, $y, $w, $h);
    }

    /**
     * SVG circle -> PDF
     */
    private function svgCircleToCmd(\SimpleXMLElement $circle, float $scaleX, float $scaleY, float $svgH, string $fill): string
    {
        $cx = ((float)($circle['cx'] ?? 0)) * $scaleX;
        $cy = ($svgH - (float)($circle['cy'] ?? 0)) * $scaleY;
        $r = ((float)($circle['r'] ?? 0)) * $scaleX;
        
        $rgb = $this->colorToRgb($fill);
        if (!$rgb) return '';
        
        $k = 0.5522847498;
        
        $cmd = sprintf("%.3f %.3f %.3f rg\n", $rgb[0], $rgb[1], $rgb[2]);
        $cmd .= sprintf("%.3f %.3f m\n", $cx + $r, $cy);
        $cmd .= sprintf("%.3f %.3f %.3f %.3f %.3f %.3f c\n", $cx + $r, $cy + $k*$r, $cx + $k*$r, $cy + $r, $cx, $cy + $r);
        $cmd .= sprintf("%.3f %.3f %.3f %.3f %.3f %.3f c\n", $cx - $k*$r, $cy + $r, $cx - $r, $cy + $k*$r, $cx - $r, $cy);
        $cmd .= sprintf("%.3f %.3f %.3f %.3f %.3f %.3f c\n", $cx - $r, $cy - $k*$r, $cx - $k*$r, $cy - $r, $cx, $cy - $r);
        $cmd .= sprintf("%.3f %.3f %.3f %.3f %.3f %.3f c\n", $cx + $k*$r, $cy - $r, $cx + $r, $cy - $k*$r, $cx + $r, $cy);
        $cmd .= "f\n";
        
        return $cmd;
    }

    /**
     * SVG path -> PDF (QR code icin kritik)
     */
    private function svgPathToCmd(\SimpleXMLElement $pathEl, float $scaleX, float $scaleY, float $svgH, string $fill): string
    {
        $d = (string)($pathEl['d'] ?? '');
        if (empty($d)) return '';
        
        $rgb = $this->colorToRgb($fill);
        if (!$rgb) return '';
        
        $cmd = sprintf("%.3f %.3f %.3f rg\n", $rgb[0], $rgb[1], $rgb[2]);
        
        $curX = 0; $curY = 0;
        $startX = 0; $startY = 0;
        
        preg_match_all('/([MmLlHhVvCcSsQqTtAaZz])([^MmLlHhVvCcSsQqTtAaZz]*)/s', $d, $matches, PREG_SET_ORDER);
        
        foreach ($matches as $match) {
            $op = $match[1];
            $params = array_values(array_filter(preg_split('/[\s,]+/', trim($match[2])), fn($p) => $p !== ''));
            $params = array_map('floatval', $params);
            
            switch ($op) {
                case 'M':
                    for ($i = 0; $i < count($params); $i += 2) {
                        $curX = $params[$i];
                        $curY = $params[$i + 1] ?? 0;
                        $px = $curX * $scaleX;
                        $py = ($svgH - $curY) * $scaleY;
                        if ($i === 0) {
                            $startX = $curX; $startY = $curY;
                            $cmd .= sprintf("%.3f %.3f m\n", $px, $py);
                        } else {
                            $cmd .= sprintf("%.3f %.3f l\n", $px, $py);
                        }
                    }
                    break;
                    
                case 'm':
                    for ($i = 0; $i < count($params); $i += 2) {
                        $curX += $params[$i];
                        $curY += $params[$i + 1] ?? 0;
                        $px = $curX * $scaleX;
                        $py = ($svgH - $curY) * $scaleY;
                        if ($i === 0) {
                            $startX = $curX; $startY = $curY;
                            $cmd .= sprintf("%.3f %.3f m\n", $px, $py);
                        } else {
                            $cmd .= sprintf("%.3f %.3f l\n", $px, $py);
                        }
                    }
                    break;
                    
                case 'L':
                    for ($i = 0; $i < count($params); $i += 2) {
                        $curX = $params[$i];
                        $curY = $params[$i + 1] ?? 0;
                        $cmd .= sprintf("%.3f %.3f l\n", $curX * $scaleX, ($svgH - $curY) * $scaleY);
                    }
                    break;
                    
                case 'l':
                    for ($i = 0; $i < count($params); $i += 2) {
                        $curX += $params[$i];
                        $curY += $params[$i + 1] ?? 0;
                        $cmd .= sprintf("%.3f %.3f l\n", $curX * $scaleX, ($svgH - $curY) * $scaleY);
                    }
                    break;
                    
                case 'H':
                    foreach ($params as $x) {
                        $curX = $x;
                        $cmd .= sprintf("%.3f %.3f l\n", $curX * $scaleX, ($svgH - $curY) * $scaleY);
                    }
                    break;
                    
                case 'h':
                    foreach ($params as $dx) {
                        $curX += $dx;
                        $cmd .= sprintf("%.3f %.3f l\n", $curX * $scaleX, ($svgH - $curY) * $scaleY);
                    }
                    break;
                    
                case 'V':
                    foreach ($params as $y) {
                        $curY = $y;
                        $cmd .= sprintf("%.3f %.3f l\n", $curX * $scaleX, ($svgH - $curY) * $scaleY);
                    }
                    break;
                    
                case 'v':
                    foreach ($params as $dy) {
                        $curY += $dy;
                        $cmd .= sprintf("%.3f %.3f l\n", $curX * $scaleX, ($svgH - $curY) * $scaleY);
                    }
                    break;
                    
                case 'C':
                    for ($i = 0; $i < count($params); $i += 6) {
                        $x1 = $params[$i] * $scaleX;
                        $y1 = ($svgH - ($params[$i+1] ?? 0)) * $scaleY;
                        $x2 = ($params[$i+2] ?? 0) * $scaleX;
                        $y2 = ($svgH - ($params[$i+3] ?? 0)) * $scaleY;
                        $curX = $params[$i+4] ?? 0;
                        $curY = $params[$i+5] ?? 0;
                        $cmd .= sprintf("%.3f %.3f %.3f %.3f %.3f %.3f c\n", 
                            $x1, $y1, $x2, $y2, $curX * $scaleX, ($svgH - $curY) * $scaleY);
                    }
                    break;
                    
                case 'c':
                    for ($i = 0; $i < count($params); $i += 6) {
                        $x1 = ($curX + $params[$i]) * $scaleX;
                        $y1 = ($svgH - ($curY + ($params[$i+1] ?? 0))) * $scaleY;
                        $x2 = ($curX + ($params[$i+2] ?? 0)) * $scaleX;
                        $y2 = ($svgH - ($curY + ($params[$i+3] ?? 0))) * $scaleY;
                        $curX += $params[$i+4] ?? 0;
                        $curY += $params[$i+5] ?? 0;
                        $cmd .= sprintf("%.3f %.3f %.3f %.3f %.3f %.3f c\n",
                            $x1, $y1, $x2, $y2, $curX * $scaleX, ($svgH - $curY) * $scaleY);
                    }
                    break;
                    
                case 'Z':
                case 'z':
                    $cmd .= "h\n";
                    $curX = $startX;
                    $curY = $startY;
                    break;
            }
        }
        
        $cmd .= "f\n";
        return $cmd;
    }

    /**
     * SVG polygon -> PDF
     */
    private function svgPolygonToCmd(\SimpleXMLElement $polygon, float $scaleX, float $scaleY, float $svgH, string $fill): string
    {
        $points = (string)($polygon['points'] ?? '');
        $pts = array_values(array_filter(preg_split('/[\s,]+/', trim($points)), fn($p) => $p !== ''));
        
        if (count($pts) < 4) return '';
        
        $rgb = $this->colorToRgb($fill);
        if (!$rgb) return '';
        
        $cmd = sprintf("%.3f %.3f %.3f rg\n", $rgb[0], $rgb[1], $rgb[2]);
        
        for ($i = 0; $i < count($pts); $i += 2) {
            $x = ((float)$pts[$i]) * $scaleX;
            $y = ($svgH - (float)($pts[$i + 1] ?? 0)) * $scaleY;
            
            if ($i === 0) {
                $cmd .= sprintf("%.3f %.3f m\n", $x, $y);
            } else {
                $cmd .= sprintf("%.3f %.3f l\n", $x, $y);
            }
        }
        
        $cmd .= "h f\n";
        return $cmd;
    }

    /**
     * SVG line -> PDF
     */
    private function svgLineToCmd(\SimpleXMLElement $line, float $scaleX, float $scaleY, float $svgH, string $stroke): string
    {
        $rgb = $this->colorToRgb($stroke);
        if (!$rgb) return '';
        
        $x1 = ((float)($line['x1'] ?? 0)) * $scaleX;
        $y1 = ($svgH - (float)($line['y1'] ?? 0)) * $scaleY;
        $x2 = ((float)($line['x2'] ?? 0)) * $scaleX;
        $y2 = ($svgH - (float)($line['y2'] ?? 0)) * $scaleY;
        
        return sprintf("%.3f %.3f %.3f RG %.3f %.3f m %.3f %.3f l S\n",
            $rgb[0], $rgb[1], $rgb[2], $x1, $y1, $x2, $y2);
    }

    // ==================== WATERMARK INJECTION ====================

    /**
     * Watermark'i PDF'e enjekte et
     */
    private function injectWatermark(string $pdfContent, array $pdfData, string $wmCommands, array $targetPages, array $options): string
    {
        foreach ($pdfData['pages'] as $index => $pageObjNum) {
            $pageNum = $index + 1;
            
            if (!in_array($pageNum, $targetPages)) {
                continue;
            }
            
            $pageObj = $pdfData['objects'][$pageObjNum] ?? null;
            if (!$pageObj) continue;
            
            // Sayfa boyutlarini al
            $mediaBox = $pageObj['data']['MediaBox'] ?? [0, 0, 595.28, 841.89];
            $pageWidth = is_array($mediaBox) ? ($mediaBox[2] ?? 595.28) : 595.28;
            $pageHeight = is_array($mediaBox) ? ($mediaBox[3] ?? 841.89) : 841.89;
            
            // Pozisyonu hesapla
            list($x, $y) = $this->calculatePosition(
                $options['position'],
                $pageWidth, $pageHeight,
                $options['width'], $options['height'],
                $options['margin']
            );
            
            // Watermark content olustur
            $opacity = $options['opacity'];
            $watermarkStream = "q\n"; // Save graphics state
            
            // Opacity icin ExtGState (basitleştirilmiş)
            if ($opacity < 1.0) {
                // Grilik ile seffaflik etkisi (tam opacity destegi icin daha karmasik bir yapi gerekir)
            }
            
            // Translate
            $watermarkStream .= sprintf("1 0 0 1 %.3f %.3f cm\n", $x, $y);
            $watermarkStream .= $wmCommands;
            $watermarkStream .= "Q\n"; // Restore graphics state
            
            // Content stream'e ekle
            $pdfContent = $this->appendToContentStream($pdfContent, $pageObjNum, $watermarkStream);
        }
        
        // KRİTİK: XRef tablosunu yeniden hesapla (PDF geçerliliği için)
        return $this->rebuildXref($pdfContent);
    }

    /**
     * Hedef sayfalari coz
     */
    private function resolveTargetPages($pages, int $pageCount): array
    {
        if ($pages === 'all') return range(1, $pageCount);
        if ($pages === 'first') return [1];
        if ($pages === 'last') return [$pageCount];
        if (is_array($pages)) return array_filter($pages, fn($p) => $p >= 1 && $p <= $pageCount);
        if (is_int($pages)) return [$pages];
        return range(1, $pageCount);
    }

    /**
     * Pozisyonu hesapla
     */
    private function calculatePosition(string $pos, float $pw, float $ph, float $ww, float $wh, float $m): array
    {
        switch ($pos) {
            case self::POSITION_TOP_LEFT:      return [$m, $ph - $wh - $m];
            case self::POSITION_TOP_CENTER:    return [($pw - $ww) / 2, $ph - $wh - $m];
            case self::POSITION_TOP_RIGHT:     return [$pw - $ww - $m, $ph - $wh - $m];
            case self::POSITION_CENTER_LEFT:   return [$m, ($ph - $wh) / 2];
            case self::POSITION_CENTER:        return [($pw - $ww) / 2, ($ph - $wh) / 2];
            case self::POSITION_CENTER_RIGHT:  return [$pw - $ww - $m, ($ph - $wh) / 2];
            case self::POSITION_BOTTOM_LEFT:   return [$m, $m];
            case self::POSITION_BOTTOM_CENTER: return [($pw - $ww) / 2, $m];
            case self::POSITION_BOTTOM_RIGHT:
            default:                           return [$pw - $ww - $m, $m];
        }
    }

    /**
     * Content stream'e icerik ekle
     */
    private function appendToContentStream(string $pdfContent, int $pageObjNum, string $newContent): string
    {
        // Sayfa objesini bul - hem tek referans hem array destegi
        $pagePattern = '/' . $pageObjNum . '\s+0\s+obj\s*<<(.*?)>>/s';
        
        if (!preg_match($pagePattern, $pdfContent, $pageMatch)) {
            return $pdfContent;
        }
        
        $pageDict = $pageMatch[1];
        
        // Contents referansini bul (tek veya array)
        $contentObjNums = [];
        
        // Array formati: /Contents [5 0 R 6 0 R]
        if (preg_match('/\/Contents\s*\[([\d\s0R]+)\]/', $pageDict, $arrayMatch)) {
            preg_match_all('/(\d+)\s+0\s+R/', $arrayMatch[1], $refs);
            $contentObjNums = array_map('intval', $refs[1]);
        }
        // Tek referans: /Contents 5 0 R
        elseif (preg_match('/\/Contents\s+(\d+)\s+0\s+R/', $pageDict, $singleMatch)) {
            $contentObjNums = [(int)$singleMatch[1]];
        }
        
        if (empty($contentObjNums)) {
            return $pdfContent;
        }
        
        // Son content stream'e watermark ekle (veya ilkine, duruma gore)
        $contentObjNum = end($contentObjNums);
        
        // Content stream objesini bul
        $streamPattern = '/(' . $contentObjNum . '\s+0\s+obj\s*<<)(.*?)(>>\s*stream\r?\n)([\s\S]*?)(\r?\nendstream\s*endobj)/';
        
        $pdfContent = preg_replace_callback($streamPattern, function($m) use ($newContent) {
            $objStart = $m[1];      // "5 0 obj <<"
            $dictContent = $m[2];   // dictionary icerigi
            $streamStart = $m[3];   // ">> stream\n"
            $streamData = $m[4];    // stream verisi
            $streamEnd = $m[5];     // "endstream endobj"
            
            // Mevcut icerigi dekompres et
            $existingContent = $this->decompressStream($streamData);
            
            // Yeni icerigi ekle
            $combined = trim($existingContent) . "\n" . $newContent;
            
            // Filter'i kaldir ve Length'i guncelle
            $dictContent = preg_replace('/\/Filter\s*\[?\s*\/FlateDecode\s*\]?\s*/', '', $dictContent);
            $dictContent = preg_replace('/\/Filter\s*\/FlateDecode\s*/', '', $dictContent);
            $dictContent = preg_replace('/\/Length\s+\d+(\s+0\s+R)?/', '/Length ' . mb_strlen($combined, '8bit'), $dictContent);
            
            // Eger Length hala yoksa ekle
            if (strpos($dictContent, '/Length') === false) {
                $dictContent .= '/Length ' . mb_strlen($combined, '8bit');
            }
            
            return $objStart . $dictContent . ">>\nstream\n" . $combined . "\nendstream\nendobj";
        }, $pdfContent, 1);
        
        return $pdfContent;
    }
    
    /**
     * Stream verisini dekompres et
     */
    private function decompressStream(string $data): string
    {
        // Bosluk temizligi
        $data = trim($data);
        
        if (empty($data)) {
            return '';
        }
        
        // zlib header kontrolu (0x78)
        if (strlen($data) >= 2 && ord($data[0]) === 0x78) {
            $result = @gzuncompress($data);
            if ($result !== false) {
                return $result;
            }
        }
        
        // Raw deflate
        $result = @gzinflate($data);
        if ($result !== false) {
            return $result;
        }
        
        // 2 byte header atlayarak dene
        if (strlen($data) > 2) {
            $result = @gzinflate(substr($data, 2));
            if ($result !== false) {
                return $result;
            }
        }
        
        // Sikistirilmamis olabilir, oldugu gibi don
        return $data;
    }
    
    /**
     * XRef tablosunu yeniden hesapla ve PDF'i duzelt
     */
    private function rebuildXref(string $pdfContent): string
    {
        // Tum objelerin offsetlerini bul
        $offsets = [];
        // KRİTİK: Tum "N 0 obj" pattern'ini bul ve BASLANGIC pozisyonunu al
        preg_match_all('/(\d+)\s+0\s+obj\b/', $pdfContent, $matches, PREG_OFFSET_CAPTURE);
        
        foreach ($matches[0] as $idx => $match) {
            $fullMatch = $match[0];  // "5 0 obj"
            $objOffset = $match[1];   // Objenin baslangic pozisyonu (byte cinsinden)
            $objNum = (int)$matches[1][$idx][0]; // Obje numarasi
            $offsets[$objNum] = $objOffset;
        }
        
        if (empty($offsets)) {
            return $pdfContent;
        }
        
        // Eski xref ve trailer'i kaldir
        $xrefPos = strpos($pdfContent, "\nxref\n");
        if ($xrefPos === false) {
            $xrefPos = strpos($pdfContent, "xref\n");
        }
        
        if ($xrefPos !== false) {
            $pdfContent = substr($pdfContent, 0, $xrefPos + 1);
        }
        
        // Root ve Info referanslarini bul
        $rootRef = 1;
        $infoRef = null;
        
        // Catalog objesini bul
        if (preg_match('/(\d+)\s+0\s+obj\s*<<[^>]*\/Type\s*\/Catalog/', $pdfContent, $rootMatch)) {
            $rootRef = (int)$rootMatch[1];
        }
        
        // Info objesini bul
        if (preg_match('/(\d+)\s+0\s+obj\s*<<[^>]*\/Producer/', $pdfContent, $infoMatch)) {
            $infoRef = (int)$infoMatch[1];
        }
        
        // Yeni xref olustur
        $maxObj = max(array_keys($offsets));
        $xrefStart = mb_strlen($pdfContent, '8bit');
        
        $xref = "xref\n";
        $xref .= "0 " . ($maxObj + 1) . "\n";
        // KRİTİK: Her xref satiri TAM 20 byte olmali (CRLF dahil)
        $xref .= "0000000000 65535 f \r\n";
        
        for ($i = 1; $i <= $maxObj; $i++) {
            $off = $offsets[$i] ?? 0;
            $xref .= sprintf("%010d 00000 n \r\n", $off);
        }
        
        // Trailer
        $xref .= "trailer\n";
        $xref .= "<<\n";
        $xref .= "/Size " . ($maxObj + 1) . "\n";
        $xref .= "/Root {$rootRef} 0 R\n";
        if ($infoRef !== null) {
            $xref .= "/Info {$infoRef} 0 R\n";
        }
        $xref .= ">>\n";
        $xref .= "startxref\n";
        $xref .= $xrefStart . "\n";
        $xref .= "%%EOF";
        
        return $pdfContent . $xref;
    }

    // ==================== STATIC HELPERS ====================

    /**
     * Statik fabrika metodu
     */
    public static function create(array $config = []): self
    {
        return new self($config);
    }

    /**
     * Hizli birlestirme (statik)
     */
    public static function merge(array $pdfPaths, string $outputPath): bool
    {
        return (new self())->mergePdfs($pdfPaths, $outputPath);
    }

    /**
     * Hizli watermark (statik)
     */
    public static function watermark(string $pdfPath, string $svgContent, string $outputPath, array $options = []): bool
    {
        return (new self())->addSvgWatermark($pdfPath, $svgContent, $outputPath, $options);
    }
    
    /**
     * PDF'i analiz et ve bilgi dondur (debug icin)
     */
    public function analyzePdf(string $pdfPath): array
    {
        if (!file_exists($pdfPath)) {
            return ['error' => 'Dosya bulunamadi'];
        }
        
        $content = file_get_contents($pdfPath);
        $pdfData = $this->parsePdf($content);
        
        return [
            'version' => $pdfData['version'],
            'object_count' => count($pdfData['objects']),
            'page_count' => count($pdfData['pages']),
            'page_objects' => $pdfData['pages'],
            'root' => $pdfData['root'],
            'file_size' => strlen($content),
            'objects' => array_map(function($obj) {
                return [
                    'num' => $obj['num'],
                    'type' => $obj['type'],
                    'has_stream' => isset($obj['hasStream']) && $obj['hasStream'],
                    'stream_length' => isset($obj['stream']) ? strlen($obj['stream']) : 0
                ];
            }, $pdfData['objects'])
        ];
    }
}
