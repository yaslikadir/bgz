<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckModulePermission
{
    public function handle(Request $request, Closure $next, string $moduleKey): Response
    {
        $user = auth()->user();

        // 1. Kullanıcının aktif bir rolü yoksa (ilk giriş), en üstteki rolü otomatik ata
        if (!$user->active_role_id && $user->roles->count() > 0) {
            $user->update(['active_role_id' => $user->roles->first()->id]);
        }

        // 2. Özel metoda göndererek aktif rolün bu modüle "Görüntüleme (view_level)" yetkisi var mı bak
        if (!$user->hasPermissionToAccessModule($moduleKey)) {
            
            // Eğer hatanın nereden geldiğini görmek isterseniz aşağıdaki satırı açıp test edebilirsiniz:
            // abort(403, "Erişim Reddedildi! Modül: {$moduleKey} | Aktif Rol: {$user->active_role_id}");

            return redirect()->route('dashboard')->with('error', 'Bu modüle erişim yetkiniz bulunmamaktadır.');
        }

        return $next($request);
    }
}