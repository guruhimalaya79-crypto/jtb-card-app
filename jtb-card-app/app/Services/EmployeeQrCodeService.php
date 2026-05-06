<?php

namespace App\Services;

use App\Models\Employee;
use Illuminate\Support\HtmlString;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class EmployeeQrCodeService
{
    public function publicUrl(Employee $employee): string
    {
        return route('public-card.show', [
            'publicSlug' => $employee->public_slug,
        ]);
    }

    public function svg(Employee $employee, int $size = 180): HtmlString
    {
        return QrCode::format('svg')
            ->size($size)
            ->margin(2)
            ->generate($this->publicUrl($employee));
    }
}
