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
use App\Models\Inventory;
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

        $devices = Device::where('is_active', true)
            ->where('device_location_id', 53)
            ->get();
        $users = User::where('is_active', true)->get(); 

        $offersForPrep = Offer::with(['customer'])
            ->whereHas('samples', function($q) {
                $q->whereIn('global_status', ['Laboratuvara Alındı', 'Ön İşlem Bekliyor', 'Ön İşlemde']);
            })->orderBy('created_at', 'desc')->get();

        $completedOfferIds = SamplePreparation::where('sample_preparations.status', 'Tamamlandı') 
            ->join('samples', 'sample_preparations.sample_id', '=', 'samples.id')
            ->select('samples.offer_id')
            ->distinct()
            ->pluck('offer_id');
            
        $completedOffersForPrep = Offer::with(['customer'])
            ->whereIn('id', $completedOfferIds)
            ->orderBy('created_at', 'desc')
            ->get();

        $chemicals = Material::whereHas('category', function($q) {
                $q->whereIn('slug', ['kimyasal', 'referans-malzeme']);
            })
            ->where(function($q) {
                $q->where('is_active', true)->orWhereNull('is_active');
            })
            ->orderBy('name', 'asc')->get();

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
        $request->validate([
            'sample_ids' => 'required|array|min:1',
            'lab_accepted_at' => 'required|date',
        ]);

        try {
            DB::beginTransaction();
            $userId = Auth::id();
            $count = 0;

            foreach($request->sample_ids as $id) {
                $sample = Sample::find($id);
                if (!$sample || $sample->lab_accepted_at != null) continue;

                $sample->update([
                    'lab_accepted_by' => $userId,
                    'lab_accepted_at' => $request->lab_accepted_at,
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

        foreach($samples as $sample) {
            $sample->sub_parameter_names = '-';
            if (!empty($sample->selected_sub_parameters)) {
                $names = \App\Models\SubParameter::whereIn('id', $sample->selected_sub_parameters)->pluck('name')->toArray();
                if(count($names) > 0) {
                    $sample->sub_parameter_names = implode(', ', $names);
                }
            }
        }

        return response()->json(['status' => 'success', 'data' => $samples]);
    }

    public function bulkComplete(Request $request)
    {
        $request->validate([
            'sample_ids' => 'required|array|min:1',
            'process_name' => 'required|string',
            'preparation_date' => 'required|date',
            'materials' => 'nullable|array',
            'material_quantities' => 'nullable|array',
            'material_usage_units' => 'nullable|array'
        ]);

        try {
            DB::beginTransaction();
            $userId = Auth::id();
            $count = 0;

            $materialsArr = $request->input('materials', []);
            $quantitiesArr = $request->input('material_quantities', []);
            $usageUnitsArr = $request->input('material_usage_units', []);

            foreach ($request->sample_ids as $sampleId) {
                $sample = Sample::with('offer')->find($sampleId);
                if (!$sample) continue;

                $prep = SamplePreparation::firstOrNew([
                    'sample_id' => $sample->id,
                    'status' => 'Bekliyor'
                ]);

                $prep->process_name = $request->process_name;
                $prep->technician_id = $request->technician_id ?? $userId;
                $prep->device_id = $request->device_id;
                $prep->method_used = $request->method_used;
                $prep->observations = $request->observations;
                $prep->secret_note = $request->secret_note; 
                $prep->status = 'Tamamlandı';
                $prep->preparation_date = $request->preparation_date;
                $prep->started_at = $prep->started_at ?? $request->preparation_date;
                $prep->completed_at = $request->preparation_date;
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

                if (!empty($materialsArr) && is_array($materialsArr)) {
                    foreach ($materialsArr as $index => $matId) {
                        if (empty($matId)) continue; 
                        
                        $rawQty = isset($quantitiesArr[$index]) ? str_replace(',', '.', $quantitiesArr[$index]) : '0';
                        $inputQty = floatval($rawQty);
                        $usageUnit = isset($usageUnitsArr[$index]) ? strtolower(trim($usageUnitsArr[$index])) : '';
                        
                        if ($inputQty > 0) {
                            $material = Material::find($matId);
                            if ($material) {
                                $baseUnit = strtolower(trim($material->unit));
                                $finalQtyToDeduct = $inputQty;

                                if (in_array($baseUnit, ['litre', 'l', 'lt']) && $usageUnit === 'ml') {
                                    $finalQtyToDeduct = $inputQty / 1000;
                                } elseif (in_array($baseUnit, ['kg', 'kilogram']) && $usageUnit === 'gr') {
                                    $finalQtyToDeduct = $inputQty / 1000;
                                } elseif (in_array($baseUnit, ['kg', 'kilogram']) && $usageUnit === 'mg') {
                                    $finalQtyToDeduct = $inputQty / 1000000;
                                } elseif (in_array($baseUnit, ['gr', 'gram']) && $usageUnit === 'mg') {
                                    $finalQtyToDeduct = $inputQty / 1000;
                                }

                                $offerNo = $sample->offer ? $sample->offer->offer_no : 'Belirtilmemiş';
                                $logDescPrefix = "Teklif: {$offerNo} | Barkod: {$sample->barcode} numunesi {$prep->process_name} işlemi için";
                                $logDesc = "{$logDescPrefix} kullanıldı. (Girdi: {$inputQty} {$usageUnit})";

                                StockMovement::create([
                                    'material_id' => $material->id,
                                    'type' => 'out',
                                    'quantity' => -abs($finalQtyToDeduct), 
                                    'user_id' => $userId,
                                    'description' => $logDesc
                                ]);

                                $remainingToDeduct = $finalQtyToDeduct;
                                $inventories = Inventory::where('material_id', $material->id)
                                    ->where('quantity', '>', 0)
                                    ->orderBy('expiration_date', 'asc') 
                                    ->get();

                                foreach ($inventories as $inv) {
                                    if ($remainingToDeduct <= 0) break;
                                    if ($inv->quantity >= $remainingToDeduct) {
                                        $inv->quantity -= $remainingToDeduct;
                                        $inv->save();
                                        $remainingToDeduct = 0;
                                    } else {
                                        $remainingToDeduct -= $inv->quantity;
                                        $inv->quantity = 0;
                                        $inv->save();
                                    }
                                }

                                if ($remainingToDeduct > 0) {
                                    Inventory::create([
                                        'material_id' => $material->id,
                                        'quantity' => -$remainingToDeduct,
                                        'lot_number' => 'OTO-EKSİ-STOK',
                                        'storage_location' => 'Sistem Zorunlu Çıkış'
                                    ]);
                                }
                            }
                        }
                    }
                }
                $count++;
            }

            DB::commit();
            return response()->json(['status' => 'success', 'message' => "{$count} adet numunenin ön işlemi başarıyla tamamlandı ve kimyasallar fiziksel stoktan düşüldü."]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Hata: ' . $e->getMessage()], 500);
        }
    }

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

    public function getDateCorrectionOffers()
    {
        $offers = Offer::whereHas('samples', function ($query) {
                $query->whereNotNull('lab_accepted_at')
                    ->orWhereHas('preparations');
            })
            ->orderByDesc('offer_date')
            ->get(['id', 'offer_no', 'offer_date']);

        return response()->json(['status' => 'success', 'data' => $offers]);
    }

    public function getDateCorrectionData(Request $request)
    {
        $request->validate(['offer_id' => 'required|integer|exists:offers,id']);

        $samples = Sample::with([
                'offer:id,offer_no,offer_date',
                'preparations:id,sample_id,process_name,status,preparation_date,started_at,completed_at',
            ])
            ->where('offer_id', $request->offer_id)
            ->where(function ($query) {
                $query->whereNotNull('lab_accepted_at')
                    ->orWhereHas('preparations');
            })
            ->get();

        $rows = [];
        foreach ($samples as $sample) {
            $preparations = $sample->preparations->isNotEmpty()
                ? $sample->preparations
                : collect([null]);

            foreach ($preparations as $prep) {
                $rows[] = [
                    'sample_id' => $sample->id,
                    'preparation_id' => $prep?->id,
                    'barcode' => $sample->barcode,
                    'offer_no' => $sample->offer?->offer_no ?? '-',
                    'offer_date' => $sample->offer?->offer_date?->format('Y-m-d') ?? null,
                    'accepted_at' => $sample->accepted_at?->format('Y-m-d\\TH:i') ?? null,
                    'lab_accepted_at' => $sample->lab_accepted_at?->format('Y-m-d\\TH:i') ?? null,
                    'preparation_date' => ($prep?->preparation_date ?? $prep?->completed_at)?->format('Y-m-d\\TH:i') ?? null,
                    'started_at' => $prep?->started_at?->format('Y-m-d\\TH:i') ?? null,
                    'completed_at' => $prep?->completed_at?->format('Y-m-d\\TH:i') ?? null,
                    'process_name' => $prep?->process_name ?? 'Ön işlem kaydı yok',
                    'status' => $prep?->status ?? $sample->global_status ?? '-',
                ];
            }
        }

        return response()->json(['status' => 'success', 'data' => $rows]);
    }

    public function updateDateCorrection(Request $request)
    {
        $validated = $request->validate([
            'sample_id' => 'required|integer|exists:samples,id',
            'preparation_id' => 'nullable|integer|exists:sample_preparations,id',
            'lab_accepted_at' => 'nullable|date',
            'preparation_date' => 'nullable|date',
            'started_at' => 'nullable|date',
            'completed_at' => 'nullable|date',
        ]);

        DB::transaction(function () use ($validated) {
            $sample = Sample::with('offer')->findOrFail($validated['sample_id']);
            if (array_key_exists('lab_accepted_at', $validated)) {
                $sample->update(['lab_accepted_at' => $validated['lab_accepted_at']]);
            }

            if (!empty($validated['preparation_id'])) {
                $prep = SamplePreparation::where('sample_id', $sample->id)
                    ->findOrFail($validated['preparation_id']);
                $prep->update([
                    'preparation_date' => $validated['preparation_date'] ?? null,
                    'started_at' => $validated['started_at'] ?? null,
                    'completed_at' => $validated['completed_at'] ?? null,
                ]);
            }
        });

        return response()->json(['status' => 'success', 'message' => 'Tarih bilgileri güncellendi.']);
    }

    public function bulkUpdateDateCorrection(Request $request)
    {
        $validated = $request->validate([
            'offer_id' => 'required|integer|exists:offers,id',
            'lab_accepted_at' => 'nullable|date',
            'preparation_date' => 'nullable|date',
            'started_at' => 'nullable|date',
            'completed_at' => 'nullable|date',
        ]);

        $fields = collect(['lab_accepted_at', 'preparation_date', 'started_at', 'completed_at'])
            ->filter(fn ($field) => array_key_exists($field, $validated) && $validated[$field] !== null)
            ->all();

        if (empty($fields)) {
            return response()->json(['status' => 'error', 'message' => 'Toplu güncelleme için en az bir tarih seçin.'], 422);
        }

        $count = DB::transaction(function () use ($validated, $fields) {
            $samples = Sample::where('offer_id', $validated['offer_id'])
                ->where(function ($query) {
                    $query->whereNotNull('lab_accepted_at')->orWhereHas('preparations');
                })->get();

            foreach ($samples as $sample) {
                if (in_array('lab_accepted_at', $fields, true)) {
                    $sample->update(['lab_accepted_at' => $validated['lab_accepted_at']]);
                }
            }

            $sampleIds = $samples->pluck('id');
            $preparations = SamplePreparation::whereIn('sample_id', $sampleIds)->get();
            foreach ($preparations as $prep) {
                $update = [];
                foreach (['preparation_date', 'started_at', 'completed_at'] as $field) {
                    if (in_array($field, $fields, true)) {
                        $update[$field] = $validated[$field];
                    }
                }
                if ($update) $prep->update($update);
            }

            return $samples->count();
        });

        return response()->json([
            'status' => 'success',
            'message' => "{$count} numune ve bağlı ön işlem kayıtları güncellendi.",
        ]);
    }

    public function revertPreparation($id)
    {
        try {
            DB::beginTransaction();

            $prep = SamplePreparation::with(['sample.offer'])->findOrFail($id);
            $sample = $prep->sample;
            $processName = $prep->process_name;
            $offerNo = $sample->offer ? $sample->offer->offer_no : 'Belirtilmemiş';

            $logDescPrefix = "Teklif: {$offerNo} | Barkod: {$sample->barcode} numunesi {$processName} işlemi için";
            $movements = StockMovement::where('description', 'like', $logDescPrefix . '%')->get();

            foreach ($movements as $movement) {
                $qtyToRestore = abs($movement->quantity);
                
                $inv = Inventory::where('material_id', $movement->material_id)->orderBy('id', 'desc')->first();
                if ($inv) {
                    $inv->quantity += $qtyToRestore;
                    $inv->save();
                } else {
                    Inventory::create([
                        'material_id' => $movement->material_id,
                        'quantity' => $qtyToRestore,
                        'lot_number' => 'İADE-STOK',
                        'storage_location' => 'İptal İade Deposu'
                    ]);
                }
                
                $movement->delete(); 
            }

            $prep->delete();

            $otherPreps = SamplePreparation::where('sample_id', $sample->id)->where('status', 'Tamamlandı')->count();
            if ($otherPreps == 0) {
                $sample->update(['global_status' => 'Laboratuvara Alındı']);
            }

            SampleTransaction::create([
                'sample_id' => $sample->id,
                'user_id' => Auth::id(),
                'action_type' => 'PREP_REVERT',
                'from_location' => 'Analiz Sırası',
                'to_location' => 'Ön Hazırlık',
                'description' => "{$processName} işlemi İPTAL EDİLDİ. Stoklar (Lotlara) geri yüklendi."
            ]);

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Ön işlem iptal edildi ve stoklar fiziksel olarak iade edildi.']);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Hata: ' . $e->getMessage()], 500);
        }
    }

    public function revertAllPreparations($offerId)
    {
        try {
            DB::beginTransaction();

            $preps = SamplePreparation::with(['sample.offer'])
                ->where('status', 'Tamamlandı')
                ->whereHas('sample', function($q) use ($offerId) {
                    $q->where('offer_id', $offerId);
                })->get();

            if ($preps->isEmpty()) return response()->json(['status' => 'info', 'message' => 'Geri alınacak bir işlem bulunamadı.']);

            $count = 0;
            foreach ($preps as $prep) {
                $sample = $prep->sample;
                $processName = $prep->process_name;
                $offerNo = $sample->offer ? $sample->offer->offer_no : 'Belirtilmemiş';

                $logDescPrefix = "Teklif: {$offerNo} | Barkod: {$sample->barcode} numunesi {$processName} işlemi için";
                $movements = StockMovement::where('description', 'like', $logDescPrefix . '%')->get();
                
                foreach ($movements as $movement) {
                    $qtyToRestore = abs($movement->quantity);
                    
                    $inv = Inventory::where('material_id', $movement->material_id)->orderBy('id', 'desc')->first();
                    if ($inv) {
                        $inv->quantity += $qtyToRestore;
                        $inv->save();
                    } else {
                        Inventory::create([
                            'material_id' => $movement->material_id,
                            'quantity' => $qtyToRestore,
                            'lot_number' => 'İADE-STOK'
                        ]);
                    }
                    $movement->delete();
                }

                $prep->delete();

                $otherPreps = SamplePreparation::where('sample_id', $sample->id)->where('status', 'Tamamlandı')->count();
                if ($otherPreps == 0) {
                    $sample->update(['global_status' => 'Laboratuvara Alındı']);
                }

                SampleTransaction::create([
                    'sample_id' => $sample->id,
                    'user_id' => Auth::id(),
                    'action_type' => 'PREP_REVERT_ALL',
                    'from_location' => 'Analiz Sırası',
                    'to_location' => 'Ön Hazırlık',
                    'description' => "{$processName} işlemi TOPLU İPTAL EDİLDİ. Stoklar geri yüklendi."
                ]);
                $count++;
            }

            DB::commit();
            return response()->json(['status' => 'success', 'message' => "{$count} adet işlem topluca iptal edildi ve düşülen fiziksel kimyasallar iade edildi."]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Hata: ' . $e->getMessage()], 500);
        }
    }

    /**
     * A date, operator name, or assigned filter alone is not a weighing result.
     * Only real measurement fields may mark a field-equipment row complete.
     */
    private function hasFieldEquipmentMeasurements($value): bool
    {
        if (is_string($value)) {
            $value = json_decode($value, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                return false;
            }
        } elseif (is_object($value)) {
            $value = (array) $value;
        }

        if (!is_array($value)) {
            return false;
        }

        if (isset($value[0]['data']) && is_array($value[0]['data'])) {
            $value = $value[0]['data'];
        } elseif (isset($value['data']) && is_array($value['data'])) {
            $value = $value['data'];
        }

        $measurementKeys = [
            't1_ilk', 't2_ilk', 't3_ilk', 'ortalama_ilk', 'filtre_ilk',
            't1_son', 't2_son', 't3_son', 'ortalama_son', 'filtre_son',
            't1_kapsul', 't2_kapsul', 't3_kapsul', 'ortalama_kapsul', 'yikama_ilk',
            't1_kapsul_son', 't2_kapsul_son', 't3_kapsul_son', 'ortalama_kapsul_son', 'yikama_son',
        ];

        foreach ($measurementKeys as $key) {
            if (!array_key_exists($key, $value) || $value[$key] === null) {
                continue;
            }

            if (is_scalar($value[$key]) && trim((string) $value[$key]) !== '') {
                return true;
            }
        }

        return false;
    }

    public function fieldEquipmentIndex()
    {
        $allOffers = \App\Models\Offer::with([
            'items.parameter', 
            'samples.workOrders.result'
        ])->orderBy('id', 'desc')->get();

        $filteredOffers = collect();

        foreach ($allOffers as $offer) {
            $totalWeighingParams = 0;
            $filledWeighingParams = 0;
            $hasTargetParam = false;
            
            $usedFilterNumbers = [];

            if ($offer->items && $offer->items->count() > 0) {
                foreach ($offer->items as $item) {
                    $pName = $item->parameter->name ?? '';
                    if (preg_match('/toz|partikül|epa|ağır metal/ui', $pName)) {
                        $hasTargetParam = true;
                        break;
                    }
                }
            }

            if (!$hasTargetParam && $offer->samples && $offer->samples->count() > 0) {
                foreach ($offer->samples as $sample) {
                    $workOrders = $sample->workOrders ?? []; 
                    foreach ($workOrders as $wo) {
                        $pName = $wo->param_name ?? ($wo->parameter->name ?? '');
                        if (preg_match('/toz|partikül|epa|ağır metal/ui', $pName)) {
                            $hasTargetParam = true;
                            break 2; 
                        }
                    }
                }
            }

            if ($hasTargetParam) {
                if ($offer->samples && $offer->samples->count() > 0) {
                    foreach ($offer->samples as $sample) {
                        $fieldData = is_string($sample->field_data) ? json_decode($sample->field_data, true) : $sample->field_data;
                        if (is_array($fieldData) && isset($fieldData['field_equipment'])) {
                            foreach ($fieldData['field_equipment'] as $paramId => $jsonVal) {
                                $parsed = is_string($jsonVal) ? json_decode($jsonVal, true) : $jsonVal;
                                $stockData = isset($parsed[0]['data']) ? $parsed[0]['data'] : $parsed;
                                if (is_array($stockData) && !empty($stockData['filtre_no'])) {
                                    $usedFilterNumbers[] = $stockData['filtre_no'];
                                }
                            }
                        }

                        $workOrders = $sample->workOrders ?? [];
                        $sampleFieldData = $sample->field_data;
                        if (is_string($sampleFieldData)) {
                            $sampleFieldData = json_decode($sampleFieldData, true) ?: [];
                        }
                        $savedFieldEquipment = is_array($sampleFieldData)
                            ? ($sampleFieldData['field_equipment'] ?? [])
                            : [];

                        foreach ($workOrders as $wo) {
                            $pName = $wo->param_name ?? ($wo->parameter->name ?? '');
                            if (preg_match('/toz|partikül|epa|ağır metal/ui', $pName)) {
                                $totalWeighingParams++;

                                $paramId = $wo->param_id ?? $wo->parameter_id ?? $wo->scope_parameter_id ?? optional($wo->parameter)->id;
                                $resultValue = $wo->result->result_value ?? $wo->result_value ?? null;
                                $legacyValue = $paramId ? ($savedFieldEquipment[(string) $paramId] ?? null) : null;
                                $resVal = $this->resolveFieldEquipmentSavedValue($resultValue, $legacyValue);

                                if ($this->hasFieldEquipmentMeasurements($resVal)) {
                                    $filledWeighingParams++;
                                }

                                $parsedRes = json_decode($resVal, true);
                                $stockDataRes = isset($parsedRes[0]['data']) ? $parsedRes[0]['data'] : $parsedRes;
                                if (is_array($stockDataRes) && !empty($stockDataRes['filtre_no'])) {
                                    $usedFilterNumbers[] = $stockDataRes['filtre_no'];
                                }
                            }
                        }
                    }

                    if ($totalWeighingParams > 0 && $totalWeighingParams === $filledWeighingParams) {
                        $offer->weighing_status = 'Tamamlanan';
                    } else {
                        $offer->weighing_status = 'Devam Eden';
                    }
                } else {
                    $offer->weighing_status = 'Numune Yok';
                }

                $offer->searchable_filters = implode(' ', array_unique($usedFilterNumbers));
                $filteredOffers->push($offer);
            }
        }

        $offers = $filteredOffers;

        return view('admin.sample_preparations.field_equipment.index', compact('offers'));
    }

    public function fieldEquipmentReportOfferSuggestions(Request $request)
    {
        $query = trim((string) $request->query('q', ''));
        if (mb_strlen($query) < 2) {
            return response()->json([]);
        }

        $escapedQuery = addcslashes($query, '%_\\');
        $offers = Offer::query()
            ->select(['id', 'offer_no'])
            ->where('offer_no', 'like', '%' . $escapedQuery . '%')
            ->orderByRaw('CASE WHEN offer_no = ? THEN 0 WHEN offer_no LIKE ? THEN 1 ELSE 2 END', [$query, '%' . $escapedQuery])
            ->orderBy('offer_no')
            ->limit(15)
            ->get();

        return response()->json($offers->map(fn ($offer) => [
            'id' => (int) $offer->id,
            'offer_no' => (string) $offer->offer_no,
        ])->values());
    }

    public function fieldEquipmentReport(Request $request)
    {
        $offerSearch = trim((string) $request->query('offer_no', ''));
        $barcodeSearch = trim((string) $request->query('barcode', ''));
        $parameterSearch = trim((string) $request->query('parameter', ''));
        $apSearch = trim((string) $request->query('ap_filter', ''));
        $statusFilter = (string) $request->query('status', 'all');
        $allowedStatuses = ['incomplete', 'missing', 'partial', 'complete', 'all'];
        if (!in_array($statusFilter, $allowedStatuses, true)) {
            $statusFilter = 'all';
        }

        $reportRows = collect();
        $statusCounts = ['missing' => 0, 'partial' => 0, 'complete' => 0];
        $apOptions = collect();
        $tooBroad = false;
        $offerSearchActive = mb_strlen($offerSearch) >= 3;
        $barcodeSearchActive = mb_strlen($barcodeSearch) >= 4;
        $shortSearchProvided = ($offerSearch !== '' && !$offerSearchActive)
            || ($barcodeSearch !== '' && !$barcodeSearchActive);
        $searched = ($offerSearchActive || $barcodeSearchActive) && !$shortSearchProvided;
        $matchedOffers = collect();

        // Partial offer fragments (e.g. 995) are supported; broad matches are capped.
        if ($searched && $offerSearchActive) {
            $offerQuery = Offer::query()
                ->select(['id', 'offer_no'])
                ->orderBy('offer_no');
            if (Offer::where('offer_no', $offerSearch)->exists()) {
                $offerQuery->where('offer_no', $offerSearch);
            } else {
                $offerQuery->where('offer_no', 'like', '%' . addcslashes($offerSearch, '%_\\') . '%');
            }
            $matchedOffers = $offerQuery->limit(11)->get();

            // Make users narrow broad fragments (e.g. just a year) before loading detail rows.
            if ($matchedOffers->count() > 10) {
                $tooBroad = true;
            }
        }

        if ($searched && !$tooBroad) {
            $samplesQuery = Sample::query()
                ->with([
                    'offer:id,offer_no',
                    'workOrders.parameter:id,name,analysis_methods',
                    'workOrders.method:id,code,name',
                    'workOrders.result:id,analysis_work_order_id,result_value',
                    'offer.items.parameter:id,name,analysis_methods',
                ]);
            if ($offerSearchActive) {
                $samplesQuery->whereIn('offer_id', $matchedOffers->pluck('id'));
            }
            if ($barcodeSearchActive) {
                if (substr_count($barcodeSearch, '-') >= 4) {
                    $samplesQuery->where('barcode', $barcodeSearch);
                } else {
                    $samplesQuery->where('barcode', 'like', '%' . addcslashes($barcodeSearch, '%_\\') . '%');
                }
            }
            $samples = $samplesQuery
                ->orderBy('offer_id')
                ->orderBy('barcode')
                ->get();

            $measurementData = function ($value): array {
                if (is_string($value)) {
                    $value = json_decode($value, true);
                } elseif (is_object($value)) {
                    $value = (array) $value;
                }
                if (!is_array($value)) {
                    return [];
                }
                if (isset($value[0]['data']) && is_array($value[0]['data'])) {
                    return $value[0]['data'];
                }
                if (isset($value['data']) && is_array($value['data'])) {
                    return $value['data'];
                }
                return $value;
            };

            $extractApTags = static function (string $value): array {
                preg_match_all('/(EPA\s*(?:Metot\s*)?\d+[A-Za-z]*|TS\s*ISO\s*\d+|TS\s*EN\s*[\d\-]+|Metot\s*\d+|SM\s*\d+[A-Z]*|CEN\/TS\s*\d+)/ui', $value, $matches);
                return collect($matches[0] ?? [])
                    ->map(fn ($tag) => mb_strtoupper(preg_replace('/\s+/', ' ', trim($tag)), 'UTF-8'))
                    ->unique()
                    ->values()
                    ->all();
            };

            $makeReportRow = function ($sample, string $parameterName, $parameterId, $workOrderStatus, $resultValue, bool $isEpa40, array $apTags = []) use ($measurementData) {
                $fieldData = $sample->field_data;
                if (is_string($fieldData)) {
                    $fieldData = json_decode($fieldData, true) ?: [];
                }
                $savedFields = is_array($fieldData) ? ($fieldData['field_equipment'] ?? []) : [];
                $legacyValue = $parameterId ? ($savedFields[(string) $parameterId] ?? null) : null;
                $resolvedValue = $this->resolveFieldEquipmentSavedValue($resultValue, $legacyValue);
                $values = $measurementData($resolvedValue);

                $requiredFields = ['filtre_ilk', 'filtre_son'];
                $fieldLabels = [
                    'filtre_ilk' => 'İlk tartım ortalaması',
                    'filtre_son' => 'Son tartım ortalaması',
                ];
                if (!$isEpa40) {
                    $requiredFields[] = 'yikama_ilk';
                    $requiredFields[] = 'yikama_son';
                    $fieldLabels['yikama_ilk'] = 'Kapsül ilk tartım ortalaması';
                    $fieldLabels['yikama_son'] = 'Kapsül son tartım ortalaması';
                }

                $missing = [];
                foreach ($requiredFields as $key) {
                    $value = $values[$key] ?? null;
                    if (!is_scalar($value) || trim((string) $value) === '') {
                        $missing[] = $fieldLabels[$key];
                    }
                }

                $hasAnyMeasurement = $this->hasFieldEquipmentMeasurements($resolvedValue);
                $state = empty($missing) ? 'complete' : ($hasAnyMeasurement ? 'partial' : 'missing');

                return [
                    'offer_id' => (int) $sample->offer_id,
                    'offer_no' => (string) ($sample->offer->offer_no ?? ''),
                    'barcode' => (string) ($sample->barcode ?? ''),
                    'parameter' => $parameterName,
                    'parameter_id' => $parameterId,
                    'ap_tags' => $apTags,
                    'is_epa40' => $isEpa40,
                    'work_order_status' => (string) ($workOrderStatus ?? 'İş emri yok'),
                    'state' => $state,
                    'missing' => $missing,
                    'filter_no' => (string) ($values['filtre_no'] ?? ''),
                    'first' => array_intersect_key($values, array_flip(['nem_ilk', 'sicaklik_ilk', 't1_ilk', 't2_ilk', 't3_ilk', 'filtre_ilk', 'tarih_ilk'])),
                    'last' => array_intersect_key($values, array_flip(['nem_son', 'sicaklik_son', 't1_son', 't2_son', 't3_son', 'filtre_son', 'tarih_son'])),
                    'capsule_first' => array_intersect_key($values, array_flip(['nem_kapsul', 'sicaklik_kapsul', 't1_kapsul', 't2_kapsul', 't3_kapsul', 'yikama_ilk', 'tarih_kapsul'])),
                    'capsule_last' => array_intersect_key($values, array_flip(['nem_kapsul_son', 'sicaklik_kapsul_son', 't1_kapsul_son', 't2_kapsul_son', 't3_kapsul_son', 'yikama_son', 'tarih_kapsul_son'])),
                    'date_map' => [
                        'ilk' => $values['tarih_ilk'] ?? null,
                        'son' => $values['tarih_son'] ?? null,
                        'kapsul_ilk' => $values['tarih_kapsul'] ?? null,
                        'kapsul_son' => $values['tarih_kapsul_son'] ?? null,
                    ],
                    'differences' => [],
                    'dates' => array_filter([
                        $values['tarih_ilk'] ?? null,
                        $values['tarih_son'] ?? null,
                        $values['tarih_kapsul'] ?? null,
                        $values['tarih_kapsul_son'] ?? null,
                    ]),
                    'operator' => (string) ($values['tartimi_yapan'] ?? ''),
                ];
            };

            foreach ($samples as $sample) {
                $coveredParameterIds = [];
                foreach ($sample->workOrders as $workOrder) {
                    $parameter = $workOrder->parameter;
                    $method = $workOrder->method;
                    $parameterName = trim((string) (
                        $workOrder->param_name
                        ?? $workOrder->parameter_name
                        ?? optional($parameter)->name
                        ?? ''
                    ));
                    $searchText = $parameterName . ' ' . trim(implode(' ', array_filter([
                        optional($method)->code,
                        optional($method)->name,
                        optional($parameter)->analysis_methods,
                    ])));

                    if (!preg_match('/toz|partikül|epa|ağır metal|emisyon/ui', $searchText)) {
                        continue;
                    }

                    $parameterId = $workOrder->scope_parameter_id ?? optional($parameter)->id;
                    if ($parameterId) {
                        $coveredParameterIds[(string) $parameterId] = true;
                    }
                    $assignedMethodText = trim(implode(' ', array_filter([
                        $workOrder->method_name ?? null,
                        optional($method)->code,
                        optional($method)->name,
                    ])));
                    $apTags = $extractApTags($assignedMethodText);
                    if (empty($apTags)) {
                        $apTags = $extractApTags((string) ($sample->analysis_summary ?? ''))
                            ?: $extractApTags($searchText);
                    }
                    $reportRows->push($makeReportRow(
                        $sample,
                        $parameterName !== '' ? $parameterName : 'Emisyon parametresi',
                        $parameterId,
                        $workOrder->status,
                        optional($workOrder->result)->result_value ?? null,
                        (bool) preg_match('/epa\s*[- ]?40/ui', $searchText) || in_array('EPA 40', $apTags, true),
                        $apTags
                    ));
                }

                // Fall back to offer parameters only when no work orders exist.
                if ($sample->workOrders->isEmpty()) {
                    foreach ($sample->offer->items ?? [] as $offerItem) {
                        $parameter = $offerItem->parameter;
                        $parameterId = optional($parameter)->id;
                        $parameterName = trim((string) (optional($parameter)->name ?? ''));
                        $searchText = $parameterName . ' ' . (string) (optional($parameter)->analysis_methods ?? '');
                        if (!preg_match('/toz|partikül|epa|ağır metal|emisyon/ui', $searchText)) {
                            continue;
                        }
                        $summaryTags = $extractApTags((string) ($sample->analysis_summary ?? ''));
                        $offerMethodTags = $extractApTags($searchText);
                        if (!empty($summaryTags) && !empty($offerMethodTags)
                            && empty(array_intersect($summaryTags, $offerMethodTags))) {
                            continue;
                        }
                        $apTags = $summaryTags ?: $offerMethodTags;
                        $reportRows->push($makeReportRow(
                            $sample,
                            $parameterName !== '' ? $parameterName : 'Emisyon parametresi',
                            $parameterId,
                            'İş emri yok',
                            null,
                            (bool) preg_match('/epa\s*[- ]?40/ui', $searchText) || in_array('EPA 40', $apTags, true),
                            $apTags
                        ));
                    }
                }
            }
        }

        $parameterOptions = $reportRows->pluck('parameter')
            ->filter(fn ($name) => is_string($name) && trim($name) !== '')
            ->unique()
            ->sort()
            ->values();
        $apOptions = $reportRows->flatMap(fn (array $row) => $row['ap_tags'] ?? [])
            ->filter(fn ($tag) => is_string($tag) && trim($tag) !== '')
            ->unique()
            ->sort()
            ->values();
        if ($parameterSearch !== '' && !$parameterOptions->contains($parameterSearch)) {
            $parameterSearch = '';
        }
        if ($apSearch !== '' && !$apOptions->contains($apSearch)) {
            $apSearch = '';
        }

        $parameterRows = $reportRows->filter(function (array $row) use ($parameterSearch, $apSearch) {
            $parameterMatches = $parameterSearch === '' || $row['parameter'] === $parameterSearch;
            $apMatches = $apSearch === '' || in_array($apSearch, $row['ap_tags'] ?? [], true);
            return $parameterMatches && $apMatches;
        })->values();

        $statusCounts = ['missing' => 0, 'partial' => 0, 'complete' => 0];
        foreach ($parameterRows as $row) {
            $statusCounts[$row['state']]++;
        }

        $visibleRows = $parameterRows->filter(function (array $row) use ($statusFilter) {
            if ($statusFilter === 'all') return true;
            if ($statusFilter === 'incomplete') return $row['state'] !== 'complete';
            return $row['state'] === $statusFilter;
        })->values();

        $perPage = 50;
        $currentPage = max(1, (int) $request->query('page', 1));
        $reportRows = new \Illuminate\Pagination\LengthAwarePaginator(
            $visibleRows->forPage($currentPage, $perPage)->values(),
            $visibleRows->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('admin.sample_preparations.field_equipment.report', [
            'reportRows' => $reportRows,
            'statusCounts' => $statusCounts,
            'offerSearch' => $offerSearch,
            'barcodeSearch' => $barcodeSearch,
            'parameterSearch' => $parameterSearch,
            'parameterOptions' => $parameterOptions,
            'apSearch' => $apSearch,
            'apOptions' => $apOptions,
            'statusFilter' => $statusFilter,
            'searched' => $searched,
            'shortSearchProvided' => $shortSearchProvided,
            'tooBroad' => $tooBroad,
        ]);
    }

    public function filterSearchPopup(Request $request)
    {
        return view('admin.sample_preparations.filter_stock.search_popup', [
            'methodId' => $request->query('method_id'),
            'methodName' => $request->query('method_name'),
        ]);
    }

    public function fieldEquipmentDetails($offer_id)
    {
        $offer = \App\Models\Offer::with([
            'samples.workOrders.parameter',
            'samples.workOrders.method',
            'samples.workOrders.result'
        ])->find($offer_id);

        if (!$offer) {
            return response()->json([
                'status' => 'error',
                'message' => 'Teklif bulunamadı!'
            ], 404);
        }

        $targetSamples = [];

        foreach ($offer->samples ?? [] as $sample) {
            $targetWorkOrders = [];
            $sampleFieldData = $sample->field_data;
            if (is_string($sampleFieldData)) {
                $sampleFieldData = json_decode($sampleFieldData, true) ?: [];
            }
            $savedFieldEquipment = is_array($sampleFieldData)
                ? ($sampleFieldData['field_equipment'] ?? [])
                : [];

            foreach ($sample->workOrders ?? [] as $wo) {
                $parameter = $wo->parameter;
                $method = $wo->method;
                $result = $wo->result;

                $paramName = $wo->param_name
                    ?? $wo->parameter_name
                    ?? optional($parameter)->name
                    ?? $wo->name
                    ?? '';

                $paramId = $wo->param_id
                    ?? $wo->parameter_id
                    ?? $wo->scope_parameter_id
                    ?? optional($parameter)->id
                    ?? '';

                $methodId = $wo->method_id
                    ?? $wo->analysis_method_id
                    ?? $wo->method_used
                    ?? optional($method)->id
                    ?? '';

                $methodName = $wo->method_name
                    ?? (optional($method)->code . ' - ' . optional($method)->name);

                $targetWorkOrders[] = [
                    'wo_id' => $wo->id,
                    'param_id' => $paramId,
                    'param_name' => trim($paramName),
                    'method_id' => $methodId,
                    'method_name' => trim($methodName, ' -'),
                    'result_value' => $this->resolveFieldEquipmentSavedValue(
                        optional($result)->result_value ?? $wo->result_value ?? null,
                        $savedFieldEquipment[(string) $paramId] ?? null
                    ),
                ];
            }

            $analysisSummary = $sample->analysis_summary
                ?? $sample->analysis_name
                ?? $sample->description
                ?? '';

            if (count($targetWorkOrders) > 0 || !empty($analysisSummary)) {
                $targetSamples[] = [
                    'sample_id' => $sample->id,
                    'barcode' => $sample->barcode,
                    'description' => $sample->description ?? '',
                    'analysis_summary' => $analysisSummary,
                    'work_orders' => $targetWorkOrders,
                ];
            }
        }

        return response()->json([
            'status' => 'success',
            'offer_no' => $offer->offer_no,
            'samples' => $targetSamples,
        ]);
    }

    /**
     * Return the newest valid field-equipment JSON while preserving legacy data.
     */
    private function resolveFieldEquipmentSavedValue($workOrderValue, $legacyValue): string
    {
        $decodedCandidates = [];

        // samples.field_data.field_equipment is the canonical write target; prefer it over stale AnalysisResult JSON.
        foreach ([$legacyValue, $workOrderValue] as $candidate) {
            if (is_string($candidate)) {
                if (trim($candidate) === '') {
                    continue;
                }

                $candidate = json_decode($candidate, true);
                if (json_last_error() !== JSON_ERROR_NONE) {
                    continue;
                }
            } elseif (is_object($candidate)) {
                $candidate = (array) $candidate;
            }

            if (is_array($candidate) && $candidate !== []) {
                $decodedCandidates[] = $candidate;
                if ($this->hasFieldEquipmentMeasurements($candidate)) {
                    return json_encode(
                        $candidate,
                        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
                    ) ?: '{}';
                }
            }
        }

        // Keep metadata-only values visible if no actual measurements exist.
        return isset($decodedCandidates[0])
            ? (json_encode($decodedCandidates[0], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '{}')
            : '{}';
    }

    public function fieldEquipmentBarcode(Request $request, $offer_id)
    {
        $barcode = trim((string) $request->input('barcode', ''));
        $perPage = min(max((int) $request->input('per_page', 10), 1), 1000);
        $parameterId = trim((string) $request->input('parameter_id', ''));
        $columnBarcode = trim((string) $request->input('column_barcode', ''));
        $columnParameter = trim((string) $request->input('column_parameter', ''));
        $status = trim((string) $request->input('status', 'all'));
        $sortBy = (string) $request->input('sort_by', 'barcode');
        $sortDir = strtolower((string) $request->input('sort_dir', 'asc')) === 'desc' ? 'desc' : 'asc';
        $page = max((int) $request->input('page', 1), 1);

        $offerForItems = \App\Models\Offer::with(['items.parameter'])->find($offer_id);
        $items = collect(optional($offerForItems)->items ?? []);
        
        $filteredItems = $items->filter(function ($item) {
            $parameter = $item->parameter;
            $pName = (string) (optional($parameter)->name ?? '');
            $methods = (string) (optional($parameter)->analysis_methods ?? '');
            $combined = $pName . ' ' . $methods;

            // Hedef bilgi parametre adında veya analiz metotları alanında bulunabilir.
            // Örnek: "Toz" + "... EPA 5 EPA 17".
            return preg_match('/toz|partikül|epa|ağır metal/ui', $combined);
        });

        $samplesQuery = \App\Models\Sample::query()
            ->select(['id', 'offer_id', 'barcode', 'description', 'analysis_summary', 'field_data'])
            ->where('offer_id', $offer_id)
            ->where('barcode', 'like', '%' . $barcode . '%')
            ->when($columnBarcode !== '', function ($query) use ($columnBarcode) {
                $query->where('barcode', 'like', '%' . $columnBarcode . '%');
            });

        if ($status === 'filled') {
            $samplesQuery->whereNotNull('field_data')->where('field_data', '!=', '');
        } elseif ($status === 'waiting') {
            $samplesQuery->where(function ($query) {
                $query->whereNull('field_data')
                    ->orWhere('field_data', '')
                    ->orWhere('field_data', '{}');
            });
        }

        // 1. GÜNCELLEME: Tüm ilişkileri (WorkOrders ve alt parametreler) dahil ediyoruz
        $allSamples = $samplesQuery->with([
            'offer.items.parameter',
            'workOrders.method',
            'workOrders.parameter',
            'workOrders.result',
        ])->get();

        $offer = $allSamples->first()->offer ?? $offerForItems;

        $extractedMethods = [];
        
        // --- ADIM 1: TEKLİF KALEMLERİNDEN PARAMETRELERİ ÇEK (Eski Mantık) ---
        foreach ($filteredItems as $item) {
            $pName = (string) optional($item->parameter)->name;
            $methodsStr = (string) optional($item->parameter)->analysis_methods;
            $combined = $pName . ' ' . $methodsStr;

            preg_match_all('/(EPA\s*(?:Metot\s*)?\d+[A-Za-z]*|TS\s*ISO\s*\d+|TS\s*EN\s*[\d\-]+|Metot\s*\d+|SM\s*\d+[A-Z]*|CEN\/TS\s*\d+)/ui', $combined, $matches);

            if (!empty($matches[0])) {
                foreach ($matches[0] as $match) {
                    $cleanMatch = preg_replace('/\s+/', ' ', trim($match)); 
                    $cleanMatch = mb_strtoupper($cleanMatch, 'UTF-8');
                    $extractedMethods[$cleanMatch] = $cleanMatch;
                }
            } else {
                $cleanName = trim(preg_replace('/—.*/', '', $pName));
                $cleanName = trim(preg_replace('/-.*/', '', $cleanName));
                if(!empty($cleanName)) {
                    $extractedMethods[$cleanName] = $cleanName;
                }
            }
        }

        // --- ADIM 2: EKSİK OLAN KISIM BURASIYDI! İŞ EMİRLERİNDEN (WORK ORDERS) PARAMETRELERİ ÇEKİP DROPDOWN'A EKLİYORUZ ---
        foreach ($allSamples as $sample) {
            if ($sample->workOrders && $sample->workOrders->count() > 0) {
                foreach ($sample->workOrders as $wo) {
                    $parameter = $wo->parameter;
                    $pName = (string) (
                        $wo->param_name
                        ?? $wo->parameter_name
                        ?? optional($parameter)->name
                        ?? ''
                    );

                    $methodsStr = trim(implode(' ', array_filter([
                        $wo->method_name ?? null,
                        optional($wo->method)->code ?? null,
                        optional($wo->method)->name ?? null,
                        optional($parameter)->analysis_methods ?? null,
                    ])));

                    $combined = $pName . ' ' . $methodsStr;

                    // Metot adı param_name yerine method_name veya ilişkili
                    // parametrenin analysis_methods alanında tutulabilir.
                    if (!preg_match('/toz|partikül|epa|ağır metal/ui', $combined)) {
                        continue;
                    }

                    preg_match_all('/(EPA\s*(?:Metot\s*)?\d+[A-Za-z]*|TS\s*ISO\s*\d+|TS\s*EN\s*[\d\-]+|Metot\s*\d+|SM\s*\d+[A-Z]*|CEN\/TS\s*\d+)/ui', $combined, $matches);

                    if (!empty($matches[0])) {
                        foreach ($matches[0] as $match) {
                            $cleanMatch = mb_strtoupper(preg_replace('/\s+/', ' ', trim($match)), 'UTF-8');
                            $extractedMethods[$cleanMatch] = $cleanMatch;
                        }
                    } else {
                        $cleanName = trim(preg_replace('/-.*/', '', preg_replace('/—.*/', '', $pName)));
                        if(!empty($cleanName)) {
                            $extractedMethods[$cleanName] = $cleanName;
                        }
                    }
                }
            }
        }
        
        ksort($extractedMethods); 
        $parameters = collect($extractedMethods)->values()->map(function($val) {
            return ['id' => $val, 'name' => $val];
        })->toArray();

        $normalizeMethodToken = static function (string $value): string {
            return mb_strtoupper(trim(preg_replace('/\s+/', ' ', $value)), 'UTF-8');
        };
        $matchesSelectedMethod = static function (string $value, string $selected) use ($normalizeMethodToken): bool {
            $selected = $normalizeMethodToken($selected);
            if ($selected === '') return true;

            preg_match_all('/(EPA\s*(?:Metot\s*)?\d+[A-Za-z]*|TS\s*ISO\s*\d+|TS\s*EN\s*[\d\-]+|Metot\s*\d+|SM\s*\d+[A-Z]*|CEN\/TS\s*\d+)/ui', $value, $matches);
            foreach ($matches[0] ?? [] as $match) {
                if ($normalizeMethodToken($match) === $selected) return true;
            }

            return empty($matches[0]) && $normalizeMethodToken($value) === $selected;
        };

        // --- ADIM 3: NUMUNELERİ TABLO İÇİN HAZIRLAMA (WORK ORDER BAZLI) ---
        $payloadSamples = [];

        foreach ($allSamples as $sample) {
            $summary = trim((string) ($sample->analysis_summary ?? $sample->description ?? ''));

            $fieldData = $sample->field_data;
            if (is_string($fieldData)) {
                $fieldData = json_decode($fieldData, true) ?: [];
            }
            $fieldData = is_array($fieldData) ? $fieldData : [];
            $savedFields = is_array($fieldData['field_equipment'] ?? null)
                ? $fieldData['field_equipment']
                : [];

            $workOrders = [];

            // Eğer numuneye ait iş emri (Work Order) varsa doğrudan onu listele
            if ($sample->workOrders && $sample->workOrders->count() > 0) {
                foreach ($sample->workOrders as $wo) {
                    $parameter = $wo->parameter;
                    $pName = (string) (
                        $wo->param_name
                        ?? $wo->parameter_name
                        ?? optional($parameter)->name
                        ?? ''
                    );

                    $woMethodText = trim(implode(' ', array_filter([
                        $wo->method_name ?? null,
                        optional($wo->method)->code ?? null,
                        optional($wo->method)->name ?? null,
                        optional($parameter)->analysis_methods ?? null,
                    ])));

                    $workOrderSearchText = $pName . ' ' . $woMethodText;

                    if (!preg_match('/toz|partikül|epa|ağır metal/ui', $workOrderSearchText)) {
                        continue;
                    }

                    $fullParamString = $workOrderSearchText;
                    
                    // Modal içindeki dropdown'dan parametre seçildiyse eşleşmeyi kontrol et
                    if ($parameterId !== '') {
                        if ($normalizeMethodToken($pName) !== $normalizeMethodToken($parameterId) && 
                            !$matchesSelectedMethod($fullParamString, $parameterId)) {
                            continue;
                        }
                    }

                    $paramId = $wo->param_id ?? $wo->parameter_id ?? $wo->scope_parameter_id ?? optional($parameter)->id;
                    if (!$paramId) continue;

                    $savedValue = $this->resolveFieldEquipmentSavedValue(
                        optional($wo->result)->result_value ?? $wo->result_value ?? null,
                        $savedFields[(string) $paramId] ?? null
                    );

                    $workOrders[] = [
                        'wo_id' => $wo->id,
                        'offer_item_id' => null,
                        'param_id' => $paramId,
                        'param_name' => trim($pName),
                        'method_id' => $wo->method_id ?? $wo->analysis_method_id ?? $wo->method_used ?? optional($wo->method)->id,
                        'method_name' => $wo->method_name ?? (optional($wo->method)->code . ' - ' . optional($wo->method)->name),
                        'result_value' => $savedValue ?: '{}',
                        'storage_type' => 'sample.field_data',
                    ];
                }
            } else {
                // İş emri yoksa teklif kalemlerinden eşleşme ara.
                // EPA 5, "... EPA 5 EPA 17" gibi uzun bir metot listesinin
                // içindeki ayrı bir token olarak değerlendirilir.
                $matchedItems = $filteredItems->filter(function ($item) use (
                    $summary,
                    $parameterId,
                    $matchesSelectedMethod,
                    $normalizeMethodToken
                ) {
                    $parameter = $item->parameter;
                    $methods = (string) optional($parameter)->analysis_methods;
                    $parameterName = (string) optional($parameter)->name;
                    $fullParamString = trim($parameterName . ' ' . $methods);

                    if ($parameterId !== '') {
                        if ($normalizeMethodToken($parameterName) === $normalizeMethodToken($parameterId)) {
                            return true;
                        }

                        $summaryHasExplicitMethod = preg_match(
                            '/(EPA\s*(?:Metot\s*)?\d+[A-Za-z]*|TS\s*ISO\s*\d+|TS\s*EN\s*[\d\-]+|Metot\s*\d+|SM\s*\d+[A-Z]*|CEN\/TS\s*\d+)/ui',
                            $summary
                        ) === 1;

                        if ($summaryHasExplicitMethod) {
                            return $matchesSelectedMethod($fullParamString, $parameterId)
                                && $matchesSelectedMethod($summary, $parameterId);
                        }

                        return $matchesSelectedMethod($fullParamString, $parameterId);
                    }

                    if ($summary === '') {
                        return true;
                    }

                    // Standart EPA/TS/SM/CEN metotları için token eşleşmesi.
                    if ($matchesSelectedMethod($fullParamString, $summary)) {
                        return true;
                    }

                    // Eski ve standart dışı kayıtlar için normalize edilmiş
                    // metin eşleşmesini koru.
                    $summaryNormalized = $normalizeMethodToken($summary);
                    $fullNormalized = $normalizeMethodToken($fullParamString);
                    $parameterNormalized = $normalizeMethodToken($parameterName);

                    return str_contains($fullNormalized, $summaryNormalized)
                        || str_contains($parameterNormalized, $summaryNormalized);
                });

                if ($parameterId === '' && $matchedItems->isEmpty() && $filteredItems->count() === 1) {
                    $matchedItems = $filteredItems;
                }

                foreach ($matchedItems as $item) {
                    $parameter = $item->parameter;
                    $paramId = $item->scope_parameter_id ?? optional($parameter)->id;
                    if (!$paramId) continue;

                    $savedValue = $savedFields[(string) $paramId] ?? '{}';
                    if (is_array($savedValue)) {
                        $savedValue = json_encode($savedValue, JSON_UNESCAPED_UNICODE);
                    }

                    $workOrders[] = [
                        'wo_id' => null, 
                        'offer_item_id' => $item->id,
                        'param_id' => $paramId,
                        'param_name' => $summary !== '' ? $summary : (optional($parameter)->name ?? ''),
                        'method_id' => null,
                        'method_name' => optional($parameter)->analysis_methods ?? '',
                        'result_value' => $savedValue ?: '{}',
                        'storage_type' => 'sample.field_data',
                    ];
                }
            }

            if (!empty($workOrders)) {
                $payloadSamples[] = [
                    'sample_id' => $sample->id,
                    'barcode' => $sample->barcode,
                    'description' => $sample->description ?? '',
                    'analysis_summary' => $summary,
                    'work_orders' => $workOrders,
                ];
            }
        }

        if ($columnParameter !== '') {
            $payloadSamples = array_filter($payloadSamples, function($ps) use ($columnParameter) {
                $match = false;
                foreach($ps['work_orders'] as $wo) {
                    if (stripos($wo['param_name'], $columnParameter) !== false) {
                        $match = true;
                        break;
                    }
                }
                return $match || stripos($ps['analysis_summary'], $columnParameter) !== false;
            });
        }

        usort($payloadSamples, function($a, $b) use ($sortBy, $sortDir) {
            $valA = $sortBy === 'parameter' ? $a['analysis_summary'] : $a['barcode'];
            $valB = $sortBy === 'parameter' ? $b['analysis_summary'] : $b['barcode'];
            return $sortDir === 'asc' ? strnatcmp($valA, $valB) : strnatcmp($valB, $valA);
        });

        $total = count($payloadSamples);
        $pagedSamples = array_slice($payloadSamples, ($page - 1) * $perPage, $perPage);

        if ($total === 0) {
            return response()->json([
                'status' => 'empty',
                'message' => 'Bu teklifte kriterlere uyan kayıt bulunamadı.'
            ]);
        }

        return response()->json([
            'status' => 'success',
            'offer_no' => optional($offer)->offer_no,
            'parameters' => $parameters,
            'samples' => array_values($pagedSamples),
            'matched_count' => $total,
            'pagination' => [
                'current_page' => $page,
                'last_page' => ceil($total / $perPage),
                'per_page' => $perPage,
                'total' => $total,
                'from' => $total > 0 ? (($page - 1) * $perPage) + 1 : 0,
                'to' => $total > 0 ? min($page * $perPage, $total) : 0,
            ],
        ]);
    }

    public function saveFilterStock(Request $request)
{
    $validated = $request->validate([
        'method_id' => [
            'required',
            'integer',
            'exists:analysis_methods,id',
        ],

        'tartim_tarihi' => [
            'nullable',
            'date',
        ],

        'tartimi_yapan' => [
            'nullable',
            'string',
            'max:255',
        ],

        'filters' => [
            'required',
            'array',
        ],

        'filters.*.filter_no' => [
            'nullable',
            'string',
            'max:100',
        ],

        'filters.*.nem_ilk' => [
            'nullable',
            'string',
            'max:50',
        ],

        'filters.*.sicaklik_ilk' => [
            'nullable',
            'string',
            'max:50',
        ],

        'filters.*.t1_ilk' => [
            'nullable',
            'string',
            'max:50',
        ],

        'filters.*.t2_ilk' => [
            'nullable',
            'string',
            'max:50',
        ],

        'filters.*.t3_ilk' => [
            'nullable',
            'string',
            'max:50',
        ],

        'filters.*.ortalama_ilk' => [
            'nullable',
            'string',
            'max:50',
        ],

        'filters.*.nem_kapsul' => [
            'nullable',
            'string',
            'max:50',
        ],

        'filters.*.sicaklik_kapsul' => [
            'nullable',
            'string',
            'max:50',
        ],

        'filters.*.t1_kapsul' => [
            'nullable',
            'string',
            'max:50',
        ],

        'filters.*.t2_kapsul' => [
            'nullable',
            'string',
            'max:50',
        ],

        'filters.*.t3_kapsul' => [
            'nullable',
            'string',
            'max:50',
        ],

        'filters.*.ortalama_kapsul' => [
            'nullable',
            'string',
            'max:50',
        ],
    ]);

    $stockGroupId = (string) \Illuminate\Support\Str::uuid();

    try {
        $savedCount = 0;
        $skippedFilters = [];

        \Illuminate\Support\Facades\DB::transaction(function () use (
            $validated,
            $stockGroupId,
            &$savedCount,
            &$skippedFilters
        ) {
            /*
            |--------------------------------------------------------------------------
            | Virgüllü sayıları veritabanına uygun hale getirir.
            | Örnek: 0,09545 -> 0.09545
            |--------------------------------------------------------------------------
            */
            $toDecimal = static function ($value) {
                if ($value === null || trim((string) $value) === '') {
                    return null;
                }

                return str_replace(',', '.', trim((string) $value));
            };

            foreach (($validated['filters'] ?? []) as $filter) {
                $filterNo = trim((string) ($filter['filter_no'] ?? ''));

                /*
                |--------------------------------------------------------------------------
                | Filtre numarası boş olan kutular kaydedilmez.
                |--------------------------------------------------------------------------
                */
                if ($filterNo === '') {
                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | Aynı filtre numarasına ait boşta bekleyen kayıt varsa
                | tekrar stok oluşturulmaz.
                |
                | is_used değerleri:
                | 0 = Depoda boşta
                | 1 = Kullanılmış / analiz bitti
                | 2 = Sahada kullanımda
                |--------------------------------------------------------------------------
                */
                $alreadyAvailable = \App\Models\FilterStock::where(
                    'filter_no',
                    $filterNo
                )
                    ->where('is_used', 0)
                    ->exists();

                if ($alreadyAvailable) {
                    $skippedFilters[] = $filterNo;
                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | Yeni filtre stok kaydı oluşturulur.
                |--------------------------------------------------------------------------
                */
                \App\Models\FilterStock::create([
                    'filter_no' => $filterNo,
                    'stock_group_id' => $stockGroupId,

                    'method_id' => $validated['method_id'],

                    'is_used' => 0,

                    'tartim_tarihi' => $validated['tartim_tarihi']
                        ?? now()->toDateString(),

                    'tartimi_yapan' => $validated['tartimi_yapan'] ?? null,

                    /*
                    |--------------------------------------------------------------------------
                    | İlk tartım alanları
                    |--------------------------------------------------------------------------
                    */
                    'nem_ilk' => $toDecimal($filter['nem_ilk'] ?? null),

                    'sicaklik_ilk' => $toDecimal(
                        $filter['sicaklik_ilk'] ?? null
                    ),

                    't1_ilk' => $toDecimal($filter['t1_ilk'] ?? null),

                    't2_ilk' => $toDecimal($filter['t2_ilk'] ?? null),

                    't3_ilk' => $toDecimal($filter['t3_ilk'] ?? null),

                    'ortalama_ilk' => $toDecimal(
                        $filter['ortalama_ilk'] ?? null
                    ),

                    /*
                    |--------------------------------------------------------------------------
                    | Kapsül ilk tartım alanları
                    |--------------------------------------------------------------------------
                    */
                    'nem_kapsul' => $toDecimal(
                        $filter['nem_kapsul'] ?? null
                    ),

                    'sicaklik_kapsul' => $toDecimal(
                        $filter['sicaklik_kapsul'] ?? null
                    ),

                    't1_kapsul' => $toDecimal(
                        $filter['t1_kapsul'] ?? null
                    ),

                    't2_kapsul' => $toDecimal(
                        $filter['t2_kapsul'] ?? null
                    ),

                    't3_kapsul' => $toDecimal(
                        $filter['t3_kapsul'] ?? null
                    ),

                    'ortalama_kapsul' => $toDecimal(
                        $filter['ortalama_kapsul'] ?? null
                    ),
                ]);

                $savedCount++;
            }
        });

        /*
        |--------------------------------------------------------------------------
        | Hiçbir yeni kayıt oluşturulmadıysa
        |--------------------------------------------------------------------------
        */
        if ($savedCount === 0) {
            $message = 'Kaydedilecek yeni filtre bulunamadı.';

            if (!empty($skippedFilters)) {
                $message .= ' Şu filtreler zaten boşta stokta mevcut: '
                    . implode(', ', $skippedFilters);
            }

            return response()->json([
                'status' => 'error',
                'message' => $message,
                'saved_count' => 0,
                'skipped_filters' => $skippedFilters,
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | Başarılı kayıt cevabı
        |--------------------------------------------------------------------------
        */
        $message = $savedCount
            . ' adet filtre başarıyla stoğa eklendi.';

        if (!empty($skippedFilters)) {
            $message .= ' Zaten boşta bulunan filtreler atlandı: '
                . implode(', ', $skippedFilters);
        }

        return response()->json([
            'status' => 'success',
            'message' => $message,
            'saved_count' => $savedCount,
            'skipped_filters' => $skippedFilters,
        ]);
    } catch (\Throwable $e) {
        /*
        |--------------------------------------------------------------------------
        | Hata loglama
        |--------------------------------------------------------------------------
        */
        \Illuminate\Support\Facades\Log::error(
            'Filtre stok kaydetme hatası',
            [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]
        );

        return response()->json([
            'status' => 'error',
            'message' => 'Filtre stokları kaydedilemedi: '
                . $e->getMessage(),
        ], 500);
    }
}


    private function syncFilterStockStatusFromFieldEquipmentData($jsonValue, \App\Models\Sample $sample, array &$stockWarnings, $previousJsonValue = null): void
    {
        $parsed = is_string($jsonValue) ? json_decode($jsonValue, true) : $jsonValue;
        $stockData = $parsed;

        if (is_array($parsed) && isset($parsed[0]['data']) && is_array($parsed[0]['data'])) {
            $stockData = $parsed[0]['data'];
        }

        if (!is_array($stockData)) {
            return;
        }

        $previousParsed = is_string($previousJsonValue)
            ? json_decode($previousJsonValue, true)
            : $previousJsonValue;
        if (is_array($previousParsed) && isset($previousParsed[0]['data']) && is_array($previousParsed[0]['data'])) {
            $previousParsed = $previousParsed[0]['data'];
        }
        $previousStockData = is_array($previousParsed) ? $previousParsed : [];

        // Historical/manual entry must not reassign or mutate a live stock row,
        // even if the manually typed number matches a filter currently in stock.
        if (!empty($stockData['manual_filter_entry'])) {
            return;
        }

        $filterNo = trim((string) ($stockData['filtre_no'] ?? ''));
        $stockId = filter_var($stockData['filter_stock_id'] ?? null, FILTER_VALIDATE_INT);
        $stock = null;

        if ($stockId) {
            $stock = \App\Models\FilterStock::find($stockId);
            if (
                $stock
                && $filterNo !== ''
                && trim((string) $stock->filter_no) !== $filterNo
            ) {
                $stock = null;
            }
        }

        // Stale/legacy IDs may fall back to the visible number only if it is
        // unique; never guess the newest row when duplicate filter numbers exist.
        if (!$stock && $filterNo !== '') {
            $matches = \App\Models\FilterStock::where('filter_no', $filterNo)
                ->limit(2)
                ->get();
            if ($matches->count() === 1) {
                $stock = $matches->first();
            } elseif ($matches->count() > 1) {
                $sampleLabel = $sample->barcode ?: ('#' . $sample->id);
                $stockWarnings[] = "Filtre {$filterNo} (numune {$sampleLabel}): aynı numarayla birden fazla stok kaydı var; hiçbir stok kaydı değiştirilmedi";
                return;
            }
        }

        if ($stock) {
            // Keep the stock card's weighing values in sync with the sample form.
            // Update only measurement columns; never modify filter number, group,
            // assignment or status as part of this data correction.
            $stockForWeighingUpdate = null;
            if ($stockId && (int) $stock->id === (int) $stockId) {
                $stockForWeighingUpdate = $stock;
            } elseif (!$stockId && $filterNo !== '') {
                // Legacy rows may not have stored filter_stock_id. Update by
                // filter number only when it identifies exactly one stock row.
                $matches = \App\Models\FilterStock::where('filter_no', $filterNo)
                    ->limit(2)
                    ->get();
                if ($matches->count() === 1) {
                    $stockForWeighingUpdate = $matches->first();
                }
            }

            if ($stockForWeighingUpdate) {
                $fieldToStockColumn = [
                    'nem_ilk' => 'nem_ilk',
                    'sicaklik_ilk' => 'sicaklik_ilk',
                    't1_ilk' => 't1_ilk',
                    't2_ilk' => 't2_ilk',
                    't3_ilk' => 't3_ilk',
                    'filtre_ilk' => 'ortalama_ilk',
                    'nem_kapsul' => 'nem_kapsul',
                    'sicaklik_kapsul' => 'sicaklik_kapsul',
                    't1_kapsul' => 't1_kapsul',
                    't2_kapsul' => 't2_kapsul',
                    't3_kapsul' => 't3_kapsul',
                    'yikama_ilk' => 'ortalama_kapsul',
                ];

                foreach ($fieldToStockColumn as $fieldKey => $column) {
                    if (array_key_exists($fieldKey, $stockData)) {
                        $value = $stockData[$fieldKey];
                        $stockForWeighingUpdate->{$column} = is_string($value)
                            ? str_replace(',', '.', trim($value))
                            : $value;
                    }
                }
                $stockForWeighingUpdate->save();
            }

            $hasSecondMeasurement = !empty($stockData['filtre_son'])
                || !empty($stockData['yikama_son']);
            $hadSecondMeasurement = !empty($previousStockData['filtre_son'])
                || !empty($previousStockData['yikama_son']);
            // Lifecycle moves forward only: available -> in use -> completed.
            // Existing in-use/completed filters keep their status during data
            // corrections. Completion changes only when second weighing is
            // newly entered, not when an existing value is edited.
            if ((int) $stock->is_used === 0) {
                $stock->is_used = 2;
                $stock->save();
            } elseif ((int) $stock->is_used === 2 && !$hadSecondMeasurement && $hasSecondMeasurement) {
                $stock->is_used = 1;
                $stock->save();
            }
            return;
        }

        if ($filterNo !== '' || $stockId) {
            $identifier = $filterNo !== '' ? "Filtre {$filterNo}" : "Stok ID {$stockId}";
            $sampleLabel = $sample->barcode ?: ('#' . $sample->id);
            $stockWarnings[] = "{$identifier} (numune {$sampleLabel})";
        }
    }

    public function saveFieldEquipment(Request $request)
    {
        $results = $request->input('results', []);

        if (empty($results) || !is_array($results)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kaydedilecek veri bulunamadı.'
            ], 422);
        }

        $invalidRows = [];
        foreach ($results as $sampleId => $params) {
            if (!is_array($params)) {
                $invalidRows[] = "Numune #{$sampleId}";
                continue;
            }
            foreach ($params as $paramId => $jsonValue) {
                if (!$this->hasFieldEquipmentMeasurements($jsonValue)) {
                    $invalidRows[] = "Numune #{$sampleId} / parametre {$paramId}";
                }
            }
        }

        if ($invalidRows) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gerçek tartım değeri olmayan satırlar kaydedilmedi. En az bir tartım değeri girin.',
                'invalid_rows' => array_slice($invalidRows, 0, 20),
            ], 422);
        }

        try {
            $savedCount = 0;
            $unmatched = [];
            $stockWarnings = [];

            \Illuminate\Support\Facades\DB::transaction(function () use ($results, &$savedCount, &$unmatched, &$stockWarnings) {
                foreach ($results as $sampleId => $params) {
                    $sample = \App\Models\Sample::with('workOrders.result')->find($sampleId);

                    if (!$sample) {
                        $unmatched[] = "Numune #{$sampleId}";
                        continue;
                    }

                    foreach ($params as $paramId => $jsonVal) {
                        $workOrder = $sample->workOrders->first(function ($item) use ($paramId) {
                            if (str_starts_with((string) $paramId, 'wo:')) {
                                return (string) $item->id === substr((string) $paramId, 3);
                            }

                            $candidateIds = [
                                $item->param_id ?? null,
                                $item->parameter_id ?? null,
                                $item->scope_parameter_id ?? null,
                                optional($item->parameter)->id,
                            ];

                            return collect($candidateIds)
                                ->filter(fn ($id) => $id !== null && $id !== '')
                                ->contains(fn ($id) => (string) $id === (string) $paramId);
                        });

                        // Keep field-equipment JSON separate from AnalysisResult.result_value.
                        // The latter stores the analyst's actual numeric/text result.
                        $fieldData = $sample->field_data;
                        if (is_string($fieldData)) {
                            $fieldData = json_decode($fieldData, true) ?: [];
                        }
                        $fieldData = is_array($fieldData) ? $fieldData : [];
                        $fieldData['field_equipment'] = is_array($fieldData['field_equipment'] ?? null)
                            ? $fieldData['field_equipment']
                            : [];
                        $previousJsonValue = $fieldData['field_equipment'][(string) $paramId] ?? null;
                        $fieldData['field_equipment'][(string) $paramId] = $jsonVal;

                        $casts = method_exists($sample, 'getCasts') ? $sample->getCasts() : [];
                        $fieldDataCast = $casts['field_data'] ?? null;
                        $sample->field_data = in_array($fieldDataCast, ['array', 'json', 'object'], true)
                            ? $fieldData
                            : json_encode($fieldData, JSON_UNESCAPED_UNICODE);
                        $sample->save();

                        $this->syncFilterStockStatusFromFieldEquipmentData(
                            $jsonVal,
                            $sample,
                            $stockWarnings,
                            $previousJsonValue
                        );

                        $savedCount++;
                    }
                }

            });

            if ($savedCount === 0) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Hiçbir parametre kaydedilemedi. Eşleşmeyen kayıtlar: ' . implode(', ', array_slice($unmatched, 0, 10))
                ], 422);
            }

            $message = "{$savedCount} adet parametre başarıyla kaydedildi ve stok kontrolü yapıldı.";
            if (!empty($unmatched)) {
                $message .= ' Uyarı: ' . count($unmatched) . ' kayıt eşleşmedi ve atlandı.';
            }
            $stockWarnings = array_values(array_unique($stockWarnings));
            if (!empty($stockWarnings)) {
                $message .= ' Stok kaydı bulunamadı: ' . implode(', ', $stockWarnings);
            }

            return response()->json([
                'status' => 'success',
                'saved_count' => $savedCount,
                'unmatched' => $unmatched,
                'stock_warnings' => $stockWarnings,
                'message' => $message
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kayıt sırasında hata oluştu: ' . $e->getMessage()
            ], 422);
        }
    }

    public function filterStockIndex(Request $request)
{
    /*
    |--------------------------------------------------------------------------
    | Filtre stok kayıtları
    |--------------------------------------------------------------------------
    | filter_no parametresi gönderilirse sadece ilgili filtreler aranır.
    | Örnek:
    | /admin/sample-preparations/filtre-stok?filter_no=524
    |--------------------------------------------------------------------------
    */
    $stockQuery = \App\Models\FilterStock::query();

    if ($request->filled('filter_no')) {
        $filterNo = trim((string) $request->input('filter_no'));

        $stockQuery->where('filter_no', $filterNo);
    }

    /*
    |--------------------------------------------------------------------------
    | Sayfalı stok listesi
    |--------------------------------------------------------------------------
    | Eski kodda sadece en yeni 200 kayıt geliyordu.
    | 524 numaralı filtre ID 37 olduğu için ilk sayfada görünmüyordu.
    |--------------------------------------------------------------------------
    */
    $stocks = $stockQuery
        ->orderByDesc('id')
        ->paginate(200)
        ->withQueryString();

    // A group can cross the 200-row page boundary. Load complete groups for the
    // grouped table, while keeping the independent flat table paginated.
    $pageRows = $stocks->getCollection();
    $pageGroupIds = $pageRows->pluck('stock_group_id')->filter()->unique()->values()->all();
    $legacyGroupTimes = $pageRows
        ->filter(fn ($stock) => empty($stock->stock_group_id))
        ->map(fn ($stock) => \Carbon\Carbon::parse($stock->created_at)->format('Y-m-d H:i:s'))
        ->unique()->values()->all();
    $groupStocks = collect();
    if (!empty($pageGroupIds) || !empty($legacyGroupTimes)) {
        $groupStocks = \App\Models\FilterStock::query()
            ->where(function ($query) use ($pageGroupIds, $legacyGroupTimes) {
                if (!empty($pageGroupIds)) {
                    $query->whereIn('stock_group_id', $pageGroupIds);
                }
                if (!empty($legacyGroupTimes)) {
                    $legacyClause = function ($legacyQuery) use ($legacyGroupTimes) {
                        $legacyQuery->whereNull('stock_group_id')
                            ->whereIn('created_at', $legacyGroupTimes);
                    };
                    empty($pageGroupIds) ? $query->where($legacyClause) : $query->orWhere($legacyClause);
                }
            })
            ->orderByDesc('id')
            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | Analiz metotları
    |--------------------------------------------------------------------------
    */
    $methods = \App\Models\AnalysisMethod::where('status', 'Published')
        ->orderBy('code')
        ->get();

    /*
    |--------------------------------------------------------------------------
    | Kullanıma hazır filtre istatistikleri
    |--------------------------------------------------------------------------
    */
    $availableStocksQuery = \App\Models\FilterStock::where('is_used', 0);

    $totalAvailable = ceil(
        (clone $availableStocksQuery)->count() / 4
    );

    /*
    |--------------------------------------------------------------------------
    | Metot bazlı stok istatistikleri
    |--------------------------------------------------------------------------
    */
    $methodStats = (clone $availableStocksQuery)
        ->selectRaw('method_id, count(*) as count')
        ->groupBy('method_id')
        ->pluck('count', 'method_id');

    $methodStatsData = [];

    foreach ($methods as $method) {
        $count = $methodStats->get($method->id, 0);

        if ($count > 0) {
            $methodStatsData[] = [
                'code' => $method->code,
                'name' => $method->name,
                'baca_count' => ceil($count / 4),
            ];
        }
    }

    return view(
        'admin.sample_preparations.filter_stock.index',
        compact(
            'stocks',
            'methods',
            'totalAvailable',
            'methodStatsData',
            'groupStocks'
        )
    );
}


    public function searchReusableFilterNumbers(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        if (mb_strlen($search) < 2) {
            return response()->json([]);
        }

        $escapedSearch = addcslashes($search, '%_\\');
        $filterNumbers = \Illuminate\Support\Facades\DB::table('filter_stocks as used')
            ->select('used.filter_no')
            ->where('used.is_used', 1)
            ->whereNotNull('used.filter_no')
            ->where('used.filter_no', 'like', '%' . $escapedSearch . '%')
            ->whereNotExists(function ($query) {
                $query->selectRaw('1')
                    ->from('filter_stocks as available')
                    ->whereColumn('available.filter_no', 'used.filter_no')
                    ->where('available.is_used', 0);
            })
            ->distinct()
            ->orderBy('used.filter_no')
            ->limit(30)
            ->pluck('used.filter_no');

        return response()->json($filterNumbers->values());
    }


    public function getAvailableFilters(Request $request)
    {
        try {
            $query = \App\Models\FilterStock::where('is_used', false);

            if ($request->filled('method_id')) {
                $query->where('method_id', $request->method_id);
            }
            if ($request->filled('q')) {
                $query->where('filter_no', trim((string) $request->q));
            }

            $stocks = $query->orderBy('id', 'desc')->limit(1000)->get();

            $methodIds = $stocks->pluck('method_id')->filter()->unique()->values();
            $methods = $methodIds->isEmpty()
                ? collect()
                : AnalysisMethod::whereIn('id', $methodIds)->get()->keyBy('id');

            $formatted = $stocks->map(function ($stock) use ($methods) {
                $methodName = 'Metot Tanımsız';
                if (!empty($stock->method_id) && isset($methods[$stock->method_id])) {
                    $m = $methods[$stock->method_id];
                    $methodName = trim(($m->code ?? '') . ' - ' . ($m->name ?? ''), ' - ');
                }

                return [
                    'id' => $stock->id,
                    'filter_no' => $stock->filter_no,
                    'method_id' => $stock->method_id,
                    'method_name' => $methodName,
                    'nem_ilk' => $stock->nem_ilk,
                    'sicaklik_ilk' => $stock->sicaklik_ilk,
                    't1_ilk' => $stock->t1_ilk,
                    't2_ilk' => $stock->t2_ilk,
                    't3_ilk' => $stock->t3_ilk,
                    'ortalama_ilk' => $stock->ortalama_ilk,
                    'nem_kapsul' => $stock->nem_kapsul,
                    'sicaklik_kapsul' => $stock->sicaklik_kapsul,
                    't1_kapsul' => $stock->t1_kapsul,
                    't2_kapsul' => $stock->t2_kapsul,
                    't3_kapsul' => $stock->t3_kapsul,
                    'ortalama_kapsul' => $stock->ortalama_kapsul,
                    'tartim_tarihi' => $stock->tartim_tarihi,
                ];
            });
            return response()->json($formatted);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getFilterStock($id)
    {
        $stock = \App\Models\FilterStock::findOrFail($id);
        return response()->json(['status' => 'success', 'data' => $stock]);
    }

    public function updateFilterStock(Request $request, $id)
    {
        $stock = \App\Models\FilterStock::findOrFail($id);
        $request->validate(['filter_no' => 'required']);
        $stock->update($request->all());
        return response()->json(['status' => 'success', 'message' => 'Filtre stok bilgisi başarıyla güncellendi!']);
    }

    public function deleteFilterStock($id)
    {
        try {
            $stock = \App\Models\FilterStock::findOrFail($id);
            if ($stock->is_used) {
                return response()->json(['status' => 'error', 'message' => 'Hata: Sahada kullanılmış filtreler silinemez!']);
            }
            $stock->delete();
            return response()->json(['status' => 'success', 'message' => 'Filtre stoktan başarıyla silindi!']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Silme işlemi sırasında bir hata oluştu.']);
        }
    }

    public function deleteFilterStockGroup(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'group_id' => ['nullable', 'string', 'max:36'],
            'time' => ['required_without:group_id', 'date_format:Y-m-d H:i:s'],
        ]);

        try {
            $query = \App\Models\FilterStock::query();
            if (!empty($validated['group_id'])) {
                $query->where('stock_group_id', $validated['group_id']);
            } else {
                // Legacy batches have no group ID; do not pull in newer UUID groups.
                $query->whereNull('stock_group_id')->where('created_at', $validated['time']);
            }

            $stocks = $query->get();
            if ($stocks->isEmpty()) {
                return response()->json(['status' => 'error', 'message' => 'Silinecek kayıt bulunamadı.']);
            }

            if ($stocks->contains(fn ($stock) => (int) $stock->is_used !== 0)) {
                return response()->json(['status' => 'error', 'message' => 'Hata: Bu takımdaki bazı filtreler kullanımda veya kullanılmış! Silme işlemi reddedildi.']);
            }

            $query->delete();
            return response()->json(['status' => 'success', 'message' => 'Baca takımı komple stoktan silindi!']);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Filtre stok grubu silinemedi', ['message' => $e->getMessage()]);
            return response()->json(['status' => 'error', 'message' => 'Silme işlemi sırasında bir hata oluştu.']);
        }
    }
}
