<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sample;
use App\Models\Offer;
use App\Models\AnalysisWorkOrder;
use App\Models\AnalysisResult;
use App\Models\AnalysisMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TestManagementController extends Controller
{
    public function index()
    {
        // GÜNCELLEME: İlerleme durumlarını hesaplayabilmek için 'items' ve 'samples.workOrders.result' ilişkileri eklendi.
        $offersForAnalysis = Offer::with(['customer', 'items', 'samples.workOrders.result'])
            ->whereHas('samples', function($q) {
                $q->whereIn('global_status', ['Analize Hazır', 'Analiz Aşamasında']);
            })->orderBy('created_at', 'desc')->get();

        $materials = \App\Models\Material::select('id', 'name', 'unit', 'sku')
            ->where('is_active', true)
            ->get();

        return view('admin.test_management.index', compact('offersForAnalysis', 'materials'));
    }

    /**
     * AJAX: Modal açıldığında teklife ait numuneleri ve parametreleri getirir
     */
    public function getOfferDetails($offerId)
    {
        $offer = Offer::with(['items.parameter.subParameters', 'items.parameter.scopeType'])->findOrFail($offerId);
        
        $samples = Sample::with(['workOrders.result', 'workOrders.analyst'])
            ->where('offer_id', $offerId)
            ->whereIn('global_status', ['Analize Hazır', 'Analiz Aşamasında'])
            ->get();

        // YENİ: Teklif kalemlerinde olmayan ama numunelere (barkodlara) atanmış parametreleri bul
        $sampleParamNames = $samples->map(function($s) {
            return trim($s->analysis_summary ?: $s->description);
        })->filter()->unique()->toArray();

        $extraParameters = \App\Models\ScopeParameter::with(['subParameters', 'scopeType'])
            ->whereIn('name', $sampleParamNames)
            ->get();

        $methods = AnalysisMethod::select('id', 'code', 'name')->get();

        if ($samples->isEmpty()) {
            return response()->json(['status' => 'error', 'message' => 'İşlem yapılacak numune bulunamadı.']);
        }

        return response()->json([
            'status' => 'success',
            'offer' => $offer,
            'samples' => $samples,
            'extra_parameters' => $extraParameters, // YENİ: Ekrana sanal kalemleri yolluyoruz
            'methods' => $methods
        ]);
    }

    /**
     * YENİ AJAX: Tablodaki tüm doldurulmuş sonuçları TEK SEFERDE kaydeder ve Referans kıyaslamasını yapar
     */
    public function saveBulkResults(Request $request, $offerId)
    {
        $results = $request->input('results', []);

        try {
            DB::beginTransaction();

            $offerHasUpdates = false;

            // $sampleId => $parameters array'i içinde dönüyoruz
            foreach ($results as $sampleId => $parameters) {
                $sample = Sample::find($sampleId);
                if (!$sample) continue;

                $sampleUpdated = false;

                foreach ($parameters as $paramId => $data) {
                    // Sadece "Sonuç Değeri" girilmişse işlem yap (Boş bırakılanları beklemede bırak)
                    if (!isset($data['value']) || trim($data['value']) === '') {
                        continue;
                    }

                    $val = floatval(str_replace(',', '.', $data['value'])); 
                    $param = \App\Models\ScopeParameter::find($paramId);
                    
                    // Referanslara Göre Uygunluk Hesaplama (Renklendirme İçin)
                    $conformance = 'Bilgi Amaçlı';
                    if ($param && ($param->limit_min !== null || $param->limit_max !== null)) {
                        $min = $param->limit_min !== null ? floatval($param->limit_min) : -999999;
                        $max = $param->limit_max !== null ? floatval($param->limit_max) : 999999;
                        $conformance = ($val >= $min && $val <= $max) ? 'Uygun' : 'Uygun Değil';
                    }

                    // İş emrini bul veya dinamik oluştur
                    $order = AnalysisWorkOrder::firstOrCreate(
                        ['sample_id' => $sample->id, 'scope_parameter_id' => $paramId],
                        ['assigned_by' => Auth::id(), 'target_date' => now()]
                    );

                    $order->update([
                        'analyst_id' => Auth::id(),
                        'status' => 'Completed',
                        'completed_at' => now(),
                    ]);

                    // Sonucu kaydet
                    AnalysisResult::updateOrCreate(
                        ['analysis_work_order_id' => $order->id],
                        [
                            'result_value'      => $data['value'],
                            'result_unit'       => $param->unit ?? '',
                            'uncertainty'       => $data['uncertainty'] ?? null,
                            'applied_limit_min' => $param->limit_min ?? null,
                            'applied_limit_max' => $param->limit_max ?? null,
                            'conformance'       => $conformance,
                            'raw_data'          => $data['note'] ?? null,
                            'recorded_by'       => Auth::id(),
                        ]
                    );

                    $sampleUpdated = true;
                    $offerHasUpdates = true;
                }

                // Eğer numuneye ilk sonuçlar girildiyse statüyü "Analiz Aşamasında" yap
                if ($sampleUpdated && $sample->global_status === 'Analize Hazır') {
                    $sample->update(['global_status' => 'Analiz Aşamasında', 'status' => 'Analiz Aşamasında']);
                }
            }

            DB::commit();

            if ($offerHasUpdates) {
                return response()->json(['status' => 'success', 'message' => 'Girilen tüm sonuçlar başarıyla kaydedildi ve referans karşılaştırmaları yapıldı.']);
            } else {
                return response()->json(['status' => 'info', 'message' => 'Kaydedilecek yeni bir sonuç bulunamadı.']);
            }

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Hata: ' . $e->getMessage()], 500);
        }
    }

    public function uploadOfferRawData(Request $request, $offerId)
    {
        $request->validate([
            'raw_data_file' => 'required|file|mimes:pdf,xls,xlsx,csv,zip,rar,jpg,png|max:20480', 
        ]);

        try {
            $offer = Offer::findOrFail($offerId);

            if ($request->hasFile('raw_data_file')) {
                $path = $request->file('raw_data_file')->store('analysis_raw_data/offers', 'public');
                $offer->update(['raw_data_file' => $path]);
                
                return response()->json([
                    'status' => 'success', 
                    'message' => 'Ham data başarıyla yüklendi.',
                    'file_url' => asset('storage/' . $path)
                ]);
            }
            return response()->json(['status' => 'error', 'message' => 'Dosya bulunamadı.']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Hata: ' . $e->getMessage()], 500);
        }
    }

    public function completeOfferAnalysis($offerId)
    {
        try {
            DB::beginTransaction();

            $samples = Sample::where('offer_id', $offerId)
                ->whereIn('global_status', ['Analize Hazır', 'Analiz Aşamasında'])
                ->get();

            foreach ($samples as $sample) {
                $sample->update([
                    'status' => 'Raporlama Bekliyor', 
                    'global_status' => 'Analiz Tamamlandı'
                ]);
            }

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Tüm analiz işlemleri tamamlandı ve Raporlama departmanına sevk edildi.']);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Hata: ' . $e->getMessage()], 500);
        }
    }

    /**
     * AJAX: Seçilen Ana Parametrenin Alt Parametrelerini Getir
     */
    public function getSubParameters($parameterId)
    {
        $subParams = \App\Models\SubParameter::where('scope_parameter_id', $parameterId)->get();
        return response()->json(['status' => 'success', 'data' => $subParams]);
    }

    /**
     * AJAX: Yeni Alt Parametre Kaydet
     */
    public function storeSubParameter(Request $request)
    {
        $request->validate([
            'scope_parameter_id' => 'required|exists:scope_parameters,id',
            'name' => 'required|string|max:255'
        ]);

        $sub = \App\Models\SubParameter::create($request->all());

        return response()->json(['status' => 'success', 'message' => 'Alt parametre eklendi.', 'data' => $sub]);
    }

    /**
     * AJAX: Alt Parametre Sil
     */
    public function destroySubParameter($id)
    {
        \App\Models\SubParameter::destroy($id);
        return response()->json(['status' => 'success', 'message' => 'Alt parametre silindi.']);
    }

    /**
     * YENİ: Alt Parametreyi Güncelle (Edit Modu)
     */
    public function updateSubParameter(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        try {
            // Model adını kendi yapına göre kontrol et (örn: ScopeParameterItem vb.)
            $sub = \App\Models\SubParameter::findOrFail($id);
            
            $sub->update([
                'code' => $request->code,
                'name' => $request->name,
                'unit' => $request->unit
            ]);

            return response()->json(['status' => 'success', 'message' => 'Alt parametre başarıyla güncellendi.']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Hata: ' . $e->getMessage()], 500);
        }
    }
}