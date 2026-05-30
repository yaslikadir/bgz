<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Definition;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class DefinitionController extends Controller 
{
    /**
     * Sabit Değerler Listesi ve Sol Menü Grupları
     */
    public function index(Request $request) 
    {
        // Varsayılan grup 'customer_type'
        $activeGroup = $request->get('group', 'customer_type');
        $definitions = Definition::where('group_key', $activeGroup)->orderBy('sort_order')->get();

        // Tüm modülleri kapsayan eksiksiz menü hiyerarşisi
        $menuGroups = [
            'Müşteri Sabitleri' => [
                'customer_type'     => 'Müşteri Türü',
                'sector'            => 'Sektör',
                'city'              => 'Şehir',
                'customer_category' => 'Müşteri Kategorisi',
                'customer_source'   => 'Müşteri Kaynağı',
            ],
            'Kontak (Yetkili) Sabitleri' => [
                'contact_address_type' => 'Adres Tipi',
                'decision_status'      => 'Karar Durumu',
                'company_relationship' => 'İlişki (Sıcak/Soğuk)',
                'gender'               => 'Cinsiyet',
            ],
            'Aktivite Sabitleri' => [
                'activity_type'   => 'Aktivite Türü',
                'activity_status' => 'Aktivite Durumu',
            ],
            'Kullanıcı Sabitleri' => [
                'education_status' => 'Eğitim Durumu',
                'blood_group'      => 'Kan Grubu',
                'marital_status'   => 'Medeni Hal',
            ],
            // ---  CİHAZ VE EKİPMAN SABİTLERİ ---
            'Cihaz ve Ekipman Sabitleri' => [
                'device_locations' => 'Cihaz Lokasyonları', // Lab A, Lab B, Depo...
                'device_brands'    => 'Cihaz Markaları',    // Mettler, Sartorius...
                'device_types'     => 'Cihaz Türleri',      // Terazi, pH Metre...
                'maintenance_types'=> 'Bakım Türleri',      // Periyodik, Arıza...
            ],

            // ---  GÖREV YÖNETİMİ SABİTLERİ ---
        'Görev Yönetimi Sabitleri' => [
            'task_type'     => 'Görev Tipleri',      // Toplantı, Arama, Geliştirme...
            'task_status'   => 'Görev Durumları',    // Bekliyor, İşlemde, Tamamlandı...
            'task_priority' => 'Görev Öncelikleri',  // Düşük, Orta, Yüksek...
        ],
            // ------------------------------------------------------
            'Sistem Sabitleri' => [
                'department' => 'Departmanlar',
                'title'      => 'Ünvanlar',
            ]
        ];

        return view('admin.definitions.index', compact('definitions', 'menuGroups', 'activeGroup'));
    }

    /**
     * Toplu Kayıt, Güncelleme ve Otomatik Slug Oluşturma
     */
    public function bulkUpdate(Request $request) 
    {
        // Gelen verileri alıyoruz
        $items = $request->input('items', []);
        $groupKey = $request->input('group_key');

        if (empty($groupKey)) {
            return response()->json(['success' => false, 'message' => 'Grup anahtarı eksik!'], 400);
        }

        try {
            DB::beginTransaction(); // Veri güvenliği için işlemi başlat

            foreach ($items as $id => $data) {
                // Eğer label boşsa o satırı atla
                if (empty($data['label'])) continue;

                // Veritabanı değeri için slug oluştur (Örn: "Kan Grubu" -> "kan-grubu")
                $slugValue = Str::slug($data['label']);

                if (str_starts_with($id, 'new_')) {
                    // YENİ KAYIT OLUŞTURMA
                    Definition::create([
                        'group_key'   => $groupKey,
                        'group_label' => $request->group_label ?? $groupKey,
                        'label'       => $data['label'],
                        'value'       => $slugValue,
                        'sort_order'  => $data['sort_order'] ?? 0,
                        'color_code'  => $data['color_code'] ?? '#ffffff',
                        'is_active'   => true,
                        'type'        => 'system_defined'
                    ]);
                } else {
                    // MEVCUT KAYDI GÜNCELLEME
                    $def = Definition::find($id);
                    if ($def) {
                        $def->update([
                            'label'      => $data['label'],
                            'value'      => $slugValue, // Etiket değişirse değer de güncellenir
                            'sort_order' => $data['sort_order'] ?? 0,
                            'color_code' => $data['color_code'] ?? '#ffffff',
                        ]);
                    }
                }
            }

            DB::commit(); // Tüm işlemler başarılıysa veritabanına işle
            return response()->json(['success' => true, 'message' => 'Değişiklikler başarıyla uygulandı.']);

        } catch (\Exception $e) {
            DB::rollBack(); // Bir hata olursa tüm işlemleri geri al
            return response()->json(['success' => false, 'message' => 'Sistem Hatası: ' . $e->getMessage()], 500);
        }
    }
}