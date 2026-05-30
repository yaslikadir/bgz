<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Numune Teslim Formu - F-16/01</title>
  <style>
    @page {
      size: A4 landscape;
      margin: 0;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: Arial, Helvetica, sans-serif;
      font-size: 10px;
      background: #fff;
      color: #000;
    }

    .page {
      width: 297mm;
      min-height: 210mm;
      margin: 0 auto;
      padding: 8mm 8mm 8mm 8mm;
      background: #fff;
    }

    /* ── HEADER ── */
    .header {
      width: 100%;
      border: 1px solid #000;
      border-collapse: collapse;
      margin-bottom: 6px;
    }

    .header td {
      border: 1px solid #000;
      padding: 3px 6px;
      vertical-align: middle;
    }

    .header .title-cell {
      font-size: 13px;
      font-weight: bold;
      text-align: center;
      letter-spacing: 0.5px;
    }

    .header .meta-cell {
      font-size: 9px;
      white-space: nowrap;
    }

    .header .meta-cell span {
      font-weight: bold;
    }

    /* ── MAIN TABLE ── */
    .main-table {
      width: 100%;
      border-collapse: collapse;
      table-layout: fixed;
    }

    .main-table th,
    .main-table td {
      border: 1px solid #000;
      text-align: center;
      vertical-align: middle;
      padding: 2px 3px;
      line-height: 1.3;
      word-wrap: break-word;
    }

    .main-table thead tr th {
      background-color: #d9d9d9;
      font-size: 8.5px;
      font-weight: bold;
    }

    /* Column widths */
    .col-sira        { width: 4%; }
    .col-tarih       { width: 8%; }
    .col-teklif      { width: 7%; }
    .col-olcum       { width: 8%; }
    .col-numune      { width: 22%; }
    .col-teslim-eden { width: 13%; }
    .col-teslim-alan { width: 13%; }
    .col-lab-tarih   { width: 8%; }
    .col-lab-sorumlu { width: 13%; }
    .col-notlar      { width: 4%; }

    /* Data rows */
    .main-table tbody tr td {
      font-size: 8.5px;
      height: 8mm;
    }

    .sub-header {
      font-size: 7.5px;
      font-weight: normal;
      font-style: italic;
      color: #444;
    }

    .data-row td {
      height: 22mm; /* İmzalar sığsın diye yüksekliği biraz artırdık */
      vertical-align: middle;
      padding-top: 3px;
    }

    /* İmza Stilleri */
    .signature-img {
      max-height: 35px;
      max-width: 90%;
      object-fit: contain;
      display: block;
      margin: 2px auto 0 auto;
    }

    .personnel-name {
      display: block;
      font-weight: bold;
    }

    @media print {
      body { background: none; padding: 0; }
      .page { padding: 8mm; margin: 0; }
    }
  </style>
</head>
<body onload="window.print();">
<div class="page">

  <table class="header">
    <tr>
      <td class="title-cell" rowspan="2" style="width:60%;">NUMUNE TESLİM FORMU</td>
      <td class="meta-cell"><span>Doküman No:</span> F-16/01</td>
      <td class="meta-cell"><span>Yayın Tarihi:</span> 12.01.2017</td>
    </tr>
    <tr>
      <td class="meta-cell"><span>Rev. No/Tarihi:</span> 03/04.07.2022</td>
      <td class="meta-cell"><span>Sayfa No:</span> 1/1</td>
    </tr>
  </table>

  <table class="main-table">
    <thead>
      <tr>
        <th class="col-sira" rowspan="2">Sıra<br>No</th>
        <th class="col-tarih" rowspan="2">Numune<br>Teslim Tarihi</th>
        <th class="col-teklif" rowspan="2">Teklif No</th>
        <th class="col-olcum" rowspan="2">Ölçüm Tarihi</th>
        <th class="col-numune" rowspan="2">Numune Cinsi, Adedi ve<br>Ölçüm Parametresi</th>
        <th class="col-teslim-eden">Numuneyi<br>Teslim Eden<br><span class="sub-header">Deney Sorumlusu</span></th>
        <th class="col-teslim-alan">Numuneyi<br>Teslim Alan<br><span class="sub-header">Numune Kabul Sorumlusu</span></th>
        <th class="col-lab-tarih" rowspan="2">Numunenin<br>Laboratuvara<br>Teslim Tarihi</th>
        <th class="col-lab-sorumlu">Numuneyi<br>Teslim Alan<br><span class="sub-header">Laboratuvar/Analiz Sorumlusu</span></th>
        <th class="col-notlar" rowspan="2">Özel<br>Notlar</th>
      </tr>
      <tr>
        <th class="col-teslim-eden"><span class="sub-header">Ad Soyad/İmza</span></th>
        <th class="col-teslim-alan"><span class="sub-header">Ad Soyad/İmza</span></th>
        <th class="col-lab-sorumlu"><span class="sub-header">Ad Soyad/İmza</span></th>
      </tr>
    </thead>
    <tbody>
      @php
         $rowCount = 5; 
         
         // Dijital Ayak İzi ve İmza Değişkenleri
         $personnelName = '';
         $personnelSignature = null;
         $acceptedFormDate = \Carbon\Carbon::now()->format('d.m.Y');
         
         $labAcceptorName = ''; 
         $labAcceptorSignature = null;
         $labAcceptedDate = ''; 

         $firstSample = isset($samples) && $samples->count() > 0 ? $samples->first() : null;
         
         if ($firstSample) {
             // 1. AŞAMA: Numune Kabul / Teslim Eden Personel
             if ($firstSample->acceptor) {
                 $personnelName = $firstSample->acceptor->name;
                 $personnelSignature = $firstSample->acceptor->signature_stamp;
             } else {
                 $userId = $firstSample->acceptor_id ?? $firstSample->accepted_by;
                 if ($userId) {
                     $user = \App\Models\User::find($userId);
                     if ($user) {
                         $personnelName = $user->name;
                         $personnelSignature = $user->signature_stamp;
                     }
                 }
             }
             
             if ($firstSample->accepted_at) {
                 $acceptedFormDate = $firstSample->accepted_at->format('d.m.Y');
             }

             // 2. AŞAMA: Laboratuvara Teslim Alan Analist
             if ($firstSample->lab_accepted_at) {
                 $labAcceptorName = $firstSample->labAcceptor->name ?? '';
                 $labAcceptorSignature = $firstSample->labAcceptor->signature_stamp ?? null;
                 $labAcceptedDate = $firstSample->lab_accepted_at->format('d.m.Y');
             }
         }
      @endphp
      
      @for ($i = 0; $i < $rowCount; $i++)
          @if(isset($samples[$i]))
              @php 
                $s = $samples[$i]; 
                $numuneIcerik = ($s->description ?? '-') . ' / ' . ($s->analysis_summary ?? '-');
              @endphp
              <tr class="data-row">
                <td>{{ $i + 1 }}</td>
                <td>{{ $acceptedFormDate }}</td>
                <td>{{ $offer->offer_no ?? '-' }}</td>
                <td>{{ $commonDates ?? '-' }}</td>
                <td>{{ $numuneIcerik }}</td>
                
                <td>
                    <span class="personnel-name">{{ $personnelName }}</span>
                    @if($personnelSignature)
                        <img src="{{ asset($personnelSignature) }}" class="signature-img" alt="İmza">
                    @endif
                </td>
                
                <td>
                    <span class="personnel-name">{{ $personnelName }}</span>
                    @if($personnelSignature)
                        <img src="{{ asset($personnelSignature) }}" class="signature-img" alt="İmza">
                    @endif
                </td>
                
                <td>{{ $labAcceptedDate }}</td>
                <td>
                    <span class="personnel-name">{{ $labAcceptorName }}</span>
                    @if($labAcceptorSignature)
                        <img src="{{ asset($labAcceptorSignature) }}" class="signature-img" alt="İmza">
                    @endif
                </td>
                <td>{{ $s->notes ?? '-' }}</td>
              </tr>
          @else
              <tr class="data-row">
                <td>{{ $i + 1 }}</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
              </tr>
          @endif
      @endfor
    </tbody>
  </table>

</div>
</body>
</html>