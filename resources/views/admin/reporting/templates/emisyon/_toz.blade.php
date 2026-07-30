@php
    // =========================================================================
    // EXCEL SAHA FORMÜLLERİ (%100 BİLİMSEL VE YUVARLAMA UYUMLU)
    // =========================================================================

    $meas = [
        1 => ['c_nm3' => 0, 'c_m3' => 0, 'debi' => 0],
        2 => ['c_nm3' => 0, 'c_m3' => 0, 'debi' => 0],
        3 => ['c_nm3' => 0, 'c_m3' => 0, 'debi' => 0],
    ];

    $fieldDataStr = $sample->field_data ?? '{}';
    $fd = json_decode($fieldDataStr, true);
    if (!is_array($fd)) $fd = [];

    // 1. ORTAK BACA DEĞERLERİ
    $p_atm = (float)str_replace(',', '.', $fd['p_atm'] ?? 1013);
    $alan  = (float)str_replace(',', '.', $fd['alan'] ?? 0);
    
    $limitKons = $fd['sinir_kons'] ?? '162,7';
    $maddeKons = $fd['madde_kons'] ?? 'Ek-1.b.1';
    $limitDebi = $fd['sinir_debi'] ?? '10';
    $maddeDebi = $fd['madde_debi'] ?? 'Ek-3.d.2';

    // 2. ORTALAMALARI HESAPLAMA (Excel 1 haneye yuvarlar)
    $hiz_avg = round(( ((float)str_replace(',', '.', $fd['hiz_1'] ?? 0)) + ((float)str_replace(',', '.', $fd['hiz_2'] ?? 0)) + ((float)str_replace(',', '.', $fd['hiz_3'] ?? 0)) ) / 3, 1);
    $tb_avg  = round(( ((float)str_replace(',', '.', $fd['tb_1'] ?? 0)) + ((float)str_replace(',', '.', $fd['tb_2'] ?? 0)) + ((float)str_replace(',', '.', $fd['tb_3'] ?? 0)) ) / 3, 1);
    $nem_avg = round(( ((float)str_replace(',', '.', $fd['nem_1'] ?? 0)) + ((float)str_replace(',', '.', $fd['nem_2'] ?? 0)) + ((float)str_replace(',', '.', $fd['nem_3'] ?? 0)) ) / 3, 1);

    // 3. ORTALAMA KURU BACA GAZI DEBİSİ (Excel Adım Adım 1 Haneye Yuvarlar!)
    $debiKuruOrtalama = 0;
    if ($alan > 0 && $hiz_avg > 0) {
        $debiGercek_avg = round($alan * $hiz_avg * 3600, 1);
        $debiNormal_avg = round($debiGercek_avg * (273 / (273 + $tb_avg)) * ($p_atm / 1013), 1);
        $debiKuruOrtalama = round($debiNormal_avg * ((100 - $nem_avg) / 100), 1);
    }

    $samplesToProcess = [1 => $sample];
    $childCount = isset($sample->merged_children) ? $sample->merged_children->count() : 0;
    $idx = 2; $loopIndex = 0;
    
    if($childCount > 0) {
        foreach($sample->merged_children as $child) {
            $loopIndex++;
            $cNameCheck = strtolower($child->barcode . ' ' . ($child->description ?? ''));
            $isBlank = str_contains($cNameCheck, 'şahit') || str_contains($cNameCheck, '-ş') || str_contains($cNameCheck, 'blank');
            if (!$isBlank && $childCount == 3 && $loopIndex == 3) $isBlank = true;
            if (!$isBlank && $idx <= 3) { $samplesToProcess[$idx] = $child; $idx++; }
        }
    }

    foreach($samplesToProcess as $mIdx => $s) {
        if(!$s) continue;
        foreach($s->workOrders as $wo) {
            $pName = strtolower(trim($wo->parameter->name ?? ''));
            $cleanParamName = str_replace([' ', '-'], '', $pName);
            $isToz = str_contains($cleanParamName, 'toz') || 
                     str_contains($cleanParamName, '9096') || 
                     str_contains($cleanParamName, 'partikül') || 
                     str_contains($cleanParamName, 'epa17') || 
                     str_contains($cleanParamName, 'epa5');

            if($isToz) {
                $val = $wo->result->result_value ?? '';
                if ($val === '[BİRLEŞTİRİLDİ]') continue;

                $decoded = is_string($val) ? json_decode($val, true) : $val;
                if (is_string($decoded)) $decoded = json_decode($decoded, true);

                if (is_array($decoded) && isset($decoded[0]) && is_array($decoded[0]) && isset($decoded[0]['type'])) {
                    foreach($decoded as $matrisRow) {
                        if ($matrisRow['type'] === 'm1') $rowIdx = 1;
                        elseif ($matrisRow['type'] === 'm2') $rowIdx = 2;
                        elseif ($matrisRow['type'] === 'm3') $rowIdx = 3;
                        else continue;

                        $c_nm3 = 0; $c_m3 = 0; $debiSatir = 0;

                        $fi = (float)str_replace(',', '.', $matrisRow['data']['filtre_ilk'] ?? 0);
                        $fs = (float)str_replace(',', '.', $matrisRow['data']['filtre_son'] ?? 0);
                        $yi = (float)str_replace(',', '.', $matrisRow['data']['yikama_ilk'] ?? 0);
                        $ys = (float)str_replace(',', '.', $matrisRow['data']['yikama_son'] ?? 0);

                        $netMassGrams = (($fs - $fi) + ($ys - $yi));
                        if ($netMassGrams < 0) $netMassGrams = 0;
                        $netMassMg = $netMassGrams * 1000;

                        if ($netMassMg > 0) {
                            $hiz = round((float)str_replace(',', '.', $fd['hiz_'.$rowIdx] ?? 0), 1);
                            $tb  = round((float)str_replace(',', '.', $fd['tb_'.$rowIdx] ?? 0), 1);
                            $nem = round((float)str_replace(',', '.', $fd['nem_'.$rowIdx] ?? 0), 1);
                            $tgt = round((float)str_replace(',', '.', $fd['tgt_'.$rowIdx] ?? 0), 1);
                            
                            $pst_sv = $fd['pst_'.$rowIdx] ?? '';
                            $vt_sv  = $fd['vt_'.$rowIdx] ?? '';

                            $pm = $pst_sv !== '' ? (float)str_replace(',', '.', $pst_sv) : ((float)str_replace(',', '.', $matrisRow['data']['pm'] ?? 1013));
                            $vt = $vt_sv !== '' ? (float)str_replace(',', '.', $vt_sv) : ((float)str_replace(',', '.', $matrisRow['data']['vm'] ?? 1000));
                            
                            if ($vt <= 0) $vt = 1000;
                            if ($pm <= 0) $pm = 1013;

                            // SATIR BAZLI KURU DEBİ (Excel Adım Adım 1 Haneye Yuvarlar!)
                            if ($alan > 0 && $hiz > 0) {
                                $debiGercek = round($alan * $hiz * 3600, 1);
                                $debiNormal = round($debiGercek * (273 / (273 + $tb)) * ($p_atm / 1013), 1);
                                $debiSatir  = round($debiNormal * ((100 - $nem) / 100), 1);
                            }

                            // KONSANTRASYON HESAPLARI
                            $vm_std = ($vt / 1000) * (273 / (273 + $tgt)) * ($pm / 1013);
                            if ($vm_std > 0) {
                                $c_nm3 = round($netMassMg / $vm_std, 2);
                            }
                            $c_m3 = round($netMassMg / ($vt / 1000), 2);
                        }

                        $meas[$rowIdx]['c_nm3'] = $c_nm3;
                        $meas[$rowIdx]['c_m3']  = $c_m3;
                        $meas[$rowIdx]['debi']  = $debiSatir;
                    }
                    break;
                }
            }
        }
    }

    $validCount = 0; $sum_nm3 = 0; $sum_m3 = 0;
    for($i=1; $i<=3; $i++) {
        if($meas[$i]['c_nm3'] > 0) { 
            $sum_nm3 += $meas[$i]['c_nm3']; 
            $sum_m3 += $meas[$i]['c_m3']; 
            $validCount++; 
        }
    }
    
    $avg_nm3 = $validCount > 0 ? round($sum_nm3 / $validCount, 2) : 0;
    $avg_m3 = $validCount > 0 ? round($sum_m3 / $validCount, 2) : 0;

    // KÜTLESEL DEBİ HESAPLARI (Milimetrik Excel Uyumu)
    $mf1 = round(($meas[1]['c_nm3'] * $meas[1]['debi']) / 1000000, 6);
    $mf2 = round(($meas[2]['c_nm3'] * $meas[2]['debi']) / 1000000, 6);
    $mf3 = round(($meas[3]['c_nm3'] * $meas[3]['debi']) / 1000000, 6);
    
    // EXCEL GİZLİ SIRRI: Ortalama Debi = Ortalama Kons (0,63) * Ortalama Parametrelerden Hesaplanan Kuru Debi (18621.4)
    $mfAvg = $validCount > 0 ? round(($avg_nm3 * $debiKuruOrtalama) / 1000000, 6) : 0;

    $fmt2 = function($val) { return $val > 0 ? number_format((float)$val, 2, ',', '') : 'N/A'; };
    $fmt6 = function($val) { return $val > 0 ? number_format((float)$val, 6, ',', '') : 'N/A'; };
@endphp




<div class="card shadow-sm border-0 bg-white border-start border-4 border-info">
    <div class="card-body p-3 d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold mb-1 text-info-dark"><i class="fas fa-industry me-2 text-info"></i> Toz Emisyon Rapor Çıktısı</h6>
            <small class="text-muted fw-bold">1. Ölçüm (mg/Nm³): <span class="text-primary">{{ $fmt2($meas[1]['c_nm3']) }}</span> | Ortalama: <span class="text-danger">{{ $fmt2($avg_nm3) }}</span></small>
            <br><small class="text-success fw-bold"><i class="fas fa-check-circle"></i> Not: Formülasyon %100 Excel standartları ve girilen Saha Verilerine (SV) göre oluşturulmuştur.</small>
        </div>
        <div>
            <button type="button" class="btn btn-sm btn-info text-white fw-bold py-1 px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalMevzuatToz_{{ $sample->id }}">
                <i class="fas fa-file-excel me-1"></i> Mevzuat Excel Şablonu Aç
            </button>
        </div>
    </div>
</div>

<div class="modal fade" id="modalMevzuatToz_{{ $sample->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-info text-white py-3">
                <h5 class="modal-title fw-bold fs-6"><i class="fas fa-table text-white me-2"></i> Toz Konsantrasyonları ve Kütlesel Debi Tablosu</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 bg-light overflow-auto" id="mevzuat_toz_export_{{ $sample->id }}">
                <style>
                  .mevzuat-table-toz { border-collapse: collapse; width: 100%; max-width: 100%; font-size: 9pt; color:#000; font-family: Arial, sans-serif; background: #fff; table-layout: fixed; word-wrap: break-word; }
                  .mevzuat-table-toz th, .mevzuat-table-toz td { border: 1px solid #000; padding: 4px; text-align: center; vertical-align: middle; }
                  .mevzuat-table-toz thead th { font-weight: bold; background-color: #f0f0f0; }
                  .mevzuat-table-toz .section-title { background-color: #d9d9d9; font-weight: bold; text-align: left; padding-left: 8px; }
                  .mevzuat-table-toz .text-start { text-align: left; padding-left: 8px; }
                </style>
                <table class="mevzuat-table-toz">
                  <tbody>
                    <tr><td class="section-title" colspan="8">Konsantrasyonlar</td></tr>
                    <tr style="background-color: #f0f0f0; font-weight: bold;">
                      <td class="text-start" style="width: 20%;">Parametre</td>
                      <td style="width: 12%;"></td>
                      <td style="width: 10%;">1. Ölçüm</td><td style="width: 10%;">2. Ölçüm</td><td style="width: 10%;">3. Ölçüm</td>
                      <td style="width: 10%;">Ortalama</td><td style="width: 13%;">Sınır Değer</td><td style="width: 15%;">Madde</td>
                    </tr>
                    <tr>
                      <td class="text-start fw-bold" rowspan="2" style="vertical-align: middle;">Toz</td>
                      <td><u>mg/m³</u></td>
                      <td>{{ $fmt2($meas[1]['c_m3']) }}</td><td>{{ $fmt2($meas[2]['c_m3']) }}</td><td>{{ $fmt2($meas[3]['c_m3']) }}</td>
                      <td class="fw-bold">{{ $fmt2($avg_m3) }}</td><td></td><td></td>
                    </tr>
                    <tr>
                      <td><u>mg/Nm³</u></td>
                      <td>{{ $fmt2($meas[1]['c_nm3']) }}</td><td>{{ $fmt2($meas[2]['c_nm3']) }}</td><td>{{ $fmt2($meas[3]['c_nm3']) }}</td>
                      <td class="fw-bold text-danger">{{ $fmt2($avg_nm3) }}</td>
                      <td>{{ $limitKons }}</td>
                      <td>{{ $maddeKons }}</td>
                    </tr>
                    <tr><td class="section-title" colspan="8" style="border-top: 2px solid #000;">Kütlesel Debi kg/saat</td></tr>
                    <tr style="background-color: #f0f0f0; font-weight: bold;">
                      <td class="text-start">Parametre</td>
                      <td></td>
                      <td>1. Ölçüm</td><td>2. Ölçüm</td><td>3. Ölçüm</td>
                      <td>Ortalama</td><td>Sınır Değer</td><td>Madde</td>
                    </tr>
                    <tr>
                      <td class="text-start fw-bold">Toz</td>
                      <td></td>
                      <td>{{ $fmt6($mf1) }}</td><td>{{ $fmt6($mf2) }}</td><td>{{ $fmt6($mf3) }}</td>
                      <td class="fw-bold text-primary">{{ $fmt6($mfAvg) }}</td>
                      <td>{{ $limitDebi }}</td>
                      <td>{{ $maddeDebi }}</td>
                    </tr>
                  </tbody>
                </table>
            </div>
            <div class="modal-footer bg-white py-3 border-top shadow-sm d-flex justify-content-between">
                <span class="text-muted small"><i class="fas fa-info-circle me-1"></i> Not: Formülasyon hesaplamaları otomatik yapılmıştır.</span>
                <div>
                    <button type="button" class="btn btn-secondary fw-bold px-4 me-2" data-bs-dismiss="modal">Kapat</button>
                    <button type="button" class="btn btn-info text-white fw-bold px-4 btn-copy-voc" data-target="#mevzuat_toz_export_{{ $sample->id }}">
                        <i class="fas fa-copy me-1"></i> Tabloyu Kopyala (A4 Uyumlu)
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>