<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoreContact extends Model
{
    use HasFactory;

    protected $fillable = [
        'store_id', 'contact_number', 'contact_email', 'website', 
        'instagram', 'facebook', 'whatsapp', 'twitter', 'tiktok'
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function getWhatsappCleanAttribute(): string
    {
        return preg_replace('/[^0-9]/', '', (string) ($this->whatsapp ?? ''));
    }
}
