<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoreAnalytics extends Model
{
    use HasFactory;

    public $timestamps = false; // Using custom timestamp in migration

    protected $fillable = [
        'store_id',
        'event_type',
        'product_name',
        'metadata',
        'created_at'
    ];

    protected $casts = [
        'metadata' => 'array',
        'created_at' => 'datetime'
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }
}
