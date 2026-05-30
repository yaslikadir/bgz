<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SamplePreparation extends Model
{
    protected $guarded = [];
    
    protected $casts = [
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function sample()
    {
        return $this->belongsTo(Sample::class);
    }

    public function technician()
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function device()
    {
        return $this->belongsTo(Device::class);
    }
    
    // Hangi parametre için yapılıyorsa
    public function offerItem()
    {
        return $this->belongsTo(OfferItem::class);
    }
}