<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Toplu Rapor Taslağı</title>
    <style>
        /* Her rapordan sonra yeni sayfaya geçmesini sağlar */
        .bulk-separator { page-break-after: always; }
        .bulk-separator:last-child { page-break-after: avoid; }
    </style>
</head>
<body style="margin: 0; padding: 0;">

    @foreach($samples as $sample)
        <div class="bulk-separator">
            {{-- SENİN MEVCUT ORİJİNAL ŞABLONUNU BURADA ÇAĞIRIYORUZ --}}
            @include('admin.reporting.pdf_report_template', ['sample' => $sample])
        </div>
    @endforeach

</body>
</html>