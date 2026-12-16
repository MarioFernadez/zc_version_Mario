<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id', 'name', 'slug', 'description', 'logo', 'cover_image',
        'is_featured', 'is_demo', 'rating', 'status', 'price_list_csv_path',
        'category_id', 'zone_id', 'api_token', 'sync_mode', 'plan_id',
        'subscription_expires_at', 'is_suspended'
    ];

    protected $casts = [
        'subscription_expires_at' => 'datetime',
        'is_suspended' => 'boolean',
        'is_featured' => 'boolean',
        'is_demo' => 'boolean',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function subscriptionRequests()
    {
        return $this->hasMany(SubscriptionRequest::class);
    }

    public function category()
    {
        return $this->belongsTo(StoreCategory::class, 'category_id');
    }

    public function zone()
    {
        return $this->belongsTo(Zone::class, 'zone_id');
    }

    public function location()
    {
        return $this->hasOne(StoreLocation::class);
    }

    public function contact()
    {
        return $this->hasOne(StoreContact::class);
    }

    public function paymentMethods()
    {
        return $this->belongsToMany(PaymentMethod::class, 'store_payment_methods');
    }

    public function shippingDestinations()
    {
        return $this->belongsToMany(ShippingDestination::class, 'store_shipping', 'store_id', 'destination_id')
                    ->withPivot('estimated_days', 'cost_info');
    }

    public function productImages()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'approved')->where('is_suspended', false);
    }

    public function scopeDemo($query)
    {
        return $query->where('is_demo', true);
    }
}
