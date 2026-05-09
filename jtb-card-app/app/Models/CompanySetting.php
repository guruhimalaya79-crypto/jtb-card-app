<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class CompanySetting extends Model
{
    protected $fillable = [
        'company_name_en',
        'company_name_ja',
        'logo',
        'address_en',
        'address_ja',
        'phone',
        'email_general',
        'website',
        'google_maps_url',
        'employee_code_prefix',
    ];

    public static function current(): ?self
    {
        return self::query()
            ->oldest('id')
            ->first();
    }

    public function getLogoUrlAttribute(): ?string
    {
        if (! $this->logo) {
            return null;
        }

        return Storage::disk('public')->url($this->logo);
    }
}
