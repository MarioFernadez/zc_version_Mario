<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'product_limit',
        'product_image_limit',
        'has_analytics',
        'has_api_sync',
        'is_active',
    ];

    public function stores()
    {
        return $this->hasMany(Store::class);
    }
}
