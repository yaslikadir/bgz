<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomerRequest extends Model
{
    use SoftDeletes;

    protected $table = 'customer_requests';
    
    protected $fillable = [
        'request_no', 'customer_id', 'contact_id', 'request_date',
        'request_type', 'request_status', 'request_source', 
        'description', 'converted_offer_id', 'created_by'
    ];

    // İlişkiler
    public function customer() {
        return $this->belongsTo(Customer::class);
    }

    public function contact() {
        return $this->belongsTo(Contact::class);
    }

    public function creator() {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function offer() {
        return $this->belongsTo(Offer::class, 'converted_offer_id');
    }
}