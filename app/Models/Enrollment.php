<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enrollment extends Model
{
    protected $fillable = [
        'participant_id',
        'course_id',
        'status',
    ];

    protected static function booted(): void
    {
        static::created(function ($enrollment) {
            AuditLog::recordActivity(
                'CREATE',
                'Enrollment',
                $enrollment,
                'Mendaftarkan peserta ID ' . $enrollment->participant_id .
                ' ke course ID ' . $enrollment->course_id
            );
        });

        static::updated(function ($enrollment) {
            AuditLog::recordActivity(
                'UPDATE',
                'Enrollment',
                $enrollment,
                'Mengubah pendaftaran peserta ID ' . $enrollment->participant_id
            );
        });

        static::deleted(function ($enrollment) {
            AuditLog::recordActivity(
                'DELETE',
                'Enrollment',
                $enrollment,
                'Menghapus pendaftaran peserta ID ' . $enrollment->participant_id
            );
        });
    }

    public function participant(): BelongsTo
    {
        return $this->belongsTo(Participant::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
