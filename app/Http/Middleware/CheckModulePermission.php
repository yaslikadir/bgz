<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth; // <-- Auth Facade'ını ekledik

class CheckModulePermission
{
    /**
     * Gelen isteği modül yetkisine göre kontrol eder.
     */
    // App\Http\Middleware\CheckModulePermission.php

public function handle(Request $request, Closure $next, string $moduleKey): Response
{
    $user = auth()->user();
    
    if (!$user->hasPermissionToAccessModule($moduleKey)) {
            dd("Debug: Kullanıcı ID: {$user->id}, Sorgulanan Modül: {$moduleKey}, Aktif Rol ID: {$user->active_role_id}");
        }
        
    // Aktif bir rolü yoksa (ilk giriş), en üstteki rolü otomatik ata
    if (!$user->active_role_id && $user->roles->count() > 0) {
        $user->update(['active_role_id' => $user->roles->first()->id]);
    }

    // Yetki kontrolünü AKTİF ROL üzerinden yap
    if (!$user->hasPermissionToAccessModule($moduleKey)) { // Bu metodunu aktif role göre güncelle
        return redirect()->route('dashboard')->with('error', 'Bu modüle erişim yetkiniz yok.');
    }

    return $next($request);
}
}