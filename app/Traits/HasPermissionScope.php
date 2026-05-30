<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

trait HasPermissionScope
{
    /**
     * Modül bazlı otomatik yetki filtresi (Level 1, 2, 3)
     */
    public function scopeWithPermission(Builder $builder, string $moduleKey)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // 1. Giriş yapılmamışsa veya Admin ise filtreleme yapma
        // Modelindeki isAdmin() metodunu kullanmak daha güvenlidir.
        if (!$user || $user->isAdmin()) {
            return $builder;
        }

        // 2. Kullanıcının bu modüldeki yetki paketini çekiyoruz
        $permission = $user->userPermissions()
            ->whereHas('module', fn($q) => $q->where('module_key', $moduleKey))
            ->first();

        // 3. Yetki tanımlanmışsa Seviye Kontrolüne Başla
        if ($permission) {
            $level = (int)$permission->view_level;

            return match ($level) {
                // SEVİYE 1: Sadece Kendi Kayıtları (created_by sütunu kontrol edilir)
                1 => $builder->where('created_by', $user->id),

                // SEVİYE 2: Grup/Departman Yetkisi
                2 => $user->department_id 
                    ? $builder->whereHas('creator', function ($q) use ($user) {
                        $q->where('department_id', $user->department_id);
                      })
                    : $builder->where('created_by', $user->id), // Departmanı yoksa Level 1'e düşür (Güvenlik)

                // SEVİYE 3: Tüm Kayıtlar
                3 => $builder,

                // TANIMSIZ: Güvenlik Kalkanı
                default => $builder->whereRaw('1=0'),
            };
        }

        // Hiç yetki satırı yoksa veriyi tamamen gizle
        return $builder->whereRaw('1=0');
    }
}