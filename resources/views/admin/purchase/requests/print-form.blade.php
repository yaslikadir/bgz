<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>FR-06-01 Satın Alma Talep Formu</title>
    <style>
        @page {
            size: A4 landscape; /* Yatay */
            margin: 5mm; /* Kenar boşlukları daraltıldı */
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11px; /* Yazı boyutu küçültüldü */
            color: #000;
            background: #fff;
        }
        .container {
            width: 100%;
            max-width: 100%; /* Tam genişlik */
            margin: 0 auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5px; /* Tablo arası boşluk azaldı */
        }
        td, th {
            border: 1px solid #000;
            padding: 2px 4px; /* Hücre içi boşluk (padding) sıkılaştırıldı */
            vertical-align: middle;
            line-height: 1.2;
        }
        .text-center { text-align: center; }
        .text-left { text-align: left; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .bg-green { 
            background-color: #92d050 !important; 
            -webkit-print-color-adjust: exact; 
            print-color-adjust: exact;
        }
        
        /* Logo Ayarları */
        .logo-container {
            width: 150px;
            text-align: center;
            height: 90px; /* Sabit yükseklik */
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }
        .logo-img {
            max-width: 100px;
            max-height: 60px;
            object-fit: contain;
        }
        .logo-svg { width: 50px; height: 60px; }

        .header-title {
            font-size: 16px; /* Başlık boyutu ayarlandı */
            font-weight: bold;
        }
        .small-text {
            font-size: 9px;
        }
        /* Satır Yükseklikleri */
        .h-dynamic { height: 35px; } /* Dolu satırlar için */
        .h-empty { height: 35px; }   /* Boş satırlar için (Kısıldı) */
        
        /* Yazdırma Butonu */
        .no-print {
            position: fixed; top: 10px; right: 10px;
            background: #333; color: #fff; padding: 8px 15px;
            text-decoration: none; border-radius: 4px; font-family: sans-serif;
            font-size: 12px; z-index: 9999;
        }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>

    <a href="javascript:window.print()" class="no-print">YAZDIR / PDF</a>

    <div class="container">
        
        <table>
            <tbody>
                <tr>
                    <td rowspan="4" style="width: 150px; padding: 0;">
                        <div class="logo-container">
                            {{-- Logo varsa göster, yoksa SVG bas --}}
                            @if(isset($logoUrl) && @getimagesize($logoUrl))
                                <img src="{{ $logoUrl }}" class="logo-img" alt="Logo">
                            @else
                                {{-- Varsayılan SVG Logo --}}
                                <svg viewBox="0 0 100 120" class="logo-svg" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M50 10 C30 20 20 40 25 60 C30 80 45 95 50 100 C55 95 70 80 75 60 C80 40 70 20 50 10Z" fill="#4a7c59"/>
                                    <path d="M50 25 C40 32 35 45 38 58 C41 71 48 80 50 85 C52 80 59 71 62 58 C65 45 60 32 50 25Z" fill="#6b9b5a"/>
                                    <path d="M50 40 L50 85" stroke="#3d6b4a" stroke-width="2"/>
                                    <path d="M50 50 L42 58" stroke="#3d6b4a" stroke-width="1.5"/>
                                    <path d="M50 60 L58 68" stroke="#3d6b4a" stroke-width="1.5"/>
                                </svg>
                                <div style="color: #4a7c59; font-weight: bold; margin-top: 2px; font-size: 9px;">AKADEMİ<br>ÇEVRE</div>
                            @endif
                        </div>
                    </td>
                    
                    <td rowspan="4" class="text-center header-title">
                        SATINALMA TALEP VE KONTROL<br>FORMU
                    </td>
                    
                    <td style="width: 90px;">Doküman No</td>
                    <td style="width: 90px;">FR-06-01</td>
                </tr>
                <tr>
                    <td>Yayın Tarihi</td>
                    <td>30.01.2019</td>
                </tr>
                <tr>
                    <td>Rev. No/Tarih</td>
                    <td>01/21.05.2021</td>
                </tr>
                <tr>
                    <td>Sayfa No</td>
                    <td>1/1</td>
                </tr>
            </tbody>
        </table>

        <table>
            <thead>
                <tr>
                    <th colspan="8" class="bg-green text-center font-bold" style="padding: 4px;">
                        Talep Edilen Malzemenin / Cihazın / Hizmetin
                    </th>
                </tr>
                <tr class="bg-green">
                    <th style="width: 30px;">Sıra</th>
                    <th>Adı</th>
                    <th>Özellikleri*</th>
                    <th style="width: 60px;">Miktarı</th>
                    <th style="width: 70px;">İstenen<br>Zaman</th>
                    <th style="width: 80px;">Teslim<br>Tarihi</th>
                    <th style="width: 60px;">Karar<br>(K/R)</th>
                    <th style="width: 100px;">Açıklama</th>
                </tr>
            </thead>
            <tbody>
                {{-- DİNAMİK VERİ DÖNGÜSÜ --}}
                @foreach($req->items as $index => $item)
                <tr>
                    <td class="text-center h-dynamic">{{ $index + 1 }}</td>
                    {{-- NULL KORUMASI EKLENDİ --}}
                    <td>{{ $item->material->name ?? 'Silinmiş / Bilinmeyen Malzeme' }}</td>
                    <td style="font-size: 10px;">
                        <strong>Kod:</strong> {{ $item->material->sku ?? '-' }}<br>
                        {{ Str::limit($item->technical_specifications, 50) }}
                    </td>
                    <td class="text-center font-bold">{{ number_format($item->quantity, 2) }} {{ $item->unit }}</td>
                    <td class="text-center">{{ $req->requested_by_date ? $req->requested_by_date->format('d.m.Y') : '-' }}</td>
                    
                    {{-- Boş Alanlar --}}
                    <td></td> 
                    <td></td>
                    <td></td>
                </tr>
                @endforeach

                {{-- BOŞ SATIRLAR (Sayfayı doldurmak ama taşirmamak için) --}}
                {{-- Eğer ürün azsa tablo çok kısa kalmasın diye en az 5-6 satıra tamamlıyoruz --}}
                @for($i = $req->items->count(); $i < 6; $i++)
                <tr>
                    <td class="text-center h-empty">{{ $i + 1 }}</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                @endfor
            </tbody>
        </table>

        <div style="margin-top: 2px; font-weight: bold; margin-bottom: 2px;">
            Talep Tarihi : {{ $req->created_at->format('d.m.Y') }}
        </div>

        <table>
            <tbody>
                <tr class="bg-green">
                    <td class="text-center font-bold" style="width: 33%;">Talebi Yapan</td>
                    <td class="text-center font-bold" style="width: 33%;">Onay Veren</td>
                    <td class="text-center font-bold" style="width: 33%;">Satın Alma / Onay</td>
                </tr>
                <tr>
                    <td class="h-empty text-center" style="vertical-align: top; height: 60px;">
                        {{-- NULL KORUMASI EKLENDİ --}}
                        <div class="font-bold">{{ $req->requester->name ?? 'Bilinmeyen Personel' }}</div>
                        <div class="small-text">{{ $req->requester->title ?? 'Personel' }}</div>
                        <br>Imza
                    </td>
                    <td class="text-center" style="vertical-align: top;">
                        <div class="font-bold">{{ $req->approver->name ?? '.................' }}</div>
                        <div class="small-text">{{ $req->approver->role ?? 'Yönetici' }}</div>
                        <br>Imza
                    </td>
                    <td class="text-center" style="vertical-align: top;">
                        <div class="font-bold">Engin Katırağ</div>
                        <div class="small-text">Laboratuvar Müdürü</div>
                        <br>Imza
                    </td>
                </tr>
            </tbody>
        </table>

        <p class="small-text" style="font-style: italic; margin-top: 2px; margin-bottom: 5px;">
            *Alımı yapılan ürün/hizmetler bu madde altında belirtilen özellikler üzerinden kontrol edilir.
        </p>

        <table style="border: none;">
            <thead>
                <tr class="bg-green">
                    <th class="text-left font-bold" style="width: 33%;">Hazırlayan</th>
                    <th class="text-left font-bold" style="width: 33%;">Gözden Geçiren</th>
                    <th class="text-left font-bold" style="width: 33%;">Onaylayan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div>Kalite Yönetim Temsilcisi</div>
                        <div class="font-bold">Tuğba Daşcı</div>
                    </td>
                    <td>
                        <div>Kalite Yönetim Temsilcisi</div>
                        <div class="font-bold">Tuğba Daşcı</div>
                    </td>
                    <td>
                        <div>Laboratuvar Müdürü</div>
                        <div class="font-bold">Engin Katırağ</div>
                    </td>
                </tr>
            </tbody>
        </table>

    </div>
</body>
</html>