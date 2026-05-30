<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents; // Gerekirse açılabilir
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seederları sırasıyla çalıştırır
        $this->call([
            // 1. Önce Departmanlar (Eğer ayrı bir DepartmentSeeder dosyan varsa buraya ekle)
            // DepartmentSeeder::class, 

            // 2. Kullanıcılar (İçinde departman kontrolü yaptığımız dosya)
            UserSeeder::class, 

            // 3. Formlar ve Sorular (Şikayet/Memnuniyet)
            FeedbackSeeder::class,
            
            // 4. Varsa Tedarikçiler, Numuneler vb.
            // SupplierSeeder::class,
        ]);

        // AŞAĞIDAKİ KISMI SİLDİM veya YORUMA ALDIM
        // Çünkü UserSeeder zaten admin kullanıcısını oluşturuyor.
        // Ayrıca aşağıdaki factory kodu "department_id" göndermediği için hata verebilir.
        /*
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        */
    }
}