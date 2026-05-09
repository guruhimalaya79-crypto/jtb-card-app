<?php

namespace App\Support;

use App\Models\EmployeeAnalyticsEvent;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class EmployeeAnalyticsDashboardData
{
    public static function eventLabels(): array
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

    public static function eventShortLabels(): array
    {
        return [
            EmployeeAnalyticsEvent::EVENT_CARD_VIEW => 'Card Views',
            EmployeeAnalyticsEvent::EVENT_EMAIL_CLICK => 'Email',
            EmployeeAnalyticsEvent::EVENT_WHATSAPP_CLICK => 'WhatsApp',
            EmployeeAnalyticsEvent::EVENT_CALL_CLICK => 'Call',
            EmployeeAnalyticsEvent::EVENT_VCARD_DOWNLOAD => 'vCard',
            EmployeeAnalyticsEvent::EVENT_QR_DOWNLOAD => 'QR',
        ];
    }

    public static function filamentColors(): array
    {
        return [
            EmployeeAnalyticsEvent::EVENT_CARD_VIEW => 'info',
            EmployeeAnalyticsEvent::EVENT_EMAIL_CLICK => 'primary',
            EmployeeAnalyticsEvent::EVENT_WHATSAPP_CLICK => 'success',
            EmployeeAnalyticsEvent::EVENT_CALL_CLICK => 'warning',
            EmployeeAnalyticsEvent::EVENT_VCARD_DOWNLOAD => 'gray',
            EmployeeAnalyticsEvent::EVENT_QR_DOWNLOAD => 'danger',
        ];
    }

    public static function chartColors(): array
    {
        return [
            EmployeeAnalyticsEvent::EVENT_CARD_VIEW => '#2563eb',
            EmployeeAnalyticsEvent::EVENT_EMAIL_CLICK => '#7c3aed',
            EmployeeAnalyticsEvent::EVENT_WHATSAPP_CLICK => '#16a34a',
            EmployeeAnalyticsEvent::EVENT_CALL_CLICK => '#f59e0b',
            EmployeeAnalyticsEvent::EVENT_VCARD_DOWNLOAD => '#64748b',
            EmployeeAnalyticsEvent::EVENT_QR_DOWNLOAD => '#dc2626',
        ];
    }

    public static function engagementEventTypes(): array
    {
        return [
            EmployeeAnalyticsEvent::EVENT_CARD_VIEW,
            EmployeeAnalyticsEvent::EVENT_EMAIL_CLICK,
            EmployeeAnalyticsEvent::EVENT_WHATSAPP_CLICK,
            EmployeeAnalyticsEvent::EVENT_CALL_CLICK,
            EmployeeAnalyticsEvent::EVENT_VCARD_DOWNLOAD,
        ];
    }

    public static function stats(): array
    {
        $colors = self::filamentColors();

        return collect(self::eventLabels())
            ->map(function (string $label, string $eventType) use ($colors): array {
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
                    'color' => $colors[$eventType] ?? 'gray',
                ];
            })
            ->values()
            ->all();
    }

    public static function trendChartData(int $days = 30): array
    {
        $start = now()->subDays($days - 1)->startOfDay();

        $dates = collect(range(0, $days - 1))
            ->map(fn (int $offset): string => $start->copy()->addDays($offset)->format('Y-m-d'));

        $events = EmployeeAnalyticsEvent::query()
            ->selectRaw('event_type, DATE(occurred_at) as event_date, COUNT(*) as total')
            ->where('occurred_at', '>=', $start)
            ->whereIn('event_type', array_keys(self::eventLabels()))
            ->groupBy('event_type', 'event_date')
            ->get();

        $lookup = [];

        foreach ($events as $event) {
            $lookup[$event->event_type][$event->event_date] = (int) $event->total;
        }

        $colors = self::chartColors();

        $datasets = collect(self::eventShortLabels())
            ->map(function (string $label, string $eventType) use ($dates, $lookup, $colors): array {
                $color = $colors[$eventType] ?? '#64748b';

                return [
                    'label' => $label,
                    'data' => $dates
                        ->map(fn (string $date): int => $lookup[$eventType][$date] ?? 0)
                        ->all(),
                    'borderColor' => $color,
                    'backgroundColor' => $color,
                    'borderWidth' => 2,
                    'tension' => 0.35,
                ];
            })
            ->values()
            ->all();

        return [
            'datasets' => $datasets,
            'labels' => $dates
                ->map(fn (string $date): string => Carbon::parse($date)->format('M d'))
                ->all(),
        ];
    }

    public static function eventDistributionChartData(): array
    {
        $shortLabels = self::eventShortLabels();
        $colors = self::chartColors();

        $counts = EmployeeAnalyticsEvent::query()
            ->selectRaw('event_type, COUNT(*) as total')
            ->whereIn('event_type', array_keys($shortLabels))
            ->groupBy('event_type')
            ->pluck('total', 'event_type');

        $labels = [];
        $data = [];
        $backgroundColors = [];

        foreach ($shortLabels as $eventType => $label) {
            $labels[] = $label;
            $data[] = (int) ($counts[$eventType] ?? 0);
            $backgroundColors[] = $colors[$eventType] ?? '#64748b';
        }

        return [
            'datasets' => [
                [
                    'label' => 'Events',
                    'data' => $data,
                    'backgroundColor' => $backgroundColors,
                ],
            ],
            'labels' => $labels,
        ];
    }

    public static function topEmployeesChartData(int $limit = 10): array
    {
        $rows = self::topEmployeesByEvents(self::engagementEventTypes(), $limit);

        if ($rows->isEmpty()) {
            return [
                'datasets' => [
                    [
                        'label' => 'Engagement Score',
                        'data' => [0],
                        'backgroundColor' => '#2563eb',
                    ],
                ],
                'labels' => ['No data'],
            ];
        }

        return [
            'datasets' => [
                [
                    'label' => 'Engagement Score',
                    'data' => $rows->pluck('total')->all(),
                    'backgroundColor' => '#2563eb',
                ],
            ],
            'labels' => $rows
                ->map(fn (array $row): string => $row['employee_code'] . ' ' . $row['employee_name'])
                ->all(),
        ];
    }

    public static function leaderboardGroups(int $limit = 10): array
    {
        return collect(self::eventLabels())
            ->map(function (string $label, string $eventType) use ($limit): array {
                return [
                    'event_type' => $eventType,
                    'label' => 'Top ' . $label,
                    'rows' => self::topEmployeesByEvents([$eventType], $limit),
                ];
            })
            ->values()
            ->all();
    }

    private static function topEmployeesByEvents(array $eventTypes, int $limit = 10): Collection
    {
        return EmployeeAnalyticsEvent::query()
            ->selectRaw('MIN(id) as id, employee_id, COUNT(*) as total')
            ->with(['employee.branch', 'employee.department', 'employee.position'])
            ->whereIn('event_type', $eventTypes)
            ->whereNotNull('employee_id')
            ->groupBy('employee_id')
            ->orderByDesc('total')
            ->limit($limit)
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
}
