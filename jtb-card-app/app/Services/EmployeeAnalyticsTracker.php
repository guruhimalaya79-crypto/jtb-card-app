<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\EmployeeAnalyticsEvent;
use Illuminate\Http\Request;
use Throwable;

class EmployeeAnalyticsTracker
{
    public function record(Employee $employee, string $eventType, Request $request): void
    {
        if (! EmployeeAnalyticsEvent::isValidEventType($eventType)) {
            return;
        }

        try {
            EmployeeAnalyticsEvent::query()->create([
                'employee_id' => $employee->id,
                'event_type' => $eventType,
                'public_slug' => $employee->public_slug,
                'ip_hash' => $this->hashNullable($request->ip()),
                'user_agent_hash' => $this->hashNullable($request->userAgent()),
                'referer' => $this->limitReferer($request->headers->get('referer')),
                'occurred_at' => now(),
            ]);
        } catch (Throwable $exception) {
            report($exception);
        }
    }

    private function hashNullable(?string $value): ?string
    {
        if ($value === null || trim($value) === '') {
            return null;
        }

        return hash('sha256', config('app.key') . '|' . $value);
    }

    private function limitReferer(?string $referer): ?string
    {
        if ($referer === null || trim($referer) === '') {
            return null;
        }

        return mb_substr(trim($referer), 0, 2048);
    }
}
