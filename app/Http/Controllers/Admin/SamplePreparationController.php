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
                        foreach ($workOrders as $wo) {
                            $pName = $wo->param_name ?? ($wo->parameter->name ?? '');
                            if (preg_match('/toz|partikül|epa|ağır metal/ui', $pName)) {
                                $totalWeighingParams++;

                                $resVal = $wo->result->result_value ?? $wo->result_value ?? null;
                                if (!empty($resVal) && $resVal !== '[]' && $resVal !== '{}') {
                                    $filledWeighingParams++;
                                    
                                    $parsedRes = is_string($resVal) ? json_decode($resVal, true) : $resVal;
                                    $stockDataRes = isset($parsedRes[0]['data']) ? $parsedRes[0]['data'] : $parsedRes;
                                    if (is_array($stockDataRes) && !empty($stockDataRes['filtre_no'])) {
                                        $usedFilterNumbers[] = $stockDataRes['filtre_no'];
                                    }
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
                    'result_value' => optional($result)->result_value
                        ?? $wo->result_value
                        ?? '{}',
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
        foreach ([$workOrderValue, $legacyValue] as $candidate) {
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

            // Ignore empty/non-JSON analysis values; old weighing data may still
            // be present in samples.field_data and must remain visible.
            if (is_array($candidate) && $candidate !== []) {
                return json_encode(
                    $candidate,
                    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
                ) ?: '{}';
            }
        }

        return '{}';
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
                        return $normalizeMethodToken($parameterName)
                                === $normalizeMethodToken($parameterId)
                            || $matchesSelectedMethod(
                                $fullParamString,
                                $parameterId
                            );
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


    private function syncFilterStockStatusFromFieldEquipmentData($jsonValue, \App\Models\Sample $sample, array &$stockWarnings): void
    {
        $parsed = is_string($jsonValue) ? json_decode($jsonValue, true) : $jsonValue;
        $stockData = $parsed;

        if (is_array($parsed) && isset($parsed[0]['data']) && is_array($parsed[0]['data'])) {
            $stockData = $parsed[0]['data'];
        }

        if (!is_array($stockData)) {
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

        // Stale/legacy IDs must not block a match by the visible filter number.
        if (!$stock && $filterNo !== '') {
            $stock = \App\Models\FilterStock::where('filter_no', $filterNo)
                ->orderByDesc('id')
                ->first();
        }

        if ($stock) {
            $hasSecondMeasurement = !empty($stockData['filtre_son'])
                || !empty($stockData['yikama_son']);
            $stock->is_used = $hasSecondMeasurement ? 1 : 2;
            $stock->save();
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

                        if (!$workOrder) {
                            $fieldData = $sample->field_data;
                            if (is_string($fieldData)) {
                                $fieldData = json_decode($fieldData, true) ?: [];
                            }
                            $fieldData = is_array($fieldData) ? $fieldData : [];
                            $fieldData['field_equipment'] = is_array($fieldData['field_equipment'] ?? null)
                                ? $fieldData['field_equipment']
                                : [];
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
                                $stockWarnings
                            );
                            $savedCount++;
                            continue;
                        }

                        $result = $workOrder->result;

                        if (!$result) {
                            $result = $workOrder->result()->make();
                        }

                        $result->result_value = $jsonVal;
                        $result->recorded_by = \Illuminate\Support\Facades\Auth::id();
                        $workOrder->result()->save($result);
                        $this->syncFilterStockStatusFromFieldEquipmentData(
                            $jsonVal,
                            $sample,
                            $stockWarnings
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
    | Stokta boşta bulunan filtre numaraları
    |--------------------------------------------------------------------------
    */
    $inStockFilterNos = (clone $availableStocksQuery)
        ->pluck('filter_no')
        ->toArray();

    /*
    |--------------------------------------------------------------------------
    | Daha önce kullanılmış ve yeniden kullanılabilecek filtreler
    |--------------------------------------------------------------------------
    | is_used = 1:
    | Tamamlanmış/kullanılmış filtre
    |
    | is_used = 2:
    | Sahada kullanımda olan filtre
    |
    | Sadece is_used = 1 olanlar yeniden kullanım listesine alınır.
    |--------------------------------------------------------------------------
    */
    $reusableFilters = \App\Models\FilterStock::where('is_used', 1)
        ->whereNotIn('filter_no', $inStockFilterNos)
        ->select('filter_no')
        ->distinct()
        ->pluck('filter_no')
        ->sort(fn ($a, $b) => strnatcasecmp((string) $a, (string) $b))
        ->values();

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
            'reusableFilters',
            'groupStocks'
        )
    );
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
