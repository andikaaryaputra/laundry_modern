<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'action',
        'model_type',
        'model_id',
        'description',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent'
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function model()
    {
        return $this->morphTo('model', 'model_type', 'model_id');
    }

    public static function log($action, $model = null, $description = null, $oldValues = null, $newValues = null)
    {
        $user = auth()->user();
        
        if (!$user) {
            return;
        }

        return self::create([
            'user_id' => $user->id,
            'action' => $action,
            'model_type' => $model ? get_class($model) : null,
            'model_id' => $model ? $model->id : null,
            'description' => $description ?: self::generateDescription($action, $model),
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    private static function generateDescription($action, $model = null)
    {
        $modelName = $model ? class_basename($model) : 'Unknown';
        
        return match($action) {
            'create' => "Created new {$modelName}",
            'update' => "Updated {$modelName}",
            'delete' => "Deleted {$modelName}",
            'login' => 'Logged in',
            'logout' => 'Logged out',
            default => "Performed {$action} on {$modelName}"
        };
    }
}
