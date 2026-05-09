<?php

namespace App\Http\Controllers;

use App\Models\CompanySetting;
use App\Models\Employee;
use App\Models\EmployeeAnalyticsEvent;
use App\Services\EmployeeAnalyticsTracker;
use App\Support\PublicCardActionLinks;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PublicEmployeeActionRedirectController extends Controller
{
    private const ACTION_EVENT_MAP = [
        'whatsapp' => EmployeeAnalyticsEvent::EVENT_WHATSAPP_CLICK,
        'email' => EmployeeAnalyticsEvent::EVENT_EMAIL_CLICK,
        'call' => EmployeeAnalyticsEvent::EVENT_CALL_CLICK,
    ];

    public function __invoke(
        Request $request,
        string $publicSlug,
        string $action,
        EmployeeAnalyticsTracker $analyticsTracker
    ): RedirectResponse {
        abort_unless(array_key_exists($action, self::ACTION_EVENT_MAP), 404);

        $employee = Employee::query()
            ->with(['branch', 'department', 'position'])
            ->where('public_slug', $publicSlug)
            ->where('is_active', true)
            ->firstOrFail();

        $companySetting = CompanySetting::query()->first();

        $actionLinks = PublicCardActionLinks::make(
            employee: $employee,
            companySetting: $companySetting,
            useTrackedContactActions: false
        );

        $targetUrl = data_get($actionLinks, "{$action}.url");

        abort_if(blank($targetUrl), 404);

        $analyticsTracker->record(
            employee: $employee,
            eventType: self::ACTION_EVENT_MAP[$action],
            request: $request
        );

        return redirect()->away($targetUrl);
    }
}
