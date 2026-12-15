<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['store_id', 'master_product_id', 'name', 'slug', 'price', 'category', 'stock', 'description'];

    protected static function booted()
    {
        static::creating(function ($product) {
            $product->slug = \Illuminate\Support\Str::slug($product->name);
        });

        static::updating(function ($product) {
            $product->slug = \Illuminate\Support\Str::slug($product->name);
        });
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function masterProduct()
    {
        return $this->belongsTo(MasterProduct::class);
    }

    public function getImageUrl()
    {
        $img = ProductImage::where('store_id', $this->store_id)
            ->where('product_name', $this->name)
            ->first();
        return $img ? asset('storage/' . $img->image_path) : null;
    }
}
