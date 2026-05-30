<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MeasurementPlan extends Model
{
    use SoftDeletes;

    // user_id artık burada yok, çünkü ara tabloda tutulacak.
    protected $fillable = [
        'plan_code',
        'offer_id',
        // 'user_id', <-- BU KALDIRILDI
        'start_date',
        'end_date',
        'status',
        'description',
        'attachment'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    // --- İLİŞKİLER ---

    public function offer()
    {
        return $this->belongsTo(Offer::class);
    }

    // ARTIK TEKİL DEĞİL, ÇOĞUL İLİŞKİ (ÇOKLU SEÇİM İÇİN)
    public function users()
    {
        return $this->belongsToMany(User::class, 'measurement_plan_user');
    }

    public function devices()
    {
        return $this->belongsToMany(Device::class, 'measurement_plan_device');
    }
}