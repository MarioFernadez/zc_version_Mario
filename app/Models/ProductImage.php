<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    use HasFactory;

    protected $fillable = ['store_id', 'product_name', 'image_path'];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }
}
