<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'display_name', 'icon', 'is_active', 'order_index'];

    public function stores()
    {
        return $this->belongsToMany(Store::class, 'store_payment_methods');
    }
}
