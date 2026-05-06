<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Employee extends Model
{
    protected $fillable = [
        'department_id',
        'position_id',
        'employee_code',
        'public_slug',
        'full_name_en',
        'full_name_ja',
        'email',
        'phone',
        'mobile_phone',
        'address',
        'profile_photo',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (Employee $employee) {
            if (blank($employee->public_slug)) {
                $employee->public_slug = static::generateUniquePublicSlug($employee);
            }
        });
    }

    private static function generateUniquePublicSlug(Employee $employee): string
    {
        $baseSource = $employee->employee_code
            ?: $employee->full_name_en
            ?: 'employee';

        $baseSlug = Str::slug($baseSource);

        if (blank($baseSlug)) {
            $baseSlug = 'employee';
        }

        $slug = $baseSlug;
        $counter = 1;

        while (static::query()
            ->where('public_slug', $slug)
            ->when($employee->exists, function ($query) use ($employee) {
                $query->whereKeyNot($employee->getKey());
            })
            ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }
}
