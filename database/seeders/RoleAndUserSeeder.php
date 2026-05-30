<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleAndUserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Kendi Admin Hesabın
        $myUser = User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Sistem Yöneticisi',
                'password' => Hash::make('password'),
                'is_active' => true
            ]
        );
        $myUser->assignRole('admin');

        // 2. Test İçin: Kalite Yöneticisi
        $qUser = User::firstOrCreate(
            ['email' => 'kalite@admin.com'],
            [
                'name' => 'Kalite Yöneticisi',
                'password' => Hash::make('password'),
                'is_active' => true
            ]
        );
        $qUser->assignRole('quality_manager');

        // 3. Test İçin: Laboratuvar Personeli
        $lUser = User::firstOrCreate(
            ['email' => 'analist@admin.com'],
            [
                'name' => 'Ali Analist',
                'password' => Hash::make('password'),
                'is_active' => true
            ]
        );
        $lUser->assignRole('analyst');

        $this->command->info("Kullanıcılar ve roller atandı!");
    }
}