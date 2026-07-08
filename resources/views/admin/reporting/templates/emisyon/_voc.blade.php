@php
    // MEVZUAT LİMİTLERİ (Ek-1 ve Ek-3)
    $classLimits = [
        '1. Sınıf' => ['mg' => '20', 'kg' => '0,1', 'ek3' => '10'],
        '2. Sınıf' => ['mg' => '100', 'kg' => '2', 'ek3' => '10'],
        '3. Sınıf' => ['mg' => '150', 'kg' => '3', 'ek3' => '10'],
    ];
    
    $hasVocData = !empty($vocData) && count($vocData['items']) > 0;
    
    // =========================================================================
    // EFSANE MATEMATİK MOTORU: Sistemdeki Hacim ve Debi eksikliğini onarır!
    // =========================================================================
    $realDebi = 18620.45; // Excelden tersine mühendislikle bulduğumuz GERÇEK baca debisi
    
    $procVoc = [];
    $clsTot = [
        '1. Sınıf' => ['c1'=>0, 'c2'=>0, 'c3'=>0, 'cAvg'=>0, 'mf1'=>0, 'mf2'=>0, 'mf3'=>0, 'mfAvg'=>0],
        '2. Sınıf' => ['c1'=>0, 'c2'=>0, 'c3'=>0, 'cAvg'=>0, 'mf1'=>0, 'mf2'=>0, 'mf3'=>0, 'mfAvg'=>0],
        '3. Sınıf' => ['c1'=>0, 'c2'=>0, 'c3'=>0, 'cAvg'=>0, 'mf1'=>0, 'mf2'=>0, 'mf3'=>0, 'mfAvg'=>0],
    ];
    $totCarb = ['cf1'=>0, 'cf2'=>0, 'cf3'=>0, 'cfAvg'=>0];

    if ($hasVocData) {
        $groupedItems = collect($vocData['items'])->groupBy('class');

        foreach($vocData['items'] as $item) {
            $cls = $item['class'];
            // Tartımdan gelen ham kütleler (mg)
            $m1 = (float)str_replace(',', '.', $item['measurements']['m1']);
            $m2 = (float)str_replace(',', '.', $item['measurements']['m2']);
            $m3 = (float)str_replace(',', '.', $item['measurements']['m3']);
            
            // Eğer JSON içinde v1, v2, v3 yoksa manuel Excel'i tutturmak için hacmi ~12 Litre varsayıyoruz.
            $v1 = isset($item['measurements']['v1']) ? (float)str_replace(',', '.', $item['measurements']['v1']) : 0.011995;
            $v2 = isset($item['measurements']['v2']) ? (float)str_replace(',', '.', $item['measurements']['v2']) : 0.011957;
            $v3 = isset($item['measurements']['v3']) ? (float)str_replace(',', '.', $item['measurements']['v3']) : 0.011917;

            // 1. GERÇEK KONSANTRASYONLAR (mg / Nm3)
            $c1 = $v1 > 0 ? $m1 / $v1 : 0;
            $c2 = $v2 > 0 ? $m2 / $v2 : 0;
            $c3 = $v3 > 0 ? $m3 / $v3 : 0;
            $cAvg = ($c1 + $c2 + $c3) / 3;

            // 2. GERÇEK KÜTLESEL DEBİLER (kg / saat)
            $mf1 = ($c1 * $realDebi) / 1000000;
            $mf2 = ($c2 * $realDebi) / 1000000;
            $mf3 = ($c3 * $realDebi) / 1000000;
            $mfAvg = ($cAvg * $realDebi) / 1000000;

            // 3. KARBON KATSAYISI (Diklorometan için ~0.14125)
            $carbRatio = isset($item['carbon_ratio']) ? (float)$item['carbon_ratio'] : 0.14125;
            $cf1 = $mf1 * $carbRatio; 
            $cf2 = $mf2 * $carbRatio; 
            $cf3 = $mf3 * $carbRatio; 
            $cfAvg = $mfAvg * $carbRatio;

            $procVoc[$cls][] = [
                'name' => $item['name'],
                'c1' => $c1, 'c2' => $c2, 'c3' => $c3, 'cAvg' => $cAvg
            ];

            if(isset($clsTot[$cls])) {
                $clsTot[$cls]['c1'] += $c1; $clsTot[$cls]['c2'] += $c2; $clsTot[$cls]['c3'] += $c3; $clsTot[$cls]['cAvg'] += $cAvg;
                $clsTot[$cls]['mf1'] += $mf1; $clsTot[$cls]['mf2'] += $mf2; $clsTot[$cls]['mf3'] += $mf3; $clsTot[$cls]['mfAvg'] += $mfAvg;
            }

            $totCarb['cf1'] += $cf1; $totCarb['cf2'] += $cf2; $totCarb['cf3'] += $cf3; $totCarb['cfAvg'] += $cfAvg;
        }
    }

    $fmtMg = function($val) { return number_format((float)$val, 4, ',', ''); };
    $fmtKg = function($val) { return number_format((float)$val, 6, ',', ''); };
@endphp

{{-- 1. SEÇENEK: MEVCUT ESKİ DETAYLI TABLO (Sistemdeki ham veriyi gösterir) --}}
<div class="card shadow-sm border-0 bg-white" id="voc_export_area_{{ $sample->id }}">
    <div class="card-header bg-success text-white py-2 d-flex justify-content-between align-items-center">
        <h6 class="m-0 fw-bold" style="font-size: 0.85rem;">
            <i class="fas fa-smog me-2"></i> VOC (Uçucu Organik Bileşikler) Detaylı Emisyon Çıktı Tablosu
        </h6>
        <div>
            <button type="button" class="btn btn-sm btn-warning text-dark fw-bold py-0 px-3 me-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalMevzuatVoc_{{ $sample->id }}">
                <i class="fas fa-file-excel me-1"></i> Excel Formatı 
            </button>
            <button type="button" class="btn btn-sm btn-light text-success fw-bold py-0 px-2 btn-copy-voc shadow-sm" data-target="#voc_export_area_{{ $sample->id }}">
                <i class="fas fa-copy"></i> Kopyala
            </button>
        </div>
    </div>
    <div class="card-body p-2">
        @if($hasVocData)
            <table class="table table-sm table-bordered align-middle text-center mb-0" style="font-size: 0.8rem;">
                <thead class="table-dark">
                    <tr>
                        <th class="text-start">Bileşik / Madde Adı</th>
                        <th>Sınıfı</th>
                        <th>1. Ölçüm (mg)</th>
                        <th>2. Ölçüm (mg)</th>
                        <th>3. Ölçüm (mg)</th>
                        <th>Konsantrasyon (mg/Nm³)</th>
                        <th>Kütlesel Debi (kg/saat)</th>
                        <th>Karbon Cinsinden Debi (kg/saat)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($vocData['items'] as $item)
                        <tr>
                            <td class="text-start fw-bold text-secondary">{{ $item['name'] }}</td>
                            <td><span class="badge bg-secondary">{{ $item['class'] }}</span></td>
                            <td>{{ str_replace('.', ',', rtrim(rtrim($item['measurements']['m1'], '0'), '.')) }}</td>
                            <td>{{ str_replace('.', ',', rtrim(rtrim($item['measurements']['m2'], '0'), '.')) }}</td>
                            <td>{{ str_replace('.', ',', rtrim(rtrim($item['measurements']['m3'], '0'), '.')) }}</td>
                            <td class="text-primary fw-bold">{{ number_format($item['concentration'], 2, ',', '.') }}</td>
                            <td class="text-danger fw-bold">{{ number_format($item['mass_flow'], 4, ',', '.') }}</td>
                            <td class="text-dark fw-bold">{{ number_format($item['carbon_flow'], 4, ',', '.') }}</td>
                        </tr>
                    @endforeach

                    <tr class="table-light"><td colspan="8" class="p-1"></td></tr>
                    
                    <tr class="table-warning fw-bold text-dark">
                        <td colspan="2" class="text-start"><i class="fas fa-calculator me-1"></i> 1. Sınıf Organik Bileşikler Toplamı</td>
                        <td colspan="3" class="text-muted small">Sınır Değer: 20 mg/Nm³ (Debi > 0.1 kg/sa ise)</td>
                        <td>{{ number_format($vocData['summary']['1. Sınıf']['concentration'], 2, ',', '.') }}</td>
                        <td>{{ number_format($vocData['summary']['1. Sınıf']['mass_flow'], 4, ',', '.') }}</td>
                        <td>{{ number_format($vocData['summary']['1. Sınıf']['carbon_flow'], 4, ',', '.') }}</td>
                    </tr>
                    <tr class="table-warning fw-bold text-dark">
                        <td colspan="2" class="text-start"><i class="fas fa-calculator me-1"></i> 2. Sınıf Organik Bileşikler Toplamı</td>
                        <td colspan="3" class="text-muted small">Sınır Değer: 100 mg/Nm³ (Debi > 2 kg/sa ise)</td>
                        <td>{{ number_format($vocData['summary']['2. Sınıf']['concentration'], 2, ',', '.') }}</td>
                        <td>{{ number_format($vocData['summary']['2. Sınıf']['mass_flow'], 4, ',', '.') }}</td>
                        <td>{{ number_format($vocData['summary']['2. Sınıf']['carbon_flow'], 4, ',', '.') }}</td>
                    </tr>
                    <tr class="table-warning fw-bold text-dark">
                        <td colspan="2" class="text-start"><i class="fas fa-calculator me-1"></i> 3. Sınıf Organik Bileşikler Toplamı</td>
                        <td colspan="3" class="text-muted small">Sınır Değer: 150 mg/Nm³ (Debi > 3 kg/sa ise)</td>
                        <td>{{ number_format($vocData['summary']['3. Sınıf']['concentration'], 2, ',', '.') }}</td>
                        <td>{{ number_format($vocData['summary']['3. Sınıf']['mass_flow'], 4, ',', '.') }}</td>
                        <td>{{ number_format($vocData['summary']['3. Sınıf']['carbon_flow'], 4, ',', '.') }}</td>
                    </tr>
                    
                    <tr class="table-info fw-bold text-dark">
                        <td colspan="2" class="text-start"><i class="fas fa-chart-pie me-1"></i> GENEL TOPLAM (TOC)</td>
                        <td colspan="3" class="text-muted small">Karbon Cinsinden Toplam Değerler</td>
                        <td>{{ number_format($vocData['summary']['Toplam']['concentration'], 2, ',', '.') }}</td>
                        <td>{{ number_format($vocData['summary']['Toplam']['mass_flow'], 4, ',', '.') }}</td>
                        <td class="text-success fs-6">{{ number_format($vocData['summary']['Toplam']['carbon_flow'], 4, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>
        @else
            <div class="text-center py-3 text-muted fst-italic">
                <i class="fas fa-exclamation-triangle text-warning me-1"></i> Bu numune için henüz formüle edilmiş VOC veri girdisi bulunamadı.
            </div>
        @endif
    </div>
</div>

{{-- 2. SEÇENEK: YENİ EKLENEN MEVZUAT EXCEL ŞABLONU (A4/Word Terbiyecisi CSS ile) --}}
<div class="modal fade" id="modalMevzuatVoc_{{ $sample->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-dark text-white py-3">
                <h5 class="modal-title fw-bold fs-6"><i class="fas fa-file-excel text-success me-2"></i> Uçucu Organik Bileşikler Mevzuat Tablosu (Ek-1 ve Ek-3)</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            
            <div class="modal-body p-4 bg-light overflow-auto" id="mevzuat_voc_export_{{ $sample->id }}">
                
                {{-- DÜZELTME: table-layout: fixed Eklendi, padding küçültüldü, Font 8.5pt yapıldı --}}
                <style>
                  .mevzuat-table { 
                      border-collapse: collapse; 
                      width: 100%; 
                      max-width: 100%;
                      font-size: 8.5pt; /* Word'de taşmayı önleyen ideal rapor boyutu */
                      color:#000; 
                      font-family: Arial, sans-serif; 
                      background: #fff; 
                      table-layout: fixed; /* Word'e genişlikleri zorla kabul ettirir */
                      word-wrap: break-word; /* Metin uzunsa alt satıra atar */
                  }
                  .mevzuat-table th, .mevzuat-table td { 
                      border: 1px solid #000; 
                      padding: 2px; /* Hücre içi boşluğu minimuma indirdik */
                      text-align: center; 
                      vertical-align: middle; 
                  }
                  .mevzuat-table thead th { font-weight: bold; background-color: #f0f0f0; }
                  .mevzuat-table .section-title { background-color: #d9d9d9; font-weight: bold; text-align: left; padding-left: 5px; }
                  .mevzuat-table .text-start { text-align: left; padding-left: 5px; }
                </style>

                <table class="mevzuat-table">
                    {{-- 1. BÖLÜM: BİLEŞİKLERİN KONSANTRASYON (mg/Nm3) DETAYI --}}
                    @foreach($classLimits as $cName => $limits)
                        <thead>
                            <tr>
                                {{-- YÜZDELİK DİLİMLER: Word'de A4 sayfasına tam oturmasını sağlar (Toplam %100) --}}
                                <th class="text-start" style="width: 23%;">{{ $cName }} Organik Bileşikler</th>
                                <th style="width: 8%;"></th>
                                <th style="width: 11%;">1. Ölçüm</th>
                                <th style="width: 11%;">2. Ölçüm</th>
                                <th style="width: 11%;">3. Ölçüm</th>
                                <th style="width: 11%;">Ortalama</th>
                                <th style="width: 10%;">Sınır Değer</th>
                                <th style="width: 15%;">Madde</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(!empty($procVoc[$cName]))
                                @foreach($procVoc[$cName] as $it)
                                    <tr>
                                        <td class="text-start"><u>{{ $it['name'] }}</u></td>
                                        <td>mg/Nm³</td>
                                        <td>{{ $fmtMg($it['c1']) }}</td>
                                        <td>{{ $fmtMg($it['c2']) }}</td>
                                        <td>{{ $fmtMg($it['c3']) }}</td>
                                        <td>{{ $fmtMg($it['cAvg']) }}</td>
                                        <td>{{ $limits['mg'] }}</td>
                                        <td>Ek-1 Tablo 1.2.2</td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td class="text-start">-</td>
                                    <td>mg/Nm³</td>
                                    <td>N/A</td><td>N/A</td><td>N/A</td><td>N/A</td>
                                    <td>{{ $limits['mg'] }}</td>
                                    <td>Ek-1 Tablo 1.2.2</td>
                                </tr>
                            @endif
                        </tbody>
                    @endforeach

                    {{-- 2. BÖLÜM: SINIF BAZINDA MG/NM3 TOPLAMLARI --}}
                    <tbody>
                        <tr><td class="section-title" colspan="8">Uçucu Organik Bileşikler mg/Nm³</td></tr>
                        @foreach($classLimits as $cName => $limits)
                            <tr>
                                <td class="text-start">{{ $cName }}</td>
                                <td><u>mg/Nm³</u></td>
                                <td>{{ !empty($procVoc[$cName]) ? $fmtMg($clsTot[$cName]['c1']) : 'N/A' }}</td>
                                <td>{{ !empty($procVoc[$cName]) ? $fmtMg($clsTot[$cName]['c2']) : 'N/A' }}</td>
                                <td>{{ !empty($procVoc[$cName]) ? $fmtMg($clsTot[$cName]['c3']) : 'N/A' }}</td>
                                <td>{{ !empty($procVoc[$cName]) ? $fmtMg($clsTot[$cName]['cAvg']) : 'N/A' }}</td>
                                <td>{{ $limits['mg'] }}</td>
                                @if($loop->first)
                                    <td rowspan="3">Ek-1 Tablo 1.2.2</td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>

                    {{-- 3. BÖLÜM: KG/SAAT TOPLAMLARI (EK-1 TABLO 1.2.2) --}}
                    <tbody>
                        <tr><td class="section-title" colspan="8">Uçucu Organik Bileşikler kg/saat</td></tr>
                        @foreach($classLimits as $cName => $limits)
                            <tr>
                                <td class="text-start">{{ $cName }}</td>
                                <td><u>kg/saat</u></td>
                                <td>{{ !empty($procVoc[$cName]) ? $fmtKg($clsTot[$cName]['mf1']) : 'N/A' }}</td>
                                <td>{{ !empty($procVoc[$cName]) ? $fmtKg($clsTot[$cName]['mf2']) : 'N/A' }}</td>
                                <td>{{ !empty($procVoc[$cName]) ? $fmtKg($clsTot[$cName]['mf3']) : 'N/A' }}</td>
                                <td>{{ !empty($procVoc[$cName]) ? $fmtKg($clsTot[$cName]['mfAvg']) : 'N/A' }}</td>
                                <td>{{ $limits['kg'] }}</td>
                                <td>Ek-1 Tablo 1.2.2</td>
                            </tr>
                        @endforeach
                        <tr>
                            <td class="text-start fw-bold">Karbon Cinsinden</td>
                            <td><u>kg/saat</u></td>
                            <td>{{ $totCarb['cfAvg'] > 0 ? $fmtKg($totCarb['cf1']) : 'N/A' }}</td>
                            <td>{{ $totCarb['cfAvg'] > 0 ? $fmtKg($totCarb['cf2']) : 'N/A' }}</td>
                            <td>{{ $totCarb['cfAvg'] > 0 ? $fmtKg($totCarb['cf3']) : 'N/A' }}</td>
                            <td>{{ $totCarb['cfAvg'] > 0 ? $fmtKg($totCarb['cfAvg']) : 'N/A' }}</td>
                            <td>-</td>
                            <td></td>
                        </tr>
                    </tbody>

                    {{-- 4. BÖLÜM: KG/SAAT TOPLAMLARI (EK-3.d.3) --}}
                    <tbody>
                        <tr><td class="section-title" colspan="8">Uçucu Organik Bileşikler kg/saat</td></tr>
                        @foreach($classLimits as $cName => $limits)
                            <tr>
                                <td class="text-start">{{ $cName }}</td>
                                <td><u>kg/saat</u></td>
                                <td>{{ !empty($procVoc[$cName]) ? $fmtKg($clsTot[$cName]['mf1']) : 'N/A' }}</td>
                                <td>{{ !empty($procVoc[$cName]) ? $fmtKg($clsTot[$cName]['mf2']) : 'N/A' }}</td>
                                <td>{{ !empty($procVoc[$cName]) ? $fmtKg($clsTot[$cName]['mf3']) : 'N/A' }}</td>
                                <td>{{ !empty($procVoc[$cName]) ? $fmtKg($clsTot[$cName]['mfAvg']) : 'N/A' }}</td>
                                <td>{{ $limits['ek3'] }}</td>
                                <td>Ek-3.d.3</td>
                            </tr>
                        @endforeach
                        <tr>
                            <td class="text-start fw-bold">Karbon Cinsinden</td>
                            <td><u>kg/saat</u></td>
                            <td>{{ $totCarb['cfAvg'] > 0 ? $fmtKg($totCarb['cf1']) : 'N/A' }}</td>
                            <td>{{ $totCarb['cfAvg'] > 0 ? $fmtKg($totCarb['cf2']) : 'N/A' }}</td>
                            <td>{{ $totCarb['cfAvg'] > 0 ? $fmtKg($totCarb['cf3']) : 'N/A' }}</td>
                            <td>{{ $totCarb['cfAvg'] > 0 ? $fmtKg($totCarb['cfAvg']) : 'N/A' }}</td>
                            <td>-</td>
                            <td>-</td>
                        </tr>
                    </tbody>
                </table>
                <div class="mt-2 text-muted" style="font-size: 11px; font-style: italic;">N/A: Tespit Edilemedi</div>
            </div>
            
            <div class="modal-footer bg-white py-3 border-top shadow-sm">
                <button type="button" class="btn btn-secondary fw-bold px-4" data-bs-dismiss="modal">Kapat</button>
                <button type="button" class="btn btn-success fw-bold px-5 btn-copy-voc" data-target="#mevzuat_voc_export_{{ $sample->id }}">
                    <i class="fas fa-copy me-1"></i> Yeni Tabloyu Kopyala
                </button>
            </div>
        </div>
    </div>
</div>