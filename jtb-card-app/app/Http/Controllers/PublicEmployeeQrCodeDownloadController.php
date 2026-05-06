<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Services\EmployeeQrCodeService;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class PublicEmployeeQrCodeDownloadController extends Controller
{
    public function __invoke(string $publicSlug, EmployeeQrCodeService $qrCodeService): Response
    {
        $employee = Employee::query()
            ->where('public_slug', $publicSlug)
            ->where('is_active', true)
            ->firstOrFail();

        $svg = $qrCodeService->downloadSvg($employee);

        $baseName = $employee->employee_code
            ?: $employee->full_name_en
            ?: $employee->public_slug;

        $fileName = Str::slug($baseName) . '-qr-code.svg';

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
}
