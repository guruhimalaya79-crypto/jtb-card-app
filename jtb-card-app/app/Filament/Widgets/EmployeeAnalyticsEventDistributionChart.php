<?php

namespace App\Filament\Widgets;

use App\Support\EmployeeAnalyticsDashboardData;
use Filament\Widgets\ChartWidget;

class EmployeeAnalyticsEventDistributionChart extends ChartWidget
{
    protected ?string $heading = 'Event Distribution / イベント内訳';

    protected int | string | array $columnSpan = 'full';

    protected static ?int $sort = 4;

    protected function getData(): array
    {
        return EmployeeAnalyticsDashboardData::eventDistributionChartData();
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
