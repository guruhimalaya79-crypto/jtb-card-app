<?php

namespace App\Http\Controllers;

use App\Models\CompanySetting;
use App\Models\Employee;
use App\Models\EmployeeAnalyticsEvent;
use App\Services\EmployeeAnalyticsTracker;
use App\Services\EmployeeVcardService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PublicEmployeeVcardController extends Controller
{
    public function __invoke(
        Request $request,
        string $publicSlug,
        EmployeeVcardService $vcardService,
        EmployeeAnalyticsTracker $analyticsTracker
    ): Response {
        $employee = Employee::query()
            ->with(['branch', 'department', 'position'])
            ->where('public_slug', $publicSlug)
            ->firstOrFail();

        abort_unless((bool) $employee->is_active, 404);

        $analyticsTracker->record(
            employee: $employee,
            eventType: EmployeeAnalyticsEvent::EVENT_VCARD_DOWNLOAD,
            request: $request
        );

        $companySetting = CompanySetting::query()->first();

        $vcard = $vcardService->make($employee, $companySetting);
        $filename = $vcardService->filename($employee);

        return response($vcard, 200, [
            'Content-Type' => 'text/vcard; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'private, max-age=0, must-revalidate',
        ]);
    }
}
