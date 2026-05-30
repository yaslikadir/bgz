<!DOCTYPE html>
<html lang="tr">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Analiz Raporu</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 9pt; color: #000; }
        table { width: 100%; border-collapse: collapse; }
        td, th { padding: 5px 6px; vertical-align: middle; }
        
        .info-table { border: 1px solid #000; margin-bottom: 10px; }
        .info-table td { border: 1px solid #000; }
        .info-label { width: 220px; background-color: #f0f0f0; font-weight: bold; font-size: 8pt; }
        .info-label-en { font-weight: normal; font-style: italic; font-size: 7pt; color: #555; display: block; }
        
        .result-table { border: 1px solid #000; margin-top: 15px; }
        .result-table th { background-color: #d9e2f3; border: 1px solid #000; padding: 6px; text-align: center; font-size: 8pt; font-weight: bold; }
        .result-table td { border: 1px solid #000; padding: 5px; font-size: 8pt; text-align: center; }
        
        .signature-table { border: 1px solid #000; margin-top: 20px; }
        .signature-table td { border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; width: 25%; font-size: 8pt; height: 80px; }
        .sig-header { background-color: #f0f0f0; font-weight: bold; height: auto !important; }
        
        .page-break { page-break-before: always; }
        .accreditation { font-size: 8pt; line-height: 1.5; margin-bottom: 15px; text-align: justify; }
        .notes { font-size: 8pt; line-height: 1.4; margin-top: 12px; }
        .attachments { margin-top: 20px; font-size: 9pt; }
        sup { font-size: 6pt; }
    </style>
</head>
<body>

    <table class="info-table">
        <tr>
            <td class="info-label">Müşterinin Adı<span class="info-label-en">Customer name</span></td>
            <td><strong>{{ $sample->offer->customer->name ?? '-' }}</strong></td>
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
        <tr>
            <td class="info-label">Numunenin alındığı Tarih<span class="info-label-en">Date of sampling</span></td>
            <td>{{ $sample->sampling_date ? \Carbon\Carbon::parse($sample->sampling_date)->format('d.m.Y') : '-' }}</td>
        </tr>
        <tr>
            <td class="info-label">Laboratuvara Kabul Tarihi<span class="info-label-en">The date of receipt of test item</span></td>
            <td>{{ $sample->accepted_at ? $sample->accepted_at->format('d.m.Y') : '-' }}</td>
        </tr>
        <tr>
            <td class="info-label">Analiz Başlama/Bitiş Tarihi<span class="info-label-en">Date of Test</span></td>
            <td>{{ $sample->analysis_start_date ?? '-' }} - {{ $sample->analysis_end_date ?? '-' }}</td>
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
        <p style="font-style: italic;">Akademi Çevre Entegre Atık Yönetimi Endüstri AŞ. accredited by TÜRKAK under registration number AB-1509-T for TS EN ISO/IEC 17025:2017 as test laboratory.</p>
        <br>
        <p>Türk Akreditasyon Kurumu (TÜRKAK) deney raporlarının tanınırlığı konusunda Avrupa Akreditasyon Birliği (EA) ile Çok Taraflı Anlaşma ve Uluslararası Laboratuvar Akreditasyon Birliği (ILAC) ile karşılıklı tanıma anlaşması imzalamıştır.</p>
        <p style="font-style: italic;">Turkish Accreditation Agency (TURKAK) is a signatory to the European co-operation for Accreditation (EA) Multilateral Agreement (MLA) and to the International Laboratory Accreditation Cooperation (ILAC) Mutual Recognition Arrangement (MRA) for the recognition of test reports.</p>
        <br>
        <p><sup>(AD)</sup> İşaretli parametrelerin ölçüm/analizi AB-1509-T TÜRKAK Akreditasyon Belgesi kapsamı dışında, diğer tüm parametrelerin ölçüm/analizi AB-1509-T TÜRKAK Akreditasyon Belgesi kapsamında gerçekleştirilmiştir.</p>
    </div>

    <table class="result-table">
        <thead>
            <tr>
                <th style="width: 28%; text-align: left;">Analizi Yapılan Parametreler</th>
                <th style="width: 10%;">Birim</th>
                <th style="width: 14%;">Analiz Sonucu</th>
                <th style="width: 20%;">{{ $sample->offer->customer->name ?? 'Deşarj Limitleri' }}</th>
                <th style="width: 28%;">Analiz Standardı</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sample->workOrders as $wo)
            <tr>
                <td style="text-align: left;">
                    {{ $wo->parameter->name ?? '-' }}
                    @if($wo->is_collaborative ?? false)<sup>İL</sup>@endif
                </td>
                <td>{{ $wo->result->result_unit ?? '-' }}</td>
                <td style="font-weight: bold;">{{ $wo->result->result_value ?? '-' }}</td>
                <td>{{ $wo->result->applied_limit_max ?? '-' }}</td>
                <td>{{ $wo->method->code ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="notes">
        <p><sup>İL</sup> İşaretli deney iş birliği laboratuvarına yaptırılmıştır.</p>
        <p><strong>NOT:</strong> İlgili işaretlemelerin bulunmadığı parametreler akreditasyon ve bakanlık yeterliliği kapsamı dâhilindedir.</p>
    </div>

    <div class="page-break"></div>

    <div class="attachments">
        <p><strong>EKLER;</strong></p>
        <p>Ek-1 Analiz Numunesine Ait Teklif, Fatura ve Ödemeye İlişkin Dekont</p>
        <p>Ek-2 MELBES Başvuru Formu</p>
        <p>Ek-3 Tedarikçi Laboratuvar Raporu</p>
    </div>

    <table class="signature-table">
        <tr>
            <td class="sig-header">Rapor Doğrulama / QR KOD</td>
            <td class="sig-header">Yayımlandığı Tarih<br><span style="font-weight: normal; font-style: italic; font-size: 7pt;">Date</span></td>
            <td class="sig-header">Deney Sorumlusu<br><span style="font-weight: normal; font-style: italic; font-size: 7pt;">Person in charge of test</span></td>
            <td class="sig-header">Onaylayan/Approval<br><span style="font-weight: normal; font-style: italic; font-size: 7pt;">Tarih/Date</span></td>
        </tr>
        <tr>
            <td style="vertical-align: bottom; color: #ccc; font-size: 7pt;">
                (QR Kod Alanı)
            </td>
            
            <td>
                <br><br>
                {{ $sample->completed_at ? $sample->completed_at->format('d.m.Y') : now()->format('d.m.Y') }}
            </td>
            <td>
                {{ $sample->analyst_name ?? 'Analiz Uzmanı' }}<br>
                <strong>{{ $sample->analyst_full_name ?? 'Yaren KOLAY' }}</strong><br>
                <span style="font-size: 7pt;">Laborant</span><br><br>
                <span style="font-size: 7pt; font-style: italic; color: #0066cc;">e-imzalıdır</span>
            </td>
            <td>
                Laboratuvar Sorumlusu<br>
                <strong>{{ $sample->lab_manager ?? 'İsa ÇAKIR' }}</strong><br>
                <span style="font-size: 7pt;">Kimyager</span><br>
                {{ $sample->completed_at ? $sample->completed_at->format('d.m.Y') : now()->format('d.m.Y') }}<br>
                <span style="font-size: 7pt; font-style: italic; color: #0066cc;">e-imzalıdır</span>
            </td>
        </tr>
    </table>

</body>
</html>