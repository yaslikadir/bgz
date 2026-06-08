<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sample;
use App\Models\Offer;
use App\Models\SamplePreparation;
use App\Models\Device;
use App\Models\User;
use App\Models\SampleTransaction;
use App\Models\Material; 
use App\Models\StockMovement; 
use App\Models\AnalysisMethod; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SamplePreparationController extends Controller
{
    public function index()
    {
        $activeOffers = Offer::with('customer')
            ->whereHas('samples', function($q) {
                $q->where('status', 'Kabul Edildi')
                  ->whereNull('lab_accepted_at') 
                  ->where(function($subQ) {
                      $subQ->whereNull('global_status')->orWhere('global_status', '!=', 'İmha Edildi');
                  });
            })->orderBy('created_at', 'desc')->get();

        $labReceivedSamples = Sample::with(['offer.customer', 'acceptor', 'labAcceptor'])
            ->whereNotNull('lab_accepted_at')
            ->orderBy('lab_accepted_at', 'desc')
            ->take(300)
            ->get()
            ->groupBy('offer_id');

        // Sadece lokasyonu "Laboratuvar" (ID: 53) olan aktif cihazları getir
        $devices = Device::where('is_active', true)
            ->where('device_location_id', 53)
            ->get();
        $users = User::where('is_active', true)->get(); 

        // 1. Ön işlem bekleyen teklifler
        $offersForPrep = Offer::with(['customer'])
            ->whereHas('samples', function($q) {
                $q->whereIn('global_status', ['Laboratuvara Alındı', 'Ön İşlem Bekliyor', 'Ön İşlemde']);
            })->orderBy('created_at', 'desc')->get();

        // 2. YENİ: Tamamlanan işlemleri olan teklifler (Güvenli ilişki ile)
        $completedOfferIds = SamplePreparation::where('sample_preparations.status', 'Tamamlandı') // BURAYA DİKKAT: Tablo adı eklendi
            ->join('samples', 'sample_preparations.sample_id', '=', 'samples.id')
            ->select('samples.offer_id')
            ->distinct()
            ->pluck('offer_id');
            
        $completedOffersForPrep = Offer::with(['customer'])
            ->whereIn('id', $completedOfferIds)
            ->orderBy('created_at', 'desc')
            ->get();

        // 3. Kimyasallar (Stoktan düşmek için)
        $chemicals = Material::whereHas('category', function($q) {
                $q->whereIn('slug', ['kimyasal', 'referans-malzeme']);
            })
            ->where(function($q) {
                $q->where('is_active', true)->orWhereNull('is_active');
            })
            ->orderBy('name', 'asc')->get();

        // 4. Dinamik Metotları Çek
        $methods = AnalysisMethod::whereIn('status', ['Published', 'Pending'])->orderBy('code')->get();

        return view('admin.sample_preparations.index', compact(
            'activeOffers', 'labReceivedSamples', 'devices', 'users', 
            'offersForPrep', 'completedOffersForPrep', 'chemicals', 'methods'
        ));
    }

    public function getPendingReceiptSamples(Request $request)
    {
        $offerId = $request->offer_id;
        if (!$offerId) return response()->json(['status' => 'error', 'message' => 'Geçersiz Teklif']);

        $samples = Sample::with(['offer.customer', 'acceptor', 'storageLocation'])
                         ->where('offer_id', $offerId)
                         ->where('status', 'Kabul Edildi')
                         ->whereNull('lab_accepted_at')
                         ->get();

        if ($samples->isEmpty()) return response()->json(['status' => 'empty', 'message' => 'Bu teklife ait laboratuvara teslim alınacak yeni numune yok.']);
        return response()->json(['status' => 'success', 'data' => $samples]);
    }

    public function receiveSamples(Request $request)
    {
        $request->validate(['sample_ids' => 'required|array|min:1']);

        try {
            DB::beginTransaction();
            $userId = Auth::id();
            $count = 0;

            foreach($request->sample_ids as $id) {
                $sample = Sample::find($id);
                if (!$sample || $sample->lab_accepted_at != null) continue;

                $sample->update([
                    'lab_accepted_by' => $userId,
                    'lab_accepted_at' => now(),
                    'lab_acceptance_note' => $request->note,
                    'global_status' => 'Laboratuvara Alındı'
                ]);

                SampleTransaction::create([
                    'sample_id' => $sample->id,
                    'user_id' => $userId,
                    'action_type' => 'LAB_HANDOVER',
                    'from_location' => $sample->storageLocation->name ?? 'Numune Kabul',
                    'to_location' => 'Laboratuvar İşlem Alanı',
                    'description' => "Numune analizci tarafından teslim alındı. Not: " . ($request->note ?? '-')
                ]);
                $count++;
            }

            DB::commit();
            return response()->json(['status' => 'success', 'message' => $count . ' adet numune laboratuvara teslim alındı.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Hata: ' . $e->getMessage()], 500);
        }
    }

    public function getAcceptedSamples(Request $request)
    {
        $offerId = $request->offer_id;
        if (!$offerId) return response()->json(['status' => 'error', 'message' => 'Geçersiz Teklif']);

        $samples = Sample::with(['offer.customer'])
                         ->where('offer_id', $offerId)
                         ->where('status', 'Kabul Edildi')
                         ->whereNotNull('lab_accepted_at')
                         ->where(function($q) {
                             $q->where('global_status', 'Laboratuvara Alındı')
                               ->orWhereNull('global_status');
                         })->get();

        if ($samples->isEmpty()) return response()->json(['status' => 'empty', 'message' => 'Önce numuneleri teslim almalısınız. İşlem atanacak numune bulunamadı.']);
        return response()->json(['status' => 'success', 'data' => $samples]);
    }

    public function getOfferSamplesForPrep($offerId)
    {
        $samples = Sample::where('offer_id', $offerId)
            ->whereIn('global_status', ['Laboratuvara Alındı', 'Ön İşlem Bekliyor', 'Ön İşlemde'])
            ->get();

        if ($samples->isEmpty()) {
            return response()->json(['status' => 'empty', 'message' => 'Bu teklife ait işlem bekleyen numune bulunamadı.']);
        }
        return response()->json(['status' => 'success', 'data' => $samples]);
    }

    public function bulkComplete(Request $request)
    {
        $request->validate([
            'sample_ids' => 'required|array|min:1',
            'process_name' => 'required|string',
            // Tekli miktar yerine çoklu dizi (array) doğrulamaları
            'materials' => 'nullable|array',
            'material_quantities' => 'nullable|array',
            // Yeni Eklenen: Akıllı birim çevirici için birim dizisi
            'material_usage_units' => 'nullable|array' 
        ]);

        try {
            DB::beginTransaction();
            $userId = Auth::id();
            $count = 0;

            foreach ($request->sample_ids as $sampleId) {
                $sample = Sample::find($sampleId);
                if (!$sample) continue;

                $prep = SamplePreparation::firstOrNew([
                    'sample_id' => $sample->id,
                    'status' => 'Bekliyor'
                ]);

                $prep->process_name = $request->process_name;
                $prep->technician_id = $request->technician_id ?? $userId;
                $prep->device_id = $request->device_id;
                $prep->method_used = $request->method_used;
                $prep->consumables_used = $request->consumables_used; 
                $prep->observations = $request->observations;
                $prep->secret_note = $request->secret_note; 
                $prep->status = 'Tamamlandı';
                $prep->started_at = $prep->started_at ?? now();
                $prep->completed_at = now();
                $prep->save();

                $sample->update(['global_status' => 'Analize Hazır']);

                SampleTransaction::create([
                    'sample_id' => $sample->id,
                    'user_id' => $userId,
                    'action_type' => 'PREP_COMPLETE',
                    'from_location' => 'Ön Hazırlık',
                    'to_location' => 'Analiz Sırası',
                    'description' => "{$prep->process_name} toplu olarak tamamlandı. Numune analize hazır."
                ]);

                // YENİ: ÇOKLU KİMYASAL DÜŞÜMÜ VE AKILLI BİRİM DÖNÜŞÜMÜ (ARRAY DÖNGÜSÜ)
                $materials = $request->input('materials', []);
                $quantities = $request->input('material_quantities', []);
                $usageUnits = $request->input('material_usage_units', []); // UI'dan gelen kullanım birimi

                if (!empty($materials)) {
                    foreach ($materials as $index => $matId) {
                        $inputQty = isset($quantities[$index]) ? floatval($quantities[$index]) : 0;
                        $usageUnit = isset($usageUnits[$index]) ? strtolower($usageUnits[$index]) : '';
                        
                        if ($matId && $inputQty > 0) {
                            $material = Material::find($matId);
                            if ($material) {
                                
                                $baseUnit = strtolower($material->unit);
                                $finalQtyToDeduct = $inputQty; // Varsayılan: girilen miktar
                                
                                // === MATEMATİKSEL DÖNÜŞÜM MOTORU ===
                                if (($baseUnit == 'litre' || $baseUnit == 'l') && $usageUnit == 'ml') {
                                    $finalQtyToDeduct = $inputQty / 1000;
                                } elseif (($baseUnit == 'kg' || $baseUnit == 'kilogram') && $usageUnit == 'gr') {
                                    $finalQtyToDeduct = $inputQty / 1000;
                                } elseif (($baseUnit == 'kg' || $baseUnit == 'kilogram') && $usageUnit == 'mg') {
                                    $finalQtyToDeduct = $inputQty / 1000000;
                                } elseif (($baseUnit == 'gr' || $baseUnit == 'gram') && $usageUnit == 'mg') {
                                    $finalQtyToDeduct = $inputQty / 1000;
                                }

                                // Açıklamayı şeffaf hale getirelim ki loglarda kimse şüpheye düşmesin
                                $logDesc = "{$sample->barcode} numunesi {$prep->process_name} işlemi için kullanıldı. ";
                                if ($baseUnit !== $usageUnit && $usageUnit !== '') {
                                    $logDesc .= "(Kullanım: {$inputQty} {$usageUnit} -> Dönüştürülen: {$finalQtyToDeduct} {$baseUnit})";
                                } else {
                                    $logDesc .= "(Kullanım: {$finalQtyToDeduct} {$baseUnit})";
                                }

                                StockMovement::create([
                                    'material_id' => $material->id,
                                    'type' => 'out',
                                    'quantity' => -abs($finalQtyToDeduct), // Dönüştürülmüş miktarı düş!
                                    'user_id' => $userId,
                                    'description' => $logDesc
                                ]);
                            }
                        }
                    }
                }
                
                $count++;
            }

            DB::commit();
            return response()->json(['status' => 'success', 'message' => "{$count} adet numunenin ön işlemi başarıyla tamamlandı ve analize sevk edildi."]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Hata: ' . $e->getMessage()], 500);
        }
    }

    /**
     * YENİ: Tamamlanan işlemleri Modal'a çekmek için
     */
    public function getCompletedOfferPreps($offerId)
    {
        $preps = SamplePreparation::with(['sample', 'technician'])
            ->where('status', 'Tamamlandı')
            ->whereHas('sample', function($q) use ($offerId) {
                $q->where('offer_id', $offerId);
            })
            ->orderBy('completed_at', 'desc')
            ->get();

        if ($preps->isEmpty()) {
            return response()->json(['status' => 'empty', 'message' => 'Kayıt bulunamadı.']);
        }
        return response()->json(['status' => 'success', 'data' => $preps]);
    }
}