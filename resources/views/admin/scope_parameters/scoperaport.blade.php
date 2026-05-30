<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Laboratuvar Hizmet Kapsamı Formu (Toplu)</title>
    <style>
        @page { size: A4 landscape; margin: 10mm; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; line-height: 1.2; color: #000; margin: 0; padding: 0; }
        .page { width: 100%; page-break-after: always; margin-bottom: 20px; }
        .page:last-child { page-break-after: auto; }
        .header { display: flex; justify-content: space-between; border: 1px solid #000; margin-bottom: 10px; }
        .header-left { padding: 5px 10px; flex: 1; display: flex; align-items: center; }
        .logo { width: 100px; }
        .header-title { text-align: center; flex: 2; padding: 5px; border-left: 1px solid #000000; border-right: 1px solid #000; }
        .header-info table { border-collapse: collapse; width: 100%; }
        .header-info td { padding: 2px 5px; border-bottom: 1px solid #000; font-size: 8px; }
        .header-info td:first-child { border-right: 1px solid #000; font-weight: bold; }
        .section-title { background-color: #d9e2f3; border: 1px solid #000; padding: 5px; font-weight: bold; text-align: center; margin-bottom: 5px; font-size: 12px; }
        .sub-section-title { background-color: #4A8B2C; border: 1px solid #000; padding: 4px 10px; font-weight: bold; margin-top: 10px; }
        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        .data-table th { background-color: #76BC21; border: 1px solid #000; padding: 4px; font-weight: bold; }
        .data-table td { border: 1px solid #000; padding: 3px 5px; vertical-align: middle; }
        .text-center { text-align: center; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    @foreach($scopeTypes as $type)
        <div class="page">
            <div class="header">
                <div class="header-left"><img src="http://193.111.78.218/set/logo_1775125150.png" class="logo"></div>
                <div class="header-title"><h1>LABORATUVAR HİZMET</h1><h2>K A P S A M I &nbsp; F O R M U</h2></div>
                <div class="header-info">
                    <table>
                        <tr><td>Doküman No</td><td>FR-01-02</td></tr>
                        <tr><td>Yayın Tarihi</td><td>20.09.2019</td></tr>
                        <tr><td>Rev. No/ Tarihi</td><td>02/22.01.2024</td></tr>
                        <tr><td>Sayfa No</td><td>{{ $loop->iteration }} / {{ $scopeTypes->count( ) }}</td></tr>
                    </table>
                </div>
            </div>

            <div class="section-title">{{ mb_strtoupper($type->name) }} HİZMET KAPSAMI</div>

            @foreach($type->tables as $table)
                <div class="sub-section-title">{{ $table->name }} - ÖLÇÜM VE /VEYA ANALİZ İLE İLGİLİ;</div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th width="15%">Kapsam</th>
                            <th width="30%">Parametre</th>
                            <th width="25%">Metot Adı</th>
                            <th width="15%">Metot Numarası</th>
                            <th width="15%">Kapsam Türü</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($table->parameters as $param)
                            <tr>
                                <td class="text-center">{{ $type->name }}</td>
                                <td>{{ $param->name }}</td>
                                <td>{{ $param->analysis_techniques }}</td>
                                <td class="text-center">{{ $param->analysis_methods }}</td>
                                <td class="text-center">{{ $param->scope_category ?? ' ' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endforeach
        </div>
    @endforeach

    <div class="no-print" style="position: fixed; bottom: 20px; right: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer; background: #d9534f; color: #fff; border: none; border-radius: 5px; font-weight: bold;">PDF OLARAK KAYDET</button>
    </div>
</body>
</html>