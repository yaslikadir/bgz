<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run()
    {
        // Önbelleği temizle
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // --- ROLLERİ TANIMLA ---
        
        // 1. Admin: Sistemdeki her şeye tam yetkili
        $adminRole = Role::firstOrCreate(['name' => 'admin']);

        // 2. Kalite Yöneticisi: QMS modüllerinin tamamına tam yetkili
        $qualityManagerRole = Role::firstOrCreate(['name' => 'quality_manager']);

        // 3. Laboratuvar Müdürü: Teknik süreçler, onaylar ve personel yönetimi
        $labManagerRole = Role::firstOrCreate(['name' => 'lab_manager']);

        // 4. Analist / Laboratuvar Personeli: Sadece kendi testlerini görür, sonuç girer
        $analystRole = Role::firstOrCreate(['name' => 'analyst']);

        // 5. Numune Kabul Sorumlusu: Sadece numune giriş ve barkod işlemleri
        $sampleOfficerRole = Role::firstOrCreate(['name' => 'sample_officer']);

        // 6. Standart Personel: Sadece kendi eğitimlerini, görevlerini görür. (DÖF açabilir)
        $userRole = Role::firstOrCreate(['name' => 'user']);
    }
}