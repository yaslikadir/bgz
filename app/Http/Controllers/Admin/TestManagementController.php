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
use Illuminate\Support\Facades\Storage;

class TestManagementController extends Controller
{
    public function index()
    {
        // GÜNCELLEME: 'Analiz Tamamlandı' statüsü eklendi ki bitenler uçup gitmesin
        $offersForAnalysis = Offer::with(['customer', 'items', 'samples.workOrders.result', 'samples.workOrders.parameter'])
            ->whereHas('samples', function($q) {
                $q->whereIn('global_status', ['Analize Hazır', 'Analiz Aşamasında', 'Analiz Tamamlandı']);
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
        
        // GÜNCELLEME: Modalda bitenleri de görebilmek için 'Analiz Tamamlandı' eklendi
        $samples = Sample::with(['workOrders.result', 'workOrders.analyst'])
            ->where('offer_id', $offerId)
            ->whereIn('global_status', ['Analize Hazır', 'Analiz Aşamasında', 'Analiz Tamamlandı'])
            ->get();

        // Teklif kalemlerinde olmayan ama numunelere (barkodlara) atanmış parametreleri bul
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
            'extra_parameters' => $extraParameters,
            'methods' => $methods
        ]);
    }

    /**
     * AJAX: Tablodaki tüm doldurulmuş sonuçları TEK SEFERDE kaydeder ve Referans kıyaslamasını yapar
     */
    public function saveBulkResults(Request $request, $offerId)
    {
        $results = $request->input('results', []);

        try {
            DB::beginTransaction();

            $offerHasUpdates = false;

            foreach ($results as $sampleId => $parameters) {
                $sample = Sample::find($sampleId);
                if (!$sample) continue;

                $sampleUpdated = false;

                foreach ($parameters as $paramId => $data) {
                    $hasValue = isset($data['value']) && trim($data['value']) !== '';
                    $hasNote = isset($data['note']) && trim($data['note']) !== '';
                    $submittedCalculationData = $data['calculation_data'] ?? null;
                    $hasCalculationData = is_array($submittedCalculationData)
                        && (array_key_exists('device_value', $submittedCalculationData)
                            || array_key_exists('volume_value', $submittedCalculationData));
                    $calculationData = $hasCalculationData ? [
                        'device_value' => trim((string) ($submittedCalculationData['device_value'] ?? '')),
                        'volume_value' => trim((string) ($submittedCalculationData['volume_value'] ?? '')),
                    ] : null;

                    if (!$hasValue && !$hasNote && !$hasCalculationData) {
                        continue;
                    }

                    $param = \App\Models\ScopeParameter::find($paramId);
                    
                    $conformance = 'Bilgi Amaçlı';
                    
                    if ($hasValue && $param && ($param->limit_min !== null || $param->limit_max !== null)) {
                        $valStr = str_replace(',', '.', $data['value']);
                        
                        if (is_numeric($valStr)) { 
                            $val = floatval($valStr);
                            $min = $param->limit_min !== null ? floatval($param->limit_min) : -999999;
                            $max = $param->limit_max !== null ? floatval($param->limit_max) : 999999;
                            $conformance = ($val >= $min && $val <= $max) ? 'Uygun' : 'Uygun Değil';
                        }
                    }

                    $order = AnalysisWorkOrder::firstOrCreate(
                        ['sample_id' => $sample->id, 'scope_parameter_id' => $paramId],
                        ['assigned_by' => Auth::id(), 'target_date' => now()]
                    );

                    $existingResult = AnalysisResult::where('analysis_work_order_id', $order->id)->first();
                    $orderUpdate = ['analyst_id' => Auth::id()];
                    $isSettlingDustResult = false;
                    $settlingDustComplete = false;
                    if ($hasValue) {
                        $submittedValue = json_decode((string) $data['value'], true);
                        $isSettlingDustResult = is_array($submittedValue) && ($submittedValue['schema'] ?? null) === 'settling-dust-v1';
                        if ($isSettlingDustResult) {
                            $keys = ['filtre_ilk', 'filtre_son', 'suzuntu_ilk', 'suzuntu_son'];
                            $settlingDustComplete = collect($keys)->every(function ($key) use ($submittedValue) {
                                $values = $submittedValue['measurements'][$key] ?? [];
                                return is_array($values) && count(array_filter(array_slice($values, 0, 3), fn ($v) => $v !== null && trim((string) $v) !== '')) === 3;
                            });
                        }
                    }
                    if ($hasValue && (!$isSettlingDustResult || $settlingDustComplete)) {
                        $orderUpdate['status'] = 'Completed';
                        $orderUpdate['completed_at'] = now();
                    }
                    $order->update($orderUpdate);

                    AnalysisResult::updateOrCreate(
                        ['analysis_work_order_id' => $order->id],
                        [
                            // Not eklemek tek başına analiz sonucu değildir; varsa eski ölçüm değerini koru.
                            'result_value'      => $hasValue ? $data['value'] : ($existingResult->result_value ?? null),
                            'result_unit'       => $param->unit ?? '',
                            'uncertainty'       => $data['uncertainty'] ?? null,
                            'applied_limit_min' => $param->limit_min ?? null,
                            'applied_limit_max' => $param->limit_max ?? null,
                            'conformance'       => $hasValue ? $conformance : ($existingResult->conformance ?? $conformance),
                            'raw_data'          => $hasNote ? $data['note'] : null,
                            'calculation_data'  => $hasCalculationData ? $calculationData : ($existingResult->calculation_data ?? null),
                            'recorded_by'       => Auth::id(),
                        ]
                    );

                    $sampleUpdated = true;
                    $offerHasUpdates = true;
                }

                if ($sampleUpdated && $sample->global_status === 'Analize Hazır') {
                    $sample->update(['global_status' => 'Analiz Aşamasında', 'status' => 'Analiz Aşamasında']);
                }
            }

            DB::commit();

            if ($offerHasUpdates) {
                return response()->json(['status' => 'success', 'message' => 'Girilen tüm sonuçlar ve notlar başarıyla kaydedildi.']);
            } else {
                return response()->json(['status' => 'info', 'message' => 'Kaydedilecek yeni bir sonuç veya not bulunamadı.']);
            }

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Hata: ' . $e->getMessage()], 500);
        }
    }

    // ÇOKLU DOSYA YÜKLEME METODU
    public function uploadOfferRawData(Request $request, $offerId)
    {
        $request->validate([
            'raw_data_files' => 'required|array',
            'raw_data_files.*' => 'file|mimes:pdf,xls,xlsx,zip|max:50480', 
            'parameter_id' => 'nullable|integer',
            'parameter_name' => 'nullable|string|max:255',
        ], [
            'raw_data_files.*.mimes' => 'Lütfen sadece PDF, Excel (xls, xlsx) veya ZIP formatında dosya yükleyin.',
            'raw_data_files.*.max' => 'Yüklenen dosyaların boyutu en fazla 50MB olabilir.'
        ]);

        try {
            $offer = Offer::findOrFail($offerId);

            if ($request->hasFile('raw_data_files')) {
                
                $currentData = $offer->raw_data_file;
                $existingFiles = [];

                if (!empty($currentData)) {
                    if (is_array($currentData)) {
                        $existingFiles = $currentData; 
                    } else {
                        $decoded = json_decode($currentData, true);
                        if (is_array($decoded)) {
                            $existingFiles = $decoded; 
                        } else {
                            $existingFiles = [$currentData]; 
                        }
                    }
                }

                $parameterId = $request->input('parameter_id') ?: null;
                $parameterName = trim((string) $request->input('parameter_name', '')) ?: null;
                $newPaths = [];
                foreach ($request->file('raw_data_files') as $file) {
                    // YENİ: Orijinal dosya adını alıp sunucuya uygun (Türkçe karaktersiz) hale getiriyoruz
                    $extension = $file->getClientOriginalExtension();
                    $nameWithoutExt = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                    $safeName = \Illuminate\Support\Str::slug($nameWithoutExt) . '.' . $extension;
                    
                    // Çakışmayı önlemek için başına benzersiz ID ekliyoruz
                    $fileName = time() . '_' . uniqid() . '_' . $safeName;
                    
                    $newPaths[] = [
                        'path' => $file->storeAs('analysis_raw_data/offers', $fileName, 'public'),
                        'parameter_id' => $parameterId,
                        'parameter_name' => $parameterName,
                    ];
                }

                $allFiles = array_merge($existingFiles, $newPaths);
                
                $offer->raw_data_file = json_encode(array_values($allFiles), JSON_UNESCAPED_UNICODE);
                $offer->save();
                
                return response()->json([
                    'status' => 'success', 
                    'message' => 'Dosyalar başarıyla yüklendi.',
                    'raw_files' => array_values($allFiles) 
                ]);
            }
            return response()->json(['status' => 'error', 'message' => 'Dosya bulunamadı.']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Hata: ' . $e->getMessage()], 500);
        }
    }

    // ÇOKLU VE TEKLİ DOSYA SİLME METODU
    public function deleteOfferRawData(Request $request, $offerId)
    {
        $request->validate([
            'files_to_delete' => 'required|array'
        ]);

        try {
            $offer = Offer::findOrFail($offerId);
            $filesToDelete = $request->files_to_delete;

            $currentData = $offer->raw_data_file;
            $existingFiles = [];

            if (!empty($currentData)) {
                if (is_array($currentData)) {
                    $existingFiles = $currentData;
                } else {
                    $decoded = json_decode($currentData, true);
                    if (is_array($decoded)) {
                        $existingFiles = $decoded;
                    } else {
                        $existingFiles = [$currentData];
                    }
                }
            }

            $remainingFiles = [];
            foreach ($existingFiles as $file) {
                $filePath = is_array($file) ? ($file['path'] ?? '') : $file;
                // Tırnak işaretlerinden ve parantezlerden arındırılmış temiz dosya yolu
                $cleanFile = trim((string) $filePath, "\"'[]");
                
                // Eğer bu dosya silinecekler listesinde varsa
                if (in_array($cleanFile, $filesToDelete)) {
                    // Fiziksel olarak sunucudan (diskten) de siliyoruz
                    if (Storage::disk('public')->exists($cleanFile)) {
                        Storage::disk('public')->delete($cleanFile);
                    }
                } else {
                    // Silinmeyecekse kalanlar listesine ekle
                    $remainingFiles[] = $file;
                }
            }

            // Kalan dosyaları tekrar kaydet (Eğer hiç evrak kalmadıysa null yap)
            $offer->raw_data_file = empty($remainingFiles)
                ? null
                : json_encode(array_values($remainingFiles), JSON_UNESCAPED_UNICODE);
            $offer->save();

            return response()->json([
                'status' => 'success',
                'message' => 'Seçilen evraklar başarıyla silindi.',
                'raw_files' => array_values($remainingFiles) // Kalan evrakları ekrana çizmek için geri gönder
            ]);

        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Hata: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Kayıtlı Çöken Toz ölçümlerini kullanıcı tarafından sağlanan ortam
     * değerleriyle birlikte, laboratuvar Excel şablonuna aktarır.
     */
    public function downloadSettlingDustExcel(Request $request, $offerId)
    {
        $validated = $request->validate([
            'humidity' => 'required|numeric|min:0|max:100',
            'temperature' => 'required|numeric',
        ]);

        $offer = Offer::with(['items.parameter', 'samples.workOrders.parameter', 'samples.workOrders.result'])
            ->findOrFail($offerId);
        $requestedSampleIds = collect(explode(',', (string) $request->input('sample_ids', '')))
            ->map(fn ($id) => (int) $id)
            ->filter(fn ($id) => $id > 0)
            ->unique()
            ->values()
            ->all();
        $samplesQuery = Sample::with(['workOrders.parameter', 'workOrders.result'])
            ->where('offer_id', $offer->id)
            ->whereIn('global_status', ['Analize Hazır', 'Analiz Aşamasında', 'Analiz Tamamlandı']);
        if (!empty($requestedSampleIds)) {
            $samplesQuery->whereIn('id', $requestedSampleIds);
        }
        $samples = $samplesQuery->orderBy('id')->get();
        $records = [];
        foreach ($samples as $sample) {
            $expectedForSample = in_array((int) $sample->id, $requestedSampleIds, true)
                || str_contains(str_replace([' ', '-', '_'], '', mb_strtolower((string) ($sample->analysis_summary ?: $sample->description))), 'çökentoz');
            $matchedParameter = false;
            $payload = null;
            foreach ($sample->workOrders as $order) {
                $parameterName = mb_strtolower((string) ($order->parameter->name ?? ''));
                if (!str_contains(str_replace([' ', '-', '_'], '', $parameterName), 'çökentoz')) continue;
                $matchedParameter = true;
                $candidate = json_decode((string) ($order->result->result_value ?? ''), true);
                // Eski/tekrarlı iş emri varsa yeni ölçüm şemasını taşıyan kaydı seç.
                if (is_array($candidate) && ($candidate['schema'] ?? null) === 'settling-dust-v1') {
                    $payload = $candidate;
                    break;
                }
            }
            if (!$expectedForSample && !$matchedParameter) continue;

            // Barkodların tamamı Excel'e girer. Kaydı olmayan/eksik her ölçüm 0 olarak doldurulur.
            $measurements = $payload['measurements'] ?? [];
            $keys = ['filtre_ilk', 'filtre_son', 'suzuntu_ilk', 'suzuntu_son'];
            $cleanMeasurements = [];
            foreach ($keys as $key) {
                $values = is_array($measurements[$key] ?? null) ? $measurements[$key] : [];
                $cleanMeasurements[$key] = [];
                for ($measurementIndex = 0; $measurementIndex < 3; $measurementIndex++) {
                    $rawValue = $values[$measurementIndex] ?? 0;
                    $number = str_replace(',', '.', trim((string) $rawValue));
                    $cleanMeasurements[$key][] = $number !== '' && is_numeric($number) ? (float) $number : 0;
                }
            }
            $records[] = [
                'sample' => $sample,
                'measurements' => $cleanMeasurements,
                'has_saved_measurements' => is_array($payload) && ($payload['schema'] ?? null) === 'settling-dust-v1',
            ];
        }
        if (empty($records)) {
            return response()->json(['message' => 'Bu teklif için Çöken Toz (Nokta/Aylık) barkodu bulunamadı.'], 422);
        }

        $templatePath = resource_path('templates/settling-dust-weighing-template.xlsx');
        if (!is_file($templatePath)) {
            abort(500, 'Çöken Toz Excel şablonu sunucuda bulunamadı.');
        }
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($templatePath);
        $sheet = $spreadsheet->getSheetByName('2026-0143') ?: $spreadsheet->getSheet(0);

        // Şablon sekiz barkod grubu içerir. Daha fazla kayıt için ölçüm grupları aç.
        for ($i = 8; $i < count($records); $i++) {
            $insertAt = 7 + ($i * 4);
            $sheet->insertNewRowBefore($insertAt, 4);
            for ($offset = 0; $offset < 4; $offset++) {
                $sourceRow = 7 + $offset;
                $targetRow = $insertAt + $offset;
                $sheet->getRowDimension($targetRow)->setRowHeight($sheet->getRowDimension($sourceRow)->getRowHeight());
                for ($column = 1; $column <= 13; $column++) {
                    $target = $sheet->getCellByColumnAndRow($column, $targetRow);
                    $sheet->duplicateStyle($sheet->getStyleByColumnAndRow($column, $sourceRow), $target->getCoordinate());
                }
            }
        }

        $offerNo = (string) $offer->offer_no;
        $currentUser = Auth::user();
        $recorder = $currentUser->name ?? $currentUser->username ?? 'Bilinmiyor';
        $recordedDate = now()->format('d.m.Y');
        $recorderAndDate = $recordedDate . ' / ' . $recorder;
        $sheet->setCellValue('I3', (float) $validated['humidity']);
        $sheet->setCellValue('K3', null); // Şablondaki örnek ikinci nem değerini kaldır.
        $sheet->setCellValue('M3', (float) $validated['temperature']);
        $types = [
            ['key' => 'filtre_ilk', 'label' => 'İlk Tartım'],
            ['key' => 'filtre_son', 'label' => 'Son Tartım'],
            ['key' => 'suzuntu_ilk', 'label' => 'Süzüntü İlk Tartım'],
            ['key' => 'suzuntu_son', 'label' => 'Süzüntü Son Tartım'],
        ];
        // Şablondaki örnek kayıtları ve boş alanlardaki #DIV/0! formüllerini temizle.
        for ($group = 0; $group < 8; $group++) {
            $base = 7 + ($group * 4);
            foreach (['A', 'B', 'C'] as $column) $sheet->setCellValue("{$column}{$base}", null);
            for ($offset = 0; $offset < 4; $offset++) {
                $row = $base + $offset;
                foreach (['E', 'F', 'G', 'H', 'M'] as $column) $sheet->setCellValue("{$column}{$row}", null);
                if ($group >= count($records)) $sheet->setCellValue("D{$row}", null);
            }
            foreach (["I{$base}", "J{$base}", "K{$base}", "K" . ($base + 2), "L{$base}"] as $coordinate) $sheet->setCellValue($coordinate, null);
        }
        foreach ($records as $index => $record) {
            $start = 7 + ($index * 4);
            $sample = $record['sample'];
            $filterNo = '';
            $fieldData = $sample->field_data;
            if (is_string($fieldData)) $fieldData = json_decode($fieldData, true) ?: [];
            $equipment = is_array($fieldData) ? ($fieldData['field_equipment'] ?? []) : [];
            foreach ((array) $equipment as $equipmentData) {
                if (is_string($equipmentData)) $equipmentData = json_decode($equipmentData, true) ?: [];
                if (is_array($equipmentData) && !empty($equipmentData['filtre_no'])) { $filterNo = $equipmentData['filtre_no']; break; }
            }

            foreach ($types as $offset => $type) {
                $row = $start + $offset;
                if ($offset === 0) {
                    $sheet->setCellValue("A{$row}", $offerNo);
                    $sheet->setCellValue("B{$row}", $filterNo !== '' ? $filterNo : (string) ($index + 1));
                    $sheet->setCellValue("C{$row}", (string) $sample->barcode);
                }
                $sheet->setCellValue("D{$row}", $type['label']);
                if ($record['has_saved_measurements']) {
                    $sheet->setCellValue("M{$row}", $recorderAndDate);
                }
                foreach ($record['measurements'][$type['key']] as $measurementIndex => $value) {
                    $sheet->setCellValueByColumnAndRow(5 + $measurementIndex, $row, $value);
                }
                $sheet->setCellValue("H{$row}", "=AVERAGE(E{$row}:G{$row})");
            }

            // Üç ondalık tartımın Excel ortalamasını kullanarak toplam ve gram sonuçlarını hesaplat.
            $last = $start + 1; $washFirst = $start + 2; $washLast = $start + 3;
            $sheet->setCellValue("I{$start}", "=H{$start}+H{$washFirst}");
            $sheet->setCellValue("J{$start}", "=H{$last}+H{$washLast}");
            $sheet->setCellValue("K{$start}", "=H{$last}-H{$start}");
            $sheet->setCellValue("K{$washFirst}", "=H{$washLast}-H{$washFirst}");
            $sheet->setCellValue("L{$start}", "=J{$start}-I{$start}");
        }

        $spreadsheet->getActiveSheet()->setSelectedCell('A1');
        $filename = \Illuminate\Support\Str::slug($offerNo ?: ('teklif-' . $offer->id)) . '-coken-toz.xlsx';
        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']);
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

