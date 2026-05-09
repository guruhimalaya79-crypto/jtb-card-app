<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeAnalyticsEvent;
use App\Services\EmployeeAnalyticsTracker;
use App\Services\EmployeeQrCodeService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PublicEmployeeQrCodeDownloadController extends Controller
{
    public function __invoke(
        Request $request,
        string $publicSlug,
        EmployeeQrCodeService $qrCodeService,
        EmployeeAnalyticsTracker $analyticsTracker
    ): Response {
        $employee = Employee::query()
            ->where('public_slug', $publicSlug)
            ->firstOrFail();

        $analyticsTracker->record(
            employee: $employee,
            eventType: EmployeeAnalyticsEvent::EVENT_QR_DOWNLOAD,
            request: $request
        );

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
