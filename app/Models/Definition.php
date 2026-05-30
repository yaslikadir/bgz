<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Definition extends Model {
    protected $fillable = [
        'type', 'group_key', 'group_label', 'label', 
        'value', 'sort_order', 'color_code', 'is_active'
    ];

    // Gruba göre hızlı getirme scope'u
    public function scopeByGroup($query, $group) {
        return $query->where('group_key', $group)->orderBy('sort_order');
    }
}