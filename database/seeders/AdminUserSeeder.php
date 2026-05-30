<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash; // Hash sınıfını ekledik
use App\Models\Department; // Departman modelini ekledik
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Önce bir Departman olduğundan emin olalım (Yoksa hataya düşer)
        $adminDept = Department::firstOrCreate(
            ['name' => 'Yönetim'], // Yönetim adında departman ara
            ['description' => 'Şirket Yönetimi'] // Yoksa bu açıklama ile oluştur
        );

        // 2. Kullanıcıyı bu departmana bağlayarak oluştur
        User::updateOrCreate(
            ['email' => 'kadir@ornek.com'],
            [
                'name' => 'Kadir',
                'password' => Hash::make('12345678'),
                'role' => 'admin',
                'is_active' => true,
                'department_id' => $adminDept->id // <--- İŞTE EKSİK OLAN PARÇA BU
            ]
        );
    }
}