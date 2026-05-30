<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sample;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class ReportController extends Controller
{
    public function index()
    {
        $samples = Sample::with([
                'offer.customer',
                'offer.offerItems.parameter',
                'workOrders.analyst',
                'workOrders.result',
                'workOrders.method'
            ])
            ->whereNotNull('accepted_at')
            ->orderBy('id', 'desc') 
            ->get();

        return view('admin.reporting.index', compact('samples'));
    }

    public function show($id)
    {
        $sample = Sample::with([
            'offer.customer', 
            'workOrders.result', 
            'workOrders.parameter', 
            'workOrders.method',
            'workOrders.analyst'
        ])->findOrFail($id);
            
        return view('admin.reporting.show', compact('sample'));
    }

    public function download($id)
    {
        $sample = Sample::findOrFail($id);
        
        if (!$sample->report_file) {
            return back()->with('error', 'Bu numune icin rapor dosyasi tanimlanmamis.');
        }

        // Dosya yolunu kontrol et
        $fullPath = storage_path('app/public/' . $sample->report_file);
        
        if (!File::exists($fullPath)) {
            return back()->with('error', 'Rapor dosyasi bulunamadi. Yol: ' . $sample->report_file);
        }

        return response()->download($fullPath);
    }
}