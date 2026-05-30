<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Department;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. ADIM: "Yönetim" departmanını oluştururken 'code' alanını da veriyoruz.
        // firstOrCreate(['Aranacak Kriter'], ['Bulunamazsa Eklenecek Veriler'])
        $adminDept = Department::firstOrCreate(
            ['name' => 'Yönetim'], 
            ['code' => 'YNT-001'] // <--- İŞTE EKSİK OLAN PARÇA BU! (Zorunlu alan)
        );

        // 2. ADIM: Kullanıcıyı oluştur ve bu departmana bağla.
        User::updateOrCreate(
            ['email' => 'kadir@ornek.com'],
            [
                'name' => 'Kadir',
                'password' => Hash::make('12345678'),
                'role' => 'admin',
                'is_active' => true,
                'department_id' => $adminDept->id
            ]
        );
    }
}