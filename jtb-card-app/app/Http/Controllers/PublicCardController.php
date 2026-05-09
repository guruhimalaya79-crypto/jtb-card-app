<?php

namespace App\Http\Controllers;

use App\Models\CompanySetting;
use App\Models\Employee;
use App\Models\EmployeeAnalyticsEvent;
use App\Services\EmployeeAnalyticsTracker;
use App\Services\EmployeeQrCodeService;
use App\Support\PublicCardActionLinks;
use Illuminate\Http\Request;

class PublicCardController extends Controller
{
    public function show(
        Request $request,
        string $publicSlug,
        EmployeeQrCodeService $qrCodeService,
        EmployeeAnalyticsTracker $analyticsTracker
    ) {
        $employee = Employee::query()
            ->with(['branch', 'department', 'position'])
            ->where('public_slug', $publicSlug)
            ->firstOrFail();

        $companySetting = CompanySetting::query()->first();

        if (! $employee->is_active) {
            return response()->view('public-cards.inactive', [
                'companySetting' => $companySetting,
            ]);
        }

        $analyticsTracker->record(
            employee: $employee,
            eventType: EmployeeAnalyticsEvent::EVENT_CARD_VIEW,
            request: $request
        );

        return view('public-cards.show', [
            'employee' => $employee,
            'companySetting' => $companySetting,
            'publicUrl' => $qrCodeService->publicUrl($employee),
            'qrCodeSvg' => $qrCodeService->svg($employee, 180),
            'actionLinks' => PublicCardActionLinks::make(
                employee: $employee,
                companySetting: $companySetting,
                useTrackedContactActions: true
            ),
        ]);
    }
}
