<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Services\EmployeeQrCodeService;
use Illuminate\Http\Response;

class PublicEmployeeQrCodeDownloadController extends Controller
{
    public function __invoke(string $publicSlug, EmployeeQrCodeService $qrCodeService): Response
    {
        $employee = Employee::query()
            ->where('public_slug', $publicSlug)
            ->firstOrFail();

        $svg = $qrCodeService->svg($employee, 512);

        $filename = $employee->employee_code
            ? 'qr-code-' . strtolower($employee->employee_code) . '.svg'
            : 'qr-code-' . $employee->public_slug . '.svg';

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'private, max-age=0, must-revalidate',
        ]);
    }
}
