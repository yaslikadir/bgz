<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Module;

class ModuleSeeder extends Seeder
{
    public function run()
    {
        $modules = [
            // --- CRM & SATIŞ ---
            ['name' => 'Müşteri Yönetimi',      'module_key' => 'customers'],
            ['name' => 'Kontak Yönetimi',       'module_key' => 'contacts'],
            ['name' => 'Aktivite Yönetimi',     'module_key' => 'activities'],
            ['name' => 'Talep Yönetimi',        'module_key' => 'requests'],
            ['name' => 'Teklif Yönetimi',       'module_key' => 'offers'],
            ['name' => 'Teklif Şablonları',     'module_key' => 'offer_templates'], // EKLENDİ
            ['name' => 'Ajanda / Randevu',      'module_key' => 'appointments'],

            // --- SATIN ALMA & TEDARİK (YENİ EKLENENLER) ---
            ['name' => 'Satın Alma Yönetimi',   'module_key' => 'purchase'],  // EKLENDİ
            ['name' => 'Tedarikçi Yönetimi',    'module_key' => 'suppliers'], // EKLENDİ

            // --- NUMUNE & LABORATUVAR SÜREÇLERİ ---
            ['name' => 'Numune Kabul & Takip',  'module_key' => 'sample_management'],
            ['name' => 'Numune Transfer',       'module_key' => 'sample_transfers'],
            ['name' => 'Ön İşlem & Hazırlık',   'module_key' => 'sample_preparations'],
            ['name' => 'Depo & Lokasyon',       'module_key' => 'storage_locations'],
            ['name' => 'Laboratuvar (LIMS)',    'module_key' => 'lims'], // Metot yönetimi buraya dahil
            ['name' => 'Analiz Onaylama',       'module_key' => 'analysis_approve'],
            ['name' => 'Analiz Parametreleri',  'module_key' => 'parameters'],

            // --- PLANLAMA & SAHA ---
            ['name' => 'Ölçüm Planlama',        'module_key' => 'planning'],
            ['name' => 'Görev Yönetimi',        'module_key' => 'tasks'],

            // --- ENVANTER & KAYNAKLAR ---
            ['name' => 'Stok & Malzeme (Envanter)', 'module_key' => 'inventory'], // EKLENDİ (Materials)
            ['name' => 'Cihaz & Ekipman',       'module_key' => 'devices'],
            ['name' => 'Personel (İK) Yönetimi','module_key' => 'personnel'], // EKLENDİ

            // --- QMS (KALİTE YÖNETİM SİSTEMİ) ---
            ['name' => 'Doküman Yönetimi (DMS)', 'module_key' => 'qms_documents'],
            ['name' => 'Eğitim Yönetimi',        'module_key' => 'qms_trainings'],
            ['name' => 'Denetim (Audit)',        'module_key' => 'qms_audits'],
            ['name' => 'DÖF (CAPA)',             'module_key' => 'qms_capas'],
            ['name' => 'Değişiklik Yönetimi',    'module_key' => 'qms_changes'],
            ['name' => 'Şikayet & Geri Bildirim','module_key' => 'qms_feedbacks'],
            ['name' => 'Risk Yönetimi',          'module_key' => 'qms_risks'],
            ['name' => 'Acil Durum Planları',    'module_key' => 'qms_emergency'],

            // --- YÖNETİM & RAPORLAMA ---
            ['name' => 'Raporlama Merkezi',     'module_key' => 'reports'], // EKLENDİ (Genel Raporlar)
            ['name' => 'Kullanıcı Yönetimi',    'module_key' => 'users'],
            ['name' => 'Sistem Ayarları',       'module_key' => 'settings'],
        ];

        foreach ($modules as $m) {
            Module::updateOrCreate(
                ['module_key' => $m['module_key']],
                ['name' => $m['name']]
            );
        }
    }
}