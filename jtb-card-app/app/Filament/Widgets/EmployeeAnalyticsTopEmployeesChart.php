<?php

namespace App\Filament\Widgets;

use App\Support\EmployeeAnalyticsDashboardData;
use Filament\Widgets\ChartWidget;

class EmployeeAnalyticsTopEmployeesChart extends ChartWidget
{
    protected ?string $heading = 'Top Employees by Engagement / エンゲージメント上位社員';

    protected int | string | array $columnSpan = 'full';

    protected static ?int $sort = 3;

    protected function getData(): array
    {
        return EmployeeAnalyticsDashboardData::topEmployeesChartData(10);
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
