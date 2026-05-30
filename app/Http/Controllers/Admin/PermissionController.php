<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Module;
use App\Models\RolePermission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PermissionController extends Controller
{
    public function index(Request $request)
    {
        // Kullanıcılar yerine Rolleri çekiyoruz (Spatie Permission paketinden)
        $roles = Role::orderBy('name')->get();
        $modules = Module::orderBy('name', 'asc')->get();
        
        $selectedRoleId = $request->get('role_id');
        $permissions = [];

        // Seçilen Role ait yetkileri çek
        if ($selectedRoleId) {
            $permissions = RolePermission::where('role_id', $selectedRoleId)
                ->get()
                ->keyBy('module_id');
        }

        return view('admin.permissions.index', compact('roles', 'modules', 'selectedRoleId', 'permissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'role_id' => 'required|exists:roles,id',
        ]);

        try {
            DB::beginTransaction();

            // 1. MODÜL YETKİLERİNİ ROLE KAYDET
            if ($request->has('perms')) {
                foreach ($request->perms as $moduleId => $values) {
                    RolePermission::updateOrCreate(
                        [
                            'role_id'   => $request->role_id,
                            'module_id' => $moduleId
                        ],
                        [
                            'view_level'   => $values['view_level'] ?? 0,
                            'update_level' => $values['update_level'] ?? 0,
                            'delete_level' => $values['delete_level'] ?? 0,
                            'can_create'   => isset($values['can_create']) ? 1 : 0,
                            'can_export'   => isset($values['can_export']) ? 1 : 0,
                        ]
                    );
                }
            }

            // 2. SABİT MENÜ YETKİLERİNİ ROLE KAYDET
            $role = Role::findOrFail($request->role_id);
            $menuPerms = $request->has('menu_perms') ? $request->menu_perms : [];
            
            $role->update([
                'menu_permissions' => $menuPerms
            ]);

            DB::commit(); 
            return back()->with('success', 'Rol yetkileri başarıyla güncellendi. Bu role sahip tüm personellerin erişimleri anında değişti!');

        } catch (\Exception $e) {
            DB::rollBack(); 
            Log::error('Rol Yetki Kayıt Hatası: ' . $e->getMessage());
            return back()->with('error', 'Kayıt sırasında teknik bir hata oluştu: ' . $e->getMessage());
        }
    }
}