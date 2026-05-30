<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dış Kaynaklı Doküman Listesi Raporu</title>
  <style>
    /* Sayfa Ayarları */
    @page {
      size: A4 landscape;
      margin: 10mm;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: Arial, sans-serif;
      font-size: 8.5pt;
      background: #fff;
      color: #000;
    }

    /* Tablo Yapısı */
    table {
      width: 100%;
      border-collapse: collapse;
      table-layout: fixed; /* Sütun genişliklerini sabitlemek için */
    }

    /* Her sayfada tekrarlanacak başlık (thead) */
    thead {
      display: table-header-group;
    }

    /* Her sayfada tekrarlanacak alt bilgi (tfoot) - Opsiyonel */
    tfoot {
      display: table-footer-group;
    }

    /* ── HEADER (thead içinde tekrarlanacak) ── */
    .header-container {
      display: flex;
      align-items: stretch;
      border: 1px solid #000;
      width: 100%;
      background: #fff;
    }

    .header-logo {
      width: 42mm;
      border-right: 1px solid #000;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 4px 6px;
    }

    .header-logo img {
      max-width: 100%;
      max-height: 18mm;
      object-fit: contain;
    }

    .header-title {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 12pt;
      font-weight: bold;
      text-align: center;
      padding: 4px 8px;
    }

    .header-info {
      width: 62mm;
      border-left: 1px solid #000;
      display: flex;
      flex-direction: column;
    }

    .info-row {
      display: flex;
      border-bottom: 1px solid #000;
      font-size: 7pt;
    }

    .info-row:last-child {
      border-bottom: none;
    }

    .info-label {
      width: 50%;
      padding: 2px 5px;
      border-right: 1px solid #000;
    }

    .info-value {
      width: 50%;
      padding: 2px 5px;
      font-weight: bold;
      text-align: center;
    }

    /* ── TABLO BAŞLIKLARI ── */
    .table-headers th {
      background-color: #d9d9d9;
      border: 1px solid #000;
      padding: 4px;
      text-align: center;
      font-size: 7.5pt;
      font-weight: bold;
      vertical-align: middle;
    }

    /* ── TABLO İÇERİĞİ ── */
    tbody tr td {
      border: 1px solid #000;
      padding: 4px 5px;
      font-size: 7.5pt;
      vertical-align: middle;
      word-wrap: break-word; /* Uzun metinlerin taşmaması için */
    }

    .col-no      { width: 10mm; text-align: center; font-weight: bold; }
    .col-ad      { width: auto; text-align: left; }
    .col-mev     { width: 25mm; text-align: center; }
    .col-rev     { width: 25mm; text-align: center; }
    .col-deney   { width: 25mm; text-align: center; }
    .col-takip   { width: 22mm; text-align: center; }
    .col-kontrol { width: 35mm; text-align: center; }

    /* Satırların sayfa geçişinde bölünmesini engelle */
    tr {
      page-break-inside: avoid;
    }

    /* Ekran görünümü için (Opsiyonel) */
    @media screen {
      body {
        background: #f0f0f0;
        padding: 20px;
        display: flex;
        justify-content: center;
      }
      .report-container {
        width: 297mm;
        background: #fff;
        padding: 10mm;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
      }
    }
  </style>
</head>
<body>

<div class="report-container">
  <table>
    <thead>
      <!-- Sayfa Başlığı (Her sayfada tekrarlanır) -->
      <tr>
        <th colspan="7" style="padding: 0; border: none;">
          <div class="header-container">
            <div class="header-logo">
              <img src="http://193.111.78.218/set/logo_1775125150.png" alt="Logo" />
            </div>
            <div class="header-title">DIŞ KAYNAKLI DOKÜMAN LİSTESİ</div>
            <div class="header-info">
              <div class="info-row">
                <span class="info-label">Doküman No</span>
                <span class="info-value">LT-02-02</span>
              </div>
              <div class="info-row">
                <span class="info-label">Yayın Tarihi</span>
                <span class="info-value">11.01.2019</span>
              </div>
              <div class="info-row">
                <span class="info-label">Rev. No /Tarihi</span>
                <span class="info-value">01 / 03.03.2023</span>
              </div>
              <div class="info-row">
                <span class="info-label">Sayfa No</span>
                <span class="info-value">Sürekli</span>
              </div>
            </div>
          </div>
        </th>
      </tr>
      <!-- Tablo Sütun Başlıkları (Her sayfada tekrarlanır) -->
      <tr class="table-headers">
        <th class="col-no">NO</th>
        <th class="col-ad">DOKUMAN ADI</th>
        <th class="col-mev">Mevcut<br>Doküman Tarihi</th>
        <th class="col-rev">Doküman<br>Son Rev. Tarihi</th>
        <th class="col-deney">Deney Alanı</th>
        <th class="col-takip">Takip<br>Yöntemi</th>
        <th class="col-kontrol">Kontrol Tarihi ve<br>Kontrol Eden</th>
      </tr>
    </thead>
    
    <tbody>
      @foreach($methods as $index => $m)
      <tr>
        <td class="col-no">{{ $index + 1 }}.</td>
        <td class="col-ad">
            <strong>{{ $m->code }}:</strong> {{ $m->name }}
            @if($m->technique) <br><small>({{ $m->technique }})</small> @endif
        </td>
        <td class="col-mev">{{ $m->document_date ? \Carbon\Carbon::parse($m->document_date)->format('d.m.Y') : '-' }}</td>
        <td class="col-rev">{{ $m->last_revision_date ? \Carbon\Carbon::parse($m->last_revision_date)->format('d.m.Y') : '-' }}</td>
        <td class="col-deney">{{ $m->experiment_area ?? '-' }}</td>
        <td class="col-takip">{{ $m->tracking_method ?? '-' }}</td>
        <td class="col-kontrol">
            {{ $m->controlled_by ?? '-' }}<br>
            {{ $m->control_date ? \Carbon\Carbon::parse($m->control_date)->format('d.m.Y') : '-' }}
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>

</body>
</html>
