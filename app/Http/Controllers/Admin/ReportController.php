<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use App\Models\Sample;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class ReportController extends Controller
{
    public function index()
    {
        // Teklif bazlı gruplama için Offer modelini çekiyoruz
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
                $q->whereNotNull('accepted_at'); // Sadece kabul edilmiş numunesi olan teklifler
            })
            ->orderBy('id', 'desc') 
            ->get();

        return view('admin.reporting.index', compact('offers'));
    }

    public function show($id)
    {
        // DİKKAT: Artık $id olarak Numune değil, Teklif (Offer) ID'si gelecek.
        $offer = \App\Models\Offer::with([
            'customer', 
            'samples.workOrders.result', 
            'samples.workOrders.parameter.scopeType', 
            'samples.workOrders.method',
            'samples.workOrders.analyst'
        ])->findOrFail($id);
            
        return view('admin.reporting.show', compact('offer'));
    }

    public function download($id)
    {
        $sample = Sample::findOrFail($id);
        
        if (!$sample->report_file) {
            return back()->with('error', 'Bu numune için rapor dosyası tanımlanmamış.');
        }

        $fullPath = storage_path('app/public/' . $sample->report_file);
        
        if (!File::exists($fullPath)) {
            return back()->with('error', 'Rapor dosyası bulunamadı. Yol: ' . $sample->report_file);
        }

        return response()->download($fullPath);
    }
}