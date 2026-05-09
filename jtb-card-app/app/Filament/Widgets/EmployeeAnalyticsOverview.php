<?php

namespace App\Filament\Widgets;

use App\Support\EmployeeAnalyticsDashboardData;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class EmployeeAnalyticsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return collect(EmployeeAnalyticsDashboardData::stats())
            ->map(fn (array $stat): Stat => Stat::make(
                $stat['label'],
                number_format($stat['total'])
            )
                ->description('Last 30 days / 過去30日: ' . number_format($stat['last_30_days']))
                ->color($stat['color']))
            ->all();
    }
}
