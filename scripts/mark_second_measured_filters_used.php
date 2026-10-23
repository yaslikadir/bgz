<?php

/**
 * Eski saha-ekipman kayıtlarında ikinci tartımı bulunan filtre stoklarını
 * is_used = 1 (kullanıldı/tamamlandı) durumuna getirir.
 *
 * Varsayılan çalışma salt okunur önizlemedir.
 * Uygulamak için: php scripts/mark_second_measured_filters_used.php --apply
 */

use App\Models\FilterStock;
use App\Models\Sample;
use Illuminate\Contracts\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\DB;

$apply = in_array('--apply', $argv, true);
$projectRoot = dirname(__DIR__);
$autoload = $projectRoot . '/vendor/autoload.php';
$bootstrap = $projectRoot . '/bootstrap/app.php';

if (!is_file($autoload) || !is_file($bootstrap)) {
    fwrite(STDERR, "HATA: Laravel proje kökü bulunamadı. Script'i proje içindeki scripts/ klasörüne koyun.\n");
    exit(2);
}

require $autoload;
$app = require $bootstrap;
$app->make(ConsoleKernel::class)->bootstrap();

/** JSON, cast edilmiş array veya obje verisini array'e çevirir. */
$toArray = static function ($value): ?array {
    if ($value instanceof \Illuminate\Contracts\Support\Arrayable) {
        $value = $value->toArray();
    }

    if (is_object($value)) {
        $value = (array) $value;
    }

    if (is_array($value)) {
        return $value;
    }

    if (!is_string($value) || trim($value) === '') {
        return null;
    }

    $decoded = json_decode($value, true);
    return is_array($decoded) ? $decoded : null;
};

/** Ölçüm kaydını normal biçime getir; legacy [{"data": {...}}] biçimini de destekler. */
$measurementData = static function ($value) use ($toArray): ?array {
    $data = $toArray($value);

    if (
        is_array($data)
        && isset($data[0]['data'])
        && is_array($data[0]['data'])
    ) {
        $data = $data[0]['data'];
    }

    return is_array($data) ? $data : null;
};

/** İkinci ölçüm gerçekten doluysa stok kaydını plan listesine alır. */
$planStock = static function ($raw, Sample $sample, string $source) use (
    $measurementData,
    &$plan,
    &$missing
): void {
    $data = $measurementData($raw);
    if (!$data || (empty($data['filtre_son']) && empty($data['yikama_son']))) {
        return;
    }

    $filterNo = trim((string) ($data['filtre_no'] ?? ''));
    $stockId = filter_var($data['filter_stock_id'] ?? null, FILTER_VALIDATE_INT);
    $stock = $stockId ? FilterStock::find($stockId) : null;

    // ID ile ekrandaki filtre numarası uyuşmuyorsa ID'yi reddet.
    if (
        $stock
        && $filterNo !== ''
        && trim((string) $stock->filter_no) !== $filterNo
    ) {
        $stock = null;
    }

    // Eski veya hatalı ID varsa, görünür filtre numarasına göre eşleştir.
    if (!$stock && $filterNo !== '') {
        $stock = FilterStock::where('filter_no', $filterNo)
            ->orderByDesc('id')
            ->first();
    }

    if (!$stock) {
        if ($filterNo !== '' || $stockId) {
            $missing[] = [
                'sample' => $sample->barcode ?: ('#' . $sample->id),
                'filter_no' => $filterNo ?: '(boş)',
                'stock_id' => $stockId ?: '(yok)',
                'source' => $source,
            ];
        }
        return;
    }

    $id = (int) $stock->id;
    if (!isset($plan[$id])) {
        $plan[$id] = [
            'id' => $id,
            'filter_no' => (string) $stock->filter_no,
            'is_used' => (int) $stock->is_used,
            'sources' => [],
        ];
    }
    $plan[$id]['sources'][$source] = true;
};

$plan = [];
$missing = [];

Sample::with('workOrders.result')->chunkById(300, function ($samples) use (
    $planStock,
    $toArray
): void {
    foreach ($samples as $sample) {
        // Yeni kayıt yapısı: AnalysisResult / work-order result.
        foreach ($sample->workOrders as $workOrder) {
            $raw = $workOrder->result->result_value
                ?? $workOrder->result_value
                ?? null;
            $planStock($raw, $sample, 'work_order:' . $workOrder->id);
        }

        // Eski kayıt yapısı: samples.field_data.field_equipment.
        $fieldData = $toArray($sample->field_data) ?? [];
        $fieldEquipment = $toArray($fieldData['field_equipment'] ?? null) ?? [];
        foreach ($fieldEquipment as $key => $raw) {
            $planStock($raw, $sample, 'field_data:' . $key);
        }
    }
});

$rows = array_values($plan);
usort($rows, static fn (array $a, array $b): int =>
    strnatcasecmp($a['filter_no'], $b['filter_no'])
);

$toUpdate = array_values(array_filter(
    $rows,
    static fn (array $row): bool => $row['is_used'] !== 1
));

fwrite(STDOUT, $apply ? "MOD: UYGULAMA (--apply)\n" : "MOD: ÖNİZLEME (veritabanı değiştirilmiyor)\n");
fwrite(STDOUT, 'İkinci ölçümü bulunan eşleşmiş stok: ' . count($rows) . "\n");
fwrite(STDOUT, 'is_used=1 yapılacak: ' . count($toUpdate) . "\n");
fwrite(STDOUT, 'Zaten is_used=1: ' . (count($rows) - count($toUpdate)) . "\n");
fwrite(STDOUT, 'Stok eşleşmesi bulunamayan: ' . count($missing) . "\n\n");

foreach ($rows as $row) {
    fwrite(STDOUT, sprintf(
        "ID=%d | Filtre=%s | Mevcut=%d | Kaynak=%s\n",
        $row['id'],
        $row['filter_no'],
        $row['is_used'],
        implode(',', array_keys($row['sources']))
    ));
}

foreach ($missing as $row) {
    fwrite(STDOUT, 'EŞLEŞMEDİ | ' . json_encode($row, JSON_UNESCAPED_UNICODE) . "\n");
}

if (!$apply) {
    fwrite(STDOUT, "\nBu yalnızca önizlemedir. Listeyi kontrol ettikten sonra uygulamak için --apply ile çalıştırın.\n");
    exit(0);
}

$updated = 0;
$alreadyUsed = 0;
$skipped = [];

DB::transaction(function () use ($toUpdate, &$updated, &$alreadyUsed, &$skipped): void {
    foreach ($toUpdate as $target) {
        $stock = FilterStock::whereKey($target['id'])->lockForUpdate()->first();

        // Önizleme ile uygulama arasında kayıt değiştiyse dokunma.
        if (
            !$stock
            || trim((string) $stock->filter_no) !== trim((string) $target['filter_no'])
        ) {
            $skipped[] = $target;
            continue;
        }

        if ((int) $stock->is_used === 1) {
            $alreadyUsed++;
            continue;
        }

        $stock->is_used = 1;
        if ($stock->save()) {
            $updated++;
        }
    }
});

fwrite(STDOUT, "\nSONUÇ\n");
fwrite(STDOUT, "Güncellenen: {$updated}\n");
fwrite(STDOUT, "İşlem sırasında zaten kullanıldı olan: {$alreadyUsed}\n");
fwrite(STDOUT, 'Güvenlik kontrolü nedeniyle atlanan: ' . count($skipped) . "\n");

if ($skipped) {
    foreach ($skipped as $row) {
        fwrite(STDOUT, 'ATLANDI | ' . json_encode($row, JSON_UNESCAPED_UNICODE) . "\n");
    }
}
