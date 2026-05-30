<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FeedbackForm;

class FeedbackSeeder extends Seeder
{
    public function run()
    {
        // 1. MÜŞTERİ ŞİKAYET FORMU (Varsa oluşturma, yoksa oluştur)
        $complaintForm = FeedbackForm::firstOrCreate(
            ['slug' => 'sikayet-bildir'], // Kontrol edilecek sütun
            [
                'title' => 'Müşteri Şikayet Formu',
                'type' => 'Complaint',
                'description' => 'Hizmetlerimizle ilgili yaşadığınız sorunları lütfen aşağıda belirtiniz. ISO 17025 kapsamında şikayetiniz tarafsız olarak değerlendirilecektir.',
                'is_active' => true
            ]
        );

        // Alanlar daha önce eklenmemişse ekle
        if ($complaintForm->fields()->count() == 0) {
            $complaintForm->fields()->createMany([
                ['label' => 'Adınız Soyadınız', 'name' => 'fullname', 'type' => 'text', 'is_required' => true, 'order' => 1],
                ['label' => 'E-Posta Adresiniz', 'name' => 'email', 'type' => 'email', 'is_required' => true, 'order' => 2],
                ['label' => 'Telefon Numaranız', 'name' => 'phone', 'type' => 'text', 'is_required' => true, 'order' => 3],
                ['label' => 'Şikayet Konusu', 'name' => 'subject', 'type' => 'select', 'options' => ['Analiz Sonucu Hatası', 'Rapor Teslim Gecikmesi', 'Personel Davranışı', 'Diğer'], 'is_required' => true, 'order' => 4],
                ['label' => 'Şikayet Detayı', 'name' => 'message', 'type' => 'textarea', 'is_required' => true, 'order' => 5],
                ['label' => 'Varsa İlgili Dosya/Fotoğraf', 'name' => 'attachment', 'type' => 'file', 'is_required' => false, 'order' => 6],
            ]);
        }

        // 2. MÜŞTERİ MEMNUNİYET ANKETİ (Basit)
        $satisfactionForm = FeedbackForm::firstOrCreate(
            ['slug' => 'memnuniyet-anketi'],
            [
                'title' => 'Müşteri Memnuniyet Anketi',
                'type' => 'Satisfaction',
                'description' => 'Hizmet kalitemizi artırmak için görüşleriniz bizim için değerlidir.',
                'is_active' => true
            ]
        );

        if ($satisfactionForm->fields()->count() == 0) {
            $satisfactionForm->fields()->createMany([
                ['label' => 'Adınız Soyadınız', 'name' => 'fullname', 'type' => 'text', 'is_required' => false, 'order' => 1],
                ['label' => 'Genel Hizmet Kalitemiz', 'name' => 'quality_rating', 'type' => 'rating', 'options' => ['1', '2', '3', '4', '5'], 'is_required' => true, 'order' => 2],
                ['label' => 'Öneri ve Görüşleriniz', 'name' => 'suggestions', 'type' => 'textarea', 'is_required' => false, 'order' => 3],
            ]);
        }

        // 3. DETAYLI GENEL MEMNUNİYET ANKETİ (GÜNCELLENMİŞ HALİ)
        $generalSurvey = FeedbackForm::firstOrCreate(
            ['slug' => 'genel-memnuniyet'],
            [
                'title' => 'Genel Memnuniyet Değerlendirmesi',
                'type' => 'Satisfaction',
                'description' => 'Hizmet kalitemizi artırmak adına görüşleriniz bizim için değerlidir.',
                'is_active' => true
            ]
        );

        // Eğer alanlar daha önce eklenmemişse ekle (veya sıfırdan kuruyorsan burası çalışır)
        if ($generalSurvey->fields()->count() == 0) {
            $generalSurvey->fields()->createMany([
                // 1. KİŞİSEL BİLGİLER (Revize: Firma Adı / İli)
                ['label' => 'Firma Adı / İli', 'name' => 'company_city', 'type' => 'text', 'is_required' => true, 'order' => 1],
                ['label' => 'Formu Dolduran Ad Soyad', 'name' => 'fullname', 'type' => 'text', 'is_required' => true, 'order' => 2],
                ['label' => 'E-Posta', 'name' => 'email', 'type' => 'email', 'is_required' => true, 'order' => 3],
                ['label' => 'Telefon', 'name' => 'phone', 'type' => 'text', 'is_required' => false, 'order' => 4],

                // 2. HİZMET KAPSAMI (YENİ - CHECKBOX)
                // "Diğer" seçeneği için veritabanında array tutacağız
                ['label' => 'Alınan Hizmet Kapsamı', 'name' => 'service_scope', 'type' => 'checkbox', 'options' => ['Analiz Hizmeti', 'Numune Alma', 'Danışmanlık', 'Diğer'], 'is_required' => true, 'order' => 5],
                
                // 3. DUYUM KAYNAĞI
                ['label' => 'Bizden nasıl haberdar oldunuz?', 'name' => 'hear_source', 'type' => 'radio', 'options' => ['Web Sitemiz', 'Referans', 'Ziyaret', 'Diğer'], 'is_required' => false, 'order' => 6],

                // 4. PUANLAMA SORULARI
                ['label' => 'Teklif taleplerine dönüş yapma süresi', 'name' => 'q1_offer_time', 'type' => 'rating', 'options' => ['1','2','3','4','5'], 'is_required' => true, 'order' => 7],
                ['label' => 'Numune alma personelinin yeterliliği', 'name' => 'q2_sample_staff', 'type' => 'rating', 'options' => ['1','2','3','4','5'], 'is_required' => true, 'order' => 8],
                ['label' => 'Analiz sonuçlarının güvenilirliği', 'name' => 'q3_reliability', 'type' => 'rating', 'options' => ['1','2','3','4','5'], 'is_required' => true, 'order' => 9],
                ['label' => 'Raporların zamanında teslim edilmesi', 'name' => 'q4_timing', 'type' => 'rating', 'options' => ['1','2','3','4','5'], 'is_required' => true, 'order' => 10],
                ['label' => 'Personelin nezaketi ve ilgisi', 'name' => 'q5_politeness', 'type' => 'rating', 'options' => ['1','2','3','4','5'], 'is_required' => true, 'order' => 11],

                // 5. YORUMLAR (GÜÇLÜ YÖNLER EKLENDİ)
                ['label' => 'Genel olarak bizi tavsiye eder misiniz?', 'name' => 'recommendation', 'type' => 'select', 'options' => ['Kesinlikle', 'Evet', 'Kısmen', 'Hayır'], 'is_required' => true, 'order' => 12],
                
                ['label' => 'Öncelikle iyileştirmemizi istediğiniz konu veya konular', 'name' => 'suggestions', 'type' => 'textarea', 'is_required' => false, 'order' => 13],
                
                ['label' => 'Kuruluşumuzun güçlü olduğunu düşündüğünüz konu veya konular', 'name' => 'strong_points', 'type' => 'textarea', 'is_required' => false, 'order' => 14],
            ]);
        }
    }
}