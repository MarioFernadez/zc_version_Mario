<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShippingDestination extends Model
{
    use HasFactory;

    protected $fillable = ['country', 'country_code', 'display_name', 'is_active', 'order_index'];

    public function stores()
    {
        return $this->belongsToMany(Store::class, 'store_shipping', 'destination_id', 'store_id')
                    ->withPivot('estimated_days', 'cost_info');
    }
}
