<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        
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
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();