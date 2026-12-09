<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
        'fee',
        'quota',
        'start_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'fee' => 'integer',
            'quota' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::created(function ($course) {
            AuditLog::recordActivity(
                'CREATE',
                'Course',
                $course,
                'Menambahkan course: ' . $course->name
            );
        });

        static::updated(function ($course) {
            AuditLog::recordActivity(
                'UPDATE',
                'Course',
                $course,
                'Mengubah course: ' . $course->name
            );
        });

        static::deleted(function ($course) {
            AuditLog::recordActivity(
                'DELETE',
                'Course',
                $course,
                'Menghapus course: ' . $course->name
            );
        });
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(Participant::class, 'enrollments')
            ->withPivot('status')
            ->withTimestamps();
    }
}
