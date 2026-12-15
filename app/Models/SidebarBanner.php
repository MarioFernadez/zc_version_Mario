<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SidebarBanner extends Model
{
    use HasFactory;

    protected $fillable = ['image_path', 'title', 'link', 'type', 'order_index', 'is_active'];
}
