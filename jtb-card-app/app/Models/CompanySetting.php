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
    ];

    /**
     * Ambil company setting utama.
     * Nanti public digital card bisa memakai method ini.
     */
    public static function current(): ?self
    {
        return self::query()
            ->oldest('id')
            ->first();
    }

    /**
     * URL logo publik jika logo sudah diupload.
     */
    public function getLogoUrlAttribute(): ?string
    {
        if (! $this->logo) {
            return null;
        }

        return Storage::disk('public')->url($this->logo);
    }
}
