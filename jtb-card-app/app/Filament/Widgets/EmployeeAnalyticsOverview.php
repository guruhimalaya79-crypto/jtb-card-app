<?php

namespace App\Filament\Widgets;

use App\Models\EmployeeAnalyticsEvent;
use Filament\Widgets\Widget;
use Illuminate\Support\Collection;

class EmployeeAnalyticsOverview extends Widget
{
    protected string $view = 'filament.widgets.employee-analytics-overview';

    protected int | string | array $columnSpan = 'full';

    protected static ?int $sort = 1;

    public static function getAnalyticsStats(): array
    {
        return collect(self::eventLabels())
            ->map(function (string $label, string $eventType): array {
                return [
                    'event_type' => $eventType,
                    'label' => $label,
                    'total' => EmployeeAnalyticsEvent::query()
                        ->where('event_type', $eventType)
                        ->count(),
                    'last_30_days' => EmployeeAnalyticsEvent::query()
                        ->where('event_type', $eventType)
                        ->where('occurred_at', '>=', now()->subDays(30))
                        ->count(),
                ];
            })
            ->values()
            ->all();
    }

    public static function getTopEmployeesByEvent(): array
    {
        return collect(self::eventLabels())
            ->map(function (string $label, string $eventType): array {
                return [
                    'event_type' => $eventType,
                    'label' => 'Top ' . $label,
                    'rows' => self::topEmployees($eventType),
                ];
            })
            ->values()
            ->all();
    }

    private static function topEmployees(string $eventType): Collection
    {
        return EmployeeAnalyticsEvent::query()
            ->selectRaw('MIN(id) as id, employee_id, COUNT(*) as total')
            ->with(['employee.branch', 'employee.department', 'employee.position'])
            ->where('event_type', $eventType)
            ->whereNotNull('employee_id')
            ->groupBy('employee_id')
            ->orderByDesc('total')
            ->limit(10)
            ->get()
            ->map(function (EmployeeAnalyticsEvent $event): array {
                $employee = $event->employee;

                return [
                    'employee_code' => $employee?->employee_code ?? '-',
                    'employee_name' => $employee?->full_name_en ?? '-',
                    'branch' => $employee?->branch?->name_en ?? '-',
                    'department' => $employee?->department?->name_en ?? '-',
                    'title' => $employee && method_exists($employee, 'resolvedTitleEn')
                        ? $employee->resolvedTitleEn()
                        : ($employee?->display_title_en ?? '-'),
                    'total' => (int) $event->getAttribute('total'),
                ];
            });
    }

    private static function eventLabels(): array
    {
        return [
            EmployeeAnalyticsEvent::EVENT_CARD_VIEW => 'Public Card Views / 公開カード閲覧',
            EmployeeAnalyticsEvent::EVENT_EMAIL_CLICK => 'Email Clicks / メールクリック',
            EmployeeAnalyticsEvent::EVENT_WHATSAPP_CLICK => 'WhatsApp Clicks / WhatsAppクリック',
            EmployeeAnalyticsEvent::EVENT_CALL_CLICK => 'Call Clicks / 電話クリック',
            EmployeeAnalyticsEvent::EVENT_VCARD_DOWNLOAD => 'vCard Downloads / vCard保存',
            EmployeeAnalyticsEvent::EVENT_QR_DOWNLOAD => 'QR Downloads / QRダウンロード',
        ];
    }
}
