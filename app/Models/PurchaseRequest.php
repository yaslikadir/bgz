<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseRequest extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Tarih alanlarını Carbon nesnesine çevir (Formatlamak için gerekli)
    protected $casts = [
        'requested_by_date' => 'date',
        'responded_at' => 'datetime',
    ];

    // --- İLİŞKİLER ---

    // 1. Talebi Yapan Kişi
    public function requester()
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    // 2. Departman
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    // 3. Onaylayacak Yönetici
    public function approver()
    {
        return $this->belongsTo(User::class, 'approver_id');
    }

    // 4. Talep Edilen Ürünler (Kalemler)
    public function items()
    {
        return $this->hasMany(PurchaseRequestItem::class);
    }

    // 5. Bu Talebe Verilen Teklifler (Teklif Havuzu İçin) - EKLENDİ
    public function offers()
    {
        return $this->hasMany(PurchaseOffer::class, 'purchase_request_id');
    }

    // 6. Kabul Edilen / Dönüştürülen Teklif (Varsa) - EKLENDİ
    public function offer()
    {
        return $this->belongsTo(PurchaseOffer::class, 'converted_offer_id');
    }

    // --- ACCESSORS ---

    // Sanal Durum (Görünüm İçin)
    public function getDisplayStatusAttribute()
    {
        if ($this->status == 'Approved') {
            // Eğer onaylıysa ve teklifler varsa ama henüz birisi seçilmemişse
            // offers() ilişkisini kullanarak sayım yapıyoruz
            if ($this->offers()->count() > 0 && !$this->converted_offer_id) {
                return 'Collecting Offers'; // Teklif Toplanıyor
            }
        }
        return $this->status;
    }
}