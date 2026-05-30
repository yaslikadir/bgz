<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sample;
use App\Models\AnalysisWorkOrder;
use App\Models\User;
use App\Models\AnalysisMethod;
use App\Models\ScopeParameter;
use App\Models\Inventory;
use App\Models\StockMovement;
use App\Models\AnalysisResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TestManagementController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // 1. ANALİST İSE: Kendi üzerine atanan görevleri görür
        if ($user->hasRole('analyst')) {
    $myTasks = AnalysisWorkOrder::with(['sample.offer.customer', 'parameter', 'method'])
        ->where('analyst_id', $user->id)
        ->whereIn('status', ['Assigned', 'In_Progress'])
        ->orderBy('target_date', 'asc')
        ->get();
        
    // Malzemeleri burada çekiyoruz
    $materials = \App\Models\Material::select('id', 'name', 'unit', 'sku')->get();

    return view('admin.test_management.analyst_dashboard', compact('myTasks', 'materials'));
}

        // 2. YÖNETİCİ İSE: İş emri verilecek uygun numuneleri görür
        $pendingSamples = Sample::with(['offer.offerItems.parameter', 'workOrders'])
            ->whereNotNull('accepted_at') // Kabulü yapılmış olmalı
            ->whereIn('status', ['Kabul Edildi', 'Analiz Bekliyor', 'Analiz Aşamasında']) // Statü filtresi genişletildi
            ->where(function ($query) {
                // Ön işlemden geçip 'Analize Hazır' olanlar VEYA hiç ön işlem gerektirmeyen (null) olanlar
                $query->where('global_status', 'Analize Hazır')
                      ->orWhereNull('global_status');
            })
            ->orderBy('accepted_at', 'asc')
            ->get();

        $analysts = User::role('analyst')->where('is_active', true)->get();
        
        return view('admin.test_management.manager_index', compact('pendingSamples', 'analysts'));
    }

    /**
     * İŞ EMRİ OLUŞTURMA VE ATAMA (Yönetici)
     */
    public function assign(Request $request, $sampleId)
    {
        $assignments = $request->input('assignments', []); 
        $targetDate = $request->input('target_date', now()->addDays(3));

        try {
            DB::beginTransaction();

            $sample = Sample::findOrFail($sampleId);

            foreach ($assignments as $paramId => $analystId) {
                if ($analystId) {
                    AnalysisWorkOrder::updateOrCreate(
                        [
                            'sample_id' => $sampleId,
                            'scope_parameter_id' => $paramId
                        ],
                        [
                            'analyst_id' => $analystId,
                            'assigned_by' => Auth::id(),
                            'status' => 'Assigned',
                            'target_date' => $targetDate,
                        ]
                    );
                }
            }

            // Atama yapıldıktan sonra numune durumunu Analiz Aşamasında yap
            $sample->update(['status' => 'Analiz Aşamasında']);

            DB::commit();
            return back()->with('success', 'İş emirleri oluşturuldu ve personele atandı.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Hata: ' . $e->getMessage());
        }
    }

    /**
     * ANALİZ SONUCUNU KAYDET VE STOKTAN DÜŞ (Analist)
     */
    public function saveResult(Request $request, $id)
    {
        $request->validate([
            'result_value' => 'required',
            'used_materials' => 'nullable|array',
            'used_materials.*.id' => 'required_with:used_materials|exists:materials,id',
            'used_materials.*.quantity' => 'required_with:used_materials|numeric|min:0.0001',
        ]);

        try {
            DB::beginTransaction();

            $order = AnalysisWorkOrder::with(['parameter', 'sample'])->findOrFail($id);
            $param = $order->parameter;

            // 1. Uygunluk Kontrolü
            $conformance = 'Bilgi Amaçlı';
            $val = floatval(str_replace(',', '.', $request->result_value)); 
            
            if ($param->limit_min !== null || $param->limit_max !== null) {
                $min = $param->limit_min !== null ? floatval($param->limit_min) : -999999;
                $max = $param->limit_max !== null ? floatval($param->limit_max) : 999999;
                $conformance = ($val >= $min && $val <= $max) ? 'Uygun' : 'Uygun Değil';
            }

            // 2. Sonucu Kaydet
            AnalysisResult::create([
                'analysis_work_order_id' => $order->id,
                'result_value'      => $request->result_value,
                'result_unit'       => $param->unit,
                'uncertainty'       => $request->uncertainty,
                'applied_limit_min' => $param->limit_min,
                'applied_limit_max' => $param->limit_max,
                'conformance'       => $conformance,
                'raw_data'          => $request->note,
                'recorded_by'       => Auth::id(),
            ]);

            // 3. STOKTAN DÜŞÜŞ İŞLEMİ (Dinamik Malzeme Kullanımı)
            if ($request->has('used_materials')) {
                foreach ($request->used_materials as $item) {
                    $this->deductStock($item['id'], $item['quantity'], "Analiz Kullanımı: " . $order->sample->barcode);
                }
            }

            // 4. İş Emrini Kapat
            $order->update([
                'status' => 'Completed',
                'completed_at' => now(),
                'analyst_notes' => $request->note
            ]);

            // 5. Numune Durum Kontrolü
            $sample = $order->sample;
            $pendingOrders = $sample->workOrders()->where('status', '!=', 'Completed')->count();
            
            if ($pendingOrders == 0) {
                $sample->update(['status' => 'Raporlama Bekliyor', 'global_status' => 'Analiz Tamamlandı']);
            }

            DB::commit();
            return back()->with('success', 'Sonuç kaydedildi ve stoklar güncellendi. Değerlendirme: ' . $conformance);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Hata: ' . $e->getMessage());
        }
    }

    /**
     * ÖZEL METOT: FEFO MANTIĞI İLE STOKTAN DÜŞÜŞ
     */
    private function deductStock($materialId, $quantity, $reason)
    {
        $remainingToDrop = (float) $quantity;
        
        // 1. Önce bu malzeme için toplam erişilebilir stoğu hesapla
        $totalAvailableStock = Inventory::where('material_id', $materialId)->sum('quantity');
        
        // 2. Stok kontrolü: İstenen miktar mevcut stoktan fazlaysa işlemi durdur
        if ($totalAvailableStock < $remainingToDrop) {
            // Exception fırlatıyoruz. 
            // saveResult metodundaki DB::beginTransaction() sayesinde tüm işlemler geri alınır (Rollback).
            throw new \Exception("Eksik stok! Seçilen malzeme için yeterli stok bulunmuyor. İstenen: {$remainingToDrop}, Mevcut: {$totalAvailableStock}");
        }

        // 3. Stok yeterliyse FEFO mantığı ile düşüş yap
        $stocks = Inventory::where('material_id', $materialId)
            ->where('quantity', '>', 0)
            ->orderBy('expiration_date', 'asc') 
            ->get();

        foreach ($stocks as $stock) {
            if ($remainingToDrop <= 0) break;

            $take = min($stock->quantity, $remainingToDrop);
            $stock->decrement('quantity', $take);
            $remainingToDrop -= $take;

            StockMovement::create([
                'material_id'  => $materialId,
                'inventory_id' => $stock->id,
                'type'         => 'out',
                'quantity'     => $take,
                'user_id'      => Auth::id(),
                'reason'       => $reason,
            ]);
        }
    }

    /**
     * ANALİZE BAŞLAMA (Start)
     */
    public function start(Request $request, $id)
    {
        try {
            $order = AnalysisWorkOrder::findOrFail($id);

            if ($order->status !== 'Assigned') {
                return back()->with('error', 'Bu analiz zaten başlatılmış veya işlem görmüş.');
            }

            $order->update([
                'status' => 'In_Progress',
                'started_at' => now()
            ]);

            return back()->with('success', 'Analiz süreci başlatıldı. Başarılar! 🧪');

        } catch (\Exception $e) {
            return back()->with('error', 'Hata: ' . $e->getMessage());
        }
    }
}