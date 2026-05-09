<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class EmployeeAnalyticsLeaderboard extends Widget
{
    protected string $view = 'filament.widgets.employee-analytics-leaderboard';

    protected int | string | array $columnSpan = 'full';

    protected static ?int $sort = 5;
}
