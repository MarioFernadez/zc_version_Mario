<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterProduct extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'category', 'brand', 'description', 'image_path'];

    protected static function booted()
    {
        static::creating(function ($master) {
            $master->slug = \Illuminate\Support\Str::slug($master->name);
        });

        static::updating(function ($master) {
            $master->slug = \Illuminate\Support\Str::slug($master->name);
        });
    }

    public function getImageUrl()
    {
        return $this->image_path ? asset('storage/' . $this->image_path) : null;
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}

