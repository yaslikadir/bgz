<?php

namespace App\Models;

use App\Traits\HasPermissionScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\SoftDeletes;// <-- 1. Auth Facade'ını dahil ettik

class Customer extends Model
{
    use HasFactory, HasPermissionScope, SoftDeletes;

    protected $fillable = [
        'customer_code', 'name', 'official_title', 'customer_type', 
        'category', 'sector', 'source', 'team', 'description', 
        'is_active', 'follow_up_status',
        'address_type', 'address1', 'address2', 'country', 'city', 
        'district', 'postal_code', 'phone1', 'phone2', 'fax', 
        'mobile', 'email', 'email2', 'website',
        'tax_office', 'tax_number', 'currency', 'risk_status', 
        'discount_rate', 'balance', 'skype', 'linkedin', 
        'facebook', 'instagram', 'twitter',
        'created_by'
    ];

    /**
     * OTOMATİK YETKİ FİLTRESİ (Global Scope)
     */
    protected static function booted()
    {
        static::addGlobalScope('permission_filter', function (Builder $builder) {
            // 2. Auth::check() kullanarak IDE'nin kızmasını engelledik
            if (Auth::check() && !app()->runningInConsole()) {
                // Trait üzerinden 'customers' modülü için filtre uygula
                $builder->withPermission('customers');
            }
        });
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function contacts()
    {
        return $this->hasMany(Contact::class);
    }

    public function activities()
    {
        return $this->hasMany(Activity::class);
    }

    public function requests()
    {
        // Talepler tablosu ile ilişki (CustomerRequest modelini çağırıyoruz)
        return $this->hasMany(CustomerRequest::class, 'customer_id', 'id')->latest();
    }

    /**
     * Müşteriye ait Teklifler
     */
    public function offers()
    {
        // Teklifler tablosu ile ilişki (Offer modelini çağırıyoruz)
        return $this->hasMany(Offer::class, 'customer_id', 'id')->latest();
    }

    protected $casts = [
        'is_active' => 'boolean',
    ];
}