<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BillingMethod extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'instructions',
        'is_active',
    ];
}
