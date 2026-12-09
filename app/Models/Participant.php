<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Participant extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
    ];

    protected static function booted(): void
    {
        static::created(function ($participant) {
            AuditLog::recordActivity(
                'CREATE',
                'Participant',
                $participant,
                'Menambahkan peserta: ' . $participant->name
            );
        });

        static::updated(function ($participant) {
            AuditLog::recordActivity(
                'UPDATE',
                'Participant',
                $participant,
                'Mengubah peserta: ' . $participant->name
            );
        });

        static::deleted(function ($participant) {
            AuditLog::recordActivity(
                'DELETE',
                'Participant',
                $participant,
                'Menghapus peserta: ' . $participant->name
            );
        });
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'enrollments')
            ->withPivot('status')
            ->withTimestamps();
    }
}
