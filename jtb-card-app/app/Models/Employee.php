<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Employee extends Model
{
    protected $fillable = [
        'employee_code',
        'full_name_en',
        'full_name_ja',
        'email',
        'phone',
        'mobile_phone',
        'branch_id',
        'department_id',
        'position_id',
        'display_title_en',
        'display_title_ja',
        'address',
        'profile_photo',
        'is_active',
        'public_slug',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (Employee $employee): void {
            if (blank($employee->public_slug)) {
                $employee->public_slug = static::generateUniquePublicSlug($employee);
            }
        });
    }

    public static function generateUniquePublicSlug(Employee $employee): string
    {
        $baseSource = $employee->employee_code
            ?: $employee->full_name_en
            ?: 'employee-' . ($employee->id ?: Str::random(8));

        $baseSlug = Str::slug($baseSource) ?: 'employee-' . Str::random(8);
        $candidateSlug = $baseSlug;
        $counter = 2;

        while (
            static::query()
                ->where('public_slug', $candidateSlug)
                ->when(
                    $employee->exists,
                    fn ($query) => $query->where('id', '!=', $employee->id)
                )
                ->exists()
        ) {
            $candidateSlug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $candidateSlug;
    }

    public function resolvedTitleEn(): ?string
    {
        if (filled($this->display_title_en)) {
            return $this->display_title_en;
        }

        $departmentName = $this->department?->name_en;
        $positionTitle = $this->position?->title_en;

        return trim(collect([$departmentName, $positionTitle])->filter()->implode(' ')) ?: null;
    }

    public function resolvedTitleJa(): ?string
    {
        if (filled($this->display_title_ja)) {
            return $this->display_title_ja;
        }

        $departmentName = $this->department?->name_ja;
        $positionTitle = $this->position?->title_ja;

        return trim(collect([$departmentName, $positionTitle])->filter()->implode(' ')) ?: null;
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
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
