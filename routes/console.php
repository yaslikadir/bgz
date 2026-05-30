<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// --- QMS VE SİSTEM GÖREVLERİ ---

// Her gece 03:00'te saklama sürelerini kontrol et
Schedule::command('qms:check-retention')->dailyAt('03:00');

// Her sabah 08:30'da süresi dolanları kontrol et
Schedule::command('qms:check-expiry')->dailyAt('08:30');

// Her gün sabah 09:00'da eğitim hatırlatmalarını tetikle
Schedule::command('qms:send-reminders')
        ->dailyAt('09:00')
        ->withoutOverlapping();

// Her saat başı bakanlık sitesini kontrol et
Schedule::command('scrape:csb')->hourly();


// --- YEDEKLEME VE TEMİZLİK GÖREVLERİ ---

// Her gece 23:30'da eski yedekleri (10 günden eskileri) temizle
Schedule::command('backup:clean')
        ->dailyAt('23:30')
        ->withoutOverlapping();

// Her gece 00:00'da yeni günün yedeğini al
Schedule::command('backup:run')
        ->dailyAt('00:00')
        ->withoutOverlapping();