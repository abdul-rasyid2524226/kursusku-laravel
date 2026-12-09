<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class AuditLog extends Model
{
    protected $fillable = [
        'user_id',
        'user_name',
        'user_role',
        'action',
        'module',
        'record_id',
        'description',
        'ip_address',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function recordActivity(
        string $action,
        string $module,
        Model $record,
        string $description
    ): void {
        $user = Auth::user();

        self::create([
            'user_id' => $user?->id,
            'user_name' => $user?->name ?? 'System',
            'user_role' => $user?->role ?? 'system',
            'action' => strtoupper($action),
            'module' => $module,
            'record_id' => $record->getKey(),
            'description' => $description,
            'ip_address' => request()->ip(),
        ]);
    }
}
