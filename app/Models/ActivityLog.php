<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'action_type', 'description', 'model_type', 'model_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function log($description, $actionType = 'info', $model = null)
    {
        return self::create([
            'user_id' => auth()->id(),
            'description' => $description,
            'action_type' => $actionType,
            'model_type' => $model ? get_class($model) : null,
            'model_id' => $model ? $model->id : null,
        ]);
    }
}
