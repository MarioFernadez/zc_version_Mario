<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoreLocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'store_id', 'address', 'latitude', 'longitude', 
        'google_maps_url', 'hours_text'
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }
}
