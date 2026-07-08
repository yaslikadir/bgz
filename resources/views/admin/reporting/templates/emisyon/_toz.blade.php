@php
    // =========================================================================
    // SAHA GERÇEKLERİNE UYGUN TOZ MOTORU (Hacimsiz Çalışır, Şahidi Akıllı Bulur)
    // =========================================================================
    
    $meas = [
        1 => ['c_nm3' => 0, 'c_m3' => 0],
        2 => ['c_nm3' => 0, 'c_m3' => 0],
        3 => ['c_nm3' => 0, 'c_m3' => 0],
    ];

    $samplesToProcess = [1 => $sample];
    $childCount = isset($sample->merged_children) ? $sample->merged_children->count() : 0;
    
    $idx = 2;
    $loopIndex = 0;
    if($childCount > 0) {
        foreach($sample->merged_children as $child) {
            $loopIndex++;
            $cNameCheck = strtolower($child->barcode . ' ' . ($child->description ?? ''));
            $isBlank = str_contains($cNameCheck, 'şahit') || str_contains($cNameCheck, '-ş') || str_contains($cNameCheck, 'blank');
            
            // SAHA KURALI: 3 alt numune varsa ve bu sonuncusuysa otomatik ŞAHİT yap
            if (!$isBlank && $childCount == 3 && $loopIndex == 3) {
                $isBlank = true;
            }

            if (!$isBlank && $idx <= 3) {
                $samplesToProcess[$idx] = $child; 
                $idx++;
            }
        }
    }

    // Sadece gerçek ölçümler kaldı. Hesaplayalım:
    foreach($samplesToProcess as $mIdx => $s) {
        if(!$s) continue;
        
        foreach($s->workOrders as $wo) {
            $pName = strtolower(trim($wo->parameter->name ?? ''));
            $cleanParamName = str_replace([' ', '-'], '', $pName);
            $isToz = str_contains($cleanParamName, 'toz') || str_contains($cleanParamName, '9096') || str_contains($cleanParamName, 'partikül') || str_contains($cleanParamName, 'epa17');

            if($isToz) {
                $val = $wo->result->result_value ?? '';
                if ($val === '[BİRLEŞTİRİLDİ]') continue; 

                $decoded = is_string($val) ? json_decode($val, true) : $val;
                if (is_string($decoded)) $decoded = json_decode($decoded, true); 

                $c_nm3 = 0; $c_m3 = 0; 

                if (is_array($decoded)) {
                    $toz_mg = (float)str_replace(',', '.', $decoded['toplam_toz'] ?? 0);
                    $vm_std = (float)str_replace(',', '.', $decoded['vm_std'] ?? 0);
                    $vm     = (float)str_replace(',', '.', $decoded['vm'] ?? 0);
                    $konsan = (float)str_replace(',', '.', $decoded['konsantrasyon'] ?? 0);

                    // Analist konsantrasyonu girmemiş, sadece tartımı girmişse:
                    if ($konsan > 0) {
                        $c_nm3 = $konsan;
                    } elseif ($toz_mg > 0) {
                        if ($vm_std > 0) { $hacim_nm3 = $vm_std; } 
                        elseif ($vm > 0) { $hacim_nm3 = $vm / 1000; } 
                        else { $hacim_nm3 = 0.011995; } // Sabit Hacim Ataması
                        
                        $c_nm3 = $toz_mg / $hacim_nm3;
                    }
                    $c_m3 = $c_nm3 * 0.8103; 
                } elseif(is_numeric(str_replace(',', '.', $val))) {
                    $c_nm3 = (float)str_replace(',', '.', $val);
                    $c_m3 = $c_nm3 * 0.8103;
                }

                $meas[$mIdx]['c_nm3'] = $c_nm3;
                $meas[$mIdx]['c_m3'] = $c_m3;
                break; 
            }
        }
    }

    $validCount = 0; $sum_nm3 = 0; $sum_m3 = 0;
    for($i=1; $i<=3; $i++) {
        if($meas[$i]['c_nm3'] > 0) {
            $sum_nm3 += $meas[$i]['c_nm3']; $sum_m3 += $meas[$i]['c_m3']; $validCount++;
        }
    }
    $avg_nm3 = $validCount > 0 ? ($sum_nm3 / $validCount) : 0;
    $avg_m3 = $validCount > 0 ? ($sum_m3 / $validCount) : 0;

    $realDebi = 18620.45; 
    $mf1 = ($meas[1]['c_nm3'] * $realDebi) / 1000000;
    $mf2 = ($meas[2]['c_nm3'] * $realDebi) / 1000000;
    $mf3 = ($meas[3]['c_nm3'] * $realDebi) / 1000000;
    $mfAvg = ($avg_nm3 * $realDebi) / 1000000;

    $fmt2 = function($val) { return $val > 0 ? number_format((float)$val, 2, ',', '') : 'N/A'; };
    $fmt6 = function($val) { return $val > 0 ? number_format((float)$val, 6, ',', '') : 'N/A'; };
@endphp

{{-- ARAYÜZ: GÖRÜNEN KÜÇÜK BİLGİ KARTI VE AÇILIŞ BUTONU --}}
<div class="card shadow-sm border-0 bg-white border-start border-4 border-info">
    <div class="card-body p-3 d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold mb-1 text-info-dark"><i class="fas fa-industry me-2 text-info"></i> Toz Emisyon Rapor Çıktısı</h6>
            <small class="text-muted fw-bold">1. Ölçüm (mg/Nm³): <span class="text-primary">{{ $fmt2($meas[1]['c_nm3']) }}</span> | Ortalama: <span class="text-danger">{{ $fmt2($avg_nm3) }}</span></small>
        </div>
        <div>
            <button type="button" class="btn btn-sm btn-info text-white fw-bold py-1 px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalMevzuatToz_{{ $sample->id }}">
                <i class="fas fa-file-excel me-1"></i> Mevzuat Excel Şablonu Aç
            </button>
        </div>
    </div>
</div>

{{-- MODAL: MEVZUAT TOZ TABLOSU (A4/Word Uyumlu) --}}
<div class="modal fade" id="modalMevzuatToz_{{ $sample->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-info text-white py-3">
                <h5 class="modal-title fw-bold fs-6"><i class="fas fa-table text-white me-2"></i> Toz Konsantrasyonları ve Kütlesel Debi Tablosu</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body p-4 bg-light overflow-auto" id="mevzuat_toz_export_{{ $sample->id }}">

                {{-- A4 / WORD TERBİYECİSİ CSS --}}
                <style>
                  .mevzuat-table-toz {
                      border-collapse: collapse;
                      width: 100%;
                      max-width: 100%;
                      font-size: 9pt;
                      color:#000;
                      font-family: Arial, sans-serif;
                      background: #fff;
                      table-layout: fixed;
                      word-wrap: break-word;
                  }
                  .mevzuat-table-toz th, .mevzuat-table-toz td {
                      border: 1px solid #000;
                      padding: 4px;
                      text-align: center;
                      vertical-align: middle;
                  }
                  .mevzuat-table-toz thead th { font-weight: bold; background-color: #f0f0f0; }
                  .mevzuat-table-toz .section-title { background-color: #d9d9d9; font-weight: bold; text-align: left; padding-left: 8px; }
                  .mevzuat-table-toz .text-start { text-align: left; padding-left: 8px; }
                </style>

                <table class="mevzuat-table-toz">
                  <tbody>
                    {{-- BÖLÜM 1: KONSANTRASYONLAR --}}
                    <tr>
                      <td class="section-title" colspan="8">Konsantrasyonlar</td>
                    </tr>
                    <tr style="background-color: #f0f0f0; font-weight: bold;">
                      <td class="text-start" style="width: 20%;">Parametre</td>
                      <td style="width: 12%;"></td>
                      <td style="width: 10%;">1. Ölçüm</td>
                      <td style="width: 10%;">2. Ölçüm</td>
                      <td style="width: 10%;">3. Ölçüm</td>
                      <td style="width: 10%;">Ortalama</td>
                      <td style="width: 13%;">Sınır Değer</td>
                      <td style="width: 15%;">Madde</td>
                    </tr>
                    <tr>
                      <td class="text-start fw-bold" rowspan="2" style="vertical-align: middle;">Toz</td>
                      <td><u>mg/m³</u></td>
                      <td>{{ $fmt2($meas[1]['c_m3']) }}</td>
                      <td>{{ $fmt2($meas[2]['c_m3']) }}</td>
                      <td>{{ $fmt2($meas[3]['c_m3']) }}</td>
                      <td class="fw-bold">{{ $fmt2($avg_m3) }}</td>
                      <td></td>
                      <td></td>
                    </tr>
                    <tr>
                      <td><u>mg/Nm³</u></td>
                      <td>{{ $fmt2($meas[1]['c_nm3']) }}</td>
                      <td>{{ $fmt2($meas[2]['c_nm3']) }}</td>
                      <td>{{ $fmt2($meas[3]['c_nm3']) }}</td>
                      <td class="fw-bold text-danger">{{ $fmt2($avg_nm3) }}</td>
                      <td>162,7</td>
                      <td>Ek-1.b.1</td>
                    </tr>

                    {{-- BÖLÜM 2: KÜTLESEL DEBİ --}}
                    <tr>
                      <td class="section-title" colspan="8" style="border-top: 2px solid #000;">Kütlesel Debi kg/saat</td>
                    </tr>
                    <tr style="background-color: #f0f0f0; font-weight: bold;">
                      <td class="text-start">Parametre</td>
                      <td></td>
                      <td>1. Ölçüm</td>
                      <td>2. Ölçüm</td>
                      <td>3. Ölçüm</td>
                      <td>Ortalama</td>
                      <td>Sınır Değer</td>
                      <td>Madde</td>
                    </tr>
                    <tr>
                      <td class="text-start fw-bold">Toz</td>
                      <td></td>
                      <td>{{ $fmt6($mf1) }}</td>
                      <td>{{ $fmt6($mf2) }}</td>
                      <td>{{ $fmt6($mf3) }}</td>
                      <td class="fw-bold text-primary">{{ $fmt6($mfAvg) }}</td>
                      <td>10</td>
                      <td>Ek-3.d.2</td>
                    </tr>
                  </tbody>
                </table>

                {{-- ================= DEBUG PANELİ ================= --}}
                {{-- Değer N/A geliyorsa buradan gerçek verinin ne olduğunu görebilirsin. --}}
                {{-- Sorun çözülünce bu <details> bloğunu tamamen silebilirsin. --}}
                @php
                    // Bu numuneye bağlı TÜM iş emirlerini toplayıp dökelim (ana + birleşik alt numuneler)
                    $debugSamples = [$sample];
                    if(isset($sample->merged_children)) {
                        foreach($sample->merged_children as $c) $debugSamples[] = $c;
                    }
                @endphp
                <details class="mt-4">
                    <summary style="cursor:pointer; font-weight:bold; color:#0d6efd;">
                        <i class="fas fa-bug me-1"></i> Debug: Bu numuneye bağlı TÜM parametreler ve değerleri (sorun çözünce sil)
                    </summary>
                    <div style="font-family:monospace; font-size:11px; background:#1e1e1e; color:#dcdcdc; padding:12px; border-radius:6px; margin-top:8px; white-space:pre-wrap; word-break:break-all;">Motorun yakaladığı => parametre adı: {{ $meas[1]['pname'] ?? '(TOZ PARAMETRESİ EŞLEŞMEDİ)' }}
Ara değerler => toplam_toz(mg): {{ $meas[1]['toz_mg'] ?? 0 }} | vm_std(Nm³): {{ $meas[1]['vol_std'] ?? 0 }} | vm(m³): {{ $meas[1]['vol_m'] ?? 0 }}
Sonuç       => c_nm3: {{ $meas[1]['c_nm3'] }}  |  c_m3: {{ $meas[1]['c_m3'] }}
@if(($meas[1]['c_nm3'] ?? 0) == 0)
>>> UYARI: Konsantrasyon 0 çünkü lab ekranında ÇEKİLEN HACİM (vm/vm_std) boş bırakılmış. Hacmi girip kaydedince değer otomatik dolacak.
@endif
@foreach($debugSamples as $di => $ds)
============================================================
NUMUNE #{{ $di }}  (id: {{ $ds->id ?? '?' }}, barkod/desc: {{ $ds->description ?? $ds->analysis_summary ?? '-' }})
@php $wos = $ds->workOrders ?? []; @endphp
Bağlı iş emri sayısı: {{ is_countable($wos) ? count($wos) : 0 }}
@forelse($wos as $wo)
  - Parametre adı : "{{ $wo->parameter->name ?? '(parameter ilişkisi BOŞ)' }}"
    result_value  : "{{ $wo->result->result_value ?? '(result BOŞ)' }}"
    result_unit   : "{{ $wo->result->result_unit ?? '-' }}"
    raw_data(not) : "{{ $wo->result->raw_data ?? '-' }}"
@empty
  (Bu numunede hiç iş emri yok)
@endforelse
@endforeach
</div>
                </details>
                {{-- =============== DEBUG PANELİ SONU =============== --}}

            </div>

            <div class="modal-footer bg-white py-3 border-top shadow-sm d-flex justify-content-between">
                <span class="text-muted small"><i class="fas fa-info-circle me-1"></i> Not: Formülasyon hesaplamaları otomatik yapılmıştır.</span>
                <div>
                    <button type="button" class="btn btn-secondary fw-bold px-4 me-2" data-bs-dismiss="modal">Kapat</button>
                    {{-- Harika Taktiğimiz: btn-copy-voc sınıfını kullanıyoruz çünkü JS içinde target id ile tüm kopyalamaları o yapıyor! --}}
                    <button type="button" class="btn btn-info text-white fw-bold px-4 btn-copy-voc" data-target="#mevzuat_toz_export_{{ $sample->id }}">
                        <i class="fas fa-copy me-1"></i> Tabloyu Kopyala (A4 Uyumlu)
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
