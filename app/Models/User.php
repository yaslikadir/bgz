<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use App\Models\Department;
use App\Models\UserPermission;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles, SoftDeletes;

    /**
     * Toplu Atama Yapılabilir Alanlar
     */
    protected $fillable = [
        'name', 'username', 'email', 'password', 'role', 
        'department_id', 'title', 'user_code', 'is_active', 
        'gender', 'tc_no', 'home_phone', 'mobile_phone', 'address', 
        'birth_place', 'birth_date', 'hire_date', 'blood_group', 
        'education_status', 'graduated_school', 'graduated_department', 
        'graduation_date', 'marital_status', 'marriage_date', 'settings',
        'bank_account', 'profile_photo', 'signature_stamp',
        'menu_permissions',
        'active_role_id' // <-- KRİTİK EKSİK: Bunu ekledik! Yoksa veritabanına kaydetmez.
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Veri Tipi Dönüşümleri (Laravel 11+ tarzı)
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'hire_date' => 'date',
            'birth_date' => 'date',
            'graduation_date' => 'date',
            'marriage_date' => 'date',
            'settings' => 'array',
            'menu_permissions' => 'array', // JSON sütununu otomatik Array'e çevirir
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | İLİŞKİLER (RELATIONSHIPS)
    |--------------------------------------------------------------------------
    */

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id', 'id')->withTrashed();
    }

    public function userPermissions(): HasMany
    {
        return $this->hasMany(UserPermission::class);
    }

   /*
    |--------------------------------------------------------------------------
    | YARDIMCI METODLAR (GLOBAL ADMIN VE ROL GÜCÜ)
    |--------------------------------------------------------------------------
    */

    public function isAdmin(): bool
    {
        // 1. Eğer bir rol seçilmişse, O ROLÜN admin olup olmadığına bak.
        // Bu sayede admin başka role geçtiğinde sistem onu admin olarak görmeyi bırakır!
        if ($this->activeRole) {
            return $this->activeRole->name === 'admin';
        }
        // 2. Henüz rol seçilmemişse genel adminliğine bak
        return $this->role === 'admin' || $this->hasRole('admin');
    }

    public function hasModuleAccess($moduleKey)
    {
        // Admin her şeye erişir (Yukarıdaki isAdmin artık seçili role göre çalışır)
        if ($this->isAdmin()) return true;

        // Aktif rol yoksa erişim yok
        if (!$this->active_role_id) return false;

        $module = \App\Models\Module::where('module_key', $moduleKey)->first();
        if (!$module) return false;

        // SADECE aktif rolün yetkisine bak
        return \App\Models\RolePermission::where('role_id', $this->active_role_id)
            ->where('module_id', $module->id)
            ->where('view_level', '>', 0)
            ->exists();
    }

    public function hasMenuAccess($menuKey)
    {
        if ($this->isAdmin()) return true;

        if (!$this->activeRole) return false;

        $perms = $this->activeRole->menu_permissions ?? [];
        return isset($perms[$menuKey]) && $perms[$menuKey] == 1;
    }

   

    // App\Models\User.php içine eklenecek / güncellenecek kısım
    public function activeRole()
    {
        // YANLIŞTI: return $this->belongsTo(\Spatie\Permission\Models\Role::class, 'active_role_id');
        // DOĞRUSU (Bizim modelimiz):
        return $this->belongsTo(\App\Models\Role::class, 'active_role_id');
    }

    public function hasPermissionToAccessModule($moduleKey)
    {
        // 1. Admin ise direkt geç
        if ($this->hasRole('admin')) return true;
        
        // 2. Aktif rolü kontrol et
        $role = $this->activeRole;
        if (!$role) return false;

        // 3. Gelen kelimenin (örn: 'customers') modules tablosundaki ID'sini 'module_key' üzerinden bul
        $module = \App\Models\Module::where('module_key', $moduleKey)->first();

        // Eğer öyle bir modül sistemde yoksa direkt false dön
        if (!$module) return false;

        // 4. Şimdi bulduğumuz modül ID'si ile yetkiyi sorgula
        return $role->rolePermissions()
                   ->where('module_id', $module->id)
                   ->where('view_level', '>', 0)
                   ->exists();
    }
}