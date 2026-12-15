<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'store_id',
        'plan_id',
        'billing_method_id',
        'proof_path',
        'status',
        'admin_notes',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function billingMethod()
    {
        return $this->belongsTo(BillingMethod::class);
    }
}
