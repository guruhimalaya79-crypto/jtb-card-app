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
            if (blank($employee->employee_code)) {
                $employee->employee_code = static::generateUniqueEmployeeCode();
            }

            if (blank($employee->public_slug)) {
                $employee->public_slug = static::generateUniquePublicSlug($employee);
            }
        });
    }

    public static function resolveEmployeeCodePrefix(): string
    {
        $prefix = CompanySetting::query()
            ->orderBy('id')
            ->value('employee_code_prefix');

        $prefix = strtoupper(trim((string) $prefix));
        $prefix = preg_replace('/[^A-Z0-9]/', '', $prefix) ?: 'JTB';

        return $prefix;
    }

    public static function generateUniqueEmployeeCode(?string $prefix = null): string
    {
        $prefix = $prefix ?: static::resolveEmployeeCodePrefix();

        $lastNumber = 0;

        self::query()
            ->where('employee_code', 'like', $prefix . '%')
            ->pluck('employee_code')
            ->each(function (?string $employeeCode) use (&$lastNumber, $prefix): void {
                if (blank($employeeCode)) {
                    return;
                }

                $numberPart = preg_replace(
                    '/^' . preg_quote($prefix, '/') . '/',
                    '',
                    strtoupper($employeeCode)
                );

                if (is_numeric($numberPart)) {
                    $lastNumber = max($lastNumber, (int) $numberPart);
                }
            });

        do {
            $lastNumber++;

            $candidateCode = $prefix . str_pad(
                (string) $lastNumber,
                4,
                '0',
                STR_PAD_LEFT
            );
        } while (
            self::query()
                ->where('employee_code', $candidateCode)
                ->exists()
        );

        return $candidateCode;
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
