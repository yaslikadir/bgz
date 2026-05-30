<?php

namespace App\Http\Controllers;

use App\Models\Sample;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PublicReportController extends Controller
{
    public function show($barcode)
    {
        // Barkoda göre numuneyi bul
        $sample = Sample::where('barcode', $barcode)->firstOrFail();

        // Rapor dosyası var mı ve diskte mevcut mu?
        if (!$sample->report_file || !Storage::disk('public')->exists($sample->report_file)) {
            abort(404, 'Rapor dosyası bulunamadı.');
        }

        // Dosyayı tarayıcıda aç (İndirme değil, görüntüleme)
        return response()->file(storage_path('app/public/' . $sample->report_file), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="Rapor_'.$barcode.'.pdf"'
        ]);
    }
}