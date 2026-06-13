<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8"/>
    <title>Analiz Raporu - {{ $sample->barcode }}</title>
    
    {{-- ÖZEL BASE64 FAVICON EKLENDİ --}}
    <link rel="icon" type="image/png" href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABwAAAAcBAMAAACAI8KnAAAAMFBMVEVHcEwaWogbW4gaW4gaW4gbW4gbW4gbW4gaW4gaWogbW4gbW4gbW4gbW4gbW4gbW4gH6+xWAAAAEHRSTlMACSYeM7TUUhJC9sPog2qgrK/IRAAAALdJREFUeAFjIAyElJSUDBFc17S0tPAGOHfasm3bztxAcLd7ej47JwDnBjMwyB01gHM3MTCwZDvAuG5AWfajClAe47QtHR1Tz8L0+u46+v9/zicoj+PZqjVnTq26AVM7/Vne9Lo/Zw3gRgUxMNrl3EC2iKEsHYXbu74BmcuZqoDMZdntgMotRFU8EZkru94A3SKEf8V3IZyRN3P6t7MGiLBKy1n9GB5W/tnbtj4RgHOFjY0tgDxMAAB/tkZiT3E6gQAAAABJRU5ErkJggg==">
    
    <style>
        /* =========================================
           EKRAN VE A4 KAĞIT SİMÜLASYONU STİLLERİ
           ========================================= */
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 9pt;
            color: #222;
            background-color: #525659;
            margin: 0;
            padding: 30px 0;
        }

        .document-container {
            width: 210mm;
            min-height: 297mm;
            padding: 20mm 15mm;
            margin: 0 auto;
            background: white;
            box-shadow: 0 10px 20px rgba(0,0,0,0.3);
            box-sizing: border-box;
            position: relative;
        }

        /* =========================================
           TABLO VE İÇERİK STİLLERİ (VOC Formatına Uygun)
           ========================================= */
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { padding: 6px 8px; border: 1px solid #000; vertical-align: middle; }

        .info-table td { font-size: 8.5pt; }
        .info-label { width: 35%; background-color: #f2f2f2; font-weight: bold; }
        .info-label-en { font-weight: normal; font-style: italic; font-size: 7pt; color: #555; display: block; margin-top: 2px; }

        .result-table { border: 1.5px solid #000; margin-top: 15px; }
        .result-table th { background-color: #d9e2f3; text-align: center; font-size: 8.5pt; font-weight: bold; border: 1px solid #000; }
        .result-table td { font-size: 8.5pt; text-align: center; border: 1px solid #000; }

        .inner-table { width: 100%; border-collapse: collapse; border: none; margin: 0; }
        .inner-table td { border: none !important; padding: 3px 5px; border-bottom: 1px dotted #ccc !important; font-size: 8pt; }
        .inner-table tr:last-child td { border-bottom: none !important; }
        .inner-val { font-weight: bold; color: #000; text-align: right; }
        .inner-name { text-align: left; color: #444; }

        .signature-table { margin-top: 40px; border: 1.5px solid #000; }
        .signature-table td { text-align: center; vertical-align: top; width: 25%; font-size: 8pt; height: 90px; }
        .sig-header { background-color: #f2f2f2; font-weight: bold; height: auto !important; padding: 6px; border-bottom: 1px solid #000; }

        .text-left { text-align: left !important; }
        .font-bold { font-weight: bold; }
        .page-break { page-break-before: always; margin-top: 40px; }
        
        .accreditation, .notes, .attachments { font-size: 8.5pt; line-height: 1.6; text-align: justify; margin-bottom: 20px; }
        sup { font-size: 6.5pt; }

        /* =========================================
           YAZDIRMA BUTONU KONTROLLERİ
           ========================================= */
        .print-controls {
            position: fixed;
            top: 30px;
            right: 30px;
            background: #fff;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.4);
            z-index: 1000;
            text-align: center;
        }
        .btn-print {
            background-color: #198754;
            color: white;
            border: none;
            padding: 12px 24px;
            font-size: 15px;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.2s;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .btn-print:hover { background-color: #157347; transform: translateY(-2px); }
        .print-hint { font-size: 11px; color: #666; margin-top: 8px; display: block; }

        @media print {
            @page { size: A4; margin: 10mm; }
            body { background: transparent; padding: 0; margin: 0; }
            .document-container { box-shadow: none; margin: 0; padding: 0; width: 100%; min-height: auto; }
            .print-controls { display: none !important; }
            .page-break { page-break-before: always; margin-top: 0; }
        }
    </style>
</head>
<body>

    <div class="print-controls">
        <button class="btn-print" onclick="window.print()">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                <path d="M2.5 8a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1z"/>
                <path d="M5 1a2 2 0 0 0-2 2v2H2a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v1a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-1h1a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-1V3a2 2 0 0 0-2-2H5zM4 3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2H4V3zm1 5a2 2 0 0 0-2 2v1H2a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-1v-1a2 2 0 0 0-2-2H5zm7 2v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1z"/>
            </svg>
            A4 PDF YAZDIR
        </button>
        <span class="print-hint">Sayfayı PDF olarak kaydetmek için tıklayın</span>
    </div>

    <div class="document-container">

        <table class="info-table">
            <tr>
                <td class="info-label">Müşterinin Adı<span class="info-label-en">Customer name</span></td>
                <td><strong style="font-size: 9.5pt;">{{ $sample->offer->customer->name ?? '-' }}</strong></td>
            </tr>
            <tr>
                <td class="info-label">Müşteri Adresi<span class="info-label-en">Customer address</span></td>
                <td>{{ $sample->offer->customer->address ?? '-' }}</td>
            </tr>
            <tr>
                <td class="info-label">Teklif Numarası<span class="info-label-en">Order No</span></td>
                <td>{{ $sample->offer->offer_no ?? '-' }}</td>
            </tr>
            <tr>
                <td class="info-label">Rapor Numarası<span class="info-label-en">Number of the Report</span></td>
                <td><strong>{{ $sample->barcode }}</strong></td>
            </tr>
            <tr>
                <td class="info-label">Rapor Tarihi<span class="info-label-en">Date of the Report</span></td>
                <td>{{ $sample->completed_at ? $sample->completed_at->format('d.m.Y') : now()->format('d.m.Y') }}</td>
            </tr>
            <tr>
                <td class="info-label">Numuneyi Alan/Taşıyan<span class="info-label-en">Sampler/Carrier</span></td>
                <td>{{ $sample->sampler ?? 'Yetkili Laboratuvar Personeli' }}</td>
            </tr>
            <tr>
                <td class="info-label">Numunenin Adı, Tarifi Ve Durumu<span class="info-label-en">Name, identity and condition of test item</span></td>
                <td>{{ $sample->description ?? 'Atık Su' }}</td>
            </tr>

            {{-- YENİ: AKILLI TARİH SİSTEMİ EKLENDİ --}}
            @php
                // Numune Alma Tarihi: Önce numuneye, yoksa teklife bakar
                $sampDate = $sample->sampling_date ?? $sample->offer->sampling_date ?? null;
                
                // Analiz Başlama Tarihi: Önce özel alana, yoksa laboratuvara kabul tarihine bakar
                $aStart = $sample->analysis_start_date ?? $sample->accepted_at ?? null;
                
                // Analiz Bitiş Tarihi: Önce özel alana, yoksa raporun bitiş tarihine, o da yoksa bugüne bakar
                $aEnd = $sample->analysis_end_date ?? $sample->completed_at ?? now();
            @endphp

            <tr>
                <td class="info-label">Numunenin alındığı Tarih<span class="info-label-en">Date of sampling</span></td>
                <td>{{ $sampDate ? \Carbon\Carbon::parse($sampDate)->format('d.m.Y') : '-' }}</td>
            </tr>
            <tr>
                <td class="info-label">Laboratuvara Kabul Tarihi<span class="info-label-en">The date of receipt of test item</span></td>
                <td>{{ $sample->accepted_at ? $sample->accepted_at->format('d.m.Y') : '-' }}</td>
            </tr>
            <tr>
                <td class="info-label">Analiz Başlama/Bitiş Tarihi<span class="info-label-en">Date of Test</span></td>
                <td>{{ $aStart ? \Carbon\Carbon::parse($aStart)->format('d.m.Y') : '-' }} - {{ $aEnd ? \Carbon\Carbon::parse($aEnd)->format('d.m.Y') : '-' }}</td>
            </tr>
            <tr>
                <td class="info-label">Numunenin Alınış Amacı<span class="info-label-en">Purpose of sampling</span></td>
                <td>{{ $sample->sampling_purpose ?? 'İç İzleme' }}</td>
            </tr>
            <tr>
                <td class="info-label">Numunenin Alınma Standardı<span class="info-label-en">Standard of sampling</span></td>
                <td>{{ $sample->sampling_standard ?? 'Kompozit (2 Saatlik) / TS ISO 5667-10' }}</td>
            </tr>
            <tr>
                <td class="info-label">Numune Kabı/Miktarı<span class="info-label-en">Sample bottle/volume</span></td>
                <td>{{ $sample->sample_container ?? 'Plastik Kap (1*250 mL + 3*1000 mL + 1*5000 mL), Cam Kap (2*1000 mL)' }}</td>
            </tr>
            <tr>
                <td class="info-label">Şahit Numune Bilgisi<span class="info-label-en">Information Of Witness Sample</span></td>
                <td>{{ $sample->witness_sample ?? '-' }}</td>
            </tr>
            <tr>
                <td class="info-label">Ortam Koşulları<span class="info-label-en">Enviromental Conditions</span></td>
                <td>{{ $sample->environmental_conditions ?? 'Açık 6°C' }}</td>
            </tr>
            <tr>
                <td class="info-label">Numuneye Uygulanan İşlemler<span class="info-label-en">Procedure applied to sample</span></td>
                <td>{{ $sample->applied_procedures ?? 'Soğuk Zincir ve Kimyasal Koruma' }}</td>
            </tr>
            <tr>
                <td class="info-label">Tutanak Numarası /Mühür No<span class="info-label-en">Number of seal</span></td>
                <td>{{ $sample->seal_number ?? '-' }}</td>
            </tr>
            <tr>
                <td class="info-label">Numune Alma Noktası<span class="info-label-en">Place of sampling</span></td>
                <td>{{ $sample->sampling_point ?? '-' }}</td>
            </tr>
            <tr>
                <td class="info-label">Raporun Sayfa Sayısı<span class="info-label-en">Number of pages of the Report</span></td>
                <td>3</td>
            </tr>
            <tr>
                <td class="info-label">Açıklamalar<span class="info-label-en">Remarks</span></td>
                <td>{{ $sample->remarks ?? 'Su Kirliliği Kontrol Yönetmeliği' }}</td>
            </tr>
        </table>

        <div class="page-break"></div>

        <div class="accreditation">
            <p>Deney laboratuvarı olarak faaliyet gösteren Akademi Çevre Entegre Atık Yönetimi Endüstri AŞ, TÜRKAK'tan AB-1509-T ile TS EN ISO/IEC 17025:2017 standardına göre akredite edilmiştir.</p>
            <p style="font-style: italic; color: #555;">Akademi Çevre Entegre Atık Yönetimi Endüstri AŞ. accredited by TÜRKAK under registration number AB-1509-T for TS EN ISO/IEC 17025:2017 as test laboratory.</p>
            <br>
            <p>Türk Akreditasyon Kurumu (TÜRKAK) deney raporlarının tanınırlığı konusunda Avrupa Akreditasyon Birliği (EA) ile Çok Taraflı Anlaşma ve Uluslararası Laboratuvar Akreditasyon Birliği (ILAC) ile karşılıklı tanıma anlaşması imzalamıştır.</p>
            <p style="font-style: italic; color: #555;">Turkish Accreditation Agency (TURKAK) is a signatory to the European co-operation for Accreditation (EA) Multilateral Agreement (MLA) and to the International Laboratory Accreditation Cooperation (ILAC) Mutual Recognition Arrangement (MRA) for the recognition of test reports.</p>
            <br>
            <p><sup>(AD)</sup> İşaretli parametrelerin ölçüm/analizi AB-1509-T TÜRKAK Akreditasyon Belgesi kapsamı dışında, diğer tüm parametrelerin ölçüm/analizi AB-1509-T TÜRKAK Akreditasyon Belgesi kapsamında gerçekleştirilmiştir.</p>
        </div>

        <table class="result-table">
            <thead>
                <tr>
                    <th style="width: 28%; text-align: left; padding-left: 10px;">Analizi Yapılan Parametreler</th>
                    <th style="width: 10%;">Birim</th>
                    <th style="width: 16%;">Analiz Sonucu</th>
                    <th style="width: 18%;">{{ $sample->offer->customer->name ?? 'Deşarj Limitleri' }}</th>
                    <th style="width: 28%;">Analiz Standardı</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sample->workOrders as $wo)
                @php
                    $valStr = $wo->result->result_value ?? '';
                    $isJson = false;
                    $decoded = [];
                    if(is_string($valStr) && is_array(json_decode($valStr, true)) && (json_last_error() == JSON_ERROR_NONE)) {
                        $isJson = true;
                        $decoded = json_decode($valStr, true);
                    }
                @endphp
                <tr>
                    <td class="text-left" style="padding-left: 10px;">
                        <strong style="color: #111;">{{ $wo->parameter->name ?? '-' }}</strong>
                        @if($wo->is_collaborative ?? false)<sup style="color: red;">İL</sup>@endif
                    </td>
                    <td>{{ $wo->result->result_unit ?? '-' }}</td>
                    
                    <td style="padding: 0;">
                        @if($isJson)
                            <table class="inner-table">
                                @foreach($decoded as $sub)
                                    @if(!empty($sub['value']))
                                        <tr>
                                            <td class="inner-name">{{ $sub['name'] ?? $sub['code'] }}:</td>
                                            <td class="inner-val">{{ $sub['value'] }} {{ $sub['unit'] ?? '' }}</td>
                                        </tr>
                                    @endif
                                @endforeach
                            </table>
                        @else
                            <span class="font-bold" style="font-size: 9pt;">{{ $valStr }}</span>
                        @endif
                    </td>
                    
                    <td>{{ $wo->result->applied_limit_max ?? '-' }}</td>
                    <td style="color: #333;">{{ $wo->method->code ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="notes">
            <p><sup style="color: red;">İL</sup> İşaretli deney iş birliği laboratuvarına yaptırılmıştır.</p>
            <p><strong>NOT:</strong> İlgili işaretlemelerin bulunmadığı parametreler akreditasyon ve bakanlık yeterliliği kapsamı dâhilindedir.</p>
        </div>

        <div class="page-break"></div>

        <div class="attachments">
            <p style="font-size: 10pt; border-bottom: 1px solid #ccc; padding-bottom: 5px; margin-bottom: 10px;"><strong>EKLER;</strong></p>
            <p>Ek-1 Analiz Numunesine Ait Teklif, Fatura ve Ödemeye İlişkin Dekont</p>
            <p>Ek-2 MELBES Başvuru Formu</p>
            <p>Ek-3 Tedarikçi Laboratuvar Raporu</p>
        </div>

        <table class="signature-table">
            <tr>
                <td class="sig-header">Rapor Doğrulama / QR KOD</td>
                <td class="sig-header">Yayımlandığı Tarih<br><span style="font-weight: normal; font-style: italic; font-size: 7pt; color: #555;">Date</span></td>
                <td class="sig-header">Deney Sorumlusu<br><span style="font-weight: normal; font-style: italic; font-size: 7pt; color: #555;">Person in charge of test</span></td>
                <td class="sig-header">Onaylayan/Approval<br><span style="font-weight: normal; font-style: italic; font-size: 7pt; color: #555;">Tarih/Date</span></td>
            </tr>
            <tr>
                <td style="vertical-align: bottom; color: #aaa; font-size: 7pt;">
                    (QR Kod Alanı)
                </td>
                
                <td style="vertical-align: middle;">
                    {{ $sample->completed_at ? $sample->completed_at->format('d.m.Y') : now()->format('d.m.Y') }}
                </td>
                <td>
                    <span style="color: #444;">{{ $sample->analyst_name ?? 'Analiz Uzmanı' }}</span><br>
                    <strong style="font-size: 9pt;">{{ $sample->analyst_full_name ?? '' }}</strong><br>
                    <span style="font-size: 7.5pt; color: #666;">Laborant</span><br><br>
                    <span style="font-size: 8pt; font-style: italic; color: #0d6efd; border: 1px solid #0d6efd; padding: 2px 6px; border-radius: 4px;">e-imzalıdır</span>
                </td>
                <td>
                    <span style="color: #444;">Laboratuvar Sorumlusu</span><br>
                    <strong style="font-size: 9pt;">{{ $sample->lab_manager ?? '' }}</strong><br>
                    <span style="font-size: 7.5pt; color: #666;">Kimyager</span><br>
                    <span style="font-size: 8pt; margin-top: 5px; display: inline-block;">{{ $sample->completed_at ? $sample->completed_at->format('d.m.Y') : now()->format('d.m.Y') }}</span><br><br>
                    <span style="font-size: 8pt; font-style: italic; color: #0d6efd; border: 1px solid #0d6efd; padding: 2px 6px; border-radius: 4px;">e-imzalıdır</span>
                </td>
            </tr>
        </table>

    </div>
</body>
</html>