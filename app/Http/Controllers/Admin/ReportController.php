<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use App\Models\Sample;
use App\Models\SampleTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index()
    {
        $offers = Offer::with([
                'customer',
                'samples' => function($q) {
                    $q->whereNotNull('accepted_at');
                },
                'samples.offer.offerItems.parameter',
                'samples.workOrders.analyst',
                'samples.workOrders.result',
                'samples.workOrders.method',
                'samples.workOrders.parameter.scopeType' 
            ])
            ->whereHas('samples', function($q) {
                $q->whereNotNull('accepted_at');
            })
            ->orderBy('id', 'desc') 
            ->get();

        return view('admin.reporting.index', compact('offers'));
    }

    public function show($id)
    {
        $offer = \App\Models\Offer::with([
            'customer', 
            'samples.workOrders.result', 
            'samples.workOrders.parameter.scopeType', 
            'samples.workOrders.method',
            'samples.workOrders.analyst'
        ])->findOrFail($id);
            
        return view('admin.reporting.show', compact('offer'));
    }

    
    
    /**
     * YENİ: Raporlama Aşamasındaki Teklifi Analize Geri Gönderir (Koşulsuz)
     */
    public function returnToAnalysis($offerId)
    {
        try {
            DB::beginTransaction();

            $offer = Offer::with('samples')->findOrFail($offerId);
            $updatedCount = 0;

            foreach($offer->samples as $sample) {
                // Şartları tamamen kaldırdık! Raporlamadaki teklifin tüm numuneleri koşulsuz analize döner.
                $sample->update([
                    'global_status' => 'Analiz Aşamasında',
                    'status' => 'Analiz Aşamasında' 
                ]);

                // Log Kaydı
                SampleTransaction::create([
                    'sample_id' => $sample->id,
                    'user_id' => Auth::id(),
                    'action_type' => 'RETURN_TO_ANALYSIS',
                    'from_location' => 'Raporlama',
                    'to_location' => 'Analiz',
                    'description' => 'Raportör tarafından sonuçlar revize edilmek üzere Analize geri gönderildi.'
                ]);

                $updatedCount++;
            }

            DB::commit();
            return response()->json(['status' => 'success', 'message' => "{$updatedCount} adet numune başarıyla Analiz departmanına geri gönderildi!"]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Hata: ' . $e->getMessage()]);
        }
    }


    public function download($id)
    {
        $sample = Sample::findOrFail($id);
        
        if (!$sample->report_file) {
            return back()->with('error', 'Bu numune için rapor dosyası tanımlanmamış.');
        }

        $fullPath = storage_path('app/public/' . $sample->report_file);
        
        if (!File::exists($fullPath)) {
            return back()->with('error', 'Fiziksel dosya sunucuda bulunamadı.');
        }

        return response()->download($fullPath);
    }
}