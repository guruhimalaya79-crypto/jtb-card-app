<?php

namespace App\Filament\Widgets;

use App\Support\EmployeeAnalyticsDashboardData;
use Filament\Widgets\ChartWidget;

class EmployeeAnalyticsTrendChart extends ChartWidget
{
    protected ?string $heading = 'Engagement Trend / エンゲージメント推移';

    protected int | string | array $columnSpan = 'full';

    protected static ?int $sort = 2;

    protected function getData(): array
    {
        return EmployeeAnalyticsDashboardData::trendChartData(30);
    }

    protected function getType(): string
    {
        return 'line';
    }
}
