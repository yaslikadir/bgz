<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Console\Scheduling\Schedule; // <-- YEDEKLEME İÇİN EKLENDİ

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        // --- KASA DAİRESİ GÖREVLİSİ BURAYA EKLENİYOR ---
        $middleware->alias([
            'master_password' => \App\Http\Middleware\MasterPasswordMiddleware::class,
        ]);
        
        // --- 1. LİSANS GÜVENLİK DUVARI (TÜM SİTEYİ KORUR) ---
        // Bu middleware tüm web rotalarında otomatik çalışır ve lisansı doğrular.
        $middleware->web(append: [
            \App\Http\Middleware\VerifySoftwareLicense::class,
        ]);

        // --- 2. ÖZEL MIDDLEWARE TAKMA ADLARI (Mevcut Yapın) ---
        // Tüm Middleware takma adlarını (alias) burada tek bir listede topluyoruz
        $middleware->alias([
            // Spatie Roles & Permissions
            'role'               => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission'         => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
            
            // Senin Özel Middleware'lerin
            'active_user'        => \App\Http\Middleware\CheckUserActive::class,
            
            // DOĞRU YAZIM: Ters eğik çizgi (\) kullanıldı
            'check.module'       => \App\Http\Middleware\CheckModulePermission::class,
        ]);

    })
    ->withSchedule(function (Schedule $schedule) {
        
        // --- 3. OTOMATİK ZAMANLANMIŞ GÖREVLER (CRON) ---
        // Her gece 03:00'te tüm sistemin yedeğini Google Drive'a atar
        $schedule->command('backup:run')->dailyAt('03:00');

        // Her gece 04:00'te süresi dolmuş eski yedekleri temizler
        $schedule->command('backup:clean')->dailyAt('04:00');
        
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();